<?php

namespace App\Services\Marketplace\Formats;

use App\Enums\ListingFormat;
use App\Models\Listing;
use App\Services\Marketplace\ListingFormatInterface;
use App\Support\Money;
use Illuminate\Validation\ValidationException;

class AuctionFormat implements ListingFormatInterface
{
    public function format(): ListingFormat
    {
        return ListingFormat::Auction;
    }

    public function allowsQuantitySelection(): bool
    {
        return false; // the whole lot goes to the winning bidder
    }

    public function allowsBidding(): bool
    {
        return true;
    }

    public function buyNowAvailable(Listing $listing): bool
    {
        return false;
    }

    public function purchasePriceOre(Listing $listing, float $quantity): int
    {
        throw ValidationException::withMessages([
            'listing' => __('Auction listings can only be won by bidding.'),
        ]);
    }

    public function validatePurchase(Listing $listing, float $quantity): void
    {
        throw ValidationException::withMessages([
            'listing' => __('Auction listings can only be won by bidding.'),
        ]);
    }

    public function validateBid(Listing $listing, int $amountOre): void
    {
        if (! $listing->isActive()) {
            throw ValidationException::withMessages([
                'amount' => __('This auction has ended.'),
            ]);
        }

        $highest = $listing->highestBid();
        $minimum = $highest
            ? $highest->amount_ore + $listing->min_increment_ore
            : $listing->price_ore;

        if ($amountOre < $minimum) {
            throw ValidationException::withMessages([
                'amount' => __('Your bid must be at least :amount.', ['amount' => Money::format($minimum)]),
            ]);
        }
    }
}
