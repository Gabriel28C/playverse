<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_users_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admins_can_render_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $game = Game::factory()->create();
        $thread = Thread::factory()->create();
        Report::factory()->create([
            'reportable_type' => Thread::class,
            'reportable_id' => $thread->id,
        ]);

        $urls = [
            route('admin.dashboard'),
            route('admin.games.index'),
            route('admin.games.create'),
            route('admin.games.edit', $game),
            route('admin.reports.index'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admins_can_create_and_update_games(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.games.store'), [
            'name' => 'Hades II',
            'slug' => 'hades-ii',
            'genre' => 'Roguelike',
            'icon' => '🔥',
            'color_from' => '#f97316',
            'color_to' => '#7c2d12',
            'description' => 'Un roguelike de acción con mitología griega y mucho estilo.',
            'players_label' => '1 jugador',
            'is_featured' => '1',
            'is_active' => '1',
            'sort_order' => 11,
        ])->assertRedirect(route('admin.games.index'));

        $this->assertDatabaseHas('games', ['slug' => 'hades-ii', 'is_featured' => true]);

        $game = Game::query()->where('slug', 'hades-ii')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.games.update', $game), [
            'name' => 'Hades II',
            'slug' => 'hades-ii',
            'genre' => 'Roguelike',
            'icon' => '🔥',
            'color_from' => '#f97316',
            'color_to' => '#7c2d12',
            'description' => 'Una descripción actualizada del roguelike.',
            'players_label' => '1 jugador',
            'is_active' => '1',
            'sort_order' => 11,
        ])->assertRedirect(route('admin.games.index'));

        $this->assertDatabaseHas('games', ['slug' => 'hades-ii', 'description' => 'Una descripción actualizada del roguelike.']);
    }
}
