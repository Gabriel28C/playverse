<?php

namespace Database\Factories;

use App\Models\CoopSession;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoopSession>
 */
class CoopSessionFactory extends Factory
{
    protected $model = CoopSession::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'community_id' => null,
            'host_id' => User::factory(),
            'game_id' => Game::factory(),
            'title' => rtrim(fake()->sentence(6), '.'),
            'description' => fake()->paragraph(),
            'platform' => fake()->randomElement(array_keys(config('playverse.platforms'))),
            'skill_level' => fake()->randomElement(array_keys(config('playverse.skill_levels'))),
            'scheduled_at' => fake()->dateTimeBetween('+1 hour', '+10 days'),
            'max_players' => fake()->numberBetween(2, 8),
            'voice_chat' => fake()->boolean(70),
            'room' => CoopSession::generateRoom(),
            'status' => 'open',
            'cancelled_at' => null,
        ];
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'scheduled_at' => fake()->dateTimeBetween('-10 days', '-1 hour'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }
}
