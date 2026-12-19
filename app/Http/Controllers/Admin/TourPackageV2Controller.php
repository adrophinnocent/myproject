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
use Illuminate\Support\Facades\Validator;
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
        $categories = Category::orderBy('name')->get()->unique(fn ($c) => strtolower(trim($c->name)));
        $destinations = Destination::orderBy('name')->get()->unique(fn ($d) => strtolower(trim($d->name)));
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

                        $createdTourId = $request->attributes->get('created_tour_id');
                        if ($createdTourId !== null) {
                            try {
                                Cache::put('v2-package-submit:'.$token, $createdTourId, now()->addMinutes(30));
                            } catch (\Throwable $cacheError) {
                                Log::warning('Could not store V2 tour submission token: '.$cacheError->getMessage());
                            }
                        }

                        return $response;
                    });
                } catch (LockTimeoutException $lockError) {
                    Log::notice('V2 package submit lock timed out: '.$lockError->getMessage());

                    $existingId = Cache::get('v2-package-submit:'.$token);
                    $existingTour = $existingId ? Tour::find($existingId) : null;
                    if ($existingTour) {
                        return redirect()->route('admin.tour-packages-v2.edit', $existingTour)
                            ->with('success', 'Tour package created successfully!');
                    }

                    return back()->withInput()->withErrors([
                        'save' => 'A package submission is still being processed. Please wait a moment and try again.',
                    ]);
                }
            }

            return $this->handleStore($request);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('V2 Tour package creation failed: '.$e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The package could not be created. Please review the form and try again.']);
        }
    }

    private function handleStore(TourPackageV2Request $request)
    {
        $this->prepareListInput($request);

        $validated = $request->validated();
        if (is_array($request->input('activities'))) {
            $validated['activities'] = $request->input('activities');
        }
        $translations = $validated['translations'] ?? null;
        $this->assertTourRelatedSchemaReady($request);

        $data = array_intersect_key($validated, array_flip((new Tour)->getFillable()));

        if (empty($data['title'])) {
            $data['title'] = 'Untitled Package Draft '.now()->format('Y-m-d H:i:s');
        }

        if (empty($data['slug'])) {
            $data['slug'] = $this->uniqueTourSlug(Str::slug($data['title']));
        }

        if ($request->has('extras')) {
            $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        }
        $data['accommodation_options'] = $this->normaliseAccommodationOptions($request);

        $saveAction = $request->input('save_action', 'draft');
        $data['is_published'] = $saveAction === 'publish' ? 1 : ($request->has('is_published') ? (int) (bool) $request->input('is_published') : 0);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_bestseller'] = $request->boolean('is_bestseller');
        $data['is_new'] = $request->boolean('is_new');
        $data['limited_offer'] = $request->boolean('limited_offer');

        $pickupOptions = (array) $request->input('pickup_options', []);
        $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
        $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;

        if ($request->hasFile('featured_image_upload')) {
            $featuredImage = $this->storeFeaturedImage($request->file('featured_image_upload'));
            if ($featuredImage === null) {
                throw ValidationException::withMessages([
                    'featured_image_upload' => 'The featured image could not be stored. Please choose another image and try again.',
                ]);
            }
            $data['featured_image'] = $featuredImage;
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, 'unsplash.com')) {
                $data['featured_image'] = null;
            } else {
                if (str_contains($imgPath, '/storage/')) {
                    $imgPath = Str::after($imgPath, '/storage/');
                } elseif (str_contains($imgPath, 'storage/')) {
                    $imgPath = Str::after($imgPath, 'storage/');
                }
                $data['featured_image'] = ltrim($imgPath, '/');
            }
        } else {
            $data['featured_image'] = null;
        }

        if ($request->hasFile('brochure_upload')) {
            $brochurePath = $this->storeBrochure($request->file('brochure_upload'));
            if ($brochurePath === null) {
                throw ValidationException::withMessages([
                    'brochure_upload' => 'The brochure could not be stored. Please choose another file and try again.',
                ]);
            }
            $data['brochure_path'] = $brochurePath;
        }

        $data = $this->guardTourColumns($data);

        $tour = DB::transaction(function () use ($request, $data, $translations) {
            $tour = Tour::create($data);

            if ($request->has('route_stops')) {
                $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
            }

            if ($request->hasFile('gallery_images') && Schema::hasTable('tour_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $this->storePublicUpload($image, 'tours/gallery');
                    if ($path === null) {
                        throw ValidationException::withMessages([
                            'gallery_images' => 'One or more gallery images could not be stored. Please try again.',
                        ]);
                    }
                    $tour->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            if ($request->has('gallery_library') && is_array($request->gallery_library)) {
                foreach ($request->gallery_library as $path) {
                    if ($path && ! $tour->images()->where('image_path', $path)->exists()) {
                        $tour->images()->create([
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            if (is_array($translations)) {
                $this->saveTranslations($tour, $translations);
            }

            // Optional sync to child TourPackage rows if accommodation tiers exist
            $this->syncChildTourPackages($tour);

            return $tour;
        });

        $request->attributes->set('created_tour_id', $tour->id);
        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tour-packages-v2.index')
            ->with('success', 'Successful!');
    }

    public function show(Tour $tour)
    {
        return redirect()->route('admin.tour-packages-v2.edit', $tour);
    }

    public function edit(Tour $tour)
    {
        $categories = Category::orderBy('name')->get()->unique(fn ($c) => strtolower(trim($c->name)));
        $destinations = Destination::orderBy('name')->get()->unique(fn ($d) => strtolower(trim($d->name)));
        $existingTranslations = $tour->translations()->orderBy('locale')->get();

        return view('admin.tour-packages-v2.builder', compact('tour', 'categories', 'destinations', 'existingTranslations'));
    }

    public function update(TourPackageV2Request $request, Tour $tour)
    {
        try {
            $token = is_string($request->input('_submission_token')) ? trim($request->input('_submission_token')) : '';
            $saveAction = $request->input('save_action', 'draft');
            
            if ($token === '') {
                return $this->handleUpdate($request, $tour);
            }

            // Include saveAction in the lock key to allow switching between draft/publish
            $lockKey = 'v2-package-update:'.$tour->id.':'.hash('sha256', $token . ':' . $saveAction);
            $doneKey = $lockKey.':done';

            try {
                return Cache::lock($lockKey, 60)->block(35, function () use ($request, $tour, $doneKey) {
                    if (Cache::get($doneKey)) {
                        return redirect()->route('admin.tour-packages-v2.edit', $tour)
                            ->with('success', 'Tour package updated successfully!');
                    }

                    $response = $this->handleUpdate($request, $tour);
                    try {
                        Cache::put($doneKey, true, now()->addMinutes(30));
                    } catch (\Throwable $cacheError) {
                        Log::warning('Could not store V2 tour update token: '.$cacheError->getMessage());
                    }

                    return $response;
                });
            } catch (LockTimeoutException $lockError) {
                Log::notice('V2 package update lock timed out: '.$lockError->getMessage());
                if (Cache::get($doneKey)) {
                    return redirect()->route('admin.tour-packages-v2.edit', $tour)
                        ->with('success', 'Tour package updated successfully!');
                }

                return back()->withInput()->withErrors([
                    'save' => 'A package update is still being processed. Please wait a moment and try again.',
                ]);
            }
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('V2 Package update failed: '.$e->getMessage(), [
                'exception' => $e, 
                'tour' => $tour->slug,
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The package could not be updated: ' . $e->getMessage()]);
        }
    }

    private function handleUpdate(TourPackageV2Request $request, Tour $tour)
    {
        $this->prepareListInput($request);

        $validated = $request->validated();
        if (is_array($request->input('activities'))) {
            $validated['activities'] = $request->input('activities');
        }
        $translations = $validated['translations'] ?? null;
        $this->assertTourRelatedSchemaReady($request);

        $data = array_intersect_key($validated, array_flip((new Tour)->getFillable()));
        if (! filled($data['slug'] ?? null)) {
            $data['slug'] = $tour->slug;
        } elseif ($data['slug'] !== $tour->slug) {
            $data['slug'] = $this->uniqueTourSlug((string) $data['slug'], $tour->id);
        }

        if ($request->has('extras')) {
            $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        }
        if ($request->has('accommodation_options')) {
            $data['accommodation_options'] = $this->normaliseAccommodationOptions($request);
        }

        $saveAction = $request->input('save_action', $request->input('status'));
        if ($saveAction === 'publish' || $saveAction === 'published') {
            $data['is_published'] = 1;
        } elseif ($saveAction === 'draft') {
            $data['is_published'] = 0;
        } elseif ($request->has('is_published')) {
            $data['is_published'] = (int) $request->boolean('is_published');
        } else {
            $data['is_published'] = (int) $tour->is_published;
        }
        foreach (['is_featured', 'is_bestseller', 'is_new', 'limited_offer'] as $flag) {
            if ($request->has($flag)) {
                $data[$flag] = $request->boolean($flag);
            }
        }

        if ($request->has('pickup_options')) {
            $pickupOptions = (array) $request->input('pickup_options', []);
            $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
            $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;
        }

        $oldFeaturedImage = null;
        $oldBrochurePath = null;
        if ($request->hasFile('featured_image_upload')) {
            $newImage = $this->storeFeaturedImage($request->file('featured_image_upload'));
            if ($newImage === null) {
                throw ValidationException::withMessages([
                    'featured_image_upload' => 'The featured image could not be stored. Please choose another image and try again.',
                ]);
            }
            if ($tour->featured_image && ! str_contains($tour->featured_image, 'media/')) {
                $oldFeaturedImage = $tour->featured_image;
            }
            $data['featured_image'] = $newImage;
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, '/storage/')) {
                $imgPath = Str::after($imgPath, '/storage/');
            } elseif (str_contains($imgPath, 'storage/')) {
                $imgPath = Str::after($imgPath, 'storage/');
            }
            $data['featured_image'] = ltrim($imgPath, '/');
        } else {
            unset($data['featured_image']);
        }

        if ($request->hasFile('brochure_upload')) {
            $brochurePath = $this->storeBrochure($request->file('brochure_upload'));
            if ($brochurePath === null) {
                throw ValidationException::withMessages([
                    'brochure_upload' => 'The brochure could not be stored. Please choose another file and try again.',
                ]);
            }
            $oldBrochurePath = $tour->brochure_path;
            $data['brochure_path'] = $brochurePath;
        }

        // PRESERVE existing complex array fields if omitted during partial edits
        foreach (['itinerary', 'inclusions', 'exclusions', 'highlights', 'faqs', 'what_to_bring', 'good_to_know', 'accommodation_options', 'destinations', 'pickup_locations'] as $arrayField) {
            if (empty($data[$arrayField]) && ! empty($tour->{$arrayField})) {
                if (! $request->has('clear_'.$arrayField) && ! $request->has('remove_'.$arrayField)) {
                    $data[$arrayField] = $tour->{$arrayField};
                }
            }
        }

        $data = $this->guardTourColumns($data);
        $originalSlug = $tour->slug;
        $preserveSlug = $data['slug'] === $originalSlug;
        $originalTitle = $tour->title;
        $originalShort = $tour->short_description;
        $originalDesc = $tour->description;

        DB::transaction(function () use ($request, $tour, $data, $translations, $originalSlug, $preserveSlug, $originalTitle, $originalShort, $originalDesc) {
            $tour->update($data);
            if ($preserveSlug && $tour->slug !== $originalSlug) {
                $tour->slug = $originalSlug;
                $tour->saveQuietly();
            }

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

            if (is_array($translations)) {
                $this->saveTranslations($tour, $translations);
            }

            if ($request->hasFile('gallery_images') && Schema::hasTable('tour_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $this->storePublicUpload($image, 'tours/gallery');
                    if ($path === null) {
                        throw ValidationException::withMessages([
                            'gallery_images' => 'One or more gallery images could not be stored. Please try again.',
                        ]);
                    }
                    $tour->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            if ($request->has('gallery_library') && is_array($request->gallery_library)) {
                foreach ($request->gallery_library as $path) {
                    if ($path && ! $tour->images()->where('image_path', $path)->exists()) {
                        $tour->images()->create([
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            $this->syncChildTourPackages($tour);
        });

        if ($oldFeaturedImage) {
            Storage::disk('public')->delete($oldFeaturedImage);
        }
        if ($oldBrochurePath) {
            Storage::disk('public')->delete($oldBrochurePath);
        }

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tour-packages-v2.index')
            ->with('success', 'Successful!');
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
        if (! $tour->is_published) {
            $publishFields = $tour->only([
                'title', 'short_description', 'category_id', 'destination_id', 'tour_type_enum', 'price', 'duration_days',
            ]);
            $publishFields['tour_type_enum'] = $tour->tour_type_enum ?: $tour->tour_type;
            $validator = Validator::make($publishFields, [
                'title' => 'required|string|max:255',
                'short_description' => 'required|string|max:160',
                'category_id' => 'required|exists:categories,id',
                'destination_id' => 'required|exists:destinations,id',
                'tour_type_enum' => 'required|string|max:30',
                'price' => 'required|numeric|min:0',
                'duration_days' => 'required|integer|min:1|max:365',
            ]);

            if ($validator->fails()) {
                return redirect()->route('admin.tour-packages-v2.edit', $tour)
                    ->withErrors($validator)
                    ->withInput();
            }
        }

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

        foreach ($tiers as $position => $tier) {
            if (! is_array($tier) || empty($tier['name'])) {
                continue;
            }
            $tierId = trim((string) ($tier['id'] ?? 'tier_'.($position + 1)));
            $baseSlug = Str::limit(Str::slug($tour->slug.'-'.$tier['name']), 190, '');
            $package = TourPackage::query()
                ->where('tour_id', $tour->id)
                ->where('migrated_from_legacy', true)
                ->where('legacy_source', 'tours.accommodation_options')
                ->where('legacy_tier_id', $tierId)
                ->first();

            if (! $package) {
                $package = TourPackage::query()
                    ->where('tour_id', $tour->id)
                    ->where('slug', $baseSlug)
                    ->first();
            }

            $attributes = [
                'name' => $tour->title.' ('.$tier['name'].')',
                'tagline' => $tier['name'].' Tier',
                'short_description' => $tour->short_description,
                'description' => $tour->description,
                'package_type' => 'accommodation_tier',
                'duration_days' => $tour->duration_days,
                'duration_nights' => $tour->duration_nights ?: max(0, (int) $tour->duration_days - 1),
                'start_location' => $tour->starts_in ?: $tour->departure_location ?: 'Arusha',
                'end_location' => $tour->ends_in ?: $tour->return_location ?: 'Arusha',
                'selling_price' => (float) ($tier['price'] ?? $tour->price),
                'adult_price' => (float) ($tier['price'] ?? $tour->price),
                'currency' => $tour->currency ?: 'USD',
                'legacy_tier_id' => $tierId,
                'legacy_source' => 'tours.accommodation_options',
                'migrated_from_legacy' => true,
            ];

            if ($package) {
                $package->update($attributes);

                continue;
            }

            $baseSlug = $baseSlug !== '' ? $baseSlug : Str::slug($tour->slug.'-tier-'.$tierId);
            $slug = $baseSlug;
            $suffix = 2;
            while (TourPackage::query()->where('tour_id', $tour->id)->where('slug', $slug)->exists()) {
                $slug = Str::limit($baseSlug, 245, '').'-'.$suffix++;
            }

            TourPackage::create(array_merge($attributes, [
                'tour_id' => $tour->id,
                'safari_id' => null,
                'slug' => $slug,
                'is_active' => false,
                'is_published' => false,
                'published_at' => null,
                'is_featured' => false,
            ]));
        }
    }

    private function normaliseAccommodationOptions(Request $request): array
    {
        if (! $request->has('accommodation_options') || ! is_array($request->accommodation_options)) {
            return [];
        }

        $clean = [];
        foreach ($request->accommodation_options as $index => $opt) {
            if (! is_array($opt)) {
                continue;
            }
            $name = trim((string) ($opt['name'] ?? ''));
            $price = (float) ($opt['price'] ?? 0);
            if (! empty($name)) {
                $imgUrl = $opt['existing_image'] ?? $opt['image'] ?? null;
                if ($request->hasFile("accommodation_options.{$index}.image_upload")) {
                    $imagePath = $this->storePublicUpload($request->file("accommodation_options.{$index}.image_upload"), 'tours/accommodations');
                    if ($imagePath === null) {
                        throw ValidationException::withMessages([
                            "accommodation_options.{$index}.image_upload" => 'The accommodation image could not be stored. Please try again.',
                        ]);
                    }
                    $imgUrl = asset('storage/'.$imagePath);
                }
                $clean[] = [
                    'id' => filled($opt['id'] ?? null) ? trim((string) $opt['id']) : 'tier_'.($index + 1),
                    'name' => $name,
                    'price' => $price,
                    'hotels' => is_array($opt['hotels'] ?? null) ? $opt['hotels'] : [],
                    'image' => $imgUrl,
                    'is_active' => ! empty($opt['is_active']),
                    'is_default' => ! empty($opt['is_default']),
                ];
            }
        }
        return array_values($clean);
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

    private function uniqueTourSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = Str::limit($slug !== '' ? $slug : 'tour-package', 245, '');
        $candidate = $base;
        $suffix = 2;

        while (Tour::withTrashed()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '<>', $ignoreId))
            ->exists()) {
            $candidate = Str::limit($base, 245, '').'-'.$suffix++;
        }

        return $candidate;
    }

    private function prepareListInput(Request $request): void
    {
        $merge = [];

        $jsonFields = [
            'itinerary', 'route_stops', 'accommodation_options', 'extras', 'faqs',
            'translations', 'destinations', 'pickup_options', 'pickup_locations',
            'child_age_brackets', 'best_time_to_go', 'seasonal_pricing',
            'availability_dates', 'emergency_contact', 'seo_translations',
            'seo_secondary_keywords',
        ];

        foreach ($jsonFields as $field) {
            $val = $request->input($field);
            if (is_string($val) && trim($val) !== '') {
                $decoded = json_decode($val, true);
                if (is_array($decoded)) {
                    $merge[$field] = $decoded;
                } else {
                    $merge[$field] = $this->splitIntoList($val, '/[,\r\n]+/ ');
                }
            }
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
        ];

        foreach ($listFields as $inputKey => $column) {
            $val = $request->input($inputKey);
            if (is_string($val) && $val !== '' && ! isset($merge[$column]) && ! is_array($request->input($column))) {
                $merge[$column] = $this->splitIntoList($val, '/\r\n|\r|\n/');
            }
        }

        if (is_string($request->input('languages_offered'))) {
            $merge['languages_offered'] = $this->splitIntoList((string) $request->input('languages_offered'), '/[,;\r\n]+/');
        }

        $activities = $request->input('activities');
        if (is_string($activities) && $activities !== '') {
            $decoded = json_decode($activities, true);
            if (is_array($decoded)) {
                $merge['activities'] = array_values(array_filter($decoded, fn ($v) => $v !== null && $v !== ''));
            } else {
                $merge['activities'] = $this->splitIntoList($activities, '/[,;\r\n]+/');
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

    private function splitIntoList(string $value, string $pattern): array
    {
        $items = preg_split($pattern, $value) ?: [];
        return array_values(array_filter(array_map(fn ($item) => trim((string) $item), $items), fn ($item) => $item !== ''));
    }

    private function guardTourColumns(array $data): array
    {
        if (! Schema::hasTable('tours')) {
            Log::error('V2 tour save blocked because the tours table is missing.');
            abort(503, 'The tour package could not be saved because the database schema is incomplete.');
        }

        $fillable = array_flip((new Tour)->getFillable());
        $existing = array_flip(Schema::getColumnListing('tours'));
        $missing = array_values(array_diff(
            array_keys(array_intersect_key($data, $fillable)),
            array_keys($existing)
        ));

        if ($missing !== []) {
            Log::error('V2 tour save blocked because required database columns are missing.', ['columns' => $missing]);
            abort(503, 'The tour package could not be saved because the database schema is incomplete.');
        }

        return array_intersect_key($data, $fillable);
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
        if (is_array($request->input('accommodation_options')) && $request->input('accommodation_options') !== []) {
            $requiredTables[] = 'tour_packages';
        }

        $missingTables = array_values(array_filter(
            array_unique($requiredTables),
            fn ($table) => ! Schema::hasTable($table)
        ));
        if ($missingTables !== []) {
            Log::error('V2 tour save blocked because related tables are missing.', ['tables' => $missingTables]);
            abort(503, 'The tour package could not be saved because the database schema is incomplete.');
        }
    }

    /**
     * Synchronize route stops by stable IDs so editing does not replace rows.
     *
     * @param  array<int, array<string, mixed>>  $stops
     */
    private function syncRouteStops(Tour $tour, array $stops): void
    {
        if (! Schema::hasTable('tour_route_stops')) {
            if ($stops !== []) {
                abort(503, 'Route stops cannot be saved because the database schema is incomplete.');
            }

            return;
        }

        $existing = $tour->routeStops()->get()->keyBy('id');
        $retainedIds = [];

        foreach (array_values($stops) as $index => $stop) {
            if (! is_array($stop) || trim((string) ($stop['title'] ?? '')) === '') {
                continue;
            }

            $latitude = $stop['latitude'] ?? null;
            $longitude = $stop['longitude'] ?? null;
            $hasCoordinates = is_numeric($latitude) && is_numeric($longitude)
                && (float) $latitude >= -90 && (float) $latitude <= 90
                && (float) $longitude >= -180 && (float) $longitude <= 180;
            $attributes = [
                'title' => trim((string) $stop['title']),
                'description' => filled($stop['description'] ?? null) ? trim((string) $stop['description']) : null,
                'day_number' => is_numeric($stop['day_number'] ?? null) ? max(0, (int) $stop['day_number']) : null,
                'stop_type' => in_array($stop['stop_type'] ?? '', array_keys(TourRouteStop::STOP_TYPES), true)
                    ? $stop['stop_type']
                    : 'stop',
                'latitude' => $hasCoordinates ? round((float) $latitude, 7) : null,
                'longitude' => $hasCoordinates ? round((float) $longitude, 7) : null,
                'sort_order' => is_numeric($stop['sort_order'] ?? null) ? max(0, (int) $stop['sort_order']) : $index,
                'is_visible' => ! array_key_exists('is_visible', $stop) || (bool) $stop['is_visible'],
            ];
            $id = is_numeric($stop['id'] ?? null) ? (int) $stop['id'] : null;

            if ($id !== null && $existing->has($id)) {
                $record = $existing->get($id);
                $record->update($attributes);
            } else {
                $record = $tour->routeStops()->create($attributes);
            }

            $retainedIds[] = $record->id;
        }

        if ($retainedIds === []) {
            $tour->routeStops()->delete();
        } else {
            $tour->routeStops()->whereNotIn('id', $retainedIds)->delete();
        }
    }

    private function storeFeaturedImage(UploadedFile $file): ?string
    {
        return $this->storePublicUpload($file, 'tours');
    }

    private function storeBrochure(UploadedFile $file): ?string
    {
        return $this->storePublicUpload($file, 'tours/brochures');
    }

    private function storePublicUpload(UploadedFile $file, string $directory): ?string
    {
        $directory = trim($directory, '/');
        $path = $directory.'/'.$file->hashName();

        try {
            $file->storeAs($directory, basename($path), 'public');
            $disk = Storage::disk('public');

            if (! $disk->exists($path) || $disk->get($path) === '') {
                $disk->delete($path);
                Log::error('Uploaded file could not be verified on the public disk.', ['path' => $path]);

                return null;
            }

            return $path;
        } catch (\Throwable $e) {
            Log::error('Public upload verification failed: '.$e->getMessage(), ['path' => $path]);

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
                // If title is missing from manual input, fallback to tour title or skip if truly empty
                if (empty($fields['description']) && empty($fields['itinerary'])) continue;
                $fields['title'] = $tour->title;
            }

            $fields['manually_edited'] = true;
            $tour->translations()->updateOrCreate(['locale' => $locale], $fields);
        }
    }
}
