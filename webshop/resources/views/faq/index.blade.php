<x-shop-layout>
    <x-slot:title>{{ __('FAQ') }}</x-slot:title>

    <div class="mx-auto max-w-3xl">
        <h1 class="mb-2 text-3xl font-bold">{{ __('Frequently asked questions') }}</h1>
        <p class="mb-8 text-stone-600">{{ __('About ordering, the marketplace, fees and our grains.') }}</p>

        <div class="space-y-3">
            @forelse ($faqs as $faq)
                <details class="group rounded-lg border border-stone-200 bg-white p-5">
                    <summary class="cursor-pointer font-semibold marker:text-amber-700 group-open:text-amber-800">
                        {{ $faq->question() }}
                    </summary>
                    <p class="mt-3 whitespace-pre-wrap text-stone-700">{{ $faq->answer() }}</p>
                </details>
            @empty
                <p class="text-stone-500">{{ __('No questions published yet.') }}</p>
            @endforelse
        </div>

        <p class="mt-8 text-sm text-stone-500">
            {{ __('Did not find your answer? Ask our grain assistant in the corner, or') }}
            <a href="{{ route('requests.index') }}" class="text-amber-800 underline">{{ __('post a request') }}</a>.
        </p>
    </div>
</x-shop-layout>
