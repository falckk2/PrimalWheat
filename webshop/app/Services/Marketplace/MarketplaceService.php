<?php

namespace App\Services\Marketplace;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use App\Events\AuctionWon;
use App\Events\BidPlaced;
use App\Events\MarketplaceOrderPlaced;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\MarketplaceOrder;
use App\Models\User;
use App\Services\CommissionCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MarketplaceService
{
    public function __construct(
        private ListingFormatResolver $formats,
        private CommissionCalculator $commission,
    ) {}

    /**
     * Direct purchase: fixed-price (chosen quantity) or mixed buy-now (whole lot).
     * Runs in a transaction with a row lock so stock checks and the
     * "buy now disappears after the first bid" rule cannot race.
     */
    public function purchase(Listing $listing, User $buyer, float $quantity): MarketplaceOrder
    {
        $order = DB::transaction(function () use ($listing, $buyer, $quantity) {
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            $this->assertNotSeller($listing, $buyer);

            $format = $this->formats->for($listing);
            $format->validatePurchase($listing, $quantity);

            $totalOre = $format->purchasePriceOre($listing, $quantity);

            $listing->quantity_available = (float) $listing->quantity_available - $quantity;
            if ((float) $listing->quantity_available <= 0.001) {
                $listing->quantity_available = 0;
                $listing->status = ListingStatus::Sold;
            }
            $listing->save();

            return MarketplaceOrder::create([
                'listing_id' => $listing->id,
                'buyer_id' => $buyer->id,
                'quantity' => $quantity,
                'item_total_ore' => $totalOre,
                'commission_ore' => $this->commission->commissionFor($totalOre),
                'kind' => $listing->format === ListingFormat::Fixed ? 'purchase' : 'buy_now',
            ]);
        });

        MarketplaceOrderPlaced::dispatch($order);

        return $order;
    }

    public function placeBid(Listing $listing, User $bidder, int $amountOre): Bid
    {
        $bid = DB::transaction(function () use ($listing, $bidder, $amountOre) {
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            $this->assertNotSeller($listing, $bidder);

            $format = $this->formats->for($listing);
            if (! $format->allowsBidding()) {
                throw ValidationException::withMessages([
                    'amount' => __('This listing does not accept bids.'),
                ]);
            }
            $format->validateBid($listing, $amountOre);

            $bid = $listing->bids()->create([
                'user_id' => $bidder->id,
                'amount_ore' => $amountOre,
            ]);

            $this->extendIfSniped($listing);

            return $bid;
        });

        BidPlaced::dispatch($bid);

        return $bid;
    }

    /**
     * Close all auctions and mixed listings whose end time has passed.
     * Called every minute by the scheduler. Returns the number closed.
     */
    public function closeEndedAuctions(): int
    {
        $closed = 0;

        Listing::query()
            ->where('status', ListingStatus::Active)
            ->whereIn('format', [ListingFormat::Auction, ListingFormat::Mixed])
            ->where('ends_at', '<=', now())
            ->orderBy('id')
            ->each(function (Listing $listing) use (&$closed) {
                $this->closeAuction($listing);
                $closed++;
            });

        return $closed;
    }

    private function closeAuction(Listing $listing): void
    {
        $order = DB::transaction(function () use ($listing) {
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status !== ListingStatus::Active) {
                return null;
            }

            $highest = $listing->bids()->orderByDesc('amount_ore')->orderBy('id')->first();

            if ($highest === null) {
                $listing->update(['status' => ListingStatus::Ended]);

                return null;
            }

            $listing->update(['status' => ListingStatus::Sold, 'quantity_available' => 0]);

            return MarketplaceOrder::create([
                'listing_id' => $listing->id,
                'buyer_id' => $highest->user_id,
                'quantity' => $listing->quantity_total,
                'item_total_ore' => $highest->amount_ore,
                'commission_ore' => $this->commission->commissionFor($highest->amount_ore),
                'kind' => 'auction_win',
            ]);
        });

        if ($order !== null) {
            AuctionWon::dispatch($order);
        }
    }

    /**
     * Anti-sniping: a bid in the final minutes extends the auction so other
     * bidders get a fair chance to respond (as on Tradera).
     */
    private function extendIfSniped(Listing $listing): void
    {
        $window = (int) config('marketplace.sniping_window_minutes');
        $extension = (int) config('marketplace.sniping_extension_minutes');

        if ($listing->ends_at !== null
            && $window > 0
            && $listing->ends_at->lte(now()->addMinutes($window))) {
            $listing->update(['ends_at' => now()->addMinutes($extension)]);
        }
    }

    private function assertNotSeller(Listing $listing, User $user): void
    {
        if ($listing->seller_id === $user->id) {
            throw ValidationException::withMessages([
                'listing' => __('You cannot buy or bid on your own listing.'),
            ]);
        }
    }
}
