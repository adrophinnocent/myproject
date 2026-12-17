<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TarangireManyaraNgorongoroMateruniTourSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'tarangire'], ['name' => 'Tarangire National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni Waterfalls',
            'slug' => 'tarangire-manyara-ngorongoro-materuni-4-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Four days that combine three of the northern parks with a walk to Materuni Waterfalls and a coffee farm on the slopes of Kilimanjaro.',
            'description' => '<p>The safari half of this trip covers Tarangire National Park, Lake Manyara and the Ngorongoro Crater. You start with elephants and baobabs in Tarangire, spend the second day among the tree-climbing lions and flamingos of Lake Manyara, and descend into the crater on the third morning before driving to Moshi.</p><p>The fourth day is different. You drive from Moshi to Materuni village, on the lower slopes of Kilimanjaro, and walk for about an hour through banana and coffee plantations to the 80-metre Materuni Waterfalls. The path is steep in places but short, and the pool at the base is cold and clear.</p><p>After the walk you visit a coffee farm, where you learn how the beans are grown, picked, dried and roasted, and you grind and brew your own cup. You return to Arusha in the afternoon. It is the best four-day itinerary for travellers who want wildlife and a taste of the Kilimanjaro foothills in one trip.</p>',
            'highlights' => [
                'Elephant herds and baobabs in Tarangire National Park',
                'Tree-climbing lions and flamingos at Lake Manyara',
                'Morning on the floor of Ngorongoro Crater',
                'Walk to the 80-metre Materuni Waterfalls on Kilimanjaro\'s slopes',
                'Coffee farm visit with roasting and tasting',
                'Overnight in Moshi at the foot of Kilimanjaro',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'A good mix of wildlife, walking and culture',
            ],
            'price' => 1530,
            'price_note' => 'From USD 1,530 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'child_price' => 1071,
            'duration_days' => 4,
            'duration_nights' => 3,
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'moderate',
            'fitness_level' => 'Moderate',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 6,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'type' => 'free', 'label' => 'Free (with parents)'],
                ['min_age' => 5, 'max_age' => 11, 'type' => 'percentage', 'value' => 70, 'label' => 'Child rate'],
                ['min_age' => 12, 'max_age' => 85, 'type' => 'adult', 'label' => 'Adult rate'],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Tarangire • Lake Manyara • Ngorongoro • Materuni Waterfalls',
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
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => true,
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'meta_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'meta_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
            'meta_keywords' => '4 days Tarangire Manyara Ngorongoro Materuni safari, Materuni Waterfalls tour, 4 day Tanzania safari, Ngorongoro Crater tour, Kilimanjaro foothills day trip',
            'focus_keyword' => '4 days Tarangire Manyara Ngorongoro Materuni safari',
            'canonical_url' => 'https://twinasafaris.com/tours/tarangire-manyara-ngorongoro-materuni-4-days',
            'og_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'og_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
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
                    'title' => 'Arusha to Tarangire National Park to Karatu',
                    'route' => 'Arusha - Tarangire - Karatu',
                    'destination' => 'Tarangire National Park / Karatu',
                    'description' => 'Morning pickup and drive south to Tarangire National Park for a day of game driving among baobabs and elephant herds. Picnic lunch in the park, then continue to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Lake Manyara National Park to Karatu',
                    'route' => 'Karatu - Lake Manyara - Karatu',
                    'destination' => 'Lake Manyara National Park',
                    'description' => 'Short drive to Lake Manyara for a morning and afternoon of game driving along the lake shore. Look for tree-climbing lions, hippos and flamingos, with a picnic lunch in the park. Return to Karatu in the evening.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Karatu to Ngorongoro Crater to Moshi',
                    'route' => 'Karatu - Ngorongoro Crater - Moshi',
                    'destination' => 'Ngorongoro Crater / Moshi',
                    'description' => 'Early descent into the crater at dawn, a morning of game viewing and lunch at the hippo pool. Climb back to the rim and drive to Moshi, arriving in the evening for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Moshi to Materuni Waterfalls to Arusha',
                    'route' => 'Moshi - Materuni - Arusha',
                    'destination' => 'Materuni Waterfalls / Arusha',
                    'description' => 'Drive to Materuni village on the lower slopes of Kilimanjaro and walk for about an hour through coffee and banana plantations to the 80-metre Materuni Waterfalls. After the walk, visit a coffee farm for roasting and tasting, then drive to Arusha in the afternoon.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'How difficult is the Materuni waterfall walk?', 'answer' => 'It is about an hour each way on a dirt path with some steep sections. Most people with reasonable fitness manage it, but it is not suitable for very young children or anyone with mobility problems.'],
                ['question' => 'What should I wear for the waterfall?', 'answer' => 'Sturdy shoes with grip, a light rain jacket and a change of clothes. The path can be muddy and the spray at the falls is heavy.'],
                ['question' => 'Is the coffee farm visit included?', 'answer' => 'Yes, the coffee tour is part of the Materuni day. You will roast and taste your own coffee.'],
                ['question' => 'How long is the drive from the crater to Moshi?', 'answer' => 'About three hours on tarmac, with a stop at the viewpoint on the crater rim.'],
                ['question' => 'Can I do the waterfall day first?', 'answer' => 'Yes, we can reverse the order if you prefer to start in Moshi. Most guests do the safari first and the waterfall as a finale.'],
                ['question' => 'What is the accommodation in Moshi?', 'answer' => 'Comfortable hotels at the foot of Kilimanjaro, such as Panama Garden Resort and Kilimanjaro White House Hotel depending on the tier.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about six years old, because of the waterfall walk. Younger children can stay at the lodge with a parent instead.'],
                ['question' => 'What is included?', 'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and crater fees, the Materuni walk and coffee tour, and drinking water. Tips and personal items are extra.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 80, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 550, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 60, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 120, 'description' => 'Quoted on request.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'tarangire-manyara-ngorongoro-materuni-4-days'], $tourData);

        // 5 Accommodation Collection Tiers (E1 to E5)
        $levels = [
            [
                'name' => 'E1 — Entry Collection',
                'price' => 1530,
                'night1' => 'Charity Hotel, Arusha',
                'night2' => 'Omega View Lodge, Karatu',
                'night3' => 'Omega View Lodge, Karatu',
                'night4' => 'Panama Garden Resort, Moshi',
            ],
            [
                'name' => 'E2 — Standard Collection',
                'price' => 1630,
                'night1' => 'Summit Lodge, Arusha',
                'night2' => 'Omega View Lodge, Karatu',
                'night3' => 'Omega View Lodge, Karatu',
                'night4' => 'Panama Garden Resort, Moshi',
            ],
            [
                'name' => 'E3 — Comfort Collection',
                'price' => 1850,
                'night1' => 'Kibo Palace Hotel, Arusha',
                'night2' => 'Olea Farm Lodge, Karatu',
                'night3' => 'Ang\'ata Ngorongoro Camp',
                'night4' => 'Kilimanjaro White House Hotel, Moshi',
            ],
            [
                'name' => 'E4 — Premium Collection',
                'price' => 2140,
                'night1' => 'Arusha Serena Hotel',
                'night2' => 'Manyara Serena Safari Lodge',
                'night3' => 'Serena Ngorongoro Safari Lodge',
                'night4' => 'Kilimanjaro White House Hotel, Moshi',
            ],
            [
                'name' => 'E5 — Luxury Collection',
                'price' => 2273,
                'night1' => 'Gran Melia Arusha',
                'night2' => 'Manyara Best View Lodge',
                'night3' => 'Manyara Best View Lodge',
                'night4' => 'Kilimanjaro White House Hotel, Moshi',
            ],
        ];

        foreach ($levels as $index => $level) {
            $pkgData = [
                'name' => $level['name'],
                'slug' => 'tarangire-materuni-tier-'.($index + 1),
                'description' => 'Night 1 (Arusha): '.$level['night1'].' · Night 2: '.$level['night2'].' · Night 3: '.$level['night3'].' · Night 4 (Moshi): '.$level['night4'].'.',
                'selling_price' => $level['price'],
                'adult_price' => $level['price'],
                'child_price' => round($level['price'] * 0.7, 2),
                'deposit_percentage' => 30,
                'currency' => 'USD',
                'sort_order' => $index + 1,
                'is_active' => true,
                'is_published' => true,
                'published_at' => now(),
            ];

            TourPackage::updateOrCreate(
                ['tour_id' => $tour->id, 'slug' => $pkgData['slug']],
                $pkgData
            );
        }

        // Clean stale tiers if any
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => 'tarangire-materuni-tier-'.($i+1), $levels, array_keys($levels)))->delete();

        // Add 7 route stops matching exact coordinates
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Tarangire', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.8333', 'longitude' => '35.95', 'is_visible' => true],
            ['title' => 'Karatu', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.3333', 'longitude' => '35.6667', 'is_visible' => true],
            ['title' => 'Lake Manyara', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-3.6167', 'longitude' => '35.8167', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'day_number' => 3, 'stop_type' => 'park', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
            ['title' => 'Moshi', 'day_number' => 3, 'stop_type' => 'accommodation', 'latitude' => '-3.35', 'longitude' => '37.3333', 'is_visible' => true],
            ['title' => 'Materuni', 'day_number' => 4, 'stop_type' => 'end', 'latitude' => '-3.25', 'longitude' => '37.4', 'is_visible' => true],
        ]);
    }
}
