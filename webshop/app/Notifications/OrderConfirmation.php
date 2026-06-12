<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmation extends Notification
{
    public function __construct(private Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject(__('Order confirmation #:id — PrimalWheat', ['id' => $this->order->id]))
            ->greeting(__('Hi :name!', ['name' => $this->order->name]))
            ->line(__('Thank you for your order! Here is your receipt:'));

        foreach ($this->order->items as $item) {
            $message->line("• {$item->product_name} × {$item->quantity} — ".Money::format($item->line_total_ore));
        }

        return $message
            ->line(__('Shipping: :amount', [
                'amount' => $this->order->shipping_ore === 0 ? __('Free') : Money::format($this->order->shipping_ore),
            ]))
            ->line(__('Total: :amount (of which VAT :vat)', [
                'amount' => Money::format($this->order->total_ore),
                'vat' => Money::format($this->order->vat_ore),
            ]))
            ->action(__('View your order'), route('checkout.confirmation', $this->order))
            ->line(__('We will notify you when your order ships.'));
    }
}
