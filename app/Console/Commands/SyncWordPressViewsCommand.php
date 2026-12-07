<?php

namespace App\Console\Commands;

use App\Models\WordpressSite;
use App\Services\WordPressViewSyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncWordPressViewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wp:sync-views 
                            {site_id : ID of the WordPress site} 
                            {--limit= : Limit the number of recent articles to check} 
                            {--chunk=6 : Number of concurrent requests per chunk}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize real WordPress view counts for articles in the background';

    /**
     * Execute the console command.
     */
    public function handle(WordPressViewSyncService $syncService): int
    {
        $siteId = $this->argument('site_id');
        $site = WordpressSite::find($siteId);

        if (!$site) {
            $this->error("Site with ID {$siteId} not found.");
            return Command::FAILURE;
        }

        $limit = $this->option('limit') !== null ? (int) $this->option('limit') : null;
        $chunk = (int) $this->option('chunk');

        $this->info("Starting view sync for {$site->name} (Limit: " . ($limit ?? 'ALL') . ", Chunk: {$chunk})...");

        try {
            $result = $syncService->syncViewsForSite($site, $limit, $chunk);

            $this->info("Sync completed: {$result['total_updated']} of {$result['total_checked']} updated. Total views: {$result['total_views']}");

            \App\Models\ActivityLog::record(
                'seo_views_sync',
                "Sinkronisasi tayangan riil artikel WordPress untuk {$site->name}: {$result['total_updated']} artikel diperbarui dengan total {$result['total_views']} views terverifikasi."
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            Log::error("wp:sync-views failed for site {$siteId}: " . $e->getMessage());
            $this->error("Sync failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
