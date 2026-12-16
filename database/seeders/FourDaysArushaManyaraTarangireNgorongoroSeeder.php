<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourRouteStop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FourDaysArushaManyaraTarangireNgorongoroSeeder extends Seeder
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

        $slug = 'arusha-manyara-tarangire-ngorongoro-4-days';

        $tourData = [
            'title' => '4 Days Safari — Arusha N.P, Manyara, Tarangire & Ngorongoro',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Four days, four parks and four very different landscapes - the most complete short safari in northern Tanzania, without the long drive to the Serengeti.',
            'description' => "This itinerary is designed for travellers who want variety without spending whole days on the road. You start in Arusha National Park, with its forest, lakes and giraffes, then move west to Lake Manyara for the tree-climbing lions and flamingos. Both nights are in Arusha, so the first half of the trip is relaxed.\n\nDay three takes you to Tarangire National Park, where elephants gather along the river and baobabs stand in the grassland. You overnight in Karatu, on the crater highlands. Day four is the Ngorongoro Crater, with an early descent and a full morning of game viewing before the drive back to Arusha.\n\nBecause each park is close to the next, you spend more time watching animals and less time in transit. It is a good choice for families, for older travellers, and for anyone who has already done the Serengeti and wants to see the rest of the northern circuit.",
            'highlights' => [
                'Four parks in four days: Arusha NP, Lake Manyara, Tarangire and Ngorongoro',
                'Giraffes and flamingos at Arusha National Park',
                'Tree-climbing lions at Lake Manyara',
                'Elephant herds and baobabs in Tarangire',
                'Full morning on the floor of Ngorongoro Crater',
                'Short driving distances between parks',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
            ],
            'price' => 1566.00,
            'price_note' => 'From USD 1,566 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Arusha National Park', 'Lake Manyara National Park', 'Tarangire', 'Ngorongoro Crater'],
            'region' => 'Arusha Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Arusha NP • Lake Manyara • Tarangire • Ngorongoro Crater',
            'duration_days' => 4,
            'duration_nights' => 3,
            'nights' => 3,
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
                'Arusha National Park is good all year',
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
                    'title' => 'Karatu to Tarangire National Park to Karatu',
                    'route' => 'Karatu - Tarangire - Karatu',
                    'description' => 'Drive to Tarangire National Park for a morning and afternoon of game driving among baobabs and elephant herds. Picnic lunch in the park, then return to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Karatu to Ngorongoro Crater to Arusha',
                    'route' => 'Karatu - Ngorongoro Crater - Arusha',
                    'description' => 'Early descent into the crater, a morning of game viewing on the crater floor and lunch at the hippo pool. Climb back out and drive to Arusha, arriving in the evening.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],
            'map_location' => 'Arusha NP • Lake Manyara • Tarangire • Ngorongoro Crater',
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
                'Accommodation for 3 nights as per the selected tier',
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
            'accommodation_options' => [
                [
                    'tier' => 'E1',
                    'price' => 1566,
                    'lodges' => [
                        'Night 1: Charity Hotel, Arusha',
                        'Night 2: Charity Hotel, Arusha',
                        'Night 3: Omega View Lodge, Karatu',
                        'Night 4: Omega View Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E2',
                    'price' => 1697,
                    'lodges' => [
                        'Night 1: Summit Lodge, Arusha',
                        'Night 2: Summit Lodge, Arusha',
                        'Night 3: Olea Farm Lodge, Karatu',
                        'Night 4: Olea Farm Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E3',
                    'price' => 1950,
                    'lodges' => [
                        'Night 1: Kibo Palace Hotel, Arusha',
                        'Night 2: Kibo Palace Hotel, Arusha',
                        'Night 3: Olea Farm Lodge, Karatu',
                        'Night 4: Ang\'ata Ngorongoro Camp',
                    ],
                ],
                [
                    'tier' => 'E4',
                    'price' => 2289,
                    'lodges' => [
                        'Night 1: Arusha Serena Hotel',
                        'Night 2: Arusha Serena Hotel',
                        'Night 3: Manyara Serena Safari Lodge',
                        'Night 4: Serena Ngorongoro Safari Lodge',
                    ],
                ],
                [
                    'tier' => 'E5',
                    'price' => 2981,
                    'lodges' => [
                        'Night 1: Gran Melia Arusha',
                        'Night 2: Gran Melia Arusha',
                        'Night 3: Manyara Best View Lodge',
                        'Night 4: Ngorongoro Melia Safari Lodge',
                    ],
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Is four days enough for four parks?',
                    'answer' => 'Yes, because the parks are close together. Each day is built around one park, with a short transfer in the morning and a game drive in the afternoon.',
                ],
                [
                    'question' => 'Why is there no Serengeti on this itinerary?',
                    'answer' => 'The Serengeti is a full day\'s drive from Arusha, which would take two of your four days in transit. This route gives you four parks with much less driving.',
                ],
                [
                    'question' => 'Can I add the Serengeti as a fifth day?',
                    'answer' => 'Yes. We can extend the itinerary to five days and add a night in the Serengeti. Ask us for a revised quote.',
                ],
                [
                    'question' => 'What is the accommodation in Karatu?',
                    'answer' => 'Comfortable lodges and tented camps on the crater highlands. E4 and E5 use Serena and Melia properties.',
                ],
                [
                    'question' => 'Is the walking safari in Arusha National Park included?',
                    'answer' => 'No, it is an optional extra with an armed ranger. It takes about two hours and is worth it if you want to stretch your legs.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old. The short driving days make it one of our most family-friendly itineraries.',
                ],
                [
                    'question' => 'What should I pack?',
                    'answer' => 'Layers for cool mornings on the crater rim, sun protection, binoculars, a camera with a zoom lens and a light rain jacket in the wet season.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park entry and crater fees, and drinking water. Tips and personal items are extra.',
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
            'promo_line' => 'Four parks in four days - the complete northern circuit sampler',
            'rating' => 4.8,
            'customer_quote' => 'Four parks, four landscapes, and never a dull drive. We saw something new every hour.',
            'customer_quote_author' => 'James and Ruth P., Toronto',
            // User requested explicit DRAFT state ("dont publish save as draft")
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 8,
            'meta_title' => '4 Days Arusha, Manyara, Tarangire & Ngorongoro Safari',
            'meta_description' => '4-day Tanzania safari covering Arusha NP, Lake Manyara, Tarangire and Ngorongoro Crater. E1-E5 lodges, private 4x4. From $1,566 per person.',
            'meta_keywords' => '4 days safari Tanzania Arusha Manyara Tarangire Ngorongoro, 4 day Tanzania safari, Tarangire Manyara Ngorongoro tour, Arusha National Park safari, northern circuit safari',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-manyara-tarangire-ngorongoro-4-days',
            'focus_keyword' => '4 days safari Tanzania Arusha Manyara Tarangire Ngorongoro',
            'seo_title' => '4 Days Arusha, Manyara, Tarangire & Ngorongoro Safari',
            'seo_description' => '4-day Tanzania safari covering Arusha NP, Lake Manyara, Tarangire and Ngorongoro Crater. E1-E5 lodges, private 4x4. From $1,566 per person.',
            'seo_focus_keyword' => '4 days safari Tanzania Arusha Manyara Tarangire Ngorongoro',
            'seo_secondary_keywords' => [
                '4 day Tanzania safari',
                'Tarangire Manyara Ngorongoro tour',
                'Arusha National Park safari',
                'northern circuit safari',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/arusha-manyara-tarangire-ngorongoro-4-days',
            'seo_image_alt_text' => '4 Days Safari — Arusha N.P, Manyara, Tarangire & Ngorongoro - Twina Safaris',
            'twitter_title' => '4 Days Arusha, Manyara, Tarangire & Ngorongoro Safari',
            'twitter_description' => '4-day Tanzania safari covering Arusha NP, Lake Manyara, Tarangire and Ngorongoro Crater. E1-E5 lodges, private 4x4. From $1,566 per person.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Bei ni kwa mtu mzima kwa safari ya siku 4. Safari hii inafaa kwa wageni wanaotaka kuona mbuga nyingi bila kuharakisha.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 8. Prices confirmed in the source file.',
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
                ['title' => 'Tarangire', 'latitude' => -3.8333, 'longitude' => 35.95, 'stop_type' => 'park', 'day_number' => 3, 'sort_order' => 5],
                ['title' => 'Ngorongoro Crater', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'end', 'day_number' => 4, 'sort_order' => 6],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
