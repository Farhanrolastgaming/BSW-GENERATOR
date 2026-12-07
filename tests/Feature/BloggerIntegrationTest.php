<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\BloggerSite;
use App\Models\User;
use App\Models\WordpressSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BloggerIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.google_blogger.client_id' => 'test-client-id.apps.googleusercontent.com',
            'services.google_blogger.client_secret' => 'test-client-secret',
            'services.google_blogger.redirect_uri' => 'http://localhost:8000/blogger/callback',
        ]);
    }

    public function test_user_can_view_unified_sites_index_with_both_wp_and_blogger(): void
    {
        $user = User::factory()->create();

        $wpSite = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Wisata WP',
            'url' => 'https://wisata.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '892103912093',
            'name' => 'Kuliner Solo Blogspot',
            'url' => 'https://kulinersolo.blogspot.com',
            'google_account_email' => 'farhan@gmail.com',
            'access_token' => 'fake_access_token',
            'refresh_token' => 'fake_refresh_token',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
            'posts_count' => 12,
        ]);

        $response = $this->actingAs($user)->get(route('wordpress-sites.index'));

        $response->assertOk();
        $response->assertSee('Portal Wisata WP');
        $response->assertSee('Kuliner Solo Blogspot');
        $response->assertSee('WordPress');
        $response->assertSee('Blogger');
        $response->assertSee('Sambungkan Blogger');
    }

    public function test_blogger_connect_redirects_to_google_when_configured(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('blogger.connect'));

        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', $response->headers->get('Location'));
        $this->assertStringContainsString('test-client-id', $response->headers->get('Location'));
    }

    public function test_blogger_connect_warns_when_not_configured(): void
    {
        config([
            'services.google_blogger.client_id' => null,
            'services.google_blogger.client_secret' => null,
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('blogger.connect'));

        $response->assertRedirect(route('wordpress-sites.index'));
        $response->assertSessionHas('warning');
    }

    public function test_blogger_callback_stores_blogs_successfully(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'mock_access_token_123',
                'refresh_token' => 'mock_refresh_token_456',
                'expires_in' => 3600,
            ], 200),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'email' => 'author@gmail.com',
            ], 200),
            'https://www.googleapis.com/blogger/v3/users/self/blogs' => Http::response([
                'items' => [
                    [
                        'id' => '1029384756',
                        'name' => 'Wisata Nusantara Blog',
                        'url' => 'https://wisatanusantara.blogspot.com',
                        'posts' => ['totalItems' => 25],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->get(route('blogger.callback', ['code' => 'fake_google_auth_code']));

        $response->assertRedirect(route('wordpress-sites.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blogger_sites', [
            'user_id' => $user->id,
            'blog_id' => '1029384756',
            'name' => 'Wisata Nusantara Blog',
            'url' => 'https://wisatanusantara.blogspot.com',
            'google_account_email' => 'author@gmail.com',
            'posts_count' => 25,
        ]);
    }

    public function test_blogger_sync_updates_blog_info(): void
    {
        $user = User::factory()->create();

        $site = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '1029384756',
            'name' => 'Old Blog Name',
            'url' => 'https://old.blogspot.com',
            'access_token' => 'valid_token',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
            'posts_count' => 5,
        ]);

        Http::fake([
            'https://www.googleapis.com/blogger/v3/blogs/1029384756' => Http::response([
                'name' => 'Updated Blog Name',
                'url' => 'https://updated.blogspot.com',
                'posts' => ['totalItems' => 15],
            ], 200),
        ]);

        $response = $this->actingAs($user)->post(route('blogger.sync', $site));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blogger_sites', [
            'id' => $site->id,
            'name' => 'Updated Blog Name',
            'posts_count' => 15,
        ]);
    }

    public function test_user_can_disconnect_blogger_site(): void
    {
        $user = User::factory()->create();

        $site = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '1029384756',
            'name' => 'Blog To Delete',
            'url' => 'https://delete.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('blogger.destroy', $site));

        $response->assertRedirect();
        $this->assertSoftDeleted('blogger_sites', ['id' => $site->id]);
    }

    public function test_mass_publish_publishes_to_blogger(): void
    {
        $user = User::factory()->create();

        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Panduan Wisata Kuliner Solo',
            'slug' => 'panduan-wisata-kuliner-solo',
            'content' => '<p>Konten lezat seputar makanan khas Solo.</p>',
            'focus_keyword' => 'kuliner solo',
            'status' => 'ready',
        ]);

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '5566778899',
            'name' => 'Blog Kuliner Solo',
            'url' => 'https://kulinersolo.blogspot.com',
            'access_token' => 'valid_token_xyz',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
            'posts_count' => 0,
        ]);

        Http::fake([
            'https://www.googleapis.com/blogger/v3/blogs/5566778899/posts/*' => Http::response([
                'id' => '9988776655',
                'title' => 'Panduan Wisata Kuliner Solo',
                'url' => 'https://kulinersolo.blogspot.com/2026/11/panduan-wisata-kuliner-solo.html',
                'published' => '2026-11-24T12:00:00Z',
            ], 200),
        ]);

        $response = $this->actingAs($user)->post(route('mass-publish.publish', $article), [
            'blogger_site_ids' => [$bloggerSite->id],
            'publish_mode' => 'publish',
        ]);

        $response->assertRedirect(route('mass-publish.status', $article));

        $this->assertDatabaseHas('article_publishes', [
            'article_id' => $article->id,
            'blogger_site_id' => $bloggerSite->id,
            'platform' => 'blogger',
            'status' => 'success',
            'blogger_post_id' => '9988776655',
        ]);

        $this->assertEquals(1, $bloggerSite->fresh()->posts_count);
    }

    public function test_article_can_be_generated_targeted_to_blogger(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '1234567890',
            'name' => 'Blogspot Tips & Trik',
            'url' => 'https://blogspottips.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
            'posts_count' => 0,
        ]);

        $mockAiService = $this->createMock(\App\Services\AiContentService::class);
        $mockAiService->method('generateArticle')->willReturn([
            'status' => 'success',
            'title' => 'Cara Optimasi Blogspot untuk Pemula',
            'content' => '<h2>Panduan Lengkap</h2><p>Langkah demi langkah optimasi SEO Blogspot.</p>',
            'focus_keyword' => 'optimasi blogspot',
            'meta_description' => 'Panduan lengkap cara optimasi blogspot.',
            'tags' => 'blogger, seo, blogspot',
        ]);
        $this->app->instance(\App\Services\AiContentService::class, $mockAiService);

        $response = $this->actingAs($user)->post(route('articles.generate'), [
            'target_site' => 'blogger_' . $bloggerSite->id,
            'keyword' => 'optimasi blogspot',
            'style' => 'tutorial',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'blogger_site_id' => $bloggerSite->id,
            'title' => 'Cara Optimasi Blogspot untuk Pemula',
            'focus_keyword' => 'optimasi blogspot',
        ]);
    }

    public function test_keyphrase_check_detects_duplicate_on_blogger(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '987654321',
            'name' => 'Tech Blogspot',
            'url' => 'https://techblogger.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
        ]);

        Article::create([
            'user_id' => $user->id,
            'blogger_site_id' => $bloggerSite->id,
            'title' => 'Review Laptop Gaming Terbaru',
            'slug' => 'review-laptop-gaming-terbaru',
            'content' => '<p>Review mendalam.</p>',
            'focus_keyword' => 'laptop gaming',
        ]);

        $response = $this->actingAs($user)->get(route('articles.check-keyphrase', [
            'site_id' => 'blogger_' . $bloggerSite->id,
            'keyword' => 'laptop gaming',
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'used',
            'used' => true,
        ]);
    }

    public function test_articles_index_displays_blogger_badge_and_filter(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '5544332211',
            'name' => 'Traveler Blogspot',
            'url' => 'https://traveler.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $user->id,
            'blogger_site_id' => $bloggerSite->id,
            'title' => 'Destinasi Tersembunyi di Bali',
            'slug' => 'destinasi-tersembunyi-di-bali',
            'content' => '<p>Daftar tempat rahasia.</p>',
            'focus_keyword' => 'wisata bali',
        ]);

        $response = $this->actingAs($user)->get(route('articles.index', [
            'site_id' => 'blogger_' . $bloggerSite->id,
        ]));

        $response->assertOk();
        $response->assertSee('Destinasi Tersembunyi di Bali');
        $response->assertSee('Traveler Blogspot');
        $response->assertSee('Blogger');
    }

    public function test_user_can_multi_generate_including_blogger(): void
    {
        $user = User::factory()->create();

        $wpSite = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'WP Solo',
            'url' => 'https://wpsolo.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '1122334455',
            'name' => 'Blogspot Solo',
            'url' => 'https://blogspotsolo.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
        ]);

        $mockAiService = $this->createMock(\App\Services\AiContentService::class);
        $mockAiService->method('generateArticle')->willReturn([
            'status' => 'success',
            'title' => 'Wisata Budaya Solo',
            'content' => '<p>Konten budaya.</p>',
            'focus_keyword' => 'budaya solo',
            'meta_description' => 'Deskripsi meta.',
            'tags' => 'budaya, solo',
        ]);
        $this->app->instance(\App\Services\AiContentService::class, $mockAiService);

        $response = $this->actingAs($user)->post(route('articles.multi-generate'), [
            'sites' => [
                $wpSite->id => [
                    'selected' => '1',
                    'topic' => 'budaya solo',
                ],
            ],
            'blogger_sites' => [
                $bloggerSite->id => [
                    'selected' => '1',
                    'topic' => 'kuliner solo',
                    'labels' => 'Solo, Kuliner',
                ],
            ],
        ]);

        $response->assertRedirect(route('articles.multi-preview'));
        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'blogger_site_id' => $bloggerSite->id,
            'title' => 'Wisata Budaya Solo',
        ]);
        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'wordpress_site_id' => $wpSite->id,
            'title' => 'Wisata Budaya Solo',
        ]);
    }

    public function test_analytics_index_displays_connected_blogger_sites(): void
    {
        $user = User::factory()->create();

        BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '44556677',
            'name' => 'Blog Insight Solo',
            'url' => 'https://insightsolo.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
            'posts_count' => 12,
        ]);

        $response = $this->actingAs($user)->get(route('wordpress-sites.analytics.index'));

        $response->assertOk();
        $response->assertSee('Blog Insight Solo');
        $response->assertSee('insightsolo.blogspot.com');
        $response->assertSee('Blogger');
    }

    public function test_user_can_view_blogger_article_analytics_and_cannot_view_others(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '99881122',
            'name' => 'Blog Kuliner Nusantara',
            'url' => 'https://kulinernusantara.blogspot.com',
            'access_token' => 'valid_token_abc',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
        ]);

        Http::fake([
            'https://www.googleapis.com/blogger/v3/blogs/99881122/posts*' => Http::response([
                'items' => [
                    [
                        'id' => '1001',
                        'title' => 'Resep Nasi Liwet Solo Asli',
                        'url' => 'https://kulinernusantara.blogspot.com/2026/11/resep-nasi-liwet-solo.html',
                        'published' => '2026-11-24T10:00:00Z',
                        'content' => '<p>Resep nasi liwet khas Solo yang gurih dan lezat.</p><img src="https://example.com/liwet.jpg">',
                        'labels' => ['Kuliner', 'Solo'],
                        'replies' => ['totalItems' => '3'],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->get(route('blogger.analytics', $bloggerSite));
        $response->assertOk();
        $response->assertSee('Blog Kuliner Nusantara');
        $response->assertSee('Google Blogger');
        $response->assertSee('Resep Nasi Liwet Solo Asli');

        $forbidden = $this->actingAs($otherUser)->get(route('blogger.analytics', $bloggerSite));
        $forbidden->assertForbidden();
    }

    public function test_user_can_view_blogger_in_traffic_and_top_trending_berita(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '77889900',
            'name' => 'Portal Berita Blogspot',
            'url' => 'https://portalberita.blogspot.com',
            'access_token' => 'valid_token_123',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
        ]);

        \App\Models\DailyTrafficStat::create([
            'blogger_site_id' => $bloggerSite->id,
            'date' => now()->toDateString(),
            'visitors_count' => 145,
            'pageviews_count' => 230,
        ]);

        \App\Models\WpPost::create([
            'blogger_site_id' => $bloggerSite->id,
            'blogger_post_id' => 'post-901',
            'title' => 'Berita Viral Solo Hari Ini',
            'url' => 'https://portalberita.blogspot.com/2026/11/berita-viral-solo.html',
            'views_count' => 320,
            'published_at' => now(),
        ]);

        // 1. Performa Trafik HTML
        $trafficRes = $this->actingAs($user)->get(route('seo.traffic', [
            'site_id' => 'blogger_' . $bloggerSite->id,
        ]));
        $trafficRes->assertOk();
        $trafficRes->assertSee('Portal Berita Blogspot');
        $trafficRes->assertSee('Google Blogger');

        // 2. Performa Trafik AJAX range switch
        $ajaxRes = $this->actingAs($user)->getJson(route('seo.traffic', [
            'site_id' => 'blogger_' . $bloggerSite->id,
            'range' => 'today',
        ]));
        $ajaxRes->assertOk()->assertJson([
            'status' => 'success',
            'periodVisitors' => 145,
            'periodPageviews' => 230,
        ]);

        // 3. Top Trending Berita
        $trendingRes = $this->actingAs($user)->get(route('seo.keywords', [
            'site_id' => 'blogger_' . $bloggerSite->id,
        ]));
        $trendingRes->assertOk();
        $trendingRes->assertSee('Portal Berita Blogspot');
        $trendingRes->assertSee('Berita Viral Solo Hari Ini');
    }

    public function test_user_can_sync_blogger_posts_to_seo_portal(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '66554433',
            'name' => 'Sync Blogspot SEO',
            'url' => 'https://syncseo.blogspot.com',
            'access_token' => 'valid_token_sync',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
        ]);

        Http::fake([
            'https://www.googleapis.com/blogger/v3/blogs/66554433/posts*' => Http::response([
                'items' => [
                    [
                        'id' => 'bpost-101',
                        'title' => 'Artikel Sync Blogger Terbaru',
                        'url' => 'https://syncseo.blogspot.com/2026/11/artikel-sync.html',
                        'published' => '2026-11-25T08:00:00Z',
                        'content' => '<p>Konten artikel sync blogger.</p>',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->post(route('seo.blogger.sync', $bloggerSite));
        $response->assertRedirect();

        $this->assertDatabaseHas('wp_posts', [
            'blogger_site_id' => $bloggerSite->id,
            'blogger_post_id' => 'bpost-101',
            'title' => 'Artikel Sync Blogger Terbaru',
        ]);
    }

    public function test_tracker_records_real_views_for_blogger_site_and_article(): void
    {
        $user = User::factory()->create();

        $bloggerSite = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '11223344',
            'name' => 'Tracker Blogspot',
            'url' => 'https://trackerblogspot.blogspot.com',
            'access_token' => 'valid_token',
            'status' => 'active',
        ]);

        $postUrl = 'https://trackerblogspot.blogspot.com/2026/11/artikel-populer.html';
        $post = \App\Models\WpPost::create([
            'blogger_site_id' => $bloggerSite->id,
            'blogger_post_id' => 'bp-1',
            'title' => 'Artikel Populer',
            'url' => $postUrl,
            'views_count' => 0,
            'published_at' => now(),
        ]);

        $res = $this->postJson(route('seo.tracker.record'), [
            'site_id' => 'blogger_' . $bloggerSite->id,
            'url' => $postUrl,
        ]);

        $res->assertOk()->assertJson([
            'success' => true,
            'visitors_today' => 1,
            'pageviews_today' => 1,
        ]);

        $this->assertEquals(1, $post->fresh()->views_count);
    }

    public function test_blogger_callback_restores_session_via_state_token_without_redirecting_to_login(): void
    {
        $user = User::factory()->create();

        // Simulate starting OAuth while logged in on 127.0.0.1:8000
        $connectRes = $this->actingAs($user)->get('http://127.0.0.1:8000/blogger/connect');
        $connectRes->assertRedirect();

        $location = $connectRes->headers->get('Location');
        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $stateToken = $query['state'] ?? null;
        $this->assertNotEmpty($stateToken);

        // Simulate logging out / switching host (no session cookie on localhost:8000)
        \Illuminate\Support\Facades\Auth::logout();

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'mock_access_token_cross',
                'refresh_token' => 'mock_refresh_token_cross',
                'expires_in' => 3600,
            ], 200),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'email' => 'crosshost@gmail.com',
            ], 200),
            'https://www.googleapis.com/blogger/v3/users/self/blogs' => Http::response([
                'items' => [
                    [
                        'id' => '5544332211',
                        'name' => 'Cross Host Blog',
                        'url' => 'https://crosshost.blogspot.com',
                        'posts' => ['totalItems' => 5],
                    ],
                ],
            ], 200),
        ]);

        // Google redirects back to localhost:8000/blogger/callback without active session
        $callbackRes = $this->get('http://localhost:8000/blogger/callback?code=auth_code_123&state=' . $stateToken);

        // Should NOT redirect to /login; should redirect back to origin /wordpress-sites and save blog
        $callbackRes->assertRedirect('http://127.0.0.1:8000/wordpress-sites');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('blogger_sites', [
            'user_id' => $user->id,
            'blog_id' => '5544332211',
            'name' => 'Cross Host Blog',
        ]);
    }

    public function test_blogger_publish_converts_local_featured_image_to_base64_data_uri(): void
    {
        $user = User::factory()->create();
        $site = BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '99887766',
            'name' => 'Test Blog',
            'url' => 'https://testblog.blogspot.com',
            'access_token' => 'valid_token',
            'token_expires_at' => now()->addHour(),
            'status' => 'active',
        ]);

        // Create temporary local image inside storage/app/public/test-featured.png
        $relativeFile = 'test-featured-blogger.png';
        $fullPath = storage_path('app/public/' . $relativeFile);
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        file_put_contents($fullPath, $pngBytes);

        try {
            Http::fake([
                'https://www.googleapis.com/blogger/v3/blogs/99887766/posts*' => Http::response([
                    'id' => 'post-base64-1',
                    'url' => 'https://testblog.blogspot.com/2026/12/test.html',
                    'title' => 'Artikel Dengan Gambar Lokal',
                ], 200),
            ]);

            $service = app(\App\Services\BloggerService::class);
            $res = $service->publishPost($site, [
                'title' => 'Artikel Dengan Gambar Lokal',
                'content' => '<p>Isi artikel</p>',
                'featured_image' => 'http://127.0.0.1:8000/storage/' . $relativeFile,
            ]);

            $this->assertEquals('success', $res['status']);
            Http::assertSent(function ($request) {
                $body = $request->data();
                return str_contains($body['content'] ?? '', 'data:image/png;base64,')
                    && !str_contains($body['content'] ?? '', '127.0.0.1:8000');
            });
        } finally {
            @unlink($fullPath);
        }
    }
}
