<?php

namespace App\Notifications;

use App\Enums\DeliveryMethod;
use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderShipped extends Notification
{
    public function __construct(private Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $destination = $this->order->delivery_method === DeliveryMethod::PickupPoint
            ? ucfirst($this->order->carrier).' — '.$this->order->pickup_point
            : "{$this->order->street}, {$this->order->postal_code} {$this->order->city}";

        return (new MailMessage)
            ->subject(__('Your order #:id has shipped', ['id' => $this->order->id]))
            ->greeting(__('Hi :name!', ['name' => $this->order->name]))
            ->line(__('Good news — your order is on its way to :destination.', [
                'destination' => $destination,
            ]))
            ->action(__('View your order'), route('checkout.confirmation', $this->order))
            ->line(__('Thank you for shopping at PrimalWheat!'));
    }
}
