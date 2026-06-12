<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Order;
use App\Services\Payments\PaymentService;
use App\Services\Shop\CartService;
use App\Services\Shop\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private CheckoutService $checkout,
        private PaymentService $payments,
    ) {}

    public function show(): View|RedirectResponse
    {
        if ($this->cart->items()->isEmpty()) {
            return redirect()->route('shop.index');
        }

        return view('checkout.show', [
            'items' => $this->cart->items(),
            'totalOre' => $this->cart->totalOre(),
            'shippingFees' => [
                'home' => config('shipping.fees_ore.home'),
                'pickup_point' => config('shipping.fees_ore.pickup_point'),
                'carriers' => config('shipping.carrier_fees_ore'),
                'free_threshold' => config('shipping.free_threshold_ore'),
            ],
        ]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $order = $this->checkout->placeOrder($request->validated(), $request->user());

        // Remember the order in the session so guests can see their confirmation.
        $request->session()->push('own_order_ids', $order->id);

        return redirect()->away($this->payments->start($order));
    }

    public function confirmation(Request $request, Order $order): View
    {
        $this->authorizeOrderAccess($request, $order);

        return view('checkout.confirmation', ['order' => $order->load('items', 'payment')]);
    }

    private function authorizeOrderAccess(Request $request, Order $order): void
    {
        $ownsViaSession = in_array($order->id, $request->session()->get('own_order_ids', []), true);
        $ownsViaAccount = $request->user() !== null && $request->user()->id === $order->user_id;

        abort_unless($ownsViaSession || $ownsViaAccount, 403);
    }
}
