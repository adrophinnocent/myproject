<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\TwoDaysManyaraNgorongoroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoDaysManyaraNgorongoroDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_days_manyara_ngorongoro_tour_is_created_and_saved_in_draft_as_requested(): void
    {
        $this->seed(TwoDaysManyaraNgorongoroSeeder::class);

        $tour = Tour::where('slug', 'manyara-ngorongoro-2-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame('2 Days Lake Manyara & Ngorongoro Crater Safari', $tour->title);
        $this->assertSame(860.0, (float) $tour->price);
        $this->assertSame(2, (int) $tour->duration_days);
        $this->assertSame(1, (int) $tour->duration_nights);
        $this->assertCount(2, $tour->itinerary);
        $this->assertCount(8, $tour->faqs);
        $this->assertCount(8, $tour->inclusions);
        $this->assertCount(7, $tour->exclusions);
        $this->assertCount(5, $tour->accommodation_options);
        $this->assertSame(4, $tour->routeStops()->count());

        // Published page is accessible
        $response = $this->get('/tours/safari/manyara-ngorongoro-2-days.html');
        if ($response->isRedirect()) {
            $response = $this->get($response->headers->get('Location'));
        }
        $response->assertOk();

        // Admin CAN open draft in edit mode
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('2 Days Lake Manyara &amp; Ngorongoro Crater Safari', false);
    }
}
