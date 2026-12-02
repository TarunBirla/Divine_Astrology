<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'recipient_name',
        'conferred_title',
        'issuing_institute',
        'accreditation_note',
        'student_id',
        'certificate_number',
        'issued_date',
        'description',
        'image_path',
        'pdf_path',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://')
            || str_starts_with($this->image_path, 'https://')
            || str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }

    public function getPdfUrlAttribute(): ?string
    {
        if (empty($this->pdf_path)) {
            return null;
        }

        if (str_starts_with($this->pdf_path, 'http://')
            || str_starts_with($this->pdf_path, 'https://')
            || str_starts_with($this->pdf_path, 'images/')) {
            return asset($this->pdf_path);
        }

        return asset('storage/' . ltrim($this->pdf_path, '/'));
    }
}
