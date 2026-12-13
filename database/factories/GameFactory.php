<?php

namespace Database\Factories;

use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    protected $model = Game::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'genre' => fake()->randomElement(['Shooter', 'MOBA', 'Sandbox', 'Battle Royale', 'RPG', 'Deportes']),
            'icon' => fake()->randomElement(['🎮', '⚔️', '🏆', '🚀', '🛡️', '🕹️']),
            'color_from' => fake()->randomElement(['#8b5cf6', '#22d3ee', '#f59e0b', '#fb7185']),
            'color_to' => fake()->randomElement(['#b8ff3d', '#8b5cf6', '#22d3ee', '#f472b6']),
            'description' => fake()->paragraphs(2, true),
            'developer' => fake()->company(),
            'publisher' => fake()->company(),
            'release_date' => fake()->dateTimeBetween('-10 years', 'now'),
            'platforms' => array_values(fake()->randomElements(
                ['PC', 'PlayStation 5', 'Xbox Series X|S', 'Nintendo Switch'],
                fake()->numberBetween(1, 3),
            )),
            'official_url' => fake()->url(),
            'system_requirements' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3 / AMD Ryzen 3',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 960 / AMD Radeon RX 470',
                    'storage' => '30 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5 / AMD Ryzen 5',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce RTX 2060 / AMD Radeon RX 5700',
                    'storage' => '30 GB en SSD',
                    'notes' => 'SSD recomendado para cargas rápidas.',
                ],
            ],
            'players_label' => fake()->randomElement(['5v5', 'Cooperativo', 'Multijugador', '1-4 jugadores']),
            'is_featured' => fake()->boolean(40),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
            'is_featured' => false,
        ]);
    }
}
