<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourRouteStop extends Model
{
    use HasFactory;

    public const STOP_TYPES = [
        'start' => 'Start',
        'stop' => 'Stop',
        'park' => 'Park / Gate',
        'accommodation' => 'Accommodation',
        'activity' => 'Activity',
        'end' => 'End',
    ];

    protected $fillable = [
        'tour_id',
        'title',
        'description',
        'day_number',
        'stop_type',
        'latitude',
        'longitude',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'day_number' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'sort_order' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }
}
