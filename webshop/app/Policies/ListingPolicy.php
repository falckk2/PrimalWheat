<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function create(User $user): bool
    {
        return $user->isApprovedFarmer();
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->seller_id
            && $listing->status === ListingStatus::Active
            && ! $listing->bids()->exists();
    }

    public function cancel(User $user, Listing $listing): bool
    {
        return $this->update($user, $listing)
            && ! $listing->orders()->exists();
    }
}
