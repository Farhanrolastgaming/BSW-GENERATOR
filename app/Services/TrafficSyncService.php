<?php

namespace App\Services;

use App\Models\BloggerSite;
use App\Models\DailyTrafficStat;
use App\Models\TrafficStat;
use App\Models\WordpressSite;
use App\Models\WpPost;
use Illuminate\Support\Collection;

class TrafficSyncService
{
    /**
     * Normalize a website URL for cross-account domain/path matching.
     */
    public static function normalizeSiteUrl(?string $url): string
    {
        $clean = trim((string) $url);
        if ($clean === '') {
            return '';
        }

        $clean = (string) preg_replace('#^https?://(www\.)?#i', '', $clean);
        return rtrim(strtolower($clean), '/');
    }

    /**
     * Find peer WordPress sites sharing the same normalized URL.
     */
    public function findWordpressPeers(WordpressSite $site, bool $onlyActive = true, bool $includeSelf = true): Collection
    {
        $targetNorm = self::normalizeSiteUrl($site->url);
        if ($targetNorm === '') {
            return $onlyActive && $site->trashed() ? collect() : collect([$site]);
        }

        $query = $onlyActive ? WordpressSite::query() : WordpressSite::withTrashed();

        return $query->get()
            ->filter(function (WordpressSite $candidate) use ($targetNorm, $site, $includeSelf) {
                if (!$includeSelf && $candidate->id === $site->id) {
                    return false;
                }
                return self::normalizeSiteUrl($candidate->url) === $targetNorm;
            })
            ->values();
    }

    /**
     * Find peer Blogger sites sharing the same blog_id or normalized URL.
     */
    public function findBloggerPeers(BloggerSite $site, bool $onlyActive = true, bool $includeSelf = true): Collection
    {
        $targetNorm = self::normalizeSiteUrl($site->url);
        $query = $onlyActive ? BloggerSite::query() : BloggerSite::withTrashed();

        return $query->get()
            ->filter(function (BloggerSite $candidate) use ($targetNorm, $site, $includeSelf) {
                if (!$includeSelf && $candidate->id === $site->id) {
                    return false;
                }
                if (!empty($site->blog_id) && !empty($candidate->blog_id) && $candidate->blog_id === $site->blog_id) {
                    return true;
                }
                return $targetNorm !== '' && self::normalizeSiteUrl($candidate->url) === $targetNorm;
            })
            ->values();
    }

    /**
     * Record a real visit and broadcast it to all active sites sharing the same domain/blog.
     *
     * @return array{site: WordpressSite|BloggerSite, siteColumn: string, stat: DailyTrafficStat}|null
     */
    public function recordVisitForTarget(
        WordpressSite|BloggerSite $originSite,
        bool $isBlogger,
        ?string $visitedUrl = null,
        ?string $visitedPath = null
    ): ?array {
        $siteColumn = $isBlogger ? 'blogger_site_id' : 'wordpress_site_id';
        $activePeers = $isBlogger
            ? $this->findBloggerPeers($originSite, true, true)
            : $this->findWordpressPeers($originSite, true, true);

        if ($activePeers->isEmpty()) {
            return null;
        }

        $today = now()->toDateString();
        $month = now()->month;
        $year = now()->year;

        $primaryResult = null;

        foreach ($activePeers as $peer) {
            $stat = DailyTrafficStat::where($siteColumn, $peer->id)
                ->whereDate('date', $today)
                ->first();

            if (!$stat) {
                $stat = DailyTrafficStat::create([
                    $siteColumn => $peer->id,
                    'date' => $today,
                    'visitors_count' => 0,
                    'pageviews_count' => 0,
                ]);
            }
            $stat->increment('visitors_count');
            $stat->increment('pageviews_count');

            $monthly = TrafficStat::firstOrCreate(
                [$siteColumn => $peer->id, 'month' => $month, 'year' => $year],
                ['visitors_count' => 0]
            );
            $monthly->increment('visitors_count');

            if ($visitedUrl || $visitedPath) {
                $postQuery = WpPost::where($siteColumn, $peer->id);
                if ($visitedUrl) {
                    $postQuery->where(function ($q) use ($visitedUrl) {
                        $q->where('url', $visitedUrl)
                            ->orWhere('url', rtrim($visitedUrl, '/') . '/')
                            ->orWhere('url', rtrim($visitedUrl, '/'));
                    });
                } elseif ($visitedPath && $visitedPath !== '/') {
                    $trimmedPath = trim($visitedPath, '/');
                    $postQuery->where('url', 'LIKE', '%' . $trimmedPath . '%');
                }
                $postQuery->increment('views_count');
            }

            if ($primaryResult === null || $peer->id === $originSite->id) {
                $primaryResult = [
                    'site' => $peer,
                    'siteColumn' => $siteColumn,
                    'stat' => $stat,
                ];
            }
        }

        return $primaryResult;
    }

    /**
     * Copy/merge existing daily and monthly traffic history from peer sites into the target site.
     */
    public function syncHistoryFromPeers(WordpressSite|BloggerSite $targetSite, bool $isBlogger = false): void
    {
        $siteColumn = $isBlogger ? 'blogger_site_id' : 'wordpress_site_id';
        $peers = $isBlogger
            ? $this->findBloggerPeers($targetSite, false, false)
            : $this->findWordpressPeers($targetSite, false, false);

        if ($peers->isEmpty()) {
            return;
        }

        $peerIds = $peers->pluck('id')->all();

        $dailyRows = DailyTrafficStat::whereIn($siteColumn, $peerIds)
            ->selectRaw('date, MAX(visitors_count) as max_visitors, MAX(pageviews_count) as max_pageviews')
            ->groupBy('date')
            ->get();

        foreach ($dailyRows as $row) {
            $existing = DailyTrafficStat::where($siteColumn, $targetSite->id)
                ->whereDate('date', $row->date)
                ->first();

            if (!$existing) {
                DailyTrafficStat::create([
                    $siteColumn => $targetSite->id,
                    'date' => $row->date,
                    'visitors_count' => (int) $row->max_visitors,
                    'pageviews_count' => (int) $row->max_pageviews,
                ]);
            } elseif ((int) $row->max_visitors > $existing->visitors_count || (int) $row->max_pageviews > $existing->pageviews_count) {
                $existing->update([
                    'visitors_count' => max($existing->visitors_count, (int) $row->max_visitors),
                    'pageviews_count' => max($existing->pageviews_count, (int) $row->max_pageviews),
                ]);
            }
        }

        $monthlyRows = TrafficStat::whereIn($siteColumn, $peerIds)
            ->selectRaw('month, year, MAX(visitors_count) as max_visitors')
            ->groupBy('month', 'year')
            ->get();

        foreach ($monthlyRows as $row) {
            $existing = TrafficStat::where($siteColumn, $targetSite->id)
                ->where('month', $row->month)
                ->where('year', $row->year)
                ->first();

            if (!$existing) {
                TrafficStat::create([
                    $siteColumn => $targetSite->id,
                    'month' => (int) $row->month,
                    'year' => (int) $row->year,
                    'visitors_count' => (int) $row->max_visitors,
                ]);
            } elseif ((int) $row->max_visitors > $existing->visitors_count) {
                $existing->update([
                    'visitors_count' => (int) $row->max_visitors,
                ]);
            }
        }
    }

    /**
     * Synchronize traffic history across all active sites sharing duplicate domains/blogs.
     */
    public function syncAllDuplicateDomains(): int
    {
        $syncedCount = 0;

        $wpGroups = WordpressSite::query()->get()
            ->groupBy(fn (WordpressSite $site) => self::normalizeSiteUrl($site->url))
            ->filter(fn (Collection $group, string $key) => $key !== '' && $group->count() > 1);

        foreach ($wpGroups as $group) {
            foreach ($group as $site) {
                $this->syncHistoryFromPeers($site, false);
                $syncedCount++;
            }
        }

        $bloggerGroups = BloggerSite::query()->get()
            ->groupBy(fn (BloggerSite $site) => !empty($site->blog_id) ? 'id:' . $site->blog_id : 'url:' . self::normalizeSiteUrl($site->url))
            ->filter(fn (Collection $group) => $group->count() > 1);

        foreach ($bloggerGroups as $group) {
            foreach ($group as $site) {
                $this->syncHistoryFromPeers($site, true);
                $syncedCount++;
            }
        }

        return $syncedCount;
    }
}
