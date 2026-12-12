<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\User;

class CommunityPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Community $community): bool
    {
        return $community->canManage($user);
    }

    public function manageMembers(User $user, Community $community): bool
    {
        return $community->canManage($user);
    }

    public function delete(User $user, Community $community): bool
    {
        return $community->owner_id === $user->id;
    }

    public function join(User $user, Community $community): bool
    {
        return ! $community->isMember($user);
    }

    public function viewContent(User $user, Community $community): bool
    {
        return $community->visibility === 'public' || $community->isMember($user);
    }

    public function moderate(User $user, Community $community): bool
    {
        return $community->canManage($user);
    }
}
