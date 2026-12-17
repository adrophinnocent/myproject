<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FourDaysTarangireSerengetiNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysTarangireSerengetiNgorongoroPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_4_days_tarangire_serengeti_ngorongoro_package_seeds_and_is_published(): void
    {
        $this->seed(FourDaysTarangireSerengetiNgorongoroSeeder::class);

        $tour = Tour::where('slug', FourDaysTarangireSerengetiNgorongoroSeeder::SLUG)->first();

        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertEquals('4 Days Tarangire, Serengeti & Ngorongoro Crater Safari', $tour->title);
        $this->assertEquals(4, $tour->duration_days);
        $this->assertEquals(3, $tour->duration_nights);
        $this->assertEquals('Contact us for a quote', $tour->price_note);

        // Check 4 Itinerary days
        $this->assertCount(4, $tour->itinerary);
        $this->assertEquals('Arusha to Tarangire National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Serengeti to Ngorongoro Crater to Arusha', $tour->itinerary[3]['title']);

        // Check Route stops
        $this->assertGreaterThanOrEqual(4, $tour->routeStops->count());

        // Check public accessibility
        $response = $this->get('/tours/safari/' . $tour->slug . '.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();
        $response->assertSee('4 Days Tarangire, Serengeti &amp; Ngorongoro Crater Safari', false);
    }
}
