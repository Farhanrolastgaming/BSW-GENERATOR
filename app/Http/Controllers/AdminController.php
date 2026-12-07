<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WordpressSite;
use App\Models\BloggerSite;
use App\Models\Article;
use App\Models\ArticlePublish;
use App\Models\ActivityLog;
use App\Models\WpApiErrorLog;
use App\Models\DomainBlacklist;
use App\Models\ActivationCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class AdminController extends Controller
{
    /**
     * Executive Cockpit: Dashboard Admin
     */
    public function dashboard()
    {
        // 1. User Metrics
        $totalUsers = User::count();
        $newUsersThisWeek = User::where('created_at', '>=', now()->subDays(7))->count();

        // 2. WordPress Connection Radar Metrics
        $totalSites = WordpressSite::count();
        $activeSitesCount = WordpressSite::where('status', 'active')->count();
        $problematicSitesCount = WordpressSite::where('status', '!=', 'active')->count();
        $healthPercentage = $totalSites > 0 ? round(($activeSitesCount / $totalSites) * 100) : 100;

        // Top 5 sites for dashboard radar preview with published/draft counts
        $radarSites = WordpressSite::with('user')
            ->withCount([
                'articlePublishes as published_articles_count' => fn ($q) => $q->whereIn('status', ['published', 'success']),
                'articles as draft_articles_count',
            ])
            ->latest('updated_at')
            ->take(5)
            ->get();

        // 3. Distribution / Publishes Metrics
        $totalArticles = Article::count();
        $totalPublishes = ArticlePublish::count();
        $successfulPublishes = ArticlePublish::whereIn('status', ['published', 'success'])->count();
        $successRate = $totalPublishes > 0 ? round(($successfulPublishes / $totalPublishes) * 100, 1) : 100;

        $recentPublishes = ArticlePublish::with(['article.user', 'wordpressSite', 'bloggerSite'])
            ->latest()
            ->take(5)
            ->get();

        // 4. Security Guard Metrics
        $blacklistedCount = DomainBlacklist::count();

        // 5. Recent Activities (Live Feed)
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(15)
            ->get();

        // If no activity logs exist yet, grab recent article publishes as fallback feed
        $fallbackPublishes = collect();
        if ($recentActivities->isEmpty()) {
            $fallbackPublishes = $recentPublishes;
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'newUsersThisWeek',
            'totalSites',
            'activeSitesCount',
            'problematicSitesCount',
            'healthPercentage',
            'radarSites',
            'totalArticles',
            'totalPublishes',
            'successfulPublishes',
            'successRate',
            'blacklistedCount',
            'recentPublishes',
            'recentActivities',
            'fallbackPublishes'
        ));
    }

    /**
     * Dedicated User Management Page
     */
    public function users(Request $request)
    {
        $search = $request->query('search');
        $roleFilter = $request->query('role');

        $query = User::with(['roles', 'wordpressSites'])
            ->withCount([
                'wordpressSites as sites_count',
                'articles as articles_count',
            ]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($roleFilter) && in_array($roleFilter, ['user', 'admin'])) {
            $query->whereHas('roles', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers = User::count();
        $totalSites = WordpressSite::count();
        $adminCount = User::role('admin')->count();
        $userCount = User::role('user')->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalSites',
            'adminCount',
            'userCount',
            'search',
            'roleFilter'
        ));
    }

    /**
     * Store a new user created by Admin.
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user');

        ActivityLog::record(
            'admin_create_user',
            "Admin " . auth()->user()->name . " mendaftarkan akun baru: " . $user->email . " (User)"
        );

        return redirect()->back()->with('success', "Pengguna {$user->name} ({$user->email}) berhasil ditambahkan.");
    }

    /**
     * Delete a user account by Admin.
     */
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userEmail = $user->email;
        $userName = $user->name;

        // Cascade / delete user's data cleanly
        $user->wordpressSites()->delete();
        $user->bloggerSites()->delete();
        $user->articles()->delete();
        $user->delete();

        ActivityLog::record(
            'admin_delete_user',
            "Admin " . auth()->user()->name . " menghapus akun pengguna: " . $userName . " ({$userEmail})"
        );

        return redirect()->back()->with('success', "Akun pengguna {$userName} ({$userEmail}) berhasil dihapus beserta seluruh datanya.");
    }

    /**
     * Fast Ping a single WordPress site from Radar.
     */
    public function pingSite(WordpressSite $site)
    {
        $startTime = microtime(true);
        try {
            $password = $site->decrypted_password;
            $response = \Illuminate\Support\Facades\Http::withBasicAuth($site->wp_username, $password)
                ->timeout(6)
                ->get(rtrim($site->url, '/') . '/wp-json/wp/v2/users/me?context=edit');

            $latency = round((microtime(true) - $startTime) * 1000);

            if ($response->successful()) {
                $site->update([
                    'status' => 'active',
                    'last_checked_at' => now(),
                ]);
                return response()->json([
                    'status' => 'active',
                    'latency_ms' => $latency,
                    'last_checked_at' => now()->format('d M Y, H:i'),
                    'message' => "HTTP 200 OK — REST API & Kredensial Valid ({$latency} ms)",
                ]);
            }

            $site->update([
                'status' => 'error',
                'last_checked_at' => now(),
            ]);

            WpApiErrorLog::record(
                rtrim($site->url, '/') . '/wp-json/wp/v2/users/me',
                $response->status(),
                "Ping Check: HTTP " . $response->status() . " - " . $response->body(),
                $response->body(),
                $site->id,
                $site->user_id
            );

            return response()->json([
                'status' => 'error',
                'latency_ms' => $latency,
                'last_checked_at' => now()->format('d M Y, H:i'),
                'message' => 'HTTP ' . $response->status() . ' - Kredensial atau REST API bermasalah.',
            ]);
        } catch (\Exception $e) {
            $latency = round((microtime(true) - $startTime) * 1000);
            $site->update([
                'status' => 'unreachable',
                'last_checked_at' => now(),
            ]);

            WpApiErrorLog::record(
                rtrim($site->url, '/') . '/wp-json/wp/v2/users/me',
                0,
                "Ping Check Timeout/Exception: " . $e->getMessage(),
                null,
                $site->id,
                $site->user_id
            );

            return response()->json([
                'status' => 'unreachable',
                'latency_ms' => $latency,
                'last_checked_at' => now()->format('d M Y, H:i'),
                'message' => 'Server tidak merespons / Timeout (Host Unreachable)',
            ]);
        }
    }

    /**
     * Dedicated WordPress Connection Radar Page for Admin.
     */
    /**
     * Daftar Website (WordPress & Blogger) + Radar Koneksi + Security Guard Blacklist.
     */
    public function radar(Request $request)
    {
        $tab = $request->query('tab', 'sites');
        $search = trim((string) ($request->query('search') ?? $request->query('q', '')));
        $platformFilter = $request->query('platform', '');
        $statusFilter = $request->query('status', '');
        $userIdFilter = $request->query('user_id', '');

        $applyCommonFilters = function ($query, bool $isBlogger = false) use ($search, $statusFilter, $userIdFilter) {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('url', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            if ($statusFilter !== '' && in_array($statusFilter, ['active', 'error', 'unreachable'], true)) {
                if ($isBlogger && $statusFilter === 'active') {
                    $query->whereIn('status', ['active', 'connected']);
                } else {
                    $query->where('status', $statusFilter);
                }
            }

            if ($userIdFilter !== '') {
                $query->where('user_id', $userIdFilter);
            }
        };

        $wpSites = collect();
        if ($platformFilter !== 'blogger') {
            $wpQuery = WordpressSite::with(['user', 'articlePublishes']);
            $applyCommonFilters($wpQuery, false);
            $wpSites = $wpQuery->latest('updated_at')->get()->map(fn ($site) => (object) [
                'id' => $site->id,
                'platform' => 'wordpress',
                'name' => $site->name,
                'url' => $site->url,
                'favicon_url' => $site->favicon_url,
                'status' => $site->status,
                'last_checked_at' => $site->last_checked_at,
                'publishes_count' => $site->articlePublishes->count(),
                'user' => $site->user,
                'updated_at' => $site->updated_at,
                'created_at' => $site->created_at,
            ]);
        }

        $bloggerSites = collect();
        if ($platformFilter !== 'wordpress') {
            $bloggerQuery = BloggerSite::with(['user', 'articlePublishes']);
            $applyCommonFilters($bloggerQuery, true);
            $bloggerSites = $bloggerQuery->latest('updated_at')->get()->map(fn ($bSite) => (object) [
                'id' => $bSite->id,
                'platform' => 'blogger',
                'name' => $bSite->name,
                'url' => $bSite->url,
                'favicon_url' => null,
                'status' => $bSite->status,
                'last_checked_at' => $bSite->last_synced_at,
                'publishes_count' => $bSite->articlePublishes->count(),
                'user' => $bSite->user,
                'updated_at' => $bSite->updated_at,
                'created_at' => $bSite->created_at,
            ]);
        }

        $connectedSites = $wpSites->concat($bloggerSites)->sortByDesc('updated_at')->values();

        // Global KPI Stats
        $totalSites = WordpressSite::count() + BloggerSite::count();
        $activeCount = WordpressSite::where('status', 'active')->count()
            + BloggerSite::whereIn('status', ['active', 'connected'])->count();
        $errorCount = WordpressSite::where('status', 'error')->count()
            + BloggerSite::where('status', 'error')->count();
        $unreachableCount = WordpressSite::where('status', 'unreachable')->count()
            + BloggerSite::where('status', 'unreachable')->count();
        $healthPercentage = $totalSites > 0 ? round(($activeCount / $totalSites) * 100) : 100;

        // Blacklisted domains/IPs
        $blacklistQuery = DomainBlacklist::with('blockedByUser');
        if ($search !== '') {
            $blacklistQuery->where(function ($q) use ($search) {
                $q->where('domain_or_ip', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        $blacklists = $blacklistQuery->latest()->paginate(15)->withQueryString();
        $totalBlacklisted = DomainBlacklist::count();
        $blockedAttemptsCount = ActivityLog::where('action', 'security_block')->count();

        $users = User::where(function ($q) {
            $q->whereHas('wordpressSites')->orWhereHas('bloggerSites');
        })->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.radar.index', compact(
            'tab',
            'connectedSites',
            'blacklists',
            'users',
            'totalSites',
            'activeCount',
            'errorCount',
            'unreachableCount',
            'healthPercentage',
            'totalBlacklisted',
            'blockedAttemptsCount'
        ));
    }

    /**
     * Bulk Ping All or Selected WordPress sites.
     */
    public function pingAllSites(Request $request)
    {
        $query = WordpressSite::with('user');
        if ($request->filled('site_ids') && is_array($request->input('site_ids'))) {
            $query->whereIn('id', $request->input('site_ids'));
        }
        $sites = $query->get();

        $results = [];
        $activeCount = 0;
        $errorCount = 0;
        $unreachableCount = 0;

        foreach ($sites as $site) {
            $startTime = microtime(true);
            try {
                $password = $site->decrypted_password;
                $res = \Illuminate\Support\Facades\Http::withBasicAuth($site->wp_username, $password)
                    ->timeout(5)
                    ->get(rtrim($site->url, '/') . '/wp-json/wp/v2/users/me?context=edit');

                $latency = round((microtime(true) - $startTime) * 1000);

                if ($res->successful()) {
                    $site->update(['status' => 'active', 'last_checked_at' => now()]);
                    $activeCount++;
                    $results[$site->id] = [
                        'status' => 'active',
                        'latency_ms' => $latency,
                        'last_checked_at' => now()->format('d M Y, H:i'),
                        'message' => '200 OK',
                    ];
                } else {
                    $site->update(['status' => 'error', 'last_checked_at' => now()]);
                    $errorCount++;
                    WpApiErrorLog::record(
                        rtrim($site->url, '/') . '/wp-json/wp/v2/users/me',
                        $res->status(),
                        "Bulk Ping: HTTP " . $res->status(),
                        $res->body(),
                        $site->id,
                        $site->user_id
                    );
                    $results[$site->id] = [
                        'status' => 'error',
                        'latency_ms' => $latency,
                        'last_checked_at' => now()->format('d M Y, H:i'),
                        'message' => 'HTTP ' . $res->status(),
                    ];
                }
            } catch (\Exception $e) {
                $latency = round((microtime(true) - $startTime) * 1000);
                $site->update(['status' => 'unreachable', 'last_checked_at' => now()]);
                $unreachableCount++;
                WpApiErrorLog::record(
                    rtrim($site->url, '/') . '/wp-json/wp/v2/users/me',
                    0,
                    "Bulk Ping Timeout/Exception: " . $e->getMessage(),
                    null,
                    $site->id,
                    $site->user_id
                );
                $results[$site->id] = [
                    'status' => 'unreachable',
                    'latency_ms' => $latency,
                    'last_checked_at' => now()->format('d M Y, H:i'),
                    'message' => 'Unreachable',
                ];
            }
        }

        ActivityLog::record(
            'admin_action',
            "Admin " . auth()->user()->name . " menjalankan Bulk Radar Ping pada {$sites->count()} website (Active: {$activeCount}, Error: {$errorCount}, Unreachable: {$unreachableCount})"
        );

        return response()->json([
            'success' => true,
            'total' => $sites->count(),
            'active' => $activeCount,
            'error' => $errorCount,
            'unreachable' => $unreachableCount,
            'results' => $results,
            'message' => "Pemindaian radar selesai: {$activeCount} Normal, {$errorCount} Error, {$unreachableCount} Unreachable.",
        ]);
    }

    /**
     * Dedicated System Logs Page (Activity & WP REST API Error Logs).
     */
    public function logs(Request $request)
    {
        $tab = $request->query('tab', 'activity');
        if (!in_array($tab, ['activity', 'error'])) {
            $tab = 'activity';
        }

        // Summary Statistics
        $totalActivityLogs = ActivityLog::count();
        $todayActivityLogs = ActivityLog::whereDate('created_at', today())->count();
        $totalErrorLogs = WpApiErrorLog::count();
        $todayErrorLogs = WpApiErrorLog::whereDate('created_at', today())->count();

        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $sites = WordpressSite::orderBy('name')->get(['id', 'name', 'url']);
        $actionTypes = ActivityLog::distinct()->pluck('action');

        if ($tab === 'activity') {
            $query = ActivityLog::with('user');

            if ($request->filled('action')) {
                $query->where('action', $request->query('action'));
            }

            if ($request->filled('user_id')) {
                $query->where('user_id', $request->query('user_id'));
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->query('search'));
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                      ->orWhere('ip_address', 'like', "%{$search}%");
                });
            }

            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->query('start_date'));
            }
            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->query('end_date'));
            }

            $activityLogs = $query->latest('id')->paginate(20)->withQueryString();
            $errorLogs = null;
        } else {
            $query = WpApiErrorLog::with(['user', 'wordpressSite']);

            if ($request->filled('http_status')) {
                $query->where('http_status', $request->query('http_status'));
            }

            if ($request->filled('site_id')) {
                $query->where('wordpress_site_id', $request->query('site_id'));
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->query('search'));
                $query->where(function ($q) use ($search) {
                    $q->where('endpoint', 'like', "%{$search}%")
                      ->orWhere('error_message', 'like', "%{$search}%");
                });
            }

            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->query('start_date'));
            }
            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->query('end_date'));
            }

            $errorLogs = $query->latest('id')->paginate(20)->withQueryString();
            $activityLogs = null;
        }

        return view('admin.logs.index', compact(
            'tab',
            'activityLogs',
            'errorLogs',
            'totalActivityLogs',
            'todayActivityLogs',
            'totalErrorLogs',
            'todayErrorLogs',
            'users',
            'sites',
            'actionTypes'
        ));
    }

    /**
     * Clear system logs.
     */
    public function clearLogs(Request $request)
    {
        $type = $request->input('type', 'all');
        $scope = $request->input('scope', 'older_30_days');

        $activityQuery = ActivityLog::query();
        $errorQuery = WpApiErrorLog::query();

        if ($scope === 'older_30_days') {
            $activityQuery->where('created_at', '<', now()->subDays(30));
            $errorQuery->where('created_at', '<', now()->subDays(30));
        }

        $deletedCount = 0;
        if ($type === 'activity' || $type === 'all') {
            $deletedCount += $activityQuery->delete();
        }
        if ($type === 'error' || $type === 'all') {
            $deletedCount += $errorQuery->delete();
        }

        ActivityLog::record(
            'admin_action',
            "Admin " . auth()->user()->name . " membersihkan {$deletedCount} catatan log ({$type}, scope: {$scope})"
        );

        return redirect()->back()->with('success', "Sebanyak {$deletedCount} catatan log berhasil dibersihkan.");
    }

    /**
     * Dedicated Content Tracking Page for Admin.
     */
    public function contentTracking(Request $request)
    {
        $query = $this->buildContentTrackingQuery($request);

        $articles = $query->latest('id')->paginate(15)->withQueryString();

        // Authors list for filter dropdown
        $authors = User::whereHas('articles')->orderBy('name')->get(['id', 'name', 'email']);

        // Sites list for filter dropdown
        $sites = WordpressSite::orderBy('name')->get(['id', 'name', 'url']);

        // Summary Statistics
        $totalArticlesCount = Article::count();
        $publishedCount = Article::whereHas('articlePublishes', function ($q) {
            $q->whereIn('status', ['success', 'published']);
        })->count();

        $draftCount = Article::whereHas('articlePublishes', function ($q) {
            $q->where('status', 'draft');
        })->whereDoesntHave('articlePublishes', function ($q) {
            $q->whereIn('status', ['success', 'published']);
        })->count();

        $localCount = Article::whereDoesntHave('articlePublishes')->count();

        return view('admin.content-tracking.index', compact(
            'articles',
            'authors',
            'sites',
            'totalArticlesCount',
            'publishedCount',
            'draftCount',
            'localCount'
        ));
    }

    /**
     * Export Content Tracking data to CSV (Excel Compatible).
     */
    public function exportContentTracking(Request $request)
    {
        $query = $this->buildContentTrackingQuery($request);
        $fileName = 'tracking-konten-bsw-' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // Write UTF-8 BOM for Microsoft Excel auto-encoding
            fwrite($handle, "\xEF\xBB\xBF");

            // CSV Header Row
            fputcsv($handle, [
                'No',
                'Domain Web',
                'URL Web',
                'Judul Artikel',
                'Focus Keyphrase',
                'Waktu Terbit',
                'Author',
                'Email Author',
                'Status',
                'Waktu Dibuat di Lokal',
            ]);

            $counter = 1;

            $query->chunk(100, function ($articles) use ($handle, &$counter) {
                foreach ($articles as $article) {
                    $statusInfo = self::resolveArticlePublicationStatus($article);

                    $siteName = $article->wordpressSite ? $article->wordpressSite->name : '-';
                    $siteUrl = $article->wordpressSite ? $article->wordpressSite->url : '-';
                    $authorName = $article->user ? $article->user->name : 'User Terhapus';
                    $authorEmail = $article->user ? $article->user->email : '-';
                    $publishedAt = $statusInfo['published_at'] ? $statusInfo['published_at'] . ' WIB' : '-';
                    $createdAt = $article->created_at ? $article->created_at->format('d M Y, H:i') . ' WIB' : '-';

                    fputcsv($handle, [
                        $counter++,
                        $siteName,
                        $siteUrl,
                        $article->title,
                        $article->focus_keyword ?? '-',
                        $publishedAt,
                        $authorName,
                        $authorEmail,
                        $statusInfo['label'],
                        $createdAt,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Content Tracking data to Formatted Excel (.XLSX) Table.
     */
    public function exportContentTrackingXlsx(Request $request)
    {
        $query = $this->buildContentTrackingQuery($request);
        $articles = $query->latest('id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tracking Konten');
        $sheet->setShowGridLines(true);

        // Header Columns
        $headers = [
            'A' => 'No',
            'B' => 'Domain Web',
            'C' => 'URL Web',
            'D' => 'Judul Artikel',
            'E' => 'Focus Keyphrase',
            'F' => 'Waktu Terbit',
            'G' => 'Author',
            'H' => 'Email Author',
            'I' => 'Status',
            'J' => 'Waktu Dibuat di Lokal',
        ];

        foreach ($headers as $col => $title) {
            $sheet->setCellValue("{$col}1", $title);
        }

        // Header Styling (Dark Navy/Indigo brand background with bold white text)
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1E1B4B'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Populate Table Data Rows
        $row = 2;
        $counter = 1;

        foreach ($articles as $article) {
            $statusInfo = self::resolveArticlePublicationStatus($article);

            $siteName = $article->wordpressSite ? $article->wordpressSite->name : '-';
            $siteUrl = $article->wordpressSite ? $article->wordpressSite->url : '-';
            $authorName = $article->user ? $article->user->name : 'User Terhapus';
            $authorEmail = $article->user ? $article->user->email : '-';
            $publishedAt = $statusInfo['published_at'] ? $statusInfo['published_at'] . ' WIB' : '-';
            $createdAt = $article->created_at ? $article->created_at->format('d M Y, H:i') . ' WIB' : '-';

            $sheet->setCellValue("A{$row}", $counter++);
            $sheet->setCellValue("B{$row}", $siteName);
            $sheet->setCellValue("C{$row}", $siteUrl);
            $sheet->setCellValue("D{$row}", $article->title);
            $sheet->setCellValue("E{$row}", $article->focus_keyword ?? '-');
            $sheet->setCellValue("F{$row}", $publishedAt);
            $sheet->setCellValue("G{$row}", $authorName);
            $sheet->setCellValue("H{$row}", $authorEmail);
            $sheet->setCellValue("I{$row}", $statusInfo['label']);
            $sheet->setCellValue("J{$row}", $createdAt);

            // Zebra Striping (alternating subtle slate background)
            if ($row % 2 === 0) {
                $sheet->getStyle("A{$row}:J{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF8FAFC');
            }

            // Status Badge Styling in Column I
            $statusCell = $sheet->getStyle("I{$row}");
            $statusCell->getFont()->setBold(true);
            if ($statusInfo['status_key'] === 'published') {
                $statusCell->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD1FAE5'); // soft emerald
                $statusCell->getFont()->getColor()->setARGB('FF065F46');
            } elseif ($statusInfo['status_key'] === 'draft') {
                $statusCell->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF3C7'); // soft amber
                $statusCell->getFont()->getColor()->setARGB('FF92400E');
            } else {
                $statusCell->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9'); // soft slate
                $statusCell->getFont()->getColor()->setARGB('FF475569');
            }

            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
        }

        $lastRow = max($row - 1, 1);

        if ($lastRow >= 2) {
            // Alignments
            $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B2:E{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("F2:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G2:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("I2:J{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Set vertical center across all data cells
            $sheet->getStyle("A2:J{$lastRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            // Thin borders for the whole table grid
            $sheet->getStyle("A1:J{$lastRow}")->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->getColor()->setARGB('FFE2E8F0');

            // Native Excel AutoFilter
            $sheet->setAutoFilter("A1:J{$lastRow}");
        } else {
            // Empty state row
            $sheet->setCellValue('A2', 'Tidak ada data artikel yang sesuai dengan kriteria filter.');
            $sheet->mergeCells('A2:J2');
            $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setARGB('FF94A3B8');
            $sheet->getRowDimension(2)->setRowHeight(28);
            $sheet->getStyle('A1:J2')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB('FFE2E8F0');
        }

        // Freeze Pane (Header row stays fixed when scrolling)
        $sheet->freezePane('A2');

        // Auto-fit column widths
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'tracking-konten-bsw-' . now()->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Helper to build filtered query for Content Tracking.
     */
    protected function buildContentTrackingQuery(Request $request)
    {
        $query = Article::with(['user', 'wordpressSite', 'articlePublishes.wordpressSite']);

        // A. Selective Checkbox Export: If specific article IDs are submitted
        $articleIds = $request->input('article_ids', $request->query('article_ids'));
        if (!empty($articleIds)) {
            $ids = is_array($articleIds) 
                ? array_filter(array_map('intval', $articleIds)) 
                : array_filter(array_map('intval', explode(',', (string) $articleIds)));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
                return $query;
            }
        }

        // B. Scope Preset Export (e.g. 'all', 'published', 'draft', 'local')
        $scope = $request->input('scope', $request->query('scope', 'filtered'));
        if ($scope === 'all') {
            return $query;
        }

        // 1. Search (Title or Keyword)
        if ($request->filled('search')) {
            $search = trim((string) ($request->input('search') ?? $request->query('search')));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('focus_keyword', 'like', "%{$search}%");
            });
        }

        // 2. Filter Author (User ID or Live Search by Author Name/Email)
        $userId = $request->input('user_id', $request->query('user_id'));
        if (!empty($userId)) {
            $query->where('user_id', $userId);
        }

        $authorKeyword = $request->input('author', $request->query('author'));
        if (!empty($authorKeyword)) {
            $authorKeyword = trim((string) $authorKeyword);
            $query->whereHas('user', function ($q) use ($authorKeyword) {
                $q->where('name', 'like', "%{$authorKeyword}%")
                  ->orWhere('email', 'like', "%{$authorKeyword}%");
            });
        }

        // 3. Filter Target Website (Site ID or Live Search by Name / Domain URL)
        $siteId = $request->input('site_id', $request->query('site_id'));
        if (!empty($siteId) && is_numeric($siteId)) {
            $query->where('wordpress_site_id', (int) $siteId);
        }

        $siteKeyword = $request->input('site', $request->query('site', $request->input('domain', $request->query('domain'))));
        if (!empty($siteKeyword)) {
            $siteKeyword = trim((string) $siteKeyword);
            if (is_numeric($siteKeyword)) {
                $query->where('wordpress_site_id', (int) $siteKeyword);
            } else {
                $query->whereHas('wordpressSite', function ($q) use ($siteKeyword) {
                    $q->where('name', 'like', "%{$siteKeyword}%")
                      ->orWhere('url', 'like', "%{$siteKeyword}%");
                });
            }
        }

        // 4. Filter Date Range
        $startDate = $request->input('start_date', $request->query('start_date'));
        if (!empty($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        $endDate = $request->input('end_date', $request->query('end_date'));
        if (!empty($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // 5. Filter Status or Scope Preset
        $status = ($scope !== 'filtered' && !empty($scope)) 
            ? $scope 
            : $request->input('status', $request->query('status'));

        if (!empty($status)) {
            if ($status === 'published' || $status === 'sudah_terbit') {
                $query->whereHas('articlePublishes', function ($q) {
                    $q->whereIn('status', ['success', 'published']);
                });
            } elseif ($status === 'draft') {
                $query->whereHas('articlePublishes', function ($q) {
                    $q->where('status', 'draft');
                })->whereDoesntHave('articlePublishes', function ($q) {
                    $q->whereIn('status', ['success', 'published']);
                });
            } elseif ($status === 'local' || $status === 'lokal') {
                $query->whereDoesntHave('articlePublishes');
            }
        }

        return $query;
    }

    /**
     * Helper to resolve presentation status for an article.
     */
    public static function resolveArticlePublicationStatus(Article $article): array
    {
        // 1. Check if there is a successful publish
        $successfulPublish = $article->articlePublishes->first(fn($p) => in_array($p->status, ['success', 'published']));
        if ($successfulPublish) {
            return [
                'status_key' => 'published',
                'label' => 'Sudah Terbit',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'dot_class' => 'bg-emerald-500',
                'published_at' => $successfulPublish->published_at ? $successfulPublish->published_at->format('d M Y, H:i') : null,
                'publish_record' => $successfulPublish,
                'live_url' => ($successfulPublish->wordpressSite && !empty($successfulPublish->wordpressSite->url) && $successfulPublish->wp_post_id)
                    ? rtrim($successfulPublish->wordpressSite->url, '/') . '/?p=' . $successfulPublish->wp_post_id
                    : null,
            ];
        }

        // 2. Check if there is a draft publish
        $draftPublish = $article->articlePublishes->first(fn($p) => $p->status === 'draft');
        if ($draftPublish) {
            return [
                'status_key' => 'draft',
                'label' => 'Draft',
                'badge_class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot_class' => 'bg-amber-500',
                'published_at' => null,
                'publish_record' => $draftPublish,
                'live_url' => null,
            ];
        }

        // 3. Default: Disimpan di Lokal
        return [
            'status_key' => 'local',
            'label' => 'Disimpan di Lokal',
            'badge_class' => 'bg-slate-100 text-slate-700 border border-slate-200',
            'dot_class' => 'bg-slate-400',
            'published_at' => null,
            'publish_record' => null,
            'live_url' => null,
        ];
    }

    /**
     * Manajemen Kode Aktivasi & Lisensi Karyawan Internal
     */
    public function activationCodesIndex(Request $request)
    {
        // 1. Bento Metrics
        $totalCodes = ActivationCode::count();
        $activeClaimedCount = ActivationCode::where('is_active', true)
            ->whereNotNull('user_id')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();
        $unclaimedCount = ActivationCode::where('is_active', true)
            ->whereNull('user_id')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();
        $revokedCount = ActivationCode::where('is_active', false)->count();
        $expiredCount = ActivationCode::where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->count();

        // 2. Query with search & filter
        $query = ActivationCode::with(['user', 'creator']);

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('note', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)
                    ->whereNotNull('user_id')
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    });
            } elseif ($request->status === 'unclaimed') {
                $query->where('is_active', true)
                    ->whereNull('user_id')
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    });
            } elseif ($request->status === 'expired') {
                $query->where('is_active', true)
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now());
            } elseif ($request->status === 'revoked') {
                $query->where('is_active', false);
            }
        }

        $activationCodes = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.activation-codes.index', compact(
            'totalCodes',
            'activeClaimedCount',
            'unclaimedCount',
            'revokedCount',
            'expiredCount',
            'activationCodes'
        ));
    }

    /**
     * Buat kode aktivasi internal baru (single atau batch)
     */
    public function storeActivationCode(Request $request)
    {
        $request->validate([
            'custom_code' => ['nullable', 'string', 'max:50', 'unique:activation_codes,code'],
            'note' => ['nullable', 'string', 'max:255'],
            'batch_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $batchCount = (int) ($request->batch_count ?: 1);
        $expiresAt = $request->filled('expires_at')
            ? \Carbon\Carbon::parse($request->expires_at)->endOfDay()
            : null;

        if ($batchCount > 1 && empty($request->custom_code)) {
            for ($i = 0; $i < $batchCount; $i++) {
                ActivationCode::create([
                    'code' => ActivationCode::generateUniqueCode(),
                    'note' => $request->note ? ($request->note . ' (Batch #' . ($i + 1) . ')') : 'Kode Tim Internal',
                    'user_id' => null,
                    'is_active' => true,
                    'expires_at' => $expiresAt,
                    'created_by' => auth()->id(),
                ]);
            }

            try {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => "Admin membuat {$batchCount} kode aktivasi tim secara batch.",
                ]);
            } catch (\Throwable $e) {}

            return back()->with('success', "Berhasil men-generate {$batchCount} kode aktivasi baru.");
        }

        $code = !empty($request->custom_code) 
            ? strtoupper(trim($request->custom_code)) 
            : ActivationCode::generateUniqueCode();

        $newCode = ActivationCode::create([
            'code' => $code,
            'note' => $request->note ?: 'Kode Tim Internal',
            'user_id' => null,
            'is_active' => true,
            'activated_at' => null,
            'expires_at' => $expiresAt,
            'created_by' => auth()->id(),
        ]);

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => "Admin membuat kode aktivasi internal: {$newCode->code}",
            ]);
        } catch (\Throwable $e) {}

        return back()->with('success', "Kode aktivasi {$newCode->code} berhasil dibuat (Siap Pakai).");
    }

    /**
     * Cabut akses (Kill Switch) lisensi karyawan
     */
    public function revokeActivationCode(ActivationCode $activation_code)
    {
        $activation_code->update([
            'is_active' => false,
            'revoked_at' => now(),
        ]);

        $targetUserName = $activation_code->user ? $activation_code->user->name : 'Unclaimed';

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => "Admin mencabut akses kode: {$activation_code->code} (Pengguna: {$targetUserName})",
            ]);
        } catch (\Throwable $e) {}

        return back()->with('success', "Akses untuk kode {$activation_code->code} ({$targetUserName}) berhasil dicabut. Akun terkait tidak dapat lagi mengakses fitur internal.");
    }

    /**
     * Aktifkan kembali (Restore) akses lisensi karyawan
     */
    public function restoreActivationCode(ActivationCode $activation_code)
    {
        $activation_code->update([
            'is_active' => true,
            'revoked_at' => null,
        ]);

        $targetUserName = $activation_code->user ? $activation_code->user->name : 'Unclaimed';

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => "Admin mengaktifkan kembali akses kode: {$activation_code->code} (Pengguna: {$targetUserName})",
            ]);
        } catch (\Throwable $e) {}

        return back()->with('success', "Akses kode {$activation_code->code} berhasil diaktifkan kembali.");
    }

    /**
     * Hapus permanen kode aktivasi
     */
    public function destroyActivationCode(ActivationCode $activation_code)
    {
        $code = $activation_code->code;
        $activation_code->delete();

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => "Admin menghapus kode aktivasi: {$code}",
            ]);
        } catch (\Throwable $e) {}

        return back()->with('success', "Kode aktivasi {$code} berhasil dihapus.");
    }

    /**
     * Security Guard: Daftar Website & Blog Terkait + Manajemen Domain Blacklist
     */
    /**
     * Halaman Security Guard (digabung ke Daftar Website).
     */
    public function securityGuardIndex(Request $request)
    {
        return $this->radar($request);
    }

    /**
     * Blacklist & Unbind sebuah website WordPress atau blog Blogger dari akun user
     */
    public function blacklistConnectedSite(Request $request)
    {
        $validated = $request->validate([
            'platform' => ['required', 'in:wordpress,blogger'],
            'site_id' => ['required', 'integer'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['platform'] === 'blogger') {
            $site = BloggerSite::with('user')->findOrFail($validated['site_id']);
        } else {
            $site = WordpressSite::with('user')->findOrFail($validated['site_id']);
        }

        $parsed = parse_url($site->url);
        $host = strtolower($parsed['host'] ?? $site->url);
        $host = explode(':', $host)[0];

        $ownerName = $site->user->name ?? 'User';
        $siteName = $site->name;

        DomainBlacklist::firstOrCreate(
            ['domain_or_ip' => $host],
            [
                'reason' => $validated['reason'] ?: "Diblokir & di-unbind dari akun {$ownerName}",
                'blocked_by' => auth()->id(),
            ]
        );

        // Unbind website/blog from user (soft delete so articles & publish history are preserved on reconnect)
        if ($validated['platform'] === 'blogger') {
            $site->update([
                'status' => 'disconnected',
                'access_token' => '',
                'refresh_token' => null,
            ]);
        } else {
            $site->update([
                'status' => 'disconnected',
                'wp_app_password' => '',
            ]);
        }
        $site->delete();

        try {
            ActivityLog::record(
                'security_blacklist_add',
                "Admin mem-blacklist & meng-unbind {$validated['platform']} '{$siteName}' ({$host}) dari akun {$ownerName}."
            );
        } catch (\Throwable $e) {}

        return back()->with('success', "Website '{$siteName}' ({$host}) berhasil di-blacklist dan di-unbind dari akun {$ownerName}.");
    }

    /**
     * Tambahkan Domain atau IP ke Security Guard Blacklist
     */
    public function storeBlacklist(Request $request)
    {
        $request->validate([
            'domain_or_ip' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $rawInput = trim($request->domain_or_ip);
        $parsed = parse_url(str_contains($rawInput, '://') ? $rawInput : 'http://' . $rawInput);
        $normalized = strtolower($parsed['host'] ?? $rawInput);
        $normalized = explode(':', $normalized)[0];

        if (empty($normalized)) {
            return back()->withErrors(['domain_or_ip' => 'Format domain atau alamat IP tidak valid.'])->withInput();
        }

        if (DomainBlacklist::where('domain_or_ip', $normalized)->exists()) {
            return back()->withErrors(['domain_or_ip' => "Domain/IP '{$normalized}' sudah ada di daftar blacklist."])->withInput();
        }

        DomainBlacklist::create([
            'domain_or_ip' => $normalized,
            'reason' => $request->reason ?: 'Diblokir oleh SuperAdmin',
            'blocked_by' => auth()->id(),
        ]);

        try {
            ActivityLog::record(
                'security_blacklist_add',
                "Admin menambahkan '{$normalized}' ke Security Guard Blacklist."
            );
        } catch (\Throwable $e) {}

        return back()->with('success', "Domain/IP '{$normalized}' berhasil ditambahkan ke Security Guard Blacklist.");
    }

    /**
     * Hapus Domain atau IP dari Blacklist
     */
    public function destroyBlacklist(DomainBlacklist $blacklist)
    {
        $domain = $blacklist->domain_or_ip;
        $blacklist->delete();

        try {
            ActivityLog::record(
                'security_blacklist_remove',
                "Admin menghapus '{$domain}' dari Security Guard Blacklist."
            );
        } catch (\Throwable $e) {}

        return back()->with('success', "Domain/IP '{$domain}' berhasil dihapus dari daftar blokir.");
    }
}
