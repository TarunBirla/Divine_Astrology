<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    protected $fillable = [
        'type',
        'name',
        'company_name',
        'email',
        'phone',
        'quantity',
        'budget',
        'subject',
        'practice',
        'preferred_date',
        'preferred_time',
        'consultation_slot_id',
        'consultation_price',
        'payment_reference',
        'payment_status',
        'message',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'consultation_price' => 'decimal:2',
    ];

    public function slot(): BelongsTo
    {
        return $this->belongsTo(ConsultationSlot::class, 'consultation_slot_id');
    }

    public function getResolvedPracticeAttribute(): ?string
    {
        if (! empty($this->practice)) {
            return $this->practice;
        }

        if ($this->subject && str_starts_with($this->subject, 'Appointment Request:')) {
            return trim(substr($this->subject, strlen('Appointment Request:')));
        }

        return null;
    }

    public function getResolvedDateAttribute(): ?string
    {
        if ($this->preferred_date) {
            return $this->preferred_date->format('d M Y');
        }

        if ($this->message && preg_match('/Preferred Date:\s*([^\r\n]+)/i', $this->message, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    public function getResolvedTimeAttribute(): ?string
    {
        if (! empty($this->preferred_time)) {
            return $this->preferred_time;
        }

        if ($this->message && preg_match('/Preferred Time.*?:\s*([^\r\n]+)/i', $this->message, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    public function getResolvedNotesAttribute(): ?string
    {
        if ($this->message && preg_match('/Client Notes:\s*\R+(.+)/is', $this->message, $m)) {
            return trim($m[1]);
        }

        if ($this->type !== 'booking') {
            return $this->message;
        }

        return null;
    }
}
