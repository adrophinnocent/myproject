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
            'name' => trim(strip_tags((string) (is_object($tour) && method_exists($tour, 'translate') ? ($tour->translate('title') ?: $tour->title) : (is_object($tour) ? ($tour->title ?? '') : '')))),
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
        <p class="text-gray-300 max-w-2xl mx-auto mt-4 text-sm md:text-base">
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
                <h3 class="font-bold text-stone-900 mb-1 text-sm md:text-base">{{ __('Understand safari costs') }}</h3>
                <p class="text-stone-600 text-xs md:text-sm">{{ __('See what drives price by season, group size, park fees and accommodation.') }}</p>
            </a>
            <a href="{{ route('guides.best-time') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1 text-sm md:text-base">{{ __('Pick the right season') }}</h3>
                <p class="text-stone-600 text-xs md:text-sm">{{ __('Compare dry season, calving season, migration timing and green-season value.') }}</p>
            </a>
            <a href="{{ route('custom-safari.create') }}" class="p-4 rounded-2xl border border-stone-200 bg-stone-50 hover:border-[#b8920d] transition-colors">
                <h3 class="font-bold text-stone-900 mb-1 text-sm md:text-base">{{ __('Build your own itinerary') }}</h3>
                <p class="text-stone-600 text-xs md:text-sm">{{ __('Tell us your dates, parks, pace and budget for a tailor-made plan.') }}</p>
            </a>
        </div>
    </div>
</section>

<div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-10 py-8" x-data="{ mobileFilterOpen: false }">

    {{-- Global Wishlist Notification Toast --}}
    <div x-data="{
            showToast: false,
            toastMessage: '',
            init() {
                window.addEventListener('wishlist-updated', (e) => {
                    this.toastMessage = e.detail.isSaved ? '❤️ Saved to your Wishlist!' : 'Removed from Wishlist';
                    this.showToast = true;
                    setTimeout(() => { this.showToast = false; }, 2500);
                });
            }
        }"
        x-show="showToast"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-stone-900 text-white px-5 py-3 rounded-full shadow-2xl text-xs font-bold flex items-center gap-2 border border-stone-700">
        <span x-text="toastMessage"></span>
    </div>

    {{-- Mobile Filter Toggle Button --}}
    <div class="lg:hidden mb-4">
        <button type="button" @click="mobileFilterOpen = !mobileFilterOpen" class="w-full min-h-[44px] py-3 px-5 bg-[#08221a] text-white font-bold text-sm rounded-2xl flex items-center justify-between shadow-xs">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>{{ __('Filter Tours') }}</span>
            </span>
            <span x-text="mobileFilterOpen ? 'Hide ▲' : 'Show ▼'" class="text-xs font-semibold text-amber-400"></span>
        </button>
    </div>

    {{-- 2-Column Layout: Filter Sidebar (Left) + Tour Cards Grid (Right) --}}
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-10 items-start">

        {{-- Left Column: Filter Sidebar --}}
        <aside class="w-full lg:w-72 shrink-0" :class="mobileFilterOpen ? 'block' : 'hidden lg:block'">

            {{-- Day Trips Banner --}}
            <a href="{{ route('day-trips.index') }}" class="block mb-4 p-4 rounded-2xl bg-gradient-to-br from-[#fdfbf0] to-[#faf3cc] border border-[#f4e48a] hover:shadow-md transition-shadow group">
                <div class="flex items-center gap-3">
                    <span class="text-2xl" aria-hidden="true">🦁</span>
                    <div>
                        <p class="text-xs font-bold text-[#8f6e0a] uppercase tracking-wider">{{ __('Looking for day trips?') }}</p>
                        <p class="text-[11px] text-stone-600 mt-0.5">{{ __('Short adventures from Arusha & Moshi') }}</p>
                    </div>
                </div>
            </a>

            <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm p-5 sticky top-24 space-y-5">

                {{-- Heading with Clear All --}}
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h3 class="font-bold text-stone-900 text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>{{ __('Filter Tours') }}</span>
                    </h3>
                    <a href="{{ route('tours.index') }}" class="text-xs font-bold text-amber-800 hover:underline inline-flex items-center min-h-[44px]">{{ __('Clear All') }}</a>
                </div>

                <form method="GET" action="{{ route('tours.index') }}" id="filter-form" class="filter-form-grid" toolname="searchTours" tooldescription="Search Tanzania safari packages by destination, duration, category or keyword.">

                    {{-- 1. Search (Full Width) --}}
                    <div class="col-span-2">
                        <label for="tour-search" class="filter-label">{{ __('Search') }}</label>
                        <input id="tour-search" type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search tours...') }}"
                               class="filter-input">
                    </div>

                    {{-- 2. Tour Type (Full Width Checkboxes — DB-driven) --}}
                    <div class="col-span-2">
                        <label class="filter-label">{{ __('Tour Type') }}</label>
                        <div class="space-y-1 max-h-48 overflow-y-auto pr-1 bg-stone-50 p-2.5 rounded-xl border border-stone-200/80">
                            @php
                                $selectedTypes = (array) request('type', []);
                            @endphp
                            @foreach($tourTypes as $type)
                                @php
                                    $typeLabel = ucfirst(str_replace('_', ' ', $type));
                                    $isChecked = in_array($type, $selectedTypes, true);
                                @endphp
                                <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                    <input type="checkbox" name="type[]" value="{{ $type }}"
                                           {{ $isChecked ? 'checked' : '' }}
                                           onchange="this.form.submit()" class="rounded text-amber-600 focus:ring-amber-500 w-3.5 h-3.5 border-stone-300">
                                    <span class="text-stone-700 font-medium text-xs group-hover:text-amber-800 transition-colors">{{ $typeLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 3. Destination (Full Width Multi-Select Checkboxes — DB-driven) --}}
                    <div class="col-span-2">
                        <label class="filter-label">{{ __('Destination') }}</label>
                        <div class="space-y-1 max-h-48 overflow-y-auto pr-1 bg-stone-50 p-2.5 rounded-xl border border-stone-200/80">
                            @php
                                $selectedDests = (array) request('destination', []);
                            @endphp
                            @foreach($destinations as $dest)
                                @php
                                    $destVal = (string) $dest->id;
                                    $destSlug = $dest->slug ?? '';
                                    $isDestChecked = in_array($destVal, $selectedDests, true)
                                        || in_array($destSlug, $selectedDests, true);
                                    $destName = is_object($dest) && method_exists($dest, 'translate') ? ($dest->translate('name') ?: $dest->name) : ($dest->name ?? '');
                                @endphp
                                <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                    <input type="checkbox" name="destination[]" value="{{ $destVal }}"
                                           {{ $isDestChecked ? 'checked' : '' }}
                                           onchange="this.form.submit()" class="rounded text-amber-600 focus:ring-amber-500 w-3.5 h-3.5 border-stone-300">
                                    <span class="text-stone-700 font-medium text-xs group-hover:text-amber-800 transition-colors">{{ $destName }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. Duration (Half Width / Full on Mobile) --}}
                    <div class="col-span-2 sm:col-span-1">
                        <label class="filter-label">{{ __('Duration') }}</label>
                        <select name="duration" aria-label="{{ __('Filter by duration') }}" onchange="this.form.submit()"
                                class="filter-input">
                            <option value="">{{ __('Any Duration') }}</option>
                            @foreach(['1-5'=>'Up to 5 Days','6-7'=>'6-7 Days','8+'=>'8 Days or More'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('duration') === $val ? 'selected' : '' }}>{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 5. Difficulty (Half Width / Full on Mobile) --}}
                    <div class="col-span-2 sm:col-span-1">
                        <label class="filter-label">{{ __('Difficulty') }}</label>
                        <select name="difficulty" aria-label="{{ __('Filter by difficulty') }}" onchange="this.form.submit()"
                                class="filter-input">
                            <option value="">{{ __('Any Level') }}</option>
                            <option value="easy" {{ request('difficulty')==='easy'?'selected':'' }}>{{ __('Easy') }}</option>
                            <option value="moderate" {{ request('difficulty')==='moderate'?'selected':'' }}>{{ __('Moderate') }}</option>
                            <option value="challenging" {{ request('difficulty')==='challenging'?'selected':'' }}>{{ __('Challenging') }}</option>
                        </select>
                    </div>

                    {{-- 6. Sort By (Full Width) --}}
                    <div class="col-span-2">
                        <label class="filter-label">{{ __('Sort By') }}</label>
                        <select name="sort" aria-label="{{ __('Sort tours') }}" onchange="this.form.submit()"
                                class="filter-input">
                            <option value="">{{ __('Recommended') }}</option>
                            <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>{{ __('Price: High to Low') }}</option>
                            <option value="duration" {{ request('sort')==='duration'?'selected':'' }}>{{ __('Duration: Short to Long') }}</option>
                            <option value="best_rated" {{ request('sort')==='best_rated'?'selected':'' }}>{{ __('Best Rated') }}</option>
                        </select>
                    </div>

                    <div class="col-span-2 pt-1">
                        <button type="submit" class="w-full min-h-[44px] py-2.5 bg-[#08221a] hover:bg-[#05140f] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-xs transition-all">
                            {{ __('Apply Filters') }}
                        </button>
                    </div>
                </form>
            </div>
        </aside>

        {{-- Right Column: Tour Cards --}}
        <div class="flex-1 w-full min-w-0 space-y-10">

            {{-- Tour Count --}}
            <div class="flex items-center justify-between">
                <p class="text-sm font-bold text-stone-800">
                    @php $totalTours = method_exists($tours, 'total') ? $tours->total() : $tours->count(); @endphp
                    {{ $totalTours }} {{ $totalTours === 1 ? __('tour found') : __('tours found') }}
                </p>
            </div>

            {{-- Responsive Card CSS Grid matching developer brief with clean legible fonts and spacing --}}
            <style>
                .filter-form-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 8px 12px;
                }

                @media (max-width: 640px) {
                    .filter-form-grid {
                        grid-template-columns: 1fr;
                        gap: 8px;
                    }
                }

                .filter-label {
                    display: block;
                    font-size: 11px;
                    font-weight: 700;
                    color: #1e293b;
                    margin-bottom: 3px;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                }

                .filter-input {
                    width: 100%;
                    border-radius: 8px;
                    padding: 9px 10px;
                    font-size: 12px;
                    font-weight: 600;
                    background-color: #f8fafc;
                    border: 1px solid #cbd5e1;
                    color: #0f172a;
                    outline: none;
                }

                .filter-input:focus {
                    border-color: #d97706;
                }

                .tour-card-item {
                    display: grid;
                    grid-template-columns: 172px minmax(0, 1fr) 150px;
                    gap: 18px;
                    align-items: start;
                    padding: 14px;
                    width: 100%;
                    min-width: 0;
                    background-color: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 18px;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
                    margin-bottom: 40px;
                }

                .tour-card-item:hover {
                    border-color: #cbd5e1;
                    box-shadow: 0 6px 16px -4px rgba(0, 0, 0, 0.06);
                }

                /* Card action buttons — website brand gold (same palette as
                   .btn-gold). Declared here so they never vanish if an
                   arbitrary Tailwind hex utility is missing from a stale build. */
                .tour-btn-primary {
                    background: linear-gradient(135deg, #D4AF37, #fbbf24);
                    color: #0a0703;
                }
                .tour-btn-primary:hover,
                .tour-btn-primary:focus-visible {
                    background: linear-gradient(135deg, #b8920d, #D4AF37);
                }
                .tour-btn-secondary {
                    background-color: #fdfbf0;
                    color: #8f6e0a;
                    border: 1px solid #f4e48a;
                }
                .tour-btn-secondary:hover,
                .tour-btn-secondary:focus-visible {
                    background-color: #faf3cc;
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

                /* Tablet (md to lg) */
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
                        padding-top: 12px;
                        flex-direction: row;
                        align-items: center;
                        justify-content: space-between;
                        text-align: left;
                        min-height: auto;
                    }
                }

                /* Phone (max-width: 767px) */
                @media (max-width: 767px) {
                    .tour-card-item {
                        display: flex;
                        flex-direction: column;
                        gap: 12px;
                        padding: 12px;
                    }

                    /* Photo and map sit side by side at the top on phone */
                    .tour-card-media {
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                        flex-direction: row;
                        gap: 8px;
                    }

                    .tour-card-photo-wrap {
                        flex: 1 1 auto;
                        width: auto;
                        height: 140px;
                        min-width: 0;
                    }

                    .tour-card-photo {
                        width: 100%;
                        height: 140px;
                    }

                    .tour-card-map-wrap {
                        flex: 0 0 110px;
                        width: 110px;
                        min-width: 110px;
                        height: 140px;
                    }

                    .tour-card-pricing {
                        width: 100%;
                        min-width: 0;
                        max-width: 100%;
                        border-left: none;
                        border-top: 1px solid #f1f5f9;
                        padding-left: 0;
                        padding-top: 16px;
                        text-align: left;
                        min-height: auto;
                    }
                }
            </style>

            @forelse($tours as $tour)
                @php
                    $rawTitle = is_object($tour) && method_exists($tour, 'translate') ? ($tour->translate('title') ?: $tour->title) : ($tour->title ?? '');
                    $titleStr = \App\Helpers\AssetHelper::asString($rawTitle);

                    $rawDesc = is_object($tour) && method_exists($tour, 'translate') ? ($tour->translate('short_description') ?: $tour->short_description) : ($tour->short_description ?? '');
                    $descStr = \App\Helpers\AssetHelper::asString($rawDesc);

                    $destName = is_string($tour->destination?->name ?? null) ? $tour->destination->name : '';
                    $rawDestinations = $tour->destinations ?? null;
                    if (is_array($rawDestinations) && count($rawDestinations) > 0) {
                        $destList = $rawDestinations;
                    } elseif (is_string($rawDestinations) && trim($rawDestinations) !== '') {
                        $destList = explode(',', $rawDestinations);
                    } elseif ($destName !== '') {
                        $destList = explode(',', $destName);
                    } else {
                        $destList = [];
                    }

                    // Show the first two destinations and fold the remainder into a
                    // "+N more" link. Assembled as a string so a single destination
                    // is never duplicated and the summary can never half-render.
                    $destList = array_values(array_filter(array_map('trim', $destList), fn ($dest) => $dest !== ''));
                    $destShown = array_slice($destList, 0, 2);
                    $destExtraCount = max(0, count($destList) - count($destShown));

                    $destUrl = route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']);
                    if (count($destShown) > 0) {
                        $destHtml = e(implode(', ', $destShown));
                        if ($destExtraCount > 0) {
                            $destHtml .= ', <a href="'.e($destUrl).'" class="text-[#8f6e0a] font-semibold hover:underline">+'.(int) $destExtraCount.' more</a>';
                        }
                    } else {
                        $destHtml = e(__('Northern Tanzania'));
                    }

                    // Operator languages — first language plus a "+N more" link,
                    // assembled as a string so the inline row never half-renders.
                    $langs = is_array($tour->languages_offered) ? $tour->languages_offered : (is_string($tour->languages_offered) && $tour->languages_offered !== '' ? array_map('trim', explode(',', $tour->languages_offered)) : ['English']);
                    $langs = array_values(array_filter($langs, fn ($lang) => is_string($lang) && trim($lang) !== ''));
                    $firstLang = $langs[0] ?? 'English';
                    $langMoreCount = max(0, count($langs) - 1);
                    $langUrl = route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']);
                    $langHtml = e($firstLang);
                    if ($langMoreCount > 0) {
                        $langHtml .= ' <a href="'.e($langUrl).'" class="text-[#8f6e0a] font-semibold hover:underline">+'.(int) $langMoreCount.' more</a>';
                    }

                    $startEnd = ($tour->starts_in ?? $tour->departure_location ?? 'Arusha') . ' / ' . ($tour->ends_in ?? $tour->return_location ?? 'Moshi');

                    $tourTypeLabel = $tour->category?->name ?? $tour->tour_type_enum ?? $tour->tour_type ?? 'Safari Tour';
                    $avgRating = (float) ($tour->average_rating ?? $tour->reviews_avg_rating ?? 0);
                    $revCount = (int) ($tour->review_count ?? $tour->reviews_count ?? 0);

                    $hasApprovedReview = $revCount > 0 && $tour->relationLoaded('reviews') && !empty($tour->reviews) && method_exists($tour->reviews, 'isNotEmpty') && $tour->reviews->isNotEmpty();
                    $latestReview = $hasApprovedReview ? $tour->reviews->first() : null;

                    // Price display
                    $price = $tour->price ?? 0;
                    $priceBasis = $tour->price_basis ?? 'base_price';
                    $priceBasisLabel = match($priceBasis) {
                        'double_room' => 'Double Room',
                        'single_room' => 'Single Room',
                        'shared_room' => 'Shared Room',
                        default => 'Base price',
                    };
                @endphp

                {{-- Tour Listing Card --}}
                <div class="tour-card-item group">

                    {{-- COLUMN 1: LEFT MEDIA (Photo + Route Map) --}}
                    <div class="tour-card-media">
                        {{-- Photo with Wishlist Heart --}}
                        <div class="tour-card-photo-wrap" x-data="{
                            tourSlug: '{{ $tour->slug }}',
                            isSaved: false,
                            toggleSave() {
                                let saved = JSON.parse(localStorage.getItem('twina_saved_tours') || '[]');
                                if (this.isSaved) {
                                    saved = saved.filter(s => s !== this.tourSlug);
                                    this.isSaved = false;
                                } else {
                                    if (!saved.includes(this.tourSlug)) saved.push(this.tourSlug);
                                    this.isSaved = true;
                                }
                                localStorage.setItem('twina_saved_tours', JSON.stringify(saved));
                                window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { slug: this.tourSlug, isSaved: this.isSaved } }));
                            },
                            init() {
                                let saved = JSON.parse(localStorage.getItem('twina_saved_tours') || '[]');
                                this.isSaved = saved.includes(this.tourSlug);
                            }
                        }">
                            <img src="{{ $tour->featured_image_url }}"
                                 width="190" height="140"
                                 alt="{{ $titleStr }}"
                                 class="tour-card-photo group-hover:scale-105 transition-transform duration-500 ease-out"
                                 loading="lazy" decoding="async">

                            {{-- Heart / Save Button --}}
                            <button type="button"
                                    @click="toggleSave()"
                                    :aria-label="isSaved ? 'Remove from saved safaris' : 'Save tour'"
                                    :title="isSaved ? 'Saved to Wishlist' : 'Save to Wishlist'"
                                    :class="isSaved ? 'bg-rose-500 text-white shadow-md scale-110' : 'bg-white/90 text-stone-700 hover:text-rose-500 shadow-xs'"
                                    class="absolute top-2.5 right-2.5 z-10 w-8 h-8 rounded-full backdrop-blur-md flex items-center justify-center transition-all duration-300">
                                <svg class="w-4 h-4 transition-transform duration-300"
                                     :class="isSaved ? 'fill-current text-white scale-110' : 'fill-none stroke-current'"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.684a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Route Map with View Map Button --}}
                        <div class="tour-card-map-wrap">
                            @if(!empty($tour->map_location) && str_contains($tour->map_location, 'iframe'))
                                <div class="w-full h-full opacity-60 pointer-events-none scale-125 transform">
                                    {!! $tour->map_location !!}
                                </div>
                            @else
                                <svg class="w-full h-full" viewBox="0 0 172 90" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                                    <rect width="172" height="90" fill="#e8eef2"/>
                                    <path d="M0 18 Q43 8 86 22 T172 14" fill="none" stroke="#c3d4e0" stroke-width="1" opacity="0.6"/>
                                    <path d="M0 35 Q43 28 86 38 T172 30" fill="none" stroke="#c3d4e0" stroke-width="1" opacity="0.6"/>
                                    <path d="M0 55 Q43 48 86 58 T172 50" fill="none" stroke="#c3d4e0" stroke-width="1" opacity="0.6"/>
                                    <path d="M0 72 Q43 65 86 75 T172 68" fill="none" stroke="#c3d4e0" stroke-width="1" opacity="0.6"/>
                                    <path d="M25 65 Q60 40 90 50 T140 25" fill="none" stroke="#8f6e0a" stroke-width="1.8" stroke-dasharray="4 2" opacity="0.7"/>
                                    <circle cx="25" cy="65" r="4" fill="#8f6e0a" opacity="0.8"/>
                                    <circle cx="25" cy="65" r="2" fill="#fff"/>
                                    <circle cx="90" cy="50" r="3" fill="#8f6e0a" opacity="0.6"/>
                                    <circle cx="140" cy="25" r="4" fill="#8f6e0a" opacity="0.8"/>
                                    <circle cx="140" cy="25" r="2" fill="#fff"/>
                                </svg>
                            @endif
                            {{-- View Map Button — opens interactive modal (TourRadar-style) --}}
                            @php
                                $mapStops = ($tour->item_type ?? 'tour') === 'tour'
                                    && isset($tour->routeStops)
                                    ? $tour->routeStops
                                        ->filter(fn($s) => $s->is_visible && $s->hasCoordinates())
                                        ->sortBy('sort_order')
                                        ->values()
                                    : collect();
                            @endphp
                            <button type="button"
                                @click="$dispatch('open-tour-map', { stops: @js($mapStops->map(fn($s, $i) => ['number' => $i + 1, 'title' => $s->title, 'day' => $s->day_number, 'lat' => (float) $s->latitude, 'lng' => (float) $s->longitude])->values()), title: @js($titleStr), url: @js(route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default'])) })"
                                class="absolute z-10 px-3 py-1 bg-white/95 backdrop-blur-md rounded-full shadow-xs border border-stone-200 text-stone-800 text-[11px] font-bold flex items-center gap-1.5 hover:bg-stone-900 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                <span>{{ __('View Map') }}</span>
                            </button>
                        </div>
                    </div>

                    {{-- COLUMN 2: MIDDLE DETAILS --}}
                    <div class="tour-card-info">
                        {{-- Badges at Top --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($tour->is_bestseller || $tour->is_featured)
                            <span class="inline-flex items-center gap-1 px-3 py-0.5 bg-[#fdfbf0] text-[#8f6e0a] border border-[#f4e48a] text-xs font-bold rounded-md">
                                <svg class="w-3.5 h-3.5 text-[#8f6e0a]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ __('Best Seller') }}
                            </span>
                            @endif
                            @if($tour->category_label)
                            <span class="px-3 py-0.5 bg-stone-100 text-stone-700 text-xs font-bold rounded-md uppercase tracking-wider">
                                {{ $tour->category_label }}
                            </span>
                            @else
                            <span class="px-3 py-0.5 bg-stone-100 text-stone-700 text-xs font-bold rounded-md uppercase tracking-wider">
                                {{ $tour->category?->name ?? __('New Tour') }}
                            </span>
                            @endif
                        </div>

                        {{-- Tour Title (Clean 18px-20px Bold Display Header) --}}
                        <h3 class="font-display font-black text-stone-900 text-lg md:text-xl leading-snug group-hover:text-amber-800 transition-colors mt-0.5">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}">
                                {{ $titleStr }}
                            </a>
                        </h3>

                        {{-- Rating Stars & Count (Only when approved reviews exist) --}}
                        @if($revCount > 0)
                        <div class="flex items-center gap-1.5 text-xs sm:text-sm text-stone-800 font-bold">
                            <span>★ {{ number_format($avgRating, 1) }} ({{ $revCount }} {{ $revCount === 1 ? 'review' : 'reviews' }})</span>
                            <div class="flex text-amber-500">
                                @for($i = 0; $i < round($avgRating); $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </div>
                        @endif

                        {{-- Customer Quote Box (Only when approved reviews exist) --}}
                        @if($latestReview)
                        <div class="my-1.5 p-3 rounded-xl bg-stone-50 border-l-3 border-stone-300 text-xs sm:text-[13px] text-stone-700 leading-relaxed italic">
                            "{{ \Illuminate\Support\Str::limit($latestReview->content, 120) }}"
                            <span class="block not-italic text-xs text-stone-500 font-medium mt-1">— {{ $latestReview->name }}</span>
                        </div>
                        @endif

                        {{-- Facts List — strict inline rows: bold brand-gold label + normal black value on ONE line.
                             No borders, no separator lines, no boxes. Clean white background. --}}
                        <div class="text-xs sm:text-sm leading-snug pt-2 space-y-1.5">
                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Duration') }}:</span>
                                <span class="text-black font-normal">{{ $tour->duration_text }}</span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Destinations') }}:</span>
                                <span class="text-black font-normal">{!! $destHtml !!}</span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Starts / Ends in') }}:</span>
                                <span class="text-black font-normal">{{ $startEnd }}</span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Age range') }}:</span>
                                <span class="text-black font-normal">
                                    @if(!empty($tour->min_age) && !empty($tour->max_age))
                                        {{ $tour->min_age }} to {{ $tour->max_age }} years
                                    @else
                                        7 to 80 years
                                    @endif
                                </span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Regions') }}:</span>
                                <span class="text-black font-normal">{{ $tour->region ?? 'Northern Circuit Tanzania' }}</span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Operator') }}:</span>
                                <span class="text-black font-normal">{{ $tour->operator ?? 'Twina Safaris - Platinum' }}</span>
                            </p>

                            <p>
                                <span class="font-bold text-[#8f6e0a]">{{ __('Operated in') }}:</span>
                                <span class="text-black font-normal">{!! $langHtml !!}</span>
                            </p>
                        </div>
                    </div>

                    {{-- COLUMN 3: RIGHT PRICING & ACTIONS (View Tour & Download Brochure Buttons side-by-side / stacked cleanly) --}}
                    <div class="tour-card-pricing">
                        <div class="space-y-1 w-full">
                            <span class="text-xs text-stone-500 font-bold uppercase block">{{ __('From') }}</span>
                            <div class="text-2xl font-black text-stone-900 leading-tight">
                                US<span class="text-[#8f6e0a]">${{ number_format($price) }}</span>
                                <span class="text-xs font-normal text-stone-500 block">{{ __('per person') }}</span>
                            </div>
                            <span class="text-xs text-stone-500 block pt-1 font-medium">{{ __('Price based on') }} {{ $priceBasisLabel }}</span>
                        </div>

                        {{-- Action Buttons (View Tour = brand gold, Download Brochure = brand gold outline) --}}
                        <div class="w-full flex flex-col gap-2.5 pt-4">
                            <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}"
                               class="tour-btn-primary w-full min-h-[44px] inline-flex items-center justify-center py-3 px-5 font-bold text-xs text-center rounded-full shadow-md hover:shadow-lg transition-all tracking-wider uppercase">
                                {{ __('View tour') }}
                            </a>
                            <button type="button"
                                @click="$dispatch('open-listing-brochure', { slug: @js($tour->slug ?? ''), title: @js($titleStr) })"
                               class="tour-btn-secondary w-full min-h-[44px] inline-flex items-center justify-center py-2.5 px-4 font-bold text-xs text-center rounded-full transition-colors cursor-pointer">
                                {{ __('Download brochure') }}
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                @php($searchTerm = \App\Helpers\AssetHelper::asString(request('search')))
                <div class="text-center py-20 bg-stone-50 rounded-3xl border border-stone-200" role="status" aria-live="polite" aria-atomic="true">
                    <div class="text-6xl mb-3" aria-hidden="true">🦁</div>
                    <h3 class="font-display text-xl text-stone-800 font-bold mb-1">{{ __('No tours match these filters') }}</h3>
                    @if($searchTerm !== '')
                    <p class="text-stone-700 text-sm mb-2">
                        {{ __('We could not find a tour matching') }} <strong class="text-amber-800">"{{ $searchTerm }}"</strong>.
                    </p>
                    @endif
                    <p class="text-stone-600 text-xs mb-5 max-w-lg mx-auto">
                        {{ __('Try a different search term or remove a filter. You can also browse every tour, or tell us what you have in mind and we will plan a custom trip for you.') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('tours.index') }}" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider min-h-[44px] flex items-center justify-center">{{ __('Clear Filters') }}</a>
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

{{-- TourRadar-style Map Modal --}}
<div
    x-data="tourMapModal()"
    @open-tour-map.window="open($event.detail)"
    x-show="isOpen"
    x-transition.opacity
    @keydown.escape.window="close()"
    class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
    style="display: none;"
>
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-stone-900/80 backdrop-blur-sm" @click="close()"></div>

    {{-- Modal Panel --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden"
         x-transition.scale.origin.center>
        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-stone-200 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <svg class="w-5 h-5 text-[#8f6e0a] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <h3 class="font-display font-bold text-stone-900 text-sm sm:text-base truncate" x-text="tourTitle"></h3>
            </div>
            <button type="button" @click="close()" class="shrink-0 w-9 h-9 flex items-center justify-center rounded-full text-stone-500 hover:bg-stone-100 hover:text-stone-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Map Container --}}
        <div class="flex-1 relative min-h-[400px]">
            <div id="tour-listing-map" class="absolute inset-0"></div>

            {{-- No stops fallback --}}
            <div x-show="stops.length === 0" class="absolute inset-0 flex items-center justify-center bg-stone-50" style="display: none;">
                <div class="text-center px-6">
                    <svg class="w-12 h-12 mx-auto text-stone-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <p class="text-stone-500 text-sm font-medium">{{ __('Route map details are being prepared for this tour.') }}</p>
                    <a :href="tourUrl" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 bg-[#8f6e0a] text-white text-xs font-bold uppercase tracking-wider rounded-full hover:bg-[#7a5e08] transition-colors">
                        {{ __('View tour details') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer: Stops summary + CTA --}}
        <div class="px-5 py-3.5 border-t border-stone-200 shrink-0 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs text-stone-600">
                <svg class="w-4 h-4 text-[#8f6e0a] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span><strong x-text="stops.length"></strong> {{ __('stops on this route') }}</span>
            </div>
            <a :href="tourUrl" class="inline-flex items-center gap-1.5 px-4 py-2 bg-stone-900 text-white text-xs font-bold uppercase tracking-wider rounded-full hover:bg-stone-700 transition-colors">
                {{ __('View tour') }}
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</div>

{{-- Brochure Email Capture Modal (Listing Page) --}}
<div
    x-data="{
        open: false,
        email: '',
        website: '',
        tourSlug: '',
        tourTitle: '',
        loading: false,
        successMsg: '',
        errorMsg: '',
        async submitLead() {
            if (!this.email) {
                this.errorMsg = '{{ __('Please enter your email address to download the brochure.') }}';
                return;
            }
            if (!this.tourSlug) {
                this.errorMsg = '{{ __('Could not identify the tour. Please try again.') }}';
                return;
            }
            this.loading = true;
            this.errorMsg = '';
            this.successMsg = '';

            try {
                const response = await fetch('/tours/' + this.tourSlug + '/brochure-lead', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: this.email,
                        website: this.website,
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
    @open-listing-brochure.window="tourSlug = $event.detail.slug; tourTitle = $event.detail.title; email = ''; errorMsg = ''; successMsg = ''; open = true"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
    aria-modal="true" role="dialog"
    style="display: none;"
>
    <div @click.outside="open = false" class="bg-white rounded-3xl max-w-md w-full p-6 md:p-8 border border-stone-200 shadow-2xl relative text-left">
        <button type="button" @click="open = false" aria-label="{{ __('Close modal') }}" class="absolute top-4 right-4 text-stone-400 hover:text-stone-900 text-2xl font-bold">&times;</button>

        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center mx-auto mb-3 font-black text-xl">
                📄
            </div>
            <h3 class="font-display text-2xl font-black text-stone-900 leading-tight">{{ __('Download PDF Brochure') }}</h3>
            <p class="text-xs text-stone-500 mt-1 font-medium" x-text="tourTitle"></p>
            <p class="text-xs text-stone-500 mt-0.5">{{ __('Enter your email to receive the complete day-by-day itinerary & pricing.') }}</p>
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
            {{-- Honeypot --}}
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                <label for="listing-brochure-website">{{ __('Website') }}</label>
                <input id="listing-brochure-website" type="text" x-model="website" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1.5">{{ __('Email Address') }} *</label>
                <input type="email" x-model="email" required placeholder="{{ __('your@email.com') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-semibold text-stone-900 outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <p class="text-[10px] text-stone-400 leading-tight italic">
                {{ __('Your email will be used to deliver the brochure. We respect your privacy.') }}
            </p>

            <button type="submit" :disabled="loading" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black py-3.5 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all text-center hover:scale-105 disabled:opacity-50">
                <span x-show="!loading">{{ __('Submit & Download Brochure') }}</span>
                <span x-show="loading">{{ __('Processing...') }}</span>
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
function tourMapModal() {
    return {
        isOpen: false,
        stops: [],
        tourTitle: '',
        tourUrl: '',
        map: null,
        markers: [],
        routeLine: null,

        open(detail) {
            this.stops = detail.stops || [];
            this.tourTitle = detail.title || '';
            this.tourUrl = detail.url || '';
            this.isOpen = true;

            this.$nextTick(() => {
                this.renderMap();
            });
        },

        close() {
            this.isOpen = false;
            if (this.map) {
                this.map.remove();
                this.map = null;
                this.markers = [];
                this.routeLine = null;
            }
        },

        renderMap() {
            const el = document.getElementById('tour-listing-map');
            if (!el || this.stops.length === 0) return;

            if (this.map) {
                this.map.remove();
            }

            this.map = L.map(el, { scrollWheelZoom: true });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(this.map);

            this.markers = [];
            const latlngs = [];

            this.stops.forEach((stop) => {
                const lat = stop.lat;
                const lng = stop.lng;
                if (isNaN(lat) || isNaN(lng)) return;

                const icon = L.divIcon({
                    className: 'tour-map-marker',
                    html: '<div style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;background:#8f6e0a;color:#fff;border-radius:50%;font-size:13px;font-weight:800;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3);">' + stop.number + '</div>',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16],
                });

                const marker = L.marker([lat, lng], { icon }).addTo(this.map);
                marker.bindPopup(
                    '<div style="font-family:system-ui,sans-serif;font-size:13px;">' +
                    '<strong style="color:#8f6e0a;">Stop ' + stop.number + '</strong><br>' +
                    '<span>' + stop.title + '</span>' +
                    (stop.day ? '<br><span style="color:#78716c;font-size:11px;">Day ' + stop.day + '</span>' : '') +
                    '</div>'
                );
                this.markers.push(marker);
                latlngs.push([lat, lng]);
            });

            if (latlngs.length >= 2) {
                this.routeLine = L.polyline(latlngs, {
                    color: '#8f6e0a',
                    weight: 3,
                    opacity: 0.7,
                    dashArray: '6 4',
                }).addTo(this.map);
            }

            if (latlngs.length > 0) {
                this.map.fitBounds(L.latLngBounds(latlngs).pad(0.15));
            }

            setTimeout(() => { if (this.map) this.map.invalidateSize(); }, 100);
        }
    };
}
</script>
@endsection
