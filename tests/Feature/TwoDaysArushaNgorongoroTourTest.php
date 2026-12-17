<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\TwoDaysArushaNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoDaysArushaNgorongoroTourTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_days_arusha_ngorongoro_tour_seeder_creates_published_tour_and_packages(): void
    {
        $this->seed(TwoDaysArushaNgorongoroSeeder::class);

        $tour = Tour::where('slug', 'arusha-ngorongoro-2-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(908.0, (float) $tour->price);
        $this->assertSame(2, (int) $tour->duration_days);
        $this->assertSame(1, (int) $tour->duration_nights);
        $this->assertCount(2, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertSame(5, $tour->packages()->count());
        $this->assertSame(4, $tour->routeStops()->count());

        // Test public webpage rendering
        $response = $this->get('/tours/tour/arusha-ngorongoro-2-days.html');
        $response->assertOk();
        $response->assertSee('2 Days Arusha &amp; Ngorongoro Crater Safari', false);
        $response->assertSee('908');
        $response->assertSee('Arusha National Park');
        $response->assertSee('Ngorongoro Crater');
    }
}
