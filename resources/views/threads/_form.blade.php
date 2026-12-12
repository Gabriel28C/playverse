@php($editing = isset($thread))

<div class="mb-3">
    <label for="title" class="form-label">Título del tema</label>
    <input
        type="text"
        class="form-control form-control-lg @error('title') is-invalid @enderror"
        id="title"
        name="title"
        value="{{ old('title', $thread->title ?? '') }}"
        placeholder="Una pregunta clara o una idea que invite a conversar"
        minlength="8"
        maxlength="160"
        required
        autofocus
    >
    <div class="d-flex justify-content-between mt-1">
        <div class="form-text fs-8">Evita títulos en mayúsculas sostenidas o clickbait.</div>
        <div class="form-text fs-8" data-count-for="title">0 / 160</div>
    </div>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="body" class="form-label">Mensaje</label>
    <textarea
        class="form-control @error('body') is-invalid @enderror"
        id="body"
        name="body"
        rows="9"
        minlength="20"
        maxlength="10000"
        placeholder="Cuéntanos el contexto, qué has probado o qué necesitas saber..."
        required
        data-auto-resize
    >{{ old('body', $thread->body ?? '') }}</textarea>
    <div class="d-flex justify-content-between mt-1">
        <div class="form-text fs-8">Sé respetuoso. Los mensajes de odio o acoso van contra las normas.</div>
        <div class="form-text fs-8" data-count-for="body">0 / 10,000</div>
    </div>
    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end pt-2">
    <a href="{{ $editing ? route('threads.show', $thread) : route('communities.show', $community) }}" class="btn btn-ghost">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-send"></i> {{ $editing ? 'Guardar cambios' : 'Publicar tema' }}
    </button>
</div>
