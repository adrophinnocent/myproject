<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class HoneymoonSafariBlogSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('is_admin', true)->first() ?? User::first();

        $category = BlogCategory::firstOrCreate(
            ['slug' => 'safari-tips'],
            ['name' => 'Safari Tips']
        );

        $slug = 'ultimate-tanzania-honeymoon-safari-guide';

        $existing = BlogPost::where('slug', $slug)->first();

        $content = <<<'HTML'
<p class="lead text-lg md:text-xl text-stone-900 mb-6 font-serif leading-relaxed font-semibold">
    Few experiences compare to celebrating the beginning of married life with an unforgettable Tanzania honeymoon safari. Imagine waking up to the sounds of the African wilderness, watching the golden sunrise illuminate the endless Serengeti plains, enjoying private game drives in search of magnificent wildlife, and ending each day with romantic dinners beneath the African night sky.
</p>

<p class="mb-6 leading-relaxed text-stone-800 font-normal">
    Tanzania is one of Africa's most remarkable honeymoon destinations, offering an exceptional combination of luxury safari experiences, breathtaking natural landscapes, exclusive accommodation, and tropical island relaxation. From the wildlife-rich plains of Serengeti National Park and the spectacular Ngorongoro Crater to the white-sand beaches of Zanzibar, couples can experience the perfect balance of adventure, romance, and relaxation.
</p>

<p class="mb-6 leading-relaxed text-stone-800 font-normal">
    Whether you are planning a luxury Tanzania honeymoon package, a private African safari for two, or a romantic safari and Zanzibar beach holiday, Tanzania offers countless opportunities to create memories that last a lifetime.
</p>

<p class="mb-8 leading-relaxed text-stone-800 font-normal">
    This comprehensive Tanzania honeymoon safari guide explores the best destinations, romantic safari lodges, private game drives, luxury experiences, suggested itineraries, travel seasons, and practical planning advice to help you organise your perfect romantic getaway.
</p>

<hr class="my-10 border-[#e8dfcf]" />

<!-- 1. Why Tanzania Is One of Africa's Best Honeymoon Destinations -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    1. Why Tanzania Is One of Africa's Best Honeymoon Destinations
</h2>

<p class="mb-4 leading-relaxed text-stone-800">
    Choosing the right honeymoon destination is an important part of beginning your journey together. Tanzania offers something special for couples who want more than a traditional beach holiday. It combines extraordinary wildlife encounters, beautiful landscapes, personalised safari experiences, and relaxing tropical beaches in one unforgettable destination.
</p>

<p class="mb-6 leading-relaxed text-stone-800">
    A Tanzania honeymoon safari allows couples to experience the excitement of exploring Africa's wilderness while enjoying comfortable accommodation and memorable romantic experiences.
</p>

<h3 class="font-serif text-xl text-[#8A6D0B] font-bold mt-6 mb-3">Exceptional Wildlife and Natural Beauty</h3>
<p class="mb-4 leading-relaxed text-stone-800">
    Tanzania is home to some of Africa's most famous wildlife destinations. The Serengeti ecosystem, Ngorongoro Conservation Area, Tarangire National Park, and Lake Manyara National Park offer opportunities to discover diverse wildlife and spectacular scenery. Couples can enjoy sightings of elephants, lions, giraffes, zebras, buffaloes, leopards, and many other animals in their natural habitats.
</p>

<h3 class="font-serif text-xl text-[#8A6D0B] font-bold mt-6 mb-3">Private and Personalised Safari Experiences</h3>
<p class="mb-4 leading-relaxed text-stone-800">
    A private Tanzania safari gives honeymoon couples the opportunity to explore national parks with their own professional driver-guide and safari vehicle. Instead of following a shared group schedule, couples can enjoy a more personalised journey, spend additional time observing wildlife, and make the most of photography opportunities within park regulations.
</p>

<h3 class="font-serif text-xl text-[#8A6D0B] font-bold mt-6 mb-3">Romantic Luxury Accommodation</h3>
<p class="mb-4 leading-relaxed text-stone-800">
    Tanzania offers a wide range of romantic safari accommodation, including luxury tented camps, boutique lodges, exclusive safari suites, and beautiful properties overlooking natural landscapes. Couples may enjoy private verandas, outdoor bathing facilities, scenic swimming pools, personalised dining, and special honeymoon arrangements.
</p>

<h3 class="font-serif text-xl text-[#8A6D0B] font-bold mt-6 mb-3">The Perfect Safari and Beach Combination</h3>
<p class="mb-6 leading-relaxed text-stone-800">
    One of the biggest advantages of choosing Tanzania for your honeymoon is the opportunity to combine a wildlife safari with a Zanzibar beach holiday. After exploring the Serengeti and Ngorongoro, couples can travel to Zanzibar to enjoy warm Indian Ocean waters, beautiful beaches, cultural excursions, and peaceful resort accommodation.
</p>

<!-- 2. Top Romantic Experiences to Include in Your Tanzania Honeymoon -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    2. Top Romantic Experiences to Include in Your Tanzania Honeymoon
</h2>

<p class="mb-6 leading-relaxed text-stone-800">
    A memorable African honeymoon is about the experiences you share along the way. Tanzania offers a variety of romantic activities that can make your safari and beach holiday even more special:
</p>

<div class="space-y-6 mb-8">
    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-xl text-stone-900 font-bold mb-2">Private Game Drives in the Serengeti</h3>
        <p class="text-sm text-stone-700 leading-relaxed">
            With a dedicated 4x4 safari vehicle and professional guide, explore the vast plains in complete privacy. Witness the Great Wildebeest Migration, search for the Big Five, and enjoy the flexibility of setting your own pace without sharing with strangers.
        </p>
    </div>

    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-xl text-stone-900 font-bold mb-2">Romantic Sundowners in the African Wilderness</h3>
        <p class="text-sm text-stone-700 leading-relaxed">
            Watch the African sun disappear behind the horizon while enjoying chilled drinks and gourmet canapés atop ancient Kopje rocks overlooking the vast savannah.
        </p>
    </div>

    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-xl text-stone-900 font-bold mb-2">Hot Air Balloon Safari Over the Serengeti</h3>
        <p class="text-sm text-stone-700 leading-relaxed">
            Float silently over the vast Serengeti ecosystem at sunrise as wildlife awakens below. Toast to your love with a bush-cooked gourmet breakfast and chilled champagne upon landing.
        </p>
    </div>

    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-xl text-stone-900 font-bold mb-2">Romantic Bush Dinners</h3>
        <p class="text-sm text-stone-700 leading-relaxed">
            Dine beneath a blanket of stars with candlelight, private butler service, local culinary delicacies, and the soothing ambient sounds of the African night.
        </p>
    </div>
</div>

<!-- 3. Best Romantic Safari Lodges and Luxury Accommodation -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    3. Best Romantic Safari Lodges and Luxury Accommodation in Tanzania
</h2>

<p class="mb-4 leading-relaxed text-stone-800">
    Choosing the right accommodation is an important part of planning a romantic Tanzania honeymoon. The accommodation you select can influence the atmosphere, comfort, privacy, and overall experience of your safari.
</p>

<ul class="list-disc pl-6 space-y-2 mb-6 text-stone-800">
    <li><strong>Luxury Tented Camps in the Serengeti:</strong> Intimate canvas suites featuring en-suite bathrooms, private verandas, outdoor showers, and panoramic views of wildlife migration routes.</li>
    <li><strong>Romantic Lodges Around Ngorongoro:</strong> High-altitude luxury retreats perched on the crater rim with cozy fireplaces, clawfoot bathtubs, and dramatic cloud forest vistas.</li>
    <li><strong>Intimate Safari Lodges in Tarangire:</strong> Boutique treehouse lodges nestled among ancient baobab trees and giant elephant herds.</li>
</ul>

<!-- 4. The Perfect Zanzibar Honeymoon -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    4. The Perfect Zanzibar Honeymoon: Romantic Beaches and Tropical Experiences
</h2>

<p class="mb-6 leading-relaxed text-stone-800">
    After several days exploring Tanzania's national parks, Zanzibar offers a beautiful setting for relaxation and romance. Located in the Indian Ocean, Zanzibar is famous for its white-sand beaches, turquoise waters, palm-lined coastlines, and rich Swahili heritage.
</p>

<div class="grid md:grid-cols-2 gap-4 mb-8">
    <div class="p-5 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-lg text-stone-900 font-bold mb-1">Nungwi &amp; Kendwa</h3>
        <p class="text-xs text-stone-700">Famous for non-tidal crystal waters, golden sunsets, beachfront resorts, and vibrant dhow sailing cruises.</p>
    </div>
    <div class="p-5 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-serif text-lg text-stone-900 font-bold mb-1">Matemwe &amp; Paje</h3>
        <p class="text-xs text-stone-700">Secluded, peaceful boutique escapes near Mnemba Atoll snorkeling reefs and kite-surfing beaches.</p>
    </div>
</div>

<!-- 5. Recommended Tanzania Honeymoon Safari Itineraries -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    5. Recommended Tanzania Honeymoon Safari and Zanzibar Itineraries
</h2>

<div class="space-y-6 mb-8">
    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-[#f6eedb] text-[#8A6D0B] border border-[#e8dfcf] text-[10px] font-black uppercase tracking-widest mb-2">7 to 8 Days</span>
        <h3 class="font-serif text-xl font-bold text-stone-900 mb-2">Short Romantic Safari &amp; Beach Escape</h3>
        <p class="text-xs text-stone-700 font-medium">Tarangire National Park (2 days) → Ngorongoro Crater (1 day) → Zanzibar Beach Resort (4 days).</p>
    </div>

    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-[#f6eedb] text-[#8A6D0B] border border-[#e8dfcf] text-[10px] font-black uppercase tracking-widest mb-2">10 to 12 Days</span>
        <h3 class="font-serif text-xl font-bold text-stone-900 mb-2">Classic Tanzania Bush-to-Beach Honeymoon</h3>
        <p class="text-xs text-stone-700 font-medium">Tarangire (2 days) → Serengeti National Park (3 days) → Ngorongoro Crater (1 day) → Zanzibar Beach Villa (5 days).</p>
    </div>

    <div class="p-6 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-[#f6eedb] text-[#8A6D0B] border border-[#e8dfcf] text-[10px] font-black uppercase tracking-widest mb-2">13 to 14 Days</span>
        <h3 class="font-serif text-xl font-bold text-stone-900 mb-2">Ultimate Grand Luxury Tanzania &amp; Zanzibar Journey</h3>
        <p class="text-xs text-stone-700 font-medium">Tarangire → Central &amp; Northern Serengeti Migration → Ngorongoro Crater Rim → Stone Town &amp; Nungwi Private Plunge Pool Villa.</p>
    </div>
</div>

<!-- 6. How to Combine Serengeti & Zanzibar -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    6. How to Combine a Serengeti Safari with a Zanzibar Beach Holiday
</h2>
<p class="mb-6 leading-relaxed text-stone-800">
    Flight connections from Serengeti dirt airstrips (e.g. Seronera or Kogatende) land directly at Zanzibar International Airport (ZNZ) in under 2 hours via Coastal Aviation or Auric Air. Twina Safaris arranges all bush flights, luggage handling, and airport transfers seamlessly.
</p>

<!-- 7. Best Time to Visit -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    7. Best Time to Visit Tanzania for a Honeymoon Safari
</h2>
<div class="overflow-x-auto mb-8">
    <table class="w-full text-left text-xs text-stone-800 border-collapse border border-[#e8dfcf]">
        <thead>
            <tr class="bg-[#f6eedb] text-[#8A6D0B] font-black uppercase">
                <th class="p-3 border border-[#e8dfcf]">Season</th>
                <th class="p-3 border border-[#e8dfcf]">Months</th>
                <th class="p-3 border border-[#e8dfcf]">Why Couples Love It</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e8dfcf] bg-[#fcfaf7]">
            <tr>
                <td class="p-3 font-bold border border-[#e8dfcf] text-stone-900">Dry Season (Peak)</td>
                <td class="p-3 border border-[#e8dfcf]">June – October</td>
                <td class="p-3 border border-[#e8dfcf]">Optimal wildlife viewing, Mara River Wildebeest Crossings, clear skies, ideal beach weather in Zanzibar.</td>
            </tr>
            <tr>
                <td class="p-3 font-bold border border-[#e8dfcf] text-stone-900">Calving &amp; Green Season</td>
                <td class="p-3 border border-[#e8dfcf]">January – March</td>
                <td class="p-3 border border-[#e8dfcf]">Thousands of baby wildebeests born daily in Southern Serengeti/Ndutu, lush green scenery, warm turquoise waters.</td>
            </tr>
            <tr>
                <td class="p-3 font-bold border border-[#e8dfcf] text-stone-900">Shoulder Season</td>
                <td class="p-3 border border-[#e8dfcf]">November &amp; May</td>
                <td class="p-3 border border-[#e8dfcf]">Fewer crowds, discounted luxury lodge rates, intimate atmosphere.</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 8. Cost Breakdown -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    8. How Much Does a Tanzania Honeymoon Safari Cost?
</h2>
<p class="mb-4 leading-relaxed text-stone-800">
    Costs depend on travel style, lodge tier, and flight preferences:
</p>
<ul class="list-disc pl-6 space-y-2 mb-6 text-stone-800">
    <li><strong>Mid-Range Private Honeymoon Safari:</strong> $1,600 – $2,500 per person (3 to 5 days safari + beach stay).</li>
    <li><strong>Luxury Bush &amp; Beach Honeymoon:</strong> $3,500 – $6,000 per person (7 to 10 days with fly-in safari flights).</li>
    <li><strong>Ultra-Luxury Private Escapes:</strong> $7,000+ per person with private plunge pools, butler service, and exclusive balloon flights.</li>
</ul>

<!-- 9. Practical Travel Tips -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    9. Practical Travel Tips for International Honeymoon Couples
</h2>
<ul class="list-disc pl-6 space-y-2 mb-6 text-stone-800">
    <li><strong>Visa:</strong> Apply online via the official Tanzania E-Visa portal prior to arrival.</li>
    <li><strong>Packing:</strong> Soft duffel bags are required for bush flights (15kg weight limit). Pack neutral khaki/olive clothing.</li>
    <li><strong>Honeymoon Perks:</strong> Notify Twina Safaris in advance so lodges prepare complimentary champagne, flower baths, and private bush dining surprises!</li>
</ul>

<!-- 10. Why Book With Twina Safaris -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    10. Why Book Your Tanzania Honeymoon with Twina Safaris?
</h2>
<p class="mb-6 leading-relaxed text-stone-800">
    Based in Moshi, Kilimanjaro, Twina Safaris &amp; Tours delivers authentic, custom-crafted romantic safaris. With private 4x4 Land Cruisers, expert local guides, handpicked romantic lodges, and 24/7 on-the-ground support, we transform your dream honeymoon into reality.
</p>

<!-- 11. FAQ Section -->
<h2 class="font-serif text-2xl md:text-3xl text-stone-900 font-bold mt-10 mb-4 pb-2 border-b border-[#e8dfcf]">
    11. Frequently Asked Questions About Tanzania Honeymoon Safaris
</h2>

<div class="space-y-4 mb-8">
    <div class="p-5 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-bold text-stone-900 text-base mb-1">Is Tanzania a good destination for a honeymoon?</h3>
        <p class="text-xs text-stone-700">Yes! Tanzania offers an unbeatable blend of world-class wildlife safaris, dramatic crater landscapes, luxury tented suites, and tropical Zanzibar beaches.</p>
    </div>
    <div class="p-5 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-bold text-stone-900 text-base mb-1">How many days are recommended for a Tanzania honeymoon?</h3>
        <p class="text-xs text-stone-700">10 to 12 days is ideal for a balanced safari (5 days) and Zanzibar beach stay (5 days).</p>
    </div>
    <div class="p-5 rounded-2xl bg-[#fcfaf7] border border-[#e8dfcf] shadow-sm">
        <h3 class="font-bold text-stone-900 text-base mb-1">Is a private safari vehicle included?</h3>
        <p class="text-xs text-stone-700">Yes! All Twina Safaris honeymoon packages include a private custom 4x4 Land Cruiser with pop-up roof and dedicated guide.</p>
    </div>
</div>

<!-- 12. Call to Action Banner (Official Website Dark Charcoal #12110e & Gold Scheme) -->
<div class="p-8 rounded-3xl bg-[#12110e] border border-[#d4af37]/40 text-center my-10 shadow-2xl text-white">
    <h2 class="font-serif text-2xl md:text-3xl font-bold text-[#fef08a] mb-3 leading-snug">
        12. Start Planning Your Dream Tanzania Honeymoon Today
    </h2>
    <p class="text-xs md:text-sm text-[#faf0d9] mb-6 max-w-2xl mx-auto leading-relaxed font-medium">
        Let Twina Safaris &amp; Tours design a personalized romantic safari tailored to your travel dates and budget. Contact our honeymoon specialists today!
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="/tours/honeymoon-safaris/3-days-serengeti-ngorongoro-honeymoon-safari.html" class="px-8 py-3.5 rounded-xl bg-[#d4af37] hover:bg-[#f8b218] text-stone-950 font-black text-xs uppercase tracking-widest shadow-xl transition-all">
            View Honeymoon Tour Package ($1,672)
        </a>
        <a href="/contact" class="px-8 py-3.5 rounded-xl border border-[#d4af37] text-[#fef08a] font-bold text-xs uppercase tracking-widest hover:bg-[#d4af37]/20 transition-all">
            Inquire Custom Honeymoon
        </a>
    </div>
</div>
HTML;

        $postData = [
            'author_id' => $adminUser?->id,
            'category_id' => $category->id,
            'title' => 'The Ultimate Tanzania Honeymoon Safari Guide: Romantic Lodges, Private Game Drives & Zanzibar Beaches',
            'slug' => $slug,
            'excerpt' => 'Few experiences compare to celebrating the beginning of married life with an unforgettable Tanzania honeymoon safari. Discover luxury lodges, private game drives in Serengeti & Ngorongoro, balloon safaris, and tropical Zanzibar beaches.',
            'content' => $content,
            'featured_image' => 'blog/honeymoon-guide-hero.jpg',
            'hero_caption' => 'Sunsets over the Serengeti, private luxury bush dinners, and turquoise waters in Zanzibar — the ultimate romantic getaway.',
            'tags' => ['honeymoon', 'tanzania safari', 'serengeti', 'zanzibar', 'romantic travel', 'luxury safari', 'ngorongoro'],
            'meta_title' => 'The Ultimate Tanzania Honeymoon Safari Guide (2026/2027)',
            'meta_description' => 'Plan your dream Tanzania honeymoon safari: romantic luxury lodges in Serengeti, private game drives in Ngorongoro, hot air balloon flights, and Zanzibar beaches.',
            'is_published' => true,
            'published_at' => now(),
            'views_count' => 380,
        ];

        if ($existing) {
            $existing->update($postData);
        } else {
            BlogPost::create($postData);
        }
    }
}
