<?php

namespace App\Services\Marketplace\Formats;

use App\Enums\ListingFormat;
use App\Models\Listing;
use Illuminate\Validation\ValidationException;

/**
 * Auction with a "buy now" option, Tradera-style: buy now purchases the
 * entire lot and is only available until the first bid is placed. Bidding
 * rules are inherited from the plain auction format.
 */
class MixedFormat extends AuctionFormat
{
    public function format(): ListingFormat
    {
        return ListingFormat::Mixed;
    }

    public function buyNowAvailable(Listing $listing): bool
    {
        return $listing->isActive()
            && $listing->buy_now_price_ore !== null
            && ($listing->relationLoaded('bids') ? $listing->bids->isEmpty() : ! $listing->bids()->exists());
    }

    public function purchasePriceOre(Listing $listing, float $quantity): int
    {
        // buy now always covers the whole lot
        return $listing->buy_now_price_ore;
    }

    public function validatePurchase(Listing $listing, float $quantity): void
    {
        if (! $this->buyNowAvailable($listing)) {
            throw ValidationException::withMessages([
                'listing' => $listing->bids()->exists()
                    ? __('Buy now is no longer available because a bid has been placed.')
                    : __('This listing is no longer available.'),
            ]);
        }

        if (abs($quantity - (float) $listing->quantity_available) > 0.001) {
            throw ValidationException::withMessages([
                'quantity' => __('Buy now purchases the entire lot of :quantity :unit.', [
                    'quantity' => $listing->quantity_available,
                    'unit' => $listing->unit,
                ]),
            ]);
        }
    }
}
