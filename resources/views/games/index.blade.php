@extends('layouts.app', ['title' => 'Explorar juegos'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-controller"></i> Categorías de juego</div>
            <h1 class="pv-page-title">Elige tu próximo universo.</h1>
            <p class="pv-page-subtitle">Cada juego tiene su propia órbita de comunidades. Encuentra la tuya o funda una nueva.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('games.ranking') }}" class="btn btn-soft">
                <i class="bi bi-trophy"></i> Ranking {{ $year }}
            </a>
            <a href="{{ route('communities.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Crear comunidad
            </a>
        </div>
    </div>

    <div class="pv-filter-bar">
        <form method="GET" action="{{ route('games.index') }}" class="d-flex flex-wrap gap-2 align-items-center w-100">
            <a href="{{ route('games.index') }}" class="pv-chip {{ ! request('genero') ? 'active' : '' }}">Todos</a>
            @foreach ($genres as $genre)
                <a href="{{ route('games.index', array_merge(request()->only('q'), ['genero' => $genre])) }}" class="pv-chip {{ request('genero') === $genre ? 'active' : '' }}">
                    {{ $genre }}
                </a>
            @endforeach
            <div class="pv-filter-search ms-sm-auto">
                <i class="bi bi-search"></i>
                <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Buscar juego..." aria-label="Buscar juego">
                @if (request('genero'))
                    <input type="hidden" name="genero" value="{{ request('genero') }}">
                @endif
            </div>
            <button class="btn btn-soft btn-sm" type="submit">Buscar</button>
        </form>
    </div>

    @if ($trendingGames->isNotEmpty())
        <section class="pv-section mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h4 mb-0">En tendencia este año</h2>
                    <p class="fs-8 text-muted mb-0">Los juegos con más jugadores activos.</p>
                </div>
                <a href="{{ route('games.ranking') }}" class="btn btn-soft btn-sm"><i class="bi bi-trophy"></i> Ver ranking completo</a>
            </div>
            <div class="row g-2">
                @foreach ($trendingGames as $game)
                    @php $stat = $game->playerStats->first(); @endphp
                    <div class="col-sm-6 col-lg-4 col-xl-2">
                        <a href="{{ route('games.show', $game) }}" class="pv-game-card pv-game-card-trending">
                            <x-game-cover :game="$game" />
                            <div class="pv-game-card-info">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                    <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                    @if ($stat)
                                        <div class="fs-8 text-lime mt-1">
                                            <i class="bi bi-people"></i> {{ number_format($stat->active_players) }} activos
                                        </div>
                                    @endif
                                </div>
                                <span class="pv-badge pv-badge-lime flex-shrink-0" title="Tendencia">
                                    <i class="bi bi-graph-up-arrow"></i> Trending
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @php
        // Check if user has any friends at all (for the "no friends" message)
        $hasFriends = auth()->check() && auth()->user()->friends()->count() > 0;
    @endphp

    @if ($friendsGames->isNotEmpty())
        <section class="pv-section mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h4 mb-0">Juegan tus amigos</h2>
                    <p class="fs-8 text-muted mb-0">Juegos que tienen tus amigos en su catálogo.</p>
                </div>
            </div>
            <div class="row g-2">
                @foreach ($friendsGames as $game)
                    @php
                        $friendsPlaying = $game->users
                            ->where('pivot.status', 'playing')
                            ->pluck('name');
                        $friendsWishlist = $game->users
                            ->where('pivot.status', 'wishlist')
                            ->pluck('name');
                        $totalFriends = $game->friends_count ?? ($game->users?->count() ?? 0);
                    @endphp
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <a href="{{ route('games.show', $game) }}" class="pv-game-card pv-game-card-friends">
                            <x-game-cover :game="$game" />
                            <div class="pv-game-card-info">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                    <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                    <div class="fs-8 text-cyan mt-1">
                                        <i class="bi bi-people"></i> {{ $totalFriends }} amigo{{ $totalFriends !== 1 ? 's' : '' }} lo tiene{{ $totalFriends !== 1 ? 'n' : '' }}
                                    </div>
                                </div>
                                <span class="pv-badge pv-badge-cyan flex-shrink-0" title="Amigos">
                                    <i class="bi bi-person-heart"></i> Amigos
                                </span>
                            </div>
                            <div class="pv-friends-tooltip">
                                @if ($friendsPlaying->isNotEmpty())
                                    <div class="pv-friend-group">
                                        <i class="bi bi-controller"></i> Jugando: {{ $friendsPlaying->implode(', ') }}
                                    </div>
                                @endif
                                @if ($friendsWishlist->isNotEmpty())
                                    <div class="pv-friend-group">
                                        <i class="bi bi-heart"></i> En lista: {{ $friendsWishlist->implode(', ') }}
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @elseif ($hasFriends)
        <!-- User has friends but none with games in catalog -->
        <section class="pv-section mb-4">
            <div class="pv-panel text-center py-4">
                <div class="pv-empty-icon mx-auto mb-2"><i class="bi bi-people"></i></div>
                <h3 class="h5 mb-1">Tus amigos aún no tienen juegos</h3>
                <p class="fs-7 text-muted mb-3">Cuando agreguen juegos a su catálogo, aparecerán aquí.</p>
                <a href="{{ route('friends.index') }}" class="btn btn-soft btn-sm">
                    <i class="bi bi-person-plus"></i> Ver mis amigos
                </a>
            </div>
        </section>
    @elseif (auth()->check())
        <!-- User has no friends at all -->
        <section class="pv-section mb-4">
            <div class="pv-panel text-center py-4">
                <div class="pv-empty-icon mx-auto mb-2"><i class="bi bi-person-plus"></i></div>
                <h3 class="h5 mb-1">No tienes amigos registrados</h3>
                <p class="fs-7 text-muted mb-3">Agrega amigos para ver qué juegan y organizar partidas juntos.</p>
                <a href="{{ route('players.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i> Buscar jugadores
                </a>
            </div>
        </section>
    @endif

    <!-- Global recommendations (always shown) -->
    @if ($trendingGames->isNotEmpty())
        <section class="pv-section mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h4 mb-0">Recomendados globales</h2>
                    <p class="fs-8 text-muted mb-0">Los juegos más populares de la comunidad.</p>
                </div>
                <a href="{{ route('games.ranking') }}" class="btn btn-soft btn-sm"><i class="bi bi-trophy"></i> Ver ranking completo</a>
            </div>
            <div class="row g-2">
                @foreach ($trendingGames as $game)
                    @php $stat = $game->playerStats->first(); @endphp
                    <div class="col-sm-6 col-lg-4 col-xl-2">
                        <a href="{{ route('games.show', $game) }}" class="pv-game-card pv-game-card-trending">
                            <x-game-cover :game="$game" />
                            <div class="pv-game-card-info">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                    <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                    @if ($stat)
                                        <div class="fs-8 text-lime mt-1">
                                            <i class="bi bi-people"></i> {{ number_format($stat->active_players) }} activos
                                        </div>
                                    @endif
                                </div>
                                <span class="pv-badge pv-badge-lime flex-shrink-0" title="Tendencia">
                                    <i class="bi bi-graph-up-arrow"></i> Trending
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="pv-section">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h4 mb-0">Catálogo completo</h2>
                <p class="fs-8 text-muted mb-0">{{ $games->total() }} juegos disponibles.</p>
            </div>
        </div>

        @if ($games->isEmpty())
            <div class="pv-panel">
                <x-empty-state icon="search" title="No encontramos juegos con ese filtro" message="Prueba con otro nombre o quita el filtro de género." />
            </div>
        @else
            <div class="row g-3">
                @foreach ($games as $game)
                    @php $stat = $game->playerStats->first(); @endphp
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <a href="{{ route('games.show', $game) }}" class="pv-game-card">
                            <x-game-cover :game="$game" />
                            <div class="pv-game-card-info">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                    <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                    @if ($stat)
                                        <div class="fs-8 text-lime mt-1">
                                            <i class="bi bi-people"></i> {{ number_format($stat->active_players) }} activos
                                        </div>
                                    @endif
                                </div>
                                <span class="pv-badge flex-shrink-0" title="Comunidades">
                                    <i class="bi bi-collection"></i>{{ $game->communities_count }}
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="pv-pagination">
                {{ $games->links() }}
            </div>
        @endif
    </section>
@endsection