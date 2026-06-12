<?php

namespace App\Listeners;

use App\Events\BidPlaced;
use App\Notifications\OutbidNotification;

class NotifyOutbidBidder
{
    public function handle(BidPlaced $event): void
    {
        $bid = $event->bid;

        $previousHighest = $bid->listing->bids()
            ->where('id', '!=', $bid->id)
            ->orderByDesc('amount_ore')
            ->orderByDesc('id')
            ->first();

        // Notify only when someone else actually held the lead.
        if ($previousHighest !== null && $previousHighest->user_id !== $bid->user_id) {
            $previousHighest->user->notify(new OutbidNotification($bid));
        }
    }
}
