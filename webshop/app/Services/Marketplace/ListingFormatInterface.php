<?php

namespace App\Services\Marketplace;

use App\Enums\ListingFormat;
use App\Models\Listing;
use Illuminate\Validation\ValidationException;

/**
 * Strategy describing the rules of one selling format. Adding a new format
 * (e.g. "make an offer") means adding one implementation and registering it
 * in ListingFormatResolver — no existing code changes (Open/Closed).
 */
interface ListingFormatInterface
{
    public function format(): ListingFormat;

    /** Can the buyer choose a quantity, or is the whole lot sold at once? */
    public function allowsQuantitySelection(): bool;

    public function allowsBidding(): bool;

    /** Is direct purchase ("buy now") currently possible on this listing? */
    public function buyNowAvailable(Listing $listing): bool;

    /** Price in öre for a direct purchase of the given quantity. */
    public function purchasePriceOre(Listing $listing, float $quantity): int;

    /** @throws ValidationException when the purchase is not allowed */
    public function validatePurchase(Listing $listing, float $quantity): void;

    /** @throws ValidationException when the bid is not allowed */
    public function validateBid(Listing $listing, int $amountOre): void;
}
