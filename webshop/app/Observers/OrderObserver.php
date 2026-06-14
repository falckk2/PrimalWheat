<?php

namespace App\Observers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\OrderShipped;
use Illuminate\Support\Facades\Notification;

class OrderObserver
{
    /** Email the customer when an admin marks the order as shipped. */
    public function updated(Order $order): void
    {
        if (
            $order->wasChanged('status')
            && $order->status === OrderStatus::Shipped
            && $order->getOriginal('status') !== OrderStatus::Shipped
        ) {
            Notification::route('mail', $order->email)->notify(new OrderShipped($order));
        }
    }
}
