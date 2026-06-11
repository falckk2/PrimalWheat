<?php

namespace App\Services\Payments;

use App\Models\Payment;

interface PaymentProviderInterface
{
    /** Machine name used in config and stored on Payment records. */
    public function name(): string;

    /**
     * Start the payment flow and return the URL the customer should be
     * redirected to (provider-hosted checkout or our mock checkout page).
     */
    public function initiate(Payment $payment): string;

    /** Confirm/capture a payment after the customer returns. */
    public function confirm(Payment $payment): bool;

    public function refund(Payment $payment): bool;
}
