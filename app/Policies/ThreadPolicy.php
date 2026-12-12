<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\Thread;
use App\Models\User;

class ThreadPolicy
{
    public function create(User $user, Community $community): bool
    {
        return $community->isMember($user);
    }

    public function view(User $user, Thread $thread): bool
    {
        return $thread->community->visibility === 'public'
            || $thread->community->isMember($user);
    }

    public function update(User $user, Thread $thread): bool
    {
        return $thread->user_id === $user->id || $thread->community->canManage($user);
    }

    public function delete(User $user, Thread $thread): bool
    {
        return $thread->user_id === $user->id || $thread->community->canManage($user);
    }

    public function reply(User $user, Thread $thread): bool
    {
        return ! $thread->is_locked && $thread->community->isMember($user);
    }

    public function moderate(User $user, Thread $thread): bool
    {
        return $thread->community->canManage($user);
    }

    public function markSolution(User $user, Thread $thread): bool
    {
        return $thread->user_id === $user->id || $thread->community->canManage($user);
    }
}
