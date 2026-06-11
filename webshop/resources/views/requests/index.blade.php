<x-shop-layout>
    <x-slot:title>{{ __('Requests') }}</x-slot:title>

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">{{ __('Request board') }}</h1>
            <p class="mt-1 text-stone-600">{{ __('Looking for a specific grain? Post a request and let farmers come to you.') }}</p>
        </div>
        @auth
            <a href="{{ route('requests.create') }}" class="rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                + {{ __('Post a request') }}
            </a>
        @else
            <a href="{{ route('login') }}" class="text-sm text-amber-800 underline">{{ __('Log in to post a request') }}</a>
        @endauth
    </div>

    <div class="space-y-4">
        @forelse ($requests as $request)
            <a href="{{ route('requests.show', $request) }}"
               class="block rounded-lg border border-stone-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-lg font-semibold">{{ $request->title }}</h2>
                    <span class="text-xs text-stone-400">{{ $request->created_at->diffForHumans() }}</span>
                </div>
                <p class="mt-1 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($request->body, 140) }}</p>
                <div class="mt-2 flex gap-4 text-xs text-stone-500">
                    <span>{{ __('By') }} {{ $request->user->name }}</span>
                    @if ($request->grain_type)<span>{{ ucfirst($request->grain_type) }}</span>@endif
                    @if ($request->quantity)<span>{{ $request->quantity }}</span>@endif
                    <span>{{ trans_choice(':count response|:count responses', $request->responses->count()) }}</span>
                </div>
            </a>
        @empty
            <p class="text-stone-500">{{ __('No open requests right now.') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $requests->links() }}</div>
</x-shop-layout>
