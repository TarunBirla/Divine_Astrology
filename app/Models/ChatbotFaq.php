<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ChatbotFaq extends Model
{
    protected $fillable = [
        'slug',
        'question',
        'category',
        'keywords',
        'answer',
        'action_label',
        'action_route',
        'linked_page_slug',
        'sort_order',
        'hit_count',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'hit_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
