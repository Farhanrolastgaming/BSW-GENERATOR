<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for BSW SEO Client Portal.
     */
    public function up(): void
    {
        // 1. Add last_synced_at to wordpress_sites
        if (!Schema::hasColumn('wordpress_sites', 'last_synced_at')) {
            Schema::table('wordpress_sites', function (Blueprint $table) {
                $table->timestamp('last_synced_at')->nullable()->after('last_checked_at');
            });
        }

        // 2. Synced WordPress Posts (WP_POSTS)
        if (!Schema::hasTable('wp_posts')) {
            Schema::create('wp_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('wordpress_site_id')->constrained('wordpress_sites')->onDelete('cascade');
                $table->unsignedBigInteger('wp_post_id')->index();
                $table->string('title');
                $table->string('url')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('meta_desc')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->unique(['wordpress_site_id', 'wp_post_id']);
            });
        }

        // 3. Target Keywords (KEYWORDS)
        if (!Schema::hasTable('keywords')) {
            Schema::create('keywords', function (Blueprint $table) {
                $table->id();
                $table->foreignId('wordpress_site_id')->constrained('wordpress_sites')->onDelete('cascade');
                $table->string('keyword_phrase');
                $table->string('target_url')->nullable();
                $table->timestamps();
            });
        }

        // 4. Keyword Rankings History (KEYWORD_RANKINGS)
        if (!Schema::hasTable('keyword_rankings')) {
            Schema::create('keyword_rankings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('keyword_id')->constrained('keywords')->onDelete('cascade');
                $table->integer('google_rank')->default(0); // 1-100, 0 = unranked
                $table->unsignedSmallInteger('month'); // 1-12
                $table->unsignedSmallInteger('year');  // e.g. 2026
                $table->timestamps();

                $table->unique(['keyword_id', 'month', 'year']);
            });
        }

        // 5. Monthly Traffic Stats (TRAFFIC_STATS)
        if (!Schema::hasTable('traffic_stats')) {
            Schema::create('traffic_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('wordpress_site_id')->constrained('wordpress_sites')->onDelete('cascade');
                $table->unsignedBigInteger('visitors_count')->default(0);
                $table->unsignedSmallInteger('month'); // 1-12
                $table->unsignedSmallInteger('year');  // e.g. 2026
                $table->timestamps();

                $table->unique(['wordpress_site_id', 'month', 'year']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traffic_stats');
        Schema::dropIfExists('keyword_rankings');
        Schema::dropIfExists('keywords');
        Schema::dropIfExists('wp_posts');

        if (Schema::hasColumn('wordpress_sites', 'last_synced_at')) {
            Schema::table('wordpress_sites', function (Blueprint $table) {
                $table->dropColumn('last_synced_at');
            });
        }
    }
};
