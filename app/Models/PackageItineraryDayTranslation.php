<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageItineraryDayTranslation extends Model
{
    protected $fillable = [
        'package_itinerary_day_id',
        'locale',
        'title',
        'description',
        'destination',
        'activities',
        'optional_activities',
        'meal_plan',
        'accommodation_notes',
    ];

    protected function casts(): array
    {
        return [
            'activities' => 'array',
            'optional_activities' => 'array',
        ];
    }

    public function itineraryDay(): BelongsTo
    {
        return $this->belongsTo(PackageItineraryDay::class, 'package_itinerary_day_id');
    }
}
