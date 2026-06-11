<?php

namespace Tests\Feature\Marketplace;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use App\Services\Marketplace\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingManagementTest extends TestCase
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

    private function actAsSellerOf(Listing $listing): self
    {
        $seller = $listing->seller;
        $seller->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Gårdsvägen 1',
            'postal_code' => '12345',
            'city' => 'Borgholm',
        ]);
        $this->actingAs($seller);

        return $this;
    }

    private function updatePayload(Listing $listing, array $overrides = []): array
    {
        return array_merge([
            'format' => $listing->format->value,
            'title' => $listing->title,
            'description' => $listing->description,
            'quantity_total' => (float) $listing->quantity_total,
            'unit' => $listing->unit,
            'price' => $listing->price_ore / 100,
        ], $overrides);
    }

    public function test_editing_a_listing_does_not_resurrect_sold_stock(): void
    {
        $listing = Listing::factory()->create(['quantity_total' => 25, 'quantity_available' => 25]);
        app(MarketplaceService::class)->purchase($listing, $this->buyer(), 10);
        $listing->refresh(); // 15 left, 10 sold

        $this->actAsSellerOf($listing)
            ->patch(route('marketplace.update', $listing), $this->updatePayload($listing, [
                'quantity_total' => 30,
            ]))
            ->assertSessionHasNoErrors();

        // 30 total - 10 already sold = 20 available, not 30.
        $this->assertSame(20.0, (float) $listing->fresh()->quantity_available);
    }

    public function test_total_cannot_be_lowered_below_sold_quantity(): void
    {
        $listing = Listing::factory()->create(['quantity_total' => 25, 'quantity_available' => 25]);
        app(MarketplaceService::class)->purchase($listing, $this->buyer(), 10);
        $listing->refresh();

        $this->actAsSellerOf($listing)
            ->patch(route('marketplace.update', $listing), $this->updatePayload($listing, [
                'quantity_total' => 5,
            ]))
            ->assertSessionHasErrors('quantity_total');
    }

    public function test_listing_with_bids_cannot_be_edited_or_cancelled(): void
    {
        $listing = Listing::factory()->auction()->create();
        app(MarketplaceService::class)->placeBid($listing, $this->buyer(), 50000);

        $this->actAsSellerOf($listing);
        $this->get(route('marketplace.edit', $listing))->assertForbidden();
        $this->post(route('marketplace.cancel', $listing))->assertForbidden();
    }

    public function test_seller_can_cancel_an_unbid_listing(): void
    {
        $listing = Listing::factory()->auction()->create();

        $this->actAsSellerOf($listing)
            ->post(route('marketplace.cancel', $listing))
            ->assertRedirect(route('marketplace.mine'));

        $this->assertSame(ListingStatus::Cancelled, $listing->fresh()->status);
    }

    public function test_another_farmer_cannot_edit_someone_elses_listing(): void
    {
        $listing = Listing::factory()->create();
        $other = Listing::factory()->create(); // creates a second approved farmer

        $this->actAsSellerOf($other);
        $this->get(route('marketplace.edit', $listing))->assertForbidden();
    }
}
