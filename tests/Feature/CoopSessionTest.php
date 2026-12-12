<?php

namespace Tests\Feature;

use App\Models\CoopSession;
use App\Models\CoopSessionMember;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoopSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_coop_sessions(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->post(route('sessions.store'), [
            'game_id' => $game->id,
            'title' => 'Tarde de cooperativo tranquilo',
            'description' => 'Una sesión para jugar sin prisa, conocer gente y completar la campaña juntos.',
            'platform' => array_key_first(config('playverse.platforms')),
            'skill_level' => array_key_first(config('playverse.skill_levels')),
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'max_players' => 4,
            'voice_chat' => '1',
        ]);

        $session = CoopSession::query()->firstOrFail();

        $response->assertRedirect(route('sessions.show', $session));
        $this->assertDatabaseHas('coop_sessions', ['id' => $session->id, 'host_id' => $user->id]);
        $this->assertDatabaseHas('coop_session_members', [
            'coop_session_id' => $session->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_users_can_join_and_leave_open_sessions(): void
    {
        $host = User::factory()->create();
        $player = User::factory()->create();
        $session = CoopSession::factory()->create([
            'host_id' => $host->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'open',
            'max_players' => 4,
        ]);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $host->id,
            'joined_at' => now(),
        ]);

        $this->actingAs($player)
            ->post(route('sessions.join', $session))
            ->assertRedirect();

        $this->assertDatabaseHas('coop_session_members', [
            'coop_session_id' => $session->id,
            'user_id' => $player->id,
        ]);

        $this->actingAs($player)
            ->delete(route('sessions.leave', $session))
            ->assertRedirect();

        $this->assertDatabaseMissing('coop_session_members', [
            'coop_session_id' => $session->id,
            'user_id' => $player->id,
        ]);
    }

    public function test_full_sessions_cannot_be_joined(): void
    {
        $host = User::factory()->create();
        $player = User::factory()->create();
        $session = CoopSession::factory()->create([
            'host_id' => $host->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'open',
            'max_players' => 2,
        ]);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $host->id,
            'joined_at' => now(),
        ]);

        CoopSessionMember::factory()->create([
            'coop_session_id' => $session->id,
            'user_id' => User::factory()->create()->id,
        ]);

        $this->actingAs($player)
            ->post(route('sessions.join', $session))
            ->assertForbidden();
    }

    public function test_hosts_can_cancel_sessions(): void
    {
        $host = User::factory()->create();
        $session = CoopSession::factory()->create([
            'host_id' => $host->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'open',
        ]);

        $this->actingAs($host)
            ->post(route('sessions.cancel', $session))
            ->assertRedirect();

        $this->assertDatabaseHas('coop_sessions', [
            'id' => $session->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_members_can_open_the_voice_room(): void
    {
        $host = User::factory()->create();
        $session = CoopSession::factory()->create([
            'host_id' => $host->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'open',
            'voice_chat' => true,
        ]);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $host->id,
            'joined_at' => now(),
        ]);

        $this->actingAs($host)
            ->get(route('sessions.voice', $session))
            ->assertOk()
            ->assertSee($session->room);
    }
}
