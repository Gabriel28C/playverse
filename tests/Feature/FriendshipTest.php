<?php

namespace Tests\Feature;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FriendshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_send_friend_requests(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $this->actingAs($sender)
            ->post(route('friends.store', $receiver))
            ->assertRedirect();

        $this->assertDatabaseHas('friendships', [
            'requester_id' => $sender->id,
            'addressee_id' => $receiver->id,
            'status' => 'pending',
        ]);
    }

    public function test_users_can_accept_friend_requests(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $friendship = Friendship::factory()->create([
            'requester_id' => $sender->id,
            'addressee_id' => $receiver->id,
        ]);

        $this->actingAs($receiver)
            ->patch(route('friends.accept', $friendship))
            ->assertRedirect();

        $this->assertDatabaseHas('friendships', [
            'id' => $friendship->id,
            'status' => 'accepted',
        ]);

        $this->assertTrue($receiver->fresh()->isFriendsWith($sender->fresh()));
    }

    public function test_only_the_addressee_can_accept_a_friend_request(): void
    {
        $friendship = Friendship::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)
            ->patch(route('friends.accept', $friendship))
            ->assertForbidden();
    }

    public function test_users_can_remove_friendships(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        $friendship = Friendship::factory()->accepted()->create([
            'requester_id' => $user->id,
            'addressee_id' => $friend->id,
        ]);

        $this->actingAs($friend)
            ->delete(route('friends.destroy', $friendship))
            ->assertRedirect();

        $this->assertDatabaseMissing('friendships', ['id' => $friendship->id]);
    }
}
