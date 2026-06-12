<x-shop-layout>
    <x-slot:title>{{ __('Edit listing') }}</x-slot:title>

    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold">{{ __('Edit listing') }}</h1>

        <form method="POST" action="{{ route('marketplace.update', $listing) }}" enctype="multipart/form-data" class="rounded-lg border border-stone-200 bg-white p-6">
            @csrf
            @method('PATCH')
            @include('marketplace.partials.listing-form', ['listing' => $listing])

            <button type="submit" class="mt-6 w-full rounded bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600">
                {{ __('Save changes') }}
            </button>
        </form>

        <form method="POST" action="{{ route('marketplace.cancel', $listing) }}" class="mt-4"
              onsubmit="return confirm('{{ __('Cancel this listing?') }}')">
            @csrf
            <button type="submit" class="text-sm text-red-600 underline">{{ __('Cancel listing') }}</button>
        </form>
    </div>
</x-shop-layout>
