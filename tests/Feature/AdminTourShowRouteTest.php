<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTourShowRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_visiting_show_route_redirects_to_edit_form_without_500_error(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $tour = Tour::create([
            'title' => '3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari',
            'slug' => '3-days-serengeti-ngorongoro-honeymoon-safari',
            'price' => 1672.00,
            'duration_days' => 3,
            'is_published' => false,
        ]);

        // Accessing GET /admin/tours/{slug} directly must redirect to edit form cleanly
        $response = $this->actingAs($admin)->get('/admin/tours/' . $tour->slug);
        $response->assertRedirect(route('admin.tours.edit', $tour));

        // Following the redirect must return 200 OK with the edit form
        $followResponse = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));
        $followResponse->assertOk();
        $followResponse->assertSee('3 Days Serengeti &amp; Ngorongoro Crater Tanzania Honeymoon Safari', false);
    }
}
