<?php

namespace App\Services\Payments;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\MarketplaceOrder;
use App\Models\Order;
use App\Models\Payment;

/**
 * Orchestrates payments for any payable (webshop Order or MarketplaceOrder)
 * through the configured PaymentProviderInterface.
 */
class PaymentService
{
    public function __construct(private PaymentProviderInterface $provider) {}

    /** Create a pending payment and return the checkout URL to redirect to. */
    public function start(Order|MarketplaceOrder $payable): string
    {
        $existing = $payable->payment;

        if ($existing !== null && $existing->status === PaymentStatus::Pending) {
            // Reuse the existing pending payment instead of creating a duplicate.
            return $this->provider->initiate($existing);
        }

        $payment = $payable->payment()->create([
            'provider' => $this->provider->name(),
            'amount_ore' => $payable instanceof Order ? $payable->total_ore : $payable->item_total_ore,
            'status' => PaymentStatus::Pending,
        ]);

        return $this->provider->initiate($payment);
    }

    /** Confirm a payment and mark the underlying order as paid. */
    public function complete(Payment $payment): bool
    {
        if (! $this->provider->confirm($payment)) {
            return false;
        }

        $payable = $payment->payable;
        if ($payable instanceof Order) {
            $payable->update(['status' => OrderStatus::Paid]);
        } elseif ($payable instanceof MarketplaceOrder) {
            $payable->update(['payment_status' => PaymentStatus::Captured]);
        }

        return true;
    }

    public function fail(Payment $payment): void
    {
        $payment->update(['status' => PaymentStatus::Failed]);
    }
}
