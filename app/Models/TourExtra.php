<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourExtra extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'name',
        'price',
        'price_type',
        'max_qty',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'max_qty' => 'integer',
        'is_active' => 'boolean',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
