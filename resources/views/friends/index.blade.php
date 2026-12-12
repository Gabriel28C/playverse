@extends('layouts.app', ['title' => 'Amistades'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-person-hearts"></i> Tu red</div>
            <h1 class="pv-page-title">Amistades y solicitudes.</h1>
            <p class="pv-page-subtitle">Tu squad de confianza. Desde aquí puedes abrir un chat, llamar o conocer a más jugadores.</p>
        </div>
        <a href="{{ route('players.index') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Descubrir jugadores</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="pv-kpi">
                <span class="pv-kpi-icon"><i class="bi bi-people"></i></span>
                <strong>{{ $friends->count() }}</strong>
                <span>Amigos en total</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pv-kpi">
                <span class="pv-kpi-icon"><i class="bi bi-broadcast"></i></span>
                <strong>{{ $onlineFriends->count() }}</strong>
                <span>En línea ahora</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pv-kpi">
                <span class="pv-kpi-icon"><i class="bi bi-person-plus"></i></span>
                <strong>{{ $incomingRequests->count() }}</strong>
                <span>Solicitudes recibidas</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pv-kpi">
                <span class="pv-kpi-icon"><i class="bi bi-send"></i></span>
                <strong>{{ $outgoingRequests->count() }}</strong>
                <span>Solicitudes enviadas</span>
            </div>
        </div>
    </div>

    @if ($incomingRequests->isNotEmpty())
        <section class="pv-panel mb-3">
            <div class="pv-panel-header">
                <div>
                    <h2 class="pv-panel-title">Solicitudes pendientes</h2>
                    <p class="fs-8 mb-0 mt-1">Estas personas quieren unirse a tu red.</p>
                </div>
                <span class="pv-badge pv-badge-lime">{{ $incomingRequests->count() }}</span>
            </div>
            <div class="row g-2">
                @foreach ($incomingRequests as $friendship)
                    <div class="col-md-6">
                        <div class="pv-request-card h-100">
                            <x-avatar :user="$friendship->requester" show-status />
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('profiles.show', $friendship->requester) }}" class="fs-7 fw-semibold text-white">{{ $friendship->requester->name }}</a>
                                <div class="fs-8 text-muted">&#64;{{ $friendship->requester->username }}</div>
                                <div class="fs-8 text-muted">{{ $friendship->created_at->diffForHumans() }}</div>
                            </div>
                            <form method="POST" action="{{ route('friends.accept', $friendship) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">Aceptar</button>
                            </form>
                            <form method="POST" action="{{ route('friends.destroy', $friendship) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" aria-label="Rechazar"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="pv-panel mb-3">
        <div class="pv-panel-header">
            <div>
                <h2 class="pv-panel-title">Tu squad</h2>
                <p class="fs-8 mb-0 mt-1">Personas con las que ya puedes chatear y llamar.</p>
            </div>
            <span class="fs-8 text-muted">{{ $onlineFriends->count() }} en línea</span>
        </div>

        @if ($friends->isEmpty())
            <x-empty-state
                icon="person-hearts"
                title="Tu squad está por armarse"
                message="Descubre jugadores con tus mismos intereses y envíales una solicitud."
            />
        @else
            <div class="row g-2">
                @foreach ($friends->sortByDesc(fn ($friend) => $friend->isOnline()) as $friend)
                    <div class="col-md-6 col-xl-4">
                        <div class="pv-friend-card h-100">
                            <x-avatar :user="$friend" :show-status="$friend->isOnline()" />
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('profiles.show', $friend) }}" class="fs-7 fw-semibold text-white d-block text-truncate">{{ $friend->name }}</a>
                                <div class="fs-8 text-muted">
                                    &#64;{{ $friend->username }}
                                    <span class="mx-1">·</span>
                                    <span class="{{ $friend->isOnline() ? 'text-lime' : '' }}">{{ $friend->isOnline() ? 'En línea' : 'Desconectado' }}</span>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('messages.show', $friend) }}" class="pv-icon-btn" style="width:32px;height:32px" title="Enviar mensaje" aria-label="Enviar mensaje a {{ $friend->name }}">
                                    <i class="bi bi-chat-dots"></i>
                                </a>
                                <form method="POST" action="{{ route('calls.store', $friend) }}">
                                    @csrf
                                    <button type="submit" class="pv-icon-btn" style="width:32px;height:32px" title="Llamar" aria-label="Llamar a {{ $friend->name }}">
                                        <i class="bi bi-camera-video"></i>
                                    </button>
                                </form>
                                <div class="dropdown">
                                    <button class="pv-icon-btn" style="width:32px;height:32px" type="button" data-bs-toggle="dropdown" aria-label="Más opciones">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <form method="POST" action="{{ route('friends.destroy', $friend->friendshipWith(auth()->user())) }}" onsubmit="return confirm('¿Eliminar esta amistad?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-person-dash me-2"></i>Eliminar amistad</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    @if ($outgoingRequests->isNotEmpty())
        <section class="pv-panel">
            <div class="pv-panel-header">
                <h2 class="pv-panel-title">Solicitudes enviadas</h2>
            </div>
            <div class="row g-2">
                @foreach ($outgoingRequests as $friendship)
                    <div class="col-md-6">
                        <div class="pv-request-card">
                            <x-avatar :user="$friendship->addressee" />
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('profiles.show', $friendship->addressee) }}" class="fs-7 fw-semibold text-white">{{ $friendship->addressee->name }}</a>
                                <div class="fs-8 text-muted">Enviada {{ $friendship->created_at->diffForHumans() }}</div>
                            </div>
                            <form method="POST" action="{{ route('friends.destroy', $friendship) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm">Cancelar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
