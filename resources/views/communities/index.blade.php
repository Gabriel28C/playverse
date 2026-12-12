@extends('layouts.app', ['title' => 'Comunidades'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-people"></i> Comunidades de jugadores</div>
            <h1 class="pv-page-title">Encuentra a tu gente.</h1>
            <p class="pv-page-subtitle">Espacios independientes con su propia cultura, reglas y partidas. Únete o crea la tuya.</p>
        </div>
        <a href="{{ route('communities.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Crear comunidad
        </a>
    </div>

    <form method="GET" action="{{ route('communities.index') }}" class="pv-filter-bar">
        <div class="pv-filter-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nombre, lema o juego..." aria-label="Buscar comunidades">
        </div>
        <select name="juego" class="form-select" style="max-width: 210px; height: 34px; padding: .2rem 2rem .2rem .7rem; font-size: .78rem" aria-label="Filtrar por juego">
            <option value="">Todos los juegos</option>
            @foreach ($games as $game)
                <option value="{{ $game->slug }}" @selected(request('juego') === $game->slug)>{{ $game->name }}</option>
            @endforeach
        </select>
        <select name="orden" class="form-select" style="max-width: 170px; height: 34px; padding: .2rem 2rem .2rem .7rem; font-size: .78rem" aria-label="Ordenar">
            <option value="populares" @selected(request('orden') !== 'recientes')>Más populares</option>
            <option value="recientes" @selected(request('orden') === 'recientes')>Más recientes</option>
        </select>
        <button class="btn btn-soft btn-sm" type="submit">Filtrar</button>
        @if (request()->hasAny(['q', 'juego', 'orden']))
            <a href="{{ route('communities.index') }}" class="btn btn-ghost btn-sm">Limpiar</a>
        @endif
    </form>

    @if ($communities->isEmpty())
        <div class="pv-panel">
            <x-empty-state
                icon="people"
                title="No encontramos comunidades"
                message="Prueba con otra búsqueda o crea el espacio que te gustaría encontrar."
            />
        </div>
    @else
        <div class="row g-3">
            @foreach ($communities as $community)
                <div class="col-md-6 col-xl-4">
                    <x-community-card :community="$community" />
                </div>
            @endforeach
        </div>
        <div class="pv-pagination">
            {{ $communities->links() }}
        </div>
    @endif
@endsection
