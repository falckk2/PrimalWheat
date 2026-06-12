<x-shop-layout>
    <x-slot:title>{{ __('Our farmers') }}</x-slot:title>

    <div class="mb-8">
        <h1 class="text-3xl font-bold">{{ __('Our farmers & producers') }}</h1>
        <p class="mt-1 text-stone-600">{{ __('Meet the people growing heritage grains across Sweden.') }}</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($farmers as $farmer)
            <a href="{{ route('farmers.show', $farmer) }}"
               class="group rounded-lg border border-stone-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-3xl">🧑‍🌾</div>
                <h2 class="text-lg font-semibold group-hover:text-amber-800">{{ $farmer->farm_name ?? $farmer->name }}</h2>
                @if ($farmer->farm_description)
                    <p class="mt-1 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($farmer->farm_description, 100) }}</p>
                @endif
                <p class="mt-3 text-xs text-stone-500">
                    {{ trans_choice(':count active listing|:count active listings', $farmer->active_listings_count) }}
                </p>
            </a>
        @empty
            <p class="col-span-full text-stone-500">{{ __('No approved farmers yet.') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $farmers->links() }}</div>
</x-shop-layout>
