@php
    $isReports = request()->routeIs('admin.reports.*');
    $isGames = request()->routeIs('admin.games.*');
@endphp

<nav class="pv-admin-nav" aria-label="Navegación de administración">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-1"></i>Resumen
    </a>
    <a href="{{ route('admin.games.index') }}" class="{{ $isGames ? 'active' : '' }}">
        <i class="bi bi-controller me-1"></i>Juegos
    </a>
    <a href="{{ route('admin.reports.index') }}" class="{{ $isReports ? 'active' : '' }}">
        <i class="bi bi-flag me-1"></i>Denuncias
    </a>
    <a href="{{ route('home') }}" class="ms-auto">
        <i class="bi bi-box-arrow-up-right me-1"></i>Ver sitio
    </a>
</nav>
