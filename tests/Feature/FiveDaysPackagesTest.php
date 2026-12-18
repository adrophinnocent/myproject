<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FiveDaysSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiveDaysPackagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_five_days_safari_package_seeds_as_draft_and_is_editable(): void
    {
        $this->seed(FiveDaysSeeder::class);

        $tour = Tour::where('slug', 'arusha-manyara-serengeti-ngorongoro-5-days')->firstOrFail();
        $this->assertFalse((bool) $tour->is_published, 'Must be draft per instruction');
        $this->assertEquals('5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari', $tour->title);
        $this->assertEquals(0.00, (float) $tour->price);
        $this->assertEquals('Contact us for a quote', $tour->price_note);
        $this->assertEquals(5, $tour->duration_days);
        $this->assertEquals(4, $tour->duration_nights);
        $this->assertCount(5, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);

        // Verify Admin can open and edit the package cleanly
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('5 Days Arusha, Lake Manyara, Serengeti &amp; Ngorongoro Safari', false);

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => '5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari (Updated)',
            'price' => '0',
            'duration_days' => '5',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari (Updated)', $tour->fresh()->title);
    }
}
