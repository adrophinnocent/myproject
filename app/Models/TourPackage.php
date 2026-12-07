<?php

namespace App\Models;

use App\Helpers\LocaleHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'safari_id',
        'name',
        'slug',
        'tagline',
        'short_description',
        'description',
        'package_type',
        'comfort_level',
        'duration_days',
        'duration_nights',
        'start_location',
        'end_location',
        'route_summary',
        'destinations',
        'parks',
        'group_size_min',
        'group_size_max',
        'min_age',
        'max_age',
        'child_age_min',
        'child_age_max',
        'child_pricing_enabled',
        'child_age_brackets',
        'group_discount_enabled',
        'group_discount_tiers',
        'group_discount_combines',
        'languages',
        'is_private',
        'accommodation_summary',
        'arrival_accommodation_mode',
        'arrival_accommodation_label',
        'arrival_accommodation_price',
        'arrival_accommodation_price_unit',
        'arrival_accommodation_basis',
        'transfer_mode',
        'transfer_label',
        'transfer_price',
        'transfer_price_unit',
        'room_sharing_policy',
        'child_room_sharing_rule',
        'highlights',
        'inclusions',
        'exclusions',
        'what_to_bring',
        'good_to_know',
        'faqs',
        'extras',
        'pickup_locations',
        'transport_details',
        'map_location',
        'latitude',
        'longitude',
        'cover_image',
        'gallery',
        'video_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'price_note',
        'price_basis',
        'price_valid_until',
        'booking_deadline_days',
        'cancellation_policy',
        'refund_policy',
        'payment_terms',
        'terms_conditions',
        'internal_notes',
        'selling_price',
        'adult_price',
        'child_price',
        'single_supplement',
        'deposit_percentage',
        'currency',
        'images',
        'sort_order',
        'is_active',
        'is_published',
        'published_at',
        'is_featured',
        'migrated_from_legacy',
        'legacy_source',
        'legacy_tier_id',
        // Private Internal Costs
        'supplier_hotel_cost',
        'park_fees_cost',
        'transport_cost',
        'guide_cost',
        'meals_cost',
        'transfers_cost',
        'other_costs',
        'pickup_options',
        'default_meeting_point_name',
        'meeting_point_address',
        'meeting_point_latitude',
        'meeting_point_longitude',
        'meeting_point_google_maps_url',
        'pickup_pricing_type',
        'pickup_fee',
        'pickup_area_name',
        'pickup_time_info',
        'dropoff_arrangements',
        'pickup_instructions',
        // Meeting Point & Pickup Location fields
        'meeting_point_type',
        'meeting_point_name',
        'meeting_point_city',
        'meeting_point_instructions',
        'pickup_available',
        'pickup_included',
        'pickup_type',
        'pickup_coverage_area',
        'pickup_additional_charges',
        'pickup_charge_currency',
        'custom_pickup_location_name',
        'custom_pickup_address',
        'custom_pickup_google_maps_url',
        'custom_pickup_instructions',
        'airport_name',
        'airport_code',
        'airport_flight_details_required',
        'airport_transfer_included',
        'airport_transfer_additional_cost',
        'arrival_meeting_instructions',
        'guest_pickup_information',
        'canonical_url',
        'robots_indexing',
        'og_title',
        'og_description',
        'og_image',
        'focus_keyword',
    ];

    /**
     * Private costing and internal notes must never leak into public JSON.
     */
    protected $hidden = [
        'supplier_hotel_cost',
        'park_fees_cost',
        'transport_cost',
        'guide_cost',
        'meals_cost',
        'transfers_cost',
        'other_costs',
        'internal_notes',
    ];

    /**
     * Keep a freshly created model consistent with the database defaults
     * without needing a refresh, especially for draft/published state.
     */
    protected $attributes = [
        'is_active' => true,
        'is_published' => false,
        'is_featured' => false,
        'migrated_from_legacy' => false,
        'is_private' => true,
        'currency' => 'USD',
        'deposit_percentage' => 30,
        'price_basis' => 'per_person',
        'sort_order' => 0,
    ];

    protected function casts(): array
    {
        return [
            'destinations' => 'array',
            'parks' => 'array',
            'languages' => 'array',
            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'what_to_bring' => 'array',
            'good_to_know' => 'array',
            'faqs' => 'array',
            'extras' => 'array',
            'pickup_locations' => 'array',
            'transport_details' => 'array',
            'images' => 'array',
            'gallery' => 'array',
            'child_age_brackets' => 'array',
            'group_discount_tiers' => 'array',
            'child_pricing_enabled' => 'boolean',
            'group_discount_enabled' => 'boolean',
            'group_discount_combines' => 'boolean',
            'is_private' => 'boolean',
            'is_active' => 'boolean',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'migrated_from_legacy' => 'boolean',
            'published_at' => 'datetime',
            'price_valid_until' => 'date',
            'selling_price' => 'decimal:2',
            'adult_price' => 'decimal:2',
            'child_price' => 'decimal:2',
            'single_supplement' => 'decimal:2',
            'arrival_accommodation_price' => 'decimal:2',
            'transfer_price' => 'decimal:2',
            'deposit_percentage' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'supplier_hotel_cost' => 'decimal:2',
            'park_fees_cost' => 'decimal:2',
            'transport_cost' => 'decimal:2',
            'guide_cost' => 'decimal:2',
            'meals_cost' => 'decimal:2',
            'transfers_cost' => 'decimal:2',
            'other_costs' => 'decimal:2',
            'pickup_available' => 'boolean',
            'pickup_included' => 'boolean',
            'pickup_options' => 'array',
            'pickup_fee' => 'decimal:2',
            'meeting_point_latitude' => 'decimal:7',
            'meeting_point_longitude' => 'decimal:7',
            'pickup_additional_charges' => 'decimal:2',
            'pickup_charge_currency' => 'string',
            'airport_flight_details_required' => 'boolean',
            'airport_transfer_included' => 'boolean',
            'airport_transfer_additional_cost' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TourPackage $package) {
            if (empty($package->slug)) {
                $package->slug = $package->makeUniqueSlug((string) $package->name);
            }
        });
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class)->withTrashed();
    }

    public function safari(): BelongsTo
    {
        return $this->belongsTo(Safari::class)->withTrashed();
    }

    public function itineraryDays(): HasMany
    {
        return $this->hasMany(PackageItineraryDay::class)->orderBy('day_number');
    }

    public function roomOptions(): HasMany
    {
        return $this->hasMany(PackageRoomOption::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(PackageDeparture::class)->orderBy('start_date');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TourPackageTranslation::class);
    }

    /**
     * A package belongs to either a tour or a safari. This helper gives the
     * content inheritance methods one parent to fall back to.
     */
    public function parentItem(): Tour|Safari|null
    {
        return $this->tour ?? $this->safari;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Publicly visible means the package is both published and enabled.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isVisible(): bool
    {
        return (bool) $this->is_published && (bool) $this->is_active;
    }

    /**
     * Publishing always enables the package because a published but inactive
     * record would still be invisible to guests.
     */
    public function publish(): void
    {
        $this->forceFill([
            'is_published' => true,
            'is_active' => true,
            'published_at' => $this->published_at ?: now(),
        ])->save();
    }

    public function unpublish(): void
    {
        $this->forceFill([
            'is_published' => false,
            'published_at' => null,
        ])->save();
    }

    public function togglePublication(): void
    {
        $this->is_published ? $this->unpublish() : $this->publish();
    }

    public function toggleFeatured(): void
    {
        $this->forceFill(['is_featured' => ! $this->is_featured])->save();
    }

    /**
     * Public language versions only include a translation once it has enough
     * content to be useful. Empty or half-finished admin rows are never
     * advertised to guests.
     *
     * @return array<int, string>
     */
    public function availableTranslationLocales(): array
    {
        if (! $this->relationLoaded('translations')) {
            $this->load('translations');
        }

        $locales = [];

        // Use the configured content-locale order so admin language tabs and
        // preview links are deterministic (English is always first).
        foreach (LocaleHelper::contentLocales() as $locale) {
            if ($this->hasUsableTranslation($locale)) {
                $locales[] = $locale;
            }
        }

        return array_values(array_unique($locales));
    }

    public function hasUsableTranslation(string $locale): bool
    {
        $locale = strtolower($locale);

        if ($locale === LocaleHelper::defaultLocale()) {
            return true;
        }

        if (! $this->relationLoaded('translations')) {
            $this->load('translations');
        }

        $translation = $this->translations->firstWhere('locale', $locale);

        if (! $translation) {
            return false;
        }

        // A language link is useful only when the translated package name and
        // at least one descriptive field are present. Other fields may still
        // fall back to English without making the language version look empty.
        return filled($translation->name)
            && (filled($translation->tagline)
                || filled($translation->short_description)
                || filled($translation->description));
    }

    /**
     * The package's own selling price, then the adult price, then the parent
     * tour price as a last-resort fallback for incomplete legacy records.
     */
    public function getPrice(): float
    {
        if ((float) $this->selling_price > 0) {
            return (float) $this->selling_price;
        }

        if (filled($this->adult_price)) {
            return (float) $this->adult_price;
        }

        return (float) ($this->parentItem()?->price ?? 0);
    }

    public function getPriceAttribute(): float
    {
        return $this->getPrice();
    }

    public function getCurrency(): string
    {
        return strtoupper((string) ($this->currency ?: $this->parentItem()?->currency ?: 'USD'));
    }

    public function getChildPrice(): ?float
    {
        if (filled($this->child_price)) {
            return (float) $this->child_price;
        }

        $parentPrice = $this->parentItem()?->child_price;

        return filled($parentPrice) ? (float) $parentPrice : null;
    }

    public function getDepositPercentage(): float
    {
        if ((float) $this->deposit_percentage > 0) {
            return (float) $this->deposit_percentage;
        }

        $parentDeposit = $this->parentItem()?->deposit_percent;

        return (float) ($parentDeposit ?: 30);
    }

    public function getDescription(): ?string
    {
        $value = $this->inheritField('description');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getShortDescription(): ?string
    {
        $value = $this->inheritField('short_description');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getTagline(): ?string
    {
        $value = $this->translate('tagline');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getHighlights(): array
    {
        return $this->inheritList('highlights');
    }

    public function getInclusions(): array
    {
        return $this->inheritList('inclusions');
    }

    public function getExclusions(): array
    {
        return $this->inheritList('exclusions');
    }

    public function getWhatToBring(): array
    {
        return $this->inheritList('what_to_bring');
    }

    public function getGoodToKnow(): array
    {
        return $this->inheritList('good_to_know');
    }

    public function getFaqs(): array
    {
        return $this->inheritList('faqs');
    }

    public function getAccommodationSummary(): ?string
    {
        $value = $this->inheritField('accommodation_summary', 'accommodation_type');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getComfortLevel(): ?string
    {
        $value = $this->inheritField('comfort_level');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getRouteSummary(): ?string
    {
        $value = $this->translate('route_summary');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getDurationDays(): ?int
    {
        $value = $this->inheritField('duration_days');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getDurationNights(): ?int
    {
        $value = $this->inheritField('duration_nights');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getGroupSizeMin(): ?int
    {
        $value = $this->inheritField('group_size_min');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getGroupSizeMax(): ?int
    {
        $value = $this->inheritField('group_size_max');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getMinAge(): ?int
    {
        $value = $this->inheritField('min_age');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getMaxAge(): ?int
    {
        $value = $this->inheritField('max_age');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getStartLocation(): ?string
    {
        $value = $this->inheritField('start_location', 'departure_location');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getEndLocation(): ?string
    {
        $value = $this->translate('end_location');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getLanguages(): array
    {
        return $this->inheritList('languages', 'languages_offered');
    }

    public function getPickupLocations(): array
    {
        return $this->inheritList('pickup_locations');
    }

    public function getExtras(): array
    {
        return $this->inheritList('extras');
    }

    public function getBookingDeadlineDays(): ?int
    {
        $value = $this->inheritField('booking_deadline_days');

        return $this->hasContent($value) ? (int) $value : null;
    }

    public function getPriceNote(): ?string
    {
        $value = $this->inheritField('price_note');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getCancellationPolicy(): ?string
    {
        $value = $this->translate('cancellation_policy');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getPaymentTerms(): ?string
    {
        $value = $this->translate('payment_terms');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getTermsConditions(): ?string
    {
        $value = $this->translate('terms_conditions');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getMapLocation(): ?string
    {
        $value = $this->inheritField('map_location');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getLatitude(): ?float
    {
        $value = $this->inheritField('latitude');

        return $this->hasContent($value) ? (float) $value : null;
    }

    public function getLongitude(): ?float
    {
        $value = $this->inheritField('longitude');

        return $this->hasContent($value) ? (float) $value : null;
    }

    public function getVideoUrl(): ?string
    {
        $value = $this->inheritField('video_url');

        return $this->hasContent($value) ? (string) $value : null;
    }

    public function getMetaTitle(): ?string
    {
        $value = $this->inheritField('meta_title');

        if ($this->hasContent($value)) {
            return (string) $value;
        }

        $name = $this->translate('name');

        return $this->hasContent($name) ? (string) $name : null;
    }

    public function getMetaDescription(): ?string
    {
        $value = $this->inheritField('meta_description');

        if ($this->hasContent($value)) {
            return (string) $value;
        }

        return $this->getShortDescription() ?: $this->getDescription();
    }

    public function getMetaKeywords(): ?string
    {
        $value = $this->inheritField('meta_keywords');

        return $this->hasContent($value) ? (string) $value : null;
    }

    /**
     * Package images override the parent. A package without its own cover,
     * gallery or images inherits the tour/safari featured image and gallery.
     *
     * @return array<int, string>
     */
    public function getImages(): array
    {
        $images = array_values(array_unique(array_filter(array_merge(
            [$this->cover_image],
            $this->toList($this->gallery),
            $this->toList($this->images),
        ), fn ($path) => $this->hasContent($path))));

        if ($images !== []) {
            return $images;
        }

        $parent = $this->parentItem();

        if (! $parent) {
            return [];
        }

        $parentImages = [];

        if ($this->hasContent($parent->featured_image)) {
            $parentImages[] = $parent->featured_image;
        }

        if ($parent instanceof Tour) {
            foreach ($parent->images()->orderBy('sort_order')->pluck('image_path') as $path) {
                if ($this->hasContent($path)) {
                    $parentImages[] = $path;
                }
            }
        }

        return array_values(array_unique($parentImages));
    }

    /**
     * @return array<int, string>
     */
    public function getImageUrls(): array
    {
        return array_map(fn (string $path) => $this->imageUrl($path), $this->getImages());
    }

    public function imageUrl(string $path): string
    {
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        // The media picker stores rooted public URLs such as /storage/....
        if (Str::startsWith($path, '/')) {
            return url($path);
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Return a normalized itinerary. Package day rows overlay matching days
     * from the parent tour/safari, so an admin can override one day or one
     * hotel without rewriting the whole itinerary.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getItinerary(): array
    {
        $parentDays = $this->parentItineraryDays();
        $packageDays = $this->packageItineraryDays();

        if ($packageDays === []) {
            return array_values($parentDays);
        }

        $days = $parentDays;

        foreach ($packageDays as $dayNumber => $packageDay) {
            $days[$dayNumber] = $this->mergeItineraryDay(
                $days[$dayNumber] ?? $this->emptyItineraryDay($dayNumber),
                $packageDay,
            );
        }

        ksort($days);

        return array_values($days);
    }

    public function getFormattedSellingPriceAttribute(): string
    {
        return $this->formatMoney($this->getPrice(), $this->getCurrency());
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->formatMoney($this->getPrice(), $this->getCurrency());
    }

    // INTERNAL PRIVATE COSTING COMPUTED ATTRIBUTES (Hidden from Guests)
    public function getTotalInternalCostAttribute(): float
    {
        return (float) ($this->supplier_hotel_cost +
            $this->park_fees_cost +
            $this->transport_cost +
            $this->guide_cost +
            $this->meals_cost +
            $this->transfers_cost +
            $this->other_costs);
    }

    public function getExpectedProfitAttribute(): float
    {
        return (float) ($this->getPrice() - $this->total_internal_cost);
    }

    public function getProfitMarginPercentAttribute(): float
    {
        $price = $this->getPrice();

        if ($price <= 0) {
            return 0.0;
        }

        return round(($this->expected_profit / $price) * 100, 1);
    }

    private function inheritField(string $field, ?string $parentField = null, mixed $default = null): mixed
    {
        $value = $this->translate($field);

        if ($this->hasContent($value)) {
            return $value;
        }

        $parent = $this->parentItem();

        if ($parent) {
            $parentValue = $parent->translate($parentField ?? $field);

            if ($this->hasContent($parentValue)) {
                return $parentValue;
            }
        }

        return $default;
    }

    private function inheritList(string $field, ?string $parentField = null): array
    {
        return $this->toList($this->inheritField($field, $parentField));
    }

    private function toList(mixed $value): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                $value = preg_split('/\r\n|\r|\n/', $value) ?: [];
            }
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, fn ($item) => $this->hasContent($item)));
    }

    private function hasContent(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if ($this->hasContent($item)) {
                    return true;
                }
            }

            return false;
        }

        if (is_string($value)) {
            return trim($value) !== '';
        }

        return $value !== null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parentItineraryDays(): array
    {
        $parent = $this->parentItem();

        if (! $parent) {
            return [];
        }

        $raw = $parent->translate('itinerary');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        if (! is_array($raw)) {
            return [];
        }

        $isList = array_is_list($raw);
        $days = [];
        $position = 0;

        foreach ($raw as $key => $item) {
            $position++;

            if (is_string($item)) {
                $item = ['description' => $item];
            }

            if (! is_array($item)) {
                continue;
            }

            $dayNumber = $this->resolveDayNumber($key, $item, $position, $isList);

            $days[$dayNumber] = [
                'day_number' => $dayNumber,
                'title' => $item['title'] ?? null,
                'description' => $item['description'] ?? null,
                'destination' => $item['destination'] ?? null,
                'start_point' => $item['start_point'] ?? null,
                'end_point' => $item['end_point'] ?? null,
                'route' => $item['route'] ?? null,
                'activities' => $this->toActivities($item['activities'] ?? $item['activity'] ?? null),
                'optional_activities' => $this->toActivities($item['optional_activities'] ?? null),
                'driving_time' => $item['driving_time'] ?? null,
                'accommodation' => $item['accommodation'] ?? $item['hotel'] ?? null,
                'accommodation_notes' => $item['accommodation_notes'] ?? null,
                'room_type' => $item['room_type'] ?? null,
                'meals' => $item['meals'] ?? null,
                'meal_plan' => $item['meal_plan'] ?? null,
                'cover_image' => $item['cover_image'] ?? $item['image'] ?? null,
                'gallery_images' => $this->toList($item['gallery_images'] ?? $item['images'] ?? null),
                'is_overnight' => array_key_exists('is_overnight', $item) ? (bool) $item['is_overnight'] : true,
            ];
        }

        ksort($days);

        return $days;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function packageItineraryDays(): array
    {
        $days = $this->relationLoaded('itineraryDays')
            ? $this->itineraryDays
            : $this->itineraryDays()->with(['accommodation', 'roomType', 'translations'])->get();

        $result = [];

        foreach ($days as $day) {
            $dayNumber = (int) $day->day_number;

            $result[$dayNumber] = [
                'day_number' => $dayNumber,
                'title' => $day->translate('title'),
                'description' => $day->translate('description'),
                'destination' => $day->translate('destination'),
                'start_point' => $day->start_point,
                'end_point' => $day->end_point,
                'route' => $day->route,
                'activities' => $this->toActivities($day->translate('activities')),
                'optional_activities' => $this->toActivities($day->translate('optional_activities')),
                'driving_time' => $day->driving_time,
                'accommodation' => $day->accommodation?->name,
                'accommodation_notes' => $day->translate('accommodation_notes'),
                'room_type' => $day->roomType?->name,
                'meals' => $day->meals,
                'meal_plan' => $day->translate('meal_plan'),
                'cover_image' => $day->cover_image,
                'gallery_images' => $this->toList($day->gallery_images),
                'is_overnight' => (bool) $day->is_overnight,
            ];
        }

        ksort($result);

        return $result;
    }

    /**
     * @param  array<string, mixed>  $parentDay
     * @param  array<string, mixed>  $packageDay
     * @return array<string, mixed>
     */
    private function mergeItineraryDay(array $parentDay, array $packageDay): array
    {
        $merged = $parentDay;

        $fields = [
            'title', 'description', 'destination', 'start_point', 'end_point',
            'route', 'driving_time', 'accommodation', 'accommodation_notes',
            'room_type', 'meals', 'meal_plan', 'cover_image',
        ];

        foreach ($fields as $field) {
            $value = $packageDay[$field] ?? null;

            if ($this->hasContent($value)) {
                $merged[$field] = $value;
            }
        }

        foreach (['activities', 'optional_activities', 'gallery_images'] as $field) {
            $value = $packageDay[$field] ?? [];

            if ($value !== []) {
                $merged[$field] = $value;
            }
        }

        $merged['is_overnight'] = (bool) ($packageDay['is_overnight'] ?? $parentDay['is_overnight'] ?? true);

        return $merged;
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyItineraryDay(int $dayNumber): array
    {
        return [
            'day_number' => $dayNumber,
            'title' => null,
            'description' => null,
            'destination' => null,
            'start_point' => null,
            'end_point' => null,
            'route' => null,
            'activities' => [],
            'optional_activities' => [],
            'driving_time' => null,
            'accommodation' => null,
            'accommodation_notes' => null,
            'room_type' => null,
            'meals' => null,
            'meal_plan' => null,
            'cover_image' => null,
            'gallery_images' => [],
            'is_overnight' => true,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function resolveDayNumber(int|string $key, array $item, int $position, bool $isList): int
    {
        if (isset($item['day_number']) && is_numeric($item['day_number'])) {
            return (int) $item['day_number'];
        }

        if (isset($item['day']) && is_numeric($item['day'])) {
            return (int) $item['day'];
        }

        if (is_string($key) && preg_match('/^day[_-]?(\d+)$/i', $key, $matches)) {
            return (int) $matches[1];
        }

        if (! $isList && is_numeric($key)) {
            return (int) $key;
        }

        return $position;
    }

    /**
     * @return array<int, string>
     */
    private function toActivities(mixed $value): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                $value = preg_split('/\r\n|\r|\n|,/', $value) ?: [];
            }
        }

        if (! is_array($value)) {
            return [];
        }

        $result = [];

        foreach ($value as $item) {
            if (is_array($item)) {
                $item = implode(' ', array_filter($item, 'is_scalar'));
            }

            if (is_scalar($item) && trim((string) $item) !== '') {
                $result[] = trim((string) $item);
            }
        }

        return $result;
    }

    private function makeUniqueSlug(string $name): string
    {
        $base = Str::limit(Str::slug($name), 180, '') ?: 'package';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->when($this->tour_id, fn (Builder $query, $id) => $query->where('tour_id', $id), fn (Builder $query) => $query->whereNull('tour_id'))
            ->when($this->safari_id, fn (Builder $query, $id) => $query->where('safari_id', $id), fn (Builder $query) => $query->whereNull('safari_id'))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function formatMoney(float $amount, string $currency): string
    {
        $symbol = match (strtoupper($currency)) {
            'EUR' => '€',
            'GBP' => '£',
            'TZS' => 'TSh ',
            default => '$',
        };

        return $symbol.number_format($amount, 2);
    }

    /**
     * Resolve a package field for the active locale. Loaded translations are
     * reused so rendering a page does not trigger one query per field.
     */
    public function translate(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?? App::getLocale();
        $defaultLocale = config('app.fallback_locale', 'en');

        if ($locale === $defaultLocale) {
            return $this->{$field};
        }

        if (! $this->relationLoaded('translations')) {
            $this->load('translations');
        }

        $translation = $this->translations->firstWhere('locale', $locale);

        return ($translation && filled($translation->{$field}))
            ? $translation->{$field}
            : $this->{$field};
    }
}
