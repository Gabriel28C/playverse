<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameOffer;
use Illuminate\Database\Seeder;

class GameOfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            'valorant' => [
                [
                    'store' => 'riot',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://playvalorant.com/es-mx/download/',
                    'note' => 'Cliente oficial de Riot Games',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
            ],
            'minecraft' => [
                [
                    'store' => 'microsoft',
                    'platform' => 'PC',
                    'price' => 429,
                    'url' => 'https://www.minecraft.net/es-mx/store/minecraft-java-bedrock-edition-pc',
                    'note' => 'Java + Bedrock para PC',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'microsoft',
                    'platform' => 'Xbox Series X|S',
                    'price' => 429,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=minecraft',
                    'note' => 'Disponible también con Game Pass',
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 449,
                    'url' => 'https://store.playstation.com/es-mx/search/minecraft',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'nintendo',
                    'platform' => 'Nintendo Switch',
                    'price' => 449,
                    'url' => 'https://www.nintendo.com/es-mx/search/?q=minecraft',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
            ],
            'league-of-legends' => [
                [
                    'store' => 'riot',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://www.leagueoflegends.com/es-mx/download/',
                    'note' => 'Cliente oficial de Riot Games',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
            ],
            'counter-strike-2' => [
                [
                    'store' => 'steam',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://store.steampowered.com/app/730/CounterStrike_2/',
                    'note' => 'Free to play en Steam',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
            ],
            'fortnite' => [
                [
                    'store' => 'epic',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://store.epicgames.com/es-MX/p/fortnite',
                    'note' => 'Launcher oficial de Epic Games',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 0,
                    'url' => 'https://store.playstation.com/es-mx/search/fortnite',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'xbox',
                    'platform' => 'Xbox Series X|S',
                    'price' => 0,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=fortnite',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'nintendo',
                    'platform' => 'Nintendo Switch',
                    'price' => 0,
                    'url' => 'https://www.nintendo.com/es-mx/search/?q=fortnite',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
            ],
            'elden-ring' => [
                [
                    'store' => 'steam',
                    'platform' => 'PC',
                    'price' => 1199,
                    'url' => 'https://store.steampowered.com/app/1245620/ELDEN_RING/',
                    'note' => 'Precio de referencia',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 1199,
                    'url' => 'https://store.playstation.com/es-mx/search/elden%20ring',
                    'note' => 'Precio de referencia',
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'xbox',
                    'platform' => 'Xbox Series X|S',
                    'price' => 1199,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=elden%20ring',
                    'note' => 'Precio de referencia',
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
            ],
            'apex-legends' => [
                [
                    'store' => 'steam',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://store.steampowered.com/app/1172470/Apex_Legends/',
                    'note' => 'Free to play en Steam',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'ea',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://www.ea.com/es-mx/games/apex-legends/apex-legends/download',
                    'note' => 'Launcher de EA',
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 0,
                    'url' => 'https://store.playstation.com/es-mx/search/apex%20legends',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'xbox',
                    'platform' => 'Xbox Series X|S',
                    'price' => 0,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=apex%20legends',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
                [
                    'store' => 'nintendo',
                    'platform' => 'Nintendo Switch',
                    'price' => 0,
                    'url' => 'https://www.nintendo.com/es-mx/search/?q=apex%20legends',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 5,
                ],
            ],
            'rocket-league' => [
                [
                    'store' => 'epic',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://store.epicgames.com/es-MX/p/rocket-league',
                    'note' => 'Free to play en Epic Games',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 0,
                    'url' => 'https://store.playstation.com/es-mx/search/rocket%20league',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'xbox',
                    'platform' => 'Xbox Series X|S',
                    'price' => 0,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=rocket%20league',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'nintendo',
                    'platform' => 'Nintendo Switch',
                    'price' => 0,
                    'url' => 'https://www.nintendo.com/es-mx/search/?q=rocket%20league',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
            ],
            'genshin-impact' => [
                [
                    'store' => 'hoyoverse',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://genshin.hoyoverse.com/es/download',
                    'note' => 'Launcher oficial de HoYoverse',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'epic',
                    'platform' => 'PC',
                    'price' => 0,
                    'url' => 'https://store.epicgames.com/es-MX/p/genshin-impact',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 0,
                    'url' => 'https://store.playstation.com/es-mx/search/genshin%20impact',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'googleplay',
                    'platform' => 'Android',
                    'price' => 0,
                    'url' => 'https://play.google.com/store/apps/details?id=com.miHoYo.GenshinImpact',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
                [
                    'store' => 'appstore',
                    'platform' => 'iOS',
                    'price' => 0,
                    'url' => 'https://apps.apple.com/mx/app/genshin-impact/id1517783697',
                    'note' => null,
                    'is_recommended' => false,
                    'sort_order' => 5,
                ],
            ],
            'baldurs-gate-3' => [
                [
                    'store' => 'steam',
                    'platform' => 'PC',
                    'price' => 1199,
                    'url' => 'https://store.steampowered.com/app/1086940/Baldurs_Gate_3/',
                    'note' => 'Precio de referencia',
                    'is_recommended' => true,
                    'sort_order' => 1,
                ],
                [
                    'store' => 'gog',
                    'platform' => 'PC',
                    'price' => 1199,
                    'url' => 'https://www.gog.com/en/game/baldurs_gate_iii',
                    'note' => 'Precio de referencia',
                    'is_recommended' => false,
                    'sort_order' => 2,
                ],
                [
                    'store' => 'playstation',
                    'platform' => 'PlayStation 5',
                    'price' => 1199,
                    'url' => 'https://store.playstation.com/es-mx/search/baldurs%20gate%203',
                    'note' => 'Precio de referencia',
                    'is_recommended' => false,
                    'sort_order' => 3,
                ],
                [
                    'store' => 'xbox',
                    'platform' => 'Xbox Series X|S',
                    'price' => 1199,
                    'url' => 'https://www.xbox.com/es-MX/Search?q=baldurs%20gate%203',
                    'note' => 'Precio de referencia',
                    'is_recommended' => false,
                    'sort_order' => 4,
                ],
            ],
        ];

        foreach ($offers as $slug => $gameOffers) {
            $game = Game::query()->where('slug', $slug)->firstOrFail();

            foreach ($gameOffers as $offer) {
                GameOffer::updateOrCreate(
                    [
                        'game_id' => $game->id,
                        'store' => $offer['store'],
                        'platform' => $offer['platform'],
                    ],
                    [...$offer, 'currency' => 'MXN'],
                );
            }
        }
    }
}
