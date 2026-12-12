@extends('layouts.app', ['title' => 'Ajustes de perfil'])

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-sliders"></i> Mi cuenta</div>
            <h1 class="pv-page-title">Ajustes de perfil.</h1>
            <p class="pv-page-subtitle">Así te verá la comunidad. Tu identidad importa: cuida cómo te presentas.</p>
        </div>
        <a href="{{ route('profiles.show', $user) }}" class="btn btn-soft"><i class="bi bi-eye"></i> Ver mi perfil</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Perfil público</h2>
                        <p class="fs-8 mb-0 mt-1">La información que ven otros jugadores.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profiles.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="60">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Nombre de usuario</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username) }}" required maxlength="30" pattern="[A-Za-z0-9_-]+">
                            </div>
                            @error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4" maxlength="500" placeholder="Cuéntanos qué juegas, cómo juegas y qué buscas en una comunidad...">{{ old('bio', $user->bio) }}</textarea>
                            <div class="d-flex justify-content-between mt-1">
                                <div class="form-text fs-8">Sin datos personales sensibles. Esto es público.</div>
                                <div class="form-text fs-8" data-count-for="bio">0 / 500</div>
                            </div>
                            @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <span class="form-label d-block">Color del avatar</span>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($avatarColors as $color)
                                    <label class="pv-avatar-choice" title="Elegir color">
                                        <input type="radio" name="avatar_color" value="{{ $color }}" @checked(old('avatar_color', $user->avatar_color) === $color)>
                                        <span style="--choice-color: {{ $color }}"></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('avatar_color')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--pv-border) !important">
                        <a href="{{ route('profiles.show', $user) }}" class="btn btn-ghost">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Guardar perfil</button>
                    </div>
                </form>
            </section>

            <section class="pv-panel">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Contraseña y seguridad</h2>
                        <p class="fs-8 mb-0 mt-1">Usa una contraseña única que no utilices en otros servicios.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profiles.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Contraseña actual</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-soft mt-3"><i class="bi bi-shield-lock"></i> Actualizar contraseña</button>
                </form>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <h2 class="pv-panel-title">Tu identidad</h2>
                </div>
                <div class="text-center py-3">
                    <div class="d-inline-block p-3 rounded-circle mb-3" style="background: rgba(255,255,255,.025)">
                        <x-avatar :user="$user" size="xl" show-status />
                    </div>
                    <h3 class="h5 mb-1">{{ $user->name }}</h3>
                    <div class="fs-8 text-muted">&#64;{{ $user->username }}</div>
                    <p class="fs-8 mt-2 mb-0">{{ $user->bio ?: 'Tu bio aparecerá aquí.' }}</p>
                </div>
            </section>

            <section class="pv-panel mb-3">
                <h2 class="pv-panel-title mb-3">Tu cuenta</h2>
                <div class="d-flex flex-column gap-2 fs-7">
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-muted">Correo</span>
                        <span class="text-white text-end text-break">{{ $user->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-muted">Cuenta creada</span>
                        <span class="text-white">{{ $user->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-muted">Términos</span>
                        <span class="text-lime">Aceptados v{{ $user->terms_version }}</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-muted">Normas</span>
                        <span class="text-lime">Aceptadas</span>
                    </div>
                </div>
            </section>

            <div class="pv-rules-box">
                <h4><i class="bi bi-shield-check text-lime me-1"></i>Tu cuenta, tu responsabilidad</h4>
                <p class="mb-2">No compartas tu contraseña. Si ves contenido que rompe las normas, usa el botón de denuncia.</p>
                <a href="{{ route('legal.terms') }}" class="fs-8 text-lime" target="_blank">Leer términos completos <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </div>
@endsection
