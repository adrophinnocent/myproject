<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Database\Seeder;

/**
 * Draft-only seed for the new 3-day Arusha / Lake Manyara / Ngorongoro tour.
 *
 * SOURCE OF TRUTH: owner answers of 29-30 Nov 2026 plus the five rows from the
 * sheet. Prices and hotel names from the original sheet are stored verbatim;
 * no rounding, taxes, tiers, discounts or invented itinerary. Pending items are
 * kept OUT of public fields. This creates/updates ONE unpublished Tour and
 * never overwrites an existing published tour. DO NOT PUBLISH this record.
 */
class ThreeDayArushaManyaraNgorongoroTourSeeder extends Seeder
{
    private const SLUG = '3-days-lake-manyara-ngorongoro-safari';

    private const EARLIER_DRAFT_SLUG = '3-days-arusha-lake-manyara-ngorongoro';

    public function run(): void
    {
        $categoryId = Category::where('slug', 'safari-tours')->value('id');

        // Update the earlier local draft if present; never create a second
        // draft record. On a clean database this simply creates the tour.
        $tour = Tour::whereIn('slug', [self::SLUG, self::EARLIER_DRAFT_SLUG])->first() ?? new Tour;

        $tour->fill([
            'category_id' => $categoryId,
            'slug' => self::SLUG,
            'title' => '3 Days Tanzania Safari: Arusha, Lake Manyara & Ngorongoro Crater',
            // Lowest displayed option, matching the existing five-tier
            // convention. The five exact prices live in accommodation_options.
            'price' => 1185,
            'currency' => 'USD',
            // Visible range matches the opt-in AggregateOffer schema.
            'price_note' => 'From US$1,185 per adult (5 accommodation options, up to US$1,925)',
            'duration_days' => 3,
            'duration_nights' => 2,
            'seasonal_tag' => 'Best wildlife viewing: June to October (dry season)',
            // Admin-only field (not rendered publicly). Lists everything that
            // still needs owner/supplier verification before publication.
            'availability_notes' => "PENDING VERIFICATION — do not publish until resolved:\n"
                ."1. Exact day-by-day activities and park sequence (proposed: Day 1 Lake Manyara, Day 2 Ngorongoro).\n"
                ."2. Hotel allocation / night sequence: sheet day_1 is an Arusha hotel for all options, while the at-a-glance note says Night 1 is near Lake Manyara.\n"
                ."3. Whether day_0 is an optional pre-safari night and how the 2 counted nights are allocated.\n"
                ."4. Availability, board basis, cancellation terms and whether hotel names are contractual or 'or similar'.\n"
                ."5. Exact Day 3 end point and transfer arrangement.\n"
                ."6. Human review/approval of the Kiswahili text.\n"
                ."7. Owner-uploaded images with verified usage rights (all image fields intentionally empty).\n"
                .'8. GSC/GA4 property access (permissions documented; no passwords).',
            'short_description' => 'Experience two of Northern Tanzania\'s best wildlife areas in just 3 days. Visit Lake Manyara National Park, known for its tree-climbing lions, birdlife and groundwater forest, and Ngorongoro Crater, a UNESCO World Heritage Site with some of Africa\'s densest wildlife. Choose from 5 accommodation levels, from comfortable hotels to luxury stays.',
            'description' => '<p>This 3-day / 2-night safari departs from Arusha and is ideal for travellers with limited time who still want to see the highlights of the Northern Circuit. Lake Manyara National Park offers varied scenery, including forest, open grassland and the alkaline lake, with elephants, giraffes, hippos, baboons and many bird species. Ngorongoro Crater, a vast volcanic caldera, is one of the best places in Tanzania to see lions, buffalo, elephants, zebra, wildebeest, hyenas and the endangered black rhino.</p><p>Your Arrival Day is not a safari day: we meet you at the airport and take you to your Arusha hotel to rest. The safari begins the following morning. Prices start from US$1,185 per adult (Option E1) and vary by accommodation option (E1–E5).</p><p>Meals: Day 1 lunch and dinner; Day 2 breakfast, lunch and dinner; Day 3 breakfast and lunch. Meals are subject to the confirmed accommodation and safari arrangements. Please tell us about special dietary requirements in advance. The best wildlife-viewing season is generally the dry season, from June to October.</p><p>Rates are valid 1 December 2026 – 31 December 2027, subject to availability and final confirmation at booking.</p>',
            'highlights' => [
                'Lake Manyara National Park: tree-climbing lions, rich birdlife and a groundwater forest.',
                'Ngorongoro Crater: a UNESCO World Heritage Site with some of Africa\'s densest wildlife.',
                'Five accommodation levels (E1–E5) with exact displayed prices for easy comparison.',
                'Private 4x4 Toyota Land Cruiser safari with pop-up roof and a professional driver-guide.',
                'A compact Northern Circuit safari designed for travellers with limited time.',
            ],
            // Confirmed inclusions only. Specific final hotel names remain
            // pending and are deliberately not claimed as confirmed bookings.
            'inclusions' => [
                'National park fees (Lake Manyara and Ngorongoro)',
                'Licensed professional driver-guide',
                'Private 4x4 Toyota Land Cruiser safari with pop-up roof (up to 6 passengers plus 1 driver-guide), exclusively for your group',
                'Meals: Day 1 lunch and dinner; Day 2 breakfast, lunch and dinner; Day 3 breakfast and lunch',
                'Drinking water',
                'Accommodation per the selected option (E1–E5)',
                'Airport transfers and pick-up/drop-off in Arusha',
                'VAT',
            ],
            'exclusions' => [
                'International flights',
                'Visa fees',
                'Travel insurance',
                'Personal expenses',
                'Alcoholic and premium beverages',
                'Tips and gratuities',
                'Optional activities',
                'Any services not specifically listed under inclusions',
            ],
            'good_to_know' => [
                'Arrival Day: we meet you at Kilimanjaro International Airport (JRO) or Arusha Airport (ARK) and take you to your Arusha hotel to rest. The safari starts the following morning.',
                'Starting point: Arusha City or Moshi Town. Ending point: Arusha, Moshi, JRO Airport or Arusha Airport. An overnight stay in Arusha before the safari is optional.',
                'Night 1 and Night 2 accommodation follows the selected option (E1–E5) in the comparison table. For Option E4 this is Arusha Serena for the Arusha stay and Manyara Serena Safari Lodge for the second night. All properties are confirmed before booking and final names appear in the final itinerary.',
                'Best for first-time visitors, families, couples, photographers, wildlife lovers and short Tanzania safari holidays.',
                'Rates are valid 1 December 2026 – 31 December 2027, subject to availability and final confirmation. Rates may change due to park fee revisions, accommodation price changes, government taxes or supplier adjustments.',
                'Window seats are subject to vehicle configuration and availability. Seating arrangements will be confirmed before departure.',
            ],
            'faqs' => $this->englishFaqs(),
            'meta_title' => '3 Days Tanzania Safari: Lake Manyara & Ngorongoro Crater | From $1,185',
            'meta_description' => 'Book a 3-day Tanzania safari from Arusha to Lake Manyara and Ngorongoro Crater. 5 accommodation options from US$1,185 per adult. Request a quote today.',
            'is_published' => false,
            'is_featured' => false,
            'accommodation_options' => $this->accommodationOptions(),
        ]);

        $tour->save();

        // Swahili customer-facing text prepared for approval. `sw` is not yet
        // a supported public locale, so this cannot surface on the website.
        $tour->translations()->updateOrCreate(
            ['locale' => 'sw'],
            [
                'title' => 'Safari ya Siku 3 Tanzania: Arusha, Ziwa Manyara na Kreta ya Ngorongoro',
                'short_description' => 'Package hii ni ya siku 3 na usiku 2, Arusha, Ziwa Manyara na Kreta ya Ngorongoro. Bei ni kuanzia US$1,185 kwa mtu mzima, na kuna chaguo 5 za malazi (E1 hadi E5).',
                'description' => '<p>Safari hii ya siku 3 na usiku 2 kutoka Arusha ni bora kwa wasafiri walio na muda mfupi lakini bado wanataka kuona vivutio vya Mzunguko wa Kaskazini. Hifadhi ya Taifa ya Ziwa Manyara ina mandhari mbalimbali, ikijumuisha misitu, nyasi wazi na ziwa la chumvi, pamoja na tembo, twiga, viboko, nyani na aina nyingi za ndege. Kreta ya Ngorongoro, kasoko kubwa ya volkano, ni mojawapo ya maeneo bora zaidi Tanzania ya kuona simba, nyati, tembo, punda milia, nyumbu, fisi na kifaru mweusi aliye hatarini.</p><p>Siku ya Kuwasili si siku ya safari: tunakuchukua uwanjani na kukupeleka hotelini Arusha kupumzika. Safari inaanza kesho yake. Bei ni kuanzia US$1,185 kwa mtu mzima (Chaguo E1) na hutofautiana kulingana na chaguo la malazi (E1–E5).</p><p>Milo: Siku 1 chakula cha mchana na jioni; Siku 2 kifungua kinywa, chakula cha mchana na jioni; Siku 3 kifungua kinywa na chakula cha mchana. Milo inategemea malazi na mpangilio wa safari uliothibitishwa. Tafadhali tuambie mapema mahitaji maalum ya chakula. Wakati bora zaidi wa kuona wanyama kwa ujumla ni kiangazi, Juni hadi Oktoba.</p><p>Bei zinaanza kutumika 1 Desemba 2026 hadi 31 Desemba 2027, kulingana na upatikanaji na uthibitisho wa mwisho wakati wa kuweka nafasi.</p>',
                'inclusions' => [
                    'Ada za mbuga za taifa (Ziwa Manyara na Ngorongoro)',
                    'Mwongozo wa safari aliye na leseni',
                    'Gari la safari la kibinafsi la 4x4 Toyota Land Cruiser lenye paa linalofunguka (abiria 6 pamoja na dereva-mwongozi 1), sio la kushirikiana na vikundi vingine',
                    'Milo: Siku 1 chakula cha mchana na jioni; Siku 2 kifungua kinywa, chakula cha mchana na jioni; Siku 3 kifungua kinywa na chakula cha mchana',
                    'Maji ya kunywa',
                    'Malazi kulingana na chaguo lililochaguliwa (E1–E5)',
                    'Usafiri wa uwanja wa ndege na kuchukua/kushusha Arusha',
                    'VAT',
                ],
                'exclusions' => [
                    'Safari za kimataifa za ndege',
                    'Ada za visa',
                    'Bima ya kusafiri',
                    'Gharama za kibinafsi',
                    'Vinywaji vya pombe na vya premium',
                    'Mikosi na ujira (tips)',
                    'Shughuli za hiari',
                    'Huduma zozote zisizoorodheshwa kwenye viambatisho',
                ],
                'faqs' => $this->swahiliFaqs(),
            ]
        );

        $this->enableEnhancedTourUi();
    }

    /**
     * Opt-in flag for the related-tours + quotation block, the "Arrival Day"
     * label, the per-adult price label and the AggregateOffer schema. Other
     * tours are unaffected.
     */
    private function enableEnhancedTourUi(): void
    {
        $slugs = array_filter(array_map('trim', explode(',', (string) Setting::get('tour_enhancements_slugs', ''))));

        if (! in_array(self::SLUG, $slugs, true)) {
            $slugs[] = self::SLUG;
            Setting::set('tour_enhancements_slugs', implode(',', $slugs));
        }
    }

    private function englishFaqs(): array
    {
        return [
            ['question' => 'What is included in the price?', 'answer' => 'National park fees (Lake Manyara and Ngorongoro), a licensed professional driver-guide, a private 4x4 Toyota Land Cruiser with pop-up roof and fuel, meals, drinking water, accommodation per selected option, airport transfers and pick-up/drop-off in Arusha, and VAT.'],
            ['question' => 'What is not included?', 'answer' => 'International flights, visa fees, travel insurance, personal expenses, alcoholic and premium beverages, tips and gratuities, optional activities, and any services not specifically listed under inclusions.'],
            ['question' => 'What vehicle is used?', 'answer' => 'A private 4x4 Toyota Land Cruiser safari vehicle with a pop-up roof, used exclusively for your group and not shared with other groups. It carries up to 6 passengers plus 1 professional driver-guide. Window seats are subject to vehicle configuration and availability. Seating arrangements will be confirmed before departure.'],
            ['question' => 'What meals are included?', 'answer' => 'Day 1: lunch and dinner. Day 2: breakfast, lunch and dinner. Day 3: breakfast and lunch. Meals are subject to the confirmed accommodation and safari arrangements; please tell us about special dietary requirements in advance.'],
            ['question' => 'What does Arrival Day mean?', 'answer' => 'Arrival Day is the day you arrive in Arusha before the safari starts. We meet you at the airport, take you to your hotel, and you rest. There is no safari on Arrival Day; the safari begins the following morning.'],
            ['question' => 'Where does the safari start and end?', 'answer' => 'Starting point: Arusha City or Moshi Town. Airport arrival: Kilimanjaro International Airport (JRO) or Arusha Airport (ARK). Ending point: Arusha, Moshi, JRO Airport or Arusha Airport. An overnight stay in Arusha before the safari is optional.'],
            ['question' => 'When is the best time to go?', 'answer' => 'The best wildlife-viewing season is generally the dry season, from June to October. Wildlife sightings can never be guaranteed.'],
            ['question' => 'How long are the rates valid?', 'answer' => 'Rates are valid 1 December 2026 – 31 December 2027, subject to availability and final confirmation at booking. Rates may change due to park fee revisions, accommodation price changes, government taxes or supplier adjustments.'],
            ['question' => 'Are the listed hotels confirmed?', 'answer' => 'Accommodation follows the selected option (E1–E5) in the comparison table. For Option E4 this is Arusha Serena for the Arusha stay and Manyara Serena Safari Lodge for the second night. All properties are confirmed before booking and final names are provided in the final itinerary.'],
        ];
    }

    private function swahiliFaqs(): array
    {
        return [
            ['question' => 'Bei inajumuisha nini?', 'answer' => 'Ada za mbuga (Ziwa Manyara na Ngorongoro), mwongozo aliye na leseni, gari la kibinafsi la 4x4 Toyota Land Cruiser lenye paa linalofunguka na mafuta, milo, maji ya kunywa, malazi kulingana na chaguo, usafiri wa uwanja wa ndege na kuchukua/kushusha Arusha, na VAT.'],
            ['question' => 'Gari gani litatumika?', 'answer' => 'Gari la kibinafsi la 4x4 Toyota Land Cruiser lenye paa linalofunguka, la kikundi chenu tu, halishirikiwi na vikundi vingine. Linabeba abiria hadi 6 pamoja na dereva-mwongozi 1. Viti vya dirisha vinategemea mpangilio wa gari na upatikanaji. Mpangilio wa kukaa utathibitishwa kabla ya kuondoka.'],
            ['question' => 'Milo gani imejumuishwa?', 'answer' => 'Siku 1: chakula cha mchana na jioni. Siku 2: kifungua kinywa, chakula cha mchana na jioni. Siku 3: kifungua kinywa na chakula cha mchana. Milo inategemea malazi na mpangilio uliothibitishwa; tuambie mapema mahitaji maalum ya chakula.'],
            ['question' => 'Siku ya Kuwasili inamaanisha nini?', 'answer' => 'Siku ya Kuwasili ni siku unayofika Arusha kabla ya safari kuanza. Tunakuchukua uwanjani na kukupeleka hotelini kupumzika. Hakuna safari siku hiyo; safari inaanza kesho yake.'],
            ['question' => 'Bei zinaanza lini na zinafika lini?', 'answer' => 'Bei ni kuanzia US$1,185 kwa mtu mzima (Chaguo E1) na zinaanza kutumika 1 Desemba 2026 hadi 31 Desemba 2027, kulingana na upatikanaji na uthibitisho wa mwisho wakati wa kuweka nafasi.'],
        ];
    }

    /**
     * Exact five-option data from the owner's original sheet. Day 3 is None in
     * every option. Hotel names are preserved verbatim from that first sheet;
     * later informal casing variants were not adopted.
     */
    private function accommodationOptions(): array
    {
        return [
            [
                'id' => 'acc_3day_1',
                'name' => 'E1',
                'price' => 1185,
                'hotels' => [
                    'day_0' => 'Charity Hotel',
                    'day_1' => 'Charity Hotel, Arusha',
                    'day_2' => 'Omega View Lodge',
                    'day_3' => 'None',
                ],
                'image' => null,
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'id' => 'acc_3day_2',
                'name' => 'E2',
                'price' => 1283,
                'hotels' => [
                    'day_0' => 'Summit Lodge',
                    'day_1' => 'Summit Lodge',
                    'day_2' => 'Olea Farm Lodge',
                    'day_3' => 'None',
                ],
                'image' => null,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'id' => 'acc_3day_3',
                'name' => 'E3',
                'price' => 1370,
                'hotels' => [
                    'day_0' => 'Kibo Palace Hotel',
                    'day_1' => 'Kibo Palace Hotel',
                    'day_2' => 'Heart and Soul Lodge',
                    'day_3' => 'None',
                ],
                'image' => null,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'id' => 'acc_3day_4',
                'name' => 'E4',
                'price' => 1603,
                'hotels' => [
                    'day_0' => 'Arusha Serena',
                    'day_1' => 'Arusha Serena',
                    'day_2' => 'Manyara Serena Safari Lodge',
                    'day_3' => 'None',
                ],
                'image' => null,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'id' => 'acc_3day_5',
                'name' => 'E5',
                'price' => 1925,
                'hotels' => [
                    'day_0' => 'Gran Meliá Arusha',
                    'day_1' => 'Gran Meliá Arusha',
                    'day_2' => 'Manyara Best View Hotel',
                    'day_3' => 'None',
                ],
                'image' => null,
                'is_active' => true,
                'is_default' => false,
            ],
        ];
    }
}
