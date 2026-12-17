<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class FourDaysSerengetiNgorongoroTourSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '4 Days Tanzania Safari — Serengeti & Ngorongoro Crater',
            'slug' => 'serengeti-ngorongoro-4-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Four days devoted to the Serengeti and Ngorongoro, with two full game-drive days on the plains and a morning inside the crater.',
            'description' => '<p>This is the ultimate wildlife safari for travellers who want to spend real, uninterrupted time exploring Serengeti National Park rather than just passing through it. Leaving Arusha early, you travel west through the Ngorongoro Conservation Area, descending onto the world-famous Serengeti plains by afternoon for your first sunset game drive.</p><p>Days two and three are dedicated full days in the heart of Serengeti National Park. You will explore the game-rich Seronera Valley, granite kopjes, and river networks where resident lion prides, leopards, and cheetahs hunt. With two whole days on the plains, your professional Twina Safaris guide has the flexibility to range further into the Western Corridor or Northern Serengeti depending on seasonal Great Migration movements.</p><p>On the final morning, you ascend to the Ngorongoro Crater rim and plunge 600 meters down into the volcanic caldera for an intense morning of game viewing. Spot black rhinos, bull elephants, hippos, and flamingoes before returning to Arusha. It is our most wildlife-focused 4-day Tanzania safari itinerary, custom-tailored for photographers and passionate wildlife enthusiasts.</p>',
            'highlights' => [
                'Two full days of immersive game drives in Serengeti National Park',
                'Flexible tracking to Western Corridor or Northern plains depending on Great Migration movements',
                'Thrilling morning wildlife safari inside the UNESCO World Heritage Ngorongoro Crater',
                'Seronera River Valley exploration with resident lion prides, leopards, and cheetahs',
                'Handpicked authentic safari camps and lodges across 5 distinct accommodation tiers',
                'Custom 4x4 Toyota Land Cruiser with pop-up roof and expert local guide',
                'Small group maximum of 6 guests for personalized attention',
                'Prime 4-day itinerary designed for wildlife photographers and nature lovers',
            ],
            'price' => 2066,
            'price_note' => 'From USD 2,066 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'child_price' => 1446,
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
            'location_name' => 'Serengeti • Ngorongoro Crater',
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
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new' => false,
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'meta_title' => '4 Days Serengeti & Ngorongoro Crater Safari',
            'meta_description' => '4-day Tanzania safari with two full days in Serengeti National Park and a morning in Ngorongoro Crater. E1-E5 lodges from $2,066.',
            'meta_keywords' => '4 days Serengeti Ngorongoro safari, Serengeti safari 4 days, Ngorongoro Crater tour, Tanzania wildlife safari, Serengeti game drive',
            'focus_keyword' => '4 days Serengeti Ngorongoro safari',
            'canonical_url' => 'https://twinasafaris.com/tours/serengeti-ngorongoro-4-days',
            'og_title' => '4 Days Serengeti & Ngorongoro Crater Safari',
            'og_description' => '4-day Tanzania safari with two full days in Serengeti National Park and a morning in Ngorongoro Crater. E1-E5 lodges from $2,066.',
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
                    'title' => 'Arusha to Central Serengeti National Park via Ngorongoro Highlands',
                    'route' => 'Arusha - Ngorongoro Conservation Area - Serengeti',
                    'destination' => 'Serengeti National Park',
                    'description' => 'Early morning departure from Arusha driving west through the lush Ngorongoro Conservation Area. Pass through crater rim viewpoints before descending onto the sweeping golden plains of Central Serengeti. Enjoy an afternoon game drive tracking wildebeest herds and big cats before arriving at your camp for dinner and overnight stay.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Full Day Wildlife Exploration in Seronera Valley & Serengeti Kopjes',
                    'route' => 'Serengeti National Park - Seronera Valley',
                    'destination' => 'Central Serengeti / Seronera Valley',
                    'description' => 'A comprehensive full day dedicated to wildlife viewing in the central Seronera River Valley. Search for leopards resting in acacia branches, lion prides sunbathing on granite kopjes, and cheetahs surveying the open plains. Enjoy a bush picnic lunch under a shady tree, then continue afternoon game drives until sunset.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Second Full Day Great Migration & Predator Tracking',
                    'route' => 'Serengeti National Park - Western Corridor or Northern Plains',
                    'destination' => 'Serengeti National Park',
                    'description' => 'A second full day in Serengeti gives your expert guide total freedom to track wildlife hotspots further afield—heading towards the Western Corridor or Northern plains depending on Great Migration movements. Enjoy a picnic lunch amidst wild savannah, capturing remarkable wildlife photography opportunities.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Ngorongoro Crater Rim & Crater Floor Game Drive to Arusha',
                    'route' => 'Serengeti - Ngorongoro Crater - Arusha',
                    'destination' => 'Ngorongoro Crater / Arusha',
                    'description' => 'Early departure to Ngorongoro Crater. Plunge 600 meters down into the world\'s largest unbroken volcanic caldera for an unforgettable morning game drive. Encounter endangered black rhinos, flamingos at Lake Magadi, hippos, and bull elephants. Enjoy a picnic lunch near the hippo pool, then climb the rim and drive back to Arusha.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'Why two full days in the Serengeti?', 'answer' => 'The park is enormous - about 14,700 square kilometres. One day only scratches the surface. Two days let your guide follow the herds and spend time at a sighting instead of rushing to the next one.'],
                ['question' => 'Can we go to the northern Serengeti?', 'answer' => 'Yes, if the herds are there. From July to October the migration is often in the north, and we can adjust the route to follow it.'],
                ['question' => 'How long is the drive from Arusha?', 'answer' => 'About six to seven hours including stops. We leave early so you arrive in time for an afternoon game drive.'],
                ['question' => 'What are the Serengeti camps like?', 'answer' => 'E1-E3 use tented camps such as Serengeti Queens Camp and Tanzania Bush Camp. E4 and E5 use Serena and Melia safari lodges.'],
                ['question' => 'Is the crater still included?', 'answer' => 'Yes, on the final morning before the drive back to Arusha.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about five years old, though the long driving days suit older children better.'],
                ['question' => 'What should I bring?', 'answer' => 'A camera with a long lens, binoculars, spare batteries, a warm layer for early mornings and sun protection.'],
                ['question' => 'What is included?', 'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and conservation fees, and drinking water. Tips and personal items are extra.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 80, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 550, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 60, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 120, 'description' => 'Quoted on request.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'serengeti-ngorongoro-4-days'], $tourData);

        // 5 Accommodation Collection Tiers (E1 to E5) matching exact matrix
        $levels = [
            [
                'name' => 'E1 — Entry Collection',
                'price' => 2066,
                'night1' => 'Charity Hotel, Arusha',
                'night2' => 'Serengeti Queens Camp, Central',
                'night3' => 'Serengeti Queens Camp, Central',
                'night4' => 'Omega View Lodge, Karatu',
            ],
            [
                'name' => 'E2 — Standard Collection',
                'price' => 2142,
                'night1' => 'Summit Lodge, Arusha',
                'night2' => 'Tanzania Bush Camp, Central',
                'night3' => 'Tanzania Bush Camp, Central',
                'night4' => 'Olea Farm Lodge, Karatu',
            ],
            [
                'name' => 'E3 — Comfort Collection',
                'price' => 2352,
                'night1' => 'Kibo Palace Hotel, Arusha',
                'night2' => 'Tanzania Bush Camp, Central',
                'night3' => 'Tanzania Bush Camp, Central',
                'night4' => 'Ang\'ata Ngorongoro Camp',
            ],
            [
                'name' => 'E4 — Premium Collection',
                'price' => 2879,
                'night1' => 'Arusha Serena Hotel',
                'night2' => 'Serena Serengeti Safari Lodge',
                'night3' => 'Serena Serengeti Safari Lodge',
                'night4' => 'Serena Ngorongoro Safari Lodge',
            ],
            [
                'name' => 'E5 — Luxury Collection',
                'price' => 3969,
                'night1' => 'Gran Melia Arusha',
                'night2' => 'Melia Serengeti Safari Lodge',
                'night3' => 'Melia Serengeti Safari Lodge',
                'night4' => 'Ngorongoro Melia Safari Lodge',
            ],
        ];

        foreach ($levels as $index => $level) {
            $pkgData = [
                'name' => $level['name'],
                'slug' => 'serengeti-4-days-tier-'.($index + 1),
                'description' => 'Night 1 (Arusha): '.$level['night1'].' · Night 2 & 3: '.$level['night2'].' · Night 4 (Karatu/Ngorongoro): '.$level['night4'].'.',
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
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => 'serengeti-4-days-tier-'.($i+1), $levels, array_keys($levels)))->delete();

        // Add 5 route stops
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Ngorongoro Conservation Area', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
            ['title' => 'Serengeti Seronera Valley', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-2.4333', 'longitude' => '34.8333', 'is_visible' => true],
            ['title' => 'Serengeti Plains Circuit', 'day_number' => 3, 'stop_type' => 'activity', 'latitude' => '-2.4333', 'longitude' => '34.8333', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater Floor', 'day_number' => 4, 'stop_type' => 'end', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
        ]);
    }
}
