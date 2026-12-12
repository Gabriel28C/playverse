@extends('layouts.app', ['title' => 'Llamada con '.$friend->name])

@section('content')
    <div
        data-call-status-url="{{ route('calls.status', $call) }}"
        data-calls-index-url="{{ route('calls.index') }}"
    >
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('calls.index') }}" class="pv-icon-btn" aria-label="Volver a llamadas">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <x-avatar :user="$friend" size="lg" show-status />
                <div>
                    <div class="pv-page-kicker mb-1">
                        <span class="d-inline-block rounded-circle" style="width:7px;height:7px;background:var(--pv-lime)"></span>
                        {{ $call->status === 'active' ? 'Llamada activa' : 'Sala abierta' }}
                    </div>
                    <h1 class="h4 mb-1">Llamada con {{ $friend->name }}</h1>
                    <p class="fs-8 mb-0">{{ $call->status === 'active' ? 'La conversación está en curso.' : 'Comparte la sala o espera a que tu amigo se conecte.' }}</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-soft btn-sm" data-copy="https://meet.jit.si/{{ $call->room }}">
                    <i class="bi bi-link-45deg"></i> Copiar enlace de sala
                </button>
                <form method="POST" action="{{ route('calls.end', $call) }}" data-call-end-form>
                    @csrf
                    <button type="submit" class="btn btn-danger-soft btn-sm"><i class="bi bi-telephone-x"></i> Finalizar llamada</button>
                </form>
            </div>
        </div>

        <div class="pv-call-stage">
            <div class="pv-call-frame">
                <div
                    style="width:100%;height:100%;min-height:600px"
                    data-jitsi-room="{{ $call->room }}"
                    data-jitsi-name="{{ auth()->user()->name }}"
                    data-jitsi-subject="PlayVerse · llamada con {{ $friend->name }}"
                ></div>
                <div class="pv-call-placeholder" data-jitsi-placeholder>
                    <div class="mb-3">
                        <span class="spinner-border text-success" role="status" aria-hidden="true"></span>
                    </div>
                    <p class="fs-7 mb-2">Conectando la sala segura...</p>
                    <a href="https://meet.jit.si/{{ $call->room }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                        Abrir la sala en una pestaña nueva <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>

            <aside>
                <section class="pv-panel mb-3">
                    <div class="text-center py-3">
                        <div class="d-inline-block mb-2">
                            <x-avatar :user="$friend" size="xl" show-status />
                        </div>
                        <h2 class="h5 mb-1">{{ $friend->name }}</h2>
                        <div class="fs-8 text-muted">&#64;{{ $friend->username }}</div>
                        <div class="mt-2">
                            <span class="pv-badge {{ $call->status === 'active' ? 'pv-badge-lime' : 'pv-badge-cyan' }}">
                                <i class="bi bi-{{ $call->status === 'active' ? 'broadcast' : 'hourglass-split' }}"></i>
                                {{ $call->status === 'active' ? 'En línea en la llamada' : 'Esperando conexión' }}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('profiles.show', $friend) }}" class="btn btn-soft btn-sm flex-fill">Ver perfil</a>
                        <a href="{{ route('messages.show', $friend) }}" class="btn btn-soft btn-sm flex-fill"><i class="bi bi-chat-dots"></i> Chat</a>
                    </div>
                </section>

                <section class="pv-panel mb-3">
                    <h2 class="pv-panel-title mb-3">Detalles</h2>
                    <div class="d-flex flex-column gap-2 fs-7">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Iniciada</span>
                            <span class="text-white">{{ $call->created_at->format('H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Participantes</span>
                            <span class="text-white">2</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Sala</span>
                            <span class="text-white"><i class="bi bi-lock-fill text-lime"></i> Privada</span>
                        </div>
                    </div>
                </section>

                <div class="pv-rules-box">
                    <h4><i class="bi bi-info-circle text-lime me-1"></i>Durante la llamada</h4>
                    <p class="mb-0">Sé respetuoso. Grabar o difundir una llamada sin consentimiento va contra las normas. Puedes salir en cualquier momento con el botón rojo.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
