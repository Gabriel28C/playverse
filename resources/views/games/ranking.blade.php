@extends('layouts.app', ['title' => 'Ranking '.$year])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-trophy"></i> Ranking anual</div>
            <h1 class="pv-page-title">Los juegos más jugados de {{ $year }}.</h1>
            <p class="pv-page-subtitle">Ordenados por jugadores activos. Un mapa rápido para saber qué está moviendo a la comunidad este año.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('games.index') }}" class="btn btn-soft">
                <i class="bi bi-grid"></i> Explorar catálogo
            </a>
        </div>
    </div>

    <div class="pv-ranking-toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="pv-badge pv-badge-violet"><i class="bi bi-bar-chart-line"></i> Top {{ $ranking->count() }}</span>
            <span class="fs-8 text-muted">
                <strong class="text-white">{{ number_format($totalPlayers) }}</strong> jugadores activos estimados en total
            </span>
        </div>

        @if ($years->count() > 1)
            <form method="GET" action="{{ route('games.ranking') }}" class="d-flex align-items-center gap-2">
                <label for="anio" class="fs-8 text-muted mb-0">Año</label>
                <select name="anio" id="anio" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">
                    @foreach ($years as $availableYear)
                        <option value="{{ $availableYear }}" @selected((int) $availableYear === $year)>{{ $availableYear }}</option>
                    @endforeach
                </select>
                <noscript><button class="btn btn-soft btn-sm" type="submit">Ver</button></noscript>
            </form>
        @else
            <span class="pv-badge"><i class="bi bi-calendar3"></i> {{ $year }}</span>
        @endif
    </div>

    @if ($ranking->isEmpty())
        <div class="pv-panel">
            <x-empty-state
                icon="trophy"
                title="Todavía no hay datos para este año"
                message="Cuando la comunidad empiece a moverse, el ranking aparecerá aquí."
            />
        </div>
    @else
        <div class="pv-ranking-podium">
            @foreach ($ranking->take(3) as $stat)
                <a href="{{ route('games.show', $stat->game) }}" @class(['pv-rank-card', 'is-first' => $loop->first])>
                    <div class="pv-rank-card-top">
                        <span class="pv-rank-position">#{{ $loop->iteration }}</span>
                        @if ($loop->first)
                            <span class="pv-badge pv-badge-lime"><i class="bi bi-crown"></i> Líder del año</span>
                        @else
                            <span class="pv-badge">Top {{ $loop->iteration }}</span>
                        @endif
                    </div>

                    <x-game-cover :game="$stat->game" />

                    <div class="pv-rank-card-body">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="pv-badge pv-badge-lime">
                                <i class="bi bi-people"></i>{{ number_format($stat->active_players) }} activos
                            </span>
                            <span class="fs-8 text-muted">
                                Pico: {{ $stat->peak_players ? number_format($stat->peak_players) : '—' }}
                            </span>
                        </div>
                        <div class="pv-rank-card-link">
                            Ver ficha y tiendas <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        @if ($ranking->count() > 3)
            <div class="pv-panel">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Del 4 al {{ $ranking->count() }}</h2>
                        <p class="fs-8 mb-0 mt-1">La conversación completa del ranking.</p>
                    </div>
                    <span class="pv-badge"><i class="bi bi-people"></i> Jugadores activos</span>
                </div>

                <div class="pv-ranking-list">
                    @foreach ($ranking->slice(3) as $stat)
                        <a href="{{ route('games.show', $stat->game) }}" class="pv-ranking-row">
                            <span class="pv-ranking-row-number">{{ $loop->iteration + 3 }}</span>
                            <span class="pv-ranking-game-icon" style="--game-from: {{ $stat->game->color_from }}; --game-to: {{ $stat->game->color_to }}">
                                {{ $stat->game->icon }}
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-white text-truncate">{{ $stat->game->name }}</div>
                                <div class="fs-8 text-muted">{{ $stat->game->genre }}@if ($stat->game->players_label) · {{ $stat->game->players_label }}@endif</div>
                            </div>
                            <div class="pv-ranking-row-stat">
                                <strong>{{ number_format($stat->active_players) }}</strong>
                                <span>activos</span>
                            </div>
                            <i class="bi bi-arrow-up-right text-muted d-none d-sm-block"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pv-ranking-note">
            <i class="bi bi-info-circle"></i>
            <p class="mb-0">
                Los jugadores activos son estimaciones de referencia de PlayVerse con fines informativos;
                no son cifras oficiales de las desarrolladoras. Los precios y enlaces de tienda también son
                de referencia y pueden cambiar. Confirma siempre el precio final en la tienda.
            </p>
        </div>
    @endif
@endsection
