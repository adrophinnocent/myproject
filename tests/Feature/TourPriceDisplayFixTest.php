<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TourPriceDisplayFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_tour_with_no_accommodation_options_displays_base_price_and_never_zero_dollars(): void
    {
        $category = Category::create(['name' => 'Luxury Safaris', 'slug' => 'luxury-safaris-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Luxury Honeymoon Safari Packages in Tanzania & Zanzibar',
            'slug' => 'luxury-honeymoon-safari-packages-in-tanzania-zanzibar',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 3200.00,
            'duration_days' => 7,
            'accommodation_options' => [], // Empty options
            'is_published' => true,
        ]);

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]));

        $response->assertOk();
        $response->assertSee('$3,200');
        $response->assertDontSee('$0.00');
    }

    public function test_tour_with_active_accommodation_tiers_displays_tier_price(): void
    {
        $category = Category::create(['name' => 'Safaris', 'slug' => 'safaris-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Ngorongoro', 'slug' => 'ngorongoro-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Comfort Ngorongoro Safari',
            'slug' => 'comfort-ngorongoro-safari-'.Str::lower(Str::random(6)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 2000.00,
            'duration_days' => 4,
            'accommodation_options' => [
                [
                    'id' => 'comfort-tier',
                    'name' => 'Comfort',
                    'price' => 1800.00,
                    'is_active' => true,
                    'is_default' => true,
                ],
                [
                    'id' => 'premium-tier',
                    'name' => 'Premium',
                    'price' => 2400.00,
                    'is_active' => true,
                ],
            ],
            'is_published' => true,
        ]);

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]));

        $response->assertOk();
        $response->assertSee('$1,800');
        $response->assertDontSee('$0.00');
    }

    public function test_tour_with_zero_tier_price_falls_back_to_base_price(): void
    {
        $category = Category::create(['name' => 'Safaris', 'slug' => 'safaris-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Tarangire', 'slug' => 'tarangire-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Tarangire Day Safari',
            'slug' => 'tarangire-day-safari-'.Str::lower(Str::random(6)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1200.00,
            'duration_days' => 2,
            'accommodation_options' => [
                [
                    'id' => 'invalid-tier',
                    'name' => 'Standard',
                    'price' => 0, // Unset or 0 tier price
                    'is_active' => true,
                    'is_default' => true,
                ],
            ],
            'is_published' => true,
        ]);

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]));

        $response->assertOk();
        $response->assertSee('$1,200');
        $response->assertDontSee('$0.00');
    }
}
