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
        <h2 class="font-display text-2xl md:text-3xl font-bold text-stone-900 mb-3">{{ __('Choose your safari with the full picture') }}</h2>
        <p class="text-stone-600 max-w-4xl leading-relaxed mb-6 text-sm md:text-base">
            {{ __('A Tanzania safari package should show the route, number of days, accommodation style, vehicle, guide and exactly what is included in the price. Use the filters below to browse current itineraries, or start with the planning guides if you are still deciding when and where to go.') }}
        </p>
        <div class="grid sm:grid-cols-3 gap-4 text-xs md:text-sm">
            <a href="{{ route('guides.safari-cost') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">{{ __('Understand safari costs') }}</h3>
                <p class="text-stone-600 text-xs">{{ __('See what drives price by season, group size, park fees and accommodation.') }}</p>
            </a>
            <a href="{{ route('guides.best-time') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">{{ __('Pick the right season') }}</h3>
                <p class="text-stone-600 text-xs">{{ __('Compare dry season, calving season, migration timing and green-season value.') }}</p>
            </a>
            <a href="{{ route('custom-safari.create') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1">{{ __('Build your own itinerary') }}</h3>
                <p class="text-stone-600 text-xs">{{ __('Tell us your dates, parks, pace and budget for a tailor-made plan.') }}</p>
            </a>
        </div>
    </div>
</section>

<div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-8">
    {{-- 2-Column Main Layout: Left Sidebar + Right Wide Tour Grid --}}
    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- Left Column: Filter Sidebar --}}
        <aside class="w-full lg:w-72 shrink-0">
            {{-- Day Trips Direct Banner --}}
            <a href="{{ route('day-trips.index') }}" class="block p-4 rounded-2xl bg-amber-50 border-2 border-amber-300 hover:border-amber-500 transition-all mb-5 group shadow-xs">
                <div>
                    <h4 class="font-bold text-stone-900 text-xs uppercase tracking-wider group-hover:text-amber-800 transition-colors">{{ __('Looking for Day Trips?') }}</h4>
                    <p class="text-[11px] text-stone-600 leading-tight mt-0.5">{{ __('Browse 1-day hikes, waterfall tours & town excursions →') }}</p>
                </div>
            </a>

            <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm p-5 sticky top-24 space-y-6" x-data="{
                adults: {{ (int) request('adults', 2) }},
                children: {{ (int) request('children', 0) }},
                dateMode: '{{ request('date_mode', 'month') }}',
                selectedMonth: '{{ request('month', '') }}'
            }">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h3 class="font-bold text-stone-900 text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>{{ __('Filter Tours') }}</span>
                    </h3>
                    <a href="{{ route('tours.index') }}" class="text-xs font-bold text-amber-800 hover:underline">{{ __('Clear All') }}</a>
                </div>

                <form method="GET" action="{{ route('tours.index') }}" id="filter-form" class="space-y-5 text-xs">

                    {{-- Travellers Counter Section --}}
                    <div class="border-b border-stone-100 pb-5">
                        <label class="block font-bold text-stone-800 uppercase tracking-wider text-[11px] mb-3">{{ __('Who is traveling?') }}</label>
                        <div class="space-y-3 bg-stone-50/70 p-3.5 rounded-2xl border border-stone-200/70">
                            {{-- Adults --}}
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-stone-900 block text-xs">{{ __('Adults') }}</span>
                                    <span class="text-[10px] text-stone-500">{{ __('Ages 18 or above') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="if (adults > 1) adults--" class="w-7 h-7 rounded-full bg-white border border-stone-300 text-stone-700 font-bold flex items-center justify-center shadow-2xs hover:bg-stone-100 transition-colors">-</button>
                                    <span x-text="adults" class="w-5 text-center font-bold text-stone-900 text-xs"></span>
                                    <button type="button" @click="adults++" class="w-7 h-7 rounded-full bg-white border border-stone-300 text-stone-700 font-bold flex items-center justify-center shadow-2xs hover:bg-stone-100 transition-colors">+</button>
                                    <input type="hidden" name="adults" :value="adults">
                                </div>
                            </div>
                            {{-- Children --}}
                            <div class="flex items-center justify-between border-t border-stone-200/50 pt-2.5">
                                <div>
                                    <span class="font-bold text-stone-900 block text-xs">{{ __('Children') }}</span>
                                    <span class="text-[10px] text-stone-500">{{ __('Under 18') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="if (children > 0) children--" class="w-7 h-7 rounded-full bg-white border border-stone-300 text-stone-700 font-bold flex items-center justify-center shadow-2xs hover:bg-stone-100 transition-colors">-</button>
                                    <span x-text="children" class="w-5 text-center font-bold text-stone-900 text-xs"></span>
                                    <button type="button" @click="children++" class="w-7 h-7 rounded-full bg-white border border-stone-300 text-stone-700 font-bold flex items-center justify-center shadow-2xs hover:bg-stone-100 transition-colors">+</button>
                                    <input type="hidden" name="children" :value="children">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Departure Date / Month Picker Section --}}
                    <div class="border-b border-stone-100 pb-5">
                        <label class="block font-bold text-stone-800 uppercase tracking-wider text-[11px] mb-2.5">{{ __('Departure date') }}</label>

                        <div class="flex bg-stone-100 p-1 rounded-xl mb-3">
                            <button type="button" @click="dateMode = 'month'" :class="dateMode === 'month' ? 'bg-white shadow-2xs text-stone-900 font-bold' : 'text-stone-500'" class="flex-1 py-1.5 rounded-lg text-[11px] transition-all text-center">Month</button>
                            <button type="button" @click="dateMode = 'exact'" :class="dateMode === 'exact' ? 'bg-white shadow-2xs text-stone-900 font-bold' : 'text-stone-500'" class="flex-1 py-1.5 rounded-lg text-[11px] transition-all text-center">Departure date</button>
                        </div>

                        {{-- Month Selector Grid --}}
                        <div x-show="dateMode === 'month'" class="space-y-2">
                            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block text-center mb-1">2026 / 2027</span>
                            <div class="grid grid-cols-3 gap-1.5">
                                @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $m)
                                    <button type="button"
                                            @click="selectedMonth = (selectedMonth === '{{ $m }}' ? '' : '{{ $m }}')"
                                            :class="selectedMonth === '{{ $m }}' ? 'bg-amber-600 text-white font-bold border-amber-600 shadow-2xs' : 'bg-stone-50 text-stone-700 border-stone-200 hover:bg-stone-100'"
                                            class="py-2 text-[11px] border rounded-xl text-center transition-all">
                                        {{ $m }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="hidden" name="month" :value="selectedMonth">
                        </div>

                        {{-- Exact Date Input --}}
                        <div x-show="dateMode === 'exact'" x-cloak class="pt-1">
                            <input type="date" name="departure_date" value="{{ request('departure_date') }}" class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-xs font-semibold text-stone-800">
                        </div>
                    </div>

                    {{-- Search Input --}}
                    <div>
                        <label for="tour-search" class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Search') }}</label>
                        <input id="tour-search" type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search tours...') }}"
                               class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2 font-semibold text-stone-800 focus:outline-none focus:border-amber-500 text-xs">
                    </div>

                    {{-- Destination --}}
                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Destination') }}</label>
                        <select name="destination" aria-label="{{ __('Filter by destination') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 font-semibold text-stone-800 focus:outline-none focus:border-amber-500 text-xs">
                            <option value="">{{ __('All Destinations') }}</option>
                            @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ (request('destination') == $dest->id || request('tour_type') == $dest->slug) ? 'selected' : '' }}>
                                {{ $dest->translate('name') }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category / Tour Type --}}
                    <div>
                        <label id="tour-type-label" class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Tour Type') }}</label>
                        <div role="radiogroup" aria-labelledby="tour-type-label" class="space-y-1.5 max-h-40 overflow-y-auto pr-1">
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" aria-label="{{ $cat->name }}" value="{{ $cat->id }}"
                                       {{ (request('category') == $cat->id || request('tour_type') == $cat->slug) ? 'checked' : '' }}
                                       onchange="this.form.submit()" class="text-amber-600 focus:ring-amber-500">
                                <span class="text-stone-700 font-medium text-xs group-hover:text-amber-800 transition-colors">{{ __($cat->name) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Duration --}}
                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Duration') }}</label>
                        <select name="duration" aria-label="{{ __('Filter by duration') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 font-semibold text-stone-800 focus:outline-none focus:border-amber-500 text-xs">
                            <option value="">{{ __('Any Duration') }}</option>
                            @foreach(['1-3'=>'1-3 Days','4-7'=>'4-7 Days','8-14'=>'8-14 Days','15+'=>'15+ Days'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('duration') === $val ? 'selected' : '' }}>{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Difficulty --}}
                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Difficulty') }}</label>
                        <select name="difficulty" aria-label="{{ __('Filter by difficulty') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 font-semibold text-stone-800 focus:outline-none focus:border-amber-500 text-xs">
                            <option value="">{{ __('Any Level') }}</option>
                            <option value="easy" {{ request('difficulty')==='easy'?'selected':'' }}>{{ __('Easy') }}</option>
                            <option value="moderate" {{ request('difficulty')==='moderate'?'selected':'' }}>{{ __('Moderate') }}</option>
                            <option value="challenging" {{ request('difficulty')==='challenging'?'selected':'' }}>{{ __('Challenging') }}</option>
                        </select>
                    </div>

                    {{-- Sort --}}
                    <div>
                        <label class="block font-bold text-stone-500 uppercase tracking-wider mb-1.5 text-[10px]">{{ __('Sort By') }}</label>
                        <select name="sort" aria-label="{{ __('Sort tours') }}" onchange="this.form.submit()"
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 font-semibold text-stone-800 focus:outline-none focus:border-amber-500 text-xs">
                            <option value="featured" {{ request('sort','featured')==='featured'?'selected':'' }}>{{ __('Featured First') }}</option>
                            <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>{{ __('Price: High to Low') }}</option>
                            <option value="duration" {{ request('sort')==='duration'?'selected':'' }}>{{ __('Shortest First') }}</option>
                            <option value="newest" {{ request('sort')==='newest'?'selected':'' }}>{{ __('Newest') }}</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-[#08221a] hover:bg-[#05140f] text-white font-bold text-xs uppercase tracking-wider rounded-2xl shadow-xs transition-all">
                        {{ __('Apply Filters') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Right Column: Tour Listing Cards --}}
        <div class="flex-1 w-full min-w-0 space-y-4">

            {{-- Custom CSS Grid for 100% pixel-perfect matching of the tour card design --}}
            <style>
                .tour-card-item {
                    display: grid;
                    grid-template-columns: 180px minmax(0, 1fr) 170px;
                    gap: 18px;
                    align-items: start;
                    padding: 16px;
                    width: 100%;
                    min-width: 0;
                    background-color: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 24px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
                    transition: all 0.25s ease-in-out;
                }

                .tour-card-item:hover {
                    border-color: #cbd5e1;
                    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
                }

                .tour-card-media {
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                    width: 180px;
                    min-width: 180px;
                    max-width: 180px;
                }

                .tour-card-photo-wrap {
                    position: relative;
                    width: 180px;
                    height: 135px;
                    border-radius: 16px;
                    overflow: hidden;
                    background-color: #0f172a;
                    flex-shrink: 0;
                }

                .tour-card-photo {
                    width: 180px;
                    height: 135px;
                    object-fit: cover;
                    display: block;
                }

                .tour-card-map-wrap {
                    position: relative;
                    width: 180px;
                    height: 92px;
                    border-radius: 16px;
                    overflow: hidden;
                    background-color: #f8fafc;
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
                    width: 170px;
                    min-width: 170px;
                    max-width: 170px;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    height: 100%;
                    min-height: 220px;
                    text-align: right;
                    border-left: 1px solid #f1f5f9;
                    padding-left: 14px;
                }

                @media (min-width: 768px) and (max-width: 1023px) {
                    .tour-card-item {
                        grid-template-columns: 180px minmax(0, 1fr);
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
                        padding-top: 12px;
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
                        gap: 14px;
                        padding: 14px;
                    }

                    .tour-card-media {
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                    }

                    .tour-card-photo-wrap {
                        width: 100%;
                        height: 210px;
                    }

                    .tour-card-photo {
                        width: 100%;
                        height: 210px;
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
                        padding-top: 14px;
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
                        : array_map('trim', explode(',', $destName));

                    $firstDest = $destArray[0] ?? 'Serengeti National Park';
                    $secondDest = $destArray[1] ?? 'Ngorongoro Crater';
                    $moreCount = count($destArray) > 2 ? count($destArray) - 2 : 0;

                    $startEnd = ($tour->departure_location ?? 'Arusha') . ' / ' . ($tour->return_location ?? 'Moshi');
                    $languages = is_array($tour->languages_offered) && count($tour->languages_offered) > 0
                        ? implode(', ', array_slice($tour->languages_offered, 0, 2)) . (count($tour->languages_offered) > 2 ? ' +'.(count($tour->languages_offered)-2).' more' : '')
                        : 'English, Swahili';

                    $tourTypeLabel = ucfirst($tour->category?->name ?? $tour->item_type ?? 'Safari Tour');
                    $avgRating = $tour->average_rating;
                    $revCount = $tour->review_count;

                    $hasApprovedReview = $revCount > 0 && $tour->relationLoaded('reviews') && $tour->reviews->isNotEmpty();
                    $latestReview = $hasApprovedReview ? $tour->reviews->first() : null;
                @endphp

                {{-- Tour Listing Card --}}
                <div class="tour-card-item group">

                    {{-- COLUMN 1: LEFT MEDIA --}}
                    <div class="tour-card-media">
                        {{-- Main Image --}}
                        <div class="tour-card-photo-wrap">
                            <img src="{{ $tour->featured_image_url }}"
                                 width="180" height="135"
                                 alt="{{ $titleStr }}"
                                 class="tour-card-photo group-hover:scale-105 transition-transform duration-500 ease-out"
                                 loading="lazy" decoding="async">

                            {{-- Heart / Wishlist Button --}}
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2.5 right-2.5 z-10 w-7 h-7 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-stone-700 hover:text-rose-500 shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.684a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>

                        {{-- Map Preview --}}
                        <div class="tour-card-map-wrap">
                            @if(!empty($tour->map_location) && str_contains($tour->map_location, 'iframe'))
                                <div class="w-full h-full opacity-60 pointer-events-none scale-125 transform">
                                    {!! $tour->map_location !!}
                                </div>
                            @else
                                <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=400&q=60" class="w-full h-full object-cover opacity-50 pointer-events-none" alt="Route Map">
                            @endif

                            {{-- View Map Badge --}}
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}#route-map" class="absolute z-10 px-2.5 py-1 bg-white/95 backdrop-blur-md rounded-full shadow-xs border border-stone-200 text-stone-800 text-[10px] font-bold flex items-center gap-1 hover:bg-stone-900 transition-colors">
                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                <span>{{ __('View Map') }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- COLUMN 2: MIDDLE DETAILS --}}
                    <div class="tour-card-info">
                        {{-- Badges Header --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($tour->is_bestseller || $tour->is_featured)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-sky-50 text-sky-800 border border-sky-200 text-[10px] font-bold rounded-md">
                                <svg class="w-3 h-3 text-sky-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ __('Best Seller') }}
                            </span>
                            @endif
                            <span class="px-2.5 py-0.5 bg-stone-100 text-stone-700 text-[10px] font-bold rounded-md uppercase tracking-wider">
                                {{ $tour->category?->name ?? __('New Tour') }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h3 class="font-display font-black text-stone-900 text-base md:text-lg leading-snug group-hover:text-amber-800 transition-colors mt-0.5">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}">
                                {{ $titleStr }}
                            </a>
                        </h3>

                        {{-- Rating Stars & Count (Only when approved reviews exist) --}}
                        @if($revCount > 0)
                        <div class="flex items-center gap-1.5 text-xs text-stone-700 font-bold">
                            <span>★ {{ number_format($avgRating, 1) }} ({{ $revCount }} {{ $revCount === 1 ? 'review' : 'reviews' }})</span>
                            <div class="flex text-amber-500">
                                @for($i = 0; $i < round($avgRating); $i++)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </div>
                        @endif

                        {{-- Real Customer Review Quote Box --}}
                        @if($latestReview)
                        <div class="my-1 p-2.5 rounded-xl bg-stone-50/80 border-l-2 border-stone-300 text-[11px] text-stone-600 leading-relaxed italic">
                            "{{ \Illuminate\Support\Str::limit($latestReview->content, 110) }}"
                            <span class="block not-italic text-[10px] text-stone-400 font-medium mt-0.5">— {{ $latestReview->name }}</span>
                        </div>
                        @endif

                        {{-- Key Specifications Grid --}}
                        <div class="grid grid-cols-[105px_1fr] gap-x-3 gap-y-1 text-[11px] text-stone-700 font-medium pt-1">
                            <span class="text-stone-500 font-bold">{{ __('Duration') }}</span>
                            <span class="font-bold text-stone-900">{{ $tour->duration_text }}</span>

                            <span class="text-stone-500 font-bold">{{ __('Destinations') }}</span>
                            <span class="text-stone-800 leading-normal">{{ $firstDest }}, {{ $secondDest }}@if($moreCount > 0), <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}" class="text-cyan-700 font-bold hover:underline">+{{ $moreCount }} more</a>@endif</span>

                            <span class="text-stone-500 font-bold">{{ __('Starts / Ends in') }}</span>
                            <span class="text-stone-800">{{ $startEnd }}</span>

                            <span class="text-stone-500 font-bold">{{ __('Age range') }}</span>
                            <span class="text-stone-800">{{ ($tour->min_age ?? 5) }} {{ __('to') }} {{ ($tour->max_age ?? 85) }} {{ __('years') }}</span>

                            <span class="text-stone-500 font-bold">{{ __('Regions') }}</span>
                            <span class="text-stone-800">Northern Circuit Tanzania</span>

                            <span class="text-stone-500 font-bold">{{ __('Operator') }}</span>
                            <span class="font-bold text-amber-800 flex items-center gap-1">
                                <span>Twina Safaris</span>
                                <span class="px-1 py-0.2 rounded bg-amber-100 text-amber-900 text-[9px] uppercase tracking-wider font-extrabold">Verified</span>
                            </span>

                            <span class="text-stone-500 font-bold">{{ __('Operated in') }}</span>
                            <span class="text-stone-800">{{ $languages }}</span>
                        </div>
                    </div>

                    {{-- COLUMN 3: RIGHT PRICING & ACTIONS --}}
                    <div class="tour-card-pricing">
                        <div class="space-y-0.5 w-full">
                            {{-- Strikethrough Original Price --}}
                            @if(!empty($tour->price) && $tour->price > 1200)
                            <span class="text-[10px] text-stone-400 line-through block">From ${{ number_format($tour->price * 1.25) }}</span>
                            @else
                            <span class="text-[10px] text-stone-500 font-bold uppercase block">{{ __('From') }}</span>
                            @endif

                            {{-- Current Price --}}
                            <div class="text-xl font-black text-stone-900 leading-tight">
                                US<span class="text-cyan-800">${{ number_format($tour->price ?? 1000) }}</span>
                                <span class="text-[10px] font-normal text-stone-500 block">{{ __('per person') }}</span>
                            </div>

                            <span class="text-[10px] text-stone-500 block pt-1 font-medium">{{ __('Price based on Base price') }}</span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="w-full space-y-2 pt-4">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}"
                               class="block w-full py-2.5 px-4 bg-[#0e7490] hover:bg-[#0891b2] text-white font-black text-xs text-center rounded-full shadow-xs transition-all tracking-wider uppercase">
                                {{ __('View Tour') }}
                            </a>
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}#brochure"
                               class="block w-full py-2 px-3 bg-sky-50 hover:bg-sky-100 text-sky-900 font-bold text-[11px] text-center rounded-full border border-sky-200 transition-colors">
                                {{ __('Download Brochure') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                @php($searchTerm = \App\Helpers\AssetHelper::asString(request('search')))
                <div class="text-center py-20 bg-stone-50 rounded-3xl border border-stone-200" role="status" aria-live="polite" aria-atomic="true">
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

            @if($tours->hasPages())
            <div class="mt-10">
                {{ $tours->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Safari Package Questions (FAQ) Section --}}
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
