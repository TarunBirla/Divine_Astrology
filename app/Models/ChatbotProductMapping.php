<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotProductMapping extends Model
{
    protected $fillable = [
        'intention_id',
        'product_id',
        'priority_order',
        'recommendation_note',
        'is_active',
    ];

    protected $casts = [
        'priority_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function intention(): BelongsTo
    {
        return $this->belongsTo(ChatbotProductIntention::class, 'intention_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
