@extends('layouts.guest', ['title' => 'PlayVerse — Tu próxima partida empieza aquí'])

@section('content')
    @if (session()->has('success') || $errors->any())
        <div class="container">
            <x-flash />
        </div>
    @endif

    <section class="pv-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="pv-eyebrow">
                        <span class="pv-eyebrow-pill">Nuevo</span>
                        Comunidades hechas por jugadores, para jugadores
                        <i class="bi bi-arrow-up-right text-lime"></i>
                    </div>

                    <h1 class="pv-hero-title text-balance">
                        Encuentra tu <em>squad</em>.<br>
                        <span class="pv-outline">Juega</span> en comunidad.
                    </h1>

                    <p class="pv-hero-copy">
                        Crea comunidades de tus juegos favoritos, arma partidas cooperativas,
                        habla por videollamada y conoce a gente que juega como tú. Sin ruido, sin toxicidad.
                    </p>

                    <div class="pv-hero-actions">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                                Entrar a PlayVerse <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ route('communities.create') }}" class="btn btn-outline-light btn-lg">
                                Crear comunidad <i class="bi bi-plus-lg"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                                Crear mi cuenta <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                                Ya tengo cuenta
                            </a>
                        @endauth
                    </div>

                    <div class="pv-hero-stats">
                        <div class="pv-hero-stat">
                            <strong>{{ number_format($stats['players']) }}+</strong>
                            <span>Jugadores registrados</span>
                        </div>
                        <div class="pv-hero-stat">
                            <strong>{{ number_format($stats['communities']) }}</strong>
                            <span>Comunidades activas</span>
                        </div>
                        <div class="pv-hero-stat">
                            <strong>{{ number_format($stats['threads']) }}</strong>
                            <span>Conversaciones</span>
                        </div>
                        <div class="pv-hero-stat">
                            <strong>{{ number_format($stats['sessions']) }}</strong>
                            <span>Partidas próximas</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="pv-hero-art" aria-hidden="true">
                        <div class="pv-orbit"></div>
                        <div class="pv-hero-core">
                            <i class="bi bi-controller"></i>
                        </div>

                        <div class="pv-float-card pv-float-card-a">
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :user="(object) ['initials' => 'LK', 'name' => 'Luna', 'avatar_color' => '#8b6cff']" size="sm" />
                                <div class="flex-grow-1 min-w-0">
                                    <div class="pv-float-title text-truncate">LunaKitsune</div>
                                    <div class="fs-8 text-muted">@lunakitsune</div>
                                </div>
                                <span class="badge pv-badge-lime"><i class="bi bi-broadcast"></i> En línea</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-3 p-2 rounded-3" style="background: rgba(255,255,255,.035)">
                                <span class="pv-live-bars"><span></span><span></span><span></span><span></span><span></span></span>
                                <span class="fs-8 text-muted">Llamada de voz · 04:32</span>
                                <i class="bi bi-mic-fill text-lime ms-auto"></i>
                            </div>
                        </div>

                        <div class="pv-float-card pv-float-card-b">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-grid rounded-3" style="width:32px;height:32px;place-items:center;background:rgba(193,255,69,.1);color:var(--pv-lime)">🎮</span>
                                <div>
                                    <div class="pv-float-title">Squad nocturno</div>
                                    <div class="fs-8 text-muted">Valorant · 5 jugadores</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="pv-stack">
                                    @foreach ([['N','#c1ff45'], ['M','#42e8ff'], ['S','#ff5bc8'], ['+','#8b6cff']] as [$initial, $color])
                                        <span class="pv-avatar pv-avatar-sm" style="--pv-avatar-color: {{ $color }}">{{ $initial }}</span>
                                    @endforeach
                                </div>
                                <span class="fs-8 text-lime">Hoy · 21:30</span>
                            </div>
                        </div>

                        <div class="pv-float-card pv-float-card-c">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="pv-avatar pv-avatar-sm" style="--pv-avatar-color: #ff5bc8">R</span>
                                <div class="fs-8 text-muted"><strong class="text-white">Razor</strong> abrió un tema</div>
                            </div>
                            <div class="pv-float-title fs-7">¿Mejores builds para cooperativo?</div>
                            <div class="fs-8 text-muted mt-2"><i class="bi bi-chat-dots me-1"></i>24 respuestas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="pv-ticker" aria-hidden="true">
        <div class="pv-ticker-track">
            @php
                $tickerNames = ['VALORANT', 'MINECRAFT', 'LEAGUE OF LEGENDS', 'COUNTER-STRIKE 2', 'FORTNITE', 'ELDEN RING', 'APEX LEGENDS', 'ROCKET LEAGUE'];
            @endphp
            @for ($i = 0; $i < 2; $i++)
                @foreach ($tickerNames as $name)
                    <span><i class="bi bi-asterisk"></i>{{ $name }}</span>
                @endforeach
            @endfor
        </div>
    </div>

    <section class="pv-section" id="juegos">
        <div class="container">
            <div class="pv-section-heading">
                <div>
                    <div class="pv-page-kicker">Encuentra tu terreno</div>
                    <h2>Un universo para cada forma de jugar.</h2>
                </div>
                <div>
                    <p class="mb-3">Explora por juego y entra a una comunidad que ya está hablando de lo que a ti te importa.</p>
                    <a href="{{ auth()->check() ? route('games.index') : route('register') }}" class="btn btn-soft">
                        Ver todos los juegos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                @forelse ($featuredGames as $game)
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ auth()->check() ? route('games.show', $game) : route('register') }}" class="pv-game-card">
                            <x-game-cover :game="$game" />
                            <div class="pv-game-card-info">
                                <div>
                                    <div class="fw-semibold text-white">{{ $game->name }}</div>
                                    <div class="fs-8 text-muted">{{ $game->genre }}</div>
                                </div>
                                <span class="pv-badge">{{ $game->communities_count }} {{ $game->communities_count === 1 ? 'comunidad' : 'comunidades' }}</span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pv-panel">
                            <x-empty-state icon="controller" title="Estamos preparando los juegos" message="Muy pronto habrá categorías para explorar." />
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pv-section pt-0">
        <div class="container">
            <div class="pv-section-heading">
                <div>
                    <div class="pv-page-kicker">Mucho más que un foro</div>
                    <h2>Todo lo que pasa cuando dejas de jugar solo.</h2>
                </div>
                <p>Conversación, voz y partidas en el mismo lugar. Sin saltar entre cinco apps distintas.</p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="pv-feature-card" style="--feature-color: var(--pv-lime); --feature-glow: rgba(193,255,69,.13)">
                        <div class="pv-feature-icon"><i class="bi bi-people"></i></div>
                        <h3>Comunidades vivas</h3>
                        <p>Crea tu propia comunidad por juego, define sus reglas y haz que crezca con tu estilo.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="pv-feature-card" style="--feature-color: var(--pv-violet); --feature-glow: rgba(139,108,255,.16)">
                        <div class="pv-feature-icon"><i class="bi bi-chat-square-text"></i></div>
                        <h3>Foros con identidad</h3>
                        <p>Abre temas, comparte estrategias, resuelve dudas y encuentra respuestas de gente que sí juega.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="pv-feature-card" style="--feature-color: var(--pv-cyan); --feature-glow: rgba(66,232,255,.13)">
                        <div class="pv-feature-icon"><i class="bi bi-camera-video"></i></div>
                        <h3>Llamadas y voz</h3>
                        <p>Llama a tus amigos o entra a la sala de voz de una partida cooperativa en un clic.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="pv-feature-card" style="--feature-color: var(--pv-pink); --feature-glow: rgba(255,91,200,.13)">
                        <div class="pv-feature-icon"><i class="bi bi-crosshair"></i></div>
                        <h3>Partidas coop</h3>
                        <p>Programa sesiones, libera cupos y deja que tu escuadrón se organice sin fricción.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pv-section pt-0" id="comunidades">
        <div class="container">
            <div class="pv-section-heading">
                <div>
                    <div class="pv-page-kicker">Historias reales</div>
                    <h2>Comunidades que ya están jugando.</h2>
                </div>
                <a href="{{ auth()->check() ? route('communities.index') : route('register') }}" class="btn btn-soft">
                    Explorar comunidades <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @forelse ($topCommunities as $community)
                    <div class="col-md-6 col-xl-4">
                        <x-community-card :community="$community" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pv-panel">
                            <x-empty-state icon="people" title="Sé el primero en crear una comunidad" message="Elige un juego y reúne a tu squad." />
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @if ($upcomingSession)
        <section class="pv-section-tight">
            <div class="container">
                <div class="pv-card d-flex flex-column flex-lg-row gap-4 align-items-lg-center justify-content-between">
                    <div class="d-flex gap-3 align-items-center">
                        <span class="d-grid rounded-4 flex-shrink-0" style="width:62px;height:62px;place-items:center;background:rgba(193,255,69,.08);border:1px solid rgba(193,255,69,.15);font-size:1.6rem">
                            {{ $upcomingSession->game->icon }}
                        </span>
                        <div>
                            <div class="pv-page-kicker mb-1">Próxima partida · {{ $upcomingSession->scheduled_at->translatedFormat('D d M · H:i') }}</div>
                            <h3 class="h4 mb-1">{{ $upcomingSession->title }}</h3>
                            <p class="fs-7 mb-0">Anfitrión: {{ $upcomingSession->host->name }} · {{ $upcomingSession->members_count }}/{{ $upcomingSession->max_players }} jugadores</p>
                        </div>
                    </div>
                    <a href="{{ auth()->check() ? route('sessions.show', $upcomingSession) : route('register') }}" class="btn btn-primary flex-shrink-0">
                        Ver la partida <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <section class="pv-section" id="como-funciona">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <div class="pv-page-kicker">Cómo funciona</div>
                    <h2 class="h1 text-balance" style="letter-spacing: -.055em">De “juego solo” a “nos vemos a las nueve”.</h2>
                    <p class="mt-3">Tres pasos para dejar de buscar squad en mil sitios distintos.</p>
                    <a href="{{ auth()->check() ? route('games.index') : route('register') }}" class="btn btn-primary mt-2">
                        Empezar ahora <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="pv-step">
                                <span class="pv-step-number">01</span>
                                <h3>Elige tu juego</h3>
                                <p>Encuentra la categoría y descubre comunidades creadas por otros jugadores.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="pv-step">
                                <span class="pv-step-number">02</span>
                                <h3>Únete al squad</h3>
                                <p>Entra a una comunidad, preséntate y abre tu primer tema en el foro.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="pv-step">
                                <span class="pv-step-number">03</span>
                                <h3>Juega y socializa</h3>
                                <p>Agrega amigos, planifica partidas coop y hablen por voz sin salir de PlayVerse.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="pv-cta">
                <div class="row align-items-end g-4">
                    <div class="col-lg-8">
                        <div class="pv-page-kicker">Tu próxima comunidad empieza aquí</div>
                        <h2>¿A qué esperas para encontrar tu squad?</h2>
                        <p class="mt-3 mb-0">Regístrate gratis, acepta las normas y empieza a jugar acompañado.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-primary btn-lg">
                            Crear cuenta gratis <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
