<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'cost',
        'free_above_amount',
        'estimated_days',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'free_above_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
