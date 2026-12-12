<?php

namespace App\Policies;

use App\Models\CoopSession;
use App\Models\User;

class CoopSessionPolicy
{
    public function join(User $user, CoopSession $session): bool
    {
        return ! $session->isMember($user)
            && $session->status === 'open'
            && ! $session->isPast()
            && ! $session->isFull();
    }

    public function leave(User $user, CoopSession $session): bool
    {
        return $session->host_id !== $user->id && $session->isMember($user);
    }

    public function cancel(User $user, CoopSession $session): bool
    {
        return $session->host_id === $user->id && $session->status === 'open';
    }

    public function viewVoice(User $user, CoopSession $session): bool
    {
        return $session->voice_chat
            && $session->status === 'open'
            && $session->isMember($user);
    }
}
