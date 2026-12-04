@extends('admin.layouts.app')

@section('title', 'Edit Day Trip - ' . $tour->title)
@section('page-title', 'Day Trip Editor (10 Steps)')

@section('content')
@php
    $defaultFaqs = $tour->faqs ?: [
        ['question' => 'What is included in this Day Trip excursion?', 'answer' => 'Private ground transport with hotel pickup/drop-off, licensed guide, entry permits, picnic lunch, and mineral water.'],
        ['question' => 'What should I wear and bring?', 'answer' => 'Comfortable walking shoes, breathable clothing, sun protection (sunscreen, hat, sunglasses), rain jacket, and camera.'],
        ['question' => 'What is the cancellation policy?', 'answer' => 'Free cancellation up to 24 hours before trip departure time.']
    ];
@endphp

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dayTripEditor', () => ({
            activeTab: 'info',
            adultPrice: {{ (float) ($tour->price ?? 0) }},
            netCost: {{ (float) ($tour->net_cost ?? 0) }},
            pricingMode: '{{ $tour->pricing_mode ?: 'per_person' }}',

            // Clean JS array initialization
            tiers: @js($tour->priceTiers->toArray()),
            stops: @js($tour->itineraryStops->toArray()),
            inclusions: @js($tour->inclusionItems->toArray()),
            extras: @js($tour->extraAddons->toArray()),
            faqsList: @js(old('faqs', $defaultFaqs)),

            get marginAmount() {
                return Math.round((this.adultPrice - this.netCost) * 100) / 100;
            },
            get marginPercent() {
                return this.adultPrice > 0 ? Math.round((this.marginAmount / this.adultPrice) * 1000) / 10 : 0;
            },
            stepNumber(tab) {
                const steps = ['info', 'schedule', 'pricing', 'itinerary', 'inclusions', 'extras', 'availability', 'policies', 'faqs', 'seo'];
                return steps.indexOf(tab) + 1;
            },
            nextStep(current) {
                const steps = ['info', 'schedule', 'pricing', 'itinerary', 'inclusions', 'extras', 'availability', 'policies', 'faqs', 'seo'];
                const idx = steps.indexOf(current);
                if (idx < steps.length - 1) this.activeTab = steps[idx + 1];
            },
            prevStep(current) {
                const steps = ['info', 'schedule', 'pricing', 'itinerary', 'inclusions', 'extras', 'availability', 'policies', 'faqs', 'seo'];
                const idx = steps.indexOf(current);
                if (idx > 0) this.activeTab = steps[idx - 1];
            },

            // Tiers
            addTier() {
                if (!Array.isArray(this.tiers)) this.tiers = [];
                const lastMax = this.tiers.length ? (parseInt(this.tiers[this.tiers.length - 1].max_people) || 1) : 1;
                this.tiers.push({ min_people: lastMax + 1, max_people: lastMax + 4, discount_percent: 5 });
            },
            removeTier(idx) {
                if (Array.isArray(this.tiers)) this.tiers.splice(idx, 1);
            },

            // Stops
            addStop() {
                if (!Array.isArray(this.stops)) this.stops = [];
                this.stops.push({ time: '09:00 AM', title: '', description: '' });
            },
            removeStop(idx) {
                if (Array.isArray(this.stops)) this.stops.splice(idx, 1);
            },

            // Inclusions
            addInclusionItem(type) {
                if (!Array.isArray(this.inclusions)) this.inclusions = [];
                this.inclusions.push({ type: type, text: '' });
            },
            removeInclusionItem(idx) {
                if (Array.isArray(this.inclusions)) this.inclusions.splice(idx, 1);
            },

            // Extras
            addExtra() {
                if (!Array.isArray(this.extras)) this.extras = [];
                this.extras.push({ name: '', description: '', price: 15, price_type: 'per_person', child_pricing_mode: 'inherit', child_price: 0, max_qty: 10, is_active: 1 });
            },
            removeExtra(idx) {
                if (Array.isArray(this.extras)) this.extras.splice(idx, 1);
            },

            // FAQs
            addFaq() {
                if (!Array.isArray(this.faqsList)) this.faqsList = [];
                this.faqsList.push({ question: '', answer: '' });
            },
            removeFaq(idx) {
                if (Array.isArray(this.faqsList)) this.faqsList.splice(idx, 1);
            }
        }));
    });
</script>

<div x-data="dayTripEditor" class="space-y-6 pb-28">

    {{-- Top Header & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-stone-200 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1 text-xs font-bold text-stone-500">
                <a href="{{ route('admin.day-trips.index') }}" class="hover:text-amber-800">← Day Trips List</a>
                <span class="text-stone-300">•</span>
                <span class="text-amber-800 uppercase tracking-wider">Day Trip ID #{{ $tour->id }}</span>
            </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">{{ $tour->title }}</h1>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            {{-- Status Badge --}}
            @if($tour->is_published)
                <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full text-xs font-bold border border-emerald-300 uppercase">
                    <span>✓ Published</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-900 px-3 py-1.5 rounded-full text-xs font-bold border border-amber-300 uppercase">
                    <span>• Draft</span>
                </span>
            @endif

            {{-- Live Website Preview --}}
            <a href="{{ route('day-trips.show', $tour->slug ?: $tour->id) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-stone-100 hover:bg-stone-200 text-stone-900 font-bold px-4 py-2 rounded-xl text-xs border border-stone-300 transition-colors">
                <span>👁️ View Live Website ↗</span>
            </a>
        </div>
    </div>

    {{-- Overall 10-Step Completion Progress Bar --}}
    <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs space-y-2">
        <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-stone-700">Editor Completion Progress: {{ $tabCompletion['completed_count'] }}/{{ $tabCompletion['total_tabs'] }} Steps Completed</span>
            <span class="font-black text-amber-800" x-text="'Step ' + stepNumber(activeTab) + ' of 10 (' + {{ $tabCompletion['percentage'] }} + '%)'"></span>
        </div>
        <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
            <div class="bg-gradient-to-r from-amber-500 to-amber-600 h-full rounded-full transition-all duration-500" style="width: {{ $tabCompletion['percentage'] }}%"></div>
        </div>
    </div>

    {{-- Notification Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <span>✕</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- 10-Step Tab Navigation Header --}}
    <div class="bg-white rounded-3xl border border-stone-200 shadow-xs overflow-x-auto no-scrollbar">
        <div class="flex border-b border-stone-200 text-xs font-bold whitespace-nowrap min-w-[900px]">
            @php
                $editorTabs = [
                    ['id' => 'info', 'label' => '1. Basic Info', 'icon' => '📝'],
                    ['id' => 'schedule', 'label' => '2. Schedule & Location', 'icon' => '⏱️'],
                    ['id' => 'pricing', 'label' => '3. Pricing & Tiers', 'icon' => '💲'],
                    ['id' => 'itinerary', 'label' => '4. Itinerary Stops', 'icon' => '📍'],
                    ['id' => 'inclusions', 'label' => '5. Inclusions', 'icon' => '✅'],
                    ['id' => 'extras', 'label' => '6. Add-ons', 'icon' => '➕'],
                    ['id' => 'availability', 'label' => '7. Availability', 'icon' => '📅'],
                    ['id' => 'policies', 'label' => '8. Policies', 'icon' => '🛡️'],
                    ['id' => 'faqs', 'label' => '9. FAQs', 'icon' => '❓'],
                    ['id' => 'seo', 'label' => '10. SEO & Cover', 'icon' => '📷'],
                ];
            @endphp
            @foreach($editorTabs as $tab)
                @php $isDone = $tabCompletion['tabs'][$tab['id']] ?? false; @endphp
                <button type="button" @click="activeTab = '{{ $tab['id'] }}'"
                        class="px-4 py-3.5 flex items-center gap-2 border-b-2 transition-all cursor-pointer"
                        :class="activeTab === '{{ $tab['id'] }}' ? 'border-amber-500 text-amber-950 bg-amber-50/60 font-black' : 'border-transparent text-stone-600 hover:text-stone-900 hover:bg-stone-50'">
                    <span>{{ $tab['icon'] }}</span>
                    <span>{{ $tab['label'] }}</span>
                    @if($isDone)
                        <span class="text-[10px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded-full font-black">✓</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    {{-- Main Editor Form --}}
    <form method="POST" action="{{ route('admin.day-trips.update', $tour) }}" enctype="multipart/form-data" id="day-trip-form" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- STEP 1: BASIC INFORMATION --}}
        <div x-show="activeTab === 'info'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 1 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Basic Information</h2>
                </div>
                <span class="px-3 py-1 bg-stone-100 rounded-full font-bold text-[10px] text-stone-600 uppercase">Core Details</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Tour Title *</label>
                    <input type="text" name="title" value="{{ old('title', $tour->title) }}" required placeholder="e.g. Materuni Waterfalls & Coffee Tour" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-semibold outline-none focus:border-amber-500">
                    @error('title') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">URL Slug (Unique) *</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-mono outline-none focus:border-amber-500">
                    @error('slug') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Tour Category</label>
                    <select name="category_id" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $tour->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Physical Difficulty Level</label>
                    <select name="difficulty_level" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none">
                        <option value="Easy" @selected(old('difficulty_level', $tour->difficulty_level) === 'Easy')>Easy</option>
                        <option value="Moderate" @selected(old('difficulty_level', $tour->difficulty_level) === 'Moderate')>Moderate</option>
                        <option value="Challenging" @selected(old('difficulty_level', $tour->difficulty_level) === 'Challenging')>Challenging</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Minimum Age (Years)</label>
                    <input type="number" name="min_age" value="{{ old('min_age', $tour->min_age) }}" placeholder="e.g. 5" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Short Description</label>
                <textarea name="short_description" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-4 font-medium outline-none focus:border-amber-500" placeholder="Summary paragraph displayed on tour cards and listings...">{{ old('short_description', $tour->short_description) }}</textarea>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Full Tour Description</label>
                <textarea name="description" rows="6" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-4 font-medium outline-none focus:border-amber-500" placeholder="Comprehensive tour breakdown, landscape details, and itinerary highlights...">{{ old('description', $tour->description) }}</textarea>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <span></span>
                <button type="button" @click="nextStep('info')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">
                    Save & Continue (To Step 2) →
                </button>
            </div>
        </div>

        {{-- STEP 2: SCHEDULE & LOCATION --}}
        <div x-show="activeTab === 'schedule'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 2 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Operating Schedule & Departure Location</h2>
                </div>
                <span class="px-3 py-1 bg-stone-100 rounded-full font-bold text-[10px] text-stone-600 uppercase">Timing & Meeting Points</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Duration Type *</label>
                    <select name="duration_type" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none focus:border-amber-500">
                        <option value="full_day" @selected(old('duration_type', $tour->duration_type) === 'full_day')>Full Day</option>
                        <option value="half_day" @selected(old('duration_type', $tour->duration_type) === 'half_day')>Half Day</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Start Time</label>
                    <input type="text" name="start_time" value="{{ old('start_time', $tour->start_time ?: '08:30 AM') }}" placeholder="e.g. 08:30 AM" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">End Time</label>
                    <input type="text" name="end_time" value="{{ old('end_time', $tour->end_time ?: '04:30 PM') }}" placeholder="e.g. 04:30 PM" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Departure Location</label>
                    <input type="text" name="departure_location" value="{{ old('departure_location', $tour->departure_location ?: 'Moshi / Arusha') }}" placeholder="e.g. Moshi / Arusha Hotel Pickup" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Return Location</label>
                    <input type="text" name="return_location" value="{{ old('return_location', $tour->return_location ?: 'Moshi / Arusha') }}" placeholder="e.g. Moshi / Arusha Hotel Drop-off" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('schedule')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('schedule')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 3) →</button>
            </div>
        </div>

        {{-- STEP 3: PRICING & GROUP TIERS --}}
        <div x-show="activeTab === 'pricing'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 3 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Pricing & Tiered Discounts</h2>
                </div>
                <span class="px-3 py-1 bg-amber-100 text-amber-900 font-bold rounded-full text-[10px] uppercase">Currency: USD ($)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Adult Price (USD) *</label>
                    <input type="number" step="0.01" name="price" x-model.number="adultPrice" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-black text-amber-900 outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Child Price (USD)</label>
                    <input type="number" step="0.01" name="child_price" value="{{ old('child_price', $tour->child_price) }}" placeholder="e.g. 45.00" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-bold outline-none focus:border-amber-500">
                </div>

                <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-1">
                    <label class="block font-bold text-emerald-950 uppercase tracking-wider text-xs">🔒 Net Cost (USD) *</label>
                    <input type="number" step="0.01" name="net_cost" x-model.number="netCost" required class="w-full bg-white border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-900 outline-none">
                    <p class="text-[10px] text-emerald-700 font-medium italic">* Internal operator cost. Never displayed to guests or clients.</p>
                </div>
            </div>

            {{-- Real-Time Admin Profit Margin Indicator --}}
            <div class="p-5 rounded-2xl border transition-all"
                 :class="marginAmount < 0 ? 'bg-rose-50 border-rose-300 text-rose-900' : (marginPercent < 20 ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-emerald-50 border-emerald-300 text-emerald-900')">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 font-bold">
                    <div>
                        <span class="uppercase tracking-wider text-[10px] block opacity-75">Private Admin Profit Margin Calculator (Live)</span>
                        <span class="text-base font-black">Margin Amount: $<span x-text="marginAmount"></span> per booking</span>
                    </div>
                    <div>
                        <span class="text-xl font-black" x-text="marginPercent + '% Margin'"></span>
                        <template x-if="marginPercent < 20 && marginAmount >= 0">
                            <span class="block text-[10px] text-amber-800">⚠️ Notice: Profit margin is below target (20%)</span>
                        </template>
                        <template x-if="marginAmount < 0">
                            <span class="block text-[10px] text-rose-800 font-black">🚨 WARNING: Selling at a loss (Negative Margin)!</span>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Group Price Discount Tiers --}}
            <div class="pt-4 border-t border-stone-100 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-stone-900">Group Size Discount Tiers</h3>
                        <p class="text-[11px] text-stone-500">Automatically apply group discounts based on traveler count.</p>
                    </div>
                    <button type="button" @click="addTier()" class="btn-gold px-4 py-2 rounded-xl font-bold text-xs">+ Add Tier</button>
                </div>

                <div class="space-y-3">
                    <template x-for="(tier, idx) in tiers" :key="idx">
                        <div class="flex items-center gap-3 p-3 bg-stone-50 border border-stone-200 rounded-xl text-xs">
                            <div class="flex-1 grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Min Travelers</label>
                                    <input type="number" :name="'price_tiers['+idx+'][min_people]'" x-model="tier.min_people" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Max Travelers</label>
                                    <input type="number" :name="'price_tiers['+idx+'][max_people]'" x-model="tier.max_people" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Discount (%)</label>
                                    <input type="number" step="0.5" :name="'price_tiers['+idx+'][discount_percent]'" x-model="tier.discount_percent" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-black text-amber-800">
                                </div>
                            </div>
                            <button type="button" @click="removeTier(idx)" class="text-rose-600 font-bold px-2 py-1 hover:bg-rose-50 rounded">✕</button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('pricing')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('pricing')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 4) →</button>
            </div>
        </div>

        {{-- STEP 4: ITINERARY STOPS --}}
        <div x-show="activeTab === 'itinerary'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 4 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Day Trip Itinerary Stops (Minimum 3 Stops Required)</h2>
                </div>
                <button type="button" @click="addStop()" class="btn-gold px-4 py-2 rounded-xl font-bold text-xs">+ Add Stop</button>
            </div>

            <div class="space-y-4">
                <template x-for="(stop, idx) in stops" :key="idx">
                    <div class="p-4 bg-stone-50 border border-stone-200 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase text-amber-900">Stop #<span x-text="idx + 1"></span></span>
                            <button type="button" @click="removeStop(idx)" class="text-rose-600 font-bold text-xs hover:underline">Remove Stop</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Stop Time</label>
                                <input type="text" :name="'stops['+idx+'][time]'" x-model="stop.time" placeholder="e.g. 09:00 AM" class="w-full bg-white border border-stone-300 rounded-xl p-2.5 font-semibold">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Stop Title *</label>
                                <input type="text" :name="'stops['+idx+'][time_title]'" x-model="stop.title" required placeholder="e.g. Coffee Tour & Preparation" class="w-full bg-white border border-stone-300 rounded-xl p-2.5 font-bold">
                            </div>
                        </div>
                        <div>
                            <textarea :name="'stops['+idx+'][description]'" x-model="stop.description" rows="2" placeholder="Describe the activity or experience at this stop..." class="w-full bg-white border border-stone-300 rounded-xl p-3 font-medium"></textarea>
                        </div>
                    </div>
                </template>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('itinerary')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('itinerary')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 5) →</button>
            </div>
        </div>

        {{-- STEP 5: INCLUSIONS & EXCLUSIONS --}}
        <div x-show="activeTab === 'inclusions'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 5 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">What's Included & Excluded</h2>
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="addInclusionItem('include')" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-3.5 py-2 rounded-xl">+ Included Item</button>
                    <button type="button" @click="addInclusionItem('exclude')" class="bg-rose-700 hover:bg-rose-800 text-white font-bold px-3.5 py-2 rounded-xl">+ Excluded Item</button>
                </div>
            </div>

            <div class="space-y-3">
                <template x-for="(item, idx) in inclusions" :key="idx">
                    <div class="flex items-center gap-3 p-3 rounded-xl border text-xs" :class="item.type === 'include' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200'">
                        <select :name="'inclusions['+idx+'][type]'" x-model="item.type" class="bg-white border border-stone-300 rounded-lg p-2 font-bold text-xs">
                            <option value="include">Included</option>
                            <option value="exclude">Excluded</option>
                        </select>
                        <input type="text" :name="'inclusions['+idx+'][text]'" x-model="item.text" placeholder="Item detail..." class="flex-1 bg-white border border-stone-300 rounded-lg p-2 font-semibold">
                        <button type="button" @click="removeInclusionItem(idx)" class="text-rose-600 font-bold px-2">✕</button>
                    </div>
                </template>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('inclusions')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('inclusions')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 6) →</button>
            </div>
        </div>

        {{-- STEP 6: OPTIONAL ADD-ONS & EXTRAS --}}
        <div x-show="activeTab === 'extras'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 6 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Optional Add-ons & Extras</h2>
                </div>
                <button type="button" @click="addExtra()" class="btn-gold px-4 py-2 rounded-xl font-bold text-xs">+ Add Extra</button>
            </div>

            <div class="space-y-4">
                <template x-for="(ext, idx) in extras" :key="idx">
                    <div class="p-4 bg-stone-50 border border-stone-200 rounded-2xl space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                            <div class="md:col-span-2">
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Add-on Name *</label>
                                <input type="text" :name="'extras_list['+idx+'][name]'" x-model="ext.name" placeholder="e.g. Hot Local Lunch Upgrade" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Adult Price (USD) *</label>
                                <input type="number" min="0" step="0.01" :name="'extras_list['+idx+'][price]'" x-model="ext.price" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-black text-amber-800">
                            </div>
                            <div>
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Child Mode</label>
                                <select :name="'extras_list['+idx+'][child_pricing_mode]'" x-model="ext.child_pricing_mode" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                                    <option value="inherit">Inherit Adult Rate</option>
                                    <option value="full">Full Price</option>
                                    <option value="fixed">Fixed Child Rate</option>
                                    <option value="free">Free for Children</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Child Rate (USD)</label>
                                <input type="number" min="0" step="0.01" :name="'extras_list['+idx+'][child_price]'" x-model="ext.child_price" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                            </div>
                            <div class="flex items-center gap-2">
                                <select :name="'extras_list['+idx+'][price_type]'" x-model="ext.price_type" class="bg-white border border-stone-300 rounded-lg p-2 font-bold">
                                    <option value="per_person">Per Person</option>
                                    <option value="per_booking">Per Booking</option>
                                </select>
                                <button type="button" @click="removeExtra(idx)" class="text-rose-600 font-bold px-2">✕</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Add-on Description</label>
                            <input type="text" :name="'extras_list['+idx+'][description]'" x-model="ext.description" placeholder="e.g. Includes Chagga traditional dish, fresh coffee tasting & seasonal fruits" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-medium text-xs">
                        </div>
                    </div>
                </template>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('extras')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('extras')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 7) →</button>
            </div>
        </div>

        {{-- STEP 7: AVAILABILITY & DAILY CAPACITY --}}
        <div x-show="activeTab === 'availability'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 7 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Availability & Daily Capacity</h2>
                </div>
                <span class="px-3 py-1 bg-stone-100 rounded-full font-bold text-[10px] text-stone-600 uppercase">Operating Rules</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">Daily Capacity (Seats / Day) *</label>
                    <input type="number" name="capacity_per_day" value="{{ old('capacity_per_day', $tour->capacity_per_day ?: 20) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-black text-stone-900 outline-none">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">Cutoff Hours</label>
                    <input type="number" name="cutoff_hours" value="{{ old('cutoff_hours', $tour->cutoff_hours ?: 12) }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">Confirmation Mode</label>
                    <select name="confirmation_mode" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none">
                        <option value="instant" @selected(old('confirmation_mode', $tour->confirmation_mode) === 'instant')>Instant Confirmation</option>
                        <option value="request" @selected(old('confirmation_mode', $tour->confirmation_mode) === 'request')>On Request</option>
                    </select>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('availability')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('availability')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 8) →</button>
            </div>
        </div>

        {{-- STEP 8: POLICIES --}}
        <div x-show="activeTab === 'policies'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 8 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Booking & Cancellation Policies</h2>
                </div>
                <span class="px-3 py-1 bg-stone-100 rounded-full font-bold text-[10px] text-stone-600 uppercase">Terms & Conditions</span>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Cancellation Policy *</label>
                <textarea name="cancellation_policy" rows="4" required class="w-full bg-stone-50 border border-stone-300 rounded-xl p-4 font-medium outline-none focus:border-amber-500" placeholder="Specify cancellation notice periods and refund percentages...">{{ old('cancellation_policy', $tour->cancellation_policy) }}</textarea>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Weather Policy</label>
                <textarea name="weather_policy" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-4 font-medium outline-none focus:border-amber-500" placeholder="Instructions in case of severe weather or heavy rainfall...">{{ old('weather_policy', $tour->weather_policy) }}</textarea>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('policies')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('policies')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 9) →</button>
            </div>
        </div>

        {{-- STEP 9: FAQS --}}
        <div x-show="activeTab === 'faqs'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 9 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">Frequently Asked Questions (FAQs)</h2>
                </div>
                <button type="button" @click="addFaq()" class="px-3.5 py-2 bg-amber-50 text-amber-900 border border-amber-300 font-bold rounded-xl text-xs flex items-center gap-1.5 hover:bg-amber-100">
                    <span>+ Add FAQ Pair</span>
                </button>
            </div>

            <p class="text-stone-500 font-medium">Add questions and answers specific to this day trip. These will appear in an interactive accordion on the public booking page.</p>

            <div class="space-y-4">
                <template x-for="(faq, idx) in faqsList" :key="idx">
                    <div class="p-5 bg-stone-50/80 rounded-2xl border border-stone-200 space-y-3 relative group">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-stone-700 text-xs" x-text="'Q&A #' + (idx + 1)"></span>
                            <button type="button" @click="removeFaq(idx)" class="text-rose-600 font-bold hover:underline text-[11px]">Remove</button>
                        </div>

                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Question *</label>
                            <input type="text" :name="'faqs['+idx+'][question]'" x-model="faq.question" placeholder="e.g. What is the pickup time for this excursion?" class="w-full bg-white border border-stone-300 rounded-xl p-3 font-semibold text-stone-900 text-xs outline-none focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase mb-1">Answer *</label>
                            <textarea :name="'faqs['+idx+'][answer]'" x-model="faq.answer" rows="2" placeholder="e.g. Pickup starts at 08:30 AM from any hotel in Moshi or Arusha." class="w-full bg-white border border-stone-300 rounded-xl p-3 font-medium text-stone-800 text-xs outline-none focus:border-amber-500"></textarea>
                        </div>
                    </div>
                </template>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('faqs')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="button" @click="nextStep('faqs')" class="btn-gold px-7 py-3 rounded-xl font-black uppercase tracking-wider">Save & Continue (To Step 10) →</button>
            </div>
        </div>

        {{-- STEP 10: SEO & COVER IMAGE --}}
        <div x-show="activeTab === 'seo'" class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
            <div class="border-b border-stone-100 pb-3 flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Step 10 of 10</span>
                    <h2 class="text-xl font-bold text-stone-900">SEO Metadata & High-Res Cover Image</h2>
                </div>
                <span class="px-3 py-1 bg-stone-100 rounded-full font-bold text-[10px] text-stone-600 uppercase">Search & Media</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">Meta Title (Max 60 chars) *</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $tour->meta_title ?: $tour->title) }}" maxlength="60" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">Meta Description (Max 160 chars)</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description', $tour->meta_description) }}" maxlength="160" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label class="block font-bold uppercase tracking-wider text-stone-700 mb-2">SEO Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $tour->meta_keywords) }}" placeholder="e.g. Chemka hot springs, Kikuletwa, Moshi day trip" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-medium outline-none focus:border-amber-500">
            </div>

            {{-- Featured Cover Image Section --}}
            <div class="p-5 bg-stone-50/80 rounded-2xl border border-stone-200 space-y-4">
                <span class="block font-bold text-stone-900 uppercase tracking-wider text-xs">Featured Cover Image *</span>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Option A: Direct File Upload --}}
                    <div class="p-4 bg-white rounded-xl border border-stone-200 space-y-2">
                        <label class="block font-bold text-stone-700 text-[11px] uppercase">Option 1: Upload Image File</label>
                        <input type="file" name="featured_image_upload" accept="image/*" class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200 cursor-pointer">
                        <p class="text-[10px] text-stone-400">JPG, PNG or WebP up to 10MB.</p>
                    </div>

                    {{-- Option B: Media Library / Image URL --}}
                    <div class="p-4 bg-white rounded-xl border border-stone-200 space-y-2">
                        <label class="block font-bold text-stone-700 text-[11px] uppercase">Option 2: Choose from Media Library or URL</label>
                        <div class="flex gap-2">
                            <input type="text" name="featured_image" id="featured_image_path" value="{{ old('featured_image', $tour->featured_image) }}" placeholder="e.g. tours/materuni.jpg or https://..." class="flex-1 bg-stone-50 border border-stone-300 rounded-xl px-3 py-2 text-xs font-mono outline-none focus:border-amber-500">
                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'featured_image_path', previewId: 'featured-image-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 rounded-xl font-bold text-[10px] uppercase tracking-wider transition-all shrink-0">
                                Media Library
                            </button>
                        </div>
                        <p class="text-[10px] text-stone-400">Select an existing photo from the site library or enter an image path.</p>
                    </div>
                </div>

                {{-- Live Preview --}}
                <div class="space-y-2 pt-2 border-t border-stone-200">
                    <span class="block text-[10px] font-bold text-stone-500 uppercase">Cover Image Preview:</span>
                    <div class="w-full h-56 rounded-xl overflow-hidden bg-stone-900 border border-stone-200">
                        <img id="featured-image-preview" src="{{ $tour->featured_image_url }}" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-100 flex justify-between items-center">
                <button type="button" @click="prevStep('seo')" class="px-5 py-3 border border-stone-300 text-stone-700 rounded-xl font-bold">← Previous Step</button>
                <button type="submit" class="btn-gold px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-md">
                    Save Changes
                </button>
            </div>
        </div>

        {{-- Fixed Sticky Bottom Bar --}}
        <div class="fixed bottom-0 left-0 right-0 bg-stone-950/95 backdrop-blur-md border-t border-stone-800 p-4 z-40 shadow-2xl">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="text-white text-xs font-bold hidden sm:block">
                    <span>Live Profit Margin: $<span x-text="marginAmount"></span> (<span x-text="marginPercent"></span>%)</span>
                </div>

                <div class="flex items-center gap-3 ml-auto text-xs">
                    <button type="submit" name="stay_on_page" value="1" class="bg-stone-800 hover:bg-stone-700 text-white font-bold px-5 py-3 rounded-xl uppercase tracking-wider transition-colors border border-stone-700">
                        Save & Continue Editing
                    </button>
                    <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white font-bold px-6 py-3 rounded-xl uppercase tracking-wider transition-colors border border-amber-700">
                        Save & Exit to List
                    </button>
                    <button type="submit" form="publish-form" class="btn-gold font-black px-7 py-3 rounded-xl uppercase tracking-widest shadow-md transition-all hover:scale-105">
                        Publish Day Trip
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Hidden Separate Form for Publishing --}}
    <form method="POST" action="{{ route('admin.day-trips.publish', $tour) }}" id="publish-form" class="hidden">
        @csrf
    </form>
</div>
@endsection
