<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\TarangireDayTripSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarangireDayTripPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tarangire_day_trip_package_seeds_as_draft_and_is_editable(): void
    {
        $this->seed(TarangireDayTripSeeder::class);

        $tour = Tour::where('slug', 'tarangire-day-trip')->firstOrFail();
        $this->assertFalse((bool) $tour->is_published, 'Must be draft per instruction');
        $this->assertEquals('Tarangire National Park Day Trip from Arusha', $tour->title);
        $this->assertEquals(260.00, (float) $tour->price);
        $this->assertEquals(1, $tour->duration_days);
        $this->assertEquals(0, $tour->duration_nights);
        $this->assertCount(1, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);

        // Verify Admin can open and edit the package cleanly
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('Tarangire National Park Day Trip from Arusha', false);

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => 'Tarangire National Park Day Trip from Arusha (Updated)',
            'price' => '260',
            'duration_days' => '1',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('Tarangire National Park Day Trip from Arusha (Updated)', $tour->fresh()->title);
    }
}
