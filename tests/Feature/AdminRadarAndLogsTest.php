<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\WordpressSite;
use App\Models\WpApiErrorLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRadarAndLogsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_guest_cannot_access_radar_or_logs(): void
    {
        $this->get(route('admin.radar.index'))->assertRedirect(route('login'));
        $this->get(route('admin.logs.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_radar_or_logs(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $this->actingAs($user)->get(route('admin.radar.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.logs.index'))->assertForbidden();
    }

    public function test_admin_can_view_radar_page_with_sites(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Portal Berita Solo',
            'url' => 'https://portalsolo.com',
            'wp_username' => 'editor',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.radar.index'));

        $response->assertOk();
        $response->assertSee('Daftar Website');
        $response->assertSee('Portal Berita Solo');
        $response->assertSee('https://portalsolo.com');
        $response->assertSee('Budi Santoso');
    }

    public function test_admin_can_filter_radar_by_status(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $activeSite = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Web Aktif Hijau',
            'url' => 'https://aktif.com',
            'wp_username' => 'user',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $errorSite = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Web Rusak Merah',
            'url' => 'https://rusak.com',
            'wp_username' => 'user',
            'wp_app_password' => 'secret',
            'status' => 'error',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.radar.index', ['status' => 'active']));

        $response->assertOk();
        $response->assertSee('Web Aktif Hijau');
        $response->assertDontSee('Web Rusak Merah');
    }

    public function test_admin_can_ping_single_site_via_radar(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Test Radar Ping Web',
            'url' => 'https://testping.com',
            'wp_username' => 'admin_wp',
            'wp_app_password' => 'secret_app_pw',
            'status' => 'error',
        ]);

        // Mock 200 OK
        Http::fake([
            'https://testping.com/wp-json/wp/v2/users/me*' => Http::response([
                'id' => 1,
                'name' => 'admin_wp',
            ], 200),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.sites.ping', $site));

        $response->assertOk();
        $response->assertJson([
            'status' => 'active',
        ]);

        $this->assertEquals('active', $site->fresh()->status);
        $this->assertNotNull($site->fresh()->last_checked_at);
    }

    public function test_admin_can_bulk_ping_all_sites(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site1 = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Web Site 1',
            'url' => 'https://site1.com',
            'wp_username' => 'u1',
            'wp_app_password' => 'pw1',
            'status' => 'error',
        ]);

        $site2 = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Web Site 2',
            'url' => 'https://site2.com',
            'wp_username' => 'u2',
            'wp_app_password' => 'pw2',
            'status' => 'error',
        ]);

        Http::fake([
            'https://site1.com/wp-json/wp/v2/users/me*' => Http::response(['id' => 1], 200),
            'https://site2.com/wp-json/wp/v2/users/me*' => Http::response(['id' => 2], 200),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.radar.ping-all'));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'total' => 2,
            'active' => 2,
            'error' => 0,
            'unreachable' => 0,
        ]);

        $this->assertEquals('active', $site1->fresh()->status);
        $this->assertEquals('active', $site2->fresh()->status);
    }

    public function test_admin_can_view_logs_page_activity_tab(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create(['name' => 'Ahmad Penulis']);
        $user->assignRole('user');

        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36';

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'article_generate',
            'description' => 'Mengenerate artikel AI: Panduan Wisata Kuliner',
            'ip_address' => '192.168.1.100',
            'user_agent' => $userAgent,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.logs.index', ['tab' => 'activity']));

        $response->assertOk();
        $response->assertSee('Log Sistem');
        $response->assertSee('article_generate');
        $response->assertSee('Mengenerate artikel AI: Panduan Wisata Kuliner');
        $response->assertSee('Ahmad Penulis');
        $response->assertSee($userAgent);
    }

    public function test_admin_can_view_logs_page_error_tab(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create();
        $user->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Situs Error Test',
            'url' => 'https://error-test.com',
            'wp_username' => 'user',
            'wp_app_password' => 'secret',
        ]);

        WpApiErrorLog::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'endpoint' => 'https://error-test.com/wp-json/wp/v2/posts',
            'http_status' => 401,
            'error_message' => 'Kredensial Application Password Kadaluarsa',
            'response_payload' => json_encode(['code' => 'invalid_username', 'message' => 'Unauthorized']),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.logs.index', ['tab' => 'error']));

        $response->assertOk();
        $response->assertSee('Log Error WordPress REST API');
        $response->assertSee('HTTP 401');
        $response->assertSee('https://error-test.com/wp-json/wp/v2/posts');
        $response->assertSee('Kredensial Application Password Kadaluarsa');
    }

    public function test_admin_can_clear_older_logs(): void
    {
        $admin = User::factory()->create(['name' => 'Super Admin']);
        $admin->assignRole('admin');

        // Create log older than 30 days
        $oldLog = ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'user_login',
            'description' => 'Login lama 40 hari lalu',
        ]);
        $oldLog->created_at = now()->subDays(40);
        $oldLog->save();

        // Create recent log
        $recentLog = ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'user_login',
            'description' => 'Login baru hari ini',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.logs.clear'), [
            'type' => 'activity',
            'scope' => 'older_30_days',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('activity_logs', ['id' => $oldLog->id]);
        $this->assertDatabaseHas('activity_logs', ['id' => $recentLog->id]);
    }

    public function test_admin_can_manage_security_guard_and_block_blacklisted_domains(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create();
        $user->assignRole('user');

        // Regular user cannot access Security Guard
        $this->actingAs($user)->get(route('admin.security-guard.index'))->assertForbidden();

        // Admin can view Security Guard page
        $this->actingAs($admin)->get(route('admin.security-guard.index'))
            ->assertOk()
            ->assertSee('Domain Blacklist');

        // Admin can add domain (even pasted as URL, normalized to host)
        $this->actingAs($admin)->post(route('admin.security-guard.store'), [
            'domain_or_ip' => 'https://spam-blocked.com/path',
            'reason' => 'Spam domain',
        ])->assertRedirect();

        $this->assertDatabaseHas('domain_blacklists', [
            'domain_or_ip' => 'spam-blocked.com',
            'reason' => 'Spam domain',
            'blocked_by' => $admin->id,
        ]);

        // User attempting to connect blacklisted domain is blocked
        $storeRes = $this->actingAs($user)->post(route('wordpress-sites.store'), [
            'name' => 'Blocked Site',
            'url' => 'https://spam-blocked.com',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
        ]);
        $storeRes->assertSessionHasErrors('url');
        $this->assertDatabaseMissing('wordpress_sites', ['url' => 'https://spam-blocked.com']);

        // SSRF localhost is also blocked
        $ssrfRes = $this->actingAs($user)->post(route('wordpress-sites.store'), [
            'name' => 'Localhost SSRF',
            'url' => 'http://127.0.0.1:8080',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
        ]);
        $ssrfRes->assertSessionHasErrors('url');

        // Admin can delete blacklist entry
        $blacklist = \App\Models\DomainBlacklist::where('domain_or_ip', 'spam-blocked.com')->first();
        $this->actingAs($admin)->delete(route('admin.security-guard.destroy', $blacklist))->assertRedirect();
        $this->assertDatabaseMissing('domain_blacklists', ['id' => $blacklist->id]);
    }

    public function test_admin_can_blacklist_and_unbind_connected_wordpress_and_blogger_sites(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create();
        $user->assignRole('user');

        $wpSite = \App\Models\WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'WP Client Site',
            'url' => 'https://wp-client.example.com',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
            'status' => 'connected',
        ]);

        $bloggerSite = \App\Models\BloggerSite::create([
            'user_id' => $user->id,
            'blog_id' => '1234567890',
            'name' => 'Blogger Client Blog',
            'url' => 'https://client-blog.blogspot.com',
            'google_email' => 'owner@gmail.com',
            'access_token' => 'token',
            'status' => 'connected',
        ]);

        // Security Guard index shows connected WordPress and Blogger sites
        $this->actingAs($admin)->get(route('admin.security-guard.index'))
            ->assertOk()
            ->assertSee('WP Client Site')
            ->assertSee('Blogger Client Blog');

        // Search filters connected sites by name/url/owner
        $this->actingAs($admin)->get(route('admin.security-guard.index', ['search' => 'WP Client']))
            ->assertOk()
            ->assertSee('WP Client Site')
            ->assertDontSee('Blogger Client Blog');

        // Blacklisting WordPress site adds domain to domain_blacklists and unbinds (deletes) site
        $this->actingAs($admin)->post(route('admin.security-guard.blacklist-site'), [
            'platform' => 'wordpress',
            'site_id' => $wpSite->id,
            'reason' => 'Pelanggaran WP',
        ])->assertRedirect();

        $this->assertDatabaseHas('domain_blacklists', [
            'domain_or_ip' => 'wp-client.example.com',
            'reason' => 'Pelanggaran WP',
            'blocked_by' => $admin->id,
        ]);
        $this->assertSoftDeleted('wordpress_sites', ['id' => $wpSite->id]);

        // Blacklisting Blogger site adds domain to domain_blacklists and unbinds (soft-deletes) blog
        $this->actingAs($admin)->post(route('admin.security-guard.blacklist-site'), [
            'platform' => 'blogger',
            'site_id' => $bloggerSite->id,
            'reason' => 'Pelanggaran Blogger',
        ])->assertRedirect();

        $this->assertDatabaseHas('domain_blacklists', [
            'domain_or_ip' => 'client-blog.blogspot.com',
            'reason' => 'Pelanggaran Blogger',
            'blocked_by' => $admin->id,
        ]);
        $this->assertSoftDeleted('blogger_sites', ['id' => $bloggerSite->id]);
    }

    public function test_reconnecting_unbound_wordpress_site_restores_articles_and_publish_history(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $wpSite = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Reconnect WP Site',
            'url' => 'https://reconnect-wp.example.com',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article = \App\Models\Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $wpSite->id,
            'title' => 'Artikel Tersimpan',
            'slug' => 'artikel-tersimpan',
            'content' => '<p>Konten</p>',
        ]);

        \App\Models\ArticlePublish::create([
            'article_id' => $article->id,
            'wordpress_site_id' => $wpSite->id,
            'platform' => 'wordpress',
            'status' => 'success',
            'wp_post_id' => 101,
        ]);

        // User unbinds WordPress site
        $this->actingAs($user)->delete(route('wordpress-sites.destroy', $wpSite))->assertRedirect();
        $this->assertSoftDeleted('wordpress_sites', ['id' => $wpSite->id]);
        $this->assertEquals($wpSite->id, $article->fresh()->wordpress_site_id);

        // User reconnects the same WordPress URL
        Http::fake([
            'https://reconnect-wp.example.com/wp-json/wp/v2/users/me*' => Http::response(['id' => 1], 200),
        ]);

        $this->actingAs($user)->post(route('wordpress-sites.store'), [
            'name' => 'Reconnect WP Site',
            'url' => 'https://reconnect-wp.example.com/',
            'wp_username' => 'admin',
            'wp_app_password' => 'new-secret',
        ])->assertRedirect();

        $restoredSite = WordpressSite::find($wpSite->id);
        $this->assertNotNull($restoredSite);
        $this->assertEquals('active', $restoredSite->status);
        $this->assertEquals($wpSite->id, $article->fresh()->wordpress_site_id);
        $this->assertEquals(1, $restoredSite->articlePublishes()->count());
    }
}
