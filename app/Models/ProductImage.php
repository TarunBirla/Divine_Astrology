<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image_path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): ?string
    {
        return self::resolveUrl($this->image_path);
    }

    public function getThumbUrlAttribute(): ?string
    {
        return self::resolveThumbUrl($this->image_path);
    }

    public static function resolveUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public static function resolveThumbUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $clean = ltrim($path, '/');
        if (str_starts_with($clean, 'images/products/')) {
            $rel = substr($clean, strlen('images/products/'));
            $thumb = 'images/thumbs/products/' . $rel;
            if (! file_exists(public_path($thumb))) {
                $thumb = 'images/thumbs/products/' . basename($clean);
            }
            if (file_exists(public_path($thumb))) {
                return asset($thumb);
            }
        } elseif (str_starts_with($clean, 'images/gallery/')) {
            $thumb = 'images/thumbs/gallery/' . basename($clean);
            if (file_exists(public_path($thumb))) {
                return asset($thumb);
            }
        } elseif (str_starts_with($clean, 'images/certificates/')) {
            $thumb = 'images/thumbs/certificates/' . pathinfo(basename($clean), PATHINFO_FILENAME) . '.jpg';
            if (file_exists(public_path($thumb))) {
                return asset($thumb);
            }
        }

        return self::resolveUrl($path);
    }
}
