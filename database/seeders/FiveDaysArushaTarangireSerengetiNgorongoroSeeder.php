<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FiveDaysArushaTarangireSerengetiNgorongoroSeeder extends Seeder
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

        $slug = 'arusha-tarangire-serengeti-ngorongoro-5-days';

        $tourData = [
            'title' => '5 Days Arusha, Tarangire, Serengeti & Ngorongoro Crater Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Five days that combine Arusha National Park, Tarangire\'s elephant herds, a full day in the Serengeti and a morning inside Ngorongoro Crater.',
            'description' => 'You start in Arusha National Park, a short drive from the city, with its forest, lakes and giraffes. Day two takes you south to Tarangire National Park, where elephants gather along the river and baobabs stand in the grassland, before overnighting in Karatu. Day three is the transfer to the Serengeti, crossing the Ngorongoro Conservation Area and descending onto the plains in time for an afternoon game drive. Day four is a full day in the park, working the Seronera valley and the kopjes. The final day is the Ngorongoro Crater, with an early descent and a morning of game viewing before the drive back to Arusha. It is a comprehensive five-day circuit that covers the best of the northern parks without the long drive to the western corridor.',
            'highlights' => [
                'Four parks in five days: Arusha NP, Tarangire, Serengeti and Ngorongoro',
                'Giraffes and flamingos at Arusha National Park',
                'Elephant herds and baobabs in Tarangire',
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
            'destinations' => ['Arusha National Park', 'Tarangire', 'Serengeti National Park', 'Ngorongoro Crater'],
            'region' => 'Arusha Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Arusha NP • Tarangire • Serengeti • Ngorongoro Crater',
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
                    'title' => 'Arusha to Tarangire National Park to Karatu',
                    'route' => 'Arusha - Tarangire - Karatu',
                    'description' => 'Drive south to Tarangire National Park for a day of game driving among baobabs and elephant herds. Picnic lunch in the park, then continue to Karatu for dinner and overnight.',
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
            'map_location' => 'Arusha NP • Tarangire • Serengeti • Ngorongoro Crater',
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
                    'question' => 'How does this differ from the Manyara version?',
                    'answer' => 'This route swaps Lake Manyara for Tarangire, which is better for elephants and baobabs. Both give you a full Serengeti day and a morning in the crater.',
                ],
                [
                    'question' => 'How long is the drive from Tarangire to the Serengeti?',
                    'answer' => 'About five to six hours including the climb through the Ngorongoro highlands and a lunch stop.',
                ],
                [
                    'question' => 'Will I see elephants?',
                    'answer' => 'Tarangire is one of the most reliable places in Tanzania for elephants, especially in the dry season.',
                ],
                [
                    'question' => 'What is the accommodation like?',
                    'answer' => 'Arusha hotels for one night, a Karatu lodge for one night, a Serengeti camp or lodge for two nights, and a Karatu lodge for the last night.',
                ],
                [
                    'question' => 'Can I add a day in the crater?',
                    'answer' => 'Yes. We can extend the itinerary to six days with an extra night in Karatu.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old.',
                ],
                [
                    'question' => 'What is the best time to go?',
                    'answer' => 'June to October for the dry season. January to March is best for the calving season.',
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
            'promo_line' => 'Five days, four parks - Arusha, Tarangire, Serengeti and the crater',
            'rating' => 4.8,
            'customer_quote' => 'Tarangire\'s elephants, the Serengeti plains and the crater - five days of pure wildlife.',
            'customer_quote_author' => 'Oliver B., Zurich',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 26,
            'meta_title' => '5 Days Arusha, Tarangire, Serengeti & Ngorongoro Safari',
            'meta_description' => '5-day Tanzania safari: Arusha NP, Tarangire elephants, Serengeti National Park and Ngorongoro Crater. Private 4x4. Request a quote.',
            'meta_keywords' => '5 days Arusha Tarangire Serengeti Ngorongoro safari, 5 day Tanzania safari, Tarangire elephant safari, Serengeti safari 5 days, Ngorongoro Crater tour',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-tarangire-serengeti-ngorongoro-5-days',
            'focus_keyword' => '5 days Arusha Tarangire Serengeti Ngorongoro safari',
            'seo_title' => '5 Days Arusha, Tarangire, Serengeti & Ngorongoro Safari',
            'seo_description' => '5-day Tanzania safari: Arusha NP, Tarangire elephants, Serengeti National Park and Ngorongoro Crater. Private 4x4. Request a quote.',
            'seo_focus_keyword' => '5 days Arusha Tarangire Serengeti Ngorongoro safari',
            'seo_secondary_keywords' => [
                '5 day Tanzania safari',
                'Tarangire elephant safari',
                'Serengeti safari 5 days',
                'Ngorongoro Crater tour',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/arusha-tarangire-serengeti-ngorongoro-5-days',
            'seo_image_alt_text' => '5 Days Arusha, Tarangire, Serengeti & Ngorongoro Crater Safari - Twina Safaris',
            'twitter_title' => '5 Days Arusha, Tarangire, Serengeti & Ngorongoro Safari',
            'twitter_description' => '5-day Tanzania safari: Arusha NP, Tarangire elephants, Serengeti National Park and Ngorongoro Crater. Private 4x4. Request a quote.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Faili la price options halina bei kwa safari hii. Tafadhali wasiliana nasi kwa nukuu ya sasa.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 26. No price in the source file - quote required.',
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
                ['title' => 'Tarangire', 'latitude' => -3.8333, 'longitude' => 35.95, 'stop_type' => 'park', 'day_number' => 2, 'sort_order' => 3],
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
