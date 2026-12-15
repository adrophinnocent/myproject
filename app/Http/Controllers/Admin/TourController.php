<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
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
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TourController extends Controller
{
    public function index()
    {
        try {
            $hasReviews = Schema::hasTable('reviews');
            $query = Tour::with(['category', 'destination']);

            if ($hasReviews) {
                if (Schema::hasColumn('reviews', 'rating')) {
                    $query->withCount('reviews')->withAvg('reviews', 'rating');
                } else {
                    $query->withCount('reviews');
                }
            }

            $tours = $query->latest()->paginate(10);

            $categories = Schema::hasTable('categories')
                ? (Schema::hasColumn('categories', 'name') ? Category::withCount('tours')->orderBy('name')->get() : Category::all())
                : collect();

            return view('admin.tours.index', compact('tours', 'categories'));
        } catch (\Throwable $e) {
            Log::error('Admin TourController index error: '.$e->getMessage(), ['exception' => $e]);

            $tours = Tour::latest()->paginate(10);
            $categories = Category::all();

            return view('admin.tours.index', compact('tours', 'categories'));
        }
    }

    public function togglePublish(Tour $tour)
    {
        $tour->update(['is_published' => ! $tour->is_published]);
        Cache::forget('nav_categories_v7');

        return back()->with('success', 'Tour '.($tour->is_published ? 'published' : 'unpublished').'!');
    }

    /**
     * Generate or regenerate AI translations for a tour.
     *
     * Translates the English title, short_description, and description
     * into German, French, Spanish, Italian, Chinese, Russian, and Dutch.
     */
    public function generateTranslations(Request $request, Tour $tour, AiTranslationService $service)
    {
        if (! $service->isConfigured()) {
            return back()->with('error', 'OpenAI API key is not configured. Set OPENAI_API_KEY in your .env file.');
        }

        $force = (bool) $request->input('force', false);

        $result = $service->generateForTour($tour, $force);

        $parts = [];
        if ($result['created'] > 0) {
            $parts[] = $result['created'].' created';
        }
        if ($result['updated'] > 0) {
            $parts[] = $result['updated'].' updated';
        }
        if ($result['skipped'] > 0) {
            $parts[] = $result['skipped'].' skipped (manually edited)';
        }

        $message = 'Translations: '.implode(', ', $parts ?: ['no changes']);

        if (! empty($result['errors'])) {
            $message .= '. Errors: '.implode('; ', $result['errors']);

            return back()->with('error', $message);
        }

        return back()->with('success', $message);
    }

    /**
     * Admin-only draft preview. Never available after publication and never
     * reachable by guests: the route lives inside ['auth', IsAdmin::class].
     */
    public function preview(Tour $tour)
    {
        abort_if($tour->is_published, 404);

        $tour->load(['category', 'destination', 'translations', 'images']);

        return response()
            ->view('admin.tours.preview', compact('tour'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $existingTranslations = collect();

        return view('admin.tours.create', compact('categories', 'destinations', 'existingTranslations'));
    }

    /**
     * Never let a save blow up with a bare HTTP 500: any unexpected failure is
     * logged with its real cause and replayed to the administrator as a
     * validation style message on the form they just submitted.
     */
    public function store(Request $request)
    {
        try {
            $token = is_string($request->input('_submission_token')) ? trim($request->input('_submission_token')) : '';

            if ($token !== '') {
                try {
                    return Cache::lock('tour-submit:'.$token, 60)->block(35, function () use ($request, $token) {
                        if (Cache::get('tour-submit:'.$token) !== null) {
                            return redirect()->route('admin.tours.index')->with('success', 'Tour created successfully!');
                        }

                        $response = $this->handleStore($request);

                        if (session('success')) {
                            Cache::put('tour-submit:'.$token, 1, now()->addMinutes(30));
                        }

                        return $response;
                    });
                } catch (LockTimeoutException $lockError) {
                    Log::notice('Tour submit lock timed out, saving without it: '.$lockError->getMessage());
                    // Fall through to the unlocked save below.
                }
            }

            return $this->handleStore($request);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour creation failed: '.$e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour could not be saved: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleStore(Request $request)
    {
        $this->prepareListInput($request);
        $this->normalizeTourDecimalInputs($request);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:160',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'price' => 'required|numeric|min:0',
            'price_note' => 'nullable|string',
            'price_basis' => 'nullable|in:base_price,double_room,single_room,shared_room',
            'child_price' => 'nullable|numeric|min:0',
            'child_discount_percent' => 'nullable|numeric|min:0|max:100',
            'deposit_required_percent' => 'nullable|numeric|min:0|max:100',
            'child_age_brackets' => 'nullable|array',
            'child_age_brackets.*.min_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.max_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.pricing_type' => 'required_with:child_age_brackets|in:fixed,percentage',
            'child_age_brackets.*.value' => 'required_with:child_age_brackets|numeric|min:0',
            'group_discount' => 'nullable|numeric|min:0',
            'deposit_percent' => 'nullable|integer|min:0|max:100',
            'currency' => 'nullable|string|max:3',
            'duration_days' => 'required|integer|min:1|max:365',
            'duration_nights' => 'nullable|integer|min:0|max:365',
            'nights' => 'nullable|integer|min:0|max:365',
            'group_size_min' => 'nullable|integer|min:1|max:1000',
            'group_size_max' => 'nullable|integer|min:1|max:1000',
            'difficulty_level' => 'nullable|string',
            'difficulty' => 'nullable|in:easy,moderate,challenging,strenuous',
            'fitness_level' => 'nullable|in:low,moderate,high,very_high',
            'tour_type' => 'nullable|string',
            'tour_type_enum' => 'nullable|string',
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
            'inclusions' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'faqs' => 'nullable|array',
            'what_to_bring' => 'nullable|array',
            'good_to_know' => 'nullable|array',
            'activities' => 'nullable|array',
            'best_time_to_go' => 'nullable|array',
            'inclusions_raw' => 'nullable|string',
            'exclusions_raw' => 'nullable|string',
            'what_to_bring_raw' => 'nullable|string',
            'good_to_know_raw' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
            'brochure_upload' => 'nullable|file|mimes:pdf|max:10240',
            'video_url' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'is_published' => 'nullable',
            'is_featured' => 'nullable',
            'is_bestseller' => 'nullable',
            'is_new' => 'nullable',
            'limited_offer' => 'nullable',
            'availability_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'gallery_images.*' => 'nullable|image|max:10240',
            'translations' => 'nullable|array',
            'itinerary_raw' => 'nullable|string',
            'itinerary_images.*' => 'nullable|image|max:10240',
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
            'extras.*.child_pricing_mode' => 'nullable|in:inherit,full,fixed,percentage,free',
            'extras.*.child_price' => 'nullable|numeric|min:0',
            'extras.*.duration' => 'nullable|string|max:100',
            'extras.*.image' => 'nullable|string|max:2048',
            'extras.*.inclusions' => 'nullable',
            'cancellation_policy' => 'nullable|string',
            'refund_policy' => 'nullable|string',
            'route_stops' => 'nullable|array',
            'route_stops.*.title' => 'required_with:route_stops|string|max:255',
            'route_stops.*.description' => 'nullable|string|max:5000',
            'route_stops.*.day_number' => 'nullable|integer|min:0|max:365',
            'route_stops.*.stop_type' => 'nullable|in:start,stop,park,accommodation,activity,end',
            'route_stops.*.latitude' => 'nullable|numeric|between:-90,90',
            'route_stops.*.longitude' => 'nullable|numeric|between:-180,180',
            'route_stops.*.sort_order' => 'nullable|integer|min:0',
            'route_stops.*.is_visible' => 'nullable|boolean',
            'accommodation_options' => 'nullable|array',
            // New fields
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
        ]);

        $this->assertTourRelatedSchemaReady($request);

        $data = $request->except(['featured_image', 'featured_image_upload', 'brochure_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'inclusions_raw', 'exclusions_raw', 'what_to_bring_raw', 'good_to_know_raw', 'extras', 'accommodation_options', 'route_stops', '_submission_token', 'save_action', 'custom_activity']);

        $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));

        // Process Accommodation Options Repeater
        if ($request->has('accommodation_options') && is_array($request->accommodation_options)) {
            $cleanAccOptions = [];
            foreach ($request->accommodation_options as $index => $opt) {
                if (! is_array($opt)) {
                    continue;
                }
                $name = trim($opt['name'] ?? '');
                $price = (float) ($opt['price'] ?? 0);
                if (! empty($name) && $price > 0) {
                    $imgUrl = $opt['existing_image'] ?? null;
                    if ($request->hasFile("accommodation_options.{$index}.image_upload")) {
                        $imgUrl = asset('storage/'.$request->file("accommodation_options.{$index}.image_upload")->store('tours/accommodations', 'public'));
                    }

                    $hotels = $opt['hotels'] ?? [];

                    $cleanAccOptions[] = [
                        'id' => $opt['id'] ?? 'acc_'.Str::random(8),
                        'name' => $name,
                        'price' => $price,
                        'hotels' => is_array($hotels) ? $hotels : [],
                        'image' => $imgUrl,
                        'is_active' => ! isset($opt['is_active']) || ! empty($opt['is_active']),
                        'is_default' => ! empty($opt['is_default']),
                    ];
                }
            }

            if (count($cleanAccOptions) > 0) {
                $hasDef = false;
                foreach ($cleanAccOptions as &$co) {
                    if (! empty($co['is_default'])) {
                        $hasDef = true;
                        break;
                    }
                }
                if (! $hasDef) {
                    $cleanAccOptions[0]['is_default'] = true;
                }
            }

            $data['accommodation_options'] = $cleanAccOptions;
        }

        // Handle Magic Code Itinerary & Package Data vs Manual Builder
        $itineraryMode = $request->input('itinerary_mode', 'builder');

        if ($itineraryMode === 'code' && $request->filled('itinerary_raw')) {
            $decoded = json_decode($request->itinerary_raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['itinerary_raw' => 'Invalid JSON Format: '.json_last_error_msg()]);
            }

            // If it's a full package object with keys
            if (isset($decoded['itinerary'])) {
                $data['itinerary'] = $decoded['itinerary'];
                if (isset($decoded['highlights'])) {
                    $data['highlights'] = $decoded['highlights'];
                }
                if (isset($decoded['inclusions'])) {
                    $data['inclusions'] = $decoded['inclusions'];
                }
                if (isset($decoded['exclusions'])) {
                    $data['exclusions'] = $decoded['exclusions'];
                }
                if (isset($decoded['faqs'])) {
                    $data['faqs'] = $decoded['faqs'];
                }
                if (isset($decoded['what_to_bring'])) {
                    $data['what_to_bring'] = $decoded['what_to_bring'];
                }
                if (isset($decoded['good_to_know'])) {
                    $data['good_to_know'] = $decoded['good_to_know'];
                }
                if (array_key_exists('price', $decoded)) {
                    $data['price'] = Validator::make(
                        ['price' => $decoded['price']],
                        ['price' => 'required|numeric|min:0']
                    )->validate()['price'];
                }
                if (isset($decoded['duration_days'])) {
                    $data['duration_days'] = $decoded['duration_days'];
                }
            } else {
                // Fallback to just itinerary if it's a simple array
                $data['itinerary'] = $decoded;
            }
        } else {
            // Process manual itinerary builder & image uploads
            $itinerary = $request->input('itinerary', []);
            if (is_array($itinerary) && count($itinerary) > 0) {
                $uploadedItineraryImages = $request->file('itinerary_images', []);

                foreach ($itinerary as $dayKey => &$dayData) {
                    if (! is_array($dayData)) {
                        continue;
                    }

                    // Single uploaded image file
                    if (isset($uploadedItineraryImages[$dayKey]) && $uploadedItineraryImages[$dayKey]->isValid()) {
                        $path = $uploadedItineraryImages[$dayKey]->store('tours/itinerary', 'public');
                        $dayData['image'] = $path;
                        $dayData['cover_image'] = 'storage/'.$path;
                    } else {
                        $existingImage = $dayData['image'] ?? $dayData['cover_image'] ?? null;

                        // Save Base64 single image if uploaded from device
                        if ($existingImage && str_starts_with($existingImage, 'data:image/')) {
                            try {
                                preg_match('/data:image\/(\w+);base64,/', $existingImage, $typeMatches);
                                $ext = strtolower($typeMatches[1] ?? 'jpg');
                                if ($ext === 'jpeg') {
                                    $ext = 'jpg';
                                }

                                $imageData = substr($existingImage, strpos($existingImage, ',') + 1);
                                $decodedBytes = base64_decode($imageData);

                                if ($decodedBytes !== false) {
                                    $filename = 'tour_day_'.($dayKey + 1).'_'.time().'_'.Str::random(8).'.'.$ext;
                                    Storage::disk('public')->put('tours/itinerary/'.$filename, $decodedBytes);
                                    $existingImage = 'tours/itinerary/'.$filename;
                                }
                            } catch (\Throwable $e) {
                                Log::error('Failed to save tour single day base64 image: '.$e->getMessage());
                            }
                        }

                        $dayData['image'] = $existingImage;
                        if ($existingImage && empty($dayData['cover_image'])) {
                            $dayData['cover_image'] = str_starts_with($existingImage, 'http') ? $existingImage : 'storage/'.ltrim($existingImage, '/');
                        }
                    }

                    // Process multiple compact day images and captions
                    $rawDayImages = $dayData['images_json'] ?? $dayData['images'] ?? [];
                    if (is_string($rawDayImages)) {
                        $decodedImgs = json_decode($rawDayImages, true);
                        $rawDayImages = is_array($decodedImgs) ? $decodedImgs : [];
                    }

                    $processedImages = [];
                    if (is_array($rawDayImages)) {
                        foreach ($rawDayImages as $imgItem) {
                            $url = is_array($imgItem) ? ($imgItem['url'] ?? $imgItem['path'] ?? '') : $imgItem;
                            $caption = is_array($imgItem) ? ($imgItem['caption'] ?? '') : '';

                            if (empty($url)) {
                                continue;
                            }

                            // Save Base64 image uploaded directly from device
                            if (str_starts_with($url, 'data:image/')) {
                                try {
                                    preg_match('/data:image\/(\w+);base64,/', $url, $typeMatches);
                                    $ext = strtolower($typeMatches[1] ?? 'jpg');
                                    if ($ext === 'jpeg') {
                                        $ext = 'jpg';
                                    }

                                    $imageData = substr($url, strpos($url, ',') + 1);
                                    $decodedBytes = base64_decode($imageData);

                                    if ($decodedBytes !== false) {
                                        $filename = 'tour_day_'.($dayKey + 1).'_'.time().'_'.Str::random(8).'.'.$ext;
                                        Storage::disk('public')->put('tours/itinerary/'.$filename, $decodedBytes);
                                        $url = 'storage/tours/itinerary/'.$filename;
                                    }
                                } catch (\Throwable $e) {
                                    Log::error('Failed to save tour day base64 image: '.$e->getMessage());
                                }
                            }

                            $processedImages[] = [
                                'url' => $url,
                                'caption' => trim($caption),
                            ];
                        }
                    }

                    // If single image exists but multiple images is empty, add single image to array for compatibility
                    if (empty($processedImages) && ! empty($dayData['image'])) {
                        $processedImages[] = [
                            'url' => str_starts_with($dayData['image'], 'http') ? $dayData['image'] : 'storage/'.ltrim($dayData['image'], '/'),
                            'caption' => $dayData['title'] ?? 'Day Image',
                        ];
                    }

                    $dayData['images'] = $processedImages;

                    unset($dayData['remove_image']);
                    unset($dayData['images_json']);
                }
                unset($dayData);

                $data['itinerary'] = array_values($itinerary);
            }
        }

        // save_action from the form determines draft vs publish.
        // If is_published is sent directly (without save_action), honor it.
        $saveAction = $request->input('save_action', 'draft');
        if ($saveAction === 'publish') {
            $data['is_published'] = 1;
        } else {
            $data['is_published'] = $request->has('is_published') ? (int) (bool) $request->input('is_published') : 0;
        }
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['limited_offer'] = $request->has('limited_offer') ? 1 : 0;
        // Legacy flags are derived from the unified pickup_options checkboxes
        // (the old pickup_included / airport_pickup checkboxes were removed
        // from the form to avoid duplicated fields).
        $pickupOptions = (array) $request->input('pickup_options', []);
        $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
        $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;

        if ($request->hasFile('featured_image_upload')) {
            $featuredImage = $this->storeFeaturedImage($request->file('featured_image_upload'));

            if ($featuredImage !== null) {
                $data['featured_image'] = $featuredImage;
            }
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, 'unsplash.com')) {
                $data['featured_image'] = null;
            } else {
                $data['featured_image'] = $imgPath;
            }
        } else {
            $data['featured_image'] = null;
        }

        if ($request->hasFile('brochure_upload')) {
            $brochurePath = $this->storeBrochure($request->file('brochure_upload'));
            if ($brochurePath !== null) {
                $data['brochure_path'] = $brochurePath;
            }
        }

        $data = $this->guardTourColumns($data);

        try {
            $tour = DB::transaction(function () use ($request, $data) {
                $tour = Tour::create($data);

                if ($request->has('route_stops')) {
                    $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
                }

                if ($request->hasFile('gallery_images')) {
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

                return $tour;
            });
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour insert failed: '.$e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour could not be saved: '.Str::limit($e->getMessage(), 300)]);
        }

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour created successfully!');
    }

    public function show(Tour $tour)
    {
        return redirect()->route('admin.tours.edit', $tour);
    }

    public function edit(Tour $tour)
    {
        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $existingTranslations = $tour->translations()->orderBy('locale')->get();

        return view('admin.tours.edit', compact('tour', 'categories', 'destinations', 'existingTranslations'));
    }

    /**
     * Mirror of store(): unexpected failures are logged and surfaced as a form
     * message instead of a bare HTTP 500.
     */
    public function update(Request $request, Tour $tour)
    {
        try {
            return $this->handleUpdate($request, $tour);
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour update failed: '.$e->getMessage(), ['exception' => $e, 'tour' => $tour->slug]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour could not be updated: '.Str::limit($e->getMessage(), 300)]);
        }
    }

    private function handleUpdate(Request $request, Tour $tour)
    {
        $this->prepareListInput($request);
        $this->normalizeTourDecimalInputs($request);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:160',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'price' => 'required|numeric|min:0',
            'price_note' => 'nullable|string',
            'price_basis' => 'nullable|in:base_price,double_room,single_room,shared_room',
            'child_price' => 'nullable|numeric|min:0',
            'child_discount_percent' => 'nullable|numeric|min:0|max:100',
            'deposit_required_percent' => 'nullable|numeric|min:0|max:100',
            'child_age_brackets' => 'nullable|array',
            'child_age_brackets.*.min_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.max_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.pricing_type' => 'required_with:child_age_brackets|in:fixed,percentage',
            'child_age_brackets.*.value' => 'required_with:child_age_brackets|numeric|min:0',
            'group_discount' => 'nullable|numeric|min:0',
            'deposit_percent' => 'nullable|integer|min:0|max:100',
            'currency' => 'nullable|string|max:3',
            'duration_days' => 'required|integer|min:1|max:365',
            'duration_nights' => 'nullable|integer|min:0|max:365',
            'nights' => 'nullable|integer|min:0|max:365',
            'group_size_min' => 'nullable|integer|min:1|max:1000',
            'group_size_max' => 'nullable|integer|min:1|max:1000',
            'difficulty_level' => 'nullable|string',
            'difficulty' => 'nullable|in:easy,moderate,challenging,strenuous',
            'fitness_level' => 'nullable|in:low,moderate,high,very_high',
            'tour_type' => 'nullable|string',
            'tour_type_enum' => 'nullable|string',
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
            'inclusions' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'faqs' => 'nullable|array',
            'what_to_bring' => 'nullable|array',
            'good_to_know' => 'nullable|array',
            'activities' => 'nullable|array',
            'best_time_to_go' => 'nullable|array',
            'inclusions_raw' => 'nullable|string',
            'exclusions_raw' => 'nullable|string',
            'what_to_bring_raw' => 'nullable|string',
            'good_to_know_raw' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
            'brochure_upload' => 'nullable|file|mimes:pdf|max:10240',
            'video_url' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'is_published' => 'nullable',
            'is_featured' => 'nullable',
            'is_bestseller' => 'nullable',
            'is_new' => 'nullable',
            'limited_offer' => 'nullable',
            'availability_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'gallery_images.*' => 'nullable|image|max:10240',
            'translations' => 'nullable|array',
            'itinerary_raw' => 'nullable|string',
            'itinerary_images.*' => 'nullable|image|max:10240',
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
            'extras.*.child_pricing_mode' => 'nullable|in:inherit,full,fixed,percentage,free',
            'extras.*.child_price' => 'nullable|numeric|min:0',
            'extras.*.duration' => 'nullable|string|max:100',
            'extras.*.image' => 'nullable|string|max:2048',
            'extras.*.inclusions' => 'nullable',
            'cancellation_policy' => 'nullable|string',
            'refund_policy' => 'nullable|string',
            'route_stops' => 'nullable|array',
            'route_stops.*.title' => 'required_with:route_stops|string|max:255',
            'route_stops.*.description' => 'nullable|string|max:5000',
            'route_stops.*.day_number' => 'nullable|integer|min:0|max:365',
            'route_stops.*.stop_type' => 'nullable|in:start,stop,park,accommodation,activity,end',
            'route_stops.*.latitude' => 'nullable|numeric|between:-90,90',
            'route_stops.*.longitude' => 'nullable|numeric|between:-180,180',
            'route_stops.*.sort_order' => 'nullable|integer|min:0',
            'route_stops.*.is_visible' => 'nullable|boolean',
            'accommodation_options' => 'nullable|array',
            // New fields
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
        ]);

        $this->assertTourRelatedSchemaReady($request);

        $data = $request->except(['featured_image', 'featured_image_upload', 'brochure_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'inclusions_raw', 'exclusions_raw', 'what_to_bring_raw', 'good_to_know_raw', 'extras', 'accommodation_options', 'route_stops', '_submission_token', 'save_action', 'custom_activity']);

        $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));

        // Process Accommodation Options Repeater
        if ($request->has('accommodation_options') && is_array($request->accommodation_options)) {
            $cleanAccOptions = [];
            foreach ($request->accommodation_options as $index => $opt) {
                if (! is_array($opt)) {
                    continue;
                }
                $name = trim($opt['name'] ?? '');
                $price = (float) ($opt['price'] ?? 0);
                if (! empty($name) && $price > 0) {
                    $imgUrl = $opt['existing_image'] ?? null;
                    if ($request->hasFile("accommodation_options.{$index}.image_upload")) {
                        $imgUrl = asset('storage/'.$request->file("accommodation_options.{$index}.image_upload")->store('tours/accommodations', 'public'));
                    }

                    $hotels = $opt['hotels'] ?? [];

                    $cleanAccOptions[] = [
                        'id' => $opt['id'] ?? 'acc_'.Str::random(8),
                        'name' => $name,
                        'price' => $price,
                        'hotels' => is_array($hotels) ? $hotels : [],
                        'image' => $imgUrl,
                        'is_active' => ! isset($opt['is_active']) || ! empty($opt['is_active']),
                        'is_default' => ! empty($opt['is_default']),
                    ];
                }
            }

            if (count($cleanAccOptions) > 0) {
                $hasDef = false;
                foreach ($cleanAccOptions as &$co) {
                    if (! empty($co['is_default'])) {
                        $hasDef = true;
                        break;
                    }
                }
                if (! $hasDef) {
                    $cleanAccOptions[0]['is_default'] = true;
                }
            }

            $data['accommodation_options'] = $cleanAccOptions;
        }

        // Handle Magic Code Itinerary & Package Data vs Manual Builder
        $itineraryMode = $request->input('itinerary_mode', 'builder');

        if ($itineraryMode === 'code' && $request->filled('itinerary_raw')) {
            $decoded = json_decode($request->itinerary_raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['itinerary_raw' => 'Invalid JSON Format: '.json_last_error_msg()]);
            }

            // If it's a full package object with keys
            if (isset($decoded['itinerary'])) {
                $data['itinerary'] = $decoded['itinerary'];
                if (isset($decoded['highlights'])) {
                    $data['highlights'] = $decoded['highlights'];
                }
                if (isset($decoded['inclusions'])) {
                    $data['inclusions'] = $decoded['inclusions'];
                }
                if (isset($decoded['exclusions'])) {
                    $data['exclusions'] = $decoded['exclusions'];
                }
                if (isset($decoded['faqs'])) {
                    $data['faqs'] = $decoded['faqs'];
                }
                if (isset($decoded['what_to_bring'])) {
                    $data['what_to_bring'] = $decoded['what_to_bring'];
                }
                if (isset($decoded['good_to_know'])) {
                    $data['good_to_know'] = $decoded['good_to_know'];
                }
                if (array_key_exists('price', $decoded)) {
                    $data['price'] = Validator::make(
                        ['price' => $decoded['price']],
                        ['price' => 'required|numeric|min:0']
                    )->validate()['price'];
                }
                if (isset($decoded['duration_days'])) {
                    $data['duration_days'] = $decoded['duration_days'];
                }
            } else {
                // Fallback to just itinerary if it's a simple array
                $data['itinerary'] = $decoded;
            }
        } else {
            // Process manual itinerary builder & image uploads
            $itinerary = $request->input('itinerary', []);
            if (is_array($itinerary) && count($itinerary) > 0) {
                $uploadedItineraryImages = $request->file('itinerary_images', []);

                foreach ($itinerary as $dayKey => &$dayData) {
                    if (! is_array($dayData)) {
                        continue;
                    }

                    $existingImage = $dayData['image'] ?? $dayData['cover_image'] ?? null;

                    if (isset($uploadedItineraryImages[$dayKey]) && $uploadedItineraryImages[$dayKey]->isValid()) {
                        $path = $uploadedItineraryImages[$dayKey]->store('tours/itinerary', 'public');
                        $dayData['image'] = $path;
                        $dayData['cover_image'] = 'storage/'.$path;
                    } elseif (! empty($dayData['remove_image']) && $dayData['remove_image'] == '1') {
                        $dayData['image'] = null;
                        $dayData['cover_image'] = null;
                    } else {
                        // Save Base64 single image if uploaded from device
                        if ($existingImage && str_starts_with($existingImage, 'data:image/')) {
                            try {
                                preg_match('/data:image\/(\w+);base64,/', $existingImage, $typeMatches);
                                $ext = strtolower($typeMatches[1] ?? 'jpg');
                                if ($ext === 'jpeg') {
                                    $ext = 'jpg';
                                }

                                $imageData = substr($existingImage, strpos($existingImage, ',') + 1);
                                $decodedBytes = base64_decode($imageData);

                                if ($decodedBytes !== false) {
                                    $filename = 'tour_day_'.($dayKey + 1).'_'.time().'_'.Str::random(8).'.'.$ext;
                                    Storage::disk('public')->put('tours/itinerary/'.$filename, $decodedBytes);
                                    $existingImage = 'tours/itinerary/'.$filename;
                                }
                            } catch (\Throwable $e) {
                                Log::error('Failed to save tour single day base64 image: '.$e->getMessage());
                            }
                        }

                        $dayData['image'] = $existingImage;
                        if ($existingImage && empty($dayData['cover_image'])) {
                            $dayData['cover_image'] = str_starts_with($existingImage, 'http') ? $existingImage : 'storage/'.ltrim($existingImage, '/');
                        }
                    }

                    // Process multiple compact day images and captions
                    $rawDayImages = $dayData['images_json'] ?? $dayData['images'] ?? [];
                    if (is_string($rawDayImages)) {
                        $decodedImgs = json_decode($rawDayImages, true);
                        $rawDayImages = is_array($decodedImgs) ? $decodedImgs : [];
                    }

                    $processedImages = [];
                    if (is_array($rawDayImages)) {
                        foreach ($rawDayImages as $imgIndex => $imgItem) {
                            $url = is_array($imgItem) ? ($imgItem['url'] ?? $imgItem['path'] ?? '') : $imgItem;
                            $caption = is_array($imgItem) ? ($imgItem['caption'] ?? '') : '';

                            if (empty($url)) {
                                continue;
                            }

                            // Save Base64 image uploaded directly from device
                            if (str_starts_with($url, 'data:image/')) {
                                try {
                                    preg_match('/data:image\/(\w+);base64,/', $url, $typeMatches);
                                    $ext = strtolower($typeMatches[1] ?? 'jpg');
                                    if ($ext === 'jpeg') {
                                        $ext = 'jpg';
                                    }

                                    $imageData = substr($url, strpos($url, ',') + 1);
                                    $decodedBytes = base64_decode($imageData);

                                    if ($decodedBytes !== false) {
                                        $filename = 'tour_day_'.($dayKey + 1).'_'.time().'_'.Str::random(8).'.'.$ext;
                                        Storage::disk('public')->put('tours/itinerary/'.$filename, $decodedBytes);
                                        $url = 'storage/tours/itinerary/'.$filename;
                                    }
                                } catch (\Throwable $e) {
                                    Log::error('Failed to save tour day base64 image: '.$e->getMessage());
                                }
                            }

                            $processedImages[] = [
                                'url' => $url,
                                'caption' => trim($caption),
                            ];
                        }
                    }

                    // If single image exists but multiple images is empty, add single image to array for compatibility
                    if (empty($processedImages) && ! empty($dayData['image'])) {
                        $processedImages[] = [
                            'url' => str_starts_with($dayData['image'], 'http') ? $dayData['image'] : 'storage/'.ltrim($dayData['image'], '/'),
                            'caption' => $dayData['title'] ?? 'Day Image',
                        ];
                    }

                    $dayData['images'] = $processedImages;

                    unset($dayData['remove_image']);
                    unset($dayData['images_json']);
                }
                unset($dayData);

                $data['itinerary'] = array_values($itinerary);
            }
        }

        // save_action from the form determines draft vs publish.
        // If is_published is sent directly (without save_action), honor it.
        $saveAction = $request->input('save_action', 'draft');
        if ($saveAction === 'publish') {
            $data['is_published'] = 1;
        } else {
            $data['is_published'] = $request->has('is_published') ? (int) (bool) $request->input('is_published') : 0;
        }
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['limited_offer'] = $request->has('limited_offer') ? 1 : 0;
        // Legacy flags are derived from the unified pickup_options checkboxes
        // (the old pickup_included / airport_pickup checkboxes were removed
        // from the form to avoid duplicated fields).
        $pickupOptions = (array) $request->input('pickup_options', []);
        $data['pickup_included'] = count(array_intersect($pickupOptions, ['hotel_pickup', 'airport_pickup', 'twina_office', 'designated_meeting_point', 'custom_location'])) > 0 ? 1 : 0;
        $data['airport_pickup'] = in_array('airport_pickup', $pickupOptions, true) ? 1 : 0;

        if ($request->hasFile('featured_image_upload')) {
            // Store the new file first: a failed upload must never delete the
            // image the tour is already using.
            $newImage = $this->storeFeaturedImage($request->file('featured_image_upload'));

            if ($newImage !== null) {
                if ($tour->featured_image && ! str_contains($tour->featured_image, 'media/')) {
                    Storage::disk('public')->delete($tour->featured_image);
                }

                $data['featured_image'] = $newImage;
            }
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
            if ($brochurePath !== null) {
                if ($tour->brochure_path) {
                    Storage::disk('public')->delete($tour->brochure_path);
                }
                $data['brochure_path'] = $brochurePath;
            }
        }

        $data = $this->guardTourColumns($data);

        // Capture original English content to detect changes
        $originalTitle = $tour->title;
        $originalShort = $tour->short_description;
        $originalDesc = $tour->description;

        try {
            DB::transaction(function () use ($request, $tour, $data, $originalTitle, $originalShort, $originalDesc) {
                $tour->update($data);

                if ($request->has('route_stops')) {
                    $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
                }

                // If English source content changed, mark existing translations as outdated
                $englishChanged = $tour->title !== $originalTitle
                    || $tour->short_description !== $originalShort
                    || $tour->description !== $originalDesc;

                if ($englishChanged) {
                    try {
                        if ($tour->translations()->exists()) {
                            AiTranslationService::markOutdated($tour);
                        }
                    } catch (\Throwable $e) {
                        Log::warning('Could not mark outdated: '.$e->getMessage());
                    }
                }

                // Save Translations safely with schema guards.
                if ($request->has('translations')) {
                    $this->saveTranslations($tour, (array) $request->translations);
                }

                if ($request->hasFile('gallery_images')) {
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
            });
        } catch (ValidationException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Tour update query failed: '.$e->getMessage(), ['exception' => $e, 'tour' => $tour->slug]);

            return back()
                ->withInput()
                ->withErrors(['save' => 'The tour could not be updated: '.Str::limit($e->getMessage(), 300)]);
        }

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour updated successfully!');
    }

    public function deleteImage(TourImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Gallery image deleted!');
    }

    public function destroy(Tour $tour)
    {
        if ($tour->featured_image) {
            Storage::disk('public')->delete($tour->featured_image);
        }
        $tour->delete();
        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted successfully!');
    }

    /**
     * Replace the route stops for a tour. A stop is only placed on the public
     * map when both coordinates were entered by an administrator; the code
     * never guesses or geocodes a location.
     *
     * @param  array<int, array<string, mixed>>  $stops
     */
    private function syncRouteStops(Tour $tour, array $stops): void
    {
        if (! Schema::hasTable('tour_route_stops')) {
            if ($stops !== []) {
                Log::error('Tour save blocked because the route-stops table is missing.');
                abort(503, 'The tour could not be saved because the database schema is incomplete. Contact an administrator.');
            }

            return;
        }

        $tour->routeStops()->delete();

        foreach (array_values($stops) as $index => $stop) {
            if (! is_array($stop) || trim((string) ($stop['title'] ?? '')) === '') {
                continue;
            }

            $latitude = $stop['latitude'] ?? null;
            $longitude = $stop['longitude'] ?? null;
            $hasCoordinates = is_numeric($latitude) && is_numeric($longitude)
                && (float) $latitude >= -90 && (float) $latitude <= 90
                && (float) $longitude >= -180 && (float) $longitude <= 180;

            $tour->routeStops()->create([
                'title' => trim((string) $stop['title']),
                'description' => filled($stop['description'] ?? null) ? trim((string) $stop['description']) : null,
                'day_number' => is_numeric($stop['day_number'] ?? null) ? max(0, (int) $stop['day_number']) : null,
                'stop_type' => in_array($stop['stop_type'] ?? '', array_keys(TourRouteStop::STOP_TYPES), true)
                    ? $stop['stop_type']
                    : 'stop',
                'latitude' => $hasCoordinates ? round((float) $latitude, 7) : null,
                'longitude' => $hasCoordinates ? round((float) $longitude, 7) : null,
                'sort_order' => is_numeric($stop['sort_order'] ?? null) ? max(0, (int) $stop['sort_order']) : $index,
                'is_visible' => ! isset($stop['is_visible']) || (bool) $stop['is_visible'],
            ]);
        }
    }

    /**
     * Normalise the tour extras JSON while preserving the legacy keys.
     *
     * @param  array<int, mixed>  $items
     * @return array<int, array<string, mixed>>
     */
    private function normaliseExtras(array $items): array
    {
        $clean = [];

        foreach ($items as $item) {
            $name = trim(is_array($item) ? ($item['name'] ?? $item['title'] ?? '') : (string) $item);

            if ($name === '') {
                continue;
            }

            $mode = is_array($item) ? ($item['child_pricing_mode'] ?? 'inherit') : 'inherit';

            if (! in_array($mode, ['inherit', 'full', 'fixed', 'percentage', 'free'], true)) {
                $mode = 'inherit';
            }

            $inclusions = is_array($item) ? ($item['inclusions'] ?? null) : null;

            if (is_string($inclusions)) {
                $inclusions = array_values(array_filter(array_map(
                    static fn ($line) => trim((string) $line),
                    preg_split('/\r\n|\r|\n/', $inclusions) ?: [],
                )));
            }

            $clean[] = [
                'name' => $name,
                'description' => trim(is_array($item) ? (string) ($item['description'] ?? '') : ''),
                'price' => max(0, (float) (is_array($item) ? ($item['price'] ?? 0) : 0)),
                'price_type' => in_array(is_array($item) ? ($item['price_type'] ?? '') : '', ['per_person', 'per_group', 'per_booking'], true)
                    ? $item['price_type']
                    : 'per_person',
                'child_pricing_mode' => $mode,
                'child_price' => max(0, (float) (is_array($item) ? ($item['child_price'] ?? 0) : 0)),
                'duration' => trim(is_array($item) ? (string) ($item['duration'] ?? '') : ''),
                'image' => trim(is_array($item) ? (string) ($item['image'] ?? '') : ''),
                'inclusions' => is_array($inclusions) && $inclusions !== [] ? array_values($inclusions) : null,
            ];
        }

        return $clean;
    }

    /**
     * Rewrite the list style fields the admin forms post as plain strings into
     * the array shape the database expects.
     *
     * This runs before validation so a comma separated "Languages Offered"
     * value, or a one-item-per-line textarea, can never fail validation or be
     * dropped on the floor.
     */
    private function prepareListInput(Request $request): void
    {
        $merge = [];

        // "Languages Offered" is a free text input ("English, Kiswahili") while
        // the column is cast to array.
        if (is_string($request->input('languages_offered'))) {
            $merge['languages_offered'] = $this->splitIntoList(
                (string) $request->input('languages_offered'),
                '/[,;\r\n]+/'
            );
        }

        // Textarea fields that store one item per line but are cast as arrays.
        // Supports both direct field names (current form) and *_raw legacy names (tests).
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

        // Activities: sent as JSON string from Alpine.js, decode to array
        $activities = $request->input('activities');
        if (is_string($activities) && $activities !== '') {
            $decoded = json_decode($activities, true);
            if (is_array($decoded)) {
                $merge['activities'] = array_values(array_filter($decoded, fn ($v) => $v !== null && $v !== ''));
            }
        }

        // Handle custom activity submitted by admin — save to shared list
        $customActivity = trim((string) $request->input('custom_activity', ''));
        if ($customActivity !== '') {
            try {
                $slug = Str::slug($customActivity);
                $existing = \App\Models\Activity::where('slug', $slug)->first();
                if (! $existing) {
                    $newActivity = \App\Models\Activity::create([
                        'name' => $customActivity,
                        'slug' => $slug,
                        'category' => 'Custom',
                        'is_active' => true,
                        'sort_order' => 999,
                    ]);
                    // Add to the selected activities list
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
            'min_age',
            'max_age',
            'duration_nights',
            'nights',
            'group_size_min',
            'group_size_max',
            'available_slots',
            'spots_per_departure',
            'booking_deadline_days',
            'number_of_reviews',
            'category_id',
            'destination_id',
            'child_price',
            'child_discount_percent',
            'deposit_required_percent',
            'meeting_point_latitude',
            'meeting_point_longitude',
            'rating',
            'group_discount',
            'resident_price',
            'group_price',
            'net_cost',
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

    /**
     * Split a delimited string into a clean, re-indexed list of values.
     *
     * @return array<int, string>
     */
    private function splitIntoList(string $value, string $pattern): array
    {
        $items = preg_split($pattern, $value) ?: [];

        return array_values(array_filter(array_map(
            static fn ($item) => trim((string) $item),
            $items,
        ), static fn ($item) => $item !== ''));
    }

    /**
     * Refuse a save against an incomplete schema instead of applying DDL or
     * silently dropping submitted fields.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function guardTourColumns(array $data): array
    {
        if (! Schema::hasTable('tours')) {
            Log::error('Tour save blocked because the tours table is missing.');
            abort(503, 'The tour could not be saved because the database schema is incomplete. Contact an administrator.');
        }

        $fillable = array_flip((new Tour)->getFillable());
        $existing = array_flip(Schema::getColumnListing('tours'));
        $missing = array_diff(
            array_keys(array_intersect_key($data, $fillable)),
            array_keys($existing)
        );

        if ($missing === []) {
            return $data;
        }

        Log::error('Tour save blocked because required database columns are missing.', [
            'columns' => array_values($missing),
        ]);

        abort(503, 'The tour could not be saved because the database schema is incomplete. Contact an administrator.');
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

        $missingTables = array_values(array_filter(
            array_unique($requiredTables),
            fn ($table) => ! Schema::hasTable($table)
        ));

        if ($missingTables !== []) {
            Log::error('Tour save blocked because required related tables are missing.', [
                'tables' => $missingTables,
            ]);
            abort(503, 'The tour could not be saved because the database schema is incomplete. Contact an administrator.');
        }
    }

    /**
     * Store a featured image without ever letting GD take the request down.
     *
     * Decoding a photo needs roughly width * height * 4 bytes of RAM, so a
     * modern phone photo can exhaust memory_limit and kill PHP before Laravel
     * is able to render anything. The image size is checked first and the
     * original upload is kept whenever conversion is not safe.
     *
     * @return string|null path relative to the public disk
     */
    private function storeFeaturedImage(UploadedFile $file): ?string
    {
        $source = (string) $file->getRealPath();

        try {
            $bytes = @file_get_contents($source);
            $size = @getimagesize($source);

            $canConvert = $bytes !== false && $bytes !== ''
                && is_array($size)
                && function_exists('imagecreatefromstring')
                && function_exists('imagewebp');

            if ($canConvert) {
                $pixels = max(1, (int) $size[0]) * max(1, (int) $size[1]);
                $required = $pixels * 4.5 + strlen($bytes) + 8 * 1024 * 1024;

                if ($required <= $this->imageMemoryBudget()) {
                    $img = @imagecreatefromstring($bytes);

                    if ($img !== false) {
                        ob_start();
                        imagewebp($img, null, 75); // 75% quality compression
                        $webp = ob_get_clean();
                        imagedestroy($img);

                        if (is_string($webp) && $webp !== '') {
                            $filename = time().'_'.Str::random(6).'.webp';
                            Storage::disk('public')->put('tours/'.$filename, $webp);

                            return 'tours/'.$filename;
                        }
                    } else {
                        Log::warning('Featured image could not be decoded; keeping the original file.');
                    }
                } else {
                    Log::notice('Featured image is too large to convert safely; keeping the original file.');
                }
            } elseif ($bytes === false) {
                Log::warning('Featured image could not be read; keeping the original file.');
            }
        } catch (\Throwable $e) {
            Log::error('Featured image conversion failed: '.$e->getMessage());
        }

        try {
            return $file->store('tours', 'public');
        } catch (\Throwable $e) {
            Log::error('Storing the featured image failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Store an uploaded PDF brochure on the public disk.
     *
     * @return string|null path relative to the public disk
     */
    private function storeBrochure(UploadedFile $file): ?string
    {
        try {
            return $file->store('tours/brochures', 'public');
        } catch (\Throwable $e) {
            Log::error('Brochure upload failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * How many bytes the GD conversion is allowed to consume.
     */
    private function imageMemoryBudget(): int
    {
        $limit = $this->toBytes((string) ini_get('memory_limit'));

        if ($limit < 0) {
            // memory_limit = -1 means unlimited.
            return PHP_INT_MAX;
        }

        if ($limit === 0) {
            return 64 * 1024 * 1024;
        }

        // Keep a large share of the budget for Laravel itself.
        return (int) max(16 * 1024 * 1024, min($limit * 0.4, 512 * 1024 * 1024));
    }

    /**
     * Convert a php.ini size ("128M", "-1") into bytes. Returns -1 when the
     * value means "unlimited" or could not be parsed.
     */
    private function toBytes(string $value): int
    {
        $value = trim($value);

        if ($value === '' || $value === '-1') {
            return -1;
        }

        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        return (int) match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }

    /**
     * Persist all submitted locale translations or fail the parent save.
     *
     * @param  array<mixed>  $translations
     */
    private function saveTranslations(Tour $tour, array $translations): void
    {
        if ($translations === []) {
            return;
        }

        if (! Schema::hasTable('tour_translations')) {
            Log::error('Tour save blocked because the translations table is missing.');
            abort(503, 'The tour could not be saved because the database schema is incomplete. Contact an administrator.');
        }

        foreach ($translations as $locale => $fields) {
            if (! is_array($fields)) {
                throw ValidationException::withMessages([
                    'translations.'.$locale => __('Translation details must be submitted as a valid set of fields.'),
                ]);
            }

            foreach (['itinerary', 'highlights', 'inclusions', 'exclusions', 'faqs'] as $jsonField) {
                $jsonKey = $jsonField.'_json';
                if (array_key_exists($jsonKey, $fields)) {
                    $decoded = json_decode((string) $fields[$jsonKey], true);
                    $fields[$jsonField] = is_array($decoded) ? $decoded : [];
                    unset($fields[$jsonKey]);
                }
            }

            // Ignore locale blocks the administrator left completely empty.
            $fields = array_filter($fields, static fn ($value) => $value !== null && $value !== '' && $value !== []);

            if ($fields === []) {
                continue;
            }

            // A translation without a title is incomplete; reject it rather
            // than silently dropping the other submitted translated fields.
            if (trim((string) ($fields['title'] ?? '')) === '') {
                throw ValidationException::withMessages([
                    'translations.'.$locale.'.title' => __('A translated title is required when other translation content is provided.'),
                ]);
            }

            // When the admin manually edits a translation, mark it as manually_edited
            // so that AI regeneration will not overwrite it without confirmation.
            $fields['manually_edited'] = true;

            try {
                $tour->translations()->updateOrCreate(['locale' => $locale], $fields);
            } catch (\Throwable $e) {
                Log::error('Failed to save tour translation ['.$locale.']: '.$e->getMessage());
                throw $e;
            }
        }
    }

}
