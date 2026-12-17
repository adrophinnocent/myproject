<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\TwoDaysArushaManyaraSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoDaysArushaManyaraDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_days_arusha_manyara_tour_is_created_and_saved_in_draft_as_requested(): void
    {
        $this->seed(TwoDaysArushaManyaraSeeder::class);

        $tour = Tour::where('slug', 'arusha-manyara-2-days')->first();
        $this->assertNotNull($tour);
        $this->assertFalse((bool) $tour->is_published);
        $this->assertSame('2 Days Arusha National Park & Lake Manyara Safari', $tour->title);
        $this->assertSame(658.0, (float) $tour->price);
        $this->assertSame(2, (int) $tour->duration_days);
        $this->assertSame(1, (int) $tour->duration_nights);
        $this->assertCount(2, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertSame(5, $tour->packages()->count());
        $this->assertSame(3, $tour->routeStops()->count());

        // Draft is NOT accessible on public site for unauthenticated guests
        $this->get('/tours/tour/arusha-manyara-2-days.html')->assertNotFound();

        // Admin CAN open draft in edit mode
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('2 Days Arusha National Park &amp; Lake Manyara Safari', false);
    }
}
