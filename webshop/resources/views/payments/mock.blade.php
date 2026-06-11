<x-shop-layout>
    <x-slot:title>{{ __('Payment') }}</x-slot:title>

    <div class="mx-auto max-w-md">
        <div class="rounded-lg border border-stone-200 bg-white p-8 text-center">
            <p class="text-xs uppercase tracking-widest text-stone-400">{{ __('Mock payment (test mode)') }}</p>
            <h1 class="mt-2 text-2xl font-bold">{{ __('Pay') }} {{ \App\Support\Money::format($payment->amount_ore) }}</h1>
            <p class="mt-1 text-sm text-stone-500">{{ __('Reference') }}: {{ $payment->reference }}</p>

            <div class="mt-8 flex justify-center gap-4">
                <form method="POST" action="{{ route('payments.mock.pay', $payment) }}">
                    @csrf
                    <button type="submit" class="rounded bg-green-600 px-8 py-3 font-medium text-white hover:bg-green-500">
                        ✓ {{ __('Pay now') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('payments.mock.fail', $payment) }}">
                    @csrf
                    <button type="submit" class="rounded bg-red-600 px-8 py-3 font-medium text-white hover:bg-red-500">
                        ✗ {{ __('Simulate failure') }}
                    </button>
                </form>
            </div>

            <p class="mt-6 text-xs text-stone-400">
                {{ __('This page simulates a payment provider. In production it is replaced by Stripe/Klarna/Swish via configuration.') }}
            </p>
        </div>
    </div>
</x-shop-layout>
