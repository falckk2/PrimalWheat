@php($listing = $listing ?? null)
<div class="space-y-6"
     x-data="{ format: '{{ old('format', $listing?->format->value ?? 'fixed') }}' }">

    <div>
        <label class="block text-sm text-stone-600">{{ __('Selling format') }} *</label>
        <div class="mt-2 grid gap-3 sm:grid-cols-3">
            @foreach (\App\Enums\ListingFormat::cases() as $format)
                <label class="cursor-pointer rounded-lg border p-4 text-sm"
                       :class="format === '{{ $format->value }}' ? 'border-amber-600 bg-amber-50 ring-1 ring-amber-600' : 'border-stone-300 bg-white'">
                    <input type="radio" name="format" value="{{ $format->value }}" x-model="format" class="sr-only"
                           @disabled($listing !== null)>
                    <span class="font-semibold">{{ $format->label() }}</span>
                    <p class="mt-1 text-xs text-stone-500">
                        @if ($format === \App\Enums\ListingFormat::Fixed)
                            {{ __('Buyers choose their quantity at your set price per unit.') }}
                        @elseif ($format === \App\Enums\ListingFormat::Auction)
                            {{ __('The whole lot goes to the highest bidder when the auction ends.') }}
                        @else
                            {{ __('Auction with a buy-now price. Buy now disappears at the first bid.') }}
                        @endif
                    </p>
                </label>
            @endforeach
        </div>
        @if ($listing !== null)
            <input type="hidden" name="format" value="{{ $listing->format->value }}">
            <p class="mt-1 text-xs text-stone-400">{{ __('The format cannot be changed after publishing.') }}</p>
        @endif
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="block text-sm text-stone-600" for="title">{{ __('Title') }} *</label>
            <input id="title" name="title" value="{{ old('title', $listing?->title) }}" required
                   placeholder="{{ __('e.g. Ölandsvete, whole grain, organically grown') }}"
                   class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div class="sm:col-span-2">
            <label class="block text-sm text-stone-600" for="description">{{ __('Description') }} *</label>
            <textarea id="description" name="description" rows="5" required
                      placeholder="{{ __('Variety, growing conditions, milling options, pickup/delivery…') }}"
                      class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">{{ old('description', $listing?->description) }}</textarea>
        </div>

        <div class="sm:col-span-2">
            <label class="block text-sm text-stone-600" for="image">{{ __('Photo') }}</label>
            <input id="image" name="image" type="file" accept="image/*"
                   class="mt-1 w-full rounded border border-stone-300 bg-white p-2 text-sm">
            @if ($listing?->image_path)
                <img src="{{ Storage::url($listing->image_path) }}" alt="" class="mt-2 h-24 rounded object-cover">
            @endif
        </div>

        <div>
            <label class="block text-sm text-stone-600" for="grain_type">{{ __('Grain type') }}</label>
            <select id="grain_type" name="grain_type" class="mt-1 w-full rounded border-stone-300">
                <option value="">{{ __('Other / not specified') }}</option>
                @foreach (['olandsvete' => 'Ölandsvete', 'spelt' => __('Spelt (dinkel)'), 'emmer' => 'Emmer', 'einkorn' => __('Einkorn (enkorn)'), 'rye' => __('Heritage rye'), 'barley' => __('Naked barley')] as $value => $label)
                    <option value="{{ $value }}" @selected(old('grain_type', $listing?->grain_type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-stone-600" for="harvest_year">{{ __('Harvest year') }}</label>
            <input id="harvest_year" name="harvest_year" type="number" min="2000" max="{{ now()->year }}"
                   value="{{ old('harvest_year', $listing?->harvest_year) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>

        <div>
            <label class="block text-sm text-stone-600" for="quantity_total">{{ __('Quantity') }} *</label>
            <input id="quantity_total" name="quantity_total" type="number" step="0.1" min="0.1" required
                   value="{{ old('quantity_total', $listing?->quantity_total) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>

        <div>
            <label class="block text-sm text-stone-600" for="unit">{{ __('Unit') }} *</label>
            <select id="unit" name="unit" class="mt-1 w-full rounded border-stone-300">
                <option value="kg" @selected(old('unit', $listing?->unit) === 'kg')>kg</option>
                <option value="st" @selected(old('unit', $listing?->unit) === 'st')>{{ __('pcs') }}</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-stone-600" for="price">
                <span x-show="format === 'fixed'">{{ __('Price per unit (kr)') }} *</span>
                <span x-show="format !== 'fixed'" x-cloak>{{ __('Starting price for the lot (kr)') }} *</span>
            </label>
            <input id="price" name="price" type="number" step="0.01" min="1" required
                   value="{{ old('price', $listing ? $listing->price_ore / 100 : null) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>

        <div x-show="format === 'mixed'" x-cloak>
            <label class="block text-sm text-stone-600" for="buy_now_price">{{ __('Buy now price for the lot (kr)') }} *</label>
            <input id="buy_now_price" name="buy_now_price" type="number" step="0.01" min="1"
                   value="{{ old('buy_now_price', $listing?->buy_now_price_ore ? $listing->buy_now_price_ore / 100 : null) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>

        <div x-show="format !== 'fixed'" x-cloak>
            <label class="block text-sm text-stone-600" for="min_increment">{{ __('Minimum bid increment (kr)') }}</label>
            <input id="min_increment" name="min_increment" type="number" step="1" min="1"
                   value="{{ old('min_increment', $listing ? $listing->min_increment_ore / 100 : 5) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>

        <div x-show="format !== 'fixed'" x-cloak>
            <label class="block text-sm text-stone-600" for="ends_at">{{ __('Auction ends') }} *</label>
            <input id="ends_at" name="ends_at" type="datetime-local"
                   value="{{ old('ends_at', $listing?->ends_at?->format('Y-m-d\TH:i')) }}"
                   class="mt-1 w-full rounded border-stone-300">
        </div>
    </div>
</div>
