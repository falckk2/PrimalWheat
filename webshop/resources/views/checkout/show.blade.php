<x-shop-layout>
    <x-slot:title>{{ __('Checkout') }}</x-slot:title>

    <h1 class="mb-6 text-3xl font-bold">{{ __('Checkout') }}</h1>

    <div class="grid gap-10 lg:grid-cols-3">
        <form method="POST" action="{{ route('checkout.store') }}" class="lg:col-span-2 space-y-6"
              x-data="{ method: '{{ old('delivery_method', 'pickup_point') }}' }">
            @csrf

            <section class="rounded-lg border border-stone-200 bg-white p-6">
                <h2 class="mb-4 text-lg font-semibold">{{ __('Contact information') }}</h2>
                <p class="mb-4 text-sm text-stone-500">{{ __('No account needed — we only use this to deliver your order.') }}</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm text-stone-600" for="name">{{ __('Name') }} *</label>
                        <input id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required
                               class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm text-stone-600" for="email">{{ __('Email') }} *</label>
                        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required
                               class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm text-stone-600" for="phone">{{ __('Phone') }} *</label>
                        <input id="phone" name="phone" value="{{ old('phone', auth()->user()?->profile?->phone) }}" required
                               class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-stone-200 bg-white p-6">
                <h2 class="mb-4 text-lg font-semibold">{{ __('Delivery') }}</h2>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="delivery_method" value="pickup_point" x-model="method"
                               class="text-amber-700 focus:ring-amber-500">
                        {{ __('Pickup point') }}
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="delivery_method" value="home" x-model="method"
                               class="text-amber-700 focus:ring-amber-500">
                        {{ __('Home delivery') }}
                    </label>
                </div>

                <div x-show="method === 'pickup_point'" class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm text-stone-600" for="carrier">{{ __('Carrier') }} *</label>
                        <select id="carrier" name="carrier" class="mt-1 w-full rounded border-stone-300">
                            <option value="postnord" @selected(old('carrier') === 'postnord')>PostNord</option>
                            <option value="dsv" @selected(old('carrier') === 'dsv')>DSV</option>
                            <option value="instabox" @selected(old('carrier') === 'instabox')>Instabox</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-stone-600" for="pickup_point">{{ __('Pickup point (name or address)') }} *</label>
                        <input id="pickup_point" name="pickup_point" value="{{ old('pickup_point') }}"
                               placeholder="{{ __('e.g. ICA Maxi Kalmar') }}"
                               class="mt-1 w-full rounded border-stone-300">
                    </div>
                </div>

                <div x-show="method === 'home'" class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm text-stone-600" for="street">{{ __('Street address') }} *</label>
                        <input id="street" name="street" value="{{ old('street', auth()->user()?->profile?->street) }}"
                               class="mt-1 w-full rounded border-stone-300">
                    </div>
                    <div>
                        <label class="block text-sm text-stone-600" for="postal_code">{{ __('Postal code') }} *</label>
                        <input id="postal_code" name="postal_code" value="{{ old('postal_code', auth()->user()?->profile?->postal_code) }}"
                               class="mt-1 w-full rounded border-stone-300">
                    </div>
                    <div>
                        <label class="block text-sm text-stone-600" for="city">{{ __('City') }} *</label>
                        <input id="city" name="city" value="{{ old('city', auth()->user()?->profile?->city) }}"
                               class="mt-1 w-full rounded border-stone-300">
                    </div>
                </div>
            </section>

            <button type="submit" class="w-full rounded bg-amber-700 px-8 py-3 text-lg font-medium text-white hover:bg-amber-600">
                {{ __('Place order & pay') }}
            </button>
        </form>

        <aside class="rounded-lg border border-stone-200 bg-white p-6 h-fit">
            <h2 class="mb-4 text-lg font-semibold">{{ __('Order summary') }}</h2>
            <ul class="space-y-2 text-sm">
                @foreach ($items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item['product']->name() }} × {{ $item['quantity'] }} {{ $item['product']->unit }}</span>
                        <span>{{ \App\Support\Money::format($item['line_total_ore']) }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 flex justify-between border-t pt-4 font-bold">
                <span>{{ __('Total') }}</span>
                <span>{{ \App\Support\Money::format($totalOre) }}</span>
            </p>
        </aside>
    </div>
</x-shop-layout>
