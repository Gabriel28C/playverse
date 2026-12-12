<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCoopSessionRequest;
use App\Models\CoopSession;
use App\Models\CoopSessionMember;
use App\Models\Game;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CoopSessionController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->string('vista')->toString();
        $query = CoopSession::query()
            ->with(['game', 'host', 'community'])
            ->withCount('members');

        if ($view === 'pasadas') {
            $query->where(function ($pastQuery) {
                $pastQuery->where('scheduled_at', '<', now())
                    ->orWhere('status', 'cancelled');
            })->latest('scheduled_at');
        } else {
            $query->where('status', 'open')
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at');
        }

        if ($request->filled('juego')) {
            $gameSlug = $request->string('juego')->toString();
            $query->whereHas('game', fn ($gameQuery) => $gameQuery->where('slug', $gameSlug));
        }

        if ($request->string('filtro')->toString() === 'mis-partidas') {
            $query->where(function ($mine) use ($request) {
                $mine->where('host_id', $request->user()->id)
                    ->orWhereHas('members', fn ($members) => $members->where('users.id', $request->user()->id));
            });
        }

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->trim().'%';
            $query->where(function ($sessionQuery) use ($search) {
                $sessionQuery->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search);
            });
        }

        $sessions = $query->paginate(9)->withQueryString();
        $games = Game::query()->where('is_active', true)->orderBy('name')->get();

        return view('sessions.index', compact('sessions', 'games', 'view'));
    }

    public function create(Request $request)
    {
        $games = Game::query()->where('is_active', true)->orderBy('name')->get();
        $communities = $request->user()->activeCommunities()->orderBy('name')->get();

        return view('sessions.create', compact('games', 'communities'));
    }

    public function store(StoreCoopSessionRequest $request)
    {
        $data = $request->validated();

        $session = CoopSession::create([
            ...$data,
            'community_id' => $data['community_id'] ?? null,
            'host_id' => $request->user()->id,
            'voice_chat' => $request->boolean('voice_chat'),
            'room' => CoopSession::generateRoom(),
            'status' => 'open',
        ]);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $request->user()->id,
            'joined_at' => now(),
        ]);

        return redirect()
            ->route('sessions.show', $session)
            ->with('success', 'Partida creada. Invita a tu escuadrón y preparen la estrategia.');
    }

    public function show(Request $request, CoopSession $session)
    {
        $session->load(['game', 'host', 'community', 'members']);

        $user = $request->user();
        $isMember = $session->isMember($user);
        $isHost = $session->host_id === $user->id;
        $canJoin = $user->can('join', $session);
        $canLeave = $user->can('leave', $session);
        $canCancel = $user->can('cancel', $session);
        $canVoice = $session->voice_chat && $session->status === 'open' && $isMember;

        return view('sessions.show', compact(
            'session',
            'isMember',
            'isHost',
            'canJoin',
            'canLeave',
            'canCancel',
            'canVoice',
        ));
    }

    public function join(Request $request, CoopSession $session)
    {
        Gate::authorize('join', $session);

        CoopSessionMember::create([
            'coop_session_id' => $session->id,
            'user_id' => $request->user()->id,
            'joined_at' => now(),
        ]);

        NotificationService::send(
            $session->host,
            $request->user(),
            'session_join',
            'Nuevo jugador en tu partida',
            $request->user()->name.' se unió a "'.$session->title.'".',
            route('sessions.show', $session),
        );

        return back()->with('success', 'Te uniste a la partida. ¡Nos vemos en el juego!');
    }

    public function leave(Request $request, CoopSession $session)
    {
        Gate::authorize('leave', $session);

        CoopSessionMember::query()
            ->where('coop_session_id', $session->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return back()->with('success', 'Saliste de la partida.');
    }

    public function cancel(Request $request, CoopSession $session)
    {
        Gate::authorize('cancel', $session);

        $session->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        foreach ($session->members()->where('users.id', '!=', $request->user()->id)->get() as $member) {
            NotificationService::send(
                $member,
                $request->user(),
                'session_join',
                'Partida cancelada',
                'La partida "'.$session->title.'" fue cancelada por su anfitrión.',
                route('sessions.show', $session),
            );
        }

        return back()->with('success', 'La partida fue cancelada.');
    }

    public function voice(Request $request, CoopSession $session)
    {
        Gate::authorize('viewVoice', $session);

        $session->load(['game', 'host']);

        return view('sessions.voice', compact('session'));
    }
}
