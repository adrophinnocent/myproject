<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourRouteStop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FourDaysManyaraSerengetiNgorongoroSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'safari-tours'],
            ['name' => 'Safari Tours']
        );

        $destination = Destination::firstOrCreate(
            ['slug' => 'lake-manyara-national-park'],
            ['name' => 'Lake Manyara National Park']
        );

        $slug = 'manyara-serengeti-ngorongoro-4-days';

        $tourData = [
            'title' => '4 Days Manyara, Serengeti & Ngorongoro Crater Safari',
            'slug' => $slug,
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'tour_type_enum' => 'safari',
            'tour_type' => 'Multi-day Safari',
            'operator' => 'Twina Safaris',
            'short_description' => 'Explore three of Tanzania\'s most iconic wildlife destinations in four days, from Lake Manyara\'s lush forests to the endless Serengeti plains and the spectacular Ngorongoro Crater.',
            'description' => 'Experience an unforgettable four-day Tanzania wildlife safari covering Lake Manyara National Park, Serengeti National Park and the Ngorongoro Crater. Begin with a game drive through Lake Manyara\'s beautiful forests and lakeshore, famous for its tree-climbing lions, elephants and flamingos. Continue through the Ngorongoro Conservation Area into the Serengeti, where you will enjoy an afternoon game drive followed by a full day exploring the wildlife-rich Seronera Valley, rocky kopjes and surrounding plains. On the final day, descend into the magnificent Ngorongoro Crater for an exciting wildlife experience before returning to Arusha. This itinerary is ideal for first-time visitors looking to experience three remarkable destinations in a short but rewarding safari.',
            'highlights' => [
                'Discover tree-climbing lions, elephants and flamingos in Lake Manyara National Park.',
                'Enjoy an afternoon game drive across the beautiful Serengeti plains.',
                'Spend a full day exploring Serengeti National Park and the wildlife-rich Seronera Valley.',
                'Explore the famous rocky kopjes and rivers of the Serengeti.',
                'Descend into the spectacular Ngorongoro Crater for a memorable wildlife experience.',
                'Look out for lions, leopards, cheetahs, elephants, buffaloes and other wildlife.',
                'Travel in a private 4x4 Toyota Land Cruiser with a pop-up roof.',
                'Enjoy comfortable accommodation according to your selected tier.',
                'Experience a personalised safari with a professional driver-guide.',
            ],
            'price' => 1857.00,
            'price_note' => 'From USD 1,857 per person sharing, based on the E1 accommodation tier. Prices vary by accommodation tier and travel season.',
            'price_basis' => 'base_price',
            'deposit_required_percent' => 30,
            'deposit_percent' => 30,
            'currency' => 'USD',
            'destinations' => ['Lake Manyara National Park', 'Serengeti National Park', 'Ngorongoro Crater'],
            'region' => 'Manyara Region',
            'country' => 'Tanzania',
            'starts_in' => 'Arusha',
            'ends_in' => 'Arusha',
            'departure_location' => 'Arusha',
            'return_location' => 'Arusha',
            'location_name' => 'Lake Manyara • Serengeti • Ngorongoro Crater',
            'duration_days' => 4,
            'duration_nights' => 3,
            'nights' => 3,
            'duration_type' => 'Multi-day',
            'start_time' => '06:30',
            'end_time' => '17:00',
            'departure_time' => '06:30',
            'group_size_min' => 1,
            'group_size_max' => 6,
            'difficulty_level' => 'Easy',
            'difficulty' => 'easy',
            'fitness_level' => 'low',
            'accommodation_type' => 'Lodge and tented camp',
            'min_age' => 5,
            'max_age' => 85,
            'child_age_brackets' => [
                '0–4 years: Free when sharing with parents',
                '5–11 years: Child rate',
                '12+ years: Adult rate',
            ],
            'languages_offered' => ['English', 'Swahili'],
            'activities' => [
                'Game Drive',
                'Wildlife Viewing',
                'Photography',
                'Birdwatching',
                'Cultural Visit',
            ],
            'best_time_to_go' => [
                'June to October for the dry season',
                'January to March for the calving season',
            ],
            'itinerary' => [
                [
                    'day' => 1,
                    'title' => 'Arusha to Lake Manyara National Park to Karatu',
                    'route' => 'Arusha - Lake Manyara - Karatu',
                    'description' => 'After breakfast, depart from Arusha and drive towards Lake Manyara National Park, with a scenic stop at the Great Rift Valley viewpoint. Enjoy an afternoon game drive through the park\'s beautiful forests, open plains and lakeshore. Look out for elephants, hippos, flamingos and the famous tree-climbing lions. Enjoy a picnic lunch during your safari before continuing to Karatu for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for your selected accommodation tier.',
                ],
                [
                    'day' => 2,
                    'title' => 'Karatu to Serengeti National Park',
                    'route' => 'Karatu - Ngorongoro Conservation Area - Serengeti',
                    'description' => 'After breakfast, drive through the beautiful Ngorongoro Conservation Area towards the endless plains of Serengeti National Park. Enjoy scenic landscapes and wildlife viewing along the journey. Stop for a picnic lunch before continuing with an afternoon game drive across the Serengeti plains. Later, proceed to your camp for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for your selected accommodation tier.',
                ],
                [
                    'day' => 3,
                    'title' => 'Full Day in Serengeti National Park',
                    'route' => 'Serengeti National Park - Seronera Valley',
                    'description' => 'Spend a full day exploring the wildlife-rich Serengeti National Park. Enjoy morning and afternoon game drives through the famous Seronera Valley, around the rocky kopjes and along seasonal rivers. Look out for lions, leopards, cheetahs, elephants, giraffes, zebras and other wildlife. Enjoy a picnic lunch in the park before continuing your afternoon game drive. Return to camp in the late afternoon for dinner and overnight.',
                    'meals' => 'Breakfast, lunch, dinner',
                    'accommodation' => 'Overnight at the lodge or camp listed for your selected accommodation tier.',
                ],
                [
                    'day' => 4,
                    'title' => 'Serengeti to Ngorongoro Crater to Arusha',
                    'route' => 'Serengeti - Ngorongoro Crater - Arusha',
                    'description' => 'After an early breakfast, depart for the Ngorongoro Conservation Area and descend into the magnificent Ngorongoro Crater for a morning game drive. Explore the crater floor, home to diverse wildlife including elephants, lions, buffaloes, zebras, wildebeests and the endangered black rhino. Enjoy a picnic lunch near the hippo pool before ascending the crater walls and driving back to Arusha, arriving in the evening. This marks the end of your safari.',
                    'meals' => 'Breakfast, lunch',
                    'accommodation' => 'No accommodation - tour ends.',
                ],
            ],
            'map_location' => 'Lake Manyara • Serengeti • Ngorongoro Crater',
            'latitude' => -3.3869,
            'longitude' => 36.683,
            'meeting_point' => 'Hotel lobby in Arusha',
            'pickup_options' => ['hotel_pickup', 'airport_pickup', 'transport_included'],
            'transport_type' => '4x4 Toyota Land Cruiser with pop-up roof',
            'default_meeting_point_name' => 'Hotel pickup in Arusha',
            'meeting_point_address' => 'Your hotel in Arusha, Tanzania',
            'meeting_point_latitude' => -3.3869,
            'meeting_point_longitude' => 36.683,
            'meeting_point_google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.3869,36.683',
            'pickup_pricing_type' => 'included',
            'pickup_fee' => 0,
            'pickup_area_name' => 'Arusha',
            'pickup_time_info' => 'Pickup at 06:30 for multi-day safaris.',
            'dropoff_arrangements' => 'Drop-off at your hotel in Arusha at the end of the tour.',
            'pickup_instructions' => 'Please be in the hotel lobby 10 minutes before pickup time. Your safari guide will contact the hotel reception upon arrival.',
            'pickup_locations' => ['Arusha'],
            'inclusions' => [
                'Accommodation for 3 nights according to the selected accommodation tier.',
                'All meals as specified in the day-by-day itinerary.',
                'Private 4x4 Toyota Land Cruiser with pop-up roof.',
                'Professional English-speaking safari driver-guide.',
                'Fuel and transportation throughout the safari.',
                'All national park entry fees for the parks included in the itinerary.',
                'Ngorongoro Crater service fees.',
                'Drinking water in the safari vehicle throughout the trip.',
                'Hotel pickup and drop-off in Arusha.',
                'Government taxes and levies on the services listed above.',
            ],
            'exclusions' => [
                'International and domestic flights unless otherwise stated.',
                'Tanzania visa fees and travel insurance.',
                'Tips for the safari guide and camp staff.',
                'Personal expenses, laundry and telephone charges.',
                'Alcoholic and additional beverages not specified in the inclusions.',
                'Optional activities and extras not included in the itinerary.',
                'Accommodation before and after the safari.',
                'Airport transfers unless arranged as an additional service.',
            ],
            'what_to_bring' => [
                'Binoculars for wildlife viewing.',
                'Camera with a zoom lens and spare batteries.',
                'Sun hat, sunglasses and high-factor sunscreen.',
                'Neutral-coloured safari clothing.',
                'Warm fleece or jacket for early mornings and the Ngorongoro Crater rim.',
                'Light rain jacket, especially during the rainy season.',
                'Insect repellent and long-sleeved clothing.',
                'Reusable water bottle.',
                'Small day backpack.',
            ],
            'good_to_know' => [
                'The safari starts early, with multi-day departures from Arusha at approximately 06:30.',
                'Driving distances in Tanzania can be long, especially on the journey to Serengeti National Park.',
                'Game drives are planned around park operating hours and wildlife viewing opportunities.',
                'Mobile network coverage may be limited inside national parks.',
                'Some safari camps offer Wi-Fi in their main guest areas.',
                'The Serengeti and Ngorongoro Crater rim can be cold at night and during early mornings.',
                'Tipping is customary but not compulsory. USD 10-20 per guest per day for the guide is a typical guideline.',
            ],
            'what_to_pack' => [
                'Valid passport and Tanzania visa documents.',
                'Travel insurance documents.',
                'Yellow fever vaccination certificate if arriving from a country with a risk of transmission.',
                'Personal medication and any recommended malaria prophylaxis.',
                'Power bank and universal travel adapter.',
                'Small amount of US dollars in cash for tips and personal extras.',
                'Comfortable walking shoes.',
                'Warm clothing for early mornings and cool evenings.',
            ],
            'visa_and_health' => [
                'Most international visitors require a visa to enter Tanzania. Check the applicable requirements before travelling.',
                'A yellow fever vaccination certificate is required for travellers arriving from countries with a risk of transmission, subject to applicable entry rules.',
                'Malaria is present in the safari destinations. Consult a healthcare professional about appropriate preventive measures.',
                'Drink bottled or filtered water. Drinking water is provided in the safari vehicle.',
                'Travel insurance that includes medical evacuation is strongly recommended.',
                'The nearest major hospitals are in Arusha and Moshi. Safari camps generally have basic first-aid facilities.',
            ],
            'extras' => [
                ['name' => 'Maasai Village Visit', 'price' => 'On request', 'note' => 'Experience Maasai culture, traditions and daily village life through a guided visit. Village entry fees are paid directly to the community; the current rate will be confirmed before booking.'],
                ['name' => 'Guided Walking Safari with an Armed Ranger (Arusha National Park)', 'price' => 'On request', 'note' => 'Enjoy an approximately two-hour guided walking safari accompanied by an armed park ranger, offering a closer experience of the park\'s wildlife, plants and natural surroundings. This activity is subject to availability and is not part of the main itinerary.'],
                ['name' => 'Hot Air Balloon Safari over the Serengeti', 'price' => 'On request', 'note' => 'Enjoy a sunrise balloon flight over the Serengeti plains, followed by a bush breakfast. Available subject to availability, weather conditions and advance booking.'],
                ['name' => 'Airport Transfer', 'price' => 'On request', 'note' => 'Private airport pickup or drop-off from Kilimanjaro International Airport or Arusha Airport. Rates depend on the airport and transfer arrangements.'],
                ['name' => 'Extra Night in Arusha Before or After the Safari', 'price' => 'On request', 'note' => 'Extend your stay with an additional night in Arusha before or after your safari. Accommodation options and rates are available upon request.'],
            ],
            'cancellation_policy' => 'Free cancellation up to 30 days before departure. A 50% refund applies to cancellations made between 30 and 15 days before departure. No refund is available for cancellations made within 14 days of departure.',
            'refund_policy' => 'Approved refunds are processed through the original payment method within 14 working days. Park fees already paid to TANAPA are non-refundable.',
            'weather_policy' => 'Safaris operate throughout the year, regardless of normal seasonal weather conditions. In cases of severe weather or road closures, the itinerary may be adjusted to ensure guest safety. No refund is provided for weather-related itinerary changes.',
            'accommodation_options' => [
                [
                    'tier' => 'E1',
                    'name' => 'Standard Accommodation',
                    'price' => 1857,
                    'currency' => 'USD',
                    'price_basis' => 'Per person sharing',
                    'lodges' => [
                        'Night 1: Charity Hotel, Arusha',
                        'Night 2: Omega View Lodge, Karatu',
                        'Night 3: Serengeti Queens Camp, Central Serengeti',
                        'Night 4: Omega View Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E2',
                    'name' => 'Comfort Accommodation',
                    'price' => 1961,
                    'currency' => 'USD',
                    'price_basis' => 'Per person sharing',
                    'lodges' => [
                        'Night 1: Summit Lodge, Arusha',
                        'Night 2: Olea Farm Lodge, Karatu',
                        'Night 3: Tanzania Bush Camp, Central Serengeti',
                        'Night 4: Olea Farm Lodge, Karatu',
                    ],
                ],
                [
                    'tier' => 'E3',
                    'name' => 'Superior Accommodation',
                    'price' => 2171,
                    'currency' => 'USD',
                    'price_basis' => 'Per person sharing',
                    'lodges' => [
                        'Night 1: Kibo Palace Hotel, Arusha',
                        'Night 2: Olea Farm Lodge, Karatu',
                        'Night 3: Tanzania Bush Camp, Central Serengeti',
                        'Night 4: Ang\'ata Ngorongoro Camp, Ngorongoro',
                    ],
                ],
                [
                    'tier' => 'E4',
                    'name' => 'Luxury Accommodation',
                    'price' => 2642,
                    'currency' => 'USD',
                    'price_basis' => 'Per person sharing',
                    'lodges' => [
                        'Night 1: Arusha Serena Hotel, Arusha',
                        'Night 2: Manyara Serena Safari Lodge, Lake Manyara',
                        'Night 3: Serena Serengeti Safari Lodge, Serengeti',
                        'Night 4: Ngorongoro Serena Safari Lodge, Ngorongoro',
                    ],
                ],
                [
                    'tier' => 'E5',
                    'name' => 'Premium Luxury Accommodation',
                    'price' => 3560,
                    'currency' => 'USD',
                    'price_basis' => 'Per person sharing',
                    'lodges' => [
                        'Night 1: Gran Melia Arusha, Arusha',
                        'Night 2: Manyara Best View Lodge, Lake Manyara',
                        'Night 3: Melia Serengeti Safari Lodge, Serengeti',
                        'Night 4: Ngorongoro Melia Safari Lodge, Ngorongoro',
                    ],
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How much time do we spend in the Serengeti?',
                    'answer' => 'You spend one full day exploring Serengeti National Park, in addition to an afternoon game drive on arrival. This provides opportunities to explore the famous plains, Seronera Valley and surrounding wildlife areas.',
                ],
                [
                    'question' => 'Is the drive to the Serengeti tiring?',
                    'answer' => 'The journey from Karatu to Serengeti is relatively long, taking approximately six hours including stops. However, the route offers beautiful scenery through the Ngorongoro highlands and across the Serengeti plains, with breaks for lunch and photography.',
                ],
                [
                    'question' => 'Can I see the Great Migration?',
                    'answer' => 'The possibility of seeing the Great Migration depends on the season and the movement of the herds. From December to March, large herds are generally found around the southern plains and Ndutu area, while from June to October they are often further north. We can advise on expected wildlife movements before your booking.',
                ],
                [
                    'question' => 'What are the Serengeti camps like?',
                    'answer' => 'Accommodation depends on your selected tier. Options range from comfortable tented camps in the Serengeti to higher-end safari lodges in the E4 and E5 categories.',
                ],
                [
                    'question' => 'Is Lake Manyara worth visiting?',
                    'answer' => 'Yes. Lake Manyara offers a beautiful combination of groundwater forests, open plains and lakeshore habitats. It is known for its birdlife, elephants, hippos and famous tree-climbing lions.',
                ],
                [
                    'question' => 'Is this safari suitable for children?',
                    'answer' => 'Yes. The safari is suitable for children from approximately five years old. The long drive to Serengeti should be considered when planning the trip with younger travellers.',
                ],
                [
                    'question' => 'What should I bring on this safari?',
                    'answer' => 'Bring binoculars, a camera with a zoom lens, comfortable safari clothing, sunscreen, insect repellent and warm clothing for early mornings and cool evenings.',
                ],
                [
                    'question' => 'What is included in the safari price?',
                    'answer' => 'The safari includes three nights of accommodation according to the selected tier, meals as specified in the itinerary, a private 4x4 Toyota Land Cruiser, a professional driver-guide, park and conservation fees, drinking water and hotel pickup and drop-off in Arusha.',
                ],
            ],
            'departure_type' => 'every_day',
            'spots_per_departure' => 6,
            'seasonal_tag' => 'Year-round',
            'seasonal_pricing' => [
                'High season (June–October and December) and green season (November and March–May) rates apply. Request a quotation for your travel dates.',
            ],
            'booking_deadline_days' => 7,
            'availability_notes' => 'Daily departures are available subject to accommodation availability. During high season, we recommend booking at least seven days in advance.',
            'category_label' => 'Safari Tours',
            'feature_on_home' => false,
            'promo_line' => 'Explore Lake Manyara, Serengeti and Ngorongoro Crater in Four Unforgettable Days',
            'rating' => 4.8,
            'customer_quote_author' => '',
            'customer_quote' => '',
            'is_published' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new' => false,
            'limited_offer' => false,
            'sort_order' => 9,
            'meta_title' => '4 Days Manyara, Serengeti & Ngorongoro Safari',
            'meta_description' => 'Experience a 4-day Tanzania safari through Lake Manyara, Serengeti National Park and Ngorongoro Crater. Private 4x4 safari with E1–E5 accommodation options.',
            'meta_keywords' => '4 days Manyara Serengeti Ngorongoro safari, 4 day Tanzania safari, Serengeti safari 4 days, Ngorongoro Crater safari, Lake Manyara safari',
            'canonical_url' => 'https://twinasafaris.com/tours/manyara-serengeti-ngorongoro-4-days',
            'focus_keyword' => '4 days Manyara Serengeti Ngorongoro safari',
            'seo_title' => '4 Days Manyara, Serengeti & Ngorongoro Safari in Tanzania',
            'seo_description' => 'Book a 4-day Tanzania safari to Lake Manyara, Serengeti and Ngorongoro Crater. Enjoy wildlife game drives, private 4x4 transport and comfortable accommodation.',
            'seo_focus_keyword' => '4 days Manyara Serengeti Ngorongoro safari',
            'seo_secondary_keywords' => [
                '4 day Tanzania safari',
                'Serengeti safari 4 days',
                'Lake Manyara National Park safari',
                'Ngorongoro Crater tour',
                'Tanzania wildlife safari',
            ],
            'seo_slug' => $slug,
            'seo_canonical_url' => 'https://twinasafaris.com/tours/manyara-serengeti-ngorongoro-4-days',
            'seo_image_alt_text' => '4 Days Lake Manyara, Serengeti and Ngorongoro Crater Safari in Tanzania by Twina Safaris',
            'twitter_title' => '4 Days Manyara, Serengeti & Ngorongoro Safari',
            'twitter_description' => 'Discover Tanzania\'s iconic wildlife destinations in four days with Lake Manyara, a full day in Serengeti and Ngorongoro Crater.',
            'canonical_mode' => 'auto',
            'sitemap_included' => true,
            'special_notes' => 'Prices are quoted per adult sharing for the four-day safari. Accommodation options and rates depend on the selected tier and travel season. Serengeti camps in tiers E1–E3 may be subject to confirmation at the time of booking.',
            'payment_terms' => 'A 30% deposit is required to confirm the booking. The remaining balance is payable 30 days before arrival. Bank transfer, card and mobile money payments are accepted.',
            'emergency_contact' => ['+255 795 482 197'],
            'internal_notes' => 'Source: price_optionss_lastone.xlsx, row 9. Prices confirmed in the source document. Verify accommodation-night allocations before publishing.',
        ];

        // Guard columns against schema differences
        $existingColumns = array_flip(Schema::getColumnListing('tours'));
        $guardedTourData = array_intersect_key($tourData, $existingColumns);

        $tour = Tour::updateOrCreate(
            ['slug' => $slug],
            $guardedTourData
        );

        // Sync Route Stops if route_stops table exists
        if (Schema::hasTable('tour_route_stops')) {
            $tour->routeStops()->delete();

            $routeStops = [
                ['title' => 'Arusha', 'latitude' => -3.3869, 'longitude' => 36.683, 'stop_type' => 'start', 'day_number' => 1, 'sort_order' => 1],
                ['title' => 'Lake Manyara National Park', 'latitude' => -3.6167, 'longitude' => 35.8167, 'stop_type' => 'park', 'day_number' => 1, 'sort_order' => 2],
                ['title' => 'Karatu', 'latitude' => -3.3333, 'longitude' => 35.6667, 'stop_type' => 'accommodation', 'day_number' => 1, 'sort_order' => 3],
                ['title' => 'Ngorongoro Conservation Area', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'park', 'day_number' => 2, 'sort_order' => 4],
                ['title' => 'Serengeti National Park', 'latitude' => -2.4333, 'longitude' => 34.8333, 'stop_type' => 'park', 'day_number' => 2, 'sort_order' => 5],
                ['title' => 'Ngorongoro Crater', 'latitude' => -3.2, 'longitude' => 35.5, 'stop_type' => 'park', 'day_number' => 4, 'sort_order' => 6],
                ['title' => 'Arusha', 'latitude' => -3.3869, 'longitude' => 36.683, 'stop_type' => 'end', 'day_number' => 4, 'sort_order' => 7],
            ];

            foreach ($routeStops as $stop) {
                $tour->routeStops()->create($stop);
            }
        }
    }
}
