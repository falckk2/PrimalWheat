<?php

namespace Tests\Feature\Marketplace;

use App\Enums\ListingStatus;
use App\Enums\PaymentStatus;
use App\Models\Listing;
use App\Models\MarketplaceOrder;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Full journey: two bidders fight over a mixed listing, buy-now disappears,
 * the auction closes, and the winner pays via the mock provider.
 */
class AuctionEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(): User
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

    public function test_mixed_auction_full_lifecycle(): void
    {
        $listing = Listing::factory()->mixed()->create(['min_increment_ore' => 2500]);
        $alice = $this->userWithProfile();
        $bob = $this->userWithProfile();

        // Buy now is visible before any bids.
        $this->get(route('marketplace.show', $listing))->assertOk();
        $this->assertTrue(
            app(\App\Services\Marketplace\ListingFormatResolver::class)
                ->for($listing)->buyNowAvailable($listing)
        );

        // Alice opens the bidding at the start price (500 kr).
        $this->actingAs($alice)
            ->post(route('marketplace.bid', $listing), ['amount' => 500])
            ->assertSessionHasNoErrors();

        // Buy now is now gone — Bob's attempt to buy the lot directly fails.
        $this->actingAs($bob)
            ->post(route('marketplace.buy', $listing), ['quantity' => (float) $listing->quantity_available])
            ->assertSessionHasErrors('listing');

        // Bob outbids instead; the polling endpoint reflects the new price.
        $this->actingAs($bob)
            ->post(route('marketplace.bid', $listing), ['amount' => 525])
            ->assertSessionHasNoErrors();

        $this->get(route('marketplace.status', $listing))
            ->assertOk()
            ->assertJsonPath('bid_count', 2);

        // Time passes; the scheduler closes the auction.
        $listing->update(['ends_at' => now()->subMinute()]);
        $this->artisan('marketplace:close-auctions')->assertSuccessful();

        $order = MarketplaceOrder::sole();
        $this->assertSame($bob->id, $order->buyer_id);
        $this->assertSame(52500, $order->item_total_ore);
        $this->assertSame(1575, $order->commission_ore); // 3%
        $this->assertSame(ListingStatus::Sold, $listing->fresh()->status);

        // Bob sees the order and pays via the mock provider.
        $this->actingAs($bob)->get(route('marketplace.orders.index'))->assertOk();
        $this->actingAs($bob)->post(route('marketplace.orders.pay', $order));

        $payment = Payment::sole();
        $this->actingAs($bob)->post(route('payments.mock.pay', $payment));

        $this->assertSame(PaymentStatus::Captured, $order->fresh()->payment_status);
    }

    public function test_only_the_buyer_can_pay_their_marketplace_order(): void
    {
        $listing = Listing::factory()->create();
        $buyer = $this->userWithProfile();
        $stranger = $this->userWithProfile();
        $order = app(\App\Services\Marketplace\MarketplaceService::class)
            ->purchase($listing, $buyer, 5);

        $this->actingAs($stranger)
            ->post(route('marketplace.orders.pay', $order))
            ->assertForbidden();
    }
}
