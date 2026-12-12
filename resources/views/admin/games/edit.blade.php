@extends('layouts.app', ['title' => 'Editar '.$game->name])

@section('content')
    <div class="pv-page-narrow">
        <a href="{{ route('admin.games.index') }}" class="pv-breadcrumb"><i class="bi bi-arrow-left"></i> Volver al catálogo</a>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Administración · Juegos</div>
                <h1 class="pv-page-title">Editar {{ $game->name }}.</h1>
                <p class="pv-page-subtitle">Los cambios se reflejan en todas las comunidades y partidas de este juego.</p>
            </div>
            <a href="{{ route('games.show', $game) }}" class="btn btn-soft"><i class="bi bi-eye"></i> Ver en el sitio</a>
        </div>

        @include('admin._nav')

        <div class="pv-card">
            <form method="POST" action="{{ route('admin.games.update', $game) }}">
                @csrf
                @method('PATCH')
                @include('admin.games._form')
            </form>
        </div>
    </div>
@endsection
