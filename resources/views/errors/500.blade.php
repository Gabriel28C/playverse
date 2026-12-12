@extends('layouts.guest', ['title' => 'Algo salió mal'])

@section('content')
    @include('errors._page', [
        'code' => '500',
        'icon' => 'emoji-dizzy',
        'title' => 'Se nos cruzó un bug',
        'message' => 'Algo falló de nuestro lado. Ya estamos revisando. Intenta de nuevo en unos minutos.',
    ])
@endsection
