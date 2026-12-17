<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FourDaysTarangireManyaraNgorongoroMateruniSeeder extends Seeder
{
    public const SLUG = 'tarangire-manyara-ngorongoro-materuni-4-days';

    public function run(): void
    {
        $category = Category::where('slug', 'safari-tours')->first()
            ?? Category::where('name', 'like', '%Safari%')->first()
            ?? Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $destination = Destination::where('slug', 'tarangire')->first()
            ?? Destination::where('name', 'like', '%Tarangire%')->first()
            ?? Destination::create(['name' => 'Tarangire National Park', 'slug' => 'tarangire']);

        $tour = Tour::where('slug', self::SLUG)->first() ?? new Tour;

        $tour->fill([
            // ── Basic Info ──
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'slug' => self::SLUG,
            'title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni Waterfalls',
            'tour_type' => 'Multi-day Safari',
            'tour_type_enum' => 'safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Four days that combine three of the northern parks with a walk to Materuni Waterfalls and a coffee farm on the slopes of Kilimanjaro.',
            'description' => 'The safari half of this trip covers Tarangire National Park, Lake Manyara and the Ngorongoro Crater. You start with elephants and baobabs in Tarangire, spend the second day among the tree-climbing lions and flamingos of Lake Manyara, and descend into the crater on the third morning before driving to Moshi. The fourth day is different. You drive from Moshi to Materuni village, on the lower slopes of Kilimanjaro, and walk for about an hour through banana and coffee plantations to the 80-metre Materuni Waterfalls. The path is steep in places but short, and the pool at the base is cold and clear. After the walk you visit a coffee farm, where you learn how the beans are grown, picked, dried and roasted, and you grind and brew your own cup. You return to Arusha in the afternoon. It is the best four-day itinerary for travellers who want wildlife and a taste of the Kilimanjaro foothills in one trip.',

            // ── Highlights ──
            'highlights' => [
                'Elephant herds and baobabs in Tarangire National Park',
                'Tree-climbing lions and flamingos at Lake Manyara',
                'Morning on the floor of Ngorongoro Crater',
                "Walk to the 80-metre Materuni Waterfalls on Kilimanjaro's slopes",
                'Coffee farm visit with roasting and tasting',
                'Overnight in Moshi at the foot of Kilimanjaro',
                '4x4 Land Cruiser with pop-up roof and professional guide',
                'A good mix of wildlife, walking and culture',
            ],

            // ── Pricing ──
            'price' => 1530.00,
            'currency' => 'USD',
            'price_note' => 'From USD 1,530 per person sharing, based on the E1 accommodation tier. Prices vary by tier and season.',
            'price_basis' => 'base_price',
            'child_price' => null,
            'child_discount_percent' => 0.00,
            'group_discount' => null,
            'deposit_required_percent' => 30.00,
            'deposit_percent' => 30,
            'pricing_mode' => 'per_person',

            // ── Accommodation Options / Tiers ──
            'accommodation_options' => [
                [
                    'id' => 'acc_e1_materuni_4d',
                    'tier' => 'E1',
                    'name' => 'E1',
                    'price' => 1530,
                    'is_default' => true,
                    'hotels' => [
                        'day_1' => 'Charity Hotel, Arusha',
                        'day_2' => 'Omega View Lodge, Karatu',
                        'day_3' => 'Omega View Lodge, Karatu',
                        'day_4' => 'Panama Garden Resort, Moshi',
                    ],
                ],
                [
                    'id' => 'acc_e2_materuni_4d',
                    'tier' => 'E2',
                    'name' => 'E2',
                    'price' => 1630,
                    'hotels' => [
                        'day_1' => 'Summit Lodge, Arusha',
                        'day_2' => 'Omega View Lodge, Karatu',
                        'day_3' => 'Omega View Lodge, Karatu',
                        'day_4' => 'Panama Garden Resort, Moshi',
                    ],
                ],
                [
                    'id' => 'acc_e3_materuni_4d',
                    'tier' => 'E3',
                    'name' => 'E3',
                    'price' => 1850,
                    'hotels' => [
                        'day_1' => 'Kibo Palace Hotel, Arusha',
                        'day_2' => 'Olea Farm Lodge, Karatu',
                        'day_3' => "Ang'ata Ngorongoro Camp",
                        'day_4' => 'Kilimanjaro White House Hotel, Moshi',
                    ],
                ],
                [
                    'id' => 'acc_e4_materuni_4d',
                    'tier' => 'E4',
                    'name' => 'E4',
                    'price' => 2140,
                    'hotels' => [
                        'day_1' => 'Arusha Serena Hotel',
                        'day_2' => 'Manyara Serena Safari Lodge',
                        'day_3' => 'Serena Ngorongoro Safari Lodge',
                        'day_4' => 'Kilimanjaro White House Hotel, Moshi',
                    ],
                ],
                [
                    'id' => 'acc_e5_materuni_4d',
                    'tier' => 'E5',
                    'name' => 'E5',
                    'price' => 2273,
                    'hotels' => [
                        'day_1' => 'Gran Melia Arusha',
                        'day_2' => 'Manyara Best View Lodge',
                        'day_3' => 'Manyara Best View Lodge',
                        'day_4' => 'Kilimanjaro White House Hotel, Moshi',
                    ],
                ],
            ],

            // ── Duration & Location ──
            'duration_days' => 4,
            'duration_nights' => 3,
            'nights' => 3,
            'duration_type' => 'multi_day',
            'destinations' => ['Tarangire', 'Lake Manyara National Park', 'Arusha', 'Moshi'],
            'region' => 'Manyara Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Tarangire • Lake Manyara • Ngorongoro • Materuni Waterfalls',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',

            // ── Experience ──
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Moderate',
            'difficulty' => 'moderate',
            'fitness_level' => 'moderate',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 6,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'pricing_type' => 'free', 'value' => 0],
                ['min_age' => 5, 'max_age' => 11, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 12, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 100],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => ['Game drive', 'Wildlife viewing', 'Photography', 'Birdwatching', 'Cultural visit'],
            'best_time_to_go' => ['June', 'July', 'August', 'September', 'October'],

            // ── Itinerary ──
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Tarangire National Park to Karatu',
                    'route' => 'Arusha - Tarangire - Karatu',
                    'description' => 'Morning pickup and drive south to Tarangire National Park for a day of game driving among baobabs and elephant herds. Picnic lunch in the park, then continue to Karatu for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Lake Manyara National Park to Karatu',
                    'route' => 'Karatu - Lake Manyara - Karatu',
                    'description' => 'Short drive to Lake Manyara for a morning and afternoon of game driving along the lake shore. Look for tree-climbing lions, hippos and flamingos, with a picnic lunch in the park. Return to Karatu in the evening.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Karatu to Ngorongoro Crater to Moshi',
                    'route' => 'Karatu - Ngorongoro Crater - Moshi',
                    'description' => 'Early descent into the crater at dawn, a morning of game viewing and lunch at the hippo pool. Climb back to the rim and drive to Moshi, arriving in the evening for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Moshi to Materuni Waterfalls to Arusha',
                    'route' => 'Moshi - Materuni - Arusha',
                    'description' => 'Drive to Materuni village on the lower slopes of Kilimanjaro and walk for about an hour through coffee and banana plantations to the 80-metre Materuni Waterfalls. After the walk, visit a coffee farm for roasting and tasting, then drive to Arusha in the afternoon.',
                    'meals' => ['Breakfast', 'Lunch'],
                    'accommodation' => 'No accommodation - tour ends',
                ],
            ],

            // ── Meeting Point & Pickup ──
            'meeting_point' => 'Hotel lobby in Arusha',
            'default_meeting_point_name' => 'Hotel pickup in Arusha',
            'meeting_point_address' => 'Your hotel in Arusha, Tanzania',
            'meeting_point_latitude' => -3.3869,
            'meeting_point_longitude' => 36.6830,
            'meeting_point_google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.3869,36.683',
            'pickup_included' => true,
            'airport_pickup' => true,
            'transport_included' => true,
            'transport_type' => '4x4 Toyota Land Cruiser with pop-up roof',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'designated_meeting_point'],
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Arusha',
            'pickup_time_info' => 'Pickup at 07:00 for day trips, 06:30 for multi-day safaris',
            'dropoff_arrangements' => 'Drop-off at your hotel in Arusha at the end of the tour',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before the pickup time. Your guide will call the front desk on arrival.',
            'pickup_locations' => ['Arusha'],

            // ── Inclusions & Exclusions ──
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
            'what_to_pack' => [
                'Passport, visa and travel insurance documents',
                'Yellow fever certificate if arriving from an endemic country',
                'Malaria prophylaxis and personal medication',
                'Power bank and a universal adapter (UK three-pin)',
                'Small amount of US dollars in cash for tips and extras',
                'Comfortable walking shoes',
            ],
            'visa_and_health' => [
                'Most visitors need a Tanzanian visa; apply online through the official e-visa portal before travel.',
                'A yellow fever certificate is required if you arrive from a country with a risk of transmission.',
                'Malaria is present in all the parks on this itinerary - consult your doctor about prophylaxis.',
                'Drink bottled or filtered water only; the water provided in the vehicle is safe.',
                'Travel insurance covering medical evacuation is strongly recommended.',
                'The nearest hospitals are in Arusha and Moshi; camps have basic first-aid kits.',
            ],

            // ── Optional Extras ──
            'extras' => [
                ['name' => 'Maasai village visit', 'price' => 0, 'description' => 'Entry fee paid directly to the village; ask us for the current rate.'],
                ['name' => 'Walking safari with an armed ranger (Arusha National Park)', 'price' => 0, 'description' => 'Optional add-on, about two hours.'],
                ['name' => 'Balloon safari over the Serengeti', 'price' => 0, 'description' => 'Available on Serengeti itineraries, subject to availability.'],
                ['name' => 'Airport transfer', 'price' => 0, 'description' => 'Kilimanjaro or Arusha airport, quoted on request.'],
                ['name' => 'Extra night in Arusha before or after the safari', 'price' => 0, 'description' => 'Quoted on request.'],
            ],

            // ── FAQs ──
            'faqs' => [
                ['question' => 'How difficult is the Materuni waterfall walk?', 'answer' => 'It is about an hour each way on a dirt path with some steep sections. Most people with reasonable fitness manage it, but it is not suitable for very young children or anyone with mobility problems.'],
                ['question' => 'What should I wear for the waterfall?', 'answer' => 'Sturdy shoes with grip, a light rain jacket and a change of clothes. The path can be muddy and the spray at the falls is heavy.'],
                ['question' => 'Is the coffee farm visit included?', 'answer' => 'Yes, the coffee tour is part of the Materuni day. You will roast and taste your own coffee.'],
                ['question' => 'How long is the drive from the crater to Moshi?', 'answer' => 'About three hours on tarmac, with a stop at the viewpoint on the crater rim.'],
                ['question' => 'Can I do the waterfall day first?', 'answer' => 'Yes, we can reverse the order if you prefer to start in Moshi. Most guests do the safari first and the waterfall as a finale.'],
                ['question' => 'What is the accommodation in Moshi?', 'answer' => 'Comfortable hotels at the foot of Kilimanjaro, such as Panama Garden Resort and Kilimanjaro White House Hotel depending on the tier.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about six years old, because of the waterfall walk. Younger children can stay at the lodge with a parent instead.'],
                ['question' => 'What is included?', 'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and crater fees, the Materuni walk and coffee tour, and drinking water. Tips and personal items are extra.'],
            ],

            // ── Availability ──
            'departure_type' => 'every_day',
            'spots_per_departure' => 6,
            'available_from' => '2026-01-01',
            'available_until' => '2027-12-31',
            'dates_not_available' => [],
            'seasonal_tag' => 'Year-round',
            'seasonal_pricing' => ['High season (June-October, December) and green season (November, March-May) rates apply. Ask for a quote for your dates.'],
            'booking_deadline_days' => 7,
            'availability_notes' => 'Departures are available daily, subject to lodge availability. Book at least 7 days ahead in high season.',
            'capacity_per_day' => 6,
            'cutoff_hours' => 24,
            'confirmation_mode' => 'manual',

            // ── Marketing ──
            'category_label' => 'Safari Tours',
            'feature_on_home' => false,
            'promo_line' => 'Three parks and a waterfall - safari plus Kilimanjaro foothills',
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'customer_quote' => 'The waterfall walk was the perfect end to four days of game drives. And the coffee was the best I have ever tasted.',
            'customer_quote_author' => 'Hannah S., Melbourne',
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 11,

            // ── SEO & Social ──
            'meta_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'meta_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
            'meta_keywords' => '4 days Tarangire Manyara Ngorongoro Materuni safari, Materuni Waterfalls tour, 4 day Tanzania safari, Ngorongoro Crater tour, Kilimanjaro foothills day trip',
            'canonical_url' => 'https://twinasafaris.com/tours/tarangire-manyara-ngorongoro-materuni-4-days',
            'robots_indexing' => 'index, follow',
            'og_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'og_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
            'og_image' => 'images/banners/hero_fallback.webp',
            'focus_keyword' => '4 days Tarangire Manyara Ngorongoro Materuni safari',
            'seo_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'seo_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
            'seo_focus_keyword' => '4 days Tarangire Manyara Ngorongoro Materuni safari',
            'seo_secondary_keywords' => ['Materuni Waterfalls tour', '4 day Tanzania safari', 'Ngorongoro Crater tour', 'Kilimanjaro foothills day trip'],
            'seo_slug' => self::SLUG,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/tarangire-manyara-ngorongoro-materuni-4-days',
            'seo_featured_image' => 'images/banners/hero_fallback.webp',
            'seo_image_alt_text' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni Waterfalls - Twina Safaris',
            'twitter_title' => '4 Days Tarangire, Manyara, Ngorongoro & Materuni',
            'twitter_description' => '4-day Tanzania safari plus Materuni Waterfalls: Tarangire, Lake Manyara, Ngorongoro Crater and a Kilimanjaro foothills walk. From $1,530.',
            'twitter_image' => 'images/banners/hero_fallback.webp',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'schema_product' => true,
            'schema_offer' => true,
            'schema_tourist_trip' => true,
            'schema_breadcrumb' => true,
            'schema_faq' => true,
            'schema_organization' => true,

            // ── Logistics & Policies ──
            'special_notes' => 'Ziara ya Materuni inahitaji matembezi ya takriban saa 1–2. Viatu vya kutosha vinashauriwa. Bei ni kwa mtu mzima kwa safari ya siku 4.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'emergency_contact' => ['company' => 'Twina Safaris', 'phone' => '+255 795 482 197', 'email' => 'twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 11. Prices confirmed in the source file.',
        ]);

        $tour->save();

        // ── Route Stops ──
        $tour->routeStops()->delete();
        $routeStops = [
            ['title' => 'Arusha', 'description' => 'Pickup point', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => -3.3869, 'longitude' => 36.6830, 'sort_order' => 1, 'is_visible' => true],
            ['title' => 'Tarangire National Park', 'description' => 'Elephants & baobabs game drive', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => -3.8333, 'longitude' => 35.9500, 'sort_order' => 2, 'is_visible' => true],
            ['title' => 'Karatu', 'description' => 'Highlands lodge stay', 'day_number' => 1, 'stop_type' => 'overnight', 'latitude' => -3.3333, 'longitude' => 35.6667, 'sort_order' => 3, 'is_visible' => true],
            ['title' => 'Lake Manyara National Park', 'description' => 'Tree-climbing lions & flamingos', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => -3.6167, 'longitude' => 35.8167, 'sort_order' => 4, 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'description' => 'Crater floor game drive & hippo pool', 'day_number' => 3, 'stop_type' => 'park', 'latitude' => -3.2000, 'longitude' => 35.5000, 'sort_order' => 5, 'is_visible' => true],
            ['title' => 'Moshi', 'description' => 'Kilimanjaro foothills hotel stay', 'day_number' => 3, 'stop_type' => 'overnight', 'latitude' => -3.3500, 'longitude' => 37.3333, 'sort_order' => 6, 'is_visible' => true],
            ['title' => 'Materuni Waterfalls', 'description' => '80m waterfall walk & coffee farm tour', 'day_number' => 4, 'stop_type' => 'activity', 'latitude' => -3.2500, 'longitude' => 37.4000, 'sort_order' => 7, 'is_visible' => true],
        ];

        foreach ($routeStops as $stop) {
            $tour->routeStops()->create($stop);
        }

        // ── Child TourPackage Sync ──
        if (Schema::hasTable('tour_packages')) {
            TourPackage::updateOrCreate(
                ['slug' => self::SLUG],
                [
                    'tour_id' => $tour->id,
                    'name' => $tour->title,
                    'tagline' => 'Tarangire, Lake Manyara, Ngorongoro & Materuni Waterfalls',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'safari',
                    'duration_days' => 4,
                    'duration_nights' => 3,
                    'start_location' => 'Arusha, Tanzania',
                    'end_location' => 'Arusha, Tanzania',
                    'selling_price' => 1530.00,
                    'currency' => 'USD',
                    'is_published' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
