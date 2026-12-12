<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CoopSession;
use App\Models\Game;
use App\Models\Thread;
use App\Models\User;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featuredGames = Game::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->withCount('communities')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $topCommunities = Community::query()
            ->where('visibility', 'public')
            ->with('game')
            ->withCount(['activeMembers as members_count', 'threads'])
            ->orderByDesc('members_count')
            ->take(3)
            ->get();

        $upcomingSession = CoopSession::query()
            ->upcoming()
            ->with(['game', 'host'])
            ->withCount('members')
            ->first();

        $stats = [
            'players' => User::count(),
            'communities' => Community::count(),
            'threads' => Thread::count(),
            'sessions' => CoopSession::where('scheduled_at', '>=', now())->where('status', 'open')->count(),
        ];

        return view('home', compact('featuredGames', 'topCommunities', 'upcomingSession', 'stats'));
    }
}
