@extends('layouts.app', ['title' => $session->title])

@php
    $stateLabels = [
        'open' => 'Abierta',
        'full' => 'Llena',
        'past' => 'Finalizada',
        'cancelled' => 'Cancelada',
    ];
    $state = $session->state;
    $memberCount = $session->members->count();
    $availableSlots = $session->availableSlots();
    $skillLabels = config('playverse.skill_levels');
@endphp

@section('content')
    <div class="pv-breadcrumb">
        <a href="{{ route('sessions.index') }}">Partidas coop</a>
        <span>{{ Str::limit($session->title, 60) }}</span>
    </div>

    <section class="pv-session-hero mb-3" style="--session-color: {{ $session->game->color_from }}">
        <div class="row g-4 align-items-center position-relative" style="z-index:1">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('games.show', $session->game) }}" class="pv-badge pv-badge-violet">
                        <i class="bi bi-controller"></i> {{ $session->game->name }}
                    </a>
                    <span class="pv-badge {{ $state === 'open' ? 'pv-badge-lime' : ($state === 'full' ? 'pv-badge-pink' : '') }}">
                        <i class="bi bi-{{ $state === 'cancelled' ? 'x-circle' : ($state === 'past' ? 'check2-circle' : ($state === 'full' ? 'people-fill' : 'broadcast')) }}"></i>
                        {{ $stateLabels[$state] ?? $state }}
                    </span>
                    @if ($session->voice_chat)
                        <span class="pv-badge pv-badge-cyan"><i class="bi bi-mic-fill"></i> Sala de voz</span>
                    @endif
                    @if ($session->community)
                        <a href="{{ route('communities.show', $session->community) }}" class="pv-badge">
                            {{ $session->community->icon }} {{ $session->community->name }}
                        </a>
                    @endif
                </div>

                <h1>{{ $session->title }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 fs-7 text-muted">
                    <span><i class="bi bi-calendar3 me-1 text-lime"></i>{{ $session->scheduled_at->translatedFormat('l d \d\e F') }}</span>
                    <span><i class="bi bi-clock me-1 text-lime"></i>{{ $session->scheduled_at->format('H:i') }}</span>
                    <span><i class="bi bi-display me-1 text-lime"></i>{{ $session->platform }}</span>
                    <span><i class="bi bi-bar-chart me-1 text-lime"></i>{{ $skillLabels[$session->skill_level] ?? $session->skill_level }}</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-flex flex-column gap-2">
                    @if ($canJoin)
                        <form method="POST" action="{{ route('sessions.join', $session) }}">
                            @csrf
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle"></i> Unirme a la partida
                            </button>
                        </form>
                    @elseif ($isMember && $canVoice)
                        <a href="{{ route('sessions.voice', $session) }}" class="btn btn-primary w-100">
                            <i class="bi bi-mic-fill"></i> Entrar a la sala de voz
                        </a>
                    @elseif ($isMember)
                        <span class="btn btn-soft disabled w-100"><i class="bi bi-check2-circle"></i> Ya estás dentro</span>
                    @elseif ($state === 'full')
                        <span class="btn btn-soft disabled w-100"><i class="bi bi-people-fill"></i> Partida llena</span>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-soft flex-fill" data-copy="{{ url()->current() }}" data-bs-toggle="tooltip" title="Copiar enlace de la partida">
                            <i class="bi bi-share"></i> Invitar
                        </button>
                        @if ($isMember)
                            <form method="POST" action="{{ route('sessions.leave', $session) }}" onsubmit="return confirm('¿Salir de esta partida?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost" type="submit" aria-label="Salir de la partida" title="Salir">
                                    <i class="bi bi-box-arrow-right"></i>
                                </button>
                            </form>
                        @endif
                    </div>

                    @if ($canCancel)
                        <form method="POST" action="{{ route('sessions.cancel', $session) }}" onsubmit="return confirm('¿Cancelar esta partida? Se avisará a todos los jugadores.')">
                            @csrf
                            <button class="btn btn-danger-soft w-100 btn-sm" type="submit">
                                <i class="bi bi-x-circle"></i> Cancelar partida
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Sobre la partida</h2>
                </div>
                <p class="pv-thread-body">{{ $session->description }}</p>
            </section>

            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Escuadrón</h2>
                        <p class="fs-8 mb-0 mt-1">{{ $memberCount }} de {{ $session->max_players }} cupos ocupados · {{ $availableSlots }} {{ $availableSlots === 1 ? 'libre' : 'libres' }}</p>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        @for ($slot = 0; $slot < $session->max_players; $slot++)
                            @if ($slot < $memberCount)
                                <span class="pv-slot"><i class="bi bi-person-fill"></i></span>
                            @else
                                <span class="pv-slot pv-slot-empty"><i class="bi bi-plus"></i></span>
                            @endif
                        @endfor
                    </div>
                </div>

                <div class="row g-2">
                    @foreach ($session->members as $member)
                        <div class="col-sm-6">
                            <a href="{{ route('profiles.show', $member) }}" class="pv-friend-card h-100">
                                <x-avatar :user="$member" :show-status="$member->isOnline()" />
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fs-7 fw-semibold text-white text-truncate">{{ $member->name }}</span>
                                        @if ($member->id === $session->host_id)
                                            <span class="pv-badge pv-badge-lime fs-8"><i class="bi bi-star-fill"></i> Anfitrión</span>
                                        @endif
                                    </div>
                                    <div class="fs-8 text-muted">&#64;{{ $member->username }} · Se unió {{ $member->pivot->joined_at ? \Illuminate\Support\Carbon::parse($member->pivot->joined_at)->diffForHumans() : 'recientemente' }}</div>
                                </div>
                                <i class="bi bi-arrow-up-right fs-8 text-muted"></i>
                            </a>
                        </div>
                    @endforeach

                    @for ($slot = 0; $slot < $availableSlots; $slot++)
                        <div class="col-sm-6">
                            <div class="pv-friend-card h-100 opacity-50" style="border-style: dashed">
                                <span class="pv-avatar pv-avatar-sm" style="--pv-avatar-color: var(--pv-border-strong)"><i class="bi bi-plus"></i></span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fs-7 fw-semibold">Cupo libre</div>
                                    <div class="fs-8 text-muted">Invita a alguien de tu squad</div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>

                @if ($canJoin)
                    <div class="pv-rules-box mt-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                        <div>
                            <h4 class="mb-1">¿Te sumas?</h4>
                            <p class="mb-0">Quedan {{ $availableSlots }} cupos. Únete y coordinen la estrategia.</p>
                        </div>
                        <form method="POST" action="{{ route('sessions.join', $session) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm">Unirme ahora</button>
                        </form>
                    </div>
                @endif
            </section>

            @if ($session->voice_chat)
                <section class="pv-panel mb-3">
                    <div class="pv-panel-header">
                        <div>
                            <h2 class="pv-panel-title"><i class="bi bi-mic-fill text-lime me-2"></i>Sala de voz</h2>
                            <p class="fs-8 mb-0 mt-1">Charla privada para los miembros de esta partida.</p>
                        </div>
                        @if ($canVoice)
                            <a href="{{ route('sessions.voice', $session) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </a>
                        @endif
                    </div>
                    @if ($canVoice)
                        <p class="fs-7 mb-0">La sala se abre en una ventana segura de video y voz. Solo los miembros de la partida pueden acceder con su cuenta de PlayVerse.</p>
                    @elseif ($isMember)
                        <p class="fs-7 mb-0">La sala de voz estará disponible cuando la partida esté abierta y próxima a comenzar.</p>
                    @else
                        <p class="fs-7 mb-0">Únete a la partida para poder entrar a la sala de voz.</p>
                    @endif
                </section>
            @endif
        </div>

        <div class="col-xl-4">
            <div class="pv-sidebar-sticky">
                <section class="pv-panel mb-3">
                    <h2 class="pv-panel-title mb-3">Detalles</h2>
                    <div class="pv-session-facts">
                        <div class="pv-session-fact">
                            <span>Fecha</span>
                            <strong>{{ $session->scheduled_at->translatedFormat('d M Y') }}</strong>
                        </div>
                        <div class="pv-session-fact">
                            <span>Hora</span>
                            <strong>{{ $session->scheduled_at->format('H:i') }}</strong>
                        </div>
                        <div class="pv-session-fact">
                            <span>Plataforma</span>
                            <strong>{{ $session->platform }}</strong>
                        </div>
                        <div class="pv-session-fact">
                            <span>Nivel</span>
                            <strong>{{ $skillLabels[$session->skill_level] ?? $session->skill_level }}</strong>
                        </div>
                        <div class="pv-session-fact">
                            <span>Cupos</span>
                            <strong>{{ $memberCount }} / {{ $session->max_players }}</strong>
                        </div>
                        <div class="pv-session-fact">
                            <span>Voz</span>
                            <strong>{{ $session->voice_chat ? 'Incluida' : 'Solo texto' }}</strong>
                        </div>
                    </div>
                </section>

                <section class="pv-panel mb-3">
                    <h2 class="pv-panel-title mb-3">Anfitrión</h2>
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('profiles.show', $session->host) }}">
                            <x-avatar :user="$session->host" size="lg" :show-status="$session->host->isOnline()" />
                        </a>
                        <div class="min-w-0">
                            <a href="{{ route('profiles.show', $session->host) }}" class="fs-7 fw-semibold text-white d-block text-truncate">{{ $session->host->name }}</a>
                            <div class="fs-8 text-muted">&#64;{{ $session->host->username }}</div>
                            <div class="fs-8 {{ $session->host->isOnline() ? 'text-lime' : 'text-muted' }} mt-1">
                                <i class="bi bi-circle-fill me-1" style="font-size:5px"></i>{{ $session->host->isOnline() ? 'En línea' : 'Desconectado' }}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('profiles.show', $session->host) }}" class="btn btn-soft btn-sm flex-fill">Ver perfil</a>
                        @if (! auth()->user()->is($session->host) && auth()->user()->isFriendsWith($session->host))
                            <a href="{{ route('messages.show', $session->host) }}" class="btn btn-soft btn-sm flex-fill"><i class="bi bi-chat-dots"></i> Mensaje</a>
                        @endif
                    </div>
                </section>

                <div class="pv-rules-box">
                    <h4><i class="bi bi-shield-check text-lime me-1"></i>Convivencia en partida</h4>
                    <p class="mb-2">Llega a tiempo, avisa si no puedes y mantén un trato respetuoso. El acoso y el odio no tienen lugar aquí.</p>
                    <a href="{{ route('legal.guidelines') }}" class="fs-8 text-lime" target="_blank">Leer normas completas</a>
                </div>
            </div>
        </div>
    </div>
@endsection
