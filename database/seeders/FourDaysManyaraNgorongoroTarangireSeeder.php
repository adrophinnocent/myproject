<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class FourDaysManyaraNgorongoroTarangireSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'lake-manyara'], ['name' => 'Lake Manyara National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '4 Days Safari — Lake Manyara, Ngorongoro Crater & Tarangire',
            'slug' => 'manyara-ngorongoro-tarangire-4-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'A relaxed four-day circuit through Lake Manyara, Ngorongoro Crater and Tarangire, with two nights in Karatu and short driving days.',
            'description' => '<p>This itinerary is the three-day Manyara-Ngorongoro-Tarangire safari with an extra day built in, so you can slow down. You start at Lake Manyara, with its forests, flamingos and tree-climbing lions, and overnight in Karatu.</p><p>Day two is the Ngorongoro Crater, with an early descent and a full morning on the floor. You return to Karatu in the afternoon, which means no long drive at the end of a big day.</p><p>Day three is Tarangire National Park, where elephants gather along the river and baobabs stand in the grassland. The final day is a gentle drive back to Arusha, with an optional stop at a Maasai village or a coffee farm. It is a good choice for older travellers, families, or anyone who wants to see the northern circuit without long days in the vehicle.</p>',
            'highlights' => [
                'Tree-climbing lions and flamingos at Lake Manyara',
                'Full morning on the floor of Ngorongoro Crater',
                'Elephant herds and baobabs in Tarangire',
                'Two nights in Karatu - short driving days',
                'Optional Maasai village or coffee farm visit',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'Small group of up to six guests',
                'Relaxed pace, ideal for older travellers and families',
            ],
            'price' => 0,
            'price_note' => 'Contact us for a quote',
            'child_price' => 0,
            'duration_days' => 4,
            'duration_nights' => 3,
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'easy',
            'fitness_level' => 'Low',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 5,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'type' => 'free', 'label' => 'Free (with parents)'],
                ['min_age' => 5, 'max_age' => 11, 'type' => 'percentage', 'value' => 70, 'label' => 'Child rate'],
                ['min_age' => 12, 'max_age' => 85, 'type' => 'adult', 'label' => 'Adult rate'],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Lake Manyara • Ngorongoro Crater • Tarangire',
            'latitude' => -3.3869,
            'longitude' => 36.683,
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
            'pickup_options' => ['Pickup Included', 'Airport Pickup', 'Transport Included'],
            'is_published' => false, // Saved as Draft as requested
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => true,
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'meta_title' => '4 Days Manyara, Ngorongoro & Tarangire Safari',
            'meta_description' => '4-day Tanzania safari: Lake Manyara, Ngorongoro Crater and Tarangire National Park. Relaxed pace, E1-E5 lodges. Request a quote.',
            'meta_keywords' => '4 days Manyara Ngorongoro Tarangire safari, 4 day Tanzania safari, Ngorongoro Crater tour, Tarangire elephant safari, Lake Manyara safari',
            'focus_keyword' => '4 days Manyara Ngorongoro Tarangire safari',
            'canonical_url' => 'https://twinasafaris.com/tours/manyara-ngorongoro-tarangire-4-days',
            'og_title' => '4 Days Manyara, Ngorongoro & Tarangire Safari',
            'og_description' => '4-day Tanzania safari: Lake Manyara, Ngorongoro Crater and Tarangire National Park. Relaxed pace, E1-E5 lodges. Request a quote.',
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
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Lake Manyara National Park to Karatu',
                    'route' => 'Arusha - Lake Manyara - Karatu',
                    'destination' => 'Lake Manyara National Park / Karatu',
                    'description' => 'Drive west to Lake Manyara with a stop at the Rift Valley viewpoint. Afternoon game drive along the lake shore for tree-climbing lions and flamingos, then continue to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Ngorongoro Crater to Karatu',
                    'route' => 'Karatu - Ngorongoro Crater - Karatu',
                    'destination' => 'Ngorongoro Crater',
                    'description' => 'Early descent into the crater at dawn, a full morning of game viewing on the crater floor and lunch at the hippo pool. Climb back to the rim and return to your lodge in Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Karatu to Tarangire National Park to Karatu',
                    'route' => 'Karatu - Tarangire - Karatu',
                    'destination' => 'Tarangire National Park',
                    'description' => 'Drive to Tarangire National Park for a morning and afternoon of game driving among baobabs and elephant herds. Picnic lunch in the park, then return to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Karatu to Arusha',
                    'route' => 'Karatu - Arusha',
                    'destination' => 'Arusha',
                    'description' => 'A relaxed morning drive back to Arusha, with an optional stop at a Maasai village or a coffee farm. Arrive in Arusha in the afternoon.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'How does this differ from the three-day version?', 'answer' => 'It adds a day, which lets us slow the pace and spend two nights in Karatu. The three-day version covers the same parks but with longer driving days.'],
                ['question' => 'Is there a lot of driving?', 'answer' => 'No. The longest drive is about two and a half hours, and most days are built around a single park.'],
                ['question' => 'Can I add the Serengeti?', 'answer' => 'Yes, as a fifth day. Ask us for a revised itinerary and quote.'],
                ['question' => 'What is the accommodation in Karatu?', 'answer' => 'Comfortable lodges and tented camps on the crater highlands. E4 and E5 use Serena and Melia properties.'],
                ['question' => 'Is the crater visit suitable for older travellers?', 'answer' => 'Yes. You drive down and up the crater road and spend the time in the vehicle, with short stops at viewpoints.'],
                ['question' => 'What is the best time to go?', 'answer' => 'June to October for the dry season. The crater is good year-round because the wildlife stays inside it.'],
                ['question' => 'What should I bring?', 'answer' => 'Layers for cool mornings, sun protection, binoculars and a camera with a zoom lens.'],
                ['question' => 'What is included?', 'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and crater fees, and drinking water. Tips and personal items are extra.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 80, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 550, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 60, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 120, 'description' => 'Quoted on request.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'manyara-ngorongoro-tarangire-4-days'], $tourData);

        // Add 5 route stops
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Lake Manyara', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.6167', 'longitude' => '35.8167', 'is_visible' => true],
            ['title' => 'Karatu', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.3333', 'longitude' => '35.6667', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
            ['title' => 'Tarangire', 'day_number' => 3, 'stop_type' => 'end', 'latitude' => '-3.8333', 'longitude' => '35.95', 'is_visible' => true],
        ]);
    }
}
