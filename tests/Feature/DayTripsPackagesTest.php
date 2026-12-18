<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\DayTripsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayTripsPackagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_day_trip_packages_seed_as_drafts_and_are_editable(): void
    {
        $this->seed(DayTripsSeeder::class);

        // 1. Tarangire Day Trip
        $tour1 = Tour::where('slug', 'tarangire-day-trip')->firstOrFail();
        $this->assertFalse((bool) $tour1->is_published, 'Must be draft per instruction');
        $this->assertEquals('Tarangire National Park Day Trip from Arusha', $tour1->title);
        $this->assertEquals(260.00, (float) $tour1->price);
        $this->assertEquals(1, $tour1->duration_days);
        $this->assertCount(1, $tour1->itinerary);
        $this->assertCount(8, $tour1->faqs);

        // 2. Manyara Day Trip
        $tour2 = Tour::where('slug', 'manyara-day-trip')->firstOrFail();
        $this->assertFalse((bool) $tour2->is_published, 'Must be draft per instruction');
        $this->assertEquals('Lake Manyara National Park Day Trip from Arusha', $tour2->title);
        $this->assertEquals(260.00, (float) $tour2->price);
        $this->assertEquals(1, $tour2->duration_days);
        $this->assertCount(1, $tour2->itinerary);
        $this->assertCount(8, $tour2->faqs);

        // 3. Ngorongoro Day Trip
        $tour3 = Tour::where('slug', 'ngorongoro-day-trip')->firstOrFail();
        $this->assertFalse((bool) $tour3->is_published, 'Must be draft per instruction');
        $this->assertEquals('Ngorongoro Crater Day Trip from Arusha', $tour3->title);
        $this->assertEquals(463.00, (float) $tour3->price);
        $this->assertEquals(1, $tour3->duration_days);
        $this->assertCount(1, $tour3->itinerary);
        $this->assertCount(8, $tour3->faqs);

        // 4. Arusha National Park Day Trip
        $tour4 = Tour::where('slug', 'arusha-day-trip')->firstOrFail();
        $this->assertFalse((bool) $tour4->is_published, 'Must be draft per instruction');
        $this->assertEquals('Arusha National Park Day Trip from Arusha', $tour4->title);
        $this->assertEquals(298.00, (float) $tour4->price);
        $this->assertEquals(1, $tour4->duration_days);
        $this->assertCount(1, $tour4->itinerary);
        $this->assertCount(8, $tour4->faqs);

        // Verify Admin can open and edit all 4 Day Trips cleanly
        $admin = User::factory()->create(['is_admin' => true]);

        $response1 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour1));
        $response1->assertOk();
        $response1->assertSee('Tarangire National Park Day Trip from Arusha', false);

        $response2 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour2));
        $response2->assertOk();
        $response2->assertSee('Lake Manyara National Park Day Trip from Arusha', false);

        $response3 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour3));
        $response3->assertOk();
        $response3->assertSee('Ngorongoro Crater Day Trip from Arusha', false);

        $response4 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour4));
        $response4->assertOk();
        $response4->assertSee('Arusha National Park Day Trip from Arusha', false);

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour4), [
            'title' => 'Arusha National Park Day Trip from Arusha (Updated)',
            'price' => '298',
            'duration_days' => '1',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('Arusha National Park Day Trip from Arusha (Updated)', $tour4->fresh()->title);
    }
}
