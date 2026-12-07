<?php

namespace App\Models;

use App\Services\Chatbot\IntentDetectorService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotIntent extends Model
{
    protected static function booted(): void
    {
        static::saved(fn () => IntentDetectorService::clearCache());
        static::deleted(fn () => IntentDetectorService::clearCache());
    }
    protected $fillable = [
        'slug',
        'name',
        'category',
        'priority',
        'confidence_threshold',
        'handler_key',
        'response_template',
        'follow_up_buttons',
        'is_system',
        'is_active',
    ];

    protected $casts = [
        'priority' => 'integer',
        'confidence_threshold' => 'float',
        'follow_up_buttons' => 'array',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function keywords(): HasMany
    {
        return $this->hasMany(ChatbotIntentKeyword::class, 'intent_id');
    }

    public function activeKeywords(): HasMany
    {
        return $this->hasMany(ChatbotIntentKeyword::class, 'intent_id')->where('is_active', true);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'matched_intent_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrderedByPriority(Builder $query): Builder
    {
        return $query->orderByDesc('priority')->orderBy('id');
    }
}
