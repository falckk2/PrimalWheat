<x-shop-layout>
    <x-slot:title>{{ __('Post a request') }}</x-slot:title>

    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-3xl font-bold">{{ __('Post a request') }}</h1>

        <form method="POST" action="{{ route('requests.store') }}" class="space-y-4 rounded-lg border border-stone-200 bg-white p-6">
            @csrf
            <div>
                <label class="block text-sm text-stone-600" for="title">{{ __('Title') }} *</label>
                <input id="title" name="title" value="{{ old('title') }}" required maxlength="255"
                       placeholder="{{ __('e.g. Looking for 20 kg emmer for autumn baking') }}"
                       class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm text-stone-600" for="grain_type">{{ __('Grain type') }}</label>
                    <select id="grain_type" name="grain_type" class="mt-1 w-full rounded border-stone-300">
                        <option value="">{{ __('Any / other') }}</option>
                        @foreach (['olandsvete' => 'Ölandsvete', 'spelt' => __('Spelt (dinkel)'), 'emmer' => 'Emmer', 'einkorn' => __('Einkorn (enkorn)'), 'rye' => __('Heritage rye'), 'barley' => __('Naked barley')] as $value => $label)
                            <option value="{{ $value }}" @selected(old('grain_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-stone-600" for="quantity">{{ __('Quantity (free text)') }}</label>
                    <input id="quantity" name="quantity" value="{{ old('quantity') }}" maxlength="100"
                           placeholder="{{ __('e.g. 20 kg') }}"
                           class="mt-1 w-full rounded border-stone-300">
                </div>
            </div>
            <div>
                <label class="block text-sm text-stone-600" for="body">{{ __('Details') }} *</label>
                <textarea id="body" name="body" rows="5" required
                          placeholder="{{ __('What are you looking for? Whole grain or milled? Pickup area? When?') }}"
                          class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">{{ old('body') }}</textarea>
            </div>
            <button type="submit" class="w-full rounded bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600">
                {{ __('Publish request') }}
            </button>
        </form>
    </div>
</x-shop-layout>
