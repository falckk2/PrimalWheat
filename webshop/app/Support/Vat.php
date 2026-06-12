<?php

namespace App\Support;

class Vat
{
    /**
     * VAT portion (öre) contained in a gross amount at the given rate.
     * Swedish prices are VAT-inclusive: vat = gross × rate / (100 + rate).
     */
    public static function includedIn(int $grossOre, float $ratePercent): int
    {
        return (int) round($grossOre * $ratePercent / (100 + $ratePercent));
    }
}
