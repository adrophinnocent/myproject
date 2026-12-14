<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourPackage;
use App\Models\TourRouteStop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourPackageV2BuilderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function v2Payload(array $overrides = []): array
    {
        $cat = Category::firstOrCreate(['slug' => 'safari-tours'], ['name' => 'Safari Tours']);
        $dest = Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti']);

        return array_merge([
            'title' => 'V2 Serengeti Safari Expedition',
            'slug' => 'v2-serengeti-safari-expedition',
            'category_id' => $cat->id,
            'destination_id' => $dest->id,
            'tour_type_enum' => 'safari',
            'short_description' => 'Experience Serengeti in V2',
            'description' => 'Full V2 description of the safari',
            'price' => '1500',
            'duration_days' => '5',
            'save_action' => 'publish',
        ], $overrides);
    }

    public function test_v2_index_page_loads_successfully(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tour-packages-v2.index'));

        $response->assertOk();
        $response->assertSee('Tour Packages');
    }

    public function test_v2_create_page_loads_successfully(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.tour-packages-v2.create'));

        $response->assertOk();
        $response->assertSee('Basic Info');
        $response->assertSee('Section 17 of 17');
        $response->assertDontSee('tourEditor(');
        $this->assertSame(17, substr_count($response->getContent(), 'data-section-panel='));
        foreach ((new Tour())->getFillable() as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $response->getContent(), "Missing V2 field: {$field}");
        }
    }

    public function test_v2_draft_creation_succeeds_with_partial_information(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), [
            'title' => 'Draft Package V2',
            'save_action' => 'draft',
        ]);

        $tour = Tour::where('title', 'Draft Package V2')->firstOrFail();
        $response->assertRedirect(route('admin.tour-packages-v2.edit', $tour));
        $response->assertSessionHas('success', 'Tour package created successfully!');
        $this->assertFalse((bool) $tour->is_published);
    }

    public function test_v2_required_publish_fields_are_enforced(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), [
            'title' => '',
            'price' => '',
            'duration_days' => '',
            'save_action' => 'publish',
        ]);

        $response->assertSessionHasErrors(['title', 'price', 'duration_days']);
    }

    public function test_v2_publishing_creates_a_public_package(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload());

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);

        // Verify public access
        $publicResponse = $this->get(route('tours.show', ['type' => 'safari', 'slug' => $tour->slug]));
        if ($publicResponse->isRedirect()) {
            $publicResponse = $this->get($publicResponse->headers->get('Location'));
        }
        $publicResponse->assertOk();
    }

    public function test_v2_editing_updates_existing_package_without_duplicates(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload());
        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->first();

        $response = $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $this->v2Payload([
            'title' => 'Updated V2 Serengeti Safari',
            'price' => '1800',
        ]));

        $response->assertRedirect(route('admin.tour-packages-v2.edit', $tour));
        $response->assertSessionHas('success', 'Tour package updated successfully!');
        $this->assertEquals(1, Tour::where('slug', 'v2-serengeti-safari-expedition')->count());
        $this->assertEquals('Updated V2 Serengeti Safari', $tour->fresh()->title);
    }

    public function test_v2_internal_notes_are_restricted_to_admin(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'internal_notes' => 'CONFIDENTIAL OPERATIONAL INSTRUCTIONS',
        ]));

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->first();
        $arrayData = $tour->toArray();

        $this->assertArrayNotHasKey('internal_notes', $arrayData);
    }

    public function test_v2_duplicate_submission_token_prevents_duplicates(): void
    {
        $admin = $this->admin();
        $payload = $this->v2Payload(['_submission_token' => 'v2-token-777']);

        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $payload)->assertRedirect();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $payload)->assertRedirect();

        $this->assertEquals(1, Tour::where('slug', 'v2-serengeti-safari-expedition')->count());
    }

    public function test_v2_blank_optional_decimals_and_explicit_zero_are_saved_safely(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), [
            'title' => 'Decimal Draft',
            'save_action' => 'draft',
            'price' => '0',
            'child_price' => '',
            'child_discount_percent' => '',
            'group_discount' => '',
            'deposit_required_percent' => '',
            'pickup_fee' => '',
            'infant_price' => '',
            'resident_price' => '',
            'group_price' => '',
            'net_cost' => '',
            'meeting_point_latitude' => '',
            'meeting_point_longitude' => '',
            'rating' => '',
        ])->assertRedirect();
        $response->assertSessionHasNoErrors();

        $tour = Tour::where('title', 'Decimal Draft')->firstOrFail();
        $this->assertEquals(0.0, (float) $tour->price);
        $this->assertNull($tour->child_price);
        $this->assertNull($tour->child_discount_percent);
        $this->assertNull($tour->group_discount);
        $this->assertEquals(0.0, (float) $tour->pickup_fee);
        $this->assertNull($tour->duration_days);
    }

    public function test_v2_update_normalizes_blank_optional_decimals_and_retains_explicit_zero(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload())->assertRedirect();
        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $this->v2Payload([
            'price' => '0',
            'child_price' => '',
            'pickup_fee' => '',
        ]))->assertRedirect();

        $tour->refresh();
        $this->assertEquals(0.0, (float) $tour->price);
        $this->assertNull($tour->child_price);
        $this->assertEquals(0.0, (float) $tour->pickup_fee);
    }

    public function test_v2_edit_form_rehydrates_route_stops_and_translations(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'save_action' => 'draft',
            'route_stops' => [[
                'title' => 'Persisted map stop',
                'day_number' => 1,
                'stop_type' => 'park',
                'sort_order' => 0,
            ]],
            'translations' => [
                'sw' => ['title' => 'Safari ya Serengeti'],
            ],
        ]))->assertRedirect();

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();
        $stop = $tour->routeStops()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.tour-packages-v2.edit', $tour))
            ->assertOk()
            ->assertSee('Persisted map stop')
            ->assertSee('Safari ya Serengeti')
            ->assertSee('"id": '.$stop->id);
    }

    public function test_v2_route_stop_edit_preserves_row_identity_without_duplicates(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'save_action' => 'draft',
            'route_stops' => [[
                'title' => 'First stop',
                'day_number' => 1,
                'stop_type' => 'park',
                'sort_order' => 0,
            ]],
        ]))->assertRedirect();

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();
        $stop = TourRouteStop::where('tour_id', $tour->id)->firstOrFail();

        $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $this->v2Payload([
            'save_action' => 'draft',
            'route_stops' => [[
                'id' => $stop->id,
                'title' => 'Updated first stop',
                'day_number' => 2,
                'stop_type' => 'park',
                'sort_order' => 0,
            ]],
        ]))->assertRedirect(route('admin.tour-packages-v2.edit', $tour));

        $this->assertSame(1, TourRouteStop::where('tour_id', $tour->id)->count());
        $this->assertSame($stop->id, $tour->routeStops()->firstOrFail()->id);
        $this->assertSame('Updated first stop', $tour->routeStops()->firstOrFail()->title);
    }

    public function test_v2_duplicate_update_token_does_not_duplicate_gallery_records(): void
    {
        $admin = $this->admin();
        Storage::fake('public');
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload())->assertRedirect();
        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();
        $token = 'v2-update-token-unique';

        $firstPayload = $this->v2Payload([
            '_submission_token' => $token,
            'gallery_images' => [UploadedFile::fake()->image('gallery-one.jpg', 120, 80)],
        ]);
        $secondPayload = $this->v2Payload([
            '_submission_token' => $token,
            'gallery_images' => [UploadedFile::fake()->image('gallery-two.jpg', 120, 80)],
        ]);

        $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $firstPayload)->assertRedirect();
        $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $secondPayload)->assertRedirect();

        $this->assertSame(1, TourImage::where('tour_id', $tour->id)->count());
    }

    public function test_v2_tier_sync_updates_the_existing_child_without_changing_its_landing_page_or_state(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'accommodation_options' => [[
                'id' => 'tier-budget',
                'name' => 'Budget',
                'price' => '1200',
                'is_active' => '1',
            ]],
        ]))->assertRedirect();

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();
        $package = TourPackage::where('tour_id', $tour->id)->where('legacy_tier_id', 'tier-budget')->firstOrFail();
        $stableId = $package->id;
        $package->update([
            'slug' => 'existing-budget-landing-page',
            'is_active' => true,
            'is_published' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.tour-packages-v2.update', $tour), $this->v2Payload([
            'accommodation_options' => [[
                'id' => 'tier-budget',
                'name' => 'Budget',
                'price' => '2300',
                'is_active' => '0',
            ]],
        ]))->assertRedirect();

        $package = TourPackage::where('tour_id', $tour->id)->where('legacy_tier_id', 'tier-budget')->firstOrFail();
        $this->assertSame($stableId, $package->id);
        $this->assertSame('existing-budget-landing-page', $package->slug);
        $this->assertTrue((bool) $package->is_active);
        $this->assertTrue((bool) $package->is_published);
        $this->assertEquals(2300.0, (float) $package->selling_price);
        $this->assertSame(1, TourPackage::where('tour_id', $tour->id)->where('legacy_tier_id', 'tier-budget')->count());
    }

    public function test_v2_featured_upload_is_readable_and_saves_the_public_disk_path(): void
    {
        Storage::fake('public');
        $fakeDisk = Storage::disk('public');
        $writeWithFalseReturn = \Mockery::mock($fakeDisk)->makePartial();
        $writeWithFalseReturn->shouldReceive('putFileAs')
            ->once()
            ->andReturnUsing(function ($path, $file, $name, $options = []) use ($fakeDisk) {
                $fakeDisk->putFileAs($path, $file, $name, $options);

                return false;
            });
        Storage::set('public', $writeWithFalseReturn);
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'featured_image_upload' => UploadedFile::fake()->image('hero.jpg', 120, 80),
        ]))->assertRedirect();

        $tour = Tour::where('slug', 'v2-serengeti-safari-expedition')->firstOrFail();
        $this->assertNotEmpty($tour->featured_image);
        Storage::disk('public')->assertExists($tour->featured_image);
        $this->assertNotSame('', Storage::disk('public')->get($tour->featured_image));
    }

    public function test_v2_featured_upload_failure_returns_a_validation_error_without_a_server_error(): void
    {
        Storage::fake('public');
        $failedDisk = \Mockery::mock(Storage::disk('public'))->makePartial();
        $failedDisk->shouldReceive('putFileAs')->once()->andReturn(false);
        $failedDisk->shouldReceive('exists')->once()->andReturn(false);
        $failedDisk->shouldReceive('delete')->once()->andReturn(true);
        Storage::set('public', $failedDisk);
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), $this->v2Payload([
            'featured_image_upload' => UploadedFile::fake()->image('failed.jpg', 120, 80),
        ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors('featured_image_upload');
        $this->assertDatabaseMissing('tours', ['slug' => 'v2-serengeti-safari-expedition']);
    }
}
