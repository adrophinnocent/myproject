<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FourDaysTarangireSerengetiNgorongoroSeeder extends Seeder
{
    public const SLUG = 'tarangire-serengeti-ngorongoro-4-days';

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
            'title' => '4 Days Tarangire, Serengeti & Ngorongoro Crater Safari',
            'tour_type' => 'Multi-day Safari',
            'tour_type_enum' => 'safari',
            'operator' => 'Twina Safaris',
            'short_description' => "Four days that start with Tarangire's elephant herds, cross to the Serengeti for a full day on the plains, and finish inside Ngorongoro Crater.",
            'description' => 'Tarangire National Park is the opening act: baobabs, riverine forest and the largest elephant population in northern Tanzania. You game drive through the morning and afternoon, then overnight in Karatu on the crater highlands. Day two is the transfer to the Serengeti, crossing the Ngorongoro Conservation Area and descending onto the plains in time for an afternoon game drive. Day three is a full day in the park, working the Seronera valley and the kopjes where lion and leopard rest in the shade. The last day is the Ngorongoro Crater, with an early descent and a morning of game viewing before the drive back to Arusha. It is a classic four-day circuit and one of the best ways to see three of Tanzania\'s most famous parks in a single trip.',

            // ── Highlights ──
            'highlights' => [
                "Elephant herds and baobabs in Tarangire National Park",
                "Full day of game drives in Serengeti National Park",
                "Morning on the floor of Ngorongoro Crater",
                "Three of Tanzania's most famous parks in four days",
                "In-park Serengeti camps on the E1-E3 tiers",
                "4x4 Land Cruiser with pop-up roof and professional guide",
                "Small group of up to six guests",
                "Good balance of driving and game viewing",
            ],

            // ── Pricing ──
            'price' => 0.00,
            'currency' => 'USD',
            'price_note' => 'Contact us for a quote',
            'price_basis' => 'base_price',
            'child_price' => null,
            'child_discount_percent' => 0.00,
            'group_discount' => null,
            'deposit_required_percent' => 30.00,
            'deposit_percent' => 30,
            'pricing_mode' => 'per_person',

            // ── Duration & Location ──
            'duration_days' => 4,
            'duration_nights' => 3,
            'nights' => 3,
            'duration_type' => 'multi_day',
            'destinations' => ['Tarangire', 'Serengeti National Park', 'Ngorongoro Crater'],
            'region' => 'Manyara Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Tarangire • Serengeti • Ngorongoro Crater',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',

            // ── Experience ──
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Easy',
            'difficulty' => 'easy',
            'fitness_level' => 'low',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 5,
            'max_age' => 85,
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 4, 'pricing_type' => 'free', 'value' => 0],
                ['min_age' => 5, 'max_age' => 11, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 12, 'max_age' => 17, 'pricing_type' => 'percentage', 'value' => 100],
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => ['Game drive', 'Wildlife viewing', 'Photography', 'Birdwatching', 'Cultural visit'],
            'best_time_to_go' => ['June', 'July', 'August', 'September', 'October', 'January', 'February', 'March'],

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
                    'title' => 'Karatu to Serengeti National Park',
                    'route' => 'Karatu - Ngorongoro Conservation Area - Serengeti',
                    'description' => 'Drive through the Ngorongoro Conservation Area and down onto the Serengeti plains. Lunch at a picnic site, then an afternoon game drive before arriving at your camp for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 3,
                    'title' => 'Full day in the Serengeti',
                    'route' => 'Serengeti National Park - Seronera Valley',
                    'description' => 'Morning and afternoon game drives in the Seronera valley and around the kopjes. Picnic lunch in the park, then return to camp in the late afternoon for dinner and overnight.',
                    'meals' => ['Breakfast', 'Lunch', 'Dinner'],
                    'accommodation' => 'Overnight at the lodge or camp listed for this tier',
                ],
                [
                    'day' => 4,
                    'title' => 'Serengeti to Ngorongoro Crater to Arusha',
                    'route' => 'Serengeti - Ngorongoro Crater - Arusha',
                    'description' => 'Early drive to the crater rim and descent to the crater floor for a morning of game viewing. Lunch at the hippo pool, then climb out and drive to Arusha, arriving in the evening.',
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
                ['question' => 'How does this differ from the Manyara version?', 'answer' => 'This route swaps Lake Manyara for Tarangire, which is better for elephants and baobabs. Both give you a full Serengeti day and a morning in the crater.'],
                ['question' => 'How long is the drive from Tarangire to the Serengeti?', 'answer' => 'About five to six hours including the climb through the Ngorongoro highlands and a lunch stop.'],
                ['question' => 'Will I see elephants?', 'answer' => 'Tarangire is one of the most reliable places in Tanzania for elephants, especially in the dry season when herds gather along the river.'],
                ['question' => 'What is the accommodation like?', 'answer' => 'Karatu lodges on the crater highlands, then a tented camp or lodge inside the Serengeti. E4 and E5 use Serena and Melia properties.'],
                ['question' => 'Can I add a day in the crater?', 'answer' => 'Yes. We can extend the itinerary to five days with an extra night in Karatu and a second crater or Lake Manyara day.'],
                ['question' => 'Is this safari suitable for children?', 'answer' => 'Yes, from about five years old. The driving days are long but the wildlife is constant.'],
                ['question' => 'What is the best time to go?', 'answer' => 'June to October for the dry season, when animals concentrate around water. January to March is best for the calving season on the southern plains.'],
                ['question' => 'What is included?', 'answer' => 'Three nights of accommodation, all meals as listed, a private 4x4 vehicle with driver-guide, park and conservation fees, and drinking water. Tips and personal items are extra.'],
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
            'promo_line' => 'Tarangire, Serengeti and the crater - four days of the best of the north',
            'rating' => 4.8,
            'number_of_reviews' => 0,
            'customer_quote' => "Tarangire's elephants in the morning and the Serengeti plains by evening. A great combination.",
            'customer_quote_author' => 'Michael O., Dublin',
            'is_published' => true,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 10,

            // ── SEO & Social ──
            'meta_title' => '4 Days Tarangire, Serengeti & Ngorongoro Safari',
            'meta_description' => '4-day Tanzania safari: Tarangire elephants, a full day in Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'meta_keywords' => '4 days Tarangire Serengeti Ngorongoro safari, 4 day Tanzania safari, Tarangire elephant safari, Serengeti safari 4 days, Ngorongoro Crater tour',
            'canonical_url' => 'https://twinasafaris.com/tours/tarangire-serengeti-ngorongoro-4-days',
            'robots_indexing' => 'index, follow',
            'og_title' => '4 Days Tarangire, Serengeti & Ngorongoro Safari',
            'og_description' => '4-day Tanzania safari: Tarangire elephants, a full day in Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'og_image' => 'images/banners/hero_fallback.webp',
            'focus_keyword' => '4 days Tarangire Serengeti Ngorongoro safari',
            'seo_title' => '4 Days Tarangire, Serengeti & Ngorongoro Safari',
            'seo_description' => '4-day Tanzania safari: Tarangire elephants, a full day in Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
            'seo_focus_keyword' => '4 days Tarangire Serengeti Ngorongoro safari',
            'seo_secondary_keywords' => ['4 day Tanzania safari', 'Tarangire elephant safari', 'Serengeti safari 4 days', 'Ngorongoro Crater tour'],
            'seo_slug' => self::SLUG,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/tarangire-serengeti-ngorongoro-4-days',
            'seo_featured_image' => 'images/banners/hero_fallback.webp',
            'seo_image_alt_text' => '4 Days Tarangire, Serengeti & Ngorongoro Crater Safari - Twina Safaris',
            'twitter_title' => '4 Days Tarangire, Serengeti & Ngorongoro Safari',
            'twitter_description' => '4-day Tanzania safari: Tarangire elephants, a full day in Serengeti National Park and Ngorongoro Crater. Private 4x4, expert guide. Request a quote.',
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
            'special_notes' => 'Faili la price options linaonyesha \'same\' kwa chaguzi zote za safari hii. Bei hazijathibitishwa — tafadhali wasiliana nasi kwa nukuu ya sasa.',
            'payment_terms' => '30% deposit to confirm the booking, balance due 30 days before arrival. Bank transfer, card or mobile money accepted.',
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. 50% refund between 30 and 15 days. No refund within 14 days of departure.',
            'refund_policy' => 'Refunds are processed to the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate in all weather. In the event of severe weather or road closure, the itinerary may be adjusted for safety; no refund is given for weather-related changes.',
            'emergency_contact' => ['company' => 'Twina Safaris', 'phone' => '+255 795 482 197', 'email' => 'twinasafaris@gmail.com'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 10. No price in the source file - quote required.',
        ]);

        $tour->save();

        // ── Route Stops ──
        $tour->routeStops()->delete();
        $routeStops = [
            ['title' => 'Arusha', 'description' => 'Pickup point', 'day_number' => 1, 'stop_type' => 'start', 'latitude' => -3.3869, 'longitude' => 36.6830, 'sort_order' => 1, 'is_visible' => true],
            ['title' => 'Tarangire National Park', 'description' => 'Elephants & baobabs game drive', 'day_number' => 1, 'stop_type' => 'park', 'latitude' => -3.8333, 'longitude' => 35.9500, 'sort_order' => 2, 'is_visible' => true],
            ['title' => 'Karatu', 'description' => 'Highlands lodge stay', 'day_number' => 1, 'stop_type' => 'overnight', 'latitude' => -3.3333, 'longitude' => 35.6667, 'sort_order' => 3, 'is_visible' => true],
            ['title' => 'Ngorongoro Conservation Area', 'description' => 'Scenic highlands drive', 'day_number' => 2, 'stop_type' => 'transit', 'latitude' => -3.2000, 'longitude' => 35.5000, 'sort_order' => 4, 'is_visible' => true],
            ['title' => 'Serengeti National Park', 'description' => 'Full day game drive & kopjes', 'day_number' => 2, 'stop_type' => 'park', 'latitude' => -2.4333, 'longitude' => 34.8333, 'sort_order' => 5, 'is_visible' => true],
            ['title' => 'Ngorongoro Crater', 'description' => 'Morning crater floor game drive', 'day_number' => 4, 'stop_type' => 'park', 'latitude' => -3.2000, 'longitude' => 35.5000, 'sort_order' => 6, 'is_visible' => true],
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
                    'tagline' => 'Tarangire, Serengeti & Ngorongoro Crater Safari',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'safari',
                    'duration_days' => 4,
                    'duration_nights' => 3,
                    'start_location' => 'Arusha, Tanzania',
                    'end_location' => 'Arusha, Tanzania',
                    'selling_price' => 0.00,
                    'currency' => 'USD',
                    'is_published' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
