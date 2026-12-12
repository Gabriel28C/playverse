<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $friends = $user->friends();
        $onlineFriends = $friends->filter(fn (User $friend) => $friend->isOnline());

        $incomingRequests = $user->receivedFriendRequests()
            ->where('status', 'pending')
            ->with('requester')
            ->latest()
            ->get();

        $outgoingRequests = $user->sentFriendRequests()
            ->where('status', 'pending')
            ->with('addressee')
            ->latest()
            ->get();

        return view('friends.index', compact('friends', 'onlineFriends', 'incomingRequests', 'outgoingRequests'));
    }

    public function store(Request $request, User $user)
    {
        $sender = $request->user();

        abort_if($sender->is($user), 422, 'No puedes enviarte una solicitud a ti mismo.');

        $existing = $sender->friendshipWith($user);

        if ($existing) {
            if ($existing->status === 'accepted') {
                return back()->with('info', 'Ya son amigos.');
            }

            if ($existing->addressee_id === $sender->id) {
                $existing->update(['status' => 'accepted', 'accepted_at' => now()]);

                NotificationService::send(
                    $user,
                    $sender,
                    'friend_accepted',
                    'Solicitud aceptada',
                    $sender->name.' aceptó tu solicitud de amistad.',
                    route('profiles.show', $sender),
                );

                return back()->with('success', '¡Solicitud aceptada! Ya son amigos.');
            }

            return back()->with('info', 'Ya enviaste una solicitud a esta persona.');
        }

        Friendship::create([
            'requester_id' => $sender->id,
            'addressee_id' => $user->id,
            'status' => 'pending',
        ]);

        NotificationService::send(
            $user,
            $sender,
            'friend_request',
            'Nueva solicitud de amistad',
            $sender->name.' quiere ser tu amigo.',
            route('friends.index'),
        );

        return back()->with('success', 'Solicitud de amistad enviada.');
    }

    public function accept(Request $request, Friendship $friendship)
    {
        abort_unless($friendship->addressee_id === $request->user()->id, 403);
        abort_unless($friendship->status === 'pending', 422);

        $friendship->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        NotificationService::send(
            $friendship->requester,
            $request->user(),
            'friend_accepted',
            'Solicitud aceptada',
            $request->user()->name.' aceptó tu solicitud de amistad.',
            route('profiles.show', $request->user()),
        );

        return back()->with('success', 'Solicitud aceptada. ¡A jugar!');
    }

    public function destroy(Request $request, Friendship $friendship)
    {
        $user = $request->user();

        abort_unless(in_array($user->id, [$friendship->requester_id, $friendship->addressee_id], true), 403);

        $friendship->delete();

        return back()->with('success', 'Amistad o solicitud eliminada.');
    }
}
