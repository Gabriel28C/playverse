<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommunityRequest;
use App\Http\Requests\UpdateCommunityRequest;
use App\Models\Community;
use App\Models\CommunityMembership;
use App\Models\CoopSession;
use App\Models\Game;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $query = Community::query()
            ->with(['game', 'owner'])
            ->withCount(['activeMembers as members_count', 'threads']);

        if ($request->filled('juego')) {
            $gameSlug = $request->string('juego')->toString();
            $query->whereHas('game', fn ($gameQuery) => $gameQuery->where('slug', $gameSlug));
        }

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->trim().'%';
            $query->where(function ($communityQuery) use ($search) {
                $communityQuery->where('name', 'like', $search)
                    ->orWhere('tagline', 'like', $search)
                    ->orWhereHas('game', fn ($gameQuery) => $gameQuery->where('name', 'like', $search));
            });
        }

        if ($request->string('orden')->toString() === 'recientes') {
            $query->latest();
        } else {
            $query->orderByDesc('members_count');
        }

        $communities = $query->paginate(12)->withQueryString();
        $games = Game::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('communities.index', compact('communities', 'games'));
    }

    public function create()
    {
        $games = Game::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('communities.create', compact('games'));
    }

    public function store(StoreCommunityRequest $request)
    {
        Gate::authorize('create', Community::class);

        $community = Community::create([
            ...$request->validated(),
            'owner_id' => $request->user()->id,
            'slug' => Community::generateUniqueSlug($request->string('name')->toString()),
        ]);

        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id' => $request->user()->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Comunidad creada. Ya puedes abrir el primer tema del foro.');
    }

    public function show(Request $request, Community $community)
    {
        $user = $request->user();
        $community->load(['game', 'owner']);
        $community->loadCount(['activeMembers as members_count', 'threads as threads_count']);

        $isMember = $community->isMember($user);
        $membership = $community->memberships()->where('user_id', $user->id)->first();
        $canViewContent = $community->visibility === 'public' || $isMember;
        $canManage = $community->canManage($user);

        $threads = null;

        if ($canViewContent) {
            $threadQuery = $community->threads()
                ->with('user')
                ->withCount(['replies', 'likes'])
                ->orderByDesc('is_pinned')
                ->orderByDesc('last_activity_at');

            if ($request->filled('q')) {
                $search = '%'.$request->string('q')->trim().'%';
                $threadQuery->where(function ($query) use ($search) {
                    $query->where('title', 'like', $search)
                        ->orWhere('body', 'like', $search);
                });
            }

            $threads = $threadQuery->paginate(8)->withQueryString();
        }

        $members = $canViewContent
            ? $community->activeMembers()
                ->orderByRaw("CASE WHEN community_members.role = 'owner' THEN 0 WHEN community_members.role = 'moderator' THEN 1 ELSE 2 END")
                ->orderBy('community_members.joined_at')
                ->take(12)
                ->get()
            : collect();

        $pendingRequests = $canManage
            ? $community->memberships()
                ->where('status', 'pending')
                ->with('user')
                ->latest()
                ->get()
            : collect();

        $sessions = $canViewContent
            ? CoopSession::query()
                ->where('community_id', $community->id)
                ->where('status', 'open')
                ->where('scheduled_at', '>=', now())
                ->with(['game', 'host'])
                ->withCount('members')
                ->orderBy('scheduled_at')
                ->take(4)
                ->get()
            : collect();

        $managementMembers = $canManage
            ? $community->activeMembers()
                ->orderByRaw("CASE WHEN community_members.role = 'owner' THEN 0 WHEN community_members.role = 'moderator' THEN 1 ELSE 2 END")
                ->orderBy('users.name')
                ->take(100)
                ->get()
            : collect();

        return view('communities.show', compact(
            'community',
            'isMember',
            'membership',
            'canViewContent',
            'canManage',
            'threads',
            'members',
            'pendingRequests',
            'sessions',
            'managementMembers',
        ));
    }

    public function edit(Community $community)
    {
        Gate::authorize('update', $community);

        $games = Game::query()->where('is_active', true)->orderBy('name')->get();

        return view('communities.edit', compact('community', 'games'));
    }

    public function update(UpdateCommunityRequest $request, Community $community)
    {
        Gate::authorize('update', $community);

        $community->update($request->validated());

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'La configuración de la comunidad se actualizó.');
    }

    public function destroy(Community $community)
    {
        Gate::authorize('delete', $community);

        $name = $community->name;
        $community->delete();

        return redirect()
            ->route('communities.index')
            ->with('success', 'La comunidad "'.$name.'" fue eliminada.');
    }

    public function join(Request $request, Community $community)
    {
        $user = $request->user();

        if ($community->owner_id === $user->id || $community->isMember($user)) {
            return back()->with('info', 'Ya formas parte de esta comunidad.');
        }

        $existing = $community->memberships()->where('user_id', $user->id)->first();

        if ($existing) {
            return back()->with('info', 'Tu solicitud para unirte ya está pendiente de revisión.');
        }

        $status = $community->visibility === 'public' ? 'active' : 'pending';

        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id' => $user->id,
            'role' => 'member',
            'status' => $status,
            'joined_at' => $status === 'active' ? now() : null,
        ]);

        NotificationService::send(
            $community->owner,
            $user,
            $status === 'active' ? 'community_join' : 'community_join',
            $status === 'active' ? 'Nuevo miembro en tu comunidad' : 'Nueva solicitud de ingreso',
            $status === 'active'
                ? $user->name.' se unió a '.$community->name.'.'
                : $user->name.' quiere unirse a '.$community->name.'.',
            route('communities.show', $community),
        );

        return back()->with(
            'success',
            $status === 'active'
                ? '¡Bienvenido a '.$community->name.'!'
                : 'Solicitud enviada. Un administrador de la comunidad la revisará pronto.'
        );
    }

    public function leave(Request $request, Community $community)
    {
        if ($community->owner_id === $request->user()->id) {
            return back()->with('error', 'El propietario no puede abandonar su propia comunidad.');
        }

        $membership = $community->memberships()->where('user_id', $request->user()->id)->first();

        if (! $membership) {
            return back()->with('info', 'No formas parte de esta comunidad.');
        }

        $membership->delete();

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Has abandonado la comunidad.');
    }

    public function approveMembership(Community $community, CommunityMembership $membership)
    {
        $this->ensureMembershipBelongsToCommunity($community, $membership);
        Gate::authorize('manageMembers', $community);

        $membership->update([
            'status' => 'active',
            'joined_at' => now(),
        ]);

        NotificationService::send(
            $membership->user,
            request()->user(),
            'community_approved',
            'Solicitud aceptada',
            'Ya eres miembro de '.$community->name.'.',
            route('communities.show', $community),
        );

        return back()->with('success', 'Solicitud aprobada.');
    }

    public function rejectMembership(Community $community, CommunityMembership $membership)
    {
        $this->ensureMembershipBelongsToCommunity($community, $membership);
        Gate::authorize('manageMembers', $community);

        $membership->delete();

        return back()->with('success', 'Solicitud rechazada.');
    }

    public function removeMember(Community $community, CommunityMembership $membership)
    {
        $this->ensureMembershipBelongsToCommunity($community, $membership);
        Gate::authorize('manageMembers', $community);

        if ($membership->role === 'owner') {
            return back()->with('error', 'No puedes eliminar al propietario de la comunidad.');
        }

        if ($membership->role === 'moderator' && $community->owner_id !== request()->user()->id) {
            return back()->with('error', 'Solo el propietario puede eliminar a un moderador.');
        }

        $membership->delete();

        return back()->with('success', 'Miembro eliminado de la comunidad.');
    }

    public function toggleModerator(Community $community, CommunityMembership $membership)
    {
        $this->ensureMembershipBelongsToCommunity($community, $membership);

        if ($community->owner_id !== request()->user()->id) {
            abort(403);
        }

        if ($membership->role === 'owner') {
            return back()->with('error', 'El propietario ya tiene todos los permisos.');
        }

        $newRole = $membership->role === 'moderator' ? 'member' : 'moderator';
        $membership->update(['role' => $newRole]);

        NotificationService::send(
            $membership->user,
            request()->user(),
            'community_join',
            $newRole === 'moderator' ? 'Ahora eres moderador' : 'Cambio de rol',
            $newRole === 'moderator'
                ? 'Fuiste promovido a moderador de '.$community->name.'.'
                : 'Tu rol en '.$community->name.' ahora es miembro.',
            route('communities.show', $community),
        );

        return back()->with('success', $newRole === 'moderator' ? 'Miembro promovido a moderador.' : 'Moderador degradado a miembro.');
    }

    private function ensureMembershipBelongsToCommunity(Community $community, CommunityMembership $membership): void
    {
        abort_unless($membership->community_id === $community->id, 404);
    }
}
