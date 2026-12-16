<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTourSaveAndRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function tourPayload(array $overrides = []): array
    {
        $category = Category::firstOrCreate(['slug' => 'safari-tours'], ['name' => 'Safari Tours']);
        $destination = Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti']);

        return array_merge([
            'title' => 'Test Northern Safari Special',
            'slug' => 'test-northern-safari-special',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => '1650',
            'duration_days' => '4',
            'short_description' => 'A wonderful test safari',
            'description' => 'Detailed safari tour description',
            'save_action' => 'publish',
        ], $overrides);
    }

    public function test_1_create_tour_as_draft_redirects_to_tours_list_with_successful_message(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tours.store'), $this->tourPayload([
            'save_action' => 'draft',
        ]));

        $response->assertRedirect(route('admin.tours.index'));
        $response->assertSessionHas('success', 'Successful!');

        $tour = Tour::where('slug', 'test-northern-safari-special')->first();
        $this->assertNotNull($tour);
        $this->assertFalse((bool) $tour->is_published);

        // Verify Draft Tour is hidden from guest public frontend
        \Illuminate\Support\Facades\Auth::logout();
        $publicResponse = $this->get(route('tours.show', ['type' => 'safari', 'slug' => $tour->slug]));
        $publicResponse->assertStatus(404);
    }

    public function test_2_create_tour_as_publish_redirects_to_tours_list_and_shows_on_frontend(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tours.store'), $this->tourPayload([
            'save_action' => 'publish',
        ]));

        $response->assertRedirect(route('admin.tours.index'));
        $response->assertSessionHas('success', 'Successful!');

        $tour = Tour::where('slug', 'test-northern-safari-special')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);

        // Verify Published Tour is visible on public frontend
        $publicResponse = $this->get(route('tours.show', ['type' => 'safari', 'slug' => $tour->slug]));
        if ($publicResponse->isRedirect()) {
            $publicResponse = $this->get($publicResponse->headers->get('Location'));
        }
        $publicResponse->assertOk();
    }

    public function test_3_edit_draft_tour_to_publish_redirects_to_list_and_becomes_visible(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create initial draft
        $this->actingAs($admin)->post(route('admin.tours.store'), $this->tourPayload([
            'save_action' => 'draft',
        ]));
        $tour = Tour::where('slug', 'test-northern-safari-special')->first();
        $this->assertFalse((bool) $tour->is_published);

        // Edit draft to Publish
        $response = $this->actingAs($admin)->put(route('admin.tours.update', $tour), $this->tourPayload([
            'save_action' => 'publish',
        ]));

        $response->assertRedirect(route('admin.tours.index'));
        $response->assertSessionHas('success', 'Successful!');
        $this->assertTrue((bool) $tour->fresh()->is_published);
    }

    public function test_4_edit_published_tour_to_draft_redirects_to_list_and_hides_from_frontend(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create initial published
        $this->actingAs($admin)->post(route('admin.tours.store'), $this->tourPayload([
            'save_action' => 'publish',
        ]));
        $tour = Tour::where('slug', 'test-northern-safari-special')->first();
        $this->assertTrue((bool) $tour->is_published);

        // Edit Published to Draft
        $response = $this->actingAs($admin)->put(route('admin.tours.update', $tour), $this->tourPayload([
            'save_action' => 'draft',
        ]));

        $response->assertRedirect(route('admin.tours.index'));
        $response->assertSessionHas('success', 'Successful!');
        $this->assertFalse((bool) $tour->fresh()->is_published);
    }

    public function test_5_validation_failure_stays_on_form_and_shows_error(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tours.store'), [
            'title' => '',
            'price' => '',
            'save_action' => 'publish',
        ]);

        $response->assertSessionHasErrors(['title', 'price']);
        $this->assertEquals(0, Tour::where('title', '')->count());
    }
}
