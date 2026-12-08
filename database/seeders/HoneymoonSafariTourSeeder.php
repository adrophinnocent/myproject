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
        $category = Category::where('slug', 'honeymoon')->first()
            ?? Category::where('name', 'like', '%Honeymoon%')->first()
            ?? Category::firstOrCreate(['slug' => 'honeymoon'], ['name' => 'Honeymoon']);

        $destination = Destination::where('slug', 'serengeti')->first()
            ?? Destination::where('name', 'like', '%Serengeti%')->first()
            ?? Destination::firstOrCreate(['slug' => 'serengeti'], ['name' => 'Serengeti National Park']);

        $tour = Tour::where('slug', self::SLUG)->first() ?? new Tour;

        $tour->fill([
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'slug' => self::SLUG,
            'title' => '3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari',
            'price' => 1672.00,
            'currency' => 'USD',
            'price_note' => 'USD 1,672 per person based on double occupancy for private honeymoon safari',
            'duration_days' => 3,
            'duration_nights' => 2,
            'duration_type' => 'multi_day',
            'tour_type' => 'Private – Couples / Honeymoon Safari',
            'tour_type_enum' => 'private',
            'difficulty_level' => 'Easy',
            'accommodation_type' => 'Lodge / Romantic Tented Camp',
            'group_size_min' => 2,
            'group_size_max' => 2,
            'min_age' => 18,
            'max_age' => 99,
            'languages_offered' => ['English'],
            'transport_type' => '4x4 Land Cruiser',
            'transport_included' => true,
            'short_description' => 'Embark on an unforgettable romantic 3-day Tanzania honeymoon safari through the heart of Serengeti National Park and the awe-inspiring Ngorongoro Crater. Experience private 4x4 Land Cruiser game drives, luxury romantic tented camp stays, intimate sunset wildlife viewing, and personalized service tailored for celebrating couples.',
            'description' => '<p>Celebrate the start of your journey together with an exclusive 3-day romantic honeymoon safari traversing Tanzania’s most iconic wilderness destinations. Designed specifically for newlyweds and couples seeking privacy, luxury, and adventure, this private safari combines thrilling big game viewing with serene, romantic atmospheres under the African sky.</p><p>From your departure in Arusha, you will travel in a custom-built private 4x4 Land Cruiser equipped with pop-up roofs, charging ports, and refrigerated drinks. Journey through the legendary plains of the Serengeti, home to dramatic predator-prey interactions and vast herds of wildlife, where your nights are spent in intimate luxury tented camps or lodges offering warm hospitality, candlelit dinners, and prime wilderness views.</p><p>Descend into the breathtaking Ngorongoro Crater, a UNESCO World Heritage site known as Africa\'s Eden, for a chance to witness the rare Black Rhino and all members of the Big Five in a single day. With expert private guide service, flexible itinerary pacing, and all-inclusive comfort, this honeymoon safari delivers a timeless blend of luxury, wildlife conservation, and romance.</p>',
            'highlights' => [
                'Private romantic 4x4 Land Cruiser safari with custom pop-up roof for couples',
                'Thrilling game drives in the world-famous Serengeti National Park',
                'Full-day exploration of the Ngorongoro Crater floor to spot the Big Five & Black Rhino',
                'Luxurious intimate lodge or romantic tented camp accommodations',
                'Fully inclusive gourmet meals and expert private driver-guide service',
                'Seamless hotel and airport transfer service included in Arusha/JRO/ARK',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Serengeti National Park – Romantic Tanzania Safari & Wildlife Game Drive',
                    'description' => "Your romantic safari begins with a morning pick-up from your hotel in Arusha or airport arrival. Depart in your private 4x4 Land Cruiser through the Great Rift Valley, passing picturesque Maasai villages towards the endless plains of Serengeti National Park. Arrive in time for an afternoon game drive, exploring central Serengeti's Seronera Valley, renowned for big cats, elephants, and abundant plains game.\n\nAs the sun dips below the horizon, retreat to your romantic tented camp for a private dinner under the stars, enjoying fine hospitality and the soothing sounds of the African wilderness.",
                    'meals' => 'Lunch, Dinner',
                    'accommodation' => 'Romantic Tented Camp / Luxury Safari Lodge (Serengeti)',
                    'distance' => '335 km',
                    'drive_time' => '6 - 7 hours',
                ],
                [
                    'day' => 2,
                    'title' => 'Serengeti Sunrise Game Drive – Wildlife Photography & Journey to Ngorongoro',
                    'description' => "Wake up early to the golden light of an African sunrise in the Serengeti. Embark on a morning game drive when predators are most active, capturing unforgettable wildlife photography moments together. Return to camp for a leisurely hot breakfast before journeying towards the Ngorongoro Conservation Area, with wildlife viewing along the crater highlands.\n\nArrive at your crater rim lodge in the afternoon. Relax together on the panoramic viewing deck, witnessing sunset over the crater floor, followed by a romantic gourmet dinner and evening by the fireplace.",
                    'meals' => 'Breakfast, Lunch, Dinner',
                    'accommodation' => 'Luxury Lodge / Romantic Camp on Ngorongoro Rim',
                    'distance' => '145 km',
                    'drive_time' => '3 - 4 hours',
                ],
                [
                    'day' => 3,
                    'title' => 'Ngorongoro Crater Big Five Safari – Black Rhinos, Lions & Spectacular Wildlife',
                    'description' => "Descend early into the 600-meter deep Ngorongoro Crater for an extraordinary game drive across the lush crater floor. Home to over 25,000 large mammals, this natural amphitheater offers prime sightings of black rhinos, lions, leopards, elephants, and hippos surrounding Lake Magadi.\n\nEnjoy a picturesque picnic lunch near the hippo pool before ascending the crater walls and returning to Arusha. Your driver-guide will drop you off at your Arusha hotel or transfer you directly to Kilimanjaro International Airport (JRO) or Arusha Airport (ARK) for your onward flight.",
                    'meals' => 'Breakfast, Lunch',
                    'accommodation' => 'End of Safari (Drop-off in Arusha/Airport)',
                    'distance' => '190 km',
                    'drive_time' => '4 hours',
                ],
            ],
            'inclusions' => [
                'Private 4x4 safari Land Cruiser with pop-up roof & pop-up hatch for wildlife viewing',
                'Professional English-speaking safari driver-guide',
                '2 nights accommodation in romantic safari lodge/tented camp',
                'Full board meals (Breakfast, Lunch/Picnic, Dinner as specified)',
                'All national park entrance fees and Ngorongoro Crater service fees',
                'Unlimited bottled mineral water in safari vehicle',
                'Airport transfers (Kilimanjaro JRO & Arusha ARK) and Arusha hotel transfers',
                'All government taxes and VAT',
            ],
            'exclusions' => [
                'International and domestic flights',
                'Tanzania entry visa fees',
                'Travel and medical insurance',
                'Premium alcoholic beverages and soft drinks at lodges',
                'Personal expenses (laundry, souvenirs, phone calls)',
                'Gratuities and tips for driver-guide and hotel staff',
            ],
            'what_to_bring' => [
                'Comfortable lightweight safari clothing (khaki/neutral colors)',
                'Warm jacket or sweater for early mornings and crater rim evenings',
                'Sun hat, sunglasses, and high SPF sunscreen',
                'High-quality binoculars and camera with extra batteries/memory cards',
                'Universal power adapter and portable power bank',
                'Personal toiletries, lip balm, and insect repellent',
                'Valid passport (at least 6 months validity) and required visa documents',
            ],
            'good_to_know' => [
                'Best visited year-round with peak migration viewing depending on seasonal rainfall.',
                'Soft duffel bags are recommended due to luggage space constraints in 4x4 vehicles.',
                'Crater rim temperatures can drop significantly in the evening (bring layers).',
                'Tipping guideline is approximately $15 - $20 USD per guest per day for driver-guides.',
            ],
            'departure_location' => 'Guest Hotel in Arusha or JRO / ARK Airport',
            'departure_time' => '06:00 AM – 08:00 AM',
            'return_location' => 'Guest Hotel in Arusha or JRO / ARK Airport',
            'meeting_point' => "Guest's Hotel in Arusha – Pre-arranged Pickup",
            'default_meeting_point_name' => "Guest's Hotel in Arusha – Pre-arranged Pickup",
            'meeting_point_address' => 'Arusha Town, Tanzania',
            'meeting_point_latitude' => -3.3675000,
            'meeting_point_longitude' => 36.6853000,
            'pickup_included' => true,
            'airport_pickup' => true,
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point'],
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0.00,
            'pickup_area_name' => 'Arusha town and surrounding hotel areas. Pickup and drop-off at Kilimanjaro International Airport (JRO) and Arusha Airport (ARK) are also included in the tour price.',
            'pickup_time_info' => '06:00 AM – 08:00 AM. The exact pickup time will be arranged according to the safari itinerary and shared with guests before departure.',
            'dropoff_arrangements' => 'Guests will be dropped off at their hotel in Arusha or at Kilimanjaro International Airport (JRO) or Arusha Airport (ARK), according to their departure arrangements. Hotel and airport drop-off services are included in the tour price.',
            'pickup_instructions' => 'Please wait in your hotel lobby or at the designated meeting point at least 10 minutes before your scheduled pickup time. Your driver-guide will identify themselves by holding a Twina Safaris signboard displaying our company name.',
            'faqs' => [
                [
                    'question' => 'What is included in the 3 Days Serengeti & Ngorongoro Honeymoon Safari?',
                    'answer' => 'The package price of USD 1,672 per person includes private 4x4 Land Cruiser transport, professional driver-guide service, 2 nights accommodation in romantic tented camps/lodges, full board meals, all national park fees, crater service fees, bottled mineral water, and complimentary airport/hotel transfers in Arusha, JRO, and ARK.',
                ],
                [
                    'question' => 'Are airport and hotel transfers included in the tour price?',
                    'answer' => 'Yes, pickup and drop-off at any hotel in Arusha, Kilimanjaro International Airport (JRO), or Arusha Airport (ARK) are fully included with zero extra transfer fee.',
                ],
                [
                    'question' => 'Is this safari private or shared with other travelers?',
                    'answer' => 'This is a 100% private honeymoon safari for two guests. You will have your own vehicle and private guide for maximum privacy, comfort, and personalized pacing.',
                ],
                [
                    'question' => 'What type of accommodation is provided during the honeymoon safari?',
                    'answer' => 'Accommodation is provided in handpicked romantic tented camps and safari lodges offering intimate atmospheres, private ensuite facilities, excellent dining, and panoramic wilderness views.',
                ],
                [
                    'question' => 'Can we see the Big Five on this 3-day safari?',
                    'answer' => 'While wildlife sightings are naturally wild and not guaranteed, visiting both Serengeti National Park and the Ngorongoro Crater offers an exceptionally high chance of seeing lions, leopards, elephants, buffaloes, and rare black rhinos.',
                ],
                [
                    'question' => 'Is the Great Wildebeest Migration visible on this 3-day itinerary?',
                    'answer' => 'Serengeti National Park hosts the Wildebeest Migration year-round. Depending on your travel dates, our guide will tailor game drives to locate the herds in central or surrounding areas.',
                ],
                [
                    'question' => 'What vehicle is used for the safari?',
                    'answer' => 'You will travel in a heavy-duty private 4x4 Toyota Land Cruiser equipped with a pop-up roof for 360-degree photography, charging sockets, fridge, and comfortable seats.',
                ],
                [
                    'question' => 'What meals are provided during the tour?',
                    'answer' => 'Full board meals are included: Lunch and Dinner on Day 1; Breakfast, Lunch, and Dinner on Day 2; and Breakfast and Lunch on Day 3.',
                ],
                [
                    'question' => 'What is the physical difficulty level of this safari?',
                    'answer' => 'The difficulty level is Easy. Most time is spent comfortably inside the 4x4 vehicle with leisurely breaks and hotel stays.',
                ],
                [
                    'question' => 'How far in advance should we book this honeymoon safari?',
                    'answer' => 'We recommend booking at least 3 days to several months in advance, especially during peak travel seasons (July-October and December-February) to guarantee lodge availability.',
                ],
                [
                    'question' => 'Are international flights and visa fees included?',
                    'answer' => 'No, international flights, Tanzania tourist visas ($50-$100 depending on nationality), and travel insurance are excluded.',
                ],
                [
                    'question' => 'What luggage should we bring on the safari?',
                    'answer' => 'Soft-sided duffel bags or soft suitcases are recommended for easy packing in safari vehicles. Limit weight to around 15-20 kg per person.',
                ],
                [
                    'question' => 'What is the cancellation policy for this booking?',
                    'answer' => 'Cancellations made 30+ days prior to departure receive a full refund minus administrative deposit fees. Cancellations within 14-29 days receive a 50% refund. Please check your detailed booking agreement for full terms.',
                ],
                [
                    'question' => 'What safety measures and guides are provided?',
                    'answer' => 'Your safety is our highest priority. All game drives are accompanied by licensed, highly experienced Twina Safaris driver-guides with emergency communication gear and comprehensive safari liability coverage.',
                ],
            ],
            'seasonal_tag' => 'Year-round',
            'booking_deadline_days' => 3,
            'available_slots' => 2,
            'capacity_per_day' => 2,
            'availability_notes' => 'Operates daily year-round with private 4x4 vehicles. Subject to lodge availability during peak migration months (July–October and December–February).',
            'is_published' => false, // MUST REMAIN DRAFT / UNPUBLISHED
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => true,
            'meta_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'meta_description' => 'Enjoy a romantic 3-day Tanzania honeymoon safari to Serengeti and Ngorongoro Crater. Discover wildlife, private game drives and romantic lodge stays.',
            'meta_keywords' => '3 days Tanzania honeymoon safari, Serengeti honeymoon safari, Ngorongoro honeymoon safari, Tanzania romantic safari, private honeymoon safari Tanzania, Serengeti and Ngorongoro safari, Tanzania honeymoon packages, luxury honeymoon safari Tanzania, private Serengeti safari, Ngorongoro Crater safari, romantic African safari, Tanzania safari for couples',
            'focus_keyword' => '3 Days Tanzania Honeymoon Safari',
            'robots_indexing' => 'index, follow',
            'og_title' => '3 Days Serengeti & Ngorongoro Honeymoon Safari | Twina Safaris',
            'og_description' => 'Celebrate your love on a private 3-day Tanzania honeymoon safari. Discover Serengeti wildlife, explore Ngorongoro Crater and enjoy romantic lodge stays with Twina Safaris.',
            'cancellation_policy' => 'Free cancellation up to 30 days before departure with full refund minus $100 administrative fee per booking. Cancellations between 15-29 days before departure receive a 50% refund. Cancellations under 14 days are non-refundable.',
            'refund_policy' => 'Refunds are processed to the original payment method within 7-10 business days upon receipt of written cancellation request.',
            'internal_notes' => "HONEYMOON SAFARI SPECIAL INSTRUCTIONS:\n- Ensure romantic welcome setup at Serengeti tented camp (flowers/sparkling wine if available).\n- Pre-arrange private picnic spot in Ngorongoro Crater.\n- Drivers: Pickup at Arusha hotel or JRO/ARK airport. Confirm guest arrival details 48 hours prior.\n- Draft status pending owner approval before publication.",
            'accommodation_options' => [
                [
                    'id' => 'acc_honeymoon_tier',
                    'name' => 'Romantic Tented Camp & Lodge Tier',
                    'price' => 1672.00,
                    'is_default' => true,
                    'is_active' => true,
                    'hotels' => [
                        'Night 1 (Serengeti): Intimate Romantic Tented Camp in Central Serengeti',
                        'Night 2 (Ngorongoro): Luxury Safari Lodge on Ngorongoro Crater Rim',
                    ],
                ],
            ],
        ]);

        $tour->save();

        // Sync Route Stops
        $tour->routeStops()->delete();
        $routeStops = [
            [
                'title' => 'Arusha',
                'description' => 'Starting point - Hotel or airport pickup in Arusha',
                'day_number' => 1,
                'stop_type' => 'start',
                'latitude' => -3.3675000,
                'longitude' => 36.6853000,
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => 'Serengeti National Park – Seronera',
                'description' => 'Central Serengeti wildlife game drives & romantic tented camp stay',
                'day_number' => 1,
                'stop_type' => 'park',
                'latitude' => -2.4467200,
                'longitude' => 34.8190900,
                'sort_order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'Ngorongoro Crater',
                'description' => 'Full-day Big Five crater floor game drive & crater rim lodge stay',
                'day_number' => 3,
                'stop_type' => 'park',
                'latitude' => -3.1666700,
                'longitude' => 35.5833300,
                'sort_order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'Arusha (Drop-off / End Point)',
                'description' => 'End of safari - Drop-off at Arusha hotel, JRO or ARK airport',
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
                'short_description' => 'Vivi un indimenticabile safari romantico di 3 giorni in Tanzania attraverso il Parco Nazionale del Serengeti e lo spettacolare Cratere di Ngorongoro in un Land Cruiser 4x4 privato.',
                'description' => '<p>Festeggia l\'inizio della tua vita insieme con un safari romantico di 3 giorni attraverso le destinazioni selvagge più iconiche della Tanzania. Progettato specificamente per neosposi e coppie in cerca di privacy, lusso e avventura, questo safari privato unisce l\'emozione dell\'avvistamento della fauna selvaggia ad un\'atmosfera serena e romantica sotto il cielo africano.</p><p>Dal tuo punto di partenza ad Arusha, viaggerai in un Land Cruiser 4x4 privato e personalizzato, dotato di tetto panoramico apribile, prese per ricarica e bevande refrigerate. Attraversa le leggendarie pianure del Serengeti, casa di predatori e grandi mandrie selvagge, dove le tue serate saranno trascorse in intimi campi tendati di lusso con cene a lume di candela.</p><p>Scendi nel mozzafiato Cratere di Ngorongoro, patrimonio mondiale UNESCO, per l\'opportunità di avvistare il raro Rinoceronte Nero e tutti i membri dei Big Five in un solo giorno. Con la guida esperta privata e un ritmo flessibile, questo safari di luna di miele offre una miscela perfetta di lusso, conservazione e romanticismo.</p>',
            ]
        );

        // Also sync TourPackage record if table exists
        if (Schema::hasTable('tour_packages')) {
            TourPackage::updateOrCreate(
                ['slug' => self::SLUG],
                [
                    'tour_id' => $tour->id,
                    'name' => '3 Days Serengeti & Ngorongoro Crater Tanzania Honeymoon Safari',
                    'tagline' => 'Private Romantic Couples Safari to Serengeti & Ngorongoro Crater',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'honeymoon',
                    'comfort_level' => 'luxury',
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
