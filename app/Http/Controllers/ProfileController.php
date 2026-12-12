<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('id', '!=', $request->user()->id)
            ->withCount(['threads', 'activeCommunities']);

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->trim().'%';
            $query->where(function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', $search)
                    ->orWhere('username', 'like', $search);
            });
        }

        if ($request->string('estado')->toString() === 'online') {
            $query->where('last_seen_at', '>=', now()->subMinutes(config('playverse.presence_minutes')));
        }

        $players = $query->orderByDesc('last_seen_at')
            ->orderBy('name')
            ->paginate(16)
            ->withQueryString();

        return view('players.index', compact('players'));
    }

    public function show(Request $request, User $user)
    {
        $viewer = $request->user();
        $friendStatus = $viewer->friendStatusWith($user);
        $friendship = $viewer->friendshipWith($user);

        $user->loadCount(['threads', 'replies']);
        $communities = $user->activeCommunities()
            ->with('game')
            ->withCount(['activeMembers as members_count'])
            ->orderByDesc('members_count')
            ->take(6)
            ->get();

        $recentThreads = $user->threads()
            ->with('community.game')
            ->withCount('replies')
            ->latest('last_activity_at')
            ->take(5)
            ->get();

        $friends = $user->friends();
        $isSelf = $viewer->is($user);

        return view('profiles.show', compact(
            'user',
            'friendStatus',
            'friendship',
            'communities',
            'recentThreads',
            'friends',
            'isSelf',
        ));
    }

    public function edit(Request $request)
    {
        return view('profiles.edit', [
            'user' => $request->user(),
            'avatarColors' => config('playverse.avatar_colors'),
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('profiles.show', $request->user())
            ->with('success', 'Tu perfil se actualizó correctamente.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $request->user()->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return back()->with('success', 'Tu contraseña se cambió correctamente.');
    }
}
