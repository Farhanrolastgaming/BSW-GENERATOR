<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WordpressSite;
use App\Models\BloggerSite;
use App\Services\WordPressService;
use App\Services\BloggerService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WordpressSiteController extends Controller
{
    protected $wpService;

    public function __construct(WordPressService $wpService)
    {
        $this->wpService = $wpService;
    }

    public function index()
    {
        $userId = auth()->id();

        $wpSites = WordpressSite::where('user_id', $userId)
            ->withCount('articlePublishes')
            ->latest()
            ->get();

        $bloggerSites = BloggerSite::where('user_id', $userId)
            ->withCount('articlePublishes')
            ->latest()
            ->get();

        $isBloggerConfigured = app(BloggerService::class)->isConfigured();

        return view('wordpress-sites.index', [
            'sites' => $wpSites,
            'wpSites' => $wpSites,
            'bloggerSites' => $bloggerSites,
            'totalSitesCount' => $wpSites->count() + $bloggerSites->count(),
            'totalPublishesCount' => $wpSites->sum('article_publishes_count') + $bloggerSites->sum('article_publishes_count'),
            'isBloggerConfigured' => $isBloggerConfigured,
        ]);
    }

    public function create()
    {
        // Check limit before showing form
        $count = WordpressSite::where('user_id', auth()->id())->count();
        if ($count >= 10) {
            return redirect()->route('wordpress-sites.index')
                ->with('error', 'Anda telah mencapai batas maksimal 10 website.');
        }
        return view('wordpress-sites.create');
    }

    public function store(Request $request)
    {
        // Check limit
        $count = WordpressSite::where('user_id', auth()->id())->count();
        if ($count >= 10) {
            return back()->with('error', 'Anda telah mencapai batas maksimal 10 website.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'wp_username' => 'required|string|max:255',
            'wp_app_password' => 'required|string',
        ]);

        if (\App\Models\DomainBlacklist::isBlocked($validated['url'])) {
            \App\Models\ActivityLog::record(
                'security_block',
                "Percobaan menghubungkan domain/IP terblokir: {$validated['url']}"
            );
            return back()->withInput()->withErrors([
                'url' => 'Domain atau alamat IP ini diblokir oleh Security Guard (Blacklist / Proteksi SSRF).',
            ]);
        }

        // Test connection before saving
        $result = $this->wpService->testConnection(
            $validated['url'],
            $validated['wp_username'],
            $validated['wp_app_password']
        );

        $status = $result['status'] === 'success' ? 'active' : 'invalid';

        $normalizeUrl = fn (string $u) => rtrim(strtolower((string) preg_replace('#^https?://(www\.)?#i', '', trim($u))), '/');
        $targetNorm = $normalizeUrl($validated['url']);

        $trashedSite = WordpressSite::onlyTrashed()
            ->where('user_id', auth()->id())
            ->get()
            ->first(fn ($s) => $normalizeUrl((string) $s->url) === $targetNorm);

        if ($trashedSite) {
            $trashedSite->restore();
            $trashedSite->update([
                'name' => $validated['name'],
                'url' => $validated['url'],
                'wp_username' => $validated['wp_username'],
                'wp_app_password' => Crypt::encryptString($validated['wp_app_password']),
                'status' => $status,
            ]);
            $site = $trashedSite;
        } else {
            $site = WordpressSite::create([
                'user_id' => auth()->id(),
                'name' => $validated['name'],
                'url' => $validated['url'],
                'wp_username' => $validated['wp_username'],
                'wp_app_password' => Crypt::encryptString($validated['wp_app_password']),
                'status' => $status,
            ]);
        }

        app(\App\Services\TrafficSyncService::class)->syncHistoryFromPeers($site, false);

        // Auto-install Post Views Counter plugin + initial onboarding sync for active websites
        $pluginNote = '';
        if ($status === 'active' && !app()->environment('testing')) {
            try {
                $pluginRes = $this->wpService->ensurePluginInstalledAndActive(
                    $site->url,
                    $site->wp_username,
                    $validated['wp_app_password']
                );
                if ($pluginRes['ok']) {
                    \Illuminate\Support\Facades\Cache::forget("wp_site_pvc_support_{$site->id}");
                    if (in_array($pluginRes['state'], ['installed', 'activated'], true)) {
                        $pluginNote = ' ' . $pluginRes['message'];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Auto plugin install skipped for site {$site->id}: " . $e->getMessage());
            }

            try {
                $this->wpService->initialOnboardingSync($site);
            } catch (\Throwable $e) {
                Log::warning("Initial onboarding sync skipped for site {$site->id}: " . $e->getMessage());
            }
        }

        \App\Models\ActivityLog::record(
            'site_create', 
            "Menghubungkan website WordPress: {$site->name} ({$site->url}) - Status: {$status}"
        );

        if ($result['status'] !== 'success') {
            \App\Models\WpApiErrorLog::record(
                rtrim($site->url, '/') . '/wp-json/wp/v2/users/me',
                $result['http_status'] ?? 0,
                "Test Connection Gagal: " . ($result['message'] ?? 'Unknown Error'),
                json_encode($result),
                $site->id,
                auth()->id()
            );
        }

        $messageType = $result['status'] === 'success' ? 'success' : 'warning';
        $message = $result['status'] === 'success' 
            ? 'Website berhasil ditambahkan dan koneksi sukses.' . $pluginNote
            : 'Website disimpan, namun: ' . $result['message'];

        return redirect()->route('wordpress-sites.index')->with($messageType, $message);
    }

    public function edit(WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            abort(403);
        }
        return view('wordpress-sites.edit', compact('wordpressSite'));
    }

    public function update(Request $request, WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'wp_username' => 'required|string|max:255',
            'wp_app_password' => 'nullable|string',
        ]);

        if (\App\Models\DomainBlacklist::isBlocked($validated['url'])) {
            \App\Models\ActivityLog::record(
                'security_block',
                "Percobaan memperbarui ke domain/IP terblokir: {$validated['url']}"
            );
            return back()->withInput()->withErrors([
                'url' => 'Domain atau alamat IP ini diblokir oleh Security Guard (Blacklist / Proteksi SSRF).',
            ]);
        }

        $passwordToTest = $validated['wp_app_password'] 
            ?: Crypt::decryptString($wordpressSite->wp_app_password);

        $result = $this->wpService->testConnection(
            $validated['url'],
            $validated['wp_username'],
            $passwordToTest
        );

        $status = $result['status'] === 'success' ? 'active' : 'invalid';

        $updateData = [
            'name' => $validated['name'],
            'url' => $validated['url'],
            'wp_username' => $validated['wp_username'],
            'status' => $status,
        ];

        if ($validated['wp_app_password']) {
            $updateData['wp_app_password'] = Crypt::encryptString($validated['wp_app_password']);
        }

        $wordpressSite->update($updateData);

        $messageType = $result['status'] === 'success' ? 'success' : 'warning';
        return redirect()->route('wordpress-sites.index')
            ->with($messageType, 'Website diperbarui. Status koneksi: ' . $result['message']);
    }

    public function destroy(WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            abort(403);
        }
        
        $siteName = $wordpressSite->name;
        $siteUrl = $wordpressSite->url;
        $wordpressSite->update([
            'status' => 'disconnected',
            'wp_app_password' => '',
        ]);
        $wordpressSite->delete();

        \App\Models\ActivityLog::record(
            'site_delete', 
            "Menghapus website WordPress: {$siteName} ({$siteUrl})"
        );

        return redirect()->route('wordpress-sites.index')->with('success', 'Website berhasil dihapus.');
    }

    public function testConnection(WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            abort(403);
        }

        $result = $this->wpService->testConnection(
            $wordpressSite->url,
            $wordpressSite->wp_username,
            Crypt::decryptString($wordpressSite->wp_app_password)
        );

        $status = $result['status'] === 'success' ? 'active' : 'invalid';
        $wordpressSite->update(['status' => $status]);

        if ($result['status'] === 'success') {
            return back()->with('success', 'Koneksi Berhasil!');
        } else {
            \App\Models\WpApiErrorLog::record(
                rtrim($wordpressSite->url, '/') . '/wp-json/wp/v2/users/me',
                $result['http_status'] ?? 0,
                "Test Connection Manual Gagal: " . ($result['message'] ?? 'Unknown Error'),
                json_encode($result),
                $wordpressSite->id,
                auth()->id()
            );

            return back()->with('error', 'Koneksi Gagal: ' . $result['message']);
        }
    }

    /**
     * Install & activate Post Views Counter plugin on a connected WordPress site.
     */
    public function installViewsPlugin(WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $res = $this->wpService->ensurePluginInstalledAndActive(
            $wordpressSite->url,
            $wordpressSite->wp_username,
            $wordpressSite->decrypted_password
        );

        if ($res['ok']) {
            \Illuminate\Support\Facades\Cache::forget("wp_site_pvc_support_{$wordpressSite->id}");
            return back()->with('success', $res['message']);
        }

        return back()->with('error', $res['message']);
    }

    /**
     * Show list of connected WordPress & Google Blogger sites for analytics.
     */
    public function analyticsIndex()
    {
        $sites = WordpressSite::where('user_id', auth()->id())
            ->withCount('articlePublishes')
            ->latest()
            ->get();

        $bloggerSites = \App\Models\BloggerSite::where('user_id', auth()->id())
            ->withCount('articlePublishes')
            ->latest()
            ->get();

        return view('wordpress-sites.analytics-index', compact('sites', 'bloggerSites'));
    }

    /**
     * Show published posts and performance analytics for a specific WordPress site.
     */
    public function analytics(WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            abort(403);
        }

        $forceRefresh = request()->boolean('refresh');
        $cacheKey = "wp_site_analytics_{$wordpressSite->id}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        // Auto-healing: If site has no posts yet, run initial onboarding sync automatically
        if ($wordpressSite->wpPosts()->count() === 0 && !app()->environment('testing')) {
            try {
                $this->wpService->initialOnboardingSync($wordpressSite);
            } catch (\Throwable $e) {
                Log::warning("Initial onboarding sync skipped for analytics site {$wordpressSite->id}: " . $e->getMessage());
            }
        }

        // Sync views only when user explicitly clicks Refresh (?refresh=1); otherwise run in background after response
        if ($forceRefresh && !app()->environment('testing')) {
            try {
                $viewSyncService = app(\App\Services\WordPressViewSyncService::class);
                $syncLimit = $wordpressSite->wpPosts()->count() <= 40 ? null : 25;
                $viewSyncService->syncViewsForSite($wordpressSite, $syncLimit, 8);
            } catch (\Throwable $e) {
                Log::warning("Fast auto-sync views skipped for analytics site {$wordpressSite->id}: " . $e->getMessage());
            }
        }

        // Cache analytics data for 15 minutes to ensure instant subsequent page loads
        $analyticsData = Cache::remember($cacheKey, 900, function () use ($wordpressSite) {
            $password = Crypt::decryptString($wordpressSite->wp_app_password);

            $result = $this->wpService->getPublishedPostsWithAnalytics(
                $wordpressSite->url,
                $wordpressSite->wp_username,
                $password,
                25,
                $wordpressSite->id
            );

            $posts = $result['posts'] ?? [];
            $errorMessage = $result['status'] === 'error' ? $result['message'] : null;

            // Calculate aggregate statistics
            $totalViews = array_sum(array_column(array_column($posts, 'analytics'), 'views'));
            $totalShares = array_sum(array_column(array_column($posts, 'analytics'), 'shares'));
            $totalComments = array_sum(array_column(array_column($posts, 'analytics'), 'comments'));
            $avgSeoScore = count($posts) > 0 ? (int) round(array_sum(array_column(array_column($posts, 'analytics'), 'seo_score')) / count($posts)) : 0;

            $stats = [
                'total_posts' => count($posts),
                'total_views' => $totalViews,
                'total_shares' => $totalShares,
                'total_comments' => $totalComments,
                'avg_seo_score' => $avgSeoScore,
            ];

            return [
                'posts' => $posts,
                'stats' => $stats,
                'errorMessage' => $errorMessage,
                'cached_at' => now()->toIso8601String(),
            ];
        });

        $posts = $analyticsData['posts'] ?? [];
        $stats = $analyticsData['stats'] ?? [];
        $errorMessage = $analyticsData['errorMessage'] ?? null;
        $isCached = !$forceRefresh && isset($analyticsData['cached_at']);

        // Prepare Top Trending Posts sorted by views count
        $sortedPosts = collect($posts)->sortByDesc(fn($p) => (int) ($p['analytics']['views'] ?? 0))->values();
        $top1Trending = $sortedPosts->get(0);
        $top2Trending = $sortedPosts->get(1);
        $top3Trending = $sortedPosts->get(2);

        return view('wordpress-sites.analytics', compact(
            'wordpressSite', 
            'posts', 
            'stats', 
            'errorMessage',
            'sortedPosts',
            'top1Trending',
            'top2Trending',
            'top3Trending',
            'isCached'
        ));
    }

    /**
     * Get media library images from WordPress for modal picker.
     */
    public function mediaLibrary(Request $request, WordpressSite $wordpressSite)
    {
        if ($wordpressSite->user_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = min(60, max(6, (int) $request->input('per_page', 30)));
        $search = $request->input('search');
        $forceRefresh = $request->boolean('refresh');

        $result = $this->wpService->getMediaLibrary($wordpressSite, $page, $perPage, $search, $forceRefresh);

        return response()->json($result);
    }
}
