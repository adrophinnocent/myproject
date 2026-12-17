<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FourDaysSerengetiNgorongoroTourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysSerengetiNgorongoroTourTest extends TestCase
{
    use RefreshDatabase;

    public function test_four_days_serengeti_ngorongoro_tour_seeder_creates_published_tour_and_packages(): void
    {
        $this->seed(FourDaysSerengetiNgorongoroTourSeeder::class);

        $tour = Tour::where('slug', 'serengeti-ngorongoro-4-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertTrue((bool) $tour->is_featured);
        $this->assertTrue((bool) $tour->is_bestseller);
        $this->assertSame(2066.0, (float) $tour->price);
        $this->assertSame(4, (int) $tour->duration_days);
        $this->assertSame(3, (int) $tour->duration_nights);
        $this->assertCount(4, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertSame(5, $tour->packages()->count());
        $this->assertSame(5, $tour->routeStops()->count());

        // Test public webpage rendering
        $response = $this->get('/tours/tour/serengeti-ngorongoro-4-days.html');
        $response->assertOk();
        $response->assertSee('4 Days Tanzania Safari — Serengeti &amp; Ngorongoro Crater', false);
        $response->assertSee('2,066');
        $response->assertSee('Serengeti National Park');
        $response->assertSee('Ngorongoro Crater');
    }
}
