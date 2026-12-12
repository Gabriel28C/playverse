@extends('layouts.app', ['title' => 'Inicio'])

@php
    $hour = (int) now()->format('H');
    $greeting = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
    $firstName = explode(' ', trim($user->name))[0];
@endphp

@section('content')
    <div class="pv-welcome">
        <div class="row align-items-end g-3">
            <div class="col-lg-8">
                <div class="pv-page-kicker">
                    <span class="d-inline-block rounded-circle" style="width:7px;height:7px;background:var(--pv-lime)"></span>
                    {{ now()->translatedFormat('l, d \d\e F') }}
                </div>
                <h1>{{ $greeting }}, {{ $firstName }}.</h1>
                <p>Tu comunidad está despierta. Mira qué está pasando y arma la próxima partida.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('sessions.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Crear partida
                    </a>
                    <a href="{{ route('threads.create', $myCommunities->first() ?? 0) }}" class="btn btn-soft btn-sm {{ $myCommunities->isEmpty() ? 'd-none' : '' }}">
                        <i class="bi bi-pencil-square"></i> Abrir un tema
                    </a>
                    <a href="{{ route('communities.create') }}" class="btn btn-ghost btn-sm">
                        Fundar comunidad <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pv-card p-3" style="background: rgba(8,11,17,.28)">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-8 letter-spacing text-muted">Tu estado</span>
                        <span class="pv-badge pv-badge-lime"><i class="bi bi-broadcast"></i> En línea</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <x-avatar :user="$user" showStatus />
                        <div class="min-w-0">
                            <div class="fs-7 fw-semibold text-truncate">{{ $user->name }}</div>
                            <a href="{{ route('profiles.show', $user) }}" class="fs-8 text-muted">Ver mi perfil <i class="bi bi-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pv-kpi-row">
        <div class="pv-kpi">
            <span class="pv-kpi-icon"><i class="bi bi-people"></i></span>
            <strong>{{ $myCommunities->count() }}</strong>
            <span>{{ $myCommunities->count() === 1 ? 'Comunidad' : 'Comunidades' }} en tu órbita</span>
        </div>
        <div class="pv-kpi">
            <span class="pv-kpi-icon"><i class="bi bi-person-hearts"></i></span>
            <strong>{{ $friends->count() }}</strong>
            <span>{{ $onlineFriends->count() }} en línea ahora</span>
        </div>
        <div class="pv-kpi">
            <span class="pv-kpi-icon"><i class="bi bi-crosshair"></i></span>
            <strong>{{ $upcomingSessions->count() }}</strong>
            <span>Partidas coop próximas</span>
        </div>
        <div class="pv-kpi">
            <span class="pv-kpi-icon"><i class="bi bi-chat-square-text"></i></span>
            <strong>{{ $threadFeed->sum('replies_count') }}</strong>
            <span>Respuestas en tu feed</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            @if ($incomingRequests->isNotEmpty())
                <div class="pv-panel mb-3" style="border-color: rgba(193,255,69,.16); background: linear-gradient(100deg, rgba(193,255,69,.045), var(--pv-surface) 40%)">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="pv-panel-title"><i class="bi bi-person-plus text-lime me-2"></i>Solicitudes de amistad</h2>
                        <a href="{{ route('friends.index') }}" class="fs-8 text-lime">Ver todas</a>
                    </div>
                    @foreach ($incomingRequests as $friendship)
                        <div class="d-flex flex-wrap align-items-center gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                            <x-avatar :user="$friendship->requester" size="sm" />
                            <div class="flex-grow-1 min-w-0">
                                <a href="{{ route('profiles.show', $friendship->requester) }}" class="fs-7 fw-semibold text-white">{{ $friendship->requester->name }}</a>
                                <div class="fs-8 text-muted">quiere unirse a tu squad</div>
                            </div>
                            <form method="POST" action="{{ route('friends.accept', $friendship) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">Aceptar</button>
                            </form>
                            <form method="POST" action="{{ route('friends.destroy', $friendship) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" aria-label="Rechazar solicitud"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Actividad de tu círculo</h2>
                        <p class="fs-8 mb-0 mt-1">Lo último de tus comunidades y espacios públicos.</p>
                    </div>
                    <a href="{{ route('communities.index') }}" class="btn btn-ghost btn-sm">Explorar <i class="bi bi-arrow-right"></i></a>
                </div>

                @forelse ($threadFeed as $thread)
                    <a href="{{ route('threads.show', $thread) }}" class="d-flex gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <x-avatar :user="$thread->user" />
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="fs-8 fw-semibold" style="color: {{ $thread->community->game->color_from }}">{{ $thread->community->icon }} {{ $thread->community->name }}</span>
                                @if ($thread->is_pinned)
                                    <span class="pv-badge fs-8 pv-badge-lime"><i class="bi bi-pin-angle"></i> Fijado</span>
                                @endif
                            </div>
                            <div class="fw-semibold text-white line-clamp-1">{{ $thread->title }}</div>
                            <div class="pv-thread-meta">
                                <span><i class="bi bi-person me-1"></i>{{ $thread->user->name }}</span>
                                <span><i class="bi bi-clock me-1"></i>{{ $thread->last_activity_at?->diffForHumans() }}</span>
                                <span><i class="bi bi-chat-dots me-1"></i>{{ $thread->replies_count }} respuestas</span>
                            </div>
                        </div>
                        <i class="bi bi-arrow-up-right text-muted align-self-center d-none d-sm-block"></i>
                    </a>
                @empty
                    <x-empty-state
                        icon="chat-square-text"
                        title="Tu feed está esperando"
                        message="Únete a una comunidad o abre el primer tema para empezar la conversación."
                    />
                @endforelse
            </section>

            <section class="pv-panel">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Tus comunidades</h2>
                        <p class="fs-8 mb-0 mt-1">Los lugares donde ya eres parte del squad.</p>
                    </div>
                    <a href="{{ route('communities.index') }}" class="btn btn-ghost btn-sm">Ver todas</a>
                </div>

                <div class="row g-2">
                    @forelse ($myCommunities as $community)
                        <div class="col-sm-6">
                            <a href="{{ route('communities.show', $community) }}" class="pv-community-mini rounded-3">
                                <span class="pv-community-mini-icon" style="border-color: {{ $community->accent_color }}33">{{ $community->icon }}</span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fs-7 fw-semibold text-truncate">{{ $community->name }}</div>
                                    <div class="fs-8 text-muted">{{ $community->game->name }} · {{ $community->members_count }} miembros</div>
                                </div>
                                <i class="bi bi-chevron-right fs-8 text-muted"></i>
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3 rounded-3" style="background: var(--pv-surface-2)">
                                <div>
                                    <div class="fs-7 fw-semibold text-white">Todavía no tienes una comunidad</div>
                                    <div class="fs-8 text-muted">Encuentra tu juego y crea un espacio con tu propio estilo.</div>
                                </div>
                                <a href="{{ route('communities.create') }}" class="btn btn-primary btn-sm">Crear comunidad</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title"><span class="d-inline-block rounded-circle me-1" style="width:7px;height:7px;background:var(--pv-lime)"></span> Squad en línea</h2>
                    </div>
                    <a href="{{ route('friends.index') }}" class="fs-8 text-lime">Amistades</a>
                </div>

                @forelse ($onlineFriends as $friend)
                    <div class="d-flex align-items-center gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <x-avatar :user="$friend" showStatus />
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('profiles.show', $friend) }}" class="fs-7 fw-semibold text-white d-block text-truncate">{{ $friend->name }}</a>
                            <div class="fs-8 text-muted">@{{ $friend->username }}</div>
                        </div>
                        <a href="{{ route('messages.show', $friend) }}" class="pv-icon-btn" style="width:31px;height:31px" aria-label="Enviar mensaje a {{ $friend->name }}">
                            <i class="bi bi-chat-dots"></i>
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-person-hearts fs-3 text-muted d-block mb-2"></i>
                        <p class="fs-8 mb-2">Nadie en línea ahora mismo.</p>
                        <a href="{{ route('players.index') }}" class="btn btn-soft btn-sm">Descubrir jugadores</a>
                    </div>
                @endforelse

                @if ($friends->count() > $onlineFriends->count())
                    <button class="btn btn-ghost btn-sm w-100 mt-2" data-bs-toggle="collapse" data-bs-target="#offlineFriends">
                        Ver {{ $friends->count() - $onlineFriends->count() }} desconectados <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="offlineFriends">
                        @foreach ($friends->whereNotIn('id', $onlineFriends->pluck('id')) as $friend)
                            <a href="{{ route('profiles.show', $friend) }}" class="d-flex align-items-center gap-2 py-2 opacity-50">
                                <x-avatar :user="$friend" size="sm" />
                                <span class="fs-8">{{ $friend->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Próximas partidas</h2>
                    <a href="{{ route('sessions.index') }}" class="fs-8 text-lime">Ver agenda</a>
                </div>

                @forelse ($upcomingSessions as $session)
                    <a href="{{ route('sessions.show', $session) }}" class="d-flex gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <div class="pv-session-date flex-shrink-0" style="width:44px;height:48px">
                            <strong style="font-size:.95rem">{{ $session->scheduled_at->format('d') }}</strong>
                            <small>{{ strtoupper($session->scheduled_at->translatedFormat('M')) }}</small>
                        </div>
                        <div class="min-w-0">
                            <div class="fs-7 fw-semibold text-white line-clamp-1">{{ $session->title }}</div>
                            <div class="fs-8 text-muted mt-1">{{ $session->game->name }} · {{ $session->scheduled_at->format('H:i') }}</div>
                            <div class="fs-8 text-muted mt-1"><i class="bi bi-people me-1"></i>{{ $session->members_count }}/{{ $session->max_players }} jugadores</div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar2-week fs-3 text-muted d-block mb-2"></i>
                        <p class="fs-8 mb-2">No hay partidas próximas.</p>
                        <a href="{{ route('sessions.create') }}" class="btn btn-soft btn-sm">Crear una</a>
                    </div>
                @endforelse
            </section>

            <section class="pv-panel">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Para tu radar</h2>
                </div>
                @forelse ($recommendedCommunities as $community)
                    <a href="{{ route('communities.show', $community) }}" class="d-flex align-items-center gap-2 py-2 mb-1">
                        <span class="pv-community-mini-icon">{{ $community->icon }}</span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white text-truncate">{{ $community->name }}</div>
                            <div class="fs-8 text-muted">{{ $community->game->name }} · {{ $community->members_count }} miembros</div>
                        </div>
                        <i class="bi bi-plus-circle text-lime"></i>
                    </a>
                @empty
                    <p class="fs-8 mb-0">Pronto habrá más comunidades para descubrir.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
