<?php

namespace App\Console\Commands;

use App\Models\Safari;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Services\TravelerPricingService;
use Illuminate\Console\Command;

class MigrateLegacyChildPricing extends Command
{
    protected $signature = 'twina:migrate-legacy-child-pricing {--force : Force overwrite even if brackets already exist}';

    protected $description = 'Safely migrate legacy child_price values into explicit child_age_brackets without altering historical bookings';

    public function handle(TravelerPricingService $pricingService): int
    {
        $this->info('Starting legacy child_price migration...');

        $migratedPackages = 0;
        $migratedTours = 0;
        $migratedSafaris = 0;

        // 1. TourPackages
        $packages = TourPackage::whereNotNull('child_price')
            ->where('child_price', '>', 0)
            ->get();

        foreach ($packages as $pkg) {
            $existingBrackets = $pkg->child_age_brackets;

            if (empty($existingBrackets) || $this->option('force')) {
                $min = $pkg->child_age_min !== null ? (int) $pkg->child_age_min : 0;
                $max = $pkg->child_age_max !== null ? (int) $pkg->child_age_max : 12;

                $newBracket = [[
                    'min_age' => $min,
                    'max_age' => max($min, $max),
                    'pricing_type' => 'fixed',
                    'value' => round((float) $pkg->child_price, 2),
                ]];

                $pkg->child_age_brackets = $pricingService->normalizeChildBrackets($newBracket);
                $pkg->child_pricing_enabled = true;
                $pkg->save();

                $migratedPackages++;
            }
        }

        // 2. Tours
        $tours = Tour::whereNotNull('child_price')
            ->where('child_price', '>', 0)
            ->get();

        foreach ($tours as $tour) {
            $existingBrackets = $tour->child_age_brackets ?? null;

            if (empty($existingBrackets) || $this->option('force')) {
                $newBracket = [[
                    'min_age' => 0,
                    'max_age' => 12,
                    'pricing_type' => 'fixed',
                    'value' => round((float) $tour->child_price, 2),
                ]];

                if (\Illuminate\Support\Facades\Schema::hasColumn('tours', 'child_age_brackets')) {
                    $tour->child_age_brackets = $pricingService->normalizeChildBrackets($newBracket);
                    $tour->save();
                }

                $migratedTours++;
            }
        }

        // 3. Safaris
        $safaris = Safari::whereNotNull('child_price')
            ->where('child_price', '>', 0)
            ->get();

        foreach ($safaris as $safari) {
            $existingBrackets = $safari->child_age_brackets ?? null;

            if (empty($existingBrackets) || $this->option('force')) {
                $newBracket = [[
                    'min_age' => 0,
                    'max_age' => 12,
                    'pricing_type' => 'fixed',
                    'value' => round((float) $safari->child_price, 2),
                ]];

                if (\Illuminate\Support\Facades\Schema::hasColumn('safaris', 'child_age_brackets')) {
                    $safari->child_age_brackets = $pricingService->normalizeChildBrackets($newBracket);
                    $safari->save();
                }

                $migratedSafaris++;
            }
        }

        $this->info("Migration completed successfully!");
        $this->line("• TourPackages migrated: {$migratedPackages}");
        $this->line("• Tours migrated: {$migratedTours}");
        $this->line("• Safaris migrated: {$migratedSafaris}");
        $this->comment("Note: Historical booking price snapshots were NOT altered.");

        return Command::SUCCESS;
    }
}
