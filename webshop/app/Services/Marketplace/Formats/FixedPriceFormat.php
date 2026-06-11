<?php

namespace App\Services\Marketplace\Formats;

use App\Enums\ListingFormat;
use App\Models\Listing;
use App\Services\Marketplace\ListingFormatInterface;
use Illuminate\Validation\ValidationException;

class FixedPriceFormat implements ListingFormatInterface
{
    public function format(): ListingFormat
    {
        return ListingFormat::Fixed;
    }

    public function allowsQuantitySelection(): bool
    {
        return true;
    }

    public function allowsBidding(): bool
    {
        return false;
    }

    public function buyNowAvailable(Listing $listing): bool
    {
        return $listing->isActive() && (float) $listing->quantity_available > 0;
    }

    public function purchasePriceOre(Listing $listing, float $quantity): int
    {
        // price_ore is per unit for fixed-price listings
        return (int) round($listing->price_ore * $quantity);
    }

    public function validatePurchase(Listing $listing, float $quantity): void
    {
        if (! $this->buyNowAvailable($listing)) {
            throw ValidationException::withMessages([
                'listing' => __('This listing is no longer available.'),
            ]);
        }

        if ($quantity <= 0 || $quantity > (float) $listing->quantity_available) {
            throw ValidationException::withMessages([
                'quantity' => __('Choose a quantity between :min and :max :unit.', [
                    'min' => 1,
                    'max' => $listing->quantity_available,
                    'unit' => $listing->unit,
                ]),
            ]);
        }
    }

    public function validateBid(Listing $listing, int $amountOre): void
    {
        throw ValidationException::withMessages([
            'amount' => __('This listing has a fixed price and does not accept bids.'),
        ]);
    }
}
