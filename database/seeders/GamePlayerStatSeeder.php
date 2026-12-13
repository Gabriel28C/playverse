<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GamePlayerStat;
use Illuminate\Database\Seeder;

class GamePlayerStatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            'fortnite' => [
                2026 => ['active' => 2_850_000, 'peak' => 6_100_000],
                2025 => ['active' => 2_600_000, 'peak' => 5_600_000],
            ],
            'league-of-legends' => [
                2026 => ['active' => 2_400_000, 'peak' => 3_200_000],
                2025 => ['active' => 2_750_000, 'peak' => 3_400_000],
            ],
            'valorant' => [
                2026 => ['active' => 1_950_000, 'peak' => 2_700_000],
                2025 => ['active' => 2_050_000, 'peak' => 2_900_000],
            ],
            'minecraft' => [
                2026 => ['active' => 1_700_000, 'peak' => 2_100_000],
                2025 => ['active' => 1_850_000, 'peak' => 2_200_000],
            ],
            'counter-strike-2' => [
                2026 => ['active' => 1_450_000, 'peak' => 1_800_000],
                2025 => ['active' => 1_350_000, 'peak' => 1_700_000],
            ],
            'genshin-impact' => [
                2026 => ['active' => 1_200_000, 'peak' => 1_600_000],
                2025 => ['active' => 1_300_000, 'peak' => 1_750_000],
            ],
            'apex-legends' => [
                2026 => ['active' => 950_000, 'peak' => 1_300_000],
                2025 => ['active' => 1_050_000, 'peak' => 1_500_000],
            ],
            'rocket-league' => [
                2026 => ['active' => 720_000, 'peak' => 900_000],
                2025 => ['active' => 780_000, 'peak' => 950_000],
            ],
            'elden-ring' => [
                2026 => ['active' => 410_000, 'peak' => 950_000],
                2025 => ['active' => 520_000, 'peak' => 1_100_000],
            ],
            'baldurs-gate-3' => [
                2026 => ['active' => 280_000, 'peak' => 720_000],
                2025 => ['active' => 390_000, 'peak' => 850_000],
            ],
        ];

        foreach ($stats as $slug => $years) {
            $game = Game::query()->where('slug', $slug)->firstOrFail();

            foreach ($years as $year => $data) {
                GamePlayerStat::updateOrCreate(
                    ['game_id' => $game->id, 'year' => $year],
                    [
                        'active_players' => $data['active'],
                        'peak_players' => $data['peak'],
                        'source' => 'Estimación PlayVerse',
                    ],
                );
            }
        }
    }
}
