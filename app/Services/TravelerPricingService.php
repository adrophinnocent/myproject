<?php

namespace App\Services;

use App\Helpers\Currency;
use App\Models\Setting;
use App\Models\TourPackage;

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

    public function childPricingEnabled(?object $package = null): bool
    {
        if ($package && isset($package->child_pricing_enabled) && $package->child_pricing_enabled !== null) {
            return (bool) $package->child_pricing_enabled;
        }

        if ($package && ((is_array($package->child_age_brackets ?? null) && $package->child_age_brackets !== []) || filled($package->child_price ?? null))) {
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
    public function childAgeBrackets(?object $package = null): array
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
    public function quote(?object $package, float $adultPrice, int $adults, array $childAges): array
    {
        $adults = max(1, $adults);
        $adultPrice = max(0, round($adultPrice, 2));
        $childAges = array_values(array_map(
            static fn ($age) => is_numeric($age) ? (int) $age : null,
            $childAges,
        ));

        $childPricingEnabled = $this->childPricingEnabled($package);
        $brackets = $this->childAgeBrackets($package);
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
    public function frontendConfig(?object $package, string $currency, float $adultDisplayPrice): array
    {
        $brackets = $this->childAgeBrackets($package);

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
                'enabled' => $this->childPricingEnabled($package),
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
