<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name_sv', 'name_en', 'section', 'sort'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function name(): string
    {
        return app()->getLocale() === 'sv' ? $this->name_sv : $this->name_en;
    }
}
