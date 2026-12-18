<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\TwoDaysSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoDaysPackagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_days_safari_packages_seed_as_drafts_and_are_editable(): void
    {
        $this->seed(TwoDaysSeeder::class);

        // 1. Arusha to Tarangire 2 Days Package
        $tour1 = Tour::where('slug', 'arusha-tarangire-2-days')->firstOrFail();
        $this->assertFalse((bool) $tour1->is_published, 'Must be draft per instruction');
        $this->assertEquals('2 Days Arusha to Tarangire National Park Safari', $tour1->title);
        $this->assertEquals(0.00, (float) $tour1->price);
        $this->assertEquals('Contact us for a quote', $tour1->price_note);
        $this->assertEquals(2, $tour1->duration_days);
        $this->assertCount(2, $tour1->itinerary);
        $this->assertCount(8, $tour1->faqs);

        // 2. Lake Manyara & Ngorongoro 2 Days Package
        $tour2 = Tour::where('slug', 'manyara-ngorongoro-2-days')->firstOrFail();
        $this->assertFalse((bool) $tour2->is_published, 'Must be draft per instruction');
        $this->assertEquals('2 Days Lake Manyara & Ngorongoro Crater Safari', $tour2->title);
        $this->assertEquals(860.00, (float) $tour2->price);
        $this->assertEquals(2, $tour2->duration_days);
        $this->assertCount(2, $tour2->itinerary);
        $this->assertCount(5, $tour2->accommodation_options);
        $this->assertCount(8, $tour2->faqs);

        // 3. Tarangire & Lake Manyara 2 Days Package
        $tour3 = Tour::where('slug', 'tarangire-manyara-2-days')->firstOrFail();
        $this->assertFalse((bool) $tour3->is_published, 'Must be draft per instruction');
        $this->assertEquals('2 Days Tarangire & Lake Manyara Safari', $tour3->title);
        $this->assertEquals(657.00, (float) $tour3->price);
        $this->assertEquals(2, $tour3->duration_days);
        $this->assertCount(2, $tour3->itinerary);
        $this->assertCount(5, $tour3->accommodation_options);
        $this->assertCount(8, $tour3->faqs);

        // 4. Tarangire & Ngorongoro Crater 2 Days Package
        $tour4 = Tour::where('slug', 'tarangire-ngorongoro-2-days')->firstOrFail();
        $this->assertFalse((bool) $tour4->is_published, 'Must be draft per instruction');
        $this->assertEquals('2 Days Tarangire & Ngorongoro Crater Safari', $tour4->title);
        $this->assertEquals(0.00, (float) $tour4->price);
        $this->assertEquals('Contact us for a quote', $tour4->price_note);
        $this->assertEquals(2, $tour4->duration_days);
        $this->assertCount(2, $tour4->itinerary);
        $this->assertCount(8, $tour4->faqs);

        // 5. Mikumi National Park 2 Days Package
        $tour5 = Tour::where('slug', 'mikumi-2-days')->firstOrFail();
        $this->assertFalse((bool) $tour5->is_published, 'Must be draft per instruction');
        $this->assertEquals('2 Days Mikumi National Park Safari', $tour5->title);
        $this->assertEquals(0.00, (float) $tour5->price);
        $this->assertEquals('Contact us for a quote', $tour5->price_note);
        $this->assertEquals(2, $tour5->duration_days);
        $this->assertCount(2, $tour5->itinerary);
        $this->assertCount(8, $tour5->faqs);

        // Verify Admin can open and edit all 5 packages cleanly
        $admin = User::factory()->create(['is_admin' => true]);

        $response1 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour1));
        $response1->assertOk();
        $response1->assertSee('2 Days Arusha to Tarangire National Park Safari', false);

        $response2 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour2));
        $response2->assertOk();
        $response2->assertSee('2 Days Lake Manyara &amp; Ngorongoro Crater Safari', false);

        $response3 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour3));
        $response3->assertOk();
        $response3->assertSee('2 Days Tarangire &amp; Lake Manyara Safari', false);

        $response4 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour4));
        $response4->assertOk();
        $response4->assertSee('2 Days Tarangire &amp; Ngorongoro Crater Safari', false);

        $response5 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour5));
        $response5->assertOk();
        $response5->assertSee('2 Days Mikumi National Park Safari', false);

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour5), [
            'title' => '2 Days Mikumi National Park Safari (Updated)',
            'price' => '0',
            'duration_days' => '2',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('2 Days Mikumi National Park Safari (Updated)', $tour5->fresh()->title);
    }
}
