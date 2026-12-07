<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';

    const STATUS_APPROVED = 'approved';

    const STATUS_DEPOSIT_PAID = 'deposit_paid';

    const STATUS_CONFIRMED = 'confirmed';

    const STATUS_COMPLETED = 'completed';

    const STATUS_CANCELLED = 'cancelled';

    const PAYMENT_UNPAID = 'unpaid';

    const PAYMENT_DEPOSIT_PAID = 'deposit_paid';

    const PAYMENT_FULLY_PAID = 'fully_paid';

    const PAYMENT_REFUNDED = 'refunded';

    /** Public booking deposit terms: 30% today, balance 65 days before departure. */
    public const DEPOSIT_PERCENTAGE = 30.00;

    public const BALANCE_DUE_DAYS_BEFORE_DEPARTURE = 65;

    protected $fillable = [
        'booking_reference',
        'token',
        'tour_id',
        'safari_id',
        'trip_plan_id',
        'tour_package_id',
        'package_departure_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country',
        'nationality',
        'number_of_adults',
        'number_of_children',
        'children_ages',
        'adult_subtotal',
        'child_subtotal',
        'group_discount_percentage',
        'group_discount_amount',
        'pricing_breakdown',
        'room_supplement_amount',
        'room_selections',
        'arrival_accommodation_amount',
        'arrival_accommodation_label',
        'arrival_date',
        'arrival_nights',
        'airport_transfer_label',
        'airport_transfer_amount',
        'cancellation_policy_snapshot',
        'refund_policy_snapshot',
        'travel_date',
        'end_date',
        'flexible_dates',
        'special_requests',
        'accommodation_preference',
        'pickup_location',
        'status',
        'total_price',
        'selected_accommodation_tier',
        'currency',
        'deposit_percentage',
        'deposit_required',
        'deposit_paid',
        'balance_amount',
        'balance_due_date',
        'payment_status',
        'payment_method',
        'notes',
        'admin_notes',
        'cancellation_reason',
        'selected_extras',
        'extras_total',
        'approved_at',
        'confirmed_at',
        'cancelled_at',
        'pickup_type',
        'pickup_hotel_name',
        'pickup_hotel_address',
        'pickup_hotel_google_maps_url',
        'pickup_airport_name',
        'pickup_flight_number',
        'pickup_flight_arrival_date',
        'pickup_flight_arrival_time',
        'pickup_flight_transfer_type',
        'pickup_other_name',
        'pickup_other_address',
        'pickup_other_coordinates',
        'pickup_other_google_maps_url',
        'pickup_status',
        'pickup_time_confirmed',
        'pickup_instructions_confirmed',
        'dropoff_type',
        'dropoff_location_name',
        'dropoff_address',
        'pickup_fee_charged',
    ];

    protected function casts(): array
    {
        return [
            'pickup_flight_arrival_date' => 'date',
            'pickup_fee_charged' => 'decimal:2',
            'selected_extras' => 'array',
            'selected_accommodation_tier' => 'array',
            'children_ages' => 'array',
            'pricing_breakdown' => 'array',
            'room_selections' => 'array',
            'extras_total' => 'decimal:2',
            'adult_subtotal' => 'decimal:2',
            'child_subtotal' => 'decimal:2',
            'group_discount_percentage' => 'decimal:2',
            'group_discount_amount' => 'decimal:2',
            'room_supplement_amount' => 'decimal:2',
            'arrival_accommodation_amount' => 'decimal:2',
            'airport_transfer_amount' => 'decimal:2',
            'travel_date' => 'date',
            'end_date' => 'date',
            'arrival_date' => 'date',
            'arrival_nights' => 'integer',
            'balance_due_date' => 'date',
            'approved_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'total_price' => 'decimal:2',
            'deposit_percentage' => 'decimal:2',
            'deposit_required' => 'decimal:2',
            'deposit_paid' => 'decimal:2',
            'balance_amount' => 'decimal:2',
            'flexible_dates' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->token)) {
                do {
                    $booking->token = Str::random(48);
                } while (static::where('token', $booking->token)->exists());
            }

            if (empty($booking->booking_reference)) {
                $booking->booking_reference = static::generateNextReferenceCode();
            }

            if (empty($booking->currency)) {
                $booking->currency = 'USD';
            }

            if (empty($booking->deposit_percentage)) {
                $booking->deposit_percentage = self::DEPOSIT_PERCENTAGE;
            }
        });
    }

    public static function generateNextReferenceCode(): string
    {
        $year = date('Y');

        // A random suffix avoids the race condition of "last reference + 1" and
        // keeps references non-enumerable when they are shown in emails.
        do {
            $reference = sprintf('TWN-%s-%s', $year, strtoupper(Str::random(6)));
        } while (static::where('booking_reference', $reference)->exists());

        return $reference;
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class)->withTrashed();
    }

    public function safari()
    {
        return $this->belongsTo(Safari::class)->withTrashed();
    }

    public function tripPlan()
    {
        return $this->belongsTo(TripPlan::class);
    }

    public function tourPackage()
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function packageDeparture()
    {
        return $this->belongsTo(PackageDeparture::class);
    }

    public function payments()
    {
        return $this->hasMany(BookingPayment::class);
    }

    public function getBookableItemAttribute()
    {
        if ($this->tour) {
            return $this->tour;
        }
        if ($this->safari) {
            return $this->safari;
        }

        if ($this->tripPlan) {
            return (object) [
                'title' => $this->tripPlan->trip_title ?: 'Custom Safari: '.$this->tripPlan->name,
                'featured_image_url' => asset('images/banners/hero_fallback.webp'),
                'duration_text' => $this->tripPlan->duration ?: 'Custom Duration',
                'formatted_price' => '$'.number_format($this->tripPlan->total_price ?? 0, 0),
                'category' => (object) ['name' => 'Custom Trip'],
                'destination' => (object) ['name' => 'Tanzania'],
                'item_type' => 'custom',
                'itinerary' => $this->tripPlan->itinerary_data ?? [],
            ];
        }

        return null;
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getTotalGuestsAttribute(): int
    {
        return (int) $this->number_of_adults + (int) $this->number_of_children;
    }

    public function getCurrencySymbolAttribute(): string
    {
        return match (strtoupper($this->currency ?? 'USD')) {
            'EUR' => '€',
            'GBP' => '£',
            'TZS' => 'TSh ',
            'UGX' => 'USh ',
            'KES' => 'KSh ',
            default => '$',
        };
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return $this->currency_symbol.number_format($this->total_price ?? 0, 2);
    }

    public function getCalculatedDepositRequiredAttribute(): float
    {
        if ($this->deposit_required && $this->deposit_required > 0) {
            return (float) $this->deposit_required;
        }

        $pct = $this->deposit_percentage ?? self::DEPOSIT_PERCENTAGE;

        return round((($this->total_price ?? 0) * $pct) / 100, 2);
    }

    public function getFormattedDepositRequiredAttribute(): string
    {
        return $this->currency_symbol.number_format($this->calculated_deposit_required, 2);
    }

    public function getCalculatedBalanceAmountAttribute(): float
    {
        $total = (float) ($this->total_price ?? 0);
        $paid = (float) ($this->deposit_paid ?? 0);

        // Before the deposit is paid, show the 70% that will be due later.
        // Once payments start, reduce the balance by what has actually been paid.
        $credited = max((float) ($this->deposit_required ?? 0), $paid);

        return max(0, round($total - $credited, 2));
    }

    public function getFormattedBalanceAmountAttribute(): string
    {
        return $this->currency_symbol.number_format($this->calculated_balance_amount, 2);
    }

    public function getConfirmationUrlAttribute(): string
    {
        return route('booking.confirmation', $this->token);
    }

    public function getPaymentUrlAttribute(): string
    {
        return route('booking.payment', $this->token);
    }

    public function getTrackingUrlAttribute(): string
    {
        return route('booking.status', $this->token);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => '<span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full font-bold text-xs uppercase">Confirmed</span>',
            self::STATUS_DEPOSIT_PAID => '<span class="px-3 py-1 bg-amber-100 text-amber-900 rounded-full font-bold text-xs uppercase">Deposit Paid</span>',
            self::STATUS_APPROVED => '<span class="px-3 py-1 bg-sky-100 text-sky-800 rounded-full font-bold text-xs uppercase">Approved (Ready for Deposit)</span>',
            self::STATUS_COMPLETED => '<span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-bold text-xs uppercase">Completed</span>',
            self::STATUS_CANCELLED => '<span class="px-3 py-1 bg-rose-100 text-rose-800 rounded-full font-bold text-xs uppercase">Cancelled</span>',
            default => '<span class="px-3 py-1 bg-stone-100 text-stone-800 rounded-full font-bold text-xs uppercase">Pending Approval</span>',
        };
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
