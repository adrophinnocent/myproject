<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAvailability;
use App\Models\TourInclusion;
use App\Models\TourItineraryStop;
use App\Models\TourPriceTier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DayTripsSeeder extends Seeder
{
    public function run(): void
    {
        $dayTrips = [
            [
                'title' => 'Materuni Waterfalls & Coffee Tour',
                'slug' => 'materuni-waterfalls-coffee-tour',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'full_day',
                'duration_days' => 1,
                'difficulty_level' => 'Moderate',
                'departure_location' => 'Moshi / Arusha',
                'return_location' => 'Moshi / Arusha',
                'start_time' => '08:30 AM',
                'end_time' => '04:30 PM',
                'price' => 65.00,
                'child_price' => 40.00,
                'infant_price' => 0.00,
                'net_cost' => 38.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 20,
                'cutoff_hours' => 12,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Experience Chagga culture, roast your own organic coffee, and hike to the magnificent 70-meter Materuni Waterfall.',
                'description' => 'Nestled on the fertile slopes of Mount Kilimanjaro, Materuni village offers an immersive cultural and nature day tour. Hike through lush banana and coffee plantations to a stunning 70m waterfall, followed by a hands-on Chagga coffee brewing session with traditional songs and a local lunch.',
                'meta_title' => 'Materuni Waterfalls & Coffee Tour — Day Trip',
                'meta_description' => 'Book the Materuni Waterfalls & Coffee Tour in Moshi. Hike lush slopes, roast Chagga coffee, and swim in cool mountain waters.',
                'cancellation_policy' => 'Full refund up to 24 hours before tour start. 50% refund within 24 hours.',
                'weather_policy' => 'Tours operate rain or shine. Waterproof gear provided upon request.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 3, 'discount_percent' => 5.00],
                    ['min_people' => 4, 'max_people' => 6, 'discount_percent' => 10.00],
                    ['min_people' => 7, 'max_people' => 12, 'discount_percent' => 15.00],
                ],
                'stops' => [
                    ['time' => '08:30 AM', 'title' => 'Hotel Pickup', 'description' => 'Pickup from hotel in Moshi or Arusha in clean private vehicle.'],
                    ['time' => '09:30 AM', 'title' => 'Materuni Village Arrival & Hike', 'description' => 'Guided 45-minute scenic hike through banana trees to Materuni Waterfall.'],
                    ['time' => '11:30 AM', 'title' => 'Waterfall Swimming & Relaxation', 'description' => 'Enjoy the refreshing waterfall spray and swim in mountain waters.'],
                    ['time' => '01:00 PM', 'title' => 'Traditional Chagga Lunch', 'description' => 'Savor authentic hot Tanzanian local buffet.'],
                    ['time' => '02:00 PM', 'title' => 'Coffee Farm & Roasting Workshop', 'description' => 'Hand-pick, husk, roast, and grind organic coffee with local Chagga songs.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => 'Private transport to and from hotel'],
                    ['type' => 'include', 'text' => 'Professional English-speaking local guide'],
                    ['type' => 'include', 'text' => 'All village & waterfall entry permits'],
                    ['type' => 'include', 'text' => 'Traditional Chagga lunch & bottled water'],
                    ['type' => 'exclude', 'text' => 'Personal tips & alcoholic drinks'],
                ],
            ],
            [
                'title' => 'Chemka Hot Springs',
                'slug' => 'chemka-hot-springs-day-tour',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'full_day',
                'duration_days' => 1,
                'difficulty_level' => 'Easy',
                'departure_location' => 'Moshi / Arusha',
                'return_location' => 'Moshi / Arusha',
                'start_time' => '09:00 AM',
                'end_time' => '04:00 PM',
                'price' => 60.00,
                'child_price' => 35.00,
                'infant_price' => 0.00,
                'net_cost' => 35.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 25,
                'cutoff_hours' => 12,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Relax and swim in crystal-clear turquoise geothermal waters surrounded by ancient fig trees.',
                'description' => 'Chemka (Kikuletwa) Hot Springs is an oasis in the middle of a semi-arid landscape. Underground geothermal springs create a natural warm turquoise pool shaded by massive fig trees.',
                'meta_title' => 'Chemka Hot Springs Day Tour — Kikuletwa Oasis',
                'meta_description' => 'Swim in crystal clear geothermal waters at Chemka Hot Springs. Hotel pickup from Moshi & Arusha with fresh BBQ lunch included.',
                'cancellation_policy' => 'Full refund 24 hours prior to departure.',
                'weather_policy' => 'Tours run daily.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 4, 'discount_percent' => 5.00],
                    ['min_people' => 5, 'max_people' => 10, 'discount_percent' => 12.00],
                ],
                'stops' => [
                    ['time' => '09:00 AM', 'title' => 'Hotel Departure', 'description' => 'Drive through scenic baobab and acacia countryside.'],
                    ['time' => '10:30 AM', 'title' => 'Arrive at Chemka Oasis', 'description' => 'Briefing and entry to the warm spring pool.'],
                    ['time' => '01:00 PM', 'title' => 'Fresh Hot Lunch', 'description' => 'Enjoy grilled chips, chicken, or vegetarian lunch.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => 'Return private transfer'],
                    ['type' => 'include', 'text' => 'Spring entry fee & life jacket rental'],
                    ['type' => 'include', 'text' => 'Hot lunch & beverages'],
                    ['type' => 'exclude', 'text' => 'Personal items & souvenirs'],
                ],
            ],
            [
                'title' => 'Kilimanjaro Day Hike',
                'slug' => 'kilimanjaro-day-hike-marangu',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'full_day',
                'duration_days' => 1,
                'difficulty_level' => 'Challenging',
                'departure_location' => 'Moshi / Arusha',
                'return_location' => 'Moshi / Arusha',
                'start_time' => '07:00 AM',
                'end_time' => '05:30 PM',
                'price' => 140.00,
                'child_price' => 95.00,
                'infant_price' => 0.00,
                'net_cost' => 85.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 15,
                'cutoff_hours' => 18,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Hike through Mount Kilimanjaro rainforest to Mandara Hut (2,700m) and see blue monkeys.',
                'description' => 'Trek on Africa\'s highest peak without committing to a multi-day summit climb. Follow Marangu Route through dense rainforest teeming with Colobus monkeys to Mandara Hut and Maundi Crater.',
                'meta_title' => 'Kilimanjaro Day Hike via Marangu Route',
                'meta_description' => 'Hike Mount Kilimanjaro in one day! Reach Mandara Hut (2,700m) with certified mountain guides, park fees & lunch included.',
                'cancellation_policy' => 'Full refund up to 48 hours before hike.',
                'weather_policy' => 'Operates in rain or shine.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 4, 'discount_percent' => 8.00],
                    ['min_people' => 5, 'max_people' => 10, 'discount_percent' => 15.00],
                ],
                'stops' => [
                    ['time' => '07:00 AM', 'title' => 'Drive to Marangu Gate', 'description' => 'Registration and permit verification at Kilimanjaro National Park gate (1,800m).'],
                    ['time' => '08:30 AM', 'title' => 'Rainforest Trek Begins', 'description' => 'Ascend 3-4 hours through moss-covered rainforest canopy.'],
                    ['time' => '12:30 PM', 'title' => 'Reach Mandara Hut & Maundi Crater', 'description' => 'Lunch at Mandara Hut (2,700m) and walk to Maundi Crater for panoramic views of Kenya.'],
                    ['time' => '02:00 PM', 'title' => 'Descent Trek', 'description' => 'Descend back down to Marangu Gate.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => 'Kilimanjaro National Park conservation & rescue fees'],
                    ['type' => 'include', 'text' => 'Licensed mountain guide & porter'],
                    ['type' => 'include', 'text' => 'Packed lunchbox & bottled mineral water'],
                    ['type' => 'exclude', 'text' => 'Trekking boots & warm jacket rental'],
                ],
            ],
            [
                'title' => 'Tarangire Day Safari',
                'slug' => 'tarangire-national-park-day-safari',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'full_day',
                'duration_days' => 1,
                'difficulty_level' => 'Easy',
                'departure_location' => 'Arusha / Moshi',
                'return_location' => 'Arusha / Moshi',
                'start_time' => '06:00 AM',
                'end_time' => '06:00 PM',
                'price' => 220.00,
                'child_price' => 140.00,
                'infant_price' => 0.00,
                'net_cost' => 140.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 12,
                'cutoff_hours' => 12,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Witness massive elephant herds and tree-climbing lions among ancient baobab trees.',
                'description' => 'Tarangire National Park boasts one of Africa\'s highest concentrations of elephants. Spend a full day on game drives along the Tarangire River spotting lions, leopards, giraffes, zebras, and hundreds of bird species.',
                'meta_title' => 'Tarangire Day Safari from Arusha — Elephant Kingdom',
                'meta_description' => 'Full day Tarangire National Park game drive in 4x4 pop-up roof land cruiser with professional guide & park entry fees.',
                'cancellation_policy' => 'Full refund up to 72 hours before safari.',
                'weather_policy' => 'All-weather 4x4 Land Cruisers ensure safe travel.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 3, 'discount_percent' => 10.00],
                    ['min_people' => 4, 'max_people' => 6, 'discount_percent' => 18.00],
                ],
                'stops' => [
                    ['time' => '06:00 AM', 'title' => 'Early Departure from Arusha', 'description' => '2-hour drive in custom 4x4 Safari Land Cruiser.'],
                    ['time' => '08:30 AM', 'title' => 'Morning Game Drive', 'description' => 'Explore riverbanks and baobab trees teeming with wildlife.'],
                    ['time' => '12:30 PM', 'title' => 'Picnic Lunch overlooking Tarangire River', 'description' => 'Enjoy hot picnic lunch while watching elephants drink below.'],
                    ['time' => '02:00 PM', 'title' => 'Afternoon Game Drive', 'description' => 'Track predators and plains game before return drive.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => '4x4 Safari Land Cruiser with pop-up roof'],
                    ['type' => 'include', 'text' => 'Tarangire National Park entry & transit fees'],
                    ['type' => 'include', 'text' => 'Professional safari guide & binoculars'],
                    ['type' => 'include', 'text' => 'Picnic lunchbox & unlimited mineral water'],
                    ['type' => 'exclude', 'text' => 'Alcoholic beverages & personal tips'],
                ],
            ],
            [
                'title' => 'Lake Manyara Day Safari',
                'slug' => 'lake-manyara-national-park-day-safari',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'full_day',
                'duration_days' => 1,
                'difficulty_level' => 'Easy',
                'departure_location' => 'Arusha / Moshi',
                'return_location' => 'Arusha / Moshi',
                'start_time' => '06:30 AM',
                'end_time' => '05:30 PM',
                'price' => 200.00,
                'child_price' => 130.00,
                'infant_price' => 0.00,
                'net_cost' => 130.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 12,
                'cutoff_hours' => 12,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Discover flamingos, tree-climbing lions, and lush groundwater forests beneath the Great Rift Valley escarpment.',
                'description' => 'Lake Manyara offers diverse habitats in a compact area—from evergreen groundwater forests filled with baboons to pink flamingo-dusted alkaline shores and Rift Valley views.',
                'meta_title' => 'Lake Manyara Day Safari — Rift Valley Wildlife',
                'meta_description' => 'Book a Lake Manyara Day Safari from Arusha. See flamingos, hippos, and tree-climbing lions in a 4x4 Land Cruiser.',
                'cancellation_policy' => 'Full refund up to 72 hours prior.',
                'weather_policy' => 'Operates daily.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 3, 'discount_percent' => 10.00],
                    ['min_people' => 4, 'max_people' => 6, 'discount_percent' => 18.00],
                ],
                'stops' => [
                    ['time' => '06:30 AM', 'title' => 'Arusha Departure', 'description' => 'Drive through Mto wa Mbu village to park entrance.'],
                    ['time' => '09:00 AM', 'title' => 'Forest & Lake Shore Game Drive', 'description' => 'Spot baboons, elephants, flamingos, and hippos.'],
                    ['time' => '01:00 PM', 'title' => 'Picnic Lunch at Hippo Pool', 'description' => 'Hot lunch surrounded by wilderness.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => 'Private 4x4 Safari Vehicle'],
                    ['type' => 'include', 'text' => 'Lake Manyara National Park gate fees'],
                    ['type' => 'include', 'text' => 'Driver-guide & picnic lunch'],
                    ['type' => 'exclude', 'text' => 'Tipping & optional Treetop Walkway fee'],
                ],
            ],
            [
                'title' => 'Moshi Town & Local Market Tour',
                'slug' => 'moshi-town-local-market-tour',
                'tour_type_enum' => 'day_trip',
                'duration_type' => 'half_day',
                'duration_days' => 1,
                'difficulty_level' => 'Easy',
                'departure_location' => 'Moshi',
                'return_location' => 'Moshi',
                'start_time' => '09:00 AM',
                'end_time' => '01:00 PM',
                'price' => 40.00,
                'child_price' => 25.00,
                'infant_price' => 0.00,
                'net_cost' => 22.00,
                'deposit_percent' => 30,
                'capacity_per_day' => 15,
                'cutoff_hours' => 6,
                'is_published' => true,
                'is_featured' => true,
                'short_description' => 'Walk through Moshi\'s vibrant food markets, historic railway station, and taste local street delicacies with a guide.',
                'description' => 'Get to know Moshi town like a local! Stroll through bustling spice and fruit markets, visit the colonial-era train station with Kilimanjaro views, taste local street snacks, and shop for authentic Tanzanian souvenirs.',
                'meta_title' => 'Moshi Town & Local Market Walking Tour',
                'meta_description' => 'Explore Moshi town on a guided walking tour. Visit food markets, taste local coffee & food, with local guide included.',
                'cancellation_policy' => 'Free cancellation up to 12 hours before start.',
                'weather_policy' => 'Rain jackets provided if needed.',
                'tiers' => [
                    ['min_people' => 1, 'max_people' => 1, 'discount_percent' => 0.00],
                    ['min_people' => 2, 'max_people' => 4, 'discount_percent' => 10.00],
                ],
                'stops' => [
                    ['time' => '09:00 AM', 'title' => 'Moshi Main Market', 'description' => 'Explore fresh fruits, spices, and vibrant textiles.'],
                    ['time' => '10:30 AM', 'title' => 'Old Railway Station', 'description' => 'Historic station with views of Mount Kilimanjaro peak.'],
                    ['time' => '11:45 AM', 'title' => 'Local Street Food Tasting', 'description' => 'Sample fresh local bites, tropical fruits, and Tanzanian tea.'],
                ],
                'inclusions' => [
                    ['type' => 'include', 'text' => 'Local walking tour guide'],
                    ['type' => 'include', 'text' => 'Market entrance & food tastings'],
                    ['type' => 'exclude', 'text' => 'Personal shopping & hotel transfers'],
                ],
            ],
        ];

        foreach ($dayTrips as $dtData) {
            $tiers = $dtData['tiers'] ?? [];
            $stops = $dtData['stops'] ?? [];
            $inclusions = $dtData['inclusions'] ?? [];

            unset($dtData['tiers'], $dtData['stops'], $dtData['inclusions']);

            $tour = Tour::updateOrCreate(
                ['slug' => $dtData['slug']],
                $dtData
            );

            // Seed price tiers
            TourPriceTier::where('tour_id', $tour->id)->delete();
            foreach ($tiers as $t) {
                TourPriceTier::create([
                    'tour_id' => $tour->id,
                    'min_people' => $t['min_people'],
                    'max_people' => $t['max_people'],
                    'discount_percent' => $t['discount_percent'],
                ]);
            }

            // Seed itinerary stops
            TourItineraryStop::where('tour_id', $tour->id)->delete();
            foreach ($stops as $idx => $s) {
                TourItineraryStop::create([
                    'tour_id' => $tour->id,
                    'time' => $s['time'],
                    'title' => $s['title'],
                    'description' => $s['description'],
                    'sort_order' => $idx + 1,
                ]);
            }

            // Seed inclusions
            TourInclusion::where('tour_id', $tour->id)->delete();
            foreach ($inclusions as $idx => $inc) {
                TourInclusion::create([
                    'tour_id' => $tour->id,
                    'type' => $inc['type'],
                    'text' => $inc['text'],
                    'sort_order' => $idx + 1,
                ]);
            }

            // Seed 7-day availabilities (All open by default)
            TourAvailability::where('tour_id', $tour->id)->delete();
            for ($w = 0; $w <= 6; $w++) {
                TourAvailability::create([
                    'tour_id' => $tour->id,
                    'weekday' => $w,
                    'is_open' => true,
                ]);
            }
        }
    }
}
