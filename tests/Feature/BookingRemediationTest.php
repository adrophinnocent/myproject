<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BookingRemediationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');

        // These tests isolate deposit, tier and pickup behaviour; group
        // discounts have their own coverage in TravelerPricingTest.
        Setting::set('group_discount_enabled', '0');
    }

    private function makeTour(array $overrides = []): Tour
    {
        $category = Category::create([
            'name' => 'Safari',
            'slug' => 'safari-'.Str::lower(Str::random(6)),
        ]);
        $destination = Destination::create([
            'name' => 'Serengeti',
            'slug' => 'serengeti-'.Str::lower(Str::random(6)),
        ]);

        return Tour::create(array_merge([
            'title' => 'Remediation Safari',
            'slug' => 'remediation-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000.00,
            'duration_days' => 3,
            'is_published' => true,
        ], $overrides));
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+255700000000',
            'nationality' => 'Tanzanian',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(90)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ], $overrides);
    }

    public function test_tour_deposit_percentage_wins_and_summary_is_server_rendered(): void
    {
        Setting::set('deposit_percentage', '25');
        $tour = $this->makeTour(['deposit_percent' => 40]);

        $html = $this->get(route('booking.create', $tour->slug))
            ->assertOk()
            ->getContent();

        // The trusted tour value drives both Alpine and the no-JS fallback.
        $this->assertStringContainsString('depositPct: 40', $html);
        $this->assertStringContainsString('(60%', $html);
        // The page opens with one adult, so the pre-JS estimate is $1,000.
        $this->assertStringContainsString('x-text="money(depositRequired)">$400.00</span>', $html);
        $this->assertStringContainsString('x-text="money(balanceDue)">$600.00</span>', $html);
        $this->assertStringContainsString('get depositRequired() { return (this.totalPrice * this.depositPct) / 100; }', $html);

        // Client-supplied prices/percentages are ignored and recomputed server-side.
        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'total_price' => 1,
            'deposit_percentage' => 99,
            'deposit_required' => 1,
        ]))->assertRedirect();
        $booking = Booking::firstOrFail();

        $this->assertSame(2000.0, (float) $booking->total_price);
        $this->assertSame(40.0, (float) $booking->deposit_percentage);
        $this->assertSame(800.0, (float) $booking->deposit_required);
        $this->assertSame(1200.0, (float) $booking->balance_amount);
    }

    public function test_deposit_falls_back_to_setting_then_constant_and_is_clamped(): void
    {
        // Setting wins when the tour has no override, but is clamped to 1..100.
        Setting::set('deposit_percentage', '150');
        $tour = $this->makeTour();

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'email' => 'clamp-high@example.com',
        ]))->assertRedirect();
        $this->assertSame(100.0, (float) Booking::latest('id')->firstOrFail()->deposit_percentage);

        Setting::set('deposit_percentage', '0');
        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'email' => 'clamp-low@example.com',
        ]))->assertRedirect();
        $this->assertSame(1.0, (float) Booking::latest('id')->firstOrFail()->deposit_percentage);

        // An empty setting falls through to the public policy constant.
        Setting::set('deposit_percentage', '');
        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'email' => 'constant@example.com',
        ]))->assertRedirect();
        $booking = Booking::latest('id')->firstOrFail();
        $this->assertSame(30.0, (float) $booking->deposit_percentage);
        $this->assertSame(600.0, (float) $booking->deposit_required);
    }

    public function test_every_configured_tier_is_stored_and_priced_from_the_trusted_option(): void
    {
        $tiers = [
            ['id' => 'acc_budget', 'name' => 'Budget', 'price' => 1500.00],
            ['id' => 'acc_comfort', 'name' => 'Comfort', 'price' => 1953.00],
            ['id' => 'acc_luxury', 'name' => 'Luxury', 'price' => 2500.00],
        ];
        $tour = $this->makeTour(['accommodation_options' => $tiers]);

        foreach ($tiers as $index => $tier) {
            $this->post(route('booking.store', $tour->slug), $this->bookingData([
                'email' => 'tier'.$index.'@example.com',
                'tier' => $tier['id'],
            ]))->assertRedirect();

            $booking = Booking::latest('id')->firstOrFail();
            $this->assertSame($tier['id'], $booking->selected_accommodation_tier['id']);
            $this->assertSame($tier['name'], $booking->selected_accommodation_tier['name']);
            $this->assertSame($tier['price'] * 2, (float) $booking->total_price);
        }
    }

    public function test_unknown_tier_is_rejected_and_never_stored(): void
    {
        $tour = $this->makeTour([
            'accommodation_options' => [
                ['id' => 'acc_comfort', 'name' => 'Comfort', 'price' => 1953.00],
            ],
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'tier' => 'not-a-real-tier',
        ]))->assertSessionHasErrors('tier');
        $this->assertSame(0, Booking::count());

        // An unknown URL tier must not change the quote or be sent back to the form.
        $html = $this->get(route('booking.create', $tour->slug).'?tier=not-a-real-tier')
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('name="tier" value=""', $html);
        $this->assertStringContainsString('tourPrice: 1000', $html);
    }

    public function test_booking_page_displays_selected_tier_price_instead_of_package_rate(): void
    {
        $tour = $this->makeTour([
            'accommodation_options' => [
                ['id' => 'acc_comfort', 'name' => 'Comfort', 'price' => 1953.00],
            ],
        ]);
        TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Luxury Lodge Package',
            'selling_price' => 1800.00,
            'adult_price' => 1800.00,
            'is_active' => true,
            'is_published' => true,
        ]);

        $html = $this->get(route('booking.create', $tour->slug).'?tier=acc_comfort')
            ->assertOk()->getContent();

        $this->assertStringContainsString('Selected accommodation level', $html);
        $this->assertStringContainsString('1,953.00 / person', $html);
        $this->assertStringNotContainsString('1,800.00 / person', $html);
    }

    public function test_selected_tier_price_wins_over_package_and_package_name_is_still_recorded(): void
    {
        $tour = $this->makeTour([
            'accommodation_options' => [
                ['id' => 'acc_comfort', 'name' => 'Comfort', 'price' => 1953.00],
            ],
        ]);
        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Luxury Lodge Package',
            'selling_price' => 1800.00,
            'adult_price' => 1800.00,
            'child_price' => 1200.00,
            'is_active' => true,
            'is_published' => true,
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'tier' => 'acc_comfort',
            'tour_package_id' => $package->id,
            'pickup_location' => 'Airport Pickup',
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('acc_comfort', $booking->selected_accommodation_tier['id']);
        $this->assertSame(3906.0, (float) $booking->total_price); // tier price ($1,953 x 2 adults) wins over the $1,800 package
        $this->assertSame('Luxury Lodge Package', $booking->accommodation_preference);
        $this->assertSame('Airport Pickup', $booking->pickup_location);
    }

    public function test_pickup_location_has_its_own_field_instructions_and_validation(): void
    {
        $tour = $this->makeTour([
            'pickup_locations' => [
                ['name' => 'Kilimanjaro Airport', 'lat' => '-3.4', 'lng' => '37.0'],
                ['name' => 'Arusha Hotel', 'lat' => '-3.36', 'lng' => '36.68'],
            ],
        ]);

        $html = $this->get(route('booking.create', $tour->slug))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('name="pickup_location"', $html);
        $this->assertStringNotContainsString('name="accommodation_preference"', $html);
        $this->assertStringContainsString("selectedPoint: 'Kilimanjaro Airport'", $html);
        $this->assertStringContainsString('>Kilimanjaro Airport</span>', $html);
        $this->assertStringContainsString('Airport pickup:', $html);
        $this->assertStringContainsString('Hotel pickup:', $html);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'pickup_location' => 'Arusha Hotel',
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('Arusha Hotel', $booking->pickup_location);
        $this->assertNull($booking->accommodation_preference);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'email' => 'bad-pickup@example.com',
            'pickup_location' => 'Unknown Hotel',
        ]))->assertSessionHasErrors('pickup_location');
        $this->assertSame(1, Booking::count());
    }

    public function test_form_is_three_steps_with_progress_and_all_fields_preserved(): void
    {
        $tour = $this->makeTour([
            'extras' => [
                ['name' => 'Balloon Safari', 'price' => 200.00, 'price_type' => 'per_person'],
            ],
        ]);

        $html = $this->get(route('booking.create', $tour->slug))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('step: 1', $html);
        foreach ([1, 2, 3] as $step) {
            $this->assertStringContainsString('x-show="step === '.$step.'"', $html);
            $this->assertStringContainsString('aria-label="Go to step '.$step, $html);
        }
        $this->assertStringNotContainsString('x-if="step', $html);
        $this->assertStringContainsString('aria-label="Booking progress"', $html);
        $this->assertStringContainsString('@click="nextStep()"', $html);
        $this->assertStringContainsString('@click="prevStep()"', $html);

        $fields = [
            'travel_date', 'number_of_adults', 'number_of_children', 'tier',
            'pickup_location', 'special_requests', 'first_name', 'last_name',
            'email', 'phone', 'nationality', 'payment_method',
            'selected_extras_qty[ext_0]',
        ];
        foreach ($fields as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $html, $field.' must remain in the DOM across steps.');
        }

        // Steps are numbered once in the progress indicator, not on every heading.
        $this->assertSame(3, substr_count($html, 'aria-label="Go to step '));
    }
}
