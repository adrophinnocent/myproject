<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourPriceTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'min_people',
        'max_people',
        'discount_percent',
    ];

    protected $casts = [
        'min_people' => 'integer',
        'max_people' => 'integer',
        'discount_percent' => 'float',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
