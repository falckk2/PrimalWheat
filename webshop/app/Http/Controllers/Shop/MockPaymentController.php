<?php

namespace App\Http\Controllers\Shop;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\MarketplaceOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Internal checkout page for the mock payment provider: lets testers
 * complete or fail a payment without a real PSP.
 */
class MockPaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function show(Payment $payment): View|RedirectResponse
    {
        if ($payment->status !== PaymentStatus::Pending) {
            return $this->redirectAfter($payment);
        }

        return view('payments.mock', ['payment' => $payment]);
    }

    public function pay(Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === PaymentStatus::Pending, 404);

        $this->payments->complete($payment);

        return $this->redirectAfter($payment)->with('status', __('Payment completed.'));
    }

    public function fail(Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === PaymentStatus::Pending, 404);

        $this->payments->fail($payment);

        return $this->redirectAfter($payment)->with('warning', __('Payment failed.'));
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
