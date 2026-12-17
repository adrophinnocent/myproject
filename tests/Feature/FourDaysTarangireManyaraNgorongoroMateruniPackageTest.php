<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FourDaysTarangireManyaraNgorongoroMateruniSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysTarangireManyaraNgorongoroMateruniPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_4_days_tarangire_manyara_ngorongoro_materuni_package_seeds_and_is_published(): void
    {
        $this->seed(FourDaysTarangireManyaraNgorongoroMateruniSeeder::class);

        $tour = Tour::where('slug', FourDaysTarangireManyaraNgorongoroMateruniSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('4 Days Tarangire, Manyara, Ngorongoro & Materuni Waterfalls', $tour->title);
        $this->assertEquals(1530.00, (float) $tour->price);
        $this->assertEquals(4, $tour->duration_days);
        $this->assertEquals(3, $tour->duration_nights);

        // Check 4 Itinerary days
        $this->assertCount(4, $tour->itinerary);
        $this->assertEquals('Arusha to Tarangire National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Moshi to Materuni Waterfalls to Arusha', $tour->itinerary[3]['title']);

        // Check 5 Accommodation tiers (E1 to E5)
        $this->assertCount(5, $tour->accommodation_options);
        $this->assertEquals('E1', $tour->accommodation_options[0]['tier']);
        $this->assertEquals(1530, $tour->accommodation_options[0]['price']);
        $this->assertEquals('E5', $tour->accommodation_options[4]['tier']);
        $this->assertEquals(2273, $tour->accommodation_options[4]['price']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(5, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('4 Days Tarangire, Manyara, Ngorongoro &amp; Materuni Waterfalls', false);
    }
}
