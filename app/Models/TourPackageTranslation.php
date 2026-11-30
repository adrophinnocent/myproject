<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPackageTranslation extends Model
{
    protected $fillable = [
        'tour_package_id',
        'locale',
        'name',
        'tagline',
        'short_description',
        'description',
        'accommodation_summary',
        'route_summary',
        'highlights',
        'inclusions',
        'exclusions',
        'what_to_bring',
        'good_to_know',
        'faqs',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'price_note',
        'cancellation_policy',
        'payment_terms',
        'terms_conditions',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'what_to_bring' => 'array',
            'good_to_know' => 'array',
            'faqs' => 'array',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}
