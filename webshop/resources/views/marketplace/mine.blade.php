<x-shop-layout>
    <x-slot:title>{{ __('My sales') }}</x-slot:title>

    <div class="mb-8 flex items-end justify-between">
        <h1 class="text-3xl font-bold">{{ __('My listings & sales') }}</h1>
        <a href="{{ route('marketplace.create') }}" class="rounded bg-amber-700 px-6 py-2 font-medium text-white hover:bg-amber-600">
            + {{ __('Create listing') }}
        </a>
    </div>

    <section class="mb-10">
        <h2 class="mb-3 text-lg font-semibold">{{ __('My listings') }}</h2>
        <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-stone-50 text-stone-600">
                    <tr>
                        <th class="px-4 py-3">{{ __('Listing') }}</th>
                        <th class="px-4 py-3">{{ __('Format') }}</th>
                        <th class="px-4 py-3">{{ __('Status') }}</th>
                        <th class="px-4 py-3">{{ __('Available') }}</th>
                        <th class="px-4 py-3">{{ __('Current price') }}</th>
                        <th class="px-4 py-3">{{ __('Bids') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listings as $listing)
                        <tr class="border-b last:border-0">
                            <td class="px-4 py-3">
                                <a href="{{ route('marketplace.show', $listing) }}" class="font-medium hover:underline">{{ $listing->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $listing->format->label() }}</td>
                            <td class="px-4 py-3">{{ __(ucfirst($listing->status->value)) }}</td>
                            <td class="px-4 py-3">{{ $listing->quantity_available }} {{ $listing->unit }}</td>
                            <td class="px-4 py-3">{{ \App\Support\Money::format($listing->currentPriceOre()) }}</td>
                            <td class="px-4 py-3">{{ $listing->bids->count() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-stone-500">{{ __('No listings yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="mb-3 text-lg font-semibold">{{ __('Sales') }}</h2>
        <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-stone-50 text-stone-600">
                    <tr>
                        <th class="px-4 py-3">{{ __('Listing') }}</th>
                        <th class="px-4 py-3">{{ __('Buyer') }}</th>
                        <th class="px-4 py-3">{{ __('Quantity') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Sale amount') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Service fee (:rate%)', ['rate' => config('marketplace.commission_rate') * 100]) }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Your payout') }}</th>
                        <th class="px-4 py-3">{{ __('Payment') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr class="border-b last:border-0">
                            <td class="px-4 py-3">{{ $sale->listing->title }}</td>
                            <td class="px-4 py-3">{{ $sale->buyer->name }}</td>
                            <td class="px-4 py-3">{{ $sale->quantity }} {{ $sale->listing->unit }}</td>
                            <td class="px-4 py-3 text-right">{{ \App\Support\Money::format($sale->item_total_ore) }}</td>
                            <td class="px-4 py-3 text-right text-red-600">−{{ \App\Support\Money::format($sale->commission_ore) }}</td>
                            <td class="px-4 py-3 text-right font-medium">{{ \App\Support\Money::format($sale->sellerPayoutOre()) }}</td>
                            <td class="px-4 py-3">{{ __(ucfirst($sale->payment_status->value)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-stone-500">{{ __('No sales yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-shop-layout>
