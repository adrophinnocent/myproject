<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrochureLead extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_INTERESTED = 'interested';

    public const STATUS_QUOTATION_SENT = 'quotation_sent';

    public const STATUS_BOOKED = 'booked';

    public const STATUS_NOT_INTERESTED = 'not_interested';

    public static array $statuses = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_INTERESTED => 'Interested',
        self::STATUS_QUOTATION_SENT => 'Quotation Sent',
        self::STATUS_BOOKED => 'Booked',
        self::STATUS_NOT_INTERESTED => 'Not Interested',
    ];

    protected $fillable = [
        'email',
        'name',
        'phone',
        'country',
        'preferred_language',
        'marketing_consent',
        'marketing_consent_at',
        'status',
        'download_count',
        'last_download_at',
        'booking_id',
        'quotation_id',
    ];

    protected $casts = [
        'marketing_consent' => 'boolean',
        'marketing_consent_at' => 'datetime',
        'last_download_at' => 'datetime',
        'download_count' => 'integer',
    ];

    public function downloads()
    {
        return $this->hasMany(BrochureLeadDownload::class, 'brochure_lead_id')->latest();
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function quotation()
    {
        return $this->belongsTo(TripPlan::class, 'quotation_id');
    }

    public function getLatestPackageTitleAttribute(): string
    {
        $latest = $this->downloads->first();

        return $latest ? $latest->package_title : 'N/A';
    }

    public function getLatestLanguageAttribute(): string
    {
        $latest = $this->downloads->first();

        return $latest ? strtoupper($latest->language) : strtoupper($this->preferred_language ?? 'EN');
    }
}
