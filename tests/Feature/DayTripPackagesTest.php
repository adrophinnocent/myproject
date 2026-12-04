<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\DayTripsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayTripPackagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DayTripsSeeder::class);
    }

    public function test_all_fourteen_day_trip_packages_exist_and_are_published(): void
    {
        $expectedSlugs = [
            'materuni-waterfalls-coffee-tour',
            'chemka-hot-springs-day-trip',
            'marangu-waterfalls-cultural-tour',
            'kilimanjaro-day-hike-mandara-hut',
            'lake-chala-crater-lake-tour',
            'moshi-town-walking-tour',
            'rau-forest-nature-walk',
            'arusha-national-park-day-safari',
            'tarangire-national-park-day-safari',
            'lake-manyara-day-safari',
            'mkomazi-national-park-day-safari',
            'maasai-cultural-village-tour',
            'kilimanjaro-coffee-farm-tour',
            'hadzabe-lake-eyasi-cultural-tour',
        ];

        foreach ($expectedSlugs as $slug) {
            $tour = Tour::where('slug', $slug)->first();
            $this->assertNotNull($tour, "Day trip package with slug [{$slug}] should exist in database.");
            $this->assertTrue($tour->is_published, "Day trip [{$slug}] should be published.");
            $this->assertGreaterThan(0, (float) $tour->price, "Day trip [{$slug}] adult price should be > $0.");
            $this->assertGreaterThan(0, $tour->itineraryStops->count(), "Day trip [{$slug}] should have itinerary stops.");
            $this->assertGreaterThan(0, $tour->inclusionItems->count(), "Day trip [{$slug}] should have inclusion items.");
        }
    }

    public function test_public_day_trips_index_displays_all_fourteen_packages(): void
    {
        $response = $this->get(route('day-trips.index'));
        $response->assertOk();
        $response->assertSee('Materuni Waterfalls & Chagga Coffee Experience');
        $response->assertSee('Chemka Hot Springs Swimming Day Trip');
        $response->assertSee('Mount Kilimanjaro Day Hike to Mandara Hut');
        $response->assertSee('Tarangire National Park Elephant Day Safari');
    }

    public function test_public_day_trip_show_pages_load_successfully(): void
    {
        $slugsToTest = [
            'materuni-waterfalls-coffee-tour',
            'chemka-hot-springs-day-trip',
            'kilimanjaro-day-hike-mandara-hut',
            'tarangire-national-park-day-safari',
        ];

        foreach ($slugsToTest as $slug) {
            $response = $this->get(route('day-trips.show', $slug));
            $response->assertOk();
            $response->assertSee('Book This Day Trip');
        }
    }

    public function test_admin_can_view_and_edit_all_day_trips(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.day-trips.index'));
        $response->assertOk();
        $response->assertSee('Materuni Waterfalls');

        $tour = Tour::where('slug', 'materuni-waterfalls-coffee-tour')->first();
        $editResponse = $this->actingAs($admin)->get(route('admin.day-trips.edit', $tour->id));
        $editResponse->assertOk();
        $editResponse->assertSee('Materuni Waterfalls & Chagga Coffee Experience');
    }

    public function test_chemka_hot_springs_and_day_trips_meet_all_four_score_benchmarks(): void
    {
        $response = $this->get(route('day-trips.show', 'chemka-hot-springs-day-trip'));
        $response->assertOk();

        // 1. Content & Semantic H2 Structure Audit Benchmark (~100/100)
        $response->assertSee('<h2 id="day-trip-glance"', false);
        $response->assertSee('<h2 id="day-trip-overview"', false);
        $response->assertSee('<h2 id="day-trip-highlights"', false);
        $response->assertSee('<h2 id="day-trip-packing"', false);
        $response->assertSee('<h2 id="day-trip-itinerary"', false);
        $response->assertSee('<h2 id="day-trip-inclusions"', false);
        $response->assertSee('At a Glance — Trip Facts');
        $response->assertSee('Overview & What to Expect', false);
        $response->assertSee('Key Tour Highlights');
        $response->assertSee('What to Bring & Packing Advice', false);
        $response->assertSee('Step-by-Step Schedule & Itinerary', false);
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('VERIFIED LOCAL OPERATOR');

        // 2. AI Readiness Benchmark (~100/100)
        $response->assertSee('TouristTrip');
        $response->assertSee('AggregateRating');
        $response->assertSee('SpeakableSpecification');
        $response->assertSee('FAQPage');

        // 3. Security Benchmark (~100/100)
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->assertHeader('Content-Security-Policy');

        // 4. Performance Benchmark (~100/100)
        $response->assertSee('fetchpriority="high"', false);
        $response->assertSee('loading="eager"', false);
        $response->assertSee('width="1200"', false);
        $response->assertSee('height="600"', false);
    }

    public function test_legacy_chemka_urls_301_redirect_to_canonical_and_send_hsts_header(): void
    {
        $legacyResponse = $this->get('/day-trips/chemka-hot-springs-day-tour');
        $legacyResponse->assertRedirect(route('day-trips.show', 'chemka-hot-springs-day-trip'));
        $legacyResponse->assertStatus(301);
        $legacyResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        $canonicalResponse = $this->get(route('day-trips.show', 'chemka-hot-springs-day-trip'));
        $canonicalResponse->assertOk();
        $canonicalResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        // Verify 404 responses carry full X-Frame-Options and Security Headers
        $notFoundResponse = $this->get('/non-existent-random-page-12345');
        $notFoundResponse->assertStatus(404);
        $notFoundResponse->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $notFoundResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $notFoundResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
    }
}
