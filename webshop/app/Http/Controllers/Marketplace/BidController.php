<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\MarketplaceService;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function __construct(private MarketplaceService $marketplace) {}

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:10000000'],
        ]);

        $this->marketplace->placeBid($listing, $request->user(), Money::toOre($validated['amount']));

        return redirect()->route('marketplace.show', $listing)->with('status', __('Your bid has been placed.'));
    }

    /** Lightweight polling endpoint for live price updates on the listing page. */
    public function status(Listing $listing): JsonResponse
    {
        $listing->load('bids');

        return response()->json([
            'current_price' => Money::format($listing->currentPriceOre()),
            'bid_count' => $listing->bids->count(),
            'active' => $listing->isActive(),
            'ends_at' => $listing->ends_at?->toIso8601String(),
        ]);
    }
}
