<x-shop-layout>
    <x-slot:title>{{ __('Cart') }}</x-slot:title>

    <h1 class="mb-6 text-3xl font-bold">{{ __('Your cart') }}</h1>

    @if ($items->isEmpty())
        <p class="text-stone-600">{{ __('Your cart is empty.') }}</p>
        <a href="{{ route('shop.index') }}" class="mt-4 inline-block text-amber-800 underline">{{ __('Continue shopping') }}</a>
    @else
        <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-stone-50 text-stone-600">
                    <tr>
                        <th class="px-4 py-3">{{ __('Product') }}</th>
                        <th class="px-4 py-3">{{ __('Price') }}</th>
                        <th class="px-4 py-3">{{ __('Quantity') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Total') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-b last:border-0">
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('shop.show', $item['product']) }}" class="hover:underline">{{ $item['product']->name() }}</a>
                            </td>
                            <td class="px-4 py-3">{{ \App\Support\Money::format($item['product']->price_ore) }}/{{ $item['product']->unit }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input name="quantity" type="number" value="{{ $item['quantity'] }}" min="0" step="0.5"
                                           class="w-24 rounded border-stone-300 text-sm">
                                    <button type="submit" class="text-amber-800 underline">{{ __('Update') }}</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right font-medium">{{ \App\Support\Money::format($item['line_total_ore']) }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">{{ __('Remove') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <p class="text-xl font-bold">{{ __('Total') }}: {{ \App\Support\Money::format($totalOre) }}</p>
            <a href="{{ route('checkout.show') }}" class="rounded bg-amber-700 px-8 py-3 font-medium text-white hover:bg-amber-600">
                {{ __('To checkout') }}
            </a>
        </div>
    @endif
</x-shop-layout>
