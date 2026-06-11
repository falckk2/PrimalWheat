<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Faq;
use App\Models\Product;
use App\Models\User;
use App\Services\Agent\AgentClientInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_shows_published_entries_in_current_locale(): void
    {
        Faq::create([
            'question_sv' => 'Svensk fråga?', 'answer_sv' => 'Svenskt svar.',
            'question_en' => 'English question?', 'answer_en' => 'English answer.',
            'sort' => 0, 'published' => true,
        ]);
        Faq::create([
            'question_sv' => 'Dold?', 'answer_sv' => 'Dold.',
            'question_en' => 'Hidden?', 'answer_en' => 'Hidden.',
            'sort' => 1, 'published' => false,
        ]);

        $this->withSession(['locale' => 'sv'])->get(route('faq.index'))
            ->assertOk()
            ->assertSee('Svensk fråga?')
            ->assertDontSee('English question?')
            ->assertDontSee('Dold?');

        $this->withSession(['locale' => 'en'])->get(route('faq.index'))
            ->assertSee('English question?');
    }

    public function test_locale_switcher_persists_in_session(): void
    {
        $this->post(route('locale.update', 'en'))->assertSessionHas('locale', 'en');
        $this->post(route('locale.update', 'de'))->assertNotFound();
    }

    public function test_agent_products_api_exposes_active_catalog(): void
    {
        $product = Product::factory()->create(['price_ore' => 6900]);
        Product::factory()->create(['active' => false]);

        $this->getJson('/api/agent/products')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.price', 69)
            ->assertJsonPath('data.0.url', route('shop.show', $product));
    }

    public function test_assistant_chat_proxies_to_the_agent_client(): void
    {
        $this->mock(AgentClientInterface::class)
            ->shouldReceive('chat')
            ->once()
            ->andReturn(['reply' => 'Ölandsvete passar utmärkt!', 'intent' => 'grain_advice']);

        $this->postJson(route('assistant.chat'), ['message' => 'Vilket vete till surdeg?'])
            ->assertOk()
            ->assertJsonPath('reply', 'Ölandsvete passar utmärkt!')
            ->assertJsonPath('intent', 'grain_advice');
    }

    public function test_assistant_chat_validates_input(): void
    {
        $this->postJson(route('assistant.chat'), ['message' => ''])->assertUnprocessable();
        $this->postJson(route('assistant.chat'), ['message' => str_repeat('a', 2001)])->assertUnprocessable();
    }

    public function test_admin_panel_is_restricted_to_admins(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $consumer = User::factory()->create(['role' => Role::Consumer]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($consumer)->get('/admin')->assertForbidden();
    }

    public function test_guest_cannot_view_someone_elses_order_confirmation(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), [
            'name' => 'A', 'email' => 'a@example.com', 'phone' => '1',
            'delivery_method' => 'pickup_point', 'carrier' => 'postnord', 'pickup_point' => 'ICA',
        ]);

        $order = \App\Models\Order::sole();

        // The purchasing session can see it…
        $this->get(route('checkout.confirmation', $order))->assertOk();

        // …a fresh session cannot.
        $this->flushSession();
        $this->get(route('checkout.confirmation', $order))->assertForbidden();
    }
}
