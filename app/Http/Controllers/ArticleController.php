<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\WordpressSite;
use App\Models\BloggerSite;
use App\Models\ArticlePublish;
use App\Models\WpPost;
use App\Services\AiContentService;
use App\Services\WordPressService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    protected $aiService;
    protected $wpService;

    public function __construct(AiContentService $aiService, WordPressService $wpService)
    {
        $this->aiService = $aiService;
        $this->wpService = $wpService;
    }

    /**
     * Display listing of articles.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $siteFilter = $request->query('site_id');

        // Fetch all WordPress sites for current user with dynamic article count
        $sites = WordpressSite::where('user_id', $userId)
            ->withCount('articles')
            ->latest()
            ->get();

        $totalArticlesCount = Article::where('user_id', $userId)->count();
        $unassignedCount = Article::where('user_id', $userId)->whereNull('wordpress_site_id')->whereNull('blogger_site_id')->count();

        // Build article query
        $articlesQuery = Article::where('user_id', $userId)
            ->with(['wordpressSite', 'bloggerSite', 'publishes.wordpressSite', 'publishes.bloggerSite'])
            ->latest();

        if ($siteFilter && $siteFilter !== 'all') {
            if ($siteFilter === 'unassigned') {
                $articlesQuery->whereNull('wordpress_site_id')->whereNull('blogger_site_id');
            } elseif (str_starts_with($siteFilter, 'blogger_')) {
                $articlesQuery->where('blogger_site_id', (int) substr($siteFilter, 8));
            } else {
                $articlesQuery->where('wordpress_site_id', $siteFilter);
            }
        }

        $articles = $articlesQuery->paginate(10)->withQueryString();
        $bloggerSites = BloggerSite::where('user_id', $userId)->withCount('articles')->get();

        return view('articles.index', compact('articles', 'sites', 'bloggerSites', 'totalArticlesCount', 'unassignedCount', 'siteFilter'));
    }

    /**
     * Show form for creating/generating a new article.
     */
    public function create()
    {
        $sites = \App\Models\WordpressSite::where('user_id', auth()->id())
            ->where('status', 'active')
            ->get();

        $bloggerSites = \App\Models\BloggerSite::where('user_id', auth()->id())->get();

        foreach ($sites as $site) {
            try {
                $password = Crypt::decryptString($site->wp_app_password);
                $cats = $this->wpService->getCategories($site->url, $site->wp_username, $password);
                $site->categories_tree = \App\Services\WordPressService::formatCategoryHierarchy($cats);
                $site->categories_flat = $cats;
            } catch (\Exception $e) {
                $site->categories_tree = [];
                $site->categories_flat = [];
            }
        }

        $bloggerService = app(\App\Services\BloggerService::class);
        foreach ($bloggerSites as $bSite) {
            $bSite->existing_labels = (app()->environment('testing') || $bSite->status !== 'active')
                ? []
                : $bloggerService->getLabels($bSite);
        }

        return view('articles.create', compact('sites', 'bloggerSites'));
    }

    /**
     * Check if a focus keyphrase has already been used on a specific target site.
     */
    public function checkKeyphrase(Request $request)
    {
        $siteId = $request->input('site_id');
        $keyword = trim((string) $request->input('keyword', ''));

        if (empty($keyword)) {
            return response()->json([
                'status' => 'empty',
                'used' => false,
                'message' => ''
            ]);
        }

        $targetWpSiteIds = [];
        $targetBloggerSiteIds = [];

        // Determine target site IDs owned by user
        if (!empty($siteId)) {
            if (str_starts_with($siteId, 'blogger_')) {
                $bId = (int) substr($siteId, 8);
                $bSite = BloggerSite::where('id', $bId)->where('user_id', auth()->id())->first();
                if (!$bSite) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Blog Google Blogger tidak ditemukan.'
                    ], 404);
                }
                $targetBloggerSiteIds = [$bSite->id];
            } elseif (str_starts_with($siteId, 'wp_')) {
                $wpId = (int) substr($siteId, 3);
                $site = WordpressSite::where('id', $wpId)->where('user_id', auth()->id())->first();
                if (!$site) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Website WordPress tidak ditemukan.'
                    ], 404);
                }
                $targetWpSiteIds = [$site->id];
            } else {
                $site = WordpressSite::where('id', $siteId)->where('user_id', auth()->id())->first();
                if (!$site) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Website WordPress tidak ditemukan.'
                    ], 404);
                }
                $targetWpSiteIds = [$site->id];
            }
        } else {
            $targetWpSiteIds = WordpressSite::where('user_id', auth()->id())->pluck('id')->toArray();
            $targetBloggerSiteIds = BloggerSite::where('user_id', auth()->id())->pluck('id')->toArray();

            if (empty($targetWpSiteIds) && empty($targetBloggerSiteIds)) {
                return response()->json([
                    'status' => 'available',
                    'used' => false,
                    'message' => 'Keyphrase bisa digunakan.'
                ]);
            }
        }

        $normalizedKeyword = mb_strtolower($keyword);
        $isShort = mb_strlen($normalizedKeyword) < 3;
        $likePattern = '%' . $normalizedKeyword . '%';

        // Helper: ensure whole-word / whole-phrase boundary match (prevents substring false positives like "cat" in "kecamatan")
        $matchesWholePhrase = function (?string $haystack, string $needle): bool {
            if ($haystack === null || trim($haystack) === '') {
                return false;
            }
            $pattern = '/(?<![\p{L}\p{N}])' . preg_quote(mb_strtolower(trim($needle)), '/') . '(?![\p{L}\p{N}])/u';
            return (bool) preg_match($pattern, mb_strtolower($haystack));
        };

        // 1. Check in Article table (articles created/published via wp_automation)
        $articleQuery = Article::where('user_id', auth()->id())
            ->where(function ($query) use ($targetWpSiteIds, $targetBloggerSiteIds) {
                if (!empty($targetWpSiteIds)) {
                    $query->orWhereIn('wordpress_site_id', $targetWpSiteIds)
                          ->orWhereHas('articlePublishes', function ($ap) use ($targetWpSiteIds) {
                              $ap->whereIn('wordpress_site_id', $targetWpSiteIds);
                          });
                }
                if (!empty($targetBloggerSiteIds)) {
                    $query->orWhereIn('blogger_site_id', $targetBloggerSiteIds)
                          ->orWhereHas('articlePublishes', function ($ap) use ($targetBloggerSiteIds) {
                              $ap->whereIn('blogger_site_id', $targetBloggerSiteIds);
                          });
                }
            });

        if ($isShort) {
            $existingArticle = $articleQuery->whereRaw('LOWER(TRIM(focus_keyword)) = ?', [$normalizedKeyword])
                ->latest()
                ->first();
        } else {
            $candidates = $articleQuery->where(function ($q) use ($normalizedKeyword, $likePattern) {
                $q->whereRaw('LOWER(TRIM(focus_keyword)) = ?', [$normalizedKeyword])
                  ->orWhereRaw('LOWER(focus_keyword) LIKE ?', [$likePattern])
                  ->orWhereRaw('LOWER(title) LIKE ?', [$likePattern]);
            })->latest()->limit(30)->get();

            $existingArticle = $candidates->first(function ($article) use ($normalizedKeyword, $matchesWholePhrase) {
                $fk = mb_strtolower(trim((string) $article->focus_keyword));
                if ($fk !== '' && ($fk === $normalizedKeyword || $matchesWholePhrase($fk, $normalizedKeyword))) {
                    return true;
                }
                return $matchesWholePhrase($article->title, $normalizedKeyword);
            });
        }

        if ($existingArticle) {
            return response()->json([
                'status' => 'used',
                'used' => true,
                'message' => 'Keyphrase ini sudah pernah digunakan.',
                'article' => [
                    'id' => $existingArticle->id,
                    'title' => $existingArticle->title,
                    'date' => $existingArticle->created_at ? $existingArticle->created_at->format('d M Y') : '',
                    'source' => 'local',
                    'source_label' => 'Riwayat Artikel',
                    'url' => route('articles.edit', $existingArticle->id),
                ]
            ]);
        }

        // 2. Check in WpPost table (all posts synced directly from the WordPress website)
        if (!$isShort && !empty($targetWpSiteIds)) {
            $wpCandidates = WpPost::whereIn('wordpress_site_id', $targetWpSiteIds)
                ->where(function ($q) use ($likePattern) {
                    $q->whereRaw('LOWER(title) LIKE ?', [$likePattern])
                      ->orWhereRaw('LOWER(seo_title) LIKE ?', [$likePattern]);
                })
                ->latest('published_at')
                ->limit(30)
                ->get();

            $existingWpPost = $wpCandidates->first(function ($post) use ($normalizedKeyword, $matchesWholePhrase) {
                return $matchesWholePhrase($post->title, $normalizedKeyword)
                    || $matchesWholePhrase($post->seo_title, $normalizedKeyword);
            });

            if ($existingWpPost) {
                return response()->json([
                    'status' => 'used',
                    'used' => true,
                    'message' => 'Keyphrase ini sudah pernah digunakan.',
                    'article' => [
                        'id' => $existingWpPost->id,
                        'title' => $existingWpPost->title,
                        'date' => $existingWpPost->published_at ? $existingWpPost->published_at->format('d M Y') : '',
                        'source' => 'wordpress',
                        'source_label' => 'Postingan Live WP',
                        'url' => $existingWpPost->url,
                    ]
                ]);
            }
        }

        return response()->json([
            'status' => 'available',
            'used' => false,
            'message' => 'Keyphrase bisa digunakan.'
        ]);
    }

    /**
     * Generate article using AI and store it.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'wordpress_site_id' => 'nullable|exists:wordpress_sites,id',
            'blogger_site_id' => 'nullable|exists:blogger_sites,id',
            'target_site' => 'nullable|string|max:100',
            'keyword' => 'required|string|max:255',
            'seo_plugin' => 'nullable|in:yoast,aioseo',
            'title' => 'nullable|string|max:255',
            'style' => 'required|in:informatif,persuasif,tutorial,listicle',
            'instructions' => 'nullable|string|max:1000',
        ]);

        $wpSite = null;
        $bSite = null;

        // Parse target_site string (e.g. "wp_1" or "blogger_2")
        $targetSiteVal = $request->input('target_site');
        if (!empty($targetSiteVal)) {
            if (str_starts_with($targetSiteVal, 'blogger_')) {
                $bId = (int) substr($targetSiteVal, 8);
                $bSite = BloggerSite::where('user_id', auth()->id())->find($bId);
            } elseif (str_starts_with($targetSiteVal, 'wp_')) {
                $wpId = (int) substr($targetSiteVal, 3);
                $wpSite = WordpressSite::where('user_id', auth()->id())->find($wpId);
            }
        }

        // Direct fallback from specific IDs if provided
        if (!$wpSite && !$bSite) {
            if ($request->filled('blogger_site_id')) {
                $bSite = BloggerSite::where('user_id', auth()->id())->find($request->input('blogger_site_id'));
            } elseif ($request->filled('wordpress_site_id')) {
                $wpSite = WordpressSite::where('user_id', auth()->id())->find($request->input('wordpress_site_id'));
            }
        }

        // If neither selected, fallback to first active WP site or first active Blogger site
        if (!$wpSite && !$bSite) {
            $wpSite = WordpressSite::where('user_id', auth()->id())->where('status', 'active')->first();
            if (!$wpSite) {
                $bSite = BloggerSite::where('user_id', auth()->id())->where('status', 'active')->first();
            }
        }

        $seoPlugin = ($validated['seo_plugin'] ?? 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';
        $validated['seo_plugin'] = $seoPlugin;

        $result = $this->aiService->generateArticle(auth()->id(), $validated);

        if ($result['status'] === 'error') {
            return back()->withInput()->with('error', $result['message']);
        }

        $finalSlug = Str::slug($result['title']) . '-' . Str::random(5);

        // Save article with target wordpress_site_id or blogger_site_id
        $article = Article::create([
            'user_id' => auth()->id(),
            'wordpress_site_id' => $wpSite?->id,
            'blogger_site_id' => $bSite?->id,
            'title' => $result['title'],
            'slug' => $finalSlug,
            'content' => $result['content'],
            'focus_keyword' => $result['focus_keyword'],
            'seo_plugin' => $seoPlugin,
            'meta_description' => $result['meta_description'],
            'tags' => $result['tags'] ?? null,
            'featured_image_url' => $result['featured_image_url'] ?? null,
        ]);

        $targetName = $wpSite?->name ?? ($bSite?->name ?? 'Draf');
        \App\Models\ActivityLog::record(
            'article_generate',
            "Mengenerate artikel AI: '{$article->title}' (Target: {$targetName}, Focus Keyword: " . ($article->focus_keyword ?? '-') . ")"
        );

        return redirect()->route('articles.edit', $article)
            ->with('success', 'Artikel berhasil di-generate! Silakan tinjau dan edit sebelum dipublikasikan.');
    }

    /**
     * Generate articles for multiple connected WordPress & Blogger sites in one click.
     */
    public function multiGenerate(Request $request)
    {
        $sitesInput = $request->input('sites', []);
        $bloggerSitesInput = $request->input('blogger_sites', []);

        // Filter only selected WP sites with a topic provided
        $activeSelections = [];
        if (is_array($sitesInput)) {
            foreach ($sitesInput as $siteId => $data) {
                if (!empty($data['selected']) && !empty(trim($data['topic'] ?? ''))) {
                    $categoryIds = array_values(array_filter(array_map('intval', (array) ($data['categories'] ?? []))));
                    $context = !empty($data['context']) ? trim($data['context']) : null;
                    $activeSelections[$siteId] = [
                        'topic' => trim($data['topic']),
                        'category_ids' => $categoryIds,
                        'context' => $context,
                    ];
                }
            }
        }

        // Filter only selected Blogger sites with a topic provided
        $activeBloggerSelections = [];
        if (is_array($bloggerSitesInput)) {
            foreach ($bloggerSitesInput as $bSiteId => $data) {
                if (!empty($data['selected']) && !empty(trim($data['topic'] ?? ''))) {
                    $context = !empty($data['context']) ? trim($data['context']) : null;
                    $labelsStr = !empty($data['labels']) ? trim($data['labels']) : '';
                    $activeBloggerSelections[$bSiteId] = [
                        'topic' => trim($data['topic']),
                        'labels' => $labelsStr,
                        'context' => $context,
                    ];
                }
            }
        }

        if (empty($activeSelections) && empty($activeBloggerSelections)) {
            return back()->withInput()->with('error', 'Pastikan Anda telah mencentang minimal satu website WordPress atau blog Google Blogger dan mengisikan topik artikelnya.');
        }

        $generatedResults = [];
        $failedSites = [];

        // 1. Generate articles for WordPress sites
        if (!empty($activeSelections)) {
            $siteIds = array_keys($activeSelections);
            $userSites = WordpressSite::where('user_id', auth()->id())
                ->whereIn('id', $siteIds)
                ->where('status', 'active')
                ->get()
                ->keyBy('id');

            foreach ($activeSelections as $siteId => $config) {
                $site = $userSites->get($siteId);
                if (!$site) {
                    continue;
                }

                // Fetch category names for both AI prompt context and preview display
                $categoryNames = [];
                if (!empty($config['category_ids'])) {
                    try {
                        $password = Crypt::decryptString($site->wp_app_password);
                        $cats = $this->wpService->getCategories($site->url, $site->wp_username, $password);
                        $catsById = collect($cats)->keyBy('id');
                        foreach ($config['category_ids'] as $cId) {
                            if (isset($catsById[$cId])) {
                                $categoryNames[] = $catsById[$cId]['name'];
                            }
                        }
                    } catch (\Exception $e) {}
                }

                $seoPlugin = ($config['seo_plugin'] ?? 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';

                $aiParams = [
                    'keyword' => $config['topic'],
                    'style' => 'informatif',
                    'context' => $config['context'] ?? null,
                    'category_names' => $categoryNames,
                    'seo_plugin' => $seoPlugin,
                ];

                $aiResult = $this->aiService->generateArticle(auth()->id(), $aiParams);

                if ($aiResult['status'] === 'error') {
                    $failedSites[] = "{$site->name} (" . ($aiResult['message'] ?? 'Error generate AI') . ")";
                    continue;
                }

                $finalSlug = Str::slug($aiResult['title']) . '-' . Str::random(5);

                $article = Article::create([
                    'user_id' => auth()->id(),
                    'wordpress_site_id' => $site->id,
                    'title' => $aiResult['title'],
                    'slug' => $finalSlug,
                    'content' => $aiResult['content'],
                    'focus_keyword' => $aiResult['focus_keyword'],
                    'seo_plugin' => $seoPlugin,
                    'meta_description' => $aiResult['meta_description'],
                    'tags' => $aiResult['tags'] ?? null,
                    'categories' => $categoryNames,
                    'featured_image_url' => $aiResult['featured_image_url'] ?? null,
                ]);

                $generatedResults[] = [
                    'platform' => 'wordpress',
                    'site_id' => $site->id,
                    'blogger_site_id' => null,
                    'site_name' => $site->name,
                    'site_url' => $site->url,
                    'article_id' => $article->id,
                    'topic' => $config['topic'],
                    'context' => $config['context'] ?? null,
                    'category_ids' => $config['category_ids'] ?? [],
                    'category_names' => $categoryNames,
                    'publish_mode' => 'draft',
                    'scheduled_at' => null,
                ];
            }
        }

        // 2. Generate articles for Google Blogger sites
        if (!empty($activeBloggerSelections)) {
            $userBloggerSites = BloggerSite::where('user_id', auth()->id())
                ->whereIn('id', array_keys($activeBloggerSelections))
                ->where('status', 'active')
                ->get()
                ->keyBy('id');

            foreach ($activeBloggerSelections as $bSiteId => $config) {
                $bSite = $userBloggerSites->get($bSiteId);
                if (!$bSite) {
                    continue;
                }

                $seoPlugin = ($config['seo_plugin'] ?? 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';

                $aiParams = [
                    'keyword' => $config['topic'],
                    'style' => 'informatif',
                    'context' => $config['context'] ?? null,
                    'seo_plugin' => $seoPlugin,
                ];

                $aiResult = $this->aiService->generateArticle(auth()->id(), $aiParams);

                if ($aiResult['status'] === 'error') {
                    $failedSites[] = "{$bSite->name} (" . ($aiResult['message'] ?? 'Error generate AI') . ")";
                    continue;
                }

                $finalSlug = Str::slug($aiResult['title']) . '-' . Str::random(5);
                $categoryNames = !empty($config['labels'])
                    ? array_values(array_filter(array_map('trim', explode(',', $config['labels']))))
                    : [];

                $article = Article::create([
                    'user_id' => auth()->id(),
                    'blogger_site_id' => $bSite->id,
                    'title' => $aiResult['title'],
                    'slug' => $finalSlug,
                    'content' => $aiResult['content'],
                    'focus_keyword' => $aiResult['focus_keyword'],
                    'seo_plugin' => $seoPlugin,
                    'meta_description' => $aiResult['meta_description'],
                    'categories' => $categoryNames,
                    'tags' => !empty($config['labels']) ? $config['labels'] : ($aiResult['tags'] ?? null),
                    'featured_image_url' => $aiResult['featured_image_url'] ?? null,
                ]);

                $generatedResults[] = [
                    'platform' => 'blogger',
                    'blogger_site_id' => $bSite->id,
                    'site_id' => null,
                    'site_name' => $bSite->name,
                    'site_url' => $bSite->url,
                    'article_id' => $article->id,
                    'topic' => $config['topic'],
                    'context' => $config['context'] ?? null,
                    'category_ids' => [],
                    'category_names' => $categoryNames,
                    'publish_mode' => 'draft',
                    'scheduled_at' => null,
                ];
            }
        }

        if (empty($generatedResults)) {
            $errMsg = 'Semua artikel gagal di-generate oleh AI.';
            if (!empty($failedSites)) {
                $errMsg .= ' Detail kegagalan: ' . implode(', ', $failedSites);
            }
            return back()->withInput()->with('error', $errMsg);
        }

        // Store batch preview in session for the confirmation step
        session(['multi_generate_preview' => $generatedResults]);

        \App\Models\ActivityLog::record(
            'article_generate',
            "Mengenerate multi-site artikel AI sebanyak " . count($generatedResults) . " konten"
        );

        if (!empty($failedSites)) {
            session()->flash('warning', 'Beberapa website gagal digenerate: ' . implode(', ', $failedSites));
        }

        return redirect()->route('articles.multi-preview');
    }

    /**
     * Show preview confirmation page for all generated articles across connected sites.
     */
    public function multiPreview()
    {
        $batch = session('multi_generate_preview');

        if (empty($batch) || !is_array($batch)) {
            return redirect()->route('articles.create')
                ->with('error', 'Tidak ada data artikel yang sedang menunggu konfirmasi.');
        }

        $articleIds = array_column($batch, 'article_id');
        $articles = Article::where('user_id', auth()->id())
            ->whereIn('id', $articleIds)
            ->get()
            ->keyBy('id');

        $previewItems = [];
        foreach ($batch as $item) {
            $article = $articles->get($item['article_id']);
            if ($article) {
                $previewItems[] = array_merge($item, [
                    'article' => $article,
                ]);
            }
        }

        if (empty($previewItems)) {
            return redirect()->route('articles.create')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        $connectedSites = WordpressSite::where('user_id', auth()->id())->where('status', 'active')->get();

        return view('articles.multi-preview', compact('previewItems', 'connectedSites'));
    }

    /**
     * Confirm and execute posting for all generated articles to their respective WordPress sites.
     */
    public function multiConfirmPublish(Request $request)
    {
        $batch = session('multi_generate_preview');

        if (empty($batch) || !is_array($batch)) {
            return redirect()->route('articles.create')
                ->with('error', 'Sesi publikasi telah kedaluwarsa atau tidak valid.');
        }

        // User can optionally choose whether to proceed with all or individual
        $selectedArticleIds = $request->input('confirm_article_ids', []);
        if (empty($selectedArticleIds)) {
            // Default to all in batch if none explicitly unchecked
            $selectedArticleIds = array_column($batch, 'article_id');
        }

        $articleIds = array_column($batch, 'article_id');
        $articles = Article::where('user_id', auth()->id())
            ->whereIn('id', $articleIds)
            ->get()
            ->keyBy('id');

        $siteIds = array_filter(array_column($batch, 'site_id'));
        $sites = !empty($siteIds) ? WordpressSite::where('user_id', auth()->id())
            ->whereIn('id', $siteIds)
            ->get()
            ->keyBy('id') : collect();

        $bloggerSiteIds = array_filter(array_column($batch, 'blogger_site_id'));
        $bloggerSites = !empty($bloggerSiteIds) ? BloggerSite::where('user_id', auth()->id())
            ->whereIn('id', $bloggerSiteIds)
            ->get()
            ->keyBy('id') : collect();

        $successCount = 0;
        $failCount = 0;
        $reportMessages = [];
        $editedArticles = $request->input('articles', []);

        foreach ($batch as $item) {
            // If user explicitly unchecked this article, skip posting
            if (!in_array($item['article_id'], $selectedArticleIds)) {
                continue;
            }

            $isBlogger = ($item['platform'] ?? '') === 'blogger' || !empty($item['blogger_site_id']);
            $site = !$isBlogger ? $sites->get($item['site_id'] ?? null) : null;
            $bSite = $isBlogger ? $bloggerSites->get($item['blogger_site_id'] ?? null) : null;

            $article = $articles->get($item['article_id']);

            if (!$article || (!$site && !$bSite)) {
                continue;
            }

            // Save in-place user edits from split-screen preview
            if (isset($editedArticles[$article->id]) && is_array($editedArticles[$article->id])) {
                $editData = $editedArticles[$article->id];
                $updateFields = [];
                if (!empty($editData['title'])) {
                    $updateFields['title'] = trim($editData['title']);
                }
                if (isset($editData['content'])) {
                    $updateFields['content'] = $editData['content'];
                }
                if (isset($editData['focus_keyword'])) {
                    $updateFields['focus_keyword'] = trim($editData['focus_keyword']);
                }
                if (isset($editData['meta_description'])) {
                    $updateFields['meta_description'] = trim($editData['meta_description']);
                }
                if (!empty($updateFields)) {
                    $article->update($updateFields);
                    $article->refresh();
                }
            }

            // Extract publication settings from multi-preview user choices
            $publishMode = 'draft';
            $scheduledAt = null;
            if (isset($editedArticles[$article->id]) && is_array($editedArticles[$article->id])) {
                $editData = $editedArticles[$article->id];
                if (!empty($editData['publish_mode']) && in_array($editData['publish_mode'], ['draft', 'publish', 'future'])) {
                    $publishMode = $editData['publish_mode'];
                }
                if ($publishMode === 'future' && !empty($editData['scheduled_at'])) {
                    $scheduledAt = $editData['scheduled_at'];
                }
            } elseif (!empty($item['publish_mode'])) {
                $publishMode = $item['publish_mode'];
                $scheduledAt = $item['scheduled_at'] ?? null;
            }

            // Case A: Google Blogger Post
            if ($isBlogger && $bSite) {
                $publishRecord = ArticlePublish::updateOrCreate(
                    [
                        'article_id' => $article->id,
                        'blogger_site_id' => $bSite->id,
                    ],
                    [
                        'platform' => 'blogger',
                        'status' => 'processing',
                        'publish_mode' => $publishMode ?? 'publish',
                        'error_message' => null,
                    ]
                );

                try {
                    $bloggerService = app(\App\Services\BloggerService::class);
                    $labels = [];
                    if (!empty($article->categories) && is_array($article->categories)) {
                        $labels = array_merge($labels, array_map('trim', $article->categories));
                    }
                    if (!empty($article->focus_keyword)) {
                        $labels[] = $article->focus_keyword;
                    }
                    if (!empty($article->tags)) {
                        $tagsArr = is_array($article->tags) ? $article->tags : explode(',', $article->tags);
                        $labels = array_merge($labels, array_map('trim', $tagsArr));
                    }
                    $labels = array_values(array_unique(array_filter($labels)));

                    $res = $bloggerService->publishPost($bSite, [
                        'title' => $article->title,
                        'content' => $article->content,
                        'labels' => $labels,
                        'is_draft' => ($publishMode === 'draft'),
                        'featured_image' => $article->featured_image_url,
                    ]);

                    if ($res['status'] === 'success') {
                        $publishRecord->update([
                            'status' => 'success',
                            'blogger_post_id' => $res['post_id'] ?? null,
                            'blogger_url' => $res['url'] ?? null,
                            'published_at' => now(),
                        ]);
                        $successCount++;
                        $reportMessages[] = "✓ {$bSite->name} (Blogger): Berhasil dipost.";
                    } else {
                        $publishRecord->update([
                            'status' => 'failed',
                            'error_message' => $res['message'] ?? 'Gagal publikasi ke Blogger',
                        ]);
                        $failCount++;
                        $reportMessages[] = "✗ {$bSite->name} (Blogger): Gagal (" . ($res['message'] ?? 'Error') . ")";
                    }
                } catch (\Exception $e) {
                    Log::error("Multi-publish Blogger error for {$bSite->name}: " . $e->getMessage());
                    $publishRecord->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);
                    $failCount++;
                    $reportMessages[] = "✗ {$bSite->name} (Blogger): Gagal ({$e->getMessage()})";
                }
                continue;
            }

            // Case B: WordPress Post
            $publishRecord = ArticlePublish::updateOrCreate(
                [
                    'article_id' => $article->id,
                    'wordpress_site_id' => $site->id,
                ],
                [
                    'platform' => 'wordpress',
                    'status' => 'processing',
                    'publish_mode' => $publishMode ?? 'publish',
                    'error_message' => null,
                ]
            );

            try {
                $siteData = [
                    'url' => $site->url,
                    'wp_username' => $site->wp_username,
                    'wp_app_password' => Crypt::decryptString($site->wp_app_password),
                ];

                $publishContent = $article->content;

                // Ensure in-content featured image tag is synced
                if (!empty($article->featured_image_url)) {
                    $publishContent = WordPressService::syncFeaturedImageInContent(
                        $publishContent,
                        $article->featured_image_url,
                        $article->title
                    );
                }

                $articleData = [
                    'title' => $article->title,
                    'content' => $publishContent,
                    'slug' => $article->slug,
                    'focus_keyword' => $article->focus_keyword,
                    'seo_plugin' => $article->seo_plugin ?? 'yoast',
                    'meta_description' => $article->meta_description,
                    'tags' => $article->tags,
                    'categories' => $item['category_ids'] ?? [],
                    'featured_image_url' => $article->featured_image_url,
                ];

                $res = $this->wpService->publishArticle(
                    $siteData,
                    $articleData,
                    $publishMode,
                    $scheduledAt
                );

                $liveLink = $res['link'] ?? null;
                if (!empty($liveLink)) {
                    // Update local article's content with the live permalink on H2
                    $syncedContent = WordPressService::injectPermalinkIntoH2($article->content, $liveLink);
                    $article->update([
                        'content' => $syncedContent,
                    ]);
                }

                $publishRecord->update([
                    'wp_post_id' => $res['post_id'] ?? null,
                    'status' => 'success',
                    'published_at' => now(),
                ]);

                // Immediately register or update WpPost for real-time view tracking
                if (!empty($res['post_id']) && !empty($liveLink)) {
                    \App\Models\WpPost::updateOrCreate(
                        [
                            'wordpress_site_id' => $site->id,
                            'wp_post_id' => $res['post_id'],
                        ],
                        [
                            'title' => $article->title,
                            'url' => $liveLink,
                            'seo_title' => $article->meta_title ?? $article->title,
                            'meta_desc' => $article->meta_description ?? null,
                            'views_count' => 0,
                            'published_at' => now(),
                        ]
                    );
                }

                $successCount++;
                $reportMessages[] = "✓ {$site->name}: Berhasil dipost sebagai {$publishMode}.";
            } catch (\Exception $e) {
                Log::error("Multi-publish error for site {$site->name} (article {$article->id}): " . $e->getMessage());

                $publishRecord->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);

                $failCount++;
                $reportMessages[] = "✗ {$site->name}: Gagal ({$e->getMessage()})";
            }
        }

        // Clear session preview
        session()->forget('multi_generate_preview');

        $statusMsg = "Proses posting selesai: {$successCount} sukses, {$failCount} gagal. " . implode(' | ', $reportMessages);

        return redirect()->route('articles.index')
            ->with($failCount === 0 ? 'success' : 'warning', $statusMsg);
    }

    /**
     * Show article editor.
     */
    public function edit(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        $site = $article->wordpressSite;
        $bloggerSite = $article->bloggerSite;
        $categoriesTree = [];
        if ($site) {
            try {
                $password = Crypt::decryptString($site->wp_app_password);
                $cats = $this->wpService->getCategories($site->url, $site->wp_username, $password);
                $categoriesTree = WordPressService::formatCategoryHierarchy($cats);
            } catch (\Exception $e) {
                Log::warning("Could not fetch categories for site {$site->id} on edit: " . $e->getMessage());
            }
        }

        return view('articles.edit', compact('article', 'site', 'bloggerSite', 'categoriesTree'));
    }

    /**
     * Update article content.
     */
    public function update(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'focus_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'tags' => 'nullable',
            'categories' => 'nullable|array',
            'categories.*' => 'nullable|string',
            'featured_image_url' => 'nullable|url|max:1000',
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_featured_image' => 'nullable|boolean',
        ]);

        if ($request->boolean('remove_featured_image')) {
            $validated['featured_image_url'] = null;
        } elseif ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $filename = 'img_' . Str::random(12) . '_' . time() . '.' . $file->getClientOriginalExtension();
            \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('featured_images', $file, $filename);
            $validated['featured_image_url'] = asset('storage/featured_images/' . $filename);
        }

        unset($validated['featured_image_file'], $validated['remove_featured_image']);

        // Process tags
        if (isset($validated['tags'])) {
            if (is_array($validated['tags'])) {
                $validated['tags'] = implode(', ', array_filter(array_map('trim', $validated['tags'])));
            } else {
                $validated['tags'] = trim($validated['tags']);
            }
        }

        // Process categories
        if (isset($validated['categories'])) {
            $validated['categories'] = array_values(array_filter(array_map('trim', $validated['categories'])));
        } else {
            $validated['categories'] = [];
        }

        // Sync featured image in content
        $validated['content'] = WordPressService::syncFeaturedImageInContent(
            $validated['content'],
            $validated['featured_image_url'] ?? null,
            $validated['title']
        );

        $article->update($validated);

        return redirect()->route('articles.edit', $article)
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Delete article.
     */
    public function destroy(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }
        
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Delete multiple articles at once (bulk delete).
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'article_ids' => 'required|array|min:1',
            'article_ids.*' => 'exists:articles,id',
        ]);

        $userId = auth()->id();
        $articles = Article::where('user_id', $userId)
            ->whereIn('id', $validated['article_ids'])
            ->get();

        $count = $articles->count();

        foreach ($articles as $article) {
            $article->delete();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "{$count} artikel berhasil dihapus.",
                'deleted_count' => $count,
            ]);
        }

        return redirect()->route('articles.index')
            ->with('success', "{$count} artikel berhasil dihapus.");
    }

    /**
     * Upload article featured image via AJAX / drag & drop.
     */
    public function uploadImageAjax(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'current_content' => 'nullable|string',
            'current_title' => 'nullable|string',
        ]);

        $file = $request->file('image');
        $filename = 'img_' . Str::random(12) . '_' . time() . '.' . $file->getClientOriginalExtension();
        \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('featured_images', $file, $filename);
        $imageUrl = asset('storage/featured_images/' . $filename);

        $baseContent = $request->input('current_content', $article->content);
        $title = $request->input('current_title', $article->title);

        // Sync image into article content right below H2
        $updatedContent = WordPressService::syncFeaturedImageInContent($baseContent, $imageUrl, $title);

        $article->update([
            'featured_image_url' => $imageUrl,
            'content' => $updatedContent,
        ]);

        return response()->json([
            'status' => 'success',
            'image_url' => $imageUrl,
            'content' => $updatedContent,
            'message' => 'Gambar berhasil diunggah.',
        ]);
    }

    /**
     * Set article featured image from WordPress media or external URL via AJAX.
     */
    public function setImageUrlAjax(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'image_url' => 'required|url|max:1024',
            'current_content' => 'nullable|string',
            'current_title' => 'nullable|string',
        ]);

        $imageUrl = $request->input('image_url');
        $baseContent = $request->input('current_content', $article->content);
        $title = $request->input('current_title', $article->title);

        // Sync image into article content right below H2
        $updatedContent = WordPressService::syncFeaturedImageInContent($baseContent, $imageUrl, $title);

        $article->update([
            'featured_image_url' => $imageUrl,
            'content' => $updatedContent,
        ]);

        return response()->json([
            'status' => 'success',
            'image_url' => $imageUrl,
            'content' => $updatedContent,
            'message' => 'Gambar berhasil dipilih.',
        ]);
    }

    /**
     * Remove article featured image via AJAX.
     */
    public function removeImageAjax(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $baseContent = $request->input('current_content', $article->content);
        $title = $request->input('current_title', $article->title);

        // Remove image from article content
        $updatedContent = WordPressService::syncFeaturedImageInContent($baseContent, null, $title);

        $article->update([
            'featured_image_url' => null,
            'content' => $updatedContent,
        ]);

        return response()->json([
            'status' => 'success',
            'content' => $updatedContent,
            'message' => 'Thumbnail berhasil dihapus.',
        ]);
    }
}
