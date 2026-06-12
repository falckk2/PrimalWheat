<?php

namespace App\Listeners;

use App\Events\AuctionWon;
use App\Notifications\AuctionWonNotification;
use App\Notifications\ListingSoldNotification;

class NotifyAuctionResult
{
    public function handle(AuctionWon $event): void
    {
        $event->order->buyer->notify(new AuctionWonNotification($event->order));
        $event->order->listing->seller->notify(new ListingSoldNotification($event->order));
    }
}
