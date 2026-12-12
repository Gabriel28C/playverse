<div
    class="modal fade"
    id="incomingCallModal"
    tabindex="-1"
    aria-labelledby="incomingCallLabel"
    aria-hidden="true"
    data-incoming-call="{{ route('calls.incoming') }}"
    data-disabled="{{ request()->routeIs('calls.show') || request()->routeIs('sessions.voice') ? 'true' : 'false' }}"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pv-incoming-modal">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="pv-page-kicker justify-content-center mb-3">
                    <span class="d-inline-block rounded-circle bg-success" style="width:7px;height:7px"></span>
                    Llamada entrante
                </div>
                <div class="pv-ring-pulse d-inline-grid mb-4">
                    <span class="pv-avatar pv-avatar-xl" data-incoming-avatar style="--pv-avatar-color: var(--pv-lime)">PV</span>
                </div>
                <h2 class="h3 mb-1" data-incoming-name>Jugador</h2>
                <p class="fs-7 mb-4" data-incoming-username>@jugador</p>
                <p class="fs-7 text-muted mb-4">Tu amigo quiere hablar contigo. La videollamada se abrirá en una sala privada.</p>
                <div class="d-flex gap-2">
                    <form method="POST" action="#" data-incoming-decline class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-danger-soft w-100">
                            <i class="bi bi-telephone-x"></i> Rechazar
                        </button>
                    </form>
                    <a href="#" class="btn btn-primary flex-fill" data-incoming-accept>
                        <i class="bi bi-camera-video-fill"></i> Aceptar
                    </a>
                </div>
            </div>
            <div class="modal-footer justify-content-center py-2 border-top">
                <span class="fs-8 text-muted"><i class="bi bi-shield-lock me-1"></i>Video llamada cifrada de extremo a extremo</span>
            </div>
        </div>
    </div>
</div>
