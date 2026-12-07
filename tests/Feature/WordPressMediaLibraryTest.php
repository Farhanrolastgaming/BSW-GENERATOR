<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\WordpressSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WordPressMediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_fetch_media_for_another_users_site(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $owner->id,
            'name' => 'Owner Site',
            'url' => 'https://example.com',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('pass'),
            'status' => 'active',
        ]);

        $response = $this
            ->actingAs($otherUser)
            ->getJson(route('wordpress-sites.media-library', $site));

        $response->assertStatus(403);
    }

    public function test_user_can_fetch_media_library_from_wordpress(): void
    {
        $user = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'User Site',
            'url' => 'https://example.com',
            'wp_username' => 'admin',
            'wp_app_password' => Crypt::encryptString('secret123'),
            'status' => 'active',
        ]);

        Http::fake([
            'https://example.com/wp-json/wp/v2/media*' => Http::response([
                [
                    'id' => 101,
                    'source_url' => 'https://example.com/wp-content/uploads/2026/11/sample-hotel.jpg',
                    'title' => ['rendered' => 'Sample Hotel Photo'],
                    'alt_text' => 'Hotel Room View',
                    'date' => '2026-11-20T10:00:00',
                    'media_details' => [
                        'sizes' => [
                            'medium' => [
                                'source_url' => 'https://example.com/wp-content/uploads/2026/11/sample-hotel-300x200.jpg',
                            ]
                        ]
                    ]
                ]
            ], 200, [
                'X-WP-Total' => 1,
                'X-WP-TotalPages' => 1,
            ]),
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson(route('wordpress-sites.media-library', ['wordpress_site' => $site, 'page' => 1]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'page' => 1,
            'total' => 1,
            'total_pages' => 1,
            'data' => [
                [
                    'id' => 101,
                    'url' => 'https://example.com/wp-content/uploads/2026/11/sample-hotel.jpg',
                    'thumbnail_url' => 'https://example.com/wp-content/uploads/2026/11/sample-hotel-300x200.jpg',
                    'title' => 'Hotel Room View',
                    'alt' => 'Hotel Room View',
                ]
            ]
        ]);
    }

    public function test_user_can_set_image_url_ajax_and_syncs_content(): void
    {
        $user = User::factory()->create();

        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Tips Menginap Murah',
            'slug' => 'tips-menginap-murah',
            'content' => '<h2>Panduan Memilih Hotel</h2><p>Berikut adalah tips praktis...</p>',
        ]);

        $imageUrl = 'https://example.com/wp-content/uploads/hotel-utama.jpg';

        $response = $this
            ->actingAs($user)
            ->postJson(route('articles.set-image-url-ajax', $article), [
                'image_url' => $imageUrl,
                'current_content' => $article->content,
                'current_title' => $article->title,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'image_url' => $imageUrl,
        ]);

        $article->refresh();
        $this->assertEquals($imageUrl, $article->featured_image_url);
        $this->assertStringContainsString('featured-content-img', $article->content);
        $this->assertStringContainsString($imageUrl, $article->content);
    }

    public function test_user_cannot_set_image_url_for_other_users_article(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $article = Article::create([
            'user_id' => $owner->id,
            'title' => 'Artikel Rahasia',
            'slug' => 'artikel-rahasia',
            'content' => '<p>Konten</p>',
        ]);

        $response = $this
            ->actingAs($otherUser)
            ->postJson(route('articles.set-image-url-ajax', $article), [
                'image_url' => 'https://example.com/foto.jpg',
            ]);

        $response->assertStatus(403);
    }
}

