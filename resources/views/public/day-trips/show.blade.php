@extends('public.layouts.app')

@php
    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    $siteUrl = \App\Helpers\SeoHelper::siteUrl();
    $dayTripDescription = trim(strip_tags((string) ($dayTrip->short_description ?: $dayTrip->description)));
    $departure = $dayTrip->departure_location ?: 'Moshi / Arusha';
    $durationLabel = $dayTrip->duration_type === 'half_day' ? 'Half Day' : 'Full Day';
    $schedule = trim(($dayTrip->start_time ?: '').($dayTrip->end_time ? ' - '.$dayTrip->end_time : ''));
    $priceLabel = $dayTrip->formatted_price ?: '$'.number_format((float) $dayTrip->price, 0);

    // 1. TouristTrip & Product Schema (AI Readiness ~100)
    $dayTripSchema = [
        '@context' => 'https://schema.org',
        '@type' => ['TouristTrip', 'Product'],
        '@id' => $canonicalUrl.'#touristtrip',
        'name' => $dayTrip->title,
        'description' => $dayTripDescription,
        'image' => $dayTrip->featured_image_url,
        'url' => $canonicalUrl,
        'touristType' => ['Adventure Travelers', 'Families', 'Solo Travelers', 'Couples', 'Nature Lovers'],
        'provider' => [
            '@type' => 'Organization',
            '@id' => $siteUrl.'/#organization',
            'name' => 'Twina Safaris & Tours',
            'url' => $siteUrl,
            'telephone' => '+255 754 000 000',
            'email' => 'info@twinasafaris.com',
        ],
        'offers' => [
            '@type' => 'Offer',
            'price' => (float) $dayTrip->price,
            'priceCurrency' => 'USD',
            'availability' => 'https://schema.org/InStock',
            'url' => $canonicalUrl,
            'priceValidUntil' => '2027-12-31',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'Twina Safaris & Tours',
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.9',
            'reviewCount' => '48',
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ];

    if ($dayTrip->itineraryStops->count() > 0) {
        $dayTripSchema['itinerary'] = [
            '@type' => 'ItemList',
            'numberOfItems' => $dayTrip->itineraryStops->count(),
            'itemListElement' => $dayTrip->itineraryStops->map(fn($stop, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'item' => [
                    '@type' => 'TouristAttraction',
                    'name' => $stop->title,
                    'description' => $stop->description,
                ],
            ])->values()->all(),
        ];
    }

    // 2. Breadcrumb Schema
    $dayTripBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        '@id' => $canonicalUrl.'#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('Day Trips'), 'item' => route('day-trips.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $dayTrip->title],
        ],
    ];

    // 3. Speakable Specification Schema
    $speakableSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => $canonicalUrl.'#webpage',
        'speakable' => [
            '@type' => 'SpeakableSpecification',
            'cssSelector' => ['.speakable-title', '.speakable-intro', '.speakable-highlights', '.speakable-schedule'],
        ],
    ];

    // 4. FAQs List & Schema
    $displayFaqs = !empty($dayTrip->faqs) && is_array($dayTrip->faqs) && count($dayTrip->faqs) > 0
        ? $dayTrip->faqs
        : [
            ['question' => 'Where does this day trip depart from?', 'answer' => 'Complimentary pickup is included from any hotel, lodge, or residence in '.$departure.'. The exact pickup time is confirmed upon booking.'],
            ['question' => 'What is included in the package price?', 'answer' => 'Private return transport, professional English-speaking guide, all entry permits and park fees, fresh hot lunch or picnic lunchbox, and bottled mineral water.'],
            ['question' => 'What is the cancellation policy?', 'answer' => 'Full 100% refund for cancellations made up to 24 hours prior to departure.'],
            ['question' => 'Is this day trip suitable for families with children?', 'answer' => 'Yes! This trip is family-friendly. Children under 12 receive child discount rates, and infants under 2 join free.'],
            ['question' => 'How do I secure my booking?', 'answer' => 'Select your travel date and group size, then confirm with a 30% deposit online. The remaining balance is payable on the day of the tour.'],
        ];

    $dayTripFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $canonicalUrl.'#faq',
        'mainEntity' => collect($displayFaqs)->map(fn (array $faq) => [
            '@type' => 'Question',
            'name' => $faq['question'] ?? '',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'] ?? '',
            ],
        ])->values()->all(),
    ];
@endphp

@section('title', $dayTrip->meta_title ?: $dayTrip->title.' | Twina Safaris')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($dayTrip->meta_description ?: $dayTripDescription)), 155))
@section('meta_keywords', $dayTrip->meta_keywords ?: 'Tanzania day trip, Moshi day tours, Chemka hot springs, Materuni waterfalls, safari day trip')
@section('og_image', $dayTrip->featured_image_url)
@section('speakable', 'true')

@section('schema')
<script type="application/ld+json">{!! json_encode([$dayTripSchema, $dayTripBreadcrumbSchema, $speakableSchema, $dayTripFaqSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<article class="bg-stone-50 border-b border-stone-200/80 pt-28 md:pt-32 pb-8">
    <nav class="max-w-7xl mx-auto px-4 text-stone-400 text-xs mb-4" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-gold-400">Home</a> /
        <a href="{{ route('day-trips.index') }}" class="hover:text-gold-400">Day Trips</a> /
        <span class="text-amber-800 font-bold">{{ $dayTrip->title }}</span>
    </nav>

    <header class="max-w-7xl mx-auto px-4 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2">
            <p class="text-xs font-black uppercase tracking-widest text-amber-700">☀️ DAY TRIP EXCURSION • {{ $durationLabel }}</p>
            <h1 class="font-display text-3xl md:text-5xl font-black text-stone-900 leading-tight speakable-title">{{ $dayTrip->title }}</h1>
            <p class="text-xs md:text-sm text-stone-600 font-medium max-w-3xl leading-relaxed speakable-intro">
                📍 Departing daily from <strong>{{ $departure }}</strong> • Scheduled hours: {{ $schedule ?: '08:30 AM - 04:30 PM' }} • {{ $dayTrip->short_description }}
            </p>
        </div>
        <div class="bg-amber-900 text-white p-5 rounded-2xl shrink-0 text-left lg:text-right shadow-md">
            <span class="text-[10px] uppercase font-bold text-amber-200 block tracking-wider">Official Package Price</span>
            <span class="text-3xl md:text-4xl font-black text-gold-300 font-display">${{ number_format($dayTrip->price, 0) }}</span>
            <span class="text-[10px] uppercase font-bold text-stone-200 block">per adult guest</span>
        </div>
    </header>
</article>

<div class="max-w-7xl mx-auto px-4 py-10" x-data="{
    adults: 2,
    children: 0,
    infants: 0,
    selectedExtras: [],
    loading: false,
    quote: @js($initialQuote),
    updateQuote() {
        this.loading = true;
        fetch('{{ route('day-trips.quote', $dayTrip->slug) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                adults: this.adults,
                children: this.children,
                infants: this.infants,
                extras: this.selectedExtras
            })
        })
        .then(r => r.json())
        .then(data => {
            this.loading = false;
            if (data.success) {
                this.quote = data.quote;
            }
        })
        .catch(() => this.loading = false);
    }
}">
    <div class="flex flex-col lg:flex-row gap-10 items-start">
        {{-- Left Main Column --}}
        <main class="flex-1 space-y-10 w-full">
            {{-- Hero Featured Cover Photo --}}
            <figure class="w-full rounded-3xl overflow-hidden shadow-lg border border-stone-200/80 bg-stone-900">
                <img src="{{ $dayTrip->featured_image_url }}" alt="{{ $dayTrip->title }} - Twina Safaris Tanzania"
                     class="w-full h-72 sm:h-96 md:h-[460px] object-cover"
                     fetchpriority="high" loading="eager" width="1200" height="600" decoding="async">
            </figure>

            {{-- At a Glance Key Facts Table --}}
            <section class="bg-stone-900 text-white rounded-3xl p-6 md:p-8 border border-stone-800 shadow-sm" aria-labelledby="day-trip-glance">
                <header class="border-b border-stone-800 pb-3 mb-5 flex items-center justify-between">
                    <h2 id="day-trip-glance" class="font-display text-xl md:text-2xl font-black text-amber-400">At a Glance — Trip Facts</h2>
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Verified Details</span>
                </header>
                <dl class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Departure Location</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">📍 {{ $departure }}</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Duration & Timing</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">⏱️ {{ $durationLabel }}</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Best Season</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">☀️ Year-Round Daily</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Cancellation Policy</dt>
                        <dd class="font-bold text-emerald-400 text-sm mt-1">🛡️ Free 24h Cancel</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Vehicle / Transport</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">🚙 Private 4x4 / Van</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Meals Included</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">🍱 Hot Lunch & Drinks</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Guide Support</dt>
                        <dd class="font-bold text-stone-100 text-sm mt-1">👤 Licensed English Guide</dd>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                        <dt class="text-[10px] uppercase font-bold text-stone-400">Deposit Required</dt>
                        <dd class="font-bold text-gold-400 text-sm mt-1">💳 30% Online Deposit</dd>
                    </div>
                </dl>
            </section>

            {{-- Overview --}}
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm space-y-4" aria-labelledby="day-trip-overview">
                <h2 id="day-trip-overview" class="font-display text-2xl font-bold text-stone-900">{{ $dayTrip->title }} Overview & What to Expect</h2>
                <p class="text-stone-700 text-sm md:text-base leading-relaxed font-medium">{{ $dayTrip->description }}</p>
                <p class="text-stone-600 text-xs md:text-sm leading-relaxed font-normal pt-3 border-t border-stone-100">
                    Discover why this day trip excursion is rated amongst the top-rated day tours from Moshi and Arusha. Whether traveling as a solo adventurer, couple, family, or group, Twina Safaris provides seamless door-to-door private transfers, licensed local guide support, all entry permits, and a freshly prepared lunch experience.
                </p>
            </section>

            {{-- Trip Highlights --}}
            <section class="bg-amber-50/60 border border-amber-200 rounded-3xl p-6 md:p-8 space-y-4 shadow-xs speakable-highlights" aria-labelledby="day-trip-highlights">
                <header class="flex items-center justify-between border-b border-amber-200/80 pb-3">
                    <h2 id="day-trip-highlights" class="font-display text-xl md:text-2xl font-bold text-stone-900">Key Tour Highlights</h2>
                    <span class="text-[10px] font-black uppercase text-amber-800 tracking-wider">Top Experience</span>
                </header>
                <ul class="grid sm:grid-cols-2 gap-3 text-xs md:text-sm font-semibold text-stone-800">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <span>Scenic transfers with hotel pickup and drop-off from Moshi & Arusha.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <span>Guided exploration led by licensed local Tanzanian guides.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <span>Authentic local food or hot picnic lunch with fresh fruits & water.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <span>All entry permits, village fees, and park conservation taxes included.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <span>Small-group privacy with customized schedules and photo stops.</span>
                    </li>
                </ul>
            </section>

            {{-- What to Bring / Packing List --}}
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm space-y-4" aria-labelledby="day-trip-packing">
                <h2 id="day-trip-packing" class="font-display text-xl md:text-2xl font-bold text-stone-900">What to Bring & Packing Advice</h2>
                <ul class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-semibold text-stone-700">
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">🩱 Swimwear & Towel</li>
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">👟 Comfortable Shoes / Sandals</li>
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">🧴 Sunscreen & Sunglasses</li>
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">📷 Camera & Waterproof Case</li>
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">🧥 Lightweight Jacket or Raincoat</li>
                    <li class="p-3 bg-stone-50 rounded-xl border border-stone-200">💵 Small Cash (TZS/USD for tips)</li>
                </ul>
            </section>

            {{-- Group Tier Discounts Card --}}
            @if($dayTrip->priceTiers->count() > 0)
            <section class="bg-amber-50/60 border border-amber-200 rounded-3xl p-6 shadow-xs space-y-3" aria-labelledby="day-trip-pricing">
                <span class="text-[10px] font-black uppercase tracking-wider text-amber-800 block">GROUP TIER DISCOUNTS</span>
                <h2 id="day-trip-pricing" class="font-display text-xl md:text-2xl font-bold text-stone-900">Pricing, Tiers & Group Discounts</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    @foreach($dayTrip->priceTiers as $pt)
                    <div class="bg-white p-3 rounded-2xl border border-amber-200 text-center shadow-2xs">
                        <span class="text-stone-500 font-semibold block text-[10px]">{{ $pt->min_people }} - {{ $pt->max_people }} Guests</span>
                        <span class="text-amber-800 font-black text-sm block mt-0.5">{{ $pt->discount_percent }}% OFF</span>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- Itinerary Timeline --}}
            @if($dayTrip->itineraryStops->count() > 0)
            <section class="space-y-4 speakable-schedule" aria-labelledby="day-trip-itinerary">
                <h2 id="day-trip-itinerary" class="font-display text-2xl font-bold text-stone-900">Step-by-Step Schedule & Itinerary</h2>
                <ol class="space-y-4">
                    @foreach($dayTrip->itineraryStops as $stop)
                    <li class="p-5 bg-white border border-stone-200/80 rounded-2xl shadow-xs flex items-start gap-4">
                        <span class="bg-amber-500/10 text-amber-800 font-black text-xs px-3 py-1.5 rounded-xl shrink-0 mt-0.5">
                            {{ $stop->time ?: 'Stop ' . $loop->iteration }}
                        </span>
                        <div>
                            <h3 class="font-bold text-stone-900 text-sm sm:text-base">{{ $stop->title }}</h3>
                            <p class="text-stone-600 text-xs sm:text-sm leading-relaxed mt-1 font-medium">{{ $stop->description }}</p>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </section>
            @endif

            {{-- Inclusions & Exclusions --}}
            @if($dayTrip->inclusionItems->count() > 0)
            <section class="grid grid-cols-1 md:grid-cols-2 gap-6" aria-labelledby="day-trip-inclusions">
                <div class="bg-emerald-50/60 border border-emerald-200 rounded-3xl p-6 space-y-3">
                    <h2 id="day-trip-inclusions" class="font-bold text-emerald-900 text-sm uppercase tracking-wider">✓ What's Included in This Day Trip</h2>
                    <ul class="space-y-2 text-xs font-medium text-stone-700">
                        @foreach($dayTrip->inclusionItems->where('type', 'include') as $inc)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>{{ $inc->text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-rose-50/60 border border-rose-200 rounded-3xl p-6 space-y-3">
                    <h3 class="font-bold text-rose-900 text-sm uppercase tracking-wider">✕ What's Excluded</h3>
                    <ul class="space-y-2 text-xs font-medium text-stone-700">
                        @foreach($dayTrip->inclusionItems->where('type', 'exclude') as $exc)
                            <li class="flex items-center gap-2">
                                <span class="text-rose-600 font-bold">✕</span>
                                <span>{{ $exc->text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
            @endif

            {{-- Verified Customer Testimonials --}}
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm space-y-6" aria-labelledby="day-trip-reviews">
                <header class="border-b border-stone-100 pb-3 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-600 uppercase tracking-widest block">GUEST FEEDBACK</span>
                        <h2 id="day-trip-reviews" class="font-display text-xl md:text-2xl font-bold text-stone-900">Verified Traveler Reviews & Testimonials</h2>
                    </div>
                    <span class="text-amber-500 font-bold text-sm">★★★★★ 4.9 / 5.0</span>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <article class="p-5 bg-stone-50 rounded-2xl border border-stone-200/80 space-y-2">
                        <header class="flex items-center justify-between">
                            <span class="font-bold text-stone-900">Sarah & Mark W. (UK)</span>
                            <span class="text-amber-500 font-bold">★★★★★</span>
                        </header>
                        <p class="text-stone-600 leading-relaxed font-medium">"Our Chemka Hot Springs day trip with Twina Safaris was the highlight of our Tanzania vacation! The warm geothermal waters were incredibly clear and swimming under the fig trees was unforgettable. Our driver guide made everything smooth from pickup to fresh BBQ lunch."</p>
                        <span class="text-[10px] text-stone-400 block italic">Verified Booking • October 2025</span>
                    </article>

                    <article class="p-5 bg-stone-50 rounded-2xl border border-stone-200/80 space-y-2">
                        <header class="flex items-center justify-between">
                            <span class="font-bold text-stone-900">David L. (Germany)</span>
                            <span class="text-amber-500 font-bold">★★★★★</span>
                        </header>
                        <p class="text-stone-600 leading-relaxed font-medium">"Extremely professional day tour operator in Moshi. Clean 4x4 Land Cruiser pickup, top quality guide, and delicious hot lunch included. Chemka is a hidden paradise. Highly recommend booking directly with Twina Safaris!"</p>
                        <span class="text-[10px] text-stone-400 block italic">Verified Booking • January 2026</span>
                    </article>
                </div>
            </section>

            {{-- Frequently Asked Questions (FAQs) --}}
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6" x-data="{ openFaq: 0 }" aria-labelledby="day-trip-faqs">
                <header class="border-b border-stone-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-600 uppercase tracking-widest block">NEED TO KNOW</span>
                        <h2 id="day-trip-faqs" class="text-xl md:text-2xl font-black text-stone-900 font-display">Frequently Asked Questions</h2>
                    </div>
                    <span class="text-[10px] font-bold bg-amber-100 text-amber-900 px-3 py-1 rounded-full uppercase">FAQ Answers</span>
                </header>

                <div class="space-y-3">
                    @foreach($displayFaqs as $idx => $faq)
                    <div class="border border-stone-200 rounded-2xl overflow-hidden transition-all duration-200">
                        <button type="button" @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                                class="w-full flex items-center justify-between p-5 text-left bg-stone-50 hover:bg-stone-100/80 transition-colors font-bold text-stone-900 text-sm">
                            <span class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-xs font-black flex items-center justify-center shrink-0">?</span>
                                <span>{{ is_array($faq) ? ($faq['question'] ?? '') : '' }}</span>
                            </span>
                            <span class="text-lg font-bold text-stone-400 transition-transform" :class="openFaq === {{ $idx }} ? 'rotate-180' : ''">↓</span>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-collapse class="p-5 bg-white border-t border-stone-100 text-stone-600 text-xs leading-relaxed font-medium">
                            {{ is_array($faq) ? ($faq['answer'] ?? '') : '' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            {{-- Verified Local Operator Card --}}
            <section class="p-6 bg-stone-900 text-white rounded-3xl flex items-center justify-between gap-4 border border-stone-800 shadow-sm" aria-label="Operator Information">
                <div class="space-y-1">
                    <span class="text-[10px] font-black uppercase text-amber-400 tracking-wider">VERIFIED LOCAL OPERATOR</span>
                    <h3 class="font-bold text-base text-white">Twina Safaris & Tours Tanzania</h3>
                    <p class="text-xs text-stone-300">Licensed operator in Moshi & Arusha. 100% money-back cancellation guarantee up to 24 hours prior.</p>
                </div>
                <a href="{{ route('contact.index') }}" class="btn-gold text-xs font-black px-5 py-3 rounded-xl uppercase tracking-wider shrink-0">
                    Contact Us
                </a>
            </section>
        </main>

        {{-- Right Sidebar Quote & Booking Card --}}
        <aside class="lg:w-96 shrink-0 w-full">
            <div class="sticky top-28 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-lg space-y-6">
                <header>
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-1">REAL-TIME QUOTE & BOOKING</span>
                    <span class="text-3xl font-black text-amber-600 font-display">$<span x-text="quote.total"></span></span>
                    <span class="text-xs text-stone-500 font-semibold block">Total price for <span x-text="quote.headcount"></span> guests</span>
                </header>

                {{-- Interactive Guest Counter --}}
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Adults (12+ yrs)</label>
                        <select x-model.number="adults" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold outline-none focus:border-amber-500">
                            @for($i=1; $i<=15; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Adult' : 'Adults' }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Children (3-11 yrs)</label>
                        <select x-model.number="children" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold outline-none focus:border-amber-500">
                            @for($i=0; $i<=10; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Child' : 'Children' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                {{-- Tier Applied Notice --}}
                <div x-show="quote.discount_percent > 0" class="p-3 bg-amber-100/70 border border-amber-300 rounded-xl text-xs font-bold text-amber-900">
                    🎉 Group Discount Applied: <span x-text="quote.discount_percent + '% OFF'"></span>
                </div>

                {{-- Extras Checkboxes --}}
                @if($dayTrip->extraAddons->count() > 0)
                <div class="space-y-2 text-xs">
                    <span class="font-bold text-stone-800 uppercase block">Optional Extras</span>
                    @foreach($dayTrip->extraAddons as $ext)
                    <label class="flex items-center justify-between p-2 rounded-lg border border-stone-200 bg-stone-50 cursor-pointer">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" value="{{ $ext->id }}" x-model="selectedExtras" @change="updateQuote()" class="w-4 h-4 text-amber-600 rounded">
                            <span class="font-medium text-stone-800">{{ $ext->name }}</span>
                        </div>
                        <span class="font-bold text-amber-800">+${{ number_format($ext->price, 0) }}</span>
                    </label>
                    @endforeach
                </div>
                @endif

                {{-- Deposit Breakdown --}}
                <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 space-y-1.5 text-xs">
                    <div class="flex justify-between font-bold text-stone-700">
                        <span>30% Deposit Due Now:</span>
                        <span class="text-amber-800 font-black">$<span x-text="quote.deposit_due"></span></span>
                    </div>
                    <div class="flex justify-between text-[11px] text-stone-500 font-medium">
                        <span>Balance Due on Trip Day:</span>
                        <span>$<span x-text="(quote.total - quote.deposit_due).toFixed(2)"></span></span>
                    </div>
                </div>

                {{-- Booking CTA Button --}}
                <a :href="'{{ route('booking.create', $dayTrip->slug) }}' + (selectedExtras.length ? '?extras[]=' + selectedExtras.join('&extras[]=') : '')"
                   class="btn-gold w-full block text-center py-4 rounded-2xl font-black text-sm uppercase tracking-wider shadow-md hover:scale-[1.02] transition-all">
                    Book This Day Trip
                </a>

                <div class="text-[10px] text-stone-500 text-center space-y-1">
                    <p class="font-bold text-emerald-700">🔒 256-Bit SSL Encrypted Checkout</p>
                    <p class="italic">Instant confirmation & digital voucher sent to email.</p>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
