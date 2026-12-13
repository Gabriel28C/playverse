<?php

namespace App\Models;

use Database\Factories\GamePlayerStatFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GamePlayerStat extends Model
{
    /** @use HasFactory<GamePlayerStatFactory> */
    use HasFactory;

    protected $fillable = [
        'game_id',
        'year',
        'active_players',
        'peak_players',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'active_players' => 'integer',
            'peak_players' => 'integer',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
