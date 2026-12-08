@extends('public.layouts.app')
@section('title', 'Tanzania Safari Packages & Prices | Twina Safaris')
@section('meta_description', 'Browse Tanzania safari packages for Serengeti, Ngorongoro and Tarangire. Compare listed prices, day-by-day routes, inclusions and expert local guide support.')

@php
    $packageFaqs = [
        [
            'question' => 'How many days do I need for a Tanzania safari?',
            'answer' => 'Three days works for a short Serengeti and Ngorongoro trip, five days gives a more relaxed northern circuit, and seven or more days allows a slower pace with more parks.',
        ],
        [
            'question' => 'Are park fees included in Tanzania safari packages?',
            'answer' => 'It depends on the itinerary. Check the inclusion list on each tour page and ask for current park or conservation fee information before comparing prices.',
        ],
        [
            'question' => 'Can I combine a safari with Kilimanjaro or Zanzibar?',
            'answer' => 'Yes. Many travellers trek Kilimanjaro first, go on safari, then finish on Zanzibar. Ask for flight days and rest days to be built into the itinerary.',
        ],
        [
            'question' => 'What is usually included in a safari package?',
            'answer' => 'Most packages include a guided vehicle, driver-guide, accommodation and meals as listed. Flights, visas, insurance, optional activities and personal costs are commonly excluded.',
        ],
        [
            'question' => 'Can I customise a published itinerary?',
            'answer' => 'Yes. Use the custom safari request form to change parks, accommodation, dates, group size and pace.',
        ],
    ];

    $packageFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($packageFaqs)->map(fn (array $faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
        ])->values()->all(),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('Safari Packages'), 'item' => route('tours.index')],
        ],
    ];

    $itemListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => __('Tanzania Safari Packages'),
        'url' => route('tours.index'),
        'itemListElement' => collect($tours->items())->map(fn ($tour, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => trim(strip_tags((string) ($tour->translate('title') ?: $tour->title ?: ''))),
            'url' => route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']),
        ])->values()->all(),
    ];
@endphp

@section('schema')
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($packageFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($itemListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
<div class="relative pt-32 pb-16 bg-safari-dark">
    <div class="absolute inset-0 z-0">
        <img src="{{ \App\Helpers\AssetHelper::getBannerUrl('safari_highlights') }}" width="1920" height="600" class="w-full h-full object-cover opacity-20" alt="{{ __('Tanzania safari packages background') }}" loading="eager" decoding="async">
    </div>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-800 via-amber-900/20 to-slate-800 opacity-60"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 text-center">
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap justify-center items-center gap-2 text-xs text-stone-300 mb-4 font-medium">
            <a href="{{ route('home') }}" class="hover:text-gold-400 transition-colors">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-bold" aria-current="page">{{ __('Safari Packages') }}</span>
        </nav>
        <span class="text-gold-400 text-sm uppercase tracking-widest font-semibold">{{ __('Explore Africa') }}</span>
        <h1 class="font-display text-4xl md:text-6xl text-white font-bold mt-3">{{ __('Tanzania Safari Packages & Prices') }}</h1>
        <p class="text-gray-300 max-w-2xl mx-auto mt-4">
            {{ __('Compare routes, durations and inclusions for Serengeti, Ngorongoro, Tarangire and Kilimanjaro journeys, then ask for a tailored itinerary.') }}
        </p>
    </div>
</div>

<section class="bg-white border-b border-stone-200/80 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-2xl md:text-3xl font-bold text-stone-900 mb-3">Choose your safari with the full picture</h2>
        <p class="text-stone-600 max-w-4xl leading-relaxed mb-6 text-sm md:text-base">
            A Tanzania safari package should show the route, number of days, accommodation style, vehicle, guide and exactly what is included in the price. Use the filters below to browse current itineraries, or start with the planning guides if you are still deciding when and where to go.
        </p>
        <div class="grid sm:grid-cols-3 gap-4 text-xs md:text-sm">
            <a href="{{ route('guides.safari-cost') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">Understand safari costs</h3>
                <p class="text-stone-600 text-xs">See what drives price by season, group size, park fees and accommodation.</p>
            </a>
            <a href="{{ route('guides.best-time') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">Pick the right season</h3>
                <p class="text-stone-600 text-xs">Compare dry season, calving season, migration timing and green-season value.</p>
            </a>
            <a href="{{ route('custom-safari.create') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">Build your own itinerary</h3>
                <p class="text-stone-600 text-xs">Tell us your dates, parks, pace and budget for a tailor-made plan.</p>
            </a>
        </div>
    </div>
</section>

<div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-8">
    {{-- 2-Column Main Layout: Left Sidebar + Right Wide Tour Grid --}}
    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- Left Column: Filter Sidebar (Fixed 256px Width) --}}
        <aside class="w-full lg:w-64 shrink-0">
            {{-- Day Trips Direct Banner --}}
            <a href="{{ route('day-trips.index') }}" class="block p-4 rounded-2xl bg-amber-50 border-2 border-amber-300 hover:border-amber-500 transition-all mb-5 group shadow-xs">
                <div>
                    <h4 class="font-bold text-stone-900 text-xs uppercase tracking-wider group-hover:text-amber-800 transition-colors">{{ __('Looking for Day Trips?') }}</h4>
                    <p class="text-[11px] text-stone-600 leading-tight mt-0.5">{{ __('Browse 1-day hikes, waterfall tours & town excursions →') }}</p>
                </div>
            </a>

            <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm p-6 sticky top-24">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-stone-900 text-base">{{ __('Filter Tours') }}</h3>
                    <a href="{{ route('tours.index') }}" class="inline-flex min-h-[44px] items-center text-xs font-bold text-amber-800 hover:underline">{{ __('Clear All') }}</a>
                </div>

                <form method="GET" action="{{ route('tours.index') }}" id="filter-form" class="space-y-5 text-xs">
                    <div>
                        <label for="tour-search" class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Search') }}</label>
                        <input id="tour-search" type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search tours...') }}"
                               class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 font-semibold text-stone-800 focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label id="tour-type-label" class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Tour Type') }}</label>
                        <div role="radiogroup" aria-labelledby="tour-type-label" class="space-y-2 max-h-48 overflow-y-auto pr-1">
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="category" aria-label="{{ $cat->name }}" value="{{ $cat->id }}"
                                       {{ (request('category') == $cat->id || request('tour_type') == $cat->slug) ? 'checked' : '' }}
                                       onchange="this.form.submit()" class="text-amber-600 focus:ring-amber-500">
                                <span class="text-stone-700 font-medium group-hover:text-amber-800 transition-colors">{{ __($cat->name) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Destination') }}</label>
                        <select name="destination" aria-label="{{ __('Filter by destination') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 font-semibold text-stone-800 focus:outline-none focus:border-amber-500">
                            <option value="">{{ __('All Destinations') }}</option>
                            @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ (request('destination') == $dest->id || request('tour_type') == $dest->slug) ? 'selected' : '' }}>
                                {{ $dest->translate('name') }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Duration') }}</label>
                        <select name="duration" aria-label="{{ __('Filter by duration') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 font-semibold text-stone-800 focus:outline-none focus:border-amber-500">
                            <option value="">{{ __('Any Duration') }}</option>
                            @foreach(['1-3'=>'1-3 Days','4-7'=>'4-7 Days','8-14'=>'8-14 Days','15+'=>'15+ Days'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('duration') === $val ? 'selected' : '' }}>{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Difficulty') }}</label>
                        <select name="difficulty" aria-label="{{ __('Filter by difficulty') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 font-semibold text-stone-800 focus:outline-none focus:border-amber-500">
                            <option value="">{{ __('Any Level') }}</option>
                            <option value="easy" {{ request('difficulty')==='easy'?'selected':'' }}>{{ __('Easy') }}</option>
                            <option value="moderate" {{ request('difficulty')==='moderate'?'selected':'' }}>{{ __('Moderate') }}</option>
                            <option value="challenging" {{ request('difficulty')==='challenging'?'selected':'' }}>{{ __('Challenging') }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-2">{{ __('Sort By') }}</label>
                        <select name="sort" aria-label="{{ __('Sort tours') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 font-semibold text-stone-800 focus:outline-none focus:border-amber-500">
                            <option value="featured" {{ request('sort','featured')==='featured'?'selected':'' }}>{{ __('Featured First') }}</option>
                            <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>{{ __('Price: High to Low') }}</option>
                            <option value="duration" {{ request('sort')==='duration'?'selected':'' }}>{{ __('Shortest First') }}</option>
                            <option value="newest" {{ request('sort')==='newest'?'selected':'' }}>{{ __('Newest') }}</option>
                        </select>
                    </div>
                </form>
            </div>
        </aside>

        {{-- Right Column: Tour Cards (Takes Full Remaining Wide Width) --}}
        <div class="flex-1 w-full min-w-0 space-y-4">

            {{-- Exact TourCard CSS Grid Styles to guarantee 100% pixel-perfect layout across all browsers --}}
            <style>
                .tour-card-item {
                    display: grid;
                    grid-template-columns: 172px minmax(0, 1fr) 155px;
                    gap: 18px;
                    align-items: start;
                    padding: 14px;
                    width: 100%;
                    min-width: 0;
                    background-color: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 18px;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
                    margin-bottom: 14px;
                }
                }

                .tour-card-media {
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                    width: 172px;
                    min-width: 172px;
                    max-width: 172px;
                }

                .tour-card-photo-wrap {
                    position: relative;
                    width: 172px;
                    height: 127px;
                    border-radius: 12px;
                    overflow: hidden;
                    background-color: #0f172a;
                    flex-shrink: 0;
                }

                .tour-card-photo {
                    width: 172px;
                    height: 127px;
                    object-fit: cover;
                    display: block;
                }

                .tour-card-map-wrap {
                    position: relative;
                    width: 172px;
                    height: 90px;
                    border-radius: 12px;
                    overflow: hidden;
                    background-color: #f1f5f9;
                    border: 1px solid #e2e8f0;
                    flex-shrink: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .tour-card-info {
                    min-width: 0;
                    width: 100%;
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                }

                .tour-card-pricing {
                    width: 150px;
                    min-width: 150px;
                    max-width: 150px;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    height: 100%;
                    min-height: 210px;
                    text-align: right;
                    border-left: 1px solid #f1f5f9;
                    padding-left: 12px;
                }

                @media (min-width: 768px) and (max-width: 1023px) {
                    .tour-card-item {
                        grid-template-columns: 172px minmax(0, 1fr);
                        gap: 14px;
                    }

                    .tour-card-pricing {
                        grid-column: span 2;
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                        border-left: none;
                        border-top: 1px solid #f1f5f9;
                        padding-left: 0;
                        padding-top: 10px;
                        flex-direction: row;
                        align-items: center;
                        justify-content: space-between;
                        text-align: left;
                        min-height: auto;
                    }
                }

                @media (max-width: 767px) {
                    .tour-card-item {
                        display: flex;
                        flex-direction: column;
                        gap: 12px;
                        padding: 12px;
                    }

                    .tour-card-media {
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                    }

                    .tour-card-photo-wrap {
                        width: 100%;
                        height: 200px;
                    }

                    .tour-card-photo {
                        width: 100%;
                        height: 200px;
                    }

                    .tour-card-map-wrap {
                        width: 100%;
                        height: 120px;
                    }

                    .tour-card-pricing {
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                        border-left: none;
                        border-top: 1px solid #f1f5f9;
                        padding-left: 0;
                        padding-top: 12px;
                        text-align: left;
                        min-height: auto;
                    }
                }
            </style>

            @forelse($tours as $tour)
                @php
                    $rawTitle = $tour->translate('title') ?: $tour->title;
                    $titleStr = \App\Helpers\AssetHelper::asString($rawTitle);

                    $rawDesc = $tour->translate('short_description') ?: $tour->short_description;
                    $descStr = \App\Helpers\AssetHelper::asString($rawDesc);
                    $destName = $tour->destination?->name ?? 'Tarangire, Serengeti, Ngorongoro';

                    $destArray = is_array($tour->destinations) && count($tour->destinations) > 0
                        ? $tour->destinations
                        : explode(',', $destName);
                    $firstDest = trim($destArray[0] ?? 'Tarangire National Park');
                    $secondDest = isset($destArray[1]) ? trim($destArray[1]) : 'Serengeti National Park';
                    $moreCount = count($destArray) > 2 ? count($destArray) - 2 : 0;

                    $startEnd = ($tour->departure_location ?? 'Arusha') . ' / ' . ($tour->return_location ?? 'Moshi');
                    $languages = is_array($tour->languages_offered) && count($tour->languages_offered) > 0
                        ? implode(', ', array_slice($tour->languages_offered, 0, 2)) . (count($tour->languages_offered) > 2 ? ' +'.(count($tour->languages_offered)-2).' more' : '')
                        : 'English, Swahili';
                    $tourTypeLabel = ucfirst($tour->item_type ?? 'Safari');
                @endphp

                {{-- TourCard Item --}}
                <div class="tour-card-item group">

                    {{-- COLUMN 1: LEFT MEDIA (172px Fixed Width, 2 Vertical Panels) --}}
                    <div class="tour-card-media">
                        {{-- Panel 1: Main Tour Photo (172px x 127px) --}}
                        <div class="tour-card-photo-wrap">
                            <img src="{{ $tour->featured_image_url }}"
                                 width="172" height="127"
                                 alt="{{ $titleStr }}"
                                 class="tour-card-photo group-hover:scale-105 transition-transform duration-500 ease-out"
                                 loading="lazy" decoding="async">

                            {{-- Heart Overlay Button --}}
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 z-10 w-7 h-7 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-stone-700 hover:text-rose-500 shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.684a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>

                        {{-- Panel 2: Route Map Preview (172px x 90px) --}}
                        <div class="tour-card-map-wrap">
                            @if(!empty($tour->map_location) && str_contains($tour->map_location, 'iframe'))
                                <div class="w-full h-full opacity-60 pointer-events-none scale-125 transform">
                                    {!! $tour->map_location !!}
                                </div>
                            @else
                                <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=400&q=60" class="w-full h-full object-cover opacity-50 pointer-events-none" alt="Route Map">
                            @endif

                            {{-- View Map Control Overlay --}}
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}#route-map" class="absolute z-10 px-2 py-0.5 bg-white/95 backdrop-blur-md rounded-full shadow-sm border border-stone-200 text-stone-800 text-[10px] font-bold flex items-center gap-1 hover:bg-stone-900 hover:text-white transition-colors">
                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                <span>{{ __('View Map') }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- COLUMN 2: MIDDLE TOUR INFORMATION --}}
                    <div class="tour-card-info">
                        {{-- Light Grey Category Badge --}}
                        <div>
                            <span class="inline-block px-2 py-0.5 bg-stone-100 text-stone-600 text-[10px] font-bold rounded-md uppercase tracking-wider">
                                {{ $tourTypeLabel }}
                            </span>
                        </div>

                        {{-- Tour Title (15-16px Bold) --}}
                        <h3 class="font-display font-bold text-stone-900 text-base leading-snug group-hover:text-amber-800 transition-colors">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}">
                                {{ $titleStr }}
                            </a>
                        </h3>

                        {{-- Compact Aligned Rows (Label: 10-11px, Value: 10-11px) --}}
                        <div class="space-y-1 text-[11px] text-stone-700 font-medium pt-1">
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Duration') }}</span>
                                <span class="font-bold text-stone-900">{{ $tour->duration_text }}</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Destinations') }}</span>
                                <span class="text-stone-800 leading-tight">
                                    {{ $firstDest }}, {{ $secondDest }}@if($moreCount > 0), <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}" class="text-cyan-700 font-bold hover:underline">+{{ $moreCount }} more</a>@endif
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Starts / Ends in') }}</span>
                                <span class="text-stone-800">{{ $startEnd }}</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Age range') }}</span>
                                <span class="text-stone-800">{{ ($tour->min_age ?? 5) }} {{ __('to') }} {{ ($tour->max_age ?? 85) }} {{ __('years') }}</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Regions') }}</span>
                                <span class="text-stone-800">Northern Circuit Tanzania</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Operator') }}</span>
                                <span class="font-bold text-amber-800">Twina Safaris</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="w-24 text-stone-500 font-bold shrink-0">{{ __('Operated in') }}</span>
                                <span class="text-stone-800">{{ $languages }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- COLUMN 3: RIGHT PRICING AND ACTIONS (150px Width) --}}
                    <div class="tour-card-pricing">
                        {{-- Price Block (No "Sign up to unlock savings") --}}
                        <div class="space-y-0.5 w-full">
                            <span class="text-[10px] text-stone-500 font-bold uppercase block">{{ __('From') }}</span>
                            <div class="text-lg font-black text-stone-900 leading-tight">
                                US<span class="text-amber-800">${{ number_format($tour->price ?? 1000) }}</span>
                                <span class="text-[10px] font-normal text-stone-500 block">{{ __('per person') }}</span>
                            </div>
                            <span class="text-[10px] text-stone-400 block pt-0.5">{{ __('Price based on Base price') }}</span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="w-full space-y-1.5 pt-3">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}"
                               class="block w-full py-2 px-3 bg-[#0e7490] hover:bg-[#0891b2] text-white font-bold text-xs text-center rounded-full shadow-xs transition-all">
                                {{ __('View Tour') }}
                            </a>
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}#brochure"
                               class="block w-full py-1.5 px-3 bg-sky-50 hover:bg-sky-100 text-sky-800 font-bold text-[11px] text-center rounded-full border border-sky-200 transition-colors">
                                {{ __('Download Brochure') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                    @php($searchTerm = \App\Helpers\AssetHelper::asString(request('search')))
                    <div class="col-span-full text-center py-20 bg-stone-50 rounded-3xl border border-stone-200" role="status" aria-live="polite" aria-atomic="true">
                        <div class="text-6xl mb-3" aria-hidden="true">🦁</div>
                        <h3 class="font-display text-xl text-stone-800 font-bold mb-1">{{ __('No Tours Found') }}</h3>
                        @if($searchTerm !== '')
                            <p class="text-stone-700 text-sm mb-2">
                                {{ __('We could not find a tour matching') }} <strong class="text-amber-800">"{{ $searchTerm }}"</strong>.
                            </p>
                        @endif
                        <p class="text-stone-600 text-xs mb-5 max-w-lg mx-auto">
                            {{ __('Try a different search term or remove a filter. You can also browse every tour, or tell us what you have in mind and we will plan a custom trip for you.') }}
                        </p>
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            <a href="{{ route('tours.index') }}" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider">{{ __('Clear Filters') }}</a>
                            <a href="{{ route('tours.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-xl border border-stone-300 text-stone-800 text-xs font-bold uppercase tracking-wider hover:border-amber-700 hover:text-amber-900 transition-colors">{{ __('Browse All Tours') }}</a>
                            <a href="{{ route('trip-plan.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-xl border border-stone-300 text-stone-800 text-xs font-bold uppercase tracking-wider hover:border-amber-700 hover:text-amber-900 transition-colors">{{ __('Plan a Custom Trip') }}</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($tours->hasPages())
            <div class="mt-10">
                {{ $tours->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Safari Package Questions (FAQ) Section - FULL WIDTH STACKED BELOW FLEX ROW --}}
    <section class="mt-20 pt-12 border-t border-stone-200">
        <div class="text-center mb-8">
            <span class="text-amber-800 text-xs font-black uppercase tracking-widest block mb-1">TRAVELER FAQ</span>
            <h2 class="font-display text-2xl md:text-3xl font-bold text-stone-900">Safari package questions</h2>
            <div class="w-12 h-1 bg-amber-500 rounded-full mx-auto mt-2"></div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 max-w-5xl mx-auto">
            @foreach($packageFaqs as $faq)
            <details class="group bg-white border border-stone-200 rounded-2xl shadow-xs overflow-hidden">
                <summary class="cursor-pointer list-none p-5 font-bold text-stone-900 text-xs sm:text-sm flex items-start justify-between gap-3 bg-stone-50/50 group-open:bg-amber-50/30">
                    <span>{{ $faq['question'] }}</span>
                    <span class="text-amber-800 font-black text-lg leading-none shrink-0" aria-hidden="true">+</span>
                </summary>
                <div class="px-5 pb-5 text-stone-600 text-xs sm:text-sm leading-relaxed border-t border-stone-100 pt-3 bg-white">{{ $faq['answer'] }}</div>
            </details>
            @endforeach
        </div>
    </section>
</div>
@endsection
