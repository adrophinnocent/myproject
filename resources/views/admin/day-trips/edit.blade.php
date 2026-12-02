@extends('admin.layouts.app')

@section('title', 'Hariri Day Trip - ' . $tour->title)

@section('content')
<div x-data="{
    activeTab: 'info',
    adultPrice: {{ (float) ($tour->price ?? 0) }},
    netCost: {{ (float) ($tour->net_cost ?? 0) }},
    pricingMode: '{{ $tour->pricing_mode ?: 'per_person' }}',
    get marginAmount() {
        return Math.round((this.adultPrice - this.netCost) * 100) / 100;
    },
    get marginPercent() {
        return this.adultPrice > 0 ? Math.round((this.marginAmount / this.adultPrice) * 1000) / 10 : 0;
    }
}" class="space-y-6 pb-24">

    {{-- Top Header & Navigation --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.day-trips.index') }}" class="text-xs font-bold text-stone-500 hover:text-amber-700">← Day Trips</a>
                <span class="text-stone-300">•</span>
                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Day Trip ID #{{ $tour->id }}</span>
            </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">{{ $tour->title }}</h1>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            {{-- Status Badge --}}
            @if($tour->is_published)
                <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full text-xs font-bold border border-emerald-300">
                    <span>✓ Published</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-900 px-3 py-1.5 rounded-full text-xs font-bold border border-amber-300">
                    <span>• Draft</span>
                </span>
            @endif

            {{-- Preview Link --}}
            <a href="{{ route('day-trips.show', $tour->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold px-4 py-2 rounded-xl text-xs border border-stone-300">
                <span>👁️ Onho Kwenye Site</span>
            </a>
        </div>
    </div>

    {{-- Progress Bar (Ukamilifu wa Tabs 9) --}}
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm space-y-2">
        <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-stone-700">Ukamilifu wa Day Trip (Progress): {{ $tabCompletion['completed_count'] }}/{{ $tabCompletion['total_tabs'] }} Tabs</span>
            <span class="font-black text-amber-700">{{ $tabCompletion['percentage'] }}%</span>
        </div>
        <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
            <div class="bg-gradient-to-r from-amber-500 to-amber-600 h-full rounded-full transition-all duration-500" style="width: {{ $tabCompletion['percentage'] }}%"></div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <span>✕</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- 9 Tabs Navigation Bar --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-x-auto no-scrollbar">
        <div class="flex border-b border-stone-200 text-xs font-bold whitespace-nowrap min-w-[850px]">
            @php
                $editorTabs = [
                    ['id' => 'info', 'label' => '1. Taarifa', 'icon' => '📝'],
                    ['id' => 'schedule', 'label' => '2. Muda & Mahali', 'icon' => '⏱️'],
                    ['id' => 'pricing', 'label' => '3. Bei & Tiers', 'icon' => '💲'],
                    ['id' => 'itinerary', 'label' => '4. Programu', 'icon' => '📍'],
                    ['id' => 'inclusions', 'label' => '5. Inajumuisha', 'icon' => '✅'],
                    ['id' => 'extras', 'label' => '6. Nyongeza', 'icon' => '➕'],
                    ['id' => 'availability', 'label' => '7. Upatikanaji', 'icon' => '📅'],
                    ['id' => 'policies', 'label' => '8. Sera', 'icon' => '🛡️'],
                    ['id' => 'seo', 'label' => '9. SEO & Picha', 'icon' => '📷'],
                ];
            @endphp
            @foreach($editorTabs as $tab)
                @php $isDone = $tabCompletion['tabs'][$tab['id']] ?? false; @endphp
                <button type="button" @click="activeTab = '{{ $tab['id'] }}'"
                        class="px-4 py-3.5 flex items-center gap-2 border-b-2 transition-all cursor-pointer"
                        :class="activeTab === '{{ $tab['id'] }}' ? 'border-amber-500 text-amber-900 bg-amber-50/50 font-black' : 'border-transparent text-stone-600 hover:text-stone-900 hover:bg-stone-50'">
                    <span>{{ $tab['icon'] }}</span>
                    <span>{{ $tab['label'] }}</span>
                    @if($isDone)
                        <span class="text-[10px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded-full font-black">✓</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    {{-- Form Body --}}
    <form method="POST" action="{{ route('admin.day-trips.update', $tour) }}" id="day-trip-form" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- TAB 1: TAARIFA (BASIC INFO) --}}
        <div x-show="activeTab === 'info'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Tab 1: Taarifa za Msingi (Basic Information)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Jina la Tour (Title) *</label>
                    <input type="text" name="title" value="{{ old('title', $tour->title) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">URL Slug (Unique) *</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-mono outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Category</label>
                    <select name="category_id" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-bold outline-none">
                        <option value="">Chagua Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $tour->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kiwango cha Ugumu (Difficulty)</label>
                    <select name="difficulty_level" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-bold outline-none">
                        <option value="Easy" @selected(old('difficulty_level', $tour->difficulty_level) === 'Easy')>Rahisi (Easy)</option>
                        <option value="Moderate" @selected(old('difficulty_level', $tour->difficulty_level) === 'Moderate')>Wastani (Moderate)</option>
                        <option value="Challenging" @selected(old('difficulty_level', $tour->difficulty_level) === 'Challenging')>Kiumakini (Challenging)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Umri wa Chini (Min Age)</label>
                    <input type="number" name="min_age" value="{{ old('min_age', $tour->min_age) }}" placeholder="e.g. 5" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Maelezo Mafupi (Short Description)</label>
                <textarea name="short_description" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none">{{ old('short_description', $tour->short_description) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Maelezo Kamili (Full Description)</label>
                <textarea name="description" rows="6" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none">{{ old('description', $tour->description) }}</textarea>
            </div>
        </div>

        {{-- TAB 2: MUDA & MAHALI (DURATION & LOCATION) --}}
        <div x-show="activeTab === 'schedule'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Tab 2: Muda & Mahali (Schedule & Location - No Hotel Lodging)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Aina ya Muda (Duration Type)</label>
                    <select name="duration_type" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-bold outline-none">
                        <option value="full_day" @selected(old('duration_type', $tour->duration_type) === 'full_day')>Siku Nzima (Full Day)</option>
                        <option value="half_day" @selected(old('duration_type', $tour->duration_type) === 'half_day')>Nusu Siku (Half Day)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Muda wa Kuanza (Start Time)</label>
                    <input type="text" name="start_time" value="{{ old('start_time', $tour->start_time ?: '08:30 AM') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Muda wa Kuisisha (End Time)</label>
                    <input type="text" name="end_time" value="{{ old('end_time', $tour->end_time ?: '04:30 PM') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Mahali pa Kuchukuliwa (Departure Location)</label>
                    <input type="text" name="departure_location" value="{{ old('departure_location', $tour->departure_location ?: 'Moshi / Arusha') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Mahali pa Kurudishwa (Return Location)</label>
                    <input type="text" name="return_location" value="{{ old('return_location', $tour->return_location ?: 'Moshi / Arusha') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
            </div>
        </div>

        {{-- TAB 3: BEI & TIERS (PRICING, GROUP TIERS & PROFIT MARGIN) --}}
        <div x-show="activeTab === 'pricing'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="text-lg font-bold text-stone-900">Tab 3: Bei & Punguzo la Makundi (Pricing & Tiers)</h2>
                <span class="text-xs font-bold text-amber-700">Server Pricing Truth</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Bei ya Mtu Mzima (Adult Price USD) *</label>
                    <input type="number" step="0.01" name="price" x-model.number="adultPrice" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-black text-amber-800 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Bei ya Mtoto (Child Price USD)</label>
                    <input type="number" step="0.01" name="child_price" value="{{ old('child_price', $tour->child_price) }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-bold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Net Cost ya Admin (Cost USD) *</label>
                    <input type="number" step="0.01" name="net_cost" x-model.number="netCost" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-bold text-stone-800 outline-none">
                    <p class="text-[10px] text-stone-400 mt-1 italic">Private - Admin Only</p>
                </div>
            </div>

            {{-- Real-Time Admin Profit Margin Card --}}
            <div class="p-4 rounded-2xl border transition-all"
                 :class="marginAmount < 0 ? 'bg-red-50 border-red-300 text-red-900' : (marginPercent < 20 ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-emerald-50 border-emerald-300 text-emerald-900')">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-bold">
                    <div>
                        <span class="uppercase tracking-wider text-[10px] block opacity-70">Admin Profit Margin Calculator (Live)</span>
                        <span class="text-base font-black">Margin Amount: $<span x-text="marginAmount"></span></span>
                    </div>
                    <div>
                        <span class="text-lg font-black" x-text="marginPercent + '% Margin'"></span>
                        <template x-if="marginPercent < 20 && marginAmount >= 0">
                            <span class="block text-[10px] text-amber-800">⚠️ Tahadhari: Margin iko chini ya 20%!</span>
                        </template>
                        <template x-if="marginAmount < 0">
                            <span class="block text-[10px] text-red-800 font-black">🚨 ONYO KALI: Unauza kwa hasara (Negative Margin)!</span>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Group Price Tiers --}}
            <div class="pt-4 border-t border-stone-100 space-y-3" x-data="{
                tiers: @js($tour->priceTiers->toArray()),
                addTier() {
                    this.tiers.push({ min_people: this.tiers.length ? (this.tiers[this.tiers.length - 1].max_people + 1) : 2, max_people: 5, discount_percent: 5 });
                },
                removeTier(index) {
                    this.tiers.splice(index, 1);
                }
            }">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-stone-900">Viwango vya Punguzo kwa Idadi ya Watu (Group Tiers)</h3>
                    <button type="button" @click="addTier()" class="text-xs font-bold text-amber-700 bg-amber-100 px-3 py-1.5 rounded-lg hover:bg-amber-200">+ Ongeza Tier</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(tier, idx) in tiers" :key="idx">
                        <div class="flex items-center gap-3 p-3 bg-stone-50 border border-stone-200 rounded-xl text-xs">
                            <div class="flex-1 grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase">Min Watu</label>
                                    <input type="number" :name="'price_tiers['+idx+'][min_people]'" x-model="tier.min_people" class="w-full bg-white border border-stone-300 rounded-lg p-2 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase">Max Watu</label>
                                    <input type="number" :name="'price_tiers['+idx+'][max_people]'" x-model="tier.max_people" class="w-full bg-white border border-stone-300 rounded-lg p-2 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-stone-500 font-bold uppercase">Punguzo (%)</label>
                                    <input type="number" step="0.5" :name="'price_tiers['+idx+'][discount_percent]'" x-model="tier.discount_percent" class="w-full bg-white border border-stone-300 rounded-lg p-2 text-xs font-bold text-amber-700">
                                </div>
                            </div>
                            <button type="button" @click="removeTier(idx)" class="text-red-600 font-bold px-2 py-1 hover:bg-red-50 rounded">✕</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- TAB 4: PROGRAMU (ITINERARY STOPS) --}}
        <div x-show="activeTab === 'itinerary'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4" x-data="{
            stops: @js($tour->itineraryStops->toArray()),
            addStop() {
                this.stops.push({ time: '09:00 AM', title: '', description: '' });
            },
            removeStop(idx) {
                this.stops.splice(idx, 1);
            }
        }">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="text-lg font-bold text-stone-900">Tab 4: Programu ya Siku (Itinerary Stops - Minimum 3 Stops)</h2>
                <button type="button" @click="addStop()" class="text-xs font-bold bg-amber-600 text-white px-3.5 py-1.5 rounded-xl hover:bg-amber-700">+ Ongeza Stop</button>
            </div>

            <div class="space-y-3">
                <template x-for="(stop, idx) in stops" :key="idx">
                    <div class="p-4 bg-stone-50 border border-stone-200 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase text-amber-800">Stop #<span x-text="idx + 1"></span></span>
                            <button type="button" @click="removeStop(idx)" class="text-red-600 font-bold text-xs">Ondoa Stop</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                            <div>
                                <label class="block text-[10px] text-stone-500 font-bold uppercase">Muda (Time)</label>
                                <input type="text" :name="'stops['+idx+'][time]'" x-model="stop.time" placeholder="09:00 AM" class="w-full bg-white border border-stone-300 rounded-xl p-2 font-semibold">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] text-stone-500 font-bold uppercase">Kichwa cha Habari (Title) *</label>
                                <input type="text" :name="'stops['+idx+'][title]'" x-model="stop.title" required placeholder="Jina la stop..." class="w-full bg-white border border-stone-300 rounded-xl p-2 font-bold">
                            </div>
                        </div>
                        <div>
                            <textarea :name="'stops['+idx+'][description]'" x-model="stop.description" rows="2" placeholder="Maelezo ya stop hii..." class="w-full bg-white border border-stone-300 rounded-xl p-2.5 text-xs font-medium"></textarea>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- TAB 5: INAJUMUISHA (INCLUSIONS / EXCLUSIONS) --}}
        <div x-show="activeTab === 'inclusions'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4" x-data="{
            inclusions: @js($tour->inclusionItems->toArray()),
            addItem(type) {
                this.inclusions.push({ type: type, text: '' });
            },
            removeItem(idx) {
                this.inclusions.splice(idx, 1);
            }
        }">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="text-lg font-bold text-stone-900">Tab 5: Inajumuisha na Haijumuishi (Inclusions / Exclusions)</h2>
                <div class="flex gap-2">
                    <button type="button" @click="addItem('include')" class="text-xs font-bold bg-emerald-700 text-white px-3 py-1.5 rounded-lg">+ Included Item</button>
                    <button type="button" @click="addItem('exclude')" class="text-xs font-bold bg-rose-700 text-white px-3 py-1.5 rounded-lg">+ Excluded Item</button>
                </div>
            </div>

            <div class="space-y-2">
                <template x-for="(item, idx) in inclusions" :key="idx">
                    <div class="flex items-center gap-3 p-3 rounded-xl border text-xs" :class="item.type === 'include' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200'">
                        <select :name="'inclusions['+idx+'][type]'" x-model="item.type" class="bg-white border border-stone-300 rounded-lg p-2 font-bold text-xs">
                            <option value="include">Inajumuisha (Included)</option>
                            <option value="exclude">Haijumuishi (Excluded)</option>
                        </select>
                        <input type="text" :name="'inclusions['+idx+'][text]'" x-model="item.text" placeholder="Maelezo..." class="flex-1 bg-white border border-stone-300 rounded-lg p-2 font-semibold">
                        <button type="button" @click="removeItem(idx)" class="text-red-600 font-bold px-2">✕</button>
                    </div>
                </template>
            </div>
        </div>

        {{-- TAB 6: NYONGEZA (EXTRAS / ADD-ONS) --}}
        <div x-show="activeTab === 'extras'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4" x-data="{
            extras: @js($tour->extraAddons->toArray()),
            addExtra() {
                this.extras.push({ name: '', price: 15, price_type: 'per_person', child_pricing_mode: 'inherit', child_price: 0, max_qty: 10, is_active: true });
            },
            removeExtra(idx) {
                this.extras.splice(idx, 1);
            }
        }">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="text-lg font-bold text-stone-900">Tab 6: Nyongeza za Hiari (Optional Add-ons & Extras)</h2>
                <button type="button" @click="addExtra()" class="text-xs font-bold bg-amber-600 text-white px-3.5 py-1.5 rounded-xl">+ Ongeza Extra</button>
            </div>

            <div class="space-y-3">
                <template x-for="(ext, idx) in extras" :key="idx">
                    <div class="p-3.5 bg-stone-50 border border-stone-200 rounded-2xl grid grid-cols-1 md:grid-cols-6 gap-3 text-xs items-end">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] text-stone-500 font-bold uppercase">Jina la Extra *</label>
                            <input type="text" :name="'extras_list['+idx+'][name]'" x-model="ext.name" placeholder="e.g. Traditional Lunch Upgrade" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase">Bei ya Mtu Mkubwa (USD) *</label>
                            <input type="number" min="0" step="0.01" :name="'extras_list['+idx+'][price]'" x-model="ext.price" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-black text-amber-800">
                        </div>
                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase">Watoto</label>
                            <select :name="'extras_list['+idx+'][child_pricing_mode]'" x-model="ext.child_pricing_mode" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold text-xs">
                                <option value="inherit">Sawa na mtu mkubwa</option>
                                <option value="full">Bei kamili ya mtu mkubwa</option>
                                <option value="fixed">Bei maalum ya mtoto</option>
                                <option value="percentage">Asilimia ya bei ya mtu mkubwa</option>
                                <option value="free">Bure kwa watoto</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-stone-500 font-bold uppercase">Bei / Asilimia ya Mtoto</label>
                            <input type="number" min="0" step="0.01" :name="'extras_list['+idx+'][child_price]'" x-model="ext.child_price" placeholder="0.00" class="w-full bg-white border border-stone-300 rounded-lg p-2 font-bold">
                        </div>
                        <div class="flex items-center gap-2">
                            <select :name="'extras_list['+idx+'][price_type]'" x-model="ext.price_type" class="bg-white border border-stone-300 rounded-lg p-2 font-bold text-xs">
                                <option value="per_person">Per Person</option>
                                <option value="per_booking">Per Booking</option>
                            </select>
                            <button type="button" @click="removeExtra(idx)" class="text-red-600 font-bold px-2">✕</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- TAB 7: UPATIKANAJI (AVAILABILITY & CAPACITY) --}}
        <div x-show="activeTab === 'availability'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Tab 7: Upatikanaji & Siku za Wiki (Availability & Capacity)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Viti kwa Siku (Capacity Per Day) *</label>
                    <input type="number" name="capacity_per_day" value="{{ old('capacity_per_day', $tour->capacity_per_day ?: 20) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 font-black text-stone-900">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Masaa ya Mwisho Kubook (Cutoff Hours)</label>
                    <input type="number" name="cutoff_hours" value="{{ old('cutoff_hours', $tour->cutoff_hours ?: 12) }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Njia ya Uthibitisho (Confirmation Mode)</label>
                    <select name="confirmation_mode" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 font-bold">
                        <option value="instant" @selected(old('confirmation_mode', $tour->confirmation_mode) === 'instant')>Instant Confirmation (Papahapo)</option>
                        <option value="request" @selected(old('confirmation_mode', $tour->confirmation_mode) === 'request')>On Request (Kwa Maombi)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- TAB 8: SERA (POLICIES) --}}
        <div x-show="activeTab === 'policies'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Tab 8: Sera za Kughairi & Hali ya Hewa (Policies)</h2>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Sera ya Kughairi (Cancellation Policy) *</label>
                <textarea name="cancellation_policy" rows="4" required class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none">{{ old('cancellation_policy', $tour->cancellation_policy) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Sera ya Marejesho (Refund Policy)</label>
                <textarea name="refund_policy" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none" placeholder="Acha wazi hadi maandishi rasmi yatakapotolewa.">{{ old('refund_policy', $tour->refund_policy) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Sera ya Hali ya Hewa (Weather Policy)</label>
                <textarea name="weather_policy" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none">{{ old('weather_policy', $tour->weather_policy) }}</textarea>
            </div>
        </div>

        {{-- TAB 9: SEO & PICHA (SEO & MEDIA) --}}
        <div x-show="activeTab === 'seo'" class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Tab 9: SEO & Picha (SEO Meta & Cover Image)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Meta Title (Max 60 chars) *</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $tour->meta_title ?: $tour->title) }}" maxlength="60" required class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Meta Description (Max 160 chars)</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description', $tour->meta_description) }}" maxlength="160" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-semibold">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Picha ya Cover (Cover Image URL) *</label>
                <input type="text" name="featured_image" value="{{ old('featured_image', $tour->featured_image) }}" required placeholder="https://..." class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 text-xs font-mono">
            </div>
        </div>

        {{-- Fixed Sticky Footer Bar --}}
        <div class="fixed bottom-0 left-0 right-0 bg-stone-900/95 backdrop-blur-md border-t border-stone-800 p-4 z-40 shadow-2xl">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="text-white text-xs font-bold hidden sm:block">
                    <span>Margin: $<span x-text="marginAmount"></span> (<span x-text="marginPercent"></span>%)</span>
                </div>

                <div class="flex items-center gap-3 ml-auto">
                    <button type="submit" class="bg-stone-700 hover:bg-stone-800 text-white font-bold px-6 py-3 rounded-xl text-xs uppercase tracking-wider transition-colors">
                        Hifadhi Muswada (Save Draft)
                    </button>
                    <button type="submit" form="publish-form" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-8 py-3 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all hover:scale-105">
                        Chapisha (Publish Tour)
                    </button>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.day-trips.publish', $tour) }}" id="publish-form" class="hidden">
        @csrf
    </form>
</div>
@endsection
