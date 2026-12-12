@extends('layouts.guest', ['title' => 'En mantenimiento'])

@section('content')
    @include('errors._page', [
        'code' => '503',
        'icon' => 'tools',
        'title' => 'Volvemos en un momento',
        'message' => 'Estamos aplicando mejoras en PlayVerse. Tu squad sigue aquí; vuelve a intentarlo en unos minutos.',
    ])
@endsection
