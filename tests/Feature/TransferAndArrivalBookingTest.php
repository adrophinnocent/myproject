<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TransferAndArrivalBookingTest extends TestCase
{
    use RefreshDatabase;

    private Tour $tour;

    private TourPackage $package;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');

        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        $this->tour = Tour::create([
            'title' => 'Transfer Safari',
            'slug' => 'transfer-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000.00,
            'duration_days' => 4,
            'is_published' => true,
        ]);
    }

    private function makePackage(array $overrides = []): TourPackage
    {
        return TourPackage::create(array_merge([
            'tour_id' => $this->tour->id,
            'name' => 'Transfer Package',
            'selling_price' => 1000.00,
            'adult_price' => 1000.00,
            'is_active' => true,
            'is_published' => true,
        ], $overrides));
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Arrival',
            'last_name' => 'Guest',
            'email' => 'arrival@example.com',
            'phone' => '+255700000002',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(90)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'tour_package_id' => $this->package->id,
        ], $overrides);
    }

    public function test_optional_transfer_is_charged_per_group(): void
    {
        $this->package = $this->makePackage([
            'transfer_mode' => 'optional',
            'transfer_label' => 'Kilimanjaro Airport transfer',
            'transfer_price' => 50,
            'transfer_price_unit' => 'per_group',
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'airport_transfer' => 1,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(50.0, (float) $booking->airport_transfer_amount);
        $this->assertSame('Kilimanjaro Airport transfer', $booking->airport_transfer_label);
        // 2 x $1,000 - 5% group discount + $50 transfer.
        $this->assertSame(1950.0, (float) $booking->total_price);
    }

    public function test_optional_transfer_is_charged_per_person(): void
    {
        $this->package = $this->makePackage([
            'transfer_mode' => 'optional',
            'transfer_label' => 'Airport shuttle',
            'transfer_price' => 25,
            'transfer_price_unit' => 'per_person',
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'airport_transfer' => 1,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(50.0, (float) $booking->airport_transfer_amount);
    }

    public function test_transfer_not_requested_costs_nothing(): void
    {
        $this->package = $this->makePackage([
            'transfer_mode' => 'optional',
            'transfer_price' => 50,
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData())->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(0.0, (float) $booking->airport_transfer_amount);
        $this->assertNull($booking->airport_transfer_label);
    }

    public function test_included_transfer_is_free_and_labelled(): void
    {
        $this->package = $this->makePackage([
            'transfer_mode' => 'included',
            'transfer_label' => 'Airport pickup included',
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData())->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(0.0, (float) $booking->airport_transfer_amount);
        $this->assertSame('Airport pickup included', $booking->airport_transfer_label);
    }

    public function test_requesting_a_transfer_that_is_not_included_is_rejected(): void
    {
        $this->package = $this->makePackage(['transfer_mode' => 'not_included']);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'airport_transfer' => 1,
        ]))->assertSessionHasErrors('airport_transfer');

        $this->assertSame(0, Booking::count());
    }

    public function test_pre_tour_nights_are_priced_per_night_flat(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_label' => 'Pre-tour hotel night',
            'arrival_accommodation_price' => 60,
            'arrival_accommodation_price_unit' => 'night',
            'arrival_accommodation_basis' => 'per_booking',
        ]);

        $travelDate = now()->addDays(90)->startOfDay();
        $arrivalDate = $travelDate->copy()->subDays(2)->format('Y-m-d');

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_date' => $arrivalDate,
            'travel_date' => $travelDate->format('Y-m-d'),
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(2, (int) $booking->arrival_nights);
        $this->assertSame(120.0, (float) $booking->arrival_accommodation_amount);
        // 2 x $1,000 - 5% group discount + $120 arrival nights.
        $this->assertSame(2020.0, (float) $booking->total_price);
    }

    public function test_arrival_on_day_1_costs_nothing(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_price' => 60,
        ]);

        $travelDate = now()->addDays(90)->startOfDay();

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_date' => $travelDate->format('Y-m-d'),
            'travel_date' => $travelDate->format('Y-m-d'),
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(0, (int) $booking->arrival_nights);
        $this->assertSame(0.0, (float) $booking->arrival_accommodation_amount);
    }

    public function test_stay_unit_charges_once_regardless_of_nights(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_price' => 60,
            'arrival_accommodation_price_unit' => 'stay',
        ]);

        $travelDate = now()->addDays(90)->startOfDay();

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_nights' => 3,
            'travel_date' => $travelDate->format('Y-m-d'),
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(60.0, (float) $booking->arrival_accommodation_amount);
    }

    public function test_per_person_basis_multiplies_by_guests(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_price' => 60,
            'arrival_accommodation_price_unit' => 'night',
            'arrival_accommodation_basis' => 'per_person',
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_nights' => 2,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        // 2 nights x $60 x 2 guests.
        $this->assertSame(240.0, (float) $booking->arrival_accommodation_amount);
    }

    public function test_legacy_arrival_checkbox_still_books_one_flat_night(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_label' => 'Arrival night',
            'arrival_accommodation_price' => 60,
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_accommodation' => 1,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(1, (int) $booking->arrival_nights);
        $this->assertSame(60.0, (float) $booking->arrival_accommodation_amount);
    }

    public function test_arrival_after_the_tour_start_is_rejected(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_price' => 60,
        ]);

        $travelDate = now()->addDays(90)->startOfDay();

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_date' => $travelDate->copy()->addDay()->format('Y-m-d'),
            'travel_date' => $travelDate->format('Y-m-d'),
        ]))->assertSessionHasErrors('arrival_date');

        $this->assertSame(0, Booking::count());
    }

    public function test_pre_tour_nights_without_a_sellable_mode_are_rejected(): void
    {
        $this->package = $this->makePackage([
            'arrival_accommodation_mode' => 'not_included',
        ]);

        $this->post(route('booking.store', $this->tour->slug), $this->bookingData([
            'arrival_nights' => 2,
        ]))->assertSessionHasErrors('arrival_nights');

        $this->assertSame(0, Booking::count());
    }
}
