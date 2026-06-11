<?php

namespace App\Console\Commands;

use App\Services\Marketplace\MarketplaceService;
use Illuminate\Console\Command;

class CloseAuctions extends Command
{
    protected $signature = 'marketplace:close-auctions';

    protected $description = 'Close ended auctions and create orders for the winning bidders';

    public function handle(MarketplaceService $marketplace): int
    {
        $closed = $marketplace->closeEndedAuctions();

        $this->info("Closed {$closed} auction(s).");

        return self::SUCCESS;
    }
}
