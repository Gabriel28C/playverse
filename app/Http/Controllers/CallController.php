<?php

namespace App\Http\Controllers;

use App\Models\Call;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $calls = Call::query()
            ->where(fn ($query) => $query->where('caller_id', $user->id)->orWhere('recipient_id', $user->id))
            ->with(['caller', 'recipient'])
            ->latest()
            ->paginate(10);

        $activeCall = Call::query()
            ->whereIn('status', ['ringing', 'active'])
            ->where(function ($query) use ($user) {
                $query->where('caller_id', $user->id)->orWhere('recipient_id', $user->id);
            })
            ->latest()
            ->first();

        $friends = $user->friends();

        return view('calls.index', compact('calls', 'activeCall', 'friends'));
    }

    public function store(Request $request, User $friend)
    {
        abort_if($request->user()->is($friend), 422);
        abort_unless($request->user()->isFriendsWith($friend), 403, 'Solo puedes llamar a tus amigos.');

        $user = $request->user();

        $existing = Call::query()
            ->whereIn('status', ['ringing', 'active'])
            ->where(function ($query) use ($user, $friend) {
                $query->where(function ($pair) use ($user, $friend) {
                    $pair->where('caller_id', $user->id)->where('recipient_id', $friend->id);
                })->orWhere(function ($pair) use ($user, $friend) {
                    $pair->where('caller_id', $friend->id)->where('recipient_id', $user->id);
                });
            })
            ->latest()
            ->first();

        if ($existing) {
            return redirect()->route('calls.show', $existing);
        }

        $call = Call::create([
            'caller_id' => $user->id,
            'recipient_id' => $friend->id,
            'room' => Call::generateRoom(),
            'status' => 'ringing',
        ]);

        NotificationService::send(
            $friend,
            $user,
            'call',
            'Llamada entrante',
            $user->name.' te está llamando.',
            route('calls.show', $call),
        );

        return redirect()
            ->route('calls.show', $call)
            ->with('success', 'Llamada iniciada. Comparte la sala o espera a que tu amigo se conecte.');
    }

    public function show(Request $request, Call $call)
    {
        abort_unless($call->isParticipant($request->user()), 403);

        if (in_array($call->status, ['ended', 'declined'], true)) {
            return redirect()
                ->route('calls.index')
                ->with('info', 'Esa llamada ya finalizó.');
        }

        $call->load(['caller', 'recipient']);

        if ($call->status === 'ringing' && $call->recipient_id === $request->user()->id) {
            $call->update([
                'status' => 'active',
                'started_at' => now(),
            ]);
        }

        $friend = $call->otherParticipant($request->user());

        return view('calls.show', compact('call', 'friend'));
    }

    public function status(Request $request, Call $call)
    {
        abort_unless($call->isParticipant($request->user()), 403);

        return response()->json([
            'status' => $call->status,
        ]);
    }

    public function decline(Request $request, Call $call)
    {
        abort_unless($call->recipient_id === $request->user()->id, 403);
        abort_unless($call->status === 'ringing', 422);

        $call->update(['status' => 'declined', 'ended_at' => now()]);

        NotificationService::send(
            $call->caller,
            $request->user(),
            'call',
            'Llamada rechazada',
            $request->user()->name.' no pudo contestar la llamada.',
            route('calls.index'),
        );

        return redirect()
            ->route('calls.index')
            ->with('info', 'Llamada rechazada.');
    }

    public function end(Request $request, Call $call)
    {
        abort_unless($call->isParticipant($request->user()), 403);

        if (! in_array($call->status, ['ended', 'declined'], true)) {
            $call->update(['status' => 'ended', 'ended_at' => now()]);
        }

        return redirect()
            ->route('calls.index')
            ->with('success', 'Llamada finalizada.');
    }

    public function incoming(Request $request)
    {
        $call = Call::query()
            ->where('recipient_id', $request->user()->id)
            ->where('status', 'ringing')
            ->where('created_at', '>=', now()->subMinutes(2))
            ->with('caller')
            ->latest()
            ->first();

        if (! $call) {
            return response()->json(['call' => null]);
        }

        return response()->json([
            'call' => [
                'id' => $call->id,
                'caller' => $call->caller->name,
                'username' => $call->caller->username,
                'initials' => $call->caller->initials,
                'avatar_color' => $call->caller->avatar_color,
                'call_url' => route('calls.show', $call),
                'decline_url' => route('calls.decline', $call),
            ],
        ]);
    }
}
