<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->appNotifications()
            ->with('actor')
            ->paginate(20);

        $unreadIds = $notifications->getCollection()
            ->whereNull('read_at')
            ->pluck('id');

        if ($unreadIds->isNotEmpty()) {
            $readAt = now();

            UserNotification::query()
                ->whereIn('id', $unreadIds)
                ->where('user_id', $request->user()->id)
                ->update(['read_at' => $readAt]);

            $notifications->getCollection()->each(function (UserNotification $notification) use ($readAt) {
                if ($notification->read_at === null) {
                    $notification->read_at = $readAt;
                }
            });
        }

        return view('notifications.index', compact('notifications'));
    }

    public function markAll(Request $request)
    {
        $request->user()->unreadAppNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Todas las notificaciones se marcaron como leídas.');
    }
}
