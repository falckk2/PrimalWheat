<x-shop-layout>
    <x-slot:title>{{ $grainRequest->title }}</x-slot:title>

    <div class="mx-auto max-w-3xl">
        <a href="{{ route('requests.index') }}" class="text-sm text-amber-800 underline">&larr; {{ __('All requests') }}</a>

        <div class="mt-4 rounded-lg border border-stone-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">{{ $grainRequest->title }}</h1>
                <span class="rounded-full px-3 py-0.5 text-xs font-medium {{ $grainRequest->isOpen() ? 'bg-green-100 text-green-800' : 'bg-stone-200 text-stone-600' }}">
                    {{ $grainRequest->isOpen() ? __('Open') : __('Closed') }}
                </span>
            </div>
            <p class="mt-1 text-sm text-stone-500">
                {{ __('By') }} {{ $grainRequest->user->name }} · {{ $grainRequest->created_at->format('Y-m-d') }}
                @if ($grainRequest->grain_type) · {{ ucfirst($grainRequest->grain_type) }} @endif
                @if ($grainRequest->quantity) · {{ $grainRequest->quantity }} @endif
            </p>
            <p class="mt-4 whitespace-pre-wrap text-stone-700">{{ $grainRequest->body }}</p>

            @can('close', $grainRequest)
                @if ($grainRequest->isOpen())
                    <form method="POST" action="{{ route('requests.close', $grainRequest) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 underline">{{ __('Close request') }}</button>
                    </form>
                @endif
            @endcan
        </div>

        <h2 class="mt-8 mb-3 text-lg font-semibold">{{ __('Responses') }}</h2>
        <div class="space-y-3">
            @forelse ($grainRequest->responses as $response)
                <div class="rounded-lg border border-stone-200 bg-white p-4">
                    <p class="text-xs text-stone-500">
                        {{ $response->user->farm_name ?? $response->user->name }} · {{ $response->created_at->diffForHumans() }}
                    </p>
                    <p class="mt-1 whitespace-pre-wrap text-stone-700">{{ $response->body }}</p>
                </div>
            @empty
                <p class="text-sm text-stone-500">{{ __('No responses yet.') }}</p>
            @endforelse
        </div>

        @auth
            @if ($grainRequest->isOpen() && auth()->id() !== $grainRequest->user_id)
                <form method="POST" action="{{ route('requests.respond', $grainRequest) }}" class="mt-6">
                    @csrf
                    <label class="block text-sm text-stone-600" for="body">{{ __('Your response') }}</label>
                    <textarea id="body" name="body" rows="3" required
                              class="mt-1 w-full rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500"></textarea>
                    <button type="submit" class="mt-3 rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                        {{ __('Post response') }}
                    </button>
                </form>
            @endif
        @else
            <p class="mt-6 text-sm text-stone-600">
                <a href="{{ route('login') }}" class="text-amber-800 underline">{{ __('Log in') }}</a> {{ __('to respond to this request.') }}
            </p>
        @endauth
    </div>
</x-shop-layout>
