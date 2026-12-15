<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\NdutuMigrationSafariSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NdutuMigrationSafariTest extends TestCase
{
    use RefreshDatabase;

    public function test_ndutu_migration_safari_seeder_creates_published_tour_and_packages(): void
    {
        $this->seed(NdutuMigrationSafariSeeder::class);

        $tour = Tour::where('slug', '4-days-ndutu-migration-safari')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(1657.0, (float) $tour->price);
        $this->assertSame(4, (int) $tour->duration_days);
        $this->assertSame(3, (int) $tour->duration_nights);
        $this->assertCount(4, $tour->itinerary);
        $this->assertCount(7, $tour->faqs);
        $this->assertCount(9, $tour->inclusions);
        $this->assertCount(8, $tour->exclusions);
        $this->assertSame(5, $tour->packages()->count());
        $this->assertSame(4, $tour->routeStops()->count());

        // Test public webpage rendering
        $response = $this->get('/tours/tour/4-days-ndutu-migration-safari.html');
        $response->assertOk();
        $response->assertSee('4 Days Ndutu Migration Safari');
        $response->assertSee('1,657');
        $response->assertSee('Tarangire National Park');
        $response->assertSee('Ndutu Plains');
        $response->assertSee('Ngorongoro Crater');
    }
}
