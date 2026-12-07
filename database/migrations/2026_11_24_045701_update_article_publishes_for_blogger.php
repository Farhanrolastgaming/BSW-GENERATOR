<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('article_publishes', function (Blueprint $table) {
            $table->string('platform')->default('wordpress')->after('article_id');
            $table->unsignedBigInteger('wordpress_site_id')->nullable()->change();
            $table->foreignId('blogger_site_id')->nullable()->after('wordpress_site_id')->constrained('blogger_sites')->nullOnDelete();
            $table->string('blogger_post_id')->nullable()->after('wp_post_id');
            $table->text('blogger_url')->nullable()->after('blogger_post_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('article_publishes', function (Blueprint $table) {
            $table->dropForeign(['blogger_site_id']);
            $table->dropColumn(['platform', 'blogger_site_id', 'blogger_post_id', 'blogger_url']);
            $table->unsignedBigInteger('wordpress_site_id')->nullable(false)->change();
        });
    }
};
