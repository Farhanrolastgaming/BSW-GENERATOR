<?php

namespace Tests\Feature;

use App\Models\DailyTrafficStat;
use App\Models\Keyword;
use App\Models\KeywordRanking;
use App\Models\TrafficStat;
use App\Models\User;
use App\Models\WordpressSite;
use App\Models\WpPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SeoPortalTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $otherUser;
    protected User $admin;
    protected WordpressSite $site;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);

        $this->user = User::factory()->create(['name' => 'Client BSW']);
        $this->otherUser = User::factory()->create(['name' => 'Other Client']);

        $this->admin = User::factory()->create(['name' => 'Admin BSW']);
        $this->admin->assignRole('admin');

        $this->site = WordpressSite::create([
            'user_id' => $this->user->id,
            'name' => 'Toko Solo Makmur',
            'url' => 'https://tokosolomakmur.com',
            'wp_username' => 'editor_bsw',
            'wp_app_password' => Crypt::encryptString('secret123'),
            'status' => 'active',
        ]);
    }

    public function test_guest_cannot_access_seo_portal(): void
    {
        $response = $this->get(route('seo.traffic'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('seo.keywords'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('seo.reports'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_traffic_page(): void
    {
        TrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'month' => 10,
            'year' => 2026,
            'visitors_count' => 12500,
        ]);

        TrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
            'visitors_count' => 15200,
        ]);

        $response = $this->actingAs($this->user)->get(route('seo.traffic', ['site_id' => $this->site->id]));

        $response->assertStatus(200);
        $response->assertSee('Performa Tayangan Website');
        $response->assertSee('Toko Solo Makmur');
        $response->assertSee('15,200');
        $response->assertSee('+21.6%'); // MoM growth
    }

    public function test_user_can_store_traffic_statistic(): void
    {
        $response = $this->actingAs($this->user)->post(route('seo.traffic.store'), [
            'wordpress_site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
            'visitors_count' => 18000,
        ]);

        $response->assertRedirect(route('seo.traffic', ['site_id' => $this->site->id]));
        $this->assertDatabaseHas('traffic_stats', [
            'wordpress_site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
            'visitors_count' => 18000,
        ]);
    }

    public function test_user_cannot_update_traffic_for_another_users_site(): void
    {
        $otherSite = WordpressSite::create([
            'user_id' => $this->otherUser->id,
            'name' => 'Site Lain',
            'url' => 'https://sitelain.com',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('pwd'),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->post(route('seo.traffic.store'), [
            'wordpress_site_id' => $otherSite->id,
            'month' => 11,
            'year' => 2026,
            'visitors_count' => 5000,
        ]);

        $response->assertStatus(403);
    }

    public function test_user_can_view_keywords_page_and_manage_keywords(): void
    {
        WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 101,
            'title' => 'Berita Solo Terkini Hari Ini',
            'url' => 'https://tokosolomakmur.com/berita-solo',
            'views_count' => 1250,
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->get(route('seo.keywords', [
            'site_id' => $this->site->id,
            'month' => now()->month,
            'year' => now()->year,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Top Trending Berita');
        $response->assertSee('Berita Solo Terkini Hari Ini');
        $response->assertSee('1,250');
    }

    public function test_user_can_store_new_keyword_and_update_rank(): void
    {
        $response = $this->actingAs($this->user)->post(route('seo.keywords.store'), [
            'wordpress_site_id' => $this->site->id,
            'keyword_phrase' => 'bsw generator seo',
            'target_url' => 'https://tokosolomakmur.com/bsw-seo',
            'initial_rank' => 4,
            'month' => 11,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('seo.keywords', ['site_id' => $this->site->id]));
        $this->assertDatabaseHas('keywords', [
            'wordpress_site_id' => $this->site->id,
            'keyword_phrase' => 'bsw generator seo',
        ]);
        $this->assertDatabaseHas('keyword_rankings', [
            'google_rank' => 4,
            'month' => 11,
            'year' => 2026,
        ]);

        $keyword = Keyword::where('keyword_phrase', 'bsw generator seo')->first();

        // Update rank
        $response = $this->actingAs($this->user)->post(route('seo.keywords.ranking.store', $keyword), [
            'google_rank' => 1,
            'month' => 12,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('seo.keywords', ['site_id' => $this->site->id]));
        $this->assertDatabaseHas('keyword_rankings', [
            'keyword_id' => $keyword->id,
            'google_rank' => 1,
            'month' => 12,
            'year' => 2026,
        ]);
    }

    public function test_user_can_delete_keyword(): void
    {
        $kw = Keyword::create([
            'wordpress_site_id' => $this->site->id,
            'keyword_phrase' => 'keyword to delete',
        ]);

        $response = $this->actingAs($this->user)->delete(route('seo.keywords.destroy', $kw));
        $response->assertRedirect(route('seo.keywords', ['site_id' => $this->site->id]));

        $this->assertDatabaseMissing('keywords', ['id' => $kw->id]);
    }

    public function test_user_can_view_reports_page(): void
    {
        $response = $this->actingAs($this->user)->get(route('seo.reports', [
            'site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pusat Laporan Bulanan SEO');
        $response->assertSee('Download PDF Resmi');
    }

    public function test_user_can_download_official_pdf_report(): void
    {
        TrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
            'visitors_count' => 14000,
        ]);

        $kw = Keyword::create([
            'wordpress_site_id' => $this->site->id,
            'keyword_phrase' => 'optimasi seo solo',
        ]);

        KeywordRanking::create([
            'keyword_id' => $kw->id,
            'month' => 11,
            'year' => 2026,
            'google_rank' => 2,
        ]);

        WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 999,
            'title' => 'Panduan SEO Solo 2026',
            'url' => 'https://tokosolomakmur.com/panduan-seo',
            'seo_title' => 'Panduan Lengkap SEO Solo 2026 | BSW',
            'meta_desc' => 'Deskripsi panduan seo untuk bisnis solo.',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->get(route('seo.reports.pdf', [
            'site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
        ]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_user_can_download_csv_report(): void
    {
        $response = $this->actingAs($this->user)->get(route('seo.reports.csv', [
            'site_id' => $this->site->id,
            'month' => 11,
            'year' => 2026,
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_user_can_update_report_post_page_and_view_blogger_report(): void
    {
        $bloggerSite = \App\Models\BloggerSite::create([
            'user_id' => $this->user->id,
            'blog_id' => '987654321',
            'name' => 'Blog Laporan Bulanan',
            'url' => 'https://blog-laporan.blogspot.com',
            'google_account_email' => 'user@gmail.com',
            'access_token' => 'token',
            'status' => 'connected',
        ]);

        $post = WpPost::create([
            'blogger_site_id' => $bloggerSite->id,
            'blogger_post_id' => '555',
            'title' => 'Artikel Blogger Laporan',
            'url' => 'https://blog-laporan.blogspot.com/2026/12/artikel.html',
            'published_at' => '2026-12-02 08:00:00',
        ]);

        $this->actingAs($this->user)->patchJson(route('seo.reports.update-page', $post), [
            'google_page' => 'Page 1 (Teratas)',
        ])->assertOk()->assertJson([
            'success' => true,
            'google_page' => 'Page 1 (Teratas)',
        ]);

        $this->assertDatabaseHas('wp_posts', [
            'id' => $post->id,
            'google_page' => 'Page 1 (Teratas)',
        ]);

        $this->actingAs($this->user)->get(route('seo.reports', [
            'site_id' => 'blogger_' . $bloggerSite->id,
            'month' => 12,
            'year' => 2026,
        ]))->assertOk()
            ->assertSee('Artikel Blogger Laporan')
            ->assertDontSee('Page (Google Search)')
            ->assertDontSee('Peringkat Kata Kunci');

        $this->actingAs($this->user)->get(route('seo.reports.pdf', [
            'site_id' => 'blogger_' . $bloggerSite->id,
            'month' => 12,
            'year' => 2026,
        ]))->assertOk();
    }

    public function test_user_can_auto_check_report_post_page_via_serper_api(): void
    {
        $post = WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 777,
            'title' => 'Tips SEO Solo Terbaik',
            'url' => 'https://tokosolomakmur.com/tips-seo-solo-terbaik',
            'published_at' => '2026-12-02 08:00:00',
        ]);

        // Without API keys configured, returns helpful 422 error
        config()->set('services.serper.api_key', null);
        config()->set('services.google_cse.api_key', null);
        $this->actingAs($this->user)->postJson(route('seo.reports.auto-check', $post))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // With Serper API key configured and faked HTTP response
        config()->set('services.serper.api_key', 'test-serper-key');
        Http::fake([
            'https://google.serper.dev/search' => Http::response([
                'organic' => [
                    ['link' => 'https://tokosolomakmur.com/tips-seo-solo-terbaik'],
                    ['link' => 'https://kompetitor.com/lainnya'],
                ],
            ], 200),
        ]);

        $this->actingAs($this->user)->postJson(route('seo.reports.auto-check', $post))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'google_page' => 'Page 1 (Teratas)',
                'position' => 1,
                'provider' => 'serper',
            ]);

        $this->assertDatabaseHas('wp_posts', [
            'id' => $post->id,
            'google_page' => 'Page 1 (Teratas)',
        ]);
    }

    public function test_user_can_auto_check_report_post_page_via_google_cse_api(): void
    {
        $post = WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 778,
            'title' => 'Panduan Google CSE Solo',
            'url' => 'https://tokosolomakmur.com/panduan-google-cse',
            'published_at' => '2026-12-02 08:00:00',
        ]);

        config()->set('services.serper.api_key', null);
        config()->set('services.google_cse.api_key', 'test-cse-key');
        config()->set('services.google_cse.cx', 'test-cx-id');

        $page1Items = array_fill(0, 10, ['link' => 'https://kompetitor.com/other']);
        $page2Items = [
            ['link' => 'https://kompetitor.com/another'],
            ['link' => 'https://tokosolomakmur.com/panduan-google-cse'],
        ];

        Http::fake([
            'https://www.googleapis.com/customsearch/v1*' => Http::sequence()
                ->push(['items' => $page1Items], 200)
                ->push(['items' => $page2Items], 200),
        ]);

        $this->actingAs($this->user)->postJson(route('seo.reports.auto-check', $post))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'google_page' => 'Page 2',
                'position' => 12,
                'provider' => 'google_cse',
            ]);

        $this->assertDatabaseHas('wp_posts', [
            'id' => $post->id,
            'google_page' => 'Page 2',
        ]);
    }

    public function test_user_can_install_views_plugin_and_download_tracker_zip(): void
    {
        Http::fake([
            '*wp-json/wp/v2/plugins' => Http::sequence()
                ->push([], 200)
                ->push(['plugin' => 'post-views-counter/post-views-counter', 'status' => 'active'], 201),
        ]);

        $this->actingAs($this->user)
            ->post(route('wordpress-sites.install-views-plugin', $this->site))
            ->assertRedirect()
            ->assertSessionHas('success');

        $zipRes = $this->actingAs($this->user)
            ->get(route('seo.sites.tracker_plugin', $this->site));

        $zipRes->assertOk();
        $this->assertEquals('application/zip', $zipRes->headers->get('content-type'));
    }

    public function test_wp_sync_pulls_posts_and_updates_cache(): void
    {
        Http::fake([
            '*wp-json/wp/v2/posts*' => Http::response([
                [
                    'id' => 101,
                    'title' => ['rendered' => 'Artikel Terbit Pertama via API'],
                    'link' => 'https://tokosolomakmur.com/artikel-1',
                    'date' => '2026-11-19T10:00:00',
                    'yoast_head_json' => [
                        'title' => 'Artikel Terbit Pertama via API - Yoast SEO',
                        'description' => 'Meta description yang dioptimasi oleh Yoast SEO.',
                    ],
                ]
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post(route('seo.sites.sync', $this->site));

        $response->assertRedirect();
        $this->assertDatabaseHas('wp_posts', [
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 101,
            'title' => 'Artikel Terbit Pertama via API',
            'seo_title' => 'Artikel Terbit Pertama via API - Yoast SEO',
            'meta_desc' => 'Meta description yang dioptimasi oleh Yoast SEO.',
        ]);

        $this->site->refresh();
        $this->assertNotNull($this->site->last_synced_at);
    }

    public function test_admin_can_access_any_clients_seo_portal(): void
    {
        $response = $this->actingAs($this->admin)->get(route('seo.traffic', ['site_id' => $this->site->id]));
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->get(route('seo.keywords', ['site_id' => $this->site->id]));
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->get(route('seo.reports', ['site_id' => $this->site->id]));
        $response->assertStatus(200);
    }

    public function test_user_can_view_traffic_with_date_ranges(): void
    {
        DailyTrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'date' => now()->toDateString(),
            'visitors_count' => 10,
            'pageviews_count' => 25,
        ]);

        DailyTrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'date' => now()->subDay()->toDateString(),
            'visitors_count' => 5,
            'pageviews_count' => 12,
        ]);

        // Range: today
        $response = $this->actingAs($this->user)->get(route('seo.traffic', ['site_id' => $this->site->id, 'range' => 'today']));
        $response->assertStatus(200);
        $response->assertSee('Tayangan Hari Ini');
        $response->assertSee('10');

        // Range: 7days
        $response = $this->actingAs($this->user)->get(route('seo.traffic', ['site_id' => $this->site->id, 'range' => '7days']));
        $response->assertStatus(200);
        $response->assertSee('Tayangan (7 Hari)');
        $response->assertSee('15'); // 10 + 5

        // Range: 30days
        $response = $this->actingAs($this->user)->get(route('seo.traffic', ['site_id' => $this->site->id, 'range' => '30days']));
        $response->assertStatus(200);
        $response->assertSee('Tayangan (30 Hari)');
    }

    public function test_traffic_ajax_range_switch_returns_json(): void
    {
        $today = now()->toDateString();
        DailyTrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'date' => $today,
            'visitors_count' => 25,
            'pageviews_count' => 50,
        ]);

        $response = $this->actingAs($this->user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('seo.traffic', ['site_id' => $this->site->id, 'range' => 'today']));

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'range' => 'today',
            'periodVisitors' => 25,
            'periodPageviews' => 50,
        ]);
        $response->assertJsonStructure([
            'chartData' => ['labels', 'visitors', 'pageviews'],
        ]);
    }

    public function test_user_can_store_daily_traffic_statistic(): void
    {
        $today = now()->toDateString();
        $response = $this->actingAs($this->user)->post(route('seo.traffic.store'), [
            'wordpress_site_id' => $this->site->id,
            'date' => $today,
            'visitors_count' => 42,
        ]);

        $response->assertRedirect(route('seo.traffic', ['site_id' => $this->site->id]));
        $this->assertDatabaseHas('daily_traffic_stats', [
            'wordpress_site_id' => $this->site->id,
            'visitors_count' => 42,
        ]);
        $stat = DailyTrafficStat::where('wordpress_site_id', $this->site->id)->first();
        $this->assertEquals($today, $stat->date->format('Y-m-d'));
    }

    public function test_tracker_records_real_visit_via_api(): void
    {
        $response = $this->post(route('seo.tracker.record'), [
            'site_id' => $this->site->id,
            'url' => 'https://tokosolomakmur.com/promo',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('daily_traffic_stats', [
            'wordpress_site_id' => $this->site->id,
            'visitors_count' => 1,
        ]);
        $stat = DailyTrafficStat::where('wordpress_site_id', $this->site->id)->first();
        $this->assertEquals(now()->toDateString(), $stat->date->format('Y-m-d'));
    }

    public function test_tracker_serves_script_and_pixel(): void
    {
        $scriptRes = $this->get(route('seo.tracker.script'));
        $scriptRes->assertStatus(200);
        $scriptRes->assertHeader('Content-Type', 'application/javascript');
        $this->assertStringContainsString('bsw-tracker/record', $scriptRes->getContent());

        $pixelRes = $this->get(route('seo.tracker.pixel', ['site_id' => $this->site->id]));
        $pixelRes->assertStatus(200);
        $pixelRes->assertHeader('Content-Type', 'image/png');
    }

    public function test_tracker_records_sendbeacon_payload_and_options_preflight(): void
    {
        // Test OPTIONS preflight
        $optionsRes = $this->call('OPTIONS', route('seo.tracker.record'));
        $optionsRes->assertStatus(204);
        $optionsRes->assertHeader('Access-Control-Allow-Origin', '*');

        // Test sendBeacon text/plain JSON payload
        $payload = json_encode(['site_id' => $this->site->id, 'url' => 'https://tokosolomakmur.com/test-article']);
        $beaconRes = $this->call(
            'POST',
            route('seo.tracker.record'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'text/plain;charset=UTF-8'],
            $payload
        );
        $beaconRes->assertStatus(200);
        $beaconRes->assertJson(['success' => true]);
    }

    public function test_visit_live_post_records_view_and_redirects(): void
    {
        $targetUrl = 'https://tokosolomakmur.com/artikel-keren';

        $post = \App\Models\WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 888,
            'title' => 'Artikel Keren',
            'url' => $targetUrl,
            'views_count' => 5,
            'published_at' => now(),
        ]);

        $response = $this->get(route('seo.tracker.visit_link', [
            'site_id' => $this->site->id,
            'url' => $targetUrl,
        ]));

        $response->assertRedirect($targetUrl);

        $this->assertDatabaseHas('daily_traffic_stats', [
            'wordpress_site_id' => $this->site->id,
            'visitors_count' => 1,
            'pageviews_count' => 1,
        ]);

        $this->assertEquals(6, $post->fresh()->views_count);
    }

    public function test_sync_article_views_route(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            'tokosolomakmur.com/*' => \Illuminate\Support\Facades\Http::response(
                '<html><body><span class="td-nr-views-999">77</span></body></html>',
                200
            ),
        ]);

        $post = \App\Models\WpPost::create([
            'wordpress_site_id' => $this->site->id,
            'wp_post_id' => 999,
            'title' => 'Berita Solo',
            'url' => 'https://tokosolomakmur.com/berita-solo',
            'views_count' => 0,
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->post(route('seo.traffic.sync_views'), [
            'site_id' => $this->site->id,
        ]);

        $response->assertRedirect();
        $this->assertEquals(77, $post->fresh()->views_count);
    }

    public function test_user_can_save_gsc_settings(): void
    {
        $dummyPrivateKey = base64_decode(
            'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tCk1JSUNkUUlCQURBTkJna3Foa2lHOXcwQkFRRUZBQVNDQWw4d2dnSmJBZ0VBQW9HQkFNSUVDZDhWSWNjZXpSWFAKWTVkMzhXUUJ5bkdXMGh4ZjYybXUvQ2NOUXB2bU56SXBMVGJZdThNZkNxMHF0QkhCRklPT2FaR25UYzhYUDFSZAp5N3NSWnVCM3hxU05wM3M4Q3JvT3crZnlpQjRHZmcySkt3Y1FpdmRQbHVjVzFSajRyVnNiVWJYOUVHTGxLQUp2CkszTlNRVEFLR2RaZVRkWSszdnBCaDk5K1JOWVBBZ01CQUFFQ2dZQmJSKzhsQ0JvMlJ1V1NwMXBoLzBxUkZNNmMKbHFzUU1vamQxamhJWDFMQmFwVDVncW9GTGY5WkZCZS8xV0dYSU5KMyt0N3NhbHlQWEk2dE1Od1RqV0pxMHRMYwpxMWhCOWMrTUNja0NxbERZQUMva0dkcFpZOHhJUU9Gb056UnNBUFdMRUh4ckpBTE03djZFaG1KVDVNMUJibEVWCnJkM09xcVoxalBKYVJQMkRzUUpCQVBkOHhwY0ZQWWpzZWpQWEovVy8rdjRTSW1lSjBia0R4WnRNYjJRbnN4cTkKMGhmckRMblhvVFEzY3hNMzVoQ1pLZmdMbGtPUk0xbmk4YmVCN0pBMytMc0NRUURJc0d5TW1sT0FaTkozZCs0QgpiMjRZZzBORjZITkhDc0ZwU2VrV3Q2cVpzVlVmVFVJeEJlZHo1M0trUGg5cjIxa1ZMRko2Yzk1YWRMTlg5YmM1ClBWeTlBa0FhbllpZDVTcGc5MDJORmE1dWQxNyt3K1IvVGdzSDRxZjFzNXFuSXIzWU9tSEZ3TGwxb3dMcklxdDEKZmFWNFU0QjM5SWNNYlNrZ21ZOTFOTHZFSnNEUkFrQlY3RXNkUzdteWYvZ29WRDJmZWJEZVo5eTJvcFl3ZFdkbgpoOUIyL0gzYlBiUmZLWG5NZVdXbUZ4TGJSUW00NlBuVCtkejZObitkcE5kZ01vQ1d6akhWQWtCTUtaclhpUFFGCnRmaERHdEUvWHFiUHd1YXllcE9STXJKY04ra2dNamhtU2dLSG9DSGIzQXZtOUFDeGRodTE2c0RhMzEvUTlZRG4KakJjeU5CanlsTkxuCi0tLS0tRU5EIFBSSVZBVEUgS0VZLS0tLS0K'
        );

        $fakeJson = json_encode([
            'type' => 'service_account',
            'client_email' => 'bsw-seo@my-project.iam.gserviceaccount.com',
            'private_key' => $dummyPrivateKey,
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'oauth2.googleapis.com/*' => \Illuminate\Support\Facades\Http::response([
                'access_token' => 'fake-test-token-12345',
                'expires_in' => 3600,
            ], 200),
            'searchconsole.googleapis.com/webmasters/v3/sites' => \Illuminate\Support\Facades\Http::response([
                'siteEntry' => [
                    ['siteUrl' => 'https://tokosolomakmur.com/'],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post(route('seo.sites.gsc.settings', $this->site), [
            'gsc_site_url' => 'https://tokosolomakmur.com/',
            'gsc_json_text' => $fakeJson,
        ]);

        $response->assertRedirect();
        $this->site->refresh();
        $this->assertTrue($this->site->gsc_connected);
        $this->assertEquals('https://tokosolomakmur.com/', $this->site->gsc_site_url);
    }

    public function test_user_can_disconnect_gsc(): void
    {
        $this->site->update([
            'gsc_connected' => true,
            'gsc_site_url' => 'https://tokosolomakmur.com/',
            'gsc_service_account_json' => 'dummy',
        ]);

        $response = $this->actingAs($this->user)->delete(route('seo.sites.gsc.disconnect', $this->site));

        $response->assertRedirect();
        $this->site->refresh();
        $this->assertFalse($this->site->gsc_connected);
        $this->assertNull($this->site->gsc_service_account_json);
    }

    public function test_user_can_sync_keywords_from_gsc(): void
    {
        $dummyPrivateKey = base64_decode(
            'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tCk1JSUNkUUlCQURBTkJna3Foa2lHOXcwQkFRRUZBQVNDQWw4d2dnSmJBZ0VBQW9HQkFNSUVDZDhWSWNjZXpSWFAKWTVkMzhXUUJ5bkdXMGh4ZjYybXUvQ2NOUXB2bU56SXBMVGJZdThNZkNxMHF0QkhCRklPT2FaR25UYzhYUDFSZAp5N3NSWnVCM3hxU05wM3M4Q3JvT3crZnlpQjRHZmcySkt3Y1FpdmRQbHVjVzFSajRyVnNiVWJYOUVHTGxLQUp2CkszTlNRVEFLR2RaZVRkWSszdnBCaDk5K1JOWVBBZ01CQUFFQ2dZQmJSKzhsQ0JvMlJ1V1NwMXBoLzBxUkZNNmMKbHFzUU1vamQxamhJWDFMQmFwVDVncW9GTGY5WkZCZS8xV0dYSU5KMyt0N3NhbHlQWEk2dE1Od1RqV0pxMHRMYwpxMWhCOWMrTUNja0NxbERZQUMva0dkcFpZOHhJUU9Gb056UnNBUFdMRUh4ckpBTE03djZFaG1KVDVNMUJibEVWCnJkM09xcVoxalBKYVJQMkRzUUpCQVBkOHhwY0ZQWWpzZWpQWEovVy8rdjRTSW1lSjBia0R4WnRNYjJRbnN4cTkKMGhmckRMblhvVFEzY3hNMzVoQ1pLZmdMbGtPUk0xbmk4YmVCN0pBMytMc0NRUURJc0d5TW1sT0FaTkozZCs0QgpiMjRZZzBORjZITkhDc0ZwU2VrV3Q2cVpzVlVmVFVJeEJlZHo1M0trUGg5cjIxa1ZMRko2Yzk1YWRMTlg5YmM1ClBWeTlBa0FhbllpZDVTcGc5MDJORmE1dWQxNyt3K1IvVGdzSDRxZjFzNXFuSXIzWU9tSEZ3TGwxb3dMcklxdDEKZmFWNFU0QjM5SWNNYlNrZ21ZOTFOTHZFSnNEUkFrQlY3RXNkUzdteWYvZ29WRDJmZWJEZVo5eTJvcFl3ZFdkbgpoOUIyL0gzYlBiUmZLWG5NZVdXbUZ4TGJSUW00NlBuVCtkejZObitkcE5kZ01vQ1d6akhWQWtCTUtaclhpUFFGCnRmaERHdEUvWHFiUHd1YXllcE9STXJKY04ra2dNamhtU2dLSG9DSGIzQXZtOUFDeGRodTE2c0RhMzEvUTlZRG4KakJjeU5CanlsTkxuCi0tLS0tRU5EIFBSSVZBVEUgS0VZLS0tLS0K'
        );

        $fakeJson = json_encode([
            'type' => 'service_account',
            'client_email' => 'bsw-seo@my-project.iam.gserviceaccount.com',
            'private_key' => $dummyPrivateKey,
        ]);

        $this->site->update([
            'gsc_connected' => true,
            'gsc_site_url' => 'https://tokosolomakmur.com/',
            'gsc_service_account_json' => \Illuminate\Support\Facades\Crypt::encryptString($fakeJson),
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'oauth2.googleapis.com/*' => \Illuminate\Support\Facades\Http::response([
                'access_token' => 'fake-test-token-12345',
                'expires_in' => 3600,
            ], 200),
            'searchconsole.googleapis.com/*' => \Illuminate\Support\Facades\Http::response([
                'rows' => [
                    [
                        'keys' => ['toko solo murah', 'https://tokosolomakmur.com/toko-solo-murah'],
                        'clicks' => 88,
                        'impressions' => 1250,
                        'ctr' => 0.07,
                        'position' => 2.3,
                    ],
                    [
                        'keys' => ['distributor solo', 'https://tokosolomakmur.com/distributor-solo'],
                        'clicks' => 45,
                        'impressions' => 600,
                        'ctr' => 0.075,
                        'position' => 5.1,
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post(route('seo.sites.gsc.sync', $this->site), [
            'month' => 11,
            'year' => 2026,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('keywords', [
            'wordpress_site_id' => $this->site->id,
            'keyword_phrase' => 'toko solo murah',
            'target_url' => 'https://tokosolomakmur.com/toko-solo-murah',
        ]);

        $keyword = Keyword::where('keyword_phrase', 'toko solo murah')->first();
        $this->assertNotNull($keyword);

        $this->assertDatabaseHas('keyword_rankings', [
            'keyword_id' => $keyword->id,
            'month' => 11,
            'year' => 2026,
            'google_rank' => 2,
            'clicks' => 88,
            'impressions' => 1250,
        ]);
    }

    public function test_tracker_broadcasts_visits_across_same_domain_and_survives_original_site_deletion()
    {
        $otherUser = User::factory()->create();
        $peerSite = WordpressSite::create([
            'user_id' => $otherUser->id,
            'name' => 'Peer Toko Solo',
            'url' => 'http://www.tokosolomakmur.com/',
            'wp_username' => 'admin2',
            'wp_app_password' => 'pass2',
            'status' => 'active',
        ]);

        $response = $this->postJson(route('seo.tracker.record'), [
            'site_id' => $this->site->id,
            'url' => 'https://tokosolomakmur.com/artikel-baru',
        ]);
        $response->assertStatus(200);

        $today = now()->toDateString();
        $siteStat = DailyTrafficStat::where('wordpress_site_id', $this->site->id)->whereDate('date', $today)->first();
        $this->assertNotNull($siteStat);
        $this->assertEquals(1, $siteStat->visitors_count);
        $this->assertEquals(1, $siteStat->pageviews_count);

        $peerStat = DailyTrafficStat::where('wordpress_site_id', $peerSite->id)->whereDate('date', $today)->first();
        $this->assertNotNull($peerStat);
        $this->assertEquals(1, $peerStat->visitors_count);
        $this->assertEquals(1, $peerStat->pageviews_count);

        // Soft delete the original site (ID awal)
        $this->site->delete();

        // Incoming tracker hit still referencing the deleted original site_id
        $this->postJson(route('seo.tracker.record'), [
            'site_id' => $this->site->id,
            'url' => 'https://tokosolomakmur.com/artikel-baru',
        ])->assertStatus(200);

        // Peer site preserves historical traffic AND continues receiving new visits
        $peerStat->refresh();
        $this->assertEquals(2, $peerStat->visitors_count);
        $this->assertEquals(2, $peerStat->pageviews_count);
        $this->assertDatabaseHas('traffic_stats', [
            'wordpress_site_id' => $peerSite->id,
            'month' => now()->month,
            'year' => now()->year,
            'visitors_count' => 2,
        ]);
    }

    public function test_adding_same_domain_site_copies_existing_traffic_history()
    {
        DailyTrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'date' => now()->subDay()->toDateString(),
            'visitors_count' => 15,
            'pageviews_count' => 24,
        ]);
        TrafficStat::create([
            'wordpress_site_id' => $this->site->id,
            'month' => now()->month,
            'year' => now()->year,
            'visitors_count' => 15,
        ]);

        Http::fake([
            '*' => Http::response(['id' => 1, 'name' => 'Admin'], 200),
        ]);

        $otherUser = User::factory()->create();
        $response = $this->actingAs($otherUser)->post(route('wordpress-sites.store'), [
            'name' => 'Toko Solo Mirror',
            'url' => 'https://www.tokosolomakmur.com/',
            'wp_username' => 'admin2',
            'wp_app_password' => 'secret2',
        ]);

        $response->assertRedirect(route('wordpress-sites.index'));

        $newSite = WordpressSite::where('user_id', $otherUser->id)->first();
        $this->assertNotNull($newSite);

        $copiedDaily = DailyTrafficStat::where('wordpress_site_id', $newSite->id)
            ->whereDate('date', now()->subDay()->toDateString())
            ->first();
        $this->assertNotNull($copiedDaily);
        $this->assertEquals(15, $copiedDaily->visitors_count);
        $this->assertEquals(24, $copiedDaily->pageviews_count);
        $this->assertDatabaseHas('traffic_stats', [
            'wordpress_site_id' => $newSite->id,
            'month' => now()->month,
            'year' => now()->year,
            'visitors_count' => 15,
        ]);
    }
}
