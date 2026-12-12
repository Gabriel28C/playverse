@extends('layouts.app', ['title' => 'Explorar juegos'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-controller"></i> Categorías de juego</div>
            <h1 class="pv-page-title">Elige tu próximo universo.</h1>
            <p class="pv-page-subtitle">Cada juego tiene su propia órbita de comunidades. Encuentra la tuya o funda una nueva.</p>
        </div>
        <a href="{{ route('communities.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Crear comunidad
        </a>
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

    @if ($games->isEmpty())
        <div class="pv-panel">
            <x-empty-state icon="search" title="No encontramos juegos con ese filtro" message="Prueba con otro nombre o quita el filtro de género." />
        </div>
    @else
        <div class="row g-3">
            @foreach ($games as $game)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('games.show', $game) }}" class="pv-game-card">
                        <x-game-cover :game="$game" />
                        <div class="pv-game-card-info">
                            <div class="min-w-0">
                                <div class="fw-semibold text-white text-truncate">{{ $game->name }}</div>
                                <div class="fs-8 text-muted">{{ $game->genre }}</div>
                            </div>
                            <span class="pv-badge flex-shrink-0" title="Comunidades">
                                <i class="bi bi-people"></i>{{ $game->communities_count }}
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
@endsection
