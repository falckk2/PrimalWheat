<x-shop-layout>
    <x-slot:title>{{ __('My orders') }}</x-slot:title>

    <h1 class="mb-6 text-3xl font-bold">{{ __('My webshop orders') }}</h1>

    <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-stone-50 text-stone-600">
                <tr>
                    <th class="px-4 py-3">{{ __('Order') }}</th>
                    <th class="px-4 py-3">{{ __('Date') }}</th>
                    <th class="px-4 py-3">{{ __('Items') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Total') }}</th>
                    <th class="px-4 py-3">{{ __('Status') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">#{{ $order->id }}</td>
                        <td class="px-4 py-3">{{ $order->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">{{ $order->items->pluck('product_name')->take(2)->implode(', ') }}{{ $order->items->count() > 2 ? '…' : '' }}</td>
                        <td class="px-4 py-3 text-right">{{ \App\Support\Money::format($order->total_ore) }}</td>
                        <td class="px-4 py-3">{{ __(ucfirst($order->status->value)) }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('checkout.confirmation', $order) }}" class="text-amber-800 underline">{{ __('View') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-stone-500">{{ __('No webshop orders yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-shop-layout>
