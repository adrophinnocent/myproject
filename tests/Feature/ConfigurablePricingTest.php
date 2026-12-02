<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Services\TravelerPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConfigurablePricingTest extends TestCase
{
    use RefreshDatabase;

    private function tour(array $overrides = []): Tour
    {
        return Tour::create(array_merge([
            'title' => 'Pricing Test Safari',
            'slug' => 'pricing-test-safari',
            'price' => 100.00,
            'duration_days' => 3,
            'is_published' => true,
        ], $overrides));
    }

    public function test_legacy_extras_charge_children_the_adult_unit_price(): void
    {
        $pricing = app(TravelerPricingService::class);

        $quote = $pricing->priceExtras(
            [[
                'id' => 'ext_0',
                'name' => 'Legacy Balloon',
                'price' => 100.00,
                'price_type' => 'per_person',
                'child_pricing_mode' => 'inherit',
            ]],
            ['ext_0' => 3],
            1,
            2,
        );

        $this->assertSame(300.0, $quote['total']);
        $this->assertSame(1, $quote['adult_units']);
        $this->assertSame(2, $quote['child_units']);
    }

    public function test_configured_extra_child_price_applies_only_to_child_units(): void
    {
        $pricing = app(TravelerPricingService::class);

        $fixed = $pricing->priceExtras(
            [[
                'id' => 'ext_0',
                'name' => 'Fixed Child Balloon',
                'price' => 100.00,
                'price_type' => 'per_person',
                'child_pricing_mode' => 'fixed',
                'child_price' => 40.00,
            ]],
            ['ext_0' => 3],
            1,
            2,
        );

        $this->assertSame(180.0, $fixed['total']);

        $free = $pricing->priceExtras(
            [[
                'id' => 'ext_0',
                'name' => 'Free Child Balloon',
                'price' => 100.00,
                'price_type' => 'per_person',
                'child_pricing_mode' => 'free',
            ]],
            ['ext_0' => 3],
            1,
            2,
        );

        $this->assertSame(100.0, $free['total']);

        $percentage = $pricing->priceExtras(
            [[
                'id' => 'ext_0',
                'name' => 'Half Price Child Balloon',
                'price' => 100.00,
                'price_type' => 'per_person',
                'child_pricing_mode' => 'percentage',
                'child_price' => 50,
            ]],
            ['ext_0' => 3],
            1,
            2,
        );

        $this->assertSame(200.0, $percentage['total']);
    }

    public function test_per_group_extra_is_charged_once_regardless_of_headcount(): void
    {
        $pricing = app(TravelerPricingService::class);

        $quote = $pricing->priceExtras(
            [[
                'id' => 'ext_0',
                'name' => 'Private Vehicle',
                'price' => 250.00,
                'price_type' => 'per_group',
                'child_pricing_mode' => 'free',
            ]],
            ['ext_0' => 5],
            1,
            2,
        );

        $this->assertSame(250.0, $quote['total']);
        $this->assertCount(1, $quote['lines']);
        $this->assertSame(1, $quote['lines'][0]['quantity']);
    }

    public function test_booking_uses_tour_age_brackets_and_configured_extra_child_price(): void
    {
        Mail::fake();
        Storage::fake('public');
        Setting::set('group_discount_enabled', '0');

        $tour = $this->tour([
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 12, 'pricing_type' => 'fixed', 'value' => 50],
            ],
            'extras' => [[
                'name' => 'Balloon Safari',
                'price' => 100.00,
                'price_type' => 'per_person',
                'child_pricing_mode' => 'fixed',
                'child_price' => 40.00,
            ]],
        ]);

        $this->post(route('booking.store', $tour->slug), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+123456789',
            'nationality' => 'American',
            'number_of_adults' => 1,
            'number_of_children' => 1,
            'children_ages' => [8],
            'travel_date' => now()->addDays(100)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'selected_extras_qty' => ['ext_0' => 2],
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        $this->assertSame(100.0, (float) $booking->adult_subtotal);
        $this->assertSame(50.0, (float) $booking->child_subtotal);
        $this->assertSame(140.0, (float) $booking->extras_total);
        $this->assertSame(290.0, (float) $booking->total_price);
        $this->assertSame(40.0, (float) $booking->selected_extras[0]['child_price']);
    }

    public function test_separately_priced_arrival_night_is_added_only_when_selected(): void
    {
        Mail::fake();
        Storage::fake('public');
        Setting::set('group_discount_enabled', '0');

        $tour = $this->tour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Arrival Package',
            'selling_price' => 100.00,
            'adult_price' => 100.00,
            'group_discount_enabled' => false,
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_label' => 'Arrival night in Arusha',
            'arrival_accommodation_price' => 80.00,
            'cancellation_policy' => 'Owner-approved cancellation wording.',
            'refund_policy' => 'Owner-approved refund wording.',
            'is_active' => true,
            'is_published' => true,
        ]);

        $this->post(route('booking.store', $tour->slug), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+123456789',
            'nationality' => 'American',
            'number_of_adults' => 1,
            'number_of_children' => 0,
            'tour_package_id' => $package->id,
            'arrival_accommodation' => '1',
            'travel_date' => now()->addDays(100)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        $this->assertSame(80.0, (float) $booking->arrival_accommodation_amount);
        $this->assertSame(180.0, (float) $booking->total_price);
        $this->assertSame('Owner-approved cancellation wording.', $booking->cancellation_policy_snapshot);
        $this->assertSame('Owner-approved refund wording.', $booking->refund_policy_snapshot);
    }

    public function test_arrival_night_is_not_charged_when_not_selected(): void
    {
        Mail::fake();
        Storage::fake('public');
        Setting::set('group_discount_enabled', '0');

        $tour = $this->tour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Optional Arrival Package',
            'selling_price' => 100.00,
            'adult_price' => 100.00,
            'group_discount_enabled' => false,
            'arrival_accommodation_mode' => 'separate',
            'arrival_accommodation_price' => 80.00,
            'is_active' => true,
            'is_published' => true,
        ]);

        $this->post(route('booking.store', $tour->slug), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+123456789',
            'nationality' => 'American',
            'number_of_adults' => 1,
            'number_of_children' => 0,
            'tour_package_id' => $package->id,
            'travel_date' => now()->addDays(100)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        $this->assertSame(0.0, (float) $booking->arrival_accommodation_amount);
        $this->assertSame(100.0, (float) $booking->total_price);
    }
}
