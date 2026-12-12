@extends('layouts.guest', ['title' => 'Recuperar contraseña'])

@section('content')
    <section class="pv-auth-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="pv-auth-card">
                        <span class="pv-page-kicker"><i class="bi bi-key"></i> Recupera tu acceso</span>
                        <h1 class="h2 mb-2">¿Olvidaste tu contraseña?</h1>
                        <p class="fs-7 mb-4">Ingresa tu correo y te enviaremos un enlace para crear una nueva.</p>

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="tu@correo.com"
                                >
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Enviar enlace</button>
                        </form>

                        <p class="text-center fs-7 mt-4 mb-0">
                            <a href="{{ route('login') }}" class="pv-link-muted"><i class="bi bi-arrow-left me-1"></i>Volver a iniciar sesión</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
