<x-shop-layout>
    <x-slot:title>{{ $listing->title }}</x-slot:title>

    <div class="grid gap-10 lg:grid-cols-3"
         @if ($allowsBidding && $listing->isActive())
         x-data="{
             price: '{{ \App\Support\Money::format($listing->currentPriceOre()) }}',
             bids: {{ $listing->bids->count() }},
             active: true,
             async poll() {
                 try {
                     const r = await fetch('{{ route('marketplace.status', $listing) }}');
                     const d = await r.json();
                     this.price = d.current_price;
                     this.bids = d.bid_count;
                     this.active = d.active;
                 } catch (e) {}
             },
         }"
         x-init="setInterval(() => poll(), 10000)"
         @endif
    >
        <div class="lg:col-span-2">
            <div class="mb-3 flex items-center gap-3">
                <span class="rounded-full px-3 py-0.5 text-xs font-medium
                    {{ $listing->format === \App\Enums\ListingFormat::Fixed ? 'bg-green-100 text-green-800' : '' }}
                    {{ $listing->format === \App\Enums\ListingFormat::Auction ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $listing->format === \App\Enums\ListingFormat::Mixed ? 'bg-purple-100 text-purple-800' : '' }}">
                    {{ $listing->format->label() }}
                </span>
                @if ($listing->status !== \App\Enums\ListingStatus::Active)
                    <span class="rounded-full bg-stone-200 px-3 py-0.5 text-xs font-medium text-stone-700">
                        {{ __(ucfirst($listing->status->value)) }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl font-bold">{{ $listing->title }}</h1>
            <p class="mt-1 text-stone-500">
                {{ __('Sold by') }} <span class="font-medium text-stone-700">{{ $listing->seller->farm_name ?? $listing->seller->name }}</span>
                @if ($listing->grain_type) · {{ ucfirst($listing->grain_type) }} @endif
                @if ($listing->harvest_year) · {{ __('Harvest') }} {{ $listing->harvest_year }} @endif
            </p>

            @if ($listing->image_path)
                <img src="{{ Storage::url($listing->image_path) }}" alt="{{ $listing->title }}"
                     class="mt-6 max-h-96 w-full rounded-lg object-cover">
            @endif

            <div class="prose mt-6 max-w-none text-stone-700">{!! nl2br(e($listing->description)) !!}</div>

            @if ($allowsBidding && $listing->bids->isNotEmpty())
                <section class="mt-8">
                    <h2 class="mb-3 text-lg font-semibold">{{ __('Bid history') }}</h2>
                    <ul class="divide-y rounded-lg border border-stone-200 bg-white text-sm">
                        @foreach ($listing->bids->sortByDesc('amount_ore') as $bid)
                            <li class="flex justify-between px-4 py-2">
                                <span>{{ \Illuminate\Support\Str::mask($bid->user->name, '*', 2) }}</span>
                                <span class="font-medium">{{ \App\Support\Money::format($bid->amount_ore) }}</span>
                                <span class="text-stone-400">{{ $bid->created_at->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside class="h-fit space-y-4 rounded-lg border border-stone-200 bg-white p-6">
            <p class="text-sm text-stone-500">
                {{ __('Quantity') }}: <span class="font-medium text-stone-800">{{ $listing->quantity_available }} {{ $listing->unit }}</span>
                @unless ($allowsQuantitySelection)
                    <span class="text-xs">({{ __('sold as one lot') }})</span>
                @endunless
            </p>

            @if ($listing->ends_at)
                <p class="text-sm text-stone-500">
                    {{ __('Ends') }}: <span class="font-medium text-stone-800">{{ $listing->ends_at->format('Y-m-d H:i') }}</span>
                    ({{ $listing->ends_at->diffForHumans() }})
                </p>
            @endif

            @if ($allowsBidding)
                <div class="border-t pt-4">
                    <p class="text-sm text-stone-500">{{ __('Current price') }}</p>
                    <p class="text-3xl font-bold text-amber-800" @if ($listing->isActive()) x-text="price" @endif>
                        {{ \App\Support\Money::format($listing->currentPriceOre()) }}
                    </p>
                    <p class="text-xs text-stone-500">
                        <span @if ($listing->isActive()) x-text="bids" @endif>{{ $listing->bids->count() }}</span> {{ __('bids') }}
                        · {{ __('min. increment') }} {{ \App\Support\Money::format($listing->min_increment_ore) }}
                    </p>
                </div>
            @else
                <div class="border-t pt-4">
                    <p class="text-sm text-stone-500">{{ __('Price') }}</p>
                    <p class="text-3xl font-bold text-amber-800">{{ \App\Support\Money::format($listing->price_ore) }}<span class="text-base font-normal">/{{ $listing->unit }}</span></p>
                </div>
            @endif

            @if ($listing->isActive())
                @auth
                    @if (auth()->user()->id === $listing->seller_id)
                        <p class="text-sm text-stone-500">{{ __('This is your listing.') }}</p>
                        @can('update', $listing)
                            <a href="{{ route('marketplace.edit', $listing) }}" class="block rounded border border-amber-700 px-4 py-2 text-center text-amber-800 hover:bg-amber-50">
                                {{ __('Edit listing') }}
                            </a>
                        @endcan
                    @else
                        {{-- Bidding (auction & mixed) --}}
                        @if ($allowsBidding)
                            <form method="POST" action="{{ route('marketplace.bid', $listing) }}" class="space-y-2 border-t pt-4">
                                @csrf
                                <label for="amount" class="block text-sm text-stone-600">{{ __('Your bid (kr, for the whole lot)') }}</label>
                                <input id="amount" name="amount" type="number" step="0.01"
                                       min="{{ ($listing->currentPriceOre() + ($listing->bids->count() ? $listing->min_increment_ore : 0)) / 100 }}"
                                       class="w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500"
                                       placeholder="{{ \App\Support\Money::format($listing->currentPriceOre() + ($listing->bids->count() ? $listing->min_increment_ore : 0)) }}">
                                <button type="submit" class="w-full rounded bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-600">
                                    {{ __('Place bid') }}
                                </button>
                            </form>
                        @endif

                        {{-- Buy now: fixed (pick quantity) or mixed while no bids (whole lot) --}}
                        @if ($buyNowAvailable)
                            <form method="POST" action="{{ route('marketplace.buy', $listing) }}" class="space-y-2 border-t pt-4">
                                @csrf
                                @if ($allowsQuantitySelection)
                                    <label for="quantity" class="block text-sm text-stone-600">{{ __('Quantity') }} ({{ $listing->unit }})</label>
                                    <input id="quantity" name="quantity" type="number" value="1" min="0.5" step="0.5"
                                           max="{{ $listing->quantity_available }}"
                                           class="w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
                                @else
                                    <input type="hidden" name="quantity" value="{{ $listing->quantity_available }}">
                                    <p class="text-sm text-stone-600">
                                        {{ __('Buy now') }}: <span class="font-bold">{{ \App\Support\Money::format($listing->buy_now_price_ore ?? $listing->price_ore) }}</span>
                                        ({{ $listing->quantity_available }} {{ $listing->unit }})
                                    </p>
                                @endif
                                <button type="submit" class="w-full rounded bg-amber-700 px-4 py-2 font-medium text-white hover:bg-amber-600">
                                    {{ __('Buy now') }}
                                </button>
                            </form>
                        @elseif ($listing->format === \App\Enums\ListingFormat::Mixed)
                            <p class="border-t pt-4 text-sm text-stone-500">
                                {{ __('Buy now is no longer available because a bid has been placed.') }}
                            </p>
                        @endif

                        @if (! auth()->user()->hasCompleteProfile())
                            <p class="rounded bg-amber-50 p-3 text-xs text-amber-800">
                                {{ __('Complete your contact details and address to buy or bid.') }}
                                <a href="{{ route('contact-details.edit') }}" class="underline">{{ __('Complete profile') }}</a>
                            </p>
                        @endif

                        <a href="{{ route('conversations.index') }}?farmer={{ $listing->seller_id }}" class="block text-center text-sm text-amber-800 underline">
                            {{ __('Contact the farmer') }}
                        </a>
                    @endif
                @else
                    <p class="rounded bg-stone-50 p-3 text-sm text-stone-600">
                        <a href="{{ route('login') }}" class="font-medium text-amber-800 underline">{{ __('Log in') }}</a>
                        {{ __('or') }}
                        <a href="{{ route('register') }}" class="font-medium text-amber-800 underline">{{ __('register') }}</a>
                        {{ __('to buy or bid on the marketplace.') }}
                    </p>
                @endauth
            @else
                <p class="rounded bg-stone-100 p-3 text-sm text-stone-600">{{ __('This listing has ended.') }}</p>
            @endif

            <p class="border-t pt-3 text-xs text-stone-400">
                {{ __('PrimalWheat charges the seller a :rate% service fee on completed sales.', ['rate' => config('marketplace.commission_rate') * 100]) }}
            </p>
        </aside>
    </div>
</x-shop-layout>
