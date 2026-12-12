@php
    $currentUser = auth()->user();
    $pageTitle = $title ?? 'PlayVerse';
    $unread = $navUnreadCount ?? 0;
    $unreadMessages = $navMessageCount ?? 0;
    $friendRequests = $navFriendRequestCount ?? 0;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#080b11">
    <title>{{ $pageTitle }} · PlayVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="pv-topbar">
        <div class="pv-topbar-left">
            <button
                class="pv-icon-btn d-lg-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar"
                aria-controls="mobileSidebar"
                aria-label="Abrir menú"
            >
                <i class="bi bi-list"></i>
            </button>

            <a class="pv-brand d-none d-sm-inline-flex" href="{{ route('dashboard') }}" aria-label="PlayVerse, inicio">
                <span class="pv-brand-mark">P</span>
                <span class="pv-brand-word">Play<span>Verse</span></span>
            </a>
            <a class="pv-brand d-inline-flex d-sm-none" href="{{ route('dashboard') }}" aria-label="PlayVerse">
                <span class="pv-brand-mark">P</span>
            </a>
        </div>

        <form class="pv-topbar-search" action="{{ route('search') }}" method="GET" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input
                class="form-control"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Buscar juegos, comunidades, jugadores..."
                aria-label="Buscar en PlayVerse"
                data-global-search
            >
        </form>

        <div class="pv-topbar-right">
            <a href="{{ route('messages.index') }}" class="pv-icon-btn pv-hide-mobile" aria-label="Mensajes">
                <i class="bi bi-chat-square-dots"></i>
                @if ($unreadMessages > 0)
                    <span class="pv-icon-dot pv-icon-dot-pink">{{ $unreadMessages > 9 ? '9+' : $unreadMessages }}</span>
                @endif
            </a>

            <a href="{{ route('calls.index') }}" class="pv-icon-btn pv-hide-mobile" aria-label="Llamadas">
                <i class="bi bi-camera-video"></i>
            </a>

            <div class="dropdown">
                <button class="pv-icon-btn" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                    @if ($unread > 0)
                        <span class="pv-icon-dot">{{ $unread > 9 ? '9+' : $unread }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end pv-dropdown-notifications">
                    <div class="d-flex align-items-center justify-content-between p-3 pb-2">
                        <span class="fw-semibold fs-7">Notificaciones</span>
                        @if ($unread > 0)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm p-0 fs-8 text-lime">Marcar leídas</button>
                            </form>
                        @endif
                    </div>
                    @forelse ($navRecentNotifications ?? [] as $notification)
                        <a href="{{ $notification->url }}" class="pv-notification d-block {{ $notification->read_at ? '' : 'pv-notification-unread' }}">
                            <div class="d-flex gap-2">
                                <span class="pv-notification-icon pv-notification-icon-sm">
                                    <i class="bi bi-{{ $notification->icon() }}"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="fs-7 fw-semibold text-white text-truncate">{{ $notification->title }}</div>
                                    <div class="fs-8 text-muted line-clamp-2 mt-1">{{ $notification->body }}</div>
                                    <div class="fs-8 text-muted mt-1 opacity-75">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center">
                            <i class="bi bi-bell-slash d-block fs-3 text-muted mb-2"></i>
                            <p class="fs-8 mb-0">Todo tranquilo por aquí.</p>
                        </div>
                    @endforelse
                    <div class="p-2 border-top" style="border-color: var(--pv-border) !important">
                        <a href="{{ route('notifications.index') }}" class="btn btn-soft btn-sm w-100">Ver todas</a>
                    </div>
                </div>
            </div>

            <div class="dropdown">
                <button class="pv-avatar-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menú de cuenta">
                    <x-avatar :user="$currentUser" size="sm" />
                    <span class="d-none d-md-flex flex-column text-start">
                        <span class="fs-7 fw-semibold">{{ $currentUser->name }}</span>
                        <span class="fs-8 text-muted">@{{ $currentUser->username }}</span>
                    </span>
                    <i class="bi bi-chevron-down fs-8 text-muted d-none d-md-inline"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 220px">
                    <li class="px-2 py-2 d-flex align-items-center gap-2">
                        <x-avatar :user="$currentUser" />
                        <div class="min-w-0">
                            <div class="fw-semibold fs-7 text-white text-truncate">{{ $currentUser->name }}</div>
                            <div class="fs-8 text-muted">@{{ $currentUser->username }}</div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('profiles.show', $currentUser) }}"><i class="bi bi-person me-2"></i>Mi perfil</a></li>
                    <li><a class="dropdown-item" href="{{ route('friends.index') }}"><i class="bi bi-person-hearts me-2"></i>Amistades</a></li>
                    <li><a class="dropdown-item" href="{{ route('profiles.edit') }}"><i class="bi bi-sliders me-2"></i>Ajustes</a></li>
                    @if ($currentUser->is_admin)
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>Admin</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <aside class="pv-sidebar" aria-label="Menú lateral">
        @include('layouts.partials.sidebar-nav')
    </aside>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: min(290px, 88vw)">
        <div class="offcanvas-body">
            @include('layouts.partials.sidebar-nav')
        </div>
    </div>

    <main class="pv-main">
        <div class="pv-main-inner">
            <form class="pv-mobile-search d-none" action="{{ route('search') }}" method="GET" role="search">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted fs-7"></i>
                    <input class="form-control ps-5" type="search" name="q" value="{{ request('q') }}" placeholder="Buscar en PlayVerse..." aria-label="Buscar">
                </div>
            </form>

            <x-flash />
            @yield('content')
        </div>
    </main>

    <nav class="pv-mobile-nav" aria-label="Navegación móvil">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i><span>Inicio</span>
        </a>
        <a href="{{ route('games.index') }}" class="{{ request()->routeIs('games.*') ? 'active' : '' }}">
            <i class="bi bi-controller"></i><span>Juegos</span>
        </a>
        <a href="{{ route('sessions.create') }}" class="pv-mobile-add" aria-label="Crear partida">
            <i class="bi bi-plus-lg"></i>
        </a>
        <a href="{{ route('communities.index') }}" class="{{ request()->routeIs('communities.*') || request()->routeIs('threads.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>Comunidades</span>
        </a>
        <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">
            <i class="bi bi-chat-square-dots"></i><span>Mensajes</span>
        </a>
    </nav>

    @include('layouts.partials.incoming-call-modal')
    @include('layouts.partials.report-modal')

    @stack('scripts')
</body>
</html>
