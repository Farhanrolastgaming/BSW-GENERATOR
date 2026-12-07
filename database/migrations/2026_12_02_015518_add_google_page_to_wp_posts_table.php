<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wp_posts', function (Blueprint $table) {
            $table->string('google_page', 50)->nullable()->after('views_count');
        });
    }

    public function down(): void
    {
        Schema::table('wp_posts', function (Blueprint $table) {
            $table->dropColumn('google_page');
        });
    }
};
