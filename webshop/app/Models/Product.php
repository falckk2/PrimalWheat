<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'slug', 'name_sv', 'name_en', 'description_sv', 'description_en',
        'price_ore', 'vat_rate', 'unit', 'stock_quantity', 'grain_info', 'image_path', 'active',
    ];

    protected function casts(): array
    {
        return [
            'grain_info' => 'array',
            'active' => 'boolean',
            'stock_quantity' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function name(): string
    {
        return app()->getLocale() === 'sv' ? $this->name_sv : $this->name_en;
    }

    public function description(): string
    {
        return app()->getLocale() === 'sv' ? $this->description_sv : $this->description_en;
    }

    public function inStock(float $quantity = 1): bool
    {
        return $this->active && (float) $this->stock_quantity >= $quantity;
    }
}
