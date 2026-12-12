@php($editing = isset($game))

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Nombre del juego</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $game->name ?? '') }}" placeholder="Ej. Valorant" minlength="2" maxlength="80" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="genre" class="form-label">Género</label>
        <input type="text" class="form-control @error('genre') is-invalid @enderror" id="genre" name="genre" value="{{ old('genre', $game->genre ?? '') }}" placeholder="Ej. Shooter táctico" minlength="2" maxlength="60" required>
        @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="icon" class="form-label">Icono</label>
        <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $game->icon ?? '🎮') }}" maxlength="8" required>
        <div class="form-text fs-8">Un emoji representativo.</div>
        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="color_from" class="form-label">Color inicial</label>
        <input type="color" class="form-control form-control-color w-100 @error('color_from') is-invalid @enderror" id="color_from" name="color_from" value="{{ old('color_from', $game->color_from ?? '#8b5cf6') }}" required>
        @error('color_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="color_to" class="form-label">Color final</label>
        <input type="color" class="form-control form-control-color w-100 @error('color_to') is-invalid @enderror" id="color_to" name="color_to" value="{{ old('color_to', $game->color_to ?? '#22d3ee') }}" required>
        @error('color_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="sort_order" class="form-label">Orden</label>
        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order" value="{{ old('sort_order', $game->sort_order ?? 0) }}" min="0" max="999">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="players_label" class="form-label">Jugadores <span class="text-muted fw-normal">(opcional)</span></label>
        <input type="text" class="form-control @error('players_label') is-invalid @enderror" id="players_label" name="players_label" value="{{ old('players_label', $game->players_label ?? '') }}" placeholder="Ej. 5v5 · Multijugador" maxlength="40">
        @error('players_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="d-flex flex-wrap gap-4 pb-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $game->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label fs-7" for="is_active">Activo en el catálogo</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $game->is_featured ?? false) ? 'checked' : '' }}>
                <label class="form-check-label fs-7" for="is_featured">Destacar en la portada</label>
            </div>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Descripción</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" minlength="20" maxlength="1000" required data-auto-resize>{{ old('description', $game->description ?? '') }}</textarea>
        <div class="d-flex justify-content-between mt-1">
            <div class="form-text fs-8">Se muestra en la página del juego.</div>
            <div class="form-text fs-8" data-count-for="description">0 / 1000</div>
        </div>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end mt-4 pt-3 border-top" style="border-color: var(--pv-border) !important">
    <a href="{{ route('admin.games.index') }}" class="btn btn-ghost">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> {{ $editing ? 'Guardar cambios' : 'Crear juego' }}
    </button>
</div>
