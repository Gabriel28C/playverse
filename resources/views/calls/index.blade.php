@extends('layouts.app', ['title' => 'Llamadas'])

@php
    $statusLabels = [
        'ringing' => ['Llamando', 'pv-badge-lime', 'telephone-outbound'],
        'active' => ['En curso', 'pv-badge-cyan', 'broadcast'],
        'ended' => ['Finalizada', '', 'telephone'],
        'declined' => ['Rechazada', 'pv-badge-danger', 'telephone-x'],
    ];
    $onlineFriends = $friends->filter(fn ($friend) => $friend->isOnline());
@endphp

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-camera-video"></i> Voz y video</div>
            <h1 class="pv-page-title">Llamadas con tu squad.</h1>
            <p class="pv-page-subtitle">Habla con tus amigos mientras juegan. Las llamadas se abren en una sala privada de video.</p>
        </div>
        <a href="{{ route('friends.index') }}" class="btn btn-soft"><i class="bi bi-person-hearts"></i> Mis amistades</a>
    </div>

    @if ($activeCall)
        <section class="pv-card mb-3" style="border-color: rgba(193,255,69,.2); background: radial-gradient(500px 200px at 90% 0%, rgba(193,255,69,.1), transparent 65%), var(--pv-surface)">
            <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    @php
                        $other = $activeCall->otherParticipant(auth()->user());
                    @endphp
                    <div class="pv-ring-pulse">
                        <x-avatar :user="$other" size="lg" />
                    </div>
                    <div>
                        <div class="pv-page-kicker mb-1">Tienes una llamada {{ $activeCall->status === 'ringing' ? 'en espera' : 'activa' }}</div>
                        <h2 class="h5 mb-1">{{ $other->name }}</h2>
                        <p class="fs-8 mb-0">{{ $activeCall->status === 'ringing' ? 'La sala está abierta. Entra para contestar.' : 'Tu amigo ya está en la sala.' }}</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if ($activeCall->status === 'ringing' && $activeCall->recipient_id === auth()->id())
                        <form method="POST" action="{{ route('calls.decline', $activeCall) }}">
                            @csrf
                            <button class="btn btn-danger-soft"><i class="bi bi-telephone-x"></i> Rechazar</button>
                        </form>
                    @endif
                    <a href="{{ route('calls.show', $activeCall) }}" class="btn btn-primary">
                        <i class="bi bi-camera-video-fill"></i> Entrar a la llamada
                    </a>
                </div>
            </div>
        </section>
    @endif

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="pv-panel">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Historial de llamadas</h2>
                        <p class="fs-8 mb-0 mt-1">Tus llamadas directas con amigos.</p>
                    </div>
                </div>

                @forelse ($calls as $call)
                    @php
                        $other = $call->otherParticipant(auth()->user());
                        $state = $statusLabels[$call->status] ?? [$call->status, '', 'telephone'];
                    @endphp
                    <div class="d-flex flex-wrap align-items-center gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <x-avatar :user="$other" />
                        <div class="min-w-0 flex-grow-1">
                            <a href="{{ route('profiles.show', $other) }}" class="fs-7 fw-semibold text-white d-block">{{ $other->name }}</a>
                            <div class="fs-8 text-muted">
                                {{ $call->caller_id === auth()->id() ? 'Saliente' : 'Entrante' }}
                                <span class="mx-1">·</span>{{ $call->created_at->translatedFormat('d M, H:i') }}
                                @if ($call->started_at && $call->ended_at)
                                    <span class="mx-1">·</span>{{ $call->started_at->diffInMinutes($call->ended_at) }} min
                                @endif
                            </div>
                        </div>
                        <span class="pv-badge {{ $state[1] }}"><i class="bi bi-{{ $state[2] }}"></i>{{ $state[0] }}</span>
                        @if (in_array($call->status, ['ringing', 'active']))
                            <a href="{{ route('calls.show', $call) }}" class="btn btn-soft btn-sm">Entrar</a>
                        @else
                            <form method="POST" action="{{ route('calls.store', $other) }}">
                                @csrf
                                <button class="pv-icon-btn" type="submit" aria-label="Volver a llamar a {{ $other->name }}">
                                    <i class="bi bi-telephone"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <x-empty-state icon="camera-video" title="Aún no hay llamadas" message="Cuando llames a un amigo, la conversación aparecerá aquí." />
                @endforelse

                @if ($calls->hasPages())
                    <div class="pv-pagination">{{ $calls->links() }}</div>
                @endif
            </section>
        </div>

        <div class="col-xl-4">
            <section class="pv-panel mb-3">
                <div class="pv-panel-header">
                    <div>
                        <h2 class="pv-panel-title">Llamar ahora</h2>
                        <p class="fs-8 mb-0 mt-1">Tus amigos en línea.</p>
                    </div>
                </div>

                @forelse ($onlineFriends as $friend)
                    <div class="d-flex align-items-center gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color: var(--pv-border) !important">
                        <x-avatar :user="$friend" show-status />
                        <div class="min-w-0 flex-grow-1">
                            <a href="{{ route('profiles.show', $friend) }}" class="fs-7 fw-semibold text-white">{{ $friend->name }}</a>
                            <div class="fs-8 text-lime">En línea</div>
                        </div>
                        <form method="POST" action="{{ route('calls.store', $friend) }}">
                            @csrf
                            <button class="btn btn-primary btn-icon" type="submit" style="width:33px;height:33px" aria-label="Llamar a {{ $friend->name }}">
                                <i class="bi bi-camera-video"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-moon-stars fs-3 text-muted d-block mb-2"></i>
                        <p class="fs-8 mb-2">Ningún amigo en línea.</p>
                        <a href="{{ route('friends.index') }}" class="btn btn-soft btn-sm">Ver todas mis amistades</a>
                    </div>
                @endforelse
            </section>

            <div class="pv-rules-box">
                <h4><i class="bi bi-shield-lock text-lime me-1"></i>Privacidad de las salas</h4>
                <p class="mb-2">Las salas usan un identificador aleatorio y solo se comparten con los participantes de la llamada. El servicio de video es proporcionado por Jitsi Meet.</p>
                <span class="fs-8 text-muted">No compartas el enlace de la sala con desconocidos.</span>
            </div>
        </div>
    </div>
@endsection
