<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Tour;
use App\Models\User;
use Database\Seeders\HoneymoonSafariTourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HoneymoonSafariPackageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HoneymoonSafariTourSeeder::class);
    }

    public function test_honeymoon_safari_tour_package_exists_in_draft_state(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $this->assertNotNull($tour, 'Honeymoon safari tour package must exist in database.');
        $this->assertFalse((bool) $tour->is_published, 'Package MUST remain unpublished in draft status.');
        $this->assertEquals('3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari', $tour->title);
        $this->assertEquals(1672.00, (float) $tour->price);
        $this->assertEquals('USD', $tour->currency);
        $this->assertEquals(3, $tour->duration_days);
        $this->assertEquals(2, $tour->duration_nights);
    }

    public function test_honeymoon_safari_pickup_and_meeting_point_configuration(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $this->assertTrue((bool) $tour->pickup_included);
        $this->assertTrue((bool) $tour->airport_pickup);
        $this->assertEquals('included', $tour->pickup_pricing_type);
        $this->assertEquals(0.00, (float) $tour->pickup_fee);
        $this->assertStringContainsString("Guest's Hotel in Arusha", $tour->meeting_point);
        $this->assertStringContainsString('Kilimanjaro International Airport (JRO)', $tour->pickup_area_name);
        $this->assertStringContainsString('06:00 AM – 08:00 AM', $tour->pickup_time_info);
    }

    public function test_honeymoon_safari_itinerary_and_route_stops(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $this->assertCount(3, $tour->itinerary);
        $this->assertEquals('Arusha to Serengeti National Park – Romantic Tanzania Safari & Wildlife Game Drive', $tour->itinerary[0]['title']);
        $this->assertEquals('Serengeti Sunrise Game Drive – Wildlife Photography & Journey to Ngorongoro', $tour->itinerary[1]['title']);
        $this->assertEquals('Ngorongoro Crater Big Five Safari – Black Rhinos, Lions & Spectacular Wildlife', $tour->itinerary[2]['title']);

        $routeStops = $tour->routeStops()->orderBy('sort_order')->get();
        $this->assertCount(4, $routeStops);

        // Check coordinates
        $this->assertEquals(-3.3675000, (float) $routeStops[0]->latitude);
        $this->assertEquals(36.6853000, (float) $routeStops[0]->longitude);

        $this->assertEquals(-2.4467200, (float) $routeStops[1]->latitude);
        $this->assertEquals(34.8190900, (float) $routeStops[1]->longitude);

        $this->assertEquals(-3.1666700, (float) $routeStops[2]->latitude);
        $this->assertEquals(35.5833300, (float) $routeStops[2]->longitude);

        $this->assertEquals(-3.3675000, (float) $routeStops[3]->latitude);
        $this->assertEquals(36.6853000, (float) $routeStops[3]->longitude);
    }

    public function test_honeymoon_safari_seo_and_faqs(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $this->assertEquals('3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris', $tour->meta_title);
        $this->assertEquals('3 Days Tanzania Honeymoon Safari', $tour->focus_keyword);
        $this->assertCount(14, $tour->faqs);
    }

    public function test_honeymoon_safari_internal_notes_are_protected_and_not_exposed_in_json(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $this->assertNotEmpty($tour->internal_notes);
        $this->assertStringContainsString('HONEYMOON SAFARI SPECIAL INSTRUCTIONS', $tour->internal_notes);

        $array = $tour->toArray();
        $this->assertArrayNotHasKey('internal_notes', $array, 'internal_notes MUST NEVER be exposed in serialized model output.');
    }

    public function test_honeymoon_safari_italian_translation(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();
        $italianTranslation = $tour->translations()->where('locale', 'it')->first();

        $this->assertNotNull($italianTranslation, 'Italian translation must exist.');
        $this->assertEquals('Safari di Miele di 3 Giorni nel Serengeti e Cratere di Ngorongoro', $italianTranslation->title);
    }

    public function test_honeymoon_safari_remains_unpublished_and_not_accessible_publicly(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        // Public request to unpublished tour must return 404
        $response = $this->get('/tours/' . $tour->slug);
        $response->assertNotFound();
    }

    public function test_admin_can_view_edit_and_preview_draft_honeymoon_safari(): void
    {
        $tour = Tour::where('slug', HoneymoonSafariTourSeeder::SLUG)->first();

        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $response->assertOk();
        $response->assertSee('3 Days Serengeti &amp; Ngorongoro Crater Tanzania Honeymoon Safari', false);

        $previewResponse = $this->actingAs($admin)->get(route('admin.tours.preview', $tour));
        $previewResponse->assertOk();
        $previewResponse->assertSee('3 Days Serengeti &amp; Ngorongoro Crater Tanzania Honeymoon Safari', false);
    }
}
