@php
    $navUser = auth()->user();
    $unread = $navUnreadCount ?? 0;
    $unreadMessages = $navMessageCount ?? 0;
    $friendRequests = $navFriendRequestCount ?? 0;
@endphp

<div class="d-flex align-items-center justify-content-between d-lg-none px-1 mb-3">
    <a class="pv-brand" href="{{ route('dashboard') }}">
        <span class="pv-brand-mark">P</span>
        <span class="pv-brand-word">Play<span>Verse</span></span>
    </a>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
</div>

<div class="pv-side-label">Principal</div>
<a class="pv-side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
    <i class="bi bi-grid-1x2"></i><span>Inicio</span>
</a>
<a class="pv-side-link {{ request()->routeIs('games.index', 'games.show') ? 'active' : '' }}" href="{{ route('games.index') }}">
    <i class="bi bi-controller"></i><span>Explorar juegos</span>
</a>
<a class="pv-side-link {{ request()->routeIs('games.ranking') ? 'active' : '' }}" href="{{ route('games.ranking') }}">
    <i class="bi bi-trophy"></i><span>Ranking de juegos</span>
</a>
<a class="pv-side-link {{ request()->routeIs('communities.*') || request()->routeIs('threads.*') ? 'active' : '' }}" href="{{ route('communities.index') }}">
    <i class="bi bi-people"></i><span>Comunidades</span>
</a>
<a class="pv-side-link {{ request()->routeIs('sessions.*') ? 'active' : '' }}" href="{{ route('sessions.index') }}">
    <i class="bi bi-crosshair"></i><span>Partidas coop</span>
</a>

<div class="pv-side-label">Social</div>
<a class="pv-side-link {{ request()->routeIs('friends.*') ? 'active' : '' }}" href="{{ route('friends.index') }}">
    <i class="bi bi-person-hearts"></i><span>Amistades</span>
    @if ($friendRequests > 0)
        <span class="badge">{{ $friendRequests }}</span>
    @endif
</a>
<a class="pv-side-link {{ request()->routeIs('messages.*') ? 'active' : '' }}" href="{{ route('messages.index') }}">
    <i class="bi bi-chat-square-dots"></i><span>Mensajes</span>
    @if ($unreadMessages > 0)
        <span class="badge badge-pink">{{ $unreadMessages > 9 ? '9+' : $unreadMessages }}</span>
    @endif
</a>
<a class="pv-side-link {{ request()->routeIs('calls.*') ? 'active' : '' }}" href="{{ route('calls.index') }}">
    <i class="bi bi-camera-video"></i><span>Llamadas</span>
</a>
<a class="pv-side-link {{ request()->routeIs('players.*') ? 'active' : '' }}" href="{{ route('players.index') }}">
    <i class="bi bi-radar"></i><span>Descubrir jugadores</span>
</a>

<div class="pv-side-label">Mi espacio</div>
<a class="pv-side-link {{ request()->routeIs('profiles.show') && request()->route('user')?->is($navUser) ? 'active' : '' }}" href="{{ route('profiles.show', $navUser) }}">
    <i class="bi bi-person"></i><span>Mi perfil</span>
</a>
<a class="pv-side-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
    <i class="bi bi-bell"></i><span>Notificaciones</span>
    @if ($unread > 0)
        <span class="badge">{{ $unread > 9 ? '9+' : $unread }}</span>
    @endif
</a>
<a class="pv-side-link {{ request()->routeIs('profiles.edit') ? 'active' : '' }}" href="{{ route('profiles.edit') }}">
    <i class="bi bi-sliders"></i><span>Ajustes de perfil</span>
</a>

@if ($navUser->is_admin)
    <div class="pv-side-label">Administración</div>
    <a class="pv-side-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-shield-check"></i><span>Panel admin</span>
    </a>
@endif

<div class="pv-side-card">
    <h4><i class="bi bi-stars me-1 text-lime"></i>Invita a tu squad</h4>
    <p class="mb-2">Comparte PlayVerse y armen juntos su próxima partida.</p>
    <button
        type="button"
        class="btn btn-sm btn-soft w-100 mt-1"
        data-copy="{{ url('/') }}"
        data-bs-toggle="tooltip"
        title="Copiar enlace de invitación"
    >
        <i class="bi bi-link-45deg"></i> Copiar enlace
    </button>
</div>
