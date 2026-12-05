<?php

namespace App\Models;

use App\Helpers\AssetHelper;
use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, Translatable;

    protected $fillable = [
        'title', 'subtitle', 'image', 'type', 'mime_type', 'page', 'media_id',
        'cta_text', 'cta_url', 'order', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1920&q=80';
        }

        $img = trim((string) $this->image);
        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }

        if (str_starts_with($img, '/storage/')) {
            return asset(ltrim($img, '/'));
        }

        if (str_starts_with($img, 'storage/')) {
            return asset($img);
        }

        return asset('storage/'.$img);
    }

    /**
     * Best modern-format fallback for the <img> element. The generated 1920
     * WebP is roughly 10x smaller than the original PNG upload.
     */
    public function getOptimizedImageUrlAttribute(): string
    {
        return AssetHelper::webpVariantUrl($this->image, 1920)
            ?? AssetHelper::webpVariantUrl($this->image, 1280)
            ?? (string) $this->image_url;
    }

    public function getWebpSrcsetAttribute(): string
    {
        return AssetHelper::webpSrcset($this->image, [640, 960, 1280, 1920]);
    }

    public function getAvifSrcsetAttribute(): string
    {
        return AssetHelper::avifSrcset($this->image, [640, 960, 1280, 1920]);
    }

    public function getMobileWebpSrcsetAttribute(): string
    {
        return AssetHelper::webpSrcset($this->image, [480, 768], '-mobile');
    }

    public function getMobileAvifSrcsetAttribute(): string
    {
        return AssetHelper::avifSrcset($this->image, [480, 768], '-mobile');
    }

    /**
     * Largest generated variant URL, used as the href fallback for a preload
     * that also carries an imagesrcset. Uploads smaller than 1920px frequently
     * have no 1920 derivative, so never assume the largest width exists.
     */
    public function getPreloadDesktopAvifUrlAttribute(): ?string
    {
        return $this->firstVariantUrl('avif', [1920, 1280, 960, 640]);
    }

    public function getPreloadDesktopWebpUrlAttribute(): ?string
    {
        return $this->firstVariantUrl('webp', [1920, 1280, 960, 640]);
    }

    public function getPreloadMobileAvifUrlAttribute(): ?string
    {
        return $this->firstVariantUrl('avif', [768, 480], '-mobile');
    }

    public function getPreloadMobileWebpUrlAttribute(): ?string
    {
        return $this->firstVariantUrl('webp', [768, 480], '-mobile');
    }

    private function firstVariantUrl(string $format, array $widths, string $suffix = ''): ?string
    {
        foreach ($widths as $width) {
            $url = $format === 'avif'
                ? AssetHelper::avifVariantUrl($this->image, (int) $width, $suffix)
                : AssetHelper::webpVariantUrl($this->image, (int) $width, $suffix);

            if ($url !== null) {
                return $url;
            }
        }

        return null;
    }

    public function media()
    {
        return $this->belongsTo(Media::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}

