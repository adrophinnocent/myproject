<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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
<p class="lead text-lg text-slate-300 mb-6 font-serif leading-relaxed">
    Few experiences on Earth compare to the sheer romance of a Tanzanian honeymoon. Imagine watching the sun set in fiery crimson over the endless Serengeti plains with a glass of chilled champagne in hand, waking up to the gentle whispers of African wilderness, and ending your journey on white powder sand beaches bordering the crystal-turquoise Indian Ocean.
</p>

<p class="mb-6 leading-relaxed">
    Tanzania offers an unmatched blending of thrilling wildlife encounters, secluded luxury accommodations, and serene coastal relaxation. Whether you are dreaming of private 4x4 game drives in search of the Big Five, a breathtaking sunrise hot air balloon flight, or candlelit dinners under the velvet African sky, this guide covers everything you need to plan your ultimate Tanzania honeymoon safari.
</p>

<hr class="my-8 border-white/10" />

<h2 class="font-serif text-2xl text-amber-300 font-bold mb-4">1. Why Tanzania is Africa’s #1 Honeymoon Destination</h2>

<p class="mb-4 leading-relaxed">
    Unlike fast-paced mass tourism destinations, Tanzania prioritizes low-density, high-quality safari experiences. Many luxury camps in the Serengeti and Tarangire feature just 6 to 12 private suites, giving couples complete privacy, exclusive wilderness access, and personalized hospitality.
</p>

<ul class="list-disc pl-6 space-y-2 mb-6 text-slate-200">
    <li><strong>Unrivaled Wildlife:</strong> Home to the Great Wildebeest Migration, Ngorongoro Crater, and the highest concentration of wildlife in East Africa.</li>
    <li><strong>Private &amp; Intimate Game Drives:</strong> Enjoy custom 4x4 pop-up roof vehicles tailored strictly to your own schedule without sharing with strangers.</li>
    <li><strong>Seamless Bush-to-Beach Synergy:</strong> Fly straight from a Serengeti dirt airstrip to Zanzibar Island in under two hours.</li>
    <li><strong>World-Class Romantic Hospitality:</strong> Dedicated private butler services, outdoor clawfoot tubs, private plunge pools, and surprise bush breakfasts.</li>
</ul>

<h2 class="font-serif text-2xl text-amber-300 font-bold mb-4">2. Top Romantic Experiences You Must Include</h2>

<div class="space-y-6 mb-8">
    <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
        <h3 class="font-serif text-xl text-amber-200 font-bold mb-2">🌅 Private Sunset Sundowners in the Serengeti</h3>
        <p class="text-sm text-slate-300 leading-relaxed">
            After an exhilarating afternoon game drive, your private Twina Safaris guide will lead you to a secluded vantage point atop an ancient Kopje rock. A private table is set with cocktails, wine, and gourmet canapés as you watch giraffes silhouette against the glowing African horizon.
        </p>
    </div>

    <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
        <h3 class="font-serif text-xl text-amber-200 font-bold mb-2">🎈 Sunrise Hot Air Balloon Safari &amp; Champagne Breakfast</h3>
        <p class="text-sm text-slate-300 leading-relaxed">
            Float silently over the vast Serengeti ecosystem at dawn as wildlife awakens below. Upon landing in the heart of the savannah, toast to your love with a bush-cooked gourmet English breakfast complete with chilled French champagne.
        </p>
    </div>

    <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
        <h3 class="font-serif text-xl text-amber-200 font-bold mb-2">🏝️ Private Dhow Cruise &amp; Sandbank Picnic in Zanzibar</h3>
        <p class="text-sm text-slate-300 leading-relaxed">
            Board a traditional wooden Arabian dhow and sail across Menai Bay to a private disappearing sandbank. Enjoy fresh grilled lobster, tropical fruits, and snorkeling among vibrant coral reefs in complete isolation.
        </p>
    </div>
</div>

<h2 class="font-serif text-2xl text-amber-300 font-bold mb-4">3. Recommended Bush-to-Beach Itinerary Options</h2>

<p class="mb-4 leading-relaxed">
    To get the most out of your honeymoon, we recommend dividing your itinerary between northern circuit safari wildlife parks and the tropical beaches of Zanzibar:
</p>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="p-6 rounded-2xl bg-[#071d16] border border-amber-400/30">
        <span class="text-[10px] font-black uppercase tracking-widest text-amber-400 block mb-1">Option A • 7 Days</span>
        <h3 class="font-serif text-lg font-bold text-white mb-2">Classic Honeymoon Safari &amp; Zanzibar</h3>
        <ul class="text-xs text-slate-300 space-y-1.5 list-disc pl-4">
            <li>Day 1: Arrival in Arusha &amp; Luxury Lodge Stay</li>
            <li>Day 2-3: Serengeti National Park (Private Game Drives &amp; Sunset Bush Dinner)</li>
            <li>Day 4: Ngorongoro Crater Floor Tour &amp; Rim Lodge</li>
            <li>Day 5-7: Fly to Zanzibar • Nungwi Oceanfront Resort Relaxation</li>
        </ul>
    </div>

    <div class="p-6 rounded-2xl bg-[#071d16] border border-amber-400/30">
        <span class="text-[10px] font-black uppercase tracking-widest text-amber-400 block mb-1">Option B • 10 Days</span>
        <h3 class="font-serif text-lg font-bold text-white mb-2">Grand Luxury Bush &amp; Island Escape</h3>
        <ul class="text-xs text-slate-300 space-y-1.5 list-disc pl-4">
            <li>Day 1: Tarangire Baobab &amp; Elephant Safari</li>
            <li>Day 2-3: Central &amp; Northern Serengeti Migration Hunt</li>
            <li>Day 4: Ngorongoro Crater Rim Luxury Suite</li>
            <li>Day 5: Fly to Stone Town (Historical Spice Tour &amp; Rooftop Sunset)</li>
            <li>Day 6-10: Kendwa Beachfront Villa with Private Plunge Pool</li>
        </ul>
    </div>
</div>

<h2 class="font-serif text-2xl text-amber-300 font-bold mb-4">4. Best Time for a Tanzania Honeymoon Safari</h2>

<div class="overflow-x-auto mb-8">
    <table class="w-full text-left text-xs text-slate-200 border-collapse border border-white/10">
        <thead>
            <tr class="bg-white/10 text-amber-300 font-black uppercase">
                <th class="p-3 border border-white/10">Season</th>
                <th class="p-3 border border-white/10">Months</th>
                <th class="p-3 border border-white/10">Why Couples Love It</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
            <tr>
                <td class="p-3 font-bold border border-white/10">Dry Season (Peak)</td>
                <td class="p-3 border border-white/10">June – October</td>
                <td class="p-3 border border-white/10">Clear skies, optimal wildlife viewing, Mara River Wildebeest Crossings, ideal beach weather in Zanzibar.</td>
            </tr>
            <tr>
                <td class="p-3 font-bold border border-white/10">Calving &amp; Green Season</td>
                <td class="p-3 border border-white/10">December – March</td>
                <td class="p-3 border border-white/10">Thousands of baby wildebeests born daily in Southern Serengeti/Ndutu, lush green landscapes, perfect warm beach climate.</td>
            </tr>
            <tr>
                <td class="p-3 font-bold border border-white/10">Shoulder Season</td>
                <td class="p-3 border border-white/10">November &amp; May</td>
                <td class="p-3 border border-white/10">Fewer crowds, lower rates on luxury lodges, vibrant birdlife, intimate atmosphere.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 class="font-serif text-2xl text-amber-300 font-bold mb-4">5. Plan Your Honeymoon with Twina Safaris</h2>

<p class="mb-6 leading-relaxed">
    At Twina Safaris, every honeymoon is tailor-made around your personal romance story, travel preferences, and budget. From complimentary champagne on arrival to private safari vehicles and dedicated guides, we ensure every detail is flawless.
</p>

<div class="p-8 rounded-3xl bg-gradient-to-r from-[#0d2818] via-[#061812] to-[#0d2818] border border-amber-400/40 text-center my-8 shadow-2xl">
    <h3 class="font-serif text-2xl font-bold text-white mb-2">Ready to Begin Your Forever Together in Tanzania?</h3>
    <p class="text-xs text-slate-300 mb-6 max-w-xl mx-auto">
        Explore our curated 3-Day Serengeti &amp; Ngorongoro Honeymoon Safari package starting at <strong>$1,672 per person</strong>, or let our honeymoon specialists craft a bespoke safari &amp; Zanzibar itinerary for you.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="/tours/honeymoon-safaris/3-days-serengeti-ngorongoro-honeymoon-safari.html" class="btn-gold px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg">
            View Honeymoon Tour Package
        </a>
        <a href="/contact" class="px-6 py-3 rounded-xl border border-white/20 text-white font-bold text-xs uppercase tracking-widest hover:bg-white/10 transition-all">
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
            'excerpt' => 'Planning a romantic getaway? From intimate candlelit dinners under Serengeti stars and private game drives in Ngorongoro to turquoise Zanzibar waters, here is your ultimate guide to planning an unforgettable Tanzania honeymoon safari.',
            'content' => $content,
            'featured_image' => 'blog/honeymoon-guide-hero.jpg',
            'hero_caption' => 'Sunsets over the Serengeti, private luxury bush dinners, and turquoise waters in Zanzibar — the ultimate romantic getaway.',
            'tags' => ['honeymoon', 'tanzania safari', 'serengeti', 'zanzibar', 'romantic travel', 'luxury safari'],
            'meta_title' => 'Ultimate Tanzania Honeymoon Safari Guide (2026/2027) | Twina Safaris',
            'meta_description' => 'Plan your dream Tanzania honeymoon safari: romantic luxury lodges in Serengeti, private game drives in Ngorongoro, hot air balloon flights, and Zanzibar beaches.',
            'is_published' => true,
            'published_at' => now(),
            'views_count' => 320,
        ];

        if ($existing) {
            $existing->update($postData);
        } else {
            BlogPost::create($postData);
        }
    }
}
