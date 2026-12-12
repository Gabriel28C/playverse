<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CoopSession;
use App\Models\Thread;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $communityIds = $user->memberships()
            ->where('status', 'active')
            ->pluck('community_id');

        $myCommunities = Community::query()
            ->whereIn('id', $communityIds)
            ->with('game')
            ->withCount(['activeMembers as members_count'])
            ->orderByDesc('members_count')
            ->take(4)
            ->get();

        $threadFeed = Thread::query()
            ->where(function ($query) use ($communityIds) {
                $query->whereHas('community', fn ($communityQuery) => $communityQuery->where('visibility', 'public'));

                if ($communityIds->isNotEmpty()) {
                    $query->orWhereIn('community_id', $communityIds);
                }
            })
            ->with(['user', 'community.game'])
            ->withCount('replies')
            ->orderByDesc('last_activity_at')
            ->take(6)
            ->get();

        $recommendedCommunities = Community::query()
            ->where('visibility', 'public')
            ->whereNotIn('id', $communityIds)
            ->with('game')
            ->withCount(['activeMembers as members_count'])
            ->orderByDesc('members_count')
            ->take(3)
            ->get();

        $upcomingSessions = CoopSession::query()
            ->upcoming()
            ->with(['game', 'host', 'community'])
            ->withCount('members')
            ->take(4)
            ->get();

        $friends = $user->friends();
        $onlineFriends = $friends
            ->filter(fn ($friend) => $friend->isOnline())
            ->take(6);

        $recentNotifications = $user->appNotifications()
            ->with('actor')
            ->take(4)
            ->get();

        $incomingRequests = $user->receivedFriendRequests()
            ->where('status', 'pending')
            ->with('requester')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'user',
            'myCommunities',
            'threadFeed',
            'recommendedCommunities',
            'upcomingSessions',
            'friends',
            'onlineFriends',
            'recentNotifications',
            'incomingRequests',
        ));
    }
}
