<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\TarangireManyaraNgorongoroMateruniTourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarangireMateruniTourTest extends TestCase
{
    use RefreshDatabase;

    public function test_tarangire_materuni_tour_seeder_creates_published_tour_and_packages(): void
    {
        $this->seed(TarangireManyaraNgorongoroMateruniTourSeeder::class);

        $tour = Tour::where('slug', 'tarangire-manyara-ngorongoro-materuni-4-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(1530.0, (float) $tour->price);
        $this->assertSame(4, (int) $tour->duration_days);
        $this->assertSame(3, (int) $tour->duration_nights);
        $this->assertCount(4, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertSame(5, $tour->packages()->count());
        $this->assertSame(7, $tour->routeStops()->count());

        // Test public webpage rendering
        $response = $this->get('/tours/tour/tarangire-manyara-ngorongoro-materuni-4-days.html');
        $response->assertOk();
        $response->assertSee('4 Days Tarangire, Manyara, Ngorongoro &amp; Materuni Waterfalls', false);
        $response->assertSee('1,530');
        $response->assertSee('Tarangire National Park');
        $response->assertSee('Materuni Waterfalls');
        $response->assertSee('Ngorongoro Crater');
    }
}
