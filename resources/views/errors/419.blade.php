@extends('layouts.guest', ['title' => 'Sesión expirada'])

@section('content')
    @include('errors._page', [
        'code' => '419',
        'icon' => 'hourglass-split',
        'title' => 'La sesión expiró',
        'message' => 'Por seguridad, tu sesión caducó. Actualiza la página e inténtalo de nuevo.',
    ])
@endsection
