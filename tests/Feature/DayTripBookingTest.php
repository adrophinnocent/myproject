<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourExtra;
use App\Models\TourPriceTier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DayTripBookingTest extends TestCase
{
    use RefreshDatabase;

    private Tour $dayTrip;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');

        $category = Category::create(['name' => 'Day Trip', 'slug' => 'day-trip-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Moshi', 'slug' => 'moshi-'.Str::lower(Str::random(6))]);

        $this->dayTrip = Tour::create([
            'title' => 'Materuni Waterfall Day Trip',
            'slug' => 'materuni-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 120.00,
            'child_price' => 60.00,
            'duration_days' => 1,
            'duration_type' => 'full_day',
            'tour_type_enum' => 'day_trip',
            'pricing_mode' => 'per_person',
            'deposit_percent' => 30,
            'is_published' => true,
        ]);
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Day',
            'last_name' => 'Tripper',
            'email' => 'daytrip@example.com',
            'phone' => '+255700000003',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(60)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ], $overrides);
    }

    public function test_day_trip_uses_tiered_pricing_and_extra_addons(): void
    {
        TourPriceTier::create([
            'tour_id' => $this->dayTrip->id,
            'min_people' => 2,
            'max_people' => 10,
            'discount_percent' => 10,
        ]);

        $extra = TourExtra::create([
            'tour_id' => $this->dayTrip->id,
            'name' => 'Village Lunch',
            'description' => 'Local Chagga lunch',
            'price' => 15.00,
            'price_type' => 'per_person',
            'child_pricing_mode' => 'inherit',
            'child_price' => 0,
            'max_qty' => 10,
            'is_active' => true,
        ]);

        $this->post(route('booking.store', $this->dayTrip->slug), $this->bookingData([
            'selected_extras_qty' => ['extra_'.$extra->id => 2],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();

        // 2 adults x $120 = $240 with a 10% tier discount => $24 off. Extras: 2 x $15 = $30.
        $this->assertSame(240.0, (float) $booking->adult_subtotal);
        $this->assertSame(10.0, (float) $booking->group_discount_percentage);
        $this->assertSame(24.0, (float) $booking->group_discount_amount);
        $this->assertSame(30.0, (float) $booking->extras_total);
        $this->assertSame(246.0, (float) $booking->total_price);
        $this->assertCount(1, $booking->selected_extras);
        $this->assertSame('extra_'.$extra->id, $booking->selected_extras[0]['id']);
    }

    public function test_day_trip_children_use_the_flat_child_price(): void
    {
        $this->post(route('booking.store', $this->dayTrip->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [7],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(240.0, (float) $booking->adult_subtotal);
        $this->assertSame(60.0, (float) $booking->child_subtotal);
        $this->assertSame(300.0, (float) $booking->total_price);
    }

    public function test_multi_day_tours_never_fall_into_day_trip_pricing(): void
    {
        // Same tour data but a multi-day duration must use the generic
        // traveller pricing engine (no price-tier lookup).
        $this->dayTrip->update(['duration_days' => 3]);

        $this->post(route('booking.store', $this->dayTrip->slug), $this->bookingData())->assertRedirect();

        $booking = Booking::firstOrFail();
        // Generic engine: 2 x $120, no tiers => $240.
        $this->assertSame(240.0, (float) $booking->adult_subtotal);
    }
}
