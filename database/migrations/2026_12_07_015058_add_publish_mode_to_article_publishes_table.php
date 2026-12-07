<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_publishes', function (Blueprint $table) {
            $table->string('publish_mode', 20)->default('publish')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('article_publishes', function (Blueprint $table) {
            $table->dropColumn('publish_mode');
        });
    }
};
