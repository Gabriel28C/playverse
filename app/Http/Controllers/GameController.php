<?php

namespace App\Http\Controllers;

use App\Models\CoopSession;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::query()
            ->where('is_active', true)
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

        return view('games.index', compact('games', 'genres'));
    }

    public function show(Request $request, Game $game)
    {
        abort_unless($game->is_active, 404);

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

        return view('games.show', compact('game', 'communities', 'upcomingSessions'));
    }
}
