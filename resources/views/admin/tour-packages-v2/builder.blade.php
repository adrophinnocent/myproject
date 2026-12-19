@extends('admin.layouts.app')

@section('title', $tour ? 'Edit Tour Package V2 - '.$tour->title : 'Create Tour Package V2')
@section('page-title', $tour ? 'Edit Tour Package V2' : 'Create Tour Package V2')

@php
    $storedRouteStops = $tour?->routeStops->map(fn ($stop) => [
        'id' => $stop->id,
        'title' => $stop->title,
        'description' => $stop->description,
        'day_number' => $stop->day_number,
        'stop_type' => $stop->stop_type,
        'latitude' => $stop->latitude,
        'longitude' => $stop->longitude,
        'sort_order' => $stop->sort_order,
        'is_visible' => $stop->is_visible,
    ])->all() ?? [];
    $storedTranslations = collect($existingTranslations ?? [])->mapWithKeys(fn ($translation) => [
        $translation->locale => $translation->only([
            'title', 'short_description', 'description', 'itinerary', 'highlights', 'inclusions', 'exclusions', 'faqs',
        ]),
    ])->all();

    $sections = [
        ['title' => 'Basic Info', 'description' => 'Tour identity and public-facing copy.', 'fields' => [
            'title', 'slug', 'category_id', 'tour_type_enum', 'tour_type', 'operator', 'short_description', 'description', 'highlights',
        ]],
        ['title' => 'Pricing', 'description' => 'Base pricing, deposits, and traveler rates.', 'fields' => [
            'price', 'price_note', 'price_basis', 'child_price', 'child_discount_percent', 'group_discount',
            'deposit_required_percent', 'deposit_percent', 'currency', 'infant_price', 'resident_price', 'group_price', 'net_cost',
            'pricing_mode',
        ]],
        ['title' => 'Trip Details', 'description' => 'Destinations, route endpoints, duration, and schedule.', 'fields' => [
            'destination_id', 'destinations', 'region', 'country', 'starts_in', 'ends_in', 'departure_location', 'return_location',
            'location_name', 'duration_days', 'duration_nights', 'nights', 'duration_type', 'start_time', 'end_time',
            'departure_time', 'start_date', 'end_date',
        ]],
        ['title' => 'Experience', 'description' => 'Group size, accessibility, accommodation style, and interests.', 'fields' => [
            'group_size_min', 'group_size_max', 'difficulty_level', 'difficulty', 'fitness_level', 'accommodation_type',
            'min_age', 'max_age', 'child_age_brackets', 'languages_offered', 'activities', 'best_time_to_go',
        ]],
        ['title' => 'Itinerary', 'description' => 'Day-by-day plan as a JSON list of itinerary objects.', 'fields' => ['itinerary']],
        ['title' => 'Route Map', 'description' => 'Map embed and ordered route stops. Existing stop IDs preserve row identity.', 'fields' => [
            'map_location', 'route_stops', 'latitude', 'longitude',
        ]],
        ['title' => 'Meeting & Pickup', 'description' => 'Meeting point, pickup coverage, and transport arrangements.', 'fields' => [
            'meeting_point', 'pickup_options', 'pickup_included', 'airport_pickup', 'transport_included', 'transport_type',
            'default_meeting_point_name', 'meeting_point_address', 'meeting_point_latitude', 'meeting_point_longitude',
            'meeting_point_google_maps_url', 'pickup_pricing_type', 'pickup_fee', 'pickup_area_name', 'pickup_time_info',
            'dropoff_arrangements', 'pickup_instructions', 'pickup_locations',
        ]],
        ['title' => 'Inclusions & Exclusions', 'description' => 'What guests receive and should prepare.', 'fields' => [
            'inclusions', 'exclusions', 'what_to_bring', 'good_to_know', 'what_to_pack', 'visa_and_health',
        ]],
        ['title' => 'Optional Extras', 'description' => 'Additional activities, add-ons, and guest policies.', 'fields' => [
            'extras', 'cancellation_policy', 'refund_policy', 'weather_policy',
        ]],
        ['title' => 'Accommodation Tiers', 'description' => 'Tier IDs map to existing child packages and retain their URLs and publication state.', 'fields' => [
            'accommodation_options',
        ]],
        ['title' => 'FAQs', 'description' => 'Guest questions and answers as a JSON list.', 'fields' => ['faqs']],
        ['title' => 'Media', 'description' => 'Featured image, gallery, video, and brochure.', 'fields' => [
            'featured_image', 'video_url', 'brochure_path', 'featured_image_upload', 'brochure_upload', 'gallery_images',
        ]],
        ['title' => 'Availability', 'description' => 'Departure schedule, seasonal pricing, and booking cutoffs.', 'fields' => [
            'departure_type', 'spots_per_departure', 'available_from', 'available_until', 'dates_not_available',
            'available_slots', 'seasonal_tag', 'seasonal_pricing', 'availability_dates', 'booking_deadline_days',
            'availability_notes', 'capacity_per_day', 'cutoff_hours', 'confirmation_mode',
        ]],
        ['title' => 'Marketing', 'description' => 'Highlights, promotional placement, reviews, and publication flags.', 'fields' => [
            'category_label', 'feature_on_home', 'promo_line', 'rating', 'number_of_reviews', 'customer_quote',
            'customer_quote_author', 'is_published', 'is_featured', 'is_bestseller', 'is_new', 'limited_offer', 'sort_order',
        ]],
        ['title' => 'Translations', 'description' => 'Localized tour content keyed by locale.', 'fields' => ['translations']],
        ['title' => 'SEO & Social', 'description' => 'Search metadata, canonical rules, social cards, and structured data.', 'fields' => [
            'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots_indexing', 'og_title', 'og_description',
            'og_image', 'focus_keyword', 'seo_title', 'seo_description', 'seo_focus_keyword', 'seo_secondary_keywords', 'seo_slug',
            'seo_canonical_url', 'seo_featured_image', 'seo_image_alt_text', 'twitter_title', 'twitter_description', 'twitter_image',
            'canonical_mode', 'sitemap_included', 'schema_product', 'schema_offer', 'schema_tourist_trip', 'schema_breadcrumb',
            'schema_faq', 'schema_organization', 'seo_translations',
        ]],
        ['title' => 'Logistics & Policies', 'description' => 'Operational information for administrators and guests.', 'fields' => [
            'special_notes', 'assigned_guide', 'payment_terms', 'emergency_contact', 'internal_notes', 'views_count',
        ]],
    ];

    $fillableFields = (new \App\Models\Tour())->getFillable();
    $configuredFields = [];
    foreach ($sections as $section) {
        $configuredFields = array_merge($configuredFields, $section['fields']);
    }
    $unassignedFields = array_values(array_diff($fillableFields, $configuredFields));
    $sections[16]['fields'] = array_values(array_unique(array_merge($sections[16]['fields'], $unassignedFields)));

    $arrayFields = [
        'highlights', 'itinerary', 'inclusions', 'exclusions', 'faqs', 'what_to_bring', 'good_to_know', 'activities',
        'best_time_to_go', 'seasonal_pricing', 'availability_dates', 'languages_offered', 'pickup_locations', 'extras',
        'accommodation_options', 'destinations', 'dates_not_available', 'seo_secondary_keywords', 'seo_translations',
        'what_to_pack', 'visa_and_health', 'emergency_contact', 'pickup_options', 'child_age_brackets', 'route_stops',
        'translations',
    ];
    $lineFields = [
        'highlights', 'inclusions', 'exclusions', 'what_to_bring', 'good_to_know', 'what_to_pack', 'visa_and_health',
        'best_time_to_go', 'languages_offered', 'dates_not_available', 'seo_secondary_keywords', 'destinations', 'pickup_options',
    ];
    $textareaFields = [
        'description', 'price_note', 'special_notes', 'map_location', 'meeting_point_address', 'dropoff_arrangements',
        'pickup_instructions', 'availability_notes', 'customer_quote', 'cancellation_policy', 'refund_policy', 'weather_policy',
        'payment_terms', 'internal_notes', 'meta_description', 'og_description', 'seo_description', 'twitter_description',
    ];
    $numberFields = [
        'price', 'child_price', 'child_discount_percent', 'group_discount', 'deposit_required_percent', 'deposit_percent',
        'infant_price', 'resident_price', 'group_price', 'net_cost', 'duration_days', 'duration_nights', 'nights',
        'group_size_min', 'group_size_max', 'min_age', 'max_age', 'latitude', 'longitude', 'meeting_point_latitude',
        'meeting_point_longitude', 'pickup_fee', 'rating', 'number_of_reviews', 'spots_per_departure', 'available_slots',
        'booking_deadline_days', 'capacity_per_day', 'cutoff_hours', 'sort_order', 'views_count',
    ];
    $decimalFields = [
        'price', 'child_price', 'child_discount_percent', 'group_discount', 'deposit_required_percent', 'infant_price',
        'resident_price', 'group_price', 'net_cost', 'pickup_fee', 'rating', 'latitude', 'longitude',
        'meeting_point_latitude', 'meeting_point_longitude',
    ];
    $booleanFields = [
        'pickup_included', 'airport_pickup', 'transport_included', 'feature_on_home', 'is_published', 'is_featured',
        'is_bestseller', 'is_new', 'limited_offer', 'sitemap_included', 'schema_product', 'schema_offer',
        'schema_tourist_trip', 'schema_breadcrumb', 'schema_faq', 'schema_organization',
    ];
    $dateFields = ['start_date', 'end_date', 'available_from', 'available_until'];
    $selectOptions = [
        'tour_type_enum' => [
            'safari_tours' => 'Safari Tours', 'kilimanjaro_trekking' => 'Kilimanjaro Trekking',
            'zanzibar_holidays' => 'Zanzibar Holidays', 'luxury_safaris' => 'Luxury Safaris',
            'family_safaris' => 'Family Safaris', 'honeymoon_safaris' => 'Honeymoon Safaris',
            'day_trips' => 'Day Trips', 'group_tours' => 'Group Tours', 'safari' => 'Safari', 'day_trip' => 'Day Trip',
        ],
        'price_basis' => ['base_price' => 'Base price', 'double_room' => 'Double room', 'single_room' => 'Single room', 'shared_room' => 'Shared room'],
        'currency' => ['USD' => 'USD', 'TZS' => 'TZS', 'EUR' => 'EUR', 'GBP' => 'GBP'],
        'difficulty' => ['easy' => 'Easy', 'moderate' => 'Moderate', 'challenging' => 'Challenging', 'strenuous' => 'Strenuous'],
        'fitness_level' => ['low' => 'Low', 'moderate' => 'Moderate', 'high' => 'High', 'very_high' => 'Very high'],
        'departure_type' => ['every_day' => 'Every day', 'fixed_dates' => 'Fixed dates', 'on_request' => 'On request'],
        'pickup_pricing_type' => ['included' => 'Included', 'additional_charge' => 'Additional charge', 'area_based_free_or_charge' => 'Area-based'],
        'canonical_mode' => ['auto' => 'Automatic', 'custom' => 'Custom'],
        'robots_indexing' => ['index' => 'Index', 'noindex' => 'No index'],
    ];

    $initialSection = 0;
    foreach ($sections as $sectionIndex => $section) {
        foreach ($errors->keys() as $errorKey) {
            foreach ($section['fields'] as $field) {
                if ($errorKey === $field || str_starts_with($errorKey, $field.'.')) {
                    $initialSection = $sectionIndex;
                    break 3;
                }
            }
        }
    }
    $initialSection = (int) old('_section', $initialSection);
    $initialSection = max(0, min($initialSection, count($sections) - 1));
@endphp

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-gradient-to-r from-[#0d2818] via-[#061812] to-[#0d2818] p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-1 flex items-center gap-2">
                <span class="rounded-full border border-amber-400/30 bg-amber-500/20 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest text-amber-300">V2 Builder</span>
                <span class="text-xs text-slate-400">{{ $tour ? 'Editing existing tour' : 'New tour draft' }}</span>
            </div>
            <h2 class="font-serif text-2xl font-bold text-white">{{ $tour ? 'Edit Tour Package' : 'Create Tour Package' }}</h2>
            <p class="mt-1 text-xs text-slate-400">17 sections · Tour is the source of truth · Accommodation tiers sync to existing child packages</p>
        </div>
        <a href="{{ route('admin.tour-packages-v2.index') }}" class="rounded-xl border border-white/15 px-4 py-2.5 text-xs font-bold text-slate-200 hover:bg-white/5">Back to packages</a>
    </div>

    @if(session('success'))
        <div role="status" class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div role="alert" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            <p class="font-bold">Please review the highlighted fields.</p>
            <ul class="mt-2 list-inside list-disc text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="tour-package-v2-form" method="POST" action="{{ $tour?->exists ? route('admin.tour-packages-v2.update', $tour) : route('admin.tour-packages-v2.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if($tour?->exists)
            @method('PUT')
        @endif
        <input type="hidden" name="_submission_token" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
        <input type="hidden" name="_section" id="current-section" value="{{ $initialSection }}">
        <input type="hidden" name="save_action" id="save-action" value="draft">

        <div class="grid gap-5 lg:grid-cols-[250px_minmax(0,1fr)]">
            <nav aria-label="Tour package sections" class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:block lg:space-y-1">
                @foreach($sections as $sectionIndex => $section)
                    @php
                        $hasSectionError = false;
                        foreach ($errors->keys() as $errorKey) {
                            foreach ($section['fields'] as $field) {
                                if ($errorKey === $field || str_starts_with($errorKey, $field.'.')) {
                                    $hasSectionError = true;
                                    break 2;
                                }
                            }
                        }
                    @endphp
                    <button type="button" data-section-nav="{{ $sectionIndex }}" aria-current="{{ $initialSection === $sectionIndex ? 'step' : 'false' }}"
                        class="flex min-h-11 w-full items-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-left text-[11px] font-bold transition hover:bg-white/5 {{ $initialSection === $sectionIndex ? 'border-amber-400/40 bg-amber-500/10 text-amber-200' : 'text-slate-300' }}">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-[10px]">{{ $sectionIndex + 1 }}</span>
                        <span class="min-w-0 flex-1">{{ $section['title'] }}</span>
                        @if($hasSectionError)<span class="h-2 w-2 shrink-0 rounded-full bg-rose-400" aria-label="Contains validation errors"></span>@endif
                    </button>
                @endforeach
            </nav>

            <main class="min-w-0 rounded-2xl border border-white/10 bg-[#071a13] p-4 sm:p-6">
                @foreach($sections as $sectionIndex => $section)
                    <section data-section-panel="{{ $sectionIndex }}" @if($sectionIndex !== $initialSection) hidden @endif aria-labelledby="section-heading-{{ $sectionIndex }}">
                        <div class="mb-5 border-b border-white/10 pb-4">
                            <p class="text-[10px] font-black uppercase tracking-widest text-amber-300">Section {{ $sectionIndex + 1 }} of {{ count($sections) }}</p>
                            <h3 id="section-heading-{{ $sectionIndex }}" class="mt-1 font-serif text-xl text-white">{{ $section['title'] }}</h3>
                            <p class="mt-1 text-xs text-slate-400">{{ $section['description'] }}</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach($section['fields'] as $field)
                                @php
                                    $defaultValue = match ($field) {
                                        'route_stops' => $storedRouteStops,
                                        'translations' => $storedTranslations,
                                        default => $tour?->{$field},
                                    };
                                    $rawValue = old($field, $defaultValue);
                                    $label = \Illuminate\Support\Str::headline(str_replace('_', ' ', $field));
                                    $wide = in_array($field, ['description', 'highlights', 'itinerary', 'route_stops', 'map_location', 'pickup_locations', 'inclusions', 'exclusions', 'what_to_bring', 'good_to_know', 'what_to_pack', 'visa_and_health', 'extras', 'accommodation_options', 'faqs', 'translations', 'seasonal_pricing', 'availability_dates', 'emergency_contact', 'internal_notes', 'meta_description', 'og_description', 'seo_description', 'twitter_description', 'customer_quote', 'cancellation_policy', 'refund_policy', 'weather_policy', 'payment_terms', 'special_notes', 'dropoff_arrangements', 'pickup_instructions', 'availability_notes'], true);
                                    $fieldClass = $wide ? 'md:col-span-2' : '';
                                    $inputClass = 'mt-1 w-full rounded-xl border border-white/10 bg-[#061812] px-3.5 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400/40';
                                @endphp

                                @if(in_array($field, ['featured_image_upload', 'brochure_upload', 'gallery_images'], true))
                                    <div class="{{ in_array($field, ['gallery_images'], true) ? 'md:col-span-2' : '' }}">
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $field === 'featured_image_upload' ? 'Upload featured image' : ($field === 'brochure_upload' ? 'Upload PDF brochure' : 'Upload gallery images') }}</label>
                                        <input id="{{ $field }}" name="{{ $field }}{{ $field === 'gallery_images' ? '[]' : '' }}" type="file" class="{{ $inputClass }} file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500/20 file:px-3 file:py-2 file:text-xs file:font-bold file:text-amber-200" @if($field === 'gallery_images') multiple accept="image/*" @elseif($field === 'featured_image_upload') accept="image/*" @else accept="application/pdf" @endif>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                    </div>
                                @elseif($field === 'category_id' || $field === 'destination_id')
                                    <div>
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }}</label>
                                        <select id="{{ $field }}" name="{{ $field }}" class="{{ $inputClass }}">
                                            <option value="">Select {{ strtolower($label) }}</option>
                                            @foreach($field === 'category_id' ? $categories : $destinations as $option)
                                                <option value="{{ $option->id }}" @selected((string) $rawValue === (string) $option->id)>{{ $option->name }}</option>
                                            @endforeach
                                        </select>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                    </div>
                                @elseif(isset($selectOptions[$field]))
                                    <div>
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }} @if(in_array($field, ['tour_type_enum'], true))<span class="text-rose-300">*</span>@endif</label>
                                        <select id="{{ $field }}" name="{{ $field }}" class="{{ $inputClass }}">
                                            <option value="">Select {{ strtolower($label) }}</option>
                                            @foreach($selectOptions[$field] as $optionValue => $optionLabel)
                                                <option value="{{ $optionValue }}" @selected((string) $rawValue === (string) $optionValue)>{{ $optionLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                    </div>
                                @elseif(in_array($field, $booleanFields, true))
                                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.02] px-3.5 py-3 text-sm text-slate-200">
                                        <input type="hidden" name="{{ $field }}" value="0">
                                        <input id="{{ $field }}" type="checkbox" name="{{ $field }}" value="1" class="h-4 w-4 rounded border-white/20 bg-[#061812] text-amber-500 focus:ring-amber-400" @checked((bool) $rawValue)>
                                        <span>{{ $label }}</span>
                                    </label>
                                @elseif(in_array($field, $arrayFields, true))
                                    @php
                                        if (in_array($field, $lineFields, true)) {
                                            $displayValue = is_array($rawValue)
                                                ? implode("\n", array_map(fn ($item) => is_scalar($item) ? (string) $item : '', $rawValue))
                                                : (is_string($rawValue) ? $rawValue : '');
                                        } else {
                                            $displayValue = is_array($rawValue)
                                                ? json_encode($rawValue, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                                                : (is_string($rawValue) ? $rawValue : '');
                                        }
                                    @endphp
                                    <div class="{{ $fieldClass }}">
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }}</label>
                                        <textarea id="{{ $field }}" name="{{ $field }}" rows="{{ $field === 'itinerary' || $field === 'route_stops' || $field === 'accommodation_options' ? 12 : 5 }}" class="{{ $inputClass }} font-mono text-xs" placeholder="{{ in_array($field, $lineFields, true) ? 'One item per line' : 'Enter a JSON array or object' }}">{{ $displayValue }}</textarea>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                        @if(in_array($field, ['itinerary', 'route_stops', 'accommodation_options', 'extras', 'faqs', 'translations'], true))
                                            <p class="mt-1 text-[10px] text-slate-500">Use valid JSON. Existing IDs should be retained when editing.</p>
                                        @endif
                                    </div>
                                @elseif(in_array($field, $textareaFields, true))
                                    <div class="{{ $fieldClass }}">
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }} @if(in_array($field, ['title'], true))<span class="text-rose-300">*</span>@endif</label>
                                        <textarea id="{{ $field }}" name="{{ $field }}" rows="{{ $field === 'description' || $field === 'internal_notes' ? 6 : 3 }}" class="{{ $inputClass }}">{{ is_scalar($rawValue) ? $rawValue : '' }}</textarea>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                    </div>
                                @else
                                    @php
                                        $type = in_array($field, $dateFields, true) ? 'date' : (in_array($field, $numberFields, true) ? 'number' : 'text');
                                        $step = in_array($field, $decimalFields, true) ? '0.01' : '1';
                                        if ($rawValue instanceof \DateTimeInterface) {
                                            $rawValue = $rawValue->format($type === 'date' ? 'Y-m-d' : 'H:i');
                                        }
                                    @endphp
                                    <div>
                                        <label for="{{ $field }}" class="block text-[10px] font-black uppercase tracking-widest text-amber-300/80">{{ $label }} @if(in_array($field, ['title', 'price', 'duration_days'], true))<span class="text-rose-300">*</span>@endif</label>
                                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ is_scalar($rawValue) ? $rawValue : '' }}" class="{{ $inputClass }}" @if($type === 'number') step="{{ $step }}" min="0" @endif>
                                        @error($field)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        @if($sectionIndex === 11 && $tour?->featured_image)
                            <div class="mt-5 flex items-center gap-4 rounded-xl border border-white/10 p-3">
                                <img src="{{ $tour->featured_image_url }}" alt="Current featured image" class="h-20 w-28 rounded-lg object-cover">
                                <div class="text-xs text-slate-300">Current featured image <code class="block break-all text-[10px] text-slate-500">{{ $tour->featured_image }}</code></div>
                            </div>
                        @endif

                        <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-4">
                            <button type="button" data-section-previous class="rounded-xl border border-white/15 px-4 py-2.5 text-xs font-bold text-slate-200 hover:bg-white/5">Previous</button>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">{{ $sectionIndex + 1 }} / {{ count($sections) }}</span>
                            <button type="button" data-section-next class="rounded-xl border border-amber-400/30 bg-amber-500/10 px-4 py-2.5 text-xs font-bold text-amber-200 hover:bg-amber-500/20">Next section</button>
                        </div>
                    </section>
                @endforeach
            </main>
        </div>

        <div class="sticky bottom-0 z-10 mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 bg-[#061812]/95 p-4 shadow-xl backdrop-blur">
            <p class="text-[11px] text-slate-400">Drafts can be incomplete. Publishing validates the required public fields.</p>
            <div class="flex flex-wrap gap-2">
                @if($tour?->exists)
                    <a href="{{ route('admin.tour-packages-v2.preview', $tour) }}" target="_blank" rel="noopener" class="rounded-xl border border-white/15 px-4 py-2.5 text-xs font-bold text-slate-200 hover:bg-white/5">Preview</a>
                @endif
                <button type="submit" data-save-action="draft" class="rounded-xl border border-white/20 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-slate-100 hover:bg-white/5" formnovalidate>Save Draft</button>
                <button type="submit" data-save-action="publish" class="rounded-xl bg-amber-500 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-[#071a13] hover:bg-amber-400">Publish</button>
            </div>
        </div>
    </form>
</div>

@push('admin-scripts')
<script>
(() => {
    const form = document.getElementById('tour-package-v2-form');
    if (!form) return;

    const panels = Array.from(form.querySelectorAll('[data-section-panel]'));
    const navigation = Array.from(form.querySelectorAll('[data-section-nav]'));
    const sectionInput = document.getElementById('current-section');
    const actionInput = document.getElementById('save-action');
    let activeSection = Number(sectionInput.value || 0);

    const showSection = (index) => {
        activeSection = Math.max(0, Math.min(index, panels.length - 1));
        sectionInput.value = String(activeSection);
        panels.forEach((panel, panelIndex) => {
            panel.hidden = panelIndex !== activeSection;
        });
        navigation.forEach((button, buttonIndex) => {
            const active = buttonIndex === activeSection;
            button.setAttribute('aria-current', active ? 'step' : 'false');
            button.classList.toggle('border-amber-400/40', active);
            button.classList.toggle('bg-amber-500/10', active);
            button.classList.toggle('text-amber-200', active);
            button.classList.toggle('text-slate-300', !active);
        });
    };

    navigation.forEach((button) => {
        button.addEventListener('click', () => showSection(Number(button.dataset.sectionNav)));
    });
    form.querySelectorAll('[data-section-previous]').forEach((button) => {
        button.addEventListener('click', () => showSection(activeSection - 1));
    });
    form.querySelectorAll('[data-section-next]').forEach((button) => {
        button.addEventListener('click', () => showSection(activeSection + 1));
    });
    form.querySelectorAll('[data-save-action]').forEach((button) => {
        button.addEventListener('click', () => {
            if (actionInput) actionInput.value = button.dataset.saveAction;
        });
    });

    form.addEventListener('submit', () => {
        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';
        
        // Update button UI without blocking
        const buttons = form.querySelectorAll('[data-save-action]');
        buttons.forEach(btn => {
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';
            if (btn.dataset.saveAction === actionInput.value) {
                btn.textContent = btn.dataset.saveAction === 'publish' ? 'Publishing...' : 'Saving...';
            }
        });
    });

    showSection(activeSection);
})();
</script>
@endpush
@endsection
