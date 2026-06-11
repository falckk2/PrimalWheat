<x-shop-layout>
    <x-slot:title>{{ __('Messages') }}</x-slot:title>

    <h1 class="mb-2 text-3xl font-bold">{{ __('Messages') }}</h1>
    <p class="mb-6 text-stone-600">{{ __('Direct contact between consumers and farmers — ask about products, arrange pickups or discuss requests.') }}</p>

    @php($farmers = \App\Models\User::query()->where('role', \App\Enums\Role::Farmer)->whereNotNull('farmer_approved_at')->orderBy('farm_name')->get())

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="divide-y rounded-lg border border-stone-200 bg-white">
                @forelse ($conversations as $conversation)
                    <a href="{{ route('conversations.show', $conversation) }}" class="block px-5 py-4 hover:bg-stone-50">
                        <div class="flex items-center justify-between">
                            <span class="font-medium">{{ $conversation->subject }}</span>
                            <span class="text-xs text-stone-400">{{ $conversation->updated_at->diffForHumans() }}</span>
                        </div>
                        <p class="mt-1 text-sm text-stone-500">
                            {{ __('With') }}: {{ $conversation->otherParty(auth()->user())->farm_name ?? $conversation->otherParty(auth()->user())->name }}
                            @if ($conversation->messages->first())
                                — {{ \Illuminate\Support\Str::limit($conversation->messages->first()->body, 60) }}
                            @endif
                        </p>
                    </a>
                @empty
                    <p class="px-5 py-8 text-stone-500">{{ __('No conversations yet. Start one with a farmer!') }}</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $conversations->links() }}</div>
        </div>

        <aside class="h-fit rounded-lg border border-stone-200 bg-white p-6">
            <h2 class="mb-3 font-semibold">{{ __('Contact a farmer') }}</h2>
            <form method="POST" action="{{ route('conversations.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm text-stone-600" for="farmer_id">{{ __('Farmer / producer') }}</label>
                    <select id="farmer_id" name="farmer_id" required class="mt-1 w-full rounded border-stone-300">
                        @foreach ($farmers as $farmer)
                            <option value="{{ $farmer->id }}" @selected(request('farmer') == $farmer->id)>
                                {{ $farmer->farm_name ?? $farmer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-stone-600" for="subject">{{ __('Subject') }}</label>
                    <input id="subject" name="subject" required maxlength="255" class="mt-1 w-full rounded border-stone-300">
                </div>
                <div>
                    <label class="block text-sm text-stone-600" for="body">{{ __('Message') }}</label>
                    <textarea id="body" name="body" rows="4" required class="mt-1 w-full rounded border-stone-300"></textarea>
                </div>
                <button type="submit" class="w-full rounded bg-amber-700 px-4 py-2 font-medium text-white hover:bg-amber-600">
                    {{ __('Send message') }}
                </button>
            </form>
        </aside>
    </div>
</x-shop-layout>
