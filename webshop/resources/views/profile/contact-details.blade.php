<x-shop-layout>
    <x-slot:title>{{ __('Contact details') }}</x-slot:title>

    <div class="mx-auto max-w-2xl">
        <h1 class="mb-2 text-3xl font-bold">{{ __('Contact details & address') }}</h1>
        <p class="mb-6 text-stone-600">
            {{ __('Required for buying and selling on the marketplace, posting requests and messaging farmers.') }}
        </p>

        <form method="POST" action="{{ route('contact-details.update') }}" class="space-y-4 rounded-lg border border-stone-200 bg-white p-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm text-stone-600" for="phone">{{ __('Phone') }} *</label>
                <input id="phone" name="phone" value="{{ old('phone', $profile?->phone) }}" required
                       class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm text-stone-600" for="street">{{ __('Street address') }} *</label>
                <input id="street" name="street" value="{{ old('street', $profile?->street) }}" required
                       class="mt-1 w-full rounded border-stone-300">
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-sm text-stone-600" for="postal_code">{{ __('Postal code') }} *</label>
                    <input id="postal_code" name="postal_code" value="{{ old('postal_code', $profile?->postal_code) }}" required
                           class="mt-1 w-full rounded border-stone-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm text-stone-600" for="city">{{ __('City') }} *</label>
                    <input id="city" name="city" value="{{ old('city', $profile?->city) }}" required
                           class="mt-1 w-full rounded border-stone-300">
                </div>
            </div>
            <div>
                <label class="block text-sm text-stone-600" for="country">{{ __('Country') }} *</label>
                <select id="country" name="country" class="mt-1 w-full rounded border-stone-300">
                    <option value="SE" @selected(old('country', $profile?->country ?? 'SE') === 'SE')>{{ __('Sweden') }}</option>
                    <option value="DK" @selected(old('country', $profile?->country) === 'DK')>{{ __('Denmark') }}</option>
                    <option value="NO" @selected(old('country', $profile?->country) === 'NO')>{{ __('Norway') }}</option>
                    <option value="FI" @selected(old('country', $profile?->country) === 'FI')>{{ __('Finland') }}</option>
                </select>
            </div>

            <button type="submit" class="w-full rounded bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600">
                {{ __('Save') }}
            </button>
        </form>
    </div>
</x-shop-layout>
