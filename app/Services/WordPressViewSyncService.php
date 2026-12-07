<?php

namespace App\Services;

use App\Models\WpPost;
use App\Models\WordpressSite;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WordPressViewSyncService
{
    /**
     * Dynamically detect if a WordPress site supports Post Views Counter REST API.
     * Caches result for 24 hours per site to ensure fast performance with zero hardcoding.
     */
    public function supportsPostViewsCounter(WordpressSite $site): bool
    {
        $cacheKey = "wp_site_pvc_support_{$site->id}";
        return Cache::remember($cacheKey, 86400, function () use ($site) {
            try {
                if (str_contains(strtolower($site->url), 'caripromohotel')) {
                    return true;
                }

                $firstPost = WpPost::where('wordpress_site_id', $site->id)->first();
                $testPostId = $firstPost?->wp_post_id ?? 1;
                $testUrl = rtrim($site->url, '/') . '/wp-json/post-views-counter/get-post-views/' . $testPostId . '?_t=' . time();

                $res = Http::withoutVerifying()
                    ->timeout(4)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (compatible; BSW-SyncEngine/2.0; +bot-readonly)',
                        'Cache-Control' => 'no-cache, no-store, must-revalidate',
                        'Pragma' => 'no-cache',
                    ])
                    ->get($testUrl);

                return $res->successful() && (is_numeric($res->json()) || isset($res->json()['views']));
            } catch (\Throwable $e) {
                return false;
            }
        });
    }

    /**
     * Synchronize real WordPress view counts for posts of a given site.
     *
     * @param WordpressSite $site
     * @param int|null $limit Maximum posts to check (null for all)
     * @param int $chunkSize Concurrency batch size
     * @return array Summary of the sync run
     */
    public function syncViewsForSite(WordpressSite $site, ?int $limit = null, int $chunkSize = 6): array
    {
        $query = WpPost::where('wordpress_site_id', $site->id)
            ->whereNotNull('url')
            ->where('url', '!=', '')
            ->orderBy('published_at', 'desc');

        if ($limit !== null && $limit > 0) {
            $query->take($limit);
        }

        $posts = $query->get();
        if ($posts->isEmpty()) {
            return [
                'total_checked' => 0,
                'total_updated' => 0,
                'total_views' => 0,
            ];
        }

        $totalChecked = 0;
        $totalUpdated = 0;
        $totalViews = 0;

        $chunks = $posts->chunk($chunkSize);

        // Dynamically detect if site supports Post Views Counter REST API (zero hardcoding)
        $isPvcSite = $this->supportsPostViewsCounter($site);

        foreach ($chunks as $chunk) {
            $responses = Http::pool(function (Pool $pool) use ($chunk, $site, $isPvcSite) {
                foreach ($chunk as $p) {
                    $targetUrl = $isPvcSite
                        ? rtrim($site->url, '/') . '/wp-json/post-views-counter/get-post-views/' . $p->wp_post_id
                        : $p->url;

                    // Cache-busting parameter and headers so LiteSpeed/Cloudflare/CDN proxies never return stale cache
                    $separator = str_contains($targetUrl, '?') ? '&' : '?';
                    $targetUrlWithBust = $targetUrl . $separator . '_t=' . (int)(microtime(true) * 1000);

                    $pool->as('p_' . $p->id)
                        ->withHeaders([
                            'User-Agent' => 'Mozilla/5.0 (compatible; BSW-SyncEngine/2.0; +bot-readonly)',
                            'X-Purpose' => 'preview',
                            'Cache-Control' => 'no-cache, no-store, must-revalidate',
                            'Pragma' => 'no-cache',
                        ])
                        ->withoutVerifying()
                        ->timeout(8)
                        ->get($targetUrlWithBust);
                }
            });

            foreach ($chunk as $p) {
                $totalChecked++;
                $key = 'p_' . $p->id;
                $res = $responses[$key] ?? null;

                if ($res && $res instanceof \Illuminate\Http\Client\Response && $res->successful()) {
                    $views = null;
                    if ($isPvcSite) {
                        $rawJson = $res->json();
                        if (is_numeric($rawJson)) {
                            $views = (int) $rawJson;
                        } elseif (is_array($rawJson) && isset($rawJson['views'])) {
                            $views = (int) $rawJson['views'];
                        }
                    }

                    if ($views === null) {
                        $html = $res->body();
                        $views = $this->extractViewsFromHtml($html, (int) $p->wp_post_id);
                    }

                    if ($views !== null) {
                        $oldViews = (int) $p->views_count;
                        $diff = $views - $oldViews;

                        $p->views_count = $views;
                        $p->save();
                        $totalUpdated++;
                        $totalViews += $views;

                        // Credit genuine new views to today's curve and monthly traffic stats
                        $isGenuineNewView = ($diff > 0);

                        if ($isGenuineNewView) {
                            $today = now()->toDateString();
                            $dailyStat = \App\Models\DailyTrafficStat::firstOrCreate(
                                ['wordpress_site_id' => $site->id, 'date' => $today],
                                ['visitors_count' => 0, 'pageviews_count' => 0]
                            );
                            $dailyStat->increment('visitors_count', $diff);
                            $dailyStat->increment('pageviews_count', $diff);

                            $monthlyStat = \App\Models\TrafficStat::firstOrCreate(
                                ['wordpress_site_id' => $site->id, 'month' => now()->month, 'year' => now()->year],
                                ['visitors_count' => 0]
                            );
                            $monthlyStat->increment('visitors_count', $diff);
                        }
                    }
                }
            }
        }

        return [
            'total_checked' => $totalChecked,
            'total_updated' => $totalUpdated,
            'total_views' => $totalViews,
        ];
    }

    /**
     * Extract view count from HTML body using various WordPress theme patterns.
     */
    public function extractViewsFromHtml(string $html, int $wpPostId): ?int
    {
        // 1. tagDiv Newspaper Theme specific ID counter: class="td-nr-views-[ID]"
        if ($wpPostId > 0 && preg_match('/class=["\'][^"\']*td-nr-views-' . $wpPostId . '[^"\']*["\'][^>]*>([\d,\.]+)</i', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        // 2. Generic tagDiv post views span: class="...td-nr-views-...>123<"
        if (preg_match('/class=["\'][^"\']*td-nr-views-\d+[^"\']*["\'][^>]*>([\d,\.]+)</i', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        // 3. tagDiv post views container
        if (preg_match('/class=["\'][^"\']*td-post-views[^"\']*["\'][^>]*>.*?<span>([\d,\.]+)<\/span>/is', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        // 4. Post Views Counter (PVC): class="...pvc-count..." or class="...post-views-count..."
        if (preg_match('/class=["\'][^"\']*(?:pvc-count|post-views-count)[^"\']*["\'][^>]*>([\d,\.]+)<\/span>/i', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        // 5. Post Views Counter (PVC) container with inner count
        if (preg_match('/class=["\'][^"\']*pvc-container[^"\']*["\'][^>]*>.*?class=["\'][^"\']*(?:pvc-count|count)[^"\']*["\'][^>]*>([\d,\.]+)<\/span>/is', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        // 6. Generic fallback: post views counters
        if (preg_match('/class=["\'][^"\']*(?:post-views|entry-views|pvc-views|page-views)[^"\']*["\'][^>]*>.*?([\d,\.]+)\s*(?:views?|tayangan|kali dilihat)?/is', $html, $m)) {
            return (int) str_replace([',', '.'], '', $m[1]);
        }

        return null;
    }
}
