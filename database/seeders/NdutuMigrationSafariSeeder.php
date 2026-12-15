<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class NdutuMigrationSafariSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '4 Days Ndutu Migration Safari – Tarangire, Ndutu & Ngorongoro',
            'slug' => '4-days-ndutu-migration-safari',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'short_description' => 'Experience the magic of Tanzania\'s Great Wildebeest Migration on this 4-day Ndutu Migration Safari, exploring Tarangire National Park, the wildlife-rich Ndutu plains in the southern Serengeti ecosystem, and the spectacular Ngorongoro Crater.',
            'description' => '<p>Discover the incredible wildlife of northern Tanzania on our 4 Days Ndutu Migration Safari, an unforgettable adventure combining Tarangire National Park, the famous Ndutu plains, and the magnificent Ngorongoro Crater.</p><p>This carefully designed Tanzania safari takes you through three extraordinary wildlife destinations, each offering a different landscape and wildlife experience. From the ancient baobab trees and large elephant herds of Tarangire to the endless grasslands of Ndutu, where the Great Wildebeest Migration moves through the southern Serengeti ecosystem, every day brings a new opportunity to explore Africa\'s natural wonders.</p><p>The highlight of this safari is Ndutu, one of the most important seasonal wildlife areas in Tanzania. During the Great Migration calving season, usually from December to March, vast herds of wildebeest gather across the southern plains to give birth to their young. This seasonal spectacle attracts predators such as lions, cheetahs, hyenas, and leopards, creating remarkable opportunities to observe natural wildlife behaviour.</p><p>Your adventure continues to the Ngorongoro Crater, a UNESCO World Heritage Site and one of Africa\'s most extraordinary wildlife destinations. Descend into this spectacular volcanic caldera for an exciting game drive across its diverse habitats, with opportunities to encounter buffalo, elephants, zebras, hippos, lions, and the endangered black rhinoceros.</p><p>With experienced safari guidance, scenic drives, and opportunities for exceptional wildlife photography, this four-day journey offers an authentic way to experience Tanzania\'s famous Northern Circuit.</p><p>Whether you are visiting Tanzania for the Great Migration, planning an African wildlife holiday, or looking for a memorable safari through the country\'s most celebrated national parks, this Ndutu Migration Safari promises an enriching adventure.</p>',
            'highlights' => [
                'Explore Tarangire National Park, famous for elephants and giant baobab trees.',
                'Experience the Great Wildebeest Migration in the Ndutu plains.',
                'Witness the seasonal wildebeest calving season when travelling at the right time.',
                'Search for lions, cheetahs, hyenas, leopards, and other African predators.',
                'Enjoy a full-day wildlife safari in the Ngorongoro Crater.',
                'Discover Tanzania\'s spectacular landscapes and diverse ecosystems.',
                'Travel with an experienced local safari guide.',
                'Capture unforgettable African wildlife photography opportunities.',
            ],
            'price' => 1657,
            'child_price' => 1160,
            'duration_days' => 4,
            'duration_nights' => 3,
            'group_size_min' => 2,
            'group_size_max' => 7,
            'min_age' => 7,
            'max_age' => 80,
            'difficulty_level' => 'easy',
            'accommodation_type' => 'Safari Lodges & Tented Camps',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'is_published' => true,
            'is_featured' => true,
            'is_bestseller' => true,
            'meta_title' => '4 Days Ndutu Migration Safari Tanzania | Twina Safaris',
            'meta_description' => 'Experience Tanzania\'s Great Migration on a 4-day safari to Tarangire, Ndutu and Ngorongoro Crater. Enjoy wildlife viewing with Twina Safaris.',
            'meta_keywords' => 'Ndutu Great Migration Safari, Tanzania Migration Safari, Ndutu Calving Season Safari, Tarangire National Park Safari, Ngorongoro Crater Safari, 4 Days Tanzania Safari',
            'focus_keyword' => '4 Days Ndutu Migration Safari',
            'og_title' => '4 Days Ndutu Migration Safari in Tanzania',
            'inclusions' => [
                'Private safari transportation in a 4x4 safari vehicle with a pop-up roof.',
                'Professional English-speaking safari driver-guide.',
                'Park entrance fees for the listed destinations.',
                'Ngorongoro Crater service and applicable conservation fees.',
                'Accommodation during the safari as per selected tier.',
                'Meals as specified in the itinerary.',
                'Drinking water during game drives.',
                'Game drives as described in the itinerary.',
                'Government taxes and applicable levies included in the quoted package.',
            ],
            'exclusions' => [
                'International and domestic flights unless specified.',
                'Tanzania visa fees.',
                'Travel and medical insurance.',
                'Personal expenses, laundry, and souvenirs.',
                'Tips and gratuities for the safari guide and accommodation staff.',
                'Alcoholic and premium beverages.',
                'Optional activities not mentioned in the itinerary.',
                'Any services not specifically listed under inclusions.',
            ],
            'what_to_bring' => [
                'Comfortable neutral-coloured clothing',
                'Warm jacket for cool mornings and evenings',
                'Sunscreen, sunglasses, and a wide-brim hat',
                'Comfortable walking shoes',
                'Binoculars and a high-zoom camera',
            ],
            'good_to_know' => [
                'Best time for calving season is December to March.',
                'Private 4x4 Land Cruiser with pop-up roof for optimal game viewing.',
                'Five accommodation tiers available from Entry to Luxury Collection.',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha – Tarangire National Park',
                    'destination' => 'Tarangire National Park',
                    'description' => 'After breakfast, depart from Arusha and drive to Tarangire National Park for an exciting game drive. The park is well known for its large elephant populations, impressive baobab trees, and beautiful savannah landscapes. During the game drive, look out for elephants, giraffes, zebras, wildebeest, buffalo, antelopes, and a variety of bird species. Enjoy a picnic lunch inside the park before continuing your wildlife exploration. In the late afternoon, proceed to your accommodation for dinner and an overnight stay.',
                    'meals' => 'Lunch, Dinner',
                    'overnight' => 'Omega View Lodge / Olea Farm Lodge / Serena Lodge',
                ],
                [
                    'day' => 2,
                    'title' => 'Tarangire – Ndutu Plains',
                    'destination' => 'Ndutu, Southern Serengeti Ecosystem',
                    'description' => 'After breakfast, depart for the Ndutu area in the southern Serengeti ecosystem. Enjoy a scenic journey through the beautiful landscapes of northern Tanzania. Upon reaching Ndutu, begin your wildlife exploration across the open plains and seasonal grasslands. This region is particularly famous for the Great Wildebeest Migration, especially during the calving season when thousands of wildebeest gather to give birth. Enjoy an afternoon game drive before heading to your accommodation.',
                    'meals' => 'Breakfast, Lunch, Dinner',
                    'overnight' => 'Serengeti Queens Camp / Tanzania Bush Camp / Ndutu Under Canvas / Masek Luxury Lodge',
                ],
                [
                    'day' => 3,
                    'title' => 'Full-Day Ndutu Great Migration Safari',
                    'destination' => 'Ndutu Plains',
                    'description' => 'Spend the day exploring the wildlife-rich Ndutu plains with extensive game drives in search of the Great Wildebeest Migration. Ndutu is one of the most rewarding places to experience the migration during the calving season. Vast herds of wildebeest and zebras move across the grasslands, while predators follow the herds in search of opportunities to hunt. Enjoy a picnic lunch during the day\'s adventure before continuing your afternoon game drive.',
                    'meals' => 'Breakfast, Lunch, Dinner',
                    'overnight' => 'Olea Farm Lodge / Ang\'ata Ngorongoro / Serena Serengeti / Ngorongoro Melia',
                ],
                [
                    'day' => 4,
                    'title' => 'Ndutu – Ngorongoro Crater – Arusha',
                    'destination' => 'Ngorongoro Crater – Arusha',
                    'description' => 'After breakfast, travel towards the Ngorongoro Conservation Area. Descend into the magnificent Ngorongoro Crater for an exciting game drive across its remarkable wildlife habitats. The crater supports a rich variety of animals, including lions, elephants, buffalo, zebras, wildebeest, hippos, and, with some luck, the endangered black rhinoceros. Enjoy a picnic lunch in the crater before beginning your journey back to Arusha.',
                    'meals' => 'Breakfast, Lunch',
                    'overnight' => 'Departure / Drop-off in Arusha',
                ],
            ],
            'faqs' => [
                ['question' => 'What is the best time to visit Ndutu for the Great Migration?', 'answer' => 'The best time to visit Ndutu is generally between December and March, when large wildebeest herds gather in the southern Serengeti ecosystem for the calving season.'],
                ['question' => 'Can I see the Great Wildebeest Migration on this 4-day safari?', 'answer' => 'Yes, this itinerary is designed to explore the Ndutu migration area. Wildlife sightings depend on seasonal movements, rainfall, and the location of the herds during your visit.'],
                ['question' => 'What animals can I see in Ndutu?', 'answer' => 'Ndutu is home to wildebeest, zebras, gazelles, lions, cheetahs, hyenas, leopards, and numerous bird species.'],
                ['question' => 'Is Ngorongoro Crater included in this safari?', 'answer' => 'Yes. The itinerary includes a game drive inside Ngorongoro Crater, offering opportunities to see a wide variety of African wildlife.'],
                ['question' => 'Is this a private or group safari?', 'answer' => 'The safari can be offered as a private experience or arranged as a group departure, subject to availability and booking arrangements.'],
                ['question' => 'What should I pack for a Ndutu Migration Safari?', 'answer' => 'Bring comfortable neutral-coloured clothing, a warm jacket, sunscreen, sunglasses, a hat, comfortable shoes, binoculars, and a camera.'],
                ['question' => 'Can I customize this Tanzania safari?', 'answer' => 'Yes. Contact Twina Safaris & Tours to discuss accommodation preferences, travel dates, additional destinations, and special safari arrangements.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => '4-days-ndutu-migration-safari'], $tourData);

        // 5 Accommodation Collection Tiers matching the price sheet matrix
        $levels = [
            [
                'name' => 'Tier 1 — Entry Collection',
                'price' => 1657,
                'arusha' => 'Gateway Lodge',
                'night1' => 'Omega View Lodge',
                'night2' => 'Serengeti Queens Camp',
                'night3' => 'Olea Farm Lodge, Karatu',
            ],
            [
                'name' => 'Tier 2 — Standard Collection',
                'price' => 1951,
                'arusha' => 'Summit Lodge Arusha',
                'night1' => 'Olea Farm Lodge',
                'night2' => 'Tanzania Bush Camp, Ndutu',
                'night3' => 'Olea Farm Lodge, Karatu',
            ],
            [
                'name' => 'Tier 3 — Comfort Collection',
                'price' => 2171,
                'arusha' => 'Kibo Palace Hotel',
                'night1' => 'Olea Farm Lodge',
                'night2' => 'Tanzania Bush Camp, Ndutu',
                'night3' => 'Ang\'ata Ngorongoro Camp',
            ],
            [
                'name' => 'Tier 4 — Premium Collection',
                'price' => 2697,
                'arusha' => 'Arusha Serena Hotel',
                'night1' => 'Manyara Serena Safari Lodge',
                'night2' => 'Ndutu Under Canvas',
                'night3' => 'Serena Serengeti Safari Lodge',
            ],
            [
                'name' => 'Tier 5 — Luxury Collection',
                'price' => 3376,
                'arusha' => 'Gran Melia Arusha',
                'night1' => 'Manyara Best View Lodge',
                'night2' => 'Masek Luxury Tented Lodge',
                'night3' => 'Ngorongoro Melia Safari Lodge',
            ],
        ];

        foreach ($levels as $index => $level) {
            $pkgData = [
                'name' => $level['name'],
                'slug' => 'ndutu-safari-tier-'.($index + 1),
                'description' => 'Arusha (Day 0): '.$level['arusha'].' · Day 1: '.$level['night1'].' · Day 2: '.$level['night2'].' · Day 3: '.$level['night3'].'.',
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
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => 'ndutu-safari-tier-'.($i+1), $levels, array_keys($levels)))->delete();

        // Add route stops
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Tarangire National Park Gate', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.8441', 'longitude' => '36.0022', 'is_visible' => true],
            ['title' => 'Ndutu Plains', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => '-3.0167', 'longitude' => '35.0000', 'is_visible' => true],
            ['title' => 'Ndutu Calving Circuit', 'day_number' => 3, 'stop_type' => 'activity', 'latitude' => '-3.0167', 'longitude' => '35.0000', 'is_visible' => true],
            ['title' => 'Ngorongoro Crater Floor', 'day_number' => 4, 'stop_type' => 'end', 'latitude' => '-3.1611', 'longitude' => '35.5867', 'is_visible' => true],
        ]);
    }
}
