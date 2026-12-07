@extends('admin.layouts.app')

@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour')

@php
    $enhancedSlugs = array_filter(array_map('trim', explode(',', (string) \App\Models\Setting::get('tour_enhancements_slugs', ''))));
    $enhancedTour = in_array($tour->slug, $enhancedSlugs, true);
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
                <p class="text-xs text-amber-900/80 mb-3">All image fields are intentionally empty. Upload your own images in this form. The following items still need your review before publication:</p>
                <ul class="list-disc list-inside text-xs text-amber-900/90 space-y-1">
                    <li>Exact day-by-day activities and park sequence.</li>
                    <li>Hotel allocation / night sequence (sheet <code>day_1</code> is an Arusha hotel for all options; at-a-glance says Night 1 near Lake Manyara).</li>
                    <li>Whether <code>day_0</code> is optional and how the 2 counted nights are allocated.</li>
                    <li>Availability, board basis, cancellation terms and whether names are contractual.</li>
                    <li>Exact Day 3 end point and transfers.</li>
                    <li>Human approval of the Kiswahili text (use the Translate tab).</li>
                    <li>Images with verified usage rights.</li>
                    <li>GSC / GA4 permissions (documented; no passwords).</li>
                </ul>
                <p class="text-[11px] text-amber-800/80 mt-3">Full detail: <code>docs/tours/3-day-arusha-manyara-ngorongoro/verification-pack.md</code></p>
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.tours.update', $tour) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 mb-6 overflow-x-auto no-scrollbar">
            <nav class="flex space-x-6 min-w-max">
                <button type="button" onclick="showTab('basic')" id="tab-basic" class="tab-btn pb-4 border-b-2 font-medium text-sm border-[#D4AF37] text-[#D4AF37]">Basic Info</button>
                <button type="button" onclick="showTab('pricing')" id="tab-pricing" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Pricing</button>
                <button type="button" onclick="showTab('destination')" id="tab-destination" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Destination</button>
                <button type="button" onclick="showTab('duration')" id="tab-duration" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Duration</button>
                <button type="button" onclick="showTab('experience')" id="tab-experience" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Experience</button>
                <button type="button" onclick="showTab('itinerary')" id="tab-itinerary" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Itinerary</button>
                <button type="button" onclick="showTab('route-map')" id="tab-route-map" class="tab-btn pb-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Route Map</button>
                <button type="button" onclick="showTab('pickup')" id="tab-pickup" class="tab-btn pb-4 border-b-2 font-bold text-sm border-transparent text-amber-700 hover:text-amber-800 hover:border-amber-400">📍 Meeting Point & Pickup</button>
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

        <!-- Tab Contents -->
        <div id="content-basic" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Package Title</label>
                    <input type="text" id="tour-title" name="title" value="{{ old('title', $tour->title) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <x-admin.field-guidance
                        targetId="tour-title"
                        minCount="20"
                        maxCount="65"
                        theme="light"
                        what="Enter a descriptive tour title specifying main destinations, duration, and experience type."
                        why="Crucial headline for search engines, social media links, and guest booking decisions."
                        guidelines="Keep titles between 20–65 characters. Include main destination names."
                        example="5-Day Serengeti & Ngorongoro Crater Safari Expedition"
                        mistakes="Avoid vague titles or arbitrary internal codes."
                    />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" id="tour-slug" name="slug" value="{{ old('slug', $tour->slug) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <p class="mt-1 text-xs text-gray-500">Leave blank to auto-generate from title</p>
                    <x-admin.field-guidance
                        targetId="tour-slug"
                        theme="light"
                        what="URL-friendly text identifier used in browser web addresses."
                        why="Ensures human-readable, SEO-optimized canonical web URLs."
                        guidelines="Use lowercase letters, numbers, and hyphens only."
                        example="5-day-serengeti-ngorongoro-safari-expedition"
                    />
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
                <textarea id="tour-short-description" name="short_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('short_description', $tour->short_description) }}</textarea>
                <x-admin.field-guidance
                    targetId="tour-short-description"
                    minCount="100"
                    maxCount="350"
                    theme="light"
                    what="A concise 2–3 sentence overview of the tour experience."
                    why="Used on search listing cards, category views, and OpenGraph previews."
                    guidelines="Target 100–350 characters. Mention destinations visited, guide service, and vehicle style."
                    example="Discover Tanzania's wildlife highlights on a 5-day safari exploring Lake Manyara's flamingos, Serengeti's endless plains, and Ngorongoro Crater."
                />
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Description</label>
                <textarea id="tour-description" name="description" rows="10" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('description', $tour->description) }}</textarea>
                <x-admin.field-guidance
                    targetId="tour-description"
                    minCount="150"
                    maxCount="1500"
                    countType="words"
                    theme="light"
                    what="Comprehensive storytelling description detailing the full tour journey."
                    why="Essential for traveler booking conversions, Google search authority, and AI search indexing."
                    guidelines="Target 150–800+ words. Describe landscapes, wildlife, accommodation comfort, and daily pace."
                    example="This 5-day safari offers an extraordinary journey into northern Tanzania's iconic wilderness sanctuaries..."
                />
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Highlights</label>
                <div id="highlights-container" class="space-y-2">
                    @if(is_array($tour->highlights) && count($tour->highlights) > 0)
                        @foreach($tour->highlights as $highlight)
                            <div class="flex gap-2">
                                <input type="text" name="highlights[]" value="{{ is_array($highlight) ? implode(', ', $highlight) : $highlight }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                            </div>
                        @endforeach
                    @endif
                    <div class="flex gap-2">
                        <input type="text" name="highlights[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <button type="button" onclick="addHighlight()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="content-pricing" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (USD / TZS)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $tour->price) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Child Price</label>
                    <input type="number" step="0.01" name="child_price" value="{{ old('child_price', $tour->child_price) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Group Discount</label>
                    <input type="number" step="0.01" name="group_discount" value="{{ old('group_discount', $tour->group_discount) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deposit (%)</label>
                    <input type="number" name="deposit_percent" value="{{ old('deposit_percent', $tour->deposit_percent) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                    <select name="currency" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="USD" {{ old('currency', $tour->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="TZS" {{ old('currency', $tour->currency) == 'TZS' ? 'selected' : '' }}>TZS</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Public Price Note</label>
                    <input type="text" name="price_note" value="{{ old('price_note', $tour->price_note) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <p class="mt-1 text-[11px] text-gray-400">Shown publicly under the price. Leave empty only if you want the site default.</p>
                </div>

                <div class="md:col-span-2 rounded-2xl border border-gray-200 bg-gray-50 p-5 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <label class="block text-sm font-bold text-gray-800">Child age brackets (optional)</label>
                            <p class="mt-1 text-[11px] text-gray-500">Used when no accommodation package is selected. Leave empty to keep the single child price above. Paid children count toward group size; a 0% bracket is free and does not.</p>
                        </div>
                        <button type="button" onclick="addChildBracket()" class="shrink-0 px-3 py-2 rounded-lg bg-[#D4AF37] text-white text-xs font-bold">+ Add bracket</button>
                    </div>

                    <div id="child-brackets-container" class="space-y-2">
                        @foreach((array) old('child_age_brackets', $tour->child_age_brackets ?? []) as $bracket)
                            <div class="grid grid-cols-2 md:grid-cols-12 gap-2 items-end">
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Min age</label>
                                    <input type="number" min="0" max="17" step="1" name="child_age_brackets[{{ $loop->index }}][min_age]" value="{{ $bracket['min_age'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Max age</label>
                                    <input type="number" min="0" max="17" step="1" name="child_age_brackets[{{ $loop->index }}][max_age]" value="{{ $bracket['max_age'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Pricing type</label>
                                    <select name="child_age_brackets[{{ $loop->index }}][pricing_type]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                                        <option value="fixed" @selected(($bracket['pricing_type'] ?? 'fixed') === 'fixed')>Fixed amount</option>
                                        <option value="percentage" @selected(($bracket['pricing_type'] ?? '') === 'percentage')>% of adult price</option>
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Value</label>
                                    <input type="number" min="0" step="0.01" name="child_age_brackets[{{ $loop->index }}][value]" value="{{ $bracket['value'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                                </div>
                                <div class="md:col-span-2">
                                    <button type="button" onclick="this.closest('.grid').remove()" class="w-full px-3 py-2 rounded-lg bg-red-500 text-white text-xs font-bold">Remove</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div id="content-destination" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $tour->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Destination</label>
                    <select name="destination_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Destination</option>
                        @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ old('destination_id', $tour->destination_id) == $dest->id ? 'selected' : '' }}>{{ $dest->name }}, {{ $dest->country }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Point</label>
                    <input type="text" name="meeting_point" value="{{ old('meeting_point', $tour->meeting_point) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <div id="content-duration" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Number of Days</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days', $tour->duration_days) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Number of Nights</label>
                    <input type="number" name="duration_nights" value="{{ old('duration_nights', $tour->duration_nights) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
            </div>
        </div>

        <div id="content-experience" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Physical Intensity / Difficulty</label>
                    <select name="difficulty_level" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Intensity</option>
                        <option value="low" {{ old('difficulty_level', $tour->difficulty_level) == 'low' || old('difficulty_level', $tour->difficulty_level) == 'easy' ? 'selected' : '' }}>Low Intensity (Light Activity)</option>
                        <option value="moderate" {{ old('difficulty_level', $tour->difficulty_level) == 'moderate' ? 'selected' : '' }}>Moderate Intensity</option>
                        <option value="hard" {{ old('difficulty_level', $tour->difficulty_level) == 'hard' || old('difficulty_level', $tour->difficulty_level) == 'strenuous' ? 'selected' : '' }}>High / Strenuous Intensity</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tour Type / Grouping</label>
                    <select name="tour_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select Type</option>
                        <option value="group" {{ old('tour_type', $tour->tour_type) == 'group' ? 'selected' : '' }}>Group Tour</option>
                        <option value="private" {{ old('tour_type', $tour->tour_type) == 'private' ? 'selected' : '' }}>Private Tour</option>
                        <option value="luxury" {{ old('tour_type', $tour->tour_type) == 'luxury' ? 'selected' : '' }}>Luxury Safari</option>
                        <option value="budget" {{ old('tour_type', $tour->tour_type) == 'budget' ? 'selected' : '' }}>Budget Safari</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Group Size</label>
                    <input type="number" name="group_size_min" value="{{ old('group_size_min', $tour->group_size_min) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="e.g. 2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Group Size</label>
                    <input type="number" name="group_size_max" value="{{ old('group_size_max', $tour->group_size_max) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="e.g. 6">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accommodation Type</label>
                    <select name="accommodation_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select</option>
                        <option value="lodge" {{ old('accommodation_type', $tour->accommodation_type) == 'lodge' ? 'selected' : '' }}>Lodge</option>
                        <option value="camping" {{ old('accommodation_type', $tour->accommodation_type) == 'camping' ? 'selected' : '' }}>Camping</option>
                        <option value="hotel" {{ old('accommodation_type', $tour->accommodation_type) == 'hotel' ? 'selected' : '' }}>Hotel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transport Type</label>
                    <select name="transport_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select</option>
                        <option value="4x4" {{ old('transport_type', $tour->transport_type) == '4x4' ? 'selected' : '' }}>4x4 Jeep</option>
                        <option value="flight" {{ old('transport_type', $tour->transport_type) == 'flight' ? 'selected' : '' }}>Flight</option>
                        <option value="boat" {{ old('transport_type', $tour->transport_type) == 'boat' ? 'selected' : '' }}>Boat</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="content-itinerary" class="tab-content hidden">
            <div x-data="{ mode: 'builder' }">
                <input type="hidden" name="itinerary_mode" :value="mode">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <button type="button" @click="mode = 'builder'" :class="mode === 'builder' ? 'bg-white shadow-sm text-amber-600' : 'text-gray-500'" class="px-4 py-2 rounded-lg text-xs font-bold uppercase transition-all">Manual Builder</button>
                        <button type="button" @click="mode = 'code'" :class="mode === 'code' ? 'bg-white shadow-sm text-amber-600' : 'text-gray-500'" class="px-4 py-2 rounded-lg text-xs font-bold uppercase transition-all">Magic Code Mode (ChatGPT)</button>
                    </div>
                    <button x-show="mode === 'builder'" type="button" id="add-itinerary-day" class="bg-[#D4AF37] hover:bg-[#b8920d] text-[#1a1209] font-semibold px-4 py-2 rounded-lg text-sm transition-colors">+ Add Day</button>
                </div>

                {{-- Manual Builder UI --}}
                <div x-show="mode === 'builder'" id="itinerary-container" class="space-y-4 mb-6">
                    @if(is_array($tour->itinerary) && count($tour->itinerary) > 0)
                        @foreach($tour->itinerary as $dayNum => $day)
                            <div class="mb-6 p-4 border border-gray-200 rounded-lg bg-gray-50">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="font-medium text-gray-800">Day {{ $dayNum }}</h4>
                                    <button type="button" class="remove-day text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Day Title</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][title]" value="{{ is_array($day['title'] ?? ($day['day_title'] ?? '')) ? implode(', ', $day['title'] ?? ($day['day_title'] ?? '')) : ($day['title'] ?? ($day['day_title'] ?? '')) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea name="itinerary[{{ $dayNum }}][description]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ is_array($day['description'] ?? '') ? implode("\n", $day['description']) : ($day['description'] ?? '') }}</textarea>
                                    </div>
                                    @php
                                        $rawPath = $day['image'] ?? $day['cover_image'] ?? ($day['images'][0]['url'] ?? '');
                                        if (is_array($rawPath)) { $rawPath = $rawPath['url'] ?? ''; }

                                        $hasImage = !empty($rawPath);
                                        $dayImageUrl = '';
                                        if ($hasImage) {
                                            if (str_starts_with($rawPath, 'http')) {
                                                $dayImageUrl = $rawPath;
                                            } elseif (str_starts_with($rawPath, 'storage/') || str_starts_with($rawPath, '/storage/')) {
                                                $dayImageUrl = asset($rawPath);
                                            } else {
                                                $dayImageUrl = asset('storage/' . ltrim($rawPath, '/'));
                                            }
                                        }
                                    @endphp
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Day Image (Optional)</label>
                                        <div class="p-3 border border-dashed border-gray-300 rounded-lg bg-white flex flex-col sm:flex-row items-center gap-4">
                                            <div id="day-img-preview-container-{{ $dayNum }}" class="{{ $hasImage ? '' : 'hidden' }} relative w-32 h-24 rounded-lg overflow-hidden border border-gray-200 shrink-0">
                                                <img id="day-img-preview-{{ $dayNum }}" src="{{ $dayImageUrl }}" class="w-full h-full object-cover">
                                                <button type="button" onclick="removeDayImage({{ $dayNum }})" class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full p-1 shadow transition-all" title="Remove Image">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            <input type="hidden" name="itinerary[{{ $dayNum }}][image]" id="day-img-input-{{ $dayNum }}" value="{{ $rawPath }}">
                                            <input type="hidden" name="itinerary[{{ $dayNum }}][remove_image]" id="day-remove-img-{{ $dayNum }}" value="0">
                                            <div class="flex-1 w-full">
                                                <input type="file" name="itinerary_images[{{ $dayNum }}]" id="day-file-input-{{ $dayNum }}" accept="image/*" onchange="previewDayImage(this, {{ $dayNum }})" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D4AF37]/10 file:text-[#1a1209] hover:file:bg-[#D4AF37]/20 transition-all cursor-pointer">
                                                <p class="text-[11px] text-gray-400 mt-1">Upload a photo for this day (PNG, JPG, WEBP up to 10MB).</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Accommodation</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][accommodation]" value="{{ is_array($day['accommodation'] ?? '') ? implode(', ', $day['accommodation']) : ($day['accommodation'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Meals</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][meals]" value="{{ is_array($day['meals'] ?? '') ? implode(', ', $day['meals']) : ($day['meals'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Distance</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][distance]" value="{{ is_array($day['distance'] ?? '') ? implode(', ', $day['distance']) : ($day['distance'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Hiking Time</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][hiking_time]" value="{{ is_array($day['hiking_time'] ?? '') ? implode(', ', $day['hiking_time']) : ($day['hiking_time'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Habitat</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][habitat]" value="{{ is_array($day['habitat'] ?? '') ? implode(', ', $day['habitat']) : ($day['habitat'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Elevation</label>
                                        <input type="text" name="itinerary[{{ $dayNum }}][elevation]" value="{{ is_array($day['elevation'] ?? '') ? implode(', ', $day['elevation']) : ($day['elevation'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Activities</label>
                                        <textarea name="itinerary[{{ $dayNum }}][activities]" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ is_array($day['activities'] ?? '') ? implode(', ', $day['activities']) : ($day['activities'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Magic Code Mode UI --}}
                <div x-show="mode === 'code'" x-cloak class="space-y-4">
                    <div class="bg-indigo-50 border border-indigo-200 p-6 rounded-2xl text-xs text-indigo-800">
                        <p class="font-black mb-3 uppercase tracking-widest flex items-center gap-2">
                            <span class="text-lg">🚀</span> Super Magic Mode (All-in-One)
                        </p>
                        <p class="mb-4 leading-relaxed">Unaweza kubandika kodi moja inayojumuisha <strong>Itinerary</strong>, <strong>Inclusions</strong>, <strong>Exclusions</strong>, na <strong>FAQs</strong> kwa pamoja. ChatGPT atakupa kila kitu kwa mpigo mmoja!</p>
                    </div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Raw JSON Package Data</label>
                    <textarea name="itinerary_raw" rows="20" class="w-full font-mono text-xs bg-gray-900 text-green-400 p-6 rounded-2xl focus:outline-none border-none shadow-2xl" placeholder="Paste the full JSON object here...">{{ json_encode(['itinerary' => $tour->itinerary, 'inclusions' => $tour->inclusions, 'exclusions' => $tour->exclusions, 'faqs' => $tour->faqs], JSON_PRETTY_PRINT) }}</textarea>
                </div>
            </div>
        </div>
        <div id="content-route-map" class="tab-content hidden">
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="text-base font-bold text-gray-900">Route stops &amp; map pins</h3>
                <p class="mt-1 text-xs text-gray-600">Add only places you have verified. A stop appears on the public Leaflet map only when both latitude and longitude are filled in. Leave the coordinates blank and the stop remains an itinerary note.</p>
                <p class="mt-2 text-[11px] font-semibold text-amber-800">Never paste guessed coordinates. You can copy verified coordinates from OpenStreetMap.</p>
            </div>

            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-bold text-gray-800">Stops</h4>
                <button type="button" onclick="addRouteStop()" class="px-3 py-2 rounded-lg bg-[#D4AF37] text-white text-xs font-bold">+ Add stop</button>
            </div>

            <div id="route-stops-container" class="space-y-3">
                @foreach($tour->routeStops as $index => $stop)
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Title *</label>
                                <input type="text" name="route_stops[{{ $index }}][title]" value="{{ $stop->title }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day</label>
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
                                <input type="number" step="0.0000001" min="-90" max="90" name="route_stops[{{ $index }}][latitude]" value="{{ $stop->latitude }}" placeholder="Verified only" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Longitude</label>
                                <input type="number" step="0.0000001" min="-180" max="180" name="route_stops[{{ $index }}][longitude]" value="{{ $stop->longitude }}" placeholder="Verified only" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                            <div class="md:col-span-9">
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Description</label>
                                <input type="text" name="route_stops[{{ $index }}][description]" value="{{ $stop->description }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                            </div>
                            <div class="md:col-span-2">
                                <label class="flex items-center gap-2 text-xs font-semibold text-gray-700">
                                    <input type="hidden" name="route_stops[{{ $index }}][is_visible]" value="0">
                                    <input type="checkbox" name="route_stops[{{ $index }}][is_visible]" value="1" @checked($stop->is_visible) class="w-4 h-4 rounded border-gray-300 text-amber-600">
                                    Visible
                                </label>
                            </div>
                            <div class="md:col-span-1">
                                <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="w-full px-3 py-2 rounded-lg bg-red-500 text-white text-xs font-bold">Remove</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="mt-3 text-[11px] text-gray-500">The public map is generated from visible stops with coordinates. The route line follows the saved stop order.</p>
        </div>
        <div id="content-inclusions" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">What's Included</label>
                    <div id="inclusions-container" class="space-y-2">
                        @if(is_array($tour->inclusions) && count($tour->inclusions) > 0)
                            @foreach($tour->inclusions as $inclusion)
                                <div class="flex gap-2">
                                    <input type="text" name="inclusions[]" value="{{ is_array($inclusion) ? implode(', ', $inclusion) : $inclusion }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex gap-2">
                            <input type="text" name="inclusions[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <button type="button" onclick="addInclusion()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">What's Not Included</label>
                    <div id="exclusions-container" class="space-y-2">
                        @if(is_array($tour->exclusions) && count($tour->exclusions) > 0)
                            @foreach($tour->exclusions as $exclusion)
                                <div class="flex gap-2">
                                    <input type="text" name="exclusions[]" value="{{ is_array($exclusion) ? implode(', ', $exclusion) : $exclusion }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex gap-2">
                            <input type="text" name="exclusions[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <button type="button" onclick="addExclusion()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">What to Bring</label>
                    <div id="what-to-bring-container" class="space-y-2">
                        @if(is_array($tour->what_to_bring) && count($tour->what_to_bring) > 0)
                            @foreach($tour->what_to_bring as $item)
                                <div class="flex gap-2">
                                    <input type="text" name="what_to_bring[]" value="{{ is_array($item) ? implode(', ', $item) : $item }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex gap-2">
                            <input type="text" name="what_to_bring[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <button type="button" onclick="addWhatToBring()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Good to Know</label>
                    <div id="good-to-know-container" class="space-y-2">
                        @if(is_array($tour->good_to_know) && count($tour->good_to_know) > 0)
                            @foreach($tour->good_to_know as $item)
                                <div class="flex gap-2">
                                    <input type="text" name="good_to_know[]" value="{{ is_array($item) ? implode(', ', $item) : $item }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex gap-2">
                            <input type="text" name="good_to_know[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <button type="button" onclick="addGoodToKnow()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Optional Extras -->
        <div id="content-extras" class="tab-content hidden">
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-xs">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-200">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Optional Extras</h3>
                        <p class="text-xs text-gray-500">Add add-on services or activities (e.g., Hot Air Balloon Safari, Airport Transfer, Single Supplement) that guests can select during booking.</p>
                    </div>
                    <button type="button" onclick="addTourExtra()" class="px-4 py-2 bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold text-xs uppercase tracking-wider rounded-lg shadow transition-all">+ Add Extra</button>
                </div>

                <div id="extras-container" class="space-y-4">
                    {{-- Dynamically added extras --}}
                </div>
            </div>
        </div>

        <!-- Tab: Accommodation Options -->
        <div id="content-accommodations" class="tab-content hidden">
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-gray-200">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Accommodation Options & Tiered Pricing</h3>
                        <p class="text-xs text-gray-500">Fill in accommodation levels (e.g. Budget, Standard, Comfort, Premium, Luxury) for this package if applicable.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="loadSampleAccommodationTiers()" class="px-3.5 py-2 bg-stone-800 hover:bg-stone-900 text-amber-300 font-bold text-xs uppercase tracking-wider rounded-lg shadow transition-all">
                            ⚡ Load 5-Tier Sample
                        </button>
                        <button type="button" onclick="addAccommodationTier()" class="px-4 py-2 bg-[#D4AF37] hover:bg-[#b8920d] text-white font-bold text-xs uppercase tracking-wider rounded-lg shadow transition-all">
                            + Add Tier
                        </button>
                    </div>
                </div>

                <div id="acc-options-container" class="space-y-6">
                    @php
                        $editAccOptions = is_array($tour->accommodation_options) ? $tour->accommodation_options : [];
                    @endphp

                    @forelse($editAccOptions as $aIdx => $aOpt)
                        <div class="p-5 border border-gray-200 rounded-xl bg-gray-50/80 shadow-xs acc-row space-y-4">
                            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-3">
                                    <span class="cursor-move text-gray-400 font-bold" title="Drag to reorder">☰</span>
                                    <h4 class="font-bold text-gray-900 text-sm">Tier #{{ $aIdx + 1 }}: <span class="text-[#D4AF37]">{{ $aOpt['name'] ?? 'Tier Option' }}</span></h4>
                                </div>
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center gap-1.5 text-xs font-bold text-gray-700 cursor-pointer">
                                        <input type="radio" name="default_acc_tier_select" value="{{ $aIdx }}" {{ !empty($aOpt['is_default']) ? 'checked' : '' }} onchange="setDefaultAccTier({{ $aIdx }})" class="text-amber-600 focus:ring-amber-500">
                                        <span>Default Selection</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 text-xs font-bold text-gray-700 cursor-pointer">
                                        <input type="checkbox" name="accommodation_options[{{ $aIdx }}][is_active]" value="1" {{ (!isset($aOpt['is_active']) || !empty($aOpt['is_active'])) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                                        <span>Active</span>
                                    </label>
                                    <button type="button" onclick="this.closest('.acc-row').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove Tier</button>
                                </div>
                            </div>

                            <input type="hidden" name="accommodation_options[{{ $aIdx }}][id]" value="{{ $aOpt['id'] ?? 'acc_' . $aIdx }}">
                            <input type="hidden" name="accommodation_options[{{ $aIdx }}][is_default]" id="acc_is_default_{{ $aIdx }}" value="{{ !empty($aOpt['is_default']) ? '1' : '0' }}">
                            <input type="hidden" name="accommodation_options[{{ $aIdx }}][existing_image]" value="{{ $aOpt['image'] ?? '' }}">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Option Name *</label>
                                    <input type="text" name="accommodation_options[{{ $aIdx }}][name]" value="{{ $aOpt['name'] ?? '' }}" required class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-[#D4AF37]" placeholder="e.g. Budget, Standard, Comfort">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Price (USD) *</label>
                                    <input type="number" step="0.01" name="accommodation_options[{{ $aIdx }}][price]" value="{{ $aOpt['price'] ?? 0 }}" required class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-[#D4AF37]" placeholder="1750.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Hotel Thumbnail Photo</label>
                                    <input type="file" name="accommodation_options[{{ $aIdx }}][image_upload]" accept="image/*" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs bg-white">
                                    @if(!empty($aOpt['image']))
                                        <div class="mt-1 flex items-center gap-2">
                                            <img src="{{ $aOpt['image'] }}" class="w-8 h-8 rounded object-cover border">
                                            <span class="text-[10px] text-gray-500 truncate">Current Image</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Daily Hotel / Lodge Assignments</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 0 (Arrival)</label>
                                        <input type="text" name="accommodation_options[{{ $aIdx }}][hotels][day_0]" value="{{ $aOpt['hotels']['day_0'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Hotel in Arusha/Moshi">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 1</label>
                                        <input type="text" name="accommodation_options[{{ $aIdx }}][hotels][day_1]" value="{{ $aOpt['hotels']['day_1'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 1">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 2</label>
                                        <input type="text" name="accommodation_options[{{ $aIdx }}][hotels][day_2]" value="{{ $aOpt['hotels']['day_2'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 2">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 3</label>
                                        <input type="text" name="accommodation_options[{{ $aIdx }}][hotels][day_3]" value="{{ $aOpt['hotels']['day_3'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div id="no-acc-msg" class="p-8 text-center text-gray-400 italic bg-gray-50 border border-dashed border-gray-300 rounded-xl">
                            No accommodation options added for this package yet. Click <strong>"+ Add Tier"</strong> or <strong>"⚡ Load 5-Tier Sample"</strong> to configure tiers.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        <div id="content-faqs" class="tab-content hidden">
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tour FAQs</h3>
                    <button type="button" id="add-faq" class="bg-[#D4AF37] hover:bg-[#b8920d] text-[#1a1209] font-semibold px-4 py-2 rounded-lg text-sm transition-colors">+ Add FAQ</button>
                </div>
                <div id="faqs-container" class="space-y-4">
                    @if(is_array($tour->faqs) && count($tour->faqs) > 0)
                        @foreach($tour->faqs as $index => $faq)
                            <div class="p-4 border border-gray-200 rounded-lg bg-gray-50">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="font-medium text-gray-800">FAQ #{{ $index + 1 }}</h4>
                                    <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Question</label>
                                        <input type="text" name="faqs[{{ $index }}][question]" value="{{ $faq['question'] ?? '' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Answer</label>
                                        <textarea name="faqs[{{ $index }}][answer]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ $faq['answer'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div id="content-media" class="tab-content hidden">
            <div class="mb-8 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Main Featured Image</h3>

                <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-8 bg-white" id="featured-image-container">
                    @if($tour->featured_image)
                        <img id="featured-preview" src="{{ asset('storage/' . $tour->featured_image) }}" class="w-full max-w-md h-64 object-cover rounded-xl mb-4 shadow-md">
                        <div id="featured-placeholder" class="hidden text-center py-10">
                            <div class="text-4xl mb-2">📸</div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">No Image Selected</p>
                        </div>
                    @else
                        <img id="featured-preview" src="" class="hidden w-full max-w-md h-64 object-cover rounded-xl mb-4 shadow-md">
                        <div id="featured-placeholder" class="text-center py-10">
                            <div class="text-4xl mb-2">📸</div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">No Image Selected</p>
                        </div>
                    @endif

                    <input type="hidden" name="featured_image" id="featured_image_path" value="{{ $tour->featured_image }}">

                    <div class="flex gap-3">
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'featured_image_path', previewId: 'featured-preview'}}))"
                                class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                            Change from Library
                        </button>
                        <p class="text-[10px] text-gray-400 self-center">OR</p>
                        <input type="file" name="featured_image_upload" class="text-xs file:bg-gray-100 file:border-none file:px-4 file:py-2 file:rounded-lg file:font-black file:uppercase">
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 mt-4 italic">Recommended size: 1920x1080px. Picking from Library ensures WebP optimization.</p>
            </div>

            <div class="mb-8 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Gallery Images (Multiple)</h3>

                @if($tour->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-6">
                        @foreach($tour->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->url }}" class="h-32 w-full object-cover rounded-lg shadow-sm border border-white">
                                <button type="button"
                                        onclick="if(confirm('Delete this gallery image?')) { document.getElementById('delete-img-{{ $image->id }}').submit(); }"
                                        class="absolute top-2 right-2 bg-red-600 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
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
                        {{-- Hidden elements for picker logic --}}
                        <input type="hidden" id="temp_gallery_path" @change="libraryImages.push($el.value); $el.value = ''">
                        <img id="temp_gallery_preview" src="" class="hidden">

                        <div class="h-10 w-px bg-gray-200 mx-1"></div>

                        <input type="file" name="gallery_images[]" id="gallery_upload_input" multiple accept="image/*" class="hidden" onchange="updateGalleryUploadCount(this)">
                        <button type="button" onclick="document.getElementById('gallery_upload_input').click()" class="bg-white border border-gray-200 text-gray-500 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-gray-50">
                            Upload New Files <span id="gallery-upload-count" class="ml-1 text-amber-600"></span>
                        </button>
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 mt-4 italic">Tip: You can pick images from the library OR upload multiple new files. We recommend 4-5 high-quality images.</p>
            </div>

            <div class="mb-6 p-6 border border-gray-100 rounded-2xl bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Video Content</h3>
                <label class="block text-sm font-medium text-gray-700 mb-1">YouTube/Vimeo URL</label>
                <input type="url" name="video_url" value="{{ old('video_url', $tour->video_url) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://www.youtube.com/watch?v=...">
            </div>
        </div>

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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Available Slots</label>
                    <input type="number" name="available_slots" value="{{ old('available_slots', $tour->available_slots) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seasonal Tag</label>
                    <select name="seasonal_tag" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="">Select</option>
                        <option value="high" {{ old('seasonal_tag', $tour->seasonal_tag) == 'high' ? 'selected' : '' }}>High Season</option>
                        <option value="low" {{ old('seasonal_tag', $tour->seasonal_tag) == 'low' ? 'selected' : '' }}>Low Season</option>
                        <option value="year-round" {{ old('seasonal_tag', $tour->seasonal_tag) == 'year-round' ? 'selected' : '' }}>Year-round</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Deadline (Days)</label>
                    <input type="number" name="booking_deadline_days" value="{{ old('booking_deadline_days', $tour->booking_deadline_days) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Availability Notes</label>
                    <textarea name="availability_notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('availability_notes', $tour->availability_notes) }}</textarea>
                </div>
            </div>
        </div>

        <div id="content-marketing" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2 flex flex-wrap gap-4">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_published" {{ old('is_published', $tour->is_published) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Published</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_featured" {{ old('is_featured', $tour->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Featured Package</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_bestseller" {{ old('is_bestseller', $tour->is_bestseller) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Bestseller</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_new" {{ old('is_new', $tour->is_new) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">New Package</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="limited_offer" {{ old('limited_offer', $tour->limited_offer) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Limited Offer</span>
                    </label>
                </div>
            </div>
        </div>

        <div id="content-seo" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" id="tour-meta-title" name="meta_title" value="{{ old('meta_title', $tour->meta_title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <x-admin.field-guidance
                        targetId="tour-meta-title"
                        minCount="50"
                        maxCount="60"
                        theme="light"
                        what="Title snippet displayed on Google search results and browser headers."
                        why="Primary search engine snippet headline that drives traveler click-through rate."
                        guidelines="Target 50–60 characters. Include tour title, destination, and Twina Safaris brand."
                        example="5-Day Serengeti & Ngorongoro Safari Expedition | Twina Safaris"
                    />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea id="tour-meta-description" name="meta_description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meta_description', $tour->meta_description) }}</textarea>
                    <x-admin.field-guidance
                        targetId="tour-meta-description"
                        minCount="140"
                        maxCount="160"
                        theme="light"
                        what="A 1–2 sentence search snippet summary shown under the title on Google."
                        why="Encourages searchers to choose Twina Safaris over competitor search results."
                        guidelines="Target 140–160 characters. Highlight key parks, private 4x4 drives, and a clear call to action."
                        example="Explore Tanzania's Serengeti and Ngorongoro Crater on a 5-day safari with private 4x4 Land Cruisers and expert guides. Reserve today!"
                    />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                    <textarea id="tour-meta-keywords" name="meta_keywords" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meta_keywords', $tour->meta_keywords) }}</textarea>
                    <x-admin.field-guidance
                        targetId="tour-meta-keywords"
                        theme="light"
                        what="Comma-separated primary and secondary search phrases."
                        why="Used for internal site search, related tour recommendations, and AI content categorizations."
                        guidelines="Enter 5–10 relevant, non-repetitive keywords."
                        example="serengeti safari, ngorongoro crater tour, 5 day tanzania safari, arusha wildlife safari"
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 border-t border-gray-100 pt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Advanced SEO — Canonical URL</label>
                    <input type="text" name="canonical_url" value="{{ old('canonical_url', $tour->canonical_url) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://twinasafaris.com/tours/slug">
                    <p class="mt-1 text-xs text-gray-500">Leave blank to use the auto-generated canonical URL.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Advanced SEO — Robots Indexing</label>
                    <select name="robots_indexing" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <option value="index, follow" {{ old('robots_indexing', $tour->robots_indexing ?? 'index, follow') === 'index, follow' ? 'selected' : '' }}>index, follow</option>
                        <option value="noindex, follow" {{ old('robots_indexing', $tour->robots_indexing) === 'noindex, follow' ? 'selected' : '' }}>noindex, follow</option>
                        <option value="index, nofollow" {{ old('robots_indexing', $tour->robots_indexing) === 'index, nofollow' ? 'selected' : '' }}>index, nofollow</option>
                        <option value="noindex, nofollow" {{ old('robots_indexing', $tour->robots_indexing) === 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Default: index, follow.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Title</label>
                    <input type="text" name="og_title" value="{{ old('og_title', $tour->og_title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <p class="mt-1 text-xs text-gray-500">Open Graph title for Facebook, LinkedIn, WhatsApp shares.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Description</label>
                    <textarea name="og_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('og_description', $tour->og_description) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Open Graph description for social media previews.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Social Media SEO — OG Image</label>
                    <input type="text" name="og_image" value="{{ old('og_image', $tour->og_image) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://example.com/image.jpg or /storage/.../image.jpg">
                    <p class="mt-1 text-xs text-gray-500">Image URL shown when the page is shared on social media.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Focus Keyword</label>
                    <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $tour->focus_keyword) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    <p class="mt-1 text-xs text-gray-500">Primary keyword this page targets.</p>
                </div>
            </div>
        </div>

        <div id="content-logistics" class="tab-content hidden">
            <div class="mb-8 bg-amber-50 p-6 rounded-2xl border border-amber-100">
                <h4 class="text-xs font-black text-amber-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Quick Select Arrival Point
                </h4>
                <div class="flex flex-wrap gap-3">
                    @php
                        $commonPoints = [
                            ['name' => 'Kilimanjaro Intl Airport (JRO)', 'lat' => '-3.4294', 'lng' => '37.0745'],
                            ['name' => 'Arusha Airport (ARK)', 'lat' => '-3.3675', 'lng' => '36.6333'],
                            ['name' => 'Moshi Town Center', 'lat' => '-3.3444', 'lng' => '37.3444'],
                            ['name' => 'Arusha City Center', 'lat' => '-3.3731', 'lng' => '36.6853'],
                        ];
                    @endphp
                    @foreach($commonPoints as $cp)
                        <button type="button"
                                onclick="setPickup('{{ $cp['name'] }}', '{{ $cp['lat'] }}', '{{ $cp['lng'] }}')"
                                class="px-4 py-2 bg-white border border-amber-200 rounded-xl text-[10px] font-bold text-amber-700 hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                            + {{ $cp['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mb-10 bg-indigo-50 p-8 rounded-[2rem] border border-indigo-100">
                <h4 class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Multiple Pickup Points (Show on Booking Page)
                </h4>
                <div id="pickup-locations-container" class="space-y-4">
                    @if(is_array($tour->pickup_locations) && count($tour->pickup_locations) > 0)
                        @foreach($tour->pickup_locations as $index => $pl)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-4 rounded-2xl border border-indigo-100 shadow-sm">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Point Name</label>
                                <input type="text" name="pickup_locations[{{ $index }}][name]" value="{{ $pl['name'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Latitude</label>
                                <input type="text" name="pickup_locations[{{ $index }}][lat]" value="{{ $pl['lat'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Longitude</label>
                                <div class="flex gap-2">
                                    <input type="text" name="pickup_locations[{{ $index }}][lng]" value="{{ $pl['lng'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
                                    <button type="button" onclick="this.closest('.grid').remove()" class="text-red-500 hover:text-red-700 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                <button type="button" onclick="addPickupPoint()" class="mt-6 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-indigo-200">
                    + Add More Location
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pt-10 border-t border-gray-100">
                <div class="md:col-span-2 flex flex-wrap gap-4">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="pickup_included" {{ old('pickup_included', $tour->pickup_included) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Pickup Included</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="airport_pickup" {{ old('airport_pickup', $tour->airport_pickup) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Airport Pickup</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="transport_included" {{ old('transport_included', $tour->transport_included) ? 'checked' : '' }} class="w-4 h-4 text-[#D4AF37] rounded">
                        <span class="text-sm text-gray-700">Transport Included</span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location Name</label>
                    <input type="text" id="location-name" name="location_name" value="{{ old('location_name', $tour->location_name) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $tour->latitude) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $tour->longitude) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="button" id="generate-map" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Generate Map Iframe</button>
                    <button type="button" id="find-coords" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm">Find Coordinates</button>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Map Iframe</label>
                    <textarea id="map-location" name="map_location" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('map_location', $tour->map_location) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <div id="map-preview" class="w-full h-64 border border-gray-300 rounded-lg overflow-hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Guide</label>
                    <input type="text" name="assigned_guide" value="{{ old('assigned_guide', $tour->assigned_guide) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Age</label>
                    <input type="number" name="min_age" value="{{ old('min_age', $tour->min_age) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Age</label>
                    <input type="number" name="max_age" value="{{ old('max_age', $tour->max_age) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Languages Offered</label>
                    <div id="languages-container" class="space-y-2">
                        @if(is_array($tour->languages_offered) && count($tour->languages_offered) > 0)
                            @foreach($tour->languages_offered as $lang)
                                <div class="flex gap-2">
                                    <input type="text" name="languages_offered[]" value="{{ is_array($lang) ? implode(', ', $lang) : $lang }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex gap-2">
                            <input type="text" name="languages_offered[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <button type="button" onclick="addLanguage()" class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">+</button>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Special Notes</label>
                    <textarea name="special_notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('special_notes', $tour->special_notes) }}</textarea>
                </div>
            </div>

            {{-- ===== PICKUP & MEETING POINT ===== --}}
            <div class="border-t border-gray-100 pt-8 mb-6">
                <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pickup &amp; Meeting Point Settings
                </h3>
                <p class="text-xs text-gray-500 mb-6">Configure the pickup arrangements available for this tour. Booking-specific selections are stored separately per booking.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Supported Pickup Options</label>
                        <p class="text-xs text-gray-500 mb-3">Select which pickup arrangements are available for customers booking this tour.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="hotel_pickup" {{ in_array('hotel_pickup', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Hotel Pickup</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="airport_pickup" {{ in_array('airport_pickup', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Airport Pickup</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="twina_office" {{ in_array('twina_office', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Twina Safaris Office</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="designated_meeting_point" {{ in_array('designated_meeting_point', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Designated Meeting Point</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="custom_location" {{ in_array('custom_location', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Custom Pickup Location</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl hover:border-amber-300 hover:bg-amber-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="pickup_options[]" value="own_transport" {{ in_array('own_transport', (array) old('pickup_options', $tour->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">Guest Arranges Own Transport</span>
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">At least one option should be selected. Customers will see only the options you enable here.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Default Meeting Point Name</label>
                        <input type="text" name="default_meeting_point_name" value="{{ old('default_meeting_point_name', $tour->default_meeting_point_name) }}" placeholder="e.g. Twina Safaris Office — Arusha" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <p class="mt-1 text-xs text-gray-500">Shown to customers who select "Designated Meeting Point" or "Own Transport".</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Physical Address</label>
                        <textarea name="meeting_point_address" rows="2" placeholder="e.g. Plot 12, Boma Road, Arusha, Tanzania" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('meeting_point_address', $tour->meeting_point_address) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Location Link</label>
                        <input type="text" name="meeting_point_google_maps_url" value="{{ old('meeting_point_google_maps_url', $tour->meeting_point_google_maps_url) }}" placeholder="https://maps.google.com/?q=..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                            <input type="text" name="meeting_point_latitude" value="{{ old('meeting_point_latitude', $tour->meeting_point_latitude) }}" placeholder="-3.3675" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                            <input type="text" name="meeting_point_longitude" value="{{ old('meeting_point_longitude', $tour->meeting_point_longitude) }}" placeholder="36.6853" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Pricing Type</label>
                        <select name="pickup_pricing_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                            <option value="included" {{ old('pickup_pricing_type', $tour->pickup_pricing_type ?? 'included') === 'included' ? 'selected' : '' }}>Included in tour price</option>
                            <option value="additional_charge" {{ old('pickup_pricing_type', $tour->pickup_pricing_type ?? 'included') === 'additional_charge' ? 'selected' : '' }}>Additional charge</option>
                            <option value="area_based_free_or_charge" {{ old('pickup_pricing_type', $tour->pickup_pricing_type ?? 'included') === 'area_based_free_or_charge' ? 'selected' : '' }}>Free within pickup area, extra outside area</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Do not invent or automatically assume transfer prices.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Service Fee</label>
                        <input type="number" step="0.01" name="pickup_fee" value="{{ old('pickup_fee', $tour->pickup_fee ?? 0) }}" min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <p class="mt-1 text-xs text-gray-500">Additional charge amount (USD). Only applies when not included.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Operating Area</label>
                        <input type="text" name="pickup_area_name" value="{{ old('pickup_area_name', $tour->pickup_area_name) }}" placeholder="e.g. Arusha City Center" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                        <p class="mt-1 text-xs text-gray-500">Area within which pickup is free (for area-based pricing).</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Time / Window</label>
                        <input type="text" name="pickup_time_info" value="{{ old('pickup_time_info', $tour->pickup_time_info) }}" placeholder="e.g. 07:00–08:00 AM" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Drop-off Arrangements</label>
                        <textarea name="dropoff_arrangements" rows="2" placeholder="Describe where guests are dropped off after the tour (e.g. back to original pickup point)." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('dropoff_arrangements', $tour->dropoff_arrangements) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guest Instructions</label>
                        <textarea name="pickup_instructions" rows="3" placeholder="e.g. Wait in the hotel lobby 10 minutes before pickup time. Driver will call ahead." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ old('pickup_instructions', $tour->pickup_instructions) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Translation Tab --}}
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
                    <input type="text" name="translations[{{ $locale }}][title]" value="{{ $tour->translate('title', $locale) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Short Description ({{ strtoupper($locale) }})</label>
                    <textarea name="translations[{{ $locale }}][short_description]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">{{ $tour->translate('short_description', $locale) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Full Description ({{ strtoupper($locale) }})</label>
                    <textarea name="translations[{{ $locale }}][description]" rows="10" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-gold-500/20 outline-none">{{ $tour->translate('description', $locale) }}</textarea>
                </div>
                @foreach(['highlights', 'inclusions', 'exclusions', 'faqs', 'itinerary'] as $jsonField)
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ ucfirst(str_replace('_', ' ', $jsonField)) }} ({{ strtoupper($locale) }}) — JSON array</label>
                    <textarea name="translations[{{ $locale }}][{{ $jsonField }}_json]" rows="6" class="w-full border border-gray-300 rounded-lg px-4 py-3 font-mono text-xs focus:ring-gold-500/20 outline-none">{{ json_encode($tour->translate($jsonField, $locale) ?: [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</textarea>
                    <p class="mt-1 text-[11px] text-gray-400">Edit as a JSON array. Use <code>[]</code> to clear.</p>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>

        <!-- Footer Buttons -->
        <div class="pt-10 border-t border-gray-200 flex flex-col items-center gap-4">
            <button type="submit" class="w-full md:w-96 bg-[#D4AF37] hover:bg-[#b8920d] text-[#1a1209] font-black py-4 rounded-2xl transition-all shadow-xl shadow-gold-500/20 uppercase tracking-[0.2em] text-xs">
                Submit
            </button>
            <a href="{{ route('admin.tours.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest transition-all">
                Cancel & Return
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
let dayCount = {{ is_array($tour->itinerary) ? count($tour->itinerary) : 0 }};

function slugify(text) {
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

let plCount = {{ is_array($tour->pickup_locations) ? count($tour->pickup_locations) : 0 }};
function addPickupPoint() {
    plCount++;
    const html = `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-4 rounded-2xl border border-indigo-100 shadow-sm animate-fade-in">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Point Name</label>
                <input type="text" name="pickup_locations[${plCount}][name]" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Latitude</label>
                <input type="text" name="pickup_locations[${plCount}][lat]" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
            </div>
            <div class="relative">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">Longitude</label>
                <div class="flex gap-2">
                    <input type="text" name="pickup_locations[${plCount}][lng]" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold">
                    <button type="button" onclick="this.closest('.grid').remove()" class="text-red-500 hover:text-red-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
    `;
    document.getElementById('pickup-locations-container').insertAdjacentHTML('beforeend', html);
}

function setPickup(name, lat, lng) {
    document.getElementById('location-name').value = name;
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    // Generate the map iframe immediately
    const iframe = `<iframe src="https://www.openstreetmap.org/export/embed.html?bbox=${parseFloat(lng)-0.01}%2C${parseFloat(lat)-0.01}%2C${parseFloat(lng)+0.01}%2C${parseFloat(lat)+0.01}&layer=mapnik&marker=${lat}%2C${lng}" width="100%" height="450" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" style="border: 1px solid black;"></iframe>`;
    document.getElementById('map-location').value = iframe;
    document.getElementById('map-preview').innerHTML = iframe;
}

const titleInput = document.getElementById('tour-title');
const slugInput = document.getElementById('tour-slug');

if (titleInput && slugInput) {
    // For edit page, we only auto-update if the slug matches the original title's slug
    const originalAutoSlug = slugify(titleInput.defaultValue || '');

    titleInput.addEventListener('input', function() {
        if (slugInput.dataset.manual === 'true') return;

        const currentSlug = slugInput.value;
        if (!currentSlug || currentSlug === originalAutoSlug || currentSlug === slugify(this.dataset.prevTitle || titleInput.defaultValue)) {
            slugInput.value = slugify(this.value);
            this.dataset.prevTitle = this.value;
        }
    });

    slugInput.addEventListener('input', function() {
        slugInput.dataset.manual = 'true';
    });
}

function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.getElementById(`content-${tabId}`).classList.remove('hidden');
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-[#D4AF37]', 'text-[#D4AF37]');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    document.getElementById(`tab-${tabId}`).classList.add('border-[#D4AF37]', 'text-[#D4AF37]');
    document.getElementById(`tab-${tabId}`).classList.remove('border-transparent', 'text-gray-500');
}

document.getElementById('add-itinerary-day').addEventListener('click', function() {
    dayCount++;
    const dayHtml = `
        <div class="mb-6 p-4 border border-gray-200 rounded-lg bg-gray-50">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-medium text-gray-800">Day ${dayCount}</h4>
                <button type="button" class="remove-day text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day Title</label>
                    <input type="text" name="itinerary[${dayCount}][title]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="itinerary[${dayCount}][description]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day Image (Optional)</label>
                    <div class="p-3 border border-dashed border-gray-300 rounded-lg bg-white flex flex-col sm:flex-row items-center gap-4">
                        <div id="day-img-preview-container-${dayCount}" class="hidden relative w-32 h-24 rounded-lg overflow-hidden border border-gray-200 shrink-0">
                            <img id="day-img-preview-${dayCount}" src="" class="w-full h-full object-cover">
                            <button type="button" onclick="removeDayImage(${dayCount})" class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full p-1 shadow transition-all" title="Remove Image">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <input type="hidden" name="itinerary[${dayCount}][image]" id="day-img-input-${dayCount}" value="">
                        <input type="hidden" name="itinerary[${dayCount}][remove_image]" id="day-remove-img-${dayCount}" value="0">
                        <div class="flex-1 w-full">
                            <input type="file" name="itinerary_images[${dayCount}]" id="day-file-input-${dayCount}" accept="image/*" onchange="previewDayImage(this, ${dayCount})" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D4AF37]/10 file:text-[#1a1209] hover:file:bg-[#D4AF37]/20 transition-all cursor-pointer">
                            <p class="text-[11px] text-gray-400 mt-1">Upload a photo for this day (PNG, JPG, WEBP up to 10MB).</p>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accommodation</label>
                    <input type="text" name="itinerary[${dayCount}][accommodation]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meals</label>
                    <input type="text" name="itinerary[${dayCount}][meals]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Distance (e.g. 12 km)</label>
                    <input type="text" name="itinerary[${dayCount}][distance]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hiking Time (e.g. 5-6 hours)</label>
                    <input type="text" name="itinerary[${dayCount}][hiking_time]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Habitat (e.g. Rainforest)</label>
                    <input type="text" name="itinerary[${dayCount}][habitat]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Elevation (e.g. 1800m to 3100m)</label>
                    <input type="text" name="itinerary[${dayCount}][elevation]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Activities</label>
                    <textarea name="itinerary[${dayCount}][activities]" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]"></textarea>
                </div>
            </div>
        </div>
    `;
    document.getElementById('itinerary-container').insertAdjacentHTML('beforeend', dayHtml);
});

function previewDayImage(input, dayKey) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById(`day-img-preview-${dayKey}`);
            const previewContainer = document.getElementById(`day-img-preview-container-${dayKey}`);
            const removeFlag = document.getElementById(`day-remove-img-${dayKey}`);
            const hiddenImageInput = document.getElementById(`day-img-input-${dayKey}`);

            if (previewImg) previewImg.src = e.target.result;
            if (previewContainer) previewContainer.classList.remove('hidden');
            if (removeFlag) removeFlag.value = "0";
            if (hiddenImageInput) hiddenImageInput.value = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeDayImage(dayKey) {
    const fileInput = document.getElementById(`day-file-input-${dayKey}`);
    const hiddenImageInput = document.getElementById(`day-img-input-${dayKey}`);
    const previewContainer = document.getElementById(`day-img-preview-container-${dayKey}`);
    const previewImg = document.getElementById(`day-img-preview-${dayKey}`);
    const removeFlag = document.getElementById(`day-remove-img-${dayKey}`);

    if (fileInput) fileInput.value = '';
    if (hiddenImageInput) hiddenImageInput.value = '';
    if (previewImg) previewImg.src = '';
    if (previewContainer) previewContainer.classList.add('hidden');
    if (removeFlag) removeFlag.value = "1";
}

document.getElementById('itinerary-container').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-day')) {
        e.target.closest('.mb-6').remove();
    }
});

function addHighlight() {
    const container = document.getElementById('highlights-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="highlights[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

let routeStopCount = {{ $tour->routeStops->count() }};

function addRouteStop() {
    const container = document.getElementById('route-stops-container');
    if (!container) return;

    const index = routeStopCount++;
    const div = document.createElement('div');
    div.className = 'rounded-2xl border border-gray-200 bg-gray-50 p-4 space-y-3';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Title *</label>
                <input type="text" name="route_stops[${index}][title]" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Day</label>
                <input type="number" min="0" max="365" name="route_stops[${index}][day_number]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Type</label>
                <select name="route_stops[${index}][stop_type]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                    <option value="start">Start</option>
                    <option value="stop" selected>Stop</option>
                    <option value="park">Park / Gate</option>
                    <option value="accommodation">Accommodation</option>
                    <option value="activity">Activity</option>
                    <option value="end">End</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Latitude</label>
                <input type="number" step="0.0000001" min="-90" max="90" name="route_stops[${index}][latitude]" placeholder="Verified only" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Longitude</label>
                <input type="number" step="0.0000001" min="-180" max="180" name="route_stops[${index}][longitude]" placeholder="Verified only" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-9">
                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Description</label>
                <input type="text" name="route_stops[${index}][description]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="flex items-center gap-2 text-xs font-semibold text-gray-700">
                    <input type="hidden" name="route_stops[${index}][is_visible]" value="0">
                    <input type="checkbox" name="route_stops[${index}][is_visible]" value="1" checked class="w-4 h-4 rounded border-gray-300 text-amber-600">
                    Visible
                </label>
            </div>
            <div class="md:col-span-1">
                <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="w-full px-3 py-2 rounded-lg bg-red-500 text-white text-xs font-bold">Remove</button>
            </div>
        </div>
    `;
    container.appendChild(div);
}

let childBracketCount = {{ count((array) old('child_age_brackets', $tour->child_age_brackets ?? [])) }};

function addChildBracket() {
    const container = document.getElementById('child-brackets-container');
    if (!container) return;

    const index = childBracketCount++;
    const div = document.createElement('div');
    div.className = 'grid grid-cols-2 md:grid-cols-12 gap-2 items-end';
    div.innerHTML = `
        <div class="md:col-span-2">
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Min age</label>
            <input type="number" min="0" max="17" step="1" name="child_age_brackets[${index}][min_age]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="md:col-span-2">
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Max age</label>
            <input type="number" min="0" max="17" step="1" name="child_age_brackets[${index}][max_age]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="md:col-span-3">
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Pricing type</label>
            <select name="child_age_brackets[${index}][pricing_type]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
                <option value="fixed">Fixed amount</option>
                <option value="percentage">% of adult price</option>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Value</label>
            <input type="number" min="0" step="0.01" name="child_age_brackets[${index}][value]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="md:col-span-2">
            <button type="button" onclick="this.closest('.grid').remove()" class="w-full px-3 py-2 rounded-lg bg-red-500 text-white text-xs font-bold">Remove</button>
        </div>
    `;
    container.appendChild(div);
}

function addLanguage() {
    const container = document.getElementById('languages-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="languages_offered[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

function addInclusion() {
    const container = document.getElementById('inclusions-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="inclusions[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

function addExclusion() {
    const container = document.getElementById('exclusions-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="exclusions[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

function addWhatToBring() {
    const container = document.getElementById('what-to-bring-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="what_to_bring[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

function addGoodToKnow() {
    const container = document.getElementById('good-to-know-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="good_to_know[]" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">-</button>
    `;
    container.appendChild(div);
}

let accTierCount = document.querySelectorAll('.acc-row').length;

function addAccommodationTier(data = null) {
    const container = document.getElementById('acc-options-container');
    if (!container) return;

    const noMsg = document.getElementById('no-acc-msg');
    if (noMsg) noMsg.remove();

    const idx = accTierCount++;
    const name = data ? (data.name || '') : '';
    const price = data ? (data.price || '') : '';
    const isDef = data ? (data.is_default ? 'checked' : '') : (idx === 0 ? 'checked' : '');
    const isActive = data ? (data.is_active ? 'checked' : '') : 'checked';
    const day0 = data && data.hotels ? (data.hotels.day_0 || '') : '';
    const day1 = data && data.hotels ? (data.hotels.day_1 || '') : '';
    const day2 = data && data.hotels ? (data.hotels.day_2 || '') : '';
    const day3 = data && data.hotels ? (data.hotels.day_3 || '') : '';

    const html = `
        <div class="p-5 border border-gray-200 rounded-xl bg-gray-50/80 shadow-xs acc-row space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <span class="cursor-move text-gray-400 font-bold" title="Drag to reorder">☰</span>
                    <h4 class="font-bold text-gray-900 text-sm">Tier #${idx + 1}: <span class="text-[#D4AF37]">${name || 'New Tier'}</span></h4>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-1.5 text-xs font-bold text-gray-700 cursor-pointer">
                        <input type="radio" name="default_acc_tier_select" value="${idx}" ${isDef} onchange="setDefaultAccTier(${idx})" class="text-amber-600 focus:ring-amber-500">
                        <span>Default Selection</span>
                    </label>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="accommodation_options[${idx}][is_active]" value="1" ${isActive} class="rounded text-emerald-600 focus:ring-emerald-500">
                        <span>Active</span>
                    </label>
                    <button type="button" onclick="this.closest('.acc-row').remove()" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">Remove Tier</button>
                </div>
            </div>

            <input type="hidden" name="accommodation_options[${idx}][id]" value="${data && data.id ? data.id : 'acc_' + Math.random().toString(36).substr(2, 6)}">
            <input type="hidden" name="accommodation_options[${idx}][is_default]" id="acc_is_default_${idx}" value="${isDef ? '1' : '0'}">
            <input type="hidden" name="accommodation_options[${idx}][existing_image]" value="${data && data.image ? data.image : ''}">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Option Name *</label>
                    <input type="text" name="accommodation_options[${idx}][name]" value="${name}" required class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-[#D4AF37]" placeholder="e.g. Budget, Standard, Comfort">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Price (USD) *</label>
                    <input type="number" step="0.01" name="accommodation_options[${idx}][price]" value="${price}" required class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-[#D4AF37]" placeholder="1750.00">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Hotel Thumbnail Photo</label>
                    <input type="file" name="accommodation_options[${idx}][image_upload]" accept="image/*" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs bg-white">
                </div>
            </div>

            <div class="pt-2">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Daily Hotel / Lodge Assignments</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 0 (Arrival)</label>
                        <input type="text" name="accommodation_options[${idx}][hotels][day_0]" value="${day0}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Hotel in Arusha/Moshi">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 1</label>
                        <input type="text" name="accommodation_options[${idx}][hotels][day_1]" value="${day1}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 1">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 2</label>
                        <input type="text" name="accommodation_options[${idx}][hotels][day_2]" value="${day2}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 2">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase">Day 3</label>
                        <input type="text" name="accommodation_options[${idx}][hotels][day_3]" value="${day3}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs bg-white" placeholder="Camp / Lodge Day 3">
                    </div>
                </div>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
}

function setDefaultAccTier(selectedIdx) {
    document.querySelectorAll('[id^="acc_is_default_"]').forEach((input, i) => {
        input.value = (i === selectedIdx) ? '1' : '0';
    });
}

function loadSampleAccommodationTiers() {
    if (!confirm('Load the 5-Tier Accommodation Sample (Budget, Standard, Comfort, Premium, Luxury)?')) return;

    const samples = [
        { name: 'Budget', price: 1672, is_default: false, is_active: true, hotels: { day_0: 'Gate way Hotel, Arusha', day_1: 'Serengeti Queens, Central', day_2: 'Omega View Lodge', day_3: 'Departure' } },
        { name: 'Standard', price: 1743, is_default: true, is_active: true, hotels: { day_0: 'Summit Lodge, Arusha', day_1: 'Tanzania Bush Camp, Central', day_2: 'Olea Farm Lodge', day_3: 'Departure' } },
        { name: 'Comfort', price: 1953, is_default: false, is_active: true, hotels: { day_0: 'Kibo Palace Hotel', day_1: 'Tanzania Bush Camp, Central', day_2: "Ang'ata Ngorongoro Camp", day_3: 'Departure' } },
        { name: 'Premium', price: 2295, is_default: false, is_active: true, hotels: { day_0: 'Arusha Serena', day_1: 'Serengeti Serena Safari Lodge', day_2: 'Ngorongoro Serena Safari Lodge', day_3: 'Departure' } },
        { name: 'Luxury', price: 3397, is_default: false, is_active: true, hotels: { day_0: 'Gran Melia Arusha', day_1: 'Serengeti Melia Safari Lodge', day_2: 'Ngorongoro Melia Safari Lodge', day_3: 'Departure' } },
    ];

    samples.forEach(s => addAccommodationTier(s));
}

let extraCount = 0;
function addTourExtra(data = null) {
    const container = document.getElementById('extras-container');
    if (!container) return;

    const name = data ? (data.name || data.title || '') : '';
    const price = data ? (data.price || '') : '';
    const priceType = data ? (data.price_type || 'per_person') : 'per_person';
    const desc = data ? (data.description || '') : '';
    const childMode = data ? (data.child_pricing_mode || 'inherit') : 'inherit';
    const childPrice = data ? (data.child_price || '') : '';
    const childModeOptions = [
        ['inherit', 'Same as adult (legacy)'],
        ['full', 'Full adult price'],
        ['fixed', 'Fixed child price'],
        ['percentage', 'Percentage of adult price'],
        ['free', 'Free for children'],
    ].map(([value, label]) => `<option value="${value}" ${childMode === value ? 'selected' : ''}>${label}</option>`).join('');

    const html = `
        <div class="p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-3 relative shadow-2xs">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 md:items-end">
                <div class="md:col-span-3">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Extra Name *</label>
                    <input type="text" name="extras[${extraCount}][name]" value="${name}" placeholder="e.g. Hot Air Balloon Safari" required class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold outline-none focus:ring-1 focus:ring-amber-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Adult price ($) *</label>
                    <input type="number" min="0" step="0.01" name="extras[${extraCount}][price]" value="${price}" placeholder="e.g. 450" required class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold outline-none focus:ring-1 focus:ring-amber-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Pricing unit</label>
                    <select name="extras[${extraCount}][price_type]" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold outline-none">
                        <option value="per_person" ${priceType === 'per_person' ? 'selected' : ''}>Per person ($/guest)</option>
                        <option value="per_group" ${priceType === 'per_group' ? 'selected' : ''}>Per group / fixed ($ total)</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Child pricing</label>
                    <select name="extras[${extraCount}][child_pricing_mode]" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold outline-none">
                        ${childModeOptions}
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Child price / %</label>
                    <input type="number" min="0" step="0.01" name="extras[${extraCount}][child_price]" value="${childPrice}" placeholder="0.00" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs font-bold outline-none focus:ring-1 focus:ring-amber-500">
                </div>
                <div class="md:col-span-1">
                    <button type="button" onclick="this.closest('.p-4').remove()" class="text-rose-600 hover:text-rose-800 font-bold text-xs w-full md:text-right">Remove</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-8">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Short description</label>
                    <input type="text" name="extras[${extraCount}][description]" value="${desc}" placeholder="e.g. Sunrise flight over Serengeti with champagne breakfast" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-amber-500">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Duration / inclusions (optional)</label>
                    <input type="text" name="extras[${extraCount}][duration]" value="${data && data.duration ? data.duration : ''}" placeholder="e.g. 2 hours" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-amber-500">
                </div>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    extraCount++;
}

document.addEventListener('DOMContentLoaded', function() {
    @if(is_array($tour->extras) && count($tour->extras) > 0)
        @foreach($tour->extras as $extItem)
            addTourExtra(@json($extItem));
        @endforeach
    @endif
});

function updateGalleryUploadCount(input) {
    const count = input.files.length;
    const label = document.getElementById('gallery-upload-count');
    label.textContent = count > 0 ? `(${count} selected)` : '';
}

let faqCount = {{ is_array($tour->faqs) ? count($tour->faqs) : 0 }};
document.getElementById('add-faq').addEventListener('click', function() {
    faqCount++;
    const faqHtml = `
        <div class="p-4 border border-gray-200 rounded-lg bg-gray-50">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-medium text-gray-800">FAQ #${faqCount}</h4>
                <button type="button" onclick="this.closest('.p-4').remove()" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
            </div>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Question</label>
                    <input type="text" name="faqs[${faqCount}][question]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Answer</label>
                    <textarea name="faqs[${faqCount}][answer]" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]"></textarea>
                </div>
            </div>
        </div>
    `;
    document.getElementById('faqs-container').insertAdjacentHTML('beforeend', faqHtml);
});

document.getElementById('generate-map').addEventListener('click', function() {
    const lat = document.getElementById('latitude').value;
    const lng = document.getElementById('longitude').value;
    if (!lat || !lng) {
        alert('Please enter both latitude and longitude!');
        return;
    }
    const iframe = `<iframe src="https://www.openstreetmap.org/export/embed.html?bbox=${lng-0.01}%2C${lat-0.01}%2C${lng+0.01}%2C${lat+0.01}&layer=mapnik&marker=${lat}%2C${lng}" width="100%" height="450" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" style="border: 1px solid black;"></iframe><br/><small><a href="https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=15/${lat}/${lng}">View Larger Map</a></small>`;
    document.getElementById('map-location').value = iframe;
    document.getElementById('map-preview').innerHTML = iframe;
});

document.getElementById('find-coords').addEventListener('click', async function() {
    const locationName = document.getElementById('location-name').value;
    if (!locationName) {
        alert('Please enter a location name!');
        return;
    }
    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(locationName)}&format=json&limit=1`);
        const data = await response.json();
        if (data.length > 0) {
            document.getElementById('latitude').value = data[0].lat;
            document.getElementById('longitude').value = data[0].lon;
            const iframe = `<iframe src="https://www.openstreetmap.org/export/embed.html?bbox=${data[0].lon-0.01}%2C${data[0].lat-0.01}%2C${data[0].lon+0.01}%2C${data[0].lat+0.01}&layer=mapnik&marker=${data[0].lat}%2C${data[0].lon}" width="100%" height="450" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" style="border: 1px solid black;"></iframe><br/><small><a href="https://www.openstreetmap.org/?mlat=${data[0].lat}&mlon=${data[0].lon}#map=15/${data[0].lat}/${data[0].lon}">View Larger Map</a></small>`;
            document.getElementById('map-location').value = iframe;
            document.getElementById('map-preview').innerHTML = iframe;
        } else {
            alert('No coordinates found for this location!');
        }
    } catch (error) {
        console.error(error);
        alert('Error finding coordinates!');
    }
});

document.getElementById('map-location').addEventListener('input', function() {
    document.getElementById('map-preview').innerHTML = this.value;
});
</script>
@endsection
