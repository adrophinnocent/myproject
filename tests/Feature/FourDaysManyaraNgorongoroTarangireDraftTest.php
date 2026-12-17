<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FourDaysManyaraNgorongoroTarangireSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FourDaysManyaraNgorongoroTarangireDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_tour_is_created_and_saved_in_draft_as_requested(): void
    {
        $this->seed(FourDaysManyaraNgorongoroTarangireSeeder::class);

        $tour = Tour::where('slug', 'manyara-ngorongoro-tarangire-4-days')->first();
        $this->assertNotNull($tour);
        $this->assertFalse((bool) $tour->is_published);
        $this->assertSame('4 Days Safari — Lake Manyara, Ngorongoro Crater & Tarangire', $tour->title);
        $this->assertSame(4, (int) $tour->duration_days);
        $this->assertSame(3, (int) $tour->duration_nights);
        $this->assertCount(4, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertSame(5, $tour->routeStops()->count());

        // Draft is NOT accessible on public site for unauthenticated guests
        $this->get('/tours/tour/manyara-ngorongoro-tarangire-4-days.html')->assertNotFound();

        // Admin CAN open draft in edit mode
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('4 Days Safari — Lake Manyara, Ngorongoro Crater &amp; Tarangire', false);
    }
}
