<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrainRequestResponse extends Model
{
    protected $fillable = ['grain_request_id', 'user_id', 'body'];

    public function request(): BelongsTo
    {
        return $this->belongsTo(GrainRequest::class, 'grain_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
