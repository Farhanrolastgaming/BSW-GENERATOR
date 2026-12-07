<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->foreignId('wordpress_site_id')->nullable()->after('user_id')->constrained('wordpress_sites')->nullOnDelete();
        });

        // Backfill existing articles from article_publishes if available
        try {
            DB::statement("
                UPDATE articles a
                INNER JOIN article_publishes ap ON a.id = ap.article_id
                SET a.wordpress_site_id = ap.wordpress_site_id
                WHERE a.wordpress_site_id IS NULL
            ");
        } catch (\Exception $e) {
            // Ignore if tables are empty or query fails on fresh installs
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['wordpress_site_id']);
            $table->dropColumn('wordpress_site_id');
        });
    }
};
