<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FiveDaysNyerereMikumiUdzungwaSeeder extends Seeder
{
    public const SLUG = 'nyerere-mikumi-udzungwa-5-days';

    public function run(): void
    {
        $category = Category::where('slug', 'safari-tours')->first()
            ?? Category::where('name', 'like', '%Safari%')->first()
            ?? Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $destination = Destination::where('slug', 'nyerere-national-park')->first()
            ?? Destination::where('name', 'like', '%Nyerere%')->first()
            ?? Destination::create(['name' => 'Nyerere National Park', 'slug' => 'nyerere-national-park']);

        $tour = Tour::where('slug', self::SLUG)->first() ?? new Tour;

        $tour->fill([
            // ── Basic Info ──
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'slug' => self::SLUG,
            'title' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari',
            'tour_type' => 'Multi-day Safari',
            'tour_type_enum' => 'safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Five days in southern Tanzania that combine the vast Nyerere National Park, the floodplains of Mikumi and a forest hike in the Udzungwa Mountains.',
            'description' => "Nyerere National Park - formerly part of the Selous Game Reserve - is the largest protected area in Africa, a wilderness of rivers, lakes and miombo woodland. You spend two days there, game driving along the Rufiji River and looking for elephant, lion, buffalo and the park's famous wild dog population. Day three takes you north to Mikumi National Park, where the Mkata floodplain fills with elephants, buffalo, zebra and giraffe. You game drive in the afternoon and overnight near the park. Day four is the Udzungwa Mountains, a rainforest national park that rises steeply from the plains. You hike to the Sanje Waterfalls, a 170-metre cascade in the forest, and look for the park's endemic primates and birds. You return to Dar es Salaam on the final day. It is the best five-day safari for travellers who want wilderness and walking.",

            // ── Highlights ──
            'highlights' => [
                'Two days in Nyerere National Park, the largest protected area in Africa',
                'Game drives along the Rufiji River',
                'Wild dog, elephant, lion and buffalo sightings',
                "Mikumi's Mkata floodplain and its elephant herds",
                "Hike to the 170-metre Sanje Waterfalls in the Udzungwa Mountains",
                'Rainforest birds and endemic primates',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'A good mix of game drives and walking',
            ],

            // ── Pricing ──
            'price' => 0.00,
            'currency' => 'USD',
            'price_note' => 'Contact us for a quote',
            'price_basis' => 'base_price',
            'child_price' => null,
            'child_discount_percent' => 0.00,
            'group_discount' => null,
            'deposit_required_percent' => 30.00,
            'deposit_percent' => 30,
            'pricing_mode' => 'per_person',

            // ── Duration & Location ──
            'duration_days' => 5,
            'duration_nights' => 4,
            'nights' => 4,
            'duration_type' => 'multi_day',
            'destinations' => ['Nyerere National Park', 'Mikumi National Park', 'Udzungwa Mountains'],
            'region' => 'Pwani Region',
            'country' => 'Tanzania',
            'starts_in' => 'Dar es Salaam',
            'ends_in' => 'Dar es Salaam',
            'departure_location' => 'Dar es Salaam',
            'return_location' => 'Dar es Salaam',
            'location_name' => 'Nyerere NP • Mikumi NP • Udzungwa Mountains',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',

            // ── Experience ──
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Moderate',
            'difficulty' => 'moderate',
            'fitness_level' => 'moderate',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 6,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'pricing_type' => 'free', 'value' => 0],
                ['min_age' => 5, 'max_age' => 11, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 12, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 100],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => ['Game drive', 'Wildlife viewing', 'Photography', 'Birdwatching', 'Cultural visit', 'Hiking'],
            'best_time_to_go' => ['June', 'July', 'August', 'September', 'October'],

            // ── Itinerary ──
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Dar es Salaam to Nyerere National Park',
                    'route' => 'Dar es Salaam - Nyerere National Park',
                    'description' => 'Morning departure from Dar es Salaam and a five-hour drive (or short flight) to Nyerere National Park. Afternoon game drive along the Rufiji River before dinner and overnight at your camp.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Full day in Nyerere National Park',
                    'route' => 'Nyerere National Park - Rufiji River',
                    'description' => 'Morning and afternoon game drives along the river and its lakes. Look for elephant, lion, buffalo, hippo and wild dog, with a picnic lunch in the park.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Nyerere to Mikumi National Park',
                    'route' => 'Nyerere - Mikumi',
                    'description' => 'Morning game drive, then drive north to Mikumi National Park. Afternoon game drive on the Mkata floodplain before dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Mikumi to Udzungwa Mountains',
                    'route' => 'Mikumi - Udzungwa Mountains',
                    'description' => 'Drive to the Udzungwa Mountains and hike to the 170-metre Sanje Waterfalls through rainforest. Look for endemic primates and birds, then return to your lodge for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 5,
                    'title' => 'Udzungwa to Dar es Salaam',
                    'route' => 'Udzungwa - Dar es Salaam',
                    'description' => 'Morning at leisure or a short forest walk, then drive back to Dar es Salaam, arriving in the afternoon.',
                    'meals' => ['Breakfast', 'Lunch'],
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],

            // ── Meeting Point & Pickup ──
            'meeting_point' => 'Hotel lobby in Dar es Salaam / Arusha',
            'default_meeting_point_name' => 'Hotel pickup in Dar es Salaam / Arusha',
            'meeting_point_address' => 'Your hotel in Dar es Salaam, Tanzania',
            'meeting_point_latitude' => -6.7924,
            'meeting_point_longitude' => 39.2083,
            'meeting_point_google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-6.7924,39.2083',
            'pickup_included' => true,
            'airport_pickup' => true,
            'transport_included' => true,
            'transport_type' => '4x4 Toyota Land Cruiser with pop-up roof',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'designated_meeting_point'],
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Dar es Salaam / Arusha',
            'pickup_time_info' => 'Pickup at 06:30 for multi-day safaris',
            'dropoff_arrangements' => 'Drop-off at your hotel or airport in Dar es Salaam at the end of the tour',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before the pickup time. Your guide will call the front desk on arrival.',
            'pickup_locations' => ['Dar es Salaam', 'Arusha'],

            // ── Inclusions & Exclusions ──
            'inclusions' => [
                'Accommodation for 4 nights as per the selected tier',
                'All meals as listed in the day-by-day itinerary',
                'Private 4x4 Toyota Land Cruiser with pop-up roof, fuel and driver-guide',
                'All national park entry fees and crater service fees for the parks on the itinerary',
                'Drinking water in the vehicle throughout the safari',
                'Professional English-speaking safari guide',
                'Hotel pickup and drop-off in Arusha or Dar es Salaam',
                'Government taxes and levies on the services listed above',
            ],
            'exclusions' => [
                'International flights and domestic flights unless stated',
                'Tanzania visa fees and travel insurance',
                'Tips for the guide and camp staff',
                'Personal items, laundry, telephone and drinks',
                'Optional activities and extras not listed in the itinerary',
                'Accommodation before and after the safari',
                'Airport transfers unless arranged as an add-on',
            ],
            'what_to_bring' => [
                'Binoculars (8x42 or 10x42 are ideal)',
                'Camera with a zoom lens and spare batteries',
                'Sun hat, sunglasses and high-factor sunscreen',
                'Neutral-coloured clothing - avoid bright blue and black',
                'Warm fleece or jacket for early mornings and the crater rim',
                'Light rain jacket in the wet season (November to April)',
                'Insect repellent and long sleeves for the evenings',
                'Reusable water bottle and a small day pack',
            ],
            'good_to_know' => [
                'The safari starts early - most departures leave Arusha between 6am and 8am.',
                'Driving distances in Tanzania are long; the itinerary shows the approximate route each day.',
                'Park gates close at 6pm, so game drives are timed to be back at camp before dusk.',
                'Mobile coverage is limited inside the parks; most camps have Wi-Fi in the main area.',
                'The crater rim and Ndutu can be cold at night - bring a warm layer.',
                'Tipping is customary but not compulsory; USD 10-20 per guest per day for the guide is typical.',
            ],
            'what_to_pack' => [
                'Passport, visa and travel insurance documents',
                'Yellow fever certificate if arriving from an endemic country',
                'Malaria prophylaxis and personal medication',
                'Power bank and a universal adapter (UK three-pin)',
                'Small amount of US dollars in cash for tips and extras',
                'Comfortable walking shoes',
            ],
            'visa_and_health' => [
                'Most visitors need a Tanzanian visa; apply online through the official e-visa portal before travel.',
                'A yellow fever certificate is required if you arrive from a country with a risk of transmission.',
                'Malaria is present in all the parks on this itinerary - consult your doctor about prophylaxis.',
                'Drink bottled or filtered water only; the water provided in the vehicle is safe.',
                'Travel insurance covering medical evacuation is strongly recommended.',
                'The nearest hospitals are in Arusha and Moshi; camps have basic first-aid kits.',
            ],

            // ── Optional Extras ──
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 0, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 0, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 0, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 0, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 0, 'description' => 'Quoted on request.'],
            ],

            // ── FAQs ──
            'faqs' => [
                ['question' => 'How do I get to Nyerere National Park?', 'answer' => "From Dar es Salaam it is about five hours by road, or a short flight to the park's airstrip. We can arrange either."],
                ['question' => 'Is the Udzungwa hike difficult?', 'answer' => 'The hike to Sanje Waterfalls is about three to four hours return, with some steep sections. It is suitable for anyone with reasonable fitness.'],
                ['question' => 'Will I see wild dogs?', 'answer' => 'Nyerere is one of the best places in Tanzania for African wild dog, but sightings are never guaranteed.'],
                ['question' => 'What is the accommodation like?', 'answer' => 'Tented camps and lodges in and around the parks. We will confirm the properties when you book.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about six years old, because of the hike.'],
                ['question' => 'What is the best time to go?', 'answer' => 'June to October for the dry season. The Udzungwa forest is green and beautiful after the rains.'],
                ['question' => 'What should I bring?', 'answer' => 'Walking shoes, a rain jacket, insect repellent, binoculars and a camera.'],
                ['question' => 'What is included?', 'answer' => 'Four nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park entry fees, the Udzungwa hike and drinking water. Flights, tips and personal items are extra.'],
            ],

            // ── Availability ──
            'departure_type' => 'every_day',
            'spots_per_departure' => 6,
            'available_from' => '2026-01-01',
            'available_until' => '2027-12-31',
            'dates_not_available' => [],
            'seasonal_tag' => 'Year-round',
            'seasonal_pricing' => ['High season (June-October, December) and green season (November, March-May) rates apply. Ask for a quote for your dates.'],
            'booking_deadline_days' => 7,
            'availability_notes' => 'Departures are available daily, subject to lodge availability. Book at least 7 days ahead in high season.',
            'capacity_per_day' => 6,
            'cutoff_hours' => 24,
            'confirmation_mode' => 'manual',

            // ── Marketing ──
            'category_label' => 'Safari Tours',
            'feature_on_home' => false,
            'promo_line' => 'Five days in the south - Nyerere, Mikumi and the Udzungwa Mountains',
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'customer_quote' => 'The Udzungwa hike was a real highlight - waterfalls, forest and views over the plains.',
            'customer_quote_author' => 'Samuel T., Dar es Salaam',
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 28,

            // ── SEO & Social ──
            'meta_title' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari',
            'meta_description' => '5-day southern Tanzania safari: Nyerere National Park, Mikumi and a hike in the Udzungwa Mountains. Private 4x4. Request a quote.',
            'meta_keywords' => '5 days Nyerere Mikumi Udzungwa safari, Nyerere National Park safari, Mikumi safari, Udzungwa Mountains hike, southern Tanzania safari',
            'canonical_url' => 'https://twinasafaris.com/tours/nyerere-mikumi-udzungwa-5-days',
            'robots_indexing' => 'index, follow',
            'og_title' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari',
            'og_description' => '5-day southern Tanzania safari: Nyerere National Park, Mikumi and a hike in the Udzungwa Mountains. Private 4x4. Request a quote.',
            'og_image' => 'images/banners/hero_fallback.webp',
            'focus_keyword' => '5 days Nyerere Mikumi Udzungwa safari',
            'seo_title' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari',
            'seo_description' => '5-day southern Tanzania safari: Nyerere National Park, Mikumi and a hike in the Udzungwa Mountains. Private 4x4. Request a quote.',
            'seo_focus_keyword' => '5 days Nyerere Mikumi Udzungwa safari',
            'seo_secondary_keywords' => ['Nyerere National Park safari', 'Mikumi safari', 'Udzungwa Mountains hike', 'southern Tanzania safari'],
            'seo_slug' => self::SLUG,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/nyerere-mikumi-udzungwa-5-days',
            'seo_featured_image' => 'images/banners/hero_fallback.webp',
            'seo_image_alt_text' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari - Twina Safaris',
            'twitter_title' => '5 Days Nyerere, Mikumi & Udzungwa Mountains Safari',
            'twitter_description' => '5-day southern Tanzania safari: Nyerere National Park, Mikumi and a hike in the Udzungwa Mountains. Private 4x4. Request a quote.',
            'twitter_image' => 'images/banners/hero_fallback.webp',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'schema_product' => true,
            'schema_offer' => true,
            'schema_tourist_trip' => true,
            'schema_breadcrumb' => true,
            'schema_faq' => true,
            'schema_organization' => true,

            // ── Logistics & Policies ──
            'special_notes' => 'Faili la price options halina bei kwa safari hii. Tafadhali wasiliana nasi kwa nukuu ya sasa. Safari inaweza kuanza Dar es Salaam.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'emergency_contact' => ['company' => 'Twina Safaris', 'phone' => '+255 795 482 197', 'email' => 'twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 28. No price in the source file - quote required.',
        ]);

        $tour->save();

        // ── Route Stops ──
        $tour->routeStops()->delete();
        $routeStops = [
            ['title' => 'Dar es Salaam', 'description' => 'Pickup point', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => -6.7924, 'longitude' => 39.2083, 'sort_order' => 1, 'is_visible' => true],
            ['title' => 'Nyerere National Park', 'description' => 'Rufiji River game drive & boat safari', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => -7.7500, 'longitude' => 37.9000, 'sort_order' => 2, 'is_visible' => true],
            ['title' => 'Mikumi National Park', 'description' => 'Mkata floodplain game drive', 'day_number' => 3, 'stop_type' => 'park', 'latitude' => -7.4000, 'longitude' => 37.1333, 'sort_order' => 3, 'is_visible' => true],
            ['title' => 'Udzungwa Mountains', 'description' => 'Rainforest hike to Sanje Waterfalls', 'day_number' => 4, 'stop_type' => 'activity', 'latitude' => -7.8000, 'longitude' => 36.8500, 'sort_order' => 4, 'is_visible' => true],
        ];

        foreach ($routeStops as $stop) {
            $tour->routeStops()->create($stop);
        }

        // ── Child TourPackage Sync ──
        if (Schema::hasTable('tour_packages')) {
            TourPackage::updateOrCreate(
                ['slug' => self::SLUG],
                [
                    'tour_id' => $tour->id,
                    'name' => $tour->title,
                    'tagline' => 'Nyerere, Mikumi & Udzungwa Mountains Safari',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'safari',
                    'duration_days' => 5,
                    'duration_nights' => 4,
                    'start_location' => 'Dar es Salaam, Tanzania',
                    'end_location' => 'Dar es Salaam, Tanzania',
                    'selling_price' => 0.00,
                    'currency' => 'USD',
                    'is_published' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
