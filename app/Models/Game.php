<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        'players_label',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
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
}
