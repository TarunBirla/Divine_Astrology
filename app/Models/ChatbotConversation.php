<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotConversation extends Model
{
    protected $fillable = [
        'conversation_token',
        'user_id',
        'session_id',
        'channel',
        'current_intent',
        'current_step',
        'state',
        'status',
        'last_activity_at',
        'expires_at',
    ];

    protected $casts = [
        'state' => 'array',
        'last_activity_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'conversation_id')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        });
    }

    public function scopeOwnedBy(Builder $query, ?int $userId, ?string $sessionId): Builder
    {
        return $query->where(function (Builder $q) use ($userId, $sessionId) {
            if ($userId !== null) {
                $q->where('user_id', $userId);
                if ($sessionId !== null && $sessionId !== '') {
                    $q->orWhere(function (Builder $sub) use ($sessionId) {
                        $sub->whereNull('user_id')->where('session_id', $sessionId);
                    });
                }

                return;
            }

            if ($sessionId !== null && $sessionId !== '') {
                $q->whereNull('user_id')->where('session_id', $sessionId);
            } else {
                $q->whereRaw('1 = 0');
            }
        });
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || ($this->expires_at !== null && $this->expires_at->isPast());
    }

    public function isOwnedBy(?int $userId, ?string $sessionId, array $sessionTokens = []): bool
    {
        if ($this->user_id !== null) {
            return $userId !== null && (int) $this->user_id === $userId;
        }

        if (in_array($this->conversation_token, $sessionTokens, true)) {
            return true;
        }

        return $sessionId !== null
            && $sessionId !== ''
            && $this->session_id !== null
            && hash_equals($this->session_id, $sessionId);
    }
}
