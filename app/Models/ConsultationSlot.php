<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

class ConsultationSlot extends Model
{
    protected $fillable = [
        'slot_date',
        'start_time',
        'duration_minutes',
        'price',
        'is_booked',
        'is_active',
        'booked_booking_id',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'duration_minutes' => 'integer',
        'price' => 'decimal:2',
        'is_booked' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class, 'booked_booking_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_booked', false);
    }

    public function getTimeRangeAttribute(): string
    {
        try {
            $start = Carbon::parse($this->start_time);
            $end = $start->copy()->addMinutes($this->duration_minutes ?: 50);

            return $start->format('h:i A') . ' – ' . $end->format('h:i A');
        } catch (Throwable $e) {
            return $this->start_time . ' (' . ($this->duration_minutes ?: 50) . ' min)';
        }
    }
}
