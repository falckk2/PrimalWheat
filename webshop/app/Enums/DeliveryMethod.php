<?php

namespace App\Enums;

enum DeliveryMethod: string
{
    case Home = 'home';
    case PickupPoint = 'pickup_point';

    public function label(): string
    {
        return match ($this) {
            self::Home => __('Home delivery'),
            self::PickupPoint => __('Pickup point'),
        };
    }
}
