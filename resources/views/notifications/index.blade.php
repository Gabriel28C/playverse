@extends('layouts.app', ['title' => 'Notificaciones'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-bell"></i> Actividad</div>
            <h1 class="pv-page-title">Tus notificaciones.</h1>
            <p class="pv-page-subtitle">Solicitudes, respuestas, llamadas y todo lo que pasa en tu círculo.</p>
        </div>
        @if ($notifications->total() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-soft"><i class="bi bi-check2-all"></i> Marcar todas como leídas</button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <div class="pv-panel">
            <x-empty-state
                icon="bell-slash"
                title="Todo tranquilo por aquí"
                message="Cuando alguien te envíe una solicitud, responda a un tema o te llame, aparecerá en este espacio."
            />
        </div>
    @else
        <div class="pv-panel">
            <div class="pv-panel-header">
                <h2 class="pv-panel-title">Recientes</h2>
                <span class="fs-8 text-muted">{{ $notifications->total() }} en total</span>
            </div>

            <div class="d-flex flex-column gap-2">
                @foreach ($notifications as $notification)
                    <a href="{{ $notification->url }}" class="pv-notification {{ $notification->read_at ? '' : 'pv-notification-unread' }}">
                        <span class="pv-notification-icon">
                            <i class="bi bi-{{ $notification->icon() }}"></i>
                        </span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                                <div class="fs-7 fw-semibold text-white">{{ $notification->title }}</div>
                                <span class="fs-8 text-muted flex-shrink-0">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="fs-8 mb-0 mt-1">{{ $notification->body }}</p>
                            @if ($notification->actor)
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <x-avatar :user="$notification->actor" size="sm" />
                                    <span class="fs-8 text-muted">{{ $notification->actor->name }}</span>
                                </div>
                            @endif
                        </div>
                        @if (! $notification->read_at)
                            <span class="d-inline-block rounded-circle flex-shrink-0 align-self-center" style="width:7px;height:7px;background:var(--pv-lime)" aria-label="Sin leer"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            @if ($notifications->hasPages())
                <div class="pv-pagination">{{ $notifications->links() }}</div>
            @endif
        </div>
    @endif
@endsection
