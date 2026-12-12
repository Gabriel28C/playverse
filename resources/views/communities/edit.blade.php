@extends('layouts.app', ['title' => 'Editar '.$community->name])

@section('content')
    <div class="pv-page-narrow">
        <a href="{{ route('communities.show', $community) }}" class="pv-breadcrumb"><i class="bi bi-arrow-left"></i> Volver a {{ $community->name }}</a>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-sliders"></i> Administración</div>
                <h1 class="pv-page-title">Ajusta tu comunidad.</h1>
                <p class="pv-page-subtitle">Los cambios se aplican de inmediato para todos los miembros.</p>
            </div>
        </div>

        <div class="pv-card">
            <form method="POST" action="{{ route('communities.update', $community) }}">
                @csrf
                @method('PATCH')
                @include('communities._form')
            </form>
        </div>

        @if (auth()->id() === $community->owner_id)
            <div class="pv-panel mt-3" style="border-color: rgba(255,107,125,.18)">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h2 class="h6 mb-1">Eliminar comunidad</h2>
                        <p class="fs-8 mb-0">Se eliminarán todos los temas y respuestas. Esta acción no se puede deshacer.</p>
                    </div>
                    <form method="POST" action="{{ route('communities.destroy', $community) }}" onsubmit="return confirm('¿Seguro que deseas eliminar {{ addslashes($community->name) }}? Esta acción no se puede deshacer.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger-soft btn-sm">Eliminar definitivamente</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
