<?php

namespace App\Http\Controllers\Public;

use App\Helpers\Currency;
use App\Http\Controllers\Controller;
use App\Mail\AdminNewBookingNotification;
use App\Mail\CustomerBookingConfirmation;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\BrochureLead;
use App\Models\PackageDeparture;
use App\Models\PackageRoomOption;
use App\Models\RoomType;
use App\Models\Safari;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Services\PdfService;
use App\Services\TravelerPricingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    protected $pdfService;

    protected TravelerPricingService $pricing;

    public function __construct(PdfService $pdfService, TravelerPricingService $pricing)
    {
        $this->pdfService = $pdfService;
        $this->pricing = $pricing;
    }

    public function create($slug)
    {
        // Unpublished drafts must never be bookable from a guessed slug.
        $tour = Tour::withTrashed()->where('slug', $slug)->where('is_published', true)->first()
                ?? Safari::withTrashed()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        if ($tour->trashed()) {
            return redirect()->route('tours.index')->with('error', __('This tour package is no longer available.'));
        }

        // Present the estimate in the visitor's selected currency
        $currency = Currency::current();
        $symbol = Currency::symbol($currency);
        $decimals = in_array($currency, ['TZS', 'KES', 'UGX'], true) ? 0 : 2;

        $packageColumn = $tour instanceof Tour ? 'tour_id' : 'safari_id';

        $relations = ['itineraryDays.accommodation', 'roomOptions.roomType'];
        if (Schema::hasTable('package_departures')) {
            $relations[] = 'departures';
        }

        $pkgQuery = TourPackage::where($packageColumn, $tour->id);
        if (Schema::hasColumn('tour_packages', 'is_published')) {
            $pkgQuery->where('is_published', true);
        }
        if (Schema::hasColumn('tour_packages', 'is_active')) {
            $pkgQuery->where('is_active', true);
        }

        $packages = $pkgQuery->with($relations)
            ->orderBy('sort_order')
            ->get();

        $roomTypes = RoomType::active()->get();

        $extras = [];
        foreach (array_values((array) ($tour->extras ?? [])) as $eIdx => $extra) {
            if (is_array($extra)) {
                $extra['id'] = 'ext_'.$eIdx;
                $extra['price'] = Currency::convert((float) ($extra['price'] ?? 0), $currency);
                $extra = $this->normaliseExtraForDisplay($extra, $currency);
                $extras[] = $extra;
            } elseif (is_string($extra) && trim($extra) !== '') {
                // Legacy extras stored as plain names.
                $extras[] = [
                    'id' => 'ext_'.$eIdx,
                    'name' => trim($extra),
                    'price' => 0,
                    'price_type' => 'per_person',
                    'child_pricing_mode' => 'inherit',
                    'child_price' => 0,
                ];
            }
        }

        // Process the tier from the URL, or from old input after a validation
        // redirect (the form posts the tier in a hidden field). Only a tier
        // present in the tour's trusted accommodation_options can be selected.
        $selectedTier = $this->applyTierPrice($tour, old('tier', request('tier')));
        $selectedTierId = $selectedTier['id'] ?? null;

        // A chosen accommodation tier is a more specific price decision than
        // the generic package rate: it must drive both the displayed estimate
        // and the stored booking total (see store()).
        $tierAdultPrice = $selectedTier && ! empty($selectedTier['price'])
            ? Currency::convert((float) $selectedTier['price'], $currency)
            : null;
        $tierDisplayPrice = $tierAdultPrice !== null ? Currency::format($tierAdultPrice) : null;

        $selectedPackageId = old('tour_package_id', request('tour_package_id') ?? request('package_id'));
        $selectedRoomTypeId = old('room_type_id', request('room_type_id'));

        $selectedPackageModel = $selectedPackageId
            ? $packages->first(fn ($pkg) => (int) $pkg->id === (int) $selectedPackageId)
            : null;

        // Prices used by the live summary must match the server-side calculation.
        // Child brackets and group tiers are trusted server configuration; the
        // browser only receives display values and percentages.
        $packageOptions = $packages->map(function ($pkg) use ($currency, $tierAdultPrice) {
            $rawAdult = (float) ($pkg->selling_price ?: $pkg->adult_price ?: 0);
            $adultDisplay = $tierAdultPrice ?? Currency::convert($rawAdult, $currency);

            $arrivalMode = in_array($pkg->arrival_accommodation_mode, ['included', 'separate', 'not_included'], true)
                ? $pkg->arrival_accommodation_mode
                : null;

            return [
                'id' => $pkg->id,
                'adult_price' => $adultDisplay,
                'pricing' => $this->pricing->frontendConfig($pkg, $currency, $adultDisplay),
                'room_supplements' => $pkg->roomOptions->mapWithKeys(function ($option) use ($currency) {
                    return [$option->room_type_id => Currency::convert((float) $option->supplement_price, $currency)];
                })->all(),
                'arrival_accommodation' => [
                    'mode' => $arrivalMode,
                    'label' => $pkg->arrival_accommodation_label ?: __('Arrival night accommodation'),
                    'price' => Currency::convert((float) ($pkg->arrival_accommodation_price ?? 0), $currency),
                ],
            ];
        })->values()->all();

        $roomSupplements = $roomTypes->mapWithKeys(function ($roomType) use ($currency) {
            return [$roomType->id => Currency::convert((float) $roomType->default_supplement_price, $currency)];
        })->all();

        // Deposit terms are resolved from trusted server data only (never from
        // a client-supplied field) and shared with the live Alpine estimate.
        $depositPercentage = $this->resolveDepositPercentage($tour);

        // Server-rendered fallback for the summary spans: Alpine replaces these
        // figures when it boots, but they must be correct without JavaScript.
        $estimateAdults = max(1, (int) old('number_of_adults', 1));
        $estimateChildren = max(0, (int) old('number_of_children', 0));
        $estimateChildAges = old('children_ages', []);
        $estimateChildAges = is_array($estimateChildAges) ? array_values($estimateChildAges) : [];
        $initialChildAges = $estimateChildAges;
        $estimatePackage = collect($packageOptions)->first(
            fn ($option) => $selectedPackageId && (int) $option['id'] === (int) $selectedPackageId
        );
        $packageSupplements = $estimatePackage['room_supplements'] ?? [];
        $estimateRoomSupplement = 0.0;
        if ($selectedRoomTypeId) {
            // Mirror the Alpine lookup: package-specific supplement first,
            // then the room type's default supplement.
            $estimateRoomSupplement = array_key_exists($selectedRoomTypeId, $packageSupplements)
                ? (float) $packageSupplements[$selectedRoomTypeId]
                : (float) ($roomSupplements[$selectedRoomTypeId] ?? 0);
        }

        $estimateAdultPrice = $estimatePackage['adult_price'] ?? Currency::convert((float) $tour->price);
        $rawAdultPrice = $selectedTier && ! empty($selectedTier['price'])
            ? (float) $selectedTier['price']
            : ($selectedPackageModel
                ? (float) ($selectedPackageModel->selling_price ?: $selectedPackageModel->adult_price ?: 0)
                : (float) $tour->price);

        $initialPricing = $this->pricing->quote(
            $selectedPackageModel,
            $rawAdultPrice,
            $estimateAdults,
            $estimateChildAges,
            $selectedPackageModel ? null : $tour,
        );
        $initialPricingError = $initialPricing['errors'] !== [] ? reset($initialPricing['errors']) : null;

        $initialAdultSubtotal = Currency::convert((float) $initialPricing['adult_subtotal'], $currency);
        $initialChildSubtotal = Currency::convert((float) $initialPricing['child_subtotal'], $currency);
        $initialGroupDiscountAmount = Currency::convert((float) $initialPricing['group_discount_amount'], $currency);
        $initialGroupDiscountPercentage = (float) $initialPricing['group_discount_percentage'];
        $initialPayingTravelers = (int) $initialPricing['paying_travelers'];
        $initialChildLines = array_map(function (array $line) use ($currency) {
            return [
                'age' => $line['age'],
                'price' => Currency::convert((float) $line['price'], $currency),
                'paying' => (bool) $line['paying'],
            ];
        }, $initialPricing['children']);
        $initialTravelerTotal = max(
            0,
            $initialAdultSubtotal + $initialChildSubtotal - $initialGroupDiscountAmount
        );
        $initialTotal = round($initialTravelerTotal + $estimateRoomSupplement, 2);
        $initialDeposit = round(($initialTotal * $depositPercentage) / 100, 2);
        $initialBalance = round(max(0, $initialTotal - $initialDeposit), 2);

        // If no package is selected yet, the calculator uses the tour's global
        // rules until the visitor chooses a package.
        $fallbackPricing = $this->pricing->frontendConfig(null, $currency, $estimateAdultPrice, $tour);

        // Preselect the guest's last choice or a configured default so the
        // pickup summary is visible before Alpine initialises.
        [$allowedPickups, $defaultPickup] = $this->pickupChoices($tour);
        $submittedPickup = old('pickup_location', request('pickup_location'));
        $selectedPickupLocation = in_array($submittedPickup, $allowedPickups, true) ? $submittedPickup : $defaultPickup;
        $selectedPickupPoint = collect((array) ($tour->pickup_locations ?? []))->first(
            fn ($point) => is_array($point) && ($point['name'] ?? null) === $selectedPickupLocation
        );
        $initialMapUrl = $this->pickupMapUrl($selectedPickupPoint, $selectedPickupLocation, $tour->meeting_point ?? null);

        return view('public.booking.create', compact(
            'tour',
            'packages',
            'roomTypes',
            'currency',
            'symbol',
            'decimals',
            'extras',
            'selectedTier',
            'selectedTierId',
            'tierDisplayPrice',
            'selectedPackageId',
            'selectedRoomTypeId',
            'packageOptions',
            'fallbackPricing',
            'roomSupplements',
            'depositPercentage',
            'initialTotal',
            'initialDeposit',
            'initialBalance',
            'initialAdultSubtotal',
            'initialChildSubtotal',
            'initialGroupDiscountAmount',
            'initialGroupDiscountPercentage',
            'initialPayingTravelers',
            'initialChildLines',
            'initialChildAges',
            'initialPricingError',
            'selectedPickupLocation',
            'initialMapUrl'
        ));
    }

    public function store(Request $request, $slug)
    {
        $this->ensureTablesExist();

        // Unpublished drafts must never be bookable from a guessed slug.
        $tour = Tour::withTrashed()->where('slug', $slug)->where('is_published', true)->first()
                ?? Safari::withTrashed()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        if ($tour->trashed()) {
            return redirect()->route('tours.index')->with('error', __('This tour package is no longer available.'));
        }

        // Only tiers and pickup points actually configured on this tour may be
        // submitted. Anything else is rejected instead of being stored.
        $configuredTiers = array_values(array_filter(
            (array) ($tour->accommodation_options ?? []),
            static fn ($option) => is_array($option) && ($option['id'] ?? null) !== null
        ));
        $allowedTiers = array_map(static fn ($option) => (string) $option['id'], $configuredTiers);
        [$allowedPickups, $defaultPickup] = $this->pickupChoices($tour);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'number_of_adults' => 'required|integer|min:1|max:50',
            'number_of_children' => 'nullable|integer|min:0|max:50',
            'children_ages' => 'nullable|array|max:50',
            'children_ages.*' => 'nullable|integer|min:0|max:17',
            'travel_date' => 'required|date|after:today',
            'special_requests' => 'nullable|string|max:2000',
            'payment_method' => 'nullable|string|max:100',
            'tour_package_id' => 'nullable|exists:tour_packages,id',
            'package_departure_id' => 'nullable|exists:package_departures,id',
            'room_type_id' => 'nullable|exists:room_types,id',
            'tier' => ['nullable', 'string', Rule::in($allowedTiers)],
            'pickup_location' => ['nullable', 'string', 'max:255', Rule::in($allowedPickups)],
            'selected_extras_qty' => 'nullable|array',
            'selected_extras_qty.*' => 'nullable|integer|min:0|max:50',
            'selected_extras' => 'nullable|array',
            'arrival_accommodation' => 'nullable|boolean',
        ]);

        $childAges = array_values(array_filter(
            array_map(static fn ($age) => is_numeric($age) ? (int) $age : null, (array) ($validated['children_ages'] ?? [])),
            static fn ($age) => $age !== null,
        ));
        $submittedChildren = (int) ($validated['number_of_children'] ?? 0);

        if ($submittedChildren > 0 && count($childAges) !== $submittedChildren) {
            return back()->withInput()->withErrors([
                'children_ages' => __('Select an age for every child.'),
            ]);
        }

        if ($submittedChildren === 0) {
            $childAges = [];
        }

        // The tier comes from validated input only; its price is read from the
        // tour's trusted accommodation_options, never from the request.
        $selectedTier = $this->applyTierPrice($tour, $validated['tier'] ?? null);

        $booking = new Booking;
        $booking->first_name = $validated['first_name'];
        $booking->last_name = $validated['last_name'];
        $booking->email = $validated['email'];
        $booking->phone = $validated['phone'];
        $booking->country = $validated['country'] ?? $validated['nationality'] ?? 'International';
        $booking->nationality = $validated['nationality'] ?? $validated['country'] ?? 'International';
        $booking->number_of_adults = $validated['number_of_adults'];
        $booking->number_of_children = $submittedChildren;
        $booking->children_ages = $childAges;
        $booking->travel_date = $validated['travel_date'];
        $booking->special_requests = $validated['special_requests'] ?? null;
        // accommodation_preference is reserved for the selected package name;
        // the guest's pickup choice lives in its own column.
        $booking->accommodation_preference = null;
        $booking->pickup_location = $validated['pickup_location'] ?? $defaultPickup;
        $booking->payment_method = $validated['payment_method'] ?? 'bank_transfer';
        $booking->currency = Currency::current();
        $booking->selected_accommodation_tier = $selectedTier;

        if ($tour instanceof Tour) {
            $booking->tour_id = $tour->id;
        } else {
            $booking->safari_id = $tour->id;
        }

        // Status & Financial Calculations
        $booking->status = Booking::STATUS_PENDING;
        $booking->payment_status = Booking::PAYMENT_UNPAID;

        $adults = (int) $booking->number_of_adults;
        $children = (int) $booking->number_of_children;
        $totalGuests = max(1, $adults + $children);

        // 1. Process Accommodation Package Selection
        $packageId = $request->input('tour_package_id') ?? $request->input('package_id');
        $selectedPackage = null;
        if ($packageId) {
            $packageColumn = $tour instanceof Tour ? 'tour_id' : 'safari_id';
            $pkgQuery = TourPackage::where('id', $packageId)->where($packageColumn, $tour->id);
            if (Schema::hasColumn('tour_packages', 'is_published')) {
                $pkgQuery->where('is_published', true);
            }
            if (Schema::hasColumn('tour_packages', 'is_active')) {
                $pkgQuery->where('is_active', true);
            }

            $relations = ['itineraryDays.accommodation', 'roomOptions'];
            if (Schema::hasTable('package_departures')) {
                $relations[] = 'departures';
            }

            $selectedPackage = $pkgQuery->with($relations)->first();

            if (! $selectedPackage) {
                return back()->withInput()->withErrors(['tour_package_id' => __('The selected package is no longer available.')]);
            }
        }

        // 2. Process Fixed Departure Selection & Availability
        $departureId = $request->input('package_departure_id');
        $selectedDeparture = null;
        $totalGuests = max(1, (int) $booking->number_of_adults + (int) $booking->number_of_children);
        if ($departureId && Schema::hasTable('package_departures')) {
            $selectedDeparture = PackageDeparture::find($departureId);

            if (! $selectedDeparture || ! $selectedPackage || $selectedDeparture->tour_package_id !== $selectedPackage->id || ! $selectedDeparture->is_active) {
                return back()->withInput()->withErrors(['package_departure_id' => __('The selected departure is no longer available.')]);
            }

            // Re-check availability at write time to prevent overbooking.
            $bookedSeats = (int) $selectedDeparture->bookings()
                ->where('status', '!=', Booking::STATUS_CANCELLED)
                ->sum(DB::raw('number_of_adults + number_of_children'));
            $remaining = max(0, (int) $selectedDeparture->capacity - $bookedSeats);

            if ($remaining < $totalGuests) {
                return back()->withInput()->withErrors([
                    'package_departure_id' => __('Only :remaining seat(s) remain on this departure.', ['remaining' => $remaining]),
                ]);
            }

            $booking->travel_date = $selectedDeparture->start_date;
            if ($selectedDeparture->end_date) {
                $booking->end_date = $selectedDeparture->end_date;
            }
        }

        // 3. Process Room Type Selection & Room Supplement
        $roomTypeId = $request->input('room_type_id');
        $selectedRoomType = null;
        $roomSupplement = 0.00;
        if ($roomTypeId) {
            $selectedRoomType = RoomType::find($roomTypeId);
            if ($selectedRoomType) {
                $roomOption = $selectedPackage ? PackageRoomOption::where('tour_package_id', $selectedPackage->id)->where('room_type_id', $roomTypeId)->first() : null;
                $roomSupplement = $roomOption ? (float) $roomOption->supplement_price : (float) $selectedRoomType->default_supplement_price;
            }
        }

        if ($selectedPackage && $selectedRoomType && $selectedPackage->roomOptions()->exists()) {
            $hasOption = $selectedPackage->roomOptions()->where('room_type_id', $selectedRoomType->id)->where('is_available', true)->exists();
            if (! $hasOption) {
                return back()->withInput()->withErrors(['room_type_id' => __('The selected room type is not available for this package.')]);
            }
        }

        $booking->tour_package_id = $selectedPackage?->id;
        $booking->package_departure_id = $selectedDeparture?->id;
        $booking->package_name = $selectedPackage?->name;
        $booking->room_type_id = $selectedRoomType?->id;
        $booking->room_type_name = $selectedRoomType?->name;
        $booking->room_supplement_amount = $roomSupplement;

        // Hotel summary comes from the package itinerary regardless of which
        // price source (tier or package) is used for the total.
        if ($selectedPackage && $selectedPackage->itineraryDays->count() > 0) {
            $hotelSummary = [];
            foreach ($selectedPackage->itineraryDays as $day) {
                $hotelSummary[] = [
                    'day' => $day->day_number,
                    'title' => $day->title,
                    'hotel' => $day->accommodation?->name ?: 'Standard Lodge/Camp',
                    'category' => $day->accommodation?->category_level ?: 'Standard',
                ];
            }
            $booking->selected_hotels_summary = $hotelSummary;
        }

        if ($selectedTier && ! empty($selectedTier['price'])) {
            // Tier policy: the guest's chosen accommodation level is a more
            // specific decision than the generic package rate and is carried in
            // the BOOK THIS TOUR link. Its trusted DB price therefore wins over
            // the package price; the package still supplies the name, hotels
            // and the configured child/group rules.
            $adultPrice = (float) $selectedTier['price'];
            if ($selectedPackage) {
                $booking->accommodation_preference = $selectedPackage->name;
            }
        } elseif ($selectedPackage) {
            // No tier chosen: match the live estimate using the package's own
            // trusted rate (selling_price or adult_price).
            $adultPrice = (float) ($selectedPackage->selling_price ?: $selectedPackage->adult_price ?: 0);
            $booking->accommodation_preference = $selectedPackage->name;
        } else {
            $adultPrice = (float) $tour->price;
        }

        // Recalculate from trusted server data. Client-supplied totals are
        // ignored, and children are never priced unless real brackets exist.
        $travellerPricing = $this->pricing->quote(
            $selectedPackage,
            $adultPrice,
            $adults,
            $childAges,
            $selectedPackage ? null : $tour,
        );

        if ($travellerPricing['errors'] !== []) {
            return back()->withInput()->withErrors($travellerPricing['errors']);
        }

        $booking->adult_subtotal = Currency::convert((float) $travellerPricing['adult_subtotal'], $booking->currency);
        $booking->child_subtotal = Currency::convert((float) $travellerPricing['child_subtotal'], $booking->currency);
        $booking->group_discount_percentage = (float) $travellerPricing['group_discount_percentage'];
        $booking->group_discount_amount = Currency::convert((float) $travellerPricing['group_discount_amount'], $booking->currency);

        // Process selected optional extras (Supports Qty Map & List). The
        // central pricing service applies the configured adult/child unit
        // prices; the browser never supplies a price or a line total.
        $selectedExtras = [];
        $extrasTotal = 0.00;

        $tourExtras = array_values((array) ($tour->extras ?? []));
        $extrasQtyMap = (array) $request->input('selected_extras_qty', []);
        $extrasList = (array) $request->input('selected_extras', []);
        $extraDefinitions = [];
        $extraQuantities = [];

        foreach ($tourExtras as $eIdx => $tExtra) {
            if (! is_array($tExtra)) {
                continue;
            }
            $name = trim($tExtra['name'] ?? $tExtra['title'] ?? '');
            if (empty($name)) {
                continue;
            }

            $extId = 'ext_'.$eIdx;
            $qty = 0;

            if (isset($extrasQtyMap[$extId]) && (int) $extrasQtyMap[$extId] > 0) {
                $qty = (int) $extrasQtyMap[$extId];
            } elseif (isset($extrasQtyMap[$name]) && (int) $extrasQtyMap[$name] > 0) {
                $qty = (int) $extrasQtyMap[$name];
            } elseif (in_array($name, $extrasList) || in_array($extId, $extrasList)) {
                $qty = $totalGuests;
            }

            $priceType = in_array($tExtra['price_type'] ?? '', ['per_group', 'per_booking'], true)
                ? 'per_group'
                : 'per_person';

            // Never charge for more travellers than the booking actually has.
            $qty = ($priceType === 'per_group') ? 1 : min($qty, $totalGuests);

            if ($qty <= 0) {
                continue;
            }

            $extraDefinitions[] = [
                'id' => $extId,
                'name' => $name,
                'description' => $tExtra['description'] ?? '',
                'price' => (float) ($tExtra['price'] ?? 0),
                'price_type' => $priceType,
                'child_pricing_mode' => $tExtra['child_pricing_mode'] ?? 'inherit',
                'child_price' => $tExtra['child_price'] ?? 0,
                'max_qty' => $tExtra['max_qty'] ?? 50,
            ];
            $extraQuantities[$extId] = $qty;
        }

        $extraPricing = $this->pricing->priceExtras(
            $extraDefinitions,
            $extraQuantities,
            $adults,
            $children,
        );

        foreach ($extraPricing['lines'] as $line) {
            $convertedAdult = Currency::convert((float) $line['price'], $booking->currency);
            $convertedChild = Currency::convert((float) $line['child_price'], $booking->currency);
            $itemTotal = Currency::convert((float) $line['line_total'], $booking->currency);

            $extrasTotal += $itemTotal;

            $selectedExtras[] = [
                'id' => $line['id'],
                'name' => $line['name'],
                'price' => $convertedAdult,
                'child_price' => $convertedChild,
                'price_type' => $line['price_type'],
                'quantity' => $line['quantity'],
                'adult_units' => $line['adult_units'],
                'child_units' => $line['child_units'],
                'description' => $line['description'],
                'item_total' => $itemTotal,
            ];
        }

        $extrasTotal = round($extrasTotal, 2);
        $booking->selected_extras = $selectedExtras;
        $booking->extras_total = $extrasTotal;

        // Arrival-night accommodation is only charged when the package is
        // explicitly configured as a separately priced item and the guest
        // opted in. Legacy/null configurations add nothing.
        $arrivalAccommodationAmount = 0.00;
        if ($selectedPackage
            && $selectedPackage->arrival_accommodation_mode === 'separate'
            && $request->boolean('arrival_accommodation')) {
            $arrivalAccommodationAmount = Currency::convert(
                (float) ($selectedPackage->arrival_accommodation_price ?? 0),
                $booking->currency,
            );
        }
        $booking->arrival_accommodation_amount = $arrivalAccommodationAmount;

        // Snapshot the policy that was in force at the time of booking. The
        // text itself is never generated or invented by the application.
        $booking->cancellation_policy_snapshot = $selectedPackage?->cancellation_policy
            ?: ($tour->cancellation_policy ?? null);
        $booking->refund_policy_snapshot = $selectedPackage?->refund_policy
            ?: ($tour->refund_policy ?? null);

        // Build the traveller total from the same converted components that are
        // shown on the confirmation page, so the summary always adds up exactly
        // in whole-unit currencies too.
        $travelerTotal = round(max(
            0,
            (float) $booking->adult_subtotal
                + (float) $booking->child_subtotal
                - (float) $booking->group_discount_amount
        ), 2);
        $roomSupplementCharged = Currency::convert($roomSupplement, $booking->currency);
        $booking->room_supplement_amount = $roomSupplementCharged;
        $totalPrice = round($travelerTotal + $roomSupplementCharged + $extrasTotal + $arrivalAccommodationAmount, 2);
        $booking->total_price = $totalPrice;

        $booking->pricing_breakdown = [
            'currency' => $booking->currency,
            'adult_unit_price' => Currency::convert((float) $travellerPricing['adult_unit_price'], $booking->currency),
            'adult_count' => (int) $travellerPricing['adult_count'],
            'adult_subtotal' => (float) $booking->adult_subtotal,
            'children' => array_map(function (array $line) use ($booking) {
                return [
                    'age' => $line['age'],
                    'price' => Currency::convert((float) $line['price'], $booking->currency),
                    'paying' => (bool) $line['paying'],
                ];
            }, $travellerPricing['children']),
            'child_subtotal' => (float) $booking->child_subtotal,
            'paying_children' => (int) $travellerPricing['paying_children'],
            'free_children' => (int) $travellerPricing['free_children'],
            'paying_travelers' => (int) $travellerPricing['paying_travelers'],
            'group_discount_enabled' => (bool) $travellerPricing['group_discount_enabled'],
            'group_discount_percentage' => (float) $travellerPricing['group_discount_percentage'],
            'group_discount_amount' => (float) $booking->group_discount_amount,
            'group_discount_combines_children' => (bool) $travellerPricing['group_discount_combines_children'],
            'traveler_total' => $travelerTotal,
            'room_supplement' => $roomSupplementCharged,
            'extras_total' => $extrasTotal,
            'arrival_accommodation' => $arrivalAccommodationAmount,
            'total' => $totalPrice,
            'calculated_at' => now()->toIso8601String(),
        ];

        // Public booking terms: pay the trusted deposit percentage today, the
        // rest 65 days before departure. Client prices/percentages are never
        // accepted; everything below is recomputed from database values.
        $depositPct = $this->resolveDepositPercentage($tour);
        $booking->deposit_percentage = $depositPct;
        $depositRequired = round(($totalPrice * $depositPct) / 100, 2);
        $booking->deposit_required = $depositRequired;
        $booking->deposit_paid = 0.00;
        $booking->balance_amount = round(max(0, $totalPrice - $depositRequired), 2);

        if ($booking->travel_date) {
            $balanceDueDate = $booking->travel_date->copy()
                ->subDays(Booking::BALANCE_DUE_DAYS_BEFORE_DEPARTURE);

            // If departure is already inside the 65-day window, the balance is
            // due now rather than showing an impossible overdue date.
            if ($balanceDueDate->lt(now()->startOfDay())) {
                $balanceDueDate = now()->startOfDay();
            }

            $booking->balance_due_date = $balanceDueDate;
        }

        try {
            DB::transaction(function () use ($booking, $selectedDeparture, $totalGuests) {
                if ($selectedDeparture) {
                    $lockedDeparture = PackageDeparture::lockForUpdate()->findOrFail($selectedDeparture->id);

                    if (! $lockedDeparture->is_active) {
                        throw new \RuntimeException('departure_inactive');
                    }

                    $bookedSeats = (int) Booking::where('package_departure_id', $lockedDeparture->id)
                        ->where('status', '!=', Booking::STATUS_CANCELLED)
                        ->sum(DB::raw('number_of_adults + number_of_children'));

                    $remaining = max(0, (int) $lockedDeparture->capacity - $bookedSeats);

                    if ($remaining < $totalGuests) {
                        throw new \RuntimeException('insufficient_capacity:'.$remaining);
                    }

                    $booking->package_departure_id = $lockedDeparture->id;
                    $booking->travel_date = $lockedDeparture->start_date;

                    if ($lockedDeparture->end_date) {
                        $booking->end_date = $lockedDeparture->end_date;
                    }
                }

                $booking->save();
            });
        } catch (\Throwable $exception) {
            $message = str_starts_with($exception->getMessage(), 'insufficient_capacity:')
                ? __('Only :remaining seat(s) remain on this departure.', [
                    'remaining' => (int) substr($exception->getMessage(), strlen('insufficient_capacity:')),
                ])
                : __('The selected departure is no longer available.');

            return back()->withInput()->withErrors(['package_departure_id' => $message]);
        }

        // Connect Brochure Lead to Booking (Section D)
        if (! empty($booking->email)) {
            $brochureLead = BrochureLead::where('email', strtolower($booking->email))->first();
            if ($brochureLead) {
                $brochureLead->update([
                    'booking_id' => $booking->id,
                    'status' => BrochureLead::STATUS_BOOKED,
                ]);
            }
        }

        // Load relationships
        $booking->load(['tour', 'safari']);

        // 1. Generate PDF Itinerary (stored privately)
        $pdfPath = null;
        try {
            $pdfPath = $this->pdfService->generateItinerary($booking);
        } catch (\Throwable $e) {
            Log::error('PDF Generation failed: '.$e->getMessage());
        }

        // 2. Send Booking Confirmation email to Customer
        try {
            Mail::to($booking->email)->send(new CustomerBookingConfirmation($booking, $pdfPath));
        } catch (\Throwable $e) {
            Log::error('Customer Mail failed: '.$e->getMessage());
        } finally {
            // The PDF is an email attachment, not a public document.
            if ($pdfPath && file_exists($pdfPath)) {
                @unlink($pdfPath);
            }
        }

        // 3. Send Admin Alert Notification
        try {
            $adminEmail = Setting::publicEmail();
            Mail::to($adminEmail)->send(new AdminNewBookingNotification($booking));
        } catch (\Throwable $e) {
            Log::error('Admin Email Alert failed: '.$e->getMessage());
        }

        // 4. Create Admin Dashboard Notification
        try {
            AdminNotification::create([
                'type' => 'booking',
                'title' => 'New Booking Request: '.$booking->booking_reference,
                'message' => "New safari request from {$booking->full_name} for ".($booking->bookable_item->title ?? 'Safari')." ({$booking->formatted_total_price})",
                'link' => route('admin.bookings.show', $booking),
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin Notification DB create failed: '.$e->getMessage());
        }

        return redirect()->route('booking.confirmation', $booking->token)
            ->with('success', __('Your booking request has been submitted successfully! Ref: ').$booking->booking_reference);
    }

    public function confirmation($token)
    {
        $booking = Booking::where('token', $token)
            ->with(['tour', 'safari', 'payments'])
            ->firstOrFail();

        return response()
            ->view('public.booking.confirmation', compact('booking'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function status($token)
    {
        $booking = Booking::where('token', $token)
            ->with(['tour', 'safari', 'payments' => fn ($q) => $q->latest()])
            ->firstOrFail();

        return response()
            ->view('public.booking.status', compact('booking'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function myBookings(Request $request)
    {
        $bookings = collect();
        $reference = trim((string) $request->input('reference', ''));
        $email = trim((string) $request->input('email', ''));

        if ($reference !== '' && $email !== '') {
            $bookings = Booking::where('booking_reference', strtoupper($reference))
                ->whereRaw('LOWER(email) = ?', [strtolower($email)])
                ->with(['tour', 'safari'])
                ->latest()
                ->get();
        }

        return response()
            ->view('public.booking.my-bookings', compact('bookings', 'reference', 'email'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function policies()
    {
        return view('public.booking.policies');
    }

    public function success($token)
    {
        return redirect()->route('booking.confirmation', $token);
    }

    public function downloadItinerary($token)
    {
        $booking = Booking::where('token', $token)->with(['tour', 'safari'])->firstOrFail();

        try {
            $pdfPath = $this->pdfService->generateItinerary($booking);

            return response()
                ->download($pdfPath, 'Itinerary-'.$booking->booking_reference.'.pdf')
                ->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            Log::error('PDF Download failed: '.$e->getMessage());

            return back()->with('error', 'Sorry, we could not generate the PDF at this moment. Please try again later.');
        }
    }

    /**
     * Resolve the deposit percentage from trusted server-side sources only:
     * a tour-level override, then the site setting, then the public policy
     * constant. The value is always clamped to 1..100.
     */
    /**
     * Expose the trusted child-pricing configuration to the Alpine summary.
     * Fixed amounts are converted to the visitor's currency; percentages stay
     * as percentages and are interpreted against the displayed adult price.
     *
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function normaliseExtraForDisplay(array $extra, string $currency): array
    {
        $mode = strtolower((string) ($extra['child_pricing_mode'] ?? 'inherit'));

        if (! in_array($mode, ['inherit', 'full', 'fixed', 'percentage', 'free'], true)) {
            $mode = 'inherit';
        }

        $childPrice = (float) ($extra['child_price'] ?? 0);

        $extra['child_pricing_mode'] = $mode;
        $extra['child_price'] = match ($mode) {
            'fixed' => Currency::convert($childPrice, $currency),
            'percentage' => min(100, max(0, $childPrice)),
            default => 0,
        };

        return $extra;
    }

    private function resolveDepositPercentage($tour): float
    {
        $sources = [
            $tour->deposit_percent ?? null,
            Setting::get('deposit_percentage'),
            Booking::DEPOSIT_PERCENTAGE,
        ];

        foreach ($sources as $source) {
            if ($source === null || $source === '' || ! is_numeric($source)) {
                continue;
            }

            return round(min(100.0, max(1.0, (float) $source)), 2);
        }

        return (float) Booking::DEPOSIT_PERCENTAGE;
    }

    /**
     * Allowed pickup names (configured tour points, or the two built-in
     * fallbacks) plus the default to preselect.
     *
     * @return array{0: array<int, string>, 1: string}
     */
    private function pickupChoices($tour): array
    {
        $configured = array_values(array_filter(
            (array) ($tour->pickup_locations ?? []),
            static fn ($point) => is_array($point) && trim((string) ($point['name'] ?? '')) !== ''
        ));
        $names = array_map(static fn ($point) => (string) $point['name'], $configured);

        return $names !== []
            ? [$names, $names[0]]
            : [['Airport Pickup', 'Hotel Pickup'], 'Airport Pickup'];
    }

    /** Server-side map URL matching the preselected pickup point. */
    private function pickupMapUrl(?array $point, string $name, ?string $meetingPoint): string
    {
        if ($point && isset($point['lat'], $point['lng']) && is_numeric($point['lat']) && is_numeric($point['lng'])) {
            $lat = (float) $point['lat'];
            $lng = (float) $point['lng'];

            return 'https://www.openstreetmap.org/export/embed.html?bbox='
                .($lng - 0.005).'%2C'.($lat - 0.005).'%2C'.($lng + 0.005).'%2C'.($lat + 0.005)
                .'&layer=mapnik&marker='.$lat.'%2C'.$lng;
        }

        $query = trim((string) ($meetingPoint ?: $name));

        return 'https://maps.google.com/maps?q='.urlencode($query !== '' ? $query : 'Kilimanjaro')
            .'&t=&z=13&ie=UTF8&iwloc=&output=embed';
    }

    /**
     * Apply the accommodation tier selected in the URL to the tour price so the
     * live estimate and the stored booking total always use the same figure.
     * Unknown tier IDs are ignored (and rejected at write time by Rule::in).
     */
    private function applyTierPrice($tour, $tierId): ?array
    {
        if (! $tierId || empty($tour->accommodation_options) || ! is_array($tour->accommodation_options)) {
            return null;
        }

        foreach ($tour->accommodation_options as $option) {
            if (is_array($option) && ($option['id'] ?? '') === (string) $tierId) {
                if (! empty($option['price'])) {
                    $tour->price = (float) $option['price'];
                }

                return $option;
            }
        }

        return null;
    }

    private function ensureTablesExist(): void
    {
        try {
            if (! Schema::hasTable('package_departures') || ! Schema::hasTable('brochure_leads')) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'selected_accommodation_tier')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->json('selected_accommodation_tier')->nullable();
                });
            }

            if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'pickup_location')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->string('pickup_location')->nullable()->after('accommodation_preference');
                });
            }
        } catch (\Throwable $e) {
            Log::error('Bookings schema update failed: '.$e->getMessage());
        }
    }
}
