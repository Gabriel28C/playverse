@props([
    'user',
    'size' => 'md',
    'showStatus' => false,
])

@php
    $sizeClass = match ($size) {
        'sm' => 'pv-avatar-sm',
        'lg' => 'pv-avatar-lg',
        'xl' => 'pv-avatar-xl',
        default => '',
    };
@endphp

@if ($user)
    <span class="pv-avatar-wrap">
        <span
            {{ $attributes->class(['pv-avatar', $sizeClass]) }}
            style="--pv-avatar-color: {{ $user->avatar_color }}"
            title="{{ $user->name }}"
            aria-label="Avatar de {{ $user->name }}"
        >{{ $user->initials }}</span>
        @if ($showStatus && $user->isOnline())
            <span class="pv-online-dot" title="En línea"></span>
        @endif
    </span>
@else
    <span class="pv-avatar-wrap">
        <span {{ $attributes->class(['pv-avatar', $sizeClass]) }} style="--pv-avatar-color: #6b7280" title="Usuario desconocido" aria-label="Usuario desconocido">?</span>
    </span>
@endif
