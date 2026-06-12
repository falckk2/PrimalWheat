<?php

namespace Tests\Feature\Shop;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function fillCart(Product $product, float $quantity = 2): void
    {
        $this->post(route('cart.store', $product), ['quantity' => $quantity])
            ->assertRedirect(route('cart.index'));
    }

    public function test_guest_can_checkout_with_pickup_point(): void
    {
        $product = Product::factory()->create(['price_ore' => 5000, 'stock_quantity' => 10]);
        $this->fillCart($product);

        $response = $this->post(route('checkout.store'), [
            'name' => 'Greta Gäst',
            'email' => 'greta@example.com',
            'phone' => '070-9998877',
            'delivery_method' => 'pickup_point',
            'carrier' => 'instabox',
            'pickup_point' => 'Instabox Hötorget',
        ]);

        $order = Order::sole();
        $this->assertNull($order->user_id);
        $this->assertSame('instabox', $order->carrier);
        $this->assertSame(15900, $order->total_ore); // 100 kr goods + 59 kr Instabox shipping
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(8.0, (float) $product->fresh()->stock_quantity);

        // Redirected to the mock payment page for the created payment.
        $payment = Payment::sole();
        $response->assertRedirect(route('payments.mock.show', $payment));
    }

    public function test_guest_can_checkout_with_home_delivery(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->fillCart($product);

        $this->post(route('checkout.store'), [
            'name' => 'Greta Gäst',
            'email' => 'greta@example.com',
            'phone' => '070-9998877',
            'delivery_method' => 'home',
            'street' => 'Hemvägen 3',
            'postal_code' => '12345',
            'city' => 'Lund',
        ]);

        $this->assertSame('Hemvägen 3', Order::sole()->street);
    }

    public function test_pickup_point_requires_carrier_and_location(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->fillCart($product);

        $this->post(route('checkout.store'), [
            'name' => 'Greta Gäst',
            'email' => 'greta@example.com',
            'phone' => '070-9998877',
            'delivery_method' => 'pickup_point',
        ])->assertSessionHasErrors(['carrier', 'pickup_point']);
    }

    public function test_completing_mock_payment_marks_order_paid(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->fillCart($product);
        $this->post(route('checkout.store'), [
            'name' => 'Greta Gäst',
            'email' => 'greta@example.com',
            'phone' => '070-9998877',
            'delivery_method' => 'pickup_point',
            'carrier' => 'postnord',
            'pickup_point' => 'ICA Nära',
        ]);

        $payment = Payment::sole();
        $this->post(route('payments.mock.pay', $payment));

        $this->assertSame(PaymentStatus::Captured, $payment->fresh()->status);
        $this->assertSame(OrderStatus::Paid, Order::sole()->status);
    }

    public function test_cart_cannot_exceed_stock(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 3]);

        $this->post(route('cart.store', $product), ['quantity' => 5])
            ->assertSessionHasErrors('quantity');
    }
}
