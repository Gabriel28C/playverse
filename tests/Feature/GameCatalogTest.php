<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\GameOffer;
use App\Models\GamePlayerStat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_ranking_orders_games_by_active_players(): void
    {
        $user = User::factory()->create();
        $year = (int) now()->year;

        $first = Game::factory()->create(['name' => 'Ranking Alfa']);
        $second = Game::factory()->create(['name' => 'Ranking Beta']);
        $third = Game::factory()->create(['name' => 'Ranking Gamma']);

        GamePlayerStat::factory()->create([
            'game_id' => $second->id,
            'year' => $year,
            'active_players' => 300_000,
        ]);
        GamePlayerStat::factory()->create([
            'game_id' => $third->id,
            'year' => $year,
            'active_players' => 150_000,
        ]);
        GamePlayerStat::factory()->create([
            'game_id' => $first->id,
            'year' => $year,
            'active_players' => 900_000,
        ]);

        $this->actingAs($user)
            ->get(route('games.ranking'))
            ->assertOk()
            ->assertSeeInOrder(['Ranking Alfa', 'Ranking Beta', 'Ranking Gamma']);
    }

    public function test_ranking_can_show_a_previous_year(): void
    {
        $user = User::factory()->create();
        $previousYear = (int) now()->year - 1;

        $game = Game::factory()->create(['name' => 'Clásico del Año Pasado']);
        GamePlayerStat::factory()->create([
            'game_id' => $game->id,
            'year' => $previousYear,
            'active_players' => 120_000,
        ]);

        $this->actingAs($user)
            ->get(route('games.ranking', ['anio' => $previousYear]))
            ->assertOk()
            ->assertSee('Clásico del Año Pasado')
            ->assertSee((string) $previousYear);
    }

    public function test_game_detail_shows_requirements_store_offers_and_ranking(): void
    {
        $user = User::factory()->create();
        $year = (int) now()->year;

        $game = Game::factory()->create([
            'name' => 'Título de Prueba',
            'developer' => 'Estudio Nova',
            'publisher' => 'Editora Pixel',
            'release_date' => '2024-03-15',
            'platforms' => ['PC', 'PlayStation 5'],
            'official_url' => 'https://example.com/juego',
            'system_requirements' => [
                'minimum' => [
                    'os' => 'Windows 10 de prueba',
                    'processor' => 'CPU Mínima',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'GPU Mínima',
                    'storage' => '30 GB disponibles',
                    'notes' => 'Nota de requisitos mínimos.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 de prueba',
                    'processor' => 'CPU Recomendada',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'GPU Recomendada',
                    'storage' => '30 GB en SSD',
                    'notes' => 'Nota de requisitos recomendados.',
                ],
            ],
        ]);

        GamePlayerStat::factory()->create([
            'game_id' => $game->id,
            'year' => $year,
            'active_players' => 123_456,
            'peak_players' => 234_567,
        ]);

        $offerUrl = 'https://store.steampowered.com/app/1/titulo-de-prueba/';

        GameOffer::factory()->create([
            'game_id' => $game->id,
            'store' => 'steam',
            'platform' => 'PC',
            'price' => 1199,
            'url' => $offerUrl,
            'is_recommended' => true,
        ]);

        $this->actingAs($user)
            ->get(route('games.show', $game))
            ->assertOk()
            ->assertSee('Estudio Nova')
            ->assertSee('Editora Pixel')
            ->assertSee('Requisitos del equipo')
            ->assertSee('Windows 10 de prueba')
            ->assertSee('Windows 11 de prueba')
            ->assertSee('8 GB de RAM')
            ->assertSee('16 GB de RAM')
            ->assertSee('Steam')
            ->assertSee('$1,199.00 MXN')
            ->assertSee('Ir a la tienda')
            ->assertSee($offerUrl)
            ->assertSee('#1 del '.$year)
            ->assertSee('123,456');
    }

    public function test_ranking_requires_authentication(): void
    {
        $this->get(route('games.ranking'))->assertRedirect(route('login'));
    }
}
