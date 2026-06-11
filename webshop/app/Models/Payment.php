<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    protected $fillable = ['provider', 'reference', 'amount_ore', 'status'];

    protected function casts(): array
    {
        return ['status' => PaymentStatus::class];
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }
}
