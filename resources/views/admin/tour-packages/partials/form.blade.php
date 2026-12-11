@php
    $isEdit = $tourPackage !== null;
    $existingRoomOptions = $tourPackage?->roomOptions?->keyBy('room_type_id') ?? collect();
    $firstTranslationLocale = array_key_first($translationLocales);
    $inputClass = 'w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400/40';
    $labelClass = 'block text-[10px] font-black uppercase tracking-widest text-amber-300/80 mb-1.5';
    $helpClass = 'mt-1.5 text-[11px] leading-snug text-slate-400';
    $sectionClass = 'glass-card p-5 sm:p-6 space-y-5';
    $errorClass = 'mt-1.5 text-[11px] font-semibold text-rose-300';

    $value = fn (string $field, mixed $default = null) => old($field, $tourPackage?->{$field} ?? $default);

    $listText = function (string $field) use ($tourPackage) {
        $value = old($field, $tourPackage?->{$field});

        if (is_array($value)) {
            return implode("\n", array_filter(array_map(
                fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                $value,
            ), fn ($item) => $item !== ''));
        }

        return (string) ($value ?? '');
    };

    $dateValue = old('price_valid_until', $tourPackage?->price_valid_until?->format('Y-m-d'));

    $tabs = [
        'overview' => ['label' => 'Overview', 'hint' => 'Parent, identity and logistics'],
        'content' => ['label' => 'Guest Content', 'hint' => 'Description, highlights and FAQs'],
        'itinerary' => ['label' => 'Itinerary', 'hint' => 'Day-by-day plan and hotels'],
        'pickup' => ['label' => 'Meeting Point & Pickup', 'hint' => 'Meeting point, pickup locations and guest instructions'],
        'rooms' => ['label' => 'Rooms', 'hint' => 'Accommodation options and pricing'],
        'departures' => ['label' => 'Departures', 'hint' => 'Fixed departure dates and seats'],
        'media' => ['label' => 'Media & SEO', 'hint' => 'Images, map and search preview'],
        'pricing' => ['label' => 'Pricing', 'hint' => 'Guest price, deposit and private costs'],
        'translations' => ['label' => 'Translations', 'hint' => 'Optional language versions'],
        'publishing' => ['label' => 'Publishing', 'hint' => 'Visibility, featured state and order'],
    ];

    // Which tabs contain validation errors, so the administrator can find
    // them (hidden tabs would otherwise make errors look like data loss).
    $tabErrorPrefixes = [
        'overview' => ['name', 'slug', 'tour_id', 'safari_id', 'tagline', 'short_description', 'description', 'duration_days', 'duration_nights', 'start_location', 'end_location', 'package_type', 'comfort_level', 'group_size_min', 'group_size_max', 'min_age', 'max_age', 'child_age_min', 'child_age_max', 'languages', 'is_private'],
        'content' => ['highlights', 'inclusions', 'exclusions', 'what_to_bring', 'good_to_know', 'extras', 'pickup_locations', 'route_summary', 'destinations', 'parks', 'accommodation_summary', 'faqs'],
        'itinerary' => ['itinerary_days'],
        'pickup' => ['meeting_point', 'pickup', 'dropoff', 'airport', 'arrival_meeting', 'guest_pickup', 'custom_pickup'],
        'rooms' => ['room_options', 'room_sharing_policy', 'child_room_sharing_rule', 'arrival_accommodation', 'transfer_'],
        'departures' => ['departures'],
        'media' => ['cover_image', 'gallery', 'map_location', 'latitude', 'longitude', 'video_url', 'meta_', 'canonical_url', 'robots_indexing', 'og_', 'focus_keyword'],
        'pricing' => ['selling_price', 'currency', 'adult_price', 'child_price', 'single_supplement', 'deposit_percentage', 'price_', 'booking_deadline_days', 'cancellation_policy', 'refund_policy', 'payment_terms', 'terms_conditions', 'supplier_', 'park_fees_cost', 'transport_cost', 'guide_cost', 'meals_cost', 'transfers_cost', 'other_costs', 'group_discount', 'child_pricing', 'child_age_brackets'],
        'translations' => ['translations'],
        'publishing' => ['is_active', 'is_featured', 'sort_order', 'is_published', 'save_action'],
    ];

    $tabErrorCounts = [];
    foreach ($tabErrorPrefixes as $tabKey => $prefixes) {
        $count = 0;
        foreach ($errors->keys() as $errorKey) {
            foreach ($prefixes as $prefix) {
                if ($errorKey === $prefix || str_starts_with($errorKey, $prefix.'.') || ($prefix !== '' && str_ends_with($prefix, '_') && str_starts_with($errorKey, $prefix))) {
                    $count++;
                    break;
                }
            }
        }
        $tabErrorCounts[$tabKey] = $count;
    }

    $initialTab = old('_tab', 'overview');
    if ($errors->any()) {
        foreach (array_keys($tabs) as $tabKey) {
            if (($tabErrorCounts[$tabKey] ?? 0) > 0) {
                $initialTab = $tabKey;
                break;
            }
        }
    }

    // Server post_max_size in bytes (0 = unknown/unlimited), for the
    // client-side guard that stops oversized uploads silently failing.
    $postMaxRaw = trim((string) ini_get('post_max_size'));
    $postMaxBytes = 0;
    if ($postMaxRaw !== '' && $postMaxRaw !== '-1') {
        $postMaxNumber = (float) $postMaxRaw;
        $postMaxBytes = (int) match (strtolower(substr($postMaxRaw, -1))) {
            'g' => $postMaxNumber * 1073741824,
            'm' => $postMaxNumber * 1048576,
            'k' => $postMaxNumber * 1024,
            default => $postMaxNumber,
        };
    }

    $maxFileUploads = max(0, (int) ini_get('max_file_uploads'));
@endphp

<form id="tour-package-form" method="POST" action="{{ $action }}" enctype="multipart/form-data" x-data="packageEditor(@js([
    'tab' => $initialTab,
    'tabKeys' => array_keys($tabs),
    'tabLabels' => collect($tabs)->pluck('label')->all(),
    'days' => $formData['itineraryDays'],
    'translations' => $formData['translations'],
    'faqs' => $formData['faqs'],
    'gallery' => $formData['gallery'],
    'coverImage' => $formData['coverImage'],
    'coverPreview' => $formData['coverPreview'],
    'localeKeys' => array_keys($translationLocales),
    'firstLocale' => $firstTranslationLocale,
    'groupDiscountMode' => $formData['groupDiscountMode'],
    'groupDiscountCombinesMode' => $formData['groupDiscountCombinesMode'],
    'childPricingMode' => $formData['childPricingMode'],
    'groupTiers' => $formData['groupTiers'],
    'childBrackets' => $formData['childBrackets'],
]))" class="space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    <input type="hidden" name="_tab" :value="tab">
    <input type="hidden" name="gallery_present" value="1">
    @unless($isEdit)
        <input type="hidden" name="_submission_token" value="{{ \Illuminate\Support\Str::uuid() }}">
    @endunless

    {{-- Page header --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-400/80 mb-1">
                {{ $isEdit ? 'Edit Guest Package' : 'New Guest Package' }}
            </p>
            <h2 class="font-serif text-3xl font-bold text-white">
                {{ $isEdit ? $tourPackage->name : 'Build a complete guest package' }}
            </h2>
            <p class="text-sm text-slate-400 mt-1 max-w-3xl">
                English is the default language. Blank fields inherit from the parent Tour or Safari, and anything you enter here takes priority.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($isEdit)
                <a href="{{ route('admin.tour-packages.preview', $tourPackage) }}" target="_blank"
                   class="neo-btn px-4 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Preview
                </a>
            @endif
            <a href="{{ route('admin.tour-packages.index') }}"
               class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-[11px] font-bold">
                Back to packages
            </a>
        </div>
    </div>

    {{-- Status ribbon --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 rounded-2xl border border-white/10 bg-[#071f18]/80 px-5 py-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $tourPackage?->is_published ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/10 text-slate-300 border border-slate-400/20' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $tourPackage?->is_published ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                {{ $tourPackage?->is_published ? 'Published' : 'Draft' }}
            </span>
            @if($tourPackage?->is_featured)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500/15 text-amber-200 border border-amber-400/30">Featured</span>
            @endif
            @if($tourPackage)
                <span class="text-[11px] text-slate-500 font-mono">ID #{{ $tourPackage->id }}</span>
            @endif
        </div>
        <p class="text-[11px] text-slate-400">
            {{ $isEdit ? 'Save as Draft keeps this package hidden from guests. Save and Publish makes it available on the public site.' : 'New packages start as drafts. Save first, then preview before publishing.' }}
        </p>
    </div>

    {{-- Upload-size warning (shown by the submit guard below) --}}
    <div id="package-upload-warning" class="hidden rounded-2xl border border-rose-500/40 bg-rose-950/60 p-4 text-sm text-rose-200" role="alert"></div>

    {{-- Validation summary --}}
    @if($errors->any())
        <div class="rounded-2xl border border-rose-500/40 bg-rose-950/60 p-5">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-300 flex items-center justify-center font-black shrink-0">!</div>
                <div class="min-w-0">
                    <p class="font-bold text-rose-200 text-sm">Please review the following before saving</p>
                    <ul class="mt-2 space-y-1 text-[11px] text-rose-200/90 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Progress bar --}}
    <div class="glass-card p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-black uppercase tracking-widest text-amber-300/80">Completion</span>
            <span class="text-sm font-bold text-white" x-text="progressPercent + '%'"></span>
        </div>
        <div class="h-2 rounded-full bg-white/5 overflow-hidden">
            <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-amber-300 transition-all duration-500"
                 :style="'width:' + progressPercent + '%'"></div>
        </div>
    </div>

    {{-- 2-column layout: section sidebar + content --}}
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Section sidebar (vertical on desktop, horizontal scroll on mobile) --}}
        <aside class="lg:w-60 shrink-0">
            <div class="glass-card p-2 lg:sticky lg:top-24">
                <div class="flex lg:flex-col gap-1 overflow-x-auto lg:overflow-visible no-scrollbar">
                    @foreach($tabs as $key => $meta)
                        <button type="button" @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-gradient-to-r from-amber-500/25 to-amber-500/5 text-amber-200 border-amber-400/40' : 'text-slate-400 border-transparent hover:text-white hover:bg-white/5'"
                                class="px-3.5 py-2.5 rounded-xl border text-left transition-all whitespace-nowrap lg:whitespace-normal flex items-center gap-2 shrink-0 lg:shrink">
                            <span class="w-2 h-2 rounded-full shrink-0 transition-colors"
                                  :class="(filledTabs['{{ $key }}'] || false) ? 'bg-emerald-400' : 'bg-slate-600'"></span>
                            <span class="flex-1 min-w-0">
                                <span class="block text-[11px] font-black uppercase tracking-wider">{{ $meta['label'] }} @if(($tabErrorCounts[$key] ?? 0) > 0)<span class="ml-1 inline-flex items-center justify-center min-w-5 px-1 rounded-full bg-rose-500 text-white text-[10px] leading-5">{{ $tabErrorCounts[$key] }}</span>@endif</span>
                                <span class="hidden lg:block text-[10px] mt-0.5 opacity-70">{{ $meta['hint'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex-1 min-w-0">

    {{-- ================================================================ --}}
    {{-- OVERVIEW --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'overview'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Parent Tour or Safari</h3>
                <p class="{{ $helpClass }}">Choose exactly one parent. A package can never belong to both a Tour and a Safari.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="tour_id">Parent Tour</label>
                    <select id="tour_id" name="tour_id" class="{{ $inputClass }}">
                        <option value="">No Tour parent</option>
                        @foreach($tours as $tour)
                            <option value="{{ $tour->id }}" @selected((string) old('tour_id', $selectedTourId) === (string) $tour->id)>{{ $tour->title }}</option>
                        @endforeach
                    </select>
                    @error('tour_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="safari_id">Parent Safari</label>
                    <select id="safari_id" name="safari_id" class="{{ $inputClass }}">
                        <option value="">No Safari parent</option>
                        @foreach($safaris as $safari)
                            <option value="{{ $safari->id }}" @selected((string) old('safari_id', $selectedSafariId) === (string) $safari->id)>{{ $safari->title }}</option>
                        @endforeach
                    </select>
                    @error('safari_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Package identity</h3>
                <p class="{{ $helpClass }}">This is the English master record. Other languages are added in the Translations tab.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}" for="name">Package name <span class="text-rose-300">*</span></label>
                    <input id="name" type="text" name="name" value="{{ $value('name') }}" required maxlength="255"
                           placeholder="e.g. Luxury Serengeti Lodges – 7 Days"
                           class="{{ $inputClass }}">
                    @error('name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="name"
                        minCount="20"
                        maxCount="65"
                        theme="dark"
                        what="Enter a descriptive, enticing package title specifying main destinations, comfort level, and duration."
                        why="Travelers search for specific safari experiences (e.g. 'Serengeti & Ngorongoro 7 Days'). Search engines and AI crawlers rely on precise titles."
                        guidelines="Keep titles between 20–65 characters. Include core national park names or unique experience keywords."
                        example="Luxury Serengeti & Ngorongoro Crater Safari – 7 Days"
                        mistakes="Avoid vague titles like 'Tour Package #1' or repetitive keyword stuffing."
                    />
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="slug">URL slug</label>
                    <input id="slug" type="text" name="slug" value="{{ $value('slug') }}" maxlength="255"
                           placeholder="generated from the package name"
                           class="{{ $inputClass }} font-mono">
                    <p class="{{ $helpClass }}">Optional. The slug only has to be unique inside the selected parent Tour or Safari.</p>
                    @error('slug')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="slug"
                        theme="dark"
                        what="URL-friendly identifier used in the browser address bar."
                        why="Creates clean, SEO-friendly web addresses for search engines and direct sharing."
                        guidelines="Use lowercase letters, numbers, and hyphens only. Auto-generated from title if left blank."
                        example="luxury-serengeti-ngorongoro-safari-7-days"
                    />
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="tagline">Tagline</label>
                    <input id="tagline" type="text" name="tagline" value="{{ $value('tagline') }}" maxlength="255"
                           placeholder="One short, enticing line"
                           class="{{ $inputClass }}">
                    <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour.</p>
                    @error('tagline')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="tagline"
                        minCount="30"
                        maxCount="120"
                        theme="dark"
                        what="A single compelling sentence summarizing the unique selling proposition of this package."
                        why="Appears on package cards, search engine snippets, and PDF brochures to capture guest interest immediately."
                        guidelines="Keep it concise (30–120 characters). Highlight the primary emotional benefit or luxury highlight."
                        example="Witness the Great Migration from luxury fly-camps with private 4x4 game drives."
                        mistakes="Avoid generic statements like 'Best tour in Tanzania'."
                    />
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}" for="short_description">Short description</label>
                    <textarea id="short_description" name="short_description" rows="3" maxlength="5000"
                              placeholder="A concise summary used on cards and listings"
                              class="{{ $inputClass }}">{{ $value('short_description') }}</textarea>
                    <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour.</p>
                    @error('short_description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="short_description"
                        minCount="100"
                        maxCount="350"
                        theme="dark"
                        what="A concise 2–3 sentence overview summarizing the journey, key parks, and accommodation standard."
                        why="Displays on tour listing cards, social media cards (OpenGraph), and search engine result pages."
                        guidelines="Recommended target: 100–350 characters (30–60 words). State destinations visited, vehicle comfort, and major highlights."
                        example="Embark on an unforgettable 7-day safari through Tarangire's elephant herds, Serengeti plains, and the dramatic Ngorongoro Crater staying in luxury lodges."
                        mistakes="Do not copy the full itinerary here; focus on a quick high-level summary."
                    />
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}" for="description">Full description</label>
                    <textarea id="description" name="description" rows="7"
                              placeholder="Tell the full story of this package: the route, accommodation style and experience."
                              class="{{ $inputClass }}">{{ $value('description') }}</textarea>
                    <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour. Basic HTML is allowed.</p>
                    @error('description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="description"
                        minCount="150"
                        maxCount="1500"
                        countType="words"
                        theme="dark"
                        what="Comprehensive storytelling overview detailing the full safari experience from arrival to final departure."
                        why="Crucial for booking conversions, answering traveler doubts, Google ranking, and AI search answer citations."
                        guidelines="Target 150–800+ words. Describe scenery, wildlife encounters, cultural stops, meals, and evening lodge atmosphere."
                        example="This immersive expedition takes you deep into Tanzania's premier wildlife sanctuaries. Travelling in a custom 4x4 Land Cruiser with pop-up roof..."
                        mistakes="Avoid thin 1-line descriptions or repetitive keyword stuffing."
                    />
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Logistics</h3>
                <p class="{{ $helpClass }}">Leave a field blank when the parent Tour or Safari already describes it correctly.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div>
                    <label class="{{ $labelClass }}" for="duration_days">Duration (days) <span class="text-rose-300">*</span></label>
                    <input id="duration_days" type="number" min="1" max="365" name="duration_days" value="{{ $value('duration_days') }}" required class="{{ $inputClass }}">
                    @error('duration_days')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="duration_nights">Duration (nights)</label>
                    <input id="duration_nights" type="number" min="0" max="365" name="duration_nights" value="{{ $value('duration_nights') }}" class="{{ $inputClass }}">
                    @error('duration_nights')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="start_location">Start location</label>
                    <input id="start_location" type="text" name="start_location" value="{{ $value('start_location') }}" maxlength="255" placeholder="e.g. Arusha" class="{{ $inputClass }}">
                    @error('start_location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="end_location">End location</label>
                    <input id="end_location" type="text" name="end_location" value="{{ $value('end_location') }}" maxlength="255" placeholder="e.g. Kilimanjaro Airport" class="{{ $inputClass }}">
                    @error('end_location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="package_type">Package type</label>
                    <select id="package_type" name="package_type" class="{{ $inputClass }}">
                        <option value="">Inherit / not specified</option>
                        @foreach(['safari' => 'Safari', 'trekking' => 'Trekking', 'beach' => 'Beach & islands', 'combined' => 'Combined', 'day_trip' => 'Day trip', 'custom' => 'Custom'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('package_type', $tourPackage?->package_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('package_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="comfort_level">Comfort level</label>
                    <select id="comfort_level" name="comfort_level" class="{{ $inputClass }}">
                        @foreach(['budget' => 'Budget', 'standard' => 'Standard', 'mid_range' => 'Mid-range', 'luxury' => 'Luxury', 'luxury_plus' => 'Luxury plus'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('comfort_level', $tourPackage?->comfort_level ?? 'standard') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('comfort_level')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="group_size_min">Minimum group size</label>
                    <input id="group_size_min" type="number" min="1" max="1000" name="group_size_min" value="{{ $value('group_size_min') }}" class="{{ $inputClass }}">
                    @error('group_size_min')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="group_size_max">Maximum group size</label>
                    <input id="group_size_max" type="number" min="1" max="1000" name="group_size_max" value="{{ $value('group_size_max') }}" class="{{ $inputClass }}">
                    @error('group_size_max')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="min_age">Minimum age</label>
                    <input id="min_age" type="number" min="0" max="120" name="min_age" value="{{ $value('min_age') }}" class="{{ $inputClass }}">
                    @error('min_age')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="max_age">Maximum age</label>
                    <input id="max_age" type="number" min="0" max="120" name="max_age" value="{{ $value('max_age') }}" class="{{ $inputClass }}">
                    @error('max_age')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="child_age_min">Child age from</label>
                    <input id="child_age_min" type="number" min="0" max="120" name="child_age_min" value="{{ $value('child_age_min') }}" class="{{ $inputClass }}">
                    @error('child_age_min')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="child_age_max">Child age to</label>
                    <input id="child_age_max" type="number" min="0" max="120" name="child_age_max" value="{{ $value('child_age_max') }}" class="{{ $inputClass }}">
                    @error('child_age_max')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="{{ $labelClass }}" for="languages">Languages offered</label>
                    <textarea id="languages" name="languages" rows="2" placeholder="English&#10;Swahili&#10;German" class="{{ $inputClass }}">{{ $listText('languages') }}</textarea>
                    <p class="{{ $helpClass }}">One language per line. Leave blank to inherit from the parent Tour.</p>
                </div>

                <div class="sm:col-span-2 xl:col-span-4">
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#061812]/70 p-4 cursor-pointer">
                        <input type="hidden" name="is_private" value="0">
                        <input type="checkbox" name="is_private" value="1" @checked(old('is_private', $tourPackage?->is_private ?? true)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                        <span>
                            <span class="block text-xs font-bold text-slate-200">Private / exclusive package</span>
                            <span class="block text-[11px] text-slate-400 mt-0.5">Guests book the whole departure for their group. Turn this off for shared departures.</span>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- GUEST CONTENT --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'content'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Guest-facing content</h3>
                <p class="{{ $helpClass }}">Write in English. Leave blank to inherit content from the parent Tour.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="highlights">Highlights</label>
                    <textarea id="highlights" name="highlights" rows="5" placeholder="One highlight per line" class="{{ $inputClass }}">{{ $listText('highlights') }}</textarea>
                    @error('highlights')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="highlights"
                        theme="dark"
                        what="List of 4–8 key experience highlights offered by this package."
                        why="Travelers skim bullet points first when comparing packages on booking platforms."
                        guidelines="Enter one highlight per line. Begin with action verbs or famous landmarks."
                        example="• Private 4x4 game drives in Serengeti National Park&#10;• Full-day crater floor wildlife safari in Ngorongoro&#10;• Sunset campfire dinners at luxury tented camps&#10;• Airport pickup and dropoff included"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="inclusions">Inclusions</label>
                    <textarea id="inclusions" name="inclusions" rows="5" placeholder="One inclusion per line" class="{{ $inputClass }}">{{ $listText('inclusions') }}</textarea>
                    @error('inclusions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="inclusions"
                        theme="dark"
                        what="Exhaustive list of all services, park fees, meals, and arrangements included in the package price."
                        why="Eliminates unexpected guest expenses, builds traveler trust, and prevents post-arrival billing disputes."
                        guidelines="One inclusion per line. Explicitly list national park fees, crater service fees, guide fees, meals, and drinking water."
                        example="• All national park and conservation fees&#10;• Professional English-speaking safari driver-guide&#10;• Private 4x4 safari vehicle with pop-up roof & unlimited mileage&#10;• Full board accommodation (Breakfast, Lunch, Dinner)&#10;• Unlimited bottled mineral water during game drives"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="exclusions">Exclusions</label>
                    <textarea id="exclusions" name="exclusions" rows="5" placeholder="One exclusion per line" class="{{ $inputClass }}">{{ $listText('exclusions') }}</textarea>
                    @error('exclusions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="exclusions"
                        theme="dark"
                        what="Clear list of items not included in the trip price that guests must arrange or pay separately."
                        why="Prevents misunderstandings and sets accurate financial expectations for international guests."
                        guidelines="One item per line. Include international flights, visas, tips, travel insurance, and personal items."
                        example="• International flights to/from Tanzania&#10;• Tanzania entry visa ($50-$100 per person)&#10;• Travel and medical insurance (mandatory)&#10;• Tips for safari guide and lodge staff&#10;• Optional hot air balloon safari ($599/person)"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="what_to_bring">What to bring</label>
                    <textarea id="what_to_bring" name="what_to_bring" rows="5" placeholder="One item per line" class="{{ $inputClass }}">{{ $listText('what_to_bring') }}</textarea>
                    @error('what_to_bring')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="what_to_bring"
                        theme="dark"
                        what="Packing checklist and clothing advice suitable for the safari climate and activities."
                        why="Helps guests prepare properly for dust, temperature variations, and luggage constraints."
                        guidelines="Specify neutral-colored clothing, comfortable shoes, sun protection, and soft luggage rules."
                        example="• Neutral-colored light clothing (khaki, tan, green)&#10;• Warm fleece jacket for cool crater mornings&#10;• Wide-brim hat, sunglasses & SPF 50 sunblock&#10;• High-quality binoculars (8x42 or 10x42)&#10;• Soft duffel bags (max 15kg per person)"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="good_to_know">Important information</label>
                    <textarea id="good_to_know" name="good_to_know" rows="5" placeholder="One important note per line" class="{{ $inputClass }}">{{ $listText('good_to_know') }}</textarea>
                    <p class="{{ $helpClass }}">Visa notes, health advice, luggage limits or anything guests must know before travelling.</p>
                    @error('good_to_know')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="good_to_know"
                        theme="dark"
                        what="Essential travel policies, health requirements, luggage limits, and safety advisories."
                        why="Protects guests and the operator by clearly communicating regulatory, health, and logistical conditions."
                        guidelines="Cover yellow fever vaccination notes, currency preferences, power socket types, and plastic bag bans."
                        example="• Yellow fever vaccination certificate required if arriving from endemic zones&#10;• Tanzania bans single-use plastic carrier bags&#10;• US Dollars printed before 2009 are not accepted in Tanzania&#10;• Power sockets use UK 3-pin plugs (Type G)"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="extras">Optional extras</label>
                    <textarea id="extras" name="extras" rows="5" placeholder="One optional extra per line" class="{{ $inputClass }}">{{ $listText('extras') }}</textarea>
                    @error('extras')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_locations">Pickup locations</label>
                    <textarea id="pickup_locations" name="pickup_locations" rows="3" placeholder="One pickup point per line" class="{{ $inputClass }}">{{ $listText('pickup_locations') }}</textarea>
                    @error('pickup_locations')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="route_summary">Route summary</label>
                    <textarea id="route_summary" name="route_summary" rows="3" placeholder="e.g. Arusha → Tarangire → Serengeti → Ngorongoro → Arusha" class="{{ $inputClass }}">{{ $value('route_summary') }}</textarea>
                    <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour.</p>
                    @error('route_summary')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="destinations">Destinations</label>
                    <textarea id="destinations" name="destinations" rows="3" placeholder="One destination per line" class="{{ $inputClass }}">{{ $listText('destinations') }}</textarea>
                    @error('destinations')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="parks">Parks & conservation areas</label>
                    <textarea id="parks" name="parks" rows="3" placeholder="One park per line" class="{{ $inputClass }}">{{ $listText('parks') }}</textarea>
                    @error('parks')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="accommodation_summary">Accommodation summary</label>
                    <textarea id="accommodation_summary" name="accommodation_summary" rows="3" placeholder="Describe the style of lodges, camps or hotels used on this package" class="{{ $inputClass }}">{{ $value('accommodation_summary') }}</textarea>
                    <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour.</p>
                    @error('accommodation_summary')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-serif text-xl text-white">Frequently asked questions</h3>
                    <p class="{{ $helpClass }}">Each row needs both a question and an answer. Leave the whole row blank to skip it.</p>
                </div>
                <button type="button" @click="faqs.push({ question: '', answer: '' })" class="neo-btn px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add FAQ</button>
            </div>

            @error('faqs')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="space-y-3">
                <template x-for="(faq, index) in faqs" :key="'faq-'+index">
                    <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[10px] font-black uppercase tracking-widest text-amber-300/70" x-text="'FAQ ' + (index + 1)"></span>
                            <button type="button" @click="faqs.splice(index, 1)" class="text-rose-300 hover:text-rose-200 text-[10px] font-bold">Remove</button>
                        </div>
                        <input type="text" :name="'faqs['+index+'][question]'" x-model="faq.question" maxlength="500" placeholder="Question" class="{{ $inputClass }}">
                        <textarea :name="'faqs['+index+'][answer]'" x-model="faq.answer" rows="2" placeholder="Answer" class="{{ $inputClass }}"></textarea>
                    </div>
                </template>
                <template x-if="faqs.length === 0">
                    <p class="text-[11px] text-slate-500 italic">No FAQs added. Blank FAQs inherit from the parent Tour when available.</p>
                </template>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- ITINERARY --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'itinerary'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-serif text-xl text-white">Day-by-day itinerary</h3>
                    <p class="{{ $helpClass }}">Drag-free reordering with the arrows. Each day can override the parent Tour's matching day. Leave fields blank to inherit content from the parent Tour.</p>
                </div>
                <button type="button" @click="addDay()" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add day</button>
            </div>

            @error('itinerary_days')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="space-y-4">
                <template x-for="(day, index) in itineraryDays" :key="day.uid">
                    <div class="rounded-2xl border border-white/10 bg-[#061812]/60 overflow-hidden">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3 border-b border-white/10 bg-white/[0.03]">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-stone-950 flex items-center justify-center font-black text-sm" x-text="index + 1"></div>
                                <div>
                                    <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80" x-text="'Day ' + (index + 1)"></p>
                                    <p class="text-[11px] text-slate-400" x-text="day.title || 'Untitled day'"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="moveDay(index, -1)" :disabled="index === 0"
                                        class="px-2.5 py-1.5 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold disabled:opacity-30" title="Move day up">↑ Up</button>
                                <button type="button" @click="moveDay(index, 1)" :disabled="index === itineraryDays.length - 1"
                                        class="px-2.5 py-1.5 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold disabled:opacity-30" title="Move day down">↓ Down</button>
                                <button type="button" @click="removeDay(index)"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-500/10 border border-rose-400/20 text-rose-300 text-[10px] font-bold">Remove</button>
                            </div>
                        </div>

                        <div class="p-4 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="{{ $labelClass }}">Day title</label>
                                    <input type="text" :name="'itinerary_days['+index+'][title]'" x-model="day.title" maxlength="255" placeholder="e.g. Arrival and transfer to Tarangire" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Destination</label>
                                    <input type="text" :name="'itinerary_days['+index+'][destination]'" x-model="day.destination" maxlength="255" placeholder="e.g. Tarangire National Park" class="{{ $inputClass }}">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="{{ $labelClass }}">Day description</label>
                                    <textarea :name="'itinerary_days['+index+'][description]'" x-model="day.description" rows="3" placeholder="Describe the day's experience. Leave blank to inherit this day from the parent Tour." class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Activities</label>
                                    <textarea :name="'itinerary_days['+index+'][activities]'" x-model="day.activities" rows="3" placeholder="One activity per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Optional activities</label>
                                    <textarea :name="'itinerary_days['+index+'][optional_activities]'" x-model="day.optional_activities" rows="3" placeholder="One optional activity per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Start point</label>
                                    <input type="text" :name="'itinerary_days['+index+'][start_point]'" x-model="day.start_point" maxlength="255" placeholder="e.g. Arusha hotel" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">End point</label>
                                    <input type="text" :name="'itinerary_days['+index+'][end_point]'" x-model="day.end_point" maxlength="255" placeholder="e.g. Serengeti camp" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Route</label>
                                    <input type="text" :name="'itinerary_days['+index+'][route]'" x-model="day.route" maxlength="255" placeholder="e.g. Arusha → Tarangire" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Driving time</label>
                                    <input type="text" :name="'itinerary_days['+index+'][driving_time]'" x-model="day.driving_time" maxlength="100" placeholder="e.g. 2.5 hours" class="{{ $inputClass }}">
                                </div>
                            </div>

                            <div class="rounded-2xl border border-emerald-400/15 bg-emerald-950/20 p-4 space-y-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-black uppercase tracking-widest text-emerald-300/80">Overnight accommodation</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Assign an existing property and room type. Supplier costs are never shown.</p>
                                    </div>
                                    <label class="flex items-center gap-2 text-[11px] font-bold text-slate-300 cursor-pointer">
                                        <input type="hidden" :name="'itinerary_days['+index+'][is_overnight]'" value="0">
                                        <input type="checkbox" :name="'itinerary_days['+index+'][is_overnight]'" value="1" x-model="day.is_overnight" class="w-4 h-4 rounded border-white/20 bg-[#061812] text-emerald-500 focus:ring-emerald-400">
                                        Overnight stay
                                    </label>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="{{ $labelClass }}">Lodge / camp / hotel</label>
                                        <select :name="'itinerary_days['+index+'][accommodation_id]'" x-model="day.accommodation_id" class="{{ $inputClass }}">
                                            <option value="">Inherit or no accommodation</option>
                                            @foreach($accommodations as $accommodation)
                                                <option value="{{ $accommodation->id }}">{{ $accommodation->name }} — {{ ucfirst($accommodation->type) }} / {{ str_replace('_', ' ', ucfirst($accommodation->category_level)) }}{{ $accommodation->location_name ? ' • '.$accommodation->location_name : '' }}</option>
                                            @endforeach
                                        </select>
                                        @error('itinerary_days.*.accommodation_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Room type</label>
                                        <select :name="'itinerary_days['+index+'][room_type_id]'" x-model="day.room_type_id" class="{{ $inputClass }}">
                                            <option value="">Inherit or not specified</option>
                                            @foreach($roomTypes as $roomType)
                                                <option value="{{ $roomType->id }}">{{ $roomType->name }} ({{ $roomType->max_occupants }} guests)</option>
                                            @endforeach
                                        </select>
                                        @error('itinerary_days.*.room_type_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Meal plan</label>
                                        <select :name="'itinerary_days['+index+'][meal_plan]'" x-model="day.meal_plan" class="{{ $inputClass }}">
                                            <option value="">Inherit / not specified</option>
                                            @foreach(['Room only', 'Bed & breakfast', 'Half board', 'Full board', 'All inclusive'] as $plan)
                                                <option value="{{ $plan }}">{{ $plan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Meal notes</label>
                                        <input type="text" :name="'itinerary_days['+index+'][meals]'" x-model="day.mealsText" placeholder="e.g. Breakfast, lunch, dinner" class="{{ $inputClass }}">
                                        <p class="{{ $helpClass }}">Free-text notes for the day. The meal plan above is the structured value.</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">Accommodation notes</label>
                                        <input type="text" :name="'itinerary_days['+index+'][accommodation_notes]'" x-model="day.accommodation_notes" placeholder="e.g. Tented suite with a view of the plains" class="{{ $inputClass }}">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 space-y-3">
                                    <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">Day cover image</p>
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 h-16 rounded-lg overflow-hidden border border-white/10 bg-[#0b2b21] shrink-0">
                                            <template x-if="day.cover_preview">
                                                <img :id="'day-cover-preview-'+index" :src="day.cover_preview" alt="" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="! day.cover_preview">
                                                <div :id="'day-cover-preview-'+index" class="w-full h-full flex items-center justify-center text-[9px] text-slate-500 uppercase tracking-widest">No image</div>
                                            </template>
                                        </div>
                                        <div class="flex-1 space-y-2">
                                            <input type="text" :id="'day-cover-image-'+index" :name="'itinerary_days['+index+'][cover_image]'" x-model="day.cover_image" @input="day.cover_preview = previewUrl(day.cover_image)" placeholder="Image path or URL" class="{{ $inputClass }} text-xs">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <button type="button" @click="$dispatch('open-media-picker', { targetId: 'day-cover-image-'+index, previewId: 'day-cover-preview-'+index })" class="px-2.5 py-1.5 rounded-lg bg-white/5 border border-white/10 text-slate-200 text-[10px] font-bold">Media library</button>
                                                <input type="file" :name="'itinerary_days['+index+'][cover_image_upload]'" accept="image/jpeg,image/png,image/webp" class="text-[10px] text-slate-400 file:mr-2 file:rounded-lg file:border-0 file:bg-amber-500/15 file:px-2.5 file:py-1.5 file:text-[10px] file:font-bold file:text-amber-200">
                                            </div>
                                            <p class="text-[10px] text-slate-500">JPG, PNG or WebP. Minimum 400 × 300 px, maximum 5 MB.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 space-y-3">
                                    <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">Day gallery</p>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(image, galleryIndex) in day.gallery_images" :key="image.path + galleryIndex">
                                            <div class="relative w-16 h-12 rounded-lg overflow-hidden border border-white/10 group">
                                                <img :src="image.url" alt="" class="w-full h-full object-cover">
                                                <input type="hidden" :name="'itinerary_days['+index+'][existing_gallery_images]['+galleryIndex+']'" :value="image.path">
                                                <button type="button" @click="day.gallery_images.splice(galleryIndex, 1)" class="absolute inset-0 bg-black/60 text-rose-200 text-[10px] font-black opacity-0 group-hover:opacity-100 transition-opacity">Remove</button>
                                            </div>
                                        </template>
                                        <template x-if="day.gallery_images.length === 0">
                                            <p class="text-[10px] text-slate-500 italic">No day gallery images.</p>
                                        </template>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" x-model="day.pendingGalleryPath" placeholder="Image path or URL" class="{{ $inputClass }} text-xs flex-1 min-w-[150px]">
                                        <button type="button" @click="addDayGallery(index)" class="px-2.5 py-1.5 rounded-lg bg-amber-500/15 border border-amber-400/25 text-amber-200 text-[10px] font-bold">Add</button>
                                    </div>
                                    <input type="file" :name="'itinerary_days['+index+'][gallery_uploads][]'" accept="image/jpeg,image/png,image/webp" multiple class="text-[10px] text-slate-400 file:mr-2 file:rounded-lg file:border-0 file:bg-amber-500/15 file:px-2.5 file:py-1.5 file:text-[10px] file:font-bold file:text-amber-200">
                                </div>
                            </div>

                            <details class="rounded-xl border border-white/10 bg-[#061812]/40">
                                <summary class="cursor-pointer px-4 py-2.5 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-amber-200">Admin notes (never visible to guests)</summary>
                                <div class="px-4 pb-4">
                                    <textarea :name="'itinerary_days['+index+'][internal_notes]'" x-model="day.internal_notes" rows="2" placeholder="Operational notes for this day" class="{{ $inputClass }}"></textarea>
                                </div>
                            </details>

                            <div class="rounded-xl border border-sky-400/15 bg-sky-950/20" x-data="{ locale: @js($firstTranslationLocale) }">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-4 py-2.5 border-b border-sky-400/15">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-sky-300/80">Day translations</p>
                                    @if(count($translationLocales))
                                        <div class="flex flex-wrap items-center gap-1">
                                            @foreach($translationLocales as $locale => $label)
                                                <button type="button" @click="locale = '{{ $locale }}'"
                                                        :class="locale === '{{ $locale }}' ? 'bg-sky-400/20 text-sky-200 border-sky-300/40' : 'text-slate-400 border-transparent hover:text-white'"
                                                        class="px-2.5 py-1 rounded-lg border text-[10px] font-bold">{{ $label }}</button>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[10px] text-slate-500">No optional languages configured.</p>
                                    @endif
                                </div>
                                @if(count($translationLocales))
                                    <div class="p-4">
                                        @foreach($translationLocales as $locale => $label)
                                            <div x-show="locale === '{{ $locale }}'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="{{ $labelClass }}">Title ({{ $label }})</label>
                                                    <input type="text" :name="'itinerary_days['+index+'][translations][{{ $locale }}][title]'" x-model="day.translations['{{ $locale }}'].title" maxlength="255" class="{{ $inputClass }}">
                                                </div>
                                                <div>
                                                    <label class="{{ $labelClass }}">Destination ({{ $label }})</label>
                                                    <input type="text" :name="'itinerary_days['+index+'][translations][{{ $locale }}][destination]'" x-model="day.translations['{{ $locale }}'].destination" maxlength="255" class="{{ $inputClass }}">
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="{{ $labelClass }}">Description ({{ $label }})</label>
                                                    <textarea :name="'itinerary_days['+index+'][translations][{{ $locale }}][description]'" x-model="day.translations['{{ $locale }}'].description" rows="2" class="{{ $inputClass }}"></textarea>
                                                    <p class="{{ $helpClass }}">Optional. Blank fields fall back to the English day text.</p>
                                                </div>
                                                <div>
                                                    <label class="{{ $labelClass }}">Activities ({{ $label }})</label>
                                                    <textarea :name="'itinerary_days['+index+'][translations][{{ $locale }}][activities]'" x-model="day.translations['{{ $locale }}'].activities" rows="2" placeholder="One activity per line" class="{{ $inputClass }}"></textarea>
                                                </div>
                                                <div>
                                                    <label class="{{ $labelClass }}">Optional activities ({{ $label }})</label>
                                                    <textarea :name="'itinerary_days['+index+'][translations][{{ $locale }}][optional_activities]'" x-model="day.translations['{{ $locale }}'].optional_activities" rows="2" placeholder="One activity per line" class="{{ $inputClass }}"></textarea>
                                                </div>
                                                <div>
                                                    <label class="{{ $labelClass }}">Meal plan ({{ $label }})</label>
                                                    <input type="text" :name="'itinerary_days['+index+'][translations][{{ $locale }}][meal_plan]'" x-model="day.translations['{{ $locale }}'].meal_plan" maxlength="100" class="{{ $inputClass }}">
                                                </div>
                                                <div>
                                                    <label class="{{ $labelClass }}">Accommodation notes ({{ $label }})</label>
                                                    <input type="text" :name="'itinerary_days['+index+'][translations][{{ $locale }}][accommodation_notes]'" x-model="day.translations['{{ $locale }}'].accommodation_notes" class="{{ $inputClass }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="itineraryDays.length === 0">
                    <div class="rounded-2xl border border-dashed border-white/15 p-8 text-center">
                        <p class="text-sm text-slate-300">No package days yet.</p>
                        <p class="text-[11px] text-slate-500 mt-1">The published package can still inherit the parent Tour's itinerary. Add a day to override or extend it.</p>
                        <button type="button" @click="addDay()" class="btn-gold mt-4 px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">Add the first day</button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MEETING POINT & PICKUP --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'pickup'" x-cloak class="space-y-6">

        {{-- Meeting Point Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Meeting Point</h3>
                <p class="{{ $helpClass }}">Define where the tour officially starts. This is separate from where guests are picked up.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="meeting_point_type">Meeting Point Type</label>
                    <select id="meeting_point_type" name="meeting_point_type" class="{{ $inputClass }}">
                        <option value="" @selected(! $value('meeting_point_type'))>Not specified</option>
                        <option value="hotel" @selected($value('meeting_point_type') === 'hotel')>Hotel</option>
                        <option value="airport" @selected($value('meeting_point_type') === 'airport')>Airport</option>
                        <option value="tour_office" @selected($value('meeting_point_type') === 'tour_office')>Twina Safaris Office</option>
                        <option value="designated_meeting_point" @selected($value('meeting_point_type') === 'designated_meeting_point')>Designated Meeting Point</option>
                        <option value="other" @selected($value('meeting_point_type') === 'other')>Other</option>
                    </select>
                    @error('meeting_point_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="meeting_point_name">Meeting Point Name</label>
                    <input id="meeting_point_name" type="text" name="meeting_point_name" value="{{ $value('meeting_point_name') }}" maxlength="255" placeholder="e.g. Twina Safaris Office" class="{{ $inputClass }}">
                    @error('meeting_point_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meeting_point_address">Full Physical Address</label>
                    <textarea id="meeting_point_address" name="meeting_point_address" rows="2" placeholder="e.g. Plot 12, Boma Road, Arusha, Tanzania" class="{{ $inputClass }}">{{ $value('meeting_point_address') }}</textarea>
                    @error('meeting_point_address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="meeting_point_city">City / Town</label>
                    <input id="meeting_point_city" type="text" name="meeting_point_city" value="{{ $value('meeting_point_city') }}" maxlength="100" placeholder="e.g. Arusha" class="{{ $inputClass }}">
                    @error('meeting_point_city')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="meeting_point_google_maps_url">Google Maps URL</label>
                    <input id="meeting_point_google_maps_url" type="text" name="meeting_point_google_maps_url" value="{{ $value('meeting_point_google_maps_url') }}" maxlength="1000" placeholder="https://maps.google.com/?q=..." class="{{ $inputClass }}">
                    @error('meeting_point_google_maps_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meeting_point_instructions">Meeting Point Instructions</label>
                    <textarea id="meeting_point_instructions" name="meeting_point_instructions" rows="3" placeholder="e.g. Meet the guide at the hotel lobby 10 minutes before departure time." class="{{ $inputClass }}">{{ $value('meeting_point_instructions') }}</textarea>
                    @error('meeting_point_instructions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Pickup Location Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Pickup Locations</h3>
                <p class="{{ $helpClass }}">Select where guests can be picked up. Multiple options may be selected.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="guests_hotel" {{ in_array('guests_hotel', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Guest's Hotel</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="arusha_airport" {{ in_array('arusha_airport', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Arusha Airport (ARK)</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="kilimanjaro_airport" {{ in_array('kilimanjaro_airport', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Kilimanjaro Intl (JRO)</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="moshi" {{ in_array('moshi', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Moshi</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="arusha" {{ in_array('arusha', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Arusha</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="custom_location" {{ in_array('custom_location', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">Custom Location</span>
                </label>
                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                    <input type="checkbox" name="pickup_options[]" value="no_pickup" {{ in_array('no_pickup', (array) old('pickup_options', $tourPackage?->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                    <span class="text-sm font-medium text-slate-200">No Pickup Available</span>
                </label>
            </div>
        </div>

        {{-- Pickup Details Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Pickup Details</h3>
                <p class="{{ $helpClass }}">Configure whether and how pickup is provided, pricing, and timing.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
                <div>
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#061812]/70 p-4 cursor-pointer">
                        <input type="hidden" name="pickup_available" value="0">
                        <input type="checkbox" name="pickup_available" value="1" @checked(old('pickup_available', $tourPackage?->pickup_available ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                        <span>
                            <span class="block text-xs font-bold text-slate-200">Pickup Available</span>
                            <span class="block text-[11px] text-slate-400 mt-0.5">Guests can be picked up for this package.</span>
                        </span>
                    </label>
                </div>
                <div>
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#061812]/70 p-4 cursor-pointer">
                        <input type="hidden" name="pickup_included" value="0">
                        <input type="checkbox" name="pickup_included" value="1" @checked(old('pickup_included', $tourPackage?->pickup_included ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                        <span>
                            <span class="block text-xs font-bold text-slate-200">Pickup Included in Price</span>
                            <span class="block text-[11px] text-slate-400 mt-0.5">Pickup cost is included in the tour package price.</span>
                        </span>
                    </label>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_type">Pickup Type</label>
                    <select id="pickup_type" name="pickup_type" class="{{ $inputClass }}">
                        <option value="" @selected(! $value('pickup_type'))>Not specified</option>
                        <option value="private" @selected($value('pickup_type') === 'private')>Private</option>
                        <option value="shared" @selected($value('pickup_type') === 'shared')>Shared</option>
                        <option value="group" @selected($value('pickup_type') === 'group')>Group</option>
                    </select>
                    @error('pickup_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="pickup_coverage_area">Pickup Coverage Area</label>
                    <input id="pickup_coverage_area" type="text" name="pickup_coverage_area" value="{{ $value('pickup_coverage_area') }}" maxlength="255" placeholder="e.g. Arusha City Center and surrounding areas" class="{{ $inputClass }}">
                    @error('pickup_coverage_area')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_additional_charges">Additional Pickup Charge</label>
                    <input id="pickup_additional_charges" type="number" min="0" step="0.01" name="pickup_additional_charges" value="{{ $value('pickup_additional_charges') }}" placeholder="0.00" class="{{ $inputClass }}">
                    @error('pickup_additional_charges')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_charge_currency">Charge Currency</label>
                    <select id="pickup_charge_currency" name="pickup_charge_currency" class="{{ $inputClass }}">
                        <option value="USD" @selected($value('pickup_charge_currency', 'USD') === 'USD')>USD</option>
                        <option value="EUR" @selected($value('pickup_charge_currency') === 'EUR')>EUR</option>
                        <option value="GBP" @selected($value('pickup_charge_currency') === 'GBP')>GBP</option>
                        <option value="TZS" @selected($value('pickup_charge_currency') === 'TZS')>TZS</option>
                    </select>
                    @error('pickup_charge_currency')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="pickup_time_info">Pickup Time / Window</label>
                    <input id="pickup_time_info" type="text" name="pickup_time_info" value="{{ $value('pickup_time_info') }}" maxlength="255" placeholder="e.g. 07:00–08:00 AM" class="{{ $inputClass }}">
                    @error('pickup_time_info')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="pickup_instructions">Pickup Instructions</label>
                    <textarea id="pickup_instructions" name="pickup_instructions" rows="2" placeholder="e.g. Driver will call 15 minutes before arrival." class="{{ $inputClass }}">{{ $value('pickup_instructions') }}</textarea>
                    @error('pickup_instructions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Custom Pickup Location Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Custom Pickup Location</h3>
                <p class="{{ $helpClass }}">Configure a specific custom pickup location if guests need to be collected from an address not in the standard list.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="custom_pickup_location_name">Location Name</label>
                    <input id="custom_pickup_location_name" type="text" name="custom_pickup_location_name" value="{{ $value('custom_pickup_location_name') }}" maxlength="255" placeholder="e.g. Guest's Residence" class="{{ $inputClass }}">
                    @error('custom_pickup_location_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="custom_pickup_address">Full Address</label>
                    <textarea id="custom_pickup_address" name="custom_pickup_address" rows="2" placeholder="e.g. Plot 45, Kolodoni Road, Arusha" class="{{ $inputClass }}">{{ $value('custom_pickup_address') }}</textarea>
                    @error('custom_pickup_address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="custom_pickup_google_maps_url">Google Maps URL</label>
                    <input id="custom_pickup_google_maps_url" type="text" name="custom_pickup_google_maps_url" value="{{ $value('custom_pickup_google_maps_url') }}" maxlength="1000" placeholder="https://maps.google.com/?q=-3.36,36.68" class="{{ $inputClass }}">
                    @error('custom_pickup_google_maps_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="custom_pickup_instructions">Special Instructions</label>
                    <textarea id="custom_pickup_instructions" name="custom_pickup_instructions" rows="2" placeholder="e.g. Look for the red gate, call ahead on arrival." class="{{ $inputClass }}">{{ $value('custom_pickup_instructions') }}</textarea>
                    @error('custom_pickup_instructions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Airport Pickup Information Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Airport Pickup Information</h3>
                <p class="{{ $helpClass }}">Configure airport transfer details if the package includes airport pickup.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="airport_name">Airport Name</label>
                    <input id="airport_name" type="text" name="airport_name" value="{{ $value('airport_name') }}" maxlength="255" placeholder="e.g. Kilimanjaro International Airport" class="{{ $inputClass }}">
                    @error('airport_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="airport_code">Airport Code</label>
                    <input id="airport_code" type="text" name="airport_code" value="{{ $value('airport_code') }}" maxlength="10" placeholder="e.g. JRO" class="{{ $inputClass }}">
                    @error('airport_code')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#061812]/70 p-4 cursor-pointer">
                        <input type="hidden" name="airport_flight_details_required" value="0">
                        <input type="checkbox" name="airport_flight_details_required" value="1" @checked(old('airport_flight_details_required', $tourPackage?->airport_flight_details_required ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                        <span>
                            <span class="block text-xs font-bold text-slate-200">Arrival Flight Details Required</span>
                            <span class="block text-[11px] text-slate-400 mt-0.5">Guests must provide flight number and arrival time.</span>
                        </span>
                    </label>
                </div>
                <div>
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#061812]/70 p-4 cursor-pointer">
                        <input type="hidden" name="airport_transfer_included" value="0">
                        <input type="checkbox" name="airport_transfer_included" value="1" @checked(old('airport_transfer_included', $tourPackage?->airport_transfer_included ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                        <span>
                            <span class="block text-xs font-bold text-slate-200">Airport Transfer Included</span>
                            <span class="block text-[11px] text-slate-400 mt-0.5">Airport transfer is included in the package price.</span>
                        </span>
                    </label>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="airport_transfer_additional_cost">Additional Transfer Cost</label>
                    <input id="airport_transfer_additional_cost" type="number" min="0" step="0.01" name="airport_transfer_additional_cost" value="{{ $value('airport_transfer_additional_cost') }}" placeholder="0.00" class="{{ $inputClass }}">
                    @error('airport_transfer_additional_cost')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="arrival_meeting_instructions">Arrival Meeting Instructions</label>
                    <textarea id="arrival_meeting_instructions" name="arrival_meeting_instructions" rows="2" placeholder="e.g. Meet at the arrivals hall holding a Twina Safaris sign." class="{{ $inputClass }}">{{ $value('arrival_meeting_instructions') }}</textarea>
                    @error('arrival_meeting_instructions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Guest Information & Instructions Section --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Guest Information &amp; Instructions</h3>
                <p class="{{ $helpClass }}">Guest-facing information about where to meet, how to identify the driver, and what to do if there are problems.</p>
            </div>

            <div class="lg:col-span-2">
                <label class="{{ $labelClass }}" for="guest_pickup_information">Guest Instructions</label>
                <textarea id="guest_pickup_information" name="guest_pickup_information" rows="6" placeholder="Describe where guests should meet, how to identify the driver, what to do if they cannot find the driver, contact instructions, and recommended arrival time." class="{{ $inputClass }}">{{ $value('guest_pickup_information') }}</textarea>
                @error('guest_pickup_information')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                <x-admin.field-guidance
                    targetId="guest_pickup_information"
                    theme="dark"
                    what="Guest-facing instructions for the meeting point and pickup process."
                    why="Reduces no-shows and confusion by giving travelers clear, actionable pickup guidance."
                    guidelines="Include meeting point location, driver identification (name, vehicle, sign), contact phone, and what to do if the guest cannot find the driver."
                    example="• Meet your driver at the Arusha Airport arrivals hall&#10;• Driver will hold a sign with your name&#10;• Vehicle: White Toyota Land Cruiser, plate T 123 ABC&#10;• If you cannot find the driver, call +255 795 482 197&#10;• Recommended arrival: 30 minutes before scheduled pickup"
                />
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- ROOMS --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'rooms'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Arrival night & room sharing</h3>
                <p class="{{ $helpClass }}">Choose whether the arrival night is already included, priced separately, or left out. Room-sharing rules are shown to guests and consultants; they never change an existing booking total.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="arrival_accommodation_mode">Arrival accommodation</label>
                    <select id="arrival_accommodation_mode" name="arrival_accommodation_mode" class="{{ $inputClass }}">
                        <option value="" @selected(old('arrival_accommodation_mode', $tourPackage?->arrival_accommodation_mode) === null || old('arrival_accommodation_mode', $tourPackage?->arrival_accommodation_mode) === '')>Not configured / inherit</option>
                        <option value="included" @selected(old('arrival_accommodation_mode', $tourPackage?->arrival_accommodation_mode) === 'included')>Included in package price</option>
                        <option value="separate" @selected(old('arrival_accommodation_mode', $tourPackage?->arrival_accommodation_mode) === 'separate')>Separately priced item</option>
                        <option value="not_included" @selected(old('arrival_accommodation_mode', $tourPackage?->arrival_accommodation_mode) === 'not_included')>Not included</option>
                    </select>
                    @error('arrival_accommodation_mode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="arrival_accommodation_label">Arrival item label</label>
                    <input id="arrival_accommodation_label" type="text" name="arrival_accommodation_label" value="{{ $value('arrival_accommodation_label') }}" maxlength="255" placeholder="e.g. Arrival night in Arusha" class="{{ $inputClass }}">
                    @error('arrival_accommodation_label')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="arrival_accommodation_price">Separate price (USD)</label>
                    <input id="arrival_accommodation_price" type="number" min="0" step="0.01" name="arrival_accommodation_price" value="{{ $value('arrival_accommodation_price') }}" class="{{ $inputClass }}">
                    @error('arrival_accommodation_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="arrival_accommodation_price_unit">Price unit</label>
                    <select id="arrival_accommodation_price_unit" name="arrival_accommodation_price_unit" class="{{ $inputClass }}">
                        <option value="night" @selected($value('arrival_accommodation_price_unit', 'night') === 'night')>Per night</option>
                        <option value="stay" @selected($value('arrival_accommodation_price_unit', 'night') === 'stay')>Per stay (flat)</option>
                    </select>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="arrival_accommodation_basis">Charge basis</label>
                    <select id="arrival_accommodation_basis" name="arrival_accommodation_basis" class="{{ $inputClass }}">
                        <option value="per_booking" @selected($value('arrival_accommodation_basis', 'per_booking') === 'per_booking')>Per booking (flat)</option>
                        <option value="per_room" @selected($value('arrival_accommodation_basis', 'per_booking') === 'per_room')>Per room</option>
                        <option value="per_person" @selected($value('arrival_accommodation_basis', 'per_booking') === 'per_person')>Per person</option>
                    </select>
                </div>
            </div>

            {{-- Airport transfer: independent Included / Optional / Not Included --}}
            <div class="mt-6 rounded-2xl border border-white/10 bg-[#061812]/60 p-5 space-y-4">
                <div>
                    <h4 class="text-sm font-bold text-white">Airport transfer</h4>
                    <p class="{{ $helpClass }}">An independent add-on that is never part of the per-person price. Leave prices blank until the owner confirms the vehicle rate.</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
                    <div>
                        <label class="{{ $labelClass }}" for="transfer_mode">Transfer mode</label>
                        <select id="transfer_mode" name="transfer_mode" class="{{ $inputClass }}">
                            <option value="" @selected(! $value('transfer_mode'))>Not configured</option>
                            <option value="included" @selected($value('transfer_mode') === 'included')>Included</option>
                            <option value="optional" @selected($value('transfer_mode') === 'optional')>Optional add-on</option>
                            <option value="not_included" @selected($value('transfer_mode') === 'not_included')>Not included</option>
                        </select>
                    </div>
                    <div>
                        <label class="{{ $labelClass }}" for="transfer_label">Transfer label</label>
                        <input id="transfer_label" type="text" name="transfer_label" value="{{ $value('transfer_label') }}" maxlength="255" placeholder="e.g. Kilimanjaro Airport transfer" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}" for="transfer_price">Transfer price (USD)</label>
                        <input id="transfer_price" type="number" min="0" step="0.01" name="transfer_price" value="{{ $value('transfer_price') }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}" for="transfer_price_unit">Price unit</label>
                        <select id="transfer_price_unit" name="transfer_price_unit" class="{{ $inputClass }}">
                            <option value="per_group" @selected($value('transfer_price_unit', 'per_group') === 'per_group')>Per group (one vehicle)</option>
                            <option value="per_person" @selected($value('transfer_price_unit', 'per_group') === 'per_person')>Per person</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="child_room_sharing_rule">Child room-sharing rule</label>
                    <select id="child_room_sharing_rule" name="child_room_sharing_rule" class="{{ $inputClass }}">
                        <option value="" @selected(! old('child_room_sharing_rule', $tourPackage?->child_room_sharing_rule))>Not configured</option>
                        <option value="shares_with_adults" @selected(old('child_room_sharing_rule', $tourPackage?->child_room_sharing_rule) === 'shares_with_adults')>Child shares with adults</option>
                        <option value="shares_with_children" @selected(old('child_room_sharing_rule', $tourPackage?->child_room_sharing_rule) === 'shares_with_children')>Children share together</option>
                        <option value="separate_room" @selected(old('child_room_sharing_rule', $tourPackage?->child_room_sharing_rule) === 'separate_room')>Child requires a separate room</option>
                        <option value="on_request" @selected(old('child_room_sharing_rule', $tourPackage?->child_room_sharing_rule) === 'on_request')>Confirmed on request</option>
                    </select>
                    @error('child_room_sharing_rule')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="room_sharing_policy">Room-sharing notes</label>
                    <textarea id="room_sharing_policy" name="room_sharing_policy" rows="3" class="{{ $inputClass }}" placeholder="Explain occupancy, supplements and exceptions for this package.">{{ $value('room_sharing_policy') }}</textarea>
                    @error('room_sharing_policy')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Package room options</h3>
                <p class="{{ $helpClass }}">Enable the room types guests may choose for this package and set the package-specific supplement. These are guest prices, never supplier costs.</p>
            </div>

            @if($roomTypes->isEmpty())
                <div class="rounded-xl border border-amber-400/20 bg-amber-500/5 p-4 text-[11px] text-amber-200">
                    No room types exist yet. Create room types first, then return here to price them for this package.
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    @foreach($roomTypes as $roomType)
                        @php
                            $existing = $existingRoomOptions->get($roomType->id);
                            $enabled = old('room_options.'.$roomType->id.'.enabled', $existing ? 1 : 0);
                            $supplement = old('room_options.'.$roomType->id.'.supplement_price', $existing?->supplement_price ?? $roomType->default_supplement_price);
                            $basis = old('room_options.'.$roomType->id.'.supplement_basis', $existing?->supplement_basis ?? 'per_person');
                            $baseOccupancy = old('room_options.'.$roomType->id.'.base_occupancy', $existing?->base_occupancy ?? $roomType->max_occupants);
                            $childSharing = old('room_options.'.$roomType->id.'.child_sharing_allowed', $existing?->child_sharing_allowed);
                            $childSupplement = old('room_options.'.$roomType->id.'.child_supplement_price', $existing?->child_supplement_price);
                            $maxOccupancy = old('room_options.'.$roomType->id.'.max_occupancy', $existing?->max_occupancy);
                            $occupancyNotes = old('room_options.'.$roomType->id.'.occupancy_notes', $existing?->occupancy_notes);
                        @endphp
                        <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input type="hidden" name="room_options[{{ $roomType->id }}][enabled]" value="0">
                                    <input type="checkbox" name="room_options[{{ $roomType->id }}][enabled]" value="1" @checked((bool) $enabled) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                    <span>
                                        <span class="block text-sm font-bold text-white">{{ $roomType->name }}</span>
                                        <span class="block text-[11px] text-slate-400 mt-0.5">Sleeps up to {{ $roomType->max_occupants }} guest{{ $roomType->max_occupants === 1 ? '' : 's' }}</span>
                                    </span>
                                </label>
                                <div class="w-36">
                                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Supplement</label>
                                    <input type="number" min="0" step="0.01" name="room_options[{{ $roomType->id }}][supplement_price]" value="{{ $supplement }}" class="{{ $inputClass }} text-xs text-right">
                                </div>
                            </div>
                            @error('room_options.'.$roomType->id.'.supplement_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Child supplement</label>
                                    <input type="number" min="0" step="0.01" name="room_options[{{ $roomType->id }}][child_supplement_price]" value="{{ $childSupplement }}" class="{{ $inputClass }} text-xs text-right">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Max occupancy</label>
                                    <input type="number" min="1" step="1" name="room_options[{{ $roomType->id }}][max_occupancy]" value="{{ $maxOccupancy }}" class="{{ $inputClass }} text-xs text-right">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Supplement basis</label>
                                    <select name="room_options[{{ $roomType->id }}][supplement_basis]" class="{{ $inputClass }} text-xs">
                                        <option value="per_person" @selected($basis === 'per_person')>Per person (adult x supplement)</option>
                                        <option value="per_room" @selected($basis === 'per_room')>Per room</option>
                                        <option value="per_booking" @selected($basis === 'per_booking')>Flat per booking</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Base occupancy</label>
                                    <input type="number" min="1" max="20" step="1" name="room_options[{{ $roomType->id }}][base_occupancy]" value="{{ $baseOccupancy }}" class="{{ $inputClass }} text-xs text-right">
                                </div>
                            </div>
                            <label class="flex items-center gap-2 text-[11px] font-semibold text-slate-300">
                                <input type="hidden" name="room_options[{{ $roomType->id }}][child_sharing_allowed]" value="0">
                                <input type="checkbox" name="room_options[{{ $roomType->id }}][child_sharing_allowed]" value="1" @checked((bool) $childSharing) class="w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                Children may share this room type
                            </label>
                            <input type="text" name="room_options[{{ $roomType->id }}][occupancy_notes]" value="{{ $occupancyNotes }}" placeholder="Occupancy notes (optional)" class="{{ $inputClass }} text-xs">
                        </div>
                    @endforeach
                </div>
            @endif

            @error('room_options')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
        </div>

        <div class="glass-card p-5 sm:p-6">
            <h3 class="font-serif text-xl text-white">Per-day accommodation</h3>
            <p class="{{ $helpClass }}">Accommodation is assigned day by day in the Itinerary tab. Each assignment references an existing property and an optional room type, so guest pages and bookings always use consistent data.</p>
            <a href="#" @click.prevent="tab = 'itinerary'" class="inline-flex mt-4 px-4 py-2 rounded-xl border border-amber-400/30 text-amber-200 text-[10px] font-black uppercase tracking-wider hover:bg-amber-500/10">Open itinerary builder</a>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MEDIA & SEO --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'media'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Cover image</h3>
                <p class="{{ $helpClass }}">Leave blank to inherit the parent Tour's featured image.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-5">
                <div class="rounded-2xl border border-white/10 bg-[#061812]/60 overflow-hidden">
                    <div class="aspect-[4/3] bg-[#0b2b21] flex items-center justify-center">
                        <template x-if="coverPreview">
                            <img id="package-cover-preview" :src="coverPreview" alt="Package cover preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="! coverPreview">
                            <div id="package-cover-preview" class="text-center px-4">
                                <svg class="w-9 h-9 mx-auto text-amber-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest mt-2">No cover image</p>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="{{ $labelClass }}" for="package-cover-image">Image path or URL</label>
                        <input id="package-cover-image" type="text" name="cover_image" x-model="coverImage" @input="coverPreview = previewUrl(coverImage)" maxlength="2048" placeholder="Choose from the media library or paste a path" class="{{ $inputClass }}">
                        @error('cover_image')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="$dispatch('open-media-picker', { targetId: 'package-cover-image', previewId: 'package-cover-preview' })" class="neo-btn px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider">Choose from media library</button>
                        <button type="button" @click="coverImage = ''; coverPreview = null; document.getElementById('package-cover-image').value = ''" class="px-4 py-2 rounded-xl border border-white/15 text-slate-300 text-[10px] font-bold">Clear</button>
                    </div>
                    <div>
                        <label class="{{ $labelClass }}" for="cover_image_upload">Or upload a new cover</label>
                        <input id="cover_image_upload" type="file" name="cover_image_upload" accept="image/jpeg,image/png,image/webp" class="block w-full text-[11px] text-slate-400 file:mr-3 file:rounded-xl file:border-0 file:bg-amber-500/15 file:px-4 file:py-2 file:text-[10px] file:font-black file:uppercase file:tracking-wider file:text-amber-200">
                        <p class="{{ $helpClass }}">JPG, PNG or WebP. Minimum 400 × 300 px, maximum 5 MB. Uploading replaces the current cover on save.</p>
                        @error('cover_image_upload')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-serif text-xl text-white">Gallery</h3>
                    <p class="{{ $helpClass }}">Leave empty to inherit the parent Tour gallery. The cover image is always shown first.</p>
                </div>
                <a href="{{ route('admin.media.index') }}" target="_blank" class="text-[10px] font-black uppercase tracking-wider text-amber-300 hover:text-amber-200">Open media manager ↗</a>
            </div>

            @error('gallery')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            @error('gallery_uploads.*')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-6 gap-3">
                <template x-for="(image, index) in gallery" :key="image.path + index">
                    <div class="relative aspect-square rounded-xl overflow-hidden border border-white/10 group bg-[#0b2b21]">
                        <img :src="image.url" alt="" class="w-full h-full object-cover">
                        <input type="hidden" :name="'gallery['+index+']'" :value="image.path">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-2">
                            <p class="text-[9px] text-slate-200 truncate" x-text="image.path"></p>
                        </div>
                        <button type="button" @click="gallery.splice(index, 1)" class="absolute top-2 right-2 w-7 h-7 rounded-lg bg-rose-500/90 text-white text-[11px] font-black opacity-0 group-hover:opacity-100 transition-opacity" title="Remove image">✕</button>
                    </div>
                </template>
                <template x-if="gallery.length === 0">
                    <div class="col-span-full rounded-xl border border-dashed border-white/15 p-6 text-center text-[11px] text-slate-500">
                        No gallery images selected.
                    </div>
                </template>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl border border-white/10 bg-[#061812]/60 p-4 space-y-2">
                    <label class="{{ $labelClass }}">Add an image by path</label>
                    <div class="flex items-center gap-2">
                        <input type="text" id="gallery-picker-input" x-model="pendingGalleryPath" placeholder="Image path or URL" class="{{ $inputClass }} text-xs">
                        <button type="button" @click="$dispatch('open-media-picker', { targetId: 'gallery-picker-input' })" class="px-2.5 py-2 rounded-lg bg-white/5 border border-white/10 text-slate-200 text-[10px] font-bold whitespace-nowrap">Library</button>
                        <button type="button" @click="addGalleryFromInput()" class="px-2.5 py-2 rounded-lg bg-amber-500/15 border border-amber-400/25 text-amber-200 text-[10px] font-bold">Add</button>
                    </div>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#061812]/60 p-4 space-y-2">
                    <label class="{{ $labelClass }}" for="gallery_uploads">Upload gallery images</label>
                    <input id="gallery_uploads" type="file" name="gallery_uploads[]" accept="image/jpeg,image/png,image/webp" multiple class="block w-full text-[11px] text-slate-400 file:mr-3 file:rounded-xl file:border-0 file:bg-amber-500/15 file:px-4 file:py-2 file:text-[10px] file:font-black file:uppercase file:tracking-wider file:text-amber-200">
                    <p class="text-[10px] text-slate-500">Multiple files allowed. Minimum 400 × 300 px, maximum 5 MB each.</p>
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Search engine preview</h3>
                <p class="{{ $helpClass }}">Blank SEO fields inherit the parent Tour and then fall back to this package's name and description.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meta_title">Meta title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ $value('meta_title') }}" maxlength="255" placeholder="Search result title" class="{{ $inputClass }}">
                    @error('meta_title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="meta_title"
                        minCount="50"
                        maxCount="60"
                        theme="dark"
                        what="Search engine result title displayed on Google SERPs and browser tab headers."
                        why="Primary ranking signal and headline that attracts travelers to click from search engine results."
                        guidelines="Target 50–60 characters. Include primary keyword, location, duration, and brand."
                        example="7-Day Serengeti & Ngorongoro Luxury Safari | Twina Safaris"
                        mistakes="Avoid exceeding 60 characters or repeating keywords pointlessly."
                    />
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="3" maxlength="500" placeholder="Search result description" class="{{ $inputClass }}">{{ $value('meta_description') }}</textarea>
                    @error('meta_description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="meta_description"
                        minCount="140"
                        maxCount="160"
                        theme="dark"
                        what="A compelling 1–2 sentence snippet shown under your page title in Google search results."
                        why="Encourages searchers to click your link over competitor listings."
                        guidelines="Target 140–160 characters. Provide a clear value proposition and call to action."
                        example="Experience Tanzania's wild heart on a 7-day luxury safari to Serengeti and Ngorongoro. Private 4x4 drives & top lodges. Inquire today!"
                        mistakes="Do not write generic descriptions without mentioning specific destinations."
                    />
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meta_keywords">Meta keywords</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ $value('meta_keywords') }}" maxlength="500" placeholder="serengeti, luxury safari, tanzania" class="{{ $inputClass }}">
                    @error('meta_keywords')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <x-admin.field-guidance
                        targetId="meta_keywords"
                        theme="dark"
                        what="Comma-separated search phrases relevant to the package topic."
                        why="Used internally for search indexing, tag matching, and AI content categorizations."
                        guidelines="Enter 5–10 specific, relevant search phrases. Do not repeat the same keyword endlessly."
                        example="serengeti luxury safari, ngorongoro crater tour, tanzania 7 day safari, private wildlife safari arusha"
                    />
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="video_url">Video URL</label>
                    <input id="video_url" type="text" name="video_url" value="{{ $value('video_url') }}" maxlength="2048" placeholder="https://…" class="{{ $inputClass }}">
                    @error('video_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="map_location">Map location</label>
                    <input id="map_location" type="text" name="map_location" value="{{ $value('map_location') }}" placeholder="e.g. Serengeti National Park, Tanzania" class="{{ $inputClass }}">
                    @error('map_location')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="latitude">Latitude</label>
                    <input id="latitude" type="number" step="0.0000001" min="-90" max="90" name="latitude" value="{{ $value('latitude') }}" class="{{ $inputClass }}">
                    @error('latitude')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="longitude">Longitude</label>
                    <input id="longitude" type="number" step="0.0000001" min="-180" max="180" name="longitude" value="{{ $value('longitude') }}" class="{{ $inputClass }}">
                    @error('longitude')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- ADVANCED SEO --}}
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Advanced SEO</h3>
                <p class="{{ $helpClass }}">Canonical URL, robots indexing, Open Graph social tags, and focus keyword.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="canonical_url">Canonical URL</label>
                    <input id="canonical_url" type="text" name="canonical_url" value="{{ $value('canonical_url') }}" maxlength="255" placeholder="https://twinasafaris.com/tours/slug/packages/..." class="{{ $inputClass }}">
                    @error('canonical_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Leave blank to use the auto-generated canonical URL.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="robots_indexing">Robots Indexing</label>
                    <select id="robots_indexing" name="robots_indexing" class="{{ $inputClass }}">
                        <option value="index, follow" {{ old('robots_indexing', $tourPackage?->robots_indexing ?? 'index, follow') === 'index, follow' ? 'selected' : '' }}>Index, Follow</option>
                        <option value="noindex, follow" {{ old('robots_indexing', $tourPackage?->robots_indexing) === 'noindex, follow' ? 'selected' : '' }}>No Index, Follow</option>
                        <option value="index, nofollow" {{ old('robots_indexing', $tourPackage?->robots_indexing) === 'index, nofollow' ? 'selected' : '' }}>Index, No Follow</option>
                        <option value="noindex, nofollow" {{ old('robots_indexing', $tourPackage?->robots_indexing) === 'noindex, nofollow' ? 'selected' : '' }}>No Index, No Follow</option>
                    </select>
                    @error('robots_indexing')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="og_title">OG Title (Social)</label>
                    <input id="og_title" type="text" name="og_title" value="{{ $value('og_title') }}" maxlength="255" placeholder="Open Graph title" class="{{ $inputClass }}">
                    @error('og_title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Title shown when shared on Facebook, WhatsApp, LinkedIn.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="og_description">OG Description (Social)</label>
                    <textarea id="og_description" name="og_description" rows="2" maxlength="1000" placeholder="Open Graph description" class="{{ $inputClass }}">{{ $value('og_description') }}</textarea>
                    @error('og_description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Description shown when shared on social media.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="og_image">OG Image</label>
                    <input id="og_image" type="text" name="og_image" value="{{ $value('og_image') }}" maxlength="500" placeholder="https://example.com/image.jpg" class="{{ $inputClass }}">
                    @error('og_image')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Image URL shown when the page is shared on social media.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="focus_keyword">Focus Keyword</label>
                    <input id="focus_keyword" type="text" name="focus_keyword" value="{{ $value('focus_keyword') }}" maxlength="255" placeholder="serengeti luxury safari" class="{{ $inputClass }}">
                    @error('focus_keyword')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Primary keyword this page targets.</p>
                </div>
            </div>
        </div>

        {{-- PICKUP & MEETING POINT --}}
        <div class="{{ $sectionClass }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-serif text-xl text-white">Pickup &amp; Meeting Point</h3>
                    <p class="{{ $helpClass }}">Configure the pickup arrangements available for customers booking this package.</p>
                </div>
            </div>

            <div>
                <label class="{{ $labelClass }}">Supported Pickup Options</label>
                <p class="{{ $helpClass }}">Select which pickup arrangements are available. Customers will see only the options you enable.</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="hotel_pickup" {{ in_array('hotel_pickup', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Hotel Pickup</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="airport_pickup" {{ in_array('airport_pickup', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Airport Pickup</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="twina_office" {{ in_array('twina_office', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Twina Safaris Office</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="designated_meeting_point" {{ in_array('designated_meeting_point', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Designated Meeting Point</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="custom_location" {{ in_array('custom_location', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Custom Pickup Location</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-500 hover:bg-amber-50/20 cursor-pointer transition-colors">
                        <input type="checkbox" name="pickup_options[]" value="own_transport" {{ in_array('own_transport', (array) (array) ($tourPackage->pickup_options ?? [])) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-200">Guest Arranges Own Transport</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="default_meeting_point_name">Default Meeting Point Name</label>
                    <input id="default_meeting_point_name" type="text" name="default_meeting_point_name" value="{{ $value('default_meeting_point_name') }}" maxlength="255" placeholder="e.g. Twina Safaris Office — Arusha" class="{{ $inputClass }}">
                    @error('default_meeting_point_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="meeting_point_address">Full Physical Address</label>
                    <textarea id="meeting_point_address" name="meeting_point_address" rows="2" placeholder="e.g. Plot 12, Boma Road, Arusha, Tanzania" class="{{ $inputClass }}">{{ $value('meeting_point_address') }}</textarea>
                    @error('meeting_point_address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="meeting_point_google_maps_url">Google Maps Location Link</label>
                    <input id="meeting_point_google_maps_url" type="text" name="meeting_point_google_maps_url" value="{{ $value('meeting_point_google_maps_url') }}" maxlength="1000" placeholder="https://maps.google.com/?q=..." class="{{ $inputClass }}">
                    @error('meeting_point_google_maps_url')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $labelClass }}" for="meeting_point_latitude">Latitude</label>
                        <input id="meeting_point_latitude" type="text" name="meeting_point_latitude" value="{{ $value('meeting_point_latitude') }}" placeholder="-3.3675" class="{{ $inputClass }}">
                        @error('meeting_point_latitude')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="{{ $labelClass }}" for="meeting_point_longitude">Longitude</label>
                        <input id="meeting_point_longitude" type="text" name="meeting_point_longitude" value="{{ $value('meeting_point_longitude') }}" placeholder="36.6853" class="{{ $inputClass }}">
                        @error('meeting_point_longitude')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="pickup_pricing_type">Pickup Pricing Type</label>
                    <select id="pickup_pricing_type" name="pickup_pricing_type" class="{{ $inputClass }}">
                        <option value="included" {{ old('pickup_pricing_type', $tourPackage?->pickup_pricing_type ?? 'included') === 'included' ? 'selected' : '' }}>Included in tour price</option>
                        <option value="additional_charge" {{ old('pickup_pricing_type', $tourPackage?->pickup_pricing_type ?? 'included') === 'additional_charge' ? 'selected' : '' }}>Additional charge</option>
                        <option value="area_based_free_or_charge" {{ old('pickup_pricing_type', $tourPackage?->pickup_pricing_type ?? 'included') === 'area_based_free_or_charge' ? 'selected' : '' }}>Free within pickup area, extra outside area</option>
                    </select>
                    @error('pickup_pricing_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Do not invent or automatically assume transfer prices.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_fee">Pickup Service Fee</label>
                    <input id="pickup_fee" type="number" step="0.01" name="pickup_fee" value="{{ old('pickup_fee', $tourPackage?->pickup_fee ?? 0) }}" min="0" class="{{ $inputClass }}">
                    @error('pickup_fee')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Additional charge amount (USD). Only applies when not included.</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_area_name">Pickup Operating Area</label>
                    <input id="pickup_area_name" type="text" name="pickup_area_name" value="{{ $value('pickup_area_name') }}" maxlength="255" placeholder="e.g. Arusha City Center" class="{{ $inputClass }}">
                    @error('pickup_area_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    <p class="{{ $helpClass }}">Area within which pickup is free (for area-based pricing).</p>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="pickup_time_info">Pickup Time / Window</label>
                    <input id="pickup_time_info" type="text" name="pickup_time_info" value="{{ $value('pickup_time_info') }}" maxlength="255" placeholder="e.g. 07:00–08:00 AM" class="{{ $inputClass }}">
                    @error('pickup_time_info')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="dropoff_arrangements">Drop-off Arrangements</label>
                    <textarea id="dropoff_arrangements" name="dropoff_arrangements" rows="2" placeholder="Describe where guests are dropped off after the tour." class="{{ $inputClass }}">{{ $value('dropoff_arrangements') }}</textarea>
                    @error('dropoff_arrangements')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="pickup_instructions">Guest Instructions</label>
                    <textarea id="pickup_instructions" name="pickup_instructions" rows="3" placeholder="e.g. Wait in the hotel lobby 10 minutes before pickup time." class="{{ $inputClass }}">{{ $value('pickup_instructions') }}</textarea>
                    @error('pickup_instructions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- PRICING --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'pricing'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Guest pricing</h3>
                <p class="{{ $helpClass }}">This is the price guests pay. The package price overrides the parent Tour price.</p>
            </div>

            @error('selling_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            @error('currency')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div>
                    <label class="{{ $labelClass }}" for="selling_price">Selling price <span class="text-rose-300">*</span></label>
                    <input id="selling_price" type="number" min="0" step="0.01" name="selling_price" value="{{ $value('selling_price') }}" required x-model.number="sellingPrice" class="{{ $inputClass }}">
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="currency">Currency</label>
                    <select id="currency" name="currency" class="{{ $inputClass }}">
                        @foreach(['USD' => 'USD ($)', 'EUR' => 'EUR (€)', 'GBP' => 'GBP (£)', 'TZS' => 'TZS (TSh)'] as $code => $label)
                            <option value="{{ $code }}" @selected(old('currency', $tourPackage?->currency ?? 'USD') === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="deposit_percentage">Deposit percentage</label>
                    <input id="deposit_percentage" type="number" min="1" max="100" step="0.01" name="deposit_percentage" value="{{ $value('deposit_percentage', 30) }}" class="{{ $inputClass }}">
                    @error('deposit_percentage')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="price_basis">Price basis</label>
                    <select id="price_basis" name="price_basis" class="{{ $inputClass }}">
                        @foreach(['per_person' => 'Per person', 'per_group' => 'Per group', 'per_night' => 'Per night', 'per_day' => 'Per day'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('price_basis', $tourPackage?->price_basis ?? 'per_person') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="adult_price">Adult price</label>
                    <input id="adult_price" type="number" min="0" step="0.01" name="adult_price" value="{{ $value('adult_price') }}" class="{{ $inputClass }}">
                    @error('adult_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="child_price">Child price</label>
                    <input id="child_price" type="number" min="0" step="0.01" name="child_price" value="{{ $value('child_price') }}" class="{{ $inputClass }}">
                    @error('child_price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="single_supplement">Single supplement</label>
                    <input id="single_supplement" type="number" min="0" step="0.01" name="single_supplement" value="{{ $value('single_supplement') }}" class="{{ $inputClass }}">
                    @error('single_supplement')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="price_valid_until">Price valid until</label>
                    <input id="price_valid_until" type="date" name="price_valid_until" value="{{ $dateValue }}" class="{{ $inputClass }}">
                    @error('price_valid_until')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="booking_deadline_days">Booking deadline (days before travel)</label>
                    <input id="booking_deadline_days" type="number" min="0" max="365" name="booking_deadline_days" value="{{ $value('booking_deadline_days') }}" class="{{ $inputClass }}">
                    @error('booking_deadline_days')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $labelClass }}" for="price_note">Price note</label>
                    <input id="price_note" type="text" name="price_note" value="{{ $value('price_note') }}" maxlength="255" placeholder="e.g. Price based on two adults sharing" class="{{ $inputClass }}">
                    @error('price_note')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Traveller pricing rules</h3>
                <p class="{{ $helpClass }}">These rules are applied by the booking engine and mirrored in the public calculator. Group discounts use paying travellers only; free infants never increase the group size.</p>
            </div>

            @error('group_discount_tiers')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
            @error('child_age_brackets')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="group_discount_mode">Group discounts</label>
                    <select id="group_discount_mode" name="group_discount_mode" class="{{ $inputClass }}">
                        <option value="inherit" @selected(old('group_discount_mode', $formData['groupDiscountMode']) === 'inherit')>Inherit global setting</option>
                        <option value="enabled" @selected(old('group_discount_mode', $formData['groupDiscountMode']) === 'enabled')>Enabled for this package</option>
                        <option value="disabled" @selected(old('group_discount_mode', $formData['groupDiscountMode']) === 'disabled')>Disabled for this package</option>
                    </select>
                    @error('group_discount_mode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="group_discount_combines_mode">Combine with child pricing</label>
                    <select id="group_discount_combines_mode" name="group_discount_combines_mode" class="{{ $inputClass }}">
                        <option value="inherit" @selected(old('group_discount_combines_mode', $formData['groupDiscountCombinesMode']) === 'inherit')>Inherit global setting</option>
                        <option value="enabled" @selected(old('group_discount_combines_mode', $formData['groupDiscountCombinesMode']) === 'enabled')>Apply to adult and paid child subtotals</option>
                        <option value="disabled" @selected(old('group_discount_combines_mode', $formData['groupDiscountCombinesMode']) === 'disabled')>Apply to the adult subtotal only</option>
                    </select>
                    @error('group_discount_combines_mode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="child_pricing_mode">Child age pricing</label>
                    <select id="child_pricing_mode" name="child_pricing_mode" class="{{ $inputClass }}">
                        <option value="inherit" @selected(old('child_pricing_mode', $formData['childPricingMode']) === 'inherit')>Inherit global setting</option>
                        <option value="enabled" @selected(old('child_pricing_mode', $formData['childPricingMode']) === 'enabled')>Enabled for this package</option>
                        <option value="disabled" @selected(old('child_pricing_mode', $formData['childPricingMode']) === 'disabled')>Disabled for this package</option>
                    </select>
                    @error('child_pricing_mode')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 sm:p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">Group discount tiers</p>
                        <p class="{{ $helpClass }}">Minimum/maximum paying travellers and percentage off. Leave maximum blank for “and above”.</p>
                    </div>
                    <button type="button" @click="addGroupTier()" class="px-3 py-2 rounded-lg border border-amber-400/40 text-amber-200 text-[10px] font-black uppercase tracking-wider hover:bg-amber-500/10">+ Add tier</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(tier, index) in groupTiers" :key="'group-tier-' + index">
                        <div class="grid grid-cols-2 sm:grid-cols-12 gap-2 items-end">
                            <div class="sm:col-span-3">
                                <label class="{{ $labelClass }}">Min travellers</label>
                                <input type="number" min="1" step="1" :name="'group_discount_tiers[' + index + '][min_travelers]'" x-model="tier.min_travelers" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="{{ $labelClass }}">Max travellers</label>
                                <input type="number" min="1" step="1" placeholder="No limit" :name="'group_discount_tiers[' + index + '][max_travelers]'" x-model="tier.max_travelers" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="{{ $labelClass }}">Discount %</label>
                                <input type="number" min="0" max="100" step="0.01" :name="'group_discount_tiers[' + index + '][discount_percent]'" x-model="tier.discount_percent" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-3 pb-0.5">
                                <button type="button" @click="removeGroupTier(index)" class="w-full px-3 py-2.5 rounded-lg border border-rose-400/30 text-rose-300 text-[10px] font-black uppercase tracking-wider hover:bg-rose-500/10">Remove</button>
                            </div>
                        </div>
                    </template>
                    <p x-show="groupTiers.length === 0" x-cloak class="text-[11px] text-amber-200/80">No package tiers: the global tiers or built-in defaults apply when group discounts are enabled.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 sm:p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">Child age brackets</p>
                        <p class="{{ $helpClass }}">Each child is priced by age. Use a fixed USD amount or a percentage of the adult price. Paid children count toward group size; 0% brackets are free and do not.</p>
                    </div>
                    <button type="button" @click="addChildBracket()" class="px-3 py-2 rounded-lg border border-amber-400/40 text-amber-200 text-[10px] font-black uppercase tracking-wider hover:bg-amber-500/10">+ Add bracket</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(bracket, index) in childBrackets" :key="'child-bracket-' + index">
                        <div class="grid grid-cols-2 sm:grid-cols-12 gap-2 items-end">
                            <div class="sm:col-span-2">
                                <label class="{{ $labelClass }}">Min age</label>
                                <input type="number" min="0" max="17" step="1" :name="'child_age_brackets[' + index + '][min_age]'" x-model="bracket.min_age" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="{{ $labelClass }}">Max age</label>
                                <input type="number" min="0" max="17" step="1" :name="'child_age_brackets[' + index + '][max_age]'" x-model="bracket.max_age" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="{{ $labelClass }}">Pricing type</label>
                                <select :name="'child_age_brackets[' + index + '][pricing_type]'" x-model="bracket.pricing_type" class="{{ $inputClass }}">
                                    <option value="fixed">Fixed amount</option>
                                    <option value="percentage">% of adult price</option>
                                </select>
                            </div>
                            <div class="sm:col-span-3">
                                <label class="{{ $labelClass }}">Value</label>
                                <input type="number" min="0" step="0.01" :name="'child_age_brackets[' + index + '][value]'" x-model="bracket.value" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-2 pb-0.5">
                                <button type="button" @click="removeChildBracket(index)" class="w-full px-2 py-2.5 rounded-lg border border-rose-400/30 text-rose-300 text-[10px] font-black uppercase tracking-wider hover:bg-rose-500/10">Remove</button>
                            </div>
                        </div>
                    </template>
                    <p x-show="childBrackets.length === 0" x-cloak class="text-[11px] text-amber-200/80">No age brackets. If child pricing is enabled (here or globally), checkout will ask the guest to contact an administrator until brackets are added.</p>
                </div>
            </div>
        </div>

        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Policies</h3>
                <p class="{{ $helpClass }}">Leave blank to inherit content from the parent Tour where available.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label class="{{ $labelClass }}" for="cancellation_policy">Cancellation policy</label>
                    <textarea id="cancellation_policy" name="cancellation_policy" rows="4" class="{{ $inputClass }}">{{ $value('cancellation_policy') }}</textarea>
                    @error('cancellation_policy')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="refund_policy">Refund policy</label>
                    <textarea id="refund_policy" name="refund_policy" rows="4" class="{{ $inputClass }}" placeholder="Leave blank until the final owner-approved wording is supplied.">{{ $value('refund_policy') }}</textarea>
                    @error('refund_policy')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="{{ $labelClass }}" for="payment_terms">Payment terms</label>
                    <textarea id="payment_terms" name="payment_terms" rows="4" class="{{ $inputClass }}">{{ $value('payment_terms') }}</textarea>
                    @error('payment_terms')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="{{ $labelClass }}" for="terms_conditions">Terms and conditions</label>
                    <textarea id="terms_conditions" name="terms_conditions" rows="4" class="{{ $inputClass }}">{{ $value('terms_conditions') }}</textarea>
                    @error('terms_conditions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-rose-400/20 bg-[#1b0d11]/70 p-5 sm:p-6 space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.25em] text-rose-300/80 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Private admin costing
                    </p>
                    <h3 class="font-serif text-xl text-white mt-1">Costs and profit margin</h3>
                    <p class="text-[11px] text-slate-400 mt-1">These values are never exposed to guests, public pages, APIs or serialized package data.</p>
                </div>
                <div class="text-left lg:text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total cost</p>
                    <p class="font-serif text-2xl font-bold text-rose-300" x-text="'$' + totalCost.toFixed(2)"></p>
                    <p class="text-[10px] font-bold text-emerald-300 mt-1" x-text="'Profit ' + '$' + expectedProfit.toFixed(2) + ' (' + marginPercent + '%)'"></p>
                </div>
            </div>

            @error('internal_notes')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach([
                    'supplier_hotel_cost' => 'Supplier hotel cost',
                    'park_fees_cost' => 'Park fees',
                    'transport_cost' => 'Transport',
                    'guide_cost' => 'Guide cost',
                    'meals_cost' => 'Meals',
                    'transfers_cost' => 'Transfers',
                    'other_costs' => 'Other costs',
                ] as $costField => $costLabel)
                    <div>
                        <label class="{{ $labelClass }}" for="{{ $costField }}">{{ $costLabel }}</label>
                        <input id="{{ $costField }}" type="number" min="0" step="0.01" name="{{ $costField }}" value="{{ $value($costField, 0) }}" x-model.number="{{ $costField === 'supplier_hotel_cost' ? 'hotelCost' : ($costField === 'park_fees_cost' ? 'parkCost' : ($costField === 'transport_cost' ? 'transportCost' : ($costField === 'guide_cost' ? 'guideCost' : ($costField === 'meals_cost' ? 'mealsCost' : ($costField === 'transfers_cost' ? 'transfersCost' : 'otherCost'))))) }}" class="{{ $inputClass }} text-right">
                        @error($costField)<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>

            <div>
                <label class="{{ $labelClass }}" for="internal_notes">Internal notes</label>
                <textarea id="internal_notes" name="internal_notes" rows="3" placeholder="Operational or commercial notes for administrators only" class="{{ $inputClass }}">{{ $value('internal_notes') }}</textarea>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- TRANSLATIONS --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'translations'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Optional translations</h3>
                <p class="{{ $helpClass }}">English is the required master language. Add any supported language below; empty fields automatically fall back to English. Only complete translations are advertised to guests.</p>
            </div>

            @if(count($translationLocales) === 0)
                <div class="rounded-xl border border-amber-400/20 bg-amber-500/5 p-4 text-[11px] text-amber-200">
                    No optional translation languages are configured. Add locales to <code class="font-mono">config/app.php → content_locales</code> to expose translation tabs.
                </div>
            @else
                <div x-data="{ locale: @js($firstTranslationLocale) }" class="space-y-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach($translationLocales as $locale => $label)
                            <button type="button" @click="locale = '{{ $locale }}'"
                                    :class="locale === '{{ $locale }}' ? 'bg-amber-500/20 text-amber-200 border-amber-400/40' : 'text-slate-400 border-white/10 hover:text-white'"
                                    class="px-3 py-1.5 rounded-lg border text-[10px] font-black uppercase tracking-wider">{{ $label }}</button>
                        @endforeach
                    </div>

                    @foreach($translationLocales as $locale => $label)
                        <div x-show="locale === '{{ $locale }}'" x-cloak class="rounded-2xl border border-white/10 bg-[#061812]/50 p-4 sm:p-5 space-y-4">
                            <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3">
                                <div>
                                    <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }} translation</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Optional. Blank fields fall back to the English master content.</p>
                                </div>
                                <span class="text-[10px] font-mono text-slate-500 uppercase">{{ $locale }}</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="{{ $labelClass }}">Package name ({{ $label }})</label>
                                    <input type="text" :name="'translations[{{ $locale }}][name]'" x-model="translations['{{ $locale }}'].name" maxlength="255" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Tagline ({{ $label }})</label>
                                    <input type="text" :name="'translations[{{ $locale }}][tagline]'" x-model="translations['{{ $locale }}'].tagline" maxlength="255" class="{{ $inputClass }}">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="{{ $labelClass }}">Short description ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][short_description]'" x-model="translations['{{ $locale }}'].short_description" rows="2" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="{{ $labelClass }}">Full description ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][description]'" x-model="translations['{{ $locale }}'].description" rows="4" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Highlights ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][highlights]'" x-model="translations['{{ $locale }}'].highlights" rows="3" placeholder="One per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Inclusions ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][inclusions]'" x-model="translations['{{ $locale }}'].inclusions" rows="3" placeholder="One per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Exclusions ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][exclusions]'" x-model="translations['{{ $locale }}'].exclusions" rows="3" placeholder="One per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">What to bring ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][what_to_bring]'" x-model="translations['{{ $locale }}'].what_to_bring" rows="3" placeholder="One per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Important information ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][good_to_know]'" x-model="translations['{{ $locale }}'].good_to_know" rows="3" placeholder="One per line" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Route summary ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][route_summary]'" x-model="translations['{{ $locale }}'].route_summary" rows="3" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Accommodation summary ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][accommodation_summary]'" x-model="translations['{{ $locale }}'].accommodation_summary" rows="3" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Price note ({{ $label }})</label>
                                    <input type="text" :name="'translations[{{ $locale }}][price_note]'" x-model="translations['{{ $locale }}'].price_note" maxlength="255" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Meta title ({{ $label }})</label>
                                    <input type="text" :name="'translations[{{ $locale }}][meta_title]'" x-model="translations['{{ $locale }}'].meta_title" maxlength="255" class="{{ $inputClass }}">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="{{ $labelClass }}">Meta description ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][meta_description]'" x-model="translations['{{ $locale }}'].meta_description" rows="2" maxlength="500" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Meta keywords ({{ $label }})</label>
                                    <input type="text" :name="'translations[{{ $locale }}][meta_keywords]'" x-model="translations['{{ $locale }}'].meta_keywords" maxlength="500" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Cancellation policy ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][cancellation_policy]'" x-model="translations['{{ $locale }}'].cancellation_policy" rows="2" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div>
                                    <label class="{{ $labelClass }}">Payment terms ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][payment_terms]'" x-model="translations['{{ $locale }}'].payment_terms" rows="2" class="{{ $inputClass }}"></textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="{{ $labelClass }}">Terms and conditions ({{ $label }})</label>
                                    <textarea :name="'translations[{{ $locale }}][terms_conditions]'" x-model="translations['{{ $locale }}'].terms_conditions" rows="3" class="{{ $inputClass }}"></textarea>
                                </div>
                            </div>

                            <div class="rounded-xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">FAQs ({{ $label }})</p>
                                    <button type="button" @click="translations['{{ $locale }}'].faqs.push({ question: '', answer: '' })" class="neo-btn px-3 py-1.5 rounded-lg text-[10px] font-bold">+ Add FAQ</button>
                                </div>
                                <template x-for="(faq, faqIndex) in translations['{{ $locale }}'].faqs" :key="'{{ $locale }}-faq-'+faqIndex">
                                    <div class="rounded-xl border border-white/10 bg-[#061812] p-3 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-500" x-text="'FAQ ' + (faqIndex + 1)"></span>
                                            <button type="button" @click="translations['{{ $locale }}'].faqs.splice(faqIndex, 1)" class="text-rose-300 text-[10px] font-bold">Remove</button>
                                        </div>
                                        <input type="text" :name="'translations[{{ $locale }}][faqs]['+faqIndex+'][question]'" x-model="faq.question" maxlength="500" placeholder="Question" class="{{ $inputClass }}">
                                        <textarea :name="'translations[{{ $locale }}][faqs]['+faqIndex+'][answer]'" x-model="faq.answer" rows="2" placeholder="Answer" class="{{ $inputClass }}"></textarea>
                                    </div>
                                </template>
                                <template x-if="translations['{{ $locale }}'].faqs.length === 0">
                                    <p class="text-[10px] text-slate-500 italic">No translated FAQs.</p>
                                </template>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- DEPARTURES --}}
    <div x-show="tab === 'departures'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <h3 class="font-serif text-xl text-white">Fixed departures</h3>
            <p class="{{ $helpClass }}">Manage fixed departure dates, capacity and availability for this package.</p>
            @php
                $departureRows = old('departures', $tourPackage?->departures?->map(fn ($departure) => [
                    'id' => $departure->id,
                    'start_date' => $departure->start_date?->format('Y-m-d'),
                    'end_date' => $departure->end_date?->format('Y-m-d'),
                    'capacity' => $departure->capacity,
                    'is_active' => $departure->is_active,
                    'internal_notes' => $departure->internal_notes,
                ])->all() ?? []);
                if ($departureRows === []) {
                    $departureRows = [0 => ['start_date' => '', 'end_date' => '', 'capacity' => '', 'is_active' => true, 'internal_notes' => '']];
                }
            @endphp
            @foreach($departureRows as $index => $departure)
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 border border-white/10 rounded-xl p-4">
                    <input type="hidden" name="departures[{{ $index }}][id]" value="{{ $departure['id'] ?? '' }}">
                    <div>
                        <label class="{{ $labelClass }}">Start date</label>
                        <input type="date" name="departures[{{ $index }}][start_date]" value="{{ $departure['start_date'] ?? '' }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">End date</label>
                        <input type="date" name="departures[{{ $index }}][end_date]" value="{{ $departure['end_date'] ?? '' }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Capacity</label>
                        <input type="number" min="1" name="departures[{{ $index }}][capacity]" value="{{ $departure['capacity'] ?? '' }}" placeholder="20" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Active</label>
                        <input type="checkbox" name="departures[{{ $index }}][is_active]" value="1" @checked($departure['is_active'] ?? true) class="w-4 h-4">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Notes</label>
                        <input type="text" name="departures[{{ $index }}][internal_notes]" value="{{ $departure['internal_notes'] ?? '' }}" class="{{ $inputClass }}">
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PUBLISHING --}}
    {{-- ================================================================ --}}
    <div x-show="tab === 'publishing'" x-cloak class="space-y-6">
        <div class="{{ $sectionClass }}">
            <div>
                <h3 class="font-serif text-xl text-white">Visibility and ordering</h3>
                <p class="{{ $helpClass }}">Drafts are never visible to guests. Publishing also enables the package.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <label class="flex items-start gap-3 rounded-2xl border border-white/10 bg-[#061812]/60 p-4 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tourPackage?->is_active ?? true)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-emerald-500 focus:ring-emerald-400">
                    <span>
                        <span class="block text-sm font-bold text-white">Enabled</span>
                        <span class="block text-[11px] text-slate-400 mt-0.5">Turn off to hide the package without deleting its content or losing its draft state.</span>
                    </span>
                </label>

                <label class="flex items-start gap-3 rounded-2xl border border-white/10 bg-[#061812]/60 p-4 cursor-pointer">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tourPackage?->is_featured ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                    <span>
                        <span class="block text-sm font-bold text-white">Featured package</span>
                        <span class="block text-[11px] text-slate-400 mt-0.5">Highlights this package in featured listings once it is published.</span>
                    </span>
                </label>

                <div>
                    <label class="{{ $labelClass }}" for="sort_order">Display order</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ $value('sort_order', 0) }}" class="{{ $inputClass }}">
                    <p class="{{ $helpClass }}">Lower numbers appear first within the same parent.</p>
                    @error('sort_order')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Current state</p>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $tourPackage?->is_published ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/10 text-slate-300 border border-slate-400/20' }}">{{ $tourPackage?->is_published ? 'Published' : 'Draft' }}</span>
                        @if($tourPackage?->published_at)
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-white/5 text-slate-300 border border-white/10">First published {{ $tourPackage->published_at->format('M j, Y') }}</span>
                        @endif
                    </div>
                </div>
            </div>

            @if($isEdit)
                <div class="rounded-2xl border border-amber-400/20 bg-amber-500/5 p-4">
                    <p class="text-[11px] font-bold text-amber-200">Preview before publishing</p>
                    <p class="text-[11px] text-slate-400 mt-1">Open the admin preview to review this package in every available language before it goes live.</p>
                    <a href="{{ route('admin.tour-packages.preview', $tourPackage) }}" target="_blank" class="inline-flex mt-3 px-4 py-2 rounded-xl border border-amber-400/30 text-amber-200 text-[10px] font-black uppercase tracking-wider hover:bg-amber-500/10">Open preview</a>
                </div>
            @endif
        </div>
    </div>

    {{-- Back / Next navigation --}}
    <div class="flex items-center justify-between pt-2">
        <button type="button" @click="prevTab()"
                :class="tabIndex === 0 ? 'opacity-30 pointer-events-none' : 'hover:text-white hover:border-amber-400/50'"
                class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 text-[10px] font-black uppercase tracking-wider transition-all">
            &larr; Back
        </button>
        <span class="text-[11px] text-slate-500 font-medium" x-text="tabLabel"></span>
        <button type="button" @click="nextTab()"
                :class="tabIndex === tabKeys.length - 1 ? 'opacity-30 pointer-events-none' : 'hover:bg-amber-500/20'"
                class="px-4 py-2.5 rounded-xl border border-amber-400/35 bg-amber-500/10 text-amber-200 text-[10px] font-black uppercase tracking-wider transition-all">
            Next &rarr;
        </button>
    </div>

    </div>{{-- /main-content --}}
    </div>{{-- /flex-container --}}

    {{-- Sticky save bar --}}
    <div class="sticky bottom-4 z-20">
        <div class="glass-panel rounded-2xl px-4 sm:px-6 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="text-[11px] text-slate-400">
                <p class="font-bold text-slate-200">{{ $isEdit ? 'Editing: '.$tourPackage->name : 'New package' }}</p>
                <p>Save as Draft keeps the package hidden from guests. Save and Publish makes it live.</p>
                <p class="mt-0.5 text-amber-200/70">If the form is returned with errors, entered text is kept, but selected images must be chosen again (browsers cannot restore file inputs).</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="save_action" id="package_save_action" value="draft">
                <a href="{{ route('admin.tour-packages.index') }}" class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white text-[10px] font-black uppercase tracking-wider">Cancel</a>
                <button type="submit" name="save_action" value="draft" @click="document.getElementById('package_save_action').value = 'draft'" class="px-4 py-2.5 rounded-xl border border-amber-400/35 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20 text-[10px] font-black uppercase tracking-wider">Save as Draft</button>
                <button type="submit" name="save_action" value="publish" @click="document.getElementById('package_save_action').value = 'publish'; validatePublish($event);" class="btn-gold px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">Save and Publish</button>
            </div>
        </div>
    </div>
</form>

@push('admin-scripts')
<script>
function packageEditor(config) {
    const blankDayTranslation = () => ({
        title: '',
        description: '',
        destination: '',
        activities: '',
        optional_activities: '',
        meal_plan: '',
        accommodation_notes: '',
    });

    const blankTranslations = () => {
        const rows = {};
        (config.localeKeys || []).forEach((locale) => {
            rows[locale] = blankDayTranslation();
        });
        return rows;
    };

    const blankPackageTranslation = () => ({
        name: '', tagline: '', short_description: '', description: '',
        accommodation_summary: '', route_summary: '', highlights: '',
        inclusions: '', exclusions: '', what_to_bring: '', good_to_know: '',
        faqs: [], meta_title: '', meta_description: '', meta_keywords: '',
        price_note: '', cancellation_policy: '', payment_terms: '', terms_conditions: '',
    });

    return {
        tab: config.tab || 'overview',
        itineraryDays: config.days || [],
        translations: config.translations || {},
        faqs: config.faqs || [],
        gallery: config.gallery || [],
        coverImage: config.coverImage || '',
        coverPreview: config.coverPreview || null,
        pendingGalleryPath: '',
        translationLocaleKeys: config.localeKeys || [],
        firstLocale: config.firstLocale || 'en',
        sellingPrice: {{ (float) old('selling_price', $tourPackage?->selling_price ?? 0) }},
        hotelCost: {{ (float) old('supplier_hotel_cost', $tourPackage?->supplier_hotel_cost ?? 0) }},
        parkCost: {{ (float) old('park_fees_cost', $tourPackage?->park_fees_cost ?? 0) }},
        transportCost: {{ (float) old('transport_cost', $tourPackage?->transport_cost ?? 0) }},
        guideCost: {{ (float) old('guide_cost', $tourPackage?->guide_cost ?? 0) }},
        mealsCost: {{ (float) old('meals_cost', $tourPackage?->meals_cost ?? 0) }},
        transfersCost: {{ (float) old('transfers_cost', $tourPackage?->transfers_cost ?? 0) }},
        otherCost: {{ (float) old('other_costs', $tourPackage?->other_costs ?? 0) }},
        groupDiscountMode: @js($formData['groupDiscountMode']),
        groupDiscountCombinesMode: @js($formData['groupDiscountCombinesMode']),
        childPricingMode: @js($formData['childPricingMode']),
        groupTiers: @js($formData['groupTiers']),
        childBrackets: @js($formData['childBrackets']),

        addGroupTier() {
            this.groupTiers.push({ min_travelers: '', max_travelers: '', discount_percent: '' });
        },
        removeGroupTier(index) {
            this.groupTiers.splice(index, 1);
        },
        addChildBracket() {
            this.childBrackets.push({ min_age: '', max_age: '', pricing_type: 'fixed', value: '' });
        },
        removeChildBracket(index) {
            this.childBrackets.splice(index, 1);
        },

        init() {
            this.itineraryDays.forEach((day) => {
                day.pendingGalleryPath = day.pendingGalleryPath || '';
                day.mealsText = day.mealsText || (Array.isArray(day.meals) ? day.meals.join(', ') : (day.meals || ''));
                day.gallery_images = day.gallery_images || [];
                day.translations = day.translations || blankTranslations();
                this.translationLocaleKeys.forEach((locale) => {
                    if (! day.translations[locale]) {
                        day.translations[locale] = blankDayTranslation();
                    }
                });
            });

            this.translationLocaleKeys.forEach((locale) => {
                if (! this.translations[locale]) {
                    this.translations[locale] = blankPackageTranslation();
                }
                if (! Array.isArray(this.translations[locale].faqs)) {
                    this.translations[locale].faqs = [];
                }
            });

            // Check filled state of each tab for progress bar and indicators
            this.$nextTick(() => {
                this.checkFilledTabs();
                this.$el.addEventListener('input', () => this.checkFilledTabs());
                this.$el.addEventListener('change', () => this.checkFilledTabs());
            });
        },

        get totalCost() {
            return Number(this.hotelCost || 0) + Number(this.parkCost || 0) + Number(this.transportCost || 0)
                + Number(this.guideCost || 0) + Number(this.mealsCost || 0) + Number(this.transfersCost || 0)
                + Number(this.otherCost || 0);
        },

        get expectedProfit() {
            return Number(this.sellingPrice || 0) - this.totalCost;
        },

        get marginPercent() {
            return this.sellingPrice > 0 ? ((this.expectedProfit / this.sellingPrice) * 100).toFixed(1) : '0.0';
        },

        previewUrl(path) {
            path = (path || '').trim();
            if (! path) return null;
            if (/^(https?:)?\/\//i.test(path) || path.startsWith('/')) return path;
            if (path.startsWith('storage/')) return '/' + path;
            return '/storage/' + path;
        },

        addDay() {
            const translations = {};
            this.translationLocaleKeys.forEach((locale) => {
                translations[locale] = blankDayTranslation();
            });

            this.itineraryDays.push({
                uid: 'day-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7),
                id: null,
                title: '',
                description: '',
                destination: '',
                start_point: '',
                end_point: '',
                route: '',
                activities: '',
                optional_activities: '',
                driving_time: '',
                accommodation_id: '',
                room_type_id: '',
                accommodation_notes: '',
                meals: [],
                mealsText: '',
                meal_plan: '',
                cover_image: '',
                cover_preview: null,
                gallery_images: [],
                pendingGalleryPath: '',
                is_overnight: true,
                internal_notes: '',
                translations,
            });
        },

        removeDay(index) {
            this.itineraryDays.splice(index, 1);
        },

        moveDay(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.itineraryDays.length) return;
            const rows = this.itineraryDays;
            const moved = rows.splice(index, 1)[0];
            rows.splice(target, 0, moved);
        },

        addGalleryFromInput() {
            const path = (this.pendingGalleryPath || '').trim();
            if (! path) return;
            if (! this.gallery.some((image) => image.path === path)) {
                this.gallery.push({ path, url: this.previewUrl(path) });
            }
            this.pendingGalleryPath = '';
            const input = document.getElementById('gallery-picker-input');
            if (input) input.value = '';
        },

        addDayGallery(index) {
            const day = this.itineraryDays[index];
            const path = (day.pendingGalleryPath || '').trim();
            if (! path) return;
            if (! day.gallery_images.some((image) => image.path === path)) {
                day.gallery_images.push({ path, url: this.previewUrl(path) });
            }
            day.pendingGalleryPath = '';
        },

        // -- Section navigation, progress bar, filled indicators --

        tabKeys: config.tabKeys || [],
        tabLabels: config.tabLabels || [],
        filledTabs: {},

        get tabIndex() {
            return this.tabKeys.indexOf(this.tab);
        },

        get tabLabel() {
            const i = this.tabIndex;
            return i >= 0 ? (this.tabLabels[i] || '') : '';
        },

        prevTab() {
            const i = this.tabIndex;
            if (i > 0) this.tab = this.tabKeys[i - 1];
        },

        nextTab() {
            const i = this.tabIndex;
            if (i < this.tabKeys.length - 1) this.tab = this.tabKeys[i + 1];
        },

        get progressPercent() {
            const filled = Object.values(this.filledTabs).filter(v => v).length;
            const total = this.tabKeys.length;
            return total > 0 ? Math.round((filled / total) * 100) : 0;
        },

        checkFilledTabs() {
            const result = {};
            this.tabKeys.forEach(k => { result[k] = false; });
            const form = this.$el;
            if (!form) return;
            const panels = form.querySelectorAll('[x-show^="tab ==="]');
            panels.forEach(panel => {
                const m = panel.getAttribute('x-show').match(/tab === \'([^\']+)\'/);
                if (!m) return;
                const key = m[1];
                const inputs = panel.querySelectorAll('input:not([type="hidden"]):not([type="file"]):not([type="button"]):not([type="submit"]), select, textarea');
                result[key] = Array.from(inputs).some(el => el.value && el.value.trim() !== '');
            });
            this.filledTabs = result;
        },

        validatePublish(event) {
            const form = this.$el;
            const panels = form.querySelectorAll('[x-show^="tab ==="]');
            for (const panel of panels) {
                const m = panel.getAttribute('x-show').match(/tab === \'([^\']+)\'/);
                if (!m) continue;
                const tabKey = m[1];
                const requiredFields = panel.querySelectorAll('input[required], select[required], textarea[required]');
                for (const field of requiredFields) {
                    if (!field.value || field.value.trim() === '') {
                        event.preventDefault();
                        this.tab = tabKey;
                        this.$nextTick(() => {
                            field.focus();
                            field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        });
                        const warning = document.getElementById('package-upload-warning');
                        if (warning) {
                            const label = (field.labels && field.labels[0]) ? field.labels[0].textContent.replace(/[*\s]/g, ' ').trim() : field.name;
                            warning.textContent = 'Cannot publish: "' + label + '" is required. Please complete it before publishing.';
                            warning.classList.remove('hidden');
                            warning.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        return false;
                    }
                }
            }
            return true;
        },
    };
}
</script>
<script>
(function () {
    var form = document.getElementById('tour-package-form');
    if (! form) return;

    var postMaxBytes = @js($postMaxBytes);
    var maxFileUploads = @js($maxFileUploads);

    form.addEventListener('submit', function (event) {
        // Prevent accidental double submission.
        if (form.dataset.submitted === '1') {
            event.preventDefault();
            return;
        }

        // Guard the server post size: an oversized upload otherwise fails
        // silently (empty request) and the whole form appears lost.
        var totalBytes = 0;
        var fileCount = 0;
        form.querySelectorAll('input[type="file"]').forEach(function (input) {
            Array.from(input.files || []).forEach(function (file) {
                totalBytes += file.size;
                fileCount += 1;
            });
        });

        if (maxFileUploads > 0 && fileCount > maxFileUploads) {
            var countWarning = document.getElementById('package-upload-warning');
            if (countWarning) {
                countWarning.textContent = 'You selected ' + fileCount + ' images, but the server accepts at most '
                    + maxFileUploads + ' files in one submission (any beyond that would be silently dropped). '
                    + 'Remove ' + (fileCount - maxFileUploads) + ' image(s) and try again — nothing has been submitted yet.';
                countWarning.classList.remove('hidden');
                countWarning.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            event.preventDefault();
            return;
        }

        if (postMaxBytes > 0 && totalBytes + 1048576 > postMaxBytes) {
            var warning = document.getElementById('package-upload-warning');
            if (warning) {
                warning.textContent = 'Your selected images total about '
                    + (totalBytes / 1048576).toFixed(1) + ' MB, which exceeds the server limit of about '
                    + (postMaxBytes / 1048576).toFixed(1) + ' MB. Remove some images and try again — nothing has been submitted yet.';
                warning.classList.remove('hidden');
                warning.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            event.preventDefault();
            return;
        }

        var warningBox = document.getElementById('package-upload-warning');
        if (warningBox) warningBox.classList.add('hidden');

        form.dataset.submitted = '1';

        // Drop empty fields so large forms stay below the server input-var
        // limit (blank optionals are treated as absent by the server).
        form.querySelectorAll('input, select, textarea').forEach(function (el) {
            if (! el.name || el.disabled) return;
            if (el.type === 'checkbox' || el.type === 'radio' || el.type === 'file') return;
            // An emptied image path means "clear it" and must still submit.
            if (el.name === 'cover_image' || el.name.endsWith('[cover_image]')) return;
            if (typeof el.value === 'string' && el.value.trim() === '') {
                el.disabled = true;
            }
        });

        // Loading state + disabled save buttons (restored automatically on
        // the next page load if validation returns the form with errors).
        form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
            btn.disabled = true;
            btn.dataset.label = btn.textContent.trim();
            btn.textContent = 'Saving…';
            btn.classList.add('opacity-60', 'pointer-events-none');
        });
    });
})();
</script>
@endpush
