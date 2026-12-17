<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FourDaysManyaraSerengetiNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysManyaraSerengetiNgorongoroPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_4_days_manyara_serengeti_ngorongoro_package_seeds_and_is_editable(): void
    {
        $this->seed(FourDaysManyaraSerengetiNgorongoroSeeder::class);

        $tour = Tour::where('slug', 'manyara-serengeti-ngorongoro-4-days')->first();

        $this->assertNotNull($tour);
        $this->assertFalse((bool) $tour->is_published, 'Package must be saved as DRAFT per instruction');
        $this->assertEquals('4 Days Manyara, Serengeti & Ngorongoro Crater Safari', $tour->title);
        $this->assertEquals(1857.00, (float) $tour->price);
        $this->assertEquals(4, $tour->duration_days);
        $this->assertEquals(3, $tour->duration_nights);
        $this->assertNull($tour->featured_image, 'No featured image uploaded per instruction');

        // Check 4 Itinerary days
        $this->assertCount(4, $tour->itinerary);
        $this->assertEquals('Arusha to Lake Manyara National Park to Karatu', $tour->itinerary[0]['title']);
        $this->assertEquals('Serengeti to Ngorongoro Crater to Arusha', $tour->itinerary[3]['title']);

        // Check 5 Accommodation tiers (E1 to E5)
        $this->assertCount(5, $tour->accommodation_options);
        $this->assertEquals('E1', $tour->accommodation_options[0]['tier']);
        $this->assertEquals(1857, $tour->accommodation_options[0]['price']);
        $this->assertEquals('E5', $tour->accommodation_options[4]['tier']);
        $this->assertEquals(3560, $tour->accommodation_options[4]['price']);

        // Check FAQs (8 items)
        $this->assertCount(8, $tour->faqs);
        $this->assertEquals('How much time do we spend in the Serengeti?', $tour->faqs[0]['question']);

        // Check Route stops (7 locations)
        $this->assertCount(7, $tour->routeStops);
        $this->assertEquals('Lake Manyara National Park', $tour->routeStops[1]->title);

        // Verify Admin Edit page loads clean editable draft data
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('4 Days Manyara, Serengeti &amp; Ngorongoro Crater Safari', false);
        $response->assertSee('1857');

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => '4 Days Manyara, Serengeti & Ngorongoro Crater Safari (Updated)',
            'price' => '1857',
            'duration_days' => '4',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('4 Days Manyara, Serengeti & Ngorongoro Crater Safari (Updated)', $tour->fresh()->title);
    }
}
