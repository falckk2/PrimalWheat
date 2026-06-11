<?php

namespace App\Support;

class Money
{
    /** Format an öre amount as a localized SEK string, e.g. "12,50 kr". */
    public static function format(int $ore): string
    {
        $kronor = $ore / 100;
        $formatted = number_format($kronor, 2, app()->getLocale() === 'sv' ? ',' : '.', ' ');

        return "{$formatted} kr";
    }

    public static function toOre(float|string $kronor): int
    {
        return (int) round(((float) $kronor) * 100);
    }
}
