<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\LocaleHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourPackageRequest;
use App\Models\Accommodation;
use App\Models\PackageItineraryDay;
use App\Models\PackageItineraryDayTranslation;
use App\Models\RoomType;
use App\Models\Safari;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Services\TravelerPricingService;
use App\Support\TourPackageFormData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TourPackageAdminController extends Controller
{
    /**
     * Tour package columns / related tables the database could not provide.
     * Reported to the administrator after a partial save.
     *
     * @var array<int, string>
     */
    private array $skippedSchemaItems = [];

    private bool $migrateAttempted = false;

    public function index(Request $request)
    {
        $query = TourPackage::query()
            ->with(['tour:id,title,slug', 'safari:id,title,slug'])
            ->withCount(['itineraryDays', 'bookings', 'translations']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%");
            });
        }

        if ($request->filled('parent_type')) {
            $request->input('parent_type') === 'safari'
                ? $query->whereNotNull('safari_id')
                : $query->whereNotNull('tour_id');
        }

        if ($request->filled('tour_id')) {
            $query->where('tour_id', $request->input('tour_id'));
        }

        if ($request->filled('safari_id')) {
            $query->where('safari_id', $request->input('safari_id'));
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->input('status') === 'published');
        }

        if ($request->filled('active')) {
            $query->where('is_active', $request->input('active') === 'active');
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->input('featured') === 'featured');
        }

        $sort = (string) $request->input('sort', 'sort_order');

        match ($sort) {
            'name' => $query->orderBy('name'),
            'price_high' => $query->orderByDesc('selling_price'),
            'price_low' => $query->orderBy('selling_price'),
            'newest' => $query->latest(),
            'oldest' => $query->oldest(),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        $packages = $query->paginate(15)->withQueryString();

        $tours = Tour::orderBy('title')->get(['id', 'title']);
        $safaris = Safari::orderBy('title')->get(['id', 'title']);

        $stats = [
            'total' => TourPackage::count(),
            'published' => TourPackage::where('is_published', true)->count(),
            'drafts' => TourPackage::where('is_published', false)->count(),
            'featured' => TourPackage::where('is_featured', true)->count(),
        ];

        return view('admin.tour-packages.index', compact('packages', 'tours', 'safaris', 'stats'));
    }

    public function create(Request $request)
    {
        $viewData = $this->formData();
        $viewData['selectedTourId'] = $request->input('tour_id');
        $viewData['selectedSafariId'] = $request->input('safari_id');
        $viewData['tourPackage'] = null;
        $viewData['formData'] = TourPackageFormData::make(null, $viewData['translationLocales']);

        return view('admin.tour-packages.create', $viewData);
    }

    public function store(TourPackageRequest $request)
    {
        try {
            return $this->handleStore($request);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour package creation failed: '.$e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour package could not be created: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleStore(TourPackageRequest $request)
    {
        $data = $request->validated();

        $token = trim((string) $request->input('_submission_token', ''));

        $create = function () use ($request, $data, $token) {
            if ($token !== '' && $this->submissionTokenUsed($token)) {
                return null;
            }

            $package = DB::transaction(function () use ($request, $data) {
                $attributes = $this->guardPackageColumns($this->packageAttributes($request, $data));

                $package = TourPackage::create($attributes);

                $this->syncTranslations($package, $request);
                $this->syncItinerary($package, $request);
                $this->syncRoomOptions($package, $request);
                $this->syncDepartures($package, $request);

                return $package;
            });

            if ($token !== '') {
                $this->markSubmissionToken($token, $package->id);
            }

            return $package;
        };

        if ($token === '') {
            $package = $create();
        } else {
            // Serialise concurrent submissions carrying the same token so a
            // double-click (or a retried POST) can only create one package.
            try {
                $package = Cache::lock('tour-package-submit:'.$token, 60)->block(35, $create);
            } catch (\Throwable $e) {
                Log::notice('Tour package submit lock unavailable, saving without it: '.$e->getMessage());
                $package = $create();
            }
        }

        if ($package === null) {
            return redirect()
                ->route('admin.tour-packages.index')
                ->with('success', 'Tour package created successfully.');
        }

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', $this->successMessage('Tour package created successfully.'));
    }

    public function edit(TourPackage $tourPackage)
    {
        $tourPackage->load([
            'translations',
            'itineraryDays.translations',
            'itineraryDays.accommodation',
            'itineraryDays.roomType',
            'roomOptions',
            'tour',
            'safari',
        ]);

        $viewData = $this->formData();
        $viewData['tourPackage'] = $tourPackage;
        $viewData['selectedTourId'] = $tourPackage->tour_id;
        $viewData['selectedSafariId'] = $tourPackage->safari_id;
        $viewData['formData'] = TourPackageFormData::make($tourPackage, $viewData['translationLocales']);

        return view('admin.tour-packages.edit', $viewData);
    }

    public function update(TourPackageRequest $request, TourPackage $tourPackage)
    {
        try {
            return $this->handleUpdate($request, $tourPackage);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour package update failed: '.$e->getMessage(), ['exception' => $e, 'package' => $tourPackage->slug]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour package could not be updated: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleUpdate(TourPackageRequest $request, TourPackage $tourPackage)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $tourPackage, $data) {
            $tourPackage->update($this->guardPackageColumns($this->packageAttributes($request, $data, $tourPackage)));

            $this->syncTranslations($tourPackage, $request);
            $this->syncItinerary($tourPackage, $request);
            $this->syncRoomOptions($tourPackage, $request);
            $this->syncDepartures($tourPackage, $request);
        });

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', $this->successMessage('Tour package updated successfully.'));
    }

    /**
     * Safe duplication: content is copied, but publication and featured state
     * are reset so the copy cannot go live accidentally.
     */
    public function duplicate(TourPackage $tourPackage)
    {
        $copy = DB::transaction(function () use ($tourPackage) {
            $tourPackage->loadMissing([
                'translations',
                'itineraryDays.translations',
                'roomOptions',
                'departures',
            ]);

            $copy = $tourPackage->replicate([
                'slug',
                'is_published',
                'published_at',
                'is_featured',
                'migrated_from_legacy',
                'legacy_source',
                'legacy_tier_id',
            ]);

            $copy->name = Str::limit($tourPackage->name.' (Copy)', 255, '');
            $copy->slug = null;
            $copy->is_published = false;
            $copy->published_at = null;
            $copy->is_featured = false;
            $copy->migrated_from_legacy = false;
            $copy->legacy_source = null;
            $copy->legacy_tier_id = null;
            $copy->sort_order = ((int) TourPackage::max('sort_order')) + 1;
            $copy->save();

            foreach ($tourPackage->translations as $translation) {
                $copy->translations()->create($translation->only([
                    'locale',
                    'name',
                    'tagline',
                    'short_description',
                    'description',
                    'accommodation_summary',
                    'route_summary',
                    'highlights',
                    'inclusions',
                    'exclusions',
                    'what_to_bring',
                    'good_to_know',
                    'faqs',
                    'meta_title',
                    'meta_description',
                    'meta_keywords',
                    'price_note',
                    'cancellation_policy',
                    'payment_terms',
                    'terms_conditions',
                ]));
            }

            foreach ($tourPackage->itineraryDays as $day) {
                $newDay = $day->replicate(['tour_package_id']);
                $newDay->tour_package_id = $copy->id;
                $newDay->save();

                foreach ($day->translations as $translation) {
                    $newDay->translations()->create($translation->only([
                        'locale',
                        'title',
                        'description',
                        'destination',
                        'activities',
                        'optional_activities',
                        'meal_plan',
                        'accommodation_notes',
                    ]));
                }
            }

            foreach ($tourPackage->roomOptions as $option) {
                $copy->roomOptions()->create($option->only([
                    'room_type_id',
                    'supplement_price',
                    'supplement_basis',
                    'base_occupancy',
                    'child_sharing_allowed',
                    'child_supplement_price',
                    'max_occupancy',
                    'occupancy_notes',
                    'is_available',
                ]));
            }

            foreach ($tourPackage->departures as $departure) {
                $copy->departures()->create([
                    'start_date' => $departure->start_date,
                    'end_date' => $departure->end_date,
                    'capacity' => $departure->capacity,
                    'is_active' => false,
                    'internal_notes' => $departure->internal_notes,
                ]);
            }

            return $copy;
        });

        return redirect()
            ->route('admin.tour-packages.edit', $copy)
            ->with('success', 'Package duplicated as a draft. Review the copy before publishing it.');
    }

    public function destroy(TourPackage $tourPackage)
    {
        if ($tourPackage->bookings()->exists()) {
            return back()->with(
                'error',
                'This package is referenced by existing bookings and cannot be deleted. Unpublish it instead.',
            );
        }

        $name = $tourPackage->name;

        DB::transaction(function () use ($tourPackage) {
            // Some installations created these tables through the legacy
            // auto-schema guard, which does not add foreign keys. Delete the
            // related rows explicitly so no orphaned itinerary, translation or
            // room-option records survive a package deletion.
            $dayIds = $tourPackage->itineraryDays()->pluck('id');

            if ($dayIds->isNotEmpty()) {
                PackageItineraryDayTranslation::whereIn('package_itinerary_day_id', $dayIds)->delete();
            }

            $tourPackage->itineraryDays()->delete();
            $tourPackage->translations()->delete();
            $tourPackage->roomOptions()->delete();
            $tourPackage->departures()->delete();
            $tourPackage->delete();
        });

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', 'Package "'.$name.'" deleted.');
    }

    public function togglePublish(TourPackage $tourPackage)
    {
        $tourPackage->togglePublication();

        return back()->with(
            'success',
            'Package "'.$tourPackage->name.'" is now '.($tourPackage->is_published ? 'published' : 'a draft').'.',
        );
    }

    public function toggleFeature(TourPackage $tourPackage)
    {
        $tourPackage->toggleFeatured();

        return back()->with(
            'success',
            'Package "'.$tourPackage->name.'" is '.($tourPackage->is_featured ? 'now featured' : 'no longer featured').'.',
        );
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'sort_order' => ['required', 'array'],
            'sort_order.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $orders = collect($validated['sort_order'])
            ->filter(fn ($value, $id) => is_numeric($id) && is_numeric($value))
            ->mapWithKeys(fn ($value, $id) => [(int) $id => (int) $value]);

        $packages = TourPackage::whereIn('id', $orders->keys())->get();

        DB::transaction(function () use ($packages, $orders) {
            foreach ($packages as $package) {
                $package->update(['sort_order' => $orders->get($package->id, $package->sort_order)]);
            }
        });

        return back()->with('success', 'Package display order updated.');
    }

    /**
     * Admin-only content preview. This is deliberately not the public package
     * page; the public route belongs to a later phase.
     */
    public function preview(Request $request, TourPackage $tourPackage)
    {
        $tourPackage->load([
            'translations',
            'itineraryDays.accommodation',
            'itineraryDays.roomType',
            'itineraryDays.translations',
            'roomOptions.roomType',
            'tour.translations',
            'safari.translations',
        ]);

        $availableLocales = $tourPackage->availableTranslationLocales();
        $locale = (string) $request->query('locale', LocaleHelper::defaultLocale());

        if (! in_array($locale, $availableLocales, true)) {
            $locale = LocaleHelper::defaultLocale();
        }

        App::setLocale($locale);

        return response()
            ->view('admin.tour-packages.preview', compact('tourPackage', 'availableLocales', 'locale'))
            ->header('Cache-Control', 'private, no-store');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        $translationLocales = LocaleHelper::translationOptions();

        return [
            'tours' => Tour::orderBy('title')->get(['id', 'title']),
            'safaris' => Safari::orderBy('title')->get(['id', 'title']),
            'accommodations' => Accommodation::active()->get(['id', 'name', 'type', 'category_level', 'location_name']),
            'roomTypes' => RoomType::active()->get(['id', 'name', 'max_occupants', 'default_supplement_price']),
            'translationLocales' => $translationLocales,
            'defaultLocale' => LocaleHelper::defaultLocale(),
            'initialTranslationLocale' => array_key_first($translationLocales) ?: 'en',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function packageAttributes(Request $request, array $data, ?TourPackage $package = null): array
    {
        $publish = $this->shouldPublish($request, $package);
        $isActive = $request->has('is_active')
            ? $request->boolean('is_active')
            : (bool) ($package?->is_active ?? true);

        if ($publish) {
            $isActive = true;
        }

        $attributes = [
            'name' => trim((string) $data['name']),
            'tour_id' => $data['tour_id'] ?? null,
            'safari_id' => $data['safari_id'] ?? null,
            'tagline' => $this->nullIfBlank($data['tagline'] ?? null),
            'short_description' => $this->nullIfBlank($data['short_description'] ?? null),
            'description' => $this->nullIfBlank($data['description'] ?? null),
            'package_type' => $this->nullIfBlank($data['package_type'] ?? null),
            'comfort_level' => $this->nullIfBlank($data['comfort_level'] ?? null) ?? $package?->comfort_level ?? 'standard',
            'duration_days' => $this->numericOrNull($data['duration_days'] ?? null),
            'duration_nights' => $this->numericOrNull($data['duration_nights'] ?? null),
            'start_location' => $this->nullIfBlank($data['start_location'] ?? null),
            'end_location' => $this->nullIfBlank($data['end_location'] ?? null),
            'route_summary' => $this->nullIfBlank($data['route_summary'] ?? null),
            'destinations' => $this->listOrNull($data['destinations'] ?? null),
            'parks' => $this->listOrNull($data['parks'] ?? null),
            'group_size_min' => $this->numericOrNull($data['group_size_min'] ?? null),
            'group_size_max' => $this->numericOrNull($data['group_size_max'] ?? null),
            'min_age' => $this->numericOrNull($data['min_age'] ?? null),
            'max_age' => $this->numericOrNull($data['max_age'] ?? null),
            'child_age_min' => $this->numericOrNull($data['child_age_min'] ?? null),
            'child_age_max' => $this->numericOrNull($data['child_age_max'] ?? null),
            'group_discount_enabled' => $this->tristate(
                $data['group_discount_mode'] ?? null,
                $package?->group_discount_enabled,
            ),
            // New packages default to the owner-approved rule: the discount
            // applies to the adult subtotal plus paying children. Existing
            // packages keep their stored/null value so legacy prices do not
            // change until an administrator explicitly reviews them.
            'group_discount_combines' => ($package === null && in_array($data['group_discount_combines_mode'] ?? 'inherit', ['inherit', ''], true))
                ? true
                : $this->tristate(
                    $data['group_discount_combines_mode'] ?? null,
                    $package?->group_discount_combines,
                ),
            'group_discount_tiers' => array_key_exists('group_discount_tiers', $data)
                ? $this->pricingRowsOrNull(
                    app(TravelerPricingService::class)->normalizeGroupTiers($data['group_discount_tiers'] ?? [])
                )
                : $package?->group_discount_tiers,
            'child_pricing_enabled' => $this->tristate(
                $data['child_pricing_mode'] ?? null,
                $package?->child_pricing_enabled,
            ),
            'child_age_brackets' => array_key_exists('child_age_brackets', $data)
                ? $this->pricingRowsOrNull(
                    app(TravelerPricingService::class)->normalizeChildBrackets($data['child_age_brackets'] ?? [])
                )
                : $package?->child_age_brackets,
            'languages' => $this->listOrNull($data['languages'] ?? null),
            'is_private' => $request->has('is_private')
                ? $request->boolean('is_private')
                : (bool) ($package?->is_private ?? true),
            'accommodation_summary' => $this->nullIfBlank($data['accommodation_summary'] ?? null),
            'arrival_accommodation_mode' => in_array($data['arrival_accommodation_mode'] ?? null, ['included', 'separate', 'not_included'], true)
                ? $data['arrival_accommodation_mode']
                : null,
            'arrival_accommodation_label' => $this->nullIfBlank($data['arrival_accommodation_label'] ?? null),
            'arrival_accommodation_price' => $this->numericOrNull($data['arrival_accommodation_price'] ?? null),
            'arrival_accommodation_price_unit' => ($data['arrival_accommodation_price_unit'] ?? 'night') === 'stay' ? 'stay' : 'night',
            'arrival_accommodation_basis' => ($basis = $data['arrival_accommodation_basis'] ?? 'per_booking') !== null && in_array($basis, ['per_booking', 'per_room', 'per_person'], true)
                ? $basis
                : 'per_booking',
            'transfer_mode' => in_array($data['transfer_mode'] ?? null, ['included', 'optional', 'not_included'], true)
                ? $data['transfer_mode']
                : null,
            'transfer_label' => $this->nullIfBlank($data['transfer_label'] ?? null),
            'transfer_price' => $this->numericOrNull($data['transfer_price'] ?? null),
            'transfer_price_unit' => ($data['transfer_price_unit'] ?? 'per_group') === 'per_person' ? 'per_person' : 'per_group',
            'room_sharing_policy' => $this->nullIfBlank($data['room_sharing_policy'] ?? null),
            'child_room_sharing_rule' => in_array($data['child_room_sharing_rule'] ?? null, ['shares_with_adults', 'shares_with_children', 'separate_room', 'on_request'], true)
                ? $data['child_room_sharing_rule']
                : null,
            'highlights' => $this->listOrNull($data['highlights'] ?? null),
            'inclusions' => $this->listOrNull($data['inclusions'] ?? null),
            'exclusions' => $this->listOrNull($data['exclusions'] ?? null),
            'what_to_bring' => $this->listOrNull($data['what_to_bring'] ?? null),
            'good_to_know' => $this->listOrNull($data['good_to_know'] ?? null),
            'faqs' => $this->faqListOrNull($data['faqs'] ?? null),
            'extras' => $this->listOrNull($data['extras'] ?? null),
            'pickup_locations' => $this->listOrNull($data['pickup_locations'] ?? null),
            'map_location' => $this->nullIfBlank($data['map_location'] ?? null),
            'latitude' => $this->numericOrNull($data['latitude'] ?? null),
            'longitude' => $this->numericOrNull($data['longitude'] ?? null),
            'cover_image' => $this->resolveCoverImage($request, $package),
            'gallery' => $this->resolveGallery($request, $package),
            'video_url' => $this->nullIfBlank($data['video_url'] ?? null),
            'meta_title' => $this->nullIfBlank($data['meta_title'] ?? null),
            'meta_description' => $this->nullIfBlank($data['meta_description'] ?? null),
            'meta_keywords' => $this->nullIfBlank($data['meta_keywords'] ?? null),
            'price_note' => $this->nullIfBlank($data['price_note'] ?? null),
            'price_basis' => $data['price_basis'] ?? $package?->price_basis ?? 'per_person',
            'price_valid_until' => $this->nullIfBlank($data['price_valid_until'] ?? null),
            'booking_deadline_days' => $this->numericOrNull($data['booking_deadline_days'] ?? null),
            'cancellation_policy' => $this->nullIfBlank($data['cancellation_policy'] ?? null),
            'refund_policy' => $this->nullIfBlank($data['refund_policy'] ?? null),
            'payment_terms' => $this->nullIfBlank($data['payment_terms'] ?? null),
            'terms_conditions' => $this->nullIfBlank($data['terms_conditions'] ?? null),
            'internal_notes' => $this->nullIfBlank($data['internal_notes'] ?? null),

            // Meeting Point & Pickup Location
            'meeting_point_type' => $this->nullIfBlank($data['meeting_point_type'] ?? null),
            'meeting_point_name' => $this->nullIfBlank($data['meeting_point_name'] ?? null),
            'meeting_point_city' => $this->nullIfBlank($data['meeting_point_city'] ?? null),
            'meeting_point_instructions' => $this->nullIfBlank($data['meeting_point_instructions'] ?? null),
            'pickup_available' => $request->has('pickup_available')
                ? $request->boolean('pickup_available')
                : (bool) ($package?->pickup_available ?? false),
            'pickup_included' => $request->has('pickup_included')
                ? $request->boolean('pickup_included')
                : (bool) ($package?->pickup_included ?? false),
            'pickup_type' => $this->nullIfBlank($data['pickup_type'] ?? null),
            'pickup_coverage_area' => $this->nullIfBlank($data['pickup_coverage_area'] ?? null),
            'pickup_additional_charges' => $this->numericOrNull($data['pickup_additional_charges'] ?? null),
            'pickup_charge_currency' => $data['pickup_charge_currency'] ?? $package?->pickup_charge_currency ?? 'USD',
            'custom_pickup_location_name' => $this->nullIfBlank($data['custom_pickup_location_name'] ?? null),
            'custom_pickup_address' => $this->nullIfBlank($data['custom_pickup_address'] ?? null),
            'custom_pickup_google_maps_url' => $this->nullIfBlank($data['custom_pickup_google_maps_url'] ?? null),
            'custom_pickup_instructions' => $this->nullIfBlank($data['custom_pickup_instructions'] ?? null),
            'airport_name' => $this->nullIfBlank($data['airport_name'] ?? null),
            'airport_code' => $this->nullIfBlank($data['airport_code'] ?? null),
            'airport_flight_details_required' => $request->has('airport_flight_details_required')
                ? $request->boolean('airport_flight_details_required')
                : (bool) ($package?->airport_flight_details_required ?? false),
            'airport_transfer_included' => $request->has('airport_transfer_included')
                ? $request->boolean('airport_transfer_included')
                : (bool) ($package?->airport_transfer_included ?? false),
            'airport_transfer_additional_cost' => $this->numericOrNull($data['airport_transfer_additional_cost'] ?? null),
            'arrival_meeting_instructions' => $this->nullIfBlank($data['arrival_meeting_instructions'] ?? null),
            'guest_pickup_information' => $this->nullIfBlank($data['guest_pickup_information'] ?? null),

            // Legacy meeting-point / pickup and SEO fields posted by the form.
            // These were validated and fillable but never persisted — the
            // administrator's input was silently discarded.
            'pickup_options' => $this->listOrNull($data['pickup_options'] ?? null),
            'default_meeting_point_name' => $this->nullIfBlank($data['default_meeting_point_name'] ?? null),
            'meeting_point_address' => $this->nullIfBlank($data['meeting_point_address'] ?? null),
            'meeting_point_latitude' => $this->numericOrNull($data['meeting_point_latitude'] ?? null),
            'meeting_point_longitude' => $this->numericOrNull($data['meeting_point_longitude'] ?? null),
            'meeting_point_google_maps_url' => $this->nullIfBlank($data['meeting_point_google_maps_url'] ?? null),
            'pickup_pricing_type' => $this->nullIfBlank($data['pickup_pricing_type'] ?? null) ?? $package?->pickup_pricing_type ?? 'included',
            'pickup_fee' => $this->numericOrNull($data['pickup_fee'] ?? null) ?? $package?->pickup_fee ?? 0,
            'pickup_area_name' => $this->nullIfBlank($data['pickup_area_name'] ?? null),
            'pickup_time_info' => $this->nullIfBlank($data['pickup_time_info'] ?? null),
            'dropoff_arrangements' => $this->nullIfBlank($data['dropoff_arrangements'] ?? null),
            'pickup_instructions' => $this->nullIfBlank($data['pickup_instructions'] ?? null),
            'canonical_url' => $this->nullIfBlank($data['canonical_url'] ?? null),
            'robots_indexing' => $this->nullIfBlank($data['robots_indexing'] ?? null) ?? $package?->robots_indexing ?? 'index, follow',
            'og_title' => $this->nullIfBlank($data['og_title'] ?? null),
            'og_description' => $this->nullIfBlank($data['og_description'] ?? null),
            'og_image' => $this->nullIfBlank($data['og_image'] ?? null),
            'focus_keyword' => $this->nullIfBlank($data['focus_keyword'] ?? null),
            'selling_price' => $this->numericOrNull($data['selling_price'] ?? null) ?? 0,
            'adult_price' => $this->numericOrNull($data['adult_price'] ?? null),
            'child_price' => $this->numericOrNull($data['child_price'] ?? null),
            'single_supplement' => $this->numericOrNull($data['single_supplement'] ?? null) ?? 0,
            'deposit_percentage' => $this->numericOrNull($data['deposit_percentage'] ?? null) ?? 30,
            'currency' => strtoupper((string) $data['currency']),
            'sort_order' => $this->numericOrNull($data['sort_order'] ?? null) ?? $package?->sort_order ?? 0,
            'is_active' => $isActive,
            'is_published' => $publish,
            'published_at' => $publish ? ($package?->published_at ?: now()) : null,
            'is_featured' => $request->has('is_featured')
                ? $request->boolean('is_featured')
                : (bool) ($package?->is_featured ?? false),
            'supplier_hotel_cost' => $this->numericOrNull($data['supplier_hotel_cost'] ?? null) ?? $package?->supplier_hotel_cost ?? 0,
            'park_fees_cost' => $this->numericOrNull($data['park_fees_cost'] ?? null) ?? $package?->park_fees_cost ?? 0,
            'transport_cost' => $this->numericOrNull($data['transport_cost'] ?? null) ?? $package?->transport_cost ?? 0,
            'guide_cost' => $this->numericOrNull($data['guide_cost'] ?? null) ?? $package?->guide_cost ?? 0,
            'meals_cost' => $this->numericOrNull($data['meals_cost'] ?? null) ?? $package?->meals_cost ?? 0,
            'transfers_cost' => $this->numericOrNull($data['transfers_cost'] ?? null) ?? $package?->transfers_cost ?? 0,
            'other_costs' => $this->numericOrNull($data['other_costs'] ?? null) ?? $package?->other_costs ?? 0,
        ];

        if ($request->filled('slug')) {
            $attributes['slug'] = Str::slug((string) $data['slug']);
        } elseif ($package === null) {
            // The model generates a slug unique inside the selected parent.
            $attributes['slug'] = null;
        }

        return $attributes;
    }

    private function shouldPublish(Request $request, ?TourPackage $package): bool
    {
        $action = $request->input('save_action');

        if ($action === 'publish') {
            return true;
        }

        if ($action === 'draft') {
            return false;
        }

        if ($request->has('is_published')) {
            return $request->boolean('is_published');
        }

        return (bool) ($package?->is_published ?? false);
    }

    private function resolveCoverImage(Request $request, ?TourPackage $package): ?string
    {
        if ($request->hasFile('cover_image_upload')) {
            return $request->file('cover_image_upload')->store('packages/covers', 'public');
        }

        if ($request->has('cover_image')) {
            return $this->nullIfBlank($request->input('cover_image'));
        }

        return $package?->cover_image;
    }

    /**
     * @return array<int, string>
     */
    private function resolveGallery(Request $request, ?TourPackage $package): array
    {
        $hasSubmittedGallery = $request->has('gallery_present')
            || $request->has('gallery')
            || $request->hasFile('gallery_uploads');

        $paths = $hasSubmittedGallery
            ? $this->normalizeList($request->input('gallery', []))
            : $this->normalizeList($package?->gallery ?? []);

        foreach ((array) $request->file('gallery_uploads', []) as $file) {
            $paths[] = $file->store('packages/gallery', 'public');
        }

        return array_values(array_unique(array_filter($paths)));
    }

    private function syncTranslations(TourPackage $package, Request $request): void
    {
        // Only replace translations when the section was actually submitted;
        // a partial update must not erase other sections.
        if (! $request->has('translations')) {
            return;
        }

        if (! Schema::hasTable('tour_package_translations')) {
            $this->noteSkipped('tour_package_translations table');

            return;
        }

        $package->translations()->delete();

        $submitted = (array) $request->input('translations', []);

        foreach (LocaleHelper::translationLocales() as $locale) {
            $row = is_array($submitted[$locale] ?? null) ? $submitted[$locale] : [];

            $attributes = [
                'name' => $this->nullIfBlank($row['name'] ?? null),
                'tagline' => $this->nullIfBlank($row['tagline'] ?? null),
                'short_description' => $this->nullIfBlank($row['short_description'] ?? null),
                'description' => $this->nullIfBlank($row['description'] ?? null),
                'accommodation_summary' => $this->nullIfBlank($row['accommodation_summary'] ?? null),
                'route_summary' => $this->nullIfBlank($row['route_summary'] ?? null),
                'highlights' => $this->listOrNull($row['highlights'] ?? null),
                'inclusions' => $this->listOrNull($row['inclusions'] ?? null),
                'exclusions' => $this->listOrNull($row['exclusions'] ?? null),
                'what_to_bring' => $this->listOrNull($row['what_to_bring'] ?? null),
                'good_to_know' => $this->listOrNull($row['good_to_know'] ?? null),
                'faqs' => $this->faqListOrNull($row['faqs'] ?? null),
                'meta_title' => $this->nullIfBlank($row['meta_title'] ?? null),
                'meta_description' => $this->nullIfBlank($row['meta_description'] ?? null),
                'meta_keywords' => $this->nullIfBlank($row['meta_keywords'] ?? null),
                'price_note' => $this->nullIfBlank($row['price_note'] ?? null),
                'cancellation_policy' => $this->nullIfBlank($row['cancellation_policy'] ?? null),
                'payment_terms' => $this->nullIfBlank($row['payment_terms'] ?? null),
                'terms_conditions' => $this->nullIfBlank($row['terms_conditions'] ?? null),
            ];

            if (! $this->hasAnyContent($attributes)) {
                continue;
            }

            $package->translations()->create(array_merge($attributes, ['locale' => $locale]));
        }
    }

    private function syncItinerary(TourPackage $package, Request $request): void
    {
        if (! $request->has('itinerary_days')) {
            return;
        }

        if (! Schema::hasTable('package_itinerary_days')) {
            $this->noteSkipped('package_itinerary_days table');

            return;
        }

        $package->itineraryDays()->delete();

        $days = (array) $request->input('itinerary_days', []);
        $position = 0;

        foreach ($days as $index => $day) {
            if (! is_array($day)) {
                continue;
            }

            $hasUploads = $request->hasFile("itinerary_days.{$index}.cover_image_upload")
                || $request->hasFile("itinerary_days.{$index}.gallery_uploads");

            if (! $hasUploads && $this->itineraryRowIsEmpty($day)) {
                continue;
            }

            $position++;

            $record = $package->itineraryDays()->create([
                'day_number' => $position,
                'title' => $this->nullIfBlank($day['title'] ?? null),
                'description' => $this->nullIfBlank($day['description'] ?? null),
                'destination' => $this->nullIfBlank($day['destination'] ?? null),
                'start_point' => $this->nullIfBlank($day['start_point'] ?? null),
                'end_point' => $this->nullIfBlank($day['end_point'] ?? null),
                'route' => $this->nullIfBlank($day['route'] ?? null),
                'activities' => $this->listOrNull($day['activities'] ?? null),
                'optional_activities' => $this->listOrNull($day['optional_activities'] ?? null),
                'driving_time' => $this->nullIfBlank($day['driving_time'] ?? null),
                'accommodation_id' => $this->numericOrNull($day['accommodation_id'] ?? null),
                'room_type_id' => $this->numericOrNull($day['room_type_id'] ?? null),
                'accommodation_notes' => $this->nullIfBlank($day['accommodation_notes'] ?? null),
                'meals' => $this->normalizeMeals($day['meals'] ?? null),
                'meal_plan' => $this->nullIfBlank($day['meal_plan'] ?? null),
                'cover_image' => $this->resolveDayCover($request, $index, $day),
                'gallery_images' => $this->resolveDayGallery($request, $index, $day),
                'is_overnight' => $this->booleanValue($day['is_overnight'] ?? true),
                'internal_notes' => $this->nullIfBlank($day['internal_notes'] ?? null),
                'sort_order' => $position,
            ]);

            $this->syncDayTranslations($record, $day);
        }
    }

    private function syncDayTranslations(PackageItineraryDay $day, array $data): void
    {
        if (! Schema::hasTable('package_itinerary_day_translations')) {
            $this->noteSkipped('package_itinerary_day_translations table');

            return;
        }

        $submitted = is_array($data['translations'] ?? null) ? $data['translations'] : [];

        foreach (LocaleHelper::translationLocales() as $locale) {
            $row = is_array($submitted[$locale] ?? null) ? $submitted[$locale] : [];

            $attributes = [
                'title' => $this->nullIfBlank($row['title'] ?? null),
                'description' => $this->nullIfBlank($row['description'] ?? null),
                'destination' => $this->nullIfBlank($row['destination'] ?? null),
                'activities' => $this->listOrNull($row['activities'] ?? null),
                'optional_activities' => $this->listOrNull($row['optional_activities'] ?? null),
                'meal_plan' => $this->nullIfBlank($row['meal_plan'] ?? null),
                'accommodation_notes' => $this->nullIfBlank($row['accommodation_notes'] ?? null),
            ];

            if (! $this->hasAnyContent($attributes)) {
                continue;
            }

            $day->translations()->create(array_merge($attributes, ['locale' => $locale]));
        }
    }

    private function resolveDayCover(Request $request, int|string $index, array $day): ?string
    {
        $upload = $request->file("itinerary_days.{$index}.cover_image_upload");

        if ($upload) {
            return $upload->store('packages/itinerary', 'public');
        }

        return $this->nullIfBlank($day['cover_image'] ?? null);
    }

    /**
     * @return array<int, string>|null
     */
    private function resolveDayGallery(Request $request, int|string $index, array $day): ?array
    {
        $paths = $this->normalizeList($day['existing_gallery_images'] ?? []);

        foreach ((array) $request->file("itinerary_days.{$index}.gallery_uploads", []) as $file) {
            $paths[] = $file->store('packages/itinerary', 'public');
        }

        $paths = array_values(array_unique(array_filter($paths)));

        return $paths === [] ? null : $paths;
    }

    private function syncRoomOptions(TourPackage $package, Request $request): void
    {
        if (! $request->has('room_options') && ! $request->has('room_supplements')) {
            return;
        }

        if (! Schema::hasTable('package_room_options')) {
            $this->noteSkipped('package_room_options table');

            return;
        }

        $package->roomOptions()->delete();

        $options = (array) $request->input('room_options', []);

        foreach ($options as $roomTypeId => $option) {
            if (! is_numeric($roomTypeId) || ! is_array($option)) {
                continue;
            }

            if (! $this->booleanValue($option['enabled'] ?? false)) {
                continue;
            }

            if (! RoomType::whereKey($roomTypeId)->exists()) {
                continue;
            }

            $basis = $option['supplement_basis'] ?? 'per_person';

            $package->roomOptions()->create([
                'room_type_id' => (int) $roomTypeId,
                'supplement_price' => (float) ($option['supplement_price'] ?? 0),
                'supplement_basis' => in_array($basis, ['per_person', 'per_room', 'per_booking'], true)
                    ? $basis
                    : 'per_person',
                'base_occupancy' => $this->nullIfBlank($option['base_occupancy'] ?? null),
                'child_sharing_allowed' => array_key_exists('child_sharing_allowed', $option)
                    ? $this->booleanValue($option['child_sharing_allowed'])
                    : null,
                'child_supplement_price' => $this->nullIfBlank($option['child_supplement_price'] ?? null),
                'max_occupancy' => $this->nullIfBlank($option['max_occupancy'] ?? null),
                'occupancy_notes' => $this->nullIfBlank($option['occupancy_notes'] ?? null),
                'is_available' => true,
            ]);
        }

        // Preserve the older room_supplements payload used by existing modules.
        $legacyOptions = (array) $request->input('room_supplements', []);

        foreach ($legacyOptions as $roomTypeId => $price) {
            if (! is_numeric($roomTypeId) || ! is_numeric($price)) {
                continue;
            }

            if (! RoomType::whereKey($roomTypeId)->exists()) {
                continue;
            }

            $package->roomOptions()->updateOrCreate(
                ['room_type_id' => (int) $roomTypeId],
                ['supplement_price' => (float) $price, 'is_available' => true],
            );
        }
    }

    private function syncDepartures(TourPackage $package, Request $request): void
    {
        if (! $request->has('departures')) {
            return;
        }

        if (! Schema::hasTable('package_departures')) {
            $this->noteSkipped('package_departures table');

            return;
        }

        $submitted = (array) $request->input('departures', []);
        $existing = $package->departures()->get()->keyBy('id');
        $keptIds = [];

        foreach ($submitted as $departure) {
            if (! is_array($departure)) {
                continue;
            }

            $start = $this->nullIfBlank($departure['start_date'] ?? null);
            if ($start === null) {
                continue;
            }

            $capacity = $this->numericOrNull($departure['capacity'] ?? null);

            $attributes = [
                'start_date' => $start,
                'end_date' => $this->nullIfBlank($departure['end_date'] ?? null),
                'capacity' => $capacity !== null ? (int) $capacity : 20,
                'is_active' => array_key_exists('is_active', $departure)
                    ? $this->booleanValue($departure['is_active'])
                    : true,
                'internal_notes' => $this->nullIfBlank($departure['internal_notes'] ?? null),
            ];

            $id = $departure['id'] ?? null;
            if (is_numeric($id) && $existing->has((int) $id)) {
                $existing->get((int) $id)->update($attributes);
                $keptIds[] = (int) $id;
            } else {
                $created = $package->departures()->create($attributes);
                $keptIds[] = $created->id;
            }
        }

        foreach ($existing as $departure) {
            if (in_array($departure->id, $keptIds, true)) {
                continue;
            }

            if ($departure->bookings()->exists()) {
                $departure->update(['is_active' => false]);
            } else {
                $departure->delete();
            }
        }
    }

    private function itineraryRowIsEmpty(array $day): bool
    {
        $fields = [
            'title', 'description', 'destination', 'start_point', 'end_point',
            'route', 'activities', 'optional_activities', 'driving_time',
            'accommodation_id', 'room_type_id', 'accommodation_notes',
            'meal_plan', 'cover_image', 'internal_notes',
        ];

        foreach ($fields as $field) {
            if ($this->hasContent($day[$field] ?? null)) {
                return false;
            }
        }

        if ($this->normalizeMeals($day['meals'] ?? null) !== '') {
            return false;
        }

        if ($this->normalizeList($day['existing_gallery_images'] ?? []) !== []) {
            return false;
        }

        if (! empty($day['gallery_uploads'])) {
            return false;
        }

        foreach ((array) ($day['translations'] ?? []) as $translation) {
            if (is_array($translation) && $this->hasAnyContent($translation)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, string>|null
     */
    private function listOrNull(mixed $value, bool $splitCommas = false): ?array
    {
        $items = $this->normalizeList($value, $splitCommas);

        return $items === [] ? null : $items;
    }

    /**
     * @return array<int, string>
     */
    private function normalizeList(mixed $value, bool $splitCommas = false): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                $pattern = $splitCommas ? '/,|\r\n|\r|\n/' : '/\r\n|\r|\n/';
                $value = preg_split($pattern, $value) ?: [];
            }
        }

        if (! is_array($value)) {
            return [];
        }

        $flat = [];
        array_walk_recursive($value, function ($item) use (&$flat) {
            if (is_scalar($item)) {
                $flat[] = trim((string) $item);
            }
        });

        return array_values(array_unique(array_filter($flat, fn ($item) => $item !== '')));
    }

    /**
     * @return array<int, array{question: string, answer: string}>|null
     */
    private function faqListOrNull(mixed $value): ?array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }

        if (! is_array($value)) {
            return null;
        }

        $faqs = [];

        foreach (array_values($value) as $faq) {
            if (! is_array($faq)) {
                continue;
            }

            $question = trim((string) ($faq['question'] ?? ''));
            $answer = trim((string) ($faq['answer'] ?? ''));

            if ($question === '' && $answer === '') {
                continue;
            }

            $faqs[] = ['question' => $question, 'answer' => $answer];
        }

        return $faqs === [] ? null : $faqs;
    }

    private function normalizeMeals(mixed $value): string
    {
        if (is_string($value)) {
            $value = preg_split('/,|\r\n|\r|\n/', $value) ?: [];
        }

        if (! is_array($value)) {
            return '';
        }

        $meals = array_values(array_unique(array_filter(array_map(
            fn ($meal) => is_scalar($meal) ? trim((string) $meal) : '',
            $value,
        ), fn ($meal) => $meal !== '')));

        return implode(', ', $meals);
    }

    private function hasAnyContent(array $attributes): bool
    {
        foreach ($attributes as $value) {
            if ($this->hasContent($value)) {
                return true;
            }
        }

        return false;
    }

    private function hasContent(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if ($this->hasContent($item)) {
                    return true;
                }
            }

            return false;
        }

        if (is_string($value)) {
            return trim($value) !== '';
        }

        return $value !== null;
    }

    /**
     * Mode selects let a package inherit the global rule or override it.
     * "inherit" stores NULL, which the pricing service reads as "use global".
     */
    private function tristate(mixed $mode, ?bool $fallback): ?bool
    {
        return match ($mode) {
            'enabled' => true,
            'disabled' => false,
            'inherit' => null,
            default => $fallback,
        };
    }

    private function pricingRowsOrNull(array $rows): ?array
    {
        return $rows === [] ? null : array_values($rows);
    }

    private function nullIfBlank(mixed $value): mixed
    {
        if (is_string($value)) {
            $value = trim($value);

            return $value === '' ? null : $value;
        }

        return $value;
    }

    private function booleanValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Blank or non-numeric input becomes null instead of "" reaching a
     * decimal/int column (which fatals the save under MySQL strict mode).
     */
    private function numericOrNull(mixed $value): int|float|string|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $value = trim($value);

            if ($value === '' || ! is_numeric($value)) {
                return null;
            }
        }

        return is_numeric($value) ? $value : null;
    }

    /**
     * Guarantee every tour_packages column the save wants to write exists.
     *
     * A database behind its migrations used to abort the whole save with a
     * QueryException (HTTP 500, form lost). Now we run pending migrations
     * when possible and otherwise drop only the unsupported keys.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function guardPackageColumns(array $attributes): array
    {
        if (! Schema::hasTable('tour_packages')) {
            return $attributes;
        }

        $relatedTables = [
            'tour_package_translations',
            'package_itinerary_days',
            'package_itinerary_day_translations',
            'package_room_options',
            'package_departures',
        ];

        $fillable = array_flip((new TourPackage)->getFillable());
        $existing = array_flip(Schema::getColumnListing('tour_packages'));
        $missingColumns = array_diff(
            array_keys(array_intersect_key($attributes, $fillable)),
            array_keys($existing)
        );
        $missingTables = array_values(array_filter(
            $relatedTables,
            fn ($table) => ! Schema::hasTable($table)
        ));

        if ($missingColumns === [] && $missingTables === []) {
            return array_intersect_key($attributes, $existing);
        }

        Log::warning('Tour package save found missing schema: columns=['.implode(', ', $missingColumns).'] tables=['.implode(', ', $missingTables).']');

        $this->runPendingMigrations();

        $existing = array_flip(Schema::getColumnListing('tour_packages'));
        $stillMissing = array_diff(
            array_keys(array_intersect_key($attributes, $fillable)),
            array_keys($existing)
        );

        foreach ($stillMissing as $column) {
            $this->noteSkipped('tour_packages.'.$column);
        }

        return array_intersect_key($attributes, $existing);
    }

    private function runPendingMigrations(): void
    {
        if ($this->migrateAttempted) {
            return;
        }

        $lock = null;
        $acquired = false;

        try {
            try {
                $lock = Cache::lock('admin:tour-packages:migrate', 60);
                $acquired = $lock->get();
            } catch (\Throwable $lockError) {
                $acquired = ! $this->migrateAttempted;
                Log::notice('Cache lock unavailable during tour package save: '.$lockError->getMessage());
            }

            if ($acquired) {
                $this->migrateAttempted = true;
                Artisan::call('migrate', ['--force' => true]);
                Log::info('Pending migrations were run while saving a tour package.');
            }
        } catch (\Throwable $e) {
            Log::error('Automatic migrate during tour package save failed: '.$e->getMessage());
        } finally {
            if ($acquired && $lock !== null) {
                try {
                    $lock->release();
                } catch (\Throwable $e) {
                    Log::notice('Could not release the migrate lock: '.$e->getMessage());
                }
            }
        }
    }

    private function noteSkipped(string $item): void
    {
        if (! in_array($item, $this->skippedSchemaItems, true)) {
            $this->skippedSchemaItems[] = $item;
            Log::error('Tour package save skipped schema item: '.$item);
        }
    }

    private function successMessage(string $base): string
    {
        if ($this->skippedSchemaItems === []) {
            return $base;
        }

        return $base.' Note: some fields were not saved because the database is missing: '
            .implode(', ', $this->skippedSchemaItems).'. Run "php artisan migrate --force" to fix it.';
    }

    private function submissionTokenUsed(string $token): bool
    {
        try {
            return Cache::get('tour-package-submit:'.$token) !== null;
        } catch (\Throwable $e) {
            Log::notice('Could not read submission token: '.$e->getMessage());

            return false;
        }
    }

    private function markSubmissionToken(string $token, int $packageId): void
    {
        try {
            Cache::put('tour-package-submit:'.$token, $packageId, now()->addMinutes(30));
        } catch (\Throwable $e) {
            Log::notice('Could not store submission token: '.$e->getMessage());
        }
    }
}
