<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\TourRouteStop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TourRouteMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_verified_and_unverified_route_stops(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $tour = Tour::create([
            'title' => 'Route Map Safari',
            'slug' => 'route-map-safari',
            'price' => 1000,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => $tour->title,
            'price' => 1000,
            'duration_days' => 3,
            'route_stops' => [
                [
                    'title' => 'Arusha',
                    'day_number' => 1,
                    'stop_type' => 'start',
                    'latitude' => -3.386925,
                    'longitude' => 36.682993,
                    'description' => 'Trip starts here.',
                    'is_visible' => '1',
                ],
                [
                    'title' => 'Verified camp',
                    'day_number' => 2,
                    'stop_type' => 'accommodation',
                    'latitude' => -2.333333,
                    'longitude' => 34.833333,
                    'is_visible' => '1',
                ],
                [
                    'title' => 'Stop pending coordinates',
                    'day_number' => 3,
                    'stop_type' => 'stop',
                    'latitude' => '',
                    'longitude' => '',
                    'is_visible' => '1',
                ],
            ],
        ])->assertRedirect(route('admin.tours.index'));

        $this->assertSame(3, TourRouteStop::where('tour_id', $tour->id)->count());
        $this->assertDatabaseHas('tour_route_stops', [
            'tour_id' => $tour->id,
            'title' => 'Arusha',
            'day_number' => 1,
        ]);

        $pending = TourRouteStop::where('title', 'Stop pending coordinates')->firstOrFail();
        $this->assertNull($pending->latitude);
        $this->assertNull($pending->longitude);
        $this->assertFalse($pending->hasCoordinates());
    }

    public function test_public_tour_map_only_renders_when_a_visible_stop_has_coordinates(): void
    {
        $tour = Tour::create([
            'title' => 'Map Visibility Safari',
            'slug' => 'map-visibility-safari',
            'price' => 1000,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        $tour->routeStops()->create([
            'title' => 'Pending stop',
            'day_number' => 1,
            'stop_type' => 'stop',
            'is_visible' => true,
        ]);

        $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]))
            ->assertOk()
            ->assertDontSee('id="tour-route-map"', false);

        $tour->routeStops()->create([
            'title' => 'Verified stop',
            'day_number' => 1,
            'stop_type' => 'start',
            'latitude' => -3.386925,
            'longitude' => 36.682993,
            'is_visible' => true,
        ]);

        $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]))
            ->assertOk()
            ->assertSee('id="tour-route-map"', false)
            ->assertSee('Verified stop', false)
            ->assertDontSee('Pending stop', false);
    }

    public function test_brochure_pdf_renders_a_static_route_map_from_verified_stops(): void
    {
        Mail::fake();

        $tour = Tour::create([
            'title' => 'Static Map Safari',
            'slug' => 'static-map-safari',
            'price' => 1000,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        $tour->routeStops()->create([
            'title' => 'Arusha',
            'day_number' => 1,
            'stop_type' => 'start',
            'latitude' => -3.386925,
            'longitude' => 36.682993,
            'is_visible' => true,
        ]);

        $tour->routeStops()->create([
            'title' => 'Serengeti',
            'day_number' => 2,
            'stop_type' => 'park',
            'latitude' => -2.333333,
            'longitude' => 34.833333,
            'is_visible' => true,
        ]);

        $response = $this->postJson(route('tours.brochure-lead', $tour->slug), [
            'name' => 'Map Reader',
            'email' => 'map-reader@example.com',
            'language' => 'en',
        ])->assertOk();

        $this->get($response->json('download_url'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
