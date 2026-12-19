@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
    $isEdit = $tour ?? false;
    $existingTranslations = $existingTranslations ?? ($tour?->translations ?? collect());
    $tourTypes = [
        'safari_tours' => 'Safari Tours',
        'kilimanjaro_trekking' => 'Kilimanjaro Trekking',
        'zanzibar_holidays' => 'Zanzibar Holidays',
        'luxury_safaris' => 'Luxury Safaris',
        'family_safaris' => 'Family Safaris',
        'honeymoon_safaris' => 'Honeymoon Safaris',
        'day_trips' => 'Day Trips',
        'group_tours' => 'Group Tours',
        'safari' => 'Safari',
    ];
    $difficultyOptions = ['easy' => 'Easy', 'moderate' => 'Moderate', 'challenging' => 'Challenging', 'strenuous' => 'Strenuous'];
    $fitnessLevels = ['low' => 'Low', 'moderate' => 'Moderate', 'high' => 'High', 'very_high' => 'Very High'];
    $priceBasisOptions = ['base_price' => 'Base Price', 'double_room' => 'Double Room', 'single_room' => 'Single Room', 'shared_room' => 'Shared Room'];
    $departureTypes = ['every_day' => 'Every Day', 'fixed_dates' => 'Fixed Dates', 'on_request' => 'On Request'];
    $currencies = ['USD' => 'USD', 'TZS' => 'TZS', 'EUR' => 'EUR', 'GBP' => 'GBP'];
    $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $activityCategories = \App\Models\Activity::getCategories();

    $value = fn (string $field, mixed $default = null) => old($field, $tour?->{$field} ?? $default);
    $valueArray = fn (string $field, mixed $default = []) => old($field, $tour?->{$field} ?? $default);

    $listText = function (string $field) use ($tour) {
        $value = old($field, $tour?->{$field});
        if (is_array($value)) {
            return implode("\n", array_filter(array_map(
                fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                $value,
            ), fn ($item) => $item !== ''));
        }
        return (string) ($value ?? '');
    };

    $inputClass = 'w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400/40';
    $labelClass = 'block text-[10px] font-black uppercase tracking-widest text-amber-300/80 mb-1.5';
    $helpClass = 'mt-1.5 text-[11px] leading-snug text-slate-400';
    $sectionClass = 'glass-card p-5 sm:p-6 space-y-5';
    $errorClass = 'mt-1.5 text-[11px] font-semibold text-rose-300';

    $tabs = [
        'basic' => ['label' => 'Basic Info', 'icon' => '📋'],
        'pricing' => ['label' => 'Pricing', 'icon' => '💰'],
        'destination' => ['label' => 'Destination', 'icon' => '🗺️'],
        'duration' => ['label' => 'Duration', 'icon' => '📅'],
        'experience' => ['label' => 'Experience', 'icon' => '⭐'],
        'itinerary' => ['label' => 'Itinerary', 'icon' => '📝'],
        'route-map' => ['label' => 'Route Map', 'icon' => '📍'],
        'pickup' => ['label' => 'Meeting Point & Pickup', 'icon' => '📍'],
        'inclusions' => ['label' => 'Inclusions/Exclusions', 'icon' => '✅'],
        'extras' => ['label' => 'Optional Extras', 'icon' => '➕'],
        'accommodations' => ['label' => 'Accommodation Tiers', 'icon' => '🏨'],
        'faqs' => ['label' => 'FAQs', 'icon' => '❓'],
        'media' => ['label' => 'Media', 'icon' => '🖼️'],
        'availability' => ['label' => 'Availability', 'icon' => '📆'],
        'marketing' => ['label' => 'Marketing', 'icon' => '🎯'],
        'translations' => ['label' => 'Translations', 'icon' => '🌍'],
        'seo' => ['label' => 'SEO', 'icon' => '🔍'],
        'logistics' => ['label' => 'Logistics', 'icon' => '📦'],
    ];

    $tabErrorPrefixes = [
        'basic' => ['title', 'slug', 'category_id', 'tour_type', 'short_description', 'description', 'tour_type_enum'],
        'pricing' => ['price', 'price_basis', 'child_price', 'child_discount_percent', 'deposit_required_percent', 'currency', 'group_discount'],
        'destination' => ['destination_id', 'destinations', 'region', 'country', 'starts_in', 'ends_in'],
        'duration' => ['duration_days', 'duration_nights', 'nights', 'group_size_min', 'group_size_max'],
        'experience' => ['difficulty_level', 'difficulty', 'fitness_level', 'accommodation_type', 'min_age', 'max_age', 'languages_offered', 'activities', 'best_time_to_go'],
        'itinerary' => ['itinerary'],
        'route-map' => ['map_location', 'route_stops'],
        'pickup' => ['meeting_point', 'pickup', 'default_meeting_point_name', 'meeting_point_address', 'meeting_point_latitude', 'meeting_point_longitude', 'meeting_point_google_maps_url', 'pickup_options', 'pickup_pricing_type', 'pickup_fee', 'pickup_area_name', 'pickup_time_info', 'dropoff_arrangements', 'pickup_instructions'],
        'inclusions' => ['inclusions', 'exclusions', 'what_to_bring', 'good_to_know'],
        'extras' => ['extras'],
        'accommodations' => ['accommodation_options'],
        'faqs' => ['faqs'],
        'media' => ['featured_image', 'gallery', 'video_url'],
        'availability' => ['departure_type', 'spots_per_departure', 'available_from', 'available_until', 'dates_not_available'],
        'marketing' => ['category_label', 'feature_on_home', 'promo_line', 'rating', 'number_of_reviews', 'customer_quote', 'customer_quote_author', 'is_published', 'is_featured', 'is_bestseller', 'is_new', 'limited_offer'],
        'translations' => ['translations'],
        'seo' => ['seo_title', 'seo_description', 'seo_focus_keyword', 'seo_secondary_keywords', 'seo_slug', 'seo_canonical_url', 'seo_featured_image', 'seo_image_alt_text', 'og_title', 'og_description', 'og_image', 'twitter_title', 'twitter_description', 'twitter_image', 'robots_indexing', 'canonical_mode', 'sitemap_included', 'schema_product', 'schema_offer', 'schema_tourist_trip', 'schema_breadcrumb', 'schema_faq', 'schema_organization', 'seo_translations'],
        'logistics' => ['what_to_pack', 'visa_and_health', 'cancellation_policy', 'payment_terms', 'emergency_contact', 'operator', 'internal_notes', 'assigned_guide', 'refund_policy'],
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

    $initialTab = old('_tab', 'basic');
    if ($errors->any()) {
        foreach (array_keys($tabs) as $tabKey) {
            if (($tabErrorCounts[$tabKey] ?? 0) > 0) {
                $initialTab = $tabKey;
                break;
            }
        }
    }
@endphp

<form id="tour-form" method="POST" action="{{ $action }}" enctype="multipart/form-data" x-data="tourEditor(@js([
    'tab' => $initialTab,
    'tabKeys' => array_keys($tabs),
    'itinerary' => $valueArray('itinerary'),
    'routeStops' => $valueArray('route_stops'),
    'extras' => $valueArray('extras'),
    'accommodationOptions' => $valueArray('accommodation_options'),
    'faqs' => $valueArray('faqs'),
    'gallery' => $valueArray('gallery'),
    'galleryLibrary' => $tour?->images?->pluck('image_path')->toArray() ?? [],
    'activitiesList' => \App\Models\Activity::safeList(),
    'selectedActivityIds' => array_map(fn($a) => is_array($a) ? ($a['id'] ?? null) : $a, array_filter((array) ($tour?->activities ?? []))),
]))" class="space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    <input type="hidden" name="_tab" :value="tab">
    <input type="hidden" name="save_action" id="tour-save-action" value="draft">
    <input type="hidden" name="gallery_present" value="1">
    @unless($isEdit)
        <input type="hidden" name="_submission_token" value="{{ \Illuminate\Support\Str::uuid() }}">
    @endunless

    @php
        $enhancementSlugs = array_filter(array_map('trim', explode(',', (string) (\App\Models\Setting::get('tour_enhancements_slugs') ?? ''))));
        $showPendingPanel = $isEdit && ! $tour->is_published && in_array($tour->slug, $enhancementSlugs);
    @endphp
    @if($showPendingPanel)
        <div class="rounded-2xl border border-amber-500/40 bg-amber-500/10 px-6 py-4 flex items-center gap-4">
            <span class="w-3 h-3 rounded-full bg-amber-400 animate-pulse"></span>
            <div>
                <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-300">PENDING VERIFICATION</p>
                <p class="text-[11px] text-amber-200/70 mt-0.5">This tour is awaiting review. Complete all required fields and publish when ready.</p>
            </div>
        </div>
    @endif

    {{-- Page header --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-400/80 mb-1">
                {{ $isEdit ? 'Edit Tour' : 'Create New Tour' }}
            </p>
            <h2 class="font-serif text-3xl font-bold text-white">
                {{ $isEdit ? $tour->title : 'Build a complete tour package' }}
            </h2>
            <p class="text-sm text-slate-400 mt-1 max-w-3xl">
                Complete all sections to publish. Required fields are marked with *.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($isEdit)
                <a href="{{ route('admin.tours.preview', $tour) }}" target="_blank"
                   class="neo-btn px-4 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Preview
                </a>
            @endif
            <a href="{{ route('admin.tours.index') }}"
               class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-[11px] font-bold">
                Back to tours
            </a>
        </div>
    </div>

    {{-- Status ribbon --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 rounded-2xl border border-white/10 bg-[#071f18]/80 px-5 py-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $tour?->is_published ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/10 text-slate-300 border border-slate-400/20' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $tour?->is_published ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                {{ $tour?->is_published ? 'Published' : 'Draft' }}
            </span>
            @if($tour?->is_featured)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500/15 text-amber-200 border border-amber-400/30">Featured</span>
            @endif
            @if($tour?->is_bestseller)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500/15 text-amber-200 border border-amber-400/30">Best Seller</span>
            @endif
            @if($tour)
                <span class="text-[11px] text-slate-500 font-mono">ID #{{ $tour->id }}</span>
            @endif
        </div>
        <p class="text-[11px] text-slate-400">
            {{ $isEdit ? 'Save as Draft keeps this tour hidden from guests. Save and Publish makes it available on the public site.' : 'New tours start as drafts. Save first, then preview before publishing.' }}
        </p>
    </div>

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
                                <span class="block text-[11px] font-black uppercase tracking-wider">{{ $meta['icon'] }} {{ $meta['label'] }} @if(($tabErrorCounts[$key] ?? 0) > 0)<span class="ml-1 inline-flex items-center justify-center min-w-5 px-1 rounded-full bg-rose-500 text-white text-[10px] leading-5">{{ $tabErrorCounts[$key] }}</span>@endif</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex-1 min-w-0">

            {{-- ================================================================ --}}
            {{-- BASIC INFO --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'basic'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Tour Identity</h3>
                        <p class="{{ $helpClass }}">Required fields marked with *</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="title">Tour Title <span class="text-rose-300">*</span></label>
                            <input id="title" type="text" name="title" value="{{ $value('title') }}" maxlength="255"
                                   placeholder="e.g. Luxury Serengeti & Ngorongoro Safari – 7 Days"
                                   class="{{ $inputClass }}">
                            @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="slug">URL Slug</label>
                            <input id="slug" type="text" name="slug" value="{{ $value('slug') }}" maxlength="255"
                                   placeholder="auto-generated from title"
                                   class="{{ $inputClass }} font-mono">
                            <p class="{{ $helpClass }}">Optional. Must be unique.</p>
                            @error('slug')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="category_id">Primary Category <span class="text-rose-300">*</span></label>
                            <select id="category_id" name="category_id" class="{{ $inputClass }}">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected((string) old('category_id', $tour?->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="tour_type_enum">Tour Type <span class="text-rose-300">*</span></label>
                            <select id="tour_type_enum" name="tour_type_enum" class="{{ $inputClass }}">
                                <option value="">Select Tour Type</option>
                                @foreach($tourTypes as $key => $label)
                                    <option value="{{ $key }}" @selected(old('tour_type_enum', $tour?->tour_type_enum) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <p class="{{ $helpClass }}">Used for filtering on the public listing page.</p>
                            @error('tour_type_enum')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="short_description">Short Description <span class="text-rose-300">*</span></label>
                            <textarea id="short_description" name="short_description" rows="2" maxlength="160" required
                                      placeholder="A concise summary used on cards and listings (max 160 characters)"
                                      class="{{ $inputClass }}">{{ $value('short_description') }}</textarea>
                            <p class="{{ $helpClass }}">Max 160 characters. Used for meta description and tour cards.</p>
                            @error('short_description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="description">Full Description</label>
                            <textarea id="description" name="description" rows="7"
                                      placeholder="Tell the full story of this tour: the route, accommodation style and experience."
                                      class="{{ $inputClass }}">{{ $value('description') }}</textarea>
                            <p class="{{ $helpClass }}">Basic HTML is allowed.</p>
                            @error('description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="highlights">Highlights</label>
                            <textarea id="highlights" name="highlights" rows="5" placeholder="One highlight per line" class="{{ $inputClass }}">{{ $listText('highlights') }}</textarea>
                            @error('highlights')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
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
                        <h3 class="font-serif text-xl text-white">Pricing Configuration</h3>
                        <p class="{{ $helpClass }}">All prices in the selected currency.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="price">From Price Per Person <span class="text-rose-300">*</span></label>
                            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ $value('price') }}" class="{{ $inputClass }}">
                            @error('price')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="price_basis">Price Based On</label>
                            <select id="price_basis" name="price_basis" class="{{ $inputClass }}">
                                @foreach($priceBasisOptions as $key => $label)
                                    <option value="{{ $key }}" @selected(old('price_basis', $tour?->price_basis ?? 'base_price') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="currency">Currency</label>
                            <select id="currency" name="currency" class="{{ $inputClass }}">
                                @foreach($currencies as $key => $label)
                                    <option value="{{ $key }}" @selected(old('currency', $tour?->currency ?? 'USD') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="child_price">Child Price</label>
                            <input id="child_price" type="number" step="0.01" min="0" name="child_price" value="{{ $value('child_price') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="child_discount_percent">Child Discount (%)</label>
                            <input id="child_discount_percent" type="number" step="0.1" min="0" max="100" name="child_discount_percent" value="{{ $value('child_discount_percent') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="deposit_required_percent">Deposit Required (%)</label>
                            <input id="deposit_required_percent" type="number" step="0.1" min="0" max="100" name="deposit_required_percent" value="{{ $value('deposit_required_percent') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="group_discount">Group Discount</label>
                            <input id="group_discount" type="number" step="0.01" min="0" name="group_discount" value="{{ $value('group_discount') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="deposit_percent">Booking Deposit (%)</label>
                            <input id="deposit_percent" type="number" min="0" max="100" name="deposit_percent" value="{{ $value('deposit_percent', 30) }}" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- DESTINATION --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'destination'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Destinations & Regions</h3>
                        <p class="{{ $helpClass }}">Select all destinations this tour visits. Primary destination is used for routing.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="destination_id">Primary Destination <span class="text-rose-300">*</span></label>
                            <select id="destination_id" name="destination_id" class="{{ $inputClass }}">
                                <option value="">Select Destination</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->id }}" @selected((string) old('destination_id', $tour?->destination_id) === (string) $dest->id)>{{ $dest->name }}</option>
                                @endforeach
                            </select>
                            @error('destination_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="region">Region</label>
                            <input id="region" type="text" name="region" value="{{ $value('region') }}" placeholder="e.g. Northern Circuit" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="country">Country</label>
                            <input id="country" type="text" name="country" value="{{ $value('country', 'Tanzania') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="starts_in">Starts In</label>
                            <input id="starts_in" type="text" name="starts_in" value="{{ $value('starts_in') }}" placeholder="e.g. Arusha" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="ends_in">Ends In</label>
                            <input id="ends_in" type="text" name="ends_in" value="{{ $value('ends_in') }}" placeholder="e.g. Kilimanjaro Airport" class="{{ $inputClass }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">All Destinations Visited (Multi-select)</label>
                            <div class="space-y-1 max-h-60 overflow-y-auto pr-1 bg-stone-50 p-2.5 rounded-xl border border-stone-200/80">
                                @php
                                    $selectedDestIds = is_array($tour?->destinations) ? array_map('strval', $tour->destinations) : [];
                                    $selectedDestIds = array_merge($selectedDestIds, is_array(old('destinations')) ? old('destinations') : []);
                                @endphp
                                @foreach($destinations as $dest)
                                    @php
                                        $destVal = (string) $dest->id;
                                        $isChecked = in_array($destVal, $selectedDestIds, true);
                                    @endphp
                                    <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                        <input type="checkbox" name="destinations[]" value="{{ $destVal }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="rounded text-amber-600 focus:ring-amber-500 w-3.5 h-3.5 border-stone-300">
                                        <span class="text-stone-700 font-medium text-xs group-hover:text-amber-800 transition-colors">{{ $dest->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="{{ $helpClass }}">Select all destinations this tour visits. Drives the destination filter on the public listing page.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- DURATION --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'duration'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Duration & Group Size</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="duration_days">Duration (Days) <span class="text-rose-300">*</span></label>
                            <input id="duration_days" type="number" min="1" max="365" name="duration_days" value="{{ $value('duration_days') }}" class="{{ $inputClass }}">
                            @error('duration_days')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="duration_nights">Duration (Nights)</label>
                            <input id="duration_nights" type="number" min="0" max="365" name="duration_nights" value="{{ $value('duration_nights') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="nights">Nights (Alternative)</label>
                            <input id="nights" type="number" min="0" max="365" name="nights" value="{{ $value('nights') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="group_size_min">Minimum Group Size</label>
                            <input id="group_size_min" type="number" min="1" max="1000" name="group_size_min" value="{{ $value('group_size_min') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="group_size_max">Maximum Group Size</label>
                            <input id="group_size_max" type="number" min="1" max="1000" name="group_size_max" value="{{ $value('group_size_max') }}" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- EXPERIENCE --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'experience'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Experience Details</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="difficulty">Difficulty <span class="text-rose-300">*</span></label>
                            <select id="difficulty" name="difficulty" class="{{ $inputClass }}">
                                <option value="">Select Difficulty</option>
                                @foreach($difficultyOptions as $key => $label)
                                    <option value="{{ $key }}" @selected(old('difficulty', $tour?->difficulty) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('difficulty')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="difficulty_level">Legacy Difficulty Level</label>
                            <select id="difficulty_level" name="difficulty_level" class="{{ $inputClass }}">
                                <option value="">Select</option>
                                @foreach($difficultyOptions as $key => $label)
                                    <option value="{{ $key }}" @selected(old('difficulty_level', $tour?->difficulty_level) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="fitness_level">Fitness Level</label>
                            <select id="fitness_level" name="fitness_level" class="{{ $inputClass }}">
                                <option value="">Select Fitness Level</option>
                                @foreach($fitnessLevels as $key => $label)
                                    <option value="{{ $key }}" @selected(old('fitness_level', $tour?->fitness_level) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="accommodation_type">Accommodation Type</label>
                            <input id="accommodation_type" type="text" name="accommodation_type" value="{{ $value('accommodation_type') }}" placeholder="e.g. Luxury Lodge / Tented Camp" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="min_age">Minimum Age</label>
                            <input id="min_age" type="number" min="0" max="120" name="min_age" value="{{ $value('min_age') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="max_age">Maximum Age</label>
                            <input id="max_age" type="number" min="0" max="120" name="max_age" value="{{ $value('max_age') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="languages_offered">Languages Offered</label>
                            @php
                                $_langs = old('languages_offered', $tour?->languages_offered ?? '');
                                $_langsStr = is_array($_langs) ? implode(', ', $_langs) : (string) $_langs;
                            @endphp
                            <textarea id="languages_offered" name="languages_offered" rows="2" placeholder="Comma-separated (e.g. English, Kiswahili, German)" class="{{ $inputClass }}">{{ $_langsStr }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">Best Time to Go (Months)</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($months as $month)
                                    @php
                                        $selectedMonths = is_array($tour?->best_time_to_go) ? $tour->best_time_to_go : [];
                                        $selectedMonths = array_merge($selectedMonths, is_array(old('best_time_to_go')) ? old('best_time_to_go') : []);
                                        $isChecked = in_array($month, $selectedMonths);
                                    @endphp
                                    <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-white/10 bg-[#061812]/70 cursor-pointer text-sm">
                                        <input type="checkbox" name="best_time_to_go[]" value="{{ $month }}" {{ $isChecked ? 'checked' : '' }} class="w-3.5 h-3.5 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                        <span>{{ $month }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">Activities <span class="text-rose-300">*</span></label>
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <input type="text" placeholder="Search activities..." class="flex-1 {{ $inputClass }}" x-model="activitySearch" @input="filterActivities()">
                                    <span class="text-xs text-slate-400 whitespace-nowrap" x-text="filteredActivities.length + ' shown, ' + selectedActivityIds.length + ' selected'"></span>
                                </div>
                                <div class="max-h-96 overflow-y-auto bg-stone-50/50 rounded-xl border border-white/10 p-3 space-y-1">
                                    <template x-for="(category, catKey) in activitiesByCategory" :key="catKey">
                                        <div>
                                            <p class="text-[10px] font-black uppercase tracking-widest text-amber-300/80 mb-2 px-2" x-text="catKey"></p>
                                            <template x-for="activity in category" :key="activity.id">
                                                <label class="flex items-center gap-2 cursor-pointer group py-1 px-2 rounded-lg hover:bg-white/10">
                                                    <input type="checkbox" :value="activity.id" x-model="selectedActivityIds" class="w-3.5 h-3.5 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                                    <span class="text-slate-200 text-sm group-hover:text-amber-200" x-text="activity.name"></span>
                                                </label>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                                <input type="hidden" name="activities" :value="JSON.stringify(selectedActivityIds)">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="custom_activity" placeholder="Add custom activity not in list" class="flex-1 {{ $inputClass }}">
                                    <button type="button" @click="addCustomActivity()" class="px-3 py-2 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold">Add</button>
                                </div>
                            </div>
                        </div>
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
                            <h3 class="font-serif text-xl text-white">Day-by-Day Itinerary</h3>
                            <p class="{{ $helpClass }}">Add each day with title, description, activities, accommodation, meals, and images.</p>
                        </div>
                        <button type="button" @click="addItineraryDay()" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add Day</button>
                    </div>

                    @error('itinerary')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

                    <div class="space-y-4">
                        <template x-for="(day, index) in itinerary" :key="day.uid">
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
                                        <button type="button" @click="moveItineraryDay(index, -1)" :disabled="index === 0"
                                                class="px-2.5 py-1.5 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold disabled:opacity-30" title="Move day up">↑ Up</button>
                                        <button type="button" @click="moveItineraryDay(index, 1)" :disabled="index === itinerary.length - 1"
                                                class="px-2.5 py-1.5 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold disabled:opacity-30" title="Move day down">↓ Down</button>
                                        <button type="button" @click="removeItineraryDay(index)"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-500/10 border border-rose-400/20 text-rose-300 text-[10px] font-bold">Remove</button>
                                    </div>
                                </div>

                                <div class="p-4 space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="{{ $labelClass }}">Day Title</label>
                                            <input type="text" :name="'itinerary['+index+'][title]'" x-model="day.title" maxlength="255" placeholder="e.g. Arrival and transfer to Tarangire" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Destination</label>
                                            <input type="text" :name="'itinerary['+index+'][destination]'" x-model="day.destination" maxlength="255" placeholder="e.g. Tarangire National Park" class="{{ $inputClass }}">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="{{ $labelClass }}">Day Description</label>
                                            <textarea :name="'itinerary['+index+'][description]'" x-model="day.description" rows="3" placeholder="Describe the day's experience." class="{{ $inputClass }}"></textarea>
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Route / Location</label>
                                            <input type="text" :name="'itinerary['+index+'][route]'" x-model="day.route" maxlength="255" placeholder="e.g. Arusha → Tarangire National Park" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Travel Time</label>
                                            <input type="text" :name="'itinerary['+index+'][travel_time]'" x-model="day.travel_time" maxlength="100" placeholder="e.g. 4 hours by road" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Distance (km)</label>
                                            <input type="number" :name="'itinerary['+index+'][distance]'" x-model.number="day.distance" min="0" placeholder="e.g. 120" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Overnight Stay</label>
                                            <input type="text" :name="'itinerary['+index+'][overnight_stay]'" x-model="day.overnight_stay" maxlength="255" placeholder="e.g. Tarangire Safari Lodge" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label class="{{ $labelClass }}">Accommodation Location</label>
                                            <input type="text" :name="'itinerary['+index+'][accommodation_location]'" x-model="day.accommodation_location" maxlength="255" placeholder="e.g. Tarangire National Park" class="{{ $inputClass }}">
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-emerald-400/15 bg-emerald-950/20 p-4 space-y-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-[11px] font-black uppercase tracking-widest text-emerald-300/80">Activities</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">Select from the global activities list</p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="md:col-span-2">
                                                <label class="{{ $labelClass }}">Main Activities</label>
                                                <div class="space-y-2">
                                                    <template x-for="(actId, actIndex) in (day.main_activity_ids || [])" :key="actIndex">
                                                        <div class="flex items-center gap-2">
                                                            <input type="hidden" :name="'itinerary['+index+'][main_activity_ids]['+actIndex+']'" :value="actId">
                                                            <span class="flex-1 px-3 py-2 bg-white/5 border border-white/10 rounded-lg text-sm" x-text="getActivityName(actId)"></span>
                                                            <button type="button" @click="removeMainActivity(index, actIndex)" class="text-rose-300 hover:text-rose-200 text-[10px] font-bold">Remove</button>
                                                        </div>
                                                    </template>
                                                    <template x-if="(day.main_activity_ids || []).length === 0">
                                                        <p class="text-[11px] text-slate-500 italic">No activities selected</p>
                                                    </template>
                                                </div>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="{{ $labelClass }}">Add Activity</label>
                                                <div class="flex gap-2">
                                                    <select x-model="newMainActivityId[index]" class="flex-1 {{ $inputClass }}">
                                                        <option value="">Select Activity</option>
                                                        <template x-for="(category, catKey) in activitiesByCategory" :key="catKey">
                                                            <optgroup :label="catKey">
                                                                <template x-for="activity in category" :key="activity.id">
                                                                    <option :value="activity.id" x-text="activity.name"></option>
                                                                </template>
                                                            </optgroup>
                                                        </template>
                                                    </select>
                                                    <button type="button" @click="addMainActivity(index)" class="px-3 py-2 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold">Add</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="{{ $labelClass }}">Highlights (one per line)</label>
                                                <textarea :name="'itinerary['+index+'][highlights]'" x-model="day.highlights" rows="3" placeholder="Key attractions of the day, one per line" class="{{ $inputClass }}"></textarea>
                                            </div>
                                            <div>
                                                <label class="{{ $labelClass }}">Meals</label>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach(['Breakfast', 'Lunch', 'Dinner'] as $meal)
                                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-white/10 bg-[#061812]/70 cursor-pointer text-sm">
                                                            <input type="checkbox" :name="'itinerary['+index+'][meals][]'" value="{{ $meal }}" x-model="day.meals" class="w-3.5 h-3.5 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                                            <span>{{ $meal }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-amber-400/15 bg-amber-950/20 p-4 space-y-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-[11px] font-black uppercase tracking-widest text-amber-300/80">Day Images</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">Upload images for this day. Add alt text for each image.</p>
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            <template x-for="(img, imgIndex) in (day.images || [])" :key="imgIndex">
                                                <div class="flex items-center gap-3 p-3 bg-white/5 rounded-xl border border-white/10">
                                                    <img :src="img.url" alt="" class="w-16 h-12 object-cover rounded-lg">
                                                    <input type="hidden" :name="'itinerary['+index+'][images]['+imgIndex+'][url]'" :value="img.url">
                                                    <input type="text" :name="'itinerary['+index+'][images]['+imgIndex+'][alt]'" x-model="img.alt" placeholder="Alt text (5-125 chars)" class="flex-1 {{ $inputClass }}">
                                                    <button type="button" @click="removeDayImage(index, imgIndex)" class="text-rose-300 hover:text-rose-200 text-[10px] font-bold">Remove</button>
                                                </div>
                                            </template>
                                            <div class="flex items-center gap-3">
                                                <input type="file" @change="addDayImage(index, $event)" accept="image/*" class="text-xs">
                                                <button type="button" @click="triggerDayImageUpload(index)" class="px-3 py-2 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold">Add Image</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="{{ $labelClass }}">Day Route Map (Optional)</label>
                                        <textarea :name="'itinerary['+index+'][day_route_map]'" x-model="day.day_route_map" rows="2" placeholder="Map embed code or description for this day's route" class="{{ $inputClass }}"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="itinerary.length === 0">
                            <p class="text-center text-[11px] text-slate-500 italic py-8">No days added yet. Click "Add Day" to start building the itinerary.</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- ROUTE MAP --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'route-map'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Route Map</h3>
                        <p class="{{ $helpClass }}">Add map pins with coordinates. The map line follows the order of the stops.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="map_location">Full Route Map Embed Code / Iframe</label>
                            <textarea id="map_location" name="map_location" rows="3" placeholder='<iframe src="https://www.google.com/maps/embed?..." width="100%" height="400"></iframe>' class="{{ $inputClass }}">{{ $value('map_location') }}</textarea>
                        </div>
                    </div>

                    <div class="mb-6 rounded-2xl border border-amber-200/20 bg-amber-950/20 p-5">
                        <h3 class="text-base font-bold text-white">Route Map Pins &amp; Coordinates</h3>
                        <p class="mt-1 text-[11px] text-slate-400">Add verified GPS coordinates for each map pin. Route lines connect visible stops in sequential order.</p>
                    </div>

                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-bold text-white">Map Pins</h4>
                        <button type="button" @click="addRouteStop()" class="px-3 py-2 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold">+ Add Map Pin</button>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(stop, index) in routeStops" :key="stop.uid">
                            <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-4">
                                        <label class="{{ $labelClass }}">Pin Title *</label>
                                        <input type="text" :name="'route_stops['+index+'][title]'" x-model="stop.title" maxlength="255" class="{{ $inputClass }}">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">Day #</label>
                                        <input type="number" min="0" max="365" :name="'route_stops['+index+'][day_number]'" x-model.number="stop.day_number" class="{{ $inputClass }}">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">Type</label>
                                        <select :name="'route_stops['+index+'][stop_type]'" x-model="stop.stop_type" class="{{ $inputClass }}">
                                            @foreach(\App\Models\TourRouteStop::STOP_TYPES as $stopType => $stopLabel)
                                                <option value="{{ $stopType }}">{{ $stopLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">Latitude</label>
                                        <input type="number" step="0.0000001" min="-90" max="90" :name="'route_stops['+index+'][latitude]'" x-model.number="stop.latitude" placeholder="-3.3675" class="{{ $inputClass }}">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">Longitude</label>
                                        <input type="number" step="0.0000001" min="-180" max="180" :name="'route_stops['+index+'][longitude]'" x-model.number="stop.longitude" placeholder="36.6853" class="{{ $inputClass }}">
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <label class="flex items-center gap-2 text-[11px] font-bold text-slate-300 cursor-pointer">
                                        <input type="hidden" :name="'route_stops['+index+'][is_visible]'" value="0">
                                        <input type="checkbox" :name="'route_stops['+index+'][is_visible]'" value="1" x-model="stop.is_visible" class="w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                        Visible on Map
                                    </label>
                                    <button type="button" @click="removeRouteStop(index)" class="px-3 py-1.5 rounded-lg bg-rose-500/10 border border-rose-400/20 text-rose-300 text-[10px] font-bold">Remove Pin</button>
                                </div>
                            </div>
                        </template>
                        <template x-if="routeStops.length === 0">
                            <p class="text-[11px] text-slate-500 italic">No map pins added.</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- MEETING POINT & PICKUP --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'pickup'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Meeting Point &amp; Pickup</h3>
                    </div>

                    {{-- Section 1: Meeting Point --}}
                    <div class="border-b border-white/10 pb-6 space-y-4">
                        <h4 class="text-base font-black text-white uppercase tracking-wider flex items-center gap-2">
                            <span>📍</span> 1. Official Tour Meeting Point
                        </h4>
                        <p class="text-xs text-slate-400">Specify where the tour group officially gathers prior to departure.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="{{ $labelClass }}">Meeting Point Name</label>
                                <input type="text" name="default_meeting_point_name" value="{{ $value('default_meeting_point_name') }}" placeholder="e.g. Twina Safaris Office — Arusha Hub" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Google Maps Location URL</label>
                                <input type="url" name="meeting_point_google_maps_url" value="{{ $value('meeting_point_google_maps_url') }}" placeholder="https://maps.google.com/?q=..." class="{{ $inputClass }}">
                            </div>
                            <div class="md:col-span-2">
                                <label class="{{ $labelClass }}">Full Physical Address</label>
                                <textarea name="meeting_point_address" rows="2" placeholder="e.g. Plot 12, Boma Road, Arusha / Moshi, Tanzania" class="{{ $inputClass }}">{{ $value('meeting_point_address') }}</textarea>
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Meeting Point Latitude</label>
                                <input type="text" name="meeting_point_latitude" value="{{ $value('meeting_point_latitude') }}" placeholder="-3.3444" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Meeting Point Longitude</label>
                                <input type="text" name="meeting_point_longitude" value="{{ $value('meeting_point_longitude') }}" placeholder="37.3344" class="{{ $inputClass }}">
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Supported Pickup Options & Pricing --}}
                    <div class="border-b border-white/10 py-6 space-y-4">
                        <h4 class="text-base font-black text-white uppercase tracking-wider flex items-center gap-2">
                            <span>🚙</span> 2. Supported Pickup Options &amp; Pricing
                        </h4>

                        <div>
                            <label class="{{ $labelClass }}">Enabled Pickup Options for Guests</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @php
                                    $currentOpts = (array) old('pickup_options', $tour?->pickup_options ?? ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point']);
                                @endphp
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="hotel_pickup" {{ in_array('hotel_pickup', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Hotel Pickup</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="airport_pickup" {{ in_array('airport_pickup', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Airport Pickup (JRO/ARK)</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="twina_office" {{ in_array('twina_office', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Twina Safaris Office</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="designated_meeting_point" {{ in_array('designated_meeting_point', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Designated Meeting Point</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="custom_location" {{ in_array('custom_location', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Custom Pickup Location</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-white/10 rounded-xl hover:border-amber-300 hover:bg-amber-500/10 cursor-pointer transition-colors">
                                    <input type="checkbox" name="pickup_options[]" value="own_transport" {{ in_array('own_transport', $currentOpts) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-white/20 bg-[#061812] focus:ring-amber-400">
                                    <span class="text-sm font-medium text-slate-200">Guest Arranges Own Transport</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="{{ $labelClass }}">Pickup Pricing Type</label>
                                <select name="pickup_pricing_type" class="{{ $inputClass }}">
                                    <option value="included" {{ old('pickup_pricing_type', $tour?->pickup_pricing_type ?? 'included') === 'included' ? 'selected' : '' }}>Included in tour price ($0.00)</option>
                                    <option value="additional_charge" {{ old('pickup_pricing_type', $tour?->pickup_pricing_type) === 'additional_charge' ? 'selected' : '' }}>Additional transfer fee applies</option>
                                    <option value="area_based_free_or_charge" {{ old('pickup_pricing_type', $tour?->pickup_pricing_type) === 'area_based_free_or_charge' ? 'selected' : '' }}>Free within operating area, extra charge outside</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Pickup Service Fee (USD)</label>
                                <input type="number" step="0.01" name="pickup_fee" value="{{ $value('pickup_fee', 0) }}" min="0" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Pickup Free Operating Area</label>
                                <input type="text" name="pickup_area_name" value="{{ $value('pickup_area_name') }}" placeholder="e.g. Moshi Town Central Radius (15km)" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Pickup Time Window</label>
                                <input type="text" name="pickup_time_info" value="{{ $value('pickup_time_info') }}" placeholder="e.g. 07:00 AM - 08:00 AM" class="{{ $inputClass }}">
                            </div>
                            <div class="md:col-span-2">
                                <label class="{{ $labelClass }}">Drop-off Arrangements</label>
                                <textarea name="dropoff_arrangements" rows="2" placeholder="e.g. Hotel drop-off in Moshi/Arusha or Kilimanjaro Airport transfer" class="{{ $inputClass }}">{{ $value('dropoff_arrangements') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Guest Instructions --}}
                    <div class="space-y-4">
                        <h4 class="text-base font-black text-white uppercase tracking-wider flex items-center gap-2">
                            <span>📝</span> 3. Guest Pickup Instructions &amp; Identification
                        </h4>
                        <div>
                            <label class="{{ $labelClass }}">Guest-Facing Instructions</label>
                            <textarea name="pickup_instructions" rows="4" placeholder="e.g. Please wait in the hotel lobby 10 minutes prior to pickup time. Driver guide will carry a Twina Safaris sign board." class="{{ $inputClass }}">{{ $value('pickup_instructions') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- INCLUSIONS/EXCLUSIONS --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'inclusions'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Inclusions &amp; Exclusions</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="{{ $labelClass }}">What's Included</label>
                            <textarea name="inclusions" rows="6" placeholder="One item per line..." class="{{ $inputClass }}">{{ $listText('inclusions') }}</textarea>
                            @error('inclusions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">What's Excluded</label>
                            <textarea name="exclusions" rows="6" placeholder="One item per line..." class="{{ $inputClass }}">{{ $listText('exclusions') }}</textarea>
                            @error('exclusions')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">What to Bring</label>
                            <textarea name="what_to_bring" rows="4" placeholder="One item per line..." class="{{ $inputClass }}">{{ $listText('what_to_bring') }}</textarea>
                            @error('what_to_bring')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Good to Know</label>
                            <textarea name="good_to_know" rows="4" placeholder="One item per line..." class="{{ $inputClass }}">{{ $listText('good_to_know') }}</textarea>
                            @error('good_to_know')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- OPTIONAL EXTRAS --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'extras'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-serif text-xl text-white">Optional Extra Addons</h3>
                        </div>
                        <button type="button" @click="addExtra()" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add Extra</button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(extra, index) in extras" :key="extra.uid">
                            <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-xs uppercase tracking-wider text-amber-800" x-text="'Extra Addon #' + (index + 1)"></span>
                                    <button type="button" @click="removeExtra(index)" class="text-rose-300 hover:text-rose-200 text-xs font-bold">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="{{ $labelClass }}">Addon Name</label>
                                        <input type="text" :name="'extras['+index+'][name]'" x-model="extra.name" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Price Per Person (USD)</label>
                                        <input type="number" step="0.01" :name="'extras['+index+'][price]'" x-model.number="extra.price" min="0" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Description</label>
                                        <textarea :name="'extras['+index+'][description]'" x-model="extra.description" rows="2" class="{{ $inputClass }}"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="extras.length === 0">
                            <p class="text-center text-[11px] text-slate-500 italic py-8">No optional extras added.</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- ACCOMMODATION TIERS --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'accommodations'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-serif text-xl text-white">Accommodation Package Tiers</h3>
                        </div>
                        <button type="button" @click="addAccommodationTier()" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add Tier</button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(tier, index) in accommodationOptions" :key="tier.uid">
                            <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-xs uppercase tracking-wider text-amber-800" x-text="'Tier #' + (index + 1)"></span>
                                    <button type="button" @click="removeAccommodationTier(index)" class="text-rose-300 hover:text-rose-200 text-xs font-bold">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="{{ $labelClass }}">Tier Name</label>
                                        <select :name="'accommodation_options['+index+'][name]'" x-model="tier.name" class="{{ $inputClass }}">
                                            <option value="Budget">Budget</option>
                                            <option value="Mid-range">Mid-range</option>
                                            <option value="Luxury">Luxury</option>
                                            <option value="Luxury Plus">Luxury Plus</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Price Per Person (USD)</label>
                                        <input type="number" step="0.01" :name="'accommodation_options['+index+'][price]'" x-model.number="tier.price" min="0" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Lodges & Camps (one per line)</label>
                                        <textarea :name="'accommodation_options['+index+'][lodges]'" x-model="tier.lodges" rows="2" placeholder="List of lodges/camps for this tier" class="{{ $inputClass }}"></textarea>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" :name="'accommodation_options['+index+'][is_active]'" value="1" x-model="tier.is_active" class="w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                            <span class="text-sm text-slate-200">Active</span>
                                        </label>
                                    </div>
                                    <div>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" :name="'accommodation_options['+index+'][is_default]'" value="1" x-model="tier.is_default" class="w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                            <span class="text-sm text-slate-200">Default Tier</span>
                                        </label>
                                    </div>
                                </div>
                                <input type="hidden" :name="'accommodation_options['+index+'][id]'" :value="tier.id || ''">
                                <input type="hidden" :name="'accommodation_options['+index+'][existing_image]'" :value="tier.image || ''">
                                <div>
                                    <label class="{{ $labelClass }}">Tier Image</label>
                                    <input type="file" :name="'accommodation_options['+index+'][image_upload]'" accept="image/*" class="text-xs file:bg-white/5 file:border-none file:px-3 file:py-2 file:rounded-lg file:font-black file:uppercase">
                                    <template x-if="tier.image">
                                        <img :src="tier.image" alt="" class="w-full h-20 object-cover rounded-lg mt-2">
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="accommodationOptions.length === 0">
                            <p class="text-center text-[11px] text-slate-500 italic py-8">No accommodation tiers added.</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- FAQs --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'faqs'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-serif text-xl text-white">Frequently Asked Questions</h3>
                        </div>
                        <button type="button" @click="addFaq()" class="btn-gold px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">+ Add FAQ</button>
                    </div>

                    @error('faqs')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror

                    <div class="space-y-3">
                        <template x-for="(faq, index) in faqs" :key="faq.uid">
                            <div class="rounded-2xl border border-white/10 bg-[#061812]/60 p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-amber-300/70" x-text="'FAQ ' + (index + 1)"></span>
                                    <button type="button" @click="removeFaq(index)" class="text-rose-300 hover:text-rose-200 text-[10px] font-bold">Remove</button>
                                </div>
                                <input type="text" :name="'faqs['+index+'][question]'" x-model="faq.question" maxlength="500" placeholder="Question" class="{{ $inputClass }}">
                                <textarea :name="'faqs['+index+'][answer]'" x-model="faq.answer" rows="2" placeholder="Answer" class="{{ $inputClass }}"></textarea>
                            </div>
                        </template>
                        <template x-if="faqs.length === 0">
                            <p class="text-center text-[11px] text-slate-500 italic py-8">No FAQs added.</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- MEDIA --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'media'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Media &amp; Attachments</h3>
                    </div>

                    <div class="space-y-6">
                        {{-- Cover Photo with Instant Device Preview --}}
                        @php
                            $realImg = $tour?->featured_image;
                            $hasRealUploadedImage = $realImg && !str_contains($realImg, 'unsplash.com');
                            $initialPreviewUrl = $hasRealUploadedImage ? $tour->featured_image_url : '';
                        @endphp
                        <div x-data="{ previewUrl: '{{ $initialPreviewUrl }}', isNewFile: false }">
                            <h4 class="text-base font-bold text-white mb-3">Cover Photo</h4>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                <div class="w-44 h-28 rounded-xl bg-slate-900 border border-white/10 overflow-hidden flex-shrink-0 relative group shadow-md flex items-center justify-center">
                                    <template x-if="previewUrl">
                                        <img :src="previewUrl" alt="Cover Preview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!previewUrl">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-500 text-xs p-2 text-center">
                                            <svg class="w-6 h-6 mb-1 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002 2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span>No Cover Photo</span>
                                        </div>
                                    </template>
                                    <span x-show="isNewFile" x-cloak class="absolute top-1.5 right-1.5 px-2 py-0.5 rounded bg-emerald-500 text-stone-950 font-black text-[9px] shadow-sm uppercase tracking-wider">✓ New Upload</span>
                                </div>
                                <div class="flex-1 space-y-2 w-full">
                                    <label class="block text-xs font-bold text-amber-300">Choose Cover Photo from Device</label>
                                    <input type="file" name="featured_image_upload" accept="image/*"
                                           @change="const file = $event.target.files[0]; if (file) { isNewFile = true; const reader = new FileReader(); reader.onload = (e) => { previewUrl = e.target.result; }; reader.readAsDataURL(file); $refs.hiddenFeaturedInput.value = ''; }"
                                           class="w-full text-xs text-slate-300 file:mr-3 file:bg-amber-500/20 file:text-amber-200 file:border-amber-400/30 file:border file:px-4 file:py-2 file:rounded-xl file:font-black file:uppercase file:cursor-pointer hover:file:bg-amber-500/30">
                                    <input type="hidden" name="featured_image" x-ref="hiddenFeaturedInput" value="{{ $hasRealUploadedImage ? $tour->featured_image : '' }}">
                                    <p class="{{ $helpClass }}">Selecting a photo from your device immediately replaces any old image and will save as the cover image when you click Save Draft or Publish.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Gallery Images with Instant Device Preview Grid --}}
                        <div x-data="{ galleryPreviews: [] }">
                            <h4 class="text-base font-bold text-white mb-3">Gallery Images</h4>
                            <label class="block text-xs font-bold text-amber-300 mb-1">Select Gallery Images from Device</label>
                            <input type="file" name="gallery_images[]" multiple accept="image/*"
                                   @change="galleryPreviews = []; Array.from($event.target.files).forEach(file => { const reader = new FileReader(); reader.onload = (e) => { galleryPreviews.push(e.target.result); }; reader.readAsDataURL(file); });"
                                   class="w-full text-xs text-slate-300 file:mr-3 file:bg-amber-500/20 file:text-amber-200 file:border-amber-400/30 file:border file:px-4 file:py-2 file:rounded-xl file:font-black file:uppercase file:cursor-pointer hover:file:bg-amber-500/30">
                            <p class="{{ $helpClass }}">Upload multiple photos from your device. Recommended: 1920x1080px WebP or JPG.</p>

                            {{-- Live Device Selection Previews --}}
                            <div x-show="galleryPreviews.length > 0" x-cloak class="mt-4 p-4 bg-amber-500/10 border border-amber-400/30 rounded-2xl space-y-2">
                                <p class="text-xs font-bold text-amber-300">⚡ New Photos Selected (Will upload upon saving):</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                                    <template x-for="(imgSrc, idx) in galleryPreviews" :key="idx">
                                        <div class="relative aspect-video rounded-xl overflow-hidden border border-amber-400/40 bg-slate-900 shadow-md">
                                            <img :src="imgSrc" class="w-full h-full object-cover">
                                            <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-amber-500 text-stone-950 font-black text-[9px]" x-text="'#' + (idx + 1)"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            @if($tour?->images?->count())
                                <div class="mt-4 space-y-2">
                                    <p class="text-xs font-bold text-slate-300">Existing Saved Gallery Images:</p>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                        @foreach($tour->images as $image)
                                            <div class="relative group rounded-xl overflow-hidden bg-white/5 border border-white/10">
                                                <img src="{{ asset('storage/' . ltrim($image->image_path, '/')) }}" alt="" class="w-full h-24 object-cover">
                                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <button type="button" onclick="removeGalleryImage('{{ $image->id }}')" class="text-rose-300 hover:text-rose-200 text-xs font-bold px-3 py-1.5 rounded bg-rose-500/20">Remove</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- PDF Brochure Upload with File Name Preview --}}
                        <div x-data="{ pdfName: '' }">
                            <h4 class="text-base font-bold text-white mb-2">Upload PDF Brochure</h4>
                            <input type="file" name="brochure_upload" accept="application/pdf"
                                   @change="pdfName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                   class="w-full text-xs text-slate-300 file:mr-3 file:bg-amber-500/20 file:text-amber-200 file:border-amber-400/30 file:border file:px-4 file:py-2 file:rounded-xl file:font-black file:uppercase file:cursor-pointer hover:file:bg-amber-500/30">
                            <div x-show="pdfName" x-cloak class="mt-2 text-xs font-bold text-emerald-400 flex items-center gap-1.5">
                                <span>📄 Selected PDF File:</span>
                                <span x-text="pdfName" class="text-white font-mono"></span>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-base font-bold text-white mb-3">Video Link</h4>
                            <label class="{{ $labelClass }}" for="video_url">YouTube/Vimeo URL</label>
                            <input id="video_url" type="url" name="video_url" value="{{ $value('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="{{ $inputClass }}">
                            <p class="{{ $helpClass }}">Paste a YouTube or Vimeo URL. Used on the tour page.</p>
                        </div>

                        <div>
                            <h4 class="text-base font-bold text-white mb-3">Brochure</h4>
                            @if($tour?->brochure_path)
                                <div class="flex items-center gap-3 mb-3 rounded-xl border border-white/10 bg-[#061812]/60 p-3">
                                    <svg class="w-8 h-8 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h6"/></svg>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-slate-200 truncate">{{ basename($tour->brochure_path) }}</p>
                                        <a href="{{ asset('storage/' . ltrim($tour->brochure_path, '/')) }}" target="_blank" class="text-[10px] text-amber-300 hover:text-amber-200 underline">View current brochure</a>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="brochure_upload" accept=".pdf" class="text-xs file:bg-white/5 file:border-none file:px-3 file:py-2 file:rounded-lg file:font-black file:uppercase">
                            <p class="{{ $helpClass }}">Upload a PDF brochure for download on the tour page. @if($tour?->brochure_path) Uploading a new file will replace the current one.@endif</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- AVAILABILITY --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'availability'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Availability &amp; Departures</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}">Departure Type</label>
                            <select name="departure_type" class="{{ $inputClass }}">
                                @foreach($departureTypes as $key => $label)
                                    <option value="{{ $key }}" @selected(old('departure_type', $tour?->departure_type ?? 'every_day') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Spots Per Departure</label>
                            <input type="number" name="spots_per_departure" value="{{ $value('spots_per_departure') }}" min="1" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Available From</label>
                            <input type="date" name="available_from" value="{{ $value('available_from') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Available Until</label>
                            <input type="date" name="available_until" value="{{ $value('available_until') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">Dates Not Available (one per line, YYYY-MM-DD)</label>
                            <textarea name="dates_not_available" rows="3" placeholder="2026-12-25&#10;2027-01-01" class="{{ $inputClass }}">{{ $listText('dates_not_available') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- MARKETING --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'marketing'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Marketing &amp; Display</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}">Category Label on Card</label>
                            <input type="text" name="category_label" value="{{ $value('category_label') }}" placeholder="e.g. Best Seller, Luxury, Family Friendly" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Promo Line</label>
                            <input type="text" name="promo_line" value="{{ $value('promo_line') }}" placeholder="Short promotional tagline" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Rating (0-5)</label>
                            <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ $value('rating') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Number of Reviews</label>
                            <input type="number" name="number_of_reviews" value="{{ $value('number_of_reviews', 0) }}" min="0" class="{{ $inputClass }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">Customer Quote</label>
                            <textarea name="customer_quote" rows="2" placeholder="Customer testimonial" class="{{ $inputClass }}">{{ $value('customer_quote') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Customer Quote Author</label>
                            <input type="text" name="customer_quote_author" value="{{ $value('customer_quote_author') }}" placeholder="e.g. John D., USA" class="{{ $inputClass }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $tour?->is_published ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">Published</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Visible on the public website</span>
                                </span>
                            </label>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tour?->is_featured ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">Featured</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Show on homepage and featured sections</span>
                                </span>
                            </label>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="is_bestseller" value="0">
                                <input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $tour?->is_bestseller ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">Best Seller Badge</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Show bestseller badge on tour card</span>
                                </span>
                            </label>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="is_new" value="0">
                                <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $tour?->is_new ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">New Package Badge</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Show new badge on tour card</span>
                                </span>
                            </label>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="limited_offer" value="0">
                                <input type="checkbox" name="limited_offer" value="1" @checked(old('limited_offer', $tour?->limited_offer ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">Limited Offer Tag</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Show limited offer tag on tour card</span>
                                </span>
                            </label>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-4">
                                <input type="hidden" name="feature_on_home" value="0">
                                <input type="checkbox" name="feature_on_home" value="1" @checked(old('feature_on_home', $tour?->feature_on_home ?? false)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span>
                                    <span class="block text-xs font-bold text-slate-200">Feature on Home Page</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Display in homepage featured section</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- Translations --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'translations'" x-cloak class="space-y-6" x-data="{ showForceConfirm: false }">
                {{-- AI Translation Generator --}}
                <div class="{{ $sectionClass }}">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div>
                            <h3 class="font-serif text-xl text-white">AI Auto-Translation</h3>
                            <p class="{{ $helpClass }}">English is the source language. Click the button to translate Title, Short Description and Full Description into all supported languages automatically.</p>
                        </div>
                        @if($tour?->exists)
                            <div class="flex flex-col gap-2 shrink-0">
                                <button type="submit" form="ai-translate-form" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-md transition-all hover:scale-105 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                                    <span>{{ $existingTranslations->isNotEmpty() ? 'Regenerate Translations' : 'Generate Translations' }}</span>
                                </button>
                                @if($existingTranslations->contains(fn($t) => $t->manually_edited))
                                    <button type="submit" form="ai-translate-force-form" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-md transition-all flex items-center gap-2 w-full justify-center" x-show="showForceConfirm" x-cloak style="display:none;">
                                        <span>Overwrite All (Including Manual)</span>
                                    </button>
                                    <button type="button" @click="showForceConfirm = !showForceConfirm" class="text-[10px] text-amber-400/70 hover:text-amber-300 underline">
                                        Some translations were manually edited
                                    </button>
                                @endif
                            </div>
                        @else
                            <p class="text-xs text-stone-400 italic">Save the tour first to enable AI translation.</p>
                        @endif
                    </div>

                    @if(session('error') && str_contains(session('error'), 'ranslation'))
                        <div class="mt-3 p-3 bg-red-900/30 border border-red-700/40 text-red-300 rounded-xl text-xs font-bold">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if(session('success') && str_contains(session('success'), 'ranslation'))
                        <div class="mt-3 p-3 bg-emerald-900/30 border border-emerald-700/40 text-emerald-300 rounded-xl text-xs font-bold">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>

                {{-- Manual Translation Review & Edit --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Translation Review & Edit</h3>
                        <p class="{{ $helpClass }}">Review and edit AI-generated translations. Manually edited translations are protected from being overwritten.</p>
                    </div>

                    @php
                        $translationLocales = [
                            'sw' => 'Kiswahili',
                            'de' => 'German',
                            'fr' => 'French',
                            'es' => 'Spanish',
                            'it' => 'Italian',
                            'zh' => 'Chinese',
                            'ru' => 'Russian',
                            'nl' => 'Dutch',
                        ];
                        $existingTranslations = $tour?->translations?->keyBy('locale') ?? collect();
                    @endphp

                    @foreach($translationLocales as $code => $name)
                        @php
                            $tr = old("translations.{$code}", $existingTranslations->get($code)?->toArray() ?? []);
                            $trTitle = is_array($tr) ? ($tr['title'] ?? '') : '';
                            $trShort = is_array($tr) ? ($tr['short_description'] ?? '') : '';
                            $trDesc = is_array($tr) ? ($tr['description'] ?? '') : '';
                            $trRecord = $existingTranslations->get($code);
                            $isOutdated = $trRecord?->is_outdated ?? false;
                            $isManual = $trRecord?->manually_edited ?? false;
                            $generatedAt = $trRecord?->generated_at;
                        @endphp
                        <div class="border border-white/10 rounded-xl p-4 space-y-3 {{ $isOutdated ? 'border-amber-500/30' : '' }}">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-black uppercase tracking-widest text-amber-300/80">{{ $name }}</h4>
                                <div class="flex items-center gap-1.5">
                                    @if($trRecord)
                                        @if($isManual)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-blue-500/20 text-blue-300 border border-blue-500/30">Manual</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">AI</span>
                                        @endif
                                        @if($isOutdated)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">Outdated</span>
                                        @endif
                                        @if($generatedAt)
                                            <span class="text-[9px] text-stone-500">{{ $generatedAt->format('M d, H:i') }}</span>
                                        @endif
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-stone-700/40 text-stone-400 border border-stone-600/30">Not generated</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Title</label>
                                <input type="text" name="translations[{{ $code }}][title]" value="{{ $trTitle }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Short Description</label>
                                <input type="text" name="translations[{{ $code }}][short_description]" value="{{ $trShort }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Full Description</label>
                                <textarea name="translations[{{ $code }}][description]" rows="3" class="{{ $inputClass }}">{{ $trDesc }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- SEO --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'seo'" x-cloak class="space-y-6">
                {{-- Basic SEO --}}
                <div class="{{ $sectionClass }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-serif text-xl text-white">Basic SEO</h3>
                            <p class="{{ $helpClass }}">Meta title (60 chars), meta description (160 chars), focus keyword.</p>
                        </div>
                        <button type="button" @click="suggestFromPackage()" class="px-3 py-2 rounded-lg bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold">Suggest from Package Info</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="seo_title">Meta Title <span class="text-amber-400">(max 60 chars)</span></label>
                            <input id="seo_title" type="text" name="seo_title" value="{{ $value('seo_title') }}" maxlength="60" class="{{ $inputClass }}">
                            <p class="{{ $helpClass }}">Optimal length: 30-60 characters.</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="seo_description">Meta Description <span class="text-amber-400">(max 160 chars)</span></label>
                            <textarea id="seo_description" name="seo_description" rows="3" maxlength="160" class="{{ $inputClass }}">{{ $value('seo_description') }}</textarea>
                            <p class="{{ $helpClass }}">Optimal length: 70-160 characters.</p>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="seo_focus_keyword">Focus Keyword</label>
                            <input id="seo_focus_keyword" type="text" name="seo_focus_keyword" value="{{ $value('seo_focus_keyword') }}" placeholder="e.g. Serengeti safari packages" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="seo_secondary_keywords">Secondary Keywords</label>
                            <textarea id="seo_secondary_keywords" name="seo_secondary_keywords" rows="2" placeholder="One per line" class="{{ $inputClass }}">{{ $listText('seo_secondary_keywords') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="seo_slug">SEO Slug</label>
                            <input id="seo_slug" type="text" name="seo_slug" value="{{ $value('seo_slug') }}" maxlength="255" class="{{ $inputClass }} font-mono">
                            <p class="{{ $helpClass }}">Clean URL: lowercase, numbers, hyphens only.</p>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="seo_canonical_url">Canonical URL</label>
                            <input id="seo_canonical_url" type="url" name="seo_canonical_url" value="{{ $value('seo_canonical_url') }}" placeholder="https://twinasafaris.com/tours/..." class="{{ $inputClass }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}" for="seo_featured_image">SEO Featured Image</label>
                            <input id="seo_featured_image" type="url" name="seo_featured_image" value="{{ $value('seo_featured_image') }}" placeholder="https://twinasafaris.com/images/seo-image.jpg" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}" for="seo_image_alt_text">Image Alt Text <span class="text-amber-400">(5-125 chars)</span></label>
                            <input id="seo_image_alt_text" type="text" name="seo_image_alt_text" value="{{ $value('seo_image_alt_text') }}" maxlength="125" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>

                {{-- Social Media SEO --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Social Media SEO</h3>
                        <p class="{{ $helpClass }}">Open Graph and Twitter Card tags. Empty fields inherit from Basic SEO.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}" for="og_title">Open Graph Title</label>
                            <input id="og_title" type="text" name="og_title" value="{{ $value('og_title') }}" maxlength="60" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label class="{{ $labelClass }}" for="og_description">Open Graph Description</label>
                            <textarea id="og_description" name="og_description" rows="2" maxlength="160" class="{{ $inputClass }}">{{ $value('og_description') }}</textarea>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}" for="og_image">Open Graph Image</label>
                            <input id="og_image" type="url" name="og_image" value="{{ $value('og_image') }}" placeholder="https://twinasafaris.com/images/og-image.jpg" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label class="{{ $labelClass }}" for="twitter_title">Twitter Title</label>
                            <input id="twitter_title" type="text" name="twitter_title" value="{{ $value('twitter_title') }}" maxlength="60" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label class="{{ $labelClass }}" for="twitter_description">Twitter Description</label>
                            <textarea id="twitter_description" name="twitter_description" rows="2" maxlength="160" class="{{ $inputClass }}">{{ $value('twitter_description') }}</textarea>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}" for="twitter_image">Twitter Image</label>
                            <input id="twitter_image" type="url" name="twitter_image" value="{{ $value('twitter_image') }}" placeholder="https://twinasafaris.com/images/twitter-image.jpg" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>

                {{-- Search Engine Settings --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Search Engine Settings</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="{{ $labelClass }}">Robots Indexing</label>
                            <select name="robots_indexing" class="{{ $inputClass }}">
                                <option value="index, follow" {{ old('robots_indexing', $tour?->robots_indexing ?? 'index, follow') === 'index, follow' ? 'selected' : '' }}>Index, Follow</option>
                                <option value="noindex, follow" {{ old('robots_indexing', $tour?->robots_indexing) === 'noindex, follow' ? 'selected' : '' }}>Noindex, Follow</option>
                                <option value="index, nofollow" {{ old('robots_indexing', $tour?->robots_indexing) === 'index, nofollow' ? 'selected' : '' }}>Index, Nofollow</option>
                                <option value="noindex, nofollow" {{ old('robots_indexing', $tour?->robots_indexing) === 'noindex, nofollow' ? 'selected' : '' }}>Noindex, Nofollow</option>
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Canonical Mode</label>
                            <select name="canonical_mode" class="{{ $inputClass }}">
                                <option value="auto" {{ old('canonical_mode', $tour?->canonical_mode ?? 'auto') === 'auto' ? 'selected' : '' }}>Auto-generate</option>
                                <option value="custom" {{ old('canonical_mode', $tour?->canonical_mode) === 'custom' ? 'selected' : '' }}>Use Custom URL</option>
                            </select>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="sitemap_included" value="0">
                                <input type="checkbox" name="sitemap_included" value="1" @checked(old('sitemap_included', $tour?->sitemap_included ?? true)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span class="text-sm text-slate-200">Include in XML Sitemap</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Structured Data Toggles --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Structured Data (JSON-LD)</h3>
                        <p class="{{ $helpClass }}">Each schema can be switched off. Never invent ratings, reviews or availability.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach([
                            'schema_product' => 'Product',
                            'schema_offer' => 'Offer',
                            'schema_tourist_trip' => 'TouristTrip',
                            'schema_breadcrumb' => 'BreadcrumbList',
                            'schema_faq' => 'FAQPage (when FAQs exist)',
                            'schema_organization' => 'Organization (Twina Safaris)',
                        ] as $key => $label)
                            <label class="flex items-center gap-2 cursor-pointer rounded-xl border border-white/10 bg-[#061812]/70 p-3">
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $tour?->{$key} ?? true)) class="mt-0.5 w-4 h-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400">
                                <span class="text-sm text-slate-200">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Multilingual SEO --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Multilingual SEO</h3>
                        <p class="{{ $helpClass }}">Each supported language has its own meta fields. Images inherit unless overridden.</p>
                    </div>

                    <div class="space-y-4">
                        @php
                            $locales = \App\Helpers\LocaleHelper::translationOptions();
                        @endphp
                        @foreach($locales as $locale => $localeName)
                            <div class="rounded-xl border border-white/10 bg-[#061812]/50 p-4 space-y-3">
                                <h4 class="font-bold text-white capitalize">{{ $localeName }} ({{ $locale }})</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="{{ $labelClass }}">Meta Title</label>
                                        <input type="text" name="seo_translations[{{ $locale }}][meta_title]" value="{{ old('seo_translations.' . $locale . '.meta_title', $tour?->seo_translations[$locale]['meta_title'] ?? '') }}" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Meta Description</label>
                                        <textarea name="seo_translations[{{ $locale }}][meta_description]" rows="2" class="{{ $inputClass }}">{{ old('seo_translations.' . $locale . '.meta_description', $tour?->seo_translations[$locale]['meta_description'] ?? '') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Focus Keyword</label>
                                        <input type="text" name="seo_translations[{{ $locale }}][focus_keyword]" value="{{ old('seo_translations.' . $locale . '.focus_keyword', $tour?->seo_translations[$locale]['focus_keyword'] ?? '') }}" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">Secondary Keywords</label>
                                        <textarea name="seo_translations[{{ $locale }}][secondary_keywords]" rows="2" class="{{ $inputClass }}">{{ old('seo_translations.' . $locale . '.secondary_keywords', is_array($tour?->seo_translations[$locale]['secondary_keywords'] ?? null) ? implode("\n", $tour->seo_translations[$locale]['secondary_keywords']) : '') }}</textarea>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="{{ $labelClass }}">SEO Slug</label>
                                        <input type="text" name="seo_translations[{{ $locale }}][seo_slug]" value="{{ old('seo_translations.' . $locale . '.seo_slug', $tour?->seo_translations[$locale]['seo_slug'] ?? '') }}" class="{{ $inputClass }} font-mono">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">OG Title</label>
                                        <input type="text" name="seo_translations[{{ $locale }}][og_title]" value="{{ old('seo_translations.' . $locale . '.og_title', $tour?->seo_translations[$locale]['og_title'] ?? '') }}" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="{{ $labelClass }}">OG Description</label>
                                        <textarea name="seo_translations[{{ $locale }}][og_description]" rows="2" class="{{ $inputClass }}">{{ old('seo_translations.' . $locale . '.og_description', $tour?->seo_translations[$locale]['og_description'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- SEO Analysis --}}
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">SEO Analysis</h3>
                        <p class="{{ $helpClass }}">Internal score (0-100) with fix recommendations.</p>
                    </div>

                    <div class="rounded-2xl border border-amber-400/20 bg-amber-950/20 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-amber-300/80">SEO Score</p>
                                <p class="text-4xl font-black text-amber-300" id="seo-score">--</p>
                            </div>
                            <button type="button" @click="runSeoAnalysis()" class="px-4 py-2 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider">Run Analysis</button>
                        </div>
                        <div class="mt-4 h-3 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-amber-300 transition-all duration-500" id="seo-score-bar" style="width: 0%"></div>
                        </div>
                        <div id="seo-issues" class="mt-4 space-y-2 text-[11px] text-slate-300"></div>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- LOGISTICS --}}
            {{-- ================================================================ --}}
            <div x-show="tab === 'logistics'" x-cloak class="space-y-6">
                <div class="{{ $sectionClass }}">
                    <div>
                        <h3 class="font-serif text-xl text-white">Logistics &amp; Operational Details</h3>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="{{ $labelClass }}">What to Pack</label>
                            <textarea name="what_to_pack" rows="4" placeholder="One item per line (e.g. Neutral-colored clothing, Wide-brim hat, Binoculars...)" class="{{ $inputClass }}">{{ $listText('what_to_pack') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Visa &amp; Health Requirements</label>
                            <textarea name="visa_and_health" rows="4" placeholder="One item per line (e.g. Yellow fever certificate required, Malaria prophylaxis recommended...)" class="{{ $inputClass }}">{{ $listText('visa_and_health') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Cancellation Policy</label>
                            <textarea name="cancellation_policy" rows="5" placeholder="Full cancellation policy text..." class="{{ $inputClass }}">{{ $value('cancellation_policy') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Payment Terms</label>
                            <textarea name="payment_terms" rows="4" placeholder="Payment terms and conditions..." class="{{ $inputClass }}">{{ $value('payment_terms') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Emergency Contact</label>
                            @php
                                $emContactVal = old('emergency_contact', $tour?->emergency_contact);
                                $emContactStr = is_array($emContactVal)
                                    ? json_encode($emContactVal, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                    : (string) ($emContactVal ?? '');
                            @endphp
                            <textarea name="emergency_contact" rows="3" placeholder='JSON format: {"name": "John Doe", "phone": "+255...", "email": "..."}' class="{{ $inputClass }} font-mono">{{ $emContactStr }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Operator</label>
                            <input type="text" name="operator" value="{{ $value('operator', 'Twina Safaris - Platinum') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="{{ $labelClass }}">Assigned Guide</label>
                                <input type="text" name="assigned_guide" value="{{ $value('assigned_guide') }}" placeholder="e.g. Senior Guide Joseph" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label class="{{ $labelClass }}">Refund Policy</label>
                                <input type="text" name="refund_policy" value="{{ $value('refund_policy') }}" placeholder="e.g. Full refund 30 days before" class="{{ $inputClass }}">
                            </div>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Internal Notes (Confidential)</label>
                            <textarea name="internal_notes" rows="3" placeholder="Operational notes not visible to customers..." class="{{ $inputClass }}">{{ $value('internal_notes') }}</textarea>
                            <p class="{{ $helpClass }}">These notes are only visible to admins and will never be shown to customers.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Section Navigation: Back / Next --}}
        <div class="flex items-center justify-between gap-3 pt-4">
            <button type="button" @click="goToPrevTab()" :disabled="tab === tabKeys[0]"
                    class="px-5 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-xs font-bold disabled:opacity-30 disabled:cursor-not-allowed min-h-[44px]">
                ← Back
            </button>
            <span class="text-[11px] text-slate-500 font-mono" x-text="getCurrentTabIndex() + ' / ' + tabKeys.length"></span>
            <button type="button" @click="goToNextTab()" :disabled="tab === tabKeys[tabKeys.length - 1]"
                    class="px-5 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-xs font-bold disabled:opacity-30 disabled:cursor-not-allowed min-h-[44px]">
                Next →
            </button>
        </div>
    </div>

    {{-- Form Actions (Save Draft / Publish) --}}
    <div class="flex flex-col sm:flex-row gap-3 justify-end pt-4 border-t border-white/10">
        <button type="submit" name="save_action" value="draft" @click="document.getElementById('tour-save-action').value = 'draft'" class="px-6 py-3 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-sm font-bold min-h-[44px]" formnovalidate>
            Save Draft
        </button>
        <button type="submit" name="save_action" value="publish" @click="document.getElementById('tour-save-action').value = 'publish'; if (!validatePublish()) { $event.preventDefault(); }" class="btn-gold px-6 py-3 rounded-xl text-sm font-black uppercase tracking-wider min-h-[44px] flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Publish Tour
        </button>
    </div>
</form>

@if($tour?->exists)
    <form id="ai-translate-form" method="POST" action="{{ route('admin.tours.generate-translations', $tour) }}" class="hidden">
        @csrf
    </form>
    <form id="ai-translate-force-form" method="POST" action="{{ route('admin.tours.generate-translations', $tour) }}" class="hidden">
        @csrf
        <input type="hidden" name="force" value="1">
    </form>
@endif

@push('admin-scripts')
<script>
// Tour Editor Alpine Component
function tourEditor(initialData) {
    return {
        tab: initialData.tab,
        tabKeys: initialData.tabKeys,
        itinerary: initialData.itinerary || [],
        routeStops: initialData.routeStops || [],
        extras: initialData.extras || [],
        accommodationOptions: initialData.accommodationOptions || [],
        faqs: initialData.faqs || [],
        gallery: initialData.gallery || [],
        galleryLibrary: initialData.galleryLibrary || [],
        activitiesList: initialData.activitiesList || [],
        selectedActivityIds: initialData.selectedActivityIds || [],
        activitySearch: '',
        newMainActivityId: {},
        filteredActivities: [],
        activitiesByCategory: {},

        // Progress tracking
        filledTabs: {},
        _progressPercent: 0,

        init() {
            this.processActivities();
            this.updateProgress();
            this.$watch('itinerary', () => this.updateProgress());
            this.$watch('routeStops', () => this.updateProgress());
            this.$watch('extras', () => this.updateProgress());
            this.$watch('accommodationOptions', () => this.updateProgress());
            this.$watch('faqs', () => this.updateProgress());
            this.$watch('selectedActivityIds', () => this.updateProgress());
        },

        processActivities() {
            const grouped = {};
            this.activitiesList.forEach(act => {
                if (!grouped[act.category]) grouped[act.category] = [];
                grouped[act.category].push(act);
            });
            this.activitiesByCategory = grouped;
            this.filterActivities();
        },

        filterActivities() {
            const search = this.activitySearch.toLowerCase();
            const filtered = this.activitiesList.filter(act =>
                act.name.toLowerCase().includes(search)
            );
            this.filteredActivities = filtered;

            // Update grouped
            const grouped = {};
            filtered.forEach(act => {
                if (!grouped[act.category]) grouped[act.category] = [];
                grouped[act.category].push(act);
            });
            this.activitiesByCategory = grouped;
        },

        getActivityName(id) {
            const act = this.activitiesList.find(a => String(a.id) === String(id));
            return act ? act.name : 'Unknown';
        },

        addCustomActivity() {
            const input = this.$el.querySelector('input[name="custom_activity"]');
            const name = input?.value?.trim();
            if (name) {
                const tempId = 'custom_' + Date.now();
                this.activitiesList.push({ id: tempId, name: name, slug: name.toLowerCase().replace(/\s+/g, '-'), category: 'Custom' });
                if (!this.selectedActivityIds.includes(tempId)) {
                    this.selectedActivityIds.push(tempId);
                }
                this.processActivities();
                input.value = '';
                this.updateProgress();
            }
        },

        // Itinerary methods
        addItineraryDay() {
            this.itinerary.push({
                uid: Date.now() + Math.random(),
                title: '',
                destination: '',
                description: '',
                route: '',
                travel_time: '',
                distance: '',
                overnight_stay: '',
                accommodation_location: '',
                main_activity_ids: [],
                highlights: '',
                meals: [],
                images: [],
                day_route_map: '',
            });
            this.updateProgress();
        },

        removeItineraryDay(index) {
            this.itinerary.splice(index, 1);
            this.updateProgress();
        },

        moveItineraryDay(index, direction) {
            const newIndex = index + direction;
            if (newIndex >= 0 && newIndex < this.itinerary.length) {
                [this.itinerary[index], this.itinerary[newIndex]] = [this.itinerary[newIndex], this.itinerary[index]];
            }
        },

        addMainActivity(dayIndex) {
            const actId = this.newMainActivityId[dayIndex];
            if (actId && !this.itinerary[dayIndex].main_activity_ids.includes(actId)) {
                this.itinerary[dayIndex].main_activity_ids.push(actId);
                this.newMainActivityId[dayIndex] = '';
            }
        },

        removeMainActivity(dayIndex, actIndex) {
            this.itinerary[dayIndex].main_activity_ids.splice(actIndex, 1);
        },

        addDayImage(dayIndex, event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.itinerary[dayIndex].images.push({
                        url: e.target.result,
                        alt: ''
                    });
                    this.updateProgress();
                };
                reader.readAsDataURL(file);
            }
            event.target.value = '';
        },

        triggerDayImageUpload(dayIndex) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = (e) => this.addDayImage(dayIndex, e);
            input.click();
        },

        removeDayImage(dayIndex, imgIndex) {
            this.itinerary[dayIndex].images.splice(imgIndex, 1);
        },

        // Route stops
        addRouteStop() {
            this.routeStops.push({
                uid: Date.now() + Math.random(),
                title: '',
                day_number: 0,
                stop_type: 'stop',
                latitude: '',
                longitude: '',
                is_visible: true,
            });
            this.updateProgress();
        },

        removeRouteStop(index) {
            this.routeStops.splice(index, 1);
            this.updateProgress();
        },

        // Extras
        addExtra() {
            this.extras.push({
                uid: Date.now() + Math.random(),
                name: '',
                price: 0,
                description: '',
            });
            this.updateProgress();
        },

        removeExtra(index) {
            this.extras.splice(index, 1);
            this.updateProgress();
        },

        // Accommodation tiers
        addAccommodationTier() {
            this.accommodationOptions.push({
                uid: Date.now() + Math.random(),
                id: '',
                name: 'Mid-range',
                price: 0,
                lodges: '',
                image: '',
                is_active: true,
                is_default: false,
            });
            this.updateProgress();
        },

        removeAccommodationTier(index) {
            this.accommodationOptions.splice(index, 1);
            this.updateProgress();
        },

        // FAQs
        addFaq() {
            this.faqs.push({
                uid: Date.now() + Math.random(),
                question: '',
                answer: '',
            });
            this.updateProgress();
        },

        removeFaq(index) {
            this.faqs.splice(index, 1);
            this.updateProgress();
        },

        // Gallery
        removeGalleryImage(id) {
            if (confirm('Remove this gallery image?')) {
                fetch(`/admin/media/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                }).then(response => {
                    if (response.ok) {
                        this.galleryLibrary = this.galleryLibrary.filter(url => !url.includes(id));
                        this.updateProgress();
                    }
                });
            }
        },

        // Tab navigation
        getCurrentTabIndex() {
            return this.tabKeys.indexOf(this.tab) + 1;
        },

        goToPrevTab() {
            const idx = this.tabKeys.indexOf(this.tab);
            if (idx > 0) {
                this.tab = this.tabKeys[idx - 1];
                this.scrollToFormTop();
            }
        },

        goToNextTab() {
            const idx = this.tabKeys.indexOf(this.tab);
            if (idx < this.tabKeys.length - 1) {
                this.tab = this.tabKeys[idx + 1];
                this.scrollToFormTop();
            }
        },

        scrollToFormTop() {
            const form = document.getElementById('tour-form');
            if (form) {
                const top = form.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            }
        },

        // Publish validation: checks required fields and jumps to first missing section
        validatePublish() {
            const form = this.$el.closest('form') || this.$el;
            const required = [
                { tab: 'basic', selector: 'input[name="title"]', label: 'Tour Title' },
                { tab: 'basic', selector: 'select[name="category_id"]', label: 'Category' },
                { tab: 'basic', selector: 'select[name="tour_type_enum"]', label: 'Tour Type' },
                { tab: 'pricing', selector: 'input[name="price"]', label: 'From Price' },
                { tab: 'destination', selector: 'select[name="destination_id"]', label: 'Destination' },
                { tab: 'duration', selector: 'input[name="duration_days"]', label: 'Duration (Days)' },
                { tab: 'experience', selector: 'select[name="difficulty"]', label: 'Difficulty' },
            ];

            for (const req of required) {
                const el = form.querySelector(req.selector);
                const val = el?.value?.trim() || '';
                if (!val) {
                    this.tab = req.tab;
                    this.scrollToFormTop();
                    // Highlight the missing field
                    if (el) {
                        el.classList.add('ring-2', 'ring-rose-500');
                        setTimeout(() => el.classList.remove('ring-2', 'ring-rose-500'), 3000);
                        el.focus();
                    }
                    return false;
                }
            }
            return true;
        },

        // Progress calculation — reads actual form field values
        updateProgress() {
            const form = this.$el;
            if (!form) return;
            const getVal = (sel) => {
                const el = form.querySelector(sel);
                return el ? (el.value || '').trim() : '';
            };
            const getTextarea = (sel) => {
                const el = form.querySelector(sel);
                return el ? (el.value || '').trim() : '';
            };

            const tabs = {
                basic: () => getVal('input[name="title"]') !== '' && getVal('select[name="tour_type_enum"]') !== '',
                pricing: () => getVal('input[name="price"]') !== '',
                destination: () => getVal('select[name="destination_id"]') !== '',
                duration: () => getVal('input[name="duration_days"]') !== '',
                experience: () => getVal('select[name="difficulty"]') !== '',
                itinerary: () => this.itinerary.length > 0 && this.itinerary.some(d => d.title && d.title.trim() !== ''),
                'route-map': () => this.routeStops.length > 0,
                pickup: () => getVal('input[name="default_meeting_point_name"]') !== '',
                inclusions: () => getTextarea('textarea[name="inclusions"]') !== '' || getTextarea('textarea[name="exclusions"]') !== '',
                extras: () => this.extras.length > 0,
                accommodations: () => this.accommodationOptions.length > 0,
                faqs: () => this.faqs.length > 0,
                media: () => getVal('input[name="featured_image"]') !== '' || (this.galleryLibrary && this.galleryLibrary.length > 0),
                availability: () => getVal('select[name="departure_type"]') !== '',
                marketing: () => getVal('input[name="category_label"]') !== '',
                seo: () => getVal('input[name="seo_title"]') !== '' && getTextarea('textarea[name="seo_description"]') !== '',
                logistics: () => getTextarea('textarea[name="what_to_pack"]') !== '',
            };

            let filled = 0;
            let total = Object.keys(tabs).length;

            Object.keys(tabs).forEach(key => {
                const isFilled = tabs[key]();
                this.filledTabs[key] = isFilled;
                if (isFilled) filled++;
            });

            this._progressPercent = Math.round((filled / total) * 100);
        },

        get progressPercent() {
            return this._progressPercent;
        },

        set progressPercent(val) {
            this._progressPercent = val;
        },

        // SEO Analysis
        runSeoAnalysis() {
            const form = this.$el;
            const getVal = (sel) => {
                const el = form.querySelector(sel);
                return el ? (el.value || '') : '';
            };

            const checks = [
                { name: 'Meta title length (30-60)', check: () => {
                    const len = getVal('input[name="seo_title"]').length;
                    return len >= 30 && len <= 60;
                }, fix: 'Set meta title to 30-60 characters' },
                { name: 'Meta description length (70-160)', check: () => {
                    const len = getVal('textarea[name="seo_description"]').length;
                    return len >= 70 && len <= 160;
                }, fix: 'Set meta description to 70-160 characters' },
                { name: 'Focus keyword set', check: () => {
                    return getVal('input[name="seo_focus_keyword"]').trim() !== '';
                }, fix: 'Add a focus keyword' },
                { name: 'Focus keyword in title', check: () => {
                    const kw = getVal('input[name="seo_focus_keyword"]').toLowerCase();
                    const title = getVal('input[name="seo_title"]').toLowerCase();
                    return kw !== '' && title.includes(kw);
                }, fix: 'Use the focus keyword in the meta title' },
                { name: 'Focus keyword in description', check: () => {
                    const kw = getVal('input[name="seo_focus_keyword"]').toLowerCase();
                    const desc = getVal('textarea[name="seo_description"]').toLowerCase();
                    return kw !== '' && desc.includes(kw);
                }, fix: 'Use the focus keyword in the meta description' },
                { name: 'Focus keyword in slug', check: () => {
                    const kw = getVal('input[name="seo_focus_keyword"]').toLowerCase();
                    const slug = (getVal('input[name="seo_slug"]') || getVal('input[name="slug"]')).toLowerCase();
                    return kw !== '' && slug.includes(kw.replace(/\s+/g, '-'));
                }, fix: 'Include the focus keyword in the URL slug' },
                { name: 'Slug is clean (lowercase, hyphens)', check: () => {
                    const slug = getVal('input[name="seo_slug"]') || getVal('input[name="slug"]');
                    return slug !== '' && /^[a-z0-9-]+$/.test(slug);
                }, fix: 'Slug must be lowercase letters, numbers and hyphens only' },
                { name: 'Title differs from description', check: () => {
                    return getVal('input[name="seo_title"]') !== getVal('textarea[name="seo_description"]');
                }, fix: 'Make the title and description different' },
                { name: 'Featured image set', check: () => {
                    return getVal('input[name="featured_image"]').trim() !== '' || getVal('input[name="seo_featured_image"]').trim() !== '';
                }, fix: 'Set a featured or SEO image' },
                { name: 'Alt text (5-125 chars)', check: () => {
                    const alt = getVal('input[name="seo_image_alt_text"]');
                    return alt.length >= 5 && alt.length <= 125;
                }, fix: 'Add image alt text (5-125 characters)' },
                { name: 'Canonical URL valid', check: () => {
                    const url = getVal('input[name="seo_canonical_url"]');
                    return !url || /^https?:\/\//.test(url);
                }, fix: 'Canonical URL must start with http:// or https://' },
                { name: 'Page indexable (Published + Index)', check: () => {
                    const published = form.querySelector('input[name="is_published"]')?.checked;
                    const robots = getVal('select[name="robots_indexing"]');
                    return published && !robots.startsWith('noindex');
                }, fix: 'Set the tour to Published and robots to Index' },
                { name: 'Structured data has price & currency', check: () => {
                    return getVal('input[name="price"]').trim() !== '' && getVal('select[name="currency"]').trim() !== '';
                }, fix: 'Set price and currency for structured data' },
                { name: 'Itinerary images have alt text', check: () => {
                    if (!this.itinerary || this.itinerary.length === 0) return true;
                    for (const day of this.itinerary) {
                        if (!day.images || !Array.isArray(day.images)) continue;
                        for (const img of day.images) {
                            if (!img.alt || img.alt.trim().length < 5) return false;
                        }
                    }
                    return true;
                }, fix: 'Add alt text (5+ chars) to all itinerary images' },
                { name: 'Published translations are complete', check: () => {
                    const trInputs = form.querySelectorAll('input[name^="translations["][name$="[title]"]');
                    for (const titleInput of trInputs) {
                        if (titleInput.value.trim() === '') continue;
                        const localeMatch = titleInput.name.match(/translations\[([^\]]+)\]/);
                        if (!localeMatch) continue;
                        const locale = localeMatch[1];
                        const descInput = form.querySelector(`textarea[name="translations[${locale}][description]"]`);
                        if (!descInput || descInput.value.trim() === '') return false;
                    }
                    return true;
                }, fix: 'Complete title and description for all started translations' },
            ];

            let passed = 0;
            const issuesHtml = checks.map(c => {
                const result = c.check();
                if (result) passed++;
                return `<div class="flex items-start gap-2 ${result ? 'text-emerald-300' : 'text-rose-300'}">
                    <span class="shrink-0 font-bold">${result ? '\u2713' : '\u2717'}</span>
                    <span>${c.name}${!result ? ' \u2014 ' + c.fix : ''}</span>
                </div>`;
            }).join('');

            const score = Math.round((passed / checks.length) * 100);
            document.getElementById('seo-score').textContent = score;
            document.getElementById('seo-score-bar').style.width = score + '%';
            document.getElementById('seo-issues').innerHTML = issuesHtml;
        },

        // Suggest from package — fills only empty SEO fields
        suggestFromPackage() {
            const form = this.$el;
            const getVal = (sel) => {
                const el = form.querySelector(sel);
                return el ? (el.value || '') : '';
            };
            const setIfEmpty = (sel, val) => {
                const el = form.querySelector(sel);
                if (el && !el.value.trim() && val) el.value = val;
            };

            const title = getVal('input[name="title"]');
            const shortDesc = getVal('textarea[name="short_description"]');
            const destEl = form.querySelector('select[name="destination_id"] option:checked');
            const dest = destEl ? destEl.text : '';
            const typeEl = form.querySelector('select[name="tour_type_enum"] option:checked');
            const type = typeEl ? typeEl.text : '';

            setIfEmpty('input[name="seo_title"]', title.substring(0, 60));
            setIfEmpty('textarea[name="seo_description"]', shortDesc.substring(0, 160));

            // First suggestion for focus keyword: destination name
            if (!getVal('input[name="seo_focus_keyword"]') && dest) {
                setIfEmpty('input[name="seo_focus_keyword"]', dest.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim());
            }

            // Auto-generate slug from title
            if (!getVal('input[name="seo_slug"]') && title) {
                setIfEmpty('input[name="seo_slug"]', title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, ''));
            }

            this.runSeoAnalysis();
        },
    };
}
</script>
@endpush
