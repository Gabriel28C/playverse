<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'bio',
        'avatar_color',
        'is_admin',
        'last_seen_at',
        'terms_accepted_at',
        'guidelines_accepted_at',
        'terms_version',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'last_seen_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'guidelines_accepted_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    public function getInitialsAttribute(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->greaterThanOrEqualTo(now()->subMinutes(config('playverse.presence_minutes')));
    }

    public function ownedCommunities(): HasMany
    {
        return $this->hasMany(Community::class, 'owner_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CommunityMembership::class);
    }

    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(Community::class, 'community_members')
            ->withPivot(['id', 'role', 'status', 'joined_at'])
            ->withTimestamps();
    }

    public function activeCommunities(): BelongsToMany
    {
        return $this->communities()->wherePivot('status', 'active');
    }

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    public function hostedSessions(): HasMany
    {
        return $this->hasMany(CoopSession::class, 'host_id');
    }

    public function coopSessions(): BelongsToMany
    {
        return $this->belongsToMany(CoopSession::class, 'coop_session_members')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function sentFriendRequests(): HasMany
    {
        return $this->hasMany(Friendship::class, 'requester_id');
    }

    public function receivedFriendRequests(): HasMany
    {
        return $this->hasMany(Friendship::class, 'addressee_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(DirectMessage::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(DirectMessage::class, 'recipient_id');
    }

    public function startedCalls(): HasMany
    {
        return $this->hasMany(Call::class, 'caller_id');
    }

    public function receivedCalls(): HasMany
    {
        return $this->hasMany(Call::class, 'recipient_id');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function unreadAppNotifications(): HasMany
    {
        return $this->appNotifications()->whereNull('read_at');
    }

    public function reportsMade(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function friendshipWith(User $user): ?Friendship
    {
        if ($this->is($user)) {
            return null;
        }

        return Friendship::query()
            ->where(function ($query) use ($user) {
                $query->where('requester_id', $this->id)->where('addressee_id', $user->id);
            })
            ->orWhere(function ($query) use ($user) {
                $query->where('requester_id', $user->id)->where('addressee_id', $this->id);
            })
            ->first();
    }

    public function friendStatusWith(User $user): string
    {
        if ($this->is($user)) {
            return 'self';
        }

        $friendship = $this->friendshipWith($user);

        if (! $friendship) {
            return 'none';
        }

        if ($friendship->status === 'accepted') {
            return 'friends';
        }

        return $friendship->requester_id === $this->id ? 'request_sent' : 'request_received';
    }

    public function isFriendsWith(User $user): bool
    {
        return $this->friendStatusWith($user) === 'friends';
    }

    public function friends(): Collection
    {
        return Friendship::query()
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('requester_id', $this->id)
                    ->orWhere('addressee_id', $this->id);
            })
            ->with(['requester', 'addressee'])
            ->latest('accepted_at')
            ->get()
            ->map(fn (Friendship $friendship) => $friendship->requester_id === $this->id
                ? $friendship->addressee
                : $friendship->requester)
            ->filter()
            ->values();
    }

    public function unreadMessagesCount(): int
    {
        return $this->receivedMessages()->whereNull('read_at')->count();
    }

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'user_games')
            ->withPivot(['id', 'status', 'hours_played', 'notes', 'public'])
            ->withTimestamps();
    }

    public function publicGames(): BelongsToMany
    {
        return $this->games()->wherePivot('public', true);
    }

    public function playingGames(): BelongsToMany
    {
        return $this->games()->wherePivot('status', 'playing');
    }

    public function wishlistGames(): BelongsToMany
    {
        return $this->games()->wherePivot('status', 'wishlist');
    }
}
