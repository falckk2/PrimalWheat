<?php

namespace App\Services;

class CommissionCalculator
{
    public function rate(): float
    {
        return (float) config('marketplace.commission_rate');
    }

    /** Platform commission in öre for a sale amount in öre. */
    public function commissionFor(int $amountOre): int
    {
        return (int) round($amountOre * $this->rate());
    }
}
