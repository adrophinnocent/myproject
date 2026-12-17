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
use Illuminate\Http\Request;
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

        $this->assertPackageSchemaReady();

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
        $pkgQuery->where('is_published', true)->where('is_active', true);

        $packages = $pkgQuery->with($relations)
            ->orderBy('sort_order')
            ->get();

        $roomTypes = RoomType::active()->get();

        // A day trip is only identified when the dedicated day-trip fields are
        // present. tour_type_enum and duration_type carry day-trip defaults on
        // some schemas, so duration_days (1 for real day trips, set explicitly
        // by the day-trip admin controller) is the reliable discriminator.
        $isDayTrip = $tour instanceof Tour
            && ($tour->tour_type_enum ?? null) === 'day_trip'
            && (int) ($tour->duration_days ?? 0) === 1
            && in_array($tour->duration_type ?? null, ['half_day', 'full_day'], true);

        $extras = [];

        if ($isDayTrip) {
            // Day-trip add-ons live in tour_extras; the public quote widget and
            // the booking form share these exact ids.
            foreach ($tour->extraAddons()->where('is_active', true)->orderBy('sort_order')->get() as $extraModel) {
                $extras[] = $this->normaliseExtraForDisplay([
                    'id' => 'extra_'.$extraModel->id,
                    'name' => $extraModel->name,
                    'description' => $extraModel->description,
                    'price' => Currency::convert((float) $extraModel->price, $currency),
                    'price_type' => $extraModel->price_type,
                    'child_pricing_mode' => $extraModel->child_pricing_mode,
                    'child_price' => $extraModel->child_price,
                    'max_qty' => $extraModel->max_qty,
                ], $currency);
            }
        } else {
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
            $transferMode = in_array($pkg->transfer_mode, ['included', 'optional', 'not_included'], true)
                ? $pkg->transfer_mode
                : null;

            return [
                'id' => $pkg->id,
                'adult_price' => $adultDisplay,
                'pricing' => $this->pricing->frontendConfig($pkg, $currency, $adultDisplay),
                'room_supplements' => $pkg->roomOptions->mapWithKeys(function ($option) use ($currency) {
                    return [$option->room_type_id => Currency::convert((float) $option->supplement_price, $currency)];
                })->all(),
                // TourRadar-style allocation data: every available room option
                // with its trusted pricing basis, occupancy and child rules.
                'room_options' => $pkg->roomOptions
                    ->filter(fn ($option) => (bool) $option->is_available)
                    ->values()
                    ->map(function ($option) use ($currency) {
                        return [
                            'room_type_id' => (int) $option->room_type_id,
                            'name' => $option->roomType?->name ?? __('Room'),
                            'max_occupancy' => (int) ($option->max_occupancy ?? $option->roomType?->max_occupants ?? 2),
                            'base_occupancy' => $option->base_occupancy !== null ? (int) $option->base_occupancy : null,
                            'supplement_price' => Currency::convert((float) $option->supplement_price, $currency),
                            'supplement_basis' => in_array($option->supplement_basis, ['per_person', 'per_room', 'per_booking'], true)
                                ? $option->supplement_basis
                                : 'per_person',
                            'child_sharing_allowed' => $option->child_sharing_allowed,
                            'child_supplement_price' => Currency::convert((float) $option->child_supplement_price, $currency),
                            'occupancy_notes' => $option->occupancy_notes,
                        ];
                    })->all(),
                'room_sharing_rule' => in_array($pkg->child_room_sharing_rule, ['shares_with_adults', 'shares_with_children', 'separate_room', 'on_request'], true)
                    ? $pkg->child_room_sharing_rule
                    : null,
                'arrival_accommodation' => [
                    'mode' => $arrivalMode,
                    'label' => $pkg->arrival_accommodation_label ?: __('Arrival night accommodation'),
                    'price' => Currency::convert((float) ($pkg->arrival_accommodation_price ?? 0), $currency),
                    'unit' => (string) ($pkg->arrival_accommodation_price_unit ?? 'night') === 'stay' ? 'stay' : 'night',
                    'basis' => $pkg->arrival_accommodation_basis ?: 'per_booking',
                ],
                'transfer' => [
                    'mode' => $transferMode,
                    'label' => $pkg->transfer_label ?: __('Airport transfer'),
                    'price' => Currency::convert((float) ($pkg->transfer_price ?? 0), $currency),
                    'unit' => (string) ($pkg->transfer_price_unit ?? 'per_group') === 'per_person' ? 'per_person' : 'per_group',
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

        // Extras preselected from the day-trip quote widget (?extras[]=id)
        // carry into the booking form so the checkout matches the quote.
        $initialExtrasQty = [];
        if ($isDayTrip) {
            $byId = collect($extras)->keyBy(fn ($extra) => (string) ($extra['id'] ?? ''));
            foreach ((array) request('extras', []) as $extraId) {
                $key = 'extra_'.$extraId;
                $extra = $byId->get($key);
                if ($extra) {
                    $initialExtrasQty[$key] = in_array($extra['price_type'] ?? 'per_person', ['per_group', 'per_booking'], true)
                        ? 1
                        : max(1, $estimateAdults + $estimateChildren);
                }
            }
        }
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

        if ($isDayTrip) {
            // Day trips use the dedicated engine so the server-rendered
            // fallback matches the public quote widget.
            $dayTripQuote = $this->pricing->quoteDayTrip($tour, $estimateAdults, $estimateChildren, 0, []);

            if (($tour->pricing_mode ?? null) === 'group' && ! empty($tour->group_price)) {
                $initialAdultSubtotal = Currency::convert((float) $dayTripQuote['subtotal'], $currency);
                $initialChildSubtotal = 0;
                $initialGroupDiscountAmount = 0;
                $initialGroupDiscountPercentage = 0;
            } else {
                $initialAdultSubtotal = Currency::convert(
                    round((float) $dayTripQuote['original_adult_price'] * $estimateAdults, 2),
                    $currency,
                );
                $initialChildSubtotal = Currency::convert(
                    round((float) $dayTripQuote['child_price'] * $estimateChildren, 2),
                    $currency,
                );
                $initialGroupDiscountAmount = Currency::convert(
                    round(max(0, ((float) $dayTripQuote['original_adult_price'] - (float) $dayTripQuote['discounted_adult_price']) * $estimateAdults), 2),
                    $currency,
                );
                $initialGroupDiscountPercentage = (float) $dayTripQuote['discount_percent'];
            }

            $estimateAdultPrice = Currency::convert(round((float) $dayTripQuote['discounted_adult_price'], 2), $currency);
            $initialPayingTravelers = $estimateAdults + $estimateChildren;
            $initialChildLines = array_fill(0, $estimateChildren, [
                'age' => null,
                'price' => Currency::convert((float) $dayTripQuote['child_price'], $currency),
                'paying' => ((float) $dayTripQuote['child_price']) > 0,
            ]);
            $initialPricingError = null;
        } else {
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
        }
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
            fn ($point) => (is_array($point) && ($point['name'] ?? null) === $selectedPickupLocation) || (is_string($point) && $point === $selectedPickupLocation)
        );
        $initialMapUrl = $this->pickupMapUrl($selectedPickupPoint, $selectedPickupLocation, $tour->meeting_point ?? null);

        // Resolve the package-selected pickup config (package overrides tour,
        // tour is the fallback). Used to render the booking-form pickup UI.
        $pickupConfig = $this->resolvePickupConfig($tour, $selectedPackageModel);

        $bookingPickupType = old('pickup_type', $selectedPickupLocation === null ? '' : (str_contains(strtolower((string) $selectedPickupLocation), 'airport') ? 'airport_pickup' : 'hotel_pickup'));

        return view('public.booking.create', compact(
            'tour',
            'isDayTrip',
            'packages',
            'roomTypes',
            'currency',
            'symbol',
            'decimals',
            'extras',
            'estimateAdultPrice',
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
            'initialExtrasQty',
            'selectedPickupLocation',
            'initialMapUrl',
            'pickupConfig',
            'bookingPickupType',
        ));
    }

    public function store(Request $request, $slug)
    {
        // Unpublished drafts must never be bookable from a guessed slug.
        $tour = Tour::withTrashed()->where('slug', $slug)->where('is_published', true)->first()
                ?? Safari::withTrashed()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        if ($tour->trashed()) {
            return redirect()->route('tours.index')->with('error', __('This tour package is no longer available.'));
        }

        $this->assertPackageSchemaReady($request);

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
            'room_selections' => 'nullable|array',
            'room_selections.*.room_type_id' => 'nullable|integer|exists:room_types,id',
            'room_selections.*.room_count' => 'nullable|integer|min:1|max:20',
            'room_selections.*.adults' => 'nullable|integer|min:0|max:50',
            'room_selections.*.children' => 'nullable|integer|min:0|max:50',
            'tier' => ['nullable', 'string', Rule::in($allowedTiers)],
            'pickup_location' => ['nullable', 'string', 'max:255', Rule::in($allowedPickups)],
            'selected_extras_qty' => 'nullable|array',
            'selected_extras_qty.*' => 'nullable|integer|min:0|max:50',
            'selected_extras' => 'nullable|array',
            'arrival_accommodation' => 'nullable|boolean',
            'arrival_date' => 'nullable|date',
            'arrival_nights' => 'nullable|integer|min:0|max:14',
            'airport_transfer' => 'nullable|boolean',

            // ---- Pickup & Meeting Point fields ----
            'pickup_type' => ['nullable', 'string', 'max:50', Rule::in([
                'hotel_pickup', 'airport_pickup', 'twina_office',
                'designated_meeting_point', 'custom_location', 'own_transport',
            ])],
            'pickup_hotel_name' => 'nullable|string|max:255',
            'pickup_hotel_address' => 'nullable|string|max:1000',
            'pickup_hotel_google_maps_url' => 'nullable|string|max:1000',
            'pickup_airport_name' => 'nullable|string|max:255',
            'pickup_flight_number' => 'nullable|string|max:50',
            'pickup_flight_arrival_date' => 'nullable|date',
            'pickup_flight_arrival_time' => 'nullable|string|max:50',
            'pickup_flight_transfer_type' => 'nullable|string|max:50',
            'pickup_other_name' => 'nullable|string|max:255',
            'pickup_other_address' => 'nullable|string|max:1000',
            'pickup_other_coordinates' => 'nullable|string|max:100',
            'pickup_other_google_maps_url' => 'nullable|string|max:1000',
            'dropoff_type' => 'nullable|string|max:50',
            'dropoff_location_name' => 'nullable|string|max:255',
            'dropoff_address' => 'nullable|string|max:1000',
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
        $booking->pickup_location = $validated['pickup_location'] ?? ($validated['pickup_type'] ?? $defaultPickup);

        // ---- Save booking-specific pickup & drop-off details ----
        $booking->pickup_type = $validated['pickup_type'] ?? 'hotel_pickup';

        // Hotel pickup
        $booking->pickup_hotel_name = $validated['pickup_hotel_name'] ?? null;
        $booking->pickup_hotel_address = $validated['pickup_hotel_address'] ?? null;
        $booking->pickup_hotel_google_maps_url = $validated['pickup_hotel_google_maps_url'] ?? null;

        // Airport pickup
        $booking->pickup_airport_name = $validated['pickup_airport_name'] ?? null;
        $booking->pickup_flight_number = $validated['pickup_flight_number'] ?? null;
        $booking->pickup_flight_arrival_date = $validated['pickup_flight_arrival_date'] ?? null;
        $booking->pickup_flight_arrival_time = $validated['pickup_flight_arrival_time'] ?? null;
        $booking->pickup_flight_transfer_type = $validated['pickup_flight_transfer_type'] ?? null;

        // Custom / other location
        $booking->pickup_other_name = $validated['pickup_other_name'] ?? null;
        $booking->pickup_other_address = $validated['pickup_other_address'] ?? null;
        $booking->pickup_other_coordinates = $validated['pickup_other_coordinates'] ?? null;
        $booking->pickup_other_google_maps_url = $validated['pickup_other_google_maps_url'] ?? null;

        // Drop-off (may differ from pickup)
        $booking->dropoff_type = $validated['dropoff_type'] ?? null;
        $booking->dropoff_location_name = $validated['dropoff_location_name'] ?? null;
        $booking->dropoff_address = $validated['dropoff_address'] ?? null;

        // Default pickup status: unconfirmed until Twina confirms.
        $booking->pickup_status = 'unconfirmed';

        // ---- Calculate pickup fee (never double-charge when included) ----
        // The selected package (which can override the pickup config) is not
        // resolved yet; it is resolved below. Default to no charge until then.
        $pickupFee = 0.00;

        $booking->pickup_fee_charged = $pickupFee;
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
            $pkgQuery = TourPackage::where('id', $packageId)
                ->where($packageColumn, $tour->id)
                ->where('is_published', true)
                ->where('is_active', true);

            $relations = ['itineraryDays.accommodation', 'roomOptions.roomType'];
            if (Schema::hasTable('package_departures')) {
                $relations[] = 'departures';
            }

            $selectedPackage = $pkgQuery->with($relations)->first();

            if (! $selectedPackage) {
                return back()->withInput()->withErrors(['tour_package_id' => __('The selected package is no longer available.')]);
            }
        }

        // ---- Resolve pickup fee based on package/tour config ----
        $pickupConfig = $this->resolvePickupConfig($tour, $selectedPackage);
        $pricingType = $pickupConfig['pickup_pricing_type'] ?? 'included';
        if ($pricingType === 'additional_charge') {
            $pickupFee = (float) ($pickupConfig['pickup_fee'] ?? 0);
        } elseif ($pricingType === 'area_based_free_or_charge') {
            $pickupFee = (float) ($pickupConfig['pickup_fee'] ?? 0);
        }
        // 'included' => $pickupFee stays 0.00

        // 2. Process Fixed Departure Selection & Availability
        $departureId = $request->input('package_departure_id');
        $selectedDeparture = null;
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

        // 3. Process Room Type Selection & Room Supplement.
        //    a) Allocation path: every traveller is assigned to a room.
        //    b) Legacy path: one flat room_type_id supplement per booking.
        $roomTypeId = $request->input('room_type_id');
        $selectedRoomType = null;
        $roomSupplement = 0.00;
        $roomSelectionLines = [];
        $roomAllocationUsed = false;

        if ($selectedPackage && $selectedPackage->roomOptions()->where('is_available', true)->exists()) {
            $submittedSelections = (array) ($validated['room_selections'] ?? []);

            if ($submittedSelections !== []) {
                $roomAllocationUsed = true;
                $availableOptions = $selectedPackage->roomOptions()
                    ->where('is_available', true)
                    ->with('roomType')
                    ->get()
                    ->keyBy('room_type_id');

                $enriched = [];

                foreach ($submittedSelections as $selection) {
                    if (! is_array($selection)) {
                        continue;
                    }

                    $optionRoomTypeId = (int) ($selection['room_type_id'] ?? 0);
                    $option = $availableOptions->get($optionRoomTypeId);

                    if (! $option || (int) ($selection['room_count'] ?? 0) <= 0) {
                        continue;
                    }

                    $enriched[] = [
                        'room_type_id' => $optionRoomTypeId,
                        'room_type_name' => $option->roomType?->name,
                        'room_count' => (int) $selection['room_count'],
                        'adults' => (int) ($selection['adults'] ?? 0),
                        'children' => (int) ($selection['children'] ?? 0),
                        'supplement_price' => (float) $option->supplement_price,
                        'supplement_basis' => $option->supplement_basis,
                        'child_sharing_allowed' => $option->child_sharing_allowed,
                        'child_supplement_price' => (float) $option->child_supplement_price,
                        'max_occupancy' => (int) ($option->max_occupancy ?? $option->roomType?->max_occupants ?? 0),
                    ];
                }

                $roomQuote = $this->pricing->quoteRooms(
                    $enriched,
                    $adults,
                    $children,
                    $selectedPackage->child_room_sharing_rule,
                );

                if ($roomQuote['errors'] !== []) {
                    return back()->withInput()->withErrors($roomQuote['errors']);
                }

                $roomSupplement = (float) $roomQuote['total'];
                $roomSelectionLines = $roomQuote['lines'];
            }
        }

        if (! $roomAllocationUsed && $roomTypeId) {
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
        if ($roomAllocationUsed) {
            $booking->room_type_name = implode(', ', array_map(
                fn (array $line) => $line['room_count'].'x '.$line['room_type_name'],
                $roomSelectionLines,
            ));
        }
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

        $extrasQtyMap = (array) $request->input('selected_extras_qty', []);
        $extrasList = (array) $request->input('selected_extras', []);

        // A day trip is only identified when the dedicated day-trip fields are
        // present (see create()). Historical multi-day tours must never fall
        // into the day-trip pricing path.
        $isDayTrip = ($tour->tour_type_enum ?? null) === 'day_trip'
            && (int) ($tour->duration_days ?? 0) === 1
            && in_array($tour->duration_type ?? null, ['half_day', 'full_day'], true);
        $selectedExtras = [];
        $extrasTotal = 0.00;

        if ($isDayTrip) {
            // Day trips are priced by the dedicated day-trip engine (price
            // tiers, per-person/group mode, TourExtra add-ons) so the stored
            // booking always matches the public quote widget exactly.
            $dayTripExtraItems = [];
            foreach ($extrasQtyMap as $id => $qty) {
                if ((int) $qty <= 0) {
                    continue;
                }
                if (preg_match('/^extra_(\d+)$/', (string) $id, $m)) {
                    $dayTripExtraItems[] = ['id' => (int) $m[1], 'qty' => (int) $qty];
                }
            }

            $dayTripQuote = $this->pricing->quoteDayTrip($tour, $adults, $children, 0, $dayTripExtraItems);

            if (($tour->pricing_mode ?? null) === 'group' && ! empty($tour->group_price)) {
                $booking->adult_subtotal = Currency::convert((float) $dayTripQuote['subtotal'], $booking->currency);
                $booking->child_subtotal = 0;
                $booking->group_discount_percentage = 0;
                $booking->group_discount_amount = 0;
            } else {
                // The stored adult subtotal keeps the original per-person rate;
                // the tier discount is recorded separately so the summary shows
                // exactly one discount application.
                $booking->adult_subtotal = Currency::convert(
                    round((float) $dayTripQuote['original_adult_price'] * $adults, 2),
                    $booking->currency,
                );
                $booking->child_subtotal = Currency::convert(
                    round((float) $dayTripQuote['child_price'] * $children, 2),
                    $booking->currency,
                );
                $booking->group_discount_percentage = (float) $dayTripQuote['discount_percent'];
                $booking->group_discount_amount = Currency::convert(
                    round(max(0, ((float) $dayTripQuote['original_adult_price'] - (float) $dayTripQuote['discounted_adult_price']) * $adults), 2),
                    $booking->currency,
                );
            }

            foreach ($dayTripQuote['extras'] as $line) {
                $itemTotal = Currency::convert((float) $line['line_total'], $booking->currency);
                $extrasTotal += $itemTotal;

                $selectedExtras[] = [
                    'id' => 'extra_'.$line['id'],
                    'name' => $line['name'],
                    'price' => Currency::convert((float) $line['price'], $booking->currency),
                    'child_price' => Currency::convert((float) $line['child_price'], $booking->currency),
                    'price_type' => $line['price_type'],
                    'quantity' => $line['quantity'],
                    'adult_units' => $line['adult_units'],
                    'child_units' => $line['child_units'],
                    'description' => $line['description'],
                    'item_total' => $itemTotal,
                ];
            }

            $extrasTotal = round($extrasTotal, 2);

            $dayTripChildPaying = ((float) $dayTripQuote['child_price']) > 0;
            $pricingSnapshot = [
                'adult_unit_price' => (($tour->pricing_mode ?? null) === 'group' && ! empty($tour->group_price))
                    ? (float) $tour->group_price
                    : (float) $dayTripQuote['original_adult_price'],
                'adult_count' => $adults,
                'children' => array_fill(0, $children, [
                    'age' => null,
                    'price' => (float) $dayTripQuote['child_price'],
                    'paying' => $dayTripChildPaying,
                ]),
                'paying_children' => $dayTripChildPaying ? $children : 0,
                'free_children' => $dayTripChildPaying ? 0 : $children,
                'paying_travelers' => $adults + ($dayTripChildPaying ? $children : 0),
                'group_discount_enabled' => (float) $dayTripQuote['discount_percent'] > 0,
                'group_discount_combines_children' => false,
            ];
        } else {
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

            $pricingSnapshot = [
                'adult_unit_price' => (float) $travellerPricing['adult_unit_price'],
                'adult_count' => (int) $travellerPricing['adult_count'],
                'children' => $travellerPricing['children'],
                'paying_children' => (int) $travellerPricing['paying_children'],
                'free_children' => (int) $travellerPricing['free_children'],
                'paying_travelers' => (int) $travellerPricing['paying_travelers'],
                'group_discount_enabled' => (bool) $travellerPricing['group_discount_enabled'],
                'group_discount_combines_children' => (bool) $travellerPricing['group_discount_combines_children'],
            ];

            // Process selected optional extras (Supports Qty Map & List). The
            // central pricing service applies the configured adult/child unit
            // prices; the browser never supplies a price or a line total.
            $tourExtras = array_values((array) ($tour->extras ?? []));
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
        }

        $booking->selected_extras = $selectedExtras;
        $booking->extras_total = $extrasTotal;

        // Airport transfer: priced only when the package offers it as an
        // optional add-on; included transfers cost nothing extra.
        $transferQuote = $this->pricing->quoteTransfer(
            $selectedPackage,
            (bool) $request->boolean('airport_transfer'),
            $totalGuests,
        );

        if ($transferQuote['errors'] !== []) {
            return back()->withInput()->withErrors($transferQuote['errors']);
        }

        $transferAmount = Currency::convert((float) $transferQuote['amount'], $booking->currency);
        $booking->airport_transfer_label = $transferQuote['requested'] || $transferQuote['included']
            ? $transferQuote['label']
            : null;
        $booking->airport_transfer_amount = $transferAmount;

        // Pre-tour arrival nights. Arriving on the tour's Day 1 is always
        // supported (nights = 0, no charge). Nights are derived from the
        // travel date, so an early arrival never forces a "Day 0".
        $arrivalNights = max(0, (int) ($validated['arrival_nights'] ?? 0));
        $arrivalDateRaw = $validated['arrival_date'] ?? null;
        $arrivalDate = $arrivalDateRaw ? \Illuminate\Support\Carbon::parse($arrivalDateRaw)->startOfDay() : null;
        $travelDate = $booking->travel_date;

        if ($arrivalDate) {
            if ($travelDate && $arrivalDate->gt($travelDate)) {
                return back()->withInput()->withErrors([
                    'arrival_date' => __('The arrival date cannot be after the tour start date.'),
                ]);
            }

            if ($travelDate) {
                // Carbon's diff methods are signed; arriving earlier yields a
                // negative travel-date-to-arrival diff, so compute it the
                // other way round to always get a positive night count.
                $arrivalNights = max(0, (int) $arrivalDate->diffInDays($travelDate->copy()->startOfDay()));
            }
        }

        // Legacy compatibility: the historical single-night checkbox.
        if ($arrivalNights === 0 && $arrivalDate === null && $request->boolean('arrival_accommodation')) {
            $arrivalNights = 1;
        }

        $roomCountForArrival = $roomAllocationUsed
            ? max(1, (int) collect($roomSelectionLines)->sum('room_count'))
            : 1;

        $arrivalQuote = $this->pricing->quoteArrivalAccommodation(
            $selectedPackage,
            $arrivalNights,
            $totalGuests,
            $roomCountForArrival,
        );

        if ($arrivalQuote['errors'] !== []) {
            return back()->withInput()->withErrors($arrivalQuote['errors']);
        }

        $arrivalAccommodationAmount = Currency::convert((float) $arrivalQuote['amount'], $booking->currency);
        $booking->arrival_date = $arrivalDate?->toDateString();
        $booking->arrival_nights = (int) $arrivalQuote['nights'];
        $booking->arrival_accommodation_label = $arrivalQuote['amount'] > 0 ? $arrivalQuote['label'] : null;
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

        $convertedRoomLines = array_map(function (array $line) use ($booking) {
            return [
                'room_type_id' => $line['room_type_id'],
                'room_type_name' => $line['room_type_name'],
                'room_count' => $line['room_count'],
                'adults' => $line['adults'],
                'children' => $line['children'],
                'supplement_basis' => $line['supplement_basis'],
                'supplement_total' => Currency::convert((float) $line['supplement_total'], $booking->currency),
            ];
        }, $roomSelectionLines);
        $booking->room_selections = $convertedRoomLines !== [] ? $convertedRoomLines : null;

        $totalPrice = round($travelerTotal + $roomSupplementCharged + $extrasTotal + $arrivalAccommodationAmount + $transferAmount + $pickupFee, 2);
        $booking->total_price = $totalPrice;

        $booking->pricing_breakdown = [
            'currency' => $booking->currency,
            'adult_unit_price' => Currency::convert((float) $pricingSnapshot['adult_unit_price'], $booking->currency),
            'adult_count' => (int) $pricingSnapshot['adult_count'],
            'adult_subtotal' => (float) $booking->adult_subtotal,
            'children' => array_map(function (array $line) use ($booking) {
                return [
                    'age' => $line['age'],
                    'price' => Currency::convert((float) $line['price'], $booking->currency),
                    'paying' => (bool) $line['paying'],
                ];
            }, $pricingSnapshot['children']),
            'child_subtotal' => (float) $booking->child_subtotal,
            'paying_children' => (int) $pricingSnapshot['paying_children'],
            'free_children' => (int) $pricingSnapshot['free_children'],
            'paying_travelers' => (int) $pricingSnapshot['paying_travelers'],
            'group_discount_enabled' => (bool) $pricingSnapshot['group_discount_enabled'],
            'group_discount_percentage' => (float) $booking->group_discount_percentage,
            'group_discount_amount' => (float) $booking->group_discount_amount,
            'group_discount_combines_children' => (bool) $pricingSnapshot['group_discount_combines_children'],
            'traveler_total' => $travelerTotal,
            'room_supplement' => $roomSupplementCharged,
            'room_selections' => $convertedRoomLines,
            'extras_total' => $extrasTotal,
            'arrival_accommodation' => $arrivalAccommodationAmount,
            'arrival_nights' => (int) $arrivalQuote['nights'],
            'arrival_date' => $booking->arrival_date,
            'airport_transfer' => $transferAmount,
            'airport_transfer_label' => $booking->airport_transfer_label,
            'pickup_fee' => $pickupFee,
            'pickup_pricing_type' => $pricingType,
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

        $this->assertBookingSchemaReady($booking, $selectedDeparture !== null);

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
            if (str_starts_with($exception->getMessage(), 'insufficient_capacity:')) {
                return back()->withInput()->withErrors([
                    'package_departure_id' => __('Only :remaining seat(s) remain on this departure.', [
                        'remaining' => (int) substr($exception->getMessage(), strlen('insufficient_capacity:')),
                    ]),
                ]);
            }

            if ($exception->getMessage() === 'departure_inactive') {
                return back()->withInput()->withErrors([
                    'package_departure_id' => __('The selected departure is no longer available.'),
                ]);
            }

            Log::error('Customer booking save failed.', ['exception' => $exception]);
            throw $exception;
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

    private function assertPackageSchemaReady(?Request $request = null): void
    {
        $requiredTables = [
            'tour_packages',
            'package_itinerary_days',
            'package_room_options',
            'accommodations',
            'room_types',
        ];
        if ($request?->filled('package_departure_id')) {
            $requiredTables[] = 'package_departures';
        }

        $missingTables = array_values(array_filter(
            $requiredTables,
            fn ($table) => ! Schema::hasTable($table)
        ));
        $missingColumns = [];

        if (Schema::hasTable('tour_packages')) {
            $existingColumns = array_flip(Schema::getColumnListing('tour_packages'));
            $missingColumns = array_values(array_diff(
                ['is_published', 'is_active'],
                array_keys($existingColumns)
            ));
        }

        if ($missingTables !== [] || $missingColumns !== []) {
            Log::error('Customer booking blocked because required package schema is missing.', [
                'tables' => $missingTables,
                'columns' => $missingColumns,
            ]);
            abort(503, 'Booking is temporarily unavailable because required system updates are incomplete. Please try again later.');
        }
    }

    private function assertBookingSchemaReady(Booking $booking, bool $hasDeparture): void
    {
        if (! Schema::hasTable('bookings')) {
            $missingColumns = ['bookings'];
        } else {
            $requiredColumns = array_keys($booking->getAttributes());
            $requiredColumns[] = 'created_at';
            $requiredColumns[] = 'updated_at';
            if ($hasDeparture) {
                $requiredColumns[] = 'package_departure_id';
                $requiredColumns[] = 'end_date';
            }

            $existingColumns = array_flip(Schema::getColumnListing('bookings'));
            $missingColumns = array_values(array_diff(
                array_unique($requiredColumns),
                array_keys($existingColumns)
            ));
        }

        if ($missingColumns !== []) {
            Log::error('Customer booking blocked because required booking columns are missing.', [
                'columns' => $missingColumns,
            ]);
            abort(503, 'Booking is temporarily unavailable because required system updates are incomplete. Please try again later.');
        }
    }

    /**
     * Resolve the pickup configuration shown to customers on the booking form.
     * Package-level settings override tour-level settings; tour is the fallback.
     * Never invents prices — returns only what the administrator configured.
     *
     * @return array<string, mixed>
     */
    private function resolvePickupConfig($tour, ?object $package = null): array
    {
        $source = $package ?? $tour;

        $options = is_array($source->pickup_options ?? null)
            ? array_values(array_filter($source->pickup_options, fn ($v) => in_array($v, [
                'hotel_pickup', 'airport_pickup', 'twina_office',
                'designated_meeting_point', 'custom_location', 'own_transport',
            ], true)))
            : [];

        if ($options === []) {
            $options = ['hotel_pickup', 'airport_pickup'];
        }

        return [
            'options' => $options,
            'default_meeting_point_name' => $source->default_meeting_point_name ?? null,
            'meeting_point_address' => $source->meeting_point_address ?? null,
            'meeting_point_latitude' => $source->meeting_point_latitude ?? null,
            'meeting_point_longitude' => $source->meeting_point_longitude ?? null,
            'meeting_point_google_maps_url' => $source->meeting_point_google_maps_url ?? null,
            'pickup_pricing_type' => $source->pickup_pricing_type ?? 'included',
            'pickup_fee' => (float) ($source->pickup_fee ?? 0),
            'pickup_area_name' => $source->pickup_area_name ?? null,
            'pickup_time_info' => $source->pickup_time_info ?? null,
            'dropoff_arrangements' => $source->dropoff_arrangements ?? null,
            'pickup_instructions' => $source->pickup_instructions ?? null,
        ];
    }
}
