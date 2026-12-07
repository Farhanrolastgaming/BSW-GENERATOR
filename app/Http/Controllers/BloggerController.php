<?php

namespace App\Http\Controllers;

use App\Models\BloggerSite;
use App\Services\BloggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BloggerController extends Controller
{
    protected BloggerService $bloggerService;

    public function __construct(BloggerService $bloggerService)
    {
        $this->bloggerService = $bloggerService;
    }

    /**
     * Alihkan pengguna ke Google OAuth untuk izin akses Blogger
     */
    public function redirectToGoogle(Request $request)
    {
        if (! $this->bloggerService->isConfigured()) {
            return redirect()->route('wordpress-sites.index')->with('warning', 
                'Kredensial Google Blogger API belum dikonfigurasi di file .env. Pastikan GOOGLE_BLOGGER_CLIENT_ID dan GOOGLE_BLOGGER_CLIENT_SECRET sudah terisi.'
            );
        }

        $stateToken = Str::random(40);
        Cache::put("blogger_oauth_state_{$stateToken}", [
            'user_id' => Auth::id(),
            'origin' => $request->getSchemeAndHttpHost(),
        ], now()->addMinutes(10));

        return redirect()->away($this->bloggerService->getAuthUrl($stateToken));
    }

    /**
     * Tangani pengalihan balik (callback) dari Google OAuth
     */
    public function handleCallback(Request $request)
    {
        $stateData = $request->filled('state')
            ? Cache::pull('blogger_oauth_state_' . $request->query('state'))
            : null;

        $userId = Auth::id() ?? ($stateData['user_id'] ?? null);
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Sesi login tidak ditemukan. Silakan login terlebih dahulu sebelum menyambungkan Blogger.');
        }

        if (! Auth::check()) {
            Auth::loginUsingId($userId);
        }

        $origin = $stateData['origin'] ?? null;
        $redirectTarget = ($origin && $origin !== $request->getSchemeAndHttpHost())
            ? rtrim($origin, '/') . '/wordpress-sites'
            : route('wordpress-sites.index');

        if ($request->filled('error')) {
            return redirect()->to($redirectTarget)->with('error', 
                'Otorisasi Google dibatalkan: ' . $request->query('error_description', $request->query('error'))
            );
        }

        if (! $request->filled('code')) {
            return redirect()->to($redirectTarget)->with('error', 'Kode otentikasi Google tidak ditemukan.');
        }

        try {
            $tokens = $this->bloggerService->exchangeCodeForTokens($request->code);
            $accessToken = $tokens['access_token'];
            $refreshToken = $tokens['refresh_token'] ?? null;
            $expiresIn = $tokens['expires_in'] ?? 3600;

            $userEmail = $this->bloggerService->getUserEmail($accessToken);
            $blogs = $this->bloggerService->fetchUserBlogs($accessToken);

            if (empty($blogs)) {
                return redirect()->to($redirectTarget)->with('warning', 
                    "Akun Google Anda ({$userEmail}) berhasil terhubung, namun belum memiliki blog di Blogger. Silakan buat blog terlebih dahulu di blogger.com lalu sambungkan kembali."
                );
            }

            $connectedCount = 0;
            $blockedCount = 0;

            foreach ($blogs as $blog) {
                $blogUrl = $blog['url'] ?? '';
                if (!empty($blogUrl) && \App\Models\DomainBlacklist::isBlocked($blogUrl)) {
                    $blockedCount++;
                    try {
                        \App\Models\ActivityLog::record(
                            'security_block',
                            "Percobaan menghubungkan blog Blogger terblokir: {$blogUrl}"
                        );
                    } catch (\Throwable $e) {}
                    continue;
                }

                $blogId = (string) $blog['id'];
                
                // Cari (termasuk yang pernah di-unbind/soft-delete) atau buat data blog di database
                $existing = BloggerSite::withTrashed()
                    ->where('user_id', $userId)
                    ->where('blog_id', $blogId)
                    ->first();

                $saveData = [
                    'name' => $blog['name'] ?? 'Blogger Blog',
                    'url' => $blog['url'] ?? '',
                    'google_account_email' => $userEmail,
                    'access_token' => $accessToken,
                    'token_expires_at' => now()->addSeconds($expiresIn),
                    'status' => 'active',
                    'posts_count' => $blog['posts']['totalItems'] ?? 0,
                ];

                // Jika Google mengirim refresh_token baru, simpan
                if ($refreshToken) {
                    $saveData['refresh_token'] = $refreshToken;
                }

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    $existing->update($saveData);
                    $bloggerSite = $existing;
                } else {
                    $saveData['user_id'] = $userId;
                    $saveData['blog_id'] = $blogId;
                    if (!isset($saveData['refresh_token'])) {
                        $saveData['refresh_token'] = $refreshToken;
                    }
                    $bloggerSite = BloggerSite::create($saveData);
                }

                app(\App\Services\TrafficSyncService::class)->syncHistoryFromPeers($bloggerSite, true);

                $connectedCount++;
            }

            if ($connectedCount === 0 && $blockedCount > 0) {
                return redirect()->to($redirectTarget)->with('error',
                    'Blog Google Blogger Anda diblokir oleh Security Guard platform dan tidak dapat dihubungkan.'
                );
            }

            return redirect()->to($redirectTarget)->with('success', 
                "Berhasil menyambungkan {$connectedCount} blog Blogger dari akun Google ({$userEmail})!"
            );
        } catch (\Throwable $e) {
            return redirect()->to($redirectTarget)->with('error', 
                'Gagal menyambungkan akun Blogger: ' . $e->getMessage()
            );
        }
    }

    /**
     * Uji koneksi & sinkronisasi data blog dari Google
     */
    public function sync(BloggerSite $blogger_site)
    {
        if ($blogger_site->user_id !== Auth::id()) {
            abort(403);
        }

        $result = $this->bloggerService->syncBlog($blogger_site);

        if ($result['status'] === 'success') {
            return back()->with('success', "Data blog {$blogger_site->name} berhasil diperbarui langsung dari Blogger!");
        }

        return back()->with('error', "Gagal sinkronisasi data blog: " . ($result['message'] ?? 'Unknown error'));
    }

    /**
     * Putuskan koneksi blog Blogger
     */
    public function destroy(BloggerSite $blogger_site)
    {
        if ($blogger_site->user_id !== Auth::id()) {
            abort(403);
        }

        $name = $blogger_site->name;
        $blogger_site->update([
            'status' => 'disconnected',
            'access_token' => '',
            'refresh_token' => null,
        ]);
        $blogger_site->delete();

        return back()->with('success', "Koneksi blog Blogger '{$name}' berhasil diputuskan.");
    }

    /**
     * Tampilkan analisis artikel & performa SEO untuk blog Google Blogger.
     */
    public function analytics(BloggerSite $blogger_site)
    {
        if ($blogger_site->user_id !== Auth::id()) {
            abort(403);
        }

        $forceRefresh = request()->boolean('refresh');
        $cacheKey = "blogger_site_analytics_{$blogger_site->id}";

        if ($forceRefresh) {
            \Illuminate\Support\Facades\Cache::forget($cacheKey);
        }

        $analyticsData = \Illuminate\Support\Facades\Cache::remember($cacheKey, 600, function () use ($blogger_site) {
            $result = $this->bloggerService->getPublishedPostsWithAnalytics($blogger_site, 25);
            $posts = $result['posts'] ?? [];
            $errorMessage = ($result['status'] ?? '') === 'error' ? ($result['message'] ?? null) : null;

            $totalViews = array_sum(array_column(array_column($posts, 'analytics'), 'views'));
            $totalShares = array_sum(array_column(array_column($posts, 'analytics'), 'shares'));
            $totalComments = array_sum(array_column(array_column($posts, 'analytics'), 'comments'));
            $avgSeoScore = count($posts) > 0
                ? (int) round(array_sum(array_column(array_column($posts, 'analytics'), 'seo_score')) / count($posts))
                : 0;

            return [
                'posts' => $posts,
                'stats' => [
                    'total_posts' => count($posts),
                    'total_views' => $totalViews,
                    'total_shares' => $totalShares,
                    'total_comments' => $totalComments,
                    'avg_seo_score' => $avgSeoScore,
                ],
                'errorMessage' => $errorMessage,
                'cached_at' => now()->toIso8601String(),
            ];
        });

        $wordpressSite = $blogger_site;
        $isBlogger = true;
        $posts = $analyticsData['posts'] ?? [];
        $stats = $analyticsData['stats'] ?? [];
        $errorMessage = $analyticsData['errorMessage'] ?? null;
        $isCached = !$forceRefresh && isset($analyticsData['cached_at']);

        $sortedPosts = collect($posts)->sortByDesc(fn($p) => (int) ($p['analytics']['comments'] ?? 0))->values();
        $top1Trending = $sortedPosts->get(0);
        $top2Trending = $sortedPosts->get(1);
        $top3Trending = $sortedPosts->get(2);

        return view('wordpress-sites.analytics', compact(
            'wordpressSite',
            'isBlogger',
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
}
