<?php

namespace App\Models;

use App\Helpers\Currency;
use App\Traits\HasSlug;
use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Safari extends Model
{
    use HasFactory, HasSlug, SoftDeletes, Translatable;

    protected $slugSource = 'title';

    protected $appends = ['featured_image_url', 'formatted_price', 'duration_text', 'item_type'];

    protected $fillable = [
        'category_id', 'destination_id', 'title', 'slug', 'short_description', 'description',
        'price', 'price_note', 'duration_days', 'duration_nights', 'group_size_min', 'group_size_max',
        'difficulty_level', 'accommodation_type', 'departure_location', 'itinerary', 'inclusions',
        'exclusions', 'faqs', 'featured_image', 'meta_title', 'meta_description', 'highlights',
        'child_price', 'group_discount', 'departure_time', 'what_to_bring', 'good_to_know',
        'video_url', 'meta_keywords', 'is_published', 'is_featured', 'is_bestseller', 'is_new',
        'availability_notes', 'min_age', 'max_age', 'languages_offered', 'safari_type',
        'seasonal_pricing', 'availability_dates', 'booking_deadline_days', 'sort_order', 'views_count',
        'location_name', 'latitude', 'longitude', 'pickup_locations', 'meeting_point', 'extras',
        'child_age_brackets', 'cancellation_policy', 'refund_policy',
    ];

    protected $casts = [
        'child_age_brackets' => 'array',
        'itinerary' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'faqs' => 'array',
        'highlights' => 'array',
        'what_to_bring' => 'array',
        'languages_offered' => 'array',
        'seasonal_pricing' => 'array',
        'availability_dates' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new' => 'boolean',
        'pickup_locations' => 'array',
        'extras' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(TourPackage::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->attributes['reviews_avg_rating'] ?? $this->reviews()->avg('rating');

        return $avg === null ? 0.0 : round((float) $avg, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return (int) ($this->attributes['reviews_count'] ?? $this->reviews()->count());
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image && !str_contains($this->featured_image, 'unsplash.com')) {
            if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
                return $this->featured_image;
            }
            return Storage::disk('public')->url($this->featured_image);
        }

        return asset('images/banners/hero_fallback.webp');
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$'.number_format($this->price, 0);
    }

    /** Price converted to the visitor's selected display currency. */
    public function getDisplayPriceAttribute(): float
    {
        return Currency::convert((float) $this->price);
    }

    public function getDisplayPriceFormattedAttribute(): string
    {
        return Currency::format((float) $this->price);
    }

    public function getDurationTextAttribute(): string
    {
        return __(':days Days / :nights Nights', [
            'days' => $this->duration_days,
            'nights' => $this->duration_nights ?: ($this->duration_days - 1),
        ]);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Scopes
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestseller(Builder $query): Builder
    {
        return $query->where('is_bestseller', true);
    }

    public function getNameAttribute()
    {
        return $this->title;
    }

    public function getYouTubeEmbedUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $url = $this->video_url;

        // More robust YouTube ID extraction (handles watch, embed, shorts, youtu.be, etc.)
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

        if (preg_match($pattern, $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0&showinfo=0&modestbranding=1';
        }

        return null;
    }

    public function getItemTypeAttribute(): string
    {
        return 'safari';
    }

    public function scopeVisible($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_published', true);
    }
}
