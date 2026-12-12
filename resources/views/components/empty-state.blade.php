@props([
    'icon' => 'stars',
    'title' => 'Aún no hay nada por aquí',
    'message' => null,
])

<div {{ $attributes->class(['pv-empty']) }}>
    <div class="pv-empty-icon"><i class="bi bi-{{ $icon }}"></i></div>
    <h3>{{ $title }}</h3>
    @if ($message)
        <p>{{ $message }}</p>
    @endif
    @if (isset($action))
        <div class="mt-3">{{ $action }}</div>
    @endif
</div>
