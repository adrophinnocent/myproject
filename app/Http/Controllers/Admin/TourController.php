<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourRouteStop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::with(['category', 'destination'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->paginate(10);
        $categories = Category::withCount('tours')->orderBy('name')->get();

        return view('admin.tours.index', compact('tours', 'categories'));
    }

    public function togglePublish(Tour $tour)
    {
        $tour->update(['is_published' => ! $tour->is_published]);
        Cache::forget('nav_categories_v7');

        return back()->with('success', 'Tour '.($tour->is_published ? 'published' : 'unpublished').'!');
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
        $categories = Category::all();
        $destinations = Destination::all();

        return view('admin.tours.create', compact('categories', 'destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'price' => 'required|numeric',
            'price_note' => 'nullable|string',
            'child_price' => 'nullable|numeric',
            'child_age_brackets' => 'nullable|array',
            'child_age_brackets.*.min_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.max_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.pricing_type' => 'required_with:child_age_brackets|in:fixed,percentage',
            'child_age_brackets.*.value' => 'required_with:child_age_brackets|numeric|min:0',
            'group_discount' => 'nullable|numeric',
            'deposit_percent' => 'nullable|integer',
            'currency' => 'nullable|string',
            'duration_days' => 'required|integer',
            'duration_nights' => 'nullable|integer',
            'group_size_min' => 'nullable|integer',
            'group_size_max' => 'nullable|integer',
            'difficulty_level' => 'nullable|string',
            'tour_type' => 'nullable|string',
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
            'available_slots' => 'nullable|integer',
            'seasonal_tag' => 'nullable|string',
            'seasonal_pricing' => 'nullable|array',
            'availability_dates' => 'nullable|array',
            'booking_deadline_days' => 'nullable|integer',
            'min_age' => 'nullable|integer',
            'max_age' => 'nullable|integer',
            'itinerary' => 'nullable|array',
            'inclusions' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'faqs' => 'nullable|array',
            'what_to_bring' => 'nullable|array',
            'good_to_know' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
            'video_url' => 'nullable|string',
            'meta_title' => 'nullable|string',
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
        ]);

        $data = $request->except(['featured_image', 'featured_image_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'extras', 'accommodation_options', 'route_stops']);

        // Auto-add extras column if missing on production database
        try {
            if (! Schema::hasColumn('tours', 'extras')) {
                DB::statement('ALTER TABLE tours ADD COLUMN extras LONGTEXT DEFAULT NULL');
            }
            if (! Schema::hasColumn('tours', 'accommodation_options')) {
                DB::statement('ALTER TABLE tours ADD COLUMN accommodation_options LONGTEXT DEFAULT NULL');
            }
        } catch (\Throwable $e) {
            Log::error('Auto-adding columns failed: '.$e->getMessage());
        }

        if (Schema::hasColumn('tours', 'extras')) {
            $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        } else {
            unset($data['extras']);
        }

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

            if (Schema::hasColumn('tours', 'accommodation_options')) {
                $data['accommodation_options'] = $cleanAccOptions;
            }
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
                if (isset($decoded['price'])) {
                    $data['price'] = $decoded['price'];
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

        $data['is_published'] = $request->has('is_published') ? 1 : 0;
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
            $image = $request->file('featured_image_upload');
            $filename = time().'.webp';
            $img = imagecreatefromstring(file_get_contents($image->getRealPath()));
            ob_start();
            imagewebp($img, null, 75); // 75% quality compression
            $content = ob_get_clean();
            Storage::disk('public')->put('tours/'.$filename, $content);
            $data['featured_image'] = 'tours/'.$filename;
            imagedestroy($img);
        } elseif ($request->filled('featured_image')) {
            $data['featured_image'] = $request->featured_image;
        }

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

        // Save Translations. The admin editor submits array fields as JSON
        // text; decode them into real arrays before mass assignment so the
        // TourTranslation array casts keep working.
        if ($request->has('translations')) {
            foreach ($request->translations as $locale => $fields) {
                foreach (['itinerary', 'highlights', 'inclusions', 'exclusions', 'faqs'] as $jsonField) {
                    $jsonKey = $jsonField.'_json';
                    if (array_key_exists($jsonKey, $fields)) {
                        $decoded = json_decode((string) $fields[$jsonKey], true);
                        $fields[$jsonField] = is_array($decoded) ? $decoded : [];
                        unset($fields[$jsonKey]);
                    }
                }

                $tour->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $fields
                );
            }
        }

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tours.index')->with('success', 'Tour created successfully!');
    }

    public function show(Tour $tour)
    {
        return view('admin.tours.show', compact('tour'));
    }

    public function edit(Tour $tour)
    {
        $categories = Category::all();
        $destinations = Destination::all();

        return view('admin.tours.edit', compact('tour', 'categories', 'destinations'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'price' => 'required|numeric',
            'price_note' => 'nullable|string',
            'child_price' => 'nullable|numeric',
            'child_age_brackets' => 'nullable|array',
            'child_age_brackets.*.min_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.max_age' => 'required_with:child_age_brackets|integer|min:0|max:17',
            'child_age_brackets.*.pricing_type' => 'required_with:child_age_brackets|in:fixed,percentage',
            'child_age_brackets.*.value' => 'required_with:child_age_brackets|numeric|min:0',
            'group_discount' => 'nullable|numeric',
            'deposit_percent' => 'nullable|integer',
            'currency' => 'nullable|string',
            'duration_days' => 'required|integer',
            'duration_nights' => 'nullable|integer',
            'group_size_min' => 'nullable|integer',
            'group_size_max' => 'nullable|integer',
            'difficulty_level' => 'nullable|string',
            'tour_type' => 'nullable|string',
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
            'available_slots' => 'nullable|integer',
            'seasonal_tag' => 'nullable|string',
            'seasonal_pricing' => 'nullable|array',
            'availability_dates' => 'nullable|array',
            'booking_deadline_days' => 'nullable|integer',
            'min_age' => 'nullable|integer',
            'max_age' => 'nullable|integer',
            'itinerary' => 'nullable|array',
            'inclusions' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'faqs' => 'nullable|array',
            'what_to_bring' => 'nullable|array',
            'good_to_know' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
            'video_url' => 'nullable|string',
            'meta_title' => 'nullable|string',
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
        ]);

        $data = $request->except(['featured_image', 'featured_image_upload', 'gallery_images', 'translations', 'itinerary_raw', 'itinerary_images', 'extras', 'accommodation_options', 'route_stops']);

        // Auto-add extras and accommodation_options column if missing on production database
        try {
            if (! Schema::hasColumn('tours', 'extras')) {
                DB::statement('ALTER TABLE tours ADD COLUMN extras LONGTEXT DEFAULT NULL');
            }
            if (! Schema::hasColumn('tours', 'accommodation_options')) {
                DB::statement('ALTER TABLE tours ADD COLUMN accommodation_options LONGTEXT DEFAULT NULL');
            }
        } catch (\Throwable $e) {
            Log::error('Auto-adding columns failed: '.$e->getMessage());
        }

        if (Schema::hasColumn('tours', 'extras')) {
            $data['extras'] = $this->normaliseExtras((array) $request->input('extras', []));
        } else {
            unset($data['extras']);
            if (isset($tour)) {
                $tour->offsetUnset('extras');
            }
        }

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

            if (Schema::hasColumn('tours', 'accommodation_options')) {
                $data['accommodation_options'] = $cleanAccOptions;
            }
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
                if (isset($decoded['price'])) {
                    $data['price'] = $decoded['price'];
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

        $data['is_published'] = $request->has('is_published') ? 1 : 0;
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
            if ($tour->featured_image && ! str_contains($tour->featured_image, 'media/')) {
                Storage::disk('public')->delete($tour->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image_upload')->store('tours', 'public');
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, '/storage/')) {
                $imgPath = Str::after($imgPath, '/storage/');
            } elseif (str_contains($imgPath, 'storage/')) {
                $imgPath = Str::after($imgPath, 'storage/');
            }
            $data['featured_image'] = ltrim($imgPath, '/');
        }

        $tour->update($data);

        if ($request->has('route_stops')) {
            $this->syncRouteStops($tour, (array) $request->input('route_stops', []));
        }

        // Save Translations safely with schema guards.
        if ($request->has('translations')) {
            try {
                if (! Schema::hasTable('tour_translations')) {
                    Artisan::call('migrate --force');
                }
                if (Schema::hasTable('tour_translations')) {
                    foreach ((array) $request->translations as $locale => $fields) {
                        if (! is_array($fields)) {
                            continue;
                        }
                        foreach (['itinerary', 'highlights', 'inclusions', 'exclusions', 'faqs'] as $jsonField) {
                            $jsonKey = $jsonField.'_json';
                            if (array_key_exists($jsonKey, $fields)) {
                                $decoded = json_decode((string) $fields[$jsonKey], true);
                                $fields[$jsonField] = is_array($decoded) ? $decoded : [];
                                unset($fields[$jsonKey]);
                            }
                        }

                        $tour->translations()->updateOrCreate(
                            ['locale' => $locale],
                            $fields
                        );
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Failed to save tour translations: '.$e->getMessage());
            }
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

        Cache::forget('nav_categories_v7');

        return redirect()->route('admin.tours.index')->with('success', 'Tour updated successfully!');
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
}
