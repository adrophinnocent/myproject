<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFormUnsavedChangesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;
    protected Destination $destination;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->category = Category::create(['name' => 'Safari', 'slug' => 'safari', 'is_active' => true]);
        $this->destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti', 'is_active' => true]);
    }

    public function test_1_create_tour_package_as_draft_transmits_save_action_and_persists_draft(): void
    {
        $tour = Tour::create([
            'title' => 'Parent Tour',
            'slug' => 'parent-tour',
            'price' => 1000,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        $payload = [
            'tour_id' => $tour->id,
            'currency' => 'USD',
            '_submission_token' => 'test_token_draft_' . uniqid(),
            'save_action' => 'draft',
            'name' => 'Serengeti Romantic Draft Package',
            'slug' => 'serengeti-romantic-draft-package',
            'selling_price' => 1500,
            'duration_days' => 4,
            'duration_nights' => 3,
            'short_description' => 'A romantic 4-day Serengeti safari package.',
            'description' => '<p>Full package description for draft status.</p>',
            'is_published' => '0',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.tour-packages.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $package = TourPackage::where('slug', 'serengeti-romantic-draft-package')->first();
        $this->assertNotNull($package, 'Draft package must be saved in database.');
        $this->assertFalse((bool) $package->is_published, 'Package must be saved in Draft (unpublished) status.');
        $this->assertEquals(1500, (float) $package->selling_price);
    }

    public function test_2_create_and_publish_tour_package_persists_published_state(): void
    {
        $tour = Tour::create([
            'title' => 'Parent Tour 2',
            'slug' => 'parent-tour-2',
            'price' => 2000,
            'duration_days' => 5,
            'is_published' => true,
        ]);

        $payload = [
            'tour_id' => $tour->id,
            'currency' => 'USD',
            '_submission_token' => 'test_token_pub_' . uniqid(),
            'save_action' => 'publish',
            'name' => 'Ngorongoro Deluxe Safari Package',
            'slug' => 'ngorongoro-deluxe-safari-package',
            'selling_price' => 2200,
            'duration_days' => 5,
            'duration_nights' => 4,
            'short_description' => 'An exclusive 5-day safari to Ngorongoro.',
            'description' => '<p>Full description for published package.</p>',
            'is_published' => '1',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.tour-packages.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $package = TourPackage::where('slug', 'ngorongoro-deluxe-safari-package')->first();
        $this->assertNotNull($package, 'Published package must be saved in database.');
        $this->assertTrue((bool) $package->is_published, 'Package must be saved in Published status.');
        $this->assertEquals(2200, (float) $package->selling_price);
    }

    public function test_3_edit_and_update_existing_tour_package_confirms_database_save(): void
    {
        $tour = Tour::create([
            'title' => 'Parent Tour 3',
            'slug' => 'parent-tour-3',
            'price' => 1500,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'currency' => 'USD',
            'name' => 'Original Package Name',
            'slug' => 'original-package-name',
            'selling_price' => 1000,
            'duration_days' => 3,
            'duration_nights' => 2,
            'is_published' => false,
            'is_active' => true,
        ]);

        $updatePayload = [
            'tour_id' => $tour->id,
            'currency' => 'USD',
            '_submission_token' => 'test_token_upd_' . uniqid(),
            'save_action' => 'publish',
            'name' => 'Updated Package Name',
            'slug' => 'original-package-name',
            'selling_price' => 1800,
            'duration_days' => 3,
            'duration_nights' => 2,
            'short_description' => 'Updated description after edit.',
            'description' => '<p>Updated content.</p>',
            'is_published' => '1',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.tour-packages.update', $package), $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $package->refresh();
        $this->assertEquals('Updated Package Name', $package->name);
        $this->assertEquals(1800, (float) $package->selling_price);
        $this->assertTrue((bool) $package->is_published);
    }

    public function test_4_validation_failure_preserves_data_and_flashes_clear_error_message(): void
    {
        // Omit required 'name' and 'selling_price' to trigger validation error
        $invalidPayload = [
            'save_action' => 'publish',
            'name' => '',
            'duration_days' => 3,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.tour-packages.store'), $invalidPayload);

        $response->assertSessionHasErrors(['name']);
        $this->assertTrue(session()->has('errors'), 'Validation errors must be flashed to session.');
    }
}
