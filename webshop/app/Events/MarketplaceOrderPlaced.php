<?php

namespace App\Events;

use App\Models\MarketplaceOrder;
use Illuminate\Foundation\Events\Dispatchable;

/** A direct marketplace purchase (fixed-price or mixed buy-now) was completed. */
class MarketplaceOrderPlaced
{
    use Dispatchable;

    public function __construct(public MarketplaceOrder $order) {}
}
