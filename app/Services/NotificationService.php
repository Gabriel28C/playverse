<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    public static function send(
        User $recipient,
        ?User $actor,
        string $type,
        string $title,
        string $body,
        string $url,
    ): void {
        if ($actor !== null && $actor->is($recipient)) {
            return;
        }

        $recipient->appNotifications()->create([
            'actor_id' => $actor?->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'url' => $url,
        ]);
    }
}
