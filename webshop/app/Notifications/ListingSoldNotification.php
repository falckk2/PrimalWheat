<?php

namespace App\Notifications;

use App\Models\MarketplaceOrder;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingSoldNotification extends Notification
{
    public function __construct(private MarketplaceOrder $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $listing = $this->order->listing;

        return (new MailMessage)
            ->subject(__('Your listing sold: :title', ['title' => $listing->title]))
            ->greeting(__('Good news!'))
            ->line(__(':buyer bought :quantity :unit of ":title" for :amount.', [
                'buyer' => $this->order->buyer->name,
                'quantity' => $this->order->quantity,
                'unit' => $listing->unit,
                'title' => $listing->title,
                'amount' => Money::format($this->order->item_total_ore),
            ]))
            ->line(__('Service fee (:rate%): −:fee. Your payout: :payout.', [
                'rate' => config('marketplace.commission_rate') * 100,
                'fee' => Money::format($this->order->commission_ore),
                'payout' => Money::format($this->order->sellerPayoutOre()),
            ]))
            ->action(__('View your sales'), route('marketplace.mine'))
            ->line(__('Contact the buyer to arrange delivery or pickup.'));
    }
}
