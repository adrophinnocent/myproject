<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class ThreeDaysTarangireNgorongoroManyaraSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'ngorongoro'], ['name' => 'Ngorongoro Crater', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '3 Days Tarangire, Ngorongoro Crater & Lake Manyara Safari',
            'slug' => 'tarangire-ngorongoro-manyara-3-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'A classic three-day Tanzania northern circuit safari covering Tarangire, Ngorongoro Crater, and Lake Manyara.',
            'description' => '<p>Experience the highlight destinations of Tanzania\'s Northern Safari Circuit in three action-packed days. Day one takes you into Tarangire National Park, famed for having the highest concentration of elephants in East Africa and ancient baobab trees along the Tarangire River.</p><p>Day two begins at dawn descending 600 meters onto the caldera floor of the world-famous Ngorongoro Crater. Spot black rhinos, lion prides, large bull elephants, and hippos before returning to Karatu. On day three, explore Lake Manyara National Park along the Great Rift Valley, searching for tree-climbing lions, baboon troops, and flamingos before heading back to Arusha.</p><p>This itinerary is ideal for travellers wanting to experience three distinct national parks in a short timeframe with minimum transit hassle.</p>',
            'highlights' => [
                'Giant elephant herds and majestic baobab trees in Tarangire',
                'Full morning wildlife viewing inside the UNESCO World Heritage Ngorongoro Crater',
                'Tree-climbing lions and flamingo flocks at Lake Manyara',
                'Two relaxing nights spent on the Karatu crater highlands',
                'Custom 4x4 Toyota Land Cruiser with pop-up roof and expert guide',
                'Small group maximum of 6 guests for personalized attention',
                'Ideal 3-day safari for first-time visitors to Tanzania',
            ],
            'price' => 1280,
            'price_note' => 'From USD 1,280 per person sharing based on E1 tier.',
            'child_price' => 896,
            'duration_days' => 3,
            'duration_nights' => 2,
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
            'location_name' => 'Tarangire • Ngorongoro • Lake Manyara',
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
            'pickup_time_info' => 'Pickup at 06:30 from your Arusha hotel',
            'dropoff_arrangements' => 'Drop-off at your hotel in Arusha at the end of the tour',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before pickup.',
            'pickup_options' => ['Pickup Included', 'Airport Pickup', 'Transport Included'],
            'is_published' => true,
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new' => false,
            'rating' => 4.9,
            'number_of_reviews' => 0,
            'meta_title' => '3 Days Tarangire, Ngorongoro & Lake Manyara Safari',
            'meta_description' => '3-day Tanzania safari: Tarangire elephants, Ngorongoro Crater Big Five, and Lake Manyara flamingos. E1-E5 lodges from $1,280.',
            'meta_keywords' => '3 days Tanzania safari, Tarangire Ngorongoro Manyara safari, 3 day Ngorongoro crater tour, short Tanzania safari',
            'focus_keyword' => '3 days Tanzania safari',
            'canonical_url' => 'https://twinasafaris.com/tours/tarangire-ngorongoro-manyara-3-days',
            'og_title' => '3 Days Tarangire, Ngorongoro & Lake Manyara Safari',
            'og_description' => '3-day Tanzania safari: Tarangire elephants, Ngorongoro Crater Big Five, and Lake Manyara flamingos. E1-E5 lodges from $1,280.',
            'inclusions' => [
                'Accommodation for 2 nights as per the selected tier',
                'All meals as listed in the day-by-day itinerary',
                'Private 4x4 Toyota Land Cruiser with pop-up roof, fuel and driver-guide',
                'All national park entry fees and crater service fees',
                'Drinking water in the vehicle throughout the safari',
                'Professional English-speaking safari guide',
                'Hotel pickup and drop-off in Arusha',
                'Government taxes and levies',
            ],
            'exclusions' => [
                'International and domestic flights',
                'Tanzania visa fees and travel insurance',
                'Tips for the guide and lodge staff',
                'Personal items, laundry, telephone and drinks',
                'Optional activities not listed in the itinerary',
            ],
            'what_to_bring' => [
                'Binoculars and camera with zoom lens',
                'Sun hat, sunglasses and sunscreen',
                'Warm jacket for early mornings and crater rim',
                'Neutral-coloured safari clothing',
            ],
            'good_to_know' => [
                'Starts early at 06:30 from Arusha.',
                'Park gates close at 6pm.',
                'Tipping USD 10-20 per guest per day is customary.',
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure.',
            'refund_policy' => 'Refunds processed within 14 working days.',
            'weather_policy' => 'Safaris operate in all weather conditions.',
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Tarangire National Park to Karatu',
                    'route' => 'Arusha - Tarangire - Karatu',
                    'destination' => 'Tarangire National Park',
                    'description' => 'Morning drive to Tarangire National Park for full day game viewing among baobabs and elephant herds. Picnic lunch in the park, then drive to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Ngorongoro Crater to Karatu',
                    'route' => 'Karatu - Ngorongoro Crater - Karatu',
                    'destination' => 'Ngorongoro Crater',
                    'description' => 'Early descent into Ngorongoro Crater floor for a full morning game drive tracking rhinos, lions, and elephants. Picnic lunch at hippo pool, then ascend and return to Karatu.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Karatu to Lake Manyara National Park to Arusha',
                    'route' => 'Karatu - Lake Manyara - Arusha',
                    'destination' => 'Lake Manyara / Arusha',
                    'description' => 'Drive to Lake Manyara for game drive along soda lake shore for flamingos and tree-climbing lions. Picnic lunch, then drive back to Arusha in late afternoon.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'What is the best time for this 3-day safari?', 'answer' => 'Year-round, with dry season (June-October) being optimal for Tarangire wildlife.'],
                ['question' => 'Is Ngorongoro Crater guaranteed?', 'answer' => 'Yes, full morning crater floor tour is included.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Cultural visit fee paid to local elders.'],
                ['name' => 'Airport Transfer', 'price' => 60, 'description' => 'Transfer from JRO or Arusha Airport.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'tarangire-ngorongoro-manyara-3-days'], $tourData);

        $levels = [
            ['name' => 'E1 — Entry Collection', 'price' => 1280, 'night1' => 'Charity Hotel', 'night2' => 'Omega View Lodge'],
            ['name' => 'E2 — Standard Collection', 'price' => 1390, 'night1' => 'Summit Lodge', 'night2' => 'Olea Farm Lodge'],
            ['name' => 'E3 — Comfort Collection', 'price' => 1520, 'night1' => 'Kibo Palace Hotel', 'night2' => 'Ang\'ata Camp'],
            ['name' => 'E4 — Premium Collection', 'price' => 1890, 'night1' => 'Arusha Serena', 'night2' => 'Manyara Serena Lodge'],
            ['name' => 'E5 — Luxury Collection', 'price' => 2450, 'night1' => 'Gran Melia Arusha', 'night2' => 'Ngorongoro Melia Lodge'],
        ];

        foreach ($levels as $index => $level) {
            $slug = 'tarangire-3-days-tier-'.($index + 1);
            TourPackage::updateOrCreate(
                ['tour_id' => $tour->id, 'slug' => $slug],
                [
                    'name' => $level['name'],
                    'slug' => $slug,
                    'description' => 'Night 1: '.$level['night1'].' · Night 2: '.$level['night2'].'.',
                    'selling_price' => $level['price'],
                    'adult_price' => $level['price'],
                    'child_price' => round($level['price'] * 0.7, 2),
                    'deposit_percentage' => 30,
                    'currency' => 'USD',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }

        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Tarangire National Park', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.8333', 'longitude' => '35.95', 'is_visible' => true],
            ['title' => 'Karatu', 'day_number' => 1, 'stop_type' => 'accommodation', 'latitude' => '-3.3333', 'longitude' => '35.6667', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
            ['title' => 'Lake Manyara', 'day_number' => 3, 'stop_type' => 'end', 'latitude' => '-3.6167', 'longitude' => '35.8167', 'is_visible' => true],
        ]);
    }
}
