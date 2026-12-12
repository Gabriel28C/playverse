<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Call extends Model
{
    use HasFactory;

    protected $fillable = [
        'caller_id',
        'recipient_id',
        'room',
        'status',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caller_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function isParticipant(User $user): bool
    {
        return $this->caller_id === $user->id || $this->recipient_id === $user->id;
    }

    public function otherParticipant(User $user): ?User
    {
        return $this->caller_id === $user->id ? $this->recipient : $this->caller;
    }

    public static function generateRoom(): string
    {
        return 'PlayVerse-call-'.Str::lower(Str::random(24));
    }
}
