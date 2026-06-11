<?php

namespace App\Policies;

use App\Models\GrainRequest;
use App\Models\User;

class GrainRequestPolicy
{
    public function close(User $user, GrainRequest $request): bool
    {
        return $user->id === $request->user_id;
    }

    public function respond(User $user, GrainRequest $request): bool
    {
        return $request->isOpen() && $user->id !== $request->user_id;
    }
}
