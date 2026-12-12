@extends('layouts.guest', ['title' => 'Crear cuenta'])

@section('content')
    <section class="pv-auth-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-11">
                    <div class="row g-3 align-items-stretch">
                        <div class="col-lg-5">
                            @include('auth._aside')
                        </div>

                        <div class="col-lg-7">
                            <div class="pv-auth-card h-100">
                                <div class="mb-4">
                                    <span class="pv-page-kicker"><i class="bi bi-stars"></i> Únete a la comunidad</span>
                                    <h1 class="h2 mb-2">Crea tu identidad gamer.</h1>
                                    <p class="fs-7 mb-0">Gratis, sin spam y con las reglas claras desde el primer día.</p>
                                </div>

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Nombre</label>
                                            <input
                                                type="text"
                                                class="form-control @error('name') is-invalid @enderror"
                                                id="name"
                                                name="name"
                                                value="{{ old('name') }}"
                                                placeholder="¿Cómo te llamas?"
                                                required
                                                autofocus
                                                autocomplete="name"
                                            >
                                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="username" class="form-label">Nombre de usuario</label>
                                            <div class="input-group">
                                                <span class="input-group-text">@</span>
                                                <input
                                                    type="text"
                                                    class="form-control @error('username') is-invalid @enderror"
                                                    id="username"
                                                    name="username"
                                                    value="{{ old('username') }}"
                                                    placeholder="tunombre"
                                                    required
                                                    maxlength="30"
                                                    pattern="[A-Za-z0-9_-]+"
                                                    autocomplete="username"
                                                >
                                            </div>
                                            @error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="email" class="form-label">Correo electrónico</label>
                                            <input
                                                type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                id="email"
                                                name="email"
                                                value="{{ old('email') }}"
                                                placeholder="tu@correo.com"
                                                required
                                                autocomplete="email"
                                            >
                                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password" class="form-label">Contraseña</label>
                                            <input
                                                type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="password"
                                                name="password"
                                                placeholder="Mínimo 8 caracteres"
                                                required
                                                autocomplete="new-password"
                                            >
                                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            <div class="form-text fs-8">Al menos 8 caracteres, mayúscula, minúscula y número.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                                            <input
                                                type="password"
                                                class="form-control"
                                                id="password_confirmation"
                                                name="password_confirmation"
                                                placeholder="Repite tu contraseña"
                                                required
                                                autocomplete="new-password"
                                            >
                                        </div>
                                    </div>

                                    <div class="pv-rules-box my-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                                            <label class="form-check-label fs-7" for="terms">
                                                He leído y acepto los
                                                <a href="{{ route('legal.terms') }}" target="_blank" class="text-lime">términos y condiciones</a>
                                                y la política de privacidad.
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="guidelines" id="guidelines" value="1" {{ old('guidelines') ? 'checked' : '' }} required>
                                            <label class="form-check-label fs-7" for="guidelines">
                                                Me comprometo a respetar las
                                                <a href="{{ route('legal.guidelines') }}" target="_blank" class="text-lime">normas de convivencia</a>
                                                y no publicar mensajes de odio, acoso o discriminación.
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                                        Crear mi cuenta <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </form>

                                <p class="text-center fs-7 mt-4 mb-0">
                                    ¿Ya tienes cuenta?
                                    <a href="{{ route('login') }}" class="text-lime fw-semibold">Inicia sesión</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
