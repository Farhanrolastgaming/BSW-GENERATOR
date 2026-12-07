<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticlePublish;
use App\Models\User;
use App\Models\WordpressSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminContentTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_guest_cannot_access_content_tracking(): void
    {
        $response = $this->get(route('admin.content-tracking.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_content_tracking(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get(route('admin.content-tracking.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_view_content_tracking_page_with_articles(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create(['name' => 'Penulis Satu', 'email' => 'penulis1@example.com']);
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Portal Berita Nasional',
            'url' => 'https://portalberitanasional.com',
            'wp_username' => 'editor',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        // 1. Article with Published status
        $publishedArticle = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Politik Terbit Live',
            'slug' => 'artikel-politik-terbit-live',
            'content' => '<p>Konten</p>',
            'focus_keyword' => 'Politik Nasional',
        ]);

        ArticlePublish::create([
            'article_id' => $publishedArticle->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 101,
            'status' => 'success',
            'published_at' => now(),
        ]);

        // 2. Article with Draft status
        $draftArticle = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Wisata Draft di WP',
            'slug' => 'artikel-wisata-draft-di-wp',
            'content' => '<p>Konten</p>',
        ]);

        ArticlePublish::create([
            'article_id' => $draftArticle->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 102,
            'status' => 'draft',
        ]);

        // 3. Article saved only locally
        $localArticle = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Kuliner Lokal Saja',
            'slug' => 'artikel-kuliner-lokal-saja',
            'content' => '<p>Konten</p>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.content-tracking.index'));

        $response->assertOk();
        $response->assertSee('Tracking Konten Pengguna');
        $response->assertSee('Artikel Politik Terbit Live');
        $response->assertSee('Artikel Wisata Draft di WP');
        $response->assertSee('Artikel Kuliner Lokal Saja');
        $response->assertSee('Sudah Terbit');
        $response->assertSee('Draft');
        $response->assertSee('Disimpan di Lokal');
        $response->assertSee('Penulis Satu');
        $response->assertSee('Portal Berita Nasional');
    }

    public function test_admin_can_filter_content_tracking_by_status(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Portal Berita',
            'url' => 'https://portalberita.com',
            'wp_username' => 'editor',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article1 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Satu Sudah Terbit',
            'slug' => 'artikel-satu-sudah-terbit',
            'content' => '<p>Konten</p>',
        ]);

        ArticlePublish::create([
            'article_id' => $article1->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 201,
            'status' => 'success',
            'published_at' => now(),
        ]);

        $article2 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Dua Lokal Saja',
            'slug' => 'artikel-dua-lokal-saja',
            'content' => '<p>Konten</p>',
        ]);

        // Filter status 'published'
        $response = $this->actingAs($admin)->get(route('admin.content-tracking.index', ['status' => 'published']));

        $response->assertOk();
        $response->assertSee('Artikel Satu Sudah Terbit');
        $response->assertDontSee('Artikel Dua Lokal Saja');
    }

    public function test_admin_can_filter_content_tracking_by_author_keyword(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author1 = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $author1->assignRole('user');

        $author2 = User::factory()->create(['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com']);
        $author2->assignRole('user');

        Article::create([
            'user_id' => $author1->id,
            'title' => 'Artikel Spesial oleh Budi',
            'slug' => 'artikel-spesial-oleh-budi',
            'content' => '<p>Konten Budi</p>',
        ]);

        Article::create([
            'user_id' => $author2->id,
            'title' => 'Artikel Eksklusif oleh Siti',
            'slug' => 'artikel-eksklusif-oleh-siti',
            'content' => '<p>Konten Siti</p>',
        ]);

        // Filter by author keyword "Budi"
        $response = $this->actingAs($admin)->get(route('admin.content-tracking.index', ['author' => 'Budi']));

        $response->assertOk();
        $response->assertSee('Artikel Spesial oleh Budi');
        $response->assertDontSee('Artikel Eksklusif oleh Siti');

        // Filter by author email "siti@example.com"
        $responseEmail = $this->actingAs($admin)->get(route('admin.content-tracking.index', ['author' => 'siti@example.com']));

        $responseEmail->assertOk();
        $responseEmail->assertSee('Artikel Eksklusif oleh Siti');
        $responseEmail->assertDontSee('Artikel Spesial oleh Budi');
    }

    public function test_admin_can_filter_content_tracking_by_site_keyword_or_domain(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site1 = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Kabar Jogja Terkini',
            'url' => 'https://kabarjogja.id',
            'wp_username' => 'u1',
            'wp_app_password' => 'pw1',
            'status' => 'active',
        ]);

        $site2 = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Warta Bandung Juara',
            'url' => 'https://wartabandung.com',
            'wp_username' => 'u2',
            'wp_app_password' => 'pw2',
            'status' => 'active',
        ]);

        Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site1->id,
            'title' => 'Berita Hangat dari Jogja',
            'slug' => 'berita-hangat-dari-jogja',
            'content' => '<p>Konten</p>',
        ]);

        Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site2->id,
            'title' => 'Informasi Kuliner di Bandung',
            'slug' => 'informasi-kuliner-di-bandung',
            'content' => '<p>Konten</p>',
        ]);

        // Filter by site name "Kabar Jogja"
        $response = $this->actingAs($admin)->get(route('admin.content-tracking.index', ['site' => 'Kabar Jogja']));
        $response->assertOk();
        $response->assertSee('Berita Hangat dari Jogja');
        $response->assertDontSee('Informasi Kuliner di Bandung');

        // Filter by domain URL "wartabandung.com"
        $responseDomain = $this->actingAs($admin)->get(route('admin.content-tracking.index', ['site' => 'wartabandung.com']));
        $responseDomain->assertOk();
        $responseDomain->assertSee('Informasi Kuliner di Bandung');
        $responseDomain->assertDontSee('Berita Hangat dari Jogja');
    }

    public function test_admin_can_export_content_tracking_to_csv(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Jogja Media',
            'url' => 'https://jogjamedia.com',
            'wp_username' => 'budi',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Wisata Malioboro Jogja',
            'slug' => 'wisata-malioboro-jogja',
            'content' => '<p>Konten</p>',
            'focus_keyword' => 'Malioboro',
        ]);

        ArticlePublish::create([
            'article_id' => $article->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 301,
            'status' => 'success',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.content-tracking.export'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertTrue(str_contains($response->headers->get('Content-Disposition'), 'attachment; filename='));

        // Capture streamed content
        $content = $response->streamedContent();

        $this->assertStringContainsString('Domain Web', $content);
        $this->assertStringContainsString('Judul Artikel', $content);
        $this->assertStringContainsString('Author', $content);
        $this->assertStringContainsString('Wisata Malioboro Jogja', $content);
        $this->assertStringContainsString('Jogja Media', $content);
        $this->assertStringContainsString('Budi Santoso', $content);
        $this->assertStringContainsString('Sudah Terbit', $content);
    }

    public function test_admin_can_export_selected_articles_to_csv_via_checkbox(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Solo Raya News',
            'url' => 'https://solorayanews.com',
            'wp_username' => 'author',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article1 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Terpilih A',
            'slug' => 'artikel-terpilih-a',
            'content' => '<p>Konten A</p>',
        ]);

        $article2 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Tidak Dipilih B',
            'slug' => 'artikel-tidak-dipilih-b',
            'content' => '<p>Konten B</p>',
        ]);

        // Post selective export with article_ids
        $response = $this->actingAs($admin)->post(route('admin.content-tracking.export'), [
            'article_ids' => [$article1->id],
        ]);

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString('Artikel Terpilih A', $content);
        $this->assertStringNotContainsString('Artikel Tidak Dipilih B', $content);
    }

    public function test_admin_can_export_content_tracking_to_formatted_xlsx(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create(['name' => 'Siti Rahma', 'email' => 'siti@example.com']);
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Portal Semarang',
            'url' => 'https://portalsemarang.com',
            'wp_username' => 'siti',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Wisata Kota Lama Semarang',
            'slug' => 'wisata-kota-lama-semarang',
            'content' => '<p>Konten Kota Lama</p>',
            'focus_keyword' => 'Kota Lama',
        ]);

        ArticlePublish::create([
            'article_id' => $article->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 501,
            'status' => 'success',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.content-tracking.export-xlsx'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertTrue(str_contains($response->headers->get('Content-Disposition'), '.xlsx'));

        $content = $response->streamedContent();
        // An XLSX file is a ZIP archive, starting with 'PK'
        $this->assertStringStartsWith("PK", $content);
        $this->assertGreaterThan(1000, strlen($content));
    }

    public function test_admin_can_export_selected_articles_to_xlsx_via_checkbox(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $author = User::factory()->create();
        $author->assignRole('user');

        $site = WordpressSite::create([
            'user_id' => $author->id,
            'name' => 'Portal Surabaya',
            'url' => 'https://portalsurabaya.com',
            'wp_username' => 'author',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $article1 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Surabaya Terpilih',
            'slug' => 'artikel-surabaya-terpilih',
            'content' => '<p>Konten</p>',
        ]);

        $article2 = Article::create([
            'user_id' => $author->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Surabaya Diabaikan',
            'slug' => 'artikel-surabaya-diabaikan',
            'content' => '<p>Konten</p>',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.content-tracking.export-xlsx'), [
            'article_ids' => [$article1->id],
        ]);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertTrue(str_contains($response->headers->get('Content-Disposition'), '.xlsx'));

        $content = $response->streamedContent();
        $this->assertStringStartsWith("PK", $content);
    }
}
