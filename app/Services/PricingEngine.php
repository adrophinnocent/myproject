<?php

namespace App\Services;

use App\Models\Tour;

/**
 * Backwards-compatible adapter for the old day-trip pricing engine.
 *
 * All money calculations now live in TravelerPricingService. This class only
 * keeps the historical response shape (and the admin-only margin block) so
 * existing day-trip controllers and tests continue to work unchanged.
 */
class PricingEngine
{
    public function __construct(
        protected ?TravelerPricingService $pricing = null,
    ) {
        $this->pricing ??= app(TravelerPricingService::class);
    }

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
        $result = $this->pricing->quoteDayTrip(
            $tour,
            $adults,
            $children,
            $infants,
            $selectedExtras,
        );

        // Admin Profit Margin (Admin Only)
        if ($includeAdminMargin) {
            $netCost = (float) ($tour->net_cost ?? 0);
            $marginAmount = round((float) $result['discounted_adult_price'] - $netCost, 2);
            $marginPercent = (float) $result['discounted_adult_price'] > 0
                ? round(($marginAmount / (float) $result['discounted_adult_price']) * 100, 1)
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
