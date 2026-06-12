<x-shop-layout>
    <x-slot:title>{{ $product->name() }}</x-slot:title>

    <div class="grid gap-10 lg:grid-cols-2">
        @if ($product->image_path)
            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name() }}"
                 class="max-h-96 w-full rounded-lg object-cover">
        @else
            <div class="flex min-h-64 items-center justify-center rounded-lg bg-amber-50 text-8xl">
                {{ $product->category->section === 'tools' ? '⚙️' : '🌾' }}
            </div>
        @endif

        <div>
            <p class="text-sm uppercase tracking-wide text-stone-500">{{ $product->category->name() }}</p>
            <h1 class="mt-1 text-3xl font-bold">{{ $product->name() }}</h1>
            <p class="mt-4 text-2xl font-bold text-amber-800">
                {{ \App\Support\Money::format($product->price_ore) }} / {{ $product->unit }}
            </p>

            <div class="prose mt-6 max-w-none text-stone-700">{!! nl2br(e($product->description())) !!}</div>

            @if ($product->grain_info)
                <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm">
                    <h2 class="mb-2 font-semibold">{{ __('Grain facts') }}</h2>
                    <dl class="grid grid-cols-2 gap-2">
                        @foreach ($product->grain_info as $key => $value)
                            <dt class="text-stone-500">{{ __(ucfirst(str_replace('_', ' ', $key))) }}</dt>
                            <dd>{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endif

            <div class="mt-8">
                @if ($product->inStock())
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="flex items-end gap-3">
                        @csrf
                        <div>
                            <label for="quantity" class="block text-sm text-stone-600">{{ __('Quantity') }} ({{ $product->unit }})</label>
                            <input id="quantity" name="quantity" type="number" value="1" min="0.5" step="0.5"
                                   max="{{ $product->stock_quantity }}"
                                   class="mt-1 w-28 rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
                        </div>
                        <button type="submit" class="rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                            {{ __('Add to cart') }}
                        </button>
                    </form>
                    <p class="mt-2 text-sm text-stone-500">{{ __(':quantity :unit in stock', ['quantity' => $product->stock_quantity, 'unit' => $product->unit]) }}</p>
                @else
                    <p class="font-medium text-red-600">{{ __('Out of stock') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-shop-layout>
