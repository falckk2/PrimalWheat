<x-shop-layout>
    <x-slot:title>{{ $farmer->farm_name ?? $farmer->name }}</x-slot:title>

    <a href="{{ route('farmers.index') }}" class="text-sm text-amber-800 underline">&larr; {{ __('All farmers') }}</a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4 rounded-lg border border-stone-200 bg-white p-8">
        <div class="flex items-start gap-5">
            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 text-4xl">🧑‍🌾</div>
            <div>
                <h1 class="text-3xl font-bold">{{ $farmer->farm_name ?? $farmer->name }}</h1>
                <p class="text-stone-500">{{ $farmer->name }}</p>
                @if ($farmer->farm_description)
                    <p class="mt-3 max-w-2xl whitespace-pre-wrap text-stone-700">{{ $farmer->farm_description }}</p>
                @endif
            </div>
        </div>
        @auth
            @if (auth()->id() !== $farmer->id)
                <a href="{{ route('conversations.index') }}?farmer={{ $farmer->id }}"
                   class="rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                    💬 {{ __('Contact the farmer') }}
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="text-sm text-amber-800 underline">{{ __('Log in to contact the farmer') }}</a>
        @endauth
    </div>

    <h2 class="mt-10 mb-4 text-xl font-semibold">{{ __('Active listings') }}</h2>
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($listings as $listing)
            <a href="{{ route('marketplace.show', $listing) }}"
               class="group rounded-lg border border-stone-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                @if ($listing->image_path)
                    <img src="{{ Storage::url($listing->image_path) }}" alt="" class="-mt-1 mb-3 h-36 w-full rounded object-cover">
                @endif
                <span class="rounded-full px-3 py-0.5 text-xs font-medium
                    {{ $listing->format === \App\Enums\ListingFormat::Fixed ? 'bg-green-100 text-green-800' : '' }}
                    {{ $listing->format === \App\Enums\ListingFormat::Auction ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $listing->format === \App\Enums\ListingFormat::Mixed ? 'bg-purple-100 text-purple-800' : '' }}">
                    {{ $listing->format->label() }}
                </span>
                <h3 class="mt-2 text-lg font-semibold group-hover:text-amber-800">{{ $listing->title }}</h3>
                <p class="mt-1 font-bold text-amber-800">
                    {{ \App\Support\Money::format($listing->currentPriceOre()) }}@if ($listing->format === \App\Enums\ListingFormat::Fixed)/{{ $listing->unit }}@endif
                </p>
            </a>
        @empty
            <p class="col-span-full text-stone-500">{{ __('No active listings right now.') }}</p>
        @endforelse
    </div>
</x-shop-layout>
