<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['consumer_id', 'farmer_id', 'subject'];

    public function consumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consumer_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function scopeInvolving(Builder $query, User $user): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->where('consumer_id', $user->id)
            ->orWhere('farmer_id', $user->id));
    }

    public function otherParty(User $user): User
    {
        return $user->id === $this->consumer_id ? $this->farmer : $this->consumer;
    }

    public function involves(User $user): bool
    {
        return in_array($user->id, [$this->consumer_id, $this->farmer_id], true);
    }
}
