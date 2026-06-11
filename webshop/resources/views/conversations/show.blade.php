<x-shop-layout>
    <x-slot:title>{{ $conversation->subject }}</x-slot:title>

    <div class="mx-auto max-w-3xl">
        <a href="{{ route('conversations.index') }}" class="text-sm text-amber-800 underline">&larr; {{ __('All messages') }}</a>
        <h1 class="mt-2 text-2xl font-bold">{{ $conversation->subject }}</h1>
        <p class="mb-6 text-sm text-stone-500">
            {{ __('Conversation with') }} {{ $conversation->otherParty(auth()->user())->farm_name ?? $conversation->otherParty(auth()->user())->name }}
        </p>

        <div class="space-y-3">
            @foreach ($conversation->messages as $message)
                <div class="max-w-[80%] rounded-lg p-4 {{ $message->sender_id === auth()->id() ? 'ml-auto bg-amber-100' : 'bg-white border border-stone-200' }}">
                    <p class="text-xs text-stone-500">
                        {{ $message->sender->name }} · {{ $message->created_at->format('Y-m-d H:i') }}
                    </p>
                    <p class="mt-1 whitespace-pre-wrap text-stone-800">{{ $message->body }}</p>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('messages.store', $conversation) }}" class="mt-6 flex gap-3">
            @csrf
            <textarea name="body" rows="2" required placeholder="{{ __('Write a reply…') }}"
                      class="flex-1 rounded border-stone-300 focus:border-amber-500 focus:ring-amber-500"></textarea>
            <button type="submit" class="self-end rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
                {{ __('Send') }}
            </button>
        </form>
    </div>
</x-shop-layout>
