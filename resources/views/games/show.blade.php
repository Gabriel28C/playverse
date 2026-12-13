@extends('layouts.app', ['title' => $game->name])

@php
    $isFree = $offers->contains(fn ($offer) => $offer->isFree());
    $lowestPrice = $offers
        ->filter(fn ($offer) => $offer->price !== null && ! $offer->isFree())
        ->min('price');
    $installLabel = $offers->isEmpty()
        ? 'Ver opciones'
        : ($isFree ? 'Instalar gratis' : 'Ver dónde comprarlo');
    $requirements = $game->system_requirements ?? [];
    $requirementFields = [
        'os' => ['windows', 'Sistema operativo'],
        'processor' => ['cpu', 'Procesador'],
        'memory' => ['memory', 'Memoria'],
        'graphics' => ['display', 'Gráficos'],
        'storage' => ['device-hdd', 'Almacenamiento'],
    ];

    // Best offer already computed in controller
    $hasBestOffer = $bestOffer !== null;
@endphp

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
                        @if ($stat && $rank)
                            <span class="pv-badge pv-badge-lime"><i class="bi bi-trophy"></i> #{{ $rank }} del {{ $rankingYear }}</span>
                        @endif
                    </div>

                    <h1 class="h2 mb-2">{{ $game->name }}</h1>
                    <p class="mb-0">{{ $game->description }}</p>

                    @if ($game->platforms)
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @foreach ($game->platforms as $platform)
                                <x-platform-badge :platform="$platform" />
                            @endforeach
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="#donde-instalarlo" class="btn btn-primary">
                            <i class="bi bi-download"></i> {{ $installLabel }}
                        </a>
                        <a href="{{ route('sessions.create', ['game' => $game->id]) }}" class="btn btn-soft">
                            <i class="bi bi-crosshair"></i> Crear partida
                        </a>
                        @if ($game->official_url)
                            <a href="{{ $game->official_url }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                                Sitio oficial <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            @if ($hasBestOffer)
                <div class="pv-panel mb-3 pv-best-offer-highlight">
                    <div class="pv-panel-header">
                        <div>
                            <h2 class="pv-panel-title">Mejor opción para ti</h2>
                            <p class="fs-8 mb-0 mt-1">Nuestra recomendación basada en precio, disponibilidad y confianza.</p>
                        </div>
                        <span class="pv-badge pv-badge-lime"><i class="bi bi-stars"></i> Recomendada</span>
                    </div>
                    <x-store-offer :offer="$bestOffer" />
                    <p class="fs-8 text-muted mt-2 mb-0">
                        <i class="bi bi-lightbulb"></i> Esta opción fue seleccionada automáticamente.
                        {{ $bestOffer->is_recommended ? 'Está marcada como recomendada por el equipo.' : 'Es la opción con mejor precio disponible.' }}
                    </p>
                </div>
            @endif

            @if ($friendsWithGame->isNotEmpty())
                <div class="pv-panel mb-3 pv-friends-with-game">
                    <div class="pv-panel-header">
                        <div>
                            <h2 class="pv-panel-title">Tus amigos con este juego</h2>
                            <p class="fs-8 mb-0 mt-1">{{ $friendsWithGame->count() }} amigo{{ $friendsWithGame->count() !== 1 ? 's' : '' }} lo tiene{{ $friendsWithGame->count() !== 1 ? 'n' : '' }} en su catálogo.</p>
                        </div>
                        <span class="pv-badge pv-badge-cyan"><i class="bi bi-people"></i> Amigos</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($friendsWithGame as $friend)
                            @php($pivot = $friend->games->first()?->pivot)
                            <a href="{{ route('profiles.show', $friend) }}" class="pv-friend-mini-card">
                                <x-avatar :user="$friend" size="sm" :show-status="$friend->isOnline()" />
                                <div class="min-w-0">
                                    <div class="fs-7 fw-semibold text-white text-truncate">{{ $friend->name }}</div>
                                    <div class="fs-8 text-muted">
                                        @if ($pivot)
                                            <x-game-status-badge :status="$pivot->status" :hours-played="$pivot->hours_played" class="d-inline-flex" />
                                        @endif
                                    </div>
                                </div>
                                @if ($friend->isOnline())
                                    <span class="pv-online-dot" title="En línea"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('sessions.create', ['game' => $game->id]) }}" class="btn btn-soft btn-sm w-100">
                            <i class="bi bi-crosshair"></i> Organizar partida con amigos
                        </a>
                    </div>
                </div>
            @endif

            <div class="pv-panel mb-3" id="donde-instalarlo">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Dónde instalarlo</h2>
                        <p class="fs-8 mb-0 mt-1">Elige tu tienda y plataforma. Los enlaces abren la página oficial.</p>
                    </div>
                    <span class="pv-badge"><i class="bi bi-shield-check"></i> Tiendas oficiales</span>
                </div>

                @if ($offers->isEmpty())
                    <x-empty-state
                        icon="bag"
                        title="Aún no tenemos enlaces de tienda"
                        message="Estamos reuniendo las opciones oficiales para {{ $game->name }}. Mientras tanto, puedes explorar su comunidad."
                    />
                @else
                    @if ($lowestPrice !== null)
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="pv-badge pv-badge-lime">
                                <i class="bi bi-tag"></i> Desde ${{ number_format((float) $lowestPrice, 0) }} MXN
                            </span>
                            @if ($isFree)
                                <span class="pv-badge pv-badge-cyan"><i class="bi bi-controller"></i> También hay opciones gratuitas</span>
                            @endif
                        </div>
                    @endif

                    <div class="pv-store-offers">
                        @foreach ($offers as $offer)
                            <x-store-offer :offer="$offer" />
                        @endforeach
                    </div>

                    <div class="pv-offer-note mt-3">
                        <i class="bi bi-info-circle"></i>
                        <p class="mb-0">
                            Precios de referencia en MXN. Pueden cambiar según la región, la plataforma o las ofertas
                            de cada tienda. PlayVerse no vende juegos: te lleva a las páginas oficiales para que
                            confirmes el precio final antes de comprar.
                        </p>
                    </div>
                @endif
            </div>

            <div class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Ficha del juego</h2>
                        <p class="fs-8 mb-0 mt-1">Lo esencial antes de instalarlo y entrar a la comunidad.</p>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="pv-session-fact">
                            <span>Desarrollador</span>
                            <strong>{{ $game->developer ?: 'Sin dato' }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="pv-session-fact">
                            <span>Distribuidora</span>
                            <strong>{{ $game->publisher ?: 'Sin dato' }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="pv-session-fact">
                            <span>Lanzamiento</span>
                            <strong>{{ $game->release_date?->translatedFormat('d M Y') ?? 'Sin dato' }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="pv-session-fact">
                            <span>Género</span>
                            <strong>{{ $game->genre }}</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="pv-session-fact">
                            <span>Plataformas</span>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @forelse ($game->platforms ?? [] as $platform)
                                    <x-platform-badge :platform="$platform" />
                                @empty
                                    <span class="fs-8 text-muted">Sin dato</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pv-panel mb-3" id="requisitos">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Requisitos del equipo</h2>
                        <p class="fs-8 mb-0 mt-1">Compara tu PC con los requisitos mínimos y recomendados.</p>
                    </div>
                    <span class="pv-badge"><i class="bi bi-pc-display"></i> PC</span>
                </div>

                @if (empty($requirements['minimum']) && empty($requirements['recommended']))
                    <x-empty-state
                        icon="pc-display"
                        title="Aún no tenemos requisitos para este juego"
                        message="Estamos completando la ficha técnica. Mientras tanto, revisa los requisitos en la tienda oficial."
                    />
                @else
                    <div class="row g-3">
                        @foreach (['minimum' => 'Mínimos', 'recommended' => 'Recomendados'] as $level => $label)
                            @php($specs = $requirements[$level] ?? [])
                            <div class="col-lg-6">
                                <div @class(['pv-requirements-card', 'is-recommended' => $level === 'recommended'])>
                                    <div class="pv-requirements-head">
                                        <span @class(['pv-badge', 'pv-badge-lime' => $level === 'recommended'])>{{ $label }}</span>
                                        <span class="fs-8 text-muted">{{ $level === 'minimum' ? 'Para jugar' : 'Para jugar fluido' }}</span>
                                    </div>

                                    @if (empty($specs))
                                        <p class="fs-8 text-muted mb-0">No disponible.</p>
                                    @else
                                        <div class="pv-requirements-list">
                                            @foreach ($requirementFields as $field => [$icon, $fieldLabel])
                                                @if (! empty($specs[$field]))
                                                    <div class="pv-requirement">
                                                        <span class="pv-requirement-label"><i class="bi bi-{{ $icon }}"></i>{{ $fieldLabel }}</span>
                                                        <span class="pv-requirement-value">{{ $specs[$field] }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>

                                        @if (! empty($specs['notes']))
                                            <p class="pv-requirement-note"><i class="bi bi-info-circle"></i>{{ $specs['notes'] }}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pv-compat-check mt-3" data-compat-check>
                        <div class="d-flex align-items-start gap-2 mb-3">
                            <span class="pv-compat-icon"><i class="bi bi-check2-circle"></i></span>
                            <div>
                                <h3 class="h6 mb-1">¿Tu equipo es compatible?</h3>
                                <p class="fs-8 mb-0">Marca lo que cumpla tu equipo. Es una guía rápida: si tienes dudas, compara las especificaciones de arriba.</p>
                            </div>
                        </div>

                        <div class="row g-2">
                            @foreach ([
                                'Mi sistema operativo es compatible',
                                'Tengo la memoria RAM mínima',
                                'Mi tarjeta gráfica cumple los requisitos',
                                'Tengo el espacio libre necesario',
                            ] as $item)
                                <div class="col-md-6">
                                    <label class="pv-check-item">
                                        <input type="checkbox" data-compat-item>
                                        <span>{{ $item }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="pv-compat-result" data-compat-result hidden></div>
                    </div>
                @endif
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
            @if ($stat)
                <div class="pv-panel pv-rank-spotlight mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="pv-page-kicker mb-0"><i class="bi bi-trophy"></i> Ranking {{ $rankingYear }}</span>
                        <a href="{{ route('games.ranking', ['anio' => $rankingYear]) }}" class="fs-8 text-lime">Ver top</a>
                    </div>
                    <div class="d-flex align-items-end gap-2 mt-2">
                        <span class="pv-rank-spotlight-number">#{{ $rank }}</span>
                        <div class="pb-1">
                            <strong class="d-block">{{ number_format($stat->active_players) }}</strong>
                            <span class="fs-8 text-muted">jugadores activos</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="pv-badge pv-badge-lime">
                            <i class="bi bi-graph-up-arrow"></i>
                            Pico: {{ $stat->peak_players ? number_format($stat->peak_players) : '—' }}
                        </span>
                        <span class="pv-badge"><i class="bi bi-calendar3"></i> {{ $rankingYear }}</span>
                    </div>
                </div>
            @endif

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
