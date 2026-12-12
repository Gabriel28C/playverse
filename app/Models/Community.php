<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Community extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'owner_id',
        'name',
        'slug',
        'tagline',
        'description',
        'rules',
        'icon',
        'accent_color',
        'visibility',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CommunityMembership::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'community_members')
            ->withPivot(['id', 'role', 'status', 'joined_at'])
            ->withTimestamps();
    }

    public function activeMembers(): BelongsToMany
    {
        return $this->members()->wherePivot('status', 'active');
    }

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function coopSessions(): HasMany
    {
        return $this->hasMany(CoopSession::class);
    }

    public function membershipFor(User $user): ?CommunityMembership
    {
        return $this->memberships()->where('user_id', $user->id)->first();
    }

    public function isMember(User $user): bool
    {
        return $this->memberships()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }

    public function hasPendingRequestFrom(User $user): bool
    {
        return $this->memberships()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
    }

    public function canManage(User $user): bool
    {
        return $this->memberships()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereIn('role', ['owner', 'moderator'])
            ->exists();
    }

    public function roleFor(User $user): ?string
    {
        return $this->memberships()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->value('role');
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'comunidad';
        $slug = $base;
        $counter = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
