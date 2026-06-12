<?php

namespace App\Services\Shop;

class ShippingCalculator
{
    /**
     * Shipping fee in öre for a goods total and chosen delivery.
     * Free shipping at/above the configured threshold.
     */
    public function feeOre(int $goodsTotalOre, string $deliveryMethod, ?string $carrier = null): int
    {
        if ($goodsTotalOre >= $this->freeThresholdOre()) {
            return 0;
        }

        if ($deliveryMethod === 'pickup_point' && $carrier !== null) {
            $carrierFee = config("shipping.carrier_fees_ore.{$carrier}");
            if ($carrierFee !== null) {
                return (int) $carrierFee;
            }
        }

        return (int) config("shipping.fees_ore.{$deliveryMethod}", 0);
    }

    public function freeThresholdOre(): int
    {
        return (int) config('shipping.free_threshold_ore');
    }
}
