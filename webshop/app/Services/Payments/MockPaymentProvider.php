<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Support\Str;

/**
 * Fake provider for testing the platform end-to-end without a real PSP.
 * Redirects to an internal mock checkout page with "Pay" / "Fail" buttons.
 */
class MockPaymentProvider implements PaymentProviderInterface
{
    public function name(): string
    {
        return 'mock';
    }

    public function initiate(Payment $payment): string
    {
        $payment->update(['reference' => 'mock_'.Str::random(20)]);

        return route('payments.mock.show', $payment);
    }

    public function confirm(Payment $payment): bool
    {
        $payment->update(['status' => PaymentStatus::Captured]);

        return true;
    }

    public function refund(Payment $payment): bool
    {
        $payment->update(['status' => PaymentStatus::Refunded]);

        return true;
    }
}
