<?php

namespace App\Models;

use Database\Factories\GameOfferFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class GameOffer extends Model
{
    /** @use HasFactory<GameOfferFactory> */
    use HasFactory;

    protected $fillable = [
        'game_id',
        'store',
        'platform',
        'price',
        'currency',
        'url',
        'note',
        'is_recommended',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_recommended' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function isFree(): bool
    {
        return $this->price !== null && (float) $this->price <= 0.0;
    }

    public function getStoreNameAttribute(): string
    {
        return (string) config("playverse.stores.{$this->store}.label", Str::headline($this->store));
    }

    public function getStoreInitialsAttribute(): string
    {
        return (string) config(
            "playverse.stores.{$this->store}.initials",
            Str::upper(Str::substr($this->store, 0, 2)),
        );
    }

    public function getStoreColorAttribute(): string
    {
        return (string) config("playverse.stores.{$this->store}.color", '#8b6cff');
    }

    public function getPriceLabelAttribute(): string
    {
        if ($this->price === null) {
            return 'Ver precio';
        }

        if ($this->isFree()) {
            return 'Gratis';
        }

        return '$'.number_format((float) $this->price, 2).' '.$this->currency;
    }
}
