<?php

namespace Tests\Feature;

use App\Console\Commands\MigrateLegacyChildPricing;
use App\Models\Booking;
use App\Models\Safari;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\User;
use App\Services\PricingEngine;
use App\Services\TravelerPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessDecisionsValidationTest extends TestCase
{
    use RefreshDatabase;

    protected TravelerPricingService $pricingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pricingService = app(TravelerPricingService::class);
    }

    /** Decision 1: Global child age brackets, package inheritance and package overrides */
    public function test_global_child_age_brackets_editing_inheritance_and_package_overrides()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // 1. Edit Global Child Age Brackets in Admin Settings
        $globalBrackets = [
            ['min_age' => 0, 'max_age' => 2, 'pricing_type' => 'percentage', 'value' => 0], // Free infant
            ['min_age' => 3, 'max_age' => 11, 'pricing_type' => 'percentage', 'value' => 50], // 50% child
        ];

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'Twina Safaris',
            'site_email' => 'info@twinasafaris.com',
            'site_phone' => '+255795482197',
            'current_season' => 'peak',
            'child_pricing_enabled' => 1,
            'child_age_brackets' => $globalBrackets,
        ]);

        $response->assertRedirect();
        $this->assertNotNull(Setting::get('child_age_brackets'));

        // 2. Package inheriting Global Child Brackets
        $inheritingPackage = TourPackage::create([
            'name' => 'Inheriting Package',
            'slug' => 'inheriting-package',
            'selling_price' => 1000.00,
            'child_pricing_enabled' => true,
        ]);

        $quote1 = $this->pricingService->quote($inheritingPackage, 1000.00, 2, [1, 6]); // 1 infant (age 1), 1 child (age 6)
        $this->assertEquals(0.00, $quote1['children'][0]['price']); // Age 1: Free (0%)
        $this->assertEquals(500.00, $quote1['children'][1]['price']); // Age 6: $500 (50% of $1000)

        // 3. Package overriding Global Child Brackets with Package-Specific Brackets
        $overridingPackage = TourPackage::create([
            'name' => 'Overriding Package',
            'slug' => 'overriding-package',
            'selling_price' => 1000.00,
            'child_pricing_enabled' => true,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 5, 'pricing_type' => 'fixed', 'value' => 100.00],
                ['min_age' => 6, 'max_age' => 12, 'pricing_type' => 'fixed', 'value' => 300.00],
            ],
        ]);

        $quote2 = $this->pricingService->quote($overridingPackage, 1000.00, 2, [1, 6]);
        $this->assertEquals(100.00, $quote2['children'][0]['price']); // Package override: $100 fixed
        $this->assertEquals(300.00, $quote2['children'][1]['price']); // Package override: $300 fixed
    }

    /** Decision 2: Legacy child_price migration, backward compatibility and historical booking snapshot protection */
    public function test_legacy_child_price_migration_preserves_compatibility_and_never_alters_historical_bookings()
    {
        // 1. Create legacy tour with child_price
        $legacyTour = Tour::create([
            'title' => 'Legacy Child Price Tour',
            'slug' => 'legacy-child-price-tour',
            'duration_days' => 3,
            'price' => 400.00,
            'child_price' => 250.00,
            'is_published' => true,
        ]);

        // 2. Create historical booking snapshot BEFORE migration
        $historicalBooking = Booking::create([
            'booking_reference' => 'TS-HIST-999',
            'token' => 'historical-token-999',
            'email' => 'historical@example.com',
            'first_name' => 'Historical',
            'last_name' => 'Customer',
            'phone' => '+255795482197',
            'tour_id' => $legacyTour->id,
            'total_price' => 1050.00,
            'deposit_required' => 315.00,
            'balance_amount' => 735.00,
            'adult_subtotal' => 800.00,
            'child_subtotal' => 250.00,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        // 3. Test backward compatibility BEFORE command: child_price is treated as 0-12 bracket
        $bracketsBefore = $this->pricingService->childAgeBrackets($legacyTour);
        $this->assertCount(1, $bracketsBefore);
        $this->assertEquals(0, $bracketsBefore[0]['min_age']);
        $this->assertEquals(12, $bracketsBefore[0]['max_age']);
        $this->assertEquals(250.00, $bracketsBefore[0]['value']);

        // 4. Run migration command twina:migrate-legacy-child-pricing
        $this->artisan('twina:migrate-legacy-child-pricing')
            ->expectsOutput('Starting legacy child_price migration...')
            ->assertExitCode(0);

        $legacyTour->refresh();
        $this->assertNotNull($legacyTour->child_age_brackets);
        $this->assertEquals(250.00, $legacyTour->child_price); // Legacy column preserved!

        // 5. Verify historical booking snapshot remains 100% UNCHANGED
        $historicalBooking->refresh();
        $this->assertEquals(1050.00, (float) $historicalBooking->total_price);
        $this->assertEquals(315.00, (float) $historicalBooking->deposit_required);
        $this->assertEquals(735.00, (float) $historicalBooking->balance_amount);
        $this->assertEquals(800.00, (float) $historicalBooking->adult_subtotal);
        $this->assertEquals(250.00, (float) $historicalBooking->child_subtotal);

        // 6. Test idempotent re-run without duplicating brackets
        $this->artisan('twina:migrate-legacy-child-pricing')->assertExitCode(0);
        $legacyTour->refresh();
        $this->assertCount(1, $legacyTour->child_age_brackets);
    }

    /** Decision 3: Line-by-line deposit breakdown and public privacy protection */
    public function test_line_by_line_deposit_breakdown_and_margin_privacy_protection()
    {
        $tour = Tour::create([
            'title' => 'Tarangire Safari Excursion',
            'slug' => 'tarangire-safari-excursion',
            'tour_type_enum' => 'day_trip',
            'duration_days' => 1,
            'price' => 200.00,
            'child_price' => 120.00,
            'net_cost' => 130.00, // Secret admin net cost!
            'deposit_percent' => 30,
            'is_published' => true,
        ]);

        $pricingEngine = app(PricingEngine::class);

        // Public Quote calculation
        $publicQuote = $pricingEngine->calculate($tour, 2, 1, 0, [], false);

        $this->assertEquals(520.00, $publicQuote['subtotal']); // Adults: 2 x $200 + Child: $120 = $520
        $this->assertEquals(520.00, $publicQuote['total']); // Total = $520
        $this->assertEquals(156.00, $publicQuote['deposit_due']); // 30% of $520 = $156
        $this->assertEquals(364.00, $publicQuote['balance']); // Balance = $364
        $this->assertArrayNotHasKey('admin_margin', $publicQuote);

        // Public API endpoint test: ensure net_cost & admin_margin are NEVER exposed!
        $response = $this->postJson(route('day-trips.quote', 'tarangire-safari-excursion'), [
            'adults' => 2,
            'children' => 1,
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertArrayNotHasKey('admin_margin', $json['quote']);
        $this->assertArrayNotHasKey('net_cost', $json['quote']);

        // Admin Quote calculation: includes complete customer breakdown + admin margin
        $adminQuote = $pricingEngine->calculate($tour, 2, 1, 0, [], true);
        $this->assertArrayHasKey('admin_margin', $adminQuote);
        $this->assertEquals(70.00, $adminQuote['admin_margin']['margin_amount']); // $200 - $130 = $70
        $this->assertEquals(35.0, $adminQuote['admin_margin']['margin_percent']);
    }
}
