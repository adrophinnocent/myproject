<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FiveDaysNyerereMikumiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiveDaysNyerereMikumiPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_5_days_nyerere_mikumi_package_seeds_and_is_published(): void
    {
        $this->seed(FiveDaysNyerereMikumiSeeder::class);

        $tour = Tour::where('slug', FiveDaysNyerereMikumiSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('5 Days Nyerere & Mikumi National Park Safari', $tour->title);
        $this->assertEquals(5, $tour->duration_days);
        $this->assertEquals(4, $tour->duration_nights);

        // Check 5 Itinerary days
        $this->assertCount(5, $tour->itinerary);
        $this->assertEquals('Dar es Salaam to Nyerere National Park', $tour->itinerary[0]['title']);
        $this->assertEquals('Mikumi to Dar es Salaam', $tour->itinerary[4]['title']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(3, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('5 Days Nyerere &amp; Mikumi National Park Safari', false);
    }
}
