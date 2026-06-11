<?php

namespace App\Events;

use App\Models\MarketplaceOrder;
use Illuminate\Foundation\Events\Dispatchable;

class AuctionWon
{
    use Dispatchable;

    public function __construct(public MarketplaceOrder $order) {}
}
