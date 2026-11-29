<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrochureLeadDownload extends Model
{
    use HasFactory;

    protected $fillable = [
        'brochure_lead_id',
        'tour_id',
        'safari_id',
        'package_title',
        'package_slug',
        'language',
        'booking_id',
        'quotation_id',
        'email_sent',
        'email_sent_at',
        'email_error',
        'download_ip',
    ];

    protected $casts = [
        'email_sent' => 'boolean',
        'email_sent_at' => 'datetime',
    ];

    public function lead()
    {
        return $this->belongsTo(BrochureLead::class, 'brochure_lead_id');
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }

    public function safari()
    {
        return $this->belongsTo(Safari::class, 'safari_id');
    }
}
