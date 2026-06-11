<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\MarketplaceOrder;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceOrderController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    /** The buyer's marketplace purchases and auction wins. */
    public function index(Request $request): View
    {
        $orders = MarketplaceOrder::query()
            ->where('buyer_id', $request->user()->id)
            ->with(['listing.seller', 'payment'])
            ->latest()
            ->paginate(10);

        return view('marketplace.orders', ['orders' => $orders]);
    }

    /** Start (or retry) payment for a pending marketplace order. */
    public function pay(Request $request, MarketplaceOrder $order): RedirectResponse
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);
        abort_unless($order->payment_status === PaymentStatus::Pending, 404);

        return redirect()->away($this->payments->start($order));
    }
}
