@extends('layouts.app', ['title' => 'Sala de voz · '.$session->title])

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('sessions.show', $session) }}" class="pv-icon-btn" aria-label="Volver a la partida">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <div class="pv-page-kicker mb-1"><i class="bi bi-mic-fill"></i> Sala de voz</div>
                <h1 class="h4 mb-0">{{ $session->title }}</h1>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="pv-badge pv-badge-lime"><i class="bi bi-shield-lock"></i> Solo miembros</span>
            <button type="button" class="btn btn-soft btn-sm" data-copy="https://meet.jit.si/{{ $session->room }}">
                <i class="bi bi-link-45deg"></i> Copiar enlace
            </button>
            <a href="{{ route('sessions.show', $session) }}" class="btn btn-danger-soft btn-sm">
                <i class="bi bi-box-arrow-right"></i> Salir de la sala
            </a>
        </div>
    </div>

    <div class="pv-call-stage">
        <div class="pv-call-frame">
            <div
                style="width:100%;height:100%;min-height:600px"
                data-jitsi-room="{{ $session->room }}"
                data-jitsi-name="{{ auth()->user()->name }}"
                data-jitsi-subject="PlayVerse · {{ $session->title }}"
            ></div>
            <div class="pv-call-placeholder" data-jitsi-placeholder>
                <div class="mb-3">
                    <span class="spinner-border text-success" role="status" aria-hidden="true"></span>
                </div>
                <p class="fs-7 mb-2">Conectando la sala de voz segura...</p>
                <a href="https://meet.jit.si/{{ $session->room }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                    Abrir la sala en una pestaña nueva <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
        </div>

        <aside>
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Jugadores</h2>
                    <span class="pv-badge">{{ $session->members()->count() }}/{{ $session->max_players }}</span>
                </div>

                @foreach ($session->members()->orderBy('name')->get() as $member)
                    <div class="pv-member-item">
                        <x-avatar :user="$member" size="sm" :show-status="$member->isOnline()" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white text-truncate">{{ $member->name }}</div>
                            <div class="fs-8 {{ $member->isOnline() ? 'text-lime' : 'text-muted' }}">{{ $member->isOnline() ? 'En la sala' : 'Desconectado' }}</div>
                        </div>
                        @if ($member->id === $session->host_id)
                            <span class="pv-badge pv-badge-lime fs-8"><i class="bi bi-star-fill"></i></span>
                        @endif
                    </div>
                @endforeach
            </section>

            <section class="pv-panel mb-3">
                <h2 class="pv-panel-title mb-3">Detalles</h2>
                <div class="pv-session-facts">
                    <div class="pv-session-fact">
                        <span>Juego</span>
                        <strong>{{ $session->game->name }}</strong>
                    </div>
                    <div class="pv-session-fact">
                        <span>Plataforma</span>
                        <strong>{{ $session->platform }}</strong>
                    </div>
                    <div class="pv-session-fact">
                        <span>Hora</span>
                        <strong>{{ $session->scheduled_at->format('H:i') }}</strong>
                    </div>
                    <div class="pv-session-fact">
                        <span>Anfitrión</span>
                        <strong>{{ $session->host->name }}</strong>
                    </div>
                </div>
            </section>

            <div class="pv-rules-box">
                <h4><i class="bi bi-info-circle text-lime me-1"></i>Durante la partida</h4>
                <p class="mb-0">Preséntate, sube el volumen y juega en equipo. Grabar o difundir la llamada sin consentimiento va contra las normas de convivencia.</p>
            </div>
        </aside>
    </div>
@endsection
