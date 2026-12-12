<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreThreadRequest;
use App\Http\Requests\UpdateThreadRequest;
use App\Models\Community;
use App\Models\Thread;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ThreadController extends Controller
{
    public function create(Community $community)
    {
        Gate::authorize('create', [Thread::class, $community]);

        return view('threads.create', compact('community'));
    }

    public function store(StoreThreadRequest $request, Community $community)
    {
        $thread = $community->threads()->create([
            'user_id' => $request->user()->id,
            'title' => $request->input('title'),
            'body' => $request->input('body'),
            'last_activity_at' => now(),
        ]);

        return redirect()
            ->route('threads.show', $thread)
            ->with('success', 'Tema publicado. La conversación ya está abierta.');
    }

    public function show(Request $request, Thread $thread)
    {
        Gate::authorize('view', $thread);

        $user = $request->user();
        $viewKey = 'thread-viewed-'.$thread->id;

        if (! $request->session()->has($viewKey)) {
            $thread->increment('views_count');
            $request->session()->put($viewKey, true);
        }

        $thread->load([
            'user',
            'community.game',
            'community.owner',
        ]);
        $thread->loadCount('likes');

        $replies = $thread->replies()
            ->with('user')
            ->paginate(15);

        $isMember = $thread->community->isMember($user);
        $canModerate = $thread->community->canManage($user);
        $isLiked = $thread->likes()->where('users.id', $user->id)->exists();

        return view('threads.show', compact('thread', 'replies', 'isMember', 'canModerate', 'isLiked'));
    }

    public function edit(Thread $thread)
    {
        Gate::authorize('update', $thread);

        $thread->load('community.game');

        return view('threads.edit', compact('thread'));
    }

    public function update(UpdateThreadRequest $request, Thread $thread)
    {
        $thread->update($request->validated());

        return redirect()
            ->route('threads.show', $thread)
            ->with('success', 'El tema se actualizó correctamente.');
    }

    public function destroy(Thread $thread)
    {
        Gate::authorize('delete', $thread);

        $community = $thread->community;
        $thread->delete();

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'El tema fue eliminado.');
    }

    public function toggleLike(Request $request, Thread $thread)
    {
        Gate::authorize('view', $thread);

        $user = $request->user();
        $existing = $thread->likes()->where('users.id', $user->id)->exists();

        if ($existing) {
            $thread->likes()->detach($user->id);
        } else {
            $thread->likes()->attach($user->id);

            NotificationService::send(
                $thread->user,
                $user,
                'thread_reply',
                'Nuevo like en tu tema',
                $user->name.' reaccionó a "'.$thread->title.'".',
                route('threads.show', $thread),
            );
        }

        $thread->loadCount('likes');

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => ! $existing,
                'count' => $thread->likes_count,
            ]);
        }

        return back();
    }

    public function pin(Thread $thread)
    {
        Gate::authorize('moderate', $thread);

        $thread->update(['is_pinned' => ! $thread->is_pinned]);

        return back()->with('success', $thread->is_pinned ? 'Tema fijado en la parte superior.' : 'Tema desafijado.');
    }

    public function lock(Thread $thread)
    {
        Gate::authorize('moderate', $thread);

        $thread->update(['is_locked' => ! $thread->is_locked]);

        return back()->with('success', $thread->is_locked ? 'Tema bloqueado. Ya no se aceptan respuestas.' : 'Tema desbloqueado.');
    }
}
