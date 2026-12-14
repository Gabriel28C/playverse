<?php

namespace App\Http\Controllers;

use App\Models\CoopSession;
use App\Models\Game;
use App\Models\GamePlayerStat;
use App\Models\User;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) now()->year;
        $viewer = $request->user();

        $query = Game::query()
            ->where('is_active', true)
            ->with(['playerStats' => fn ($query) => $query->where('year', $year)])
            ->withCount('communities');

        if ($request->filled('genero')) {
            $query->where('genre', $request->string('genero')->toString());
        }

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->trim().'%';
            $query->where(function ($gameQuery) use ($search) {
                $gameQuery->where('name', 'like', $search)
                    ->orWhere('genre', 'like', $search);
            });
        }

        $games = $query->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $genres = Game::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        // Trending games (top by active players this year)
        $trendingGames = GamePlayerStat::query()
            ->where('year', $year)
            ->whereHas('game', fn ($q) => $q->where('is_active', true))
            ->with('game')
            ->orderByDesc('active_players')
            ->take(5)
            ->get()
            ->pluck('game')
            ->filter();

        // Games that friends have (if authenticated)
        $friendsGames = collect();
        if ($viewer) {
            $friendIds = $viewer->friends()->pluck('id')->toArray();
            if ($friendIds) {
                $friendsGames = Game::query()
                    ->where('is_active', true)
                    ->whereHas('users', fn ($q) => $q
                        ->whereIn('users.id', $friendIds)
                        ->where('user_games.public', true)
                        ->where('user_games.status', '!=', 'dropped')
                    )
                    ->with(['users' => fn ($q) => $q
                        ->whereIn('users.id', $friendIds)
                        ->where('user_games.public', true)
                        ->withPivot('status'),
                    ])
                    ->withCount(['users as friends_count' => fn ($q) => $q
                        ->whereIn('users.id', $friendIds)
                        ->where('user_games.public', true)
                        ->where('user_games.status', '!=', 'dropped'),
                    ])
                    ->orderByDesc('friends_count')
                    ->take(8)
                    ->get()
                    ->each(function ($game) use ($friendIds) {
                        // Ensure friends_count attribute exists even if withCount fails
                        if (! isset($game->friends_count)) {
                            $game->friends_count = $game->users
                                ->whereIn('id', $friendIds)
                                ->where('pivot.public', true)
                                ->where('pivot.status', '!=', 'dropped')
                                ->count();
                        }
                        // Ensure users relationship is loaded for the view
                        if (! $game->relationLoaded('users')) {
                            $game->load(['users' => fn ($q) => $q
                                ->whereIn('users.id', $friendIds)
                                ->where('user_games.public', true)
                                ->withPivot('status'),
                            ]);
                        }
                    });
            }
        }

        return view('games.index', compact('games', 'genres', 'year', 'trendingGames', 'friendsGames'));
    }

    public function ranking(Request $request)
    {
        $years = GamePlayerStat::query()
            ->whereHas('game', fn ($query) => $query->where('is_active', true))
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $year = $request->integer('anio');

        if ($year < 2000 || ! $years->contains(fn ($availableYear) => (int) $availableYear === $year)) {
            $year = (int) ($years->first() ?? now()->year);
        }

        $ranking = GamePlayerStat::query()
            ->where('year', $year)
            ->whereHas('game', fn ($query) => $query->where('is_active', true))
            ->with('game')
            ->orderByDesc('active_players')
            ->orderBy('game_id')
            ->get();

        $totalPlayers = $ranking->sum('active_players');

        return view('games.ranking', compact('ranking', 'year', 'years', 'totalPlayers'));
    }

    public function show(Game $game)
    {
        abort_unless($game->is_active, 404);

        $viewer = request()->user();
        $game->loadCount('communities');

        $year = (int) now()->year;

        $stat = $game->playerStats()
            ->where('year', $year)
            ->first()
            ?? $game->playerStats()->orderByDesc('year')->first();

        $rankingYear = $stat?->year ?? $year;

        $rank = $stat
            ? GamePlayerStat::query()
                ->where('year', $stat->year)
                ->where('active_players', '>', $stat->active_players)
                ->whereHas('game', fn ($query) => $query->where('is_active', true))
                ->count() + 1
            : null;

        $offers = $game->offers()
            ->orderByDesc('is_recommended')
            ->orderBy('sort_order')
            ->get();

        // Best offer: recommended first, then lowest price for paid, then free
        $bestOffer = $offers->firstWhere('is_recommended', true)
            ?? $offers->where('price', '>', 0)->sortBy('price')->first()
            ?? $offers->where('price', 0)->first()
            ?? $offers->first();

        $communities = $game->communities()
            ->where('visibility', 'public')
            ->with('owner')
            ->withCount(['activeMembers as members_count', 'threads'])
            ->orderByDesc('members_count')
            ->paginate(6);

        $upcomingSessions = CoopSession::query()
            ->where('game_id', $game->id)
            ->upcoming()
            ->with(['host', 'community'])
            ->withCount('members')
            ->take(4)
            ->get();

        // Friends who have this game
        $friendsWithGame = collect();
        if ($viewer) {
            $friendIds = $viewer->friends()->pluck('id')->toArray();
            if ($friendIds) {
                $friendsWithGame = User::query()
                    ->whereIn('id', $friendIds)
                    ->whereHas('games', fn ($q) => $q
                        ->where('game_id', $game->id)
                        ->where('user_games.public', true)
                        ->where('user_games.status', '!=', 'dropped')
                    )
                    ->with(['games' => fn ($q) => $q
                        ->where('game_id', $game->id)
                        ->where('user_games.public', true)
                        ->withPivot('status', 'hours_played'),
                    ])
                    ->get();
            }
        }

        return view('games.show', compact(
            'game',
            'communities',
            'upcomingSessions',
            'offers',
            'stat',
            'rank',
            'rankingYear',
            'bestOffer',
            'friendsWithGame',
        ));
    }
}
