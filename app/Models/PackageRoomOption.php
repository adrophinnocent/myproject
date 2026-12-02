<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageRoomOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_package_id',
        'room_type_id',
        'supplement_price',
        'supplement_basis',
        'base_occupancy',
        'child_sharing_allowed',
        'child_supplement_price',
        'max_occupancy',
        'occupancy_notes',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'child_sharing_allowed' => 'boolean',
        'supplement_price' => 'decimal:2',
        'child_supplement_price' => 'decimal:2',
        'max_occupancy' => 'integer',
        'base_occupancy' => 'integer',
    ];

    public function tourPackage()
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}
