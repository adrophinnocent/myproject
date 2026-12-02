<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

/**
 * Standard room types for the TourRadar-style room allocation step.
 *
 * Idempotent: existing room types are updated for occupancy only, never for
 * price. Supplement prices stay 0 until the owner confirms their hotel
 * rates - the application never invents business values.
 */
class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            // slug => [name, max_occupants, sort_order]
            'single' => ['Single', 1, 1],
            'double' => ['Double', 2, 2],
            'twin' => ['Twin', 2, 3],
            'triple' => ['Triple', 3, 4],
            'family' => ['Family Room', 6, 5],
        ];

        foreach ($types as $slug => [$name, $maxOccupants, $sortOrder]) {
            RoomType::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'max_occupants' => $maxOccupants,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ],
            );
        }
    }
}
