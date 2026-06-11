<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_consumers_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'account_type' => 'consumer',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertSame(Role::Consumer, User::sole()->role);
    }

    public function test_new_farmers_register_unapproved_with_farm_name(): void
    {
        $this->post('/register', [
            'name' => 'Farm User',
            'email' => 'farm@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'account_type' => 'farmer',
            'farm_name' => 'Testgården',
        ]);

        $user = User::sole();
        $this->assertSame(Role::Farmer, $user->role);
        $this->assertSame('Testgården', $user->farm_name);
        $this->assertNull($user->farmer_approved_at);
        $this->assertFalse($user->isApprovedFarmer());
    }

    public function test_farmer_registration_requires_farm_name(): void
    {
        $this->post('/register', [
            'name' => 'Farm User',
            'email' => 'farm@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'account_type' => 'farmer',
        ])->assertSessionHasErrors('farm_name');
    }
}
