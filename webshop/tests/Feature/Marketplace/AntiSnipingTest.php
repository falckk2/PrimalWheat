<?php

namespace Tests\Feature\Marketplace;

use App\Models\Listing;
use App\Models\User;
use App\Services\Marketplace\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AntiSnipingTest extends TestCase
{
    use RefreshDatabase;

    private function bidder(): User
    {
        return User::factory()->create();
    }

    public function test_bid_in_final_minutes_extends_the_auction(): void
    {
        config(['marketplace.sniping_window_minutes' => 5, 'marketplace.sniping_extension_minutes' => 5]);
        $listing = Listing::factory()->auction()->create(['ends_at' => now()->addMinutes(2)]);

        app(MarketplaceService::class)->placeBid($listing, $this->bidder(), 50000);

        // Extended to ~5 minutes from now (was 2).
        $this->assertTrue($listing->fresh()->ends_at->gt(now()->addMinutes(4)));
    }

    public function test_early_bid_does_not_extend_the_auction(): void
    {
        config(['marketplace.sniping_window_minutes' => 5]);
        $endsAt = now()->addHours(3);
        $listing = Listing::factory()->auction()->create(['ends_at' => $endsAt]);

        app(MarketplaceService::class)->placeBid($listing, $this->bidder(), 50000);

        $this->assertSame(
            $endsAt->toDateTimeString(),
            $listing->fresh()->ends_at->toDateTimeString(),
        );
    }
}
