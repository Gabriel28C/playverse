@extends('layouts.app', ['title' => 'Crear partida'])

@section('content')
    <div class="pv-page-narrow">
        <a href="{{ route('sessions.index') }}" class="pv-breadcrumb"><i class="bi bi-arrow-left"></i> Volver a partidas</a>

        <div class="pv-page-header">
            <div>
                <div class="pv-page-kicker"><i class="bi bi-crosshair"></i> Nueva partida cooperativa</div>
                <h1 class="pv-page-title">Convoca a tu escuadrón.</h1>
                <p class="pv-page-subtitle">Elige juego, plataforma y horario. Si activas la voz, se abrirá una sala privada para coordinar la partida.</p>
            </div>
        </div>

        <div class="pv-card">
            <form method="POST" action="{{ route('sessions.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="game_id" class="form-label">Juego</label>
                        <select class="form-select @error('game_id') is-invalid @enderror" id="game_id" name="game_id" required>
                            <option value="">Selecciona un juego</option>
                            @foreach ($games as $game)
                                <option value="{{ $game->id }}" @selected((string) old('game_id', request('game')) === (string) $game->id)>
                                    {{ $game->icon }} {{ $game->name }} · {{ $game->genre }}
                                </option>
                            @endforeach
                        </select>
                        @error('game_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="community_id" class="form-label">Comunidad <span class="text-muted fw-normal">(opcional)</span></label>
                        <select class="form-select @error('community_id') is-invalid @enderror" id="community_id" name="community_id">
                            <option value="">Partida abierta a toda la plataforma</option>
                            @foreach ($communities as $community)
                                <option value="{{ $community->id }}" @selected((string) old('community_id', request('community')) === (string) $community->id)>
                                    {{ $community->icon }} {{ $community->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('community_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($communities->isEmpty())
                            <div class="form-text fs-8">Aún no perteneces a ninguna comunidad. La partida se publicará de forma abierta.</div>
                        @endif
                    </div>

                    <div class="col-12">
                        <label for="title" class="form-label">Título de la partida</label>
                        <input
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Ej. Ranked nocturno con gente tranquila"
                            minlength="8"
                            maxlength="120"
                            required
                        >
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea
                            class="form-control @error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            rows="5"
                            minlength="20"
                            maxlength="2000"
                            placeholder="¿Qué van a jugar? ¿Qué nivel buscan? ¿Qué actitud esperas del equipo?"
                            required
                            data-auto-resize
                        >{{ old('description') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <div class="form-text fs-8">Sé claro con el nivel y el objetivo de la sesión.</div>
                            <div class="form-text fs-8" data-count-for="description">0 / 2000</div>
                        </div>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="platform" class="form-label">Plataforma</label>
                        <select class="form-select @error('platform') is-invalid @enderror" id="platform" name="platform" required>
                            @foreach (config('playverse.platforms') as $value => $label)
                                <option value="{{ $value }}" @selected(old('platform') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('platform')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="skill_level" class="form-label">Nivel</label>
                        <select class="form-select @error('skill_level') is-invalid @enderror" id="skill_level" name="skill_level" required>
                            @foreach (config('playverse.skill_levels') as $value => $label)
                                <option value="{{ $value }}" @selected(old('skill_level') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('skill_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="max_players" class="form-label">Cupos totales</label>
                        <input
                            type="number"
                            class="form-control @error('max_players') is-invalid @enderror"
                            id="max_players"
                            name="max_players"
                            value="{{ old('max_players', 4) }}"
                            min="2"
                            max="20"
                            required
                        >
                        @error('max_players')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="scheduled_at" class="form-label">Fecha y hora</label>
                        <input
                            type="datetime-local"
                            class="form-control @error('scheduled_at') is-invalid @enderror"
                            id="scheduled_at"
                            name="scheduled_at"
                            value="{{ old('scheduled_at', now()->addDay()->format('Y-m-d\TH:i')) }}"
                            required
                        >
                        @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="pv-rules-box w-100">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="voice_chat" id="voice_chat" value="1" {{ old('voice_chat') ? 'checked' : '' }}>
                                <label class="form-check-label fs-7" for="voice_chat">
                                    <strong>Habilitar sala de voz</strong>
                                    <span class="d-block fs-8 text-muted mt-1">Los miembros podrán entrar a una sala privada de Jitsi para hablar durante la partida.</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4 pt-3 border-top" style="border-color: var(--pv-border) !important">
                    <a href="{{ route('sessions.index') }}" class="btn btn-ghost">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-calendar2-plus"></i> Publicar partida
                    </button>
                </div>
            </form>
        </div>

        <div class="pv-rules-box mt-3">
            <div class="d-flex gap-3">
                <i class="bi bi-shield-check text-lime fs-5"></i>
                <div>
                    <h4>Juega acompañado, juega con respeto</h4>
                    <p class="mb-0">Al crear una partida te comprometes a cumplir las normas de convivencia: sin discursos de odio, acoso ni comportamiento tóxico. Puedes reportar cualquier incidente desde el perfil del jugador.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
