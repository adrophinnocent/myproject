<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Draft-only seeder for: 3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari
 *
 * IMPORTANT: This tour package must remain in Draft / Unpublished status (is_published = false).
 * Do NOT publish or set to live until explicit approval is granted.
 */
class HoneymoonSafariTourSeeder extends Seeder
{
    public const SLUG = '3-days-serengeti-ngorongoro-honeymoon-safari';

    public function run(): void
    {
        $category = Category::where('slug', 'honeymoon-safaris')->first()
            ?? Category::where('slug', 'safari-tours')->first()
            ?? Category::where('name', 'like', '%Honeymoon%')->first();

        $destination = Destination::where('slug', 'serengeti')->first()
            ?? Destination::where('name', 'like', '%Serengeti%')->first();

        $tour = Tour::where('slug', self::SLUG)->first() ?? new Tour;

        $tour->fill([
            // ── Basic Info ──
            'category_id' => $category?->id,
            'destination_id' => $destination?->id,
            'slug' => self::SLUG,
            'title' => '3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari',
            'tour_type' => 'Safari Tours',
            'tour_type_enum' => 'private',
            'operator' => 'Twina Safaris',
            'short_description' => 'Celebrate your love on a private Tanzania honeymoon safari through Serengeti and Ngorongoro Crater, filled with romance, breathtaking landscapes and unforgettable wildlife encounters.',
            'description' => '<p>Celebrate the start of your journey together with an exclusive 3-day private honeymoon safari through Tanzania\'s most iconic wilderness destinations. Designed specifically for honeymoon couples seeking privacy, comfort and adventure, this safari combines thrilling wildlife encounters with serene romantic moments under the African sky.</p><p>From your departure in Arusha, travel in a private 4x4 safari vehicle with a pop-up roof for optimal wildlife viewing and photography. Journey through the legendary plains of the Serengeti National Park, home to dramatic predator-prey interactions and vast herds of wildlife. Your nights are spent in carefully selected safari lodges or tented camps offering warm hospitality and prime wilderness views.</p><p>Descend into the breathtaking Ngorongoro Crater, a UNESCO World Heritage Site, for a memorable game drive across the crater floor in search of its remarkable wildlife. With a professional English-speaking driver-guide, flexible itinerary pacing and all-inclusive comfort, this honeymoon safari delivers a timeless blend of romance, wildlife and adventure.</p><p>This experience is tailored for two adults travelling privately. A professional English-speaking driver-guide accompanies you throughout, ensuring personalised service and expert wildlife knowledge. Arusha serves as the starting and ending point, with hotel and airport pickup and drop-off included.</p>',

            // ── Pricing ──
            'price' => 1672.00,
            'currency' => 'USD',
            'price_note' => 'USD 1,672 per person based on double occupancy. Total for two guests: USD 3,344.',
            'price_basis' => 'double_room',
            'child_price' => null,
            'child_discount_percent' => null,
            'group_discount' => 0,
            'deposit_required_percent' => null,
            'pricing_mode' => 'per_person',

            // ── Duration ──
            'duration_days' => 3,
            'duration_nights' => 2,
            'nights' => 2,
            'duration_type' => 'multi_day',

            // ── Destination & Route ──
            'destinations' => ['Serengeti National Park', 'Ngorongoro Crater'],
            'region' => 'Mara Region (Serengeti), Arusha Region (Ngorongoro)',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'departure_type' => 'fixed',

            // ── Experience ──
            'difficulty_level' => 'Easy',
            'difficulty' => 'Easy',
            'fitness_level' => 'Low / Basic',
            'accommodation_type' => 'Safari Lodge / Tented Camp',
            'min_age' => 18,
            'max_age' => null,
            'languages_offered' => ['English'],
            'best_time_to_go' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            'activities' => [
                'Guided Game Drives',
                'Wildlife Photography',
                'Big Five Wildlife Tracking',
                'Bird Watching',
                'Serengeti Wildlife Viewing',
                'Ngorongoro Crater Game Drive',
                'Seasonal Great Migration Viewing',
            ],

            // ── Itinerary ──
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Serengeti National Park – Romantic Tanzania Safari & Wildlife Game Drive',
                    'description' => 'Travel from Arusha towards Serengeti National Park. Upon arrival, enjoy an afternoon game drive through the park, exploring its wildlife-rich plains and beautiful landscapes.',
                    'activities' => ['Arusha pickup', 'Transfer towards Serengeti', 'Scenic landscape viewing', 'Afternoon game drive', 'Wildlife photography', 'Lodge or tented camp check-in'],
                    'meals' => ['Lunch', 'Dinner'],
                    'accommodation' => 'Selected Serengeti safari lodge or tented camp',
                    'distance' => '335 km',
                    'drive_time' => '6 - 7 hours',
                ],
                [
                    'day' => 2,
                    'title' => 'Serengeti Sunrise Game Drive – Wildlife Photography & Journey to Ngorongoro',
                    'description' => 'Enjoy a morning game drive in Serengeti before continuing towards the Ngorongoro Conservation Area.',
                    'activities' => ['Early morning game drive', 'Wildlife viewing and photography', 'Breakfast', 'Journey towards Ngorongoro', 'Scenic landscape viewing', 'Lodge check-in'],
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Selected lodge near Ngorongoro',
                    'distance' => '145 km',
                    'drive_time' => '3 - 4 hours',
                ],
                [
                    'day' => 3,
                    'title' => 'Ngorongoro Crater Big Five Safari – Black Rhinos, Lions & Spectacular Wildlife',
                    'description' => 'Descend into Ngorongoro Crater for a memorable game drive. Explore the crater floor in search of its remarkable wildlife before enjoying a picnic lunch and returning to Arusha.',
                    'activities' => ['Early breakfast', 'Crater descent', 'Guided crater game drive', 'Big Five wildlife search', 'Picnic lunch', 'Return transfer to Arusha', 'Hotel or airport drop-off as arranged'],
                    'meals' => ['Breakfast', 'Lunch'],
                    'accommodation' => 'None',
                    'distance' => '190 km',
                    'drive_time' => '4 hours',
                ],
            ],

            // ── Highlights ──
            'highlights' => [
                'Private 4x4 safari vehicle with pop-up roof for two adults',
                'Professional English-speaking driver-guide throughout',
                'Game drives in the world-famous Serengeti National Park',
                'Full-day exploration of the Ngorongoro Crater floor',
                'Selected safari lodge or tented camp accommodation',
                'Arusha hotel and airport pickup and drop-off included',
            ],

            // ── Inclusions / Exclusions ──
            'inclusions' => [
                'Private 4x4 safari vehicle with pop-up roof',
                'Professional English-speaking safari driver-guide',
                'Serengeti National Park entry fees',
                'Ngorongoro Conservation Area and Crater fees',
                "Two nights' accommodation in selected safari lodges or tented camps",
                'Meals as specified in the itinerary',
                'Drinking water during game drives',
                'Scheduled game drives in Serengeti and Ngorongoro',
                'Arusha hotel pickup and drop-off',
                'Airport pickup and drop-off at JRO or ARK',
            ],
            'exclusions' => [
                'International and domestic flights',
                'Tanzania visa fees',
                'Travel and medical insurance',
                'Personal expenses and souvenirs',
                'Alcoholic drinks and beverages not specified',
                'Tips and gratuities',
                'Additional accommodation before or after the safari',
                'Optional activities not included in the package',
                'Laundry and personal services',
            ],

            // ── Accommodation ──
            'accommodation_options' => [
                [
                    'id' => 'acc_honeymoon_standard',
                    'name' => 'Safari Lodge / Tented Camp',
                    'price' => 1672.00,
                    'is_default' => true,
                    'is_active' => true,
                    'hotels' => [
                        'Night 1 (Serengeti): Selected safari lodge or tented camp in Serengeti',
                        'Night 2 (Ngorongoro): Selected lodge near Ngorongoro',
                    ],
                ],
            ],

            // ── Meeting Point & Pickup ──
            'meeting_point' => "Guest's Hotel in Arusha – Pre-arranged Pickup",
            'default_meeting_point_name' => "Guest's Hotel in Arusha – Pre-arranged Pickup",
            'meeting_point_address' => "Guest's selected hotel in Arusha, Tanzania. Exact pickup address will be confirmed before the safari.",
            'meeting_point_latitude' => -3.3697000,
            'meeting_point_longitude' => 36.6881000,
            'pickup_included' => true,
            'airport_pickup' => true,
            'transport_included' => true,
            'transport_type' => 'Private 4x4 Safari Vehicle',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'designated_meeting_point'],
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Arusha Town Hotels and Kilimanjaro International Airport (JRO) / Arusha Airport (ARK)',
            'pickup_time_info' => '06:00 AM – 08:00 AM. Exact pickup time will be confirmed before departure.',
            'dropoff_arrangements' => 'Guests will be dropped off at their hotel in Arusha or at Kilimanjaro International Airport (JRO) or Arusha Airport (ARK), according to their departure arrangements.',
            'pickup_instructions' => 'Please wait in your hotel lobby at least 10 minutes before your scheduled pickup time. Your driver-guide will hold a Twina Safaris signboard.',
            'departure_time' => '06:00 AM – 08:00 AM',

            // ── Availability ──
            'group_size_min' => 2,
            'group_size_max' => 2,
            'spots_per_departure' => 2,
            'available_from' => '2026-12-10',
            'available_until' => '2027-12-10',
            'available_slots' => 2,
            'capacity_per_day' => 2,
            'booking_deadline_days' => 3,
            'availability_notes' => 'Operates daily year-round. Subject to lodge availability during peak months.',
            'seasonal_tag' => 'Year-round',

            // ── FAQs ──
            'faqs' => [
                ['question' => 'Is this safari private or shared?', 'answer' => 'This is a 100% private honeymoon safari for two adults. You will have your own vehicle and private driver-guide.'],
                ['question' => 'Are airport transfers included?', 'answer' => 'Yes, pickup and drop-off at Arusha hotels, Kilimanjaro International Airport (JRO) and Arusha Airport (ARK) are included in the tour price.'],
                ['question' => 'What is the minimum age for this package?', 'answer' => 'This is an adults-only package with a minimum age of 18, designed specifically for honeymoon couples.'],
                ['question' => 'Can we see the Big Five on this safari?', 'answer' => 'While wildlife sightings cannot be guaranteed, visiting both Serengeti and Ngorongoro Crater offers an excellent chance of seeing lions, leopards, elephants, buffaloes and rhinos.'],
                ['question' => 'What type of accommodation is provided?', 'answer' => 'Accommodation is in selected safari lodges or tented camps. Specific properties are confirmed before departure.'],
                ['question' => 'What meals are included?', 'answer' => 'Day 1: Lunch and Dinner. Day 2: Breakfast, Lunch and Dinner. Day 3: Breakfast and Lunch.'],
                ['question' => 'How far in advance should we book?', 'answer' => 'We recommend booking at least 3 days in advance, earlier during peak seasons (July–October and December–February).'],
                ['question' => 'What type of vehicle is used?', 'answer' => 'A private 4x4 Toyota Land Cruiser safari vehicle with a pop-up roof and guaranteed window seats.'],
                ['question' => 'Is drinking water provided during game drives?', 'answer' => 'Yes, complimentary bottled drinking water is provided inside the safari vehicle throughout all game drives.'],
                ['question' => 'What luggage allowance is recommended?', 'answer' => 'Soft-sided duffel bags are recommended for easy packing in safari vehicles.'],
                ['question' => 'Are park and crater entry fees included?', 'answer' => 'Yes, all Serengeti National Park fees, Ngorongoro Conservation Area fees and crater service fees are included.'],
                ['question' => 'Can special dietary requests be accommodated?', 'answer' => 'Yes, vegetarian, vegan, halal and gluten-free dietary requirements are accommodated with advance notice.'],
                ['question' => 'What clothing should we pack?', 'answer' => 'Lightweight, neutral-coloured clothing, comfortable shoes, a sun hat, sunglasses and a warm jacket for cool evenings.'],
                ['question' => 'Are tips for driver-guides included?', 'answer' => 'Tips and gratuities are not included and are at your discretion based on your satisfaction with the service.'],
            ],

            // ── Media ──
            'featured_image' => 'media/2026/12/serengeti-tanzania-honeymoon-safari-pBlOm6jkBGyY.webp',
            'video_url' => null,
            'brochure_path' => null,

            // ── SEO ──
            'seo_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'seo_description' => '3 Days Tanzania Honeymoon Safari through Serengeti and Ngorongoro Crater with private game drives and romantic lodge stays.',
            'seo_focus_keyword' => '3 Days Tanzania Honeymoon Safari',
            'seo_secondary_keywords' => [
                'Serengeti Honeymoon Safari',
                'Ngorongoro Crater Safari',
                'Tanzania Romantic Safari',
                'Private Honeymoon Safari Tanzania',
                'Tanzania Safari for Couples',
                '3 Day Serengeti Safari',
                'Big Five Safari Tanzania',
            ],
            'seo_slug' => '3-days-tanzania-honeymoon-safari',
            'seo_canonical_url' => null,
            'seo_featured_image' => 'media/2026/12/serengeti-tanzania-honeymoon-safari-pBlOm6jkBGyY.webp',
            'seo_image_alt_text' => 'Serengeti Tanzania Honeymoon Safari',
            'canonical_mode' => 'auto',
            'robots_indexing' => 'index, follow',
            'sitemap_included' => true,
            'og_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'og_description' => '3 Days Tanzania Honeymoon Safari through Serengeti and Ngorongoro Crater with private game drives and romantic lodge stays.',
            'og_image' => 'media/2026/12/serengeti-tanzania-honeymoon-safari-pBlOm6jkBGyY.webp',
            'twitter_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'twitter_description' => '3 Days Tanzania Honeymoon Safari through Serengeti and Ngorongoro Crater with private game drives and romantic lodge stays.',
            'twitter_image' => 'media/2026/12/serengeti-tanzania-honeymoon-safari-pBlOm6jkBGyY.webp',
            'meta_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'meta_description' => '3 Days Tanzania Honeymoon Safari through Serengeti and Ngorongoro Crater with private game drives and romantic lodge stays.',
            'meta_keywords' => '3 days Tanzania honeymoon safari, Serengeti honeymoon safari, Ngorongoro Crater safari, Tanzania romantic safari, private honeymoon safari Tanzania, Tanzania safari for couples, 3 day Serengeti safari, Big Five safari Tanzania',
            'focus_keyword' => '3 Days Tanzania Honeymoon Safari',

            // ── Logistics ──
            'what_to_pack' => [
                'Comfortable safari clothing',
                'Neutral-coloured clothing',
                'Comfortable walking shoes',
                'Sun protection',
                'Hat and sunglasses',
                'Camera and extra batteries',
                'Personal medication',
                'Travel documents',
                'Light jacket for cool mornings and evenings',
            ],
            'visa_and_health' => [
                'Travellers should check the current Tanzania visa and entry requirements for their nationality.',
                'Yellow fever requirements depend on the traveller\'s country of origin and transit history.',
                'Recommend checking relevant official requirements before travel.',
            ],
            'what_to_bring' => [
                'Comfortable lightweight safari clothing (neutral colours)',
                'Light jacket for cool mornings and evenings',
                'Sun hat, sunglasses and sunscreen',
                'Camera with extra batteries and memory cards',
                'Personal medication and toiletries',
                'Valid passport (at least 6 months validity)',
            ],
            'good_to_know' => [
                'Wildlife and migration movements vary by season and rainfall.',
                'Sightings of the Big Five or any specific animal cannot be guaranteed.',
                'Travel durations and final routing must be confirmed before publication.',
            ],
            'cancellation_policy' => 'Use the operator\'s approved cancellation and refund policy. Contact Twina Safaris for the current cancellation terms.',
            'refund_policy' => 'Refunds are processed according to the operator\'s approved refund policy.',
            'payment_terms' => 'USD 1,672 per person. Total for two guests: USD 3,344. Deposit and balance terms follow the operator\'s confirmed payment policy.',
            'emergency_contact' => [
                'company' => 'Twina Safaris',
                'phone' => '+255757238898',
                'email' => 'twinasafaris@gmail.com',
            ],
            'assigned_guide' => null,
            'internal_notes' => "HONEYMOON SAFARI SPECIAL INSTRUCTIONS:\nPRIVATE HONEYMOON SAFARI – TWO ADULTS ONLY.\n\nSelling price: USD 1,672 per person.\nTotal for two guests: USD 3,344.\nDuration: 3 Days / 2 Nights.\nDestinations: Serengeti National Park and Ngorongoro Crater.\nStart and end: Arusha.\n\nConfirm accommodation, park and crater fees, vehicle, guide, airport transfers, dietary requirements, final supplier costs and payments before departure.\n\nNever guarantee wildlife sightings.\n\nThese notes must remain private and must not appear on the public website.",

            // ── Status (PUBLISHED) ──
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => true,
            'sort_order' => 100,
        ]);

        $tour->save();

        // ── Route Stops ──
        $tour->routeStops()->delete();
        $routeStops = [
            [
                'title' => 'Arusha',
                'description' => 'Starting point — Hotel or airport pickup in Arusha',
                'day_number' => 1,
                'stop_type' => 'start',
                'latitude' => -3.3675000,
                'longitude' => 36.6853000,
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => 'Serengeti National Park – Seronera',
                'description' => 'Afternoon game drive in central Serengeti',
                'day_number' => 1,
                'stop_type' => 'park',
                'latitude' => -2.4467200,
                'longitude' => 34.8190900,
                'sort_order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'Ngorongoro Crater',
                'description' => 'Morning crater descent and game drive',
                'day_number' => 3,
                'stop_type' => 'park',
                'latitude' => -3.1666700,
                'longitude' => 35.5833300,
                'sort_order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'Arusha (Drop-off)',
                'description' => 'End of safari — Drop-off at Arusha hotel or airport',
                'day_number' => 3,
                'stop_type' => 'end',
                'latitude' => -3.3675000,
                'longitude' => 36.6853000,
                'sort_order' => 4,
                'is_visible' => true,
            ],
        ];

        foreach ($routeStops as $stop) {
            $tour->routeStops()->create($stop);
        }

        // Italian translation
        $tour->translations()->updateOrCreate(
            ['locale' => 'it'],
            [
                'title' => 'Safari di Miele di 3 Giorni nel Serengeti e Cratere di Ngorongoro',
                'short_description' => 'Un romantico safari privato nel Serengeti e nel Cratere di Ngorongoro.',
                'description' => 'Festeggia il tuo amore con un safari romantico e privato in Tanzania.',
            ]
        );

        // ── TourPackage sync (also DRAFT) ──
        if (Schema::hasTable('tour_packages')) {
            TourPackage::updateOrCreate(
                ['slug' => self::SLUG],
                [
                    'tour_id' => $tour->id,
                    'name' => '3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari',
                    'tagline' => 'Private Honeymoon Safari to Serengeti & Ngorongoro Crater',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'honeymoon',
                    'comfort_level' => 'standard',
                    'duration_days' => 3,
                    'duration_nights' => 2,
                    'start_location' => 'Arusha, Tanzania',
                    'end_location' => 'Arusha, Tanzania',
                    'route_summary' => 'Arusha → Serengeti → Ngorongoro → Arusha',
                    'destinations' => ['Serengeti National Park', 'Ngorongoro Crater', 'Arusha'],
                    'group_size_min' => 2,
                    'group_size_max' => 2,
                    'is_private' => true,
                    'is_published' => false,
                    'selling_price' => 1672.00,
                    'currency' => 'USD',
                    'highlights' => $tour->highlights,
                    'inclusions' => $tour->inclusions,
                    'exclusions' => $tour->exclusions,
                    'what_to_bring' => $tour->what_to_bring,
                    'good_to_know' => $tour->good_to_know,
                    'faqs' => $tour->faqs,
                    'meta_title' => $tour->meta_title,
                    'meta_description' => $tour->meta_description,
                    'meta_keywords' => $tour->meta_keywords,
                ]
            );
        }
    }
}
