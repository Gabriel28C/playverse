@props(['community'])

<a
    href="{{ route('communities.show', $community) }}"
    class="pv-community-card"
    style="--community-color: {{ $community->accent_color }}"
>
    <div class="pv-community-banner">
        <span class="pv-community-icon" aria-hidden="true">{{ $community->icon }}</span>
        @if ($community->visibility === 'private')
            <span class="pv-badge position-absolute top-0 end-0 m-2">
                <i class="bi bi-lock-fill"></i> Privada
            </span>
        @endif
    </div>
    <div class="pv-community-body">
        <h3 class="pv-community-name">{{ $community->name }}</h3>
        <div class="pv-community-game">
            <i class="bi bi-controller me-1"></i>{{ $community->game->name }}
        </div>
        <p class="pv-community-tagline line-clamp-2">{{ $community->tagline }}</p>
        <div class="pv-community-footer">
            <span><i class="bi bi-people me-1"></i>{{ number_format($community->members_count ?? 0) }} miembros</span>
            <span><i class="bi bi-chat-square-text me-1"></i>{{ number_format($community->threads_count ?? 0) }}</span>
        </div>
    </div>
</a>
