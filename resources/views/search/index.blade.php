@extends('layouts.app', ['title' => $query ? 'Buscar: '.$query : 'Buscar'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-search"></i> Búsqueda global</div>
            <h1 class="pv-page-title">{{ $query ? 'Resultados para “'.$query.'”' : '¿Qué estás buscando?' }}</h1>
            <p class="pv-page-subtitle">Juegos, comunidades, conversaciones, jugadores y partidas en un solo lugar.</p>
        </div>
    </div>

    <div class="pv-filter-bar">
        <form method="GET" action="{{ route('search') }}" class="d-flex flex-wrap gap-2 align-items-center w-100">
            <div class="pv-filter-search flex-grow-1">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    value="{{ $query }}"
                    placeholder="Buscar juegos, comunidades, jugadores..."
                    aria-label="Buscar en PlayVerse"
                    autofocus
                >
            </div>
            <button class="btn btn-primary btn-sm" type="submit">Buscar</button>
        </form>
    </div>

    @if (mb_strlen($query) < 2)
        <div class="pv-panel">
            <x-empty-state
                icon="search"
                :title="$query ? 'Escribe al menos dos letras' : 'Encuentra tu próximo rincón de PlayVerse'"
                message="Prueba con el nombre de un juego, una comunidad o el @usuario de alguien."
            />
            @if (auth()->check())
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="{{ route('games.index') }}" class="btn btn-soft btn-sm">Explorar juegos</a>
                    <a href="{{ route('communities.index') }}" class="btn btn-soft btn-sm">Explorar comunidades</a>
                    <a href="{{ route('players.index') }}" class="btn btn-soft btn-sm">Descubrir jugadores</a>
                </div>
            @endif
        </div>
    @else
        @php
            $totalResults = $games->count() + $communities->count() + $threads->count() + $users->count() + $sessions->count();
        @endphp

        <p class="fs-8 text-muted mb-0">{{ $totalResults }} {{ $totalResults === 1 ? 'resultado' : 'resultados' }} encontrados.</p>

        @if ($totalResults === 0)
            <div class="pv-panel mt-3">
                <x-empty-state
                    icon="emoji-frown"
                    title="Sin resultados"
                    message="No encontramos nada con ese término. Prueba con otra palabra o revisa la ortografía."
                />
            </div>
        @endif

        @if ($games->isNotEmpty())
            <section class="pv-result-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0"><i class="bi bi-controller text-lime me-2"></i>Juegos</h2>
                    <span class="fs-8 text-muted">{{ $games->count() }}</span>
                </div>
                <div class="row g-3">
                    @foreach ($games as $game)
                        <div class="col-sm-6 col-lg-4">
                            <a href="{{ route('games.show', $game) }}" class="pv-game-card">
                                <x-game-cover :game="$game" />
                                <div class="pv-game-card-info">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                        <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                    </div>
                                    <span class="pv-badge">{{ $game->communities_count }} comunidades</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($communities->isNotEmpty())
            <section class="pv-result-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0"><i class="bi bi-people text-violet me-2"></i>Comunidades</h2>
                    <span class="fs-8 text-muted">{{ $communities->count() }}</span>
                </div>
                <div class="row g-3">
                    @foreach ($communities as $community)
                        <div class="col-md-6 col-xl-4">
                            <x-community-card :community="$community" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($threads->isNotEmpty())
            <section class="pv-result-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0"><i class="bi bi-chat-square-text text-cyan me-2"></i>Conversaciones</h2>
                    <span class="fs-8 text-muted">{{ $threads->count() }}</span>
                </div>
                <div class="d-flex flex-column gap-2">
                    @foreach ($threads as $thread)
                        <a href="{{ route('threads.show', $thread) }}" class="pv-thread-row">
                            <x-avatar :user="$thread->user" />
                            <div class="flex-grow-1 min-w-0">
                                <div class="fs-8 fw-semibold mb-1" style="color: {{ $thread->community->game->color_from }}">
                                    {{ $thread->community->icon }} {{ $thread->community->name }}
                                </div>
                                <div class="pv-thread-title">{{ $thread->title }}</div>
                                <div class="pv-thread-meta">
                                    <span><i class="bi bi-person me-1"></i>{{ $thread->user->name }}</span>
                                    <span><i class="bi bi-clock me-1"></i>{{ $thread->last_activity_at?->diffForHumans() }}</span>
                                    <span><i class="bi bi-chat-dots me-1"></i>{{ $thread->replies_count }} respuestas</span>
                                </div>
                            </div>
                            <i class="bi bi-arrow-up-right text-muted align-self-center"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($users->isNotEmpty())
            <section class="pv-result-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0"><i class="bi bi-radar text-pink me-2"></i>Jugadores</h2>
                    <span class="fs-8 text-muted">{{ $users->count() }}</span>
                </div>
                <div class="row g-2">
                    @foreach ($users as $player)
                        <div class="col-md-6">
                            <a href="{{ route('profiles.show', $player) }}" class="pv-friend-card h-100">
                                <x-avatar :user="$player" :show-status="$player->isOnline()" />
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fs-7 fw-semibold text-white">{{ $player->name }}</div>
                                    <div class="fs-8 text-muted">&#64;{{ $player->username }} · {{ $player->isOnline() ? 'En línea' : 'Desconectado' }}</div>
                                </div>
                                <span class="pv-badge"><i class="bi bi-chat-square-text"></i>{{ $player->threads_count }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($sessions->isNotEmpty())
            <section class="pv-result-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0"><i class="bi bi-crosshair text-lime me-2"></i>Partidas</h2>
                    <span class="fs-8 text-muted">{{ $sessions->count() }}</span>
                </div>
                <div class="row g-3">
                    @foreach ($sessions as $session)
                        <div class="col-md-6 col-xl-4">
                            <x-session-card :session="$session" class="h-100" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
@endsection
