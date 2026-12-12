<?php

namespace Tests\Feature;

use App\Models\DirectMessage;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_friends_can_view_their_conversation(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        Friendship::factory()->accepted()->create([
            'requester_id' => $user->id,
            'addressee_id' => $friend->id,
        ]);

        DirectMessage::factory()->create([
            'sender_id' => $friend->id,
            'recipient_id' => $user->id,
            'body' => '¿Jugamos esta noche?',
        ]);

        $this->actingAs($user)
            ->get(route('messages.show', $friend))
            ->assertOk()
            ->assertSee('¿Jugamos esta noche?');
    }

    public function test_friends_can_send_messages(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        Friendship::factory()->accepted()->create([
            'requester_id' => $friend->id,
            'addressee_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('messages.store', $friend), ['body' => 'Claro, a las nueve.'])
            ->assertRedirect(route('messages.show', $friend));

        $this->assertDatabaseHas('direct_messages', [
            'sender_id' => $user->id,
            'recipient_id' => $friend->id,
            'body' => 'Claro, a las nueve.',
        ]);
    }

    public function test_messages_can_be_sent_as_json_for_the_chat_feed(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        Friendship::factory()->accepted()->create([
            'requester_id' => $user->id,
            'addressee_id' => $friend->id,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('messages.store', $friend), ['body' => 'Mensaje en vivo.']);

        $response->assertCreated()->assertJsonStructure(['id', 'html']);

        $this->actingAs($user)
            ->getJson(route('messages.feed', $friend))
            ->assertOk()
            ->assertJsonStructure(['html', 'last_id']);
    }

    public function test_users_cannot_message_non_friends(): void
    {
        $user = User::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($user)->get(route('messages.show', $stranger))->assertForbidden();
        $this->actingAs($user)->post(route('messages.store', $stranger), ['body' => 'Hola'])->assertForbidden();
    }
}
