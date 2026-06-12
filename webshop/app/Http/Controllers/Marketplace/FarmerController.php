<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class FarmerController extends Controller
{
    public function index(): View
    {
        $farmers = User::query()
            ->where('role', Role::Farmer)
            ->whereNotNull('farmer_approved_at')
            ->withCount(['listings as active_listings_count' => fn (Builder $q) => $q->active()])
            ->orderBy('farm_name')
            ->paginate(12);

        return view('farmers.index', ['farmers' => $farmers]);
    }

    public function show(User $farmer): View
    {
        abort_unless($farmer->isApprovedFarmer(), 404);

        return view('farmers.show', [
            'farmer' => $farmer,
            'listings' => $farmer->listings()->active()->with('bids')->latest()->get(),
        ]);
    }
}
