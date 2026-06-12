<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? null ? $title.' — ' : '' }}PrimalWheat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased flex flex-col">
    <header class="bg-amber-900 text-amber-50">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex items-center justify-between py-3 gap-4 flex-wrap">
                <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight">
                    🌾 PrimalWheat
                </a>

                <nav class="flex items-center gap-5 text-sm font-medium flex-wrap">
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-200">{{ __('Shop') }}</a>
                    <a href="{{ route('marketplace.index') }}" class="hover:text-amber-200">{{ __('Marketplace') }}</a>
                    <a href="{{ route('farmers.index') }}" class="hover:text-amber-200">{{ __('Farmers') }}</a>
                    <a href="{{ route('requests.index') }}" class="hover:text-amber-200">{{ __('Requests') }}</a>
                    <a href="{{ route('faq.index') }}" class="hover:text-amber-200">{{ __('FAQ') }}</a>

                    <a href="{{ route('cart.index') }}" class="hover:text-amber-200">
                        🛒 {{ __('Cart') }}
                        @php($cartCount = app(\App\Services\Shop\CartService::class)->count())
                        @if ($cartCount > 0)
                            <span class="ml-1 rounded-full bg-amber-200 px-2 py-0.5 text-xs text-amber-900">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <a href="{{ route('conversations.index') }}" class="hover:text-amber-200">{{ __('Messages') }}</a>
                        @if (auth()->user()->isApprovedFarmer())
                            <a href="{{ route('marketplace.mine') }}" class="hover:text-amber-200">{{ __('My sales') }}</a>
                        @endif
                        <a href="{{ route('marketplace.orders.index') }}" class="hover:text-amber-200">{{ __('My purchases') }}</a>
                        <a href="{{ route('profile.edit') }}" class="hover:text-amber-200">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-amber-200">{{ __('Log out') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-amber-200">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="rounded bg-amber-200 px-3 py-1 text-amber-900 hover:bg-amber-100">{{ __('Register') }}</a>
                    @endauth

                    <span class="flex items-center gap-1 border-l border-amber-700 pl-4">
                        <form method="POST" action="{{ route('locale.update', 'sv') }}">
                            @csrf
                            <button type="submit" class="{{ app()->getLocale() === 'sv' ? 'font-bold underline' : 'hover:text-amber-200' }}">SV</button>
                        </form>
                        /
                        <form method="POST" action="{{ route('locale.update', 'en') }}">
                            @csrf
                            <button type="submit" class="{{ app()->getLocale() === 'en' ? 'font-bold underline' : 'hover:text-amber-200' }}">EN</button>
                        </form>
                    </span>
                </nav>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800">
                {{ session('status') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="mb-6 rounded border border-amber-300 bg-amber-50 px-4 py-3 text-amber-800">
                {{ session('warning') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="bg-stone-900 py-8 text-sm text-stone-300">
        <div class="mx-auto max-w-6xl px-4 flex flex-wrap justify-between gap-4">
            <p>© {{ date('Y') }} PrimalWheat — {{ __('Heritage grains from Swedish farmers') }}</p>
            <p>
                <a href="{{ route('faq.index') }}" class="hover:text-white">{{ __('FAQ') }}</a> ·
                <a href="{{ route('requests.index') }}" class="hover:text-white">{{ __('Requests') }}</a> ·
                <a href="{{ route('legal.terms') }}" class="hover:text-white">{{ __('Terms & conditions') }}</a> ·
                <a href="{{ route('legal.privacy') }}" class="hover:text-white">{{ __('Privacy policy') }}</a>
            </p>
        </div>
    </footer>

    <div x-data="{ seen: localStorage.getItem('cookie-notice') === '1' }" x-show="!seen" x-cloak
         class="fixed inset-x-0 bottom-0 z-40 border-t border-stone-300 bg-white/95 p-4 text-sm text-stone-700 shadow-lg">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3">
            <p>
                {{ __('We only use strictly necessary cookies (session, cart, language). No tracking.') }}
                <a href="{{ route('legal.privacy') }}" class="text-amber-800 underline">{{ __('Read more') }}</a>
            </p>
            <button @click="localStorage.setItem('cookie-notice', '1'); seen = true"
                    class="rounded bg-amber-700 px-4 py-1.5 text-white hover:bg-amber-600">
                {{ __('OK') }}
            </button>
        </div>
    </div>

    <x-chat-widget />
</body>
</html>
