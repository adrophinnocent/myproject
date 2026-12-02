<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\PackageRoomOption;
use App\Models\RoomType;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class RoomAllocationBookingTest extends TestCase
{
    use RefreshDatabase;

    private Tour $tour;

    private TourPackage $package;

    private array $roomTypes = [];

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');

        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        $this->tour = Tour::create([
            'title' => 'Allocation Safari',
            'slug' => 'allocation-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000.00,
            'duration_days' => 5,
            'is_published' => true,
        ]);

        $this->package = TourPackage::create([
            'tour_id' => $this->tour->id,
            'name' => 'Lodge Package',
            'selling_price' => 1000.00,
            'adult_price' => 1000.00,
            'is_active' => true,
            'is_published' => true,
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
        ]);

        foreach ([
            'single' => ['Single', 1, 1],
            'double' => ['Double', 2, 2],
            'twin' => ['Twin', 2, 3],
            'triple' => ['Triple', 3, 4],
            'family' => ['Family Room', 6, 5],
        ] as $slug => [$name, $occupants, $order]) {
            $this->roomTypes[$slug] = RoomType::create([
                'name' => $name,
                'slug' => $slug,
                'max_occupants' => $occupants,
                'default_supplement_price' => 0,
                'is_active' => true,
                'sort_order' => $order,
            ]);
        }
    }

    private function roomOption(string $slug, array $overrides = []): PackageRoomOption
    {
        return PackageRoomOption::create(array_merge([
            'tour_package_id' => $this->package->id,
            'room_type_id' => $this->roomTypes[$slug]->id,
            'supplement_price' => 20,
            'supplement_basis' => 'per_person',
            'child_sharing_allowed' => true,
            'child_supplement_price' => 10,
            'max_occupancy' => $this->roomTypes[$slug]->max_occupants,
            'is_available' => true,
        ], $overrides));
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Room',
            'last_name' => 'Guest',
            'email' => 'rooms@example.com',
            'phone' => '+255700000001',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(90)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'tour_package_id' => $this->package->id,
        ], $overrides);
    }

    public function test_per_person_supplements_price_each_traveller_in_their_allocated_room(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double', ['supplement_price' => 15, 'supplement_basis' => 'per_person']);

        // 2 adults in one double room => 2 x 15 = 30.
        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 1, 'adults' => 2, 'children' => 0],
            ],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(30.0, (float) $booking->room_supplement_amount);
        // 2 x $1,000 - 5% group discount + $30 supplement.
        $this->assertSame(1930.0, (float) $booking->total_price);
        $this->assertCount(1, $booking->room_selections);
        $this->assertSame('Double', $booking->room_selections[0]['room_type_name']);
        $this->assertSame('1x Double', $booking->room_type_name);
    }

    public function test_child_supplement_applies_only_when_children_share_the_room(): void
    {
        $family = $this->roomTypes['family']->id;
        $this->roomOption('family', ['supplement_price' => 15, 'child_supplement_price' => 5]);

        // 2 adults + 1 child in one family room => 2x15 + 1x5 = 35.
        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [8],
            'room_selections' => [
                ['room_type_id' => $family, 'room_count' => 1, 'adults' => 2, 'children' => 1],
            ],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(35.0, (float) $booking->room_supplement_amount);
    }

    public function test_per_room_basis_charges_the_supplement_per_room(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double', ['supplement_price' => 40, 'supplement_basis' => 'per_room']);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_adults' => 4,
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 2, 'adults' => 4, 'children' => 0],
            ],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(80.0, (float) $booking->room_supplement_amount);
    }

    public function test_per_booking_basis_charges_the_supplement_once(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double', ['supplement_price' => 40, 'supplement_basis' => 'per_booking']);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_adults' => 4,
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 2, 'adults' => 4, 'children' => 0],
            ],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(40.0, (float) $booking->room_supplement_amount);
    }

    public function test_allocation_exceeding_room_capacity_is_rejected(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double', ['max_occupancy' => 2]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_adults' => 3,
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 1, 'adults' => 3, 'children' => 0],
            ],
        ]))->assertSessionHasErrors('room_selections');

        $this->assertSame(0, Booking::count());
    }

    public function test_children_are_rejected_in_rooms_that_do_not_allow_sharing(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double', ['child_sharing_allowed' => false]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [8],
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 1, 'adults' => 2, 'children' => 1],
            ],
        ]))->assertSessionHasErrors('room_selections');

        $this->assertSame(0, Booking::count());
    }

    public function test_every_traveller_must_be_allocated(): void
    {
        $double = $this->roomTypes['double']->id;
        $this->roomOption('double');

        // Only 1 of 2 adults allocated.
        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 1, 'adults' => 1, 'children' => 0],
            ],
        ]))->assertSessionHasErrors('room_selections');

        $this->assertSame(0, Booking::count());
    }

    public function test_legacy_single_room_type_selection_keeps_the_flat_supplement(): void
    {
        $single = $this->roomTypes['single']->id;
        $this->roomOption('single', ['supplement_price' => 100, 'supplement_basis' => 'per_person']);

        // Legacy path: room_type_id only, no allocation => flat supplement.
        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'room_type_id' => $single,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(100.0, (float) $booking->room_supplement_amount);
        $this->assertNull($booking->room_selections);
    }

    public function test_mixed_room_types_are_priced_independently(): void
    {
        $double = $this->roomTypes['double']->id;
        $twin = $this->roomTypes['twin']->id;
        $single = $this->roomTypes['single']->id;
        $this->roomOption('double', ['supplement_price' => 15]);
        $this->roomOption('twin', ['supplement_price' => 10]);
        $this->roomOption('single', ['supplement_price' => 30]);

        // 2 adults in a double, 2 adults in a twin, 1 child in a single.
        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'number_of_adults' => 4,
            'number_of_children' => 1,
            'children_ages' => [9],
            'room_selections' => [
                ['room_type_id' => $double, 'room_count' => 1, 'adults' => 2, 'children' => 0],
                ['room_type_id' => $twin, 'room_count' => 1, 'adults' => 2, 'children' => 0],
                ['room_type_id' => $single, 'room_count' => 1, 'adults' => 0, 'children' => 1],
            ],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        // 2x15 + 2x10 + 1x10(child supplement) = 60.
        $this->assertSame(60.0, (float) $booking->room_supplement_amount);
        $this->assertCount(3, $booking->room_selections);
    }
}
