@extends('layouts.app', ['title' => 'Mensajes'])

@php
    $viewer = $authUser ?? $user;
    $activeUser = $selectedUser ?? null;
    $viewingChat = isset($activeUser, $messages);
@endphp

@section('content')
    <div class="pv-page-header">
        <div>
            <div class="pv-page-kicker"><i class="bi bi-chat-square-dots"></i> Mensajes directos</div>
            <h1 class="pv-page-title">Habla con tu squad.</h1>
            <p class="pv-page-subtitle">Conversaciones privadas con tus amigos. Coordina la próxima partida sin salir de PlayVerse.</p>
        </div>
        <a href="{{ route('friends.index') }}" class="btn btn-soft"><i class="bi bi-person-hearts"></i> Amistades</a>
    </div>

    <div
        class="pv-chat-shell"
        @if ($viewingChat)
            data-chat-shell
            data-last-id="{{ $messages->last()?->id ?? 0 }}"
            data-feed-url="{{ route('messages.feed', $activeUser) }}"
        @endif
    >
        <aside class="pv-chat-sidebar">
            <div class="pv-chat-sidebar-header">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h2 class="h6 mb-0">Conversaciones</h2>
                    <span class="pv-badge">{{ $conversations->count() }}</span>
                </div>
                <a href="{{ route('friends.index') }}" class="btn btn-soft btn-sm w-100">
                    <i class="bi bi-plus-lg"></i> Nueva conversación
                </a>
            </div>

            @forelse ($conversations as $conversation)
                <a href="{{ route('messages.show', $conversation->user) }}" class="pv-conversation {{ $activeUser?->is($conversation->user) ? 'active' : '' }}">
                    <x-avatar :user="$conversation->user" :show-status="$conversation->user->isOnline()" />
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="fs-7 fw-semibold text-white text-truncate">{{ $conversation->user->name }}</span>
                            <span class="fs-8 text-muted flex-shrink-0">{{ $conversation->last_message->created_at->shortRelativeDiffForHumans() }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-8 text-muted line-clamp-1 flex-grow-1">
                                {{ $conversation->last_message->sender_id === $viewer->id ? 'Tú: ' : '' }}{{ $conversation->last_message->body }}
                            </span>
                            @if ($conversation->unread > 0)
                                <span class="badge pv-badge-lime">{{ $conversation->unread }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-3 text-center">
                    <i class="bi bi-chat-dots fs-3 text-muted d-block mb-2"></i>
                    <p class="fs-8 mb-2">Todavía no tienes conversaciones.</p>
                </div>
            @endforelse

            @if ($friends->isNotEmpty())
                <div class="pv-side-label px-3 mt-3">Tus amigos</div>
                @foreach ($friends as $friend)
                    @continue($activeUser?->is($friend))
                    <a href="{{ route('messages.show', $friend) }}" class="pv-conversation">
                        <x-avatar :user="$friend" size="sm" :show-status="$friend->isOnline()" />
                        <span class="fs-7 text-white text-truncate">{{ $friend->name }}</span>
                        <i class="bi bi-chat-dots fs-8 text-muted ms-auto"></i>
                    </a>
                @endforeach
            @endif
        </aside>

        <section class="pv-chat-main">
            @if ($viewingChat)
                <header class="pv-chat-head">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <a href="{{ route('messages.index') }}" class="pv-icon-btn d-md-none" style="width:32px;height:32px" aria-label="Volver a mensajes">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <a href="{{ route('profiles.show', $activeUser) }}">
                            <x-avatar :user="$activeUser" :show-status="$activeUser->isOnline()" />
                        </a>
                        <div class="min-w-0">
                            <a href="{{ route('profiles.show', $activeUser) }}" class="fs-7 fw-semibold text-white d-block text-truncate">{{ $activeUser->name }}</a>
                            <div class="fs-8 text-muted">
                                <span class="{{ $activeUser->isOnline() ? 'text-lime' : '' }}">{{ $activeUser->isOnline() ? 'En línea' : 'Desconectado' }}</span>
                                <span class="mx-1">·</span>&#64;{{ $activeUser->username }}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <form method="POST" action="{{ route('calls.store', $activeUser) }}">
                            @csrf
                            <button class="pv-icon-btn" style="width:34px;height:34px" type="submit" aria-label="Iniciar llamada">
                                <i class="bi bi-camera-video"></i>
                            </button>
                        </form>
                        <a href="{{ route('profiles.show', $activeUser) }}" class="pv-icon-btn" style="width:34px;height:34px" aria-label="Ver perfil">
                            <i class="bi bi-person"></i>
                        </a>
                    </div>
                </header>

                <div class="pv-chat-messages" data-chat-messages>
                    @if ($messages->isEmpty())
                        <div class="pv-chat-empty">
                            <div class="pv-empty-icon mx-auto"><i class="bi bi-chat-heart"></i></div>
                            <h2 class="h6">Empieza la conversación</h2>
                            <p class="fs-8 mb-0">Dile hola a {{ $activeUser->name }} y coordinen su próxima partida.</p>
                        </div>
                    @else
                        @foreach ($messages as $message)
                            @include('messages._bubble', ['message' => $message, 'authUser' => $viewer])
                        @endforeach
                    @endif
                </div>

                <div class="px-3">
                    <div class="alert alert-danger py-2 px-3 mb-0 mt-2 fs-8 d-none" data-chat-error role="alert"></div>
                </div>

                <form class="pv-chat-compose" method="POST" action="{{ route('messages.store', $activeUser) }}" data-chat-form>
                    @csrf
                    <textarea class="form-control" name="body" rows="1" maxlength="2000" placeholder="Escribe un mensaje..." required data-auto-resize aria-label="Mensaje"></textarea>
                    <button type="submit" class="btn btn-primary btn-icon flex-shrink-0" aria-label="Enviar mensaje">
                        <i class="bi bi-send"></i>
                    </button>
                </form>
            @else
                <div class="pv-chat-empty">
                    <div class="pv-empty-icon mx-auto"><i class="bi bi-chat-square-heart"></i></div>
                    <h2 class="h5">Elige una conversación</h2>
                    <p class="fs-8 max-w-600 mb-3">Selecciona un amigo de la lista para chatear. Si aún no tienes amigos, descubre jugadores y empieza a construir tu squad.</p>
                    <a href="{{ route('players.index') }}" class="btn btn-soft btn-sm">Descubrir jugadores</a>
                </div>
            @endif
        </section>
    </div>
@endsection
