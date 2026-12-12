@php
    $pageTitle = $title ?? 'PlayVerse — Encuentra tu squad';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="PlayVerse es la comunidad donde encuentras squad, creas comunidades de tus juegos favoritos y juegas en cooperativo.">
    <meta name="theme-color" content="#080b11">
    <title>{{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="pv-guest-nav navbar navbar-expand-lg" aria-label="Navegación principal">
        <div class="container">
            <a class="pv-brand" href="{{ route('home') }}" aria-label="PlayVerse, inicio">
                <span class="pv-brand-mark">P</span>
                <span class="pv-brand-word">Play<span>Verse</span></span>
                <span class="pv-brand-badge">BETA</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav" aria-controls="guestNav" aria-expanded="false" aria-label="Abrir menú">
                <i class="bi bi-list fs-3 text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="guestNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#juegos">Juegos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#comunidades">Comunidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#como-funciona">Cómo funciona</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('legal.guidelines') }}">Normas</a></li>
                </ul>
                <div class="d-flex flex-column flex-lg-row gap-2 align-items-lg-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            Ir a PlayVerse <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Crear cuenta <i class="bi bi-arrow-up-right"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if (! request()->routeIs('home'))
            <div class="container pt-3">
                <x-flash />
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="pv-footer">
        <div class="container">
            <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
                <a class="pv-brand" href="{{ route('home') }}">
                    <span class="pv-brand-mark">P</span>
                    <span class="pv-brand-word">Play<span>Verse</span></span>
                </a>
                <div class="d-flex flex-wrap gap-3 fs-8">
                    <a href="{{ route('legal.terms') }}" class="pv-link-muted">Términos y condiciones</a>
                    <a href="{{ route('legal.guidelines') }}" class="pv-link-muted">Normas de convivencia</a>
                    <span class="text-muted">© {{ date('Y') }} PlayVerse</span>
                </div>
            </div>
        </div>
    </footer>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>
    @stack('scripts')
</body>
</html>
