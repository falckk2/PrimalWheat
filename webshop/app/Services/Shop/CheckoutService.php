<?php

namespace App\Services\Shop;

use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private CartService $cart) {}

    /**
     * Turn the cart into an order. Guests are supported: $user may be null,
     * contact and delivery details come from the validated checkout form.
     */
    public function placeOrder(array $details, ?User $user): Order
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => __('Your cart is empty.')]);
        }

        $order = DB::transaction(function () use ($items, $details, $user) {
            $order = Order::create([
                'user_id' => $user?->id,
                'email' => $details['email'],
                'name' => $details['name'],
                'phone' => $details['phone'],
                'delivery_method' => $details['delivery_method'],
                'carrier' => $details['carrier'] ?? null,
                'pickup_point' => $details['pickup_point'] ?? null,
                'street' => $details['street'] ?? null,
                'postal_code' => $details['postal_code'] ?? null,
                'city' => $details['city'] ?? null,
                'status' => OrderStatus::Pending,
                'total_ore' => 0,
            ]);

            $total = 0;
            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->find($item['product']->id);

                if ($product === null || ! $product->inStock($item['quantity'])) {
                    throw ValidationException::withMessages([
                        'cart' => __(':name is no longer available in the requested quantity.', [
                            'name' => $item['product']->name(),
                        ]),
                    ]);
                }

                $product->decrement('stock_quantity', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name(),
                    'quantity' => $item['quantity'],
                    'unit_price_ore' => $product->price_ore,
                    'line_total_ore' => $item['line_total_ore'],
                ]);

                $total += $item['line_total_ore'];
            }

            $order->update(['total_ore' => $total]);

            return $order;
        });

        $this->cart->clear();
        OrderPlaced::dispatch($order);

        return $order;
    }
}
