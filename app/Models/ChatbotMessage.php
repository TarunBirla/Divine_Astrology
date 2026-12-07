<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender',
        'message_type',
        'raw_text',
        'normalized_text',
        'matched_intent_id',
        'matched_intent_slug',
        'confidence_score',
        'is_unanswered',
        'is_resolved',
        'payload',
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'is_unanswered' => 'boolean',
        'is_resolved' => 'boolean',
        'payload' => 'array',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatbotConversation::class, 'conversation_id');
    }

    public function matchedIntent(): BelongsTo
    {
        return $this->belongsTo(ChatbotIntent::class, 'matched_intent_id');
    }

    public function scopeUnanswered(Builder $query): Builder
    {
        return $query->where('is_unanswered', true)->where('is_resolved', false);
    }
}
