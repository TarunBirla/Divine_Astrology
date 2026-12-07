<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotProductIntention extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'description',
        'keywords',
        'linked_meaning_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function linkedMeaning(): BelongsTo
    {
        return $this->belongsTo(Meaning::class, 'linked_meaning_id');
    }

    public function mappings(): HasMany
    {
        return $this->hasMany(ChatbotProductMapping::class, 'intention_id')
            ->orderBy('priority_order')
            ->orderBy('id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'chatbot_product_mappings', 'intention_id', 'product_id')
            ->withPivot(['priority_order', 'recommendation_note', 'is_active'])
            ->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
