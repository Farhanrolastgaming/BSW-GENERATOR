<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for daily traffic stats tracking.
     */
    public function up(): void
    {
        if (!Schema::hasTable('daily_traffic_stats')) {
            Schema::create('daily_traffic_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('wordpress_site_id')->constrained('wordpress_sites')->onDelete('cascade');
                $table->date('date')->index();
                $table->unsignedBigInteger('visitors_count')->default(0);
                $table->unsignedBigInteger('pageviews_count')->default(0);
                $table->timestamps();

                $table->unique(['wordpress_site_id', 'date']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_traffic_stats');
    }
};
