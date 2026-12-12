<?php

namespace Database\Factories;

use App\Models\Community;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Thread>
 */
class ThreadFactory extends Factory
{
    protected $model = Thread::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'community_id' => Community::factory(),
            'user_id' => User::factory(),
            'title' => rtrim(fake()->sentence(8), '.'),
            'body' => fake()->paragraphs(3, true),
            'is_pinned' => false,
            'is_locked' => false,
            'views_count' => fake()->numberBetween(4, 320),
            'last_activity_at' => fake()->dateTimeBetween('-3 days'),
        ];
    }

    public function pinned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_pinned' => true,
        ]);
    }

    public function locked(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_locked' => true,
        ]);
    }
}
