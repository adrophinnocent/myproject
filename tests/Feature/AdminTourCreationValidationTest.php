<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTourCreationValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_create_tour_form_and_all_18_tabs_render_cleanly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tours.create'));

        $response->assertOk();
        $response->assertSee('Basic Info');
        $response->assertSee('📍 Meeting Point &amp; Pickup', false);
        $response->assertSee('🏨 Accommodation Tiers', false);
        $response->assertSee('🌍 Translations', false);
        $response->assertSee('Supported Pickup Options');
        $response->assertSee('Meeting Point Name');
    }

    public function test_admin_can_create_save_and_update_tour_package_without_500_error(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Safari Expeditions', 'slug' => 'safari-expeditions']);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti', 'country' => 'Tanzania']);

        $payload = [
            'title' => '7-Day Classic Serengeti & Ngorongoro Safari',
            'slug' => '7-day-classic-serengeti-ngorongoro-safari',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'location_name' => 'Serengeti National Park & Ngorongoro Crater',
            'short_description' => 'Unforgettable 7-day safari expedition through Tanzania premier wildlife parks.',
            'description' => 'Detailed day-by-day expedition traversing Tarangire, Manyara, Serengeti, and Ngorongoro Crater.',
            'price' => 2450.00,
            'child_price' => 1225.00,
            'group_discount' => 100.00,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'price_note' => 'Per Person Sharing in Luxury Tented Lodge',
            'duration_days' => 7,
            'duration_nights' => 6,
            'difficulty_level' => 'moderate',
            'tour_type' => 'private',
            'group_size_min' => 2,
            'group_size_max' => 6,
            'min_age' => 5,
            'max_age' => 85,
            'languages_offered' => ['English', 'Swahili', 'German'],
            'special_notes' => 'Vegetarian and vegan meal plans available upon request.',
            'highlights' => ['Wildebeest Migration', 'Ngorongoro Crater Floor Drive', 'Luxury Tented Camps'],
            'inclusions' => ['4x4 Land Cruiser', 'Park Fees & VAT', 'Professional Guide', 'All Meals & Mineral Water'],
            'exclusions' => ['International Flights', 'Tips & Gratuities', 'Travel Insurance'],
            'what_to_bring' => ['Sunscreen & Sun Hat', 'Binoculars', 'Warm Jacket for Evenings'],
            'good_to_know' => ['Yellow Fever Certificate required', 'Passport valid for at least 6 months'],
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point'],
            'departure_location' => 'Arusha / Moshi Hotel Pickup',
            'departure_time' => '07:30 AM',
            'default_meeting_point_name' => 'Twina Safaris Head Office — Arusha',
            'meeting_point_address' => 'Plot 12, Boma Road, Arusha, Tanzania',
            'meeting_point_google_maps_url' => 'https://maps.google.com/?q=-3.3675,36.6853',
            'meeting_point_latitude' => -3.3675,
            'meeting_point_longitude' => 36.6853,
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Arusha City & Airport Radius',
            'pickup_time_info' => '07:00 AM – 08:00 AM',
            'dropoff_arrangements' => 'Drop-off at your hotel or Kilimanjaro Airport (JRO) after safari.',
            'pickup_instructions' => 'Driver-guide will meet you in the hotel lobby holding a Twina Safaris signboard.',
            'accommodation_type' => 'lodge',
            'transport_type' => '4x4',
            'assigned_guide' => 'Senior Naturalist Guide',
            'is_published' => '1',
            'is_featured' => '1',
            'is_bestseller' => '1',
            'meta_title' => '7-Day Serengeti Safari Expedition | Twina Safaris',
            'meta_description' => 'Book a 7-day luxury safari through Serengeti and Ngorongoro Crater with Twina Safaris.',
            'meta_keywords' => 'serengeti safari, ngorongoro crater, tanzania safari package',
        ];

        // 1. Submit POST /admin/tours (Create & Save Tour)
        $createResponse = $this->actingAs($admin)->post(route('admin.tours.store'), $payload);

        $createResponse->assertStatus(302);
        $createResponse->assertRedirect(route('admin.tours.index'));

        // 2. Assert Database Record Created Cleanly
        $this->assertDatabaseHas('tours', [
            'title' => '7-Day Classic Serengeti & Ngorongoro Safari',
            'slug' => '7-day-classic-serengeti-ngorongoro-safari',
            'price' => 2450.00,
            'duration_days' => 7,
            'duration_nights' => 6,
            'default_meeting_point_name' => 'Twina Safaris Head Office — Arusha',
            'meeting_point_address' => 'Plot 12, Boma Road, Arusha, Tanzania',
            'pickup_pricing_type' => 'included',
            'is_published' => true,
        ]);

        $tour = Tour::where('slug', '7-day-classic-serengeti-ngorongoro-safari')->firstOrFail();

        // 3. Visit GET /admin/tours (Index Page Renders Cleanly)
        $indexResponse = $this->actingAs($admin)->get(route('admin.tours.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('7-Day Classic Serengeti &amp; Ngorongoro Safari', false);

        // 4. Visit GET /admin/tours/{id}/edit (Edit Form Renders Cleanly)
        $editResponse = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $editResponse->assertOk();
        $editResponse->assertSee('Twina Safaris Head Office — Arusha');

        // 5. Submit PUT /admin/tours/{id} (Update Tour)
        $updatePayload = array_merge($payload, [
            'title' => '7-Day Classic Serengeti & Ngorongoro Safari (Updated)',
            'price' => 2550.00,
        ]);

        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour), $updatePayload);
        $updateResponse->assertStatus(302);
        $updateResponse->assertRedirect(route('admin.tours.index'));

        $this->assertDatabaseHas('tours', [
            'id' => $tour->id,
            'title' => '7-Day Classic Serengeti & Ngorongoro Safari (Updated)',
            'price' => 2550.00,
        ]);
    }
}
