<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PackageDeparture extends Model
{
    protected $fillable = [
        'tour_package_id',
        'start_date',
        'end_date',
        'capacity',
        'is_active',
        'internal_notes',
    ];

    protected $hidden = ['internal_notes'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'package_departure_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('start_date');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('start_date', '>=', now()->toDateString());
    }

    public function getSeatsBookedAttribute(): int
    {
        return (int) $this->bookings()
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->sum(DB::raw('number_of_adults + number_of_children'));
    }

    public function getSeatsRemainingAttribute(): int
    {
        return max(0, (int) $this->capacity - (int) $this->seats_booked);
    }

    public function hasAvailabilityFor(int $guests): bool
    {
        return $this->seats_remaining >= max(1, $guests);
    }

    public function isSoldOut(): bool
    {
        return $this->seats_remaining <= 0;
    }
}
