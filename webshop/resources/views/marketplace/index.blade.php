<x-shop-layout>
    <x-slot:title>{{ __('Marketplace') }}</x-slot:title>

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">{{ __('Marketplace') }}</h1>
            <p class="mt-1 text-stone-600">{{ __('Buy heritage grains directly from Swedish farmers — fixed price or auction.') }}</p>
        </div>
        @auth
            @if (auth()->user()->isApprovedFarmer())
                <a href="{{ route('marketplace.create') }}" class="rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                    + {{ __('Create listing') }}
                </a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('marketplace.index') }}" class="mb-4 flex max-w-md gap-2">
        @if (request('format'))<input type="hidden" name="format" value="{{ request('format') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search listings…') }}"
               class="flex-1 rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
        <button type="submit" class="rounded bg-amber-700 px-4 py-2 text-sm font-medium text-white hover:bg-amber-600">
            {{ __('Search') }}
        </button>
    </form>

    <div class="mb-6 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('marketplace.index') }}"
           class="rounded-full px-4 py-1.5 {{ ! request('format') ? 'bg-amber-700 text-white' : 'border border-stone-300 bg-white hover:bg-stone-100' }}">{{ __('All') }}</a>
        @foreach (\App\Enums\ListingFormat::cases() as $format)
            <a href="{{ route('marketplace.index', ['format' => $format->value]) }}"
               class="rounded-full px-4 py-1.5 {{ request('format') === $format->value ? 'bg-amber-700 text-white' : 'border border-stone-300 bg-white hover:bg-stone-100' }}">
                {{ $format->label() }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($listings as $listing)
            <a href="{{ route('marketplace.show', $listing) }}"
               class="group rounded-lg border border-stone-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                @if ($listing->image_path)
                    <img src="{{ Storage::url($listing->image_path) }}" alt=""
                         class="-mt-1 mb-3 h-36 w-full rounded object-cover">
                @endif
                <div class="mb-2 flex items-center justify-between">
                    <span class="rounded-full px-3 py-0.5 text-xs font-medium
                        {{ $listing->format === \App\Enums\ListingFormat::Fixed ? 'bg-green-100 text-green-800' : '' }}
                        {{ $listing->format === \App\Enums\ListingFormat::Auction ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $listing->format === \App\Enums\ListingFormat::Mixed ? 'bg-purple-100 text-purple-800' : '' }}">
                        {{ $listing->format->label() }}
                    </span>
                    @if ($listing->ends_at)
                        <span class="text-xs text-stone-500">{{ __('Ends') }} {{ $listing->ends_at->diffForHumans() }}</span>
                    @endif
                </div>

                <h2 class="text-lg font-semibold group-hover:text-amber-800">{{ $listing->title }}</h2>
                <p class="text-sm text-stone-500">
                    {{ $listing->seller->farm_name ?? $listing->seller->name }} ·
                    {{ $listing->quantity_available }} {{ $listing->unit }}
                </p>

                <div class="mt-3 flex items-baseline justify-between">
                    @if ($listing->format === \App\Enums\ListingFormat::Fixed)
                        <span class="font-bold text-amber-800">{{ \App\Support\Money::format($listing->price_ore) }}/{{ $listing->unit }}</span>
                    @else
                        <span class="font-bold text-amber-800">
                            {{ \App\Support\Money::format($listing->currentPriceOre()) }}
                            <span class="text-xs font-normal text-stone-500">({{ trans_choice(':count bid|:count bids', $listing->bids->count()) }})</span>
                        </span>
                        @if ($listing->format === \App\Enums\ListingFormat::Mixed && $listing->bids->isEmpty() && $listing->buy_now_price_ore)
                            <span class="text-xs text-stone-600">{{ __('Buy now') }}: {{ \App\Support\Money::format($listing->buy_now_price_ore) }}</span>
                        @endif
                    @endif
                </div>
            </a>
        @empty
            <p class="col-span-full text-stone-500">{{ __('No active listings right now.') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $listings->links() }}</div>
</x-shop-layout>
