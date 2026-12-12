<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CoopSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'community_id',
        'host_id',
        'game_id',
        'title',
        'description',
        'platform',
        'skill_level',
        'scheduled_at',
        'max_players',
        'voice_chat',
        'room',
        'status',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'voice_chat' => 'boolean',
            'cancelled_at' => 'datetime',
        ];
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CoopSessionMember::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coop_session_members')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function isMember(User $user): bool
    {
        return $this->memberships()->where('user_id', $user->id)->exists();
    }

    public function isPast(): bool
    {
        return $this->scheduled_at->isPast();
    }

    public function isFull(): bool
    {
        $count = $this->relationLoaded('members') ? $this->members->count() : $this->members()->count();

        return $count >= $this->max_players;
    }

    public function availableSlots(): int
    {
        $count = $this->relationLoaded('members') ? $this->members->count() : $this->members()->count();

        return max(0, $this->max_players - $count);
    }

    public function getStateAttribute(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }

        if ($this->isPast()) {
            return 'past';
        }

        if ($this->isFull()) {
            return 'full';
        }

        return 'open';
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>=', now())
            ->where('status', 'open')
            ->orderBy('scheduled_at');
    }

    public static function generateRoom(): string
    {
        return 'PlayVerse-'.Str::upper(Str::random(16));
    }
}
