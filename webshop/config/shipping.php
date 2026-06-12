<?php

return [
    // Flat shipping fees in öre per delivery method. Carrier-specific pickup
    // fees override the pickup_point default when set.
    'fees_ore' => [
        'home' => (int) env('SHIPPING_HOME_ORE', 12900),          // 129 kr
        'pickup_point' => (int) env('SHIPPING_PICKUP_ORE', 6900), // 69 kr
    ],

    'carrier_fees_ore' => [
        'postnord' => 6900,
        'dsv' => 7900,
        'instabox' => 5900,
    ],

    // Orders at or above this goods value ship free (öre). 500 kr default.
    'free_threshold_ore' => (int) env('SHIPPING_FREE_THRESHOLD_ORE', 50000),
];
