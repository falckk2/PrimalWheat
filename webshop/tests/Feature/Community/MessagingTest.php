<?php

namespace Tests\Feature\Community;

use App\Enums\Role;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessagingTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->profile()->create([
            'phone' => '070-1112233',
            'street' => 'Testgatan 1',
            'postal_code' => '12345',
            'city' => 'Teststad',
        ]);

        return $user;
    }

    private function farmer(): User
    {
        return $this->userWithProfile(['role' => Role::Farmer, 'farmer_approved_at' => now()]);
    }

    public function test_consumer_can_start_a_conversation_with_a_farmer(): void
    {
        $consumer = $this->userWithProfile();
        $farmer = $this->farmer();

        $this->actingAs($consumer)->post(route('conversations.store'), [
            'farmer_id' => $farmer->id,
            'subject' => 'Fråga om Ölandsvete',
            'body' => 'Hej! Säljer ni hela kärnor?',
        ])->assertSessionHasNoErrors();

        $conversation = Conversation::sole();
        $this->assertSame($consumer->id, $conversation->consumer_id);
        $this->assertSame($farmer->id, $conversation->farmer_id);
        $this->assertSame(1, $conversation->messages()->count());
    }

    public function test_both_parties_can_view_and_reply(): void
    {
        $consumer = $this->userWithProfile();
        $farmer = $this->farmer();
        $conversation = Conversation::create([
            'consumer_id' => $consumer->id,
            'farmer_id' => $farmer->id,
            'subject' => 'Test',
        ]);

        $this->actingAs($consumer)->get(route('conversations.show', $conversation))->assertOk();
        $this->actingAs($farmer)->get(route('conversations.show', $conversation))->assertOk();

        $this->actingAs($farmer)->post(route('messages.store', $conversation), [
            'body' => 'Hej! Ja, vi har 200 kg kvar.',
        ])->assertRedirect(route('conversations.show', $conversation));

        $this->assertSame(1, $conversation->messages()->count());
    }

    public function test_outsiders_cannot_view_or_reply_to_a_conversation(): void
    {
        $conversation = Conversation::create([
            'consumer_id' => $this->userWithProfile()->id,
            'farmer_id' => $this->farmer()->id,
            'subject' => 'Privat',
        ]);
        $outsider = $this->userWithProfile();

        $this->actingAs($outsider)->get(route('conversations.show', $conversation))->assertForbidden();
        $this->actingAs($outsider)->post(route('messages.store', $conversation), ['body' => 'Hej'])->assertForbidden();
    }

    public function test_cannot_start_conversation_with_unapproved_farmer(): void
    {
        $consumer = $this->userWithProfile();
        $unapproved = $this->userWithProfile(['role' => Role::Farmer, 'farmer_approved_at' => null]);

        $this->actingAs($consumer)->post(route('conversations.store'), [
            'farmer_id' => $unapproved->id,
            'subject' => 'Test',
            'body' => 'Hej',
        ])->assertNotFound();
    }

    public function test_inbox_renders_with_conversations_and_previews(): void
    {
        $consumer = $this->userWithProfile();
        $farmer = $this->farmer();
        $conversation = Conversation::create([
            'consumer_id' => $consumer->id,
            'farmer_id' => $farmer->id,
            'subject' => 'Leverans till Kalmar?',
        ]);
        $conversation->messages()->create(['sender_id' => $consumer->id, 'body' => 'Första meddelandet']);
        $conversation->messages()->create(['sender_id' => $farmer->id, 'body' => 'Senaste svaret']);

        $this->actingAs($consumer)->get(route('conversations.index'))
            ->assertOk()
            ->assertSee('Leverans till Kalmar?')
            ->assertSee('Senaste svaret');
    }

    public function test_messaging_requires_complete_profile(): void
    {
        $bare = User::factory()->create();

        $this->actingAs($bare)->get(route('conversations.index'))
            ->assertRedirect(route('contact-details.edit'));
    }
}
