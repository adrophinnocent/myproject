@extends('admin.layouts.app')

@section('title', 'Preview Package')
@section('page-title', 'Preview Package')

@php
    $images = $tourPackage->getImageUrls();
    $hero = $images[0] ?? null;
    $itinerary = $tourPackage->getItinerary();
    $faqs = $tourPackage->getFaqs();
    $highlights = $tourPackage->getHighlights();
    $inclusions = $tourPackage->getInclusions();
    $exclusions = $tourPackage->getExclusions();
    $whatToBring = $tourPackage->getWhatToBring();
    $goodToKnow = $tourPackage->getGoodToKnow();
    $parent = $tourPackage->parentItem();
@endphp

@push('admin-head')
<style>[x-cloak]{display:none!important}</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="glass-card p-4 sm:p-5">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-400/80 mb-1">Admin Preview</p>
                <h2 class="font-serif text-2xl font-bold text-white">{{ $tourPackage->name }}</h2>
                <div class="flex flex-wrap items-center gap-2 mt-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $tourPackage->is_published ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/10 text-slate-300 border border-slate-400/20' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $tourPackage->is_published ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                        {{ $tourPackage->is_published ? 'Published' : 'Draft' }}
                    </span>
                    @if($tourPackage->is_featured)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500/15 text-amber-200 border border-amber-400/30">Featured</span>
                    @endif
                    @if($parent)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/5 text-slate-300 border border-white/10">
                            {{ $tourPackage->safari_id ? 'Safari' : 'Tour' }}: {{ $parent->title }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.tour-packages.edit', $tourPackage) }}" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">Edit Package</a>

                <form method="POST" action="{{ route('admin.tour-packages.toggle-publish', $tourPackage) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider border {{ $tourPackage->is_published ? 'border-slate-400/25 bg-slate-500/10 text-slate-200 hover:bg-slate-500/20' : 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200 hover:bg-emerald-500/25' }}">
                        {{ $tourPackage->is_published ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.tour-packages.toggle-feature', $tourPackage) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider border {{ $tourPackage->is_featured ? 'border-amber-400/40 bg-amber-500/20 text-amber-200' : 'border-white/15 bg-white/5 text-slate-300 hover:text-amber-200' }}">
                        {{ $tourPackage->is_featured ? 'Unfeature' : 'Feature' }}
                    </button>
                </form>

                <a href="{{ route('admin.tour-packages.index') }}" class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white text-[10px] font-black uppercase tracking-wider">Back</a>
            </div>
        </div>

        {{-- Language switcher: only languages with usable translations are shown. --}}
        <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-white/10">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mr-1">Preview language</span>
            @foreach($availableLocales as $availableLocale)
                <a href="{{ route('admin.tour-packages.preview', ['tourPackage' => $tourPackage, 'locale' => $availableLocale]) }}"
                   class="px-3 py-1.5 rounded-lg border text-[10px] font-black uppercase tracking-wider {{ $locale === $availableLocale ? 'bg-amber-500/20 text-amber-200 border-amber-400/40' : 'border-white/10 text-slate-400 hover:text-white hover:border-amber-400/30' }}">
                    {{ \App\Helpers\LocaleHelper::label($availableLocale) }}
                </a>
            @endforeach
            @if(count($availableLocales) === 1)
                <span class="text-[10px] text-slate-500 italic">Only English is available. Add a translation with a name and description to advertise another language.</span>
            @endif
        </div>
    </div>

    {{-- Hero --}}
    <div class="glass-card overflow-hidden">
        @if($hero)
            <div class="relative h-56 sm:h-72 lg:h-80 bg-[#0b2b21]">
                <img src="{{ $hero }}" alt="{{ $tourPackage->getMetaTitle() ?: $tourPackage->name }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#061812] via-[#061812]/30 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-6 lg:p-8">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-300/90 mb-2">{{ $tourPackage->getRouteSummary() ?: 'Guest package' }}</p>
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white max-w-4xl leading-tight">{{ $tourPackage->translate('name') }}</h1>
                    @if($tourPackage->getTagline())
                        <p class="text-sm sm:text-base text-slate-200 mt-3 max-w-2xl">{{ $tourPackage->getTagline() }}</p>
                    @endif
                </div>
            </div>
        @else
            <div class="p-8">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-300/90 mb-2">Guest package preview</p>
                <h1 class="font-serif text-4xl font-bold text-white">{{ $tourPackage->translate('name') }}</h1>
                @if($tourPackage->getTagline())
                    <p class="text-base text-slate-300 mt-3">{{ $tourPackage->getTagline() }}</p>
                @endif
            </div>
        @endif

        <div class="p-6 lg:p-8 grid grid-cols-2 lg:grid-cols-4 gap-4 border-t border-white/10">
            @php
                $facts = [
                    ['label' => 'Duration', 'value' => $tourPackage->getDurationDays() ? $tourPackage->getDurationDays().' days'.($tourPackage->getDurationNights() !== null ? ' / '.$tourPackage->getDurationNights().' nights' : '') : null],
                    ['label' => 'Price', 'value' => $tourPackage->formatted_selling_price],
                    ['label' => 'Deposit', 'value' => number_format($tourPackage->getDepositPercentage(), 0).'%'],
                    ['label' => 'Group size', 'value' => $tourPackage->getGroupSizeMin() || $tourPackage->getGroupSizeMax() ? ($tourPackage->getGroupSizeMin() ?? '?').'–'.($tourPackage->getGroupSizeMax() ?? '?').' guests' : null],
                    ['label' => 'Start', 'value' => $tourPackage->getStartLocation()],
                    ['label' => 'End', 'value' => $tourPackage->getEndLocation()],
                    ['label' => 'Comfort', 'value' => $tourPackage->comfort_level ? str_replace('_', ' ', ucfirst($tourPackage->comfort_level)) : null],
                    ['label' => 'Languages', 'value' => $tourPackage->getLanguages() ? implode(', ', $tourPackage->getLanguages()) : null],
                ];
            @endphp
            @foreach($facts as $fact)
                @if($fact['value'])
                    <div class="rounded-xl border border-white/10 bg-[#061812]/60 p-3">
                        <p class="text-[9px] font-black uppercase tracking-widest text-slate-500">{{ $fact['label'] }}</p>
                        <p class="text-sm font-bold text-slate-100 mt-1 leading-snug">{{ $fact['value'] }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-6 items-start">
        <div class="space-y-6">
            @if($tourPackage->getDescription())
                <section class="glass-card p-6 lg:p-8">
                    <h2 class="font-serif text-2xl text-white mb-4">About this package</h2>
                    <div class="prose prose-invert max-w-none text-sm text-slate-300 leading-relaxed">
                        {!! $tourPackage->getDescription() !!}
                    </div>
                </section>
            @endif

            <section class="glass-card p-6 lg:p-8">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="font-serif text-2xl text-white">Day-by-day itinerary</h2>
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">{{ count($itinerary) }} day{{ count($itinerary) === 1 ? '' : 's' }}</span>
                </div>

                @if(count($itinerary) === 0)
                    <p class="text-sm text-slate-400 italic">No itinerary days are available yet.</p>
                @else
                    <div class="space-y-4">
                        @foreach($itinerary as $day)
                            <div class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 sm:p-5">
                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-stone-950 flex items-center justify-center font-black text-sm shrink-0">
                                        {{ $day['day_number'] }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-base font-bold text-white">{{ $day['title'] ?: 'Day '.$day['day_number'] }}</h3>
                                        @if(!empty($day['destination']))
                                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-300/70 mt-0.5">{{ $day['destination'] }}</p>
                                        @endif
                                        @if(!empty($day['description']))
                                            <p class="text-sm text-slate-300 leading-relaxed mt-2">{{ $day['description'] }}</p>
                                        @endif

                                        @if(!empty($day['activities']))
                                            <div class="flex flex-wrap gap-1.5 mt-3">
                                                @foreach($day['activities'] as $activity)
                                                    <span class="px-2 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-semibold text-slate-300">{{ $activity }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if(!empty($day['optional_activities']))
                                            <p class="text-[11px] text-slate-500 mt-2">Optional: {{ implode(' · ', $day['optional_activities']) }}</p>
                                        @endif

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-4 text-[11px]">
                                            <div class="rounded-lg bg-white/[0.03] border border-white/10 px-3 py-2">
                                                <span class="block text-[9px] font-black uppercase tracking-widest text-slate-500">Accommodation</span>
                                                <span class="block text-slate-200 font-semibold mt-0.5">{{ $day['accommodation'] ?: 'Inherited / not specified' }}</span>
                                            </div>
                                            <div class="rounded-lg bg-white/[0.03] border border-white/10 px-3 py-2">
                                                <span class="block text-[9px] font-black uppercase tracking-widest text-slate-500">Room type</span>
                                                <span class="block text-slate-200 font-semibold mt-0.5">{{ $day['room_type'] ?: 'Not specified' }}</span>
                                            </div>
                                            <div class="rounded-lg bg-white/[0.03] border border-white/10 px-3 py-2">
                                                <span class="block text-[9px] font-black uppercase tracking-widest text-slate-500">Meals</span>
                                                <span class="block text-slate-200 font-semibold mt-0.5">{{ $day['meal_plan'] ?: ($day['meals'] ?: 'Not specified') }}</span>
                                            </div>
                                        </div>

                                        @if(!empty($day['accommodation_notes']))
                                            <p class="text-[11px] text-slate-400 mt-2">{{ $day['accommodation_notes'] }}</p>
                                        @endif
                                        @if(!empty($day['driving_time']))
                                            <p class="text-[11px] text-slate-500 mt-1">Driving time: {{ $day['driving_time'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            @if($highlights || $inclusions || $exclusions || $whatToBring || $goodToKnow)
                <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach([
                        ['title' => 'Highlights', 'items' => $highlights, 'tone' => 'text-amber-200', 'mark' => '★'],
                        ['title' => 'What is included', 'items' => $inclusions, 'tone' => 'text-emerald-200', 'mark' => '✓'],
                        ['title' => 'Not included', 'items' => $exclusions, 'tone' => 'text-rose-200', 'mark' => '✕'],
                        ['title' => 'What to bring', 'items' => $whatToBring, 'tone' => 'text-sky-200', 'mark' => '•'],
                        ['title' => 'Important information', 'items' => $goodToKnow, 'tone' => 'text-amber-200', 'mark' => '!'],
                    ] as $group)
                        @if($group['items'])
                            <div class="glass-card p-5 {{ $group['title'] === 'Important information' ? 'md:col-span-2' : '' }}">
                                <h3 class="font-serif text-xl text-white mb-3">{{ $group['title'] }}</h3>
                                <ul class="space-y-2">
                                    @foreach($group['items'] as $item)
                                        <li class="flex items-start gap-2 text-sm text-slate-300">
                                            <span class="text-[11px] {{ $group['tone'] }} mt-0.5 shrink-0">{{ $group['mark'] }}</span>
                                            <span>{{ is_scalar($item) ? $item : ($item['title'] ?? '') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </section>
            @endif

            @if($faqs)
                <section class="glass-card p-6 lg:p-8">
                    <h2 class="font-serif text-2xl text-white mb-4">Frequently asked questions</h2>
                    <div class="space-y-2">
                        @foreach($faqs as $faq)
                            @php
                                $question = is_array($faq) ? ($faq['question'] ?? '') : (string) $faq;
                                $answer = is_array($faq) ? ($faq['answer'] ?? '') : '';
                            @endphp
                            @if($question)
                                <details class="rounded-xl border border-white/10 bg-[#061812]/50 group">
                                    <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-slate-200 flex items-center justify-between gap-3">
                                        <span>{{ $question }}</span>
                                        <span class="text-amber-300 text-xs group-open:rotate-45 transition-transform">+</span>
                                    </summary>
                                    @if($answer)
                                        <p class="px-4 pb-4 text-sm text-slate-400 leading-relaxed">{{ $answer }}</p>
                                    @endif
                                </details>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            @if($tourPackage->getCancellationPolicy() || $tourPackage->getPaymentTerms() || $tourPackage->getTermsConditions())
                <section class="glass-card p-6 lg:p-8 space-y-4">
                    <h2 class="font-serif text-2xl text-white">Booking conditions</h2>
                    @foreach([
                        ['title' => 'Cancellation policy', 'body' => $tourPackage->getCancellationPolicy()],
                        ['title' => 'Payment terms', 'body' => $tourPackage->getPaymentTerms()],
                        ['title' => 'Terms and conditions', 'body' => $tourPackage->getTermsConditions()],
                    ] as $policy)
                        @if($policy['body'])
                            <div>
                                <h3 class="text-[10px] font-black uppercase tracking-widest text-amber-300/80 mb-1.5">{{ $policy['title'] }}</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">{{ $policy['body'] }}</p>
                            </div>
                        @endif
                    @endforeach
                </section>
            @endif
        </div>

        <aside class="space-y-5 xl:sticky xl:top-24">
            <div class="glass-card p-5">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Guest price</p>
                <p class="font-serif text-3xl font-bold text-white mt-1">{{ $tourPackage->formatted_selling_price }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ str_replace('_', ' ', ucfirst($tourPackage->price_basis ?? 'per_person')) }}</p>
                @if($tourPackage->getPriceNote())
                    <p class="text-[11px] text-slate-500 mt-2">{{ $tourPackage->getPriceNote() }}</p>
                @endif
                @if($tourPackage->price_valid_until)
                    <p class="text-[11px] text-amber-300/80 mt-2">Valid until {{ $tourPackage->price_valid_until->format('M j, Y') }}</p>
                @endif
                <div class="mt-4 pt-4 border-t border-white/10 space-y-2 text-[11px]">
                    @if($tourPackage->getChildPrice())
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Child price</span><span class="text-slate-200 font-bold">{{ $tourPackage->getCurrency() }} {{ number_format($tourPackage->getChildPrice(), 2) }}</span></div>
                    @endif
                    @if((float) $tourPackage->single_supplement > 0)
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Single supplement</span><span class="text-slate-200 font-bold">{{ $tourPackage->getCurrency() }} {{ number_format((float) $tourPackage->single_supplement, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Deposit</span><span class="text-slate-200 font-bold">{{ number_format($tourPackage->getDepositPercentage(), 0) }}%</span></div>
                    @if($tourPackage->getBookingDeadlineDays())
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Book before</span><span class="text-slate-200 font-bold">{{ $tourPackage->getBookingDeadlineDays() }} days</span></div>
                    @endif
                </div>
            </div>

            @if($tourPackage->roomOptions->isNotEmpty())
                <div class="glass-card p-5">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Room options</p>
                    <div class="space-y-2">
                        @foreach($tourPackage->roomOptions as $option)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#061812]/50 px-3 py-2.5">
                                <div>
                                    <p class="text-xs font-bold text-slate-200">{{ $option->roomType?->name ?? 'Room type' }}</p>
                                    <p class="text-[10px] text-slate-500">{{ $option->is_available ? 'Available' : 'Unavailable' }}</p>
                                </div>
                                <span class="text-[11px] font-bold text-amber-200">{{ $tourPackage->getCurrency() }} {{ number_format((float) $option->supplement_price, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="glass-card p-5">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Search preview</p>
                <p class="text-sm font-bold text-sky-300 leading-snug line-clamp-2">{{ $tourPackage->getMetaTitle() }}</p>
                <p class="text-[11px] text-emerald-300/80 mt-1 font-mono truncate">/{{ $tourPackage->slug }}</p>
                <p class="text-[11px] text-slate-400 mt-2 leading-relaxed line-clamp-4">{{ $tourPackage->getMetaDescription() }}</p>
            </div>

            <div class="glass-card p-5">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Translation status</p>
                <div class="space-y-1.5">
                    @foreach($availableLocales as $availableLocale)
                        <div class="flex items-center justify-between gap-2 text-[11px]">
                            <span class="text-slate-300">{{ \App\Helpers\LocaleHelper::label($availableLocale) }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-400/20 text-[9px] font-black uppercase">Available</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-[10px] text-slate-500 mt-3 leading-relaxed">Only languages with a translated name and description are advertised. Other fields fall back to English.</p>
            </div>

            @if($tourPackage->internal_notes)
                <div class="rounded-2xl border border-rose-400/20 bg-[#1b0d11]/70 p-5">
                    <p class="text-[10px] font-black uppercase tracking-widest text-rose-300/80">Private admin notes</p>
                    <p class="text-[11px] text-slate-400 mt-2 leading-relaxed whitespace-pre-line">{{ $tourPackage->internal_notes }}</p>
                    <p class="text-[9px] text-rose-300/60 mt-2 uppercase tracking-widest">Never visible to guests</p>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
