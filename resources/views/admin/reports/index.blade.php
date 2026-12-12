@extends('layouts.app', ['title' => 'Denuncias'])

@php
    $typeLabels = [
        'Thread' => 'Tema',
        'Reply' => 'Respuesta',
        'DirectMessage' => 'Mensaje directo',
        'User' => 'Perfil de usuario',
        'Community' => 'Comunidad',
    ];
    $statusLabels = ['pending' => 'Pendiente', 'reviewed' => 'Revisada', 'dismissed' => 'Descartada'];
    $statusFilters = ['pending' => 'Pendientes', 'reviewed' => 'Revisadas', 'dismissed' => 'Descartadas', 'all' => 'Todas'];
@endphp

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Administración</div>
            <h1 class="pv-page-title">Denuncias de la comunidad.</h1>
            <p class="pv-page-subtitle">Revisa cada caso con contexto. La seguridad del espacio está en tus manos.</p>
        </div>
        <span class="pv-badge pv-badge-pink"><i class="bi bi-flag"></i> {{ $reports->total() }} en esta vista</span>
    </div>

    @include('admin._nav')

    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach ($statusFilters as $value => $label)
            <a href="{{ route('admin.reports.index', ['estado' => $value]) }}" class="pv-chip {{ $status === $value ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($reports->isEmpty())
        <div class="pv-panel">
            <x-empty-state
                icon="shield-check"
                :title="$status === 'pending' ? 'No hay denuncias pendientes' : 'No hay denuncias en esta vista'"
                message="El equipo de moderación está al día. Si aparece algo nuevo, lo verás aquí."
            />
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($reports as $report)
                @php
                    $reportable = $report->reportable;
                    $typeName = class_basename($report->reportable_type);
                    $typeLabel = $typeLabels[$typeName] ?? $typeName;
                    $contentUrl = match ($typeName) {
                        'Thread' => $reportable ? route('threads.show', $reportable) : null,
                        'Reply' => $reportable?->thread ? route('threads.show', $reportable->thread).'#respuesta-'.$reportable->id : null,
                        'User' => $reportable ? route('profiles.show', $reportable) : null,
                        default => null,
                    };
                    $contentSnippet = match ($typeName) {
                        'Thread' => $reportable?->title,
                        'Reply', 'DirectMessage' => $reportable?->body,
                        'User' => $reportable?->name,
                        default => null,
                    };
                @endphp

                <article class="pv-panel">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                        <div class="d-flex gap-3 min-w-0">
                            <span class="pv-notification-icon {{ $report->status === 'pending' ? '' : 'opacity-50' }}">
                                <i class="bi bi-flag"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h2 class="h6 mb-0">{{ $typeLabel }}</h2>
                                    <span class="pv-badge fs-8 {{ $report->status === 'pending' ? 'pv-badge-pink' : ($report->status === 'reviewed' ? 'pv-badge-lime' : '') }}">
                                        {{ $statusLabels[$report->status] ?? $report->status }}
                                    </span>
                                    <span class="pv-badge fs-8">{{ config('playverse.report_reasons')[$report->reason] ?? $report->reason }}</span>
                                </div>
                                <div class="fs-8 text-muted mt-1">
                                    Denunciado por
                                    @if ($report->reporter)
                                        <a href="{{ route('profiles.show', $report->reporter) }}" class="text-white">{{ $report->reporter->name }}</a>
                                    @else
                                        una cuenta eliminada
                                    @endif
                                    · {{ $report->created_at->translatedFormat('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-1 flex-shrink-0">
                            @if ($contentUrl)
                                <a href="{{ $contentUrl }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                                    <i class="bi bi-box-arrow-up-right"></i> Ver contenido
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="pv-rules-box mt-3 mb-3">
                        <div class="fs-8 text-muted mb-1">Contenido denunciado</div>
                        <p class="mb-0">{{ $contentSnippet ? Str::limit($contentSnippet, 320) : 'El contenido original ya no está disponible.' }}</p>
                    </div>

                    @if ($report->details)
                        <div class="mb-3">
                            <div class="pv-section-label">Detalles enviados</div>
                            <p class="fs-7 mb-0" style="white-space: pre-line">{{ $report->details }}</p>
                        </div>
                    @endif

                    @if ($report->reviewed_at)
                        <p class="fs-8 text-muted mb-3">
                            <i class="bi bi-check2-circle me-1"></i>
                            Revisada {{ $report->reviewed_at->diffForHumans() }}
                            @if ($report->reviewer)
                                por {{ $report->reviewer->name }}
                            @endif
                        </p>
                    @endif

                    @if ($report->status === 'pending')
                        <div class="d-flex flex-wrap gap-2 justify-content-end pt-3 border-top" style="border-color: var(--pv-border) !important">
                            <form method="POST" action="{{ route('admin.reports.update', $report) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dismissed">
                                <button type="submit" class="btn btn-ghost btn-sm" onclick="return confirm('¿Descartar esta denuncia?')">
                                    <i class="bi bi-x-circle"></i> Descartar
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.reports.update', $report) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="reviewed">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-check2-circle"></i> Marcar como revisada
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        @if ($reports->hasPages())
            <div class="pv-pagination">{{ $reports->links() }}</div>
        @endif
    @endif
@endsection
