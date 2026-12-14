<?php

namespace App\Http\Requests\Admin;

use App\Models\Tour;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourPackageV2Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach ([
            'highlights',
            'inclusions',
            'exclusions',
            'what_to_bring',
            'good_to_know',
            'what_to_pack',
            'visa_and_health',
            'dates_not_available',
            'seo_secondary_keywords',
            'languages_offered',
            'destinations',
            'dates_not_available',
            'pickup_options',
        ] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    $merge[$field] = $decoded;
                    continue;
                }

                $merge[$field] = array_values(array_filter(
                    array_map('trim', preg_split($field === 'languages_offered' ? '/[,;\r\n]+/' : '/\r\n|\r|\n/', $value) ?: []),
                    fn ($item) => $item !== ''
                ));
            }
        }

        foreach ([
            'itinerary', 'activities', 'pickup_locations', 'seasonal_pricing', 'availability_dates',
            'route_stops', 'accommodation_options', 'extras', 'faqs', 'translations', 'gallery',
            'child_age_brackets', 'emergency_contact', 'seo_translations',
        ] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    $merge[$field] = $decoded;
                }
            }
        }

        foreach (['inclusions_raw' => 'inclusions', 'exclusions_raw' => 'exclusions', 'what_to_bring_raw' => 'what_to_bring', 'good_to_know_raw' => 'good_to_know'] as $input => $field) {
            $value = $this->input($input);
            if (is_string($value)) {
                $merge[$field] = array_values(array_filter(
                    array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: []),
                    fn ($item) => $item !== ''
                ));
            }
        }

        if (is_array($this->input('accommodation_options'))) {
            $options = $this->input('accommodation_options');
            foreach ($options as $index => $option) {
                if (! is_array($option) || ! is_string($option['lodges'] ?? null)) {
                    continue;
                }

                $options[$index]['hotels'] = array_values(array_filter(
                    array_map('trim', preg_split('/\r\n|\r|\n/', $option['lodges']) ?: []),
                    fn ($item) => $item !== ''
                ));
            }
            $merge['accommodation_options'] = $options;
        }

        foreach ([
            'price', 'child_price', 'child_discount_percent', 'group_discount', 'deposit_required_percent',
            'resident_price', 'group_price', 'net_cost',
            'meeting_point_latitude', 'meeting_point_longitude', 'rating',
        ] as $field) {
            $value = $this->input($field);
            if (is_string($value) && trim($value) === '') {
                $merge[$field] = null;
            }
        }

        foreach (['pickup_fee', 'infant_price'] as $field) {
            $value = $this->input($field);
            if ($this->exists($field) && ($value === null || (is_string($value) && trim($value) === ''))) {
                $merge[$field] = 0;
            }
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        $saveAction = $this->input('save_action', 'draft');
        $isPublish = $saveAction === 'publish';
        $tour = $this->route('tour');
        $tourId = $tour instanceof Tour ? $tour->getKey() : null;
        $slugRule = Rule::unique('tours', 'slug');
        if ($tourId !== null) {
            $slugRule->ignore($tourId);
        }

        $rules = [
            'save_action' => 'nullable|string|in:draft,publish',
            '_submission_token' => 'nullable|string|max:255',
            'title' => $isPublish ? 'required|string|max:255' : 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'short_description' => $isPublish ? 'required|string|max:160' : 'nullable|string|max:160',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'price' => $isPublish ? 'required|numeric|min:0' : 'nullable|numeric|min:0',
            'price_note' => 'nullable|string',
            'price_basis' => 'nullable|in:base_price,double_room,single_room,shared_room',
            'child_price' => 'nullable|numeric|min:0',
            'child_discount_percent' => 'nullable|numeric|min:0|max:100',
            'deposit_required_percent' => 'nullable|numeric|min:0|max:100',
            'child_age_brackets' => 'nullable|array',
            'group_discount' => 'nullable|numeric|min:0',
            'deposit_percent' => 'nullable|integer|min:0|max:100',
            'currency' => 'nullable|string|max:3',
            'duration_days' => $isPublish ? 'required|integer|min:1|max:365' : 'nullable|integer|min:1|max:365',
            'duration_nights' => 'nullable|integer|min:0|max:365',
            'nights' => 'nullable|integer|min:0|max:365',
            'group_size_min' => 'nullable|integer|min:1|max:1000',
            'group_size_max' => 'nullable|integer|min:1|max:1000',
            'difficulty_level' => 'nullable|string',
            'difficulty' => 'nullable|in:easy,moderate,challenging,strenuous',
            'fitness_level' => 'nullable|in:low,moderate,high,very_high',
            'tour_type' => 'nullable|string',
            'tour_type_enum' => $isPublish ? 'required|string|max:30' : 'nullable|string|max:30',
            'accommodation_type' => 'nullable|string',
            'transport_type' => 'nullable|string',
            'departure_location' => 'nullable|string',
            'departure_time' => 'nullable|string',
            'meeting_point' => 'nullable|string',
            'pickup_included' => 'nullable',
            'airport_pickup' => 'nullable',
            'transport_included' => 'nullable',
            'map_location' => 'nullable|string',
            'assigned_guide' => 'nullable|string',
            'languages_offered' => 'nullable|array',
            'special_notes' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'available_slots' => 'nullable|integer|min:0',
            'seasonal_tag' => 'nullable|string',
            'seasonal_pricing' => 'nullable|array',
            'availability_dates' => 'nullable|array',
            'booking_deadline_days' => 'nullable|integer|min:0',
            'min_age' => 'nullable|integer|min:0|max:120',
            'max_age' => 'nullable|integer|min:0|max:120',
            'itinerary' => 'nullable|array',
            'itinerary.*.title' => 'nullable|string|max:255',
            'itinerary.*.destination' => 'nullable|string|max:255',
            'itinerary.*.description' => 'nullable|string',
            'itinerary.*.route' => 'nullable|string|max:255',
            'itinerary.*.travel_time' => 'nullable|string|max:100',
            'itinerary.*.distance' => 'nullable|numeric|min:0',
            'itinerary.*.overnight_stay' => 'nullable|string|max:255',
            'itinerary.*.accommodation_location' => 'nullable|string|max:255',
            'itinerary.*.main_activity_ids' => 'nullable|array',
            'itinerary.*.main_activity_ids.*' => 'nullable|integer',
            'itinerary.*.highlights' => 'nullable',
            'itinerary.*.meals' => 'nullable|array',
            'itinerary.*.meals.*' => 'nullable|string|max:30',
            'itinerary.*.images' => 'nullable|array',
            'itinerary.*.images.*.url' => 'nullable|string|max:1000',
            'itinerary.*.images.*.alt' => 'nullable|string|max:255',
            'itinerary.*.day_route_map' => 'nullable|string',
            'inclusions' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'faqs' => 'nullable|array',
            'what_to_bring' => 'nullable|array',
            'good_to_know' => 'nullable|array',
            'activities' => 'nullable|array',
            'best_time_to_go' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
            'brochure_upload' => 'nullable|file|mimes:pdf|max:10240',
            'video_url' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'category_id' => $isPublish ? 'required|exists:categories,id' : 'nullable|exists:categories,id',
            'destination_id' => $isPublish ? 'required|exists:destinations,id' : 'nullable|exists:destinations,id',
            'is_published' => 'nullable',
            'is_featured' => 'nullable',
            'is_bestseller' => 'nullable',
            'is_new' => 'nullable',
            'limited_offer' => 'nullable',
            'availability_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'gallery_images.*' => 'nullable|image|max:10240',
            'translations' => 'nullable|array',
            'pickup_locations' => 'nullable|array',
            'pickup_options' => 'nullable|array',
            'default_meeting_point_name' => 'nullable|string|max:255',
            'meeting_point_address' => 'nullable|string',
            'meeting_point_latitude' => 'nullable|numeric|between:-90,90',
            'meeting_point_longitude' => 'nullable|numeric|between:-180,180',
            'meeting_point_google_maps_url' => 'nullable|string|max:1000',
            'pickup_pricing_type' => 'nullable|in:included,additional_charge,area_based_free_or_charge',
            'pickup_fee' => 'nullable|numeric|min:0',
            'pickup_area_name' => 'nullable|string|max:255',
            'pickup_time_info' => 'nullable|string|max:255',
            'dropoff_arrangements' => 'nullable|string',
            'pickup_instructions' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:255',
            'robots_indexing' => 'nullable|string|max:50',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
            'extras' => 'nullable|array',
            'cancellation_policy' => 'nullable|string',
            'refund_policy' => 'nullable|string',
            'route_stops' => 'nullable|array',
            'route_stops.*.id' => 'nullable|integer',
            'route_stops.*.title' => 'nullable|string|max:255',
            'route_stops.*.description' => 'nullable|string',
            'route_stops.*.day_number' => 'nullable|integer|min:0|max:365',
            'route_stops.*.stop_type' => 'nullable|in:start,stop,park,accommodation,activity,end',
            'route_stops.*.latitude' => 'nullable|numeric|between:-90,90',
            'route_stops.*.longitude' => 'nullable|numeric|between:-180,180',
            'route_stops.*.sort_order' => 'nullable|integer|min:0',
            'route_stops.*.is_visible' => 'nullable|boolean',
            'accommodation_options' => 'nullable|array',
            'accommodation_options.*.id' => 'nullable|string|max:100',
            'accommodation_options.*.name' => 'nullable|string|max:255',
            'accommodation_options.*.price' => 'nullable|numeric|min:0',
            'accommodation_options.*.hotels' => 'nullable|array',
            'accommodation_options.*.hotels.*' => 'nullable|string|max:255',
            'accommodation_options.*.lodges' => 'nullable|string',
            'accommodation_options.*.image_upload' => 'nullable|image|max:10240',
            'accommodation_options.*.existing_image' => 'nullable|string|max:1000',
            'accommodation_options.*.is_active' => 'nullable|boolean',
            'accommodation_options.*.is_default' => 'nullable|boolean',
            'destinations' => 'nullable|array',
            'region' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'starts_in' => 'nullable|string|max:255',
            'ends_in' => 'nullable|string|max:255',
            'departure_type' => 'nullable|in:every_day,fixed_dates,on_request',
            'spots_per_departure' => 'nullable|integer|min:1',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date',
            'dates_not_available' => 'nullable|array',
            'category_label' => 'nullable|string|max:255',
            'feature_on_home' => 'nullable|boolean',
            'promo_line' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'number_of_reviews' => 'nullable|integer|min:0',
            'customer_quote' => 'nullable|string',
            'customer_quote_author' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:60',
            'seo_description' => 'nullable|string|max:160',
            'seo_focus_keyword' => 'nullable|string|max:255',
            'seo_secondary_keywords' => 'nullable|array',
            'seo_slug' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|string|max:255',
            'seo_featured_image' => 'nullable|string|max:500',
            'seo_image_alt_text' => 'nullable|string|max:125',
            'twitter_title' => 'nullable|string|max:60',
            'twitter_description' => 'nullable|string|max:160',
            'twitter_image' => 'nullable|string|max:500',
            'canonical_mode' => 'nullable|in:auto,custom',
            'sitemap_included' => 'nullable|boolean',
            'schema_product' => 'nullable|boolean',
            'schema_offer' => 'nullable|boolean',
            'schema_tourist_trip' => 'nullable|boolean',
            'schema_breadcrumb' => 'nullable|boolean',
            'schema_faq' => 'nullable|boolean',
            'schema_organization' => 'nullable|boolean',
            'seo_translations' => 'nullable|array',
            'what_to_pack' => 'nullable|array',
            'visa_and_health' => 'nullable|array',
            'payment_terms' => 'nullable|string',
            'emergency_contact' => 'nullable|array',
            'operator' => 'nullable|string|max:255',
            'gallery_library' => 'nullable|array',
            'gallery_library.*' => 'nullable|string|max:1000',
            'extras.*.name' => 'nullable|string|max:255',
            'extras.*.title' => 'nullable|string|max:255',
            'extras.*.description' => 'nullable|string',
            'extras.*.price' => 'nullable|numeric|min:0',
            'extras.*.child_price' => 'nullable|numeric|min:0',
            'extras.*.price_type' => 'nullable|in:per_person,per_booking',
            'extras.*.child_pricing_mode' => 'nullable|in:inherit,full,fixed,percentage,free',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.short_description' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.itinerary' => 'nullable|array',
            'translations.*.highlights' => 'nullable|array',
            'translations.*.inclusions' => 'nullable|array',
            'translations.*.exclusions' => 'nullable|array',
            'translations.*.faqs' => 'nullable|array',
            'custom_activity' => 'nullable|string|max:255',
            'location_name' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'duration_type' => 'nullable|string|max:50',
            'start_time' => 'nullable|string|max:50',
            'end_time' => 'nullable|string|max:50',
            'return_location' => 'nullable|string|max:255',
            'pricing_mode' => 'nullable|string|max:50',
            'infant_price' => 'nullable|numeric|min:0',
            'resident_price' => 'nullable|numeric|min:0',
            'group_price' => 'nullable|numeric|min:0',
            'net_cost' => 'nullable|numeric|min:0',
            'capacity_per_day' => 'nullable|integer|min:0',
            'cutoff_hours' => 'nullable|integer|min:0',
            'confirmation_mode' => 'nullable|string|max:50',
            'weather_policy' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'views_count' => 'nullable|integer|min:0',
            'pickup_options.*' => 'nullable|in:hotel_pickup,airport_pickup,twina_office,designated_meeting_point,custom_location,own_transport',
            'destinations.*' => 'nullable|string|max:255',
        ];

        foreach ((new Tour)->getFillable() as $field) {
            $rules[$field] ??= 'nullable';
        }

        return $rules;
    }
}
