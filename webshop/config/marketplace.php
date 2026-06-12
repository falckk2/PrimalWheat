<?php

return [
    // Platform commission charged on marketplace sales (3% by default).
    'commission_rate' => (float) env('MARKETPLACE_COMMISSION_RATE', 0.03),

    // Default minimum bid increment in öre (5 kr).
    'min_bid_increment_ore' => (int) env('MARKETPLACE_MIN_BID_INCREMENT_ORE', 500),

    // How long after the last close-run an auction may run (safety cap, days).
    'max_auction_days' => 30,

    // Anti-sniping (Tradera-style): a bid placed within the window extends
    // the auction so that at least `extension` minutes remain.
    'sniping_window_minutes' => (int) env('MARKETPLACE_SNIPING_WINDOW', 5),
    'sniping_extension_minutes' => (int) env('MARKETPLACE_SNIPING_EXTENSION', 5),
];
