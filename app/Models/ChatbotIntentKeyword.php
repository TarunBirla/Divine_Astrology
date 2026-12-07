<?php

namespace App\Models;

use App\Services\Chatbot\IntentDetectorService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotIntentKeyword extends Model
{
    protected static function booted(): void
    {
        static::saved(fn () => IntentDetectorService::clearCache());
        static::deleted(fn () => IntentDetectorService::clearCache());
    }
    protected $fillable = [
        'intent_id',
        'keyword',
        'normalized_keyword',
        'match_type',
        'is_synonym',
        'weight',
        'is_active',
    ];

    protected $casts = [
        'is_synonym' => 'boolean',
        'weight' => 'float',
        'is_active' => 'boolean',
    ];

    public function intent(): BelongsTo
    {
        return $this->belongsTo(ChatbotIntent::class, 'intent_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
