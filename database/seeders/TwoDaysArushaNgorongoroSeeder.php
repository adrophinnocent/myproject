<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TwoDaysArushaNgorongoroSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'ngorongoro'], ['name' => 'Ngorongoro Crater', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '2 Days Arusha & Ngorongoro Crater Safari',
            'slug' => 'arusha-ngorongoro-2-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Two days that combine a gentle game drive in Arusha National Park with an early descent into the Ngorongoro Crater.',
            'description' => '<p>You start with Arusha National Park, a short drive from Arusha city center, where lush montane forest, scenic Momella Lakes, and soaring giraffes make for an easy and refreshing first morning of wildlife viewing. In the afternoon, you travel west across the Great Rift Valley, climbing onto the Ngorongoro crater highlands to spend the night in Karatu.</p><p>Day two begins before dawn. As the sun rises over the caldera rim, you descend the steep 600-meter crater road onto the crater floor. Spend a full morning tracking the endangered black rhinoceros, lion prides, large bull elephants, buffalo, hippos, and pink flamingoes along Lake Magadi. Enjoy a picnic lunch at the hippo pool before ascending the rim and returning to Arusha in the late afternoon.</p><p>This is the shortest 2-day Tanzania safari itinerary that includes the world-famous Ngorongoro Crater. It is custom-designed for travellers with a short layover, business travellers with two free days between meetings, or climbers seeking a relaxing wildlife warm-up before ascending Mount Kilimanjaro.</p>',
            'highlights' => [
                'Giraffes, colobus monkeys, and flamingos in Arusha National Park',
                'Early morning descent into Ngorongoro Crater at golden sunrise',
                'Prime opportunity to spot the rare and endangered black rhinoceros',
                'Overnight stay on the scenic Ngorongoro crater highlands in Karatu',
                'Custom 4x4 Toyota Land Cruiser with pop-up roof and expert driver-guide',
                'Small group maximum of 6 guests for personalized guiding attention',
                'The shortest multi-day safari itinerary that includes the Ngorongoro Crater',
                'Ideal wildlife warm-up safari before or after climbing Mount Kilimanjaro',
            ],
            'price' => 908,
            'price_note' => 'From USD 908 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'child_price' => 635,
            'duration_days' => 2,
            'duration_nights' => 1,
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
            'location_name' => 'Arusha • Ngorongoro Crater',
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
            'meta_title' => '2 Days Arusha & Ngorongoro Crater Safari',
            'meta_description' => '2-day Tanzania safari: Arusha National Park and a morning on the floor of Ngorongoro Crater. E1-E5 lodges from $908 per person.',
            'meta_keywords' => '2 days Arusha Ngorongoro safari, 2 day Tanzania safari, Ngorongoro Crater tour, Arusha National Park safari, short safari from Arusha',
            'focus_keyword' => '2 days Arusha Ngorongoro safari',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-ngorongoro-2-days',
            'og_title' => '2 Days Arusha & Ngorongoro Crater Safari',
            'og_description' => '2-day Tanzania safari: Arusha National Park and a morning on the floor of Ngorongoro Crater. E1-E5 lodges from $908 per person.',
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
                'The crater rim can be cold at night and early morning - bring a warm layer.',
                'Tipping is customary but not compulsory; USD 10-20 per guest per day for the guide is typical.',
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Arusha National Park to Karatu Highlands',
                    'route' => 'Arusha - Arusha National Park - Karatu',
                    'destination' => 'Arusha National Park / Karatu',
                    'description' => 'Morning game drive in Arusha National Park, exploring montane rainforests, Momella Lakes, and observing giraffes, black-and-white colobus monkeys, and buffalo. Picnic lunch in the park, then drive west across the Rift Valley to Karatu on the crater highlands for dinner and overnight stay.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Ngorongoro Crater Floor Safari to Arusha',
                    'route' => 'Karatu - Ngorongoro Crater - Arusha',
                    'destination' => 'Ngorongoro Crater / Arusha',
                    'description' => 'Early descent at dawn down the 600-meter crater rim road onto the Ngorongoro Crater floor. Spend a full morning game viewing in search of black rhinos, lions, elephants, hippos, and flamingos. Enjoy a picnic lunch near the hippo pool, then ascend the rim and return to Arusha in the evening.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'How early do we leave for the crater?', 'answer' => 'We leave Karatu around 6am so we are at the crater gate when it opens. The early start is worth it - the light is beautiful and the animals are active.'],
                ['question' => 'Will I see a rhino?', 'answer' => 'Ngorongoro is one of the most reliable places in Tanzania for black rhino, but no sighting is guaranteed. Your guide will scan the crater floor from the rim at dawn.'],
                ['question' => 'Is this safari suitable before climbing Kilimanjaro?', 'answer' => 'Yes. It is short, low-altitude and a good way to acclimatise and see wildlife before the climb.'],
                ['question' => 'What is the accommodation in Karatu?', 'answer' => 'Comfortable lodges on the crater highlands. E1 uses Omega View Lodge, E5 uses Manyara Best View Lodge.'],
                ['question' => 'Can I add a third day?', 'answer' => 'Yes. The three-day Arusha-Manyara-Ngorongoro safari adds Lake Manyara and a night in Arusha.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about five years old. The crater day is long but the wildlife is constant.'],
                ['question' => 'What should I bring?', 'answer' => 'A warm layer for the early morning on the crater rim, sun protection, binoculars and a camera.'],
                ['question' => 'What is included?', 'answer' => 'One night of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and crater fees, and drinking water. Tips and personal items are extra.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 80, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 550, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 60, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 120, 'description' => 'Quoted on request.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'arusha-ngorongoro-2-days'], $tourData);

        // 5 Accommodation Collection Tiers (E1 to E5)
        $levels = [
            [
                'name' => 'E1 — Entry Collection',
                'price' => 908,
                'night1' => 'Charity Hotel, Arusha',
                'night2' => 'Omega View Lodge, Karatu',
            ],
            [
                'name' => 'E2 — Standard Collection',
                'price' => 974,
                'night1' => 'Summit Lodge, Arusha',
                'night2' => 'Olea Farm Lodge, Karatu',
            ],
            [
                'name' => 'E3 — Comfort Collection',
                'price' => 1016,
                'night1' => 'Kibo Palace Hotel, Arusha',
                'night2' => 'Olea Farm Lodge, Karatu',
            ],
            [
                'name' => 'E4 — Premium Collection',
                'price' => 1198,
                'night1' => 'Arusha Serena Hotel',
                'night2' => 'Manyara Serena Safari Lodge',
            ],
            [
                'name' => 'E5 — Luxury Collection',
                'price' => 1380,
                'night1' => 'Gran Melia Arusha',
                'night2' => 'Manyara Best View Lodge',
            ],
        ];

        foreach ($levels as $index => $level) {
            $pkgData = [
                'name' => $level['name'],
                'slug' => 'arusha-ngorongoro-2-days-tier-'.($index + 1),
                'description' => 'Night 1 (Arusha): '.$level['night1'].' · Night 2 (Karatu): '.$level['night2'].'.',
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
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => 'arusha-ngorongoro-2-days-tier-'.($i+1), $levels, array_keys($levels)))->delete();

        // Add 4 route stops
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Arusha National Park', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.25', 'longitude' => '36.75', 'is_visible' => true],
            ['title' => 'Karatu', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.3333', 'longitude' => '35.6667', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'day_number' => 2, 'stop_type' => 'end', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
        ]);
    }
}
