@extends('public.layouts.app')

@php
    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    $siteUrl = \App\Helpers\SeoHelper::siteUrl();
    $dayTripDescription = trim(strip_tags((string) ($dayTrip->short_description ?: $dayTrip->description)));
    $dayTripSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        '@id' => $canonicalUrl.'#touristtrip',
        'name' => $dayTrip->title,
        'description' => $dayTripDescription,
        'image' => $dayTrip->featured_image_url,
        'url' => $canonicalUrl,
        'provider' => ['@id' => $siteUrl.'/#organization'],
    ];
    if ($dayTrip->price !== null) {
        $dayTripSchema['offers'] = [
            '@type' => 'Offer',
            'price' => (float) $dayTrip->price,
            'priceCurrency' => 'USD',
            'availability' => 'https://schema.org/InStock',
            'url' => $canonicalUrl,
        ];
    }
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

    $departure = $dayTrip->departure_location ?: 'Moshi / Arusha';
    $durationLabel = $dayTrip->duration_type === 'half_day' ? 'half day' : 'full day';
    $schedule = trim(($dayTrip->start_time ?: '').($dayTrip->end_time ? ' - '.$dayTrip->end_time : ''));
    $priceLabel = $dayTrip->formatted_price ?: '$'.number_format((float) $dayTrip->price, 0);
    $dayTripFaqs = [
        [
            'question' => 'Where does this day trip depart from?',
            'answer' => 'Pick-up is from '.$departure.'. The exact meeting point and pick-up time are confirmed when your booking is processed.',
        ],
        [
            'question' => 'How long does the day trip last?',
            'answer' => 'It is a '.$durationLabel.' trip'.($schedule !== '' ? ', scheduled from '.$schedule : '').', including road transfers.',
        ],
        [
            'question' => 'How much does this day trip cost?',
            'answer' => 'The published price starts at '.$priceLabel.' per person. The live booking quote reflects your group size and any optional extras.',
        ],
        [
            'question' => 'Is lunch included?',
            'answer' => 'Yes. A fresh hot lunch and beverages are included, with a vegetarian option available. Tell us about any dietary requirements when you book.',
        ],
        [
            'question' => 'How do I secure a place?',
            'answer' => 'Book online with a 30% deposit. The remaining balance is due before departure, and the booking page shows the current total for your group.',
        ],
    ];
    $dayTripFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $canonicalUrl.'#faq',
        'mainEntity' => collect($dayTripFaqs)->map(fn (array $faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ],
        ])->values()->all(),
    ];
@endphp

@section('title', $dayTrip->meta_title ?: $dayTrip->title.' | Twina Safaris')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($dayTrip->meta_description ?: $dayTripDescription)), 155))
@section('og_image', $dayTrip->featured_image_url)
@section('speakable', 'true')

@section('schema')
<script type="application/ld+json">@json([$dayTripSchema, $dayTripBreadcrumbSchema, $dayTripFaqSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
<div class="bg-stone-50 border-b border-stone-200/80 pt-28 md:pt-32 pb-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-amber-700 block mb-1">DAY TRIP EXCURSION</span>
                <h1 class="font-display text-3xl md:text-4xl font-black text-stone-900 leading-tight">{{ $dayTrip->title }}</h1>
                <p class="text-xs md:text-sm text-stone-500 font-medium mt-1 speakable-intro">📍 Departing from <strong>{{ $dayTrip->departure_location ?: 'Moshi / Arusha' }}</strong> • {{ $dayTrip->duration_type === 'half_day' ? 'Half Day' : 'Full Day' }} ({{ $dayTrip->start_time }} - {{ $dayTrip->end_time }}) • {{ $dayTrip->short_description }}</p>
            </div>
            <div class="text-right">
                <span class="text-2xl md:text-3xl font-black text-amber-600 font-display">${{ number_format($dayTrip->price, 0) }}</span>
                <span class="text-[10px] uppercase font-bold text-stone-400 block">per person</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12" x-data="{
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
    <div class="flex flex-col lg:flex-row gap-12">
        {{-- Left Main Column --}}
        <div class="flex-1 space-y-10">
            {{-- Overview --}}
            <div class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm space-y-4">
                <h2 class="font-display text-2xl font-bold text-stone-900">Overview</h2>
                <p class="text-stone-600 text-sm md:text-base leading-relaxed font-medium">{{ $dayTrip->description }}</p>
            </div>

            {{-- At a Glance --}}
            <section class="bg-stone-50 rounded-3xl p-6 md:p-8 border border-stone-200/80" aria-labelledby="day-trip-glance">
                <h2 id="day-trip-glance" class="font-display text-2xl font-bold text-stone-900 mb-4">At a Glance</h2>
                <ul class="grid sm:grid-cols-2 gap-3 text-sm text-stone-700 leading-relaxed">
                    <li><strong class="text-stone-900">Departure:</strong> {{ $departure }}</li>
                    <li><strong class="text-stone-900">Duration:</strong> {{ ucfirst($durationLabel) }}{{ $schedule !== '' ? ' · '.$schedule : '' }}</li>
                    <li><strong class="text-stone-900">Price:</strong> from {{ $priceLabel }} per person</li>
                    <li><strong class="text-stone-900">Booking:</strong> 30% deposit, balance before departure</li>
                </ul>
            </section>

            {{-- Visible FAQs mirrored in FAQPage schema --}}
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm" aria-labelledby="day-trip-faqs">
                <h2 id="day-trip-faqs" class="font-display text-2xl font-bold text-stone-900 mb-5">Day Trip FAQs</h2>
                <div class="space-y-3">
                    @foreach($dayTripFaqs as $faq)
                        <details class="group border border-stone-200 rounded-2xl bg-stone-50/60">
                            <summary class="cursor-pointer list-none p-4 md:p-5 flex items-start justify-between gap-4 font-bold text-stone-900 text-sm">
                                <span>{{ $faq['question'] }}</span>
                                <span class="text-amber-700 text-lg leading-none shrink-0" aria-hidden="true">+</span>
                            </summary>
                            <div class="px-4 md:px-5 pb-5 text-stone-600 text-sm leading-relaxed border-t border-stone-200/70 pt-3">
                                {{ $faq['answer'] }}
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>

            {{-- Group Tier Discounts Card --}}
            @if($dayTrip->priceTiers->count() > 0)
            <div class="bg-amber-50/60 border border-amber-200 rounded-3xl p-6 shadow-xs space-y-3">
                <span class="text-[10px] font-black uppercase tracking-wider text-amber-800 block">GROUP TIER DISCOUNTS</span>
                <h3 class="font-display text-xl font-bold text-stone-900">Travel together and save more!</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    @foreach($dayTrip->priceTiers as $pt)
                    <div class="bg-white p-3 rounded-2xl border border-amber-200 text-center shadow-2xs">
                        <span class="text-stone-500 font-semibold block text-[10px]">{{ $pt->min_people }} - {{ $pt->max_people }} Guests</span>
                        <span class="text-amber-800 font-black text-sm block mt-0.5">{{ $pt->discount_percent }}% OFF</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Itinerary Timeline --}}
            @if($dayTrip->itineraryStops->count() > 0)
            <div class="space-y-4">
                <h2 class="font-display text-2xl font-bold text-stone-900">Day Trip Schedule</h2>
                <div class="space-y-4">
                    @foreach($dayTrip->itineraryStops as $stop)
                    <div class="p-5 bg-white border border-stone-200/80 rounded-2xl shadow-xs flex items-start gap-4">
                        <span class="bg-amber-500/10 text-amber-800 font-black text-xs px-3 py-1.5 rounded-xl shrink-0 mt-0.5">
                            {{ $stop->time ?: 'Stop ' . $loop->iteration }}
                        </span>
                        <div>
                            <h3 class="font-bold text-stone-900 text-sm sm:text-base">{{ $stop->title }}</h3>
                            <p class="text-stone-600 text-xs sm:text-sm leading-relaxed mt-1 font-medium">{{ $stop->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Inclusions & Exclusions --}}
            @if($dayTrip->inclusionItems->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-emerald-50/60 border border-emerald-200 rounded-3xl p-6 space-y-3">
                    <h3 class="font-bold text-emerald-900 text-sm uppercase tracking-wider">What's Included</h3>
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
                    <h3 class="font-bold text-rose-900 text-sm uppercase tracking-wider">What's Excluded</h3>
                    <ul class="space-y-2 text-xs font-medium text-stone-700">
                        @foreach($dayTrip->inclusionItems->where('type', 'exclude') as $exc)
                            <li class="flex items-center gap-2">
                                <span class="text-rose-600 font-bold">✕</span>
                                <span>{{ $exc->text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Frequently Asked Questions (FAQs) --}}
            @php
                $displayFaqs = !empty($dayTrip->faqs) && is_array($dayTrip->faqs) && count($dayTrip->faqs) > 0
                    ? $dayTrip->faqs
                    : [
                        ['question' => 'What is included in this Day Trip excursion?', 'answer' => 'Private ground transport with hotel pickup/drop-off, licensed English-speaking guide, entry permits, picnic lunch, and bottled mineral water.'],
                        ['question' => 'What should I wear and bring?', 'answer' => 'Wear comfortable walking shoes or sneakers, lightweight breathable clothing, sun protection (sunscreen, hat, sunglasses), a camera, and a lightweight jacket.'],
                        ['question' => 'Is hotel pickup and drop-off included?', 'answer' => 'Yes! Complimentary pick-up and drop-off from any hotel or lodge in Moshi or Arusha is included.'],
                        ['question' => 'What is the cancellation policy?', 'answer' => 'Free cancellation up to 24 hours before your scheduled departure time.']
                    ];
            @endphp

            @if(!empty($displayFaqs))
            <div class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6" x-data="{ openFaq: 0 }">
                <div class="border-b border-stone-100 pb-4">
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-widest block">NEED TO KNOW</span>
                    <h2 class="text-xl md:text-2xl font-black text-stone-900 font-display">Frequently Asked Questions</h2>
                </div>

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
            </div>
            @endif
        </div>

        {{-- Right Sidebar Quote & Booking Card --}}
        <aside class="lg:w-96 shrink-0">
            <div class="sticky top-28 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-lg space-y-6">
                <div>
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-1">REAL-TIME ESTIMATE</span>
                    <span class="text-3xl font-black text-amber-600 font-display">$<span x-text="quote.total"></span></span>
                    <span class="text-xs text-stone-500 font-semibold block">Total for <span x-text="quote.headcount"></span> guests</span>
                </div>

                {{-- Interactive Guest Counter --}}
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Adults (12+ yrs)</label>
                        <select x-model.number="adults" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold">
                            @for($i=1; $i<=15; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Adult' : 'Adults' }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Children (3-11 yrs)</label>
                        <select x-model.number="children" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold">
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

                {{-- Booking CTA Button: carries the selected extras into the
                     booking form so the quote and the checkout agree. --}}
                <a :href="'{{ route('booking.create', $dayTrip->slug) }}' + (selectedExtras.length ? '?extras[]=' + selectedExtras.join('&extras[]=') : '')" class="btn-gold w-full block text-center py-4 rounded-2xl font-black text-sm uppercase tracking-wider shadow-md">
                    Book This Day Trip
                </a>

                <p class="text-[10px] text-stone-400 text-center italic">Deposit today: $<span x-text="quote.deposit_due"></span> (30%)</p>
            </div>
        </aside>
    </div>
</div>
@endsection
