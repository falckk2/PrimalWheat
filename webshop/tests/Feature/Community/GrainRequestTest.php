<?php

namespace Tests\Feature\Community;

use App\Models\GrainRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrainRequestTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(): User
    {
        $user = User::factory()->create();
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        return $user;
    }

    public function test_request_board_is_publicly_browsable(): void
    {
        $request = GrainRequest::create([
            'user_id' => $this->userWithProfile()->id,
            'title' => 'Söker 20 kg emmer',
            'body' => 'Till höstbaket.',
            'status' => 'open',
        ]);

        $this->get(route('requests.index'))->assertOk()->assertSee('Söker 20 kg emmer');
        $this->get(route('requests.show', $request))->assertOk();
    }

    public function test_user_with_profile_can_post_and_close_a_request(): void
    {
        $user = $this->userWithProfile();

        $this->actingAs($user)->post(route('requests.store'), [
            'title' => 'Söker enkorn',
            'body' => 'Helst KRAV-odlat, runt 10 kg.',
            'grain_type' => 'einkorn',
            'quantity' => '10 kg',
        ])->assertSessionHasNoErrors();

        $request = GrainRequest::sole();
        $this->assertTrue($request->isOpen());

        $this->actingAs($user)->post(route('requests.close', $request));
        $this->assertFalse($request->fresh()->isOpen());
    }

    public function test_only_the_owner_can_close_a_request(): void
    {
        $request = GrainRequest::create([
            'user_id' => $this->userWithProfile()->id,
            'title' => 'Test',
            'body' => 'Test',
            'status' => 'open',
        ]);

        $this->actingAs($this->userWithProfile())
            ->post(route('requests.close', $request))
            ->assertForbidden();
    }

    public function test_others_can_respond_but_not_the_owner(): void
    {
        $owner = $this->userWithProfile();
        $responder = $this->userWithProfile();
        $request = GrainRequest::create([
            'user_id' => $owner->id,
            'title' => 'Test',
            'body' => 'Test',
            'status' => 'open',
        ]);

        $this->actingAs($responder)->post(route('requests.respond', $request), [
            'body' => 'Vi har emmer på gården!',
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, $request->responses()->count());

        $this->actingAs($owner)->post(route('requests.respond', $request), [
            'body' => 'Svar på min egen?',
        ])->assertForbidden();
    }

    public function test_closed_requests_do_not_accept_responses(): void
    {
        $request = GrainRequest::create([
            'user_id' => $this->userWithProfile()->id,
            'title' => 'Stängd',
            'body' => 'Test',
            'status' => 'closed',
        ]);

        $this->actingAs($this->userWithProfile())
            ->post(route('requests.respond', $request), ['body' => 'Hej'])
            ->assertForbidden();
    }
}
