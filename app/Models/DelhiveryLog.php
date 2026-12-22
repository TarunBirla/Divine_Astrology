<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DelhiveryLog extends Model
{
    protected $fillable = [
        'order_id',
        'action',
        'waybill',
        'pincode',
        'request_payload',
        'response_payload',
        'http_status',
        'is_success',
        'error_message',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
        'http_status' => 'integer',
        'is_success' => 'boolean',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
