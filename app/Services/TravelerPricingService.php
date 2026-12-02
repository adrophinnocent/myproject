<?php

namespace App\Services;

use App\Helpers\Currency;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourExtra;
use App\Models\TourPriceTier;

/**
 * Single source of truth for traveller pricing.
 *
 * Calculation order is deliberate and must not be changed in a controller or
 * in JavaScript:
 *   1. Adult subtotal = adult unit price x adults.
 *   2. Each child is priced from the package's configured age bracket.
 *   3. Paying travellers = adults + children whose bracket price is greater
 *      than zero (free infants therefore never increase group eligibility).
 *   4. Group discount is applied once to the adult subtotal, plus the paid
 *      child subtotal only when the administrator explicitly opted in.
 *   5. Room supplements and optional extras are added afterwards and are
 *      never discounted by the group rule.
 *
 * Public prices are stored in USD. Display conversion happens after this
 * calculation so the public page, checkout, database and emails agree.
 */
class TravelerPricingService
{
    public const DEFAULT_GROUP_TIERS = [
        ['min_travelers' => 1, 'max_travelers' => 1, 'discount_percent' => 0],
        ['min_travelers' => 2, 'max_travelers' => 2, 'discount_percent' => 5],
        ['min_travelers' => 3, 'max_travelers' => 4, 'discount_percent' => 7],
        ['min_travelers' => 5, 'max_travelers' => 6, 'discount_percent' => 10],
        ['min_travelers' => 7, 'max_travelers' => 9, 'discount_percent' => 12],
        ['min_travelers' => 10, 'max_travelers' => null, 'discount_percent' => 15],
    ];

    /**
     * @return array<int, array{min_travelers: int, max_travelers: ?int, discount_percent: float}>
     */
    public function groupTiersFor(?object $package = null): array
    {
        $candidates = null;

        if ($package && is_array($package->group_discount_tiers ?? null) && $package->group_discount_tiers !== []) {
            $candidates = $package->group_discount_tiers;
        }

        if ($candidates === null) {
            $global = Setting::get('group_discount_tiers');

            if (is_string($global) && trim($global) !== '') {
                $decoded = json_decode($global, true);
                $candidates = is_array($decoded) ? $decoded : null;
            } elseif (is_array($global)) {
                $candidates = $global;
            }
        }

        $normalized = $this->normalizeGroupTiers($candidates);

        return $normalized !== [] ? $normalized : $this->normalizeGroupTiers(self::DEFAULT_GROUP_TIERS);
    }

    public function groupDiscountEnabled(?object $package = null): bool
    {
        if ($package && isset($package->group_discount_enabled) && $package->group_discount_enabled !== null) {
            return (bool) $package->group_discount_enabled;
        }

        return $this->settingBoolean('group_discount_enabled', true);
    }

    public function groupDiscountCombinesChildren(?object $package = null): bool
    {
        if ($package && isset($package->group_discount_combines) && $package->group_discount_combines !== null) {
            return (bool) $package->group_discount_combines;
        }

        return $this->settingBoolean('group_discount_combines_children', false);
    }

    public function childPricingEnabled(?object $package = null, ?object $tour = null): bool
    {
        if ($package && isset($package->child_pricing_enabled) && $package->child_pricing_enabled !== null) {
            return (bool) $package->child_pricing_enabled;
        }

        if ($package && ((is_array($package->child_age_brackets ?? null) && $package->child_age_brackets !== []) || filled($package->child_price ?? null))) {
            return true;
        }

        // Tour-level brackets apply only when no accommodation package has
        // been selected. A package with no explicit configuration keeps the
        // historical global behaviour so legacy package prices do not change.
        if (! $package && $tour && ((is_array($tour->child_age_brackets ?? null) && $tour->child_age_brackets !== []) || filled($tour->child_price ?? null))) {
            return true;
        }

        return $this->settingBoolean('child_pricing_enabled', false);
    }

    /**
     * Child brackets in USD. A package/model's explicit brackets win. If none are
     * stored but a legacy child_price exists, that explicitly configured price
     * is used as a single bracket; otherwise global settings or global fallback apply.
     *
     * @return array<int, array{min_age: int, max_age: int, pricing_type: string, value: float}>
     */
    public function childAgeBrackets(?object $package = null, ?object $tour = null): array
    {
        $candidates = null;

        if ($package && is_array($package->child_age_brackets ?? null) && $package->child_age_brackets !== []) {
            $candidates = $package->child_age_brackets;
        } elseif ($package && filled($package->child_price ?? null)) {
            $min = isset($package->child_age_min) && $package->child_age_min !== null ? (int) $package->child_age_min : 0;
            $max = isset($package->child_age_max) && $package->child_age_max !== null ? (int) $package->child_age_max : 12;

            $candidates = [[
                'min_age' => $min,
                'max_age' => max($min, $max),
                'pricing_type' => 'fixed',
                'value' => (float) $package->child_price,
            ]];
        } elseif (! $package && $tour && is_array($tour->child_age_brackets ?? null) && $tour->child_age_brackets !== []) {
            $candidates = $tour->child_age_brackets;
        } elseif (! $package && $tour && filled($tour->child_price ?? null)) {
            $candidates = [[
                'min_age' => 0,
                'max_age' => 12,
                'pricing_type' => 'fixed',
                'value' => (float) $tour->child_price,
            ]];
        }

        if ($candidates === null) {
            $global = Setting::get('child_age_brackets');

            if (is_string($global) && trim($global) !== '') {
                $decoded = json_decode($global, true);
                $candidates = is_array($decoded) ? $decoded : null;
            } elseif (is_array($global)) {
                $candidates = $global;
            }
        }

        return $this->normalizeChildBrackets($candidates);
    }

    /**
     * Calculate the complete traveller portion in the source (USD) currency.
     *
     * @param  array<int, int|string|null>  $childAges
     * @return array<string, mixed>
     */
    public function quote(?object $package, float $adultPrice, int $adults, array $childAges, ?object $tour = null): array
    {
        $adults = max(1, $adults);
        $adultPrice = max(0, round($adultPrice, 2));
        $childAges = array_values(array_map(
            static fn ($age) => is_numeric($age) ? (int) $age : null,
            $childAges,
        ));

        $childPricingEnabled = $this->childPricingEnabled($package, $tour);
        $brackets = $this->childAgeBrackets($package, $tour);
        $children = [];
        $errors = [];
        $childSubtotal = 0.0;
        $payingChildren = 0;

        if ($childAges !== [] && (! $childPricingEnabled || $brackets === [])) {
            $errors['child_pricing'] = __('Child pricing has not been configured for this package. Please contact the administrator before booking.');
        }

        foreach ($childAges as $index => $age) {
            if (! $childPricingEnabled || $brackets === []) {
                $children[] = [
                    'age' => $age,
                    'price' => 0.0,
                    'paying' => false,
                    'configured' => false,
                ];

                continue;
            }

            if ($age === null) {
                $errors['children_ages.'.$index] = __('Select an age for each child.');
                $children[] = [
                    'age' => null,
                    'price' => 0.0,
                    'paying' => false,
                    'configured' => false,
                ];

                continue;
            }

            $bracket = $this->bracketForAge($brackets, $age);

            if (! $bracket) {
                $errors['children_ages.'.$index] = __('No child price is configured for age :age. Please contact the administrator.', ['age' => $age]);
                $children[] = [
                    'age' => $age,
                    'price' => 0.0,
                    'paying' => false,
                    'configured' => false,
                ];

                continue;
            }

            $price = $this->priceForBracket($adultPrice, $bracket);
            $paying = $price > 0;
            $childSubtotal += $price;

            if ($paying) {
                $payingChildren++;
            }

            $children[] = [
                'age' => $age,
                'price' => $price,
                'paying' => $paying,
                'configured' => true,
                'bracket' => $bracket,
            ];
        }

        $childSubtotal = round($childSubtotal, 2);
        $adultSubtotal = round($adultPrice * $adults, 2);
        $payingTravelers = $adults + $payingChildren;
        $groupEnabled = $this->groupDiscountEnabled($package);
        $groupTiers = $this->groupTiersFor($package);
        $combinesChildren = $this->groupDiscountCombinesChildren($package);
        $tier = $groupEnabled ? $this->tierForTravelers($groupTiers, $payingTravelers) : null;
        $groupPercent = $tier ? (float) $tier['discount_percent'] : 0.0;
        $groupBase = round($adultSubtotal + ($combinesChildren ? $childSubtotal : 0), 2);
        $groupAmount = round($groupBase * $groupPercent / 100, 2);
        $totalBeforeDiscount = round($adultSubtotal + $childSubtotal, 2);
        $travelerTotal = max(0, round($totalBeforeDiscount - $groupAmount, 2));

        return [
            'adult_unit_price' => $adultPrice,
            'adult_count' => $adults,
            'adult_subtotal' => $adultSubtotal,
            'children' => $children,
            'child_subtotal' => $childSubtotal,
            'paying_children' => $payingChildren,
            'free_children' => count($children) - $payingChildren,
            'child_pricing_enabled' => $childPricingEnabled,
            'child_pricing_configured' => $brackets !== [],
            'child_age_brackets' => $brackets,
            'paying_travelers' => $payingTravelers,
            'group_discount_enabled' => $groupEnabled,
            'group_discount_tiers' => $groupTiers,
            'group_discount_combines_children' => $combinesChildren,
            'group_discount_percentage' => $groupPercent,
            'group_discount_base' => $groupBase,
            'group_discount_amount' => $groupAmount,
            'total_before_discount' => $totalBeforeDiscount,
            'traveler_total' => $travelerTotal,
            'errors' => $errors,
        ];
    }

    /**
     * Convert the trusted server configuration into the shapes consumed by
     * the public Alpine calculator. Percentages stay as percentages and fixed
     * amounts are converted to the visitor's display currency.
     *
     * @return array<string, mixed>
     */
    public function frontendConfig(?object $package, string $currency, float $adultDisplayPrice, ?object $tour = null): array
    {
        $brackets = $this->childAgeBrackets($package, $tour);

        return [
            'group_discount' => [
                'enabled' => $this->groupDiscountEnabled($package),
                'combines' => $this->groupDiscountCombinesChildren($package),
                'tiers' => array_map(fn (array $tier) => [
                    'min_travelers' => (int) $tier['min_travelers'],
                    'max_travelers' => $tier['max_travelers'] !== null ? (int) $tier['max_travelers'] : null,
                    'discount_percent' => (float) $tier['discount_percent'],
                ], $this->groupTiersFor($package)),
            ],
            'child_pricing' => [
                'enabled' => $this->childPricingEnabled($package, $tour),
                'configured' => $brackets !== [],
                'brackets' => array_map(function (array $bracket) use ($currency) {
                    $isPercentage = $bracket['pricing_type'] === 'percentage';

                    return [
                        'min_age' => (int) $bracket['min_age'],
                        'max_age' => (int) $bracket['max_age'],
                        'pricing_type' => $bracket['pricing_type'],
                        'value' => $isPercentage
                            ? (float) $bracket['value']
                            : Currency::convert((float) $bracket['value'], $currency),
                    ];
                }, $brackets),
            ],
            'adult_display_price' => $adultDisplayPrice,
        ];
    }

    /**
     * Price optional extras for a normal tour/package booking.
     *
     * Quantities are the number of traveller units selected in Step 1. Adults
     * are allocated first and any remaining units are child units, so legacy
     * extras (child mode inherit/full) keep charging the same unit price for
     * every traveller. Per-group/per-booking extras are never multiplied.
     *
     * @param  array<int, array<string, mixed>>  $definitions
     * @param  array<string|int, int|string>  $quantities
     * @return array{lines: array<int, array<string, mixed>>, total: float, adult_units: int, child_units: int}
     */
    public function priceExtras(array $definitions, array $quantities, int $adults, int $children): array
    {
        $adults = max(0, $adults);
        $children = max(0, $children);
        $lines = [];
        $total = 0.0;
        $totalAdultUnits = 0;
        $totalChildUnits = 0;

        foreach ($definitions as $extra) {
            if (! is_array($extra)) {
                continue;
            }

            $id = (string) ($extra['id'] ?? '');
            $name = trim((string) ($extra['name'] ?? $extra['title'] ?? ''));

            if ($id === '' && $name === '') {
                continue;
            }

            $qty = (int) ($quantities[$id] ?? $quantities[$name] ?? 0);

            if ($qty <= 0) {
                continue;
            }

            $adultPrice = max(0, round((float) ($extra['price'] ?? 0), 2));
            $priceType = (string) ($extra['price_type'] ?? 'per_person');
            $perGroup = in_array($priceType, ['per_group', 'per_booking'], true);
            $maxQty = (int) ($extra['max_qty'] ?? 10);

            if ($maxQty > 0) {
                $qty = min($qty, $maxQty);
            }

            $adultUnits = 0;
            $childUnits = 0;
            $overflowUnits = 0;
            $childPrice = $this->extraChildUnitPrice($extra);

            if ($perGroup) {
                $qty = 1;
                $lineTotal = $adultPrice;
            } else {
                $adultUnits = min($qty, $adults);
                $remaining = max(0, $qty - $adultUnits);
                $childUnits = min($remaining, $children);
                $overflowUnits = max(0, $remaining - $childUnits);
                $lineTotal = round(
                    (($adultUnits + $overflowUnits) * $adultPrice) + ($childUnits * $childPrice),
                    2,
                );
            }

            $total = round($total + $lineTotal, 2);
            $totalAdultUnits += $adultUnits;
            $totalChildUnits += $childUnits;

            $lines[] = [
                'id' => $id !== '' ? $id : $name,
                'name' => $name !== '' ? $name : $id,
                'description' => trim((string) ($extra['description'] ?? '')),
                'price' => $adultPrice,
                'child_price' => $childPrice,
                'price_type' => $priceType,
                'quantity' => $qty,
                'adult_units' => $adultUnits,
                'child_units' => $childUnits,
                'line_total' => $lineTotal,
            ];
        }

        return [
            'lines' => $lines,
            'total' => $total,
            'adult_units' => $totalAdultUnits,
            'child_units' => $totalChildUnits,
        ];
    }

    /**
     * Price a day trip without changing the historical day-trip calculation.
     * This is the single implementation used by PricingEngine and therefore
     * by the public quote API, admin margin preview and day-trip views.
     *
     * @param  array<int, mixed>  $selectedExtras
     * @return array<string, mixed>
     */
    public function quoteDayTrip(
        Tour $tour,
        int $adults = 1,
        int $children = 0,
        int $infants = 0,
        array $selectedExtras = [],
    ): array {
        $adults = max(1, $adults);
        $children = max(0, $children);
        $infants = max(0, $infants);
        $headcount = $adults + $children;

        // 1. Group Discount Tier Lookup (historical day-trip behaviour).
        $tier = TourPriceTier::where('tour_id', $tour->id)
            ->where('min_people', '<=', $headcount)
            ->where('max_people', '>=', $headcount)
            ->orderByDesc('min_people')
            ->first();

        if (! $tier) {
            $tier = TourPriceTier::where('tour_id', $tour->id)
                ->where('min_people', '<=', $headcount)
                ->orderByDesc('min_people')
                ->first();
        }

        $discountPercent = $tier ? (float) $tier->discount_percent : 0.00;

        // 2. Pricing Mode Check (per_person vs group).
        $adultPrice = (float) ($tour->price ?? 0);
        $childPrice = (float) ($tour->child_price ?? $adultPrice);
        $infantPrice = (float) ($tour->infant_price ?? 0);
        $depositPercent = (float) ($tour->deposit_percent ?: 30);

        if ($tour->pricing_mode === 'group' && ! empty($tour->group_price)) {
            $discountedAdultPrice = (float) $tour->group_price;
            $subtotal = (float) $tour->group_price;
        } else {
            $discountedAdultPrice = round($adultPrice * (1 - ($discountPercent / 100)), 2);
            $subtotal = round(($discountedAdultPrice * $adults) + ($childPrice * $children) + ($infantPrice * $infants), 2);
        }

        // 3. Optional Extras Calculation.
        $quantities = [];
        foreach ($selectedExtras as $extraItem) {
            $extraId = is_array($extraItem) ? ($extraItem['id'] ?? null) : $extraItem;
            $qty = is_array($extraItem) ? max(1, (int) ($extraItem['qty'] ?? 1)) : 1;

            if ($extraId !== null && $extraId !== '') {
                $quantities[(string) $extraId] = $qty;
            }
        }

        $definitions = [];

        if ($quantities !== []) {
            $extraModels = TourExtra::where('tour_id', $tour->id)
                ->whereIn('id', array_keys($quantities))
                ->where('is_active', true)
                ->get();

            foreach ($extraModels as $extraModel) {
                $definitions[] = [
                    'id' => (string) $extraModel->id,
                    'name' => $extraModel->name,
                    'description' => $extraModel->description,
                    'price' => (float) $extraModel->price,
                    'price_type' => $extraModel->price_type,
                    'child_pricing_mode' => $extraModel->child_pricing_mode,
                    'child_price' => $extraModel->child_price,
                    'max_qty' => $extraModel->max_qty,
                ];
            }
        }

        $extras = $this->priceExtras($definitions, $quantities, $adults, $children);

        $total = round($subtotal + $extras['total'], 2);
        $depositDue = round(($total * $depositPercent) / 100, 2);
        $balance = round(max(0, $total - $depositDue), 2);

        return [
            'adults' => $adults,
            'children' => $children,
            'infants' => $infants,
            'headcount' => $headcount,
            'original_adult_price' => $adultPrice,
            'discount_percent' => $discountPercent,
            'discounted_adult_price' => $discountedAdultPrice,
            'child_price' => $childPrice,
            'infant_price' => $infantPrice,
            'subtotal' => $subtotal,
            'extras' => $extras['lines'],
            'extras_total' => $extras['total'],
            'total' => $total,
            'deposit_percent' => $depositPercent,
            'deposit_due' => $depositDue,
            'balance' => $balance,
            'currency' => $tour->currency ?: 'USD',
        ];
    }

    /**
     * Convert an extra's child configuration into a child unit price. The
     * default (inherit/full) is deliberately the adult price so existing
     * extras keep their historical totals.
     *
     * @param  array<string, mixed>  $extra
     */
    public function extraChildUnitPrice(array $extra): float
    {
        $adult = max(0, (float) ($extra['price'] ?? 0));
        $mode = strtolower((string) ($extra['child_pricing_mode'] ?? 'inherit'));

        return match ($mode) {
            'free' => 0.0,
            'fixed' => max(0, round((float) ($extra['child_price'] ?? 0), 2)),
            'percentage' => max(0, round($adult * (min(100, max(0, (float) ($extra['child_price'] ?? 0))) / 100), 2)),
            default => $adult,
        };
    }

    /**
     * Price the guest's room allocation for an accommodation package.
     *
     * Each line is trusted server configuration enriched by the caller:
     * room_type_id, room_type_name, room_count, adults, children,
     * supplement_price, supplement_basis, child_sharing_allowed,
     * child_supplement_price, max_occupancy.
     *
     * Allocation is required to cover every traveller when the package
     * defines room options: the room step is part of the product, not an
     * optional preference. The legacy single room_type_id path stays flat
     * (per_booking) so historical bookings are unchanged.
     *
     * @param  array<int, array<string, mixed>>  $selections
     * @return array{lines: array<int, array<string, mixed>>, total: float, allocated_adults: int, allocated_children: int, errors: array<string, string>}
     */
    public function quoteRooms(array $selections, int $adults, int $children, ?string $childRoomSharingRule = null): array
    {
        $adults = max(0, $adults);
        $children = max(0, $children);
        $lines = [];
        $total = 0.0;
        $allocatedAdults = 0;
        $allocatedChildren = 0;
        $errors = [];

        foreach ($selections as $selection) {
            if (! is_array($selection)) {
                continue;
            }

            $roomTypeId = (int) ($selection['room_type_id'] ?? 0);
            $roomCount = max(0, (int) ($selection['room_count'] ?? 0));
            $lineAdults = max(0, (int) ($selection['adults'] ?? 0));
            $lineChildren = max(0, (int) ($selection['children'] ?? 0));

            if ($roomTypeId <= 0 || $roomCount <= 0) {
                continue;
            }

            if ($lineAdults + $lineChildren <= 0) {
                $errors['room_selections.'.$roomTypeId] = __('Allocate at least one traveller to each selected room type.');
                continue;
            }

            $supplement = max(0, round((float) ($selection['supplement_price'] ?? 0), 2));
            $basis = in_array((string) ($selection['supplement_basis'] ?? 'per_person'), ['per_person', 'per_room', 'per_booking'], true)
                ? (string) $selection['supplement_basis']
                : 'per_person';
            $childSupplement = max(0, round((float) ($selection['child_supplement_price'] ?? 0), 2));
            $childSharing = $selection['child_sharing_allowed'] ?? null;
            $maxOccupancy = isset($selection['max_occupancy']) && is_numeric($selection['max_occupancy'])
                ? (int) $selection['max_occupancy']
                : null;

            if ($lineChildren > 0 && $childSharing === false) {
                $errors['room_selections.'.$roomTypeId] = __('Children cannot stay in this room type. Allocate them to another room.');
                continue;
            }

            if ($lineChildren > 0 && $childSharing === null && $childRoomSharingRule === 'separate_room') {
                $errors['room_selections.'.$roomTypeId] = __('Children require their own room for this package. Allocate them without adults.');
                continue;
            }

            if ($maxOccupancy !== null && $maxOccupancy > 0 && ($lineAdults + $lineChildren) > ($maxOccupancy * $roomCount)) {
                $errors['room_selections.'.$roomTypeId] = __(
                    'This room type accommodates :max guests. Reduce the allocation or add more rooms.',
                    ['max' => $maxOccupancy * $roomCount],
                );
                continue;
            }

            $lineTotal = match ($basis) {
                'per_room' => round($supplement * $roomCount, 2),
                'per_booking' => round($supplement, 2),
                default => round(($lineAdults * $supplement) + ($lineChildren * $childSupplement), 2),
            };

            $total = round($total + $lineTotal, 2);
            $allocatedAdults += $lineAdults;
            $allocatedChildren += $lineChildren;

            $lines[] = [
                'room_type_id' => $roomTypeId,
                'room_type_name' => trim((string) ($selection['room_type_name'] ?? $roomTypeId)),
                'room_count' => $roomCount,
                'adults' => $lineAdults,
                'children' => $lineChildren,
                'supplement_price' => $supplement,
                'supplement_basis' => $basis,
                'supplement_total' => $lineTotal,
            ];
        }

        if ($allocatedAdults !== $adults) {
            $errors['room_selections'] = __('Allocate every adult traveller to a room. :remaining still need a room.', [
                'remaining' => max(0, $adults - $allocatedAdults),
            ]);
        }

        if ($allocatedChildren !== $children) {
            $errors['room_selections'] = __('Allocate every child traveller to a room. :remaining still need a room.', [
                'remaining' => max(0, $children - $allocatedChildren),
            ]);
        }

        return [
            'lines' => $lines,
            'total' => round($total, 2),
            'allocated_adults' => $allocatedAdults,
            'allocated_children' => $allocatedChildren,
            'errors' => $errors,
        ];
    }

    /**
     * Price the optional airport transfer. Modes mirror the package's
     * transfer_mode: included (free note), optional (chargeable add-on) or
     * not_included (cannot be requested).
     *
     * @return array{label: ?string, mode: ?string, requested: bool, included: bool, unit: string, price: float, amount: float, errors: array<string, string>}
     */
    public function quoteTransfer(?object $package, bool $requested, int $guests): array
    {
        $package ??= new class
        {
            public $transfer_mode = null;

            public $transfer_label = null;

            public $transfer_price = 0;

            public $transfer_price_unit = 'per_group';
        };

        $mode = in_array((string) $package->transfer_mode, ['included', 'optional', 'not_included'], true)
            ? (string) $package->transfer_mode
            : null;
        $label = trim((string) $package->transfer_label) !== '' ? $package->transfer_label : __('Airport transfer');
        $price = max(0, round((float) $package->transfer_price, 2));
        $unit = (string) $package->transfer_price_unit === 'per_person' ? 'per_person' : 'per_group';
        $errors = [];

        if ($mode === null || $mode === 'not_included') {
            if ($requested) {
                $errors['airport_transfer'] = __('Airport transfer is not available for this package.');
            }

            return [
                'label' => $label,
                'mode' => $mode,
                'requested' => false,
                'included' => false,
                'unit' => $unit,
                'price' => $price,
                'amount' => 0.0,
                'errors' => $errors,
            ];
        }

        if ($mode === 'included') {
            return [
                'label' => $label,
                'mode' => $mode,
                'requested' => true,
                'included' => true,
                'unit' => $unit,
                'price' => $price,
                'amount' => 0.0,
                'errors' => $errors,
            ];
        }

        // mode === 'optional'
        if ($requested && $price <= 0) {
            $errors['airport_transfer'] = __('The airport transfer price has not been configured. Please contact the administrator.');
        }

        $amount = $requested && $price > 0
            ? round($unit === 'per_person' ? $price * max(1, $guests) : $price, 2)
            : 0.0;

        return [
            'label' => $label,
            'mode' => $mode,
            'requested' => $requested,
            'included' => false,
            'unit' => $unit,
            'price' => $price,
            'amount' => $amount,
            'errors' => $errors,
        ];
    }

    /**
     * Price pre-tour arrival accommodation nights.
     *
     * Arrival on the tour's Day 1 is always supported: nights = 0 costs
     * nothing. Guests may only book pre-tour nights when the package mode is
     * 'included' (free note) or 'separate' (chargeable). The unit is per
     * night or per stay and the basis per booking (historical flat add), per
     * room or per person - all owner-configurable.
     *
     * @return array{label: ?string, mode: ?string, nights: int, price: float, unit: string, basis: string, amount: float, errors: array<string, string>}
     */
    public function quoteArrivalAccommodation(?object $package, int $nights, int $guests, int $rooms): array
    {
        $package ??= new class
        {
            public $arrival_accommodation_mode = null;

            public $arrival_accommodation_label = null;

            public $arrival_accommodation_price = 0;

            public $arrival_accommodation_price_unit = 'night';

            public $arrival_accommodation_basis = 'per_booking';
        };

        $mode = in_array((string) $package->arrival_accommodation_mode, ['included', 'separate', 'not_included'], true)
            ? (string) $package->arrival_accommodation_mode
            : null;
        $label = trim((string) $package->arrival_accommodation_label) !== ''
            ? $package->arrival_accommodation_label
            : __('Arrival night accommodation');
        $price = max(0, round((float) $package->arrival_accommodation_price, 2));
        $unit = (string) $package->arrival_accommodation_price_unit === 'stay' ? 'stay' : 'night';
        $basis = in_array((string) $package->arrival_accommodation_basis, ['per_booking', 'per_room', 'per_person'], true)
            ? (string) $package->arrival_accommodation_basis
            : 'per_booking';
        $nights = max(0, min(14, $nights));
        $errors = [];

        $sellable = $mode === 'separate' || $mode === 'included';

        if ($nights > 0 && ! $sellable) {
            $errors['arrival_nights'] = __('Pre-tour nights are not available for this package.');
        }

        if ($mode === 'separate' && $nights > 0 && $price <= 0) {
            $errors['arrival_nights'] = __('The pre-tour night price has not been configured. Please contact the administrator.');
        }

        $amount = 0.0;

        if ($mode === 'separate' && $nights > 0 && $price > 0) {
            $base = $unit === 'night' ? $price * $nights : $price;

            $amount = round(match ($basis) {
                'per_person' => $base * max(1, $guests),
                'per_room' => $base * max(1, $rooms),
                default => $base,
            }, 2);
        }

        return [
            'label' => $label,
            'mode' => $mode,
            'nights' => $nights,
            'price' => $price,
            'unit' => $unit,
            'basis' => $basis,
            'amount' => $amount,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<int, array{min_age: int, max_age: int, pricing_type: string, value: float}>  $brackets
     * @return array{min_age: int, max_age: int, pricing_type: string, value: float}|null
     */
    public function bracketForAge(array $brackets, int $age): ?array
    {
        foreach ($brackets as $bracket) {
            if ($age >= $bracket['min_age'] && $age <= $bracket['max_age']) {
                return $bracket;
            }
        }

        return null;
    }

    /**
     * @param  array{min_age: int, max_age: int, pricing_type: string, value: float}  $bracket
     */
    public function priceForBracket(float $adultPrice, array $bracket): float
    {
        $price = $bracket['pricing_type'] === 'percentage'
            ? $adultPrice * ((float) $bracket['value'] / 100)
            : (float) $bracket['value'];

        return round(max(0, $price), 2);
    }

    /**
     * @param  array<int, array{min_travelers: int, max_travelers: ?int, discount_percent: float}>  $tiers
     * @return array{min_travelers: int, max_travelers: ?int, discount_percent: float}|null
     */
    public function tierForTravelers(array $tiers, int $travelers): ?array
    {
        foreach ($tiers as $tier) {
            $max = $tier['max_travelers'];

            if ($travelers >= $tier['min_travelers'] && ($max === null || $travelers <= $max)) {
                return $tier;
            }
        }

        return null;
    }

    /**
     * @return array<int, array{min_travelers: int, max_travelers: ?int, discount_percent: float}>
     */
    public function normalizeGroupTiers(mixed $tiers): array
    {
        if (is_string($tiers)) {
            $decoded = json_decode($tiers, true);
            $tiers = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($tiers)) {
            return [];
        }

        $normalized = [];

        foreach ($tiers as $tier) {
            if (! is_array($tier)) {
                continue;
            }

            $min = $tier['min_travelers'] ?? $tier['min'] ?? null;
            $max = array_key_exists('max_travelers', $tier) ? $tier['max_travelers'] : ($tier['max'] ?? null);
            $percent = $tier['discount_percent'] ?? $tier['percent'] ?? null;

            if (! is_numeric($min) || ! is_numeric($percent) || (int) $min < 1) {
                continue;
            }

            $min = (int) $min;
            $max = ($max === null || $max === '') ? null : (int) $max;

            if ($max !== null && $max < $min) {
                continue;
            }

            $normalized[] = [
                'min_travelers' => $min,
                'max_travelers' => $max,
                'discount_percent' => round(min(100, max(0, (float) $percent)), 2),
            ];
        }

        usort($normalized, static fn (array $a, array $b) => $a['min_travelers'] <=> $b['min_travelers']);

        return $normalized;
    }

    /**
     * @return array<int, array{min_age: int, max_age: int, pricing_type: string, value: float}>
     */
    public function normalizeChildBrackets(mixed $brackets): array
    {
        if (is_string($brackets)) {
            $decoded = json_decode($brackets, true);
            $brackets = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($brackets)) {
            return [];
        }

        $normalized = [];

        foreach ($brackets as $bracket) {
            if (! is_array($bracket)) {
                continue;
            }

            $min = $bracket['min_age'] ?? null;
            $max = $bracket['max_age'] ?? null;
            $type = strtolower((string) ($bracket['pricing_type'] ?? $bracket['type'] ?? 'fixed'));
            $value = $bracket['value'] ?? $bracket['price'] ?? $bracket['percentage'] ?? null;

            if (! is_numeric($min) || ! is_numeric($max) || ! is_numeric($value)) {
                continue;
            }

            $min = (int) $min;
            $max = (int) $max;

            if ($min < 0 || $max < $min || ! in_array($type, ['percentage', 'fixed'], true)) {
                continue;
            }

            $value = (float) $value;

            if ($type === 'percentage') {
                $value = min(100, max(0, $value));
            }

            $normalized[] = [
                'min_age' => $min,
                'max_age' => $max,
                'pricing_type' => $type,
                'value' => round(max(0, $value), 2),
            ];
        }

        usort($normalized, static fn (array $a, array $b) => $a['min_age'] <=> $b['min_age']);

        return $normalized;
    }

    public function groupTierLabel(array $tier): string
    {
        $min = (int) $tier['min_travelers'];
        $max = $tier['max_travelers'];

        if ($max === null) {
            return $min.'+ '.__('travelers');
        }

        if ((int) $max === $min) {
            return $min.' '.__($min === 1 ? 'traveler' : 'travelers');
        }

        return $min.'–'.(int) $max.' '.__('travelers');
    }

    public function childBracketLabel(array $bracket): string
    {
        $min = (int) $bracket['min_age'];
        $max = (int) $bracket['max_age'];

        if ($min === $max) {
            return __('Age :age', ['age' => $min]);
        }

        return __('Ages :min–:max', ['min' => $min, 'max' => $max]);
    }

    private function settingBoolean(string $key, bool $default): bool
    {
        $value = Setting::get($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
