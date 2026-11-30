<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class PackageItineraryDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_package_id',
        'day_number',
        'title',
        'destination',
        'start_point',
        'end_point',
        'route',
        'description',
        'activities',
        'optional_activities',
        'driving_time',
        'accommodation_id',
        'room_type_id',
        'accommodation_notes',
        'meals',
        'meal_plan',
        'cover_image',
        'gallery_images',
        'is_overnight',
        'internal_notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'activities' => 'array',
            'optional_activities' => 'array',
            'gallery_images' => 'array',
            'is_overnight' => 'boolean',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PackageItineraryDayTranslation::class, 'package_itinerary_day_id');
    }

    /**
     * Resolve a day field for the active locale, then fall back to the base
     * English value. TourPackage::getItinerary() handles the final fallback to
     * the parent tour's matching day.
     */
    public function translate(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?? App::getLocale();
        $defaultLocale = config('app.fallback_locale', 'en');

        if ($locale === $defaultLocale) {
            return $this->{$field};
        }

        $translation = $this->translationFor($locale);

        return ($translation && filled($translation->{$field}))
            ? $translation->{$field}
            : $this->{$field};
    }

    public function getAccommodationNameAttribute(): ?string
    {
        return $this->accommodation?->name;
    }

    public function getMealSummaryAttribute(): ?string
    {
        return $this->meal_plan ?: $this->meals;
    }

    private function translationFor(string $locale): ?PackageItineraryDayTranslation
    {
        if (! $this->relationLoaded('translations')) {
            $this->load('translations');
        }

        return $this->translations->firstWhere('locale', $locale);
    }
}
