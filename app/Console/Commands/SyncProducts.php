<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ProductSyncService;

class SyncProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Synchronize products from the Devaito API";

    /**
     * Execute the console command.
     *
     * @param ProductSyncService $syncService
     * @return int
     */
    public function handle(ProductSyncService $syncService): int
    {
        $this->info('Starting product synchronization...');
        $count = $syncService->sync();
        $this->info("Finished synchronization: {$count} products updated.");
        return self::SUCCESS;
    }
}
