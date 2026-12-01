<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use App\Services\PricingEngine;
use Database\Seeders\DayTripsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayTripManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DayTripsSeeder::class);
    }

    public function test_six_starting_day_trips_are_seeded()
    {
        $this->assertEquals(6, Tour::dayTrips()->count());

        $materuni = Tour::where('slug', 'materuni-waterfalls-coffee-tour')->first();
        $this->assertNotNull($materuni);
        $this->assertEquals(65.00, (float) $materuni->price);
        $this->assertEquals(38.00, (float) $materuni->net_cost);
        $this->assertEquals(4, $materuni->priceTiers->count());
        $this->assertEquals(5, $materuni->itineraryStops->count());
    }

    public function test_pricing_engine_calculates_group_tier_discounts_correctly()
    {
        $materuni = Tour::where('slug', 'materuni-waterfalls-coffee-tour')->first();
        $engine = new PricingEngine;

        // 1 adult -> 0% discount ($65.00)
        $quote1 = $engine->calculate($materuni, 1, 0, 0, []);
        $this->assertEquals(0, $quote1['discount_percent']);
        $this->assertEquals(65.00, $quote1['total']);

        // 2 adults -> Tier 2-3 people gives 5% discount ($61.75 per adult)
        $quote2 = $engine->calculate($materuni, 2, 0, 0, []);
        $this->assertEquals(5.00, $quote2['discount_percent']);
        $this->assertEquals(61.75, $quote2['discounted_adult_price']);
        $this->assertEquals(123.50, $quote2['total']);

        // 4 adults -> Tier 4-6 people gives 10% discount ($58.50 per adult)
        $quote4 = $engine->calculate($materuni, 4, 0, 0, []);
        $this->assertEquals(10.00, $quote4['discount_percent']);
        $this->assertEquals(58.50, $quote4['discounted_adult_price']);
        $this->assertEquals(234.00, $quote4['total']);

        // 8 adults -> Tier 7-12 people gives 15% discount ($55.25 per adult)
        $quote8 = $engine->calculate($materuni, 8, 0, 0, []);
        $this->assertEquals(15.00, $quote8['discount_percent']);
        $this->assertEquals(55.25, $quote8['discounted_adult_price']);
        $this->assertEquals(442.00, $quote8['total']);
    }

    public function test_admin_margin_calculation_is_accurate()
    {
        $materuni = Tour::where('slug', 'materuni-waterfalls-coffee-tour')->first();
        $engine = new PricingEngine;

        // Adult = $65, Net = $38 -> Margin = $27 (41.5%)
        $quote = $engine->calculate($materuni, 1, 0, 0, [], true);

        $this->assertArrayHasKey('admin_margin', $quote);
        $this->assertEquals(27.00, $quote['admin_margin']['margin_amount']);
        $this->assertEquals(41.5, $quote['admin_margin']['margin_percent']);
        $this->assertFalse($quote['admin_margin']['is_warning']);
    }

    public function test_public_quote_api_does_not_expose_admin_net_cost_or_margin()
    {
        $response = $this->postJson(route('day-trips.quote', 'materuni-waterfalls-coffee-tour'), [
            'adults' => 2,
            'children' => 1,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $json = $response->json();

        $this->assertArrayNotHasKey('admin_margin', $json['quote']);
        $this->assertArrayNotHasKey('net_cost', $json['quote']);
    }

    public function test_publish_validation_enforces_six_readiness_rules()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $draft = Tour::create([
            'title' => 'Incomplete Day Trip',
            'slug' => 'incomplete-day-trip',
            'tour_type_enum' => 'day_trip',
            'duration_days' => 1,
            'price' => 0, // Violates adult price > 0
            'is_published' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.day-trips.publish', $draft));

        $response->assertRedirect();
        $this->assertDatabaseHas('tours', [
            'id' => $draft->id,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_duplicate_day_trip()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $materuni = Tour::where('slug', 'materuni-waterfalls-coffee-tour')->first();

        $response = $this->actingAs($admin)->post(route('admin.day-trips.duplicate', $materuni));

        $response->assertRedirect();
        $this->assertDatabaseHas('tours', [
            'title' => 'Materuni Waterfalls & Coffee Tour (Copy)',
            'is_published' => false,
        ]);
    }
}
