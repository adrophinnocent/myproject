<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminTourSaveHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Hardened Tour',
            'category_id' => Category::create(['name' => 'Safari', 'slug' => 'safari'])->id,
            'destination_id' => Destination::create(['name' => 'Arusha', 'slug' => 'arusha'])->id,
            'price' => 1000,
            'duration_days' => 3,
            // The real form posts these as plain strings.
            'languages_offered' => 'English, Kiswahili',
            'inclusions_raw' => "Guide\nLunch\nWater",
            'exclusions_raw' => 'Flights',
            'what_to_bring_raw' => "Sunscreen\nCamera",
            'good_to_know_raw' => 'Not suitable for wheelchairs',
            'default_meeting_point_name' => 'Hub',
            'pickup_options' => ['hotel_pickup'],
        ], $overrides);
    }

    public function test_store_accepts_comma_separated_languages_and_raw_textareas(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.tours.store'), $this->payload());

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tours', ['title' => 'Hardened Tour']);

        $tour = Tour::where('title', 'Hardened Tour')->firstOrFail();

        $this->assertSame(['English', 'Kiswahili'], $tour->languages_offered);
        $this->assertSame(['Guide', 'Lunch', 'Water'], $tour->inclusions);
        $this->assertSame(['Flights'], $tour->exclusions);
        $this->assertSame(['Sunscreen', 'Camera'], $tour->what_to_bring);
        $this->assertSame(['Not suitable for wheelchairs'], $tour->good_to_know);
        $this->assertSame('Hub', $tour->default_meeting_point_name);
    }

    public function test_update_accepts_comma_separated_languages_and_raw_textareas(): void
    {
        $tour = Tour::create(['title' => 'Existing Tour', 'price' => 500, 'duration_days' => 2]);

        $response = $this->actingAs($this->admin())->put(
            route('admin.tours.update', $tour->getRouteKey()),
            $this->payload(['title' => 'Existing Tour', 'languages_offered' => 'German, French'])
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tours', ['slug' => $tour->slug, 'languages_offered' => json_encode(['German', 'French'])]);

        $tour->refresh();
        $this->assertSame(['German', 'French'], $tour->languages_offered);
        $this->assertSame(['Guide', 'Lunch', 'Water'], $tour->inclusions);
    }

    public function test_store_with_corrupt_featured_image_does_not_500(): void
    {
        $file = UploadedFile::fake()->createWithContent('broken.jpg', 'this is not an image');

        $response = $this->actingAs($this->admin())->post(
            route('admin.tours.store'),
            $this->payload(['featured_image_upload' => $file])
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tours', ['title' => 'Hardened Tour']);
        $this->assertNotEmpty(Tour::where('title', 'Hardened Tour')->firstOrFail()->featured_image);
    }

    public function test_store_runs_the_missing_migration_and_keeps_the_new_fields(): void
    {
        Schema::table('tours', function ($table) {
            $table->dropColumn([
                'pickup_options', 'default_meeting_point_name', 'meeting_point_address',
                'meeting_point_latitude', 'meeting_point_longitude', 'pickup_pricing_type',
                'pickup_fee', 'pickup_area_name', 'pickup_time_info', 'dropoff_arrangements',
                'pickup_instructions', 'canonical_url', 'robots_indexing',
                'og_title', 'og_description', 'og_image', 'focus_keyword',
            ]);
        });

        // Simulate a production database where this migration was never run.
        DB::table('migrations')
            ->where('migration', 'like', '%add_meeting_point_and_pickup_management%')
            ->delete();

        $response = $this->actingAs($this->admin())->post(route('admin.tours.store'), $this->payload());

        $response->assertSessionHasNoErrors();
        $this->assertTrue(Schema::hasColumn('tours', 'default_meeting_point_name'));
        $this->assertDatabaseHas('tours', [
            'title' => 'Hardened Tour',
            'default_meeting_point_name' => 'Hub',
        ]);
    }

    public function test_store_still_saves_when_a_column_cannot_be_recreated(): void
    {
        Schema::table('tours', function ($table) {
            $table->dropColumn(['focus_keyword']);
        });

        $response = $this->actingAs($this->admin())->post(
            route('admin.tours.store'),
            $this->payload(['focus_keyword' => 'kilimanjaro'])
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tours', ['title' => 'Hardened Tour']);
        $this->assertStringContainsString('focus_keyword', (string) session('success'));
    }
}
