<x-shop-layout>
    <x-slot:title>{{ __('Create listing') }}</x-slot:title>

    <div class="mx-auto max-w-3xl">
        <h1 class="mb-2 text-3xl font-bold">{{ __('Create listing') }}</h1>
        <p class="mb-6 text-stone-600">
            {{ __('PrimalWheat charges a :rate% service fee on completed sales.', ['rate' => config('marketplace.commission_rate') * 100]) }}
        </p>

        <form method="POST" action="{{ route('marketplace.store') }}" enctype="multipart/form-data" class="rounded-lg border border-stone-200 bg-white p-6">
            @csrf
            @include('marketplace.partials.listing-form')

            <button type="submit" class="mt-6 w-full rounded bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600">
                {{ __('Publish listing') }}
            </button>
        </form>
    </div>
</x-shop-layout>
