<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourPriceRangeAndArrivalDayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://twinasafaris.com']);
        $this->app['url']->forceRootUrl('https://twinasafaris.com');
        $this->app['url']->forceScheme('https');
    }

    protected function tearDown(): void
    {
        Setting::set('tour_enhancements_slugs', '');
        parent::tearDown();
    }

    public function test_opted_in_tour_uses_aggregate_offer_and_arrival_day_label(): void
    {
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Price Range Test Safari',
            'slug' => 'price-range-test',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'duration_nights' => 2,
            'price_note' => 'From US$1,185 per adult (up to US$1,925)',
            'is_published' => true,
            'accommodation_options' => [
                [
                    'id' => 'tier_1',
                    'name' => 'E1',
                    'price' => 1185,
                    'hotels' => ['day_0' => 'Hotel A', 'day_1' => 'Hotel A', 'day_2' => 'Lodge B', 'day_3' => 'None'],
                    'is_active' => true,
                    'is_default' => true,
                ],
                [
                    'id' => 'tier_2',
                    'name' => 'E2',
                    'price' => 1925,
                    'hotels' => ['day_0' => 'Hotel C', 'day_1' => 'Hotel C', 'day_2' => 'Lodge D', 'day_3' => 'None'],
                    'is_active' => true,
                    'is_default' => false,
                ],
            ],
        ]);

        Setting::set('tour_enhancements_slugs', $tour->slug);

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]));

        $response->assertOk();
        $response->assertSee('Arrival Day', false);
        $response->assertDontSee('Day 0 (Arrival)', false);
        $response->assertSee('per adult', false);

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', (string) $response->getContent(), $matches);

        $offer = null;
        foreach ($matches[1] as $json) {
            $data = json_decode(trim($json), true);
            $nodes = is_array($data) && array_is_list($data) ? $data : [$data];
            foreach ($nodes as $node) {
                if (($node['@type'] ?? null) === 'Product') {
                    $offer = $node['offers'] ?? null;
                }
            }
        }

        $this->assertNotNull($offer, 'Product schema is missing');
        $this->assertSame('AggregateOffer', $offer['@type']);
        $this->assertSame('USD', $offer['priceCurrency']);
        $this->assertSame('1185', $offer['lowPrice']);
        $this->assertSame('1925', $offer['highPrice']);
        $this->assertSame(2, $offer['offerCount']);
    }

    public function test_non_opted_in_tour_keeps_single_offer_and_legacy_label(): void
    {
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Single Price Safari',
            'slug' => 'single-price-test',
            'category_id' => $category->id,
            'price' => 900,
            'currency' => 'USD',
            'duration_days' => 3,
            'is_published' => true,
        ]);

        Setting::set('tour_enhancements_slugs', '');

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug]));

        $response->assertOk();
        $response->assertSee('per person', false);

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', (string) $response->getContent(), $matches);

        $offer = null;
        foreach ($matches[1] as $json) {
            $data = json_decode(trim($json), true);
            $nodes = is_array($data) && array_is_list($data) ? $data : [$data];
            foreach ($nodes as $node) {
                if (($node['@type'] ?? null) === 'Product') {
                    $offer = $node['offers'] ?? null;
                }
            }
        }

        $this->assertSame('Offer', $offer['@type'] ?? null);
    }
}
