<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = ['user_id', 'phone', 'street', 'postal_code', 'city', 'country'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
