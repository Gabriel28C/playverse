@extends('layouts.app', ['title' => 'Nuevo tema'])

@section('content')
    <div class="pv-page-narrow">
        <div class="pv-breadcrumb">
            <a href="{{ route('communities.index') }}">Comunidades</a>
            <a href="{{ route('communities.show', $community) }}">{{ $community->name }}</a>
            <span>Nuevo tema</span>
        </div>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-pencil-square"></i> Nueva conversación</div>
                <h1 class="pv-page-title">Abre un tema en {{ $community->name }}.</h1>
                <p class="pv-page-subtitle">Comparte una duda, una estrategia o una historia. La comunidad está aquí para responder.</p>
            </div>
        </div>

        <div class="pv-card">
            <div class="d-flex align-items-center gap-2 pb-3 mb-4 border-bottom" style="border-color: var(--pv-border) !important">
                <span class="pv-community-mini-icon" style="border-color: {{ $community->accent_color }}44">{{ $community->icon }}</span>
                <div>
                    <div class="fs-7 fw-semibold text-white">{{ $community->name }}</div>
                    <div class="fs-8 text-muted">{{ $community->game->name }} · {{ $community->visibility === 'private' ? 'Privada' : 'Pública' }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('threads.store', $community) }}">
                @csrf
                @include('threads._form')
            </form>
        </div>
    </div>
@endsection
