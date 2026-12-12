@extends('layouts.app', ['title' => $thread->title])

@php
    $community = $thread->community;
    $canEdit = auth()->id() === $thread->user_id || $canModerate;
    $canMarkSolution = auth()->id() === $thread->user_id || $canModerate;
    $roleLabels = ['owner' => 'Propietario', 'moderator' => 'Moderador'];
@endphp

@section('content')
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="pv-breadcrumb">
                <a href="{{ route('communities.index') }}">Comunidades</a>
                <a href="{{ route('communities.show', $community) }}">{{ $community->name }}</a>
                <span>Tema</span>
            </div>

            <article class="pv-thread-header">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('communities.show', $community) }}" class="pv-badge pv-badge-violet">
                        {{ $community->icon }} {{ $community->name }}
                    </a>
                    @if ($thread->is_pinned)
                        <span class="pv-badge pv-badge-lime"><i class="bi bi-pin-angle-fill"></i> Fijado</span>
                    @endif
                    @if ($thread->is_locked)
                        <span class="pv-badge"><i class="bi bi-lock-fill"></i> Tema cerrado</span>
                    @endif
                </div>

                <h1>{{ $thread->title }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                    <a href="{{ route('profiles.show', $thread->user) }}" class="d-flex align-items-center gap-2">
                        <x-avatar :user="$thread->user" show-status />
                        <div>
                            <div class="fs-7 fw-semibold text-white">{{ $thread->user->name }}</div>
                            <div class="fs-8 text-muted">&#64;{{ $thread->user->username }}</div>
                        </div>
                    </a>
                    <span class="fs-8 text-muted"><i class="bi bi-clock me-1"></i>{{ $thread->created_at->diffForHumans() }}</span>
                    <span class="fs-8 text-muted"><i class="bi bi-eye me-1"></i>{{ number_format($thread->views_count) }} vistas</span>
                    <span class="fs-8 text-muted"><i class="bi bi-chat-dots me-1"></i>{{ number_format($replies->total()) }} respuestas</span>
                </div>
            </article>

            <article class="pv-panel mb-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="pv-badge">Publicación original</span>
                    </div>

                    <div class="dropdown">
                        <button class="pv-icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Acciones del tema">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if ($canEdit)
                                <li><a class="dropdown-item" href="{{ route('threads.edit', $thread) }}"><i class="bi bi-pencil me-2"></i>Editar tema</a></li>
                            @endif
                            @if ($canModerate)
                                <li>
                                    <form method="POST" action="{{ route('threads.pin', $thread) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="dropdown-item" type="submit"><i class="bi bi-pin-angle me-2"></i>{{ $thread->is_pinned ? 'Desfijar tema' : 'Fijar tema' }}</button>
                                    </form>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('threads.lock', $thread) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="dropdown-item" type="submit"><i class="bi bi-lock me-2"></i>{{ $thread->is_locked ? 'Reabrir tema' : 'Cerrar tema' }}</button>
                                    </form>
                                </li>
                            @endif
                            <li>
                                <button
                                    type="button"
                                    class="dropdown-item"
                                    data-report-type="thread"
                                    data-report-id="{{ $thread->id }}"
                                    data-report-label="el tema &quot;{{ $thread->title }}&quot;"
                                ><i class="bi bi-flag me-2"></i>Denunciar</button>
                            </li>
                            @if ($canEdit)
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('threads.destroy', $thread) }}" onsubmit="return confirm('¿Eliminar este tema y todas sus respuestas?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash3 me-2"></i>Eliminar tema</button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="pv-thread-body">{{ $thread->body }}</div>

                <div class="d-flex align-items-center justify-content-between pt-3 mt-4 border-top" style="border-color: var(--pv-border) !important">
                    <button
                        type="button"
                        class="pv-like-btn {{ $isLiked ? 'liked' : '' }}"
                        data-like-thread="{{ route('threads.like', $thread) }}"
                        aria-label="Reaccionar al tema"
                    >
                        <i class="bi {{ $isLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                        <span data-like-count>{{ $thread->likes_count }}</span>
                        <span class="d-none d-sm-inline">Me gusta</span>
                    </button>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('communities.show', $community) }}" class="btn btn-ghost btn-sm d-none d-sm-inline-flex">
                            <i class="bi bi-arrow-left"></i> Volver al foro
                        </a>
                        <button type="button" class="btn btn-soft btn-sm" onclick="document.getElementById('reply-body')?.focus()">
                            <i class="bi bi-reply"></i> Responder
                        </button>
                    </div>
                </div>
            </article>

            <section class="mb-3" aria-labelledby="repliesTitle">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0" id="repliesTitle">Respuestas <span class="text-muted fs-7">({{ $replies->total() }})</span></h2>
                    <span class="fs-8 text-muted"><i class="bi bi-sort-down me-1"></i>Más antiguas primero</span>
                </div>

                @forelse ($replies as $reply)
                    @php($replyRole = $community->roleFor($reply->user))
                    <article id="respuesta-{{ $reply->id }}" class="pv-post {{ $reply->is_solution ? 'pv-post-solution' : '' }}">
                        <div class="d-flex align-items-start gap-3">
                            <a href="{{ route('profiles.show', $reply->user) }}">
                                <x-avatar :user="$reply->user" show-status />
                            </a>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <a href="{{ route('profiles.show', $reply->user) }}" class="fs-7 fw-semibold text-white">{{ $reply->user->name }}</a>
                                    <span class="fs-8 text-muted">&#64;{{ $reply->user->username }}</span>
                                    @if ($replyRole)
                                        <span class="pv-badge fs-8 {{ $replyRole === 'owner' ? 'pv-badge-lime' : 'pv-badge-violet' }}">{{ $roleLabels[$replyRole] ?? $replyRole }}</span>
                                    @endif
                                    @if ($reply->user_id === $thread->user_id)
                                        <span class="pv-badge fs-8">Autor del tema</span>
                                    @endif
                                    @if ($reply->is_solution)
                                        <span class="pv-badge pv-badge-lime fs-8"><i class="bi bi-check2-circle"></i> Solución</span>
                                    @endif
                                    <span class="fs-8 text-muted ms-auto">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>

                                <div class="pv-reply-body">{{ $reply->body }}</div>

                                <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
                                    @if ($canMarkSolution)
                                        <form method="POST" action="{{ route('replies.solution', [$thread, $reply]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-ghost btn-sm" type="submit">
                                                <i class="bi bi-check2-circle me-1"></i>{{ $reply->is_solution ? 'Quitar solución' : 'Marcar solución' }}
                                            </button>
                                        </form>
                                    @endif

                                    <button
                                        type="button"
                                        class="btn btn-ghost btn-sm"
                                        data-report-type="reply"
                                        data-report-id="{{ $reply->id }}"
                                        data-report-label="la respuesta de {{ $reply->user->name }}"
                                    ><i class="bi bi-flag me-1"></i>Denunciar</button>

                                    @can('delete', $reply)
                                        <form method="POST" action="{{ route('replies.destroy', [$thread, $reply]) }}" onsubmit="return confirm('¿Eliminar esta respuesta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-ghost btn-sm text-danger" type="submit"><i class="bi bi-trash3 me-1"></i>Eliminar</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="pv-panel">
                        <x-empty-state icon="chat-dots" title="Aún no hay respuestas" message="Abre la conversación con una respuesta útil o una pregunta." />
                    </div>
                @endforelse

                @if ($replies->hasPages())
                    <div class="pv-pagination">{{ $replies->links() }}</div>
                @endif
            </section>

            @if ($thread->is_locked)
                <div class="pv-panel text-center">
                    <i class="bi bi-lock fs-3 text-muted d-block mb-2"></i>
                    <h2 class="h6">Este tema está cerrado</h2>
                    <p class="fs-8 mb-0">La moderación desactivó las respuestas. Puedes seguir leyendo la conversación.</p>
                </div>
            @elseif ($isMember)
                <section class="pv-panel pv-composer">
                    <div class="pv-panel-header">
                        <div>
                            <h2 class="pv-panel-title">Tu respuesta</h2>
                            <p class="fs-8 mb-0 mt-1">Aporta contexto y mantén el respeto.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('replies.store', $thread) }}">
                        @csrf
                        <textarea
                            class="form-control @error('body') is-invalid @enderror"
                            id="reply-body"
                            name="body"
                            rows="5"
                            maxlength="5000"
                            placeholder="Escribe una respuesta..."
                            required
                            data-auto-resize
                        >{{ old('body') }}</textarea>
                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mt-2">
                            <span class="fs-8 text-muted"><i class="bi bi-shield-check me-1"></i>Cero tolerancia al odio y al acoso.</span>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Publicar respuesta</button>
                        </div>
                        @error('body')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </form>
                </section>
            @else
                <div class="pv-rules-box d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div>
                        <h4 class="mb-1">Únete para responder</h4>
                        <p class="mb-0">Forma parte de {{ $community->name }} y participa en la conversación.</p>
                    </div>
                    <form method="POST" action="{{ route('communities.join', $community) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Unirme</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="col-xl-4">
            <div class="pv-sidebar-sticky">
                <section class="pv-panel mb-3">
                    <div class="pv-panel-header">
                        <h2 class="pv-panel-title">Sobre el espacio</h2>
                    </div>
                    <a href="{{ route('communities.show', $community) }}" class="d-flex align-items-center gap-3 mb-3">
                        <span class="pv-community-mini-icon" style="width:48px;height:48px;font-size:1.3rem;border-color:{{ $community->accent_color }}44">{{ $community->icon }}</span>
                        <div class="min-w-0">
                            <div class="fw-semibold text-white">{{ $community->name }}</div>
                            <div class="fs-8 text-muted">{{ $community->game->name }}</div>
                        </div>
                    </a>
                    <p class="fs-7 line-clamp-3">{{ $community->tagline }}</p>
                    <div class="d-flex gap-2">
                        <span class="pv-badge"><i class="bi bi-people"></i>{{ $community->activeMembers()->count() }}</span>
                        <span class="pv-badge"><i class="bi bi-chat-square-text"></i>{{ $community->threads()->count() }}</span>
                    </div>
                    <a href="{{ route('communities.show', $community) }}" class="btn btn-soft btn-sm w-100 mt-3">Visitar comunidad</a>
                </section>

                <section class="pv-panel mb-3">
                    <h2 class="pv-panel-title mb-3">En este tema</h2>
                    <div class="d-flex align-items-center gap-2 fs-7 mb-2">
                        <i class="bi bi-person text-muted"></i>
                        <span class="text-muted">Autor:</span>
                        <a href="{{ route('profiles.show', $thread->user) }}" class="text-white">{{ $thread->user->name }}</a>
                    </div>
                    <div class="d-flex align-items-center gap-2 fs-7 mb-2">
                        <i class="bi bi-clock text-muted"></i>
                        <span class="text-muted">Creado:</span>
                        <span class="text-white">{{ $thread->created_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 fs-7">
                        <i class="bi bi-activity text-muted"></i>
                        <span class="text-muted">Última actividad:</span>
                        <span class="text-white">{{ $thread->last_activity_at?->diffForHumans() }}</span>
                    </div>
                </section>

                <div class="pv-rules-box">
                    <h4><i class="bi bi-shield-check me-1 text-lime"></i>Convivencia</h4>
                    <p>Debate ideas, no personas. El discurso de odio, el acoso y la discriminación están prohibidos y pueden resultar en expulsión.</p>
                    <a href="{{ route('legal.guidelines') }}" class="fs-8 text-lime" target="_blank">Leer normas completas</a>
                </div>
            </div>
        </div>
    </div>
@endsection
