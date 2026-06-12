<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\OrderConfirmation;
use Illuminate\Support\Facades\Notification;

class SendOrderConfirmation
{
    public function handle(OrderPlaced $event): void
    {
        // Guests have no User account — route the mail to the order email.
        Notification::route('mail', $event->order->email)
            ->notify(new OrderConfirmation($event->order));
    }
}
