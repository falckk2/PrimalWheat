<x-shop-layout>
    <x-slot:title>{{ __('My account') }}</x-slot:title>

    <h1 class="mb-2 text-3xl font-bold">{{ __('Welcome, :name!', ['name' => auth()->user()->name]) }}</h1>

    @if (auth()->user()->isFarmer() && ! auth()->user()->isApprovedFarmer())
        <div class="mb-6 rounded border border-amber-300 bg-amber-50 px-4 py-3 text-amber-800">
            {{ __('Your farmer account is awaiting approval. You can browse and buy meanwhile.') }}
        </div>
    @endif

    @unless (auth()->user()->hasCompleteProfile())
        <div class="mb-6 rounded border border-amber-300 bg-amber-50 px-4 py-3 text-amber-800">
            {{ __('Complete your contact details and address to buy or bid.') }}
            <a href="{{ route('contact-details.edit') }}" class="font-medium underline">{{ __('Complete profile') }}</a>
        </div>
    @endunless

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('marketplace.orders.index') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
            <h2 class="font-semibold">🧾 {{ __('My purchases') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('Marketplace orders and auction wins.') }}</p>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
            <h2 class="font-semibold">📦 {{ __('My orders') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('Webshop orders and delivery status.') }}</p>
        </a>
        <a href="{{ route('conversations.index') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
            <h2 class="font-semibold">💬 {{ __('Messages') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('Conversations with farmers and consumers.') }}</p>
        </a>
        @if (auth()->user()->isApprovedFarmer())
            <a href="{{ route('marketplace.mine') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
                <h2 class="font-semibold">🌾 {{ __('My sales') }}</h2>
                <p class="mt-1 text-sm text-stone-500">{{ __('Your listings, bids and payouts.') }}</p>
            </a>
        @endif
        <a href="{{ route('contact-details.edit') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
            <h2 class="font-semibold">📍 {{ __('Contact details') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('Address and phone for marketplace trading.') }}</p>
        </a>
        <a href="{{ route('profile.edit') }}" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm hover:shadow-md">
            <h2 class="font-semibold">⚙️ {{ __('Account settings') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('Name, email and password.') }}</p>
        </a>
    </div>
</x-shop-layout>
