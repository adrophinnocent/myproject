<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SevenDaysKilimanjaroMachameSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'kilimanjaro-trekking'], ['name' => 'Kilimanjaro Trekking', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'kilimanjaro'], ['name' => 'Mount Kilimanjaro', 'is_active' => true, 'is_featured' => true]);

        $slug = '7-days-kilimanjaro-machame-route';

        $tourData = [
            'title' => '7 Days Mount Kilimanjaro Climbing — Machame Route',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'kilimanjaro',
            'tour_type' => 'Kilimanjaro Trekking',
            'operator' => 'Twina Safaris',
            'short_description' => 'The famous 7-day Machame Route ("Whiskey Route") offering scenic views across 5 climate zones, optimal Lava Tower acclimatisation, and high summit success to Uhuru Peak.',
            'description' => '<p>The 7-day Machame Route ("Whiskey Route") is Mount Kilimanjaro’s premier trekking trail. Famous for its optimal "climb high, sleep low" acclimatisation profile, this 7-day itinerary gives your body extra time to adapt to higher elevation before the final summit push to Uhuru Peak at 5,895 meters above sea level.</p><p>You will trek through five distinct climate zones: lush tropical rainforest, heath and moorland, alpine desert, and arctic summit glaciers. Accompanied by licensed Twina Safaris Wilderness First Responder (WFR) mountain guides, professional chefs, and dedicated porters, you will sleep in heavy-duty 4-season mountain camping tents and enjoy fresh, hot meals prepared daily.</p><p>Available as a Private Trekking Expedition for your party or small open group climbs starting from Moshi or Arusha.</p>',
            'highlights' => [
                'Summit Uhuru Peak (5,895m) — the highest point in Africa',
                'Optimal "climb high, sleep low" acclimatisation profile with Lava Tower (4,630m) & Karanga Camp (3,995m)',
                'Trek through rainforest, Shira Plateau, Lava Tower, Barranco Wall, and Karanga Valley',
                'Licensed Wilderness First Responder (WFR) mountain guides with high guide-to-climber ratio',
                'Full support crew adhering to KPAP fair treatment standards for porters',
                'Hot mountain meals prepared daily by certified mountain chefs',
                'Private mountain transfers from your hotel in Moshi or Arusha to Machame Gate and return from Mweka Gate',
            ],
            'price' => 2150.00,
            'price_note' => 'From USD 2,150 per person sharing. Includes all KINAPA park entrance fees, camping permits, 18% VAT, rescue fees, licensed guide crew, camping equipment, transfers, and 3 hot meals daily.',
            'price_basis' => 'base_price',
            'child_price' => 1720.00,
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Mount Kilimanjaro', 'Machame Gate', 'Shira Plateau', 'Lava Tower', 'Barranco Wall', 'Karanga Camp', 'Barafu Camp', 'Uhuru Peak', 'Mweka Gate'],
            'region' => 'Kilimanjaro Region',
            'country' => 'Tanzania',
            'starts_in' => 'Moshi / Arusha',
            'ends_in' => 'Moshi / Arusha',
            'departure_location' => 'Moshi / Arusha',
            'return_location' => 'Moshi / Arusha',
            'location_name' => 'Mount Kilimanjaro • Machame Gate • Uhuru Peak • Mweka Gate',
            'latitude' => -3.0674,
            'longitude' => 37.3556,
            'duration_days' => 7,
            'duration_nights' => 6,
            'nights' => 6,
            'duration_type' => 'Multi-day',
            'start_time' => '07:30',
            'end_time' => '17:00',
            'departure_time' => '07:30',
            'group_size_min' => 1,
            'group_size_max' => 10,
            'difficulty_level' => 'Challenging',
            'difficulty' => 'challenging',
            'fitness_level' => 'High (Requires 2-3 months of endurance training)',
            'accommodation_type' => '4-Season Mountain Camping Tents',
            'min_age' => 10,
            'max_age' => 75,
            'child_age_brackets' => [
                '10-15 child rate',
                '16+ adult rate',
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => [
                'Mountain Trekking',
                'High Altitude Hiking',
                'Camping',
                'Photography',
                'Nature Observation',
            ],
            'best_time_to_go' => [
                'January to March for dry weather and clearer skies',
                'June to October for main climbing season',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Machame Gate (1,800m) to Machame Camp (3,010m)',
                    'route' => 'Machame Gate - Rainforest - Machame Camp',
                    'destination' => 'Machame Camp',
                    'description' => 'Pickup from your hotel in Moshi or Arusha at 7:30 AM and private transfer to Machame Gate for registration. Begin your trek through dense tropical rainforest filled with moss-covered ancient trees and colobus monkeys. Reach Machame Camp in the late afternoon for hot tea and dinner.',
                    'meals' => 'Lunch, dinner',
                    'overnight' => 'Mountain Tent at Machame Camp (3,010m)',
                ],
                [
                    'day' => 2,
                    'title' => 'Machame Camp (3,010m) to Shira Camp (3,840m)',
                    'route' => 'Machame Camp - Shira Plateau - Shira Camp',
                    'destination' => 'Shira Camp',
                    'description' => 'Ascend out of the rainforest canopy onto the rocky ridge of heath and moorland. Cross the expansive Shira Plateau with panoramic views of Kibo Peak and Mount Meru. Arrive at Shira Camp (3,840m) for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Shira Camp (3,840m)',
                ],
                [
                    'day' => 3,
                    'title' => 'Shira Camp (3,840m) via Lava Tower (4,630m) to Barranco (3,960m)',
                    'route' => 'Shira - Lava Tower - Barranco Valley',
                    'destination' => 'Barranco Camp',
                    'description' => 'Essential acclimatisation day! Trek east up to the volcanic Lava Tower at 4,630m for lunch and rest. Descend through the Great Barranco Valley to Barranco Camp (3,960m) under the majestic Barranco Wall, allowing your body to adapt effectively.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Barranco Camp (3,960m)',
                ],
                [
                    'day' => 4,
                    'title' => 'Barranco Camp (3,960m) to Karanga Camp (3,995m)',
                    'route' => 'Barranco Wall - Karanga Valley',
                    'destination' => 'Karanga Camp',
                    'description' => 'Hike up the famous Barranco Wall ("Breakfast Wall") using non-technical scrambling. Enjoy stunning alpine views before descending into Karanga Valley and climbing up to Karanga Camp (3,995m). Short hiking day dedicated to acclimatisation.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Karanga Camp (3,995m)',
                ],
                [
                    'day' => 5,
                    'title' => 'Karanga Camp (3,995m) to Barafu Base Camp (4,673m)',
                    'route' => 'Karanga - Barafu High Ridge',
                    'destination' => 'Barafu Camp',
                    'description' => 'Ascend through barren alpine desert terrain along the ridge to Barafu High Camp (4,673m). Prepare your gear, enjoy an early dinner at 5:00 PM, and rest before the midnight summit attempt.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Barafu Camp (4,673m)',
                ],
                [
                    'day' => 6,
                    'title' => 'Barafu Camp (4,673m) to Uhuru Peak (5,895m) to Mweka Camp (3,100m)',
                    'route' => 'Barafu - Stella Point - Uhuru Peak - Mweka Camp',
                    'destination' => 'Uhuru Peak & Mweka Camp',
                    'description' => 'Summit Day! Begin your steep trek at midnight under headlamps up scree slopes to Stella Point (5,756m) on the crater rim. Continue 1 hour along the snow rim to Uhuru Peak (5,895m) for sunrise on the Roof of Africa. Descend back to Barafu for rest and brunch, then descend to Mweka Camp (3,100m).',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Mountain Tent at Mweka Camp (3,100m)',
                ],
                [
                    'day' => 7,
                    'title' => 'Mweka Camp (3,100m) to Mweka Gate (1,640m) to Moshi/Arusha',
                    'route' => 'Mweka Camp - Forest Trail - Mweka Gate - Moshi',
                    'destination' => 'Moshi / Arusha',
                    'description' => 'Final descent through lush rainforest to Mweka Gate (1,640m). Receive your official Kilimanjaro summit certificates, celebrate with your mountain crew, and take a private vehicle transfer back to your hotel in Moshi or Arusha.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - trek ends',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How difficult is the 7-day Machame Route?',
                    'answer' => 'The Machame Route is rated as Challenging due to steep ascents, high altitude, and long hiking days. Good physical fitness and 2-3 months of prior leg and cardio training are recommended.',
                ],
                [
                    'question' => 'When is the best time of year to trek the Machame Route?',
                    'answer' => 'The dry seasons from January to March and June to October offer the clearest skies, best views, and dry trails on Mount Kilimanjaro.',
                ],
                [
                    'question' => 'Why is the 7-day route better for acclimatisation than 6 days?',
                    'answer' => 'The 7-day itinerary adds a dedicated acclimatisation day at Karanga Camp after descending from Lava Tower (4,630m), significantly boosting your body\'s altitude adaptation before the summit push.',
                ],
                [
                    'question' => 'What camping equipment is provided by Twina Safaris?',
                    'answer' => 'We supply heavy-duty 4-season 2-person mountain tents, an insulated mess tent with camp chairs and dining table, all cooking equipment, and emergency oxygen bottles with daily pulse oximeter monitoring.',
                ],
                [
                    'question' => 'What meals and drinking water are served during the trek?',
                    'answer' => 'Certified mountain chefs prepare three hot, nutritious meals daily (carbohydrate-rich with fresh fruits, soups, and vegetables). Pure mountain stream water is boiled and filtered daily for your hydration bladders.',
                ],
                [
                    'question' => 'What are the guide and porter ratios?',
                    'answer' => 'Our lead guides are Wilderness First Responder (WFR) certified with over 10 years of Kilimanjaro experience. We maintain a high staff-to-climber ratio (typically 3 to 4 porters and guides per climber) adhering to KPAP fair treatment standards.',
                ],
                [
                    'question' => 'Is travel insurance required for climbing Kilimanjaro?',
                    'answer' => 'Yes, travel insurance covering high-altitude trekking up to 6,000 meters and medical evacuation (helicopter rescue) is compulsory for all climbers.',
                ],
                [
                    'question' => 'What is the customary tipping amount for the mountain crew?',
                    'answer' => 'Tipping is customary and divided among guides, chef, and porters. Recommended total crew tip is approximately USD 250 to USD 350 per climber for the entire 7-day trek.',
                ],
                [
                    'question' => 'Are Kilimanjaro National Park fees included in the price?',
                    'answer' => 'Yes, all KINAPA park entrance fees, camping permits, crater fees, 18% VAT, and emergency rescue fees are 100% included in the base package price.',
                ],
                [
                    'question' => 'What is the deposit and cancellation policy?',
                    'answer' => 'A 30% deposit confirms your climb. Free cancellation with full refund is available up to 30 days prior to departure.',
                ],
            ],
            'extras' => [
                ['name' => 'Single Tent Supplement', 'price' => 100, 'description' => 'Private tent for entire trek.'],
                ['name' => 'Private Portable Toilet Tent', 'price' => 150, 'description' => 'Private Chemical Toilet for your party.'],
            ],
            'is_published' => true,
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new' => false,
            'rating' => 4.9,
            'number_of_reviews' => 0,
            'meta_title' => '7-Day Machame Route Kilimanjaro Trek | Twina Safaris',
            'meta_description' => 'Climb Mount Kilimanjaro on the 7-day Machame Route (\'Whiskey Route\'). Enjoy optimal acclimatisation via Lava Tower, Barranco Wall & Uhuru Peak (5,895m). From $2,150.',
            'meta_keywords' => '7-Day Machame Route Kilimanjaro Trek, 7 day Machame route, Kilimanjaro climb 7 days, Mount Kilimanjaro trek, Whiskey route Kilimanjaro, Uhuru peak climb, Kilimanjaro trekking Moshi',
            'focus_keyword' => '7-Day Machame Route Kilimanjaro Trek',
            'canonical_url' => 'https://twinasafaris.com/tours/tour/7-days-kilimanjaro-machame-route.html',
            'og_title' => '7-Day Machame Route Kilimanjaro Trek | Twina Safaris',
            'og_description' => 'Climb Mount Kilimanjaro on the 7-day Machame Route (\'Whiskey Route\'). Enjoy optimal acclimatisation via Lava Tower, Barranco Wall & Uhuru Peak (5,895m).',
            'seo_title' => '7-Day Machame Route Kilimanjaro Trek | Twina Safaris',
            'seo_description' => 'Climb Mount Kilimanjaro on the 7-day Machame Route (\'Whiskey Route\'). Enjoy optimal acclimatisation via Lava Tower, Barranco Wall & Uhuru Peak (5,895m).',
            'seo_focus_keyword' => '7-Day Machame Route Kilimanjaro Trek',
            'seo_secondary_keywords' => [
                '7 day Machame route',
                'Kilimanjaro climb 7 days',
                'Mount Kilimanjaro trek',
                'Whiskey route Kilimanjaro',
                'Uhuru peak climb',
                'Kilimanjaro trekking Moshi',
            ],
            'seo_slug' => $slug,
            'inclusions' => [
                'All KINAPA park entrance fees, camping fees, 18% VAT, and rescue fees',
                'Professional WFR-certified mountain guides, chefs, and porters',
                '3 hot meals daily on the mountain plus purified drinking water',
                'High-quality 4-season mountain camping tents, mess tent, tables, and chairs',
                'Daily pulse oximeter health checks and emergency oxygen bottle',
                'Transfers from Moshi/Arusha hotel to Machame Gate and return from Mweka Gate',
            ],
            'exclusions' => [
                'International flights and Tanzania visa fees',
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
                'Safety: Daily pulse oximeter monitoring by head guide and emergency oxygen.',
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure.',
            'refund_policy' => 'Refunds processed within 14 working days.',
            'weather_policy' => 'Treks operate year-round; dry months (Jan-Mar, Jun-Oct) are best.',
        ];

        // Safeguard existing uploaded image if tour already exists
        $existing = Tour::where('slug', $slug)->first();
        if ($existing && $existing->featured_image) {
            unset($tourData['featured_image']);
        }

        // Guard columns against schema differences
        $existingColumns = array_flip(Schema::getColumnListing('tours'));
        $guardedTourData = array_intersect_key($tourData, $existingColumns);

        $tour = Tour::updateOrCreate(['slug' => $slug], $guardedTourData);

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

        // All 7 Days Route Stops (including Day 4 Karanga Camp)
        if (Schema::hasTable('tour_route_stops')) {
            $tour->routeStops()->delete();
            $tour->routeStops()->createMany([
                ['title' => 'Machame Gate', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.1764', 'longitude' => '37.2408', 'is_visible' => true],
                ['title' => 'Machame Camp', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.1333', 'longitude' => '37.2500', 'is_visible' => true],
                ['title' => 'Shira Camp', 'day_number' => 2, 'stop_type' => 'accommodation', 'latitude' => '-3.1000', 'longitude' => '37.2667', 'is_visible' => true],
                ['title' => 'Lava Tower', 'day_number' => 3, 'stop_type' => 'activity', 'latitude' => '-3.0833', 'longitude' => '37.3000', 'is_visible' => true],
                ['title' => 'Barranco Camp', 'day_number' => 3, 'stop_type' => 'accommodation', 'latitude' => '-3.0833', 'longitude' => '37.3333', 'is_visible' => true],
                ['title' => 'Karanga Camp', 'day_number' => 4, 'stop_type' => 'accommodation', 'latitude' => '-3.0800', 'longitude' => '37.3450', 'is_visible' => true],
                ['title' => 'Barafu High Camp', 'day_number' => 5, 'stop_type' => 'accommodation', 'latitude' => '-3.0667', 'longitude' => '37.3500', 'is_visible' => true],
                ['title' => 'Uhuru Peak (5,895m)', 'day_number' => 6, 'stop_type' => 'activity', 'latitude' => '-3.0674', 'longitude' => '37.3556', 'is_visible' => true],
                ['title' => 'Mweka Camp', 'day_number' => 6, 'stop_type' => 'accommodation', 'latitude' => '-3.0900', 'longitude' => '37.3600', 'is_visible' => true],
                ['title' => 'Mweka Gate', 'day_number' => 7, 'stop_type' => 'end', 'latitude' => '-3.1833', 'longitude' => '37.3667', 'is_visible' => true],
            ]);
        }
    }
}
