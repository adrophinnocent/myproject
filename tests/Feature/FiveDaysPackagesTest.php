<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\FiveDaysSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiveDaysPackagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_five_days_safari_packages_seed_as_drafts_and_are_editable(): void
    {
        $this->seed(FiveDaysSeeder::class);

        // 1. Arusha, Manyara, Serengeti & Ngorongoro 5 Days
        $tour1 = Tour::where('slug', 'arusha-manyara-serengeti-ngorongoro-5-days')->firstOrFail();
        $this->assertFalse((bool) $tour1->is_published, 'Must be draft per instruction');
        $this->assertEquals('5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari', $tour1->title);
        $this->assertEquals(0.00, (float) $tour1->price);
        $this->assertEquals('Contact us for a quote', $tour1->price_note);
        $this->assertEquals(5, $tour1->duration_days);
        $this->assertEquals(4, $tour1->duration_nights);
        $this->assertCount(5, $tour1->itinerary);
        $this->assertCount(8, $tour1->faqs);

        // 2. Arusha, Tarangire, Serengeti & Ngorongoro 5 Days
        $tour2 = Tour::where('slug', 'arusha-tarangire-serengeti-ngorongoro-5-days')->firstOrFail();
        $this->assertFalse((bool) $tour2->is_published, 'Must be draft per instruction');
        $this->assertEquals('5 Days Arusha, Tarangire, Serengeti & Ngorongoro Crater Safari', $tour2->title);
        $this->assertEquals(0.00, (float) $tour2->price);
        $this->assertEquals('Contact us for a quote', $tour2->price_note);
        $this->assertEquals(5, $tour2->duration_days);
        $this->assertEquals(4, $tour2->duration_nights);
        $this->assertCount(5, $tour2->itinerary);
        $this->assertCount(8, $tour2->faqs);

        // 3. Tarangire, Serengeti, Ngorongoro Crater & Manyara 5 Days
        $tour3 = Tour::where('slug', 'tarangire-serengeti-ngorongoro-manyara-5-days')->firstOrFail();
        $this->assertFalse((bool) $tour3->is_published, 'Must be draft per instruction');
        $this->assertEquals('5 Days Tarangire, Serengeti, Ngorongoro Crater & Manyara Safari', $tour3->title);
        $this->assertEquals(0.00, (float) $tour3->price);
        $this->assertEquals('Contact us for a quote', $tour3->price_note);
        $this->assertEquals(5, $tour3->duration_days);
        $this->assertEquals(4, $tour3->duration_nights);
        $this->assertCount(5, $tour3->itinerary);
        $this->assertCount(8, $tour3->faqs);

        // Verify Admin can open and edit all 3 packages cleanly
        $admin = User::factory()->create(['is_admin' => true]);

        $response1 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour1));
        $response1->assertOk();
        $response1->assertSee('5 Days Arusha, Lake Manyara, Serengeti &amp; Ngorongoro Safari', false);

        $response2 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour2));
        $response2->assertOk();
        $response2->assertSee('5 Days Arusha, Tarangire, Serengeti &amp; Ngorongoro Crater Safari', false);

        $response3 = $this->actingAs($admin)->get(route('admin.tours.edit', $tour3));
        $response3->assertOk();
        $response3->assertSee('5 Days Tarangire, Serengeti, Ngorongoro Crater &amp; Manyara Safari', false);

        // Verify Admin can save updates cleanly and redirect to List page
        $updateResponse = $this->actingAs($admin)->put(route('admin.tours.update', $tour3), [
            'title' => '5 Days Tarangire, Serengeti, Ngorongoro Crater & Manyara Safari (Updated)',
            'price' => '0',
            'duration_days' => '5',
            'save_action' => 'draft',
        ]);

        $updateResponse->assertRedirect(route('admin.tours.index'));
        $updateResponse->assertSessionHas('success', 'Successful!');
        $this->assertEquals('5 Days Tarangire, Serengeti, Ngorongoro Crater & Manyara Safari (Updated)', $tour3->fresh()->title);
    }
}
