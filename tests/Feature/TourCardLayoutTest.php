<?php

namespace Tests\Feature;

use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourCardLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://twinasafaris.com']);
        $this->app['url']->forceRootUrl('https://twinasafaris.com');
        $this->app['url']->forceScheme('https');
    }

    public function test_tours_index_renders_exact_3_column_tour_card_layout(): void
    {
        Tour::create([
            'title' => 'Marvelous 5-days Serengeti National Park To Ngorongoro Crater',
            'slug' => 'marvelous-5-days-serengeti-safari',
            'short_description' => 'Explore the Serengeti and Ngorongoro Crater.',
            'price' => 1000,
            'duration_days' => 5,
            'duration_nights' => 4,
            'is_published' => true,
            'departure_location' => 'Moshi',
            'return_location' => 'Moshi',
        ]);

        $response = $this->get('/tours');

        $response->assertStatus(200);
        $response->assertSee('tour-card-item');
        $response->assertSee('tour-card-media');
        $response->assertSee('tour-card-info');
        $response->assertSee('tour-card-pricing');
        $response->assertSee('Marvelous 5-days Serengeti National Park To Ngorongoro Crater');
        $response->assertSee('$1,000');
        $response->assertSee('View Tour');
        $response->assertSee('Download Brochure');
        $response->assertDontSee('Sign up to unlock savings');
    }
}
