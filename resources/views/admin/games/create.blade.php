@extends('layouts.app', ['title' => 'Nuevo juego'])

@section('content')
    <div class="pv-page-narrow">
        <a href="{{ route('admin.games.index') }}" class="pv-breadcrumb"><i class="bi bi-arrow-left"></i> Volver al catálogo</a>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Administración · Juegos</div>
                <h1 class="pv-page-title">Agregar un juego.</h1>
                <p class="pv-page-subtitle">Crea la categoría que agrupará comunidades, foros y partidas.</p>
            </div>
        </div>

        @include('admin._nav')

        <div class="pv-card">
            <form method="POST" action="{{ route('admin.games.store') }}">
                @csrf
                @include('admin.games._form')
            </form>
        </div>
    </div>
@endsection
