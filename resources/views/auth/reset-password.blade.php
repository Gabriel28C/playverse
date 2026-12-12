@extends('layouts.guest', ['title' => 'Restablecer contraseña'])

@section('content')
    <section class="pv-auth-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="pv-auth-card">
                        <span class="pv-page-kicker"><i class="bi bi-shield-lock"></i> Nueva contraseña</span>
                        <h1 class="h2 mb-2">Vuelve a tu squad.</h1>
                        <p class="fs-7 mb-4">Elige una contraseña segura para tu cuenta.</p>

                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $request->email) }}"
                                    required
                                    autocomplete="email"
                                >
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                >
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text fs-8">Mínimo 8 caracteres, mayúscula, minúscula y número.</div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Actualizar contraseña</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
