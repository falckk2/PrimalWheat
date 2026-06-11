<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class MarketplaceOrder extends Model
{
    protected $fillable = [
        'listing_id', 'buyer_id', 'quantity', 'item_total_ore', 'commission_ore',
        'kind', 'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'payment_status' => PaymentStatus::class,
            'quantity' => 'decimal:2',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function payment(): MorphOne
    {
        return $this->morphOne(Payment::class, 'payable');
    }

    /** Amount the seller receives after the platform commission. */
    public function sellerPayoutOre(): int
    {
        return $this->item_total_ore - $this->commission_ore;
    }
}
