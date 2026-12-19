<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\SevenDaysKilimanjaroMachameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KilimanjaroMachame7DaysAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_7_day_machame_route_tour_page_passes_all_audit_requirements(): void
    {
        $this->seed(SevenDaysKilimanjaroMachameSeeder::class);

        $tour = Tour::where('slug', '7-days-kilimanjaro-machame-route')->firstOrFail();

        // 1. Content Consistency & Accuracy
        $this->assertEquals('7 Days Mount Kilimanjaro Climbing — Machame Route', $tour->title);
        $this->assertEquals('kilimanjaro', $tour->tour_type_enum);
        $this->assertEquals('Kilimanjaro Trekking', $tour->tour_type);
        $this->assertEquals('Challenging', $tour->difficulty_level);
        $this->assertEquals(2150.00, (float) $tour->price);
        $this->assertEquals(7, $tour->duration_days);
        $this->assertEquals(6, $tour->duration_nights);
        $this->assertCount(7, $tour->itinerary);
        $this->assertCount(10, $tour->faqs);

        // Verify NO safari vehicle or wildlife safari language in tour data
        $this->assertStringNotContainsString('4x4', json_encode($tour->highlights));
        $this->assertStringNotContainsString('game drive', strtolower($tour->description));

        // 2. Itinerary and Route Map (All 7 Days Present)
        $routeStops = $tour->routeStops()->orderBy('day_number')->get();
        $daysInStops = $routeStops->pluck('day_number')->unique()->sort()->values()->toArray();
        $this->assertEquals([1, 2, 3, 4, 5, 6, 7], $daysInStops, 'All 7 days (including Day 4 Karanga Camp) must be present in routeStops');

        // 3. HTTP 200 & Public URL
        $response = $this->get('/tours/tour/7-days-kilimanjaro-machame-route.html');
        $response->assertOk();

        // 4. On-Page SEO
        $response->assertSee('7-Day Machame Route Kilimanjaro Trek | Twina Safaris', false);
        $response->assertSee('https://twinasafaris.com/tours/tour/7-days-kilimanjaro-machame-route.html', false);

        // 5. Structured Data JSON-LD
        $response->assertSee('TouristTrip', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertDontSee('aggregateRating', false); // No fake ratings since number_of_reviews is 0
    }
}
