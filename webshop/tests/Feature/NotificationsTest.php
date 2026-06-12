<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Product;
use App\Models\User;
use App\Notifications\AuctionWonNotification;
use App\Notifications\ListingSoldNotification;
use App\Notifications\OrderConfirmation;
use App\Notifications\OutbidNotification;
use App\Services\Marketplace\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function buyer(): User
    {
        $user = User::factory()->create();
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        return $user;
    }

    public function test_guest_receives_order_confirmation_by_email(): void
    {
        Notification::fake();
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $this->post(route('checkout.store'), [
            'name' => 'Greta', 'email' => 'greta@example.com', 'phone' => '1',
            'delivery_method' => 'pickup_point', 'carrier' => 'postnord', 'pickup_point' => 'ICA',
        ]);

        Notification::assertSentTo(
            new AnonymousNotifiable,
            OrderConfirmation::class,
            fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'greta@example.com',
        );
    }

    public function test_seller_is_notified_when_a_listing_sells_directly(): void
    {
        Notification::fake();
        $listing = Listing::factory()->create();

        app(MarketplaceService::class)->purchase($listing, $this->buyer(), 5);

        Notification::assertSentTo($listing->seller, ListingSoldNotification::class);
    }

    public function test_winner_and_seller_are_notified_when_an_auction_closes(): void
    {
        Notification::fake();
        $listing = Listing::factory()->auction()->create();
        $winner = $this->buyer();
        app(MarketplaceService::class)->placeBid($listing, $winner, 50000);
        $listing->update(['ends_at' => now()->subMinute()]);

        app(MarketplaceService::class)->closeEndedAuctions();

        Notification::assertSentTo($winner, AuctionWonNotification::class);
        Notification::assertSentTo($listing->seller, ListingSoldNotification::class);
    }

    public function test_previous_highest_bidder_is_notified_when_outbid(): void
    {
        Notification::fake();
        $listing = Listing::factory()->auction()->create(['min_increment_ore' => 2500]);
        $first = $this->buyer();
        $second = $this->buyer();

        app(MarketplaceService::class)->placeBid($listing, $first, 50000);
        app(MarketplaceService::class)->placeBid($listing, $second, 52500);

        Notification::assertSentTo($first, OutbidNotification::class);
        Notification::assertNotSentTo($second, OutbidNotification::class);
    }

    public function test_raising_your_own_bid_sends_no_outbid_notice(): void
    {
        Notification::fake();
        $listing = Listing::factory()->auction()->create(['min_increment_ore' => 2500]);
        $bidder = $this->buyer();

        app(MarketplaceService::class)->placeBid($listing, $bidder, 50000);
        app(MarketplaceService::class)->placeBid($listing, $bidder, 52500);

        Notification::assertNotSentTo($bidder, OutbidNotification::class);
    }
}
