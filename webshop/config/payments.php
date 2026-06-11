<?php

return [
    // Active payment provider: "mock" | "stripe". New providers are added in
    // App\Providers\AppServiceProvider::$paymentProviders — no logic changes.
    'provider' => env('PAYMENT_PROVIDER', 'mock'),

    'stripe' => [
        'secret' => env('STRIPE_SECRET'),
        'public' => env('STRIPE_PUBLIC'),
    ],
];
