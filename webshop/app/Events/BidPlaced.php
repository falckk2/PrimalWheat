<?php

namespace App\Events;

use App\Models\Bid;
use Illuminate\Foundation\Events\Dispatchable;

class BidPlaced
{
    use Dispatchable;

    public function __construct(public Bid $bid) {}
}
