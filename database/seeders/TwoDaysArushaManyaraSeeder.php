<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TwoDaysArushaManyaraSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'safari'], ['name' => 'Safari Tours', 'is_active' => true]);
        $destination = Destination::firstOrCreate(['slug' => 'arusha-np'], ['name' => 'Arusha National Park', 'is_active' => true, 'is_featured' => true]);

        $tourData = [
            'title' => '2 Days Arusha National Park & Lake Manyara Safari',
            'slug' => 'arusha-manyara-2-days',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'A compact two-day safari that pairs the giraffes and lakes of Arusha National Park with the forests and flamingos of Lake Manyara.',
            'description' => '<p>Day one is Arusha National Park, located just outside Arusha city. You drive through lush montane forest towards the scenic Momella Lakes, where pink flamingos and pelicans gather, searching for resident giraffes, buffalo herds, and rare black-and-white colobus monkeys jumping through the forest canopy. You return to your hotel in Arusha in the evening for dinner.</p><p>Day two takes you to Lake Manyara National Park, situated about two and a half hours west along the Great Rift Valley escarpment. The park is a narrow, verdant sanctuary famous for its tree-climbing lions, dense hippo pools, baboon troops, and more than 400 bird species. Enjoy extensive game drives along the soda lake shore before returning to Arusha in the late afternoon.</p><p>This is the ideal short safari for travellers with limited time—a perfect stopover before a international flight, a break between business meetings, or a short wildlife add-on to a Zanzibar beach holiday. Because both nights are based in Arusha, guests enjoy maximum comfort without needing to pack and unpack each morning.</p>',
            'highlights' => [
                'Giraffes, colobus monkeys, and flamingos in Arusha National Park',
                'Tree-climbing lions, hippos, and 400+ bird species at Lake Manyara',
                'Both nights based in Arusha — no daily packing and unpacking required',
                'Short driving distances with a relaxed, flexible safari pace',
                'Custom 4x4 Toyota Land Cruiser with pop-up roof and expert driver-guide',
                'Small group maximum of 6 guests for personal guiding attention',
                'Ideal stopover safari before or after flights at JRO or Arusha Airport',
                'Optional guided walking safari with an armed ranger in Arusha National Park',
            ],
            'price' => 658,
            'price_note' => 'From USD 658 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'child_price' => 460,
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
            'location_name' => 'Arusha National Park • Lake Manyara',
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
            'is_published' => false, // Saved as Draft as requested
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => true,
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'meta_title' => '2 Days Arusha National Park & Lake Manyara Safari',
            'meta_description' => '2-day Tanzania safari: Arusha National Park and Lake Manyara. Giraffes, flamingos and tree-climbing lions. E1-E5 lodges from $658 per person.',
            'meta_keywords' => '2 days Arusha Manyara safari, 2 day Tanzania safari, Lake Manyara safari, Arusha National Park game drive, short safari from Arusha',
            'focus_keyword' => '2 days Arusha Manyara safari',
            'canonical_url' => 'https://twinasafaris.com/tours/arusha-manyara-2-days',
            'og_title' => '2 Days Arusha National Park & Lake Manyara Safari',
            'og_description' => '2-day Tanzania safari: Arusha National Park and Lake Manyara. Giraffes, flamingos and tree-climbing lions. E1-E5 lodges from $658 per person.',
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
                'The crater rim and Ndutu can be cold at night - bring a warm layer.',
                'Tipping is customary but not compulsory; USD 10-20 per guest per day for the guide is typical.',
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Arusha National Park to Arusha',
                    'route' => 'Arusha - Arusha National Park - Arusha',
                    'destination' => 'Arusha National Park',
                    'description' => 'Morning game drive in Arusha National Park through montane forest towards the Momella Lakes, looking for giraffes, buffalo, waterbucks, and colobus monkeys. Enjoy a scenic picnic lunch in the park, with an optional guided walking safari accompanied by an armed ranger, then return to Arusha for dinner and overnight stay.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'overnight' => 'Overnight at the lodge or hotel listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Arusha to Lake Manyara National Park to Arusha',
                    'route' => 'Arusha - Lake Manyara - Arusha',
                    'destination' => 'Lake Manyara National Park / Arusha',
                    'description' => 'Drive west to Lake Manyara National Park with a stop at the Great Rift Valley viewpoint. Enjoy game driving along the lake shore for tree-climbing lions, hippos, baboons, and pink flamingos. Enjoy a picnic lunch in the park, then return to Arusha in the late afternoon for drop-off.',
                    'meals' => 'Breakfast, lunch',
                    'overnight' => 'No accommodation - tour ends',
                ],
            ],
            'faqs' => [
                ['question' => 'Is two days enough for a safari?', 'answer' => 'Yes, if you want a taste of the parks rather than a full circuit. You will see plenty of wildlife, and both parks are close to Arusha.'],
                ['question' => 'Can I do this safari before a flight?', 'answer' => 'Yes. We finish in Arusha in the late afternoon on day two, which leaves time for an evening flight or a night in the city.'],
                ['question' => 'Is Lake Manyara good for flamingos?', 'answer' => 'When the lake level is right, usually after the rains, flamingo flocks can number in the thousands. The park is also excellent for other waterbirds.'],
                ['question' => 'Can we add a walking safari?', 'answer' => 'Yes, in Arusha National Park with an armed ranger, for an additional fee.'],
                ['question' => 'What is the accommodation?', 'answer' => 'Both nights are in Arusha. E1 uses Charity Hotel, E5 uses Gran Melia Arusha. The full list is in the accommodation tiers.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about five years old. The driving days are short and there is plenty to see.'],
                ['question' => 'What is the best time to go?', 'answer' => 'June to October for the dry season. Lake Manyara is best for birds from November to April.'],
                ['question' => 'What is included?', 'answer' => 'One night of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park entry fees and drinking water. Tips and personal items are extra.'],
            ],
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 50, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 80, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 550, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 60, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 120, 'description' => 'Quoted on request.'],
            ],
        ];

        $tour = Tour::updateOrCreate(['slug' => 'arusha-manyara-2-days'], $tourData);

        // 5 Accommodation Collection Tiers (E1 to E5)
        $levels = [
            [
                'name' => 'E1 — Entry Collection',
                'price' => 658,
                'night1' => 'Charity Hotel, Arusha',
                'night2' => 'Charity Hotel, Arusha',
            ],
            [
                'name' => 'E2 — Standard Collection',
                'price' => 728,
                'night1' => 'Summit Lodge, Arusha',
                'night2' => 'Summit Lodge, Arusha',
            ],
            [
                'name' => 'E3 — Comfort Collection',
                'price' => 813,
                'night1' => 'Kibo Palace Hotel, Arusha',
                'night2' => 'Kibo Palace Hotel, Arusha',
            ],
            [
                'name' => 'E4 — Premium Collection',
                'price' => 918,
                'night1' => 'Arusha Serena Hotel',
                'night2' => 'Arusha Serena Hotel',
            ],
            [
                'name' => 'E5 — Luxury Collection',
                'price' => 1347,
                'night1' => 'Gran Melia Arusha',
                'night2' => 'Gran Melia Arusha',
            ],
        ];

        foreach ($levels as $index => $level) {
            $pkgData = [
                'name' => $level['name'],
                'slug' => 'arusha-manyara-2-days-tier-'.($index + 1),
                'description' => 'Night 1 (Arusha): '.$level['night1'].' · Night 2 (Arusha): '.$level['night2'].'.',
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
        TourPackage::where('tour_id', $tour->id)->whereNotIn('slug', array_map(fn($l,$i) => 'arusha-manyara-2-days-tier-'.($i+1), $levels, array_keys($levels)))->delete();

        // Add 3 route stops
        $tour->routeStops()->delete();
        $tour->routeStops()->createMany([
            ['title' => 'Arusha', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => '-3.3869', 'longitude' => '36.683', 'is_visible' => true],
            ['title' => 'Arusha National Park', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => '-3.25', 'longitude' => '36.75', 'is_visible' => true],
            ['title' => 'Lake Manyara', 'day_number' => 2, 'stop_type' => 'end', 'latitude' => '-3.6167', 'longitude' => '35.8167', 'is_visible' => true],
        ]);
    }
}
