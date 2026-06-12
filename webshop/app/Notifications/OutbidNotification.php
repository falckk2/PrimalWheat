<?php

namespace App\Notifications;

use App\Models\Bid;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OutbidNotification extends Notification
{
    public function __construct(private Bid $newBid) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $listing = $this->newBid->listing;

        return (new MailMessage)
            ->subject(__('You have been outbid on :title', ['title' => $listing->title]))
            ->line(__('Someone bid :amount on ":title" — more than your bid.', [
                'amount' => Money::format($this->newBid->amount_ore),
                'title' => $listing->title,
            ]))
            ->action(__('Place a new bid'), route('marketplace.show', $listing))
            ->line($listing->ends_at
                ? __('The auction ends :time.', ['time' => $listing->ends_at->format('Y-m-d H:i')])
                : '');
    }
}
