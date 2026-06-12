<?php

namespace Tests\Feature\Shop;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderShipped;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'email' => 'kund@example.com',
            'name' => 'Kund Kundsson',
            'phone' => '070-1234567',
            'delivery_method' => 'pickup_point',
            'carrier' => 'postnord',
            'pickup_point' => 'ICA Nära',
            'status' => OrderStatus::Paid,
            'total_ore' => 15900,
            'shipping_ore' => 5900,
            'vat_ore' => 2251,
        ], $attributes));
    }

    public function test_users_see_only_their_own_webshop_orders(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $mine = $this->makeOrder(['user_id' => $user->id]);
        $this->makeOrder(['user_id' => $other->id, 'name' => 'Annan Person']);

        $this->actingAs($user)->get(route('orders.index'))
            ->assertOk()
            ->assertSee("#{$mine->id}")
            ->assertDontSee('Annan Person');
    }

    public function test_guests_cannot_view_order_history(): void
    {
        $this->get(route('orders.index'))->assertRedirect(route('login'));
    }

    public function test_marking_an_order_shipped_emails_the_customer(): void
    {
        Notification::fake();
        $order = $this->makeOrder();

        $order->update(['status' => OrderStatus::Shipped]);

        Notification::assertSentTo(
            new AnonymousNotifiable,
            OrderShipped::class,
            fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'kund@example.com',
        );
    }

    public function test_other_status_changes_send_no_shipped_mail(): void
    {
        Notification::fake();
        $order = $this->makeOrder(['status' => OrderStatus::Pending]);

        $order->update(['status' => OrderStatus::Paid]);
        $order->update(['name' => 'Nytt Namn']);

        Notification::assertNothingSent();
    }
}
