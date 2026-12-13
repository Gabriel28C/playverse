<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $requirements = [
            'valorant' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-4150 / AMD FX-6300',
                    'memory' => '4 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GT 730 / Intel HD 4000',
                    'storage' => '30 GB disponibles',
                    'notes' => 'Requiere conexión a internet y cuenta de Riot Games.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-9400F / AMD Ryzen 5 2600',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1050 Ti / AMD Radeon RX 570',
                    'storage' => '30 GB en SSD',
                    'notes' => 'Para 144 Hz se recomienda una GPU más potente.',
                ],
            ],
            'minecraft' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-3210 / AMD A8-7600',
                    'memory' => '4 GB de RAM',
                    'graphics' => 'Intel HD 4000 / AMD Radeon R5',
                    'storage' => '1 GB disponibles',
                    'notes' => 'La versión Java requiere Java 21 instalado.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-4690 / AMD Ryzen 5 1600',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 700 / AMD Radeon RX 200',
                    'storage' => '4 GB en SSD',
                    'notes' => 'Para servidores grandes se recomiendan 16 GB de RAM.',
                ],
            ],
            'league-of-legends' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-530 / AMD A6-3650',
                    'memory' => '4 GB de RAM',
                    'graphics' => 'Intel HD 4000 / AMD Radeon HD 6570',
                    'storage' => '16 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-3300 / AMD Ryzen 3 1200',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 560 / AMD Radeon RX 560',
                    'storage' => '16 GB en SSD',
                    'notes' => 'SSD recomendado para cargas más rápidas.',
                ],
            ],
            'counter-strike-2' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i5-750 / AMD Ryzen 5 1600',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1060 / AMD Radeon RX 580',
                    'storage' => '85 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-12400 / AMD Ryzen 5 5600',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce RTX 2060 / AMD Radeon RX 6600',
                    'storage' => '85 GB en SSD',
                    'notes' => 'Para competitivo se recomienda una pantalla de 144 Hz o más.',
                ],
            ],
            'fortnite' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-3225 / AMD Ryzen 3 1200',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 960 / AMD Radeon RX 470',
                    'storage' => '30 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-10400 / AMD Ryzen 5 3600',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce RTX 2060 / AMD Radeon RX 5700',
                    'storage' => '30 GB en SSD',
                    'notes' => 'Con gráficos altos se recomienda una GPU reciente.',
                ],
            ],
            'elden-ring' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i5-8400 / AMD Ryzen 3 3300X',
                    'memory' => '12 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1060 3 GB / AMD Radeon RX 580 4 GB',
                    'storage' => '60 GB disponibles',
                    'notes' => 'Para cooperativo en línea se requiere conexión.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i7-8700K / AMD Ryzen 5 3600X',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1070 / AMD Radeon RX 5700 XT',
                    'storage' => '60 GB en SSD',
                    'notes' => 'SSD muy recomendado por los tiempos de carga.',
                ],
            ],
            'apex-legends' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-6300 / AMD FX-4350',
                    'memory' => '6 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 960 / AMD Radeon RX 470',
                    'storage' => '75 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-11600K / AMD Ryzen 5 5600',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce RTX 2060 / AMD Radeon RX 6600',
                    'storage' => '75 GB en SSD',
                    'notes' => 'Para 144 Hz se recomienda una GPU superior.',
                ],
            ],
            'rocket-league' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i3-2100 / AMD A8-7600',
                    'memory' => '4 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 660 / AMD Radeon RX 460',
                    'storage' => '20 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i5-10400 / AMD Ryzen 5 3600',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1060 / AMD Radeon RX 580',
                    'storage' => '20 GB en SSD',
                    'notes' => 'SSD recomendado para cargas rápidas.',
                ],
            ],
            'genshin-impact' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i5-4590 / AMD Ryzen 5 1500X',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GT 1030 / AMD Radeon RX 550',
                    'storage' => '80 GB disponibles',
                    'notes' => 'Requiere conexión a internet.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i7-7700 / AMD Ryzen 5 3600',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 1060 6 GB / AMD Radeon RX 580 8 GB',
                    'storage' => '80 GB en SSD',
                    'notes' => 'SSD recomendado para mapas abiertos.',
                ],
            ],
            'baldurs-gate-3' => [
                'minimum' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i5-4690 / AMD Ryzen 3 1200',
                    'memory' => '8 GB de RAM',
                    'graphics' => 'NVIDIA GeForce GTX 970 / AMD Radeon RX 480',
                    'storage' => '150 GB disponibles',
                    'notes' => 'Para cooperativo en línea se requiere conexión.',
                ],
                'recommended' => [
                    'os' => 'Windows 11 64-bit',
                    'processor' => 'Intel Core i7-8700K / AMD Ryzen 5 3600',
                    'memory' => '16 GB de RAM',
                    'graphics' => 'NVIDIA GeForce RTX 2060 / AMD Radeon RX 5700 XT',
                    'storage' => '150 GB en SSD',
                    'notes' => 'SSD imprescindible para tiempos de carga cómodos.',
                ],
            ],
        ];

        foreach ($requirements as $slug => $gameRequirements) {
            Game::query()
                ->where('slug', $slug)
                ->firstOrFail()
                ->update(['system_requirements' => $gameRequirements]);
        }
    }
}
