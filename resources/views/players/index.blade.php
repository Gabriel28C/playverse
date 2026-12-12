@extends('layouts.app', ['title' => 'Descubrir jugadores'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-radar"></i> Descubrir jugadores</div>
            <h1 class="pv-page-title">Hay un squad esperándote.</h1>
            <p class="pv-page-subtitle">Explora perfiles, encuentra afinidades y envía solicitudes de amistad.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('players.index') }}" class="pv-filter-bar">
        <div class="pv-filter-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Buscar por nombre o @usuario..." aria-label="Buscar jugadores">
        </div>
        <a href="{{ route('players.index', array_merge(request()->only('q'), ['estado' => 'online'])) }}" class="pv-chip {{ request('estado') === 'online' ? 'active' : '' }}">
            <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:var(--pv-lime)"></span> En línea
        </a>
        <a href="{{ route('players.index', request()->only('q')) }}" class="pv-chip {{ ! request('estado') ? 'active' : '' }}">Todos</a>
        <button class="btn btn-soft btn-sm" type="submit">Buscar</button>
    </form>

    @if ($players->isEmpty())
        <div class="pv-panel">
            <x-empty-state icon="person-search" title="No encontramos jugadores" message="Prueba con otro nombre. También puedes compartir tu perfil para que te encuentren a ti." />
        </div>
    @else
        <div class="row g-3">
            @foreach ($players as $player)
                <div class="col-sm-6 col-lg-4 col-xxl-3">
                    <article class="pv-card pv-card-hover h-100 d-flex flex-column">
                        <div class="d-flex align-items-center gap-3">
                            <a href="{{ route('profiles.show', $player) }}">
                                <x-avatar :user="$player" size="lg" :show-status="$player->isOnline()" />
                            </a>
                            <div class="min-w-0">
                                <a href="{{ route('profiles.show', $player) }}" class="fw-semibold text-white d-block text-truncate">{{ $player->name }}</a>
                                <div class="fs-8 text-muted">&#64;{{ $player->username }}</div>
                                <div class="fs-8 mt-1 {{ $player->isOnline() ? 'text-lime' : 'text-muted' }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size:5px"></i>{{ $player->isOnline() ? 'En línea' : 'Desconectado' }}
                                </div>
                            </div>
                        </div>

                        <p class="fs-8 mt-3 mb-3 line-clamp-2">{{ $player->bio ?: 'Este jugador todavía no ha escrito su historia.' }}</p>

                        <div class="d-flex gap-2 mt-auto">
                            <span class="pv-badge"><i class="bi bi-chat-square-text"></i>{{ $player->threads_count }}</span>
                            <span class="pv-badge"><i class="bi bi-people"></i>{{ $player->active_communities_count }}</span>
                            <a href="{{ route('profiles.show', $player) }}" class="btn btn-soft btn-sm ms-auto">
                                Ver perfil <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="pv-pagination">{{ $players->links() }}</div>
    @endif
@endsection
