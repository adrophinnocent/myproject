<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourPackageV2BuilderTest extends TestCase
{
    use RefreshDatabase;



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
    }

    public function test_v2_draft_creation_succeeds_with_partial_information(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tour-packages-v2.store'), [
            'title' => 'Draft Package V2',
            'save_action' => 'draft',
        ]);

        $response->assertRedirect();
        $tour = Tour::where('title', 'Draft Package V2')->first();
        $this->assertNotNull($tour);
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
}
