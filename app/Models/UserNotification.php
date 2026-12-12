<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'title',
        'body',
        'url',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function icon(): string
    {
        return match ($this->type) {
            'friend_request' => 'person-plus',
            'friend_accepted' => 'people',
            'community_join' => 'door-open',
            'community_approved' => 'check2-circle',
            'thread_reply' => 'chat-left-text',
            'call' => 'camera-video',
            'session_join' => 'controller',
            'report' => 'shield-exclamation',
            default => 'bell',
        };
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->update(['read_at' => now()]);
        }
    }
}
