<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GamePlayerStat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GamePlayerStat>
 */
class GamePlayerStatFactory extends Factory
{
    protected $model = GamePlayerStat::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $activePlayers = fake()->numberBetween(50_000, 2_500_000);

        return [
            'game_id' => Game::factory(),
            'year' => (int) now()->year,
            'active_players' => $activePlayers,
            'peak_players' => $activePlayers + fake()->numberBetween(100_000, 2_000_000),
            'source' => 'Estimación PlayVerse',
        ];
    }
}
