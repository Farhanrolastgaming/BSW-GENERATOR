<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wordpress_sites', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('blogger_sites', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('wordpress_sites', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('blogger_sites', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
