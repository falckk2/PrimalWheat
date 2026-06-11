<?php

namespace App\Services\Payments;

use App\Models\Payment;
use RuntimeException;

/**
 * Skeleton for a real Stripe integration (Checkout Sessions + Connect for
 * marketplace payouts). Activate with PAYMENT_PROVIDER=stripe and the
 * STRIPE_SECRET / STRIPE_PUBLIC env vars, then implement the three methods
 * with stripe/stripe-php. No other code changes are needed.
 */
class StripePaymentProvider implements PaymentProviderInterface
{
    public function name(): string
    {
        return 'stripe';
    }

    public function initiate(Payment $payment): string
    {
        $this->assertConfigured();

        throw new RuntimeException('Stripe integration not yet implemented.');
    }

    public function confirm(Payment $payment): bool
    {
        $this->assertConfigured();

        throw new RuntimeException('Stripe integration not yet implemented.');
    }

    public function refund(Payment $payment): bool
    {
        $this->assertConfigured();

        throw new RuntimeException('Stripe integration not yet implemented.');
    }

    private function assertConfigured(): void
    {
        if (blank(config('payments.stripe.secret'))) {
            throw new RuntimeException('Set STRIPE_SECRET in .env to use the Stripe provider.');
        }
    }
}
