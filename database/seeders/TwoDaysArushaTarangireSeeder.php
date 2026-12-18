<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TwoDaysArushaTarangireSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'safari-tours'],
            ['name' => 'Safari Tours']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'arusha'],
            ['name' => 'Arusha']
        );

        $slug = 'arusha-tarangire-2-days';

        $tourData = [
            'title' => '2 Days Arusha to Tarangire National Park Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Two days that start with the giraffes and lakes of Arusha National Park and end among the elephant herds and baobabs of Tarangire.',
            'description' => 'Day one is Arusha National Park, a short drive from the city. You game drive through forest to the Momella Lakes, looking for giraffes, buffalo and colobus monkeys, and return to Arusha in the evening. Day two is Tarangire National Park, about two hours south. The park is famous for its elephant herds and its baobab trees, and in the dry season the Tarangire River draws animals from all over the region. You game drive through the morning and afternoon and return to Arusha in the evening. It is a simple, satisfying two-day safari for travellers who want to see two very different landscapes without a long drive.',
            'highlights' => [
                'Giraffes and flamingos in Arusha National Park',
                'Elephant herds and baobabs in Tarangire National Park',
                'Two very different landscapes in two days',
                'Short driving days from Arusha',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'Optional walking safari in Arusha National Park',
                'Good weekend safari',
            ],
            'price' => 0.00,
            'price_note' => 'Contact us for a quote',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Arusha', 'Tarangire'],
            'region' => 'Arusha Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Arusha • Tarangire National Park',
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
                'Tarangire is best for elephants in the dry months',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Arusha National Park to Arusha',
                    'route' => 'Arusha - Arusha National Park - Arusha',
                    'description' => 'Morning game drive in Arusha National Park through forest to the Momella Lakes, looking for giraffe, buffalo and colobus monkey. Picnic lunch in the park, optional walking safari, then return to Arusha for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Arusha to Tarangire National Park to Arusha',
                    'route' => 'Arusha - Tarangire - Arusha',
                    'description' => 'Drive south to Tarangire National Park for a morning and afternoon of game driving among baobabs and elephant herds. Picnic lunch in the park, then return to Arusha in the evening.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],
            'map_location' => 'Arusha • Tarangire National Park',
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
            'faqs' => [
                [
                    'question' => 'How long is the drive to Tarangire?',
                    'answer' => 'About two hours on tarmac and good gravel road.',
                ],
                [
                    'question' => 'Will I see elephants?',
                    'answer' => 'Tarangire has the largest elephant population in northern Tanzania, and in the dry season herds of fifty or more are common along the river.',
                ],
                [
                    'question' => 'Can I add a night in Tarangire?',
                    'answer' => 'Yes. We can arrange an overnight lodge inside or near the park for an additional cost.',
                ],
                [
                    'question' => 'Is the walking safari included?',
                    'answer' => 'No, it is an optional extra with an armed ranger in Arusha National Park.',
                ],
                [
                    'question' => 'What is the accommodation?',
                    'answer' => 'One night in Arusha. E1 uses Charity Hotel, E5 uses Gran Melia Arusha.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old.',
                ],
                [
                    'question' => 'What is the best time to go?',
                    'answer' => 'June to October for the dry season, when the elephants gather along the river.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'One night of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park entry fees and drinking water. Tips and personal items are extra.',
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
            'promo_line' => 'Arusha National Park and Tarangire in two days',
            'rating' => 4.8,
            'customer_quote' => 'Two days, two parks, and elephants on the second afternoon. Exactly what we wanted.',
            'customer_quote_author' => 'Paul N., Amsterdam',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 17,
            'meta_title' => '2 Days Arusha to Tarangire National Park Safari',
            'meta_description' => '2-day Tanzania safari: Arusha National Park and Tarangire elephants and baobabs. Private 4x4, expert guide. Request a quote.',
            'meta_keywords' => '2 days Arusha Tarangire safari, 2 day Tanzania safari, Tarangire elephant safari, Arusha National Park game drive, short safari from Arusha',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-tarangire-2-days',
            'focus_keyword' => '2 days Arusha Tarangire safari',
            'seo_title' => '2 Days Arusha to Tarangire National Park Safari',
            'seo_description' => '2-day Tanzania safari: Arusha National Park and Tarangire elephants and baobabs. Private 4x4, expert guide. Request a quote.',
            'seo_focus_keyword' => '2 days Arusha Tarangire safari',
            'seo_secondary_keywords' => [
                '2 day Tanzania safari',
                'Tarangire elephant safari',
                'Arusha National Park game drive',
                'short safari from Arusha',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/arusha-tarangire-2-days',
            'seo_image_alt_text' => '2 Days Arusha to Tarangire National Park Safari - Twina Safaris',
            'twitter_title' => '2 Days Arusha to Tarangire National Park Safari',
            'twitter_description' => '2-day Tanzania safari: Arusha National Park and Tarangire elephants and baobabs. Private 4x4, expert guide. Request a quote.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Faili la price options linaelekeza kwenye safari ya Arusha na Lake Manyara (mstari 95) kwa bei. Tafadhali wasiliana nasi kwa nukuu ya sasa.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 17. No price in the source file - quote required.',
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
                ['title' => 'Tarangire', 'latitude' => -3.8333, 'longitude' => 35.95, 'stop_type' => 'end', 'day_number' => 2, 'sort_order' => 3],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
