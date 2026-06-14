<?php

namespace App\Http\Controllers\Shop;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\MarketplaceOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Internal checkout page for the mock payment provider: lets testers
 * complete or fail a payment without a real PSP.
 */
class MockPaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function show(Request $request, Payment $payment): View|RedirectResponse
    {
        $this->authorizePaymentAccess($request, $payment);

        if ($payment->status !== PaymentStatus::Pending) {
            return $this->redirectAfter($payment);
        }

        return view('payments.mock', ['payment' => $payment]);
    }

    public function pay(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePaymentAccess($request, $payment);
        abort_unless($payment->status === PaymentStatus::Pending, 404);

        $this->payments->complete($payment);

        return $this->redirectAfter($payment)->with('status', __('Payment completed.'));
    }

    public function fail(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePaymentAccess($request, $payment);
        abort_unless($payment->status === PaymentStatus::Pending, 404);

        $this->payments->fail($payment);

        return $this->redirectAfter($payment)->with('warning', __('Payment failed.'));
    }

    /**
     * Only the buyer (or the guest who placed the order) may interact
     * with the mock payment flow. This prevents unauthenticated visitors
     * from completing payments by guessing payment IDs.
     */
    private function authorizePaymentAccess(Request $request, Payment $payment): void
    {
        $payable = $payment->payable;

        if ($payable instanceof Order) {
            // Authenticated user must own the order.
            if ($request->user() !== null) {
                abort_unless($request->user()->id === $payable->user_id, 403);

                return;
            }
            // Guest orders: the order ID must be in the visitor's session.
            $ownIds = $request->session()->get('own_order_ids', []);
            abort_unless(in_array($payable->id, $ownIds, true), 403);
        } elseif ($payable instanceof MarketplaceOrder) {
            // Marketplace orders always require auth.
            abort_unless($request->user() !== null && $request->user()->id === $payable->buyer_id, 403);
        } else {
            abort(403);
        }
    }

    private function redirectAfter(Payment $payment): RedirectResponse
    {
        $payable = $payment->payable;

        return match (true) {
            $payable instanceof Order => redirect()->route('checkout.confirmation', $payable),
            $payable instanceof MarketplaceOrder => redirect()->route('marketplace.orders.index'),
            default => redirect()->route('shop.index'),
        };
    }
}
