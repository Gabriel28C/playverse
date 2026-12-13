@extends('layouts.app', ['title' => $user->name])

@php
    $friendLabels = [
        'friends' => 'Amigos',
        'request_sent' => 'Solicitud enviada',
        'request_received' => 'Solicitud recibida',
    ];

    $games = $user->publicGames()
        ->with('userGames')
        ->orderByDesc('user_games.created_at')
        ->get()
        ->groupBy('pivot.status');

    $playingGames = $games['playing'] ?? collect();
    $wishlistGames = $games['wishlist'] ?? collect();
    $completedGames = $games['completed'] ?? collect();
    $droppedGames = $games['dropped'] ?? collect();
@endphp

@section('content')
    <div class="mb-3">
        <div class="pv-profile-cover"></div>
        <div class="pv-profile-head">
            <div class="pv-profile-avatar">
                <x-avatar :user="$user" size="xl" :show-status="$user->isOnline()" />
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="h2 mb-0">{{ $user->name }}</h1>
                    @if ($user->is_admin)
                        <span class="pv-badge pv-badge-violet"><i class="bi bi-shield-check"></i> Staff</span>
                    @endif
                    @if ($friendStatus === 'friends')
                        <span class="pv-badge pv-badge-lime"><i class="bi bi-person-check"></i> {{ $friendLabels[$friendStatus] }}</span>
                    @endif
                </div>
                <div class="fs-7 text-muted mt-1">&#64;{{ $user->username }}</div>
                <p class="fs-7 mt-2 mb-0">{{ $user->bio ?: 'Este jugador todavía no ha escrito su historia.' }}</p>
            </div>
            <div class="pv-profile-actions">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    @if ($isSelf)
                        <a href="{{ route('profiles.edit') }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Editar perfil</a>
                    @else
                        @if ($friendStatus === 'none')
                            <form method="POST" action="{{ route('friends.store', $user) }}">
                                @csrf
                                <button class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Agregar amigo</button>
                            </form>
                        @elseif ($friendStatus === 'request_sent')
                            <form method="POST" action="{{ route('friends.destroy', $friendship) }}" onsubmit="return confirm('¿Cancelar la solicitud de amistad?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-soft btn-sm"><i class="bi bi-hourglass-split"></i> Solicitud enviada</button>
                            </form>
                        @elseif ($friendStatus === 'request_received')
                            <form method="POST" action="{{ route('friends.accept', $friendship) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm"><i class="bi bi-check2"></i> Aceptar amistad</button>
                            </form>
                            <form method="POST" action="{{ route('friends.destroy', $friendship) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" aria-label="Rechazar solicitud"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @elseif ($friendStatus === 'friends')
                            <a href="{{ route('messages.show', $user) }}" class="btn btn-soft btn-sm"><i class="bi bi-chat-dots"></i> Mensaje</a>
                            <form method="POST" action="{{ route('calls.store', $user) }}">
                                @csrf
                                <button class="btn btn-primary btn-sm"><i class="bi bi-camera-video"></i> Llamar</button>
                            </form>
                            <div class="dropdown">
                                <button class="btn btn-ghost btn-sm" type="button" data-bs-toggle="dropdown" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <form method="POST" action="{{ route('friends.destroy', $friendship) }}" onsubmit="return confirm('¿Eliminar a {{ addslashes($user->name) }} de tus amigos?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-person-dash me-2"></i>Eliminar amistad</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        <button
                            type="button"
                            class="btn btn-ghost btn-sm"
                            data-report-type="user"
                            data-report-id="{{ $user->id }}"
                            data-report-label="el perfil de {{ $user->name }}"
                            title="Denunciar perfil"
                        ><i class="bi bi-flag"></i></button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-4 mb-4 pv-profile-stats">
        <div class="pv-profile-stat">
            <strong>{{ $friends->count() }}</strong>
            <span>Amigos</span>
        </div>
        <div class="pv-profile-stat">
            <strong>{{ $user->threads_count }}</strong>
            <span>Temas creados</span>
        </div>
        <div class="pv-profile-stat">
            <strong>{{ $user->replies_count }}</strong>
            <span>Respuestas</span>
        </div>
        <div class="pv-profile-stat">
            <strong>{{ $communities->count() }}</strong>
            <span>Comunidades</span>
        </div>
        <div class="pv-profile-stat">
            <strong>{{ $user->created_at->translatedFormat('M Y') }}</strong>
            <span>Se unió</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Comunidades de {{ $user->name }}</h2>
                </div>
                @if ($communities->isEmpty())
                    <x-empty-state icon="people" title="Sin comunidades todavía" message="Cuando se una a una comunidad aparecerá aquí." />
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($communities as $community)
                            <a href="{{ route('communities.show', $community) }}" class="pv-community-mini rounded-3">
                                <span class="pv-community-mini-icon" style="border-color:{{ $community->accent_color }}44">{{ $community->icon }}</span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fs-7 fw-semibold text-white text-truncate">{{ $community->name }}</div>
                                    <div class="fs-8 text-muted">{{ $community->game->name }} · {{ $community->members_count }} miembros</div>
                                </div>
                                <i class="bi bi-arrow-up-right fs-8 text-muted"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Catálogo de juegos</h2>
                    <a href="{{ route('games.index') }}" class="fs-8 text-lime">Explorar catálogo</a>
                </div>

                @if ($playingGames->isEmpty() && $wishlistGames->isEmpty() && $completedGames->isEmpty() && $droppedGames->isEmpty())
                    <x-empty-state icon="collection" title="Catálogo vacío" message="Aún no ha agregado juegos a su perfil." />
                @else
                    @if ($playingGames->isNotEmpty())
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="pv-badge pv-badge-lime"><i class="bi bi-controller"></i> Jugando ({{ $playingGames->count() }})</span>
                            </div>
                            <div class="row g-2">
                                @foreach ($playingGames as $game)
                                    <div class="col-sm-6 col-lg-4 col-xl-3">
                                        <a href="{{ route('games.show', $game) }}" class="pv-game-mini">
                                            <div class="pv-game-mini-cover" style="background: linear-gradient(135deg, {{ $game->color_from }}, {{ $game->color_to }})">{{ $game->icon }}</div>
                                            <div class="pv-game-mini-info">
                                                <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                                <x-game-status-badge :status="$game->pivot->status" :hours-played="$game->pivot->hours_played" />
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($wishlistGames->isNotEmpty())
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="pv-badge pv-badge-violet"><i class="bi bi-heart"></i> En lista ({{ $wishlistGames->count() }})</span>
                            </div>
                            <div class="row g-2">
                                @foreach ($wishlistGames as $game)
                                    <div class="col-sm-6 col-lg-4 col-xl-3">
                                        <a href="{{ route('games.show', $game) }}" class="pv-game-mini">
                                            <div class="pv-game-mini-cover" style="background: linear-gradient(135deg, {{ $game->color_from }}, {{ $game->color_to }})">{{ $game->icon }}</div>
                                            <div class="pv-game-mini-info">
                                                <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                                <x-game-status-badge :status="$game->pivot->status" :hours-played="$game->pivot->hours_played" />
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($completedGames->isNotEmpty())
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="pv-badge pv-badge-cyan"><i class="bi bi-check2-circle"></i> Completados ({{ $completedGames->count() }})</span>
                            </div>
                            <div class="row g-2">
                                @foreach ($completedGames as $game)
                                    <div class="col-sm-6 col-lg-4 col-xl-3">
                                        <a href="{{ route('games.show', $game) }}" class="pv-game-mini">
                                            <div class="pv-game-mini-cover" style="background: linear-gradient(135deg, {{ $game->color_from }}, {{ $game->color_to }})">{{ $game->icon }}</div>
                                            <div class="pv-game-mini-info">
                                                <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                                <x-game-status-badge :status="$game->pivot->status" :hours-played="$game->pivot->hours_played" />
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($droppedGames->isNotEmpty())
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="pv-badge pv-badge-muted"><i class="bi bi-x-circle"></i> Dejados ({{ $droppedGames->count() }})</span>
                            </div>
                            <div class="row g-2">
                                @foreach ($droppedGames as $game)
                                    <div class="col-sm-6 col-lg-4 col-xl-3">
                                        <a href="{{ route('games.show', $game) }}" class="pv-game-mini">
                                            <div class="pv-game-mini-cover" style="background: linear-gradient(135deg, {{ $game->color_from }}, {{ $game->color_to }})">{{ $game->icon }}</div>
                                            <div class="pv-game-mini-info">
                                                <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                                <x-game-status-badge :status="$game->pivot->status" :hours-played="$game->pivot->hours_played" />
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </section>

            <section class="pv-panel">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Últimos temas</h2>
                </div>
                @if ($recentThreads->isEmpty())
                    <x-empty-state icon="chat-square-text" title="Sin temas todavía" message="Aquí aparecerán las conversaciones que abra." />
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($recentThreads as $thread)
                            <a href="{{ route('threads.show', $thread) }}" class="pv-thread-row">
                                <div class="pv-feed-dot">{{ $thread->community->game->icon }}</div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fs-7 fw-semibold text-white line-clamp-1">{{ $thread->title }}</div>
                                    <div class="pv-thread-meta">
                                        <span>{{ $thread->community->name }}</span>
                                        <span><i class="bi bi-chat-dots me-1"></i>{{ $thread->replies_count }}</span>
                                        <span>{{ $thread->last_activity_at?->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <i class="bi bi-arrow-right text-muted align-self-center"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-xl-4">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Amigos</h2>
                    <span class="fs-8 text-muted">{{ $friends->count() }}</span>
                </div>
                @forelse ($friends->take(8) as $friend)
                    <a href="{{ route('profiles.show', $friend) }}" class="d-flex align-items-center gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <x-avatar :user="$friend" size="sm" :show-status="$friend->isOnline()" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white text-truncate">{{ $friend->name }}</div>
                            <div class="fs-8 text-muted">&#64;{{ $friend->username }}</div>
                        </div>
                        @if ($friend->isOnline())
                            <span class="d-inline-block rounded-circle" style="width:7px;height:7px;background:var(--pv-lime)"></span>
                        @endif
                    </a>
                @empty
                    <p class="fs-8 mb-0">Todavía no tiene amigos en PlayVerse.</p>
                @endforelse
            </section>

            <section class="pv-panel">
                <h2 class="pv-panel-title mb-3">En PlayVerse</h2>
                <div class="d-flex flex-column gap-2 fs-7">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-muted"><i class="bi bi-broadcast me-2"></i>Estado</span>
                        <span class="{{ $user->isOnline() ? 'text-lime' : 'text-muted' }}">{{ $user->isOnline() ? 'En línea' : 'Desconectado' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-muted"><i class="bi bi-calendar3 me-2"></i>Miembro desde</span>
                        <span class="text-white">{{ $user->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-muted"><i class="bi bi-shield-check me-2"></i>Normas</span>
                        <span class="text-white">Aceptadas</span>
                    </div>
                </div>
                @if ($isSelf)
                    <a href="{{ route('profiles.edit') }}" class="btn btn-soft btn-sm w-100 mt-3">Editar mi perfil</a>
                @endif
            </section>
        </div>
    </div>
@endsection
