<?php

namespace Tests\Feature\Marketplace;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use App\Services\Marketplace\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ListingFormatsTest extends TestCase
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

    private function service(): MarketplaceService
    {
        return app(MarketplaceService::class);
    }

    // ----- Fixed price -----

    public function test_fixed_price_purchase_of_partial_quantity_decrements_stock(): void
    {
        $listing = Listing::factory()->create(['quantity_total' => 25, 'quantity_available' => 25]);

        $order = $this->service()->purchase($listing, $this->buyer(), 10);

        $this->assertSame(10.0, (float) $order->quantity);
        $this->assertSame(45000, $order->item_total_ore); // 10 × 45 kr
        $this->assertSame(15.0, (float) $listing->fresh()->quantity_available);
        $this->assertSame(ListingStatus::Active, $listing->fresh()->status);
    }

    public function test_fixed_price_purchase_of_full_quantity_marks_listing_sold(): void
    {
        $listing = Listing::factory()->create(['quantity_total' => 25, 'quantity_available' => 25]);

        $this->service()->purchase($listing, $this->buyer(), 25);

        $this->assertSame(ListingStatus::Sold, $listing->fresh()->status);
        $this->assertSame(0.0, (float) $listing->fresh()->quantity_available);
    }

    public function test_fixed_price_purchase_cannot_exceed_available_quantity(): void
    {
        $listing = Listing::factory()->create(['quantity_total' => 25, 'quantity_available' => 25]);

        $this->expectException(ValidationException::class);

        $this->service()->purchase($listing, $this->buyer(), 30);
    }

    public function test_fixed_price_listing_rejects_bids(): void
    {
        $listing = Listing::factory()->create();

        $this->expectException(ValidationException::class);

        $this->service()->placeBid($listing, $this->buyer(), 99900);
    }

    // ----- Auction -----

    public function test_first_bid_must_meet_starting_price(): void
    {
        $listing = Listing::factory()->auction()->create(); // start 500 kr

        $this->expectException(ValidationException::class);

        $this->service()->placeBid($listing, $this->buyer(), 40000);
    }

    public function test_subsequent_bid_must_exceed_highest_plus_increment(): void
    {
        $listing = Listing::factory()->auction()->create(['min_increment_ore' => 2500]);
        $this->service()->placeBid($listing, $this->buyer(), 50000);

        $this->expectException(ValidationException::class);

        // 51000 < 50000 + 2500
        $this->service()->placeBid($listing, $this->buyer(), 51000);
    }

    public function test_valid_bid_is_recorded(): void
    {
        $listing = Listing::factory()->auction()->create(['min_increment_ore' => 2500]);

        $this->service()->placeBid($listing, $this->buyer(), 50000);
        $bid = $this->service()->placeBid($listing, $this->buyer(), 52500);

        $this->assertSame(52500, $bid->amount_ore);
        $this->assertSame(2, $listing->bids()->count());
        $this->assertSame(52500, $listing->fresh()->load('bids')->currentPriceOre());
    }

    public function test_bid_rejected_after_auction_end_time(): void
    {
        $listing = Listing::factory()->auction()->create(['ends_at' => now()->subMinute()]);

        $this->expectException(ValidationException::class);

        $this->service()->placeBid($listing, $this->buyer(), 60000);
    }

    public function test_auction_listing_cannot_be_bought_directly(): void
    {
        $listing = Listing::factory()->auction()->create();

        $this->expectException(ValidationException::class);

        $this->service()->purchase($listing, $this->buyer(), 50);
    }

    public function test_seller_cannot_bid_on_own_listing(): void
    {
        $listing = Listing::factory()->auction()->create();

        $this->expectException(ValidationException::class);

        $this->service()->placeBid($listing, $listing->seller, 60000);
    }

    // ----- Mixed (auction + buy now) -----

    public function test_mixed_buy_now_purchases_entire_lot_at_buy_now_price(): void
    {
        $listing = Listing::factory()->mixed()->create(); // lot 25, buy now 1200 kr

        $order = $this->service()->purchase($listing, $this->buyer(), 25);

        $this->assertSame(120000, $order->item_total_ore);
        $this->assertSame('buy_now', $order->kind);
        $this->assertSame(ListingStatus::Sold, $listing->fresh()->status);
    }

    public function test_mixed_buy_now_rejects_partial_quantity(): void
    {
        $listing = Listing::factory()->mixed()->create();

        $this->expectException(ValidationException::class);

        $this->service()->purchase($listing, $this->buyer(), 10);
    }

    public function test_mixed_buy_now_disappears_after_first_bid(): void
    {
        $listing = Listing::factory()->mixed()->create();

        $this->service()->placeBid($listing, $this->buyer(), 50000);

        $this->expectException(ValidationException::class);

        $this->service()->purchase($listing, $this->buyer(), 25);
    }

    public function test_mixed_listing_accepts_bids_like_an_auction(): void
    {
        $listing = Listing::factory()->mixed()->create();

        $bid = $this->service()->placeBid($listing, $this->buyer(), 50000);

        $this->assertSame(50000, $bid->amount_ore);
    }

    // ----- Commission -----

    public function test_commission_is_three_percent_of_sale_amount(): void
    {
        config(['marketplace.commission_rate' => 0.03]);
        $listing = Listing::factory()->create(); // 45 kr/kg

        $order = $this->service()->purchase($listing, $this->buyer(), 20); // 900 kr

        $this->assertSame(90000, $order->item_total_ore);
        $this->assertSame(2700, $order->commission_ore); // 3% = 27 kr
        $this->assertSame(87300, $order->sellerPayoutOre());
    }
}
