<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'genre',
        'icon',
        'color_from',
        'color_to',
        'description',
        'developer',
        'publisher',
        'release_date',
        'platforms',
        'official_url',
        'system_requirements',
        'players_label',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'platforms' => 'array',
            'system_requirements' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function communities(): HasMany
    {
        return $this->hasMany(Community::class);
    }

    public function coopSessions(): HasMany
    {
        return $this->hasMany(CoopSession::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(GameOffer::class);
    }

    public function playerStats(): HasMany
    {
        return $this->hasMany(GamePlayerStat::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_games')
            ->withPivot(['id', 'status', 'hours_played', 'notes', 'public'])
            ->withTimestamps();
    }

    public function playingUsers(): BelongsToMany
    {
        return $this->users()->wherePivot('status', 'playing');
    }

    public function wishlistUsers(): BelongsToMany
    {
        return $this->users()->wherePivot('status', 'wishlist');
    }
}
