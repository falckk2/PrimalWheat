<?php

namespace App\Services\Marketplace;

use App\Enums\ListingFormat;
use App\Models\Listing;
use App\Services\Marketplace\Formats\AuctionFormat;
use App\Services\Marketplace\Formats\FixedPriceFormat;
use App\Services\Marketplace\Formats\MixedFormat;

class ListingFormatResolver
{
    /** @var array<string, class-string<ListingFormatInterface>> */
    private array $formats = [
        ListingFormat::Fixed->value => FixedPriceFormat::class,
        ListingFormat::Auction->value => AuctionFormat::class,
        ListingFormat::Mixed->value => MixedFormat::class,
    ];

    public function for(Listing $listing): ListingFormatInterface
    {
        return app($this->formats[$listing->format->value]);
    }

    /** Register an additional format at boot time (Open/Closed extension point). */
    public function register(ListingFormat $format, string $class): void
    {
        $this->formats[$format->value] = $class;
    }
}
