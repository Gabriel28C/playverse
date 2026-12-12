@props(['session'])

@php
    $state = $session->state;
    $stateLabel = match ($state) {
        'cancelled' => 'Cancelada',
        'past' => 'Finalizada',
        'full' => 'Llena',
        default => 'Abierta',
    };
    $stateClass = match ($state) {
        'cancelled', 'past' => 'pv-badge text-muted',
        'full' => 'pv-badge pv-badge-pink',
        default => 'pv-badge pv-badge-lime',
    };
@endphp

<article {{ $attributes->class(['pv-session-card']) }}>
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div class="d-flex gap-3 align-items-center min-w-0">
            <div class="pv-session-date">
                <strong>{{ $session->scheduled_at->format('d') }}</strong>
                <small>{{ strtoupper($session->scheduled_at->translatedFormat('M')) }}</small>
            </div>
            <div class="min-w-0">
                <a href="{{ route('sessions.show', $session) }}" class="pv-session-title d-block text-truncate">
                    {{ $session->title }}
                </a>
                <div class="fs-7 text-muted mt-1">
                    <i class="bi {{ $session->game->icon }} me-1"></i>{{ $session->game->name }}
                </div>
            </div>
        </div>
        <span class="{{ $stateClass }}">{{ $stateLabel }}</span>
    </div>

    <p class="fs-7 line-clamp-2 mb-3">{{ $session->description }}</p>

    <div class="pv-meta-list mb-3">
        <span><i class="bi bi-clock me-1"></i>{{ $session->scheduled_at->format('H:i') }}</span>
        <span><i class="bi bi-display me-1"></i>{{ $session->platform }}</span>
        <span><i class="bi bi-people me-1"></i>{{ $session->members_count }}/{{ $session->max_players }}</span>
        @if ($session->voice_chat)
            <span class="text-lime"><i class="bi bi-mic me-1"></i>Voz</span>
        @endif
    </div>

    <div class="d-flex align-items-center justify-content-between pt-3 mt-auto border-top" style="border-color: var(--pv-border) !important">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <x-avatar :user="$session->host" size="sm" />
            <div class="min-w-0">
                <div class="fs-8 text-muted">Anfitrión</div>
                <a href="{{ route('profiles.show', $session->host) }}" class="fs-7 fw-semibold text-white text-truncate d-block">
                    {{ $session->host->name }}
                </a>
            </div>
        </div>
        <a href="{{ route('sessions.show', $session) }}" class="btn btn-sm btn-soft">
            Ver partida <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>
</article>
