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
    protected $description = 'Synchronise les produits depuis l’API Devaito';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ProductSyncService $syncService): int
    {
        $this->info('Démarrage de la synchronisation des produits...');
        $count = $syncService->sync();
        $this->info("Synchronisation terminée : {$count} produits mis à jour.");
        return self::SUCCESS;
    }
}
