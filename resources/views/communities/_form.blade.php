@php
    $editing = isset($community);
    $selectedGame = old('game_id', $community->game_id ?? request('game'));
    $selectedVisibility = old('visibility', $community->visibility ?? 'public');
    $selectedColor = old('accent_color', $community->accent_color ?? '#c1ff45');
    $icon = old('icon', $community->icon ?? '🎮');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nombre de la comunidad</label>
        <input
            type="text"
            class="form-control @error('name') is-invalid @enderror"
            id="name"
            name="name"
            value="{{ old('name', $community->name ?? '') }}"
            placeholder="Ej. NightOwls Squad"
            minlength="4"
            maxlength="80"
            required
        >
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="game_id" class="form-label">Juego / categoría</label>
        <select class="form-select @error('game_id') is-invalid @enderror" id="game_id" name="game_id" required>
            <option value="">Selecciona un juego</option>
            @foreach ($games as $game)
                <option value="{{ $game->id }}" @selected((string) $selectedGame === (string) $game->id)>
                    {{ $game->icon }} {{ $game->name }} · {{ $game->genre }}
                </option>
            @endforeach
        </select>
        @error('game_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="tagline" class="form-label">Lema</label>
        <input
            type="text"
            class="form-control @error('tagline') is-invalid @enderror"
            id="tagline"
            name="tagline"
            value="{{ old('tagline', $community->tagline ?? '') }}"
            placeholder="Una frase corta que explique de qué va tu comunidad"
            minlength="8"
            maxlength="140"
            required
        >
        <div class="form-text fs-8">Aparecerá en las tarjetas y resultados de búsqueda.</div>
        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Descripción</label>
        <textarea
            class="form-control @error('description') is-invalid @enderror"
            id="description"
            name="description"
            rows="5"
            minlength="30"
            maxlength="3000"
            placeholder="¿Quién debería unirse? ¿Qué tipo de partidas y conversaciones encontrarán?"
            required
            data-auto-resize
        >{{ old('description', $community->description ?? '') }}</textarea>
        <div class="d-flex justify-content-between mt-1">
            <div class="form-text fs-8">Sé claro y específico para atraer a los jugadores correctos.</div>
            <div class="form-text fs-8" data-count-for="description">0 / 3000</div>
        </div>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label for="icon" class="form-label">Icono</label>
        <input
            type="text"
            class="form-control @error('icon') is-invalid @enderror"
            id="icon"
            name="icon"
            value="{{ $icon }}"
            maxlength="8"
            required
            aria-describedby="iconHelp"
        >
        <div class="form-text fs-8" id="iconHelp">Un emoji que represente a tu comunidad. Ej. 🦉 🎮 ⚡ 🐉</div>
        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-7">
        <span class="form-label d-block">Color de acento</span>
        <div class="d-flex flex-wrap gap-2">
            @foreach (config('playverse.community_colors') as $color)
                <label class="pv-avatar-choice" title="Elegir color {{ $color }}">
                    <input type="radio" name="accent_color" value="{{ $color }}" @checked($selectedColor === $color)>
                    <span style="--choice-color: {{ $color }}"></span>
                </label>
            @endforeach
        </div>
        @error('accent_color')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <span class="form-label d-block">Visibilidad</span>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="pv-card p-3 d-block h-100" style="cursor:pointer">
                    <input class="form-check-input me-2" type="radio" name="visibility" value="public" @checked($selectedVisibility === 'public')>
                    <strong class="fs-7">Pública</strong>
                    <span class="d-block fs-8 text-muted mt-1 ms-4 ps-1">Cualquiera puede ver el foro y unirse al instante.</span>
                </label>
            </div>
            <div class="col-md-6">
                <label class="pv-card p-3 d-block h-100" style="cursor:pointer">
                    <input class="form-check-input me-2" type="radio" name="visibility" value="private" @checked($selectedVisibility === 'private')>
                    <strong class="fs-7">Privada</strong>
                    <span class="d-block fs-8 text-muted mt-1 ms-4 ps-1">El contenido se reserva para miembros aprobados.</span>
                </label>
            </div>
        </div>
        @error('visibility')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="rules" class="form-label">Normas internas <span class="text-muted fw-normal">(opcional)</span></label>
        <textarea
            class="form-control @error('rules') is-invalid @enderror"
            id="rules"
            name="rules"
            rows="4"
            maxlength="5000"
            placeholder="Ej. Respeto siempre. Prohibido el discurso de odio. Avisa si cancelas una partida..."
        >{{ old('rules', $community->rules ?? '') }}</textarea>
        @error('rules')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text fs-8">Las normas generales de PlayVerse siempre aplican: cero tolerancia al odio y al acoso.</div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end mt-4 pt-3 border-top" style="border-color: var(--pv-border) !important">
    <a href="{{ $editing ? route('communities.show', $community) : route('communities.index') }}" class="btn btn-ghost">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> {{ $editing ? 'Guardar cambios' : 'Crear comunidad' }}
    </button>
</div>
