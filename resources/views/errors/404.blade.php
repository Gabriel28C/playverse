@extends('layouts.guest', ['title' => 'Página no encontrada'])

@section('content')
    @include('errors._page', [
        'code' => '404',
        'icon' => 'compass',
        'title' => 'Te saliste del mapa',
        'message' => 'La página que buscas no existe, cambió de lugar o la comunidad fue eliminada. Vuelve al inicio y sigue explorando.',
    ])
@endsection
