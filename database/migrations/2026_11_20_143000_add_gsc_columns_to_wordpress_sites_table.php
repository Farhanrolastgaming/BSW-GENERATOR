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
        Schema::table('wordpress_sites', function (Blueprint $table) {
            $table->string('gsc_site_url')->nullable()->after('last_synced_at');
            $table->longText('gsc_service_account_json')->nullable()->after('gsc_site_url');
            $table->boolean('gsc_connected')->default(false)->after('gsc_service_account_json');
            $table->timestamp('gsc_last_synced_at')->nullable()->after('gsc_connected');
        });

        Schema::table('keyword_rankings', function (Blueprint $table) {
            $table->unsignedInteger('clicks')->nullable()->default(0)->after('google_rank');
            $table->unsignedInteger('impressions')->nullable()->default(0)->after('clicks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wordpress_sites', function (Blueprint $table) {
            $table->dropColumn(['gsc_site_url', 'gsc_service_account_json', 'gsc_connected', 'gsc_last_synced_at']);
        });

        Schema::table('keyword_rankings', function (Blueprint $table) {
            $table->dropColumn(['clicks', 'impressions']);
        });
    }
};
