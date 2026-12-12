<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CoopSession;
use App\Models\Game;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = trim((string) $request->input('q'));
        $games = collect();
        $communities = collect();
        $threads = collect();
        $users = collect();
        $sessions = collect();

        if (mb_strlen($query) >= 2) {
            $search = '%'.$query.'%';
            $user = $request->user();

            $gameQuery = Game::query()
                ->where('is_active', true)
                ->where(fn ($builder) => $builder->where('name', 'like', $search)->orWhere('genre', 'like', $search))
                ->withCount('communities')
                ->orderBy('name')
                ->take(6)
                ->get();

            $communityQuery = Community::query()
                ->where(fn ($builder) => $builder
                    ->where('name', 'like', $search)
                    ->orWhere('tagline', 'like', $search))
                ->with('game')
                ->withCount(['activeMembers as members_count'])
                ->orderByDesc('members_count')
                ->take(6)
                ->get();

            $threadQuery = Thread::query()
                ->where(fn ($builder) => $builder
                    ->where('title', 'like', $search)
                    ->orWhere('body', 'like', $search))
                ->where(function ($builder) use ($user) {
                    $builder->whereHas('community', fn ($community) => $community->where('visibility', 'public'));

                    if ($user) {
                        $builder->orWhereHas('community.memberships', fn ($membership) => $membership
                            ->where('user_id', $user->id)
                            ->where('status', 'active'));
                    }
                })
                ->with(['user', 'community.game'])
                ->withCount('replies')
                ->latest('last_activity_at')
                ->take(6)
                ->get();

            $userQuery = User::query()
                ->where(fn ($builder) => $builder
                    ->where('name', 'like', $search)
                    ->orWhere('username', 'like', $search))
                ->withCount('threads')
                ->orderByDesc('last_seen_at')
                ->take(6)
                ->get();

            $sessionQuery = CoopSession::query()
                ->where(fn ($builder) => $builder
                    ->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search))
                ->upcoming()
                ->with(['game', 'host'])
                ->withCount('members')
                ->take(4)
                ->get();

            $games = $gameQuery;
            $communities = $communityQuery;
            $threads = $threadQuery;
            $users = $userQuery;
            $sessions = $sessionQuery;
        }

        return view('search.index', compact('query', 'games', 'communities', 'threads', 'users', 'sessions'));
    }
}
