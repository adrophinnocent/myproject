<?php

namespace Tests\Feature;

use App\Models\PackageItineraryDay;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacyPackageMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dry_run_reports_changes_without_writing_any_rows(): void
    {
        $tour = $this->createLegacyTour();

        $this->artisan('packages:migrate-legacy', ['--dry-run' => true])
            ->assertExitCode(0);

        $this->assertDatabaseCount('tour_packages', 0);
        $this->assertDatabaseCount('package_itinerary_days', 0);
        $this->assertNotNull($tour->fresh()->accommodation_options);
    }

    public function test_command_migrates_legacy_tiers_as_drafts_and_is_idempotent(): void
    {
        $tour = $this->createLegacyTour();

        $this->artisan('packages:migrate-legacy')
            ->assertExitCode(0);

        $this->assertDatabaseCount('tour_packages', 2);

        $budget = TourPackage::where('legacy_tier_id', 'acc_budget')->firstOrFail();
        $standard = TourPackage::where('legacy_tier_id', 'acc_standard')->firstOrFail();

        $this->assertFalse($budget->is_published);
        $this->assertFalse($budget->is_active);
        $this->assertTrue($budget->migrated_from_legacy);
        $this->assertSame('tours.accommodation_options', $budget->legacy_source);
        $this->assertSame(1672.0, (float) $budget->selling_price);
        $this->assertSame('USD', $budget->currency);
        $this->assertSame('Budget', $budget->name);
        $this->assertSame('budget', $budget->comfort_level);
        $this->assertSame('Standard', $standard->name);
        $this->assertSame('standard', $standard->comfort_level);
        $this->assertSame(4, PackageItineraryDay::where('tour_package_id', $budget->id)->count());

        $this->assertDatabaseHas('tour_package_translations', [
            'tour_package_id' => $standard->id,
            'locale' => 'sw',
            'name' => 'Cha kati',
        ]);

        $this->assertDatabaseHas('package_itinerary_days', [
            'tour_package_id' => $budget->id,
            'day_number' => 1,
            'accommodation_notes' => 'Serengeti Queens, Central',
            'is_overnight' => true,
        ]);

        $this->assertDatabaseHas('package_itinerary_days', [
            'tour_package_id' => $budget->id,
            'day_number' => 3,
            'accommodation_notes' => 'Departure',
            'is_overnight' => false,
        ]);

        // The legacy JSON must remain available as a fallback.
        $this->assertNotNull($tour->fresh()->accommodation_options);

        // A second run must not duplicate packages or day rows.
        $this->artisan('packages:migrate-legacy')
            ->assertExitCode(0);

        $this->assertDatabaseCount('tour_packages', 2);
        $this->assertDatabaseCount('package_itinerary_days', 8);
    }

    private function createLegacyTour(): Tour
    {
        return Tour::create([
            'title' => 'Legacy Serengeti Safari',
            'slug' => 'legacy-serengeti-safari',
            'price' => 2000,
            'currency' => 'USD',
            'duration_days' => 4,
            'deposit_percent' => 25,
            'itinerary' => [
                ['title' => 'Arrival', 'description' => 'Arrive in Arusha'],
                ['title' => 'Serengeti', 'description' => 'Full day game drive'],
                ['title' => 'Ngorongoro', 'description' => 'Crater tour'],
                ['title' => 'Departure', 'description' => 'Transfer to the airport'],
            ],
            'accommodation_options' => [
                [
                    'id' => 'acc_budget',
                    'name' => 'Budget',
                    'price' => 1672,
                    'hotels' => [
                        'day_0' => 'Gateway Hotel, Arusha',
                        'day_1' => 'Serengeti Queens, Central',
                        'day_2' => 'Omega View Lodge',
                        'day_3' => 'Departure',
                    ],
                    'is_active' => true,
                    'is_default' => false,
                ],
                [
                    'id' => 'acc_standard',
                    'name' => 'Cha kati',
                    'price' => 1743,
                    'hotels' => [
                        'day_0' => 'Summit Lodge, Arusha',
                        'day_1' => 'Tanzania Bush Camp, Central',
                        'day_2' => 'Olea Farm Lodge',
                        'day_3' => 'Departure',
                    ],
                    'is_active' => true,
                    'is_default' => true,
                ],
            ],
        ]);
    }
}
