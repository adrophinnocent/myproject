@extends('public.layouts.app')

@section('title', 'Twina Safaris | Tanzania Safaris, Kilimanjaro & Zanzibar')
@section('meta_description', 'Plan Tanzania safaris, Kilimanjaro treks and Zanzibar holidays with Twina Safaris. Compare Serengeti and Ngorongoro itineraries, prices and expert guides.')
@section('og_image', asset('images/og-default.jpg'))
@section('og_image_alt', 'Lion in the Serengeti on a Twina Safaris Tanzania safari')
@section('speakable', 'true')

@section('schema')
@if(isset($faqs) && $faqs->isNotEmpty())
@php
    $homeFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->translate('question') ?: $faq->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => trim(strip_tags((string) ($faq->translate('answer') ?: $faq->answer))),
            ],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">@json($homeFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif
@endsection

@section('content')

{{-- ========== SEASON STATUS INDICATOR STYLES ========== --}}
<style>
    @@keyframes alert-blink {
        0%, 100% { opacity: 1; box-shadow: 0 0 15px currentColor, 0 0 30px currentColor; }
        50% { opacity: 0.3; box-shadow: 0 0 0 currentColor; }
    }
    .blink-green { animation: alert-blink 0.6s ease-in-out infinite; color: #22c55e; }
    .blink-yellow { animation: alert-blink 0.6s ease-in-out infinite; color: #eab308; }
    .blink-red { animation: alert-blink 0.6s ease-in-out infinite; color: #ef4444; }

    .season-tooltip {
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
        visibility: hidden;
    }
    .season-light:hover .season-tooltip {
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
        visibility: visible;
    }
</style>

{{-- ========== 1. HERO SECTION ========== --}}
<section class="relative h-screen bg-safari-dark overflow-hidden flex flex-col"
         x-data="{
            activeSlide: 0,
            slidesCount: {{ (isset($sliders) && $sliders->count() > 0) ? $sliders->count() : 1 }},
            next() { this.activeSlide = (this.activeSlide + 1) % this.slidesCount }
         }"
         x-init="if(slidesCount > 1) setInterval(() => next(), 8000)">

    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-black/40 z-10"></div>
        @if(isset($sliders) && $sliders->count() > 0)
            @foreach($sliders as $index => $slide)
                <div x-show="activeSlide === {{ $index }}"
                     @if($index !== 0) x-cloak @endif
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute inset-0 w-full h-full">
                    @if($slide->type === 'video')
                        <video autoplay muted loop playsinline class="w-full h-full object-cover">
                            <source src="{{ $slide->image_url }}" type="video/mp4">
                        </video>
                    @else
                        <picture class="block w-full h-full">
                            <source media="(max-width: 767px)" srcset="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=768&q=80">
                            <img src="{{ $slide->image_url ?: 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1920&q=80' }}" width="1920" height="1080" class="w-full h-full object-cover" alt="Serengeti Sunrise Tanzania Safari - Twina Safaris" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}" decoding="async">
                        </picture>
                    @endif
                </div>
            @endforeach
        @else
            <picture class="block w-full h-full">
                <source media="(max-width: 767px)" srcset="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=768&q=80">
                <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1920&q=80" width="1920" height="1080" class="w-full h-full object-cover opacity-80" alt="Serengeti Sunrise Tanzania Safari" loading="eager" fetchpriority="high" decoding="async">
            </picture>
        @endif
    </div>

    <div class="relative z-20 flex-grow flex flex-col items-center justify-center text-center px-4 pt-20">
        {{-- The first visible slider headline is the page H1; remaining slides are H2s. --}}
        @if(isset($sliders) && $sliders->count() > 0)
            <p class="sr-only">{{ __('Tanzania safaris, Kilimanjaro treks and Zanzibar holidays with Twina Safaris') }}</p>
        @else
            <h1 class="sr-only">{{ __('Tanzania safaris, Kilimanjaro treks and Zanzibar holidays with Twina Safaris') }}</h1>
        @endif
        <div class="w-full max-w-5xl">
            @if(isset($sliders) && $sliders->count() > 0)
                @foreach($sliders as $index => $slide)
                    <div x-show="activeSlide === {{ $index }}"
                         @if($index !== 0) x-cloak @endif
                         x-transition:enter="transition ease-out duration-1000"
                         x-transition:enter-start="opacity-0 translate-y-8"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="space-y-10">
                        <div class="space-y-4">
                            @if($slide->subtitle)
                                <span class="inline-block text-gold-400 text-sm md:text-lg font-bold uppercase tracking-[0.4em] animate-pulse">
                                    {{ __($slide->subtitle) }}
                                </span>
                            @endif
                            @if($slide->title)
                                @if($loop->first)
                                    <h1 class="font-display text-3xl sm:text-4xl md:text-8xl lg:text-9xl text-white font-black leading-[0.85] drop-shadow-2xl">
                                        {{ __($slide->title) }}
                                    </h1>
                                @else
                                    <h2 class="font-display text-3xl sm:text-4xl md:text-8xl lg:text-9xl text-white font-black leading-[0.85] drop-shadow-2xl">
                                        {{ __($slide->title) }}
                                    </h2>
                                @endif
                            @endif
                        </div>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6 relative z-50 pt-4 md:pt-0">
                            @if($slide->cta_text)
                                <a href="{{ $slide->cta_url ?: route('tours.index') }}" class="btn-gold px-12 py-5 rounded-full text-base font-black shadow-2xl transition-all hover:scale-105 active:scale-95 min-w-[220px]">
                                    {{ __($slide->cta_text) }}
                                </a>
                            @endif
                            <a href="{{ route('tours.index', ['tour_type' => 'kilimanjaro-trekking']) }}" class="bg-white/5 backdrop-blur-md border border-white/10 text-white hover:bg-gold-500 hover:text-safari-dark px-10 py-4 rounded-full text-sm font-black transition-all min-w-[220px]">
                                {{ __('Climb Kilimanjaro') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif

            <p class="speakable-intro mx-auto mt-8 max-w-3xl text-sm md:text-base text-stone-200/90 leading-relaxed">
                {{ __('Plan a private Tanzania safari, Kilimanjaro trek or Zanzibar beach holiday with a Moshi-based team. Compare Serengeti and Ngorongoro itineraries, clear prices and local guiding.') }}
            </p>
        </div>
    </div>

    <div class="absolute top-24 right-6 md:top-32 md:right-10 z-40">
        <div class="flex flex-col gap-4 items-center">
            <!-- Green Light: Peak Season (June-Oct) -->
            <div class="season-light relative group cursor-help" id="green-container" style="display:none;">
                <div id="green-light" class="w-5 h-5 rounded-full bg-green-500 border-2 border-white/50 shadow-lg blink-green"></div>
                <div class="season-tooltip absolute right-full mr-4 top-1/2 -translate-y-1/2 bg-safari-dark/90 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest whitespace-nowrap border border-white/10 backdrop-blur-md shadow-2xl">
                    <span class="text-green-400">●</span> Peak Safari Season
                </div>
            </div>
            <!-- Yellow Light: High Season (Jan, Feb, Nov, Dec) -->
            <div class="season-light relative group cursor-help" id="yellow-container" style="display:none;">
                <div id="yellow-light" class="w-5 h-5 rounded-full bg-yellow-500 border-2 border-white/50 shadow-lg blink-yellow"></div>
                <div class="season-tooltip absolute right-full mr-4 top-1/2 -translate-y-1/2 bg-safari-dark/90 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest whitespace-nowrap border border-white/10 backdrop-blur-md shadow-2xl">
                    <span class="text-yellow-400">●</span> High Safari Season
                </div>
            </div>
            <!-- Red Light: Green/Wet Season (Mar, Apr, May) -->
            <div class="season-light relative group cursor-help" id="red-container" style="display:none;">
                <div id="red-light" class="w-5 h-5 rounded-full bg-red-500 border-2 border-white/50 shadow-lg blink-red"></div>
                <div class="season-tooltip absolute right-full mr-4 top-1/2 -translate-y-1/2 bg-safari-dark/90 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest whitespace-nowrap border border-white/10 backdrop-blur-md shadow-2xl">
                    <span class="text-red-400">●</span> Lush Wet Season
                </div>
            </div>
        </div>
    </div>

    <div class="relative z-50 w-full max-w-6xl mx-auto text-center pb-12 md:pb-20 px-4 mt-auto">
        <div class="max-w-5xl mx-auto mb-10">
            <div class="bg-black/50 backdrop-blur-3xl rounded-[2rem] md:rounded-full p-3 md:p-1.5 border-2 border-white/20 shadow-[0_20px_50px_-12px_rgba(212,175,55,0.4)]">
                <form action="{{ route('tours.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 md:gap-0">
                    <div class="relative flex-1">
                        <select name="destination" aria-label="{{ __('Choose a destination') }}" class="w-full bg-white/10 md:bg-transparent border-0 md:border-r border-white/10 rounded-2xl md:rounded-none px-6 py-4 text-white text-sm font-bold focus:ring-0 appearance-none cursor-pointer">
                            <option value="" class="text-gray-900">{{ __('Where to?') }}</option>
                            @foreach(\App\Models\Destination::where('is_active', true)->get() as $dest)
                            <option value="{{ $dest->id }}" class="text-gray-900">{{ __($dest->name) }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gold-400">
                            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    <div class="relative flex-1">
                        <select name="category" aria-label="{{ __('Choose an adventure type') }}" class="w-full bg-white/10 md:bg-transparent border-0 md:border-r border-white/10 rounded-2xl md:rounded-none px-6 py-4 text-white text-sm font-bold focus:ring-0 appearance-none cursor-pointer">
                            <option value="" class="text-gray-900">{{ __('Adventure Type') }}</option>
                            @foreach(\App\Models\Category::where('is_active', true)->get() as $cat)
                            <option value="{{ $cat->id }}" class="text-gray-900">{{ __($cat->name) }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gold-400">
                            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    <div class="relative flex-1">
                        <select name="duration" aria-label="{{ __('Choose a trip duration') }}" class="w-full bg-white/10 md:bg-transparent border-0 rounded-2xl md:rounded-none px-6 py-4 text-white text-sm font-bold focus:ring-0 appearance-none cursor-pointer">
                            <option value="" class="text-gray-900">{{ __('How long?') }}</option>
                            <option value="1-3" class="text-gray-900">1-3 {{ __('Days') }}</option>
                            <option value="4-7" class="text-gray-900">4-7 {{ __('Days') }}</option>
                            <option value="8-14" class="text-gray-900">8-14 {{ __('Days') }}</option>
                            <option value="15+" class="text-gray-900">15+ {{ __('Days') }}</option>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gold-400">
                            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    <div class="md:w-48">
                        <button type="submit" class="w-full h-full bg-gold-500 hover:bg-gold-600 text-safari-dark py-4 px-8 rounded-2xl md:rounded-full font-black text-xs uppercase tracking-widest flex items-center justify-center gap-2 shadow-xl transition-all active:scale-95 group">
                            <svg class="w-4 h-4 group-hover:scale-110 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            {{ __('SEARCH') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ========== 1.5 WHAT WE ARRANGE (NO UNVERIFIED STATISTICS) ========== --}}
<section class="py-8 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="sr-only">{{ __('What Twina Safaris arranges') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
            <p class="text-sm md:text-base text-gray-600 font-medium text-center">{{ __('Based in Tanzania') }}</p>
            <p class="text-sm md:text-base text-gray-600 font-medium text-center">{{ __('Tailor-made itineraries') }}</p>
            <p class="text-sm md:text-base text-gray-600 font-medium text-center">{{ __('Clear written quotes') }}</p>
            <p class="text-sm md:text-base text-gray-600 font-medium text-center">{{ __('Responsible travel practices') }}</p>
        </div>
    </div>
</section>

{{-- ========== 2. FEATURED PACKAGE (TOURRADAR SPOTLIGHT STYLE) ========== --}}
@if(isset($heroTour) && $heroTour)
<section class="py-16 md:py-20 bg-stone-100/70 border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Section Header --}}
        <div class="text-center mb-8 md:mb-10">
            <span class="text-amber-700 text-xs font-black uppercase tracking-[0.3em] block mb-1">Festive Season Expedition</span>
            <h2 class="font-display text-3xl md:text-4xl font-black text-stone-900">Featured Tour Spotlight</h2>
            <div class="w-12 h-1 bg-amber-500 rounded-full mx-auto mt-3"></div>
        </div>

        @php
            $heroText = function ($value, string $separator = ', '): string {
                if (is_array($value)) {
                    return trim(implode($separator, array_filter(array_map('strval', $value), 'strlen')));
                }
                return trim((string) ($value ?? ''));
            };
            $heroDayTitle = function ($title) use ($heroText): string {
                $title = $heroText(is_array($title) ? $title : [$title]);
                return trim(preg_replace('/^\s*day\s*\d+\s*[:.\-–—]\s*/i', '', $title) ?: $title);
            };

            $heroInclusions = $heroTour->translate('inclusions');
            $heroInclusions = is_array($heroInclusions)
                ? array_values(array_filter(array_map(fn ($item) => $heroText($item), $heroInclusions), 'strlen'))
                : [];

            $heroItinerary = $heroTour->translate('itinerary');
            $heroItinerary = is_array($heroItinerary) ? array_values($heroItinerary) : [];

            // Responsive variants exist only for the restored spotlight hero.
            $heroHasResponsive = ($heroTour->featured_image ?? '') === 'tours/christmas-safari/hero.webp';
            $heroSrcset = $heroHasResponsive
                ? asset('storage/tours/christmas-safari/hero-480.webp').' 480w, '
                  .asset('storage/tours/christmas-safari/hero-960.webp').' 960w, '
                  .$heroTour->featured_image_url.' 1600w'
                : '';

            // Never fabricate ratings. Only approved reviews count as genuine.
            $heroReviewCount = (int) ($heroTour->review_count ?? 0);
            $heroRating = (float) ($heroTour->average_rating ?? 0);
        @endphp

        {{-- TourRadar Style Horizontal Expedition Card --}}
        <div class="bg-white border border-[#e8dfcf] rounded-[2.5rem] shadow-xl p-6 md:p-8 overflow-hidden hover:border-[#b8920d]/50 transition-all">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                {{-- Block 1: Photo Slideshow (4 Cols) --}}
                <div class="lg:col-span-4 relative flex flex-col" x-data="{
                    activeSlide: 0,
                    slides: [
                        '{{ $heroTour->featured_image_url }}',
                        '{{ \App\Helpers\AssetHelper::getBannerUrl('serengeti_bg') }}',
                        '{{ \App\Helpers\AssetHelper::getBannerUrl('ngorongoro_bg') }}',
                        '{{ \App\Helpers\AssetHelper::getBannerUrl('zanzibar_bg') }}'
                    ],
                    srcsets: [
                        '{{ $heroSrcset }}', '', '', ''
                    ],
                    init() {
                        setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 5000);
                    }
                }">
                    <div class="relative rounded-2xl overflow-hidden shadow-md h-64 sm:h-72 lg:h-80 bg-stone-900 border border-stone-200">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="activeSlide === index"
                                 x-transition:enter="transition ease-out duration-1000"
                                 x-transition:enter-start="opacity-0 scale-105"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute inset-0 w-full h-full">
                                <img :src="slide"
                                     :srcset="srcsets[index] || null"
                                     sizes="(max-width: 1024px) 100vw, 33vw"
                                     width="1600" height="1068"
                                     class="w-full h-full object-cover"
                                     alt="{{ $heroTour->translate('title') }} - Twina Safaris featured expedition"
                                     :loading="index === 0 ? 'eager' : 'lazy'"
                                     :fetchpriority="index === 0 ? 'high' : 'auto'"
                                     decoding="async">
                            </div>
                        </template>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent pointer-events-none"></div>

                        {{-- Floating Badges --}}
                        <div class="absolute top-3 left-3 z-10">
                            <span class="px-3 py-1 bg-amber-500 text-stone-950 font-black text-[10px] uppercase rounded-lg shadow-md tracking-wider">
                                FESTIVE HIGHLIGHT
                            </span>
                        </div>

                        <div class="absolute bottom-3 left-3 right-3 z-10 flex justify-between items-center text-white text-xs font-bold bg-black/60 backdrop-blur-sm p-2.5 rounded-xl border border-white/20">
                            <span>{{ $heroTour->duration_text }}</span>
                            @if($heroReviewCount > 0)
                                <span class="text-amber-300 font-extrabold" aria-label="{{ __(':count verified reviews', ['count' => $heroReviewCount]) }}">★ {{ number_format($heroRating, 1) }} ({{ $heroReviewCount }} {{ __('reviews') }})</span>
                            @else
                                <span class="text-amber-200 font-bold uppercase tracking-wider">{{ __('New Tour') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Block 2: Tour Details & Inclusions (5 Cols) --}}
                <div class="lg:col-span-5 space-y-4">
                    <div>
                        <div class="flex items-center gap-2 text-stone-500 text-xs font-semibold mb-1">
                            <span>{{ $heroTour->destination?->name ?? 'Tanzania' }}</span>
                            <span>•</span>
                            <span class="text-amber-800 font-bold">{{ $heroTour->category?->name ?? 'Festive Safari' }}</span>
                        </div>
                        <h3 class="font-display text-2xl md:text-3xl font-black text-stone-900 leading-tight">
                            {{ $heroTour->translate('title') }}
                        </h3>
                    </div>

                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed line-clamp-3">
                        {{ $heroTour->translate('short_description') ?: __('Celebrate the festive season with an unforgettable adventure in Tanzania. From the wildlife-rich Serengeti to the Ngorongoro Crater and Zanzibar beaches.') }}
                    </p>

                    {{-- What's Included Checkmarks --}}
                    @if(count($heroInclusions) > 0)
                    <div>
                        <span class="block text-[10px] font-black uppercase tracking-wider text-stone-400 mb-2">What is included:</span>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-semibold text-stone-800">
                            @foreach(array_slice($heroInclusions, 0, 4) as $inc)
                            <li class="flex items-start gap-2">
                                <span class="text-amber-700 font-bold shrink-0">✓</span>
                                <span class="line-clamp-1">{{ $inc }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @else
                    <div>
                        <span class="block text-[10px] font-black uppercase tracking-wider text-stone-400 mb-2">What is included:</span>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-semibold text-stone-800">
                            <li class="flex items-start gap-2"><span class="text-amber-700 font-bold shrink-0">✓</span><span>Serengeti Wildebeest Migration</span></li>
                            <li class="flex items-start gap-2"><span class="text-amber-700 font-bold shrink-0">✓</span><span>Ngorongoro Crater Game Drive</span></li>
                            <li class="flex items-start gap-2"><span class="text-amber-700 font-bold shrink-0">✓</span><span>Festive Holiday Celebration</span></li>
                            <li class="flex items-start gap-2"><span class="text-amber-700 font-bold shrink-0">✓</span><span>Zanzibar Beach Relaxation</span></li>
                        </ul>
                    </div>
                    @endif

                    {{-- Route Timeline Summary --}}
                    @if(count($heroItinerary) > 0)
                    <div class="pt-2 border-t border-stone-100" x-data="{ openRoute: false }">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-stone-400">Route summary:</span>
                            <a href="{{ route('tours.show', ['type' => $heroTour->item_type ?? 'tour', 'slug' => $heroTour->slug]) }}" class="inline-flex min-h-[44px] items-center text-[10px] font-bold text-amber-800 hover:underline uppercase">
                                {{ __('See full itinerary') }}
                            </a>
                        </div>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-bold text-stone-700">
                            @foreach(array_slice($heroItinerary, 0, 5) as $day)
                            <span class="px-2.5 py-1 bg-stone-100 border border-stone-200/80 rounded-lg">
                                Day {{ $loop->iteration }}: {{ $heroDayTitle($day['title'] ?? '') }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Block 3: Pricing & Action Box (3 Cols) --}}
                <div class="lg:col-span-3 bg-[#fffdfa] border border-[#f3e8d3] rounded-2xl p-6 flex flex-col justify-between space-y-5 text-center shadow-xs">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-stone-400 block mb-1">{{ __('Local Safari Specialists') }}</span>
                        <span class="font-bold text-stone-900 text-xs block mb-3">Twina Safaris Tanzania</span>

                        <div class="p-3 bg-amber-50/60 border border-amber-200/60 rounded-xl mb-2">
                            <span class="text-[10px] uppercase font-bold text-stone-400 block">Starting From</span>
                            <span class="text-3xl font-black text-stone-900 leading-none">{{ $heroTour->display_price_formatted }}</span>
                            <span class="text-[10px] text-stone-500 font-semibold block mt-1">per person sharing</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <a href="{{ route('booking.create', $heroTour->slug) }}" class="btn-gold w-full block text-center py-3.5 rounded-xl font-black text-xs uppercase tracking-wider shadow-md">
                            {{ __('BOOK THIS TOUR') }}
                        </a>
                        <a href="{{ route('tours.show', ['type' => $heroTour->item_type ?? 'tour', 'slug' => $heroTour->slug]) }}" class="min-h-[44px] w-full block text-center py-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs uppercase tracking-wider transition-colors border border-stone-200">
                            {{ __('TOUR DETAILS') }}
                        </a>
                        <a href="{{ route('tours.index') }}" class="min-h-[44px] w-full block text-center py-2.5 rounded-xl border border-stone-300 text-stone-700 font-bold text-xs uppercase tracking-wider hover:bg-stone-100 transition-colors">
                            {{ __('EXPLORE ALL TOURS') }}
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endif

{{-- ========== 3. MOUNT KILIMANJARO (REDESIGNED COMPACT 2-COLUMN) ========== --}}
<section class="py-12 bg-safari-dark relative overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <img src="{{ \App\Helpers\AssetHelper::getBannerUrl('kilimanjaro_bg') }}" width="1920" height="800" class="w-full h-full object-cover" alt="Kilimanjaro Background" loading="lazy" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-b from-safari-dark via-transparent to-safari-dark"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        @php
            $kilimanjaroTours = \App\Models\Tour::published()
                ->where(function($q) {
                    $q->whereHas('category', function($catQ) {
                        $catQ->where('slug', 'like', '%kilimanjaro%');
                    })->orWhere('tour_type', 'kilimanjaro-trekking')
                      ->orWhere('title', 'like', '%Kilimanjaro%')
                      ->orWhere('title', 'like', '%Machame%')
                      ->orWhere('title', 'like', '%Marangu%')
                      ->orWhere('title', 'like', '%Lemosho%')
                      ->orWhere('title', 'like', '%Rongai%');
                })->get();

            $routesDef = [
                [
                    'key' => 'machame',
                    'name' => __('Machame Route'),
                    'alias' => __('Whiskey Route'),
                    'default_days' => '7 ' . __('Days'),
                    'default_difficulty' => __('Challenging'),
                    'badge_color' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                ],
                [
                    'key' => 'marangu',
                    'name' => __('Marangu Route'),
                    'alias' => __('Coca-Cola Route'),
                    'default_days' => '6 ' . __('Days'),
                    'default_difficulty' => __('Moderate'),
                    'badge_color' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                ],
                [
                    'key' => 'lemosho',
                    'name' => __('Lemosho Route'),
                    'alias' => __('Scenic Route'),
                    'default_days' => '8 ' . __('Days'),
                    'default_difficulty' => __('High Success'),
                    'badge_color' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                ],
                [
                    'key' => 'rongai',
                    'name' => __('Rongai Route'),
                    'alias' => __('Northern Route'),
                    'default_days' => '7 ' . __('Days'),
                    'default_difficulty' => __('Moderate'),
                    'badge_color' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                ],
            ];

            $fallbackUrl = route('tours.index', ['tour_type' => 'kilimanjaro-trekking']);

            $routes = array_map(function($r) use ($kilimanjaroTours, $fallbackUrl) {
                $matched = $kilimanjaroTours->first(function($t) use ($r) {
                    return stripos($t->title, $r['key']) !== false || stripos($t->slug, $r['key']) !== false;
                });

                if ($matched) {
                    $url = route('tours.show', ['type' => $matched->item_type ?? 'tour', 'slug' => $matched->slug]);
                    $days = $matched->duration_days ? ($matched->duration_days . ' ' . __('Days')) : $r['default_days'];
                    $difficulty = $matched->difficulty_level ? ucfirst(__($matched->difficulty_level)) : $r['default_difficulty'];
                } else {
                    $url = $fallbackUrl;
                    $days = $r['default_days'];
                    $difficulty = $r['default_difficulty'];
                }

                return array_merge($r, [
                    'url' => $url,
                    'days' => $days,
                    'difficulty' => $difficulty,
                ]);
            }, $routesDef);
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Left Column: Text, Stats, and CTA --}}
            <div class="lg:col-span-5 flex flex-col text-left">
                <span class="inline-block text-gold-400 text-xs md:text-sm font-black uppercase tracking-[0.4em] mb-3">
                    {{ __('The Roof of Africa') }}
                </span>
                <h2 class="font-display text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    {{ __('Conquer') }} <span class="italic text-gold-500">{{ __('Mt. Kilimanjaro') }}</span>: {{ __('The Ultimate Bucket-List Trek') }}
                </h2>
                <p class="text-gold-300 text-sm md:text-base font-display italic mb-6 leading-relaxed">
                    "{{ __('This is your chance to do something extraordinary. Lace up your boots, pack your determination, and let’s claim the Roof of Africa together.') }}"
                </p>

                {{-- Stats --}}
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <div class="flex items-center gap-3 px-5 py-2.5 bg-white/5 border border-white/10 rounded-2xl backdrop-blur-md">
                        <span class="text-gold-400 font-black text-lg md:text-xl">5,895m</span>
                        <span class="text-gray-300 text-[9px] font-black uppercase tracking-widest leading-tight">{{ __('Peak Elevation') }}</span>
                    </div>
                    <div class="flex items-center gap-3 px-5 py-2.5 bg-white/5 border border-white/10 rounded-2xl backdrop-blur-md">
                        <span class="text-gold-400 font-black text-lg md:text-xl">5–10</span>
                        <span class="text-gray-300 text-[9px] font-black uppercase tracking-widest leading-tight">{{ __('Route days') }}</span>
                    </div>
                </div>

                {{-- CTA Button --}}
                <div>
                    <a href="{{ route('tours.index', ['tour_type' => 'kilimanjaro-trekking']) }}" class="btn-gold w-full sm:w-auto px-8 py-4 rounded-full text-xs md:text-sm font-black uppercase tracking-widest transition-all hover:scale-105 inline-flex items-center justify-center gap-3 shadow-lg">
                        {{ __('Explore All Packages') }}
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>

            {{-- Right Column: 4 Route Cards (2x2 Grid on desktop, horizontal scroll on mobile) --}}
            <div class="lg:col-span-7">
                <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 pt-1 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-2 lg:gap-5 scrollbar-none">
                    @foreach($routes as $r)
                    <a href="{{ $r['url'] }}" class="snap-start shrink-0 w-[82%] sm:w-auto bg-white/5 hover:bg-white/10 border border-white/10 hover:border-gold-500/50 rounded-2xl p-5 md:p-6 backdrop-blur-md transition-all duration-300 transform hover:-translate-y-1 group flex flex-col justify-between shadow-lg">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-full border {{ $r['badge_color'] }}">
                                    {{ $r['difficulty'] }}
                                </span>
                                <span class="text-xs font-bold text-gold-400 flex items-center gap-1.5 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $r['days'] }}
                                </span>
                            </div>
                            <h3 class="text-white font-bold text-lg leading-tight group-hover:text-gold-400 transition-colors">
                                {{ $r['name'] }}
                            </h3>
                            <p class="text-gray-400 text-xs font-medium tracking-wide mt-1">
                                {{ $r['alias'] }}
                            </p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-white/5 flex items-center justify-between text-xs font-semibold text-gray-300 group-hover:text-white transition-colors">
                            <span>{{ __('Explore Route') }}</span>
                            <svg class="w-4 h-4 text-gold-400 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== 3.5 WHY CHOOSE US SECTION (COMPACT UNIFIED BOX) ========== --}}
<section class="pt-10 pb-6 md:pt-12 md:pb-8 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="bg-[#fcfaf7] rounded-[2rem] p-8 md:p-12 border border-stone-200/70 shadow-md relative overflow-hidden group">
            {{-- Decorative background accent --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-gold-500/5 rounded-full -mr-32 -mt-32 transition-transform duration-1000 group-hover:scale-110"></div>

            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
                {{-- Title Part --}}
                <div class="lg:w-1/3 text-center lg:text-left relative z-10">
                    <h2 class="font-display text-4xl md:text-5xl font-black text-safari-dark leading-[1.1]">Why Journey <br class="hidden lg:block"> With Us?</h2>
                    <div class="w-16 h-1.5 bg-gold-500 mt-5 mx-auto lg:mx-0 rounded-full"></div>
                </div>

                {{-- Features Part --}}
                <div class="lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-8 relative z-10">
                    {{-- USP 1 --}}
                    <div class="group/item border-l-2 border-gold-500/30 pl-6 hover:border-gold-500 transition-all duration-500 bg-white/50 p-5 rounded-r-2xl hover:bg-white hover:shadow-md">
                        <span class="text-[10px] font-black text-gold-600 uppercase tracking-[0.3em] mb-2 block">{{ __('Excellence') }}</span>
                        <h3 class="font-black text-gray-900 text-lg mb-2 uppercase tracking-tighter">{{ __('Expert Local Guides') }}</h3>
                        <p class="text-gray-600 text-xs leading-relaxed font-medium">
                            {{ __('Travel with local, English-speaking guides who know the parks, wildlife behaviour and seasonal migration patterns, and who explain what you are seeing as you go.') }}
                        </p>
                    </div>

                    {{-- USP 2 --}}
                    <div class="group/item border-l-2 border-gold-500/30 pl-6 hover:border-gold-500 transition-all duration-500 bg-white/50 p-5 rounded-r-2xl hover:bg-white hover:shadow-md">
                        <span class="text-[10px] font-black text-gold-600 uppercase tracking-[0.3em] mb-2 block">{{ __('Bespoke') }}</span>
                        <h3 class="font-black text-gray-900 text-lg mb-2 uppercase tracking-tighter">{{ __('Tailor-Made Safaris') }}</h3>
                        <p class="text-gray-600 text-xs leading-relaxed font-medium">
                            {{ __('We believe no two travelers are the same, and neither should their journeys be. Our expert consultants work tirelessly with you to craft bespoke itineraries that match your specific pace, personal interests, and budget. From private photography expeditions to multi-generational family adventures, we personalize every detail to create your dream escape.') }}
                        </p>
                    </div>

                    {{-- USP 3 --}}
                    <div class="group/item border-l-2 border-gold-500/30 pl-6 hover:border-gold-500 transition-all duration-500 bg-white/50 p-6 rounded-r-2xl hover:bg-white hover:shadow-md">
                        <span class="text-[10px] font-black text-gold-600 uppercase tracking-[0.3em] mb-2 block">{{ __('Value') }}</span>
                        <h3 class="font-black text-gray-900 text-lg mb-2 uppercase tracking-tighter">{{ __('Direct Local Pricing') }}</h3>
                        <p class="text-gray-600 text-xs leading-relaxed font-medium">
                            {{ __('We arrange the vehicle, guide and accommodation as one itinerary, so your quote clearly shows what is included and there are no hidden middleman charges.') }}
                        </p>
                    </div>

                    {{-- USP 4 --}}
                    <div class="group/item border-l-2 border-gold-500/30 pl-6 hover:border-gold-500 transition-all duration-500 bg-white/50 p-5 rounded-r-2xl hover:bg-white hover:shadow-md">
                        <span class="text-[10px] font-black text-gold-600 uppercase tracking-[0.3em] mb-2 block">{{ __('Reliability') }}</span>
                        <h3 class="font-black text-gray-900 text-lg mb-2 uppercase tracking-tighter">{{ __('In-Trip Support') }}</h3>
                        <p class="text-gray-600 text-xs leading-relaxed font-medium">
                            {{ __('Before you travel you receive a written itinerary and a contact number. During the trip your guide handles the daily plan, transfers and any changes caused by weather or road conditions.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== 4. FEATURED TOURS (SPECIALIST 4-COLUMN CARD GRID) ========== --}}
@if(isset($featuredTours) && $featuredTours->count() > 0)
<section class="pt-6 pb-12 md:pt-8 md:pb-16 bg-stone-100/70 border-t border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10 md:mb-14">
            <span class="text-gold-600 text-xs font-black uppercase tracking-[0.3em] mb-2 block">Handpicked Journeys</span>
            <h2 class="font-display text-3xl md:text-5xl font-black text-gray-900 mb-3">Featured Tanzania Safari Packages</h2>
            <p class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto font-normal">
                Explore tailor-made Tanzania safari itineraries and Kilimanjaro trekking routes arranged by a local team, with clear inclusions and dates.
            </p>
            <div class="w-16 h-1 bg-gold-500 mt-5 rounded-full mx-auto"></div>
        </div>

        {{-- 4 Columns Specialist Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 md:gap-4">
            @foreach($featuredTours as $tour)
                @php
                    $rawTitle = $tour->translate('title') ?: $tour->title;
                    $titleStr = \App\Helpers\AssetHelper::asString($rawTitle);

                    $rawDesc = $tour->translate('short_description') ?: $tour->short_description;
                    $descStr = \App\Helpers\AssetHelper::asString($rawDesc);
                @endphp
                <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug]) }}"
                   class="group relative block w-full rounded-md md:rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 h-56 sm:h-60 md:h-64 bg-stone-900 border border-stone-800/50">

                    {{-- Background Cover Image with Zoom Effect --}}
                    <img src="{{ $tour->featured_image_url }}"
                         width="800" height="600"
                         alt="{{ $titleStr }} - Tanzania safari and trekking expedition"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                         loading="lazy" decoding="async">

                    {{-- Dark Overlay Gradient for Readable Text --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-black/20 group-hover:from-black/90 transition-all pointer-events-none"></div>

                    {{-- Price Tag Badge at TOP RIGHT --}}
                    <div class="absolute top-2.5 right-2.5 z-10">
                        <span class="inline-block bg-[#f8b218] text-stone-950 font-black text-[10px] sm:text-[11px] px-2.5 py-1 rounded shadow-md uppercase tracking-wider">
                            From {{ $tour->display_price_formatted }}*
                        </span>
                    </div>

                    {{-- Centered Text Content (Title & Subtitle) --}}
                    <div class="absolute inset-x-0 bottom-0 top-0 p-4 pb-5 flex flex-col justify-end items-center text-center z-10 pointer-events-none">
                        <h3 class="font-black text-white text-xs sm:text-sm md:text-base leading-tight uppercase tracking-tight group-hover:text-amber-300 transition-colors drop-shadow-md max-w-[88%]">
                            {{ $titleStr }}
                        </h3>
                        @if($descStr)
                        <p class="text-stone-200 text-[11px] sm:text-xs font-normal leading-snug line-clamp-2 max-w-[92%] mt-1 drop-shadow-xs">
                            {{ $descStr }}
                        </p>
                        @endif
                    </div>

                    {{-- White Circle Arrow Button at Bottom Right --}}
                    <div class="absolute bottom-2.5 right-2.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-stone-950 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 group-hover:bg-[#f8b218] transition-all duration-300 z-10">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-stone-950" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('tours.index') }}" class="btn-gold px-8 py-3.5 rounded-full text-xs font-black uppercase tracking-widest inline-flex items-center gap-2 group shadow-lg">
                View All Packages
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ========== 5. WHAT TRAVELERS SAY (REAL PUBLISHED TESTIMONIALS ONLY) ========== --}}
@if($testimonials->isNotEmpty())
<section class="py-10 px-4 md:px-8 bg-[#12110e] text-[#faf0d9] border-t border-white/5 relative">
    <div class="max-w-7xl mx-auto">
        {{-- Section Header --}}
        <div class="flex items-baseline justify-between mb-2">
            <h2 class="font-display text-2xl md:text-4xl font-bold text-[#faf0d9] tracking-tight">
                {{ __('What Travelers Say') }}
            </h2>
            <div class="text-xs md:text-sm font-semibold text-[#e5b842] flex items-center gap-1.5 shrink-0">
                <span class="text-[#e5b842]">★</span> {{ number_format($testimonialAverage, 1) }} {{ __('from') }} {{ $testimonialCount }} {{ $testimonialCount === 1 ? __('guest review') : __('guest reviews') }}
            </div>
        </div>

        {{-- Golden Divider Line --}}
        <div class="w-full border-b border-[#d4af37]/70 mt-2 mb-6"></div>

        {{-- 3-Column Card Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4.5 md:gap-5">
            @foreach($testimonials as $rev)
            <div class="bg-[#1a1915] border border-white/10 border-l-[3px] border-l-[#d4af37] rounded-xl p-[18px] flex flex-col justify-between shadow-lg hover:border-white/20 transition-all duration-300">
                <div>
                    {{-- Stars come from the real published testimonial --}}
                    <div class="flex text-[#e5b842] gap-1 mb-3">
                        @for($s=0; $s<(int) $rev->rating; $s++)
                            <svg class="w-3.5 h-3.5 fill-current" aria-hidden="true"><use href="#star"/></svg>
                        @endfor
                    </div>

                    {{-- Review Content --}}
                    <p class="text-[#e2ded6] text-[0.92rem] leading-relaxed mb-4 font-normal">
                        {{ $rev->content }}
                    </p>
                </div>

                {{-- Author Profile --}}
                <div class="flex items-center gap-3 pt-2">
                    <div class="w-9 h-9 rounded-full bg-[#2a2416] border border-[#d4af37]/80 flex items-center justify-center text-[#e5b842] font-bold text-xs shrink-0">
                        {{ mb_strtoupper(mb_substr((string) $rev->name, 0, 2)) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-[#faf0d9] text-sm leading-tight block">
                            {{ $rev->name }}
                        </h3>
                        <span class="text-[#d4af37] text-xs font-medium block mt-0.5">
                            {{ $rev->location ?: __('Guest') }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- SVG Star Definition Symbol --}}
    <svg style="display:none">
        <symbol id="star" viewBox="0 0 24 24">
            <path fill="currentColor" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </symbol>
    </svg>
</section>
@endif

{{-- ========== 6. SAFARI JOURNAL (BLOG) ========== --}}
@if(isset($latestPosts) && $latestPosts->count() > 0)
<section id="blog" class="py-20 bg-stone-100/70 border-t border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <span class="text-gold-600 text-xs font-black uppercase tracking-[0.3em] mb-2 block">Safari Journal</span>
            <h2 class="font-display text-3xl md:text-5xl font-black text-gray-900 mb-3">Latest Stories & Insights</h2>
            <p class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto font-normal">Explore expert travel guides, safari tips, and breathtaking photography from Tanzania.</p>
            <div class="w-16 h-1 bg-gold-500 mt-5 rounded-full mx-auto"></div>
        </div>

        {{-- Specialist Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
            @foreach($latestPosts as $post)
                @php
                    $rawTitle = $post->translate('title') ?: $post->title;
                    $titleStr = \App\Helpers\AssetHelper::asString($rawTitle);

                    $rawExcerpt = $post->translate('excerpt') ?: $post->excerpt;
                    $excerptStr = \App\Helpers\AssetHelper::asString($rawExcerpt);
                @endphp
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="group relative block w-full rounded-md md:rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 h-60 sm:h-64 bg-stone-900 border border-stone-800/50">

                    {{-- Background Cover Image with Zoom Effect --}}
                    <img src="{{ $post->featured_image_url }}"
                         width="800" height="600"
                         alt="{{ \App\Helpers\AssetHelper::asString($post->title) }} - Twina Safaris travel article"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                         loading="lazy" decoding="async">

                    {{-- Dark Overlay Gradient for Readable Text --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-black/20 group-hover:from-black/90 transition-all pointer-events-none"></div>

                    {{-- Category Badge at TOP RIGHT --}}
                    <div class="absolute top-2.5 right-2.5 z-10">
                        <span class="inline-block bg-[#f8b218] text-stone-950 font-black text-[10px] sm:text-[11px] px-2.5 py-1 rounded shadow-md uppercase tracking-wider">
                            {{ $post->category->name ?? 'BLOG' }}
                        </span>
                    </div>

                    {{-- Centered Text Content (Title & Excerpt) --}}
                    <div class="absolute inset-x-0 bottom-0 top-0 p-4 pb-5 flex flex-col justify-end items-center text-center z-10 pointer-events-none">
                        <h3 class="font-black text-white text-xs sm:text-sm md:text-base leading-tight uppercase tracking-tight group-hover:text-amber-300 transition-colors drop-shadow-md max-w-[88%]">
                            {{ $titleStr }}
                        </h3>
                        @if($excerptStr)
                        <p class="text-stone-200 text-[11px] sm:text-xs font-normal leading-snug line-clamp-2 max-w-[92%] mt-1 drop-shadow-xs">
                            {{ $excerptStr }}
                        </p>
                        @endif
                    </div>

                    {{-- White Circle Arrow Button at Bottom Right --}}
                    <div class="absolute bottom-2.5 right-2.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-stone-950 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 group-hover:bg-[#f8b218] transition-all duration-300 z-10">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-stone-950" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('blog.index') }}" class="btn-gold px-8 py-3.5 rounded-full text-xs font-black uppercase tracking-widest inline-flex items-center gap-2 group shadow-lg">
                View All Stories
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ========== 8. WHY TRAVEL WITH A LOCAL TEAM ========== --}}
<section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8">
            <div class="bg-[#fcfaf7] border border-gray-100 rounded-2xl p-6 text-center">
                <span class="text-sm md:text-base text-gray-700 font-medium">{{ __('Based in Tanzania') }}</span>
            </div>
            <div class="bg-[#fcfaf7] border border-gray-100 rounded-2xl p-6 text-center">
                <span class="text-sm md:text-base text-gray-700 font-medium">{{ __('Tailor-made itineraries') }}</span>
            </div>
            <div class="bg-[#fcfaf7] border border-gray-100 rounded-2xl p-6 text-center">
                <span class="text-sm md:text-base text-gray-700 font-medium">{{ __('Responsible travel practices') }}</span>
            </div>
        </div>
    </div>
</section>

{{-- ========== 8.4 OUR TRUSTED PARTNERS ========== --}}
@include('public.partials.trusted-partners')

{{-- ========== 8.5 FREQUENTLY ASKED QUESTIONS (GLOBAL Q&A BASE) ========== --}}
@if(isset($faqs) && $faqs->count() > 0)
<section class="py-16 md:py-20 bg-stone-100/70 border-t border-stone-200/80">
    <div class="max-w-5xl mx-auto px-4">
        <div class="text-center mb-10 md:mb-12">
            <span class="text-gold-600 text-xs font-black uppercase tracking-[0.3em] mb-2 block">{{ __('Help & Knowledge Base') }}</span>
            <h2 class="font-display text-3xl md:text-5xl font-black text-stone-900 mb-3">{{ __('Frequently Asked Questions') }}</h2>
            <p class="text-stone-600 text-sm md:text-base max-w-2xl mx-auto font-normal">{{ __('Find answers to common questions about safari bookings, travel advice, and Tanzania adventures.') }}</p>
            <div class="w-16 h-1 bg-gold-500 mt-5 rounded-full mx-auto"></div>
        </div>

        <div class="space-y-3">
            @foreach($faqs as $faq)
            <div x-data="{ open: false }" class="bg-white border border-[#e8dfcf] rounded-2xl overflow-hidden shadow-xs hover:border-[#b8920d]/60 transition-all">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="home-faq-{{ $loop->index }}" class="w-full text-left p-5 md:p-6 font-bold text-stone-900 text-sm sm:text-base flex items-center justify-between cursor-pointer hover:bg-stone-50/50 transition-colors">
                    <span>{{ $faq->translate('question') ?: $faq->question }}</span>
                    <span class="text-[#8A6D0B] text-xl font-bold ml-2 shrink-0 transition-transform duration-200" :class="open ? 'rotate-45' : ''" aria-hidden="true">+</span>
                </button>
                <div id="home-faq-{{ $loop->index }}" x-show="open" x-collapse x-cloak class="px-5 pb-5 pt-1 text-stone-600 text-xs sm:text-sm leading-relaxed border-t border-[#e8dfcf]/60 bg-[#fffdf9]">
                    {!! $faq->translate('answer') ?: $faq->answer !!}
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('faqs.index') }}" class="btn-gold px-8 py-3.5 rounded-full text-xs font-black uppercase tracking-widest inline-flex items-center gap-2 group shadow-lg">
                {{ __('View All FAQs') }}
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('guides.safari-cost') }}" class="text-xs font-bold text-[#8A6D0B] hover:text-gold-600">{{ __('Safari costs') }}</a>
                <span class="text-stone-300" aria-hidden="true">·</span>
                <a href="{{ route('guides.best-time') }}" class="text-xs font-bold text-[#8A6D0B] hover:text-gold-600">{{ __('Best time to visit') }}</a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ========== 7. HOME FOOTER BANNER ========== --}}
<section class="relative h-[60vh] min-h-[500px] flex items-center overflow-hidden bg-safari-dark">
    <img src="{{ \App\Helpers\AssetHelper::getBannerUrl('home_footer_banner') }}" width="1920" height="600" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Twina Safaris Africa" loading="lazy" decoding="async">
    <div class="absolute inset-0 bg-gradient-to-t from-safari-dark via-transparent to-transparent"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 text-center">
        <h2 class="font-display text-5xl md:text-8xl text-white font-black mb-10 leading-tight drop-shadow-2xl">Start Your <span class="text-gold-400 italic">Legacy</span> Today</h2>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-8">
            <a href="{{ route('tours.index') }}" class="btn-gold px-14 py-6 rounded-full text-xl font-black shadow-2xl transition-all hover:scale-110 active:scale-95">Explore All Tours</a>
            <a href="{{ route('custom-safari.create') }}" class="bg-white/10 backdrop-blur-lg border-2 border-white/20 text-white hover:bg-white hover:text-safari-dark px-14 py-6 rounded-full text-xl font-black transition-all">Plan Custom Trip</a>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function initSeasonIndicator() {
        const containers = [document.getElementById('green-container'), document.getElementById('yellow-container'), document.getElementById('red-container')];
        const month = new Date().getMonth() + 1;
        let activeIdx = [6,7,8,9,10].includes(month) ? 0 : ([1,2,11,12].includes(month) ? 1 : 2);
        containers.forEach((c, i) => { if(c) c.style.display = (i === activeIdx) ? 'block' : 'none'; });
    }
    initSeasonIndicator();
});
</script>
@endsection
