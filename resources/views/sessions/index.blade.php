@extends('layouts.app', ['title' => 'Partidas cooperativas'])

@php
    $isPastView = $view === 'pasadas';
@endphp

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-crosshair"></i> Partidas cooperativas</div>
            <h1 class="pv-page-title">Arma la próxima partida.</h1>
            <p class="pv-page-subtitle">Programa sesiones, encuentra compañeros de equipo y hablen por voz mientras juegan.</p>
        </div>
        <a href="{{ route('sessions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Crear partida
        </a>
    </div>

    <div class="pv-filter-bar">
        <form method="GET" action="{{ route('sessions.index') }}" class="d-flex flex-wrap gap-2 align-items-center w-100">
            <input type="hidden" name="vista" value="{{ $view }}">

            <a href="{{ route('sessions.index', request()->only('q')) }}" class="pv-chip {{ ! request('filtro') ? 'active' : '' }}">
                Todas
            </a>
            <a href="{{ route('sessions.index', array_merge(request()->only('q'), ['filtro' => 'mis-partidas'])) }}" class="pv-chip {{ request('filtro') === 'mis-partidas' ? 'active' : '' }}">
                <i class="bi bi-person-check"></i> Mis partidas
            </a>

            <select name="juego" class="form-select" style="max-width: 200px" aria-label="Filtrar por juego">
                <option value="">Todos los juegos</option>
                @foreach ($games as $game)
                    <option value="{{ $game->slug }}" @selected(request('juego') === $game->slug)>{{ $game->name }}</option>
                @endforeach
            </select>

            <div class="pv-filter-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Buscar partida..." aria-label="Buscar partida">
            </div>

            <button class="btn btn-soft btn-sm" type="submit">Filtrar</button>
            @if (request()->hasAny(['q', 'juego', 'filtro']))
                <a href="{{ route('sessions.index', ['vista' => $view]) }}" class="btn btn-ghost btn-sm">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <a href="{{ route('sessions.index', array_merge(request()->only(['juego', 'filtro', 'q']), ['vista' => 'proximas'])) }}" class="pv-tab-nav-link btn btn-sm {{ ! $isPastView ? 'btn-soft' : 'btn-ghost' }}">
            <i class="bi bi-calendar2-week me-1"></i>Próximas
        </a>
        <a href="{{ route('sessions.index', array_merge(request()->only(['juego', 'filtro', 'q']), ['vista' => 'pasadas'])) }}" class="btn btn-sm {{ $isPastView ? 'btn-soft' : 'btn-ghost' }}">
            <i class="bi bi-clock-history me-1"></i>Pasadas
        </a>
        <span class="fs-8 text-muted ms-auto">{{ $sessions->total() }} {{ $sessions->total() === 1 ? 'partida' : 'partidas' }}</span>
    </div>

    @if ($sessions->isEmpty())
        <div class="pv-panel">
            <x-empty-state
                icon="crosshair"
                :title="$isPastView ? 'Todavía no hay partidas pasadas' : 'No hay partidas con esos filtros'"
                :message="$isPastView ? 'Cuando se jueguen las partidas aparecerán aquí.' : 'Prueba con otro juego o crea la partida que te gustaría ver.'"
            />
            @if (! $isPastView)
                <div class="text-center">
                    <a href="{{ route('sessions.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Crear partida</a>
                </div>
            @endif
        </div>
    @else
        <div class="row g-3">
            @foreach ($sessions as $session)
                <div class="col-md-6 col-xl-4">
                    <x-session-card :session="$session" class="h-100" />
                </div>
            @endforeach
        </div>

        <div class="pv-pagination">
            {{ $sessions->links() }}
        </div>
    @endif
@endsection
