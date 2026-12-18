<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\TwoDaysManyaraNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoDaysManyaraNgorongoroPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_2_days_manyara_ngorongoro_package_seeds_and_is_published(): void
    {
        $this->seed(TwoDaysManyaraNgorongoroSeeder::class);

        $tour = Tour::where('slug', TwoDaysManyaraNgorongoroSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('2 Days Lake Manyara & Ngorongoro Crater Safari', $tour->title);
        $this->assertEquals(860.00, (float) $tour->price);
        $this->assertEquals(2, $tour->duration_days);
        $this->assertEquals(1, $tour->duration_nights);

        // Check 2 Itinerary days
        $this->assertCount(2, $tour->itinerary);
        $this->assertEquals('Arusha to Lake Manyara National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Karatu to Ngorongoro Crater to Arusha', $tour->itinerary[1]['title']);

        // Check 5 Accommodation tiers (E1 to E5)
        $this->assertCount(5, $tour->accommodation_options);
        $this->assertEquals('E1', $tour->accommodation_options[0]['tier']);
        $this->assertEquals(860, $tour->accommodation_options[0]['price']);
        $this->assertEquals('E5', $tour->accommodation_options[4]['tier']);
        $this->assertEquals(1330, $tour->accommodation_options[4]['price']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(4, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('2 Days Lake Manyara &amp; Ngorongoro Crater Safari', false);
    }
}
