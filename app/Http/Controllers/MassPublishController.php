<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\WordpressSite;
use App\Models\BloggerSite;
use App\Models\ArticlePublish;
use App\Services\WordPressService;
use App\Services\BloggerService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MassPublishController extends Controller
{
    /**
     * Show the mass publish form for an article.
     */
    public function create(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        $article->load(['wordpressSite', 'bloggerSite']);

        $sites = WordpressSite::where('user_id', auth()->id())
            ->where('status', 'active')
            ->get();

        $bloggerSites = BloggerSite::where('user_id', auth()->id())
            ->where('status', 'active')
            ->get();
            
        $existingPublishes = ArticlePublish::where('article_id', $article->id)
            ->where('platform', 'wordpress')
            ->get()
            ->keyBy('wordpress_site_id');

        $existingBloggerPublishes = ArticlePublish::where('article_id', $article->id)
            ->where('platform', 'blogger')
            ->get()
            ->keyBy('blogger_site_id');

        $targetSite = $article->wordpressSite ?? ($article->wordpress_site_id ? $sites->firstWhere('id', $article->wordpress_site_id) : $sites->first());
        $targetBloggerSite = $article->bloggerSite ?? ($article->blogger_site_id ? $bloggerSites->firstWhere('id', $article->blogger_site_id) : $bloggerSites->first());

        return view('mass-publish.create', compact('article', 'sites', 'bloggerSites', 'existingPublishes', 'existingBloggerPublishes', 'targetSite', 'targetBloggerSite'));
    }

    /**
     * Execute mass publish.
     */
    public function publish(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'site_ids' => 'nullable|array',
            'site_ids.*' => 'exists:wordpress_sites,id',
            'blogger_site_ids' => 'nullable|array',
            'blogger_site_ids.*' => 'exists:blogger_sites,id',
            'publish_mode' => 'required|in:draft,publish,future',
            'scheduled_at' => 'nullable|required_if:publish_mode,future|date|after:now',
        ]);

        $hasWp = !empty($validated['site_ids']);
        $hasBlogger = !empty($validated['blogger_site_ids']);

        if (!$hasWp && !$hasBlogger) {
            return back()->with('error', 'Pilih minimal satu website WordPress atau blog Blogger untuk dipublikasikan.');
        }

        // 1. Publikasi ke WordPress
        if ($hasWp) {
            $sites = WordpressSite::whereIn('id', $validated['site_ids'])
                ->where('user_id', auth()->id())
                ->get();

            foreach ($sites as $site) {
                // Check for existing publish record
                $existingPublish = ArticlePublish::where('article_id', $article->id)
                    ->where('wordpress_site_id', $site->id)
                    ->first();

                // Create or update the publish record to processing
                $publishRecord = ArticlePublish::updateOrCreate(
                    [
                        'article_id' => $article->id,
                        'wordpress_site_id' => $site->id,
                    ],
                    [
                        'platform' => 'wordpress',
                        'status' => 'processing',
                        'publish_mode' => $validated['publish_mode'],
                        'error_message' => null,
                    ]
                );

                try {
                    $existingPostId = $existingPublish?->wp_post_id;
                    $result = $this->publishToSite($article, $site, $validated['publish_mode'], $validated['scheduled_at'] ?? null, $existingPostId);

                    $publishRecord->update([
                        'wp_post_id' => $result['post_id'] ?? null,
                        'status' => 'success',
                        'published_at' => now(),
                    ]);

                    // Immediately register or update WpPost for real-time view tracking
                    if (!empty($result['post_id']) && !empty($result['link'])) {
                        \App\Models\WpPost::updateOrCreate(
                            [
                                'wordpress_site_id' => $site->id,
                                'wp_post_id' => $result['post_id'],
                            ],
                            [
                                'title' => $article->title,
                                'url' => $result['link'],
                                'seo_title' => $article->meta_title ?? $article->title,
                                'meta_desc' => $article->meta_description ?? null,
                                'views_count' => 0,
                                'published_at' => now(),
                            ]
                        );
                    }

                    \App\Models\ActivityLog::record(
                        'mass_publish',
                        "Menerbitkan artikel '{$article->title}' ke website '{$site->name}' (Mode: {$validated['publish_mode']})"
                    );
                } catch (\Exception $e) {
                    Log::error("Mass publish failed for site {$site->id}: " . $e->getMessage());
                    
                    $publishRecord->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

                    \App\Models\WpApiErrorLog::record(
                        rtrim($site->url, '/') . '/wp-json/wp/v2/posts',
                        0,
                        "Publikasi Gagal ke {$site->name}: " . $e->getMessage(),
                        null,
                        $site->id,
                        auth()->id()
                    );
                }
            }
        }

        // 2. Publikasi ke Google Blogger / Blogspot
        if ($hasBlogger) {
            $bloggerSites = BloggerSite::whereIn('id', $validated['blogger_site_ids'])
                ->where('user_id', auth()->id())
                ->get();

            $bloggerService = app(BloggerService::class);

            foreach ($bloggerSites as $bSite) {
                $publishRecord = ArticlePublish::updateOrCreate(
                    [
                        'article_id' => $article->id,
                        'blogger_site_id' => $bSite->id,
                    ],
                    [
                        'platform' => 'blogger',
                        'status' => 'processing',
                        'publish_mode' => $validated['publish_mode'],
                        'error_message' => null,
                    ]
                );

                $labels = [];
                if (!empty($article->categories) && is_array($article->categories)) {
                    $labels = array_merge($labels, $article->categories);
                }
                if (!empty($article->focus_keyword)) {
                    $labels[] = $article->focus_keyword;
                }
                if (!empty($article->tags) && is_array($article->tags)) {
                    $labels = array_merge($labels, $article->tags);
                }
                $labels = array_values(array_unique(array_filter(array_map('trim', $labels))));

                $res = $bloggerService->publishPost($bSite, [
                    'title' => $article->title,
                    'content' => $article->content,
                    'labels' => $labels,
                    'is_draft' => ($validated['publish_mode'] === 'draft'),
                    'featured_image' => $article->featured_image_url,
                ]);

                if ($res['status'] === 'success') {
                    $publishRecord->update([
                        'status' => 'success',
                        'blogger_post_id' => $res['post_id'] ?? null,
                        'blogger_url' => $res['url'] ?? null,
                        'published_at' => now(),
                    ]);

                    try {
                        \App\Models\ActivityLog::record(
                            'mass_publish',
                            "Menerbitkan artikel '{$article->title}' ke blog Blogger '{$bSite->name}' (Mode: {$validated['publish_mode']})"
                        );
                    } catch (\Throwable $e) {}
                } else {
                    $publishRecord->update([
                        'status' => 'failed',
                        'error_message' => $res['message'] ?? 'Gagal publikasi ke Blogger',
                    ]);
                }
            }
        }

        return redirect()->route('mass-publish.status', $article)
            ->with('success', 'Proses publikasi selesai. Periksa status setiap platform di bawah.');
    }

    /**
     * Show publish status for an article.
     */
    public function status(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        $publishes = ArticlePublish::where('article_id', $article->id)
            ->with(['wordpressSite', 'bloggerSite'])
            ->latest()
            ->get();

        return view('mass-publish.status', compact('article', 'publishes'));
    }

    /**
     * Publish article to a single WordPress site via REST API.
     */
    protected function publishToSite(Article $article, WordpressSite $site, string $mode, ?string $scheduledAt = null, ?int $existingPostId = null): array
    {
        $password = Crypt::decryptString($site->wp_app_password);
        $baseUrl = rtrim($site->url, '/');

        $postData = [
            'title' => $article->title,
            'content' => $article->content,
            'slug' => $article->slug,
            'status' => $mode,
        ];

        // Send SEO meta matching the article's selected SEO plugin (Yoast SEO or AIOSEO)
        $seoPlugin = ($article->seo_plugin ?? 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';
        if ($seoPlugin === 'aioseo') {
            $postData['meta'] = [
                '_aioseo_title' => $article->title ?? '',
                '_aioseo_description' => $article->meta_description ?? '',
                '_aioseo_keywords' => $article->focus_keyword ?? '',
            ];
        } else {
            $postData['meta'] = [
                '_yoast_wpseo_title' => $article->title ?? '',
                '_yoast_wpseo_metadesc' => $article->meta_description ?? '',
                '_yoast_wpseo_focuskw' => $article->focus_keyword ?? '',
            ];
        }

        // Resolve and assign native WordPress categories
        if (!empty($article->categories) && is_array($article->categories)) {
            try {
                $allCats = app(WordPressService::class)->getCategories($site->url, $site->wp_username, $password);
                $catMap = [];
                foreach ($allCats as $c) {
                    $catMap[mb_strtolower(trim($c['name']))] = (int) $c['id'];
                }
                $catIds = [];
                foreach ($article->categories as $cName) {
                    $cleanName = mb_strtolower(trim($cName));
                    if (isset($catMap[$cleanName])) {
                        $catIds[] = $catMap[$cleanName];
                    }
                }
                if (!empty($catIds)) {
                    $postData['categories'] = array_values(array_unique($catIds));
                }
            } catch (\Throwable $e) {
                Log::warning("Could not resolve category IDs on publish for site {$site->id}: " . $e->getMessage());
            }
        }

        // Resolve and assign native WordPress tags
        if (!empty($article->tags)) {
            $tagIds = app(\App\Services\WordPressService::class)->resolveTagIds($baseUrl, $site->wp_username, $password, $article->tags);
            if (!empty($tagIds)) {
                $postData['tags'] = $tagIds;
            }
        }

        if ($mode === 'future' && $scheduledAt) {
            // Convert WIB (Asia/Jakarta) schedule input to UTC/GMT so WordPress publishes
            // at the exact intended local time regardless of the target WP site's timezone setting.
            $postData['date_gmt'] = \Carbon\Carbon::parse($scheduledAt, 'Asia/Jakarta')->utc()->format('Y-m-d\TH:i:s');
            $postData['status'] = 'future';
        }

        // Upload featured image if exists
        if ($article->featured_image_url) {
            try {
                $imageResponse = Http::timeout(60)->get($article->featured_image_url);
                if ($imageResponse->successful()) {
                    $mediaUrl = $baseUrl . '/wp-json/wp/v2/media';
                    $mimeType = 'image/jpeg';
                    $extension = 'jpg';
                    $headerMime = $imageResponse->header('Content-Type');
                    if ($headerMime) {
                        $mimeType = explode(';', $headerMime)[0];
                        $extension = match ($mimeType) {
                            'image/png' => 'png',
                            'image/webp' => 'webp',
                            'image/gif' => 'gif',
                            default => 'jpg',
                        };
                    }

                    $filename = Str::slug($article->title) . '.' . $extension;
                    
                    $mediaUpload = Http::withBasicAuth($site->wp_username, $password)
                        ->timeout(60)
                        ->withHeaders([
                            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                            'Content-Type' => $mimeType,
                        ])
                        ->send('POST', $mediaUrl, [
                            'body' => $imageResponse->body()
                        ]);

                    if ($mediaUpload->successful()) {
                        $mediaId = (int) $mediaUpload->json('id');
                        $postData['featured_media'] = $mediaId;

                        // Set Alt Text & Title to match the Article Title
                        if (!empty($article->title) && $mediaId > 0) {
                            try {
                                Http::withBasicAuth($site->wp_username, $password)
                                    ->timeout(15)
                                    ->post($baseUrl . "/wp-json/wp/v2/media/{$mediaId}", [
                                        'title' => $article->title,
                                        'alt_text' => $article->title,
                                    ]);
                            } catch (\Exception $metaEx) {
                                Log::warning("Failed to update media alt/title for article {$article->id} on site {$site->id}: " . $metaEx->getMessage());
                            }
                        }

                        // Sync in-content featured image tag with live WordPress media URL
                        $wpSourceUrl = $mediaUpload->json('source_url');
                        if (!empty($wpSourceUrl)) {
                            $postData['content'] = WordPressService::syncFeaturedImageInContent($postData['content'], $wpSourceUrl, $article->title);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Failed to upload featured image for article {$article->id} to site {$site->id}: " . $e->getMessage());
                // Continue publishing even if image fails
            }
        }

        // If in-content image wasn't synced via WordPress upload, sync with featured_image_url if present
        if (!empty($article->featured_image_url) && !str_contains($postData['content'], 'featured-content-img')) {
            $postData['content'] = WordPressService::syncFeaturedImageInContent($postData['content'], $article->featured_image_url, $article->title);
        }

        $url = $baseUrl . '/wp-json/wp/v2/posts';
        $response = null;

        if ($existingPostId) {
            $updateUrl = $url . '/' . $existingPostId;
            $response = Http::withBasicAuth($site->wp_username, $password)
                ->timeout(60)
                ->post($updateUrl, $postData);

            // If the existing post was deleted in WordPress, fallback to creating a fresh post
            if ($response->status() === 404) {
                $response = Http::withBasicAuth($site->wp_username, $password)
                    ->timeout(60)
                    ->post($url, $postData);
            }
        } else {
            $response = Http::withBasicAuth($site->wp_username, $password)
                ->timeout(60)
                ->post($url, $postData);
        }

        if (!$response->successful()) {
            throw new \Exception('HTTP ' . $response->status() . ': ' . $response->body());
        }

        $postId = $response->json('id') ?? $existingPostId;
        $liveLink = $response->json('link') ?? null;

        if ($postId && !empty($liveLink)) {
            $updatedContent = WordPressService::injectPermalinkIntoH2($postData['content'], $liveLink);
            if ($updatedContent !== $postData['content']) {
                try {
                    Http::withBasicAuth($site->wp_username, $password)
                        ->timeout(15)
                        ->post($url . '/' . $postId, ['content' => $updatedContent]);
                    $article->update(['content' => $updatedContent]);
                } catch (\Throwable $e) {
                    Log::warning("Could not sync live permalink into WordPress H2: " . $e->getMessage());
                }
            }
        }

        return [
            'post_id' => $postId,
            'link' => $liveLink,
        ];
    }
}
