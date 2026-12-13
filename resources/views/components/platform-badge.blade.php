@props(['platform'])

@php
    $icon = match (true) {
        str_contains($platform, 'PlayStation') => 'playstation',
        str_contains($platform, 'Xbox') => 'xbox',
        str_contains($platform, 'Nintendo') => 'nintendo-switch',
        str_contains($platform, 'Android') => 'android2',
        str_contains($platform, 'iOS'), str_contains($platform, 'macOS') => 'apple',
        $platform === 'PC' => 'windows',
        default => 'display',
    };
@endphp

<span {{ $attributes->class(['pv-badge']) }}>
    <i class="bi bi-{{ $icon }}"></i>{{ $platform }}
</span>
