<?php

namespace Tests\Feature\Shop;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShippingVatTest extends TestCase
{
    use RefreshDatabase;

    private function checkout(array $overrides = []): void
    {
        $this->post(route('checkout.store'), array_merge([
            'name' => 'Greta Gäst',
            'email' => 'greta@example.com',
            'phone' => '070-9998877',
            'delivery_method' => 'pickup_point',
            'carrier' => 'instabox',
            'pickup_point' => 'Instabox Hötorget',
        ], $overrides));
    }

    public function test_carrier_shipping_fee_is_added_below_free_threshold(): void
    {
        $product = Product::factory()->create(['price_ore' => 10000, 'stock_quantity' => 10]);
        $this->post(route('cart.store', $product), ['quantity' => 1]); // 100 kr goods

        $this->checkout(); // instabox = 59 kr

        $order = Order::sole();
        $this->assertSame(5900, $order->shipping_ore);
        $this->assertSame(15900, $order->total_ore);
    }

    public function test_home_delivery_uses_home_fee(): void
    {
        $product = Product::factory()->create(['price_ore' => 10000, 'stock_quantity' => 10]);
        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $this->checkout([
            'delivery_method' => 'home',
            'carrier' => null,
            'pickup_point' => null,
            'street' => 'Hemvägen 3',
            'postal_code' => '12345',
            'city' => 'Lund',
        ]);

        $this->assertSame(12900, Order::sole()->shipping_ore); // 129 kr
    }

    public function test_orders_at_or_above_threshold_ship_free(): void
    {
        $product = Product::factory()->create(['price_ore' => 50000, 'stock_quantity' => 10]);
        $this->post(route('cart.store', $product), ['quantity' => 1]); // 500 kr = threshold

        $this->checkout();

        $order = Order::sole();
        $this->assertSame(0, $order->shipping_ore);
        $this->assertSame(50000, $order->total_ore);
    }

    public function test_vat_is_computed_per_item_rate_plus_shipping_vat(): void
    {
        // 100 kr food (12%) + 200 kr tool (25%), below threshold → 59 kr shipping (25%)
        $food = Product::factory()->create(['price_ore' => 10000, 'vat_rate' => 12, 'stock_quantity' => 10]);
        $tool = Product::factory()->create(['price_ore' => 20000, 'vat_rate' => 25, 'stock_quantity' => 10]);
        $this->post(route('cart.store', $food), ['quantity' => 1]);
        $this->post(route('cart.store', $tool), ['quantity' => 1]);

        $this->checkout();

        $order = Order::sole();
        // 10000×12/112 = 1071, 20000×25/125 = 4000, 5900×25/125 = 1180
        $this->assertSame(1071 + 4000 + 1180, $order->vat_ore);
        $this->assertSame(12.0, (float) $order->items->firstWhere('product_id', $food->id)->vat_rate);
        $this->assertSame(25.0, (float) $order->items->firstWhere('product_id', $tool->id)->vat_rate);
    }
}
