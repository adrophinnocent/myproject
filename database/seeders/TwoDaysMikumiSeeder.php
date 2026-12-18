<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TwoDaysMikumiSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'safari-tours'],
            ['name' => 'Safari Tours']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'mikumi-national-park'],
            ['name' => 'Mikumi National Park']
        );

        $slug = 'mikumi-2-days';

        $tourData = [
            'title' => '2 Days Mikumi National Park Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'A quick two-day safari in Mikumi National Park, the most accessible big-game park in southern Tanzania, with open floodplains and easy access from Dar es Salaam.',
            'description' => 'Mikumi is about four hours by road from Dar es Salaam, or a short flight to Mikumi airstrip. The park is built around the Mkata floodplain, a wide grassy valley that fills with elephants, buffalo, zebra and giraffe in the dry season. You arrive in time for an afternoon game drive, overnight in or near the park, and spend the next morning on the floodplain before driving back to Dar es Salaam. It is a compact safari that fits into a weekend. The park is also known for its birdlife, with more than 400 species recorded, and for the Udzungwa Mountains that rise on its southern boundary.',
            'highlights' => [
                'Afternoon and morning game drives in Mikumi National Park',
                'Elephants, buffalo, zebra and wildebeest on the Mkata floodplain',
                'Good chance of lion and leopard sightings',
                '400+ bird species',
                'Easy access from Dar es Salaam by road or light aircraft',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'Fits into a weekend',
            ],
            'price' => 0.00,
            'price_note' => 'Contact us for a quote',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Mikumi National Park'],
            'region' => 'Morogoro Region',
            'country' => 'Tanzania',
            'starts_in' => 'Dar es Salaam',
            'ends_in' => 'Dar es Salaam',
            'departure_location' => 'Dar es Salaam',
            'return_location' => 'Dar es Salaam',
            'location_name' => 'Mikumi National Park',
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
                'Mikumi is accessible all year',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Dar es Salaam or Arusha to Mikumi National Park',
                    'route' => 'Dar es Salaam - Mikumi',
                    'description' => 'Morning departure from Dar es Salaam (about four hours by road) or Arusha (about eight hours, or a short flight). Afternoon game drive on the Mkata floodplain before dinner and overnight at your lodge or camp.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Mikumi to Dar es Salaam or Arusha',
                    'route' => 'Mikumi - Dar es Salaam',
                    'description' => 'Early morning game drive, breakfast at the lodge, then the drive back to Dar es Salaam, arriving in the afternoon.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],
            'map_location' => 'Mikumi National Park',
            'latitude' => -6.7924,
            'longitude' => 39.2083,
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
            'pickup_locations' => ['Dar es Salaam', 'Arusha'],
            'inclusions' => [
                'Accommodation for 1 night as per the selected tier',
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
                'The safari starts early - most departures leave Arusha or Dar es Salaam between 6am and 8am.',
                'Driving distances in Tanzania are long; the itinerary shows the approximate route each day.',
                'Park gates close at 6pm, so game drives are timed to be back at camp before dusk.',
                'Mobile coverage is limited inside the parks; most camps have Wi-Fi in the main area.',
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
                'The nearest hospitals are in Dar es Salaam, Morogoro, and Arusha; camps have basic first-aid kits.',
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 'On request', 'note' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 'On request', 'note' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 'On request', 'note' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 'On request', 'note' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha or Dar es Salaam before or after the safari', 'price' => 'On request', 'note' => 'Quoted on request.'],
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'faqs' => [
                [
                    'question' => 'How do I get to Mikumi from Dar es Salaam?',
                    'answer' => 'By road it is about four hours, or you can fly to Mikumi airstrip in about 45 minutes. We can arrange either.',
                ],
                [
                    'question' => 'Can the safari start from Arusha?',
                    'answer' => 'Yes, but the drive is about eight hours, so most guests fly to Dar es Salaam or Mikumi.',
                ],
                [
                    'question' => 'What animals will I see?',
                    'answer' => 'Elephant, buffalo, zebra, wildebeest, giraffe, hippo, lion and leopard are the main species.',
                ],
                [
                    'question' => 'Is Mikumi crowded?',
                    'answer' => 'It is much quieter than the northern parks, especially on weekdays.',
                ],
                [
                    'question' => 'What is the accommodation?',
                    'answer' => 'Lodges and tented camps inside or just outside the park. We will confirm the property when you book.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes, from about five years old.',
                ],
                [
                    'question' => 'What is the best time to go?',
                    'answer' => 'June to October for the dry season. The park is accessible year-round.',
                ],
                [
                    'question' => 'What is included?',
                    'answer' => 'One night of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park entry fees and drinking water. Flights, tips and personal items are extra.',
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
            'promo_line' => 'Mikumi in two days - a quick southern safari',
            'rating' => 4.8,
            'customer_quote' => 'A short, easy safari with plenty of elephants and a beautiful floodplain.',
            'customer_quote_author' => 'Joseph M., Dar es Salaam',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 20,
            'meta_title' => '2 Days Mikumi National Park Safari | Twina Safaris',
            'meta_description' => '2-day Mikumi National Park safari from Dar es Salaam or Arusha. Elephants, lions and the Mkata floodplain. Private 4x4. Request a quote.',
            'meta_keywords' => '2 days Mikumi National Park safari, Mikumi safari from Dar es Salaam, 2 day Tanzania safari, Mikumi game drive, southern Tanzania safari',
            'canonical_url' => 'https://twinasafaris.com/tours/mikumi-2-days',
            'focus_keyword' => '2 days Mikumi National Park safari',
            'seo_title' => '2 Days Mikumi National Park Safari | Twina Safaris',
            'seo_description' => '2-day Mikumi National Park safari from Dar es Salaam or Arusha. Elephants, lions and the Mkata floodplain. Private 4x4. Request a quote.',
            'seo_focus_keyword' => '2 days Mikumi National Park safari',
            'seo_secondary_keywords' => [
                'Mikumi safari from Dar es Salaam',
                '2 day Tanzania safari',
                'Mikumi game drive',
                'southern Tanzania safari',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/mikumi-2-days',
            'seo_image_alt_text' => '2 Days Mikumi National Park Safari - Twina Safaris',
            'twitter_title' => '2 Days Mikumi National Park Safari | Twina Safaris',
            'twitter_description' => '2-day Mikumi National Park safari from Dar es Salaam or Arusha. Elephants, lions and the Mkata floodplain. Private 4x4. Request a quote.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Faili la price options halina bei kwa safari hii. Tafadhali wasiliana nasi kwa nukuu ya sasa. Safari inaweza kuanza Dar es Salaam au Arusha.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'emergency_contact' => ['+255 795 482 197 / twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 20. No price in the source file - quote required.',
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
                ['title' => 'Dar es Salaam', 'latitude' => -6.7924, 'longitude' => 39.2083, 'stop_type' => 'start', 'day_number' => 1, 'sort_order' => 1],
                ['title' => 'Mikumi', 'latitude' => -7.4, 'longitude' => 37.1333, 'stop_type' => 'end', 'day_number' => 2, 'sort_order' => 2],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
