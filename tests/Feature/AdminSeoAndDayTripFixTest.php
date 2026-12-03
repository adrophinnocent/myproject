<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminSeoAndDayTripFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_day_trip_extra_add_ons_support_and_persist_descriptions(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Day Trips', 'slug' => 'day-trips-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Moshi', 'slug' => 'moshi-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Materuni Waterfalls Day Trip',
            'slug' => 'materuni-waterfalls-'.Str::lower(Str::random(6)),
            'tour_type_enum' => 'day_trip',
            'tour_type' => 'day_trip',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 80.00,
            'duration_days' => 1,
            'capacity_per_day' => 20,
            'cancellation_policy' => 'Standard policy',
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.day-trips.update', $tour->id), [
            'title' => 'Materuni Waterfalls Day Trip',
            'slug' => $tour->slug,
            'price' => 80.00,
            'extras_list' => [
                [
                    'name' => 'Traditional Chagga Lunch Upgrade',
                    'description' => 'Includes banana beer tasting, local barbecue & fresh organic fruits',
                    'price' => 15.00,
                    'price_type' => 'per_person',
                    'child_pricing_mode' => 'inherit',
                    'is_active' => true,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tour_extras', [
            'tour_id' => $tour->id,
            'name' => 'Traditional Chagga Lunch Upgrade',
            'description' => 'Includes banana beer tasting, local barbecue & fresh organic fruits',
        ]);
    }

    public function test_saving_seo_metadata_and_featured_cover_image_url_succeeds_and_persists(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Day Trips', 'slug' => 'day-trips-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Moshi', 'slug' => 'moshi-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Chemka Hot Springs Excursion',
            'slug' => 'chemka-hot-springs-'.Str::lower(Str::random(6)),
            'tour_type_enum' => 'day_trip',
            'tour_type' => 'day_trip',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 90.00,
            'duration_days' => 1,
            'capacity_per_day' => 20,
            'cancellation_policy' => 'Standard policy',
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.day-trips.update', $tour->id), [
            'title' => 'Chemka Hot Springs Excursion',
            'slug' => $tour->slug,
            'price' => 90.00,
            'meta_title' => 'Chemka Hot Springs Day Trip Moshi – Swimming & Relaxation Tour',
            'meta_description' => 'Book the ultimate Chemka Hot Springs (Kikuletwa) day trip from Moshi. Crystal clear geothermic waters, monkey spotting and Chagga picnic lunch.',
            'meta_keywords' => 'Chemka hot springs, Kikuletwa, Moshi day trip, Tanzania swimming tour',
            'featured_image' => 'https://twinasafaris.com/storage/tours/chemka-cover.jpg',
        ]);

        $response->assertRedirect();

        $tour->refresh();
        $this->assertSame('Chemka Hot Springs Day Trip Moshi – Swimming & Relaxation Tour', $tour->meta_title);
        $this->assertStringContainsString('Chemka Hot Springs (Kikuletwa)', $tour->meta_description);
        $this->assertSame('tours/chemka-cover.jpg', $tour->featured_image);

        // Confirm persisted data on page load
        $editPage = $this->actingAs($admin)->get(route('admin.day-trips.edit', $tour->id));
        $editPage->assertOk();
        $editPage->assertSee('Chemka Hot Springs Day Trip Moshi');
    }

    public function test_admin_can_upload_day_trip_cover_image_file(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Day Trips', 'slug' => 'day-trips-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Moshi Walking Tour',
            'slug' => 'moshi-walking-tour-'.Str::lower(Str::random(6)),
            'tour_type_enum' => 'day_trip',
            'tour_type' => 'day_trip',
            'category_id' => $category->id,
            'price' => 50.00,
            'duration_days' => 1,
            'is_published' => true,
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->image('moshi_cover.jpg', 1200, 800);

        $response = $this->actingAs($admin)->put(route('admin.day-trips.update', $tour->id), [
            'title' => 'Moshi Walking Tour',
            'slug' => $tour->slug,
            'price' => 50.00,
            'featured_image_upload' => $file,
        ]);

        $response->assertRedirect();
        $tour->refresh();
        $this->assertNotNull($tour->featured_image);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($tour->featured_image);
    }
}
