<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyListingsController extends Controller
{
    /** Farmer overview: own listings and sales (with commission breakdown). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $listings = $user->listings()->with('bids')->latest()->get();

        $sales = MarketplaceOrder::query()
            ->whereIn('listing_id', $listings->pluck('id'))
            ->with(['listing', 'buyer'])
            ->latest()
            ->get();

        return view('marketplace.mine', [
            'listings' => $listings,
            'sales' => $sales,
        ]);
    }
}
