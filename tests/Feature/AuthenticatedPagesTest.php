<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\CommunityMembership;
use App\Models\CoopSession;
use App\Models\CoopSessionMember;
use App\Models\Friendship;
use App\Models\Game;
use App\Models\Thread;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_pages_render_for_authenticated_users(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();
        $game = Game::factory()->create(['is_active' => true, 'is_featured' => true]);

        $community = Community::factory()->create([
            'game_id' => $game->id,
            'owner_id' => $user->id,
            'visibility' => 'public',
        ]);

        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $thread = Thread::factory()->create([
            'community_id' => $community->id,
            'user_id' => $user->id,
            'last_activity_at' => now(),
        ]);

        $session = CoopSession::factory()->create([
            'community_id' => $community->id,
            'host_id' => $user->id,
            'game_id' => $game->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'open',
            'voice_chat' => true,
        ]);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $user->id,
            'joined_at' => now(),
        ]);

        Friendship::factory()->accepted()->create([
            'requester_id' => $user->id,
            'addressee_id' => $friend->id,
        ]);

        UserNotification::factory()->create(['user_id' => $user->id]);

        $urls = [
            route('dashboard'),
            route('search', ['q' => 'Valorant']),
            route('games.index'),
            route('games.ranking'),
            route('games.show', $game),
            route('players.index'),
            route('profiles.show', $friend),
            route('profiles.edit'),
            route('friends.index'),
            route('messages.index'),
            route('messages.show', $friend),
            route('calls.index'),
            route('communities.index'),
            route('communities.create'),
            route('communities.show', $community),
            route('communities.edit', $community),
            route('threads.show', $thread),
            route('threads.create', $community),
            route('threads.edit', $thread),
            route('sessions.index'),
            route('sessions.create'),
            route('sessions.show', $session),
            route('sessions.voice', $session),
            route('notifications.index'),
        ];

        foreach ($urls as $url) {
            $response = $this->actingAs($user)->get($url);
            $this->assertSame(200, $response->status(), "La página {$url} devolvió {$response->status()}.");
        }
    }

    public function test_profile_pages_render_for_own_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profiles.show', $user))->assertOk();
    }

    public function test_search_requires_authentication(): void
    {
        $this->get(route('search'))->assertRedirect(route('login'));
    }
}
