<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tour;
use App\Models\TourBlackoutDate;
use App\Services\PricingEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DayTripController extends Controller
{
    protected PricingEngine $pricingEngine;

    public function __construct(PricingEngine $pricingEngine)
    {
        $this->pricingEngine = $pricingEngine;
    }

    public function index(Request $request)
    {
        $query = Tour::dayTrips()->published()->with(['category', 'priceTiers']);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('duration')) {
            $query->where('duration_type', $request->duration);
        }

        $dayTrips = $query->orderBy('sort_order')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('public.day-trips.index', compact('dayTrips', 'categories'));
    }

    public function show(string $slug)
    {
        $query = Tour::dayTrips()
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('id', $slug);
            });

        // Allow logged in admins to preview unpublished drafts
        if (! (auth()->check() && auth()->user()?->is_admin)) {
            $query->published();
        }

        $dayTrip = $query->with([
            'category',
            'destination',
            'priceTiers',
            'itineraryStops',
            'inclusionItems',
            'extraAddons' => function ($q) {
                $q->where('is_active', true);
            },
            'availabilities',
            'blackoutDates',
            'reviews' => function ($q) {
                $q->where('is_approved', true)->latest();
            },
        ])->first();

        // Fallback: search any tour by slug or ID
        if (! $dayTrip) {
            $fallbackQuery = Tour::query()->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('id', $slug);
            });

            if (! (auth()->check() && auth()->user()?->is_admin)) {
                $fallbackQuery->published();
            }

            $dayTrip = $fallbackQuery->first();
        }

        // 301 Permanent Redirect or Self-Healing Auto-Seed for legacy / missing day trip URLs
        if (! $dayTrip) {
            // Auto-heal missing Day Trip records in database
            try {
                if (Tour::dayTrips()->count() < 14) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DayTripsSeeder', '--force' => true]);

                    // Re-query after auto-seeding
                    $dayTrip = Tour::where('slug', $slug)->orWhere('id', $slug)->first();
                    if ($dayTrip) {
                        return redirect()->route('day-trips.show', $dayTrip->slug, 301);
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Day trip auto-seeding error: ' . $e->getMessage());
            }

            if (str_contains($slug, 'chemka') || str_contains($slug, 'kikuletwa')) {
                $chemka = Tour::where('slug', 'chemka-hot-springs-day-trip')
                    ->orWhere('slug', 'like', '%chemka%')
                    ->first();
                if ($chemka) {
                    return redirect()->route('day-trips.show', $chemka->slug, 301);
                }
            }

            $keywords = ['materuni', 'marangu', 'mandara', 'chala', 'rau', 'mkomazi', 'maasai', 'hadzabe', 'coffee', 'tarangire', 'manyara', 'arusha', 'moshi'];
            foreach ($keywords as $kw) {
                if (str_contains($slug, $kw)) {
                    $matched = Tour::where('slug', 'like', "%{$kw}%")->first();
                    if ($matched) {
                        return redirect()->route('day-trips.show', $matched->slug, 301);
                    }
                }
            }

            abort(404);
        }

        // If accessed by ID or non-canonical slug, 301 redirect to primary canonical slug
        if ($dayTrip->slug !== $slug && ! request()->is('admin*')) {
            return redirect()->route('day-trips.show', $dayTrip->slug, 301);
        }

        // Calculate initial sample quote for 2 adults
        $initialQuote = $this->pricingEngine->calculate($dayTrip, 2, 0, 0, [], false);

        return view('public.day-trips.show', compact('dayTrip', 'initialQuote'));
    }

    public function availability(Request $request, string $slug)
    {
        $dayTrip = Tour::dayTrips()->published()->where('slug', $slug)->firstOrFail();

        $monthStr = $request->query('month', now()->format('Y-m'));
        try {
            $startOfMonth = Carbon::parse($monthStr.'-01');
        } catch (\Throwable $e) {
            $startOfMonth = now()->startOfMonth();
        }

        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $openWeekdays = $dayTrip->availabilities()->where('is_open', true)->pluck('weekday')->toArray();
        if (empty($openWeekdays)) {
            $openWeekdays = [0, 1, 2, 3, 4, 5, 6];
        }

        $blackoutDates = TourBlackoutDate::where('tour_id', $dayTrip->id)
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->toArray();

        $calendarDays = [];
        $current = $startOfMonth->copy();

        while ($current->lte($endOfMonth)) {
            $dateStr = $current->format('Y-m-d');
            $weekday = $current->dayOfWeek;

            $isPast = $current->isPast() && ! $current->isToday();
            $isOpenWeekday = in_array($weekday, $openWeekdays, true);
            $isBlackout = in_array($dateStr, $blackoutDates, true);

            $available = ! $isPast && $isOpenWeekday && ! $isBlackout;

            $calendarDays[] = [
                'date' => $dateStr,
                'day' => $current->day,
                'available' => $available,
                'seats_remaining' => $available ? $dayTrip->capacity_per_day : 0,
            ];

            $current->addDay();
        }

        return response()->json([
            'month' => $startOfMonth->format('F Y'),
            'capacity_per_day' => $dayTrip->capacity_per_day,
            'days' => $calendarDays,
        ]);
    }

    public function quote(Request $request, string $slug)
    {
        $dayTrip = Tour::dayTrips()->published()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'adults' => 'required|integer|min:1|max:50',
            'children' => 'nullable|integer|min:0|max:50',
            'infants' => 'nullable|integer|min:0|max:50',
            'extras' => 'nullable|array',
        ]);

        $quote = $this->pricingEngine->calculate(
            $dayTrip,
            (int) $validated['adults'],
            (int) ($validated['children'] ?? 0),
            (int) ($validated['infants'] ?? 0),
            (array) ($validated['extras'] ?? []),
            false // NEVER expose admin net cost/margin on public API!
        );

        return response()->json([
            'success' => true,
            'quote' => $quote,
        ]);
    }
}
