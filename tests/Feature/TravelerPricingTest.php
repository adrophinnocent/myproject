<?php

namespace Tests\Feature;

use App\Mail\CustomerBookingConfirmation;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Services\TravelerPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TravelerPricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');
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
            'title' => 'Pricing Safari',
            'slug' => 'pricing-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000.00,
            'duration_days' => 3,
            'is_published' => true,
        ], $overrides));
    }

    private function makePackage(Tour $tour, array $overrides = []): TourPackage
    {
        return TourPackage::create(array_merge([
            'tour_id' => $tour->id,
            'name' => 'Pricing Package',
            'selling_price' => 1000.00,
            'adult_price' => 1000.00,
            'is_active' => true,
            'is_published' => true,
        ], $overrides));
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Pricing',
            'last_name' => 'Guest',
            'email' => 'pricing@example.com',
            'phone' => '+255700000000',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(90)->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ], $overrides);
    }

    public function test_default_group_discount_tiers_apply_to_every_band(): void
    {
        Setting::set('group_discount_enabled', '1');
        Setting::set('group_discount_tiers', '');

        $tour = $this->makeTour();
        $package = $this->makePackage($tour, ['group_discount_enabled' => true]);
        $service = app(TravelerPricingService::class);

        $expected = [
            1 => 0.0,
            2 => 5.0,
            3 => 7.0,
            4 => 7.0,
            5 => 10.0,
            6 => 10.0,
            7 => 12.0,
            8 => 12.0,
            9 => 12.0,
            10 => 15.0,
            12 => 15.0,
        ];

        foreach ($expected as $adults => $percent) {
            $quote = $service->quote($package, 1000.00, $adults, []);

            $this->assertSame($percent, $quote['group_discount_percentage'], "Wrong discount for {$adults} travellers.");
            $this->assertSame($adults, $quote['paying_travelers']);
            $this->assertSame(round($adults * 1000 * $percent / 100, 2), $quote['group_discount_amount']);
            $this->assertSame(round($adults * 1000 * (1 - $percent / 100), 2), $quote['traveler_total']);
            $this->assertGreaterThanOrEqual(0, $quote['traveler_total']);
        }
    }

    public function test_child_prices_come_from_age_brackets_and_support_fixed_and_percentage_rates(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 1, 'pricing_type' => 'percentage', 'value' => 0],
                ['min_age' => 2, 'max_age' => 5, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 6, 'max_age' => 12, 'pricing_type' => 'fixed', 'value' => 300],
                ['min_age' => 13, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 75],
            ],
            'group_discount_enabled' => true,
        ]);
        $service = app(TravelerPricingService::class);

        $quote = $service->quote($package, 1000.00, 2, [4, 8, 15, 0]);

        $this->assertSame(500.0, $quote['children'][0]['price']);
        $this->assertSame(300.0, $quote['children'][1]['price']);
        $this->assertSame(750.0, $quote['children'][2]['price']);
        $this->assertSame(0.0, $quote['children'][3]['price']);
        $this->assertSame(3, $quote['paying_children']);
        $this->assertSame(1, $quote['free_children']);
        $this->assertSame(1550.0, $quote['child_subtotal']);
        $this->assertSame(2000.0, $quote['adult_subtotal']);
        // 5 paying travellers: 2 adults + the 50% child + the fixed-price
        // child + the 75% child. The free infant does not count.
        $this->assertSame(5, $quote['paying_travelers']);
        $this->assertSame(10.0, $quote['group_discount_percentage']);
        $this->assertSame(200.0, $quote['group_discount_amount']);
        $this->assertSame(3350.0, $quote['traveler_total']);
        $this->assertSame([], $quote['errors']);
    }

    public function test_free_infants_do_not_increase_group_eligibility(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 1, 'pricing_type' => 'percentage', 'value' => 0],
                ['min_age' => 2, 'max_age' => 12, 'pricing_type' => 'percentage', 'value' => 50],
            ],
            'group_discount_enabled' => true,
        ]);
        $service = app(TravelerPricingService::class);

        $oneAdultAndInfant = $service->quote($package, 1000.00, 1, [1]);
        $this->assertSame(1, $oneAdultAndInfant['paying_travelers']);
        $this->assertSame(0.0, $oneAdultAndInfant['group_discount_percentage']);
        $this->assertSame(1000.0, $oneAdultAndInfant['traveler_total']);

        $oneAdultAndChild = $service->quote($package, 1000.00, 1, [5]);
        $this->assertSame(2, $oneAdultAndChild['paying_travelers']);
        $this->assertSame(5.0, $oneAdultAndChild['group_discount_percentage']);
        $this->assertSame(1450.0, $oneAdultAndChild['traveler_total']);
    }

    public function test_group_discount_is_applied_once_and_never_double_stacks(): void
    {
        $tour = $this->makeTour();
        $basePackage = [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
            'group_discount_enabled' => true,
        ];

        $adultOnly = $this->makePackage($tour, array_merge($basePackage, [
            'name' => 'Adults Only Discount',
            'group_discount_combines' => false,
        ]));
        $combined = $this->makePackage($tour, array_merge($basePackage, [
            'name' => 'Combined Discount',
            'group_discount_combines' => true,
        ]));

        $service = app(TravelerPricingService::class);

        $withoutChildDiscount = $service->quote($adultOnly, 1000.00, 2, [5]);
        $this->assertSame(500.0, $withoutChildDiscount['child_subtotal']);
        $this->assertSame(140.0, $withoutChildDiscount['group_discount_amount']);
        $this->assertSame(2360.0, $withoutChildDiscount['traveler_total']);

        $withChildDiscount = $service->quote($combined, 1000.00, 2, [5]);
        $this->assertSame(500.0, $withChildDiscount['child_subtotal']);
        $this->assertSame(175.0, $withChildDiscount['group_discount_amount']);
        $this->assertSame(2325.0, $withChildDiscount['traveler_total']);
        $this->assertGreaterThanOrEqual(0, $withChildDiscount['traveler_total']);
    }

    public function test_package_rules_inherit_global_switches_and_child_brackets(): void
    {
        Setting::set('group_discount_enabled', '0');
        Setting::set('group_discount_combines_children', '0');
        Setting::set('child_pricing_enabled', '1');
        Setting::set('child_age_brackets', json_encode([
            ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
        ]));

        $tour = $this->makeTour();
        $package = $this->makePackage($tour);
        $service = app(TravelerPricingService::class);

        $withoutGroupDiscount = $service->quote($package, 1000.00, 2, [6]);

        $this->assertSame(500.0, $withoutGroupDiscount['child_subtotal']);
        $this->assertSame(3, $withoutGroupDiscount['paying_travelers']);
        $this->assertSame(0.0, $withoutGroupDiscount['group_discount_percentage']);
        $this->assertSame(0.0, $withoutGroupDiscount['group_discount_amount']);
        $this->assertSame(2500.0, $withoutGroupDiscount['traveler_total']);
        $this->assertSame([], $withoutGroupDiscount['errors']);

        Setting::set('group_discount_enabled', '1');
        Setting::set('group_discount_combines_children', '1');
        Setting::set('group_discount_tiers', '');

        $withGlobalRules = $service->quote($package, 1000.00, 2, [6]);

        // 3 paying travellers earn the default 7% tier; combining paid child
        // pricing applies it to $2,500, for a $175 discount.
        $this->assertSame(7.0, $withGlobalRules['group_discount_percentage']);
        $this->assertSame(175.0, $withGlobalRules['group_discount_amount']);
        $this->assertSame(2325.0, $withGlobalRules['traveler_total']);
    }

    public function test_confirmation_page_shows_child_ages_and_price_breakdown(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
            'group_discount_enabled' => true,
        ]);

        $response = $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [8],
            'tour_package_id' => $package->id,
        ]));

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('booking.confirmation', $booking->token));

        $html = $this->get(route('booking.confirmation', $booking->token))
            ->assertOk()
            ->assertSee('Adult subtotal')
            ->assertSee('Child subtotal')
            ->assertSee('Group discount')
            ->assertSee('age 8')
            ->assertDontSee('Supplier hotel cost')
            ->assertDontSee('Park fees')
            ->getContent();

        $this->assertStringContainsString(number_format((float) $booking->total_price, 2), $html);
    }

    public function test_customer_confirmation_email_shows_the_same_price_breakdown(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
            'group_discount_enabled' => true,
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [8],
            'tour_package_id' => $package->id,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $html = (new CustomerBookingConfirmation($booking))->render();

        $this->assertStringContainsString('Adult subtotal', $html);
        $this->assertStringContainsString('Child subtotal', $html);
        $this->assertStringContainsString('Group discount', $html);
        $this->assertStringContainsString(number_format((float) $booking->total_price, 2), $html);
        $this->assertStringNotContainsString('Supplier hotel cost', $html);
    }

    public function test_global_group_discount_tiers_are_editable_and_inherited(): void
    {
        Setting::set('group_discount_tiers', json_encode([
            ['min_travelers' => 1, 'max_travelers' => 1, 'discount_percent' => 0],
            ['min_travelers' => 2, 'max_travelers' => 10, 'discount_percent' => 9],
        ]));

        $tour = $this->makeTour();
        $inheritingPackage = $this->makePackage($tour);
        $service = app(TravelerPricingService::class);

        $inherited = $service->quote($inheritingPackage, 1000.00, 4, []);
        $this->assertSame(9.0, $inherited['group_discount_percentage']);
        $this->assertSame(360.0, $inherited['group_discount_amount']);
        $this->assertSame(3640.0, $inherited['traveler_total']);

        $overridingPackage = $this->makePackage($tour, [
            'group_discount_enabled' => true,
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 10, 'discount_percent' => 20],
            ],
        ]);
        $overridden = $service->quote($overridingPackage, 1000.00, 4, []);
        $this->assertSame(20.0, $overridden['group_discount_percentage']);
        $this->assertSame(800.0, $overridden['group_discount_amount']);
    }

    public function test_backend_uses_the_selected_package_rules_for_multiple_packages(): void
    {
        $tour = $this->makeTour();
        $first = $this->makePackage($tour, [
            'name' => 'First Package',
            'group_discount_enabled' => true,
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 10, 'discount_percent' => 5],
            ],
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
        ]);
        $second = $this->makePackage($tour, [
            'name' => 'Second Package',
            'group_discount_enabled' => true,
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 10, 'discount_percent' => 15],
            ],
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 25],
            ],
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [8],
            'tour_package_id' => $second->id,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame($second->id, $booking->tour_package_id);
        $this->assertSame(15.0, (float) $booking->group_discount_percentage);
        $this->assertSame(250.0, (float) $booking->child_subtotal);
    }

    public function test_group_discount_does_not_apply_to_room_supplements_or_extras(): void
    {
        $tour = $this->makeTour(['extras' => [
            ['name' => 'Balloon Safari', 'price' => 100.00, 'price_type' => 'per_person'],
        ]]);
        $package = $this->makePackage($tour, [
            'group_discount_enabled' => true,
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 10, 'discount_percent' => 50],
            ],
            'child_pricing_enabled' => false,
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'tour_package_id' => $package->id,
            'room_type_id' => null,
            'selected_extras_qty' => ['ext_0' => 2],
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(1000.0, (float) $booking->group_discount_amount);
        $this->assertSame(200.0, (float) $booking->extras_total);
        $this->assertSame(1200.0, (float) $booking->total_price);
    }

    public function test_missing_child_configuration_returns_an_error_instead_of_a_guessed_price(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour);

        $service = app(TravelerPricingService::class);
        $quote = $service->quote($package, 1000.00, 2, [6]);

        $this->assertArrayHasKey('child_pricing', $quote['errors']);
        $this->assertSame(0.0, $quote['child_subtotal']);
        $this->assertSame(2000.0, $quote['adult_subtotal']);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [6],
            'tour_package_id' => $package->id,
        ]))->assertSessionHasErrors('child_pricing');

        $this->assertSame(0, Booking::count());
    }

    public function test_child_age_must_be_supplied_for_every_child_and_must_be_a_child_age(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 2,
            'children_ages' => [6],
            'tour_package_id' => $package->id,
        ]))->assertSessionHasErrors('children_ages');

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'email' => 'too-old@example.com',
            'number_of_children' => 1,
            'children_ages' => [18],
            'tour_package_id' => $package->id,
        ]))->assertSessionHasErrors('children_ages.0');

        $this->assertSame(0, Booking::count());
    }

    public function test_backend_recalculates_prices_and_ignores_client_supplied_totals(): void
    {
        $tour = $this->makeTour();
        $package = $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
            'group_discount_enabled' => true,
            'group_discount_combines' => false,
        ]);

        $this->post(route('booking.store', $tour->slug), $this->bookingData([
            'number_of_children' => 1,
            'children_ages' => [5],
            'tour_package_id' => $package->id,
            'total_price' => 1,
            'adult_subtotal' => 1,
            'child_subtotal' => 1,
            'group_discount_amount' => 999,
            'group_discount_percentage' => 99,
        ]))->assertRedirect();

        $booking = Booking::firstOrFail();

        // 2 × $1,000 adults + $500 child; 3 paying travellers earn 7%
        // off the adult subtotal only, for a server total of $2,360.
        $this->assertSame(2360.0, (float) $booking->total_price);
        $this->assertSame(2000.0, (float) $booking->adult_subtotal);
        $this->assertSame(500.0, (float) $booking->child_subtotal);
        $this->assertSame(7.0, (float) $booking->group_discount_percentage);
        $this->assertSame(140.0, (float) $booking->group_discount_amount);
        $this->assertSame([5], $booking->children_ages);
        $this->assertSame(3, $booking->pricing_breakdown['paying_travelers']);
        $this->assertSame(2360.0, (float) $booking->pricing_breakdown['total']);
    }

    public function test_public_tour_page_shows_the_compact_group_discount_table(): void
    {
        Setting::set('group_discount_enabled', '1');
        Setting::set('group_discount_tiers', '');

        $tour = $this->makeTour();
        $this->makePackage($tour, ['group_discount_enabled' => true]);

        $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]))
            ->assertOk()
            ->assertSee('Group size')
            ->assertSee('Discount')
            ->assertSee('5%');
    }

    public function test_booking_page_renders_child_age_selectors_and_breakdown_labels(): void
    {
        $tour = $this->makeTour();
        $this->makePackage($tour, [
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 50],
            ],
        ]);

        $this->get(route('booking.create', $tour->slug))
            ->assertOk()
            ->assertSee('Child ages')
            ->assertSee('Adult subtotal')
            ->assertSee('Child subtotal')
            ->assertSee('Group discount');
    }
}
