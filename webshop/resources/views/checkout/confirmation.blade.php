<x-shop-layout>
    <x-slot:title>{{ __('Order confirmation') }}</x-slot:title>

    <div class="mx-auto max-w-2xl">
        <div class="rounded-lg border border-stone-200 bg-white p-8">
            @if ($order->status === \App\Enums\OrderStatus::Paid)
                <h1 class="text-3xl font-bold text-green-700">✓ {{ __('Thank you for your order!') }}</h1>
                <p class="mt-2 text-stone-600">{{ __('A confirmation has been sent to :email.', ['email' => $order->email]) }}</p>
            @else
                <h1 class="text-3xl font-bold text-amber-700">{{ __('Order received') }}</h1>
                <p class="mt-2 text-stone-600">{{ __('Payment status') }}: {{ $order->payment?->status->value ?? __('pending') }}</p>
            @endif

            <h2 class="mt-8 mb-3 font-semibold">{{ __('Order') }} #{{ $order->id }}</h2>
            <ul class="space-y-2 border-t pt-4 text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>{{ \App\Support\Money::format($item->line_total_ore) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 space-y-1 border-t pt-4 text-sm">
                <p class="flex justify-between">
                    <span>{{ __('Shipping') }}</span>
                    <span>{{ $order->shipping_ore === 0 ? __('Free') : \App\Support\Money::format($order->shipping_ore) }}</span>
                </p>
            </div>
            <p class="mt-3 flex justify-between border-t pt-3 font-bold">
                <span>{{ __('Total') }}</span>
                <span>{{ \App\Support\Money::format($order->total_ore) }}</span>
            </p>
            <p class="flex justify-between text-xs text-stone-500">
                <span>{{ __('Of which VAT') }}</span>
                <span>{{ \App\Support\Money::format($order->vat_ore) }}</span>
            </p>

            <div class="mt-6 rounded bg-stone-50 p-4 text-sm text-stone-700">
                <h3 class="font-semibold">{{ __('Delivery') }}</h3>
                @if ($order->delivery_method === \App\Enums\DeliveryMethod::PickupPoint)
                    <p>{{ __('Pickup point') }}: {{ ucfirst($order->carrier) }} — {{ $order->pickup_point }}</p>
                @else
                    <p>{{ __('Home delivery') }}: {{ $order->street }}, {{ $order->postal_code }} {{ $order->city }}</p>
                @endif
            </div>
        </div>

        <a href="{{ route('shop.index') }}" class="mt-6 inline-block text-amber-800 underline">{{ __('Continue shopping') }}</a>
    </div>
</x-shop-layout>
