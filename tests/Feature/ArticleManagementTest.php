<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\WordpressSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_index_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Sample Article SEO',
            'slug' => 'sample-article-seo',
            'content' => '<p>Content</p>',
            'focus_keyword' => 'Sample Keyword',
            'categories' => ['Teknologi', 'Bisnis'],
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('articles.index'));

        $response->assertOk();
        $response->assertSee('Sample Article SEO');
        $response->assertSee('Teknologi');
        $response->assertSee('Bisnis');
    }

    public function test_user_can_bulk_delete_articles(): void
    {
        $user = User::factory()->create();

        $article1 = Article::create([
            'user_id' => $user->id,
            'title' => 'Article One',
            'slug' => 'article-one',
            'content' => '<p>Content 1</p>',
        ]);

        $article2 = Article::create([
            'user_id' => $user->id,
            'title' => 'Article Two',
            'slug' => 'article-two',
            'content' => '<p>Content 2</p>',
        ]);

        $article3 = Article::create([
            'user_id' => $user->id,
            'title' => 'Article Three',
            'slug' => 'article-three',
            'content' => '<p>Content 3</p>',
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('articles.bulk-destroy'), [
                'article_ids' => [$article1->id, $article2->id],
            ]);

        $response->assertRedirect(route('articles.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('articles', ['id' => $article1->id]);
        $this->assertDatabaseMissing('articles', ['id' => $article2->id]);
        $this->assertDatabaseHas('articles', ['id' => $article3->id]);
    }

    public function test_user_cannot_bulk_delete_other_users_articles(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $articleOtherUser = Article::create([
            'user_id' => $user2->id,
            'title' => 'Other User Article',
            'slug' => 'other-user-article',
            'content' => '<p>Content</p>',
        ]);

        $response = $this
            ->actingAs($user1)
            ->post(route('articles.bulk-destroy'), [
                'article_ids' => [$articleOtherUser->id],
            ]);

        $response->assertRedirect(route('articles.index'));

        // The article must still exist in the database!
        $this->assertDatabaseHas('articles', ['id' => $articleOtherUser->id]);
    }

    public function test_bulk_delete_returns_json_for_ajax_request(): void
    {
        $user = User::factory()->create();

        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Article for Ajax Delete',
            'slug' => 'article-ajax-delete',
            'content' => '<p>Content</p>',
        ]);

        $response = $this
            ->actingAs($user)
            ->postJson(route('articles.bulk-destroy'), [
                'article_ids' => [$article->id],
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'deleted_count' => 1,
        ]);

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_publication_create_page_renders_with_auto_locked_target_site(): void
    {
        $user = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Berita Utama',
            'url' => 'https://portalberitautama.com',
            'wp_username' => 'editor',
            'wp_app_password' => 'secret-app-password',
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Panduan Pilkada Solo 2024',
            'slug' => 'panduan-pilkada-solo-2024',
            'content' => '<p>Isi artikel pilkada</p>',
            'focus_keyword' => 'Pilkada Solo',
            'categories' => ['Politik'],
            'tags' => 'pilkada, solo',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('mass-publish.create', $article));

        $response->assertOk();
        $response->assertSee('Publikasi Artikel ke WordPress');
        $response->assertSee('Portal Berita Utama');
        $response->assertSee('Panduan Pilkada Solo 2024');
        $response->assertSee('Pilkada Solo');
        $response->assertSee('Politik');
        $response->assertSee('selectedSiteIdInput');
    }

    public function test_publication_status_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Portal Berita Utama',
            'url' => 'https://portalberitautama.com',
            'wp_username' => 'editor',
            'wp_app_password' => 'secret-app-password',
            'status' => 'active',
        ]);

        $article = Article::create([
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => 'Artikel Terbit',
            'slug' => 'artikel-terbit',
            'content' => '<p>Konten</p>',
        ]);

        \App\Models\ArticlePublish::create([
            'article_id' => $article->id,
            'wordpress_site_id' => $site->id,
            'wp_post_id' => 991,
            'status' => 'success',
            'published_at' => now(),
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('mass-publish.status', $article));

        $response->assertOk();
        $response->assertSee('Status Publikasi Artikel');
        $response->assertSee('Portal Berita Utama');
        $response->assertSee('Post ID: #991');
        $response->assertSee('Sukses');
    }

    public function test_articles_create_shows_yoast_and_aioseo_options(): void
    {
        $user = User::factory()->create();

        WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'Test WP Site',
            'url' => 'https://testsite.com',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get(route('articles.create'));
        $response->assertOk();
        $response->assertSee('Yoast');
        $response->assertSee('AIOSEO');
    }

    public function test_user_can_generate_article_with_aioseo_plugin_selected(): void
    {
        $user = User::factory()->create();

        $site = WordpressSite::create([
            'user_id' => $user->id,
            'name' => 'AIOSEO Target Site',
            'url' => 'https://aioseo-target.com',
            'wp_username' => 'admin',
            'wp_app_password' => 'secret',
            'status' => 'active',
        ]);

        $mockAiService = $this->createMock(\App\Services\AiContentService::class);
        $mockAiService->expects($this->once())
            ->method('generateArticle')
            ->with($user->id, $this->callback(fn ($params) => ($params['seo_plugin'] ?? null) === 'aioseo'))
            ->willReturn([
                'status' => 'success',
                'title' => '7 Cara Cepat Optimasi SEO Website',
                'content' => '<h2><strong>7 Cara Cepat Optimasi SEO Website</strong></h2><p>Optimasi SEO website...</p>',
                'focus_keyword' => 'optimasi seo website',
                'meta_description' => 'Pelajari 7 cara cepat optimasi seo website agar ranking naik.',
                'tags' => 'seo, aioseo',
            ]);
        $this->app->instance(\App\Services\AiContentService::class, $mockAiService);

        $response = $this->actingAs($user)->post(route('articles.generate'), [
            'target_site' => 'wp_' . $site->id,
            'keyword' => 'optimasi seo website',
            'seo_plugin' => 'aioseo',
            'style' => 'listicle',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'wordpress_site_id' => $site->id,
            'title' => '7 Cara Cepat Optimasi SEO Website',
            'seo_plugin' => 'aioseo',
        ]);
    }
}
