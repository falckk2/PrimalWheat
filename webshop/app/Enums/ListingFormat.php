<?php

namespace App\Enums;

enum ListingFormat: string
{
    case Fixed = 'fixed';
    case Auction = 'auction';
    case Mixed = 'mixed';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => __('Fixed price'),
            self::Auction => __('Auction'),
            self::Mixed => __('Auction + Buy now'),
        };
    }
}
