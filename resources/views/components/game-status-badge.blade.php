@props(['status', 'hoursPlayed' => null])

@php
    $config = match ($status) {
        'playing' => ['label' => 'Jugando', 'icon' => 'controller', 'class' => 'pv-badge-lime'],
        'completed' => ['label' => 'Completado', 'icon' => 'check2-circle', 'class' => 'pv-badge-cyan'],
        'wishlist' => ['label' => 'En lista', 'icon' => 'heart', 'class' => 'pv-badge-violet'],
        'dropped' => ['label' => 'Dejado', 'icon' => 'x-circle', 'class' => 'pv-badge-muted'],
        default => ['label' => $status, 'icon' => 'question-circle', 'class' => ''],
    };
@endphp

<span {{ $attributes->class(['pv-game-status-badge', $config['class']]) }}>
    <i class="bi bi-{{ $config['icon'] }}"></i>{{ $config['label'] }}
    @if ($hoursPlayed && $hoursPlayed > 0)
        <span class="ms-1">· {{ number_format($hoursPlayed) }}h</span>
    @endif
</span>