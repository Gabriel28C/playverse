<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\CommunityMembership;
use App\Models\Game;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_a_community(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $response = $this->actingAs($user)->post(route('communities.store'), [
            'game_id' => $game->id,
            'name' => 'Squad Nocturno',
            'tagline' => 'Jugamos de noche y sin toxicidad.',
            'description' => 'Una comunidad creada para jugar en equipo, compartir estrategias y pasar un buen rato.',
            'rules' => 'Respeto siempre.',
            'icon' => '🌙',
            'accent_color' => '#b8ff3d',
            'visibility' => 'public',
        ]);

        $community = Community::query()->where('name', 'Squad Nocturno')->firstOrFail();

        $response->assertRedirect(route('communities.show', $community));

        $this->assertDatabaseHas('community_members', [
            'community_id' => $community->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'status' => 'active',
        ]);
    }

    public function test_users_can_join_a_public_community(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->create(['visibility' => 'public']);

        $this->actingAs($user)
            ->post(route('communities.join', $community))
            ->assertRedirect();

        $this->assertDatabaseHas('community_members', [
            'community_id' => $community->id,
            'user_id' => $user->id,
            'status' => 'active',
        ]);
    }

    public function test_joining_a_private_community_creates_a_pending_request(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->private()->create();

        $this->actingAs($user)
            ->post(route('communities.join', $community))
            ->assertRedirect();

        $this->assertDatabaseHas('community_members', [
            'community_id' => $community->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_members_can_create_threads_and_reply(): void
    {
        $author = User::factory()->create();
        $member = User::factory()->create();
        $community = Community::factory()->create(['visibility' => 'public']);

        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id' => $member->id,
            'role' => 'member',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $this->actingAs($member)->post(route('threads.store', $community), [
            'title' => '¿Qué personaje principal usan?',
            'body' => 'Estoy empezando en el juego y me gustaría saber qué personaje recomiendan para aprender.',
        ])->assertRedirect();

        $thread = Thread::query()->where('community_id', $community->id)->firstOrFail();

        $this->assertDatabaseHas('threads', [
            'id' => $thread->id,
            'user_id' => $member->id,
        ]);

        $this->actingAs($author)->post(route('replies.store', $thread), [
            'body' => 'Yo empezaría con un personaje sencillo y mucha paciencia.',
        ])->assertForbidden();

        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id' => $author->id,
            'role' => 'member',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $this->actingAs($author)->post(route('replies.store', $thread), [
            'body' => 'Yo empezaría con un personaje sencillo y mucha paciencia.',
        ])->assertRedirect();

        $this->assertDatabaseHas('replies', [
            'thread_id' => $thread->id,
            'user_id' => $author->id,
        ]);
    }

    public function test_only_members_can_create_threads(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->create();

        $this->actingAs($user)->get(route('threads.create', $community))->assertForbidden();
    }

    public function test_non_members_cannot_view_private_community_threads(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->private()->create();
        $thread = Thread::factory()->create(['community_id' => $community->id]);

        $this->actingAs($user)->get(route('threads.show', $thread))->assertForbidden();
    }
}
