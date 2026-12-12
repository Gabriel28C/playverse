<div class="container py-5">
    <div class="pv-panel text-center mx-auto" style="max-width: 620px">
        <div class="display-1 fw-bold" style="font-family: var(--pv-font-display); letter-spacing: -.06em">{{ $code }}</div>
        <div class="pv-empty-icon mx-auto my-3"><i class="bi bi-{{ $icon }}"></i></div>
        <h1 class="h2 mb-2">{{ $title }}</h1>
        <p class="fs-7 mb-4">{{ $message }}</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="bi bi-house"></i> Volver al inicio</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-soft">Ir a mi panel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-soft">Iniciar sesión</a>
            @endauth
        </div>
    </div>
</div>
