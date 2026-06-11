<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrainRequest extends Model
{
    protected $fillable = ['user_id', 'title', 'body', 'grain_type', 'quantity', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(GrainRequestResponse::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
