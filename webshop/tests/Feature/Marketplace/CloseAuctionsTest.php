<?php

namespace Tests\Feature\Marketplace;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\MarketplaceOrder;
use App\Models\User;
use App\Services\Marketplace\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloseAuctionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ended_auction_with_bids_creates_order_for_highest_bidder(): void
    {
        $listing = Listing::factory()->auction()->create(['min_increment_ore' => 2500]);
        $loser = User::factory()->create();
        $winner = User::factory()->create();
        $listing->bids()->create(['user_id' => $loser->id, 'amount_ore' => 50000]);
        $listing->bids()->create(['user_id' => $winner->id, 'amount_ore' => 60000]);
        $listing->update(['ends_at' => now()->subMinute()]);

        $closed = app(MarketplaceService::class)->closeEndedAuctions();

        $this->assertSame(1, $closed);
        $this->assertSame(ListingStatus::Sold, $listing->fresh()->status);

        $order = MarketplaceOrder::where('listing_id', $listing->id)->sole();
        $this->assertSame($winner->id, $order->buyer_id);
        $this->assertSame(60000, $order->item_total_ore);
        $this->assertSame('auction_win', $order->kind);
        $this->assertSame(1800, $order->commission_ore); // 3% of 600 kr
    }

    public function test_ended_auction_without_bids_is_marked_ended(): void
    {
        $listing = Listing::factory()->auction()->create(['ends_at' => now()->subMinute()]);

        app(MarketplaceService::class)->closeEndedAuctions();

        $this->assertSame(ListingStatus::Ended, $listing->fresh()->status);
        $this->assertDatabaseCount('marketplace_orders', 0);
    }

    public function test_running_auctions_are_not_closed(): void
    {
        $listing = Listing::factory()->auction()->create(['ends_at' => now()->addDay()]);

        $closed = app(MarketplaceService::class)->closeEndedAuctions();

        $this->assertSame(0, $closed);
        $this->assertSame(ListingStatus::Active, $listing->fresh()->status);
    }

    public function test_close_auctions_artisan_command_runs(): void
    {
        Listing::factory()->auction()->create(['ends_at' => now()->subMinute()]);

        $this->artisan('marketplace:close-auctions')
            ->expectsOutputToContain('Closed 1 auction(s).')
            ->assertSuccessful();
    }
}
