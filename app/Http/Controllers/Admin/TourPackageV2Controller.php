<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourPackageV2Request;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourPackage;
use App\Models\TourRouteStop;
use App\Services\AiTranslationService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TourPackageV2Controller extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Tour::with(['category', 'destination']);

            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                    if (Schema::hasColumn('tours', 'operator')) {
                        $q->orWhere('operator', 'like', "%{$search}%");
                    }
                    if (Schema::hasColumn('tours', 'category_label')) {
                        $q->orWhere('category_label', 'like', "%{$search}%");
                    }
                });
            }

            if ($request->filled('status')) {
                if ($request->status === 'published') {
                    $query->where('is_published', true);
                } elseif ($request->status === 'draft') {
                    $query->where('is_published', false);
                }
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            $packages = $query->latest()->paginate(15)->withQueryString();

            $stats = [
                'total' => Tour::count(),
                'published' => Tour::where('is_published', true)->count(),
                'drafts' => Tour::where('is_published', false)->count(),
                'featured' => Tour::where('is_featured', true)->count(),
            ];

            $categories = (Schema::hasTable('categories') && Schema::hasColumn('categories', 'name')) ? Category::orderBy('name')->get() : Category::all();
            $destinations = (Schema::hasTable('destinations') && Schema::hasColumn('destinations', 'name')) ? Destination::orderBy('name')->get() : Destination::all();

            return view('admin.tour-packages-v2.index', compact('packages', 'stats', 'categories', 'destinations'));
        } catch (\Throwable $e) {
            Log::error('TourPackageV2Controller index error: '.$e->getMessage(), ['exception' => $e]);

            $packages = Tour::latest()->paginate(15);
            $stats = ['total' => 0, 'published' => 0, 'drafts' => 0, 'featured' => 0];
            $categories = collect();
            $destinations = collect();

            return view('admin.tour-packages-v2.index', compact('packages', 'stats', 'categories', 'destinations'));
        }
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $existingTranslations = collect();
        $tour = null;

        return view('admin.tour-packages-v2.builder', compact('tour', 'categories', 'destinations', 'existingTranslations'));
    }

    public function store(TourPackageV2Request $request)
    {
        try {
            $token = is_string($request->input('_submission_token')) ? trim($request->input('_submission_token')) : '';

            if ($token !== '') {
                try {
                    return Cache::lock('v2-package-submit:'.$token, 60)->block(35, function () use ($request, $token) {
                        if ($existingId = Cache::get('v2-package-submit:'.$token)) {
                            $existingTour = Tour::find($existingId);
                            $targetRoute = $existingTour ? route('admin.tour-packages-v2.edit', $existingTour) : route('admin.tour-packages-v2.index');
                            return redirect()->to($targetRoute)->with('success', 'Tour package created successfully!');
                        }

                        $response = $this->handleStore($request);

                        if (session('success') && isset($request->attributes->get('created_tour_id'))) {
                            Cache::put('v2-package-submit:'.$token, $request->attributes->get('created_tour_id'), now()->addMinutes(30));
                        }

                        return $response;
                    });
                } catch (LockTimeoutException $lockError) {
                    Log::notice('V2 package submit lock timed out: '.$lockError->getMessage());
                }
            }

            return $this->handleStore($request);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('V2 Tour package creation failed: '.$e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The package could not be created: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleStore(TourPackageV2Request $request)
    {
        $this->prepareListInput($request);
        $this->normalizeTourDecimalInputs($request);

        $validated = $request->validated();
        $this->assertTourRelatedSchemaReady($request);

        $data = $request->except(['featured_image', 'featured_image_upload', 'brochure_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'inclusions_raw', 'exclusions_raw', 'what_to_bring_raw', 'good_to_know_raw', 'extras', 'accommodation_options', 'route_stops', '_submission_token', 'save_action', 'custom_activity']);

        if (empty($data['title'])) {
            $data['title'] = 'Untitled Package Draft ' . date('Y-m-d H:i');
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        $data['accommodation_options'] = $this->normaliseAccommodationOptions($request);

        $saveAction = $request->input('save_action', 'draft');
        $data['is_published'] = $saveAction === 'publish' ? 1 : ($request->has('is_published') ? (int) (bool) $request->input('is_published') : 0);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['limited_offer'] = $request->has('limited_offer') ? 1 : 0;

        $pickupOptions = (array) $request->input('pickup_options', []);
        $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
        $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;

        if ($request->hasFile('featured_image_upload')) {
            $featuredImage = $this->storeFeaturedImage($request->file('featured_image_upload'));
            if ($featuredImage !== null) {
                $data['featured_image'] = $featuredImage;
            }
        } elseif ($request->filled('featured_image')) {
            $data['featured_image'] = $request->featured_image;
        }

        if ($request->hasFile('brochure_upload')) {
            $brochurePath = $this->storeBrochure($request->file('brochure_upload'));
            if ($brochurePath !== null) {
                $data['brochure_path'] = $brochurePath;
            }
        }

        $data = $this->guardTourColumns($data);

        $tour = DB::transaction(function () use ($request, $data) {
            $tour = Tour::create($data);

            if ($request->has('route_stops')) {
                $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
            }

            if ($request->hasFile('gallery_images') && Schema::hasTable('tour_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('tours/gallery', 'public');
                    $tour->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            if ($request->has('gallery_library') && is_array($request->gallery_library)) {
                foreach ($request->gallery_library as $path) {
                    if ($path) {
                        $tour->images()->create([
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            if ($request->has('translations')) {
                $this->saveTranslations($tour, (array) $request->translations);
            }

            // Optional sync to child TourPackage rows if accommodation tiers exist
            $this->syncChildTourPackages($tour);

            return $tour;
        });

        $request->attributes->set('created_tour_id', $tour->id);
        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tour-packages-v2.edit', $tour)
            ->with('success', 'Tour package created successfully!');
    }

    public function show(Tour $tour)
    {
        return redirect()->route('admin.tour-packages-v2.edit', $tour);
    }

    public function edit(Tour $tour)
    {
        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $existingTranslations = $tour->translations()->orderBy('locale')->get();

        return view('admin.tour-packages-v2.builder', compact('tour', 'categories', 'destinations', 'existingTranslations'));
    }

    public function update(TourPackageV2Request $request, Tour $tour)
    {
        try {
            return $this->handleUpdate($request, $tour);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('V2 Package update failed: '.$e->getMessage(), ['exception' => $e, 'tour' => $tour->slug]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The package could not be updated: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleUpdate(TourPackageV2Request $request, Tour $tour)
    {
        $this->prepareListInput($request);
        $this->normalizeTourDecimalInputs($request);

        $validated = $request->validated();
        $this->assertTourRelatedSchemaReady($request);

        $data = $request->except(['featured_image', 'featured_image_upload', 'brochure_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'inclusions_raw', 'exclusions_raw', 'what_to_bring_raw', 'good_to_know_raw', 'extras', 'accommodation_options', 'route_stops', '_submission_token', 'save_action', 'custom_activity']);

        $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        $data['accommodation_options'] = $this->normaliseAccommodationOptions($request);

        $saveAction = $request->input('save_action', 'draft');
        $data['is_published'] = $saveAction === 'publish' ? 1 : ($request->has('is_published') ? (int) (bool) $request->input('is_published') : 0);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['limited_offer'] = $request->has('limited_offer') ? 1 : 0;

        $pickupOptions = (array) $request->input('pickup_options', []);
        $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
        $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;

        if ($request->hasFile('featured_image_upload')) {
            $newImage = $this->storeFeaturedImage($request->file('featured_image_upload'));
            if ($newImage !== null) {
                if ($tour->featured_image && ! str_contains($tour->featured_image, 'media/')) {
                    Storage::disk('public')->delete($tour->featured_image);
                }
                $data['featured_image'] = $newImage;
            }
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, '/storage/')) {
                $imgPath = Str::after($imgPath, '/storage/');
            } elseif (str_contains($imgPath, 'storage/')) {
                $imgPath = Str::after($imgPath, 'storage/');
            }
            $data['featured_image'] = ltrim($imgPath, '/');
        }

        if ($request->hasFile('brochure_upload')) {
            $brochurePath = $this->storeBrochure($request->file('brochure_upload'));
            if ($brochurePath !== null) {
                if ($tour->brochure_path) {
                    Storage::disk('public')->delete($tour->brochure_path);
                }
                $data['brochure_path'] = $brochurePath;
            }
        }

        $data = $this->guardTourColumns($data);
        $originalTitle = $tour->title;
        $originalShort = $tour->short_description;
        $originalDesc = $tour->description;

        DB::transaction(function () use ($request, $tour, $data, $originalTitle, $originalShort, $originalDesc) {
            $tour->update($data);

            if ($request->has('route_stops')) {
                $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
            }

            $englishChanged = $tour->title !== $originalTitle
                || $tour->short_description !== $originalShort
                || $tour->description !== $originalDesc;

            if ($englishChanged && $tour->translations()->exists()) {
                try {
                    AiTranslationService::markOutdated($tour);
                } catch (\Throwable $e) {
                    Log::warning('Could not mark outdated: '.$e->getMessage());
                }
            }

            if ($request->has('translations')) {
                $this->saveTranslations($tour, (array) $request->translations);
            }

            if ($request->hasFile('gallery_images') && Schema::hasTable('tour_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('tours/gallery', 'public');
                    $tour->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            if ($request->has('gallery_library') && is_array($request->gallery_library)) {
                foreach ($request->gallery_library as $path) {
                    if ($path) {
                        $tour->images()->create([
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            $this->syncChildTourPackages($tour);
        });

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tour-packages-v2.edit', $tour)
            ->with('success', 'Tour package updated successfully!');
    }

    public function preview(Tour $tour)
    {
        $tour->load(['category', 'destination', 'translations', 'images', 'routeStops']);

        return response()
            ->view('admin.tour-packages-v2.preview', compact('tour'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function duplicate(Tour $tour)
    {
        $replica = $tour->replicate([
            'slug',
            'views_count',
            'is_published',
            'created_at',
            'updated_at',
        ]);

        $replica->title = $tour->title . ' (Copy)';
        $replica->slug = Str::slug($tour->title . '-copy-' . time());
        $replica->is_published = false;
        $replica->save();

        // Copy route stops
        foreach ($tour->routeStops as $stop) {
            $replica->routeStops()->create($stop->toArray());
        }

        // Copy translations
        foreach ($tour->translations as $translation) {
            $replica->translations()->create($translation->toArray());
        }

        return redirect()->route('admin.tour-packages-v2.edit', $replica)
            ->with('success', 'Package duplicated successfully! You are now editing the copy.');
    }

    public function togglePublish(Tour $tour)
    {
        $tour->update(['is_published' => ! $tour->is_published]);
        Cache::forget('nav_categories_v7');

        return back()->with('success', 'Package '.($tour->is_published ? 'published' : 'unpublished').'!');
    }

    public function destroy(Tour $tour)
    {
        if ($tour->featured_image) {
            Storage::disk('public')->delete($tour->featured_image);
        }
        $tour->delete();
        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tour-packages-v2.index')
            ->with('success', 'Tour package deleted successfully!');
    }

    public function generateTranslations(Request $request, Tour $tour, AiTranslationService $service)
    {
        if (! $service->isConfigured()) {
            return back()->with('error', 'OpenAI API key is not configured.');
        }

        $force = (bool) $request->input('force', false);
        $result = $service->generateForTour($tour, $force);

        $parts = [];
        if ($result['created'] > 0) $parts[] = $result['created'].' created';
        if ($result['updated'] > 0) $parts[] = $result['updated'].' updated';
        if ($result['skipped'] > 0) $parts[] = $result['skipped'].' skipped';

        $message = 'Translations: '.implode(', ', $parts ?: ['no changes']);

        return back()->with('success', $message);
    }

    private function syncChildTourPackages(Tour $tour): void
    {
        if (! Schema::hasTable('tour_packages')) {
            return;
        }

        $tiers = (array) ($tour->accommodation_options ?? []);
        if (empty($tiers)) {
            return;
        }

        foreach ($tiers as $tier) {
            if (! is_array($tier) || empty($tier['name'])) {
                continue;
            }
            $tierSlug = Str::slug($tour->slug . '-' . $tier['name']);
            TourPackage::updateOrCreate(
                [
                    'tour_id' => $tour->id,
                    'slug' => $tierSlug,
                ],
                [
                    'name' => $tour->title . ' (' . $tier['name'] . ')',
                    'tagline' => $tier['name'] . ' Tier',
                    'short_description' => $tour->short_description,
                    'description' => $tour->description,
                    'package_type' => 'safari',
                    'duration_days' => $tour->duration_days,
                    'duration_nights' => $tour->duration_nights ?: max(0, $tour->duration_days - 1),
                    'start_location' => $tour->starts_in ?: $tour->departure_location ?: 'Arusha',
                    'end_location' => $tour->ends_in ?: $tour->return_location ?: 'Arusha',
                    'selling_price' => (float) ($tier['price'] ?? $tour->price),
                    'currency' => $tour->currency ?: 'USD',
                    'is_published' => $tour->is_published,
                    'is_active' => ! empty($tier['is_active']),
                ]
            );
        }
    }

    private function normaliseAccommodationOptions(Request $request): array
    {
        if (! $request->has('accommodation_options') || ! is_array($request->accommodation_options)) {
            return [];
        }

        $clean = [];
        foreach ($request->accommodation_options as $index => $opt) {
            if (! is_array($opt)) continue;
            $name = trim($opt['name'] ?? '');
            $price = (float) ($opt['price'] ?? 0);
            if (! empty($name)) {
                $imgUrl = $opt['existing_image'] ?? null;
                if ($request->hasFile("accommodation_options.{$index}.image_upload")) {
                    $imgUrl = asset('storage/'.$request->file("accommodation_options.{$index}.image_upload")->store('tours/accommodations', 'public'));
                }
                $clean[] = [
                    'id' => $opt['id'] ?? 'acc_'.Str::random(8),
                    'name' => $name,
                    'price' => $price,
                    'hotels' => is_array($opt['hotels'] ?? null) ? $opt['hotels'] : [],
                    'image' => $imgUrl,
                    'is_active' => ! isset($opt['is_active']) || ! empty($opt['is_active']),
                    'is_default' => ! empty($opt['is_default']),
                ];
            }
        }
        return $clean;
    }

    private function normaliseExtras(array $items): array
    {
        $clean = [];
        foreach ($items as $item) {
            $name = trim(is_array($item) ? ($item['name'] ?? $item['title'] ?? '') : (string) $item);
            if ($name === '') continue;

            $mode = is_array($item) ? ($item['child_pricing_mode'] ?? 'inherit') : 'inherit';
            if (! in_array($mode, ['inherit', 'full', 'fixed', 'percentage', 'free'], true)) $mode = 'inherit';

            $clean[] = [
                'name' => $name,
                'description' => trim(is_array($item) ? (string) ($item['description'] ?? '') : ''),
                'price' => max(0, (float) (is_array($item) ? ($item['price'] ?? 0) : 0)),
                'price_type' => in_array(is_array($item) ? ($item['price_type'] ?? '') : '', ['per_person', 'per_booking'], true) ? $item['price_type'] : 'per_person',
                'child_pricing_mode' => $mode,
                'child_price' => max(0, (float) (is_array($item) ? ($item['child_price'] ?? 0) : 0)),
                'duration' => trim(is_array($item) ? (string) ($item['duration'] ?? '') : ''),
                'image' => trim(is_array($item) ? (string) ($item['image'] ?? '') : ''),
            ];
        }
        return $clean;
    }

    private function prepareListInput(Request $request): void
    {
        $merge = [];
        if (is_string($request->input('languages_offered'))) {
            $merge['languages_offered'] = $this->splitIntoList((string) $request->input('languages_offered'), '/[,;\r\n]+/');
        }

        $listFields = [
            'inclusions_raw' => 'inclusions',
            'exclusions_raw' => 'exclusions',
            'what_to_bring_raw' => 'what_to_bring',
            'good_to_know_raw' => 'good_to_know',
            'inclusions' => 'inclusions',
            'exclusions' => 'exclusions',
            'what_to_bring' => 'what_to_bring',
            'good_to_know' => 'good_to_know',
            'highlights' => 'highlights',
            'what_to_pack' => 'what_to_pack',
            'visa_and_health' => 'visa_and_health',
            'dates_not_available' => 'dates_not_available',
            'seo_secondary_keywords' => 'seo_secondary_keywords',
        ];

        foreach ($listFields as $inputKey => $column) {
            $val = $request->input($inputKey);
            if (is_string($val) && $val !== '' && ! is_array($request->input($column))) {
                $merge[$column] = $this->splitIntoList($val, '/\r\n|\r|\n/');
            }
        }

        $activities = $request->input('activities');
        if (is_string($activities) && $activities !== '') {
            $decoded = json_decode($activities, true);
            if (is_array($decoded)) {
                $merge['activities'] = array_values(array_filter($decoded, fn ($v) => $v !== null && $v !== ''));
            }
        }

        $customActivity = trim((string) $request->input('custom_activity', ''));
        if ($customActivity !== '') {
            try {
                $slug = Str::slug($customActivity);
                $existing = Activity::where('slug', $slug)->first();
                if (! $existing) {
                    $newActivity = Activity::create([
                        'name' => $customActivity,
                        'slug' => $slug,
                        'category' => 'Custom',
                        'is_active' => true,
                        'sort_order' => 999,
                    ]);
                    $currentActivities = $merge['activities'] ?? (is_array($request->input('activities')) ? $request->input('activities') : []);
                    if (! in_array($newActivity->id, $currentActivities)) {
                        $currentActivities[] = $newActivity->id;
                    }
                    $merge['activities'] = array_values($currentActivities);
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to save custom activity: '.$e->getMessage());
            }
        }

        if ($merge !== []) {
            $request->merge($merge);
        }
    }

    private function normalizeTourDecimalInputs(Request $request): void
    {
        foreach ([
            'min_age', 'max_age', 'duration_nights', 'nights', 'group_size_min', 'group_size_max',
            'available_slots', 'spots_per_departure', 'booking_deadline_days', 'number_of_reviews',
            'category_id', 'destination_id', 'child_price', 'child_discount_percent',
            'deposit_required_percent', 'meeting_point_latitude', 'meeting_point_longitude',
            'rating', 'group_discount', 'resident_price', 'group_price', 'net_cost',
        ] as $field) {
            $value = $request->input($field);
            if ($request->exists($field) && is_string($value) && trim($value) === '') {
                $request->merge([$field => null]);
            }
        }

        foreach (['pickup_fee', 'infant_price'] as $field) {
            $value = $request->input($field);
            if ($request->exists($field) && ($value === null || (is_string($value) && trim($value) === ''))) {
                $request->merge([$field => 0]);
            }
        }
    }

    private function splitIntoList(string $value, string $pattern): array
    {
        $items = preg_split($pattern, $value) ?: [];
        return array_values(array_filter(array_map(fn ($item) => trim((string) $item), $items), fn ($item) => $item !== ''));
    }

    private function guardTourColumns(array $data): array
    {
        if (! Schema::hasTable('tours')) {
            return $data;
        }

        $existing = array_flip(Schema::getColumnListing('tours'));

        return array_intersect_key($data, $existing);
    }

    private function assertTourRelatedSchemaReady(Request $request): void
    {
        $requiredTables = [];
        if (is_array($request->input('route_stops')) && $request->input('route_stops') !== []) {
            $requiredTables[] = 'tour_route_stops';
        }
        if (is_array($request->input('translations')) && $request->input('translations') !== []) {
            $requiredTables[] = 'tour_translations';
        }
        if ($request->hasFile('gallery_images') || $request->filled('gallery_library')) {
            $requiredTables[] = 'tour_images';
        }

        $missingTables = array_values(array_filter(array_unique($requiredTables), fn ($table) => ! Schema::hasTable($table)));
        if ($missingTables !== []) {
            Log::warning('Related database tables missing: '.implode(', ', $missingTables));
        }
    }

    private function storeFeaturedImage(UploadedFile $file): ?string
    {
        try {
            return $file->store('tours', 'public');
        } catch (\Throwable $e) {
            Log::error('Storing featured image failed: '.$e->getMessage());
            return null;
        }
    }

    private function storeBrochure(UploadedFile $file): ?string
    {
        try {
            return $file->store('tours/brochures', 'public');
        } catch (\Throwable $e) {
            Log::error('Brochure upload failed: '.$e->getMessage());
            return null;
        }
    }

    private function saveTranslations(Tour $tour, array $translations): void
    {
        if ($translations === [] || ! Schema::hasTable('tour_translations')) {
            return;
        }

        foreach ($translations as $locale => $fields) {
            if (! is_array($fields)) continue;

            $fields = array_filter($fields, fn ($value) => $value !== null && $value !== '' && $value !== []);
            if ($fields === []) continue;

            if (trim((string) ($fields['title'] ?? '')) === '') {
                throw ValidationException::withMessages([
                    'translations.'.$locale.'.title' => __('A translated title is required when other translation content is provided.'),
                ]);
            }

            $fields['manually_edited'] = true;
            $tour->translations()->updateOrCreate(['locale' => $locale], $fields);
        }
    }
}
