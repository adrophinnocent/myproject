<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LakeManyaraTarangireNgorongoroTourSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'ngorongoro'], ['name' => 'Ngorongoro Crater', 'is_active' => true, 'is_featured' => true]);

        $tour = Tour::updateOrCreate(['slug' => '3-days-lake-manyara-tarangire-ngorongoro-safari'], [
            'title' => '3 Days Lake Manyara, Tarangire & Ngorongoro Crater Safari',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'short_description' => 'A compact 3-day Northern Tanzania safari combining Lake Manyara, Tarangire and Ngorongoro Crater with five accommodation options.',
            'description' => '<p>Experience three of Northern Tanzania\'s most rewarding wildlife destinations in one efficient three-day safari. This itinerary combines the forest and lake landscapes of Lake Manyara, the elephant country and baobab scenery of Tarangire, and the extraordinary wildlife setting of Ngorongoro Crater.</p><p>Designed for travelers with limited time, the safari offers a practical balance of wildlife viewing, scenic landscapes, comfortable pacing and flexible accommodation choices. Guests can choose from five accommodation packages, ranging from an accessible entry option to a luxury-oriented stay.</p><p>The journey begins in Arusha or Moshi, depending on the confirmed arrangement, and concludes with a return transfer after the Ngorongoro Crater experience. Every package includes a private safari vehicle, professional guiding, park fees and the selected accommodation.</p>',
            'price' => 1180,
            'child_price' => 826,
            'duration_days' => 3,
            'duration_nights' => 2,
            'is_published' => true,
            'is_featured' => true,
            'meta_title' => '3-Day Tanzania Safari: Manyara, Tarangire & Ngorongoro | Twina Safaris',
            'meta_description' => 'Explore Lake Manyara, Tarangire and Ngorongoro on a 3-day Tanzania safari with five accommodation options from Twina Safaris.',
            'meta_keywords' => '3 day Tanzania safari, Lake Manyara Tarangire Ngorongoro safari, Northern Tanzania safari, Tanzania short safari',
        ]);

        $levels = [
            ['name' => 'E1 — Entry Collection', 'price' => 1180, 'arusha' => 'Charity Hotel', 'night1' => 'Omega View Lodge', 'night2' => 'Omega View Lodge'],
            ['name' => 'E2 — Standard Collection', 'price' => 1279, 'arusha' => 'Summit Lodge', 'night1' => 'Olea Farm Lodge', 'night2' => 'Olea Farm Lodge'],
            ['name' => 'E3 — Comfort Collection', 'price' => 1322, 'arusha' => 'Kibo Palace Hotel', 'night1' => 'Olea Farm Lodge', 'night2' => 'Olea Farm Lodge'],
            ['name' => 'E4 — Premium Collection', 'price' => 1633, 'arusha' => 'Arusha Serena', 'night1' => 'Manyara Serena Safari Lodge', 'night2' => 'Manyara Serena Safari Lodge'],
            ['name' => 'E5 — Luxury Collection', 'price' => 1933, 'arusha' => 'Gran Melia', 'night1' => 'Manyara Best View Lodge', 'night2' => 'Manyara Best View Lodge'],
        ];

        foreach ($levels as $index => $level) {
            $data = [
                'name' => $level['name'],
                'slug' => '3-day-safari-'.($index + 1),
                'description' => 'Accommodation package: '.$level['arusha'].' in Arusha, '.$level['night1'].' on Day 1 and '.$level['night2'].' on Day 2.',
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

            $existing = TourPackage::where('tour_id', $tour->id)->where('slug', $data['slug'])->first();
            if ($existing) {
                $existing->update($data);
            } else {
                TourPackage::create(array_merge(['tour_id' => $tour->id], $data));
            }
        }

        // Remove stale duplicates
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => '3-day-safari-'.($i+1), $levels, array_keys($levels)))->delete();
    }
}