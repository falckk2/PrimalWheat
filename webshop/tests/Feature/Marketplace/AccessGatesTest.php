<?php

namespace Tests\Feature\Marketplace;

use App\Enums\Role;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessGatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_bid(): void
    {
        $listing = Listing::factory()->auction()->create();

        $this->post(route('marketplace.bid', $listing), ['amount' => 600])
            ->assertRedirect(route('login'));
    }

    public function test_user_without_profile_is_redirected_to_contact_details(): void
    {
        $listing = Listing::factory()->auction()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('marketplace.bid', $listing), ['amount' => 600])
            ->assertRedirect(route('contact-details.edit'));
    }

    public function test_user_with_profile_can_bid(): void
    {
        $listing = Listing::factory()->auction()->create(); // start 500 kr
        $user = User::factory()->create();
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        $this->actingAs($user)
            ->post(route('marketplace.bid', $listing), ['amount' => 600])
            ->assertRedirect(route('marketplace.show', $listing));

        $this->assertSame(1, $listing->bids()->count());
    }

    public function test_consumers_cannot_create_listings(): void
    {
        $user = User::factory()->create(['role' => Role::Consumer]);
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        $this->actingAs($user)->get(route('marketplace.create'))->assertForbidden();
    }

    public function test_unapproved_farmers_cannot_create_listings(): void
    {
        $user = User::factory()->create(['role' => Role::Farmer, 'farmer_approved_at' => null]);
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        $this->actingAs($user)->get(route('marketplace.create'))->assertForbidden();
    }

    public function test_approved_farmer_can_create_a_mixed_listing(): void
    {
        $farmer = User::factory()->create(['role' => Role::Farmer, 'farmer_approved_at' => now()]);
        $farmer->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Gårdsvägen 1',
            'postal_code' => '12345',
            'city' => 'Borgholm',
        ]);

        $this->actingAs($farmer)->post(route('marketplace.store'), [
            'format' => 'mixed',
            'title' => 'Emmer 40 kg',
            'description' => 'Fint parti emmer.',
            'grain_type' => 'emmer',
            'quantity_total' => 40,
            'unit' => 'kg',
            'price' => 500,
            'buy_now_price' => 1200,
            'min_increment' => 25,
            'ends_at' => now()->addDays(5)->format('Y-m-d H:i'),
        ])->assertSessionHasNoErrors();

        $listing = Listing::sole();
        $this->assertSame(50000, $listing->price_ore);
        $this->assertSame(120000, $listing->buy_now_price_ore);
        $this->assertSame(2500, $listing->min_increment_ore);
    }
}
