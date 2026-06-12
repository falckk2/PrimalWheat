<?php

namespace App\Notifications;

use App\Models\MarketplaceOrder;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AuctionWonNotification extends Notification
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
            ->subject(__('You won the auction: :title', ['title' => $listing->title]))
            ->greeting(__('Congratulations!'))
            ->line(__('Your bid of :amount won ":title" (:quantity :unit).', [
                'amount' => Money::format($this->order->item_total_ore),
                'title' => $listing->title,
                'quantity' => $this->order->quantity,
                'unit' => $listing->unit,
            ]))
            ->action(__('Pay for your purchase'), route('marketplace.orders.index'))
            ->line(__('The seller will contact you about delivery once payment is complete.'));
    }
}
