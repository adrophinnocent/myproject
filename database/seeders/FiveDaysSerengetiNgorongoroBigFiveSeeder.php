<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class FiveDaysSerengetiNgorongoroBigFiveSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '5 Days Serengeti & Ngorongoro Big Five Safari',
            'slug' => 'serengeti-ngorongoro-5-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'A premier 5-day safari combining Tarangire elephants, two full days in Central Serengeti, Ngorongoro Crater Big Five, and Lake Manyara.',
            'description' => '<p>This 5-day safari is our signature wildlife itinerary covering four top national parks of Tanzania\'s Northern Circuit. You start at Tarangire National Park, famous for giant baobabs and massive elephant herds along the Tarangire River.</p><p>You then head into the heart of Serengeti National Park for two full days of game viewing across the Seronera Valley and granite kopjes where lion prides, leopards, and cheetahs roam. On day four, climb the Ngorongoro highlands to sleep near the crater rim before descending into the UNESCO caldera for an intensive morning tracking black rhinos. Finish with Lake Manyara before returning to Arusha.</p>',
            'highlights' => [
                'Four major national parks in 5 days (Tarangire, Serengeti, Ngorongoro, Manyara)',
                'Two full days exploring Central Serengeti wildlife and big cats',
                'Morning game viewing on Ngorongoro Crater floor for black rhinos',
                'Elephant herds and giant baobabs in Tarangire National Park',
                'Tree-climbing lions and flamingos at Lake Manyara',
                'Custom 4x4 Toyota Land Cruiser with pop-up roof and expert guide',
            ],
            'price' => 2580,
            'price_note' => 'From USD 2,580 per person sharing based on E1 tier.',
            'child_price' => 1806,
            'duration_days' => 5,
            'duration_nights' => 4,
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
            'location_name' => 'Tarangire • Serengeti • Ngorongoro • Manyara',
            'latitude' => -3.3869,
            'longitude' => 36.683,
            'is_published' => true,
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new' => false,
            'rating' => 4.9,
            'number_of_reviews' => 0,
            'meta_title' => '5 Days Serengeti & Ngorongoro Big Five Safari',
            'meta_description' => '5-day Tanzania safari: Tarangire, two full days Serengeti, Ngorongoro Crater, and Lake Manyara. E1-E5 lodges from $2,580.',
            'meta_keywords' => '5 days Serengeti Ngorongoro safari, 5 day Tanzania safari, Serengeti Big Five tour, Tarangire Serengeti Ngorongoro safari',
            'focus_keyword' => '5 days Serengeti Ngorongoro safari',
            'canonical_url' => 'https://twinasafaris.com/tours/serengeti-ngorongoro-5-days',
            'og_title' => '5 Days Serengeti & Ngorongoro Big Five Safari',
            'og_description' => '5-day Tanzania safari: Tarangire, two full days Serengeti, Ngorongoro Crater, and Lake Manyara.',
            'inclusions' => [
                'Accommodation for 4 nights as per selected tier',
                'All meals as listed in the itinerary',
                'Private 4x4 Toyota Land Cruiser with pop-up roof & guide',
                'All park entry fees, crater fees, and taxes',
                'Bottled water in vehicle throughout safari',
            ],
            'exclusions' => [
                'International flights and Tanzania visa',
                'Tips for guide and lodge staff',
                'Personal insurance and optional add-ons',
            ],
            'what_to_bring' => [
                'Binoculars and zoom camera',
                'Warm jacket for crater rim',
                'Sun protection and comfortable safari wear',
            ],
            'good_to_know' => [
                'Early morning departure at 06:30 from Arusha.',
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
                    'description' => 'Drive to Tarangire for full day game drive among baobabs and elephant herds. Overnight in Karatu.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at lodge/camp listed for tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Serengeti National Park (Central Seronera)',
                    'route' => 'Karatu - Ngorongoro Highlands - Central Serengeti',
                    'destination' => 'Central Serengeti',
                    'description' => 'Drive through Ngorongoro highlands onto golden Serengeti plains. Afternoon game drive in Seronera valley.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at lodge/camp listed for tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Full Day Wildlife Safari in Serengeti National Park',
                    'route' => 'Central Serengeti Seronera Circuit',
                    'destination' => 'Central Serengeti',
                    'description' => 'Full day tracking big cats, wildebeest migration herds, and kopjes wildlife. Picnic lunch in park.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at lodge/camp listed for tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Serengeti to Ngorongoro Crater Rim (Karatu)',
                    'route' => 'Serengeti - Ngorongoro Rim - Karatu',
                    'destination' => 'Ngorongoro Rim / Karatu',
                    'description' => 'Morning game drive in Serengeti, then drive back to Ngorongoro crater rim for sunset views and overnight in Karatu.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at lodge/camp listed for tier',
                ],
                [
                    'day' => 5,
                    'title' => 'Ngorongoro Crater Floor Safari to Arusha',
                    'route' => 'Karatu - Ngorongoro Crater - Arusha',
                    'destination' => 'Ngorongoro Crater / Arusha',
                    'description' => 'Early descent into Ngorongoro crater floor for morning Big Five tracking. Picnic lunch at hippo pool, then return to Arusha.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'Is this safari suitable for families?', 'answer' => 'Yes, excellent variety of wildlife keeps children and adults engaged.'],
            ],
            'extras' => [
                ['name' => 'Serengeti Balloon Safari', 'price' => 550, 'description' => 'Sunrise hot air balloon flight over Serengeti plains.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'serengeti-ngorongoro-5-days'], $tourData);

        $levels = [
            ['name' => 'E1 — Entry Collection', 'price' => 2580, 'night1' => 'Charity Hotel', 'night2' => 'Serengeti Queens Camp', 'night3' => 'Serengeti Queens Camp', 'night4' => 'Omega View Lodge'],
            ['name' => 'E2 — Standard Collection', 'price' => 2720, 'night1' => 'Summit Lodge', 'night2' => 'Tanzania Bush Camp', 'night3' => 'Tanzania Bush Camp', 'night4' => 'Olea Farm Lodge'],
            ['name' => 'E3 — Comfort Collection', 'price' => 2950, 'night1' => 'Kibo Palace', 'night2' => 'Tanzania Bush Camp', 'night3' => 'Tanzania Bush Camp', 'night4' => 'Ang\'ata Camp'],
            ['name' => 'E4 — Premium Collection', 'price' => 3650, 'night1' => 'Arusha Serena', 'night2' => 'Serena Serengeti', 'night3' => 'Serena Serengeti', 'night4' => 'Serena Ngorongoro'],
            ['name' => 'E5 — Luxury Collection', 'price' => 4890, 'night1' => 'Gran Melia Arusha', 'night2' => 'Melia Serengeti', 'night3' => 'Melia Serengeti', 'night4' => 'Ngorongoro Melia Lodge'],
        ];

        foreach ($levels as $index => $level) {
            $slug = 'serengeti-5-days-tier-'.($index + 1);
            TourPackage::updateOrCreate(
                ['tour_id' => $tour->id, 'slug' => $slug],
                [
                    'name' => $level['name'],
                    'slug' => $slug,
                    'description' => 'Night 1: '.$level['night1'].' · Night 2 & 3: '.$level['night2'].' · Night 4: '.$level['night4'].'.',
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
            ['title' => 'Central Serengeti Seronera', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-2.4333', 'longitude' => '34.8333', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater Floor', 'day_number' => 5, 'stop_type' => 'end', 'latitude' => '-3.2', 'longitude' => '35.5', 'is_visible' => true],
        ]);
    }
}
