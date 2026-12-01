<?php

namespace App\Services;

use App\Models\Tour;
use App\Models\TourExtra;
use App\Models\TourPriceTier;

class PricingEngine
{
    /**
     * Calculate comprehensive tour price breakdown on server side.
     */
    public function calculate(
        Tour $tour,
        int $adults = 1,
        int $children = 0,
        int $infants = 0,
        array $selectedExtras = [],
        bool $includeAdminMargin = false
    ): array {
        $adults = max(1, $adults);
        $children = max(0, $children);
        $infants = max(0, $infants);
        $headcount = $adults + $children;

        // 1. Group Discount Tier Lookup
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

        // 2. Pricing Mode Check (per_person vs group)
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

        // 3. Optional Extras Calculation
        $extrasTotal = 0.00;
        $processedExtras = [];

        if (! empty($selectedExtras)) {
            foreach ($selectedExtras as $extraItem) {
                $extraId = is_array($extraItem) ? ($extraItem['id'] ?? null) : $extraItem;
                $qty = is_array($extraItem) ? max(1, (int) ($extraItem['qty'] ?? 1)) : 1;

                if ($extraId) {
                    $dbExtra = TourExtra::where('tour_id', $tour->id)
                        ->where('id', $extraId)
                        ->where('is_active', true)
                        ->first();

                    if ($dbExtra) {
                        $qty = min($qty, $dbExtra->max_qty ?: 10);
                        $itemPrice = (float) $dbExtra->price;
                        $lineTotal = ($dbExtra->price_type === 'per_person')
                            ? round($itemPrice * $headcount * $qty, 2)
                            : round($itemPrice * $qty, 2);

                        $extrasTotal += $lineTotal;

                        $processedExtras[] = [
                            'id' => $dbExtra->id,
                            'name' => $dbExtra->name,
                            'price' => $itemPrice,
                            'price_type' => $dbExtra->price_type,
                            'quantity' => $qty,
                            'line_total' => $lineTotal,
                        ];
                    }
                }
            }
        }

        $total = round($subtotal + $extrasTotal, 2);
        $depositDue = round(($total * $depositPercent) / 100, 2);
        $balance = round(max(0, $total - $depositDue), 2);

        $result = [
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
            'extras' => $processedExtras,
            'extras_total' => $extrasTotal,
            'total' => $total,
            'deposit_percent' => $depositPercent,
            'deposit_due' => $depositDue,
            'balance' => $balance,
            'currency' => $tour->currency ?: 'USD',
        ];

        // 4. Admin Profit Margin (Admin Only)
        if ($includeAdminMargin) {
            $netCost = (float) ($tour->net_cost ?? 0);
            $marginAmount = round($discountedAdultPrice - $netCost, 2);
            $marginPercent = $discountedAdultPrice > 0
                ? round(($marginAmount / $discountedAdultPrice) * 100, 1)
                : 0.0;

            $result['admin_margin'] = [
                'net_cost' => $netCost,
                'margin_amount' => $marginAmount,
                'margin_percent' => $marginPercent,
                'is_warning' => $marginPercent < 20.0,
                'is_danger' => $marginAmount < 0.0,
            ];
        }

        return $result;
    }
}
