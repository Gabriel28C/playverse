@extends('layouts.app', ['title' => 'Administrar juegos'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Administración</div>
            <h1 class="pv-page-title">Catálogo de juegos.</h1>
            <p class="pv-page-subtitle">Las categorías que ordenan comunidades, foros y partidas en PlayVerse.</p>
        </div>
        <a href="{{ route('admin.games.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo juego</a>
    </div>

    @include('admin._nav')

    <div class="pv-panel">
        <div class="pv-panel-header">
            <div>
                <h2 class="pv-panel-title">Juegos registrados</h2>
                <p class="fs-8 mb-0 mt-1">Los juegos inactivos no aparecen en el catálogo público.</p>
            </div>
            <span class="pv-badge">{{ $games->total() }}</span>
        </div>

        @if ($games->isEmpty())
            <x-empty-state icon="controller" title="No hay juegos todavía" message="Agrega el primer juego para que los jugadores puedan crear comunidades.">
                <x-slot:action>
                    <a href="{{ route('admin.games.create') }}" class="btn btn-primary btn-sm">Agregar juego</a>
                </x-slot:action>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Juego</th>
                            <th>Género</th>
                            <th class="text-center">Comunidades</th>
                            <th class="text-center">Partidas</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($games as $game)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="d-grid rounded-3 flex-shrink-0" style="width:38px;height:38px;place-items:center;background:linear-gradient(135deg, {{ $game->color_from }}, {{ $game->color_to }});font-size:1.1rem">
                                            {{ $game->icon }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-semibold text-white">{{ $game->name }}</div>
                                            <div class="fs-8 text-muted">/{{ $game->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fs-8">{{ $game->genre }}</td>
                                <td class="text-center">{{ $game->communities_count }}</td>
                                <td class="text-center">{{ $game->coop_sessions_count }}</td>
                                <td class="text-center">
                                    @if ($game->is_active)
                                        <span class="pv-badge pv-badge-lime fs-8">Activo</span>
                                    @else
                                        <span class="pv-badge fs-8">Inactivo</span>
                                    @endif
                                    @if ($game->is_featured)
                                        <span class="pv-badge pv-badge-violet fs-8">Destacado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('games.show', $game) }}" class="pv-icon-btn" style="width:32px;height:32px" title="Ver en el sitio" aria-label="Ver {{ $game->name }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.games.edit', $game) }}" class="pv-icon-btn" style="width:32px;height:32px" title="Editar" aria-label="Editar {{ $game->name }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.games.destroy', $game) }}" onsubmit="return confirm('¿Eliminar {{ addslashes($game->name) }}? Solo es posible si no tiene contenido asociado.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="pv-icon-btn text-danger" style="width:32px;height:32px" type="submit" title="Eliminar" aria-label="Eliminar {{ $game->name }}">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($games->hasPages())
                <div class="pv-pagination">{{ $games->links() }}</div>
            @endif
        @endif
    </div>
@endsection
