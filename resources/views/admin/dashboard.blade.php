@extends('layouts.app', ['title' => 'Panel de administración'])

@php
    $statusLabels = ['pending' => 'Pendiente', 'reviewed' => 'Revisada', 'dismissed' => 'Descartada'];
    $typeLabels = [
        'Thread' => 'Tema',
        'Reply' => 'Respuesta',
        'DirectMessage' => 'Mensaje directo',
        'User' => 'Perfil de usuario',
        'Community' => 'Comunidad',
    ];
@endphp

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Administración</div>
            <h1 class="pv-page-title">Panel de control.</h1>
            <p class="pv-page-subtitle">Moderación, catálogo de juegos y salud de la comunidad en un vistazo.</p>
        </div>
        <span class="pv-badge pv-badge-violet"><i class="bi bi-person-badge"></i> {{ auth()->user()->name }}</span>
    </div>

    @include('admin._nav')

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="pv-admin-stat">
                <i class="bi bi-people text-lime fs-5"></i>
                <strong>{{ number_format($stats['users']) }}</strong>
                <span>Jugadores registrados</span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pv-admin-stat">
                <i class="bi bi-collection text-violet fs-5"></i>
                <strong>{{ number_format($stats['communities']) }}</strong>
                <span>Comunidades</span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pv-admin-stat">
                <i class="bi bi-chat-square-text text-cyan fs-5"></i>
                <strong>{{ number_format($stats['threads']) }}</strong>
                <span>Temas publicados</span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pv-admin-stat">
                <i class="bi bi-flag text-pink fs-5"></i>
                <strong>{{ number_format($stats['pending_reports']) }}</strong>
                <span>Denuncias pendientes</span>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Denuncias pendientes</h2>
                        <p class="fs-8 mb-0 mt-1">Revisa primero los reportes más recientes.</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-ghost btn-sm">Ver todas</a>
                </div>

                @forelse ($recentReports as $report)
                    <div class="d-flex flex-wrap align-items-start gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <span class="pv-notification-icon"><i class="bi bi-flag"></i></span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white">
                                {{ $typeLabels[class_basename($report->reportable_type)] ?? class_basename($report->reportable_type) }}
                                · {{ config('playverse.report_reasons')[$report->reason] ?? $report->reason }}
                            </div>
                            <div class="fs-8 text-muted mt-1">
                                Por {{ $report->reporter?->name ?? 'Cuenta eliminada' }} · {{ $report->created_at->diffForHumans() }}
                            </div>
                            @if ($report->details)
                                <p class="fs-8 mb-0 mt-2 line-clamp-2">{{ $report->details }}</p>
                            @endif
                        </div>
                        <a href="{{ route('admin.reports.index', ['estado' => 'pending']) }}" class="btn btn-soft btn-sm">Revisar</a>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-shield-check fs-3 text-lime d-block mb-2"></i>
                        <p class="fs-8 mb-0">No hay denuncias pendientes. Buen trabajo, equipo.</p>
                    </div>
                @endforelse
            </section>

            <section class="pv-panel">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Comunidades más activas</h2>
                    <a href="{{ route('communities.index') }}" class="btn btn-ghost btn-sm">Explorar</a>
                </div>
                @forelse ($topCommunities as $community)
                    <a href="{{ route('communities.show', $community) }}" class="pv-list-link">
                        <span class="pv-community-mini-icon" style="border-color: {{ $community->accent_color }}44">{{ $community->icon }}</span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white text-truncate">{{ $community->name }}</div>
                            <div class="fs-8 text-muted">{{ $community->game->name }} · {{ $community->members_count }} miembros</div>
                        </div>
                        <i class="bi bi-arrow-up-right fs-8 text-muted"></i>
                    </a>
                @empty
                    <p class="fs-8 mb-0">Todavía no hay comunidades.</p>
                @endforelse
            </section>
        </div>

        <div class="col-xl-5">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Nuevos jugadores</h2>
                </div>
                @foreach ($recentUsers as $newUser)
                    <a href="{{ route('profiles.show', $newUser) }}" class="pv-list-link">
                        <x-avatar :user="$newUser" size="sm" :show-status="$newUser->isOnline()" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="fs-7 fw-semibold text-white text-truncate">{{ $newUser->name }}</div>
                            <div class="fs-8 text-muted">&#64;{{ $newUser->username }} · {{ $newUser->created_at->diffForHumans() }}</div>
                        </div>
                        @if ($newUser->is_admin)
                            <span class="pv-badge pv-badge-violet fs-8">Staff</span>
                        @endif
                    </a>
                @endforeach
            </section>

            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Acciones rápidas</h2>
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.games.create') }}" class="btn btn-soft btn-sm text-start"><i class="bi bi-plus-lg me-2"></i>Agregar juego al catálogo</a>
                    <a href="{{ route('admin.games.index') }}" class="btn btn-soft btn-sm text-start"><i class="bi bi-controller me-2"></i>Administrar juegos</a>
                    <a href="{{ route('admin.reports.index', ['estado' => 'all']) }}" class="btn btn-soft btn-sm text-start"><i class="bi bi-flag me-2"></i>Historial de denuncias</a>
                </div>
            </section>

            <div class="pv-rules-box">
                <h4><i class="bi bi-shield-check text-lime me-1"></i>Moderación con criterio</h4>
                <p class="mb-0">Revisa el contexto antes de sancionar. El objetivo es proteger a la comunidad, no castigar por diferencias de opinión.</p>
            </div>
        </div>
    </div>
@endsection
