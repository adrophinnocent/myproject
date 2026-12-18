<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TwoDaysManyaraNgorongoroSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'safari-tours'],
            ['name' => 'Safari Tours']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'lake-manyara-national-park'],
            ['name' => 'Lake Manyara National Park']
        );

        $slug = 'manyara-ngorongoro-2-days';

        $tourData = [
            'title' => '2 Days Lake Manyara & Ngorongoro Crater Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Two days that pair Lake Manyara\'s forests and flamingos with an early morning descent into the Ngorongoro Crater.',
            'description' => 'Lake Manyara is the first stop, a two-and-a-half-hour drive from Arusha. You game drive along the lake shore in the afternoon, looking for tree-climbing lions, hippos and flamingos, then overnight in Karatu on the crater highlands. Day two starts early. You descend into the Ngorongoro Crater at dawn and spend the morning on the crater floor, looking for black rhino, lion and elephant. Lunch is at the hippo pool, and you are back in Arusha by late afternoon. It is a compact itinerary that covers two of the most accessible parks in the northern circuit, and it works well as a weekend safari or a short add-on to a longer trip.',
            'highlights' => [
                'Tree-climbing lions and flamingos at Lake Manyara',
                'Early descent into Ngorongoro Crater at sunrise',
                'Chance to see the endangered black rhino',
                'Overnight on the crater highlands in Karatu',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'Short driving days, easy pace',
                'Good weekend safari from Arusha',
            ],
            'price' => 860.00,
            'price_note' => 'From USD 860 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Lake Manyara National Park', 'Ngorongoro Crater'],
            'region' => 'Manyara Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Lake Manyara • Ngorongoro Crater',
            'duration_days' => 2,
            'duration_nights' => 1,
            'nights' => 1,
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
                'Lake Manyara is best for birds after the rains',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Lake Manyara National Park to Karatu',
                    'route' => 'Arusha - Lake Manyara - Karatu',
                    'description' => 'Drive west to Lake Manyara with a stop at the Rift Valley viewpoint. Afternoon game drive along the lake shore for tree-climbing lions, hippos and flamingos, then continue to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Ngorongoro Crater to Arusha',
                    'route' => 'Karatu - Ngorongoro Crater - Arusha',
                    'description' => 'Early descent into the crater at dawn, a morning of game viewing on the crater floor and lunch at the hippo pool. Climb back to the rim and drive to Arusha, arriving in the evening.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],
            'map_location' => 'Lake Manyara • Ngorongoro Crater',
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
                'Accommodation for 1 night as per the selected tier',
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
                    'price' => 860,
                    'lodges' => [
                        'Night 1: Charity Hotel, Arusha',
                        'Night 2: Omega View Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E2',
                    'price' => 926,
                    'lodges' => [
                        'Night 1: Summit Lodge, Arusha',
                        'Night 2: Olea Farm Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E3',
                    'price' => 969,
                    'lodges' => [
                        'Night 1: Kibo Palace Hotel, Arusha',
                        'Night 2: Olea Farm Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E4',
                    'price' => 1150,
                    'lodges' => [
                        'Night 1: Arusha Serena Hotel',
                        'Night 2: Manyara Serena Safari Lodge',
                    ],
                ],
                [
                    'tier' => 'E5',
                    'price' => 1330,
                    'lodges' => [
                        'Night 1: Gran Melia Arusha',
                        'Night 2: Manyara Best View Lodge',
                    ],
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How long is the drive to Lake Manyara?',
                    'answer' => 'About two and a half hours on tarmac, with a stop at the Rift Valley viewpoint.',
                ],
                [
                    'question' => 'Will we see tree-climbing lions?',
                    'answer' => 'They are resident in the park and often seen in the fig trees along the lake shore, but sightings depend on the day.',
                ],
                [
                    'question' => 'How early do we leave for the crater?',
                    'answer' => 'Around 6am from Karatu, so we are at the gate when it opens.',
                ],
                [
                    'question' => 'What is the accommodation in Karatu?',
                    'answer' => 'Comfortable lodges on the crater highlands. E1 uses Omega View Lodge, E5 uses Manyara Best View Lodge.',
                ],
                [
                    'question' => 'Can I add a third day?',
                    'answer' => 'Yes. The three-day Tarangire-Manyara-Ngorongoro safari adds Tarangire National Park.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old.',
                ],
                [
                    'question' => 'What is the best time to go?',
                    'answer' => 'June to October for the dry season. Lake Manyara is best for birds from November to April.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'One night of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and crater fees, and drinking water. Tips and personal items are extra.',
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
            'promo_line' => 'Lake Manyara and the crater in two days',
            'rating' => 4.8,
            'customer_quote' => 'We saw tree-climbing lions on day one and a rhino on day two. Two perfect days.',
            'customer_quote_author' => 'Isabella C., Rome',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 16,
            'meta_title' => '2 Days Lake Manyara & Ngorongoro Crater Safari',
            'meta_description' => '2-day Tanzania safari: Lake Manyara tree-climbing lions and a morning in Ngorongoro Crater. E1-E5 lodges from $860 per person.',
            'meta_keywords' => '2 days Manyara Ngorongoro safari, 2 day Tanzania safari, Ngorongoro Crater tour, Lake Manyara safari, short safari from Arusha',
            'canonical_url' => 'https://twinasafaris.com/tours/manyara-ngorongoro-2-days',
            'focus_keyword' => '2 days Manyara Ngorongoro safari',
            'seo_title' => '2 Days Lake Manyara & Ngorongoro Crater Safari',
            'seo_description' => '2-day Tanzania safari: Lake Manyara tree-climbing lions and a morning in Ngorongoro Crater. E1-E5 lodges from $860 per person.',
            'seo_focus_keyword' => '2 days Manyara Ngorongoro safari',
            'seo_secondary_keywords' => [
                '2 day Tanzania safari',
                'Ngorongoro Crater tour',
                'Lake Manyara safari',
                'short safari from Arusha',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/manyara-ngorongoro-2-days',
            'seo_image_alt_text' => '2 Days Lake Manyara & Ngorongoro Crater Safari - Twina Safaris',
            'twitter_title' => '2 Days Lake Manyara & Ngorongoro Crater Safari',
            'twitter_description' => '2-day Tanzania safari: Lake Manyara tree-climbing lions and a morning in Ngorongoro Crater. E1-E5 lodges from $860 per person.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Bei ni kwa mtu mzima kwa safari ya siku 2. Safari hii inafaa kwa wageni wanaotaka kuona Lake Manyara na Ngorongoro kwa muda mfupi.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 16. Prices confirmed in the source file.',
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
                ['title' => 'Lake Manyara', 'latitude' => -3.6167, 'longitude' => 35.8167, 'stop_type' => 'park', 'day_number' => 1, 'sort_order' => 2],
                ['title' => 'Karatu', 'latitude' => -3.3333, 'longitude' => 35.6667, 'stop_type' => 'accommodation', 'day_number' => 1, 'sort_order' => 3],
                ['title' => 'Ngorongoro Crater', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'end', 'day_number' => 2, 'sort_order' => 4],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
