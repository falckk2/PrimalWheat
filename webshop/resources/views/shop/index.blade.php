<x-shop-layout>
    <x-slot:title>{{ __('Shop') }}</x-slot:title>

    <div class="mb-8">
        <h1 class="text-3xl font-bold">{{ __('Heritage grain shop') }}</h1>
        <p class="mt-1 text-stone-600">{{ __('Stone-ground flour, whole grains and milling equipment — shipped from our own stock.') }}</p>
    </div>

    <form method="GET" action="{{ route('shop.index') }}" class="mb-4 flex max-w-md gap-2">
        @if ($section)<input type="hidden" name="section" value="{{ $section }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search products…') }}"
               class="flex-1 rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500">
        <button type="submit" class="rounded bg-amber-700 px-4 py-2 text-sm font-medium text-white hover:bg-amber-600">
            {{ __('Search') }}
        </button>
    </form>

    <div class="mb-6 flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('shop.index') }}"
           class="rounded-full px-4 py-1.5 {{ ! $section ? 'bg-amber-700 text-white' : 'bg-white border border-stone-300 hover:bg-stone-100' }}">
            {{ __('All') }}
        </a>
        <a href="{{ route('shop.index', ['section' => 'grains']) }}"
           class="rounded-full px-4 py-1.5 {{ $section === 'grains' ? 'bg-amber-700 text-white' : 'bg-white border border-stone-300 hover:bg-stone-100' }}">
            {{ __('Grains & flour') }}
        </a>
        <a href="{{ route('shop.index', ['section' => 'tools']) }}"
           class="rounded-full px-4 py-1.5 {{ $section === 'tools' ? 'bg-amber-700 text-white' : 'bg-white border border-stone-300 hover:bg-stone-100' }}">
            {{ __('Mills & tools') }}
        </a>
        <span class="mx-2 text-stone-300">|</span>
        @foreach ($categories as $category)
            <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
               class="rounded-full px-3 py-1 {{ $categorySlug === $category->slug ? 'bg-stone-700 text-white' : 'text-stone-600 hover:underline' }}">
                {{ $category->name() }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $product)
            <a href="{{ route('shop.show', $product) }}"
               class="group rounded-lg border border-stone-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                @if ($product->image_path)
                    <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name() }}"
                         class="mb-3 h-32 w-full rounded object-cover">
                @else
                    <div class="mb-3 flex h-32 items-center justify-center rounded bg-amber-50 text-5xl">
                        {{ $product->category->section === 'tools' ? '⚙️' : '🌾' }}
                    </div>
                @endif
                <p class="text-xs uppercase tracking-wide text-stone-500">{{ $product->category->name() }}</p>
                <h2 class="text-lg font-semibold group-hover:text-amber-800">{{ $product->name() }}</h2>
                <div class="mt-2 flex items-center justify-between">
                    <span class="font-bold text-amber-800">{{ \App\Support\Money::format($product->price_ore) }}/{{ $product->unit }}</span>
                    @if (! $product->inStock())
                        <span class="text-xs text-red-600">{{ __('Out of stock') }}</span>
                    @endif
                </div>
            </a>
        @empty
            <p class="col-span-full text-stone-500">{{ __('No products found.') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</x-shop-layout>
