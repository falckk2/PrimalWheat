<x-shop-layout>
    <x-slot:title>{{ __('My purchases') }}</x-slot:title>

    <h1 class="mb-6 text-3xl font-bold">{{ __('My marketplace purchases') }}</h1>

    <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-stone-50 text-stone-600">
                <tr>
                    <th class="px-4 py-3">{{ __('Listing') }}</th>
                    <th class="px-4 py-3">{{ __('Seller') }}</th>
                    <th class="px-4 py-3">{{ __('Type') }}</th>
                    <th class="px-4 py-3">{{ __('Quantity') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Total') }}</th>
                    <th class="px-4 py-3">{{ __('Payment') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3">
                            <a href="{{ route('marketplace.show', $order->listing) }}" class="font-medium hover:underline">
                                {{ $order->listing->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ $order->listing->seller->farm_name ?? $order->listing->seller->name }}</td>
                        <td class="px-4 py-3">
                            @switch($order->kind)
                                @case('auction_win') {{ __('Auction win') }} @break
                                @case('buy_now') {{ __('Buy now') }} @break
                                @default {{ __('Purchase') }}
                            @endswitch
                        </td>
                        <td class="px-4 py-3">{{ $order->quantity }} {{ $order->listing->unit }}</td>
                        <td class="px-4 py-3 text-right font-medium">{{ \App\Support\Money::format($order->item_total_ore) }}</td>
                        <td class="px-4 py-3">{{ __(ucfirst($order->payment_status->value)) }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($order->payment_status === \App\Enums\PaymentStatus::Pending)
                                <form method="POST" action="{{ route('marketplace.orders.pay', $order) }}">
                                    @csrf
                                    <button type="submit" class="rounded bg-amber-700 px-4 py-1.5 text-white hover:bg-amber-600">
                                        {{ __('Pay now') }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-stone-500">{{ __('No marketplace purchases yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-shop-layout>
