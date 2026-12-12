@extends('layouts.guest', ['title' => 'Iniciar sesión'])

@section('content')
    <section class="pv-auth-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="row g-3 align-items-stretch">
                        <div class="col-lg-5">
                            @include('auth._aside')
                        </div>
                        <div class="col-lg-7">
                            <div class="pv-auth-card h-100 d-flex flex-column justify-content-center">
                                <div class="mb-4">
                                    <span class="pv-page-kicker"><i class="bi bi-box-arrow-in-right"></i> Bienvenido de vuelta</span>
                                    <h1 class="h2 mb-2">Entra a tu próximo squad.</h1>
                                    <p class="fs-7 mb-0">Usa tu correo o nombre de usuario para continuar.</p>
                                </div>

                                @if (app()->environment('local'))
                                    <div class="alert alert-warning py-2 px-3 mb-4">
                                        <div class="d-flex gap-2 fs-8">
                                            <i class="bi bi-key mt-1"></i>
                                            <div>
                                                Cuenta demo: <strong>demo@playverse.test</strong> · Contraseña: <strong>password</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="login" class="form-label">Correo o usuario</label>
                                        <div class="position-relative">
                                            <i class="bi bi-person position-absolute top-50 translate-middle-y ms-3 text-muted fs-7"></i>
                                            <input
                                                type="text"
                                                class="form-control ps-5 @error('login') is-invalid @enderror"
                                                id="login"
                                                name="login"
                                                value="{{ old('login') }}"
                                                placeholder="tu@correo.com o @usuario"
                                                required
                                                autofocus
                                                autocomplete="username"
                                            >
                                        </div>
                                        @error('login')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <label for="password" class="form-label">Contraseña</label>
                                            <a href="{{ route('password.request') }}" class="fs-8 text-lime">¿La olvidaste?</a>
                                        </div>
                                        <div class="position-relative">
                                            <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted fs-7"></i>
                                            <input
                                                type="password"
                                                class="form-control ps-5 @error('password') is-invalid @enderror"
                                                id="password"
                                                name="password"
                                                placeholder="Tu contraseña"
                                                required
                                                autocomplete="current-password"
                                            >
                                        </div>
                                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label fs-7" for="remember">Mantener mi sesión abierta</label>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                                        Iniciar sesión <i class="bi bi-arrow-right"></i>
                                    </button>
                                </form>

                                <p class="text-center fs-7 mt-4 mb-0">
                                    ¿Todavía no tienes cuenta?
                                    <a href="{{ route('register') }}" class="text-lime fw-semibold">Únete a PlayVerse</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
