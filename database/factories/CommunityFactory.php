<?php

namespace Database\Factories;

use App\Models\Community;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Community>
 */
class CommunityFactory extends Factory
{
    protected $model = Community::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'game_id' => Game::factory(),
            'owner_id' => User::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'tagline' => fake()->sentence(8),
            'description' => fake()->paragraphs(2, true),
            'rules' => fake()->optional()->paragraph(),
            'icon' => fake()->randomElement(['🦉', '🎮', '⚡', '🐉', '🛡️', '🌙']),
            'accent_color' => fake()->randomElement(['#b8ff3d', '#8b5cf6', '#22d3ee', '#fb7185']),
            'visibility' => 'public',
        ];
    }

    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => 'private',
        ]);
    }
}
