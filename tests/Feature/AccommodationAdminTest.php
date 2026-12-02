<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\RoomType;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AccommodationAdminTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin()
    {
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);

        return $this->actingAs($admin);
    }

    private function makeTour(): Tour
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        return Tour::create([
            'title' => 'Admin Package Tour',
            'slug' => 'admin-pkg-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000,
            'duration_days' => 5,
            'is_published' => true,
        ]);
    }

    public function test_admin_can_configure_transfer_arrival_units_and_room_basis(): void
    {
        $this->makeAdmin();
        $tour = $this->makeTour();
        $roomType = RoomType::create([
            'name' => 'Double',
            'slug' => 'double',
            'max_occupants' => 2,
            'is_active' => true,
        ]);

        $payload = [
            'name' => 'Configured Package',
            'tour_id' => $tour->id,
            'selling_price' => 1200,
            'adult_price' => 1200,
            'currency' => 'USD',
            'deposit_percentage' => 30,
            'sort_order' => 0,
            'save_action' => 'publish',
            'transfer_mode' => 'optional',
            'transfer_label' => 'Airport shuttle',
            'transfer_price' => 40,
            'transfer_price_unit' => 'per_group',
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_label' => 'Pre-tour night',
            'arrival_accommodation_price' => 55,
            'arrival_accommodation_price_unit' => 'night',
            'arrival_accommodation_basis' => 'per_room',
            'room_options' => [
                $roomType->id => [
                    'enabled' => 1,
                    'supplement_price' => 25,
                    'supplement_basis' => 'per_room',
                    'base_occupancy' => 2,
                    'child_sharing_allowed' => 1,
                    'child_supplement_price' => 10,
                    'max_occupancy' => 2,
                ],
            ],
        ];

        $this->post(route('admin.tour-packages.store'), $payload)->assertRedirect();

        $package = TourPackage::firstOrFail();
        $this->assertSame('optional', $package->transfer_mode);
        $this->assertSame('Airport shuttle', $package->transfer_label);
        $this->assertSame(40.0, (float) $package->transfer_price);
        $this->assertSame('per_group', $package->transfer_price_unit);
        $this->assertSame('separate', $package->arrival_accommodation_mode);
        $this->assertSame('night', $package->arrival_accommodation_price_unit);
        $this->assertSame('per_room', $package->arrival_accommodation_basis);

        $option = $package->roomOptions()->first();
        $this->assertSame('per_room', $option->supplement_basis);
        $this->assertSame(2, (int) $option->base_occupancy);
        $this->assertSame(25.0, (float) $option->supplement_price);
    }

    public function test_standard_room_types_are_seeded_once_and_never_repriced(): void
    {
        $this->seed(\Database\Seeders\RoomTypeSeeder::class);

        $single = RoomType::where('slug', 'single')->firstOrFail();
        $this->assertSame(1, (int) $single->max_occupants);
        $this->assertSame(0.0, (float) $single->default_supplement_price);

        // Second run must be idempotent.
        $this->seed(\Database\Seeders\RoomTypeSeeder::class);
        $this->assertSame(1, RoomType::where('slug', 'single')->count());
        $this->assertSame(5, RoomType::count());
    }
}
