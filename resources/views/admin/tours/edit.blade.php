@extends('admin.layouts.app')

@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour')

@php
    $enhancedSlugs = array_filter(array_map('trim', explode(',', (string) \App\Models\Setting::get('tour_enhancements_slugs', ''))));
    $enhancedTour = in_array($tour->slug, $enhancedSlugs, true);

    // Old input for languages_offered may already be normalised to an array
    // by the controller; always render it as the comma-separated string the
    // input expects (echoing an array here fatals the edit page).
    $oldLanguages = old('languages_offered');
    $languagesDisplay = is_array($oldLanguages)
        ? implode(', ', $oldLanguages)
        : ($oldLanguages ?? (is_array($tour->languages_offered ?? null) ? implode(', ', $tour->languages_offered) : $tour->languages_offered));
@endphp

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h4 class="font-medium text-red-800">Please fix the following errors:</h4>
            </div>
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($enhancedTour)
    <div class="mb-6 bg-amber-50 border border-amber-300 rounded-lg p-5">
        <div class="flex items-start gap-3">
            <span class="text-xl" aria-hidden="true">⚠️</span>
            <div>
                <h4 class="font-black text-sm text-amber-900 uppercase tracking-widest mb-2">PENDING VERIFICATION — draft only, do not publish</h4>
                <p class="text-xs text-amber-900/80 mb-3">All image fields are intentionally empty. Upload your own images in this form.</p>
            </div>
        </div>
    </div>
    @endif

    <form id="tour-form" method="POST" action="{{ route('admin.tours.update', $tour) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Tabs Navigation (All 18 Distinct Tabs) -->
        <div class="border-b border-gray-200 mb-6 overflow-x-auto no-scrollbar">
            <nav class="flex space-x-6 min-w-max">
                <button type="button" onclick="showTab('basic')" id="tab-basic" class="tab-btn pb-4 border-b-2 font-medium text-sm border-[#D4AF37] text-[#D4AF37]">Basic Info</button>
                <button type="button" onclick="showTab('pricing')" id="tab-pricing" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Pricing</button>
                <button type="button" onclick="showTab('destination')" id="tab-destination" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Destination</button>
                <button type="button" onclick="showTab('duration')" id="tab-duration" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Duration</button>
                <button type="button" onclick="showTab('experience')" id="tab-experience" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Experience</button>
                <button type="button" onclick="showTab('itinerary')" id="tab-itinerary" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Itinerary</button>
                <button type="button" onclick="showTab('route-map')" id="tab-route-map" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Route Map</button>
                <button type="button" onclick="showTab('pickup')" id="tab-pickup" class="tab-btn pb-4 border-b-2 font-bold text-sm border-transparent text-amber-700 hover:text-amber-800 hover:border-amber-400">📍 Meeting Point &amp; Pickup</button>
                <button type="button" onclick="showTab('inclusions')" id="tab-inclusions" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Inclusions/Exclusions</button>
                <button type="button" onclick="showTab('extras')" id="tab-extras" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Optional Extras</button>
                <button type="button" onclick="showTab('accommodations')" id="tab-accommodations" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-amber-600 hover:text-amber-700 hover:border-amber-400">🏨 Accommodation Tiers</button>
                <button type="button" onclick="showTab('faqs')" id="tab-faqs" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">FAQs</button>
                <button type="button" onclick="showTab('media')" id="tab-media" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Media</button>
                <button type="button" onclick="showTab('availability')" id="tab-availability" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Availability</button>
                <button type="button" onclick="showTab('marketing')" id="tab-marketing" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Marketing</button>
                <button type="button" onclick="showTab('seo')" id="tab-seo" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">SEO</button>
                <button type="button" onclick="showTab('logistics')" id="tab-logistics" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Logistics</button>
                <button type="button" onclick="showTab('translate')" id="tab-translate" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-amber-600 hover:text-amber-700 hover:border-amber-400">🌍 Translations</button>
            </nav>
        </div>

        <!-- 1. TAB: BASIC INFO -->
        <div id="content-basic" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Package Title</label>
                    <input type="text" id="tour-title" name="title" value="{{ old('title', $tour->title) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" id="tour-slug" name="slug" value="{{ old('slug', $tour->slug) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Primary Category</label>
                    <select name="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Category</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $tour->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tour Category Type</label>
                    <select name="tour_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="safari" {{ old('tour_type', $tour->tour_type) == 'safari' ? 'selected' : '' }}>Wildlife Safari</option>
                        <option value="kilimanjaro-trekking" {{ old('tour_type', $tour->tour_type) == 'kilimanjaro-trekking' ? 'selected' : '' }}>Kilimanjaro Trekking</option>
                        <option value="day-trip" {{ old('tour_type', $tour->tour_type) == 'day-trip' ? 'selected' : '' }}>Day Trip Excursion</option>
                        <option value="zanzibar-vacation" {{ old('tour_type', $tour->tour_type) == 'zanzibar-vacation' ? 'selected' : '' }}>Zanzibar Beach Escape</option>
                        <option value="cultural-experience" {{ old('tour_type', $tour->tour_type) == 'cultural-experience' ? 'selected' : '' }}>Cultural Experience</option>
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
                <textarea id="tour-short-description" name="short_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('short_description', $tour->short_description) }}</textarea>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Description</label>
                <textarea id="tour-description" name="description" rows="10" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('description', $tour->description) }}</textarea>
            </div>
        </div>

        <!-- 2. TAB: PRICING -->
        <div id="content-pricing" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price per Adult (USD / TZS)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $tour->price) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Child Price</label>
                    <input type="number" step="0.01" name="child_price" value="{{ old('child_price', $tour->child_price) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Group Discount / Resident Price</label>
                    <input type="number" step="0.01" name="group_discount" value="{{ old('group_discount', $tour->group_discount) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deposit (%)</label>
                    <input type="number" name="deposit_percent" value="{{ old('deposit_percent', $tour->deposit_percent ?? 30) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                    <select name="currency" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="USD" {{ old('currency', $tour->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="TZS" {{ old('currency', $tour->currency) == 'TZS' ? 'selected' : '' }}>TZS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price Note / Basis</label>
                    <input type="text" name="price_note" value="{{ old('price_note', $tour->price_note) }}" placeholder="e.g. per person sharing" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <!-- 3. TAB: DESTINATION -->
        <div id="content-destination" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Primary Destination</label>
                    <select name="destination_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Destination</option>
                        @foreach(\App\Models\Destination::all() as $dest)
                            <option value="{{ $dest->id }}" {{ old('destination_id', $tour->destination_id) == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Departure / Start City</label>
                    <input type="text" name="departure_location" value="{{ old('departure_location', $tour->departure_location) }}" placeholder="e.g. Moshi / Arusha" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Return / Dropoff City</label>
                    <input type="text" name="return_location" value="{{ old('return_location', $tour->return_location) }}" placeholder="e.g. Moshi / Arusha / JRO Airport" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <!-- 4. TAB: DURATION -->
        <div id="content-duration" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration Days</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days', $tour->duration_days) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration Nights</label>
                    <input type="number" name="duration_nights" value="{{ old('duration_nights', $tour->duration_nights) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration Type</label>
                    <select name="duration_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="multi_day" {{ old('duration_type', $tour->duration_type) == 'multi_day' ? 'selected' : '' }}>Multi-day Tour</option>
                        <option value="full_day" {{ old('duration_type', $tour->duration_type) == 'full_day' ? 'selected' : '' }}>Full Day Excursion</option>
                        <option value="half_day" {{ old('duration_type', $tour->duration_type) == 'half_day' ? 'selected' : '' }}>Half Day Excursion</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daily Start Time</label>
                    <input type="text" name="start_time" value="{{ old('start_time', $tour->start_time ?? $tour->departure_time ?? '07:30 AM') }}" placeholder="e.g. 07:30 AM" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daily End Time</label>
                    <input type="text" name="end_time" value="{{ old('end_time', $tour->end_time ?? '05:30 PM') }}" placeholder="e.g. 05:30 PM" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <!-- 5. TAB: EXPERIENCE -->
        <div id="content-experience" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Difficulty Level</label>
                    <select name="difficulty_level" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="easy" {{ old('difficulty_level', $tour->difficulty_level) == 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="moderate" {{ old('difficulty_level', $tour->difficulty_level) == 'moderate' ? 'selected' : '' }}>Moderate</option>
                        <option value="challenging" {{ old('difficulty_level', $tour->difficulty_level) == 'challenging' ? 'selected' : '' }}>Challenging</option>
                        <option value="strenuous" {{ old('difficulty_level', $tour->difficulty_level) == 'strenuous' ? 'selected' : '' }}>Strenuous</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accommodation Preference Type</label>
                    <input type="text" name="accommodation_type" value="{{ old('accommodation_type', $tour->accommodation_type) }}" placeholder="e.g. Luxury Lodge / Tented Camp" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Group Size Min</label>
                    <input type="number" name="group_size_min" value="{{ old('group_size_min', $tour->group_size_min) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Group Size Max</label>
                    <input type="number" name="group_size_max" value="{{ old('group_size_max', $tour->group_size_max) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Age</label>
                    <input type="number" name="min_age" value="{{ old('min_age', $tour->min_age) }}" placeholder="e.g. 5" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Age</label>
                    <input type="number" name="max_age" value="{{ old('max_age', $tour->max_age) }}" placeholder="e.g. 80" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Languages Offered</label>
                    <input type="text" name="languages_offered" value="{{ $languagesDisplay }}" placeholder="e.g. English, Kiswahili, French, German" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Lead Guide</label>
                    <input type="text" name="assigned_guide" value="{{ old('assigned_guide', $tour->assigned_guide) }}" placeholder="e.g. Lead Safari Specialist" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Special Experience Notes</label>
                    <textarea name="special_notes" rows="3" placeholder="e.g. Great Migration seasonal highlight notes..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('special_notes', $tour->special_notes) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 6. TAB: ITINERARY -->
        <div id="content-itinerary" class="tab-content hidden">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Step-by-Step Schedule &amp; Itinerary Builder</h3>
                <button type="button" onclick="addItineraryDay()" class="bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition-all">+ Add Step / Day</button>
            </div>
            <div id="itinerary-days-container" class="space-y-4">
                @if(is_array($tour->itinerary) && count($tour->itinerary) > 0)
                    @foreach($tour->itinerary as $index => $day)
                    <div class="p-5 border border-gray-200 rounded-2xl bg-gray-50 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Step / Day #{{ $loop->iteration }}</span>
                            <button type="button" onclick="this.closest('.p-5').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Time / Day Label</label>
                                <input type="text" name="itinerary[{{ $index }}][time]" value="{{ $day['time'] ?? ('Day ' . ($index + 1)) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Title</label>
                                <input type="text" name="itinerary[{{ $index }}][title]" value="{{ $day['title'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Description</label>
                                <textarea name="itinerary[{{ $index }}][description]" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">{{ $day['description'] ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Meals Included</label>
                                <input type="text" name="itinerary[{{ $index }}][meals]" value="{{ $day['meals'] ?? $day['meal_plan'] ?? '' }}" placeholder="e.g. Breakfast, Lunch, Dinner" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Overnight Accommodation</label>
                                <input type="text" name="itinerary[{{ $index }}][accommodation]" value="{{ $day['accommodation'] ?? '' }}" placeholder="e.g. Serengeti Serena Lodge" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Travel Distance</label>
                                <input type="text" name="itinerary[{{ $index }}][distance]" value="{{ $day['distance'] ?? '' }}" placeholder="e.g. 150 km" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Drive / Trek Duration</label>
                                <input type="text" name="itinerary[{{ $index }}][drive_time]" value="{{ $day['drive_time'] ?? '' }}" placeholder="e.g. 3-4 hours" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day Photo Upload &amp; Library Image</label>
                                <div class="flex items-center gap-3">
                                    @if(!empty($day['image']) || !empty($day['cover_image']))
                                        <img src="{{ asset('storage/' . str_replace('storage/', '', $day['image'] ?? $day['cover_image'])) }}" class="w-16 h-12 object-cover rounded-lg border border-gray-300">
                                    @endif
                                    <input type="hidden" name="itinerary[{{ $index }}][image]" value="{{ $day['image'] ?? $day['cover_image'] ?? '' }}">
                                    <input type="file" name="itinerary_images[{{ $index }}]" class="text-xs file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-lg file:font-bold">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- 7. TAB: ROUTE MAP -->
        <div id="content-route-map" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Map Embed Code / Iframe</label>
                    <textarea id="map-location" name="map_location" rows="3" placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>' class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('map_location', $tour->map_location) }}</textarea>
                </div>
            </div>
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="text-base font-bold text-gray-900">Route Map Pins &amp; Coordinates</h3>
                <p class="mt-1 text-xs text-gray-600">Add verified GPS coordinates for each map pin. Route lines connect visible stops in sequential order.</p>
            </div>
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-bold text-gray-800">Map Pins</h4>
                <button type="button" onclick="addRouteStop()" class="px-3 py-2 rounded-lg bg-[#D4AF37] text-white text-xs font-bold">+ Add Map Pin</button>
            </div>
            <div id="route-stops-container" class="space-y-3">
                @foreach($tour->routeStops as $index => $stop)
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Pin Title *</label>
                                <input type="text" name="route_stops[{{ $index }}][title]" value="{{ $stop->title }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day #</label>
                                <input type="number" min="0" max="365" name="route_stops[{{ $index }}][day_number]" value="{{ $stop->day_number }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Type</label>
                                <select name="route_stops[{{ $index }}][stop_type]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                                    @foreach(\App\Models\TourRouteStop::STOP_TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected($stop->stop_type === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Latitude</label>
                                <input type="number" step="0.0000001" min="-90" max="90" name="route_stops[{{ $index }}][latitude]" value="{{ $stop->latitude }}" placeholder="-3.3675" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Longitude</label>
                                <input type="number" step="0.0000001" min="-180" max="180" name="route_stops[{{ $index }}][longitude]" value="{{ $stop->longitude }}" placeholder="36.6853" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-xs font-semibold text-gray-700">
                                <input type="hidden" name="route_stops[{{ $index }}][is_visible]" value="0">
                                <input type="checkbox" name="route_stops[{{ $index }}][is_visible]" value="1" @checked($stop->is_visible) class="w-4 h-4 rounded border-gray-300 text-amber-600">
                                Visible on Map
                            </label>
                            <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="px-3 py-1.5 rounded-lg bg-red-500 text-white text-xs font-bold">Remove Pin</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 8. TAB: MEETING POINT & PICKUP (100% UNIFIED, ZERO DUPLICATES) -->
        <div id="content-pickup" class="tab-content hidden">
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-xs space-y-8">
                {{-- Section 1: Meeting Point --}}
                <div class="border-b border-gray-200 pb-6 space-y-4">
                    <h3 class="text-base font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <span>📍</span> 1. Official Tour Meeting Point
                    </h3>
                    <p class="text-xs text-gray-500">Specify where the tour group officially gathers prior to departure.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Point Name</label>
                            <input type="text" name="default_meeting_point_name" value="{{ old('default_meeting_point_name', $tour->default_meeting_point_name ?: $tour->meeting_point) }}" placeholder="e.g. Twina Safaris Office — Arusha Hub" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Location URL</label>
                            <input type="url" name="meeting_point_google_maps_url" value="{{ old('meeting_point_google_maps_url', $tour->meeting_point_google_maps_url) }}" placeholder="https://maps.google.com/?q=..." class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Physical Address</label>
                            <textarea name="meeting_point_address" rows="2" placeholder="e.g. Plot 12, Boma Road, Arusha / Moshi, Tanzania" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meeting_point_address', $tour->meeting_point_address) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Point Latitude</label>
                            <input type="text" name="meeting_point_latitude" value="{{ old('meeting_point_latitude', $tour->meeting_point_latitude) }}" placeholder="-3.3675" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Point Longitude</label>
                            <input type="text" name="meeting_point_longitude" value="{{ old('meeting_point_longitude', $tour->meeting_point_longitude) }}" placeholder="36.6853" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                    </div>
                </div>

                {{-- Section 2: Supported Pickup Options & Pricing --}}
                <div class="border-b border-gray-200 pb-6 space-y-4">
                    <h3 class="text-base font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <span>🚙</span> 2. Supported Pickup Options &amp; Pricing
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Enabled Pickup Options for Guests</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @php
                                $currentOpts = (array) old('pickup_options', $tour->pickup_options ?? ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point']);
                            @endphp
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="hotel_pickup" {{ in_array('hotel_pickup', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Hotel Pickup</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="airport_pickup" {{ in_array('airport_pickup', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Airport Pickup (JRO/ARK)</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="twina_office" {{ in_array('twina_office', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Twina Safaris Office</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="designated_meeting_point" {{ in_array('designated_meeting_point', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Designated Meeting Point</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="custom_location" {{ in_array('custom_location', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Custom Pickup Location</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="own_transport" {{ in_array('own_transport', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded">
                                <span class="text-sm font-medium text-gray-700">Guest Arranges Own Transport</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Pricing Type</label>
                            <select name="pickup_pricing_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                <option value="included" {{ old('pickup_pricing_type', $tour->pickup_pricing_type ?? 'included') === 'included' ? 'selected' : '' }}>Included in tour price ($0.00)</option>
                                <option value="additional_charge" {{ old('pickup_pricing_type', $tour->pickup_pricing_type) === 'additional_charge' ? 'selected' : '' }}>Additional transfer fee applies</option>
                                <option value="area_based_free_or_charge" {{ old('pickup_pricing_type', $tour->pickup_pricing_type) === 'area_based_free_or_charge' ? 'selected' : '' }}>Free within operating area, extra charge outside</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Service Fee (USD)</label>
                            <input type="number" step="0.01" name="pickup_fee" value="{{ old('pickup_fee', $tour->pickup_fee ?? 0) }}" min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Free Operating Area</label>
                            <input type="text" name="pickup_area_name" value="{{ old('pickup_area_name', $tour->pickup_area_name) }}" placeholder="e.g. Moshi Town Central Radius (15km)" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Time Window</label>
                            <input type="text" name="pickup_time_info" value="{{ old('pickup_time_info', $tour->pickup_time_info) }}" placeholder="e.g. 07:30 AM - 08:00 AM" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Drop-off Arrangements</label>
                            <textarea name="dropoff_arrangements" rows="2" placeholder="e.g. Hotel drop-off in Moshi/Arusha or Kilimanjaro Airport transfer" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('dropoff_arrangements', $tour->dropoff_arrangements) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Guest Instructions --}}
                <div class="space-y-4">
                    <h3 class="text-base font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <span>📝</span> 3. Guest Pickup Instructions &amp; Identification
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guest-Facing Instructions</label>
                        <textarea name="pickup_instructions" rows="4" placeholder="e.g. Please wait in the hotel lobby 10 minutes prior to pickup time. Driver guide will carry a Twina Safaris sign board." class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('pickup_instructions', $tour->pickup_instructions) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 9. TAB: INCLUSIONS/EXCLUSIONS -->
        <div id="content-inclusions" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">What's Included</label>
                    <textarea name="inclusions_raw" rows="6" placeholder="One item per line..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('inclusions_raw', is_array($tour->inclusions) ? implode("\n", $tour->inclusions) : $tour->inclusions) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">What's Excluded</label>
                    <textarea name="exclusions_raw" rows="6" placeholder="One item per line..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('exclusions_raw', is_array($tour->exclusions) ? implode("\n", $tour->exclusions) : $tour->exclusions) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">What to Bring</label>
                    <textarea name="what_to_bring_raw" rows="4" placeholder="One item per line..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('what_to_bring_raw', is_array($tour->what_to_bring) ? implode("\n", $tour->what_to_bring) : $tour->what_to_bring) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Good to Know</label>
                    <textarea name="good_to_know_raw" rows="4" placeholder="One item per line..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('good_to_know_raw', is_array($tour->good_to_know) ? implode("\n", $tour->good_to_know) : $tour->good_to_know) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 10. TAB: OPTIONAL EXTRAS -->
        <div id="content-extras" class="tab-content hidden">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Optional Extra Addons</h3>
                <button type="button" onclick="addExtraAddon()" class="bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition-all">+ Add Extra Addon</button>
            </div>
            <div id="extras-container" class="space-y-4">
                @if(is_array($tour->extras) && count($tour->extras) > 0)
                    @foreach($tour->extras as $index => $extra)
                    <div class="p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Extra Addon #{{ $loop->iteration }}</span>
                            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Addon Name</label>
                                <input type="text" name="extras[{{ $index }}][name]" value="{{ $extra['name'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Price (USD)</label>
                                <input type="number" step="0.01" name="extras[{{ $index }}][price]" value="{{ $extra['price'] ?? 0 }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Child Price (USD)</label>
                                <input type="number" step="0.01" name="extras[{{ $index }}][child_price]" value="{{ $extra['child_price'] ?? 0 }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- 11. TAB: ACCOMMODATION TIERS -->
        <div id="content-accommodations" class="tab-content hidden">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Accommodation Package Tiers</h3>
                <button type="button" onclick="addAccomOption()" class="bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition-all">+ Add Accommodation Tier</button>
            </div>
            <div id="accommodations-container" class="space-y-4">
                @if(is_array($tour->accommodation_options) && count($tour->accommodation_options) > 0)
                    @foreach($tour->accommodation_options as $index => $opt)
                    <div class="p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Tier #{{ $loop->iteration }}</span>
                            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Tier ID / Name</label>
                                <input type="text" name="accommodation_options[{{ $index }}][id]" value="{{ $opt['id'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Label</label>
                                <input type="text" name="accommodation_options[{{ $index }}][label]" value="{{ $opt['label'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Price per Person (USD)</label>
                                <input type="number" step="0.01" name="accommodation_options[{{ $index }}][price]" value="{{ $opt['price'] ?? 0 }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- 12. TAB: FAQS -->
        <div id="content-faqs" class="tab-content hidden">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Frequently Asked Questions</h3>
                <button type="button" onclick="addFaq()" class="bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition-all">+ Add FAQ</button>
            </div>
            <div id="faqs-container" class="space-y-4">
                @if(is_array($tour->faqs) && count($tour->faqs) > 0)
                    @foreach($tour->faqs as $index => $faq)
                    <div class="p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">FAQ #{{ $loop->iteration }}</span>
                            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
                        </div>
                        <div class="space-y-2">
                            <input type="text" name="faqs[{{ $index }}][question]" value="{{ $faq['question'] ?? '' }}" placeholder="Question..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            <textarea name="faqs[{{ $index }}][answer]" rows="2" placeholder="Answer..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">{{ $faq['answer'] ?? '' }}</textarea>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- 13. TAB: MEDIA -->
        <div id="content-media" class="tab-content hidden">
            <div class="mb-8 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Main Featured Cover Image</h3>
                <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-8 bg-white" id="featured-image-container">
                    @if($tour->featured_image)
                        <img id="featured-preview" src="{{ asset('storage/' . $tour->featured_image) }}" class="w-full max-w-md h-64 object-cover rounded-xl mb-4 shadow-md">
                    @else
                        <img id="featured-preview" src="" class="hidden w-full max-w-md h-64 object-cover rounded-xl mb-4 shadow-md">
                        <div id="featured-placeholder" class="text-center py-10">
                            <div class="text-4xl mb-2">📸</div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">No Image Selected</p>
                        </div>
                    @endif
                    <input type="hidden" name="featured_image" id="featured_image_path" value="{{ old('featured_image', $tour->featured_image) }}">
                    <div class="flex gap-3 mt-4">
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'featured_image_path', previewId: 'featured-preview'}}))"
                                class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                            Choose from Library
                        </button>
                        <p class="text-[10px] text-gray-400 self-center">OR</p>
                        <input type="file" name="featured_image_upload" class="text-xs file:bg-gray-100 file:border-none file:px-4 file:py-2 file:rounded-lg file:font-black file:uppercase">
                    </div>
                </div>
            </div>

            <div class="mb-8 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Gallery Images</h3>
                @if($tour->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        @foreach($tour->images as $image)
                        <div class="relative group rounded-xl overflow-hidden shadow-sm border border-gray-200">
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-32 object-cover">
                            <button type="button" onclick="document.getElementById('delete-img-{{ $image->id }}').submit()" class="absolute top-2 right-2 bg-red-600 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                @endif
                <div x-data="{ libraryImages: [] }" class="space-y-4">
                    <div class="flex flex-wrap gap-3 mb-4" x-show="libraryImages.length > 0">
                        <template x-for="(img, index) in libraryImages" :key="index">
                            <div class="relative w-24 h-24">
                                <img :src="'/storage/' + img" class="w-full h-full object-cover rounded-lg shadow-md border border-amber-500">
                                <input type="hidden" name="gallery_library[]" :value="img">
                                <button type="button" @click="libraryImages.splice(index, 1)" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-lg">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div class="flex gap-3">
                        <button type="button"
                                @click="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'temp_gallery_path', previewId: 'temp_gallery_preview'}}))"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                            Add from Library
                        </button>
                        <input type="hidden" id="temp_gallery_path" @change="libraryImages.push($el.value); $el.value = ''">
                        <img id="temp_gallery_preview" src="" class="hidden">
                        <div class="h-10 w-px bg-gray-200 mx-1"></div>
                        <input type="file" name="gallery_images[]" id="gallery_upload_input" multiple accept="image/*" class="hidden" onchange="updateGalleryUploadCount(this)">
                        <button type="button" onclick="document.getElementById('gallery_upload_input').click()" class="bg-white border border-gray-200 text-gray-500 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-gray-50">
                            Upload New Files <span id="gallery-upload-count" class="ml-1 text-amber-600"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mb-6 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Video Content</h3>
                <label class="block text-sm font-medium text-gray-700 mb-1">YouTube/Vimeo URL</label>
                <input type="url" name="video_url" value="{{ old('video_url', $tour->video_url) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://www.youtube.com/watch?v=...">
            </div>
        </div>

        <!-- 14. TAB: AVAILABILITY -->
        <div id="content-availability" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $tour->start_date) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $tour->end_date) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Available Slots per Day</label>
                    <input type="number" name="available_slots" value="{{ old('available_slots', $tour->available_slots) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seasonal Tag</label>
                    <select name="seasonal_tag" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Season</option>
                        <option value="high" {{ old('seasonal_tag', $tour->seasonal_tag) == 'high' ? 'selected' : '' }}>High Season</option>
                        <option value="low" {{ old('seasonal_tag', $tour->seasonal_tag) == 'low' ? 'selected' : '' }}>Low Season</option>
                        <option value="year-round" {{ old('seasonal_tag', $tour->seasonal_tag) == 'year-round' ? 'selected' : '' }}>Year-round</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Cutoff Deadline (Days in Advance)</label>
                    <input type="number" name="booking_deadline_days" value="{{ old('booking_deadline_days', $tour->booking_deadline_days) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Availability Notes</label>
                    <textarea name="availability_notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('availability_notes', $tour->availability_notes) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 15. TAB: MARKETING -->
        <div id="content-marketing" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2 flex flex-wrap gap-4">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_published" {{ old('is_published', $tour->is_published) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm font-bold text-gray-700">Published</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_featured" {{ old('is_featured', $tour->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm font-bold text-gray-700">Featured Package</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_bestseller" {{ old('is_bestseller', $tour->is_bestseller) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm font-bold text-gray-700">Bestseller Badge</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_new" {{ old('is_new', $tour->is_new) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm font-bold text-gray-700">New Package Badge</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="limited_offer" {{ old('limited_offer', $tour->limited_offer) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm font-bold text-gray-700">Limited Offer Tag</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- 16. TAB: SEO -->
        <div id="content-seo" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" id="tour-meta-title" name="meta_title" value="{{ old('meta_title', $tour->meta_title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea id="tour-meta-description" name="meta_description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meta_description', $tour->meta_description) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                    <textarea id="tour-meta-keywords" name="meta_keywords" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meta_keywords', $tour->meta_keywords) }}</textarea>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 border-t border-gray-100 pt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Advanced SEO — Canonical URL</label>
                    <input type="text" name="canonical_url" value="{{ old('canonical_url', $tour->canonical_url) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://twinasafaris.com/tours/slug">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Advanced SEO — Robots Indexing</label>
                    <select name="robots_indexing" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="index, follow" {{ old('robots_indexing', $tour->robots_indexing ?? 'index, follow') === 'index, follow' ? 'selected' : '' }}>index, follow</option>
                        <option value="noindex, follow" {{ old('robots_indexing', $tour->robots_indexing) === 'noindex, follow' ? 'selected' : '' }}>noindex, follow</option>
                        <option value="index, nofollow" {{ old('robots_indexing', $tour->robots_indexing) === 'index, nofollow' ? 'selected' : '' }}>index, nofollow</option>
                        <option value="noindex, nofollow" {{ old('robots_indexing', $tour->robots_indexing) === 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Title</label>
                    <input type="text" name="og_title" value="{{ old('og_title', $tour->og_title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Description</label>
                    <textarea name="og_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('og_description', $tour->og_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Image</label>
                    <input type="text" name="og_image" value="{{ old('og_image', $tour->og_image) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Focus Keyword</label>
                    <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $tour->focus_keyword) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <!-- 17. TAB: LOGISTICS -->
        <div id="content-logistics" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle / Transport Type</label>
                    <select name="transport_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Transport</option>
                        <option value="4x4" {{ old('transport_type', $tour->transport_type) == '4x4' ? 'selected' : '' }}>4x4 Land Cruiser</option>
                        <option value="flight" {{ old('transport_type', $tour->transport_type) == 'flight' ? 'selected' : '' }}>Domestic Flight</option>
                        <option value="boat" {{ old('transport_type', $tour->transport_type) == 'boat' ? 'selected' : '' }}>Speed Boat / Ferry</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Operator Internal Notes</label>
                    <textarea name="internal_notes" rows="4" placeholder="Confidential operational notes for staff and guides only..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('internal_notes', $tour->internal_notes) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cancellation Policy</label>
                    <textarea name="cancellation_policy" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('cancellation_policy', $tour->cancellation_policy) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Refund Policy</label>
                    <textarea name="refund_policy" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('refund_policy', $tour->refund_policy) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 18. TAB: TRANSLATIONS -->
        <div id="content-translate" class="tab-content hidden" x-data="{ lang: 'sw' }">
            <div class="flex gap-2 mb-8 border-b border-gray-100 pb-4 overflow-x-auto">
                @foreach(['sw' => '🇰🇪 Kiswahili', 'de' => '🇩🇪 German', 'fr' => '🇫🇷 French', 'es' => '🇪🇸 Spanish', 'it' => '🇮🇹 Italian', 'zh' => '🇨🇳 Chinese', 'nl' => '🇳🇱 Dutch'] as $code => $label)
                    <button type="button" @click="lang = '{{ $code }}'" :class="lang === '{{ $code }}' ? 'bg-gold-50 border-gold-500 text-gold-700' : 'bg-white text-gray-400 border-gray-100'" class="px-4 py-2 rounded-lg border font-bold text-xs transition-all">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @foreach(['sw', 'de', 'fr', 'es', 'it', 'zh', 'nl'] as $locale)
            <div x-show="lang === '{{ $locale }}'" class="space-y-6">
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Title ({{ strtoupper($locale) }})</label>
                    <input type="text" name="translations[{{ $locale }}][title]" value="{{ old('translations.'.$locale.'.title', $tour->translate('title', $locale)) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Short Description ({{ strtoupper($locale) }})</label>
                    <textarea name="translations[{{ $locale }}][short_description]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">{{ old('translations.'.$locale.'.short_description', $tour->translate('short_description', $locale)) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Full Description ({{ strtoupper($locale) }})</label>
                    <textarea name="translations[{{ $locale }}][description]" rows="10" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">{{ old('translations.'.$locale.'.description', $tour->translate('description', $locale)) }}</textarea>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Footer Buttons -->
        <div class="pt-10 border-t border-gray-200 flex flex-col items-center gap-4">
            <button type="submit" class="w-full md:w-96 bg-[#D4AF37] hover:bg-[#b8920d] text-[#1a1209] font-black py-4 rounded-2xl transition-all shadow-xl shadow-gold-500/20 uppercase tracking-[0.2em] text-xs">
                Submit &amp; Save Changes
            </button>
            <a href="{{ route('admin.tours.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest transition-all">
                Cancel &amp; Return
            </a>
        </div>
    </form>

    {{-- Hidden Deletion Forms --}}
    @foreach($tour->images as $image)
        <form id="delete-img-{{ $image->id }}" action="{{ route('admin.tours.delete-image', $image) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>

<script>
function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-[#D4AF37]', 'text-[#D4AF37]');
        btn.classList.add('border-transparent', 'text-gray-500');
    });

    const activeContent = document.getElementById('content-' + tabName);
    const activeTabBtn = document.getElementById('tab-' + tabName);

    if (activeContent) activeContent.classList.remove('hidden');
    if (activeTabBtn) {
        activeTabBtn.classList.remove('border-transparent', 'text-gray-500');
        activeTabBtn.classList.add('border-[#D4AF37]', 'text-[#D4AF37]');
    }
}

let dayCount = {{ is_array($tour->itinerary) ? count($tour->itinerary) : 0 }};

function addItineraryDay() {
    dayCount++;
    const container = document.getElementById('itinerary-days-container');
    const div = document.createElement('div');
    div.className = 'p-5 border border-gray-200 rounded-2xl bg-gray-50 space-y-4';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Step / Day #${dayCount}</span>
            <button type="button" onclick="this.closest('.p-5').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Time / Day Label</label>
                <input type="text" name="itinerary[${dayCount - 1}][time]" value="Day ${dayCount}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-3">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Title</label>
                <input type="text" name="itinerary[${dayCount - 1}][title]" value="" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Description</label>
                <textarea name="itinerary[${dayCount - 1}][description]" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Meals Included</label>
                <input type="text" name="itinerary[${dayCount - 1}][meals]" value="Breakfast, Lunch, Dinner" placeholder="e.g. Breakfast, Lunch, Dinner" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Overnight Accommodation</label>
                <input type="text" name="itinerary[${dayCount - 1}][accommodation]" value="" placeholder="e.g. Safari Lodge / Camp" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Travel Distance</label>
                <input type="text" name="itinerary[${dayCount - 1}][distance]" value="" placeholder="e.g. 150 km" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Drive / Trek Duration</label>
                <input type="text" name="itinerary[${dayCount - 1}][drive_time]" value="" placeholder="e.g. 3-4 hours" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day Photo Upload</label>
                <input type="file" name="itinerary_images[${dayCount - 1}]" class="text-xs file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-lg file:font-bold">
            </div>
        </div>
    `;
    container.appendChild(div);
}

let routeStopIdx = {{ count($tour->routeStops) }};

function addRouteStop() {
    routeStopIdx++;
    const container = document.getElementById('route-stops-container');
    const div = document.createElement('div');
    div.className = 'rounded-2xl border border-gray-200 bg-gray-50 p-4 space-y-3';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Pin Title *</label>
                <input type="text" name="route_stops[${routeStopIdx - 1}][title]" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day #</label>
                <input type="number" min="0" max="365" name="route_stops[${routeStopIdx - 1}][day_number]" value="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Type</label>
                <select name="route_stops[${routeStopIdx - 1}][stop_type]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                    <option value="start">Start</option>
                    <option value="stop">Stop</option>
                    <option value="park">Park</option>
                    <option value="accommodation">Accommodation</option>
                    <option value="activity">Activity</option>
                    <option value="end">End</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Latitude</label>
                <input type="number" step="0.0000001" min="-90" max="90" name="route_stops[${routeStopIdx - 1}][latitude]" placeholder="-3.3675" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Longitude</label>
                <input type="number" step="0.0000001" min="-180" max="180" name="route_stops[${routeStopIdx - 1}][longitude]" placeholder="36.6853" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-xs font-semibold text-gray-700">
                <input type="hidden" name="route_stops[${routeStopIdx - 1}][is_visible]" value="0">
                <input type="checkbox" name="route_stops[${routeStopIdx - 1}][is_visible]" value="1" checked class="w-4 h-4 rounded border-gray-300 text-amber-600">
                Visible on Map
            </label>
            <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="px-3 py-1.5 rounded-lg bg-red-500 text-white text-xs font-bold">Remove Pin</button>
        </div>
    `;
    container.appendChild(div);
}

let extraCount = {{ is_array($tour->extras) ? count($tour->extras) : 0 }};

function addExtraAddon() {
    extraCount++;
    const container = document.getElementById('extras-container');
    const div = document.createElement('div');
    div.className = 'p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Extra Addon #${extraCount}</span>
            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Addon Name</label>
                <input type="text" name="extras[${extraCount - 1}][name]" value="" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Price (USD)</label>
                <input type="number" step="0.01" name="extras[${extraCount - 1}][price]" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Child Price (USD)</label>
                <input type="number" step="0.01" name="extras[${extraCount - 1}][child_price]" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>
    `;
    container.appendChild(div);
}

let accomCount = {{ is_array($tour->accommodation_options) ? count($tour->accommodation_options) : 0 }};

function addAccomOption() {
    accomCount++;
    const container = document.getElementById('accommodations-container');
    const div = document.createElement('div');
    div.className = 'p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">Tier #${accomCount}</span>
            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Tier ID / Name</label>
                <input type="text" name="accommodation_options[${accomCount - 1}][id]" value="tier-${accomCount}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Label</label>
                <input type="text" name="accommodation_options[${accomCount - 1}][label]" value="Standard Tier" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Price per Person (USD)</label>
                <input type="number" step="0.01" name="accommodation_options[${accomCount - 1}][price]" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
        </div>
    `;
    container.appendChild(div);
}

let faqCount = {{ is_array($tour->faqs) ? count($tour->faqs) : 0 }};

function addFaq() {
    faqCount++;
    const container = document.getElementById('faqs-container');
    const div = document.createElement('div');
    div.className = 'p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="font-bold text-xs uppercase tracking-wider text-amber-800">FAQ #${faqCount}</span>
            <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove</button>
        </div>
        <div class="space-y-2">
            <input type="text" name="faqs[${faqCount - 1}][question]" placeholder="Question..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            <textarea name="faqs[${faqCount - 1}][answer]" rows="2" placeholder="Answer..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs"></textarea>
        </div>
    `;
    container.appendChild(div);
}

function updateGalleryUploadCount(input) {
    const el = document.getElementById('gallery-upload-count');
    if (el && input.files) {
        el.textContent = input.files.length > 0 ? `(${input.files.length} selected)` : '';
    }
}

function slugify(text) {
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('tour-title');
    const slugInput = document.getElementById('tour-slug');
    const metaTitleInput = document.getElementById('tour-meta-title');
    let userEditedSlug = slugInput && slugInput.value.trim() !== '';

    if (slugInput) {
        slugInput.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                userEditedSlug = true;
            } else {
                userEditedSlug = false;
            }
        });
    }

    if (titleInput) {
        titleInput.addEventListener('input', function() {
            if (slugInput && !userEditedSlug) {
                slugInput.value = slugify(this.value);
            }
            if (metaTitleInput && metaTitleInput.value.trim() === '') {
                metaTitleInput.value = this.value;
            }
        });
    }

    const tourForm = document.getElementById('tour-form');
    if (tourForm) {
        tourForm.addEventListener('submit', function (event) {
            if (tourForm.dataset.submitted === '1') {
                event.preventDefault();
                return;
            }
            let fileCount = 0;
            tourForm.querySelectorAll('input[type="file"]').forEach(function (input) {
                fileCount += (input.files ? input.files.length : 0);
            });
            const maxFileUploads = @js((int) ini_get('max_file_uploads'));
            if (maxFileUploads > 0 && fileCount > maxFileUploads) {
                alert('You selected ' + fileCount + ' images, but the server accepts at most ' + maxFileUploads + ' files in one submission. Remove some images and try again.');
                event.preventDefault();
                return;
            }
            tourForm.dataset.submitted = '1';
            tourForm.querySelectorAll('button[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
                btn.dataset.label = btn.textContent.trim();
                btn.textContent = 'Saving…';
            });
        });
    }
});
</script>
@endsection
