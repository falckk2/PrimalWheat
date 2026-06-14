<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Models\Listing;
use App\Services\Marketplace\ListingFormatResolver;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(private ListingFormatResolver $formats) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $escapedSearch = $search !== '' ? str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) : '';

        $listings = Listing::query()
            ->active()
            ->with(['seller', 'bids'])
            ->when($request->query('format'), fn ($q, $format) => $q->where('format', $format))
            ->when($request->query('grain'), fn ($q, $grain) => $q->where('grain_type', $grain))
            ->when($escapedSearch !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$escapedSearch}%")
                ->orWhere('description', 'like', "%{$escapedSearch}%")
                ->orWhere('grain_type', 'like', "%{$escapedSearch}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('marketplace.index', ['listings' => $listings]);
    }

    public function show(Listing $listing): View
    {
        $listing->load(['seller', 'bids.user']);
        $format = $this->formats->for($listing);

        return view('marketplace.show', [
            'listing' => $listing,
            'buyNowAvailable' => $format->buyNowAvailable($listing),
            'allowsBidding' => $format->allowsBidding(),
            'allowsQuantitySelection' => $format->allowsQuantitySelection(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Listing::class);

        return view('marketplace.create');
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $listing = $request->user()->listings()->create([
            'format' => $data['format'],
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $request->hasFile('image')
                ? $request->file('image')->store('listings', 'public')
                : null,
            'grain_type' => $data['grain_type'] ?? null,
            'harvest_year' => $data['harvest_year'] ?? null,
            'quantity_total' => $data['quantity_total'],
            'quantity_available' => $data['quantity_total'],
            'unit' => $data['unit'],
            'price_ore' => Money::toOre($data['price']),
            'buy_now_price_ore' => isset($data['buy_now_price']) ? Money::toOre($data['buy_now_price']) : null,
            'min_increment_ore' => isset($data['min_increment'])
                ? Money::toOre($data['min_increment'])
                : config('marketplace.min_bid_increment_ore'),
            'ends_at' => $data['ends_at'] ?? null,
            'status' => ListingStatus::Active,
        ]);

        return redirect()->route('marketplace.show', $listing)->with('status', __('Listing published.'));
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        return view('marketplace.edit', ['listing' => $listing]);
    }

    public function update(StoreListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        $data = $request->validated();

        // Preserve already-sold quantity: editing must not resurrect stock
        // that fixed-price buyers have purchased.
        $sold = (float) $listing->quantity_total - (float) $listing->quantity_available;
        if ((float) $data['quantity_total'] < $sold) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity_total' => __('You have already sold :sold :unit — the total cannot be lower than that.', [
                    'sold' => $sold,
                    'unit' => $listing->unit,
                ]),
            ]);
        }

        if ($request->hasFile('image')) {
            if ($listing->image_path !== null) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->image_path);
            }
            $listing->image_path = $request->file('image')->store('listings', 'public');
        }

        $listing->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'grain_type' => $data['grain_type'] ?? null,
            'harvest_year' => $data['harvest_year'] ?? null,
            'quantity_total' => $data['quantity_total'],
            'quantity_available' => (float) $data['quantity_total'] - $sold,
            'unit' => $data['unit'],
            'price_ore' => Money::toOre($data['price']),
            'buy_now_price_ore' => isset($data['buy_now_price']) ? Money::toOre($data['buy_now_price']) : null,
            'ends_at' => $data['ends_at'] ?? null,
        ]);

        return redirect()->route('marketplace.show', $listing)->with('status', __('Listing updated.'));
    }

    public function cancel(Listing $listing): RedirectResponse
    {
        $this->authorize('cancel', $listing);

        $listing->update(['status' => ListingStatus::Cancelled]);

        return redirect()->route('marketplace.mine')->with('status', __('Listing cancelled.'));
    }
}
