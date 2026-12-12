@props(['game'])

<div
    {{ $attributes->class(['pv-game-cover']) }}
    style="--game-from: {{ $game->color_from }}; --game-to: {{ $game->color_to }}"
>
    <span class="pv-game-cover-icon" aria-hidden="true">{{ $game->icon }}</span>
    <div>
        <h3 class="pv-game-cover-name">{{ $game->name }}</h3>
        <div class="pv-game-cover-meta">{{ $game->genre }}@if ($game->players_label) · {{ $game->players_label }}@endif</div>
    </div>
</div>
