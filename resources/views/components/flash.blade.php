@php
    $messages = [
        'success' => ['class' => 'alert-success', 'icon' => 'check2-circle'],
        'error' => ['class' => 'alert-danger', 'icon' => 'exclamation-octagon'],
        'info' => ['class' => 'alert-info', 'icon' => 'info-circle'],
        'warning' => ['class' => 'alert-warning', 'icon' => 'exclamation-triangle'],
    ];
@endphp

@foreach ($messages as $key => $message)
    @if (session($key))
        <div class="alert {{ $message['class'] }} d-flex align-items-start gap-2 py-2 px-3 mb-3" role="alert" data-auto-dismiss>
            <i class="bi bi-{{ $message['icon'] }} mt-1"></i>
            <div class="flex-grow-1">{{ session($key) }}</div>
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Cerrar" style="transform: scale(.7)"></button>
        </div>
    @endif
@endforeach

@if (session('status'))
    <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 mb-3" role="status" data-auto-dismiss>
        <i class="bi bi-info-circle mt-1"></i>
        <div>{{ session('status') }}</div>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger mb-3" role="alert">
        <div class="d-flex gap-2 align-items-center fw-semibold mb-2">
            <i class="bi bi-exclamation-triangle"></i>
            Revisa los campos marcados
        </div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
