<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourExtra extends Model
{
    use HasFactory;

    public const CHILD_PRICING_MODES = [
        'inherit' => 'Same as adult (legacy)',
        'full' => 'Full adult price',
        'fixed' => 'Fixed child price',
        'percentage' => 'Percentage of adult price',
        'free' => 'Free for children',
    ];

    protected $fillable = [
        'tour_id',
        'name',
        'description',
        'duration',
        'image',
        'inclusions',
        'price',
        'price_type',
        'child_pricing_mode',
        'child_price',
        'max_qty',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'float',
        'child_price' => 'float',
        'inclusions' => 'array',
        'max_qty' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Child unit price in the same currency as the extra's adult price.
     * "inherit" and "full" intentionally preserve the historical behaviour
     * where a child paid the full adult rate.
     */
    public function childUnitPrice(): float
    {
        $adult = max(0, (float) $this->price);
        $mode = $this->child_pricing_mode ?: 'inherit';

        return match ($mode) {
            'free' => 0.0,
            'fixed' => max(0, round((float) ($this->child_price ?? 0), 2)),
            'percentage' => max(0, round($adult * (min(100, max(0, (float) ($this->child_price ?? 0))) / 100), 2)),
            default => $adult,
        };
    }
}
