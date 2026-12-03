<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\PackageItineraryDay;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\TourPackageTranslation;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourPackageInheritanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $this->app->setLocale('en');

        parent::tearDown();
    }

    public function test_package_inherits_blank_content_pricing_and_images_from_tour(): void
    {
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Inherited Package',
        ]);

        $this->assertSame('Tour description', $package->getDescription());
        $this->assertSame('Tour short description', $package->getShortDescription());
        $this->assertSame(2000.0, $package->getPrice());
        $this->assertSame('USD', $package->getCurrency());
        $this->assertSame(1500.0, $package->getChildPrice());
        $this->assertSame(5, $package->getDurationDays());
        $this->assertSame(4, $package->getDurationNights());
        $this->assertSame(2, $package->getGroupSizeMin());
        $this->assertSame(8, $package->getGroupSizeMax());
        $this->assertSame(10, $package->getMinAge());
        $this->assertSame(70, $package->getMaxAge());
        $this->assertSame('Arusha', $package->getStartLocation());
        $this->assertSame('Lodge', $package->getAccommodationSummary());
        $this->assertSame(['English', 'Swahili'], $package->getLanguages());
        $this->assertSame(['Park fees', 'Guide'], $package->getInclusions());
        $this->assertSame(['Tips'], $package->getExclusions());
        $this->assertSame(['Big Five'], $package->getHighlights());
        $this->assertSame(['Camera'], $package->getWhatToBring());
        $this->assertSame(['Visa required'], $package->getGoodToKnow());
        $this->assertCount(1, $package->getFaqs());
        $this->assertSame(['Airport'], $package->getPickupLocations());
        $this->assertSame(['tours/hero.jpg'], $package->getImages());
        $this->assertSame('Tour SEO', $package->getMetaTitle());
        $this->assertSame('Tour SEO description', $package->getMetaDescription());
        $this->assertSame('serengeti, safari', $package->getMetaKeywords());
        $this->assertSame(14, $package->getBookingDeadlineDays());
        $this->assertSame('Price per person', $package->getPriceNote());

        $itinerary = $package->getItinerary();

        $this->assertCount(2, $itinerary);
        $this->assertSame(1, $itinerary[0]['day_number']);
        $this->assertSame('Arrival', $itinerary[0]['title']);
        $this->assertSame('Serengeti Safari Lodge', $itinerary[0]['accommodation']);
        $this->assertSame(['Game drive', 'Picnic'], $itinerary[1]['activities']);
        $this->assertFalse($package->is_published);
    }

    public function test_public_package_page_renders_the_comfort_level_without_error(): void
    {
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Classic Serengeti Package',
            'slug' => 'classic-serengeti-package',
            'comfort_level' => 'mid-range',
            'selling_price' => 2500,
            'is_published' => true,
            'is_active' => true,
        ]);

        $response = $this->get('/tours/tour/'.$tour->slug.'/packages/'.$package->slug.'.html');

        $response->assertOk();
        $response->assertSee('Classic Serengeti Package');
        $response->assertSee('Mid-range');
    }

    public function test_package_overrides_content_and_overlays_matching_itinerary_days(): void
    {
        $tour = $this->createTour();

        $lodge = Accommodation::create([
            'name' => 'Package Luxury Lodge',
            'type' => 'lodge',
            'category_level' => 'luxury',
        ]);

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Luxury Package',
            'description' => 'Package description',
            'inclusions' => ['Package inclusion'],
            'selling_price' => 3500,
            'child_price' => 2100,
            'currency' => 'EUR',
            'duration_days' => 4,
            'start_location' => 'Moshi',
            'accommodation_summary' => 'Luxury lodges',
            'cover_image' => 'packages/cover.jpg',
            'meta_title' => 'Package SEO',
        ]);

        PackageItineraryDay::create([
            'tour_package_id' => $package->id,
            'day_number' => 1,
            'title' => 'Custom arrival day',
            'accommodation_id' => $lodge->id,
        ]);

        $package->refresh();

        $this->assertSame('Package description', $package->getDescription());
        $this->assertSame(['Package inclusion'], $package->getInclusions());
        $this->assertSame(3500.0, $package->getPrice());
        $this->assertSame(2100.0, $package->getChildPrice());
        $this->assertSame('EUR', $package->getCurrency());
        $this->assertSame(4, $package->getDurationDays());
        $this->assertSame('Moshi', $package->getStartLocation());
        $this->assertSame('Luxury lodges', $package->getAccommodationSummary());
        $this->assertSame(['packages/cover.jpg'], $package->getImages());
        $this->assertSame('Package SEO', $package->getMetaTitle());

        $itinerary = $package->getItinerary();

        $this->assertCount(2, $itinerary);
        $this->assertSame('Custom arrival day', $itinerary[0]['title']);
        // The day description was not overridden, so it comes from the tour.
        $this->assertSame('Arrive and meet the guide', $itinerary[0]['description']);
        $this->assertSame('Package Luxury Lodge', $itinerary[0]['accommodation']);
        // Day 2 only exists on the tour, so it is inherited unchanged.
        $this->assertSame('Full day game drive', $itinerary[1]['title']);
    }

    public function test_swahili_translation_overrides_english_and_falls_back_per_field(): void
    {
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'English package',
            'description' => 'English package description',
            'inclusions' => ['English inclusion'],
            'selling_price' => 1000,
            'currency' => 'USD',
        ]);

        TourPackageTranslation::create([
            'tour_package_id' => $package->id,
            'locale' => 'sw',
            'name' => 'Kifurushi cha Kiswahili',
            'description' => 'Maelezo ya kifurushi kwa Kiswahili',
        ]);

        $this->app->setLocale('sw');

        $package = $package->fresh();

        $this->assertSame('Kifurushi cha Kiswahili', $package->translate('name'));
        $this->assertSame('Maelezo ya kifurushi kwa Kiswahili', $package->getDescription());
        // No Swahili inclusions exist, so the English package value is used.
        $this->assertSame(['English inclusion'], $package->getInclusions());
    }

    public function test_private_costs_and_internal_notes_are_hidden_from_serialization(): void
    {
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Private Cost Package',
            'supplier_hotel_cost' => 500,
            'park_fees_cost' => 100,
            'transport_cost' => 50,
            'guide_cost' => 25,
            'meals_cost' => 20,
            'transfers_cost' => 10,
            'other_costs' => 5,
            'internal_notes' => 'Do not show this to guests',
        ]);

        $array = $package->fresh()->toArray();

        $this->assertArrayNotHasKey('supplier_hotel_cost', $array);
        $this->assertArrayNotHasKey('park_fees_cost', $array);
        $this->assertArrayNotHasKey('internal_notes', $array);
        $this->assertEquals(710.0, $package->total_internal_cost);
    }

    public function test_package_slug_is_only_unique_inside_its_parent_tour(): void
    {
        $tourA = $this->createTour();
        $tourB = Tour::create([
            'title' => 'Second Tour',
            'slug' => 'second-tour',
            'price' => 1500,
            'duration_days' => 3,
        ]);

        TourPackage::create([
            'tour_id' => $tourA->id,
            'name' => 'Shared Slug A',
            'slug' => 'shared-package',
        ]);

        $packageB = TourPackage::create([
            'tour_id' => $tourB->id,
            'name' => 'Shared Slug B',
            'slug' => 'shared-package',
        ]);

        $this->assertSame('shared-package', $packageB->slug);

        $this->expectException(QueryException::class);

        TourPackage::create([
            'tour_id' => $tourA->id,
            'name' => 'Duplicate In Parent',
            'slug' => 'shared-package',
        ]);
    }

    private function createTour(): Tour
    {
        return Tour::create([
            'title' => 'Serengeti Safari',
            'slug' => 'serengeti-safari',
            'short_description' => 'Tour short description',
            'description' => 'Tour description',
            'price' => 2000,
            'child_price' => 1500,
            'currency' => 'USD',
            'duration_days' => 5,
            'duration_nights' => 4,
            'group_size_min' => 2,
            'group_size_max' => 8,
            'min_age' => 10,
            'max_age' => 70,
            'departure_location' => 'Arusha',
            'accommodation_type' => 'Lodge',
            'itinerary' => [
                [
                    'title' => 'Arrival',
                    'description' => 'Arrive and meet the guide',
                    'accommodation' => 'Serengeti Safari Lodge',
                    'meals' => 'Breakfast, Lunch, Dinner',
                ],
                [
                    'title' => 'Full day game drive',
                    'description' => 'Explore the park from sunrise to sunset',
                    'activities' => 'Game drive, Picnic',
                ],
            ],
            'inclusions' => ['Park fees', 'Guide'],
            'exclusions' => ['Tips'],
            'highlights' => ['Big Five'],
            'what_to_bring' => ['Camera'],
            'good_to_know' => ['Visa required'],
            'faqs' => [['question' => 'Is airport pickup included?', 'answer' => 'Yes']],
            'pickup_locations' => ['Airport'],
            'languages_offered' => ['English', 'Swahili'],
            'featured_image' => 'tours/hero.jpg',
            'meta_title' => 'Tour SEO',
            'meta_description' => 'Tour SEO description',
            'meta_keywords' => 'serengeti, safari',
            'booking_deadline_days' => 14,
            'deposit_percent' => 20,
            'price_note' => 'Price per person',
            'is_published' => true,
        ]);
    }
}
