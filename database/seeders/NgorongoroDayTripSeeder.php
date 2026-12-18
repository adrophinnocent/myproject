<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class NgorongoroDayTripSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'day-trips'],
            ['name' => 'Day Trips']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'ngorongoro-crater'],
            ['name' => 'Ngorongoro Crater']
        );

        $slug = 'ngorongoro-day-trip';

        $tourData = [
            'title' => 'Ngorongoro Crater Day Trip from Arusha',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari_day_trip',
            'tour_type' => 'Day Trip',
            'operator' => 'Twina Safaris',
            'short_description' => 'A full-day safari from Arusha to the Ngorongoro Crater, the world\'s largest intact volcanic caldera and one of the best places in Africa to see the black rhino.',
            'description' => 'This is a long day, and it starts early. You are collected from your hotel in Arusha at around 5am and drive west to the crater, arriving at the rim as the sun comes up. The descent road drops 600 metres to the crater floor, a 260-square-kilometre caldera that holds one of the densest populations of large mammals in Africa. You spend the morning game driving on the crater floor, looking for black rhino, lion, elephant, buffalo and the crater\'s famous black-maned lions. Lunch is a picnic at the hippo pool. In the early afternoon you climb back out and drive to Arusha, arriving in the evening. Because of the distance, this is a full day of driving - but the crater is worth it. It is the only place in Tanzania where you can see rhino, lion and elephant in a single morning.',
            'highlights' => [
                'Descent to the floor of the Ngorongoro Crater, a UNESCO World Heritage Site',
                'Chance to see the endangered black rhino',
                'Lion, elephant, buffalo and the crater\'s black-maned lions',
                'Picnic lunch beside the hippo pool',
                'Hotel pickup and drop-off in Arusha',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'The only day trip that reaches the crater floor',
            ],
            'price' => 463.00,
            'price_note' => 'From USD 463 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Ngorongoro Crater'],
            'region' => 'Arusha Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Ngorongoro Crater',
            'duration_days' => 1,
            'duration_nights' => 0,
            'nights' => 0,
            'duration_type' => 'Day trip',
            'start_time' => '07:00',
            'end_time' => '18:00',
            'departure_time' => '07:00',
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Easy',
            'difficulty' => 'easy',
            'fitness_level' => 'low',
            'accommodation_type' => 'Day trip - no accommodation',
            'min_age' => 4,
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
                'the crater is good all year',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Ngorongoro Crater to Arusha',
                    'route' => 'Arusha - Ngorongoro Crater - Arusha',
                    'description' => 'Pickup from your hotel at about 5am and a three-and-a-half-hour drive to the crater rim. Descent to the crater floor for a morning of game viewing, lunch at the hippo pool, then climb back out and drive to Arusha, arriving in the evening.',
                    'meals' => 'Lunch',
                    'accommodation' => 'No accommodation - day trip',
                ],
            ],
            'map_location' => 'Ngorongoro Crater',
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
                'Full-day game drive with a private 4x4 vehicle and driver-guide',
                'Picnic lunch inside the park and drinking water in the vehicle',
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
            'accommodation_options' => [
                [
                    'tier' => 'E1',
                    'price' => 463,
                    'lodges' => [
                        'Day trip - no accommodation',
                    ],
                ],
            ],
            'faqs' => [
                [
                    'question' => 'What time do we leave?',
                    'answer' => 'Pickup is around 5am from your hotel in Arusha, because the drive to the crater is about three and a half hours and we want to be at the rim for sunrise.',
                ],
                [
                    'question' => 'How long do we spend in the crater?',
                    'answer' => 'About four to five hours on the crater floor, including lunch at the hippo pool.',
                ],
                [
                    'question' => 'Will I see a rhino?',
                    'answer' => 'Ngorongoro is one of the most reliable places in Tanzania for black rhino, but no sighting is guaranteed.',
                ],
                [
                    'question' => 'Is this trip too long for one day?',
                    'answer' => 'It is a long day - about 12 hours door to door - but the crater is worth it. If you have two days, we recommend the overnight version.',
                ],
                [
                    'question' => 'Is lunch included?',
                    'answer' => 'Yes, a picnic lunch at the hippo pool is included, along with drinking water in the vehicle.',
                ],
                [
                    'question' => 'Is this trip suitable for children?',
                    'answer' => 'Yes, from about four years old, but the early start and long drive suit older children better.',
                ],
                [
                    'question' => 'What should I bring?',
                    'answer' => 'A warm jacket for the crater rim, sun protection, binoculars and a camera.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'Hotel pickup and drop-off, a private 4x4 vehicle with driver-guide, park and crater fees, picnic lunch and drinking water. Tips and personal items are extra.',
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
            'category_label' => 'Day Trips',
            'feature_on_home' => true,
            'promo_line' => 'One day, one crater - the world\'s largest intact caldera',
            'rating' => 4.8,
            'customer_quote' => 'An early start, but we were on the crater floor by 8am and saw a rhino within the hour.',
            'customer_quote_author' => 'Peter S., Frankfurt',
            'is_published' => false,
            'is_featured' => true,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 23,
            'meta_title' => 'Ngorongoro Crater Day Trip from Arusha',
            'meta_description' => 'Full-day Ngorongoro Crater safari from Arusha. Black rhino, lion and elephant on the crater floor. Private 4x4. From $463 per person.',
            'meta_keywords' => 'Ngorongoro Crater day trip from Arusha, Ngorongoro Crater day tour, 1 day safari Tanzania, Arusha day trip, Ngorongoro rhino',
            'canonical_url' => 'https://twinasafaris.com/tours/ngorongoro-day-trip',
            'focus_keyword' => 'Ngorongoro Crater day trip from Arusha',
            'seo_title' => 'Ngorongoro Crater Day Trip from Arusha',
            'seo_description' => 'Full-day Ngorongoro Crater safari from Arusha. Black rhino, lion and elephant on the crater floor. Private 4x4. From $463 per person.',
            'seo_focus_keyword' => 'Ngorongoro Crater day trip from Arusha',
            'seo_secondary_keywords' => [
                'Ngorongoro Crater day tour',
                '1 day safari Tanzania',
                'Arusha day trip',
                'Ngorongoro rhino',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/ngorongoro-day-trip',
            'seo_image_alt_text' => 'Ngorongoro Crater Day Trip from Arusha - Twina Safaris',
            'twitter_title' => 'Ngorongoro Crater Day Trip from Arusha',
            'twitter_description' => 'Full-day Ngorongoro Crater safari from Arusha. Black rhino, lion and elephant on the crater floor. Private 4x4. From $463 per person.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Bei ni kwa mtu mzima kwa safari ya siku moja. Safari hii inahitaji kuondoka mapema sana asubuhi kwa sababu ya umbali.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 23. Prices confirmed in the source file.',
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
                ['title' => 'Ngorongoro Crater', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'end', 'day_number' => 1, 'sort_order' => 2],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
