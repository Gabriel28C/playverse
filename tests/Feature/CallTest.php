<?php

namespace Tests\Feature;

use App\Models\Call;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CallTest extends TestCase
{
    use RefreshDatabase;

    public function test_friends_can_start_a_call(): void
    {
        $caller = User::factory()->create();
        $friend = User::factory()->create();

        Friendship::factory()->accepted()->create([
            'requester_id' => $caller->id,
            'addressee_id' => $friend->id,
        ]);

        $response = $this->actingAs($caller)->post(route('calls.store', $friend));

        $call = Call::query()->firstOrFail();

        $response->assertRedirect(route('calls.show', $call));
        $this->assertDatabaseHas('calls', [
            'caller_id' => $caller->id,
            'recipient_id' => $friend->id,
            'status' => 'ringing',
        ]);
    }

    public function test_recipients_can_answer_a_call(): void
    {
        $caller = User::factory()->create();
        $recipient = User::factory()->create();

        Friendship::factory()->accepted()->create([
            'requester_id' => $caller->id,
            'addressee_id' => $recipient->id,
        ]);

        $call = Call::factory()->create([
            'caller_id' => $caller->id,
            'recipient_id' => $recipient->id,
            'status' => 'ringing',
        ]);

        $this->actingAs($recipient)
            ->get(route('calls.show', $call))
            ->assertOk()
            ->assertSee($call->room);

        $this->assertDatabaseHas('calls', [
            'id' => $call->id,
            'status' => 'active',
        ]);
    }

    public function test_users_cannot_call_non_friends(): void
    {
        $caller = User::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($caller)
            ->post(route('calls.store', $stranger))
            ->assertForbidden();

        $this->assertDatabaseCount('calls', 0);
    }

    public function test_recipients_can_decline_calls(): void
    {
        $caller = User::factory()->create();
        $recipient = User::factory()->create();

        $call = Call::factory()->create([
            'caller_id' => $caller->id,
            'recipient_id' => $recipient->id,
            'status' => 'ringing',
        ]);

        $this->actingAs($recipient)
            ->post(route('calls.decline', $call))
            ->assertRedirect(route('calls.index'));

        $this->assertDatabaseHas('calls', [
            'id' => $call->id,
            'status' => 'declined',
        ]);
    }
}
