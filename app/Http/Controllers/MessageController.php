<?php

namespace App\Http\Controllers;

use App\Models\DirectMessage;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $friends = $user->friends();
        $conversations = $this->conversationsFor($user);

        return view('messages.index', compact('user', 'friends', 'conversations'));
    }

    public function show(Request $request, User $user)
    {
        $authUser = $request->user();
        abort_if($authUser->is($user), 404);
        abort_unless($authUser->isFriendsWith($user), 403, 'Solo puedes enviar mensajes a tus amigos.');

        $messages = DirectMessage::query()
            ->where(function ($query) use ($authUser, $user) {
                $query->where('sender_id', $authUser->id)->where('recipient_id', $user->id);
            })
            ->orWhere(function ($query) use ($authUser, $user) {
                $query->where('sender_id', $user->id)->where('recipient_id', $authUser->id);
            })
            ->with('sender')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        DirectMessage::query()
            ->where('sender_id', $user->id)
            ->where('recipient_id', $authUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $friends = $authUser->friends();
        $conversations = $this->conversationsFor($authUser);
        $selectedUser = $user;

        return view('messages.index', compact('authUser', 'user', 'selectedUser', 'messages', 'friends', 'conversations'));
    }

    public function store(Request $request, User $user)
    {
        $sender = $request->user();
        abort_if($sender->is($user), 422);
        abort_unless($sender->isFriendsWith($user), 403, 'Solo puedes enviar mensajes a tus amigos.');

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $message = DirectMessage::create([
            'sender_id' => $sender->id,
            'recipient_id' => $user->id,
            'body' => trim($validated['body']),
        ]);

        $message->load('sender');

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $message->id,
                'html' => view('messages._bubble', ['message' => $message, 'authUser' => $sender])->render(),
            ], 201);
        }

        return redirect()
            ->route('messages.show', $user)
            ->with('success', 'Mensaje enviado.');
    }

    public function feed(Request $request, User $user)
    {
        $authUser = $request->user();
        abort_unless($authUser->isFriendsWith($user), 403);

        $after = $request->integer('after', 0);

        $messages = DirectMessage::query()
            ->where(function ($query) use ($authUser, $user) {
                $query->where('sender_id', $authUser->id)->where('recipient_id', $user->id);
            })
            ->orWhere(function ($query) use ($authUser, $user) {
                $query->where('sender_id', $user->id)->where('recipient_id', $authUser->id);
            })
            ->where('id', '>', $after)
            ->with('sender')
            ->orderBy('id')
            ->limit(50)
            ->get();

        DirectMessage::query()
            ->where('sender_id', $user->id)
            ->where('recipient_id', $authUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'html' => $messages
                ->map(fn (DirectMessage $message) => view('messages._bubble', ['message' => $message, 'authUser' => $authUser])->render())
                ->implode(''),
            'last_id' => $messages->last()?->id ?? $after,
        ]);
    }

    private function conversationsFor(User $user)
    {
        $latestMessages = DirectMessage::query()
            ->where('sender_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->with(['sender', 'recipient'])
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->unique(fn (DirectMessage $message) => $message->sender_id === $user->id
                ? $message->recipient_id
                : $message->sender_id)
            ->take(20);

        $unreadBySender = DirectMessage::query()
            ->where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->selectRaw('sender_id, COUNT(*) as total')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        return $latestMessages->map(function (DirectMessage $message) use ($user, $unreadBySender) {
            $other = $message->sender_id === $user->id ? $message->recipient : $message->sender;

            return (object) [
                'user' => $other,
                'last_message' => $message,
                'unread' => (int) ($unreadBySender[$other->id] ?? 0),
            ];
        });
    }
}
