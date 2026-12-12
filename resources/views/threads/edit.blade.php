@extends('layouts.app', ['title' => 'Editar tema'])

@section('content')
    <div class="pv-page-narrow">
        <div class="pv-breadcrumb">
            <a href="{{ route('communities.show', $thread->community) }}">{{ $thread->community->name }}</a>
            <a href="{{ route('threads.show', $thread) }}">{{ Str::limit($thread->title, 50) }}</a>
            <span>Editar</span>
        </div>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-pencil"></i> Editar tema</div>
                <h1 class="pv-page-title">Afina tu mensaje.</h1>
                <p class="pv-page-subtitle">Puedes corregir el texto, pero mantén el contexto de las respuestas que ya recibiste.</p>
            </div>
        </div>

        <div class="pv-card">
            <form method="POST" action="{{ route('threads.update', $thread) }}">
                @csrf
                @method('PATCH')
                @include('threads._form', ['community' => $thread->community])
            </form>
        </div>
    </div>
@endsection
