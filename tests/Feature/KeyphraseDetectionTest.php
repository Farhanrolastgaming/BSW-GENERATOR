<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\WordpressSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class KeyphraseDetectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_check_keyphrase(): void
    {
        $response = $this->getJson(route('articles.check-keyphrase', [
            'site_id' => 1,
            'keyword' => 'wisata solo'
        ]));

        $response->assertUnauthorized();
    }

    public function test_keyphrase_returns_available_when_not_used(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Wisata',
            'url' => 'https://wisata.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'panduan kuliner malam'
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'available',
            'used' => false,
            'message' => 'Keyphrase bisa digunakan.'
        ]);
    }

    public function test_keyphrase_returns_used_when_already_exists_for_target_site(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Wisata',
            'url' => 'https://wisata.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Eksplorasi Wisata Kuliner Solo Legendaris',
            'slug' => 'eksplorasi-wisata-kuliner-solo',
            'content' => '<p>Konten artikel...</p>',
            'focus_keyword' => 'wisata kuliner solo',
        ]);

        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'wisata kuliner solo'
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'used',
            'used' => true,
            'message' => 'Keyphrase ini sudah pernah digunakan.',
            'article' => [
                'id' => $article->id,
                'title' => 'Eksplorasi Wisata Kuliner Solo Legendaris',
            ]
        ]);
    }

    public function test_keyphrase_detection_is_case_insensitive(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Wisata',
            'url' => 'https://wisata.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Hotel Murah di Solo',
            'slug' => 'hotel-murah-di-solo',
            'content' => '<p>Konten artikel...</p>',
            'focus_keyword' => 'hotel murah solo',
        ]);

        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => '  HOTEL MURAH SOLO  '
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'used',
            'used' => true,
            'message' => 'Keyphrase ini sudah pernah digunakan.'
        ]);
    }

    public function test_keyphrase_detection_is_scoped_to_specific_site_only(): void
    {
        $user = User::factory()->create();

        $siteA = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Site A',
            'url' => 'https://sitea.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $siteB = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Site B',
            'url' => 'https://siteb.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        // Keyword used on Site A
        Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $siteA->id,
            'title' => 'Wisata Jogja Terpopuler',
            'slug' => 'wisata-jogja-terpopuler',
            'content' => '<p>Konten...</p>',
            'focus_keyword' => 'wisata jogja',
        ]);

        // Checking on Site B should be available!
        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $siteB->id,
            'keyword' => 'wisata jogja'
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'available',
            'used' => false,
            'message' => 'Keyphrase bisa digunakan.'
        ]);
    }

    public function test_user_cannot_check_keyphrase_for_other_users_site(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $owner->id,
            'name' => 'Owner Site',
            'url' => 'https://owner.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        $response = $this->actingAs($otherUser)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'rahasia'
        ]));

        $response->assertNotFound();
    }

    public function test_keyphrase_detects_post_synced_from_wordpress_in_wp_posts(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Hotel Site',
            'url' => 'https://hotel.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        \App\Models\WpPost::create([
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 888,
            'title' => 'Panduan Reservasi Kamar Hotel Syariah',
            'seo_title' => 'Reservasi Kamar Hotel Syariah Solo',
            'url' => 'https://hotel.test/reservasi-kamar',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'reservasi kamar hotel'
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'used',
            'used' => true,
            'message' => 'Keyphrase ini sudah pernah digunakan.',
            'article' => [
                'title' => 'Panduan Reservasi Kamar Hotel Syariah',
            ]
        ]);
    }

    public function test_keyphrase_detects_overlap_in_article_title(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Solo News',
            'url' => 'https://solonews.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => '9 Tips Cari Promo Hotel Murah untuk Liburan Hemat',
            'slug' => 'tips-cari-promo-hotel-murah',
            'content' => '<p>Konten...</p>',
            'focus_keyword' => 'tips cari promo hotel',
        ]);

        $response = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'promo hotel murah'
        ]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'used',
            'used' => true,
            'message' => 'Keyphrase ini sudah pernah digunakan.'
        ]);
    }

    public function test_keyphrase_does_not_false_positive_on_empty_keyword_or_partial_word_substring(): void
    {
        $user = User::factory()->create();
        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'News Site',
            'url' => 'https://news.test',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret'),
            'status' => 'active',
        ]);

        // Article with empty focus_keyword and title containing "Kepolisian" & "Kecamatan"
        Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Berita Kepolisian di Kecamatan Solo',
            'slug' => 'berita-kepolisian-kecamatan-solo',
            'content' => '<p>Konten...</p>',
            'focus_keyword' => '',
        ]);

        // "pola" is inside "kepolisian" if only substring matched, must NOT match!
        $res1 = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'pola hidup sehat',
        ]));
        $res1->assertOk()->assertJson(['status' => 'available', 'used' => false]);

        // "cat" is inside "kecamatan", must NOT match!
        $res2 = $this->actingAs($user)->getJson(route('articles.check-keyphrase', [
            'site_id' => $site->id,
            'keyword' => 'cat tembok',
        ]));
        $res2->assertOk()->assertJson(['status' => 'available', 'used' => false]);
    }
}
