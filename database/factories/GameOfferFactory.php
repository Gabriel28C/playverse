<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GameOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameOffer>
 */
class GameOfferFactory extends Factory
{
    protected $model = GameOffer::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'store' => fake()->randomElement(['steam', 'epic', 'playstation', 'xbox', 'nintendo']),
            'platform' => fake()->randomElement(['PC', 'PlayStation 5', 'Xbox Series X|S', 'Nintendo Switch']),
            'price' => fake()->randomElement([0, 499, 999, 1199]),
            'currency' => 'MXN',
            'url' => fake()->url(),
            'note' => null,
            'is_recommended' => false,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => 0,
        ]);
    }

    public function recommended(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_recommended' => true,
        ]);
    }
}
