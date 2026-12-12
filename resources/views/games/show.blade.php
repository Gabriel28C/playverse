@extends('layouts.app', ['title' => $game->name])

@section('content')
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="pv-card p-2 p-md-3 mb-3">
                <x-game-cover :game="$game" style="min-height: 280px" />
                <div class="px-2 px-md-3 py-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <a href="{{ route('games.index') }}" class="pv-badge"><i class="bi bi-arrow-left"></i> Juegos</a>
                        <span class="pv-badge pv-badge-violet">{{ $game->genre }}</span>
                        @if ($game->players_label)
                            <span class="pv-badge">{{ $game->players_label }}</span>
                        @endif
                    </div>
                    <h1 class="h2 mb-2">{{ $game->name }}</h1>
                    <p class="mb-0">{{ $game->description }}</p>
                </div>
            </div>

            <div class="pv-panel">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Comunidades de {{ $game->name }}</h2>
                        <p class="fs-8 mb-0 mt-1">Espacios creados por jugadores como tú.</p>
                    </div>
                    <a href="{{ route('communities.create', ['game' => $game->id]) }}" class="btn btn-soft btn-sm">
                        <i class="bi bi-plus-lg"></i> Crear
                    </a>
                </div>

                @if ($communities->isEmpty())
                    <x-empty-state
                        icon="people"
                        title="Este universo aún no tiene comunidades"
                        message="Sé quien abra el primer espacio de {{ $game->name }}."
                    />
                @else
                    <div class="row g-3">
                        @foreach ($communities as $community)
                            <div class="col-md-6">
                                <x-community-card :community="$community" />
                            </div>
                        @endforeach
                    </div>
                    <div class="pv-pagination">{{ $communities->links() }}</div>
                @endif
            </div>
        </div>

        <div class="col-xl-4">
            <div class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Estadísticas</h2>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="pv-session-fact">
                            <span>Comunidades</span>
                            <strong>{{ $game->communities_count }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pv-session-fact">
                            <span>Partidas</span>
                            <strong>{{ $upcomingSessions->count() }}</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="pv-session-fact">
                            <span>Género</span>
                            <strong>{{ $game->genre }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pv-panel">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Próximas partidas</h2>
                    <a href="{{ route('sessions.index', ['juego' => $game->slug]) }}" class="fs-8 text-lime">Ver todas</a>
                </div>

                @forelse ($upcomingSessions as $session)
                    <a href="{{ route('sessions.show', $session) }}" class="d-flex gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <div class="pv-session-date flex-shrink-0">
                            <strong>{{ $session->scheduled_at->format('d') }}</strong>
                            <small>{{ strtoupper($session->scheduled_at->translatedFormat('M')) }}</small>
                        </div>
                        <div class="min-w-0">
                            <div class="fs-7 fw-semibold text-white line-clamp-2">{{ $session->title }}</div>
                            <div class="fs-8 text-muted mt-1">{{ $session->scheduled_at->format('H:i') }} · {{ $session->members_count }}/{{ $session->max_players }} jugadores</div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-3">
                        <p class="fs-8 mb-2">Sin partidas programadas.</p>
                        <a href="{{ route('sessions.create', ['game' => $game->id]) }}" class="btn btn-soft btn-sm">Crear partida</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
