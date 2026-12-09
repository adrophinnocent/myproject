@extends('public.layouts.app')
@php
    // Use dedicated SEO fields with fallback to legacy meta fields, then to tour content.
    $rawSeoTitle = $tour->seo_title ?: $tour->meta_title ?: $tour->title ?: 'Tanzania Safari';
    $seoTitle = \App\Helpers\SeoHelper::pageTitle($rawSeoTitle);
    $descriptionCompletion = sprintf(
        'Explore %s in %s with local expert guides. %s, transparent pricing and itineraries tailored to your travel dates.',
        $tour->title,
        $tour->destination?->name ?? 'Tanzania',
        $tour->duration_text
    );
    $rawSeoDescription = $tour->seo_description ?: $tour->meta_description ?: $tour->short_description;
    $seoDescription = \App\Helpers\SeoHelper::contentDescription(
        $rawSeoDescription,
        $descriptionCompletion
    );

    // Meta robots from dedicated SEO field (defaults to index, follow).
    $tourRobots = $tour->robots_indexing ?? 'index, follow';

    // Canonical URL: use custom URL when canonical_mode is 'custom'.
    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    if (($tour->canonical_mode ?? 'auto') === 'custom' && $tour->seo_canonical_url) {
        $canonicalUrl = $tour->seo_canonical_url;
    }

    $siteUrl = \App\Helpers\SeoHelper::siteUrl();

    // OG overrides: dedicated OG fields, then inherit from Basic SEO, then from tour content.
    $ogTitle = $tour->og_title ?: $rawSeoTitle;
    $ogDescription = $tour->og_description ?: $rawSeoDescription;
    $ogImage = $tour->og_image ?: $tour->seo_featured_image ?: $tour->featured_image_url;

    // Twitter overrides: dedicated Twitter fields, then inherit from OG.
    $twitterTitle = $tour->twitter_title ?: $ogTitle;
    $twitterDescription = $tour->twitter_description ?: $ogDescription;
    $twitterImage = $tour->twitter_image ?: $ogImage;

    // SEO image alt text.
    $seoImageAlt = $tour->seo_image_alt_text ?: ($tour->title . ' - Twina Safaris');
@endphp
@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('meta_keywords', $tour->meta_keywords ?? '')
@section('meta_robots', $tourRobots)
@section('canonical_url', $canonicalUrl)
@section('og_title', $ogTitle)
@section('og_description', $ogDescription)
@section('og_image', $ogImage)
@section('og_image_alt', $seoImageAlt)
@section('twitter_title', $twitterTitle)
@section('twitter_description', $twitterDescription)
@section('twitter_image', $twitterImage)

@php
    // $canonicalUrl and $siteUrl are set in the PHP block above.

    // Opt-in enhancements are enabled per package only. Other tours keep the
    // existing hard-coded labels and layout until explicitly added to this
    // setting, so this shared template remains unchanged for them.
    $enhancedSlugs = array_filter(array_map('trim', explode(',', (string) \App\Models\Setting::get('tour_enhancements_slugs', ''))));
    $enhancedTour = in_array($tour->slug, $enhancedSlugs, true);

    // Normalise FAQ content once, before @section('schema'), so the JSON-LD
    // and the visible FAQ block always describe the same questions.
    $schemaFaqs = [];
    $rawFaqs = $tour->translate('faqs');
    if (is_array($rawFaqs)) {
        foreach ($rawFaqs as $faqItem) {
            $question = is_array($faqItem) ? ($faqItem['question'] ?? $faqItem['title'] ?? '') : $faqItem;
            $answer = is_array($faqItem) ? ($faqItem['answer'] ?? $faqItem['description'] ?? '') : '';
            if ($question !== '' && $answer !== '') {
                $schemaFaqs[] = ['question' => $question, 'answer' => $answer];
            }
        }
    }
    if (isset($publishedFaqs)) {
        foreach ($publishedFaqs as $faqItem) {
            if ($faqItem->question && $faqItem->answer) {
                $schemaFaqs[] = ['question' => $faqItem->question, 'answer' => $faqItem->answer];
            }
        }
    }

    $tripSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        '@id' => $canonicalUrl.'#trip',
        'name' => $tour->translate('title'),
        'description' => strip_tags((string) $tour->translate('description')),
        'touristType' => 'Wildlife & Adventure',
        'url' => $canonicalUrl,
        'provider' => ['@id' => $siteUrl.'/#organization'],
    ];

    // schema.org Duration must be ISO 8601, not the human-readable
    // "3 Days / 2 Nights" string shown in the page.
    $tripDurationDays = (int) ($tour->duration_days ?? 0);
    if ($tripDurationDays > 0) {
        $tripSchema['duration'] = 'P'.$tripDurationDays.'D';
    }

    $itinerary = [];
    if (is_array($tour->itinerary)) {
        foreach ($tour->itinerary as $day) {
            $itinerary[] = [
                '@type' => 'Place',
                'name' => $day['title'] ?? '',
                'description' => strip_tags((string) ($day['description'] ?? '')),
            ];
        }
    }
    if ($itinerary !== []) {
        $tripSchema['itinerary'] = $itinerary;
    }

    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        '@id' => $canonicalUrl.'#product',
        'name' => $tour->translate('title'),
        'description' => strip_tags((string) $tour->translate('short_description')),
        'image' => $tour->featured_image_url,
        'url' => $canonicalUrl,
        'brand' => ['@type' => 'Brand', 'name' => 'Twina Safaris'],
    ];

    // Include Offer schema only when the schema_offer toggle is on.
    if ($tour->schema_offer ?? true) {
        $productSchema['offers'] = [
            '@type' => 'Offer',
            'priceCurrency' => 'USD',
            'price' => (string) $tour->price,
            'availability' => 'https://schema.org/InStock',
            'url' => $canonicalUrl,
            'priceValidUntil' => now()->addMonths(6)->format('Y-m-d'),
            'offeredBy' => ['@id' => $siteUrl.'/#organization'],
        ];
    }

    // Opt-in price range for packages with real multiple accommodation tiers.
    // The visible comparison table must show these exact prices; it does.
    // Other tours keep the original single Offer node.
    if ($enhancedTour && is_array($tour->accommodation_options) && ($tour->schema_offer ?? true)) {
        $tierPrices = array_values(array_filter(array_map(static function ($option) {
            return isset($option['price']) && is_numeric($option['price']) ? (float) $option['price'] : null;
        }, $tour->accommodation_options)));

        if (count($tierPrices) > 1) {
            $productSchema['offers'] = [
                '@type' => 'AggregateOffer',
                'priceCurrency' => 'USD',
                'lowPrice' => (string) min($tierPrices),
                'highPrice' => (string) max($tierPrices),
                'offerCount' => count($tierPrices),
                'url' => $canonicalUrl,
                'priceValidUntil' => '2027-12-31',
                'offeredBy' => ['@id' => $siteUrl.'/#organization'],
            ];
        }
    }

    // Never publish fake ratings: only include aggregateRating when a real,
    // approved review actually exists.
    if ($tour->review_count > 0) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $tour->average_rating,
            'reviewCount' => (string) $tour->review_count,
        ];
    }

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $canonicalUrl.'#faq',
        'mainEntity' => array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags((string) $faq['answer']),
            ],
        ], $schemaFaqs),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        '@id' => $canonicalUrl.'#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('Tours'), 'item' => route('tours.index')],
        ],
    ];
    if ($tour->category) {
        $breadcrumbSchema['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $tour->category->name,
            'item' => route('tours.index', ['category' => $tour->category->slug]),
        ];
    }
    $breadcrumbSchema['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => count($breadcrumbSchema['itemListElement']) + 1,
        'name' => trim(strip_tags((string) $tour->getTranslation('title'))),
    ];

    // Generate hreflang links only for real, published translations.
    // The default locale always has a link; other locales require a genuine
    // translation where the title differs from the original (not a stub copy).
    // x-default points to the canonical URL.
    $hreflangHtml = '';
    $contentLocales = \App\Helpers\LocaleHelper::contentLocales();
    $defaultLocale = \App\Helpers\LocaleHelper::defaultLocale();
    $originalTitle = (string) $tour->title;
    $hasRealTranslation = false;
    foreach ($contentLocales as $hlLocale) {
        if ($hlLocale === $defaultLocale) {
            $hreflangHtml .= '<link rel="alternate" hreflang="'.$hlLocale.'" href="'.$canonicalUrl.'">'."\n";
        } else {
            $hlTranslation = $tour->translations()->where('locale', $hlLocale)->first();
            // Only emit hreflang when the translation has a real title that is
            // different from the source title — anything else is a stub.
            if ($hlTranslation && ! empty($hlTranslation->title) && trim($hlTranslation->title) !== trim($originalTitle)) {
                $hreflangHtml .= '<link rel="alternate" hreflang="'.$hlLocale.'" href="'.$canonicalUrl.'?lang='.$hlLocale.'">'."\n";
                $hasRealTranslation = true;
            }
        }
    }
    // x-default is only useful when at least one real alternate exists.
    if ($hasRealTranslation) {
        $hreflangHtml .= '<link rel="alternate" hreflang="x-default" href="'.$canonicalUrl.'">';
    }

    // Computed before the sections so both the visible map and its script can
    // use exactly the same verified stops.
    $mapStops = (\Illuminate\Support\Facades\Schema::hasTable('tour_route_stops') && $tour instanceof \App\Models\Tour && isset($tour->routeStops))
        ? $tour->routeStops
            ->where('is_visible', true)
            ->filter(fn ($stop) => $stop->hasCoordinates())
            ->values()
        : collect();
    $mapDays = $mapStops->pluck('day_number')->filter(fn ($day) => $day !== null)->unique()->sort()->values();

    // Turnstile is preferred; the existing reCAPTCHA v3 keys are a fallback.
    // Both are configured by the owner in Admin → Marketing, never in source.
    $captchaService = app(\App\Services\CaptchaService::class);
    $captchaProvider = $captchaService->provider();
    $captchaSiteKey = $captchaService->siteKey();
@endphp

@section('speakable', 'true')
@section('hreflang', $hreflangHtml)

@section('schema')
@if($tour->schema_product ?? true)
<script type="application/ld+json">@json($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif
@if($tour->schema_tourist_trip ?? true)
<script type="application/ld+json">@json($tripSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif
@if($tour->schema_breadcrumb ?? true)
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif

@if(($tour->schema_faq ?? true) && $schemaFaqs !== [])
<script type="application/ld+json">@json($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif
@endsection

@section('content')
@php
    // Accommodation levels drive every price shown here and the tier carried
    // into checkout, no matter which booking CTA the visitor uses.
    $rawAccOptions = is_array($tour->accommodation_options) ? $tour->accommodation_options : [];
    $activeAccOptions = array_values(array_filter($rawAccOptions, function ($opt) {
        return is_array($opt)
            && (! isset($opt['is_active']) || ! empty($opt['is_active']))
            && ! empty($opt['name'])
            && (float) ($opt['price'] ?? 0) > 0;
    }));

    $englishTierNames = [
        'Bei nafuu zaidi' => 'Budget',
        'Cha kati' => 'Standard',
        'Cha kati juu' => 'Comfort',
        'Hadhi ya juu' => 'Premium',
        'Anasa zaidi' => 'Luxury',
    ];

    foreach ($activeAccOptions as &$aoItem) {
        if (isset($englishTierNames[$aoItem['name']])) {
            $aoItem['name'] = $englishTierNames[$aoItem['name']];
        }
    }
    unset($aoItem);

    $defaultAccOption = null;
    foreach ($activeAccOptions as $accOption) {
        if (! empty($accOption['is_default'])) {
            $defaultAccOption = $accOption;
            break;
        }
    }
    $defaultAccOption ??= $activeAccOptions[0] ?? null;
    $defaultSelectedId = $defaultAccOption['id'] ?? '';

    $dayKeys = ! empty($defaultAccOption['hotels']) && is_array($defaultAccOption['hotels'])
        ? array_keys($defaultAccOption['hotels'])
        : [];
@endphp
{{-- TourRadar Style Light Header & Top Photo Gallery --}}
<div class="bg-stone-50 border-b border-stone-200/80 pt-28 md:pt-32 pb-8">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-2 text-xs text-stone-500 mb-4 font-medium overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-gold-600 transition-colors">{{ __('Home') }}</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('tours.index') }}" class="hover:text-gold-600 transition-colors">{{ __('Tours') }}</a>
            @if($tour->category)
                <span aria-hidden="true">›</span>
                <a href="{{ route('tours.index', ['category' => $tour->category->slug]) }}" class="hover:text-gold-600 transition-colors">{{ $tour->category->name }}</a>
            @endif
            <span aria-hidden="true">›</span>
            <span class="text-stone-800 font-bold truncate max-w-xs" aria-current="page">{{ $tour->getTranslation('title') }}</span>
        </nav>

        {{-- Tour Title --}}
        <h1 class="font-display text-3xl md:text-5xl font-bold text-stone-900 leading-tight mb-4">
            {{ $tour->getTranslation('title') }}
        </h1>

        {{-- Meta Badges & Info Bar (Matching Screenshot) --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 text-xs md:text-sm font-medium text-stone-700">
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                @if($tour->category)
                    <span class="px-3 py-1 bg-stone-200/80 text-stone-800 font-bold rounded-md text-xs">
                        {{ $tour->category->name }}
                    </span>
                @endif

                {{-- Rating: only show when there is at least one real review --}}
                @if($tour->review_count > 0)
                    <div class="flex items-center gap-1 font-bold text-stone-900">
                        <span class="text-amber-500">★ {{ number_format($tour->average_rating, 1) }}</span>
                        <span class="text-stone-500 font-normal">({{ $tour->review_count }} {{ __('reviews') }})</span>
                    </div>

                    <span class="text-stone-300">•</span>
                @endif

                {{-- Duration --}}
                <span class="font-semibold text-stone-800">{{ $tour->duration_text }}</span>

                <span class="text-stone-300">•</span>

                {{-- Route --}}
                <span class="text-stone-600">
                    {{ __('From') }} <strong class="text-stone-900">{{ $tour->departure_location ?: 'Arusha' }}</strong> {{ __('to') }} <strong class="text-stone-900">{{ $tour->meeting_point ?: ($tour->destination->name ?? 'Moshi, Tanzania') }}</strong>
                </span>
            </div>

            {{-- Price Tag & Action Buttons (Share, Save, Book Now) --}}
            <div class="flex items-center gap-3.5 shrink-0">
                <button type="button" aria-label="{{ __('Share this tour') }}" onclick="navigator.share ? navigator.share({title: '{{ $tour->title }}', url: window.location.href}) : navigator.clipboard.writeText(window.location.href)" class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-stone-700 hover:text-amber-600 transition-colors bg-white px-3.5 py-2.5 rounded-full border border-stone-200/80 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-stone-600" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 100-2.684 3 3 0 000 2.684zm0 9a3 3 0 100-2.684 3 3 0 000 2.684z"/></svg>
                    <span>{{ __('Share') }}</span>
                </button>
                <button type="button" x-data="{ saved: false }" @click="saved = !saved" :aria-pressed="saved.toString()" aria-label="{{ __('Save this tour') }}" class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-stone-700 hover:text-rose-600 transition-colors bg-white px-3.5 py-2.5 rounded-full border border-stone-200/80 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" aria-hidden="true" :class="saved ? 'fill-rose-500 text-rose-500' : 'text-stone-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span x-text="saved ? 'Saved' : 'Save'">{{ __('Save') }}</span>
                </button>
                <div class="text-right ml-1">
                    <span id="displayed-tour-price" class="text-2xl md:text-3xl font-black text-amber-600 leading-none">{{ $defaultAccOption && (float)($defaultAccOption['price'] ?? 0) > 0 ? \App\Helpers\Currency::format((float) $defaultAccOption['price']) : $tour->display_price_formatted }}</span>
                    <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider block mt-0.5">{{ __('FROM') }} {{ \App\Helpers\Currency::current() }}</span>
                    <span class="text-[9px] font-bold text-emerald-700 tracking-wide block mt-1">
                        {{ __(':percent% deposit today · balance :days days before departure', ['percent' => (int) \App\Models\Booking::DEPOSIT_PERCENTAGE, 'days' => \App\Models\Booking::BALANCE_DUE_DAYS_BEFORE_DEPARTURE]) }}
                    </span>
                </div>
                <a href="#booking-card" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-7 py-3 rounded-2xl text-xs uppercase tracking-widest shadow-md transition-all hover:scale-105 inline-flex items-center gap-2">
                    {{ __('BOOK NOW') }}
                </a>
            </div>
        </div>

        {{-- At a Glance Summary Box for Travelers & AI Crawlers --}}
        <div class="speakable-summary bg-white border border-[#e8dfcf] rounded-2xl p-5 md:p-6 mb-2 shadow-xs">
            <h2 class="font-display text-base md:text-lg font-bold text-[#0d2818] mb-3 flex items-center gap-2">
                <span>✨ {{ __('Trip at a Glance') }}</span>
            </h2>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs sm:text-sm text-stone-700 font-medium">
                <li class="flex items-center gap-2">
                    <span class="text-[#8A6D0B] font-bold">•</span>
                    <span><strong>{{ __('Duration') }}:</strong> {{ $tour->duration_text }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#8A6D0B] font-bold">•</span>
                    <span><strong>{{ __('Location') }}:</strong> {{ $tour->destination?->name ?? __('Tanzania') }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#8A6D0B] font-bold">•</span>
                    <span><strong>{{ __('Pacing & Style') }}:</strong> {{ ucfirst($tour->difficulty_level ?? 'Moderate') }} & Private 4x4</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#8A6D0B] font-bold">•</span>
                    <span><strong>{{ __('Inclusions') }}:</strong> Lodges/Camps, All Park Permits, Local Guide & Transfers</span>
                </li>
            </ul>
        </div>

        {{-- Direct Answer Introduction for AI & Google Search --}}
        <p class="speakable-intro text-sm md:text-base text-stone-700 leading-relaxed max-w-4xl font-medium mt-3 pb-2 border-b border-stone-200/60">
            This {{ $tour->duration_text }} safari from Moshi explores {{ $tour->destination?->name ?? 'Tanzania\'s national parks' }} with local expert guides. It includes custom 4x4 Land Cruiser transport, accommodation package options, park entry fees, meals, and experienced safari drivers.
        </p>

        {{-- TourRadar Style Top Photo Gallery Grid / Carousel --}}
        @php
            $topGallery = [];

            if (!empty($tour->featured_image)) {
                $topGallery[] = $tour->featured_image_url;
            }

            if (!empty($tour->images)) {
                foreach ($tour->images as $gImg) {
                    if (!empty($gImg->url) && !in_array($gImg->url, $topGallery)) {
                        $topGallery[] = $gImg->url;
                    }
                }
            }

            if (!empty($tour->itinerary) && is_array($tour->itinerary)) {
                foreach ($tour->itinerary as $d) {
                    $dayImgs = $d['images'] ?? [];
                    if (is_array($dayImgs)) {
                        foreach ($dayImgs as $dImg) {
                            $u = is_array($dImg) ? ($dImg['url'] ?? '') : $dImg;
                            if (!empty($u)) {
                                $fullU = str_starts_with($u, 'http') ? $u : asset(str_starts_with(ltrim($u, '/'), 'storage/') ? ltrim($u, '/') : 'storage/' . ltrim($u, '/'));
                                if (!in_array($fullU, $topGallery)) {
                                    $topGallery[] = $fullU;
                                }
                            }
                        }
                    }
                    $sImg = $d['image'] ?? $d['cover_image'] ?? null;
                    if (!empty($sImg) && !is_array($sImg)) {
                        $fullU = str_starts_with($sImg, 'http') ? $sImg : asset(str_starts_with(ltrim($sImg, '/'), 'storage/') ? ltrim($sImg, '/') : 'storage/' . ltrim($sImg, '/'));
                        if (!in_array($fullU, $topGallery)) {
                            $topGallery[] = $fullU;
                        }
                    }
                }
            }
        @endphp

        @if(!empty($topGallery))
            <div class="mt-4">
                {{-- Desktop Grid: Exact TourRadar 5-Slot Collage Layout (4 Photos + Review Quote Card) --}}
                @php
                    $gCount = count($topGallery);
                    $firstReview = $tour->reviews ? $tour->reviews->first() : null;
                    if ($firstReview) {
                        $revContent = $firstReview->content;
                        $revName = $firstReview->name;
                        $revCountry = $firstReview->country ?: __('Safari Traveler');
                        $revDate = $firstReview->trip_date ? $firstReview->trip_date->format('M Y') : $firstReview->created_at->format('M Y');
                        $revRating = $firstReview->rating;
                        $revInitials = strtoupper(substr($revName, 0, 1));
                    }
                @endphp

                <div class="hidden md:grid md:grid-cols-3 md:grid-rows-2 md:gap-3 h-[420px] lg:h-[460px] rounded-3xl overflow-hidden border border-stone-200/80 bg-stone-100 p-1">
                    @if($gCount >= 4)
                        {{-- 1. Main Left Tall Big Photo (Col 1, Row 1-2) --}}
                        <button type="button" aria-label="{{ __('Open featured photo for') }} {{ $tour->getTranslation('title') }}" class="col-span-1 row-span-2 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[0] }}')">
                            <img src="{{ $topGallery[0] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[0]) }}" sizes="(max-width: 768px) 100vw, 33vw" width="800" height="600" alt="{{ __('Featured photo for') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="eager" decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-white text-xs font-bold bg-black/60 px-3 py-1.5 rounded-lg backdrop-blur-sm">🔍 {{ __('Click to view photo') }}</span>
                            </div>
                        </button>

                        {{-- 2. Top-Middle Photo (Col 2, Row 1) --}}
                        <button type="button" aria-label="{{ __('Open additional photo from') }} {{ $tour->getTranslation('title') }}" class="col-span-1 row-span-1 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[1] }}')">
                            <img src="{{ $topGallery[1] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[1]) }}" sizes="(max-width: 768px) 100vw, 50vw" width="800" height="600" alt="{{ __('Additional photo from') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">
                        </button>

                        {{-- 3. Bottom-Middle Photo (Col 2, Row 2) --}}
                        <button type="button" aria-label="{{ __('Open another view from') }} {{ $tour->getTranslation('title') }}" class="col-span-1 row-span-1 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[2] }}')">
                            <img src="{{ $topGallery[2] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[2]) }}" sizes="(max-width: 768px) 100vw, 50vw" width="800" height="600" alt="{{ __('Another view from') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">
                        </button>

                        {{-- 4. Top-Right Photo (Col 3, Row 1) with View All Badge --}}
                        <button type="button" aria-label="{{ __('Open more moments from') }} {{ $tour->getTranslation('title') }}" class="col-span-1 row-span-1 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[3] }}')">
                            <img src="{{ $topGallery[3] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[3]) }}" sizes="(max-width: 768px) 100vw, 33vw" width="800" height="600" alt="{{ __('More moments from') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">

                            {{-- View All Badge --}}
                            <div class="absolute bottom-3 right-3 z-10">
                                <span class="bg-stone-900/85 hover:bg-stone-950 text-white font-bold text-xs px-3.5 py-2 rounded-xl backdrop-blur-md shadow-xl border border-white/20 flex items-center gap-2 transition-all hover:scale-105">
                                    <svg class="w-4 h-4 text-amber-400" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ __('View all') }}</span>
                                    @if($gCount > 4)
                                        <span class="text-amber-400 text-[10px] font-black">({{ $gCount }})</span>
                                    @endif
                                </span>
                            </div>
                        </button>

                        {{-- 5. Bottom-Right Review Quote Box (real reviews only) --}}
                        @if($firstReview)
                            <div class="col-span-1 row-span-1 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl p-4 flex flex-col justify-between shadow-xs relative overflow-hidden group">
                                <p class="text-stone-800 text-xs sm:text-sm font-medium leading-relaxed italic line-clamp-4">
                                    "{{ $revContent }}"
                                </p>
                                <div class="flex items-center gap-3 pt-3 border-t border-[#f3e8d3] mt-2">
                                    <div class="w-8 h-8 rounded-full bg-[#f4e8d3] text-[#8A6D0B] font-black text-xs flex items-center justify-center shrink-0">
                                        {{ $revInitials }}
                                    </div>
                                    <div class="truncate">
                                        <p class="font-bold text-stone-900 text-xs leading-tight truncate">{{ $revName }}</p>
                                        <p class="text-[10px] text-stone-500 font-medium">
                                            {{ $revCountry }} • {{ $revDate }}
                                        </p>
                                    </div>
                                    <div class="ml-auto text-[#8A6D0B] text-xs font-bold shrink-0">
                                        ★ {{ number_format($revRating, 1) }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-span-1 row-span-1 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl p-4 flex flex-col justify-between shadow-xs">
                                <p class="text-stone-800 text-xs sm:text-sm font-bold leading-relaxed">
                                    {{ __('Experienced local guides, flexible itineraries and transparent pricing.') }}
                                </p>
                                <div class="pt-3 border-t border-[#f3e8d3] mt-2 text-[11px] font-bold text-[#8A6D0B] uppercase tracking-wide">
                                    {{ __('Why book with Twina Safaris') }}
                                </div>
                            </div>
                        @endif

                    @elseif($gCount >= 2)
                        {{-- Fallback for 2-3 photos --}}
                        <button type="button" aria-label="{{ __('Open featured photo for') }} {{ $tour->getTranslation('title') }}" class="col-span-2 row-span-2 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[0] }}')">
                            <img src="{{ $topGallery[0] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[0]) }}" sizes="(max-width: 768px) 100vw, 33vw" width="800" height="600" alt="{{ __('Featured photo for') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="eager" decoding="async">
                        </button>
                        <button type="button" aria-label="{{ __('Open additional photo from') }} {{ $tour->getTranslation('title') }}" class="col-span-1 row-span-1 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[1] }}')">
                            <img src="{{ $topGallery[1] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[1]) }}" sizes="(max-width: 768px) 100vw, 50vw" width="800" height="600" alt="{{ __('Additional photo from') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">
                        </button>
                        @if($firstReview)
                            <div class="col-span-1 row-span-1 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl p-4 flex flex-col justify-between shadow-xs">
                                <p class="text-stone-800 text-xs sm:text-sm font-medium leading-relaxed italic line-clamp-4">
                                    "{{ $revContent }}"
                                </p>
                                <div class="flex items-center gap-3 pt-3 border-t border-[#f3e8d3] mt-2">
                                    <div class="w-8 h-8 rounded-full bg-[#f4e8d3] text-[#8A6D0B] font-black text-xs flex items-center justify-center shrink-0">
                                        {{ $revInitials }}
                                    </div>
                                    <div class="truncate">
                                        <p class="font-bold text-stone-900 text-xs leading-tight truncate">{{ $revName }}</p>
                                        <p class="text-[10px] text-stone-500 font-medium">{{ $revCountry }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-span-1 row-span-1 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl p-4 flex flex-col justify-between shadow-xs">
                                <p class="text-stone-800 text-xs sm:text-sm font-bold leading-relaxed">
                                    {{ __('Experienced local guides, flexible itineraries and transparent pricing.') }}
                                </p>
                                <div class="pt-3 border-t border-[#f3e8d3] mt-2 text-[11px] font-bold text-[#8A6D0B] uppercase tracking-wide">
                                    {{ __('Why book with Twina Safaris') }}
                                </div>
                            </div>
                        @endif
                    @else
                        {{-- 1 Photo Fallback --}}
                        <button type="button" aria-label="{{ __('Open featured photo for') }} {{ $tour->getTranslation('title') }}" class="col-span-3 row-span-2 relative group cursor-pointer overflow-hidden rounded-2xl bg-stone-900" onclick="openLightbox('{{ $topGallery[0] }}')">
                            <img src="{{ $topGallery[0] }}" srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($topGallery[0]) }}" sizes="(max-width: 768px) 100vw, 33vw" width="800" height="600" alt="{{ __('Featured photo for') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="eager" decoding="async">
                        </button>
                    @endif
                </div>

                {{-- Mobile Slider --}}
                <div class="md:hidden flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2 no-scrollbar scroll-smooth">
                    @foreach($topGallery as $mIndex => $mUrl)
                        <button type="button" aria-label="{{ __('Open photo :number from :name', ['number' => $mIndex + 1, 'name' => $tour->getTranslation('title')]) }}" class="snap-start shrink-0 w-[85vw] h-64 rounded-2xl overflow-hidden bg-stone-900 border border-stone-200 shadow-md relative" onclick="openLightbox('{{ $mUrl }}')">
                            <img src="{{ $mUrl }}" width="800" height="600" alt="{{ __('Photo from') }} {{ $tour->getTranslation('title') }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                            <span class="absolute bottom-3 right-3 bg-black/70 text-white text-xs font-bold px-3 py-1 rounded-md backdrop-blur-sm">
                                {{ $mIndex + 1 }} / {{ $gCount }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    {{-- Shared tier state: the accommodation table, sidebar CTA and mobile CTA
         must all use the same selected level and price. --}}
    <div class="flex flex-col lg:flex-row gap-12"
         x-data="{
             tiers: @js($activeAccOptions),
             selectedTierId: '{{ $defaultSelectedId }}',
             symbol: @js(\App\Helpers\Currency::symbol()),
             rate: {{ \App\Helpers\Currency::rate(\App\Helpers\Currency::current()) }},
             decimals: {{ in_array(\App\Helpers\Currency::current(), ['TZS', 'KES', 'UGX'], true) ? 0 : 2 }},
             tierLabel(price) {
                 return this.symbol + Number((price || 0) * this.rate).toLocaleString('en-US', {
                     minimumFractionDigits: this.decimals,
                     maximumFractionDigits: this.decimals
                 });
             },
             get baseTourPrice() {
                 return {{ (float) ($tour->price ?? 0) }};
             },
             get selectedTier() {
                 return (this.tiers || []).find(o => String(o.id) === String(this.selectedTierId)) || null;
             },
             get currentTotalUsd() {
                 if (this.selectedTier && parseFloat(this.selectedTier.price) > 0) {
                     return parseFloat(this.selectedTier.price);
                 }
                 return this.baseTourPrice;
             },
             get bookHref() {
                 return '{{ route('booking.create', $tour->slug) }}?tier=' + encodeURIComponent(this.selectedTierId);
             },
             init() {
                 if (!this.selectedTierId && this.tiers.length > 0) {
                     this.selectedTierId = this.tiers[0].id;
                 }
                 this.syncExternalUi();
                 this.$watch('selectedTierId', () => this.syncExternalUi());
             },
             syncExternalUi() {
                 const label = this.tierLabel(this.currentTotalUsd);
                 ['displayed-tour-price', 'sidebar-tour-price', 'mobile-tour-price'].forEach(id => {
                     const el = document.getElementById(id);
                     if (el) el.textContent = label;
                 });

                 const mobileLink = document.getElementById('mobile-book-link');
                 if (mobileLink) mobileLink.href = this.bookHref;
             }
         }">
        <div class="flex-1">
            {{-- TourRadar Style Quick Specs Grid (Replaces old 4-box layout) --}}
            <div class="bg-white rounded-3xl p-6 md:p-8 mb-10 shadow-sm border border-stone-200/80">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                    {{-- 1. Operator --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ __('Local Safari Specialists') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                Twina Safaris • {{ __('World Adventure Tours') }}
                            </p>
                        </div>
                    </div>

                    {{-- 2. Safari / Category --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2 1m2-1l-2-1m2 1v2.5M4 7l2-1M4 7l2 1M4 7v2.5M12 21a9 9 0 100-18 9 9 0 000 18z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ $tour->category ? $tour->category->name : __('Safari') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ str_contains(strtolower($tour->category->name ?? ''), 'trek') ? __('Summit Africa\'s highest peaks with expert guides') : __('Track iconic wildlife on unforgettable game drives') }}
                            </p>
                        </div>
                    </div>

                    {{-- 3. Group Tour / Tour Type --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ $tour->tour_type ? ucfirst($tour->tour_type) . ' Tour' : __('Group Tour') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ $tour->tour_type == 'private' ? __('Private custom safari tailored for your group') : __('Join a group and forge lifelong friendships') }}
                            </p>
                        </div>
                    </div>

                    {{-- 4. Guiding --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ __('Fully Guided') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ $tour->assigned_guide ? __('Guided by') . ' ' . $tour->assigned_guide : __('An experienced guide will be with you for the entire tour') }}
                            </p>
                        </div>
                    </div>

                    {{-- 5. Physical Intensity / Difficulty --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ $tour->difficulty_level ? ucfirst($tour->difficulty_level) . ' Intensity' : __('Moderate Intensity') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ $tour->difficulty_level == 'hard' ? __('Travelers can expect strenuous physical activities and hiking') : ($tour->difficulty_level == 'low' ? __('Travelers can expect light physical activities') : __('Travelers can expect moderate physical activities')) }}
                            </p>
                        </div>
                    </div>

                    {{-- 6. Languages --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11.8M9 21a9 9 0 100-18 9 9 0 000 18z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ __('Guided in') }} {{ !empty($tour->languages_offered) && is_array($tour->languages_offered) ? (is_array($tour->languages_offered[0] ?? null) ? implode(', ', $tour->languages_offered[0]) : ($tour->languages_offered[0] ?? 'English')) : 'English' }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                @if(!empty($tour->languages_offered) && is_array($tour->languages_offered) && count($tour->languages_offered) > 1)
                                    {{ __('Other languages on request') }}: {{ implode(', ', array_filter(array_slice($tour->languages_offered, 1))) }}
                                @else
                                    {{ __('Other languages on request: German, French, Spanish') }}
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- 7. Group Size --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ __('Group Size') }} {{ $tour->group_size_min ?: '2' }} - {{ $tour->group_size_max ?: '6' }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ __('Small group experience for maximum wildlife immersion') }}
                            </p>
                        </div>
                    </div>

                    {{-- 8. Age Range --}}
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800 shrink-0 mt-0.5 shadow-2xs">
                            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-stone-900 text-sm md:text-base leading-snug">
                                {{ ($tour->min_age || $tour->max_age) ? (__('Age') . ' ' . ($tour->min_age ?: '15') . ' - ' . ($tour->max_age ?: '70')) : __('Age 15 - 70') }}
                            </p>
                            <p class="text-stone-500 text-xs mt-0.5 leading-relaxed font-medium">
                                {{ __('Suitable for families, couples, and solo travelers') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- At a Glance / Key Highlights Section for AI Search & Google --}}
            <div class="bg-amber-50/50 rounded-3xl p-6 md:p-8 mb-10 border border-amber-200/80 shadow-xs">
                <h2 class="font-display text-xl font-bold text-stone-900 mb-4 flex items-center gap-2">
                    <span>📌</span> {{ __('At a Glance & Key Safari Highlights') }}
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs md:text-sm text-stone-700">
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Tour Duration:') }}</strong>
                        <span>{{ $tour->duration_text }}</span>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Destinations Covered:') }}</strong>
                        <span>{{ $tour->destination?->name ?? 'Serengeti, Ngorongoro, Tarangire & Lake Manyara' }}</span>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Starting Adult Price:') }}</strong>
                        <span class="font-bold text-amber-800">{{ $defaultAccOption ? \App\Helpers\Currency::format((float) $defaultAccOption['price']) : $tour->display_price_formatted }}</span>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Accommodation Tiers:') }}</strong>
                        <span>{{ implode(', ', array_column($activeAccOptions, 'name')) ?: 'Budget, Standard, Comfort, Premium, Luxury' }}</span>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Best Season to Visit:') }}</strong>
                        <span>{{ __('Year-Round (Peak: June to October & January to February)') }}</span>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-amber-200/60">
                        <strong class="text-stone-900 block font-bold mb-0.5">{{ __('Booking & Deposit Terms:') }}</strong>
                        <span>{{ __(':percent% deposit today, balance due 65 days before departure.', ['percent' => (int) \App\Models\Booking::DEPOSIT_PERCENTAGE]) }}</span>
                    </div>
                </div>
            </div>

            {{-- ACCOMMODATION OPTIONS TABLE (Only shown if Admin has added options for this package) --}}
            @php
                $dbPackages = collect();
                if (\Illuminate\Support\Facades\Schema::hasTable('tour_packages')) {
                    $packageColumn = $tour instanceof \App\Models\Safari ? 'safari_id' : 'tour_id';
                    $pkgQuery = \App\Models\TourPackage::where($packageColumn, $tour->id);
                    if (\Illuminate\Support\Facades\Schema::hasColumn('tour_packages', 'is_published')) {
                        $pkgQuery->where('is_published', true);
                    }
                    if (\Illuminate\Support\Facades\Schema::hasColumn('tour_packages', 'is_active')) {
                        $pkgQuery->where('is_active', true);
                    }
                    $dbPackages = $pkgQuery->with(['itineraryDays.accommodation', 'roomOptions.roomType'])
                        ->orderBy('sort_order')
                        ->get();
                }

                // The sidebar table mirrors the rules the booking engine will use.
                // Prefer a package that actually enables group discounts; when the
                // tour has no packages, fall back to the global configuration.
                $travellerPricing = app(\App\Services\TravelerPricingService::class);
                $enabledPricingPackage = $dbPackages->first(
                    fn ($pkg) => $travellerPricing->groupDiscountEnabled($pkg)
                );
                if ($enabledPricingPackage) {
                    $sidebarGroupTiers = $travellerPricing->groupTiersFor($enabledPricingPackage);
                } elseif ($dbPackages->isEmpty() && $travellerPricing->groupDiscountEnabled(null)) {
                    $sidebarGroupTiers = $travellerPricing->groupTiersFor(null);
                } else {
                    $sidebarGroupTiers = [];
                }
            @endphp
            @if($dbPackages->count() > 0)
            <div class="bg-white rounded-3xl p-6 md:p-8 mb-10 border border-stone-200 shadow-sm space-y-6">
                <div class="border-b border-stone-100 pb-4">
                    <span class="text-[10px] font-black uppercase tracking-widest text-amber-700 block mb-1">CHOOSE YOUR COMFORT LEVEL</span>
                    <h2 class="font-display text-2xl font-bold text-stone-900">What Accommodation Is Available?</h2>
                    <p class="text-xs text-stone-500 mt-1">Select from our admin-curated accommodation options for this expedition.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($dbPackages as $dp)
                    <div class="p-6 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl flex flex-col justify-between shadow-xs hover:border-[#b8920d]/60 transition-all space-y-4">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-stone-900 text-base leading-snug">{{ $dp->name }}</h3>
                                <span class="font-black text-amber-700 text-lg shrink-0">{{ $dp->formatted_selling_price }}</span>
                            </div>
                            @if($dp->description)
                            <p class="text-xs text-stone-600 leading-relaxed mb-4">{{ $dp->description }}</p>
                            @endif

                            {{-- Night-by-Night Hotel Assignments --}}
                            @if($dp->itineraryDays->count() > 0)
                            <div class="space-y-2 pt-3 border-t border-[#f3e8d3]">
                                <span class="text-[10px] font-black uppercase tracking-wider text-stone-400 block mb-1">NIGHTLY HOTEL ASSIGNMENTS:</span>
                                @foreach($dp->itineraryDays as $pDay)
                                <div class="flex items-start gap-2 text-xs text-stone-800">
                                    <span class="font-bold text-amber-800 shrink-0">Day {{ $pDay->day_number }}:</span>
                                    <span class="font-semibold">{{ $pDay->accommodation->name ?? 'Standard Lodge/Camp' }}</span>
                                    @if($pDay->accommodation?->category_level)
                                        <span class="text-[10px] text-stone-500 capitalize">({{ $pDay->accommodation->category_level }})</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <a href="{{ route('packages.show', ['type' => $tour instanceof \App\Models\Safari ? 'safari' : 'tour', 'tour' => $tour->slug, 'package' => $dp->slug]) }}"
                           class="block text-center py-2.5 rounded-xl border border-amber-400/40 text-amber-700 font-black text-xs uppercase tracking-wider hover:bg-amber-50">
                            View Package Details
                        </a>
                        <a href="{{ route('booking.create', ['slug' => $tour->slug, 'tour_package_id' => $dp->id]) }}"
                           class="btn-gold w-full text-center py-3 rounded-xl font-black text-xs uppercase tracking-wider shadow-xs">
                            Book This Safari
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @if(count($activeAccOptions) > 0 && ($packageCount ?? 0) === 0)
            <div id="accommodation-table-section" class="mb-12 bg-stone-50 border border-stone-200/90 rounded-3xl p-6 md:p-8 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-stone-200">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 text-xs font-bold uppercase tracking-wider mb-1">
                            <span>🏨 Select Accommodation Level</span>
                        </div>
                        <h2 class="font-display text-2xl md:text-3xl font-black text-stone-900 leading-tight">
                            {{ __('Accommodation Level & Pricing') }}
                        </h2>
                        <p class="text-xs text-stone-500 font-medium mt-0.5">
                            {{ __($tour->price_note ?? 'Prices are per person, based on 2 travelers') }}
                        </p>
                    </div>

                    <div class="sm:text-right shrink-0">
                        <span class="text-xs text-stone-400 block uppercase font-bold">{{ __('Selected Tier Price') }}</span>
                        <span class="text-2xl md:text-3xl font-black text-amber-600 font-display" x-text="tierLabel(currentTotalUsd)">{{ $defaultAccOption && (float) ($defaultAccOption['price'] ?? 0) > 0 ? \App\Helpers\Currency::format((float) $defaultAccOption['price']) : $tour->display_price_formatted }}</span>
                    </div>
                </div>

                {{-- Mobile Swipe Hint --}}
                <div class="md:hidden flex items-center gap-1.5 text-[11px] text-amber-600 font-bold mb-2">
                    <span>↔</span>
                    <span>Swipe table sideways to view all days</span>
                </div>

                {{-- Horizontal Accommodation Table --}}
                <div class="overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-xs">
                    <table class="w-full text-left text-xs sm:text-sm border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-stone-100 text-stone-800 uppercase font-black tracking-wider text-[10px] sm:text-xs border-b border-stone-200">
                                <th class="p-3.5 text-center w-12">Select</th>
                                <th class="p-3.5">Option Level</th>
                                <th class="p-3.5 text-right">Price (USD)</th>
                                @foreach($dayKeys as $dk)
                                    @php
                                        $dayNum = (int) str_replace('day_', '', $dk);
                                        // Twina guests do not recognise "Day 0".
                                        // Show "Arrival Day" for opted-in packages;
                                        // other tours keep the legacy label.
                                        $dayLabel = $dayNum === 0
                                            ? ($enhancedTour ? 'Arrival Day' : 'Day 0 (Arrival)')
                                            : 'Day '.$dayNum;
                                    @endphp
                                    <th class="p-3.5">{{ $dayLabel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($activeAccOptions as $ao)
                            <tr @click="selectedTierId = '{{ $ao['id'] }}'"
                                class="cursor-pointer transition-all hover:bg-amber-50/50"
                                :class="selectedTierId === '{{ $ao['id'] }}' ? 'bg-amber-50/90 ring-2 ring-amber-500 font-semibold' : ''">

                                {{-- Radio Selector --}}
                                <td class="p-3.5 text-center">
                                    <input type="radio"
                                           name="acc_tier_select"
                                           aria-label="{{ $ao['name'] }}"
                                           value="{{ $ao['id'] }}"
                                           x-model="selectedTierId"
                                           class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-stone-300">
                                </td>

                                {{-- Option Level Name (Clean, English, No Placeholder Images) --}}
                                <td class="p-3.5 font-bold text-stone-900">
                                    <div>
                                        <span class="block text-sm sm:text-base font-black text-stone-900">{{ $ao['name'] }}</span>
                                        @if(!empty($ao['is_default']))
                                            <span class="inline-block text-[9px] font-black uppercase px-2 py-0.5 rounded bg-amber-100 text-amber-800">Popular</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Price --}}
                                <td class="p-3.5 text-right font-black text-amber-600 text-sm sm:text-base whitespace-nowrap">
                                    ${{ number_format((float) (($ao['price'] ?? 0) > 0 ? $ao['price'] : $tour->price)) }}
                                </td>

                                {{-- Day Columns --}}
                                @foreach($dayKeys as $dk)
                                    <td class="p-3.5 text-stone-700 text-xs leading-snug">
                                        {{ $ao['hotels'][$dk] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($enhancedTour)
                <p class="mt-3 text-[11px] text-stone-500 leading-relaxed">
                    {{ __('Arrival Day is your arrival in Arusha before the safari starts. There is no safari that day; the safari begins the following morning. Accommodation properties are confirmed before booking.') }}
                </p>
                @endif

                {{-- Bottom Summary & CTA --}}
                <div class="mt-6 p-4 rounded-2xl bg-stone-100 border border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-stone-500 font-medium">Selected Package Tier:</span>
                        <span class="font-black text-stone-900 text-sm sm:text-base ml-1" x-text="selectedTier ? selectedTier.name + ' (' + tierLabel(currentTotalUsd) + ')' : ''">{{ $defaultAccOption && (float) ($defaultAccOption['price'] ?? 0) > 0 ? $defaultAccOption['name'].' ('.\App\Helpers\Currency::format((float) $defaultAccOption['price']).')' : $tour->display_price_formatted }}</span>
                    </div>
                    <a :href="bookHref" href="{{ route('booking.create', $tour->slug) }}{{ $defaultSelectedId ? '?tier='.urlencode($defaultSelectedId) : '' }}"
                       class="w-full sm:w-auto bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-8 py-3.5 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all text-center hover:scale-105">
                        {{ __('Book This Safari') }}
                    </a>
                </div>
            </div>
            @endif

            <div class="mb-10">
                <h2 class="font-display text-2xl font-semibold text-gray-900 mb-4">{{ __('Overview') }}</h2>
                <article class="prose prose-lg prose-gray max-w-none text-gray-600 leading-relaxed">{!! $tour->translate('description') !!}</article>
            </div>

            @if(!empty($tour->highlights) && is_array($tour->highlights))
            <div class="mb-10">
                <h2 class="font-display text-2xl font-semibold text-gray-900 mb-4">{{ __('Tour Highlights') }}</h2>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($tour->translate('highlights') as $highlight)
                        @if($highlight)
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gold-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ is_array($highlight) ? implode(', ', $highlight) : __($highlight) }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif

            @if($tour->video_url)
            <div class="mb-10">
                <h2 class="font-display text-2xl font-semibold text-gray-900 mb-4">{{ __('Tour Experience Video') }}</h2>
                <div class="aspect-video bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 shadow-xl relative group">
                    <iframe
                        id="tour-video-iframe"
                        width="100%"
                        height="100%"
                        src="{{ $tour->youtube_embed_url }}"
                        title="{{ $tour->translate('title') }} Video"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
            @endif

            @php
                $rawMainItinerary = $tour->itinerary ?? [];
                $itinerary = $tour->translate('itinerary');
                if (!is_array($itinerary) || count($itinerary) === 0) {
                    $itinerary = is_array($rawMainItinerary) ? $rawMainItinerary : [];
                }

                // Admin-entered titles often already start with "Day 1:". The
                // layout adds its own numbered badge, so remove the duplicate
                // prefix instead of printing "Day 1: Day 1: ..." twice.
                $dayText = function ($value): string {
                    if (is_array($value)) {
                        return trim(implode(', ', array_filter(array_map('strval', $value), 'strlen')));
                    }

                    return trim((string) ($value ?? ''));
                };
                $cleanDayTitle = function ($title) use ($dayText): string {
                    $title = $dayText(is_array($title) ? implode(', ', array_filter($title, 'strlen')) : $title);

                    return trim(preg_replace('/^\s*day\s*\d+\s*[:.\-–—]\s*/i', '', $title) ?: $title);
                };
                $dayNumber = fn (int $position): string => str_pad((string) $position, 2, '0', STR_PAD_LEFT);
            @endphp

            @if($mapStops->isNotEmpty())
            <div class="mb-10 bg-white border border-stone-200/80 rounded-3xl overflow-hidden shadow-sm">
                <div class="p-5 md:p-6 border-b border-stone-200/70 flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <span class="w-11 h-11 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <h2 class="font-display text-xl md:text-2xl font-bold text-stone-900 leading-tight">{{ __('Route Map') }}</h2>
                            <p class="text-xs text-stone-500 font-medium mt-0.5">{{ __('Verified stops on this itinerary. Use the day filters to follow the route.') }}</p>
                        </div>
                    </div>
                    @if($mapDays->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5" id="tour-map-day-filters">
                            <button type="button" data-day="all" class="tour-map-filter px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500 text-stone-950">{{ __('All days') }}</button>
                            @foreach($mapDays as $day)
                                <button type="button" data-day="{{ $day }}" class="tour-map-filter px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-stone-100 text-stone-600 hover:bg-amber-100">{{ __('Day') }} {{ $day }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div id="tour-route-map" class="h-[420px] w-full" role="application" aria-label="{{ __('Interactive route map') }}"></div>
                <div class="px-5 py-3 bg-stone-50/70 border-t border-stone-200/70 text-[11px] text-stone-500">
                    {{ __('Map data © OpenStreetMap contributors. Stops without verified coordinates are shown in the itinerary only.') }}
                </div>
            </div>
            @endif

            @if(!empty($itinerary) && count($itinerary) > 0)
            {{-- Route at a glance: a scannable, two-column day overview --}}
            <div class="mb-10 bg-white border border-stone-200/80 rounded-3xl overflow-hidden shadow-sm" x-data="{ open: true }">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="tour-route-overview" class="w-full flex items-center justify-between p-5 md:p-6 text-left hover:bg-stone-50/70 transition-colors focus:outline-none">
                    <div class="flex items-center gap-3.5">
                        <span class="w-11 h-11 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </span>
                        <div>
                            <h2 class="font-display text-xl md:text-2xl font-bold text-stone-900 leading-tight">
                                {{ __('Route at a Glance') }}
                            </h2>
                            <p class="text-xs text-stone-500 font-medium mt-0.5">
                                {{ count($itinerary) }} {{ __('Days Overview') }} • {{ __('Click to') }} <span x-text="open ? '{{ __('collapse') }}' : '{{ __('expand') }}'"></span>
                            </p>
                        </div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-white border border-stone-200 flex items-center justify-center text-stone-700 font-bold transition-transform duration-300 shadow-xs" :class="open ? 'rotate-180 bg-amber-500 text-stone-950 border-amber-500' : ''">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <div id="tour-route-overview" x-show="open" x-collapse class="border-t border-stone-200/70 bg-stone-50/60 p-5 md:p-6">
                    <ol class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                        @foreach($itinerary as $day)
                        <li class="flex items-start gap-3.5 py-3 border-b border-stone-200/70 last:border-b-0">
                            <span class="w-8 h-8 rounded-full bg-white border border-amber-500/40 text-amber-700 text-[11px] font-black flex items-center justify-center shrink-0 shadow-xs">
                                {{ $dayNumber($loop->iteration) }}
                            </span>
                            <div class="min-w-0 pt-0.5">
                                <p class="text-[10px] font-black uppercase tracking-widest text-amber-700">{{ __('Day') }} {{ $loop->iteration }}</p>
                                <p class="text-sm font-semibold text-stone-800 leading-snug mt-0.5">{{ $cleanDayTitle($day['title'] ?? '') }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <div class="mb-10">
                <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-amber-700 mb-1">{{ __('Your journey, step by step') }}</p>
                        <h2 class="font-display text-2xl md:text-3xl font-bold text-stone-900">{{ __('Which Destinations Will You Visit? (Day-by-Day Itinerary)') }}</h2>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs font-bold text-stone-500 bg-stone-100 rounded-full px-4 py-2">
                        {{ count($itinerary) }} {{ __('Days') }}
                    </span>
                </div>
                <div class="space-y-5">
                    @foreach($itinerary as $index => $day)
                    @php
                        $mainDay = is_array($rawMainItinerary) && isset($rawMainItinerary[$index]) ? $rawMainItinerary[$index] : [];

                        $allDayImages = [];
                        $seenUrls = [];

                        $normalizeUrl = function($raw) {
                            $raw = trim($raw ?? '');
                            if (empty($raw) || is_array($raw)) return '';
                            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, 'data:image/')) {
                                return $raw;
                            }
                            $cleanPath = ltrim($raw, '/');
                            if (str_starts_with($cleanPath, 'storage/')) {
                                return asset($cleanPath);
                            }
                            return asset('storage/' . $cleanPath);
                        };

                        $addImg = function($url, $caption = '') use (&$allDayImages, &$seenUrls, $normalizeUrl, $day) {
                            if (empty($url) || is_array($url)) return;
                            $fullUrl = $normalizeUrl($url);
                            if (!empty($fullUrl) && !in_array($fullUrl, $seenUrls)) {
                                $seenUrls[] = $fullUrl;
                                $allDayImages[] = [
                                    'url' => $fullUrl,
                                    'caption' => trim($caption) ?: ($day['title'] ?? ''),
                                ];
                            }
                        };

                        // 1. Process 'images' or 'day_images' array
                        $arrImgs = $day['images'] ?? $day['day_images'] ?? $mainDay['images'] ?? $mainDay['day_images'] ?? [];
                        if (is_string($arrImgs)) {
                            $decoded = json_decode($arrImgs, true);
                            $arrImgs = is_array($decoded) ? $decoded : [];
                        }
                        if (is_array($arrImgs)) {
                            foreach ($arrImgs as $item) {
                                $u = is_array($item) ? ($item['url'] ?? $item['path'] ?? '') : $item;
                                $c = is_array($item) ? ($item['caption'] ?? '') : '';
                                $addImg($u, $c);
                            }
                        }

                        // 2. Process 'gallery_images'
                        $galImgs = $day['gallery_images'] ?? $mainDay['gallery_images'] ?? [];
                        if (is_string($galImgs)) {
                            $decodedGal = json_decode($galImgs, true);
                            if (is_array($decodedGal)) {
                                $galImgs = $decodedGal;
                            } else {
                                $galImgs = array_map('trim', explode(',', $galImgs));
                            }
                        }
                        if (is_array($galImgs)) {
                            foreach ($galImgs as $gItem) {
                                $u = is_array($gItem) ? ($gItem['url'] ?? $gItem['path'] ?? '') : $gItem;
                                $addImg($u, '');
                            }
                        }

                        // 3. Process single 'cover_image' or 'image'
                        $singleCandidates = [
                            $day['cover_image'] ?? null,
                            $day['image'] ?? null,
                            $day['day_image'] ?? null,
                            $mainDay['cover_image'] ?? null,
                            $mainDay['image'] ?? null,
                            $mainDay['day_image'] ?? null,
                        ];

                        foreach ($singleCandidates as $sCandidate) {
                            if (!empty($sCandidate) && !is_array($sCandidate)) {
                                $addImg($sCandidate, '');
                            }
                        }
                    @endphp
                    <article class="relative pl-11 md:pl-14">
                        <div class="absolute left-0 top-1 w-9 h-9 md:w-10 md:h-10 rounded-full bg-amber-500 text-white font-black text-xs md:text-sm flex items-center justify-center shadow-md ring-4 ring-amber-500/10">
                            {{ $dayNumber($loop->iteration) }}
                        </div>
                        @if(!$loop->last)
                        <div class="absolute left-[18px] md:left-5 top-12 bottom-[-20px] w-px bg-stone-200"></div>
                        @endif
                        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="text-[10px] font-black uppercase tracking-widest text-amber-700">{{ __('Day') }} {{ $loop->iteration }} {{ __('of') }} {{ count($itinerary) }}</span>
                            </div>
                            <h3 class="font-display text-lg md:text-xl font-bold text-stone-900 leading-snug">
                                {{ $cleanDayTitle($day['title'] ?? '') }}
                            </h3>

                            @if(!empty($day['description']))
                            <p class="text-stone-600 text-sm leading-relaxed mt-3">{{ $dayText($day['description'] ?? '') }}</p>
                            @endif

                            @if(!empty($allDayImages) && count($allDayImages) > 0)
                                <div class="my-4 pt-1">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                        @foreach($allDayImages as $imgIndex => $img)
                                            @php
                                                $imgUrl = $img['url'] ?? '';
                                                $caption = $img['caption'] ?? '';
                                            @endphp
                                            @if(!empty($imgUrl))
                                                <div class="flex flex-col bg-stone-50 border border-stone-200/80 rounded-xl overflow-hidden shadow-sm hover:border-gold-500/60 transition-all">
                                                    <div class="h-44 sm:h-52 md:h-56 overflow-hidden bg-stone-900 relative">
                                                        <button type="button" aria-label="{{ __('Open photo from') }} {{ $caption ?: ($day['title'] ?? $tour->getTranslation('title')) }}" class="w-full h-full block cursor-pointer" onclick="openLightbox('{{ $imgUrl }}')">
                                                            <img src="{{ $imgUrl }}" width="800" height="600" alt="{{ $caption ?: ($day['title'] ?? $tour->getTranslation('title')) }}"
                                                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                                                 loading="lazy" decoding="async">
                                                        </button>
                                                    </div>
                                                    @if(!empty($caption))
                                                    <div class="p-2.5 bg-white border-t border-stone-200/60">
                                                        <p class="text-[11px] font-medium text-stone-700 leading-snug">
                                                            {{ $caption }}
                                                        </p>
                                                    </div>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if(!empty($day['accommodation']) || !empty($day['meals']))
                            <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-stone-100">
                                @if(!empty($day['accommodation']))
                                <span class="inline-flex items-center gap-2 bg-stone-50 border border-stone-200 rounded-lg px-3 py-2 text-[11px] font-semibold text-stone-700">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span><span class="text-stone-400 uppercase tracking-wider text-[9px] font-black mr-1">{{ __('Stay') }}</span>{{ $dayText($day['accommodation']) }}</span>
                                </span>
                                @endif
                                @if(!empty($day['meals']))
                                <span class="inline-flex items-center gap-2 bg-stone-50 border border-stone-200 rounded-lg px-3 py-2 text-[11px] font-semibold text-stone-700">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span><span class="text-stone-400 uppercase tracking-wider text-[9px] font-black mr-1">{{ __('Meals') }}</span>{{ $dayText($day['meals']) }}</span>
                                </span>
                                @endif
                            </div>
                            @endif
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- WHAT'S INCLUDED & NOT INCLUDED SECTION --}}
            @php
                $inclusions = $tour->translate('inclusions');
                $exclusions = $tour->translate('exclusions');
            @endphp
            @if((!empty($inclusions) && is_array($inclusions)) || (!empty($exclusions) && is_array($exclusions)))
            <div class="mb-10 pt-4">
                <div class="mb-6">
                    <p class="text-[11px] font-black uppercase tracking-widest text-amber-700 mb-1">{{ __('Clear pricing, no surprises') }}</p>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-stone-900">{{ __('What Is Included in This Safari?') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- INCLUDED CARD --}}
                    @if(!empty($inclusions) && is_array($inclusions))
                    <div class="bg-emerald-50/60 border border-emerald-200/70 rounded-2xl p-5 md:p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-black text-emerald-900 uppercase tracking-wider">{{ __('Included') }}</h3>
                                <p class="text-[11px] text-emerald-800/70 font-medium">{{ count($inclusions) }} {{ __('services covered') }}</p>
                            </div>
                        </div>
                        <ul class="space-y-3">
                            @foreach($inclusions as $item)
                            <li class="flex items-start gap-2.5 text-stone-700 text-xs sm:text-sm font-medium">
                                <span class="w-5 h-5 rounded-full bg-emerald-600/10 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="leading-snug">{{ is_array($item) ? implode(', ', $item) : __($item) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- NOT INCLUDED CARD --}}
                    @if(!empty($exclusions) && is_array($exclusions))
                    <div class="bg-rose-50/50 border border-rose-200/70 rounded-2xl p-5 md:p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-black text-rose-900 uppercase tracking-wider">{{ __('Not Included') }}</h3>
                                <p class="text-[11px] text-rose-800/70 font-medium">{{ count($exclusions) }} {{ __('items to plan separately') }}</p>
                            </div>
                        </div>
                        <ul class="space-y-3">
                            @foreach($exclusions as $item)
                            <li class="flex items-start gap-2.5 text-stone-700 text-xs sm:text-sm font-medium">
                                <span class="w-5 h-5 rounded-full bg-rose-600/10 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                <span class="leading-snug">{{ is_array($item) ? implode(', ', $item) : __($item) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- WHAT TO BRING SECTION --}}
            @php $packingList = $tour->translate('what_to_bring'); @endphp
            @if(!empty($packingList) && is_array($packingList) && count($packingList) > 0)
            <div class="mb-10">
                <h4 class="text-xs font-black text-[#8A6D0B] uppercase tracking-wider mb-4">{{ __("WHAT TO BRING") }}</h4>
                <div class="flex flex-wrap gap-2.5">
                    @foreach($packingList as $item)
                        @php $itemStr = is_array($item) ? implode(', ', $item) : __($item); @endphp
                        @if(!empty($itemStr))
                        <span class="px-4 py-2 bg-[#fbf7ee] text-stone-800 border border-[#f1e5cf] rounded-full text-xs font-semibold shadow-xs">
                            {{ $itemStr }}
                        </span>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- GOOD TO KNOW SECTION --}}
            @php $essentialInfo = $tour->translate('good_to_know'); @endphp
            @if(!empty($essentialInfo))
            <div class="mb-12">
                <h3 class="font-display text-2xl md:text-3xl font-black text-stone-900 border-b-2 border-[#b8920d] pb-3 mb-6">
                    {{ __("GOOD TO KNOW") }}
                </h3>
                <ul class="space-y-3.5 bg-white border border-[#e8dfcf] rounded-2xl p-6 md:p-8 shadow-xs">
                    @php
                        $infoList = is_array($essentialInfo) ? $essentialInfo : explode("\n", $essentialInfo);
                    @endphp
                    @foreach($infoList as $index => $infoItem)
                        @php
                            $itemText = '';
                            if (is_array($infoItem)) {
                                $t = $infoItem['title'] ?? $infoItem['question'] ?? '';
                                $d = $infoItem['description'] ?? $infoItem['answer'] ?? '';
                                $itemText = trim($t . ($t && $d ? ': ' : '') . $d);
                                if (empty($itemText)) {
                                    $itemText = implode(' - ', array_filter($infoItem));
                                }
                            } else {
                                $itemText = trim($infoItem);
                            }
                        @endphp
                        @if(!empty($itemText))
                        <li class="flex items-start gap-3.5 text-stone-800 text-sm sm:text-base leading-relaxed font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#d4af37] shrink-0 mt-2 shadow-xs"></span>
                            <span>{{ $itemText }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif

            <div id="reviews" class="pt-10 border-t border-gray-100 mb-12">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="font-display text-3xl font-bold text-gray-900">{{ __('Guest Reviews') }}</h2>
                    <button id="leave-review-button" type="button" aria-controls="review-form-container" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" onclick="const f = document.getElementById('review-form-container'); f.classList.toggle('hidden'); this.setAttribute('aria-expanded', String(!f.classList.contains('hidden')));" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 px-6 py-3 rounded-full text-xs font-black uppercase tracking-widest transition-all shadow-md">
                        {{ __('Leave a Review') }}
                    </button>
                </div>

                {{-- Success Banner --}}
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 shadow-xs">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-xs md:text-sm font-bold">{{ session('success') }}</p>
                    </div>
                @endif

                {{-- Validation Errors Banner --}}
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs space-y-1 shadow-xs">
                        <p class="font-bold mb-1">{{ __('Please correct the errors in your review:') }}</p>
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Review Form Container --}}
                <form id="review-form-container" action="{{ route('reviews.store') }}" method="POST" class="{{ $errors->any() ? '' : 'hidden' }} bg-stone-50 border border-stone-200/80 rounded-3xl p-6 md:p-8 mb-8 shadow-sm">
                    @csrf
                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">

                    <h3 class="text-lg md:text-xl font-black text-stone-900 mb-4">{{ __('Write a Review for') }} {{ $tour->title }}</h3>

                    {{-- Rating Selector --}}
                    <div class="mb-5" x-data="{ rating: {{ old('rating', 5) }} }">
                        <label id="review-rating-label" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">{{ __('Your Rating') }} *</label>
                        <div role="radiogroup" aria-labelledby="review-rating-label" class="flex items-center gap-2">
                            <input type="hidden" name="rating" :value="rating">
                            @for ($star = 1; $star <= 5; $star++)
                                <button type="button" role="radio" @click="rating = {{ $star }}" :aria-checked="(rating === {{ $star }}).toString()" aria-label="{{ $star }} / 5 {{ __('Stars') }}" class="p-1 focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-8 h-8" aria-hidden="true" :class="{{ $star }} <= rating ? 'text-amber-500 fill-amber-500' : 'text-stone-300 fill-stone-200'" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                            <span class="text-xs font-bold text-stone-600 ml-2" x-text="rating + ' / 5 {{ __('Stars') }}'"></span>
                        </div>
                    </div>

                    {{-- Name & Email --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Full Name') }} *</label>
                            <input type="text" name="name" aria-label="{{ __('Your Name') }}" value="{{ old('name') }}" required class="w-full bg-white border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none" placeholder="{{ __('Your Name') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Email Address') }} *</label>
                            <input type="email" name="email" aria-label="{{ __('Email Address') }}" value="{{ old('email') }}" required class="w-full bg-white border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none" placeholder="{{ __('your@email.com') }}">
                        </div>
                    </div>

                    {{-- Title, Country, Date --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Review Headline') }}</label>
                            <input type="text" name="title" aria-label="{{ __('Review Headline') }}" value="{{ old('title') }}" class="w-full bg-white border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none" placeholder="{{ __('e.g. Life-changing Experience!') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Country / Hometown') }}</label>
                            <input type="text" name="country" aria-label="{{ __('Country or Hometown') }}" value="{{ old('country') }}" class="w-full bg-white border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none" placeholder="{{ __('e.g. Germany') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Date of Travel') }}</label>
                            <input type="date" name="trip_date" aria-label="{{ __('Date of Travel') }}" value="{{ old('trip_date') }}" class="w-full bg-white border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none">
                        </div>
                    </div>

                    {{-- Review Content --}}
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Your Review') }} *</label>
                        <textarea name="content" aria-label="{{ __('Your Review') }}" rows="4" required minlength="10" class="w-full bg-white border border-stone-300 rounded-xl p-4 text-sm focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 outline-none" placeholder="{{ __('Write your experience, guide feedback, and highlights of the tour...') }}">{{ old('content') }}</textarea>
                        <p class="text-[10px] text-stone-400 mt-1">{{ __('Minimum 10 characters') }}</p>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-3">
                        <button type="submit" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-8 py-3.5 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all hover:scale-105">
                            {{ __('Submit Review') }}
                        </button>
                        <button type="button" aria-controls="review-form-container" onclick="document.getElementById('review-form-container').classList.add('hidden'); document.getElementById('leave-review-button').setAttribute('aria-expanded', 'false');" class="px-6 py-3.5 border border-stone-300 text-stone-600 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-stone-200/60 transition-all">
                            {{ __('Cancel') }}
                        </button>
                    </div>
                </form>

                <div class="space-y-6">
                    @forelse($tour->reviews as $review)
                        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center font-bold text-gold-700">
                                        {{ substr($review->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-sm">{{ $review->name }}</h3>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $review->created_at->format('M Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex text-gold-500">
                                    @for($i=1; $i<=5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm mb-2">{{ $review->title }}</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ $review->content }}</p>
                        </div>
                    @empty
                        <p class="text-gray-400 italic text-center py-10">{{ __('No reviews yet. Be the first to share your journey.') }}</p>
                    @endforelse
                </div>
            </div>

            {{-- FREQUENTLY ASKED QUESTIONS (Strictly Tour-Specific) --}}
            @php $allVisualFaqs = $schemaFaqs; @endphp

            @if(count($allVisualFaqs) > 0)
            <div class="pt-8 border-t border-stone-200/80 mb-10">
                <h2 class="font-display text-2xl md:text-3xl font-black text-stone-900 border-b-2 border-[#b8920d] pb-3 mb-6">
                    {{ __('Frequently Asked Questions') }}
                </h2>

                <div class="space-y-3">
                    @foreach($allVisualFaqs as $vf)
                    <div x-data="{ open: false }" class="bg-white border border-[#e8dfcf] rounded-2xl overflow-hidden shadow-xs hover:border-[#b8920d]/60 transition-all">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="tour-faq-{{ $loop->index }}" class="w-full text-left p-5 md:p-6 font-bold text-stone-900 text-sm sm:text-base flex items-center justify-between cursor-pointer hover:bg-stone-50/50 transition-colors">
                            <span>{{ $vf['question'] }}</span>
                            <span class="text-[#8A6D0B] text-xl font-bold ml-2 shrink-0 transition-transform duration-200" :class="open ? 'rotate-45' : ''" aria-hidden="true">+</span>
                        </button>
                        <div id="tour-faq-{{ $loop->index }}" x-show="open" x-collapse x-cloak class="px-5 pb-5 pt-1 text-stone-600 text-xs sm:text-sm leading-relaxed border-t border-[#e8dfcf]/60 bg-[#fffdf9]">
                            {!! $vf['answer'] !!}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($enhancedTour)
                @include('public.tours.partials.related-and-quote')
            @endif
        </div>

        <aside class="lg:w-96 flex-shrink-0">
            <div class="sticky top-28 space-y-6">
                {{-- Card 1: Booking Box --}}
                <div id="booking-card" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/90 shadow-lg relative overflow-hidden">
                    <div class="mb-4">
                        <span class="text-xs font-bold text-stone-900 uppercase tracking-wider">{{ \App\Helpers\Currency::current() }}</span>
                        <span id="sidebar-tour-price" class="text-3xl md:text-4xl font-black text-stone-900 tracking-tight" x-text="tierLabel(currentTotalUsd)">{{ $defaultAccOption ? \App\Helpers\Currency::format((float) $defaultAccOption['price']) : $tour->display_price_formatted }}</span>
                        @if($enhancedTour)
                            <span class="text-xs font-semibold text-stone-500">per adult</span>
                        @else
                            <span class="text-xs font-semibold text-stone-500">per person</span>
                        @endif
                    </div>

                    <div class="mb-6 text-xs text-stone-600 font-medium">
                        @unless($enhancedTour)
                            <p class="text-stone-500 text-xs font-semibold">
                                Price based on Private Double Room
                            </p>
                        @endunless
                    </div>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Departure Month') }}</label>
                            <select aria-label="{{ __('Select departure month') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-800 outline-none focus:border-amber-500">
                                <option value="">Select departure month</option>
                                <option value="current">{{ now()->format('F Y') }}</option>
                                <option value="next1">{{ now()->addMonth()->format('F Y') }}</option>
                                <option value="next2">{{ now()->addMonths(2)->format('F Y') }}</option>
                                <option value="next3">{{ now()->addMonths(3)->format('F Y') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Travelers') }}</label>
                            <select aria-label="{{ __('Number of travelers') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-800 outline-none focus:border-amber-500">
                                <option value="2">2 Adults</option>
                                <option value="1">1 Adult</option>
                                <option value="3">3 Adults</option>
                                <option value="4">4 Adults</option>
                                <option value="group">5+ Group</option>
                            </select>
                        </div>

                        {{-- Compact, informational group-discount table. It never
                             shows per-person or discounted amounts, only the rule. --}}
                        @if(!empty($sidebarGroupTiers))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 overflow-hidden">
                            <div class="grid grid-cols-2 bg-emerald-100/70 px-3 py-1.5 text-[10px] font-black uppercase tracking-wider text-emerald-900">
                                <span>{{ __('Group size') }}</span>
                                <span class="text-right">{{ __('Discount') }}</span>
                            </div>
                            @foreach($sidebarGroupTiers as $tier)
                                @php
                                    $tierMin = (int) $tier['min_travelers'];
                                    $tierMax = $tier['max_travelers'];
                                    $tierLabel = $tierMax === null
                                        ? $tierMin.'+'
                                        : ($tierMin === (int) $tierMax ? (string) $tierMin : $tierMin.'–'.(int) $tierMax);
                                @endphp
                                <div class="grid grid-cols-2 items-center px-3 py-1.5 text-[11px] border-t border-emerald-100 text-stone-700">
                                    <span class="font-semibold">{{ $tierLabel }} {{ __('travelers') }}</span>
                                    <span class="text-right font-black text-emerald-800">{{ rtrim(rtrim(number_format((float) $tier['discount_percent'], 2, '.', ''), '0'), '.') }}%</span>
                                </div>
                            @endforeach
                            <p class="px-3 py-1.5 text-[10px] leading-snug text-emerald-900/80 border-t border-emerald-100">
                                {{ __('Applied automatically at checkout. Only paying travelers count toward the group size. Rules follow the package selected during booking.') }}
                            </p>
                        </div>
                        @endif
                    </div>

                    @if(!empty($tour->extras) && is_array($tour->extras) && count($tour->extras) > 0)
                        <div class="mb-5 p-3.5 bg-[#fcfaf5] border border-[#e8dfcf] rounded-xl text-xs space-y-2">
                            <div class="flex items-center justify-between font-bold text-stone-900 pb-1.5 border-b border-[#e8dfcf]">
                                <span class="flex items-center gap-1.5 text-amber-800 uppercase text-[10px] tracking-wider font-black">
                                    <svg class="w-3.5 h-3.5 text-[#b8920d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                    Optional Extras Available
                                </span>
                                <span class="text-[10px] bg-amber-100 text-amber-900 px-1.5 py-0.5 rounded font-black">{{ count($tour->extras) }}</span>
                            </div>
                            <div class="space-y-1.5">
                                @foreach($tour->extras as $eIdx => $ext)
                                    @php
                                        $exName = is_array($ext) ? ($ext['name'] ?? $ext['title'] ?? '') : $ext;
                                        $exPriceUsd = is_array($ext) ? (float)($ext['price'] ?? 0) : 0;
                                        $exDesc = is_array($ext) ? ($ext['description'] ?? '') : '';
                                        $exType = is_array($ext) ? ($ext['price_type'] ?? 'per_person') : 'per_person';
                                    @endphp
                                    @if($exName)
                                        <div class="flex items-start justify-between gap-3 p-2 rounded-lg border border-stone-200 bg-white text-stone-700">
                                            <div class="min-w-0">
                                                <p class="text-[11px] font-bold leading-tight">{{ $exName }}</p>
                                                @if($exDesc)
                                                    <p class="text-[10px] text-stone-500 leading-snug mt-0.5">{{ \Illuminate\Support\Str::limit($exDesc, 90) }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right shrink-0">
                                                <span class="text-xs font-black text-amber-800">+<span x-text="tierLabel({{ $exPriceUsd }})"></span></span>
                                                <span class="block text-[9px] font-bold uppercase tracking-wider text-stone-400">
                                                    {{ $exType === 'per_group' || $exType === 'per_booking' ? __('per group') : __('per person') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <p class="text-[9px] text-stone-500 mt-1 italic">{{ __('Optional extras are selected in Step 1 of the booking form, where adult and child prices are confirmed.') }}</p>
                        </div>
                    @endif

                    <a :href="bookHref" href="{{ route('booking.create', $tour->slug) }}{{ $defaultSelectedId ? '?tier='.urlencode($defaultSelectedId) : '' }}" class="btn-gold w-full block text-center py-4 rounded-2xl font-black text-sm uppercase tracking-wider shadow-md transition-all mb-6">
                        See dates & prices
                    </a>

                    <div class="space-y-3 pt-4 border-t border-stone-100 text-xs text-stone-600 font-medium">
                        <div class="flex items-start gap-2.5">
                            <span class="text-stone-700 font-bold text-sm shrink-0">💳</span>
                            <p class="leading-tight">
                                <strong>{{ __('Pay only :percent% today.', ['percent' => (int) \App\Models\Booking::DEPOSIT_PERCENTAGE]) }}</strong>
                                {{ __('The rest is due :days days before departure.', ['days' => \App\Models\Booking::BALANCE_DUE_DAYS_BEFORE_DEPARTURE]) }}
                            </p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-stone-700 font-bold text-sm shrink-0">🛡️</span>
                            <p class="leading-tight">
                                <strong>Transparent, upfront pricing</strong>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Plan Your Adventure Box --}}
                <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs space-y-3">
                    <p class="font-bold text-stone-900 text-xs uppercase tracking-wider mb-2">{{ __('Plan your adventure:') }}</p>

                    @if(!empty($tour->itinerary))
                        <button type="button" @click="$dispatch('open-brochure-modal')" class="w-full flex items-center gap-3 p-3.5 rounded-2xl bg-stone-50 hover:bg-stone-100 border border-stone-200 text-stone-800 text-xs font-bold transition-all">
                            <span class="text-amber-600 text-base">📥</span>
                            <span>{{ __('Download PDF Brochure') }}</span>
                        </button>
                    @endif

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('site_whatsapp', '255795482197')) }}?text=I'm interested in: {{ urlencode($tour->title) }}"
                       target="_blank"
                       class="w-full flex items-center gap-3 p-3.5 rounded-2xl bg-stone-50 hover:bg-stone-100 border border-stone-200 text-stone-800 text-xs font-bold transition-all">
                        <span class="text-emerald-600 text-base">💬</span>
                        <span>{{ __('Contact Operator') }}</span>
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>

<div id="lightbox" class="fixed inset-0 bg-black/95 z-[100] hidden items-center justify-center p-4" onclick="closeLightbox()">
    <img id="lightbox-img" src="" width="1200" height="800" alt="{{ __('Selected photo from') }} {{ $tour->getTranslation('title') }}" class="max-w-full max-h-full rounded-lg shadow-2xl" loading="lazy" decoding="async">
    <button type="button" aria-label="{{ __('Close photo viewer') }}" class="absolute top-6 right-6 text-white text-4xl font-light hover:text-gold-400 transition-colors" onclick="closeLightbox()">&times;</button>
</div>

{{-- Interactive Brochure Lead Capture Modal --}}
<div id="brochure-modal" data-recaptcha-site-key="{{ $captchaProvider === 'recaptcha' ? $captchaSiteKey : '' }}" x-data="{
    open: false,
    name: '',
    email: '',
    phone: '',
    country: '',
    website: '',
    language: '{{ app()->getLocale() === 'sw' ? 'sw' : 'en' }}',
    marketing_consent: false,
    loading: false,
    successMsg: '',
    errorMsg: '',
    captchaTokens() {
        const turnstileInput = document.querySelector('[name=cf-turnstile-response]');
        const turnstile = turnstileInput && turnstileInput.value ? turnstileInput.value : '';
        const recaptchaSiteKey = this.$root.dataset.recaptchaSiteKey;

        if (turnstile || !recaptchaSiteKey) {
            return Promise.resolve({ turnstile, recaptcha: '' });
        }

        const execute = () => new Promise((resolve) => {
            if (!window.grecaptcha || typeof window.grecaptcha.ready !== 'function') {
                resolve({ turnstile: '', recaptcha: '' });
                return;
            }

            window.grecaptcha.ready(() => {
                window.grecaptcha.execute(recaptchaSiteKey, { action: 'brochure_lead' })
                    .then((token) => resolve({ turnstile: '', recaptcha: token }))
                    .catch(() => resolve({ turnstile: '', recaptcha: '' }));
            });
        });

        if (window.twinaRecaptcha) {
            return window.twinaRecaptcha().then(execute).catch(() => ({ turnstile: '', recaptcha: '' }));
        }

        return execute();
    },
    async submitLead() {
        if (!this.name || !this.email || !this.language) {
            this.errorMsg = '{{ __('Please provide your name, email address and preferred language.') }}';
            return;
        }
        this.loading = true;
        this.errorMsg = '';
        this.successMsg = '';

        try {
            const captcha = await this.captchaTokens();
            const response = await fetch('{{ route('tours.brochure-lead', $tour->slug) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: this.name,
                    email: this.email,
                    phone: this.phone,
                    country: this.country,
                    website: this.website,
                    language: this.language,
                    marketing_consent: this.marketing_consent,
                    'cf-turnstile-response': captcha.turnstile,
                    'g-recaptcha-response': captcha.recaptcha
                })
            });
            const data = await response.json();
            this.loading = false;
            if (data.success) {
                this.successMsg = data.message;
                if (data.download_url) {
                    setTimeout(() => {
                        window.location.href = data.download_url;
                    }, 800);
                }
            } else {
                this.errorMsg = data.message || '{{ __('Failed to process request.') }}';
            }
        } catch (err) {
            this.loading = false;
            this.errorMsg = '{{ __('An error occurred. Please try again.') }}';
        }
    }
}"
@open-brochure-modal.window="open = true; window.twinaTurnstile && window.twinaTurnstile()"
x-show="open"
x-cloak
class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
aria-modal="true" role="dialog">
    <div @click.outside="open = false" class="bg-white rounded-3xl max-w-md w-full p-6 md:p-8 border border-stone-200 shadow-2xl relative text-left">
        <button type="button" @click="open = false" aria-label="{{ __('Close modal') }}" class="absolute top-4 right-4 text-stone-400 hover:text-stone-900 text-2xl font-bold">&times;</button>

        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center mx-auto mb-3 font-black text-xl">
                📄
            </div>
            <h3 class="font-display text-2xl font-black text-stone-900 leading-tight">{{ __('Download PDF Brochure') }}</h3>
            <p class="text-xs text-stone-500 mt-1 font-medium">{{ __('Get the complete day-by-day itinerary & pricing delivered instantly.') }}</p>
        </div>

        <template x-if="successMsg">
            <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span x-text="successMsg"></span>
            </div>
        </template>

        <template x-if="errorMsg">
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs font-bold flex items-center gap-2">
                <span>✕</span>
                <span x-text="errorMsg"></span>
            </div>
        </template>

        <form @submit.prevent="submitLead" class="space-y-4">
            {{-- Honeypot: hidden from people, tempting to bots. --}}
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                <label for="brochure-website">{{ __('Website') }}</label>
                <input id="brochure-website" type="text" x-model="website" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Full Name') }} *</label>
                <input type="text" x-model="name" required placeholder="{{ __('Your full name') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Email Address') }} *</label>
                <input type="email" x-model="email" required placeholder="{{ __('your@email.com') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Phone') }} <span class="font-medium normal-case text-stone-400">({{ __('optional') }})</span></label>
                    <input type="tel" x-model="phone" autocomplete="tel" placeholder="+255 ..." class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Country') }} <span class="font-medium normal-case text-stone-400">({{ __('optional') }})</span></label>
                    <input type="text" x-model="country" autocomplete="country-name" placeholder="{{ __('Your country') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">{{ __('Preferred Language') }} *</label>
                <select x-model="language" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="en">English (Official Brochure)</option>
                    <option value="sw">Kiswahili (Broshua ya Kiswahili)</option>
                </select>
            </div>

            @if($captchaProvider === 'turnstile' && $captchaSiteKey)
                <div class="cf-turnstile" data-sitekey="{{ $captchaSiteKey }}" data-theme="light"></div>
            @endif

            <div class="pt-2 border-t border-stone-100">
                <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-600">
                    <input type="checkbox" x-model="marketing_consent" class="w-4 h-4 text-amber-600 rounded border-stone-300 focus:ring-amber-500 mt-0.5">
                    <span class="leading-tight text-[11px]">{{ __('I would like to receive optional safari news and exclusive discounts from Twina Safaris.') }}</span>
                </label>
            </div>

            <p class="text-[10px] text-stone-400 leading-tight italic">
                {{ __('Your email address will be used to deliver the requested brochure and assist with your safari enquiry. We respect your privacy.') }}
            </p>

            <button type="submit" :disabled="loading" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black py-3.5 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all text-center hover:scale-105 disabled:opacity-50">
                <span x-show="!loading">{{ __('Download & Send to Email') }}</span>
                <span x-show="loading">{{ __('Processing Brochure...') }}</span>
            </button>
        </form>
    </div>
</div>

<div class="fixed bottom-0 left-0 right-0 p-4 bg-white/95 backdrop-blur-md border-t border-gray-100 lg:hidden z-50 shadow-2xl transform transition-transform"
     x-data="{ show: true, lastScroll: 0 }"
     x-show="show"
     @@scroll.window="show = (window.pageYOffset < lastScroll || window.pageYOffset < 100); lastScroll = window.pageYOffset">
    <div class="flex justify-between items-center gap-4 max-w-lg mx-auto">
        <div>
            <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ __('From') }}</p>
            <p id="mobile-tour-price" class="text-xl font-black text-gold-600 leading-none">{{ $defaultAccOption && (float) ($defaultAccOption['price'] ?? 0) > 0 ? \App\Helpers\Currency::format((float) $defaultAccOption['price']) : $tour->display_price_formatted }}</p>
        </div>
        <a id="mobile-book-link" href="{{ route('booking.create', $tour->slug) }}{{ $defaultSelectedId ? '?tier='.urlencode($defaultSelectedId) : '' }}" class="flex-1 btn-gold py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-lg">
            {{ __('Start Booking This Safari') }}
        </a>
    </div>
</div>
@endsection

@section('styles')
@if($mapStops->isNotEmpty())
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endif
@endsection

@section('scripts')
@if($captchaProvider === 'turnstile' && $captchaSiteKey)
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
@if($mapStops->isNotEmpty())
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stops = @js($mapStops->map(fn ($stop, $index) => [
        'number' => $index + 1,
        'title' => $stop->title,
        'description' => $stop->description,
        'day' => $stop->day_number,
        'type' => $stop->stop_type,
        'lat' => (float) $stop->latitude,
        'lng' => (float) $stop->longitude,
    ])->values());
    const mapElement = document.getElementById('tour-route-map');

    if (!mapElement || typeof L === 'undefined' || stops.length === 0) {
        return;
    }

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[character]));

    const map = L.map(mapElement, { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let markers = [];
    let routeLine = null;

    const render = (day) => {
        markers.forEach((marker) => map.removeLayer(marker));
        markers = [];

        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        const visible = day === 'all'
            ? stops
            : stops.filter((stop) => String(stop.day) === String(day));

        visible.forEach((stop) => {
            const icon = L.divIcon({
                className: '',
                html: `<div style="width:30px;height:30px;border-radius:9999px;background:#D4AF37;color:#0c0a09;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:12px;">${stop.number}</div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15],
            });

            const marker = L.marker([stop.lat, stop.lng], { icon }).addTo(map);
            const dayLabel = stop.day !== null ? `Day ${escapeHtml(stop.day)}` : 'Stop';
            marker.bindPopup(
                `<strong>${escapeHtml(stop.title)}</strong><br><span style="font-size:11px;color:#78716c;">${dayLabel}</span>`
                + (stop.description ? `<br><span style="font-size:12px;">${escapeHtml(stop.description)}</span>` : '')
            );
            markers.push(marker);
        });

        if (visible.length > 1) {
            routeLine = L.polyline(visible.map((stop) => [stop.lat, stop.lng]), {
                color: '#D4AF37',
                weight: 4,
                opacity: 0.9,
            }).addTo(map);
        }

        if (visible.length > 0) {
            map.fitBounds(L.latLngBounds(visible.map((stop) => [stop.lat, stop.lng])), {
                padding: [40, 40],
                maxZoom: 12,
            });
        }
    };

    render('all');

    document.querySelectorAll('.tour-map-filter').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.tour-map-filter').forEach((item) => {
                item.classList.remove('bg-amber-500', 'text-stone-950');
                item.classList.add('bg-stone-100', 'text-stone-600');
            });
            button.classList.remove('bg-stone-100', 'text-stone-600');
            button.classList.add('bg-amber-500', 'text-stone-950');
            render(button.dataset.day);
        });
    });
});
</script>
@endif
<script>
function openLightbox(src) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    lb.classList.remove('hidden');
    lb.classList.add('flex');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
    document.body.style.overflow = '';
}
</script>
@endsection
