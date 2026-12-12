<?php

namespace Database\Factories;

use App\Models\CoopSession;
use App\Models\CoopSessionMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoopSessionMember>
 */
class CoopSessionMemberFactory extends Factory
{
    protected $model = CoopSessionMember::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'coop_session_id' => CoopSession::factory(),
            'user_id' => User::factory(),
            'joined_at' => now(),
        ];
    }
}
