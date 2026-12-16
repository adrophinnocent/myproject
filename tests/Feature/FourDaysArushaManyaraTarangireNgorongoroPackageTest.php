<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FourDaysArushaManyaraTarangireNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysArushaManyaraTarangireNgorongoroPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_4_days_arusha_manyara_tarangire_ngorongoro_package_seeds_as_draft_with_all_sections(): void
    {
        $this->seed(FourDaysArushaManyaraTarangireNgorongoroSeeder::class);

        $tour = Tour::where('slug', 'arusha-manyara-tarangire-ngorongoro-4-days')->first();

        $this->assertNotNull($tour);
        $this->assertFalse((bool) $tour->is_published, 'Package must be saved as DRAFT');
        $this->assertEquals('4 Days Safari — Arusha N.P, Manyara, Tarangire & Ngorongoro', $tour->title);
        $this->assertEquals(1566.00, (float) $tour->price);
        $this->assertEquals(4, $tour->duration_days);
        $this->assertEquals(3, $tour->duration_nights);
        $this->assertNull($tour->featured_image, 'No featured image uploaded per instruction');

        // Check 4 Itinerary days
        $this->assertCount(4, $tour->itinerary);
        $this->assertEquals('Arusha to Arusha National Park to Arusha', $tour->itinerary[0]['title']);
        $this->assertEquals('Karatu to Ngorongoro Crater to Arusha', $tour->itinerary[3]['title']);

        // Check 5 Accommodation tiers (E1 to E5)
        $this->assertCount(5, $tour->accommodation_options);
        $this->assertEquals('E1', $tour->accommodation_options[0]['tier']);
        $this->assertEquals('E5', $tour->accommodation_options[4]['tier']);

        // Check FAQs (8 items)
        $this->assertCount(8, $tour->faqs);
        $this->assertEquals('Is four days enough for four parks?', $tour->faqs[0]['question']);

        // Check Route stops (6 locations)
        $this->assertCount(6, $tour->routeStops);
        $this->assertEquals('Arusha National Park', $tour->routeStops[1]->title);

        // Verify Admin Edit page loads clean draft data
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('4 Days Safari — Arusha N.P, Manyara, Tarangire &amp; Ngorongoro', false);
        $response->assertSee('1566');
    }
}
