<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplyRequest;
use App\Models\Reply;
use App\Models\Thread;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Gate;

class ReplyController extends Controller
{
    public function store(StoreReplyRequest $request, Thread $thread)
    {
        if ($thread->is_locked) {
            return back()->with('error', 'Este tema está bloqueado y no admite nuevas respuestas.');
        }

        $reply = $thread->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $request->input('body'),
        ]);

        $thread->update(['last_activity_at' => now()]);

        NotificationService::send(
            $thread->user,
            $request->user(),
            'thread_reply',
            'Nueva respuesta en tu tema',
            $request->user()->name.' respondió a "'.$thread->title.'".',
            route('threads.show', $thread).'#respuesta-'.$reply->id,
        );

        return redirect()
            ->to(route('threads.show', $thread).'#respuesta-'.$reply->id)
            ->with('success', 'Respuesta publicada.');
    }

    public function markSolution(Thread $thread, Reply $reply)
    {
        abort_unless($reply->thread_id === $thread->id, 404);
        Gate::authorize('markSolution', $thread);

        $thread->replies()->where('id', '!=', $reply->id)->update(['is_solution' => false]);
        $reply->update(['is_solution' => ! $reply->is_solution]);

        return back()->with('success', $reply->is_solution ? 'Respuesta marcada como solución.' : 'La respuesta ya no está marcada como solución.');
    }

    public function destroy(Thread $thread, Reply $reply)
    {
        abort_unless($reply->thread_id === $thread->id, 404);
        Gate::authorize('delete', $reply);

        $reply->delete();

        return redirect()
            ->route('threads.show', $thread)
            ->with('success', 'Respuesta eliminada.');
    }
}
