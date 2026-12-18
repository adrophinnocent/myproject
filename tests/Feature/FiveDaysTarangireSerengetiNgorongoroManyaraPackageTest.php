<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FiveDaysTarangireSerengetiNgorongoroManyaraSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiveDaysTarangireSerengetiNgorongoroManyaraPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_5_days_tarangire_serengeti_ngorongoro_manyara_package_seeds_and_is_published(): void
    {
        $this->seed(FiveDaysTarangireSerengetiNgorongoroManyaraSeeder::class);

        $tour = Tour::where('slug', FiveDaysTarangireSerengetiNgorongoroManyaraSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('5 Days Tarangire, Serengeti, Ngorongoro Crater & Manyara Safari', $tour->title);
        $this->assertEquals(5, $tour->duration_days);
        $this->assertEquals(4, $tour->duration_nights);

        // Check 5 Itinerary days
        $this->assertCount(5, $tour->itinerary);
        $this->assertEquals('Arusha to Tarangire National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Karatu to Lake Manyara National Park to Arusha', $tour->itinerary[4]['title']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(5, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('5 Days Tarangire, Serengeti, Ngorongoro Crater &amp; Manyara Safari', false);
    }
}
