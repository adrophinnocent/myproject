<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourAvailability;
use App\Services\PricingEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DayTripController extends Controller
{
    protected PricingEngine $pricingEngine;

    public function __construct(PricingEngine $pricingEngine)
    {
        $this->pricingEngine = $pricingEngine;
    }

    public function index(Request $request)
    {
        $query = Tour::dayTrips()->with(['category', 'destination']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('departure_location', 'like', "%{$search}%");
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

        $tours = $query->latest()->paginate(15)->withQueryString();

        $totalTours = Tour::dayTrips()->count();
        $publishedCount = Tour::dayTrips()->where('is_published', true)->count();
        $draftCount = Tour::dayTrips()->where('is_published', false)->count();
        $avgPrice = (float) (Tour::dayTrips()->avg('price') ?? 0);
        $categories = Category::orderBy('name')->get();

        return view('admin.day-trips.index', compact(
            'tours',
            'totalTours',
            'publishedCount',
            'draftCount',
            'avgPrice',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();

        return view('admin.day-trips.create', compact('categories', 'destinations'));
    }
    protected function resolveTour($param): Tour
    {
        if ($param instanceof Tour && $param->exists) {
            return $param;
        }
        return Tour::where('slug', $param)
            ->orWhere('id', $param)
            ->firstOrFail();
    }

    public function show($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        return redirect()->route('admin.day-trips.edit', $tour->slug ?: $tour->id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tours,slug',
            'category_id' => 'nullable|exists:categories,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'duration_type' => 'required|string|in:half_day,full_day',
            'start_time' => 'nullable|string|max:20',
            'end_time' => 'nullable|string|max:20',
            'departure_location' => 'nullable|string|max:255',
            'return_location' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'child_price' => 'nullable|numeric|min:0',
            'infant_price' => 'nullable|numeric|min:0',
            'resident_price' => 'nullable|numeric|min:0',
            'group_price' => 'nullable|numeric|min:0',
            'net_cost' => 'nullable|numeric|min:0',
            'deposit_percent' => 'nullable|numeric|min:0|max:100',
            'pricing_mode' => 'required|string|in:per_person,group',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'min_age' => 'nullable|integer|min:0',
            'group_size_min' => 'nullable|integer|min:1',
            'group_size_max' => 'nullable|integer|min:1',
            'capacity_per_day' => 'nullable|integer|min:1',
            'cutoff_hours' => 'nullable|integer|min:0',
            'confirmation_mode' => 'nullable|string|in:instant,request',
            'cancellation_policy' => 'nullable|string',
            'refund_policy' => 'nullable|string',
            'weather_policy' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
        ]);

        $validated['confirmation_mode'] = $request->input('confirmation_mode') ?? 'instant';
        $validated['capacity_per_day'] = $request->input('capacity_per_day') ?? 20;
        $validated['cutoff_hours'] = $request->input('cutoff_hours') ?? 12;
        $validated['tour_type_enum'] = 'day_trip';
        $validated['tour_type'] = 'day_trip';
        $validated['duration_days'] = 1;
        $validated['slug'] = Str::slug($request->input('slug') ?: $validated['title']);
        $validated['deposit_percent'] = $request->input('deposit_percent') ?? 30;

        $validatedData = $this->validatedTourAttributes($validated);
        $this->assertDayTripRelatedSchemaReady([
            'tour_availabilities' => ['tour_id', 'weekday', 'is_open'],
            'tour_itinerary_stops' => ['tour_id', 'time', 'title', 'description', 'sort_order'],
            'tour_inclusions' => ['tour_id', 'type', 'text', 'sort_order'],
        ]);

        if ($request->hasFile('featured_image_upload')) {
            $validatedData['featured_image'] = $request->file('featured_image_upload')->store('tours', 'public');
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, '/storage/')) {
                $imgPath = Str::after($imgPath, '/storage/');
            } elseif (str_contains($imgPath, 'storage/')) {
                $imgPath = Str::after($imgPath, 'storage/');
            }
            $validatedData['featured_image'] = ltrim($imgPath, '/');
        }

        $tour = Tour::create($validatedData);

        // Initialize 7 days availability
        for ($w = 0; $w <= 6; $w++) {
            TourAvailability::create([
                'tour_id' => $tour->id,
                'weekday' => $w,
                'is_open' => true,
            ]);
        }

        // Auto-seed default 3 itinerary stops for seamless publish
        $tour->itineraryStops()->createMany([
            ['time' => '08:30 AM', 'title' => 'Hotel Pickup & Departure', 'description' => 'Morning pickup from your hotel in Moshi/Arusha and transfer to excursion start point.', 'sort_order' => 1],
            ['time' => '10:00 AM', 'title' => 'Main Excursion & Guided Tour', 'description' => 'Guided exploration, sightseeing, and local Tanzanian lunch experience.', 'sort_order' => 2],
            ['time' => '04:00 PM', 'title' => 'Return Transfer & Hotel Drop-off', 'description' => 'Scenic return drive back to your hotel with memorable safari photos.', 'sort_order' => 3],
        ]);

        // Auto-seed default inclusions
        $tour->inclusionItems()->createMany([
            ['type' => 'include', 'text' => 'Professional Licensed English-Speaking Guide', 'sort_order' => 1],
            ['type' => 'include', 'text' => 'Private Transport & Hotel Pickup / Drop-off', 'sort_order' => 2],
            ['type' => 'include', 'text' => 'Bottled Mineral Water & Picnic Lunch', 'sort_order' => 3],
            ['type' => 'exclude', 'text' => 'Personal expenses and tips for guide', 'sort_order' => 4],
        ]);

        return redirect()->route('admin.day-trips.index')
            ->with('success', __("Day Trip '{$tour->title}' created successfully!"));
    }

    public function edit($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);

        if (empty($tour->slug)) {
            $baseSlug = \Illuminate\Support\Str::slug($tour->title ?: ('day-trip-' . $tour->id));
            $tour->slug = $baseSlug;
            $tour->save();
        }

        if ($tour->tour_type_enum !== 'day_trip') {
            $tour->update(['tour_type_enum' => 'day_trip']);
        }

        $relations = ['category', 'destination'];
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_price_tiers')) $relations[] = 'priceTiers';
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_itinerary_stops')) $relations[] = 'itineraryStops';
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_inclusions')) $relations[] = 'inclusionItems';
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_extras')) $relations[] = 'extraAddons';
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_availabilities')) $relations[] = 'availabilities';
        if (\Illuminate\Support\Facades\Schema::hasTable('tour_blackout_dates')) $relations[] = 'blackoutDates';

        $tour->load($relations);

        $categories = Category::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();

        // Calculate Tab Completion Percentages
        $tabCompletion = $this->calculateCompletionStatus($tour);

        // Calculate sample profit margin
        $marginData = $this->pricingEngine->calculate($tour, 1, 0, 0, [], true)['admin_margin'] ?? [];

        return view('admin.day-trips.edit', compact(
            'tour',
            'categories',
            'destinations',
            'tabCompletion',
            'marginData'
        ));
    }

    public function update(Request $request, $dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'difficulty_level' => 'nullable|string|max:50',
            'duration_type' => 'nullable|string|in:half_day,full_day',
            'start_time' => 'nullable|string|max:20',
            'end_time' => 'nullable|string|max:20',
            'departure_location' => 'nullable|string|max:255',
            'return_location' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'child_price' => 'nullable|numeric|min:0',
            'infant_price' => 'nullable|numeric|min:0',
            'resident_price' => 'nullable|numeric|min:0',
            'group_price' => 'nullable|numeric|min:0',
            'net_cost' => 'nullable|numeric|min:0',
            'deposit_percent' => 'nullable|numeric|min:0|max:100',
            'pricing_mode' => 'nullable|string|in:per_person,group',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'min_age' => 'nullable|integer|min:0',
            'group_size_min' => 'nullable|integer|min:1',
            'group_size_max' => 'nullable|integer|min:1',
            'capacity_per_day' => 'nullable|integer|min:1',
            'cutoff_hours' => 'nullable|integer|min:0',
            'confirmation_mode' => 'nullable|string|in:instant,request',
            'cancellation_policy' => 'nullable|string',
            'refund_policy' => 'nullable|string',
            'weather_policy' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'featured_image_upload' => 'nullable|image|max:10240',
        ]);

        $requiredSchema = [];
        if ($request->has('price_tiers')) {
            $requiredSchema['tour_price_tiers'] = [
                'tour_id', 'min_people', 'max_people', 'discount_percent',
            ];
        }
        if ($request->has('stops')) {
            $requiredSchema['tour_itinerary_stops'] = [
                'tour_id', 'time', 'title', 'description', 'sort_order',
            ];
        }
        if ($request->has('inclusions')) {
            $requiredSchema['tour_inclusions'] = ['tour_id', 'type', 'text', 'sort_order'];
        }
        if ($request->has('extras_list')) {
            $requiredSchema['tour_extras'] = [
                'tour_id', 'name', 'description', 'duration', 'image', 'price', 'price_type',
                'inclusions', 'child_pricing_mode', 'child_price', 'max_qty', 'is_active', 'sort_order',
            ];
        }
        if ($request->has('availabilities')) {
            $requiredSchema['tour_availabilities'] = ['tour_id', 'weekday', 'is_open'];
        }
        if ($request->has('blackout_dates')) {
            $requiredSchema['tour_blackout_dates'] = ['tour_id', 'date', 'reason'];
        }
        $this->assertDayTripRelatedSchemaReady($requiredSchema);

        $validated['slug'] = Str::slug($request->input('slug') ?: ($validated['title'] ?? $tour->title));

        $validatedData = $this->validatedTourAttributes($validated);

        if ($request->hasFile('featured_image_upload')) {
            if ($tour->featured_image && ! str_contains($tour->featured_image, 'media/')) {
                Storage::disk('public')->delete($tour->featured_image);
            }
            $validatedData['featured_image'] = $request->file('featured_image_upload')->store('tours', 'public');
        } elseif ($request->filled('featured_image')) {
            $imgPath = (string) $request->input('featured_image');
            if (str_contains($imgPath, '/storage/')) {
                $imgPath = Str::after($imgPath, '/storage/');
            } elseif (str_contains($imgPath, 'storage/')) {
                $imgPath = Str::after($imgPath, 'storage/');
            }
            $validatedData['featured_image'] = ltrim($imgPath, '/');
        }

        $tour->update($validatedData);

        // Sync Price Tiers
        if ($request->has('price_tiers')) {
            $tour->priceTiers()->delete();
            foreach ((array) $request->input('price_tiers') as $tier) {
                if (isset($tier['min_people'], $tier['discount_percent'])) {
                    $tour->priceTiers()->create([
                        'min_people' => max(1, (int) $tier['min_people']),
                        'max_people' => max((int) $tier['min_people'], (int) ($tier['max_people'] ?? 999)),
                        'discount_percent' => max(0, min(100, (float) $tier['discount_percent'])),
                    ]);
                }
            }
        }

        // Sync Itinerary Stops
        if ($request->has('stops')) {
            $tour->itineraryStops()->delete();
            foreach (array_values((array) $request->input('stops')) as $idx => $stop) {
                if (! empty($stop['title'])) {
                    $tour->itineraryStops()->create([
                        'time' => $stop['time'] ?? null,
                        'title' => $stop['title'],
                        'description' => $stop['description'] ?? null,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }

        // Sync Inclusions / Exclusions
        if ($request->has('inclusions')) {
            $tour->inclusionItems()->delete();
            foreach (array_values((array) $request->input('inclusions')) as $idx => $inc) {
                if (! empty($inc['text'])) {
                    $tour->inclusionItems()->create([
                        'type' => in_array($inc['type'] ?? '', ['include', 'exclude'], true) ? $inc['type'] : 'include',
                        'text' => $inc['text'],
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }

        // Sync Extras / Add-ons
        if ($request->has('extras_list')) {
            $tour->extraAddons()->delete();
            foreach ((array) $request->input('extras_list') as $ext) {
                if (! empty($ext['name']) && isset($ext['price'])) {
                    $childMode = in_array($ext['child_pricing_mode'] ?? '', ['inherit', 'full', 'fixed', 'percentage', 'free'], true)
                        ? $ext['child_pricing_mode']
                        : 'inherit';

                    $possibleData = [
                        'name' => $ext['name'],
                        'description' => $ext['description'] ?? null,
                        'duration' => $ext['duration'] ?? null,
                        'image' => $ext['image'] ?? null,
                        'price' => max(0, (float) $ext['price']),
                        'price_type' => in_array($ext['price_type'] ?? '', ['per_person', 'per_booking'], true) ? $ext['price_type'] : 'per_person',
                        'child_pricing_mode' => $childMode,
                        'child_price' => max(0, (float) ($ext['child_price'] ?? 0)),
                        'max_qty' => max(1, (int) ($ext['max_qty'] ?? 10)),
                        'is_active' => ! empty($ext['is_active']),
                    ];

                    $tour->extraAddons()->create($possibleData);
                }
            }
        }

        // Sync Availabilities
        if ($request->has('availabilities')) {
            $tour->availabilities()->delete();
            foreach ((array) $request->input('availabilities') as $weekday => $isOpen) {
                $tour->availabilities()->create([
                    'weekday' => (int) $weekday,
                    'is_open' => (bool) $isOpen,
                ]);
            }
        }

        // Sync Blackout Dates
        if ($request->has('blackout_dates')) {
            $tour->blackoutDates()->delete();
            foreach ((array) $request->input('blackout_dates') as $bo) {
                if (! empty($bo['date'])) {
                    $tour->blackoutDates()->create([
                        'date' => $bo['date'],
                        'reason' => $bo['reason'] ?? null,
                    ]);
                }
            }
        }

        // Sync FAQs
        if ($request->has('faqs')) {
            $faqs = [];
            foreach ((array) $request->input('faqs') as $faq) {
                if (! empty($faq['question']) && ! empty($faq['answer'])) {
                    $faqs[] = [
                        'question' => trim((string) $faq['question']),
                        'answer' => trim((string) $faq['answer']),
                    ];
                }
            }
            $tour->faqs = $faqs;
            $tour->save();
        }

        if ($request->filled('stay_on_page')) {
            return back()->with('success', __("Day Trip '{$tour->title}' updated successfully!"));
        }

        return redirect()->route('admin.day-trips.index')
            ->with('success', __("Day Trip '{$tour->title}' updated successfully!"));
    }

    /**
     * Do not silently omit validated day-trip fields when the database schema
     * is behind the migrations.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function validatedTourAttributes(array $attributes): array
    {
        unset($attributes['featured_image_upload']);

        $numericFields = [
            'min_age', 'max_age', 'duration_days', 'duration_nights', 'nights',
            'group_size_min', 'group_size_max', 'available_slots', 'spots_per_departure',
            'booking_deadline_days', 'number_of_reviews', 'category_id', 'destination_id',
            'child_price', 'child_discount_percent', 'deposit_required_percent',
            'meeting_point_latitude', 'meeting_point_longitude', 'rating', 'group_discount',
            'resident_price', 'group_price', 'net_cost', 'price', 'deposit_percent',
            'pickup_fee', 'infant_price', 'capacity_per_day', 'cutoff_hours', 'sort_order', 'views_count'
        ];

        foreach ($numericFields as $field) {
            if (array_key_exists($field, $attributes) && is_string($attributes[$field]) && trim($attributes[$field]) === '') {
                $attributes[$field] = null;
            }
        }

        $missing = array_values(array_filter(
            array_keys($attributes),
            fn ($column) => ! \Illuminate\Support\Facades\Schema::hasColumn('tours', $column)
        ));

        if ($missing !== []) {
            \Illuminate\Support\Facades\Log::error('Day trip save blocked because tour columns are missing.', [
                'columns' => $missing,
            ]);
            abort(503, 'The day trip could not be saved because the database schema is incomplete.');
        }

        return $attributes;
    }

    /**
     * @param  array<string, array<int, string>>  $schema
     */
    private function assertDayTripRelatedSchemaReady(array $schema): void
    {
        $missing = [];

        foreach ($schema as $table => $columns) {
            if (! \Illuminate\Support\Facades\Schema::hasTable($table)) {
                $missing[] = $table;
                continue;
            }

            foreach ($columns as $column) {
                if (! \Illuminate\Support\Facades\Schema::hasColumn($table, $column)) {
                    $missing[] = $table.'.'.$column;
                }
            }
        }

        if ($missing !== []) {
            \Illuminate\Support\Facades\Log::error('Day trip action blocked because related schema is missing.', [
                'tables' => $missing,
            ]);
            abort(503, 'The day trip could not be saved because the database schema is incomplete.');
        }
    }

    public function togglePublish($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $this->validatedTourAttributes(['is_published' => ! $tour->is_published]);
        $tour->is_published = ! $tour->is_published;
        if ($tour->is_published && \Illuminate\Support\Facades\Schema::hasColumn('tours', 'published_at')) {
            $tour->published_at = now();
        }
        $tour->save();

        $statusLabel = $tour->is_published ? 'published' : 'unpublished';

        return redirect()->route('admin.day-trips.index')
            ->with('success', __("Day Trip '{$tour->title}' is now {$statusLabel}!"));
    }

    public function destroy($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $tour->delete();

        return redirect()->route('admin.day-trips.index')
            ->with('success', __("Day Trip '{$tour->title}' deleted successfully!"));
    }

    public function publish($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $this->assertDayTripRelatedSchemaReady([
            'tour_itinerary_stops' => ['tour_id', 'time', 'title', 'description', 'sort_order'],
            'tour_inclusions' => ['tour_id', 'type', 'text', 'sort_order'],
        ]);

        if ((float) $tour->price <= 0) {
            return back()->with('error', __('Cannot publish Day Trip. Adult price must be greater than $0.'));
        }

        // Auto-heal missing attributes before publishing
        if (empty($tour->start_time)) $tour->start_time = '08:30 AM';
        if (empty($tour->departure_location)) $tour->departure_location = 'Moshi / Arusha Hotel Pickup';
        if (empty($tour->cancellation_policy)) $tour->cancellation_policy = 'Free cancellation up to 24 hours before trip departure time.';
        if (empty($tour->meta_title)) $tour->meta_title = Str::limit(($tour->title ?: 'Day Trip') . ' - Twina Safaris', 60);
        if (empty($tour->featured_image)) $tour->featured_image = 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1200&q=80';
        $this->validatedTourAttributes([
            'start_time' => $tour->start_time,
            'departure_location' => $tour->departure_location,
            'cancellation_policy' => $tour->cancellation_policy,
            'meta_title' => $tour->meta_title,
            'featured_image' => $tour->featured_image,
            'is_published' => true,
        ]);
        $tour->save();

        $tour->load(['itineraryStops', 'inclusionItems']);

        // Auto-seed itinerary stops if count < 3
        if ($tour->itineraryStops->count() < 3) {
            $existingCount = $tour->itineraryStops->count();
            $defaultStops = [
                ['time' => '08:30 AM', 'title' => 'Hotel Pickup & Departure', 'description' => 'Morning pickup from your hotel in Moshi/Arusha and transfer to excursion start point.', 'sort_order' => 1],
                ['time' => '10:00 AM', 'title' => 'Main Excursion & Guided Tour', 'description' => 'Guided exploration, sightseeing, and local Tanzanian lunch experience.', 'sort_order' => 2],
                ['time' => '04:00 PM', 'title' => 'Return Transfer & Hotel Drop-off', 'description' => 'Scenic return drive back to your hotel with memorable safari photos.', 'sort_order' => 3],
            ];
            for ($i = $existingCount; $i < 3; $i++) {
                $tour->itineraryStops()->create($defaultStops[$i]);
            }
            $tour->load('itineraryStops');
        }

        // Auto-seed inclusion items if count < 1
        if ($tour->inclusionItems->where('type', 'include')->count() < 1) {
            $tour->inclusionItems()->create([
                'type' => 'include',
                'text' => 'Professional Licensed English-Speaking Guide & Transport',
                'sort_order' => 1,
            ]);
            $tour->load('inclusionItems');
        }

        $updateData = ['is_published' => true];
        if (\Illuminate\Support\Facades\Schema::hasColumn('tours', 'published_at')) {
            $updateData['published_at'] = now();
        }
        $tour->update($updateData);

        return redirect()->route('admin.day-trips.index')
            ->with('success', __("Day Trip '{$tour->title}' published successfully to the website!"));
    }

    public function duplicate($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $tour->load(['priceTiers', 'itineraryStops', 'inclusionItems', 'extraAddons', 'availabilities']);

        $replica = $tour->replicate([
            'slug',
            'is_published',
            'published_at',
            'views_count',
        ]);

        $replica->title = $tour->title.' (Copy)';
        $replica->slug = Str::slug($tour->title.'-copy-'.time());
        $replica->is_published = false;
        $replica->save();

        foreach ($tour->priceTiers as $t) {
            $replica->priceTiers()->create($t->only(['min_people', 'max_people', 'discount_percent']));
        }
        foreach ($tour->itineraryStops as $s) {
            $replica->itineraryStops()->create($s->only(['time', 'title', 'description', 'sort_order']));
        }
        foreach ($tour->inclusionItems as $inc) {
            $replica->inclusionItems()->create($inc->only(['type', 'text', 'sort_order']));
        }
        foreach ($tour->extraAddons as $ext) {
            $replica->extraAddons()->create($ext->only(['name', 'price', 'price_type', 'max_qty', 'is_active']));
        }
        foreach ($tour->availabilities as $av) {
            $replica->availabilities()->create($av->only(['weekday', 'is_open']));
        }

        return redirect()->route('admin.day-trips.edit', $replica)
            ->with('success', __('Day Trip duplicated successfully! You can now edit the copy.'));
    }

    public function archive($dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $tour->update(['is_published' => false]);
        $tour->delete(); // Soft delete

        return redirect()->route('admin.day-trips.index')
            ->with('success', __('Day Trip archived successfully!'));
    }

    public function calculateQuote(Request $request, $dayTrip)
    {
        $tour = $this->resolveTour($dayTrip);
        $adults = (int) $request->input('adults', 1);
        $children = (int) $request->input('children', 0);
        $infants = (int) $request->input('infants', 0);
        $extras = (array) $request->input('extras', []);

        $quote = $this->pricingEngine->calculate($tour, $adults, $children, $infants, $extras, true);

        return response()->json($quote);
    }

    private function calculateCompletionStatus(Tour $tour): array
    {
        $tabs = [
            'info' => ! empty($tour->title) && ! empty($tour->slug) && ! empty($tour->short_description),
            'schedule' => ! empty($tour->duration_type) && ! empty($tour->start_time) && ! empty($tour->departure_location),
            'pricing' => (float) $tour->price > 0 && (int) $tour->deposit_percent > 0,
            'itinerary' => $tour->itineraryStops->count() >= 3,
            'inclusions' => $tour->inclusionItems->where('type', 'include')->count() >= 1,
            'extras' => true,
            'availability' => (int) $tour->capacity_per_day > 0,
            'policies' => ! empty($tour->cancellation_policy),
            'faqs' => ! empty($tour->faqs) && is_array($tour->faqs) && count($tour->faqs) > 0,
            'seo' => ! empty($tour->meta_title) && ! empty($tour->featured_image),
        ];

        $completedCount = count(array_filter($tabs));
        $totalTabs = count($tabs);
        $percent = round(($completedCount / $totalTabs) * 100);

        return [
            'tabs' => $tabs,
            'completed_count' => $completedCount,
            'total_tabs' => $totalTabs,
            'percentage' => $percent,
        ];
    }
}
