@extends('layouts.app', ['title' => 'Crear comunidad'])

@section('content')
    <div class="pv-page-narrow">
        <a href="{{ route('communities.index') }}" class="pv-breadcrumb"><i class="bi bi-arrow-left"></i> Volver a comunidades</a>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-stars"></i> Nueva comunidad</div>
                <h1 class="pv-page-title">Construye tu rincón del multiverso.</h1>
                <p class="pv-page-subtitle">Elige un juego, ponle personalidad y establece las reglas de tu espacio. Tú serás el propietario.</p>
            </div>
        </div>

        <div class="pv-card">
            <form method="POST" action="{{ route('communities.store') }}">
                @csrf
                @include('communities._form')
            </form>
        </div>

        <div class="pv-rules-box mt-3">
            <div class="d-flex gap-3">
                <i class="bi bi-shield-check text-lime fs-5"></i>
                <div>
                    <h4>Un espacio seguro desde el día uno</h4>
                    <p>Todas las comunidades heredan las normas de PlayVerse. Los mensajes de odio, acoso y discriminación están prohibidos y pueden ser denunciados por cualquier miembro.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
