<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to support Google Blogger in SEO Portal (Traffic & Top Trending).
     */
    public function up(): void
    {
        if (!Schema::hasColumn('blogger_sites', 'last_synced_at')) {
            Schema::table('blogger_sites', function (Blueprint $table) {
                $table->timestamp('last_synced_at')->nullable()->after('posts_count');
            });
        }

        if (Schema::hasTable('wp_posts')) {
            Schema::table('wp_posts', function (Blueprint $table) {
                $table->unsignedBigInteger('wordpress_site_id')->nullable()->change();
                $table->unsignedBigInteger('wp_post_id')->nullable()->change();
                if (!Schema::hasColumn('wp_posts', 'blogger_site_id')) {
                    $table->foreignId('blogger_site_id')->nullable()->after('wordpress_site_id')->constrained('blogger_sites')->onDelete('cascade');
                }
                if (!Schema::hasColumn('wp_posts', 'blogger_post_id')) {
                    $table->string('blogger_post_id')->nullable()->after('wp_post_id')->index();
                }
            });
        }

        if (Schema::hasTable('keywords')) {
            Schema::table('keywords', function (Blueprint $table) {
                $table->unsignedBigInteger('wordpress_site_id')->nullable()->change();
                if (!Schema::hasColumn('keywords', 'blogger_site_id')) {
                    $table->foreignId('blogger_site_id')->nullable()->after('wordpress_site_id')->constrained('blogger_sites')->onDelete('cascade');
                }
            });
        }

        if (Schema::hasTable('traffic_stats')) {
            Schema::table('traffic_stats', function (Blueprint $table) {
                $table->unsignedBigInteger('wordpress_site_id')->nullable()->change();
                if (!Schema::hasColumn('traffic_stats', 'blogger_site_id')) {
                    $table->foreignId('blogger_site_id')->nullable()->after('wordpress_site_id')->constrained('blogger_sites')->onDelete('cascade');
                }
            });
        }

        if (Schema::hasTable('daily_traffic_stats')) {
            Schema::table('daily_traffic_stats', function (Blueprint $table) {
                $table->unsignedBigInteger('wordpress_site_id')->nullable()->change();
                if (!Schema::hasColumn('daily_traffic_stats', 'blogger_site_id')) {
                    $table->foreignId('blogger_site_id')->nullable()->after('wordpress_site_id')->constrained('blogger_sites')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['daily_traffic_stats', 'traffic_stats', 'keywords'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'blogger_site_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['blogger_site_id']);
                    $table->dropColumn('blogger_site_id');
                });
            }
        }

        if (Schema::hasTable('wp_posts')) {
            Schema::table('wp_posts', function (Blueprint $table) {
                if (Schema::hasColumn('wp_posts', 'blogger_site_id')) {
                    $table->dropForeign(['blogger_site_id']);
                    $table->dropColumn('blogger_site_id');
                }
                if (Schema::hasColumn('wp_posts', 'blogger_post_id')) {
                    $table->dropColumn('blogger_post_id');
                }
            });
        }

        if (Schema::hasColumn('blogger_sites', 'last_synced_at')) {
            Schema::table('blogger_sites', function (Blueprint $table) {
                $table->dropColumn('last_synced_at');
            });
        }
    }
};
