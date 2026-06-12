<?php

namespace App\Models;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'format', 'title', 'description', 'image_path', 'grain_type', 'harvest_year',
        'quantity_total', 'quantity_available', 'unit', 'price_ore', 'buy_now_price_ore',
        'min_increment_ore', 'ends_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'format' => ListingFormat::class,
            'status' => ListingStatus::class,
            'ends_at' => 'datetime',
            'quantity_total' => 'decimal:2',
            'quantity_available' => 'decimal:2',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(MarketplaceOrder::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ListingStatus::Active);
    }

    public function isActive(): bool
    {
        return $this->status === ListingStatus::Active
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }

    public function highestBid(): ?Bid
    {
        return $this->bids->sortByDesc('amount_ore')->first();
    }

    public function currentPriceOre(): int
    {
        $highest = $this->highestBid();

        return $highest ? $highest->amount_ore : $this->price_ore;
    }
}
