<?php

namespace App\Models;

use App\Helpers\Currency;
use App\Traits\HasSlug;
use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Tour extends Model
{
    use HasFactory, HasSlug, SoftDeletes, Translatable;

    protected $slugSource = 'title';

    protected $appends = ['featured_image_url', 'formatted_price', 'duration_text', 'item_type'];

    protected $fillable = [
        'title', 'slug', 'category_id', 'destination_id',
        'short_description', 'description', 'highlights',
        'price', 'price_note', 'price_basis', 'child_price', 'child_discount_percent', 'group_discount', 'deposit_required_percent',
        'duration_days', 'duration_nights', 'nights',
        'group_size_min', 'group_size_max',
        'difficulty_level', 'difficulty', 'fitness_level', 'accommodation_type',
        'departure_location', 'departure_time', 'meeting_point',
        'pickup_included', 'airport_pickup', 'transport_included', 'transport_type',
        'map_location', 'assigned_guide', 'special_notes',
        'itinerary', 'inclusions', 'exclusions', 'faqs',
        'what_to_bring', 'good_to_know', 'activities', 'best_time_to_go',
        'featured_image', 'video_url', 'brochure_path',
        'meta_title', 'meta_description', 'meta_keywords',
        'is_published', 'is_featured', 'is_bestseller', 'is_new',
        'limited_offer', 'sort_order', 'views_count',
        'start_date', 'end_date', 'available_slots',
        'seasonal_tag', 'availability_notes', 'min_age', 'max_age',
        'languages_offered', 'tour_type', 'tour_type_enum',
        'seasonal_pricing', 'availability_dates',
        'booking_deadline_days', 'deposit_percent', 'currency',
        'location_name', 'latitude', 'longitude', 'pickup_locations', 'extras', 'accommodation_options',
        'duration_type', 'start_time', 'end_time', 'return_location',
        'pricing_mode', 'infant_price', 'resident_price', 'group_price', 'net_cost',
        'capacity_per_day', 'cutoff_hours', 'confirmation_mode', 'cancellation_policy', 'refund_policy', 'weather_policy',
        'child_age_brackets',
        'pickup_options', 'default_meeting_point_name', 'meeting_point_address', 'meeting_point_latitude', 'meeting_point_longitude',
        'meeting_point_google_maps_url', 'pickup_pricing_type', 'pickup_fee', 'pickup_area_name', 'pickup_time_info',
        'dropoff_arrangements', 'pickup_instructions', 'canonical_url', 'robots_indexing', 'og_title', 'og_description',
        'og_image', 'focus_keyword',
        // New fields from migration
        'destinations', 'region', 'country', 'starts_in', 'ends_in',
        'departure_type', 'spots_per_departure', 'available_from', 'available_until', 'dates_not_available',
        'category_label', 'feature_on_home', 'promo_line', 'rating', 'number_of_reviews', 'customer_quote', 'customer_quote_author',
        'seo_title', 'seo_description', 'seo_focus_keyword', 'seo_secondary_keywords', 'seo_slug', 'seo_canonical_url', 'seo_featured_image', 'seo_image_alt_text',
        'og_title', 'og_description', 'og_image', 'twitter_title', 'twitter_description', 'twitter_image',
        'canonical_mode', 'sitemap_included',
        'schema_product', 'schema_offer', 'schema_tourist_trip', 'schema_breadcrumb', 'schema_faq', 'schema_organization',
        'seo_translations',
        'what_to_pack', 'visa_and_health', 'payment_terms', 'emergency_contact',
        'operator',
        'internal_notes',
    ];

    /**
     * Confidential staff notes must never leak into public JSON.
     */
    protected $hidden = [
        'internal_notes',
    ];

    protected function casts(): array
    {
        return [
            'pickup_options' => 'array',
            'pickup_fee' => 'decimal:2',
            'meeting_point_latitude' => 'decimal:7',
            'meeting_point_longitude' => 'decimal:7',
            'child_age_brackets' => 'array',
            'itinerary' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'faqs' => 'array',
            'highlights' => 'array',
            'extras' => 'array',
            'accommodation_options' => 'array',
            'what_to_bring' => 'array',
            'good_to_know' => 'array',
            'languages_offered' => 'array',
            'seasonal_pricing' => 'array',
            'availability_dates' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new' => 'boolean',
            'price' => 'decimal:2',
            'child_price' => 'decimal:2',
            'child_discount_percent' => 'decimal:2',
            'deposit_required_percent' => 'decimal:2',
            'pickup_locations' => 'array',
            'destinations' => 'array',
            'activities' => 'array',
            'best_time_to_go' => 'array',
            'dates_not_available' => 'array',
            'seo_secondary_keywords' => 'array',
            'seo_translations' => 'array',
            'what_to_pack' => 'array',
            'visa_and_health' => 'array',
            'emergency_contact' => 'array',
            'feature_on_home' => 'boolean',
            'sitemap_included' => 'boolean',
            'schema_product' => 'boolean',
            'schema_offer' => 'boolean',
            'schema_tourist_trip' => 'boolean',
            'schema_breadcrumb' => 'boolean',
            'schema_faq' => 'boolean',
            'schema_organization' => 'boolean',
            'rating' => 'decimal:1',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }



    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function images()
    {
        return $this->hasMany(TourImage::class)->orderBy('sort_order');
    }

    public function packages()
    {
        return $this->hasMany(TourPackage::class)->orderBy('sort_order');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function translations()
    {
        return $this->hasMany(TourTranslation::class);
    }

    public function priceTiers()
    {
        return $this->hasMany(TourPriceTier::class)->orderBy('min_people');
    }

    public function itineraryStops()
    {
        return $this->hasMany(TourItineraryStop::class)->orderBy('sort_order');
    }

    public function routeStops()
    {
        return $this->hasMany(TourRouteStop::class)->orderBy('sort_order');
    }

    public function inclusionItems()
    {
        return $this->hasMany(TourInclusion::class)->orderBy('sort_order');
    }

    public function extraAddons()
    {
        return $this->hasMany(TourExtra::class);
    }

    public function availabilities()
    {
        return $this->hasMany(TourAvailability::class);
    }

    public function blackoutDates()
    {
        return $this->hasMany(TourBlackoutDate::class)->orderBy('date');
    }

    public function getTranslation($field)
    {
        return $this->translate($field);
    }

    // Scopes
    public function scopeDayTrips($q)
    {
        return $q->where(function ($query) {
            if (Schema::hasColumn('tours', 'tour_type_enum')) {
                $query->where('tour_type_enum', 'day_trip')
                    ->orWhere('tour_type', 'day_trip');
            } else {
                $query->where('tour_type', 'day_trip')
                    ->orWhere('duration_days', 1);
            }
        });
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }

    public function scopeBestseller($q)
    {
        return $q->where('is_bestseller', true);
    }

    public function scopeByCategory($q, $id)
    {
        return $q->where('category_id', $id);
    }

    protected static function booted(): void
    {
        static::saving(function (Tour $tour) {
            $numericKeys = [
                'min_age', 'max_age', 'duration_days', 'duration_nights', 'nights',
                'group_size_min', 'group_size_max', 'available_slots', 'spots_per_departure',
                'booking_deadline_days', 'number_of_reviews', 'category_id', 'destination_id',
                'child_price', 'child_discount_percent', 'deposit_required_percent',
                'meeting_point_latitude', 'meeting_point_longitude', 'rating', 'group_discount',
                'resident_price', 'group_price', 'net_cost', 'price', 'deposit_percent',
                'pickup_fee', 'infant_price', 'capacity_per_day', 'cutoff_hours', 'sort_order', 'views_count'
            ];

            foreach ($numericKeys as $key) {
                if (array_key_exists($key, $tour->attributes)) {
                    $value = $tour->attributes[$key];
                    if (is_string($value) && trim($value) === '') {
                        $tour->attributes[$key] = null;
                    }
                }
            }
        });
    }

    public function scopeByType($q, $type)
    {
        return $q->where('tour_type', $type);
    }

    /**
     * Retrieve the model for a bound value (supports both numeric ID and slug).
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if (is_numeric($value)) {
            return $this->where('id', (int) $value)->first();
        }

        return $this->where($field ?? 'slug', $value)->first();
    }

    // Accessors
    public function getFeaturedImageUrlAttribute(): string
    {
        if (! empty($this->featured_image)) {
            $img = trim((string) $this->featured_image);
            if (! str_contains($img, 'unsplash.com')) {
                if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                    return $img;
                }
                if (str_starts_with($img, '/storage/')) {
                    return asset(ltrim($img, '/'));
                }
                if (str_starts_with($img, 'storage/')) {
                    return asset($img);
                }

                return Storage::disk('public')->url($img);
            }
        }

        // Smart category & destination fallbacks so tours without custom uploads don't all show the same lion photo
        $title = strtolower((string) ($this->title ?? $this->name ?? ''));
        $slug = strtolower((string) ($this->slug ?? ''));

        if (str_contains($title, 'kilimanjaro') || str_contains($slug, 'kilimanjaro') || str_contains($title, 'machame') || str_contains($title, 'mandara')) {
            return asset('images/kilimanjaro/kili-1.webp');
        }
        if (str_contains($title, 'elephant') || str_contains($title, 'tarangire') || str_contains($slug, 'tarangire')) {
            return asset('images/big-five/elephant.webp');
        }
        if (str_contains($title, 'rhino') || str_contains($title, 'ngorongoro') || str_contains($slug, 'ngorongoro')) {
            return asset('images/big-five/rhino.webp');
        }
        if (str_contains($title, 'leopard') || str_contains($title, 'ndutu') || str_contains($slug, 'ndutu')) {
            return asset('images/big-five/leopard.webp');
        }
        if (str_contains($title, 'waterfall') || str_contains($title, 'materuni') || str_contains($title, 'chemka') || str_contains($title, 'marangu') || str_contains($title, 'chala')) {
            return asset('images/big-five/buffalo.webp');
        }

        return asset('images/banners/hero_fallback.webp');
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$'.number_format((float) ($this->price ?? 0), 0);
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
            'nights' => $this->duration_nights,
        ]);
    }

    public function getAverageRatingAttribute(): float
    {
        // Only genuine, approved customer reviews may produce a public rating.
        // Prefer an aggregate loaded with withAvg([... , 'is_approved' => true]).
        $avg = $this->attributes['reviews_avg_rating']
            ?? ($this->relationLoaded('reviews')
                ? $this->reviews->where('is_approved', true)->avg('rating')
                : $this->reviews()->approved()->avg('rating'));

        return $avg === null ? 0.0 : round((float) $avg, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return (int) ($this->attributes['reviews_count']
            ?? ($this->relationLoaded('reviews')
                ? $this->reviews->where('is_approved', true)->count()
                : $this->reviews()->approved()->count()));
    }

    public function getCurrentPriceAttribute(): float
    {
        // Check seasonal pricing
        if ($this->seasonal_pricing) {
            $month = now()->month;
            foreach ($this->seasonal_pricing as $season) {
                if (isset($season['months']) && in_array($month, $season['months'])) {
                    return $season['price'];
                }
            }
        }

        return $this->price;
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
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
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

        if (preg_match($pattern, $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1];
        }

        return null;
    }

    public function getItemTypeAttribute(): string
    {
        return 'tour';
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
