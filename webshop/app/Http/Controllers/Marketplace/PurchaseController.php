<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\MarketplaceService;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function __construct(
        private MarketplaceService $marketplace,
        private PaymentService $payments,
    ) {}

    /** Fixed-price purchase (chosen quantity) or mixed buy-now (whole lot). */
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:100000'],
        ]);

        $order = $this->marketplace->purchase(
            $listing,
            $request->user(),
            (float) $validated['quantity'],
        );

        return redirect()->away($this->payments->start($order));
    }
}
