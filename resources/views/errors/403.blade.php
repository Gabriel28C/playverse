@extends('layouts.guest', ['title' => 'Acceso denegado'])

@section('content')
    @include('errors._page', [
        'code' => '403',
        'icon' => 'shield-lock',
        'title' => 'Esta zona es solo para miembros',
        'message' => 'No tienes permiso para ver este contenido. Si crees que es un error, contacta con la moderación o revisa tu cuenta.',
    ])
@endsection
