<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FiveDaysArushaManyaraSerengetiNgorongoroSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'safari-tours'],
            ['name' => 'Safari Tours']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'arusha-national-park'],
            ['name' => 'Arusha National Park']
        );

        $slug = 'arusha-manyara-serengeti-ngorongoro-5-days';

        $tourData = [
            'title' => '5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Five days that cover four parks at a comfortable pace - Arusha National Park, Lake Manyara, a full day in the Serengeti and a morning in Ngorongoro Crater.',
            'description' => 'The first two days are gentle. You start in Arusha National Park, with its forest, lakes and giraffes, then drive west to Lake Manyara for the tree-climbing lions and flamingos. Both nights are in Arusha, so there is no packing and unpacking. Day three is the transfer to the Serengeti, crossing the Ngorongoro Conservation Area and descending onto the plains in time for an afternoon game drive. Day four is a full day in the park, working the Seronera valley and the kopjes where lion and leopard rest in the shade. The final day is the Ngorongoro Crater, with an early descent and a morning of game viewing before the drive back to Arusha. Five days gives you time to slow down, and it is the itinerary we recommend for honeymooners and for anyone who wants a safari that does not feel rushed.',
            'highlights' => [
                'Four parks in five days: Arusha NP, Lake Manyara, Serengeti and Ngorongoro',
                'Giraffes and flamingos at Arusha National Park',
                'Tree-climbing lions at Lake Manyara',
                'Full day of game drives in Serengeti National Park',
                'Morning on the floor of Ngorongoro Crater',
                'Comfortable pace with time to relax at the lodges',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
            ],
            'price' => 0.00,
            'price_note' => 'Contact us for a quote',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Arusha National Park', 'Lake Manyara National Park', 'Serengeti National Park', 'Ngorongoro Crater'],
            'region' => 'Arusha Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Arusha NP • Lake Manyara • Serengeti • Ngorongoro Crater',
            'duration_days' => 5,
            'duration_nights' => 4,
            'nights' => 4,
            'duration_type' => 'Multi-day',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Easy',
            'difficulty' => 'easy',
            'fitness_level' => 'low',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 5,
            'max_age' => 85,
            'child_age_brackets' => [
                '0-4 free (with parents)',
                '5-11 child rate',
                '12+ adult rate',
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => [
                'Game drive',
                'Wildlife viewing',
                'Photography',
                'Birdwatching',
                'Cultural visit',
            ],
            'best_time_to_go' => [
                'June to October for the dry season',
                'January to March for the calving season',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Arusha National Park to Arusha',
                    'route' => 'Arusha - Arusha National Park - Arusha',
                    'description' => 'Morning game drive in Arusha National Park through forest to the Momella Lakes. Picnic lunch in the park, optional walking safari, then return to Arusha for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Arusha to Lake Manyara National Park to Karatu',
                    'route' => 'Arusha - Lake Manyara - Karatu',
                    'description' => 'Drive west to Lake Manyara with a stop at the Rift Valley viewpoint. Afternoon game drive along the lake shore for tree-climbing lions and flamingos, then continue to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Karatu to Serengeti National Park',
                    'route' => 'Karatu - Ngorongoro Conservation Area - Serengeti',
                    'description' => 'Drive through the Ngorongoro Conservation Area and down onto the Serengeti plains. Lunch at a picnic site, then an afternoon game drive before arriving at your camp for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Full day in the Serengeti',
                    'route' => 'Serengeti National Park - Seronera Valley',
                    'description' => 'Morning and afternoon game drives in the Seronera valley and around the kopjes. Picnic lunch in the park, then return to camp in the late afternoon for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 5,
                    'title' => 'Serengeti to Ngorongoro Crater to Arusha',
                    'route' => 'Serengeti - Ngorongoro Crater - Arusha',
                    'description' => 'Early drive to the crater rim and descent to the crater floor for a morning of game viewing. Lunch at the hippo pool, then climb out and drive to Arusha, arriving in the evening.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],
            'map_location' => 'Arusha NP • Lake Manyara • Serengeti • Ngorongoro Crater',
            'latitude' => -3.3869,
            'longitude' => 36.683,
            'meeting_point' => 'Hotel lobby in Arusha',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'transport_included'],
            'transport_type' => '4x4 Toyota Land Cruiser with pop-up roof',
            'default_meeting_point_name' => 'Hotel pickup in Arusha',
            'meeting_point_address' => 'Your hotel in Arusha, Tanzania',
            'meeting_point_latitude' => -3.3869,
            'meeting_point_longitude' => 36.683,
            'meeting_point_google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.3869,36.683',
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0,
            'pickup_area_name' => 'Arusha',
            'pickup_time_info' => 'Pickup at 07:00 for day trips, 06:30 for multi-day safaris',
            'dropoff_arrangements' => 'Drop-off at your hotel in Arusha at the end of the tour',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before the pickup time. Your guide will call the front desk on arrival.',
            'pickup_locations' => ['Arusha'],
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
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 'On request', 'note' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 'On request', 'note' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 'On request', 'note' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 'On request', 'note' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 'On request', 'note' => 'Quoted on request.'],
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'faqs' => [
                [
                    'question' => 'Is five days better than four?',
                    'answer' => 'Yes, if you want a relaxed pace. The extra day lets us add Arusha National Park and gives you more time at each stop.',
                ],
                [
                    'question' => 'Can I see the Great Migration?',
                    'answer' => 'From December to March the herds are on the southern plains near Ndutu. From June to October they are further north. We will tell you where the herds are before you book.',
                ],
                [
                    'question' => 'Is this a good honeymoon safari?',
                    'answer' => 'Yes. The pace is relaxed, the lodges on the E4 and E5 tiers are excellent, and we can arrange private dinners and a couples\' massage as add-ons.',
                ],
                [
                    'question' => 'How long is the drive to the Serengeti?',
                    'answer' => 'About six hours including stops, most of it on tarmac to the Ngorongoro gate and then on graded gravel roads.',
                ],
                [
                    'question' => 'What is the accommodation like?',
                    'answer' => 'Arusha hotels for two nights, a Serengeti camp or lodge for two nights, and a Karatu lodge on the crater highlands for the last night.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old. The pace is gentle and there is plenty to see.',
                ],
                [
                    'question' => 'What should I bring?',
                    'answer' => 'Layers for cool mornings, sun protection, binoculars, a camera with a zoom lens and insect repellent.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'Four nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and conservation fees, and drinking water. Tips and personal items are extra.',
                ],
            ],
            'departure_type' => 'every_day',
            'spots_per_departure' => 6,
            'seasonal_tag' => 'Year-round',
            'seasonal_pricing' => [
                'High season (June-October, December) and green season (November, March-May) rates apply. Ask for a quote for your dates.',
            ],
            'booking_deadline_days' => 7,
            'availability_notes' => 'Departures are available daily, subject to lodge availability. Book at least 7 days ahead in high season.',
            'category_label' => 'Safari Tours',
            'feature_on_home' => false,
            'promo_line' => 'Five days, four parks - Arusha, Manyara, Serengeti and the crater',
            'rating' => 4.8,
            'customer_quote' => 'Five days gave us time to breathe. The Serengeti day was the highlight of our honeymoon.',
            'customer_quote_author' => 'Elena and Marco V., Milan',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 25,
            'meta_title' => '5 Days Arusha, Manyara, Serengeti & Ngorongoro Safari',
            'meta_description' => '5-day Tanzania safari: Arusha NP, Lake Manyara, Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'meta_keywords' => '5 days Arusha Manyara Serengeti Ngorongoro safari, 5 day Tanzania safari, Serengeti safari 5 days, Ngorongoro Crater tour, Lake Manyara safari',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-manyara-serengeti-ngorongoro-5-days',
            'focus_keyword' => '5 days Arusha Manyara Serengeti Ngorongoro safari',
            'seo_title' => '5 Days Arusha, Manyara, Serengeti & Ngorongoro Safari',
            'seo_description' => '5-day Tanzania safari: Arusha NP, Lake Manyara, Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'seo_focus_keyword' => '5 days Arusha Manyara Serengeti Ngorongoro safari',
            'seo_secondary_keywords' => [
                '5 day Tanzania safari',
                'Serengeti safari 5 days',
                'Ngorongoro Crater tour',
                'Lake Manyara safari',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/arusha-manyara-serengeti-ngorongoro-5-days',
            'seo_image_alt_text' => '5 Days Arusha, Lake Manyara, Serengeti & Ngorongoro Safari - Twina Safaris',
            'twitter_title' => '5 Days Arusha, Manyara, Serengeti & Ngorongoro Safari',
            'twitter_description' => '5-day Tanzania safari: Arusha NP, Lake Manyara, Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Faili la price options halina bei kwa safari hii. Tafadhali wasiliana nasi kwa nukuu ya sasa.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 25. No price in the source file - quote required.',
        ];

        // Guard columns against schema differences
        $existingColumns = array_flip(Schema::getColumnListing('tours'));
        $guardedTourData = array_intersect_key($tourData, $existingColumns);

        $tour = Tour::updateOrCreate(
            ['slug' => $slug],
            $guardedTourData
        );

        // Sync Route Stops if route_stops table exists
        if (Schema::hasTable('tour_route_stops')) {
            $tour->routeStops()->delete();

            $routeStops = [
                ['title' => 'Arusha', 'latitude' => -3.3869, 'longitude' => 36.683, 'stop_type' => 'start', 'day_number' => 1, 'sort_order' => 1],
                ['title' => 'Arusha National Park', 'latitude' => -3.25, 'longitude' => 36.75, 'stop_type' => 'park', 'day_number' => 1, 'sort_order' => 2],
                ['title' => 'Lake Manyara', 'latitude' => -3.6167, 'longitude' => 35.8167, 'stop_type' => 'park', 'day_number' => 2, 'sort_order' => 3],
                ['title' => 'Karatu', 'latitude' => -3.3333, 'longitude' => 35.6667, 'stop_type' => 'accommodation', 'day_number' => 2, 'sort_order' => 4],
                ['title' => 'Ngorongoro Conservation Area', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'transit', 'day_number' => 3, 'sort_order' => 5],
                ['title' => 'Serengeti', 'latitude' => -2.4333, 'longitude' => 34.8333, 'stop_type' => 'park', 'day_number' => 3, 'sort_order' => 6],
                ['title' => 'Serengeti National Park', 'latitude' => -2.4333, 'longitude' => 34.8333, 'stop_type' => 'park', 'day_number' => 4, 'sort_order' => 7],
                ['title' => 'Ngorongoro Crater', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'end', 'day_number' => 5, 'sort_order' => 8],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
