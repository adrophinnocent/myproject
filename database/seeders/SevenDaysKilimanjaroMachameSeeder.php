<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class SevenDaysKilimanjaroMachameSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'kilimanjaro-trekking'], ['name' => 'Kilimanjaro Trekking', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'kilimanjaro'], ['name' => 'Mount Kilimanjaro', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '7 Days Mount Kilimanjaro Climbing — Machame Route',
            'slug' => '7-days-kilimanjaro-machame-route',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'kilimanjaro',
            'tour_type' => 'Kilimanjaro Trekking',
            'operator' => 'Twina Safaris',
            'short_description' => 'The famous 7-day Machame Route ("Whiskey Route") offering scenic views, high acclimatisation profile, and high summit success rate.',
            'description' => '<p>The 7-day Machame Route is widely considered the most popular and scenic trekking trail on Mount Kilimanjaro. Known for its "climb high, sleep low" acclimatisation profile, this route provides climbers with optimal altitude adjustment leading up to Uhuru Peak at 5,895 meters above sea level.</p><p>You will trek through five distinct climate zones: tropical rainforest, heath and moorland, alpine desert, and arctic summit zone. Accompanied by experienced Twina Safaris guides, chefs, and porters, you will sleep in high-quality mountain tents and enjoy freshly prepared hot meals each day.</p>',
            'highlights' => [
                'Summit Uhuru Peak (5,895m) — the highest point in Africa',
                'Optimal "climb high, sleep low" acclimatisation profile for 90%+ success rate',
                'Trek through rainforest, Shira Plateau, Lava Tower (4,630m), and Barranco Wall',
                'Professional Wilderness First Responder (WFR) mountain guides',
                'Full support crew with high guide-to-climber ratio',
                'Hot meals prepared daily by certified mountain chefs',
            ],
            'price' => 2150,
            'price_note' => 'From USD 2,150 per person including all park fees, rescue fees, crew wages, camping equipment, and meals.',
            'child_price' => 1720,
            'duration_days' => 7,
            'duration_nights' => 6,
            'start_time' => '07:30',
            'end_time' => '17:00',
            'departure_time' => '07:30',
            'group_size_min' => 1,
            'group_size_max' => 10,
            'difficulty_level' => 'challenging',
            'fitness_level' => 'Moderate to High',
            'accommodation_type' => 'Mountain Tents',
            'min_age' => 10,
            'max_age' => 75,
            'languages_offered' => ['English', 'Swahili'],
            'departure_location' => 'Moshi / Arusha',
            'return_location' => 'Moshi / Arusha',
            'location_name' => 'Mount Kilimanjaro • Machame Gate • Uhuru Peak',
            'latitude' => -3.0674,
            'longitude' => 37.3556,
            'is_published' => true,
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new' => false,
            'rating' => 4.9,
            'number_of_reviews' => 0,
            'meta_title' => '7 Days Kilimanjaro Machame Route Trekking',
            'meta_description' => '7-day Mount Kilimanjaro climb via Machame Route. Climb high, sleep low for top summit success. Experienced local guides & crew from $2,150.',
            'meta_keywords' => '7 days Machame route, Kilimanjaro climb 7 days, Mount Kilimanjaro trek, Whiskey route Kilimanjaro, Uhuru peak climb',
            'focus_keyword' => '7 days Machame route',
            'canonical_url' => 'https://twinasafaris.com/tours/7-days-kilimanjaro-machame-route',
            'og_title' => '7 Days Kilimanjaro Machame Route Trekking',
            'og_description' => '7-day Mount Kilimanjaro climb via Machame Route. Climb high, sleep low for top summit success.',
            'inclusions' => [
                'All KINAPA park entrance fees, camping fees, and rescue fees',
                'Professional WFR-certified mountain guides, chefs, and porters',
                '3 hot meals daily on the mountain plus drinking water',
                'High-quality 4-season mountain camping tents and mess tent',
                'Pulse oximeter for daily health checks and emergency oxygen bottle',
                'Transfers to Machame Gate and back from Mweka Gate',
            ],
            'exclusions' => [
                'International flights and Tanzania visa',
                'Tipping crew (recommended USD 250-350 per climber total)',
                'Personal trekking gear (sleeping bag, boots, down jacket)',
                'Travel and medical insurance covering high-altitude evacuation',
            ],
            'what_to_bring' => [
                'Thermal base layers, fleece, and waterproof gore-tex jacket',
                'Sub-zero sleeping bag (-10C to -15C rating)',
                'Broken-in waterproof hiking boots and gaiters',
                'Trekking poles, headlamp, and spare batteries',
            ],
            'good_to_know' => [
                'Preparation: Hikes with loaded pack for 2-3 months prior.',
                'Safety: Daily pulse oximeter monitoring by head guide.',
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure.',
            'refund_policy' => 'Refunds processed within 14 working days.',
            'weather_policy' => 'Treks operate year-round; dry months (Jan-Mar, Jun-Oct) are best.',
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Machame Gate (1,800m) to Machame Camp (3,010m)',
                    'route' => 'Machame Gate - Rainforest - Machame Camp',
                    'destination' => 'Machame Camp',
                    'description' => 'Registration at Machame Gate followed by a 5-6 hour hike through lush rainforest to Machame Camp.',
                    'meals' => 'Lunch, dinner',
                    'overnight' => 'Mountain Tent at Machame Camp',
                ],
                [
                    'day' => 2,
                    'title' => 'Machame Camp (3,010m) to Shira Camp (3,840m)',
                    'route' => 'Machame Camp - Shira Plateau - Shira Camp',
                    'destination' => 'Shira Camp',
                    'description' => 'Climb out of the forest into open moorland, ascending across the Shira Plateau to Shira Camp.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Shira Camp',
                ],
                [
                    'day' => 3,
                    'title' => 'Shira Camp (3,840m) via Lava Tower (4,630m) to Barranco (3,960m)',
                    'route' => 'Shira - Lava Tower - Barranco Valley',
                    'destination' => 'Barranco Camp',
                    'description' => 'Acclimatisation day! Ascend to Lava Tower at 4,630m for lunch, then descend to Barranco Camp for sleep.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Barranco Camp',
                ],
                [
                    'day' => 4,
                    'title' => 'Barranco Camp (3,960m) to Karanga Camp (3,995m)',
                    'route' => 'Barranco Wall - Karanga Valley',
                    'destination' => 'Karanga Camp',
                    'description' => 'Scramble up the impressive Barranco Wall, enjoying panoramic views before crossing valleys to Karanga Camp.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Karanga Camp',
                ],
                [
                    'day' => 5,
                    'title' => 'Karanga Camp (3,995m) to Barafu Base Camp (4,673m)',
                    'route' => 'Karanga - Barafu High Ridge',
                    'destination' => 'Barafu Camp',
                    'description' => 'Short steep hike to Barafu Camp. Early dinner and rest before midnight summit push.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Barafu Camp',
                ],
                [
                    'day' => 6,
                    'title' => 'Barafu Camp (4,673m) to Uhuru Peak (5,895m) to Mweka Camp (3,100m)',
                    'route' => 'Barafu - Stella Point - Uhuru Peak - Mweka Camp',
                    'destination' => 'Uhuru Peak & Mweka Camp',
                    'description' => 'Midnight ascent to Stella Point and Uhuru Peak for sunrise on Roof of Africa. Descend to Mweka Camp.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Mweka Camp',
                ],
                [
                    'day' => 7,
                    'title' => 'Mweka Camp (3,100m) to Mweka Gate (1,640m) to Moshi',
                    'route' => 'Mweka Camp - Forest Trail - Mweka Gate - Moshi',
                    'destination' => 'Moshi',
                    'description' => 'Final descent through rainforest to Mweka Gate. Receive summit certificates and transfer to Moshi hotel.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - trek ends',
                ],
            ],
            'faqs' => [
                ['question' => 'What is the summit success rate for 7-day Machame?', 'answer' => 'Over 90% thanks to the extra acclimatisation day at Lava Tower and Karanga.'],
                ['question' => 'Are tents provided?', 'answer' => 'Yes, heavy-duty 4-season 2-person tents are included.'],
            ],
            'extras' => [
                ['name' => 'Single Tent Supplement', 'price' => 100, 'description' => 'Private tent for entire trek.'],
                ['name' => 'Portable Toilet Tent', 'price' => 150, 'description' => 'Private Chemical Toilet for your party.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => '7-days-kilimanjaro-machame-route'], $tourData);

        TourPackage::updateOrCreate(
            ['tour_id' => $tour->id, 'slug' => '7-days-kilimanjaro-machame-standard'],
            [
                'name' => 'Machame Route 7 Days Standard Trek',
                'slug' => '7-days-kilimanjaro-machame-standard',
                'description' => 'Full 7-day guided trek including all park fees, rescue fees, camping gear, guide team, and hot meals.',
                'selling_price' => 2150,
                'adult_price' => 2150,
                'child_price' => 1720,
                'deposit_percentage' => 30,
                'currency' => 'USD',
                'sort_order' => 1,
                'is_active' => true,
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Machame Gate', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.1764', 'longitude' => '37.2408', 'is_visible' => true],
            ['title' => 'Machame Camp', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.1333', 'longitude' => '37.2500', 'is_visible' => true],
            ['title' => 'Shira Camp', 'day_number' => 2, 'stop_type' => 'accommodation', 'latitude' => '-3.1000', 'longitude' => '37.2667', 'is_visible' => true],
            ['title' => 'Lava Tower', 'day_number' => 3, 'stop_type' => 'activity', 'latitude' => '-3.0833', 'longitude' => '37.3000', 'is_visible' => true],
            ['title' => 'Barranco Camp', 'day_number' => 3, 'stop_type' => 'accommodation', 'latitude' => '-3.0833', 'longitude' => '37.3333', 'is_visible' => true],
            ['title' => 'Barafu High Camp', 'day_number' => 5, 'stop_type' => 'accommodation', 'latitude' => '-3.0667', 'longitude' => '37.3500', 'is_visible' => true],
            ['title' => 'Uhuru Peak (5,895m)', 'day_number' => 6, 'stop_type' => 'activity', 'latitude' => '-3.0674', 'longitude' => '37.3556', 'is_visible' => true],
            ['title' => 'Mweka Gate', 'day_number' => 7, 'stop_type' => 'end', 'latitude' => '-3.1833', 'longitude' => '37.3667', 'is_visible' => true],
        ]);
    }
}
