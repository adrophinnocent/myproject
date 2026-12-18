<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FiveDaysSerengetiNgorongoroTarangireSeeder extends Seeder
{
    public const SLUG = 'serengeti-ngorongoro-tarangire-5-days';

    public function run(): void
    {
        $category = Category::where('slug', 'safari-tours')->first()
            ?? Category::where('name', 'like', '%Safari%')->first()
            ?? Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $destination = Destination::where('slug', 'serengeti-national-park')->first()
            ?? Destination::where('name', 'like', '%Serengeti%')->first()
            ?? Destination::create(['name' => 'Serengeti National Park', 'slug' => 'serengeti-national-park']);

        $tour = Tour::where('slug', self::SLUG)->first() ?? new Tour;

        $tour->fill([
            // ── Basic Info ──
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'slug' => self::SLUG,
            'title' => '5 Days Tour to Serengeti, Ngorongoro & Tarangire',
            'tour_type' => 'Multi-day Safari',
            'tour_type_enum' => 'safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Five days that put the Serengeti first - two full days on the plains, then the Ngorongoro Crater and Tarangire\'s elephant herds.',
            'description' => 'You leave Arusha early and drive west through the Ngorongoro Conservation Area, arriving on the Serengeti plains in the afternoon for a first game drive before sunset. Days two and three are full days in the park, working the Seronera valley, the kopjes and the rivers. Day four is the Ngorongoro Crater, with an early descent and a morning on the crater floor before returning to Karatu. The final day is Tarangire National Park, where elephants gather along the river and baobabs stand in the grassland, before the drive back to Arusha. It is a five-day circuit that gives the Serengeti the most time, and it is the itinerary we recommend for travellers who have already seen the crater and want to go deeper into the plains.',

            // ── Highlights ──
            'highlights' => [
                'Two full days of game drives in Serengeti National Park',
                'Morning on the floor of Ngorongoro Crater',
                'Elephant herds and baobabs in Tarangire',
                'Time to go further afield in the Serengeti',
                'In-park Serengeti camps on the E1-E3 tiers',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'Best five-day itinerary for repeat visitors',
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
            'destinations' => ['Serengeti National Park', 'Ngorongoro Crater', 'Tarangire'],
            'region' => 'Mara Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Serengeti • Ngorongoro Crater • Tarangire',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',

            // ── Experience ──
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Easy',
            'difficulty' => 'easy',
            'fitness_level' => 'low',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 5,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'pricing_type' => 'free', 'value' => 0],
                ['min_age' => 5, 'max_age' => 11, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 12, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 100],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => ['Game drive', 'Wildlife viewing', 'Photography', 'Birdwatching', 'Cultural visit'],
            'best_time_to_go' => ['June', 'July', 'August', 'September', 'October', 'January', 'February', 'March'],

            // ── Itinerary ──
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Serengeti National Park',
                    'route' => 'Arusha - Ngorongoro Conservation Area - Serengeti',
                    'description' => 'Early departure from Arusha and drive west through the Ngorongoro Conservation Area, arriving on the Serengeti plains in the afternoon for a first game drive before sunset. Dinner and overnight at your camp.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Full day in the Serengeti',
                    'route' => 'Serengeti National Park - Seronera Valley',
                    'description' => 'Morning and afternoon game drives in the Seronera valley and around the kopjes. Picnic lunch in the park, then return to camp in the late afternoon for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Second full day in the Serengeti',
                    'route' => 'Serengeti National Park - western corridor or northern plains',
                    'description' => 'A second full day in the park, with your guide choosing the route based on where the wildlife is. Picnic lunch in the park, then return to camp for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Serengeti to Ngorongoro Crater to Karatu',
                    'route' => 'Serengeti - Ngorongoro Crater - Karatu',
                    'description' => 'Early drive to the crater rim and descent to the crater floor for a morning of game viewing. Lunch at the hippo pool, then climb out and return to Karatu for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 5,
                    'title' => 'Karatu to Tarangire National Park to Arusha',
                    'route' => 'Karatu - Tarangire - Arusha',
                    'description' => 'Drive to Tarangire National Park for a morning and afternoon of game driving among baobabs and elephant herds. Picnic lunch in the park, then return to Arusha in the evening.',
                    'meals' => ['Breakfast', 'Lunch'],
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],

            // ── Meeting Point & Pickup ──
            'meeting_point' => 'Hotel lobby in Arusha',
            'default_meeting_point_name' => 'Hotel pickup in Arusha',
            'meeting_point_address' => 'Your hotel in Arusha, Tanzania',
            'meeting_point_latitude' => -3.3869,
            'meeting_point_longitude' => 36.6830,
            'meeting_point_google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.3869,36.683',
            'pickup_included' => true,
            'airport_pickup' => true,
            'transport_included' => true,
            'transport_type' => '4x4 Toyota Land Cruiser with pop-up roof',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'designated_meeting_point'],
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Arusha',
            'pickup_time_info' => 'Pickup at 07:00 for day trips, 06:30 for multi-day safaris',
            'dropoff_arrangements' => 'Drop-off at your hotel in Arusha at the end of the tour',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before the pickup time. Your guide will call the front desk on arrival.',
            'pickup_locations' => ['Arusha'],

            // ── Inclusions & Exclusions ──
            'inclusions' => [
                'Accommodation for 4 nights as per the selected tier',
                'All meals as listed in the day-by-day itinerary',
                'Private 4x4 Toyota Land Cruiser with pop-up roof, fuel and driver-guide',
                'All national park entry fees and crater service fees for the parks on the itinerary',
                'Drinking water in the vehicle throughout the safari',
                'Professional English-speaking safari guide',
                'Hotel pickup and drop-off in Arusha',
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
                ['question' => 'Why start with the Serengeti?', 'answer' => 'Starting in the Serengeti means you arrive on the plains early and have two full days there before moving on. It also means the longest drive is on the first day, when you are fresh.'],
                ['question' => 'Can we go to the northern Serengeti?', 'answer' => 'Yes, if the herds are there. From July to October the migration is often in the north.'],
                ['question' => 'How long is the drive from Arusha to the Serengeti?', 'answer' => 'About six hours including stops.'],
                ['question' => 'What is the accommodation like?', 'answer' => 'A Serengeti camp or lodge for two nights, a Karatu lodge for one night, and a Karatu lodge for the last night.'],
                ['question' => 'Is Tarangire worth a day?', 'answer' => 'Yes, especially for elephants. It is a good contrast to the open plains of the Serengeti.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about five years old.'],
                ['question' => 'What should I bring?', 'answer' => 'A camera with a long lens, binoculars, spare batteries, a warm layer for early mornings and sun protection.'],
                ['question' => 'What is included?', 'answer' => 'Four nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and conservation fees, and drinking water. Tips and personal items are extra.'],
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
            'promo_line' => 'Five days of Serengeti, the crater and Tarangire',
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'customer_quote' => 'Two full Serengeti days and a crater morning - exactly the safari we had dreamed of.',
            'customer_quote_author' => 'Rachel and Simon D., Bristol',
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 31,

            // ── SEO & Social ──
            'meta_title' => '5 Days Serengeti, Ngorongoro & Tarangire Safari',
            'meta_description' => '5-day Tanzania safari: two full days in Serengeti National Park, Ngorongoro Crater and Tarangire elephants. Private 4x4. Request a quote.',
            'meta_keywords' => '5 days Serengeti Ngorongoro Tarangire safari, 5 day Tanzania safari, Serengeti safari 5 days, Ngorongoro Crater tour, Tarangire elephant safari',
            'canonical_url' => 'https://twinasafaris.com/tours/serengeti-ngorongoro-tarangire-5-days',
            'robots_indexing' => 'index, follow',
            'og_title' => '5 Days Serengeti, Ngorongoro & Tarangire Safari',
            'og_description' => '5-day Tanzania safari: two full days in Serengeti National Park, Ngorongoro Crater and Tarangire elephants. Private 4x4. Request a quote.',
            'og_image' => 'images/banners/hero_fallback.webp',
            'focus_keyword' => '5 days Serengeti Ngorongoro Tarangire safari',
            'seo_title' => '5 Days Serengeti, Ngorongoro & Tarangire Safari',
            'seo_description' => '5-day Tanzania safari: two full days in Serengeti National Park, Ngorongoro Crater and Tarangire elephants. Private 4x4. Request a quote.',
            'seo_focus_keyword' => '5 days Serengeti Ngorongoro Tarangire safari',
            'seo_secondary_keywords' => ['5 day Tanzania safari', 'Serengeti safari 5 days', 'Ngorongoro Crater tour', 'Tarangire elephant safari'],
            'seo_slug' => self::SLUG,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/serengeti-ngorongoro-tarangire-5-days',
            'seo_featured_image' => 'images/banners/hero_fallback.webp',
            'seo_image_alt_text' => '5 Days Tour to Serengeti, Ngorongoro & Tarangire - Twina Safaris',
            'twitter_title' => '5 Days Serengeti, Ngorongoro & Tarangire Safari',
            'twitter_description' => '5-day Tanzania safari: two full days in Serengeti National Park, Ngorongoro Crater and Tarangire elephants. Private 4x4. Request a quote.',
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
            'special_notes' => 'Faili la price options halina bei kwa safari hii. Tafadhali wasiliana nasi kwa nukuu ya sasa.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'emergency_contact' => ['company' => 'Twina Safaris', 'phone' => '+255 795 482 197', 'email' => 'twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 31. No price in the source file - quote required.',
        ]);

        $tour->save();

        // ── Route Stops ──
        $tour->routeStops()->delete();
        $routeStops = [
            ['title' => 'Arusha', 'description' => 'Pickup point', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => -3.3869, 'longitude' => 36.6830, 'sort_order' => 1, 'is_visible' => true],
            ['title' => 'Ngorongoro Conservation Area', 'description' => 'Highlands transit drive', 'day_number' => 1, 'stop_type' => 'transit', 'latitude' => -3.2000, 'longitude' => 35.5000, 'sort_order' => 2, 'is_visible' => true],
            ['title' => 'Serengeti National Park', 'description' => 'Two full days game drives & Seronera kopjes', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => -2.4333, 'longitude' => 34.8333, 'sort_order' => 3, 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'description' => 'Morning crater floor game drive & hippo pool', 'day_number' => 4, 'stop_type' => 'park', 'latitude' => -3.2000, 'longitude' => 35.5000, 'sort_order' => 4, 'is_visible' => true],
            ['title' => 'Karatu', 'description' => 'Highlands lodge stay', 'day_number' => 4, 'stop_type' => 'overnight', 'latitude' => -3.3333, 'longitude' => 35.6667, 'sort_order' => 5, 'is_visible' => true],
            ['title' => 'Tarangire National Park', 'description' => 'Elephants & baobabs game drive', 'day_number' => 5, 'stop_type' => 'park', 'latitude' => -3.8333, 'longitude' => 35.9500, 'sort_order' => 6, 'is_visible' => true],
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
                    'tagline' => 'Serengeti, Ngorongoro Crater & Tarangire Safari',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'safari',
                    'duration_days' => 5,
                    'duration_nights' => 4,
                    'start_location' => 'Arusha, Tanzania',
                    'end_location' => 'Arusha, Tanzania',
                    'selling_price' => 0.00,
                    'currency' => 'USD',
                    'is_published' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
