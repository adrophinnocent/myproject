<?php

namespace App\Http\Requests\Admin;

use App\Helpers\LocaleHelper;
use App\Models\RoomType;
use App\Models\TourPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TourPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        // Browsers post "" for every blank optional field. Without this,
        // empty strings reach Eloquent/MySQL for decimal/int columns and the
        // save dies (Laravel decimal cast MathException locally, MySQL
        // strict-mode QueryException in production) — rolling back the whole
        // package and losing the form. Normalise blanks to null first.
        $this->replace($this->blankStringsToNull($this->all()));

        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        } else {
            $this->merge(['slug' => null]);
        }

        $this->merge([
            'tour_id' => $this->filled('tour_id') ? $this->input('tour_id') : null,
            'safari_id' => $this->filled('safari_id') ? $this->input('safari_id') : null,
        ]);

        // Drop departure rows that are completely blank (the form renders one
        // spare row); a row with only a capacity is meaningless without a date.
        $departures = $this->input('departures');
        if (is_array($departures)) {
            $departures = array_values(array_filter($departures, function ($row) {
                return is_array($row) && (filled($row['id'] ?? null)
                    || filled($row['start_date'] ?? null)
                    || filled($row['end_date'] ?? null)
                    || filled($row['internal_notes'] ?? null)
                    || filled($row['capacity'] ?? null));
            }));
            $this->merge(['departures' => $departures]);
        }
    }

    /**
     * Recursively convert empty strings to null.
     *
     * @param  mixed  $value
     * @return mixed
     */
    private function blankStringsToNull($value)
    {
        if (is_string($value)) {
            return $value === '' ? null : $value;
        }

        if (is_array($value)) {
            return array_map(fn ($item) => $this->blankStringsToNull($item), $value);
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'tour_id' => ['nullable', 'integer', Rule::exists('tours', 'id')->whereNull('deleted_at')],
            'safari_id' => ['nullable', 'integer', Rule::exists('safaris', 'id')->whereNull('deleted_at')],
            'tagline' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:5000'],
            'description' => ['nullable', 'string'],
            'package_type' => ['nullable', 'string', 'max:50'],
            'comfort_level' => ['nullable', 'string', 'max:50'],

            'duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'duration_nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'start_location' => ['nullable', 'string', 'max:255'],
            'end_location' => ['nullable', 'string', 'max:255'],
            'route_summary' => ['nullable', 'string'],
            'destinations' => ['nullable'],
            'parks' => ['nullable'],
            'group_size_min' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'group_size_max' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'min_age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'max_age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'child_age_min' => ['nullable', 'integer', 'min:0', 'max:120'],
            'child_age_max' => ['nullable', 'integer', 'min:0', 'max:120'],
            'group_discount_mode' => ['nullable', Rule::in(['inherit', 'enabled', 'disabled'])],
            'group_discount_combines_mode' => ['nullable', Rule::in(['inherit', 'enabled', 'disabled'])],
            'group_discount_tiers' => ['nullable', 'array', 'max:20'],
            'group_discount_tiers.*.min_travelers' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'group_discount_tiers.*.max_travelers' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'group_discount_tiers.*.discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'child_pricing_mode' => ['nullable', Rule::in(['inherit', 'enabled', 'disabled'])],
            'child_age_brackets' => ['nullable', 'array', 'max:20'],
            'child_age_brackets.*.min_age' => ['nullable', 'integer', 'min:0', 'max:17'],
            'child_age_brackets.*.max_age' => ['nullable', 'integer', 'min:0', 'max:17'],
            'child_age_brackets.*.pricing_type' => ['nullable', Rule::in(['fixed', 'percentage'])],
            'child_age_brackets.*.value' => ['nullable', 'numeric', 'min:0'],
            'arrival_accommodation_mode' => ['nullable', Rule::in(['included', 'separate', 'not_included'])],
            'arrival_accommodation_label' => ['nullable', 'string', 'max:255'],
            'arrival_accommodation_price' => ['nullable', 'numeric', 'min:0'],
            'arrival_accommodation_price_unit' => ['nullable', Rule::in(['night', 'stay'])],
            'arrival_accommodation_basis' => ['nullable', Rule::in(['per_booking', 'per_room', 'per_person'])],
            'transfer_mode' => ['nullable', Rule::in(['included', 'optional', 'not_included'])],
            'transfer_label' => ['nullable', 'string', 'max:255'],
            'transfer_price' => ['nullable', 'numeric', 'min:0'],
            'transfer_price_unit' => ['nullable', Rule::in(['per_group', 'per_person'])],
            'room_sharing_policy' => ['nullable', 'string', 'max:5000'],
            'child_room_sharing_rule' => ['nullable', Rule::in(['shares_with_adults', 'shares_with_children', 'separate_room', 'on_request'])],
            'languages' => ['nullable'],
            'is_private' => ['nullable', 'boolean'],
            'accommodation_summary' => ['nullable', 'string'],

            'highlights' => ['nullable'],
            'inclusions' => ['nullable'],
            'exclusions' => ['nullable'],
            'what_to_bring' => ['nullable'],
            'good_to_know' => ['nullable'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string', 'max:5000'],
            'extras' => ['nullable'],
            'pickup_locations' => ['nullable'],
            'map_location' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'video_url' => ['nullable', 'string', 'max:2048'],

            'cover_image' => ['nullable', 'string', 'max:2048'],
            'cover_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=400,min_height=300'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'string', 'max:2048'],
            'gallery_uploads' => ['nullable', 'array'],
            'gallery_uploads.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=400,min_height=300'],

            'selling_price' => ['required', 'numeric', 'min:0'],
            'adult_price' => ['nullable', 'numeric', 'min:0'],
            'child_price' => ['nullable', 'numeric', 'min:0'],
            'single_supplement' => ['nullable', 'numeric', 'min:0'],
            'deposit_percentage' => ['nullable', 'numeric', 'min:1', 'max:100'],
            'currency' => ['required', 'string', Rule::in(['USD', 'EUR', 'GBP', 'TZS'])],
            'price_note' => ['nullable', 'string', 'max:255'],
            'price_basis' => ['nullable', Rule::in(['per_person', 'per_group', 'per_night', 'per_day'])],
            'price_valid_until' => ['nullable', 'date'],
            'booking_deadline_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'cancellation_policy' => ['nullable', 'string'],
            'refund_policy' => ['nullable', 'string'],
            'payment_terms' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],

            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'pickup_options' => ['nullable', 'array'],
            'default_meeting_point_name' => ['nullable', 'string', 'max:255'],
            'meeting_point_address' => ['nullable', 'string'],
            'meeting_point_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'meeting_point_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'meeting_point_google_maps_url' => ['nullable', 'string', 'max:1000'],
            'pickup_pricing_type' => ['nullable', Rule::in(['included', 'additional_charge', 'area_based_free_or_charge'])],
            'pickup_fee' => ['nullable', 'numeric', 'min:0'],
            'pickup_area_name' => ['nullable', 'string', 'max:255'],
            'pickup_time_info' => ['nullable', 'string', 'max:255'],
            'dropoff_arrangements' => ['nullable', 'string'],
            'pickup_instructions' => ['nullable', 'string'],

            // Meeting Point & Pickup Location validation
            'meeting_point_type' => ['nullable', Rule::in(['hotel', 'airport', 'tour_office', 'designated_meeting_point', 'other'])],
            'meeting_point_name' => ['nullable', 'string', 'max:255'],
            'meeting_point_city' => ['nullable', 'string', 'max:100'],
            'meeting_point_instructions' => ['nullable', 'string'],
            'pickup_available' => ['nullable', 'boolean'],
            'pickup_included' => ['nullable', 'boolean'],
            'pickup_type' => ['nullable', Rule::in(['private', 'shared', 'group'])],
            'pickup_coverage_area' => ['nullable', 'string', 'max:255'],
            'pickup_additional_charges' => ['nullable', 'numeric', 'min:0'],
            'pickup_charge_currency' => ['nullable', Rule::in(['USD', 'EUR', 'GBP', 'TZS'])],
            'custom_pickup_location_name' => ['nullable', 'string', 'max:255'],
            'custom_pickup_address' => ['nullable', 'string'],
            'custom_pickup_google_maps_url' => ['nullable', 'string', 'max:1000'],
            'custom_pickup_instructions' => ['nullable', 'string'],
            'airport_name' => ['nullable', 'string', 'max:255'],
            'airport_code' => ['nullable', 'string', 'max:10'],
            'airport_flight_details_required' => ['nullable', 'boolean'],
            'airport_transfer_included' => ['nullable', 'boolean'],
            'airport_transfer_additional_cost' => ['nullable', 'numeric', 'min:0'],
            'arrival_meeting_instructions' => ['nullable', 'string'],
            'guest_pickup_information' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'robots_indexing' => ['nullable', 'string', 'max:50'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            '_submission_token' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'save_action' => ['nullable', Rule::in(['draft', 'publish'])],

            'supplier_hotel_cost' => ['nullable', 'numeric', 'min:0'],
            'park_fees_cost' => ['nullable', 'numeric', 'min:0'],
            'transport_cost' => ['nullable', 'numeric', 'min:0'],
            'guide_cost' => ['nullable', 'numeric', 'min:0'],
            'meals_cost' => ['nullable', 'numeric', 'min:0'],
            'transfers_cost' => ['nullable', 'numeric', 'min:0'],
            'other_costs' => ['nullable', 'numeric', 'min:0'],

            'room_options' => ['nullable', 'array'],
            'room_options.*.enabled' => ['nullable', 'boolean'],
            'room_options.*.supplement_price' => ['nullable', 'numeric', 'min:0'],
            'room_options.*.supplement_basis' => ['nullable', Rule::in(['per_person', 'per_room', 'per_booking'])],
            'room_options.*.base_occupancy' => ['nullable', 'integer', 'min:1', 'max:20'],
            'room_options.*.child_sharing_allowed' => ['nullable', 'boolean'],
            'room_options.*.child_supplement_price' => ['nullable', 'numeric', 'min:0'],
            'room_options.*.max_occupancy' => ['nullable', 'integer', 'min:1', 'max:50'],
            'room_options.*.occupancy_notes' => ['nullable', 'string', 'max:2000'],
            'room_supplements' => ['nullable', 'array'],
            'room_supplements.*' => ['nullable', 'numeric', 'min:0'],

            'departures' => ['nullable', 'array'],
            'departures.*.id' => ['nullable', 'integer'],
            'departures.*.start_date' => ['nullable', 'date'],
            'departures.*.end_date' => ['nullable', 'date'],
            'departures.*.capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'departures.*.is_active' => ['nullable', 'boolean'],
            'departures.*.internal_notes' => ['nullable', 'string'],

            'itinerary_days' => ['nullable', 'array'],
            'itinerary_days.*.id' => ['nullable', 'integer', 'min:1'],
            'itinerary_days.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.description' => ['nullable', 'string'],
            'itinerary_days.*.destination' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.start_point' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.end_point' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.route' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.activities' => ['nullable'],
            'itinerary_days.*.optional_activities' => ['nullable'],
            'itinerary_days.*.driving_time' => ['nullable', 'string', 'max:100'],
            'itinerary_days.*.accommodation_id' => ['nullable', 'integer', 'exists:accommodations,id'],
            'itinerary_days.*.room_type_id' => ['nullable', 'integer', 'exists:room_types,id'],
            'itinerary_days.*.accommodation_notes' => ['nullable', 'string'],
            'itinerary_days.*.meals' => ['nullable'],
            'itinerary_days.*.meal_plan' => ['nullable', 'string', 'max:100'],
            'itinerary_days.*.cover_image' => ['nullable', 'string', 'max:2048'],
            'itinerary_days.*.cover_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=400,min_height=300'],
            'itinerary_days.*.existing_gallery_images' => ['nullable', 'array'],
            'itinerary_days.*.existing_gallery_images.*' => ['nullable', 'string', 'max:2048'],
            'itinerary_days.*.gallery_uploads' => ['nullable', 'array'],
            'itinerary_days.*.gallery_uploads.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=400,min_height=300'],
            'itinerary_days.*.is_overnight' => ['nullable', 'boolean'],
            'itinerary_days.*.internal_notes' => ['nullable', 'string'],
            'itinerary_days.*.translations' => ['nullable', 'array'],
            'itinerary_days.*.translations.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.translations.*.description' => ['nullable', 'string'],
            'itinerary_days.*.translations.*.destination' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.translations.*.activities' => ['nullable'],
            'itinerary_days.*.translations.*.optional_activities' => ['nullable'],
            'itinerary_days.*.translations.*.meal_plan' => ['nullable', 'string', 'max:100'],
            'itinerary_days.*.translations.*.accommodation_notes' => ['nullable', 'string'],

            'translations' => ['nullable', 'array'],
            'translations.*.name' => ['nullable', 'string', 'max:255'],
            'translations.*.tagline' => ['nullable', 'string', 'max:255'],
            'translations.*.short_description' => ['nullable', 'string', 'max:5000'],
            'translations.*.description' => ['nullable', 'string'],
            'translations.*.accommodation_summary' => ['nullable', 'string'],
            'translations.*.route_summary' => ['nullable', 'string'],
            'translations.*.highlights' => ['nullable'],
            'translations.*.inclusions' => ['nullable'],
            'translations.*.exclusions' => ['nullable'],
            'translations.*.what_to_bring' => ['nullable'],
            'translations.*.good_to_know' => ['nullable'],
            'translations.*.faqs' => ['nullable', 'array'],
            'translations.*.faqs.*.question' => ['nullable', 'string', 'max:500'],
            'translations.*.faqs.*.answer' => ['nullable', 'string', 'max:5000'],
            'translations.*.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.*.meta_keywords' => ['nullable', 'string', 'max:500'],
            'translations.*.price_note' => ['nullable', 'string', 'max:255'],
            'translations.*.cancellation_policy' => ['nullable', 'string'],
            'translations.*.payment_terms' => ['nullable', 'string'],
            'translations.*.terms_conditions' => ['nullable', 'string'],
        ];
    }

    /**
     * Cross-field checks that cannot be expressed cleanly as a single rule.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $tourId = $this->input('tour_id');
            $safariId = $this->input('safari_id');

            if (! $tourId && ! $safariId) {
                $validator->errors()->add('tour_id', 'Select a parent Tour or Safari for this package.');
            }

            if ($tourId && $safariId) {
                $validator->errors()->add('safari_id', 'A package can belong to only one parent. Choose either a Tour or a Safari.');
            }

            $minimum = $this->input('group_size_min');
            $maximum = $this->input('group_size_max');

            if (is_numeric($minimum) && is_numeric($maximum) && (int) $maximum < (int) $minimum) {
                $validator->errors()->add('group_size_max', 'The maximum group size must be greater than or equal to the minimum group size.');
            }

            $this->validateSlug($validator, $tourId, $safariId);
            $this->validateTranslationLocales($validator);
            $this->validateRoomOptions($validator);
            $this->validateFaqs($validator);
            $this->validateDepartures($validator);
            $this->validateTravellerPricing($validator);
            $this->validateBookedPackageParent($validator, $tourId, $safariId);
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'selling_price.required' => 'Enter the package selling price.',
            'currency.in' => 'Choose a supported currency (USD, EUR, GBP or TZS).',
            'name.required' => 'Enter a package name.',
            'cover_image_upload.dimensions' => 'The cover image must be at least 400 x 300 pixels.',
            'gallery_uploads.*.dimensions' => 'Each gallery image must be at least 400 x 300 pixels.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tour_id' => 'parent tour',
            'safari_id' => 'parent safari',
            'selling_price' => 'selling price',
            'short_description' => 'short description',
            'meta_description' => 'meta description',
            'itinerary_days.*.accommodation_id' => 'day accommodation',
            'itinerary_days.*.room_type_id' => 'day room type',
        ];
    }

    private function validateSlug(Validator $validator, mixed $tourId, mixed $safariId): void
    {
        $slug = $this->input('slug');

        if (! is_string($slug) || $slug === '') {
            return;
        }

        $package = $this->currentPackage();

        $query = TourPackage::query()
            ->where('slug', $slug)
            ->when($tourId, fn ($query) => $query->where('tour_id', $tourId), fn ($query) => $query->whereNull('tour_id'))
            ->when($safariId, fn ($query) => $query->where('safari_id', $safariId), fn ($query) => $query->whereNull('safari_id'));

        if ($package instanceof TourPackage) {
            $query->whereKeyNot($package->getKey());
        }

        if ($query->exists()) {
            $validator->errors()->add(
                'slug',
                'This slug is already used by another package under the selected parent. Choose a different slug or leave it blank to generate one automatically.',
            );
        }
    }

    private function validateTranslationLocales(Validator $validator): void
    {
        $allowed = LocaleHelper::translationLocales();

        foreach (array_keys((array) $this->input('translations', [])) as $locale) {
            if (! in_array((string) $locale, $allowed, true)) {
                $validator->errors()->add('translations', "The locale \"{$locale}\" is not a supported package translation.");
            }
        }

        foreach ((array) $this->input('itinerary_days', []) as $index => $day) {
            if (! is_array($day)) {
                continue;
            }

            foreach (array_keys((array) ($day['translations'] ?? [])) as $locale) {
                if (! in_array((string) $locale, $allowed, true)) {
                    $validator->errors()->add(
                        "itinerary_days.{$index}.translations",
                        "The locale \"{$locale}\" is not a supported itinerary translation.",
                    );
                }
            }
        }
    }

    /**
     * Resource routes use tour_package while the custom routes use tourPackage.
     * Read both names so validation addresses the same model everywhere.
     */
    private function currentPackage(): ?TourPackage
    {
        $package = $this->route('tourPackage') ?? $this->route('tour_package');

        return $package instanceof TourPackage ? $package : null;
    }

    private function validateRoomOptions(Validator $validator): void
    {
        foreach (array_keys((array) $this->input('room_options', [])) as $roomTypeId) {
            if (! is_numeric($roomTypeId) || ! RoomType::whereKey($roomTypeId)->exists()) {
                $validator->errors()->add('room_options', 'One of the selected room types no longer exists. Refresh the form and try again.');
            }
        }

        foreach (array_keys((array) $this->input('room_supplements', [])) as $roomTypeId) {
            if (! is_numeric($roomTypeId) || ! RoomType::whereKey($roomTypeId)->exists()) {
                $validator->errors()->add('room_options', 'One of the selected room types no longer exists. Refresh the form and try again.');
            }
        }
    }

    private function validateFaqs(Validator $validator): void
    {
        $groups = [
            'faqs' => (array) $this->input('faqs', []),
        ];

        foreach ((array) $this->input('translations', []) as $locale => $translation) {
            if (is_array($translation)) {
                $groups["translations.{$locale}.faqs"] = (array) ($translation['faqs'] ?? []);
            }
        }

        foreach ($groups as $prefix => $faqs) {
            foreach ($faqs as $index => $faq) {
                if (! is_array($faq)) {
                    continue;
                }

                $question = trim((string) ($faq['question'] ?? ''));
                $answer = trim((string) ($faq['answer'] ?? ''));

                if (($question === '') !== ($answer === '')) {
                    $validator->errors()->add(
                        "{$prefix}.{$index}.question",
                        'Each FAQ needs both a question and an answer, or leave the whole row blank.',
                    );
                }
            }
        }
    }

    private function validateDepartures(Validator $validator): void
    {
        $seen = [];
        foreach ((array) $this->input('departures', []) as $index => $departure) {
            if (! is_array($departure)) {
                continue;
            }

            $start = $departure['start_date'] ?? null;
            $end = $departure['end_date'] ?? null;

            if ($start === null || $start === '') {
                if ($this->hasAnyDepartureContent($departure)) {
                    $validator->errors()->add("departures.{$index}.start_date", 'Each departure needs a start date.');
                }

                continue;
            }

            if ($end !== null && $end !== '' && strtotime((string) $end) < strtotime((string) $start)) {
                $validator->errors()->add("departures.{$index}.end_date", 'The end date must be on or after the start date.');
            }

            $key = (string) $start;
            if (isset($seen[$key])) {
                $validator->errors()->add("departures.{$index}.start_date", 'Departure start dates must be unique for this package.');
            }
            $seen[$key] = true;
        }
    }

    private function hasAnyDepartureContent(array $departure): bool
    {
        foreach (['end_date', 'capacity', 'internal_notes'] as $field) {
            if (isset($departure[$field]) && trim((string) $departure[$field]) !== '') {
                return true;
            }
        }

        return false;
    }

    private function validateTravellerPricing(Validator $validator): void
    {
        $groupRows = [];
        foreach ((array) $this->input('group_discount_tiers', []) as $index => $tier) {
            if (! is_array($tier)) {
                continue;
            }

            $min = $tier['min_travelers'] ?? null;
            $max = $tier['max_travelers'] ?? null;
            $percent = $tier['discount_percent'] ?? null;
            $hasContent = $this->hasAnyValue([$min, $max, $percent]);

            if (! $hasContent) {
                continue;
            }

            if (! is_numeric($min) || ! is_numeric($percent)) {
                $validator->errors()->add(
                    "group_discount_tiers.{$index}.min_travelers",
                    'Each group-discount row needs a minimum traveler count and a discount percentage.',
                );

                continue;
            }

            $min = (int) $min;
            $max = ($max === null || $max === '') ? null : (int) $max;

            if ($max !== null && $max < $min) {
                $validator->errors()->add(
                    "group_discount_tiers.{$index}.max_travelers",
                    'The maximum traveler count must be greater than or equal to the minimum.',
                );
            }

            $groupRows[] = ['index' => $index, 'min' => $min, 'max' => $max];
        }

        usort($groupRows, static fn (array $a, array $b) => $a['min'] <=> $b['min']);

        $previous = null;
        foreach ($groupRows as $row) {
            if ($previous !== null
                && ($previous['max'] === null || $row['min'] <= $previous['max'])) {
                $validator->errors()->add(
                    "group_discount_tiers.{$row['index']}.min_travelers",
                    'Group-discount traveler ranges must not overlap.',
                );
            }

            $previous = $row;
        }

        if ($this->input('group_discount_mode') === 'enabled' && $groupRows === []) {
            $validator->errors()->add(
                'group_discount_tiers',
                'Add at least one group-discount tier when package-specific group discounts are enabled.',
            );
        }

        $childRows = [];
        foreach ((array) $this->input('child_age_brackets', []) as $index => $bracket) {
            if (! is_array($bracket)) {
                continue;
            }

            $min = $bracket['min_age'] ?? null;
            $max = $bracket['max_age'] ?? null;
            $type = $bracket['pricing_type'] ?? 'fixed';
            $value = $bracket['value'] ?? null;

            if (! $this->hasAnyValue([$min, $max, $value])) {
                continue;
            }

            if (! is_numeric($min) || ! is_numeric($max) || ! is_numeric($value)) {
                $validator->errors()->add(
                    "child_age_brackets.{$index}.min_age",
                    'Each child-price row needs a minimum age, maximum age and price value.',
                );

                continue;
            }

            $min = (int) $min;
            $max = (int) $max;

            if ($max < $min) {
                $validator->errors()->add(
                    "child_age_brackets.{$index}.max_age",
                    'The maximum age must be greater than or equal to the minimum age.',
                );
            }

            if ($type === 'percentage' && (float) $value > 100) {
                $validator->errors()->add(
                    "child_age_brackets.{$index}.value",
                    'A child percentage cannot exceed 100%.',
                );
            }

            $childRows[] = ['index' => $index, 'min' => $min, 'max' => $max];
        }

        usort($childRows, static fn (array $a, array $b) => $a['min'] <=> $b['min']);

        $previous = null;
        foreach ($childRows as $row) {
            if ($previous !== null && $row['min'] <= $previous['max']) {
                $validator->errors()->add(
                    "child_age_brackets.{$row['index']}.min_age",
                    'Child age ranges must not overlap.',
                );
            }

            $previous = $row;
        }

        if ($this->input('child_pricing_mode') === 'enabled' && $childRows === []) {
            $validator->errors()->add(
                'child_age_brackets',
                'Add at least one child age bracket when package-specific child pricing is enabled.',
            );
        }
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function hasAnyValue(array $values): bool
    {
        foreach ($values as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return true;
            }
        }

        return false;
    }

    private function validateBookedPackageParent(Validator $validator, mixed $tourId, mixed $safariId): void
    {
        $package = $this->currentPackage();

        if (! $package instanceof TourPackage || ! $package->bookings()->exists()) {
            return;
        }

        $sameParent = (string) $package->tour_id === (string) ($tourId ?? '')
            && (string) $package->safari_id === (string) ($safariId ?? '');

        if (! $sameParent) {
            $validator->errors()->add(
                'tour_id',
                'This package is already referenced by a booking, so its parent Tour or Safari cannot be changed. Duplicate the package instead.',
            );
        }
    }
}
