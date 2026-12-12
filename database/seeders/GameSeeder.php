<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'genre' => 'Shooter táctico',
                'icon' => '🎯',
                'color_from' => '#ff4655',
                'color_to' => '#ff8a5c',
                'description' => 'Shooter táctico 5v5 donde la comunicación y la precisión definen cada ronda. Encuentra dúos, equipos para ranked y gente que juega en serio sin perder la calma.',
                'players_label' => '5v5 · Competitivo',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Minecraft',
                'slug' => 'minecraft',
                'genre' => 'Sandbox',
                'icon' => '⛏️',
                'color_from' => '#4ade80',
                'color_to' => '#166534',
                'description' => 'Construye, explora y sobrevive en mundos infinitos. Comunidades para servidores cooperativos, proyectos de construcción y aventuras con amigos.',
                'players_label' => 'Cooperativo · Creativo',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'League of Legends',
                'slug' => 'league-of-legends',
                'genre' => 'MOBA',
                'icon' => '⚔️',
                'color_from' => '#818cf8',
                'color_to' => '#0f172a',
                'description' => 'El MOBA por equipos más jugado del mundo. Cola flexible, ARAM, clash y conversaciones sobre builds, campeones y cómo mantener la cabeza fría en soloq.',
                'players_label' => '5v5 · MOBA',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Counter-Strike 2',
                'slug' => 'counter-strike-2',
                'genre' => 'FPS',
                'icon' => '💥',
                'color_from' => '#f59e0b',
                'color_to' => '#78350f',
                'description' => 'FPS competitivo con economía, utilidad y trabajo en equipo. Encuentra lobbies para premier, wingman o tardes tranquilas de aim.',
                'players_label' => '5v5 · Premier',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Fortnite',
                'slug' => 'fortnite',
                'genre' => 'Battle Royale',
                'icon' => '🌪️',
                'color_from' => '#8b5cf6',
                'color_to' => '#22d3ee',
                'description' => 'Battle royale con construcción, creativo y eventos constantes. Squads para jugar casual, completar pases y probar mapas de la comunidad.',
                'players_label' => 'Squads · Battle Royale',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Elden Ring',
                'slug' => 'elden-ring',
                'genre' => 'Action RPG',
                'icon' => '🗡️',
                'color_from' => '#d4a373',
                'color_to' => '#3f2a1d',
                'description' => 'La Tierra Intermedia está llena de secretos, jefes y builds imposibles. Comparte rutas, invoca aliados y organiza partidas cooperativas sin perder la magia de la exploración.',
                'players_label' => 'Cooperativo · Soulslike',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Apex Legends',
                'slug' => 'apex-legends',
                'genre' => 'Battle Royale',
                'icon' => '🚀',
                'color_from' => '#ef4444',
                'color_to' => '#7c2d12',
                'description' => 'Battle royale de leyendas con movimiento, habilidades y mucha comunicación. Busca escuadrones para ranked, pubs o simplemente pasar el rato.',
                'players_label' => 'Tríos · Battle Royale',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Rocket League',
                'slug' => 'rocket-league',
                'genre' => 'Deportes',
                'icon' => '⚽',
                'color_from' => '#38bdf8',
                'color_to' => '#1e3a8a',
                'description' => 'Fútbol con coches, física imposible y partidos de dos minutos que se sienten eternos. Encuentra compañeros para duos, trios y torneos de la comunidad.',
                'players_label' => '2v2 · 3v3',
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'genre' => 'Aventura',
                'icon' => '🌏',
                'color_from' => '#34d399',
                'color_to' => '#0e7490',
                'description' => 'Explora Teyvat, comparte composiciones y ayuda a otros viajeros con los jefes semanales. Un espacio tranquilo para teorías, arte y cooperativo ligero.',
                'players_label' => 'Cooperativo · Gacha',
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'name' => 'Baldur\'s Gate 3',
                'slug' => 'baldurs-gate-3',
                'genre' => 'RPG cooperativo',
                'icon' => '🐉',
                'color_from' => '#c084fc',
                'color_to' => '#4c1d95',
                'description' => 'Rol, decisiones y dado de veinte caras. Organiza campañas cooperativas, comparte builds y vive historias que no salen en ningún guion.',
                'players_label' => '1-4 jugadores · Rol',
                'is_featured' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']],
                [...$game, 'is_active' => true],
            );
        }
    }
}
