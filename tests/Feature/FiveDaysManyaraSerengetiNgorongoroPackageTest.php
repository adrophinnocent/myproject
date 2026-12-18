<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FiveDaysManyaraSerengetiNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiveDaysManyaraSerengetiNgorongoroPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_5_days_manyara_serengeti_ngorongoro_package_seeds_and_is_published(): void
    {
        $this->seed(FiveDaysManyaraSerengetiNgorongoroSeeder::class);

        $tour = Tour::where('slug', FiveDaysManyaraSerengetiNgorongoroSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('5 Days Tour to Manyara, Serengeti & Ngorongoro', $tour->title);
        $this->assertEquals(5, $tour->duration_days);
        $this->assertEquals(4, $tour->duration_nights);

        // Check 5 Itinerary days
        $this->assertCount(5, $tour->itinerary);
        $this->assertEquals('Arusha to Lake Manyara National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Serengeti to Ngorongoro Crater to Arusha', $tour->itinerary[4]['title']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(5, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('5 Days Tour to Manyara, Serengeti &amp; Ngorongoro', false);
    }
}
