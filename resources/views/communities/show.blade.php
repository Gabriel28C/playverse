@extends('layouts.app', ['title' => $community->name])

@php
    $isOwner = auth()->id() === $community->owner_id;
    $isPending = $membership?->status === 'pending';
    $roleLabels = ['owner' => 'Propietario', 'moderator' => 'Moderador', 'member' => 'Miembro'];
@endphp

@section('content')
    <div class="pv-community-hero" style="--community-color: {{ $community->accent_color }}">
        <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <div class="pv-community-hero-icon">{{ $community->icon }}</div>
                    <div>
                        <a href="{{ route('games.show', $community->game) }}" class="pv-badge pv-badge-violet mb-2">
                            <i class="bi bi-controller"></i> {{ $community->game->name }}
                        </a>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if ($community->visibility === 'private')
                                <span class="pv-badge"><i class="bi bi-lock-fill"></i> Privada</span>
                            @else
                                <span class="pv-badge"><i class="bi bi-globe2"></i> Pública</span>
                            @endif
                            @if ($isPending)
                                <span class="pv-badge pv-badge-pink">Solicitud pendiente</span>
                            @endif
                        </div>
                    </div>
                </div>

                <h1>{{ $community->name }}</h1>
                <p class="pv-community-hero-tagline">{{ $community->tagline }}</p>

                <div class="pv-community-stats">
                    <span><strong>{{ number_format($community->members_count) }}</strong> miembros</span>
                    <span><strong>{{ number_format($community->threads_count) }}</strong> temas</span>
                    <span><i class="bi bi-person-badge me-1"></i>Fundada por <a href="{{ route('profiles.show', $community->owner) }}" class="text-white">{{ $community->owner->name }}</a></span>
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $community->created_at->translatedFormat('M Y') }}</span>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    @if ($isMember)
                        <a href="{{ route('threads.create', $community) }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Nuevo tema
                        </a>
                    @elseif ($isPending)
                        <span class="btn btn-soft disabled"><i class="bi bi-hourglass-split"></i> Esperando aprobación</span>
                    @else
                        <form method="POST" action="{{ route('communities.join', $community) }}">
                            @csrf
                            <button class="btn btn-primary">
                                <i class="bi bi-door-open"></i> {{ $community->visibility === 'private' ? 'Solicitar ingreso' : 'Unirme' }}
                            </button>
                        </form>
                    @endif

                    <button type="button" class="btn btn-soft" data-copy="{{ url()->current() }}" data-bs-toggle="tooltip" title="Copiar enlace de invitación">
                        <i class="bi bi-share"></i> Compartir
                    </button>

                    @if ($canManage)
                        <div class="dropdown">
                            <button class="btn btn-soft" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Administrar comunidad">
                                <i class="bi bi-sliders"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('communities.edit', $community) }}"><i class="bi bi-pencil me-2"></i>Editar comunidad</a></li>
                                <li><a class="dropdown-item" href="#gestion"><i class="bi bi-people me-2"></i>Gestionar miembros</a></li>
                                @if (! $isOwner && $isMember)
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('communities.leave', $community) }}" onsubmit="return confirm('¿Quieres abandonar esta comunidad?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Abandonar</button>
                                        </form>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @elseif ($isMember)
                        <form method="POST" action="{{ route('communities.leave', $community) }}" onsubmit="return confirm('¿Quieres abandonar esta comunidad?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost" type="submit" title="Abandonar comunidad"><i class="bi bi-box-arrow-right"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <nav class="pv-tab-nav" aria-label="Secciones de la comunidad">
        <a href="#foro" class="active"><i class="bi bi-chat-square-text"></i> Foro</a>
        <a href="#miembros"><i class="bi bi-people"></i> Miembros <span class="opacity-50">{{ $community->members_count }}</span></a>
        <a href="#partidas"><i class="bi bi-crosshair"></i> Partidas</a>
        <a href="#normas"><i class="bi bi-shield-check"></i> Normas</a>
        @if ($canManage)
            <a href="#gestion"><i class="bi bi-sliders"></i> Gestión</a>
        @endif
    </nav>

    <div class="row g-3">
        <div class="col-xl-8">
            @if (! $canViewContent)
                <div class="pv-panel">
                    <div class="pv-empty py-5">
                        <div class="pv-empty-icon"><i class="bi bi-lock-fill"></i></div>
                        <h3>Esta comunidad es privada</h3>
                        <p>Su foro y sus miembros solo son visibles para personas aprobadas. Envía una solicitud para que el equipo de la comunidad la revise.</p>
                        @if ($isPending)
                            <div class="mt-3"><span class="pv-badge pv-badge-pink"><i class="bi bi-hourglass-split"></i> Solicitud pendiente</span></div>
                        @else
                            <form method="POST" action="{{ route('communities.join', $community) }}" class="mt-3">
                                @csrf
                                <button class="btn btn-primary"><i class="bi bi-door-open"></i> Solicitar ingreso</button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <section class="pv-panel" id="foro">
                    <div class="pv-panel-header">
                        <div>
                            <h2 class="pv-panel-title">Foro de la comunidad</h2>
                            <p class="fs-8 mb-0 mt-1">Conversaciones, dudas y estrategias del squad.</p>
                        </div>
                        @if ($isMember)
                            <a href="{{ route('threads.create', $community) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil-square"></i> Abrir tema
                            </a>
                        @endif
                    </div>

                    @if ($threads && ($threads->total() > 0 || request('q')))
                        <form method="GET" action="{{ route('communities.show', $community) }}#foro" class="mb-3">
                            <div class="pv-filter-search">
                                <i class="bi bi-search"></i>
                                <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Buscar dentro del foro..." aria-label="Buscar en el foro">
                            </div>
                        </form>
                    @endif

                    <div class="d-flex flex-column gap-2">
                        @forelse ($threads ?? [] as $thread)
                            <a href="{{ route('threads.show', $thread) }}" class="pv-thread-row {{ $thread->is_pinned ? 'pv-thread-row-pinned' : '' }}">
                                <x-avatar :user="$thread->user" />
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        @if ($thread->is_pinned)
                                            <span class="pv-badge pv-badge-lime fs-8"><i class="bi bi-pin-angle-fill"></i> Fijado</span>
                                        @endif
                                        @if ($thread->is_locked)
                                            <span class="pv-badge fs-8"><i class="bi bi-lock-fill"></i> Cerrado</span>
                                        @endif
                                    </div>
                                    <span class="pv-thread-title">{{ $thread->title }}</span>
                                    <p class="pv-thread-excerpt line-clamp-2">{{ Str::limit(strip_tags($thread->body), 150) }}</p>
                                    <div class="pv-thread-meta">
                                        <span><i class="bi bi-person me-1"></i>{{ $thread->user->name }}</span>
                                        <span><i class="bi bi-clock me-1"></i>{{ $thread->last_activity_at?->diffForHumans() ?? $thread->created_at->diffForHumans() }}</span>
                                        <span><i class="bi bi-eye me-1"></i>{{ number_format($thread->views_count) }}</span>
                                    </div>
                                </div>
                                <div class="pv-thread-stats">
                                    <span><i class="bi bi-chat-dots"></i> {{ $thread->replies_count }}</span>
                                    <span><i class="bi bi-heart"></i> {{ $thread->likes_count }}</span>
                                </div>
                            </a>
                        @empty
                            <x-empty-state
                                icon="chat-square-text"
                                :title="request('q') ? 'Sin resultados para esa búsqueda' : 'El foro está esperando su primera conversación'"
                                :message="request('q') ? 'Prueba con otras palabras.' : 'Abre un tema y dale vida a la comunidad.'"
                            />
                        @endforelse
                    </div>

                    @if ($threads && $threads->hasPages())
                        <div class="pv-pagination">{{ $threads->fragment('foro')->links() }}</div>
                    @endif

                    @if (! $isMember)
                        <div class="pv-rules-box mt-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                            <div>
                                <h4 class="mb-1">¿Te gusta este espacio?</h4>
                                <p class="mb-0">Únete para abrir temas, responder y entrar a las partidas.</p>
                            </div>
                            <form method="POST" action="{{ route('communities.join', $community) }}">
                                @csrf
                                <button class="btn btn-primary btn-sm flex-shrink-0">Unirme a la comunidad</button>
                            </form>
                        </div>
                    @endif
                </section>

                @if ($canManage)
                    <section class="pv-panel mt-3" id="gestion">
                        <div class="pv-panel-header">
                            <div>
                                <h2 class="pv-panel-title"><i class="bi bi-shield-check text-lime me-2"></i>Gestión de la comunidad</h2>
                                <p class="fs-8 mb-0 mt-1">Revisa solicitudes y administra roles.</p>
                            </div>
                            <a href="{{ route('communities.edit', $community) }}" class="btn btn-soft btn-sm"><i class="bi bi-sliders"></i> Ajustes</a>
                        </div>

                        @if ($pendingRequests->isNotEmpty())
                            <h3 class="pv-section-label">Solicitudes pendientes · {{ $pendingRequests->count() }}</h3>
                            <div class="d-flex flex-column gap-2 mb-4">
                                @foreach ($pendingRequests as $requestMembership)
                                    <div class="pv-request-card">
                                        <x-avatar :user="$requestMembership->user" />
                                        <div class="flex-grow-1 min-w-0">
                                            <a href="{{ route('profiles.show', $requestMembership->user) }}" class="fs-7 fw-semibold text-white">{{ $requestMembership->user->name }}</a>
                                            <div class="fs-8 text-muted">Solicitó unirse {{ $requestMembership->created_at->diffForHumans() }}</div>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <form method="POST" action="{{ route('communities.requests.approve', [$community, $requestMembership]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-primary btn-sm">Aprobar</button>
                                            </form>
                                            <form method="POST" action="{{ route('communities.requests.reject', [$community, $requestMembership]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-ghost btn-sm">Rechazar</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="pv-section-label mb-0">Miembros activos · {{ $community->members_count }}</h3>
                            <button class="btn btn-ghost btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#memberManagement">
                                Administrar <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>

                        <div class="collapse" id="memberManagement">
                            <div class="table-responsive mt-2">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Miembro</th>
                                            <th>Rol</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($managementMembers as $member)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <x-avatar :user="$member" size="sm" />
                                                        <div>
                                                            <a href="{{ route('profiles.show', $member) }}" class="text-white fw-semibold">{{ $member->name }}</a>
                                                            <div class="fs-8 text-muted">&#64;{{ $member->username }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="pv-badge {{ $member->pivot->role === 'owner' ? 'pv-badge-lime' : '' }}">
                                                        {{ $roleLabels[$member->pivot->role] ?? $member->pivot->role }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1 justify-content-end">
                                                        @if ($isOwner && $member->pivot->role !== 'owner')
                                                            <form method="POST" action="{{ route('communities.members.moderator', [$community, $member->pivot->id]) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button class="btn btn-soft btn-sm" type="submit" title="{{ $member->pivot->role === 'moderator' ? 'Quitar moderador' : 'Hacer moderador' }}">
                                                                    <i class="bi bi-shield-{{ $member->pivot->role === 'moderator' ? 'minus' : 'plus' }}"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        @if ($member->pivot->role !== 'owner' && ($isOwner || $member->pivot->role !== 'moderator'))
                                                            <form method="POST" action="{{ route('communities.members.remove', [$community, $member->pivot->id]) }}" onsubmit="return confirm('¿Eliminar a {{ addslashes($member->name) }} de la comunidad?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger-soft btn-sm" type="submit" title="Eliminar miembro">
                                                                    <i class="bi bi-person-x"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        </div>

        <div class="col-xl-4">
            <div class="pv-sidebar-sticky">
                <section class="pv-panel mb-3" id="miembros">
                    <div class="pv-panel-header">
                        <h2 class="pv-panel-title">Sobre la comunidad</h2>
                        <span class="pv-badge" style="color: {{ $community->accent_color }}">{{ $community->icon }}</span>
                    </div>
                    <p class="fs-7" style="white-space: pre-line">{{ $community->description }}</p>
                    <div class="d-flex align-items-center gap-2 p-2 rounded-3 mb-2" style="background: var(--pv-surface-2)">
                        <x-avatar :user="$community->owner" size="sm" />
                        <div class="min-w-0">
                            <div class="fs-8 text-muted">Propietario</div>
                            <a href="{{ route('profiles.show', $community->owner) }}" class="fs-7 fw-semibold text-white">{{ $community->owner->name }}</a>
                        </div>
                        <i class="bi bi-patch-check-fill text-lime ms-auto"></i>
                    </div>
                    <div class="pv-divider my-3"></div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h3 class="pv-section-label mb-0">Miembros</h3>
                        <span class="fs-8 text-muted">{{ $community->members_count }}</span>
                    </div>
                    @forelse ($members as $member)
                        <div class="pv-member-item">
                            <x-avatar :user="$member" size="sm" :show-status="$member->isOnline()" />
                            <a href="{{ route('profiles.show', $member) }}" class="text-white text-truncate">{{ $member->name }}</a>
                            @if ($member->pivot->role !== 'member')
                                <span class="pv-member-role">{{ $roleLabels[$member->pivot->role] ?? $member->pivot->role }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="fs-8 mb-0">Aún no hay miembros visibles.</p>
                    @endforelse
                </section>

                <section class="pv-panel mb-3" id="partidas">
                    <div class="pv-panel-header">
                        <h2 class="pv-panel-title">Partidas próximas</h2>
                        @if ($isMember)
                            <a href="{{ route('sessions.create', ['community' => $community->id]) }}" class="btn btn-ghost btn-sm"><i class="bi bi-plus-lg"></i></a>
                        @endif
                    </div>
                    @forelse ($sessions as $session)
                        <a href="{{ route('sessions.show', $session) }}" class="d-flex gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                            <div class="pv-session-date flex-shrink-0">
                                <strong>{{ $session->scheduled_at->format('d') }}</strong>
                                <small>{{ strtoupper($session->scheduled_at->translatedFormat('M')) }}</small>
                            </div>
                            <div class="min-w-0">
                                <div class="fs-7 fw-semibold text-white line-clamp-2">{{ $session->title }}</div>
                                <div class="fs-8 text-muted mt-1">{{ $session->game->name }} · {{ $session->members_count }}/{{ $session->max_players }}</div>
                            </div>
                        </a>
                    @empty
                        <p class="fs-8 mb-0">No hay partidas programadas.</p>
                    @endforelse
                </section>

                <section class="pv-panel" id="normas">
                    <div class="pv-panel-header">
                        <h2 class="pv-panel-title"><i class="bi bi-shield-check text-lime me-2"></i>Normas</h2>
                    </div>
                    <div class="pv-rules-box">
                        <p>{{ $community->rules ?: "Respeto ante todo.\nNada de mensajes de odio, acoso o discriminación.\nUsa los canales correctos y evita el spam.\nLa moderación puede retirar contenido que rompa estas reglas." }}</p>
                    </div>
                    <a href="{{ route('legal.guidelines') }}" class="d-inline-block fs-8 text-muted mt-2" target="_blank">
                        Normas generales de PlayVerse <i class="bi bi-arrow-up-right"></i>
                    </a>
                </section>
            </div>
        </div>
    </div>
@endsection
