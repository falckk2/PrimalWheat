<?php

namespace App\Listeners;

use App\Events\MarketplaceOrderPlaced;
use App\Notifications\ListingSoldNotification;

class NotifySellerOfSale
{
    public function handle(MarketplaceOrderPlaced $event): void
    {
        $event->order->listing->seller->notify(new ListingSoldNotification($event->order));
    }
}
