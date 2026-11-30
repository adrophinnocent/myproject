<?php

namespace App\Console\Commands;

use App\Models\Accommodation;
use App\Models\PackageItineraryDay;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\TourPackageTranslation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MigrateLegacyAccommodationOptions extends Command
{
    private const LEGACY_SOURCE = 'tours.accommodation_options';

    protected $signature = 'packages:migrate-legacy
        {--dry-run : Show what would be created without writing anything}
        {--tour= : Only migrate one tour ID}
        {--force : Skip the production backup confirmation}';

    protected $description = 'Create draft TourPackage records from legacy tours.accommodation_options without deleting the legacy data';

    public function handle(): int
    {
        if (app()->environment('production') && ! $this->option('force')) {
            if (! $this->confirm('Have you created and verified a database backup before running this migration?', false)) {
                $this->error('Migration cancelled. Create a database backup first, then run again.');

                return self::FAILURE;
            }
        }

        $query = Tour::query()->whereNotNull('accommodation_options');

        if ($tourId = $this->option('tour')) {
            if (! is_numeric($tourId)) {
                $this->error('The --tour option must be a numeric tour ID.');

                return self::FAILURE;
            }

            $query->whereKey((int) $tourId);
        }

        $tours = $query->orderBy('id')->get();

        if ($tours->isEmpty()) {
            $this->info('No tours with legacy accommodation_options were found.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $created = 0;
        $skipped = 0;
        $invalid = 0;
        $daysCreated = 0;

        foreach ($tours as $tour) {
            $tiers = $this->legacyTiers($tour);

            if ($tiers === []) {
                continue;
            }

            $this->line("Tour #{$tour->id}: {$tour->title}");

            $existingTierIds = TourPackage::query()
                ->where('tour_id', $tour->id)
                ->where('migrated_from_legacy', true)
                ->where('legacy_source', self::LEGACY_SOURCE)
                ->pluck('legacy_tier_id')
                ->map(fn ($id) => (string) $id)
                ->all();

            foreach ($tiers as $position => $tier) {
                if (! is_array($tier) || ! isset($tier['name']) || trim((string) $tier['name']) === '') {
                    $invalid++;
                    $this->warn('  Skipped a tier without a name.');

                    continue;
                }

                $name = trim((string) $tier['name']);
                $legacyTierId = isset($tier['id']) && trim((string) $tier['id']) !== ''
                    ? trim((string) $tier['id'])
                    : 'tier_'.($position + 1);

                if (in_array($legacyTierId, $existingTierIds, true)) {
                    $skipped++;
                    $this->line("  = {$name} (already migrated as {$legacyTierId})");

                    continue;
                }

                $price = $this->numericPrice($tier['price'] ?? null) ?? (float) $tour->price;
                $image = isset($tier['image']) && is_string($tier['image']) && trim($tier['image']) !== ''
                    ? trim($tier['image'])
                    : null;

                if ($dryRun) {
                    $created++;
                    $daysCreated += $this->countLegacyItineraryDays($tier);
                    $existingTierIds[] = $legacyTierId;
                    $this->line('  + [dry-run] Would create '.$this->englishTierName($name).' at $'.number_format($price, 2));

                    continue;
                }

                $daysForPackage = DB::transaction(function () use ($tour, $tier, $name, $price, $image, $position, $legacyTierId) {
                    $englishName = $this->englishTierName($name);

                    $package = TourPackage::create([
                        'tour_id' => $tour->id,
                        'safari_id' => null,
                        'name' => $englishName,
                        'slug' => $this->uniqueSlug($tour, $englishName, $position),
                        'description' => null,
                        'package_type' => 'accommodation_tier',
                        'comfort_level' => $this->comfortLevel($name),
                        'selling_price' => $price,
                        'adult_price' => $price,
                        'child_price' => null,
                        'deposit_percentage' => $tour->deposit_percent ?: 30,
                        'currency' => $tour->currency ?: 'USD',
                        'images' => $image ? [$image] : null,
                        'cover_image' => $image,
                        'sort_order' => $position,
                        // Migration never publishes anything. An admin must
                        // review the package and publish it explicitly.
                        'is_active' => false,
                        'is_published' => false,
                        'published_at' => null,
                        'is_featured' => false,
                        'migrated_from_legacy' => true,
                        'legacy_source' => self::LEGACY_SOURCE,
                        'legacy_tier_id' => $legacyTierId,
                    ]);

                    if ($englishName !== $name) {
                        TourPackageTranslation::create([
                            'tour_package_id' => $package->id,
                            'locale' => 'sw',
                            'name' => $name,
                        ]);
                    }

                    return $this->createLegacyItineraryDays($package, $tier);
                });

                $created++;
                $daysCreated += $daysForPackage;
                $existingTierIds[] = $legacyTierId;
                $this->line('  + Created '.$this->englishTierName($name)." (draft, {$daysForPackage} day rows)");
            }
        }

        $this->newLine();
        $this->table(['Result', 'Count'], [
            [$dryRun ? 'Packages that would be created' : 'Packages created', $created],
            ['Packages skipped (already migrated)', $skipped],
            ['Tiers skipped (invalid)', $invalid],
            [$dryRun ? 'Itinerary day rows that would be created' : 'Itinerary day rows created', $daysCreated],
        ]);

        if ($dryRun) {
            $this->warn('Dry run: no database rows were written.');
        } else {
            $this->info('Legacy tours.accommodation_options were left untouched.');
        }

        return self::SUCCESS;
    }

    /**
     * @return array<int|string, mixed>
     */
    private function legacyTiers(Tour $tour): array
    {
        $options = $tour->accommodation_options;

        if (is_string($options)) {
            $decoded = json_decode($options, true);
            $options = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return is_array($options) ? array_values($options) : [];
    }

    private function numericPrice(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            $cleaned = str_replace([',', ' '], '', trim($value));

            if (is_numeric($cleaned)) {
                return (float) $cleaned;
            }
        }

        return null;
    }

    private function uniqueSlug(Tour $tour, string $name, int $position): string
    {
        $base = Str::limit(Str::slug($name), 160, '') ?: 'package-'.($position + 1);
        $slug = $base;
        $suffix = 2;

        while (TourPackage::query()
            ->where('tour_id', $tour->id)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Legacy Swahili tier names are displayed as English on the current site.
     * Keep that behaviour and store the original name as a Swahili translation.
     */
    private function englishTierName(string $tierName): string
    {
        return match (Str::lower(trim($tierName))) {
            'bei nafuu zaidi' => 'Budget',
            'cha kati' => 'Standard',
            'cha kati juu' => 'Comfort',
            'hadhi ya juu' => 'Premium',
            'anasa zaidi' => 'Luxury',
            default => trim($tierName),
        };
    }

    private function comfortLevel(string $tierName): string
    {
        return match (Str::lower($tierName)) {
            'budget', 'bei nafuu zaidi' => 'budget',
            'standard', 'cha kati' => 'standard',
            'comfort', 'cha kati juu' => 'comfort',
            'premium', 'hadhi ya juu' => 'premium',
            'luxury', 'anasa zaidi' => 'luxury',
            default => 'standard',
        };
    }

    private function countLegacyItineraryDays(array $tier): int
    {
        $hotels = $tier['hotels'] ?? null;

        if (! is_array($hotels)) {
            return 0;
        }

        return collect($hotels)
            ->filter(fn ($label) => is_scalar($label) && trim((string) $label) !== '')
            ->count();
    }

    private function createLegacyItineraryDays(TourPackage $package, array $tier): int
    {
        $hotels = $tier['hotels'] ?? null;

        if (! is_array($hotels)) {
            return 0;
        }

        $created = 0;
        $position = 0;

        foreach ($hotels as $key => $label) {
            $position++;

            if (! is_scalar($label)) {
                continue;
            }

            $label = trim((string) $label);

            if ($label === '') {
                continue;
            }

            $dayNumber = $this->legacyDayNumber($key, $position);
            $isDeparture = Str::contains(Str::lower($label), ['departure', 'depart']);
            $accommodation = $isDeparture ? null : $this->matchAccommodation($label);

            PackageItineraryDay::create([
                'tour_package_id' => $package->id,
                'day_number' => $dayNumber,
                // Leaving the guest copy blank allows getItinerary() to
                // inherit the parent tour's matching day until an admin edits it.
                'title' => null,
                'description' => null,
                'accommodation_id' => $accommodation?->id,
                'accommodation_notes' => $label,
                'meals' => null,
                'sort_order' => $dayNumber,
                'is_overnight' => ! $isDeparture,
            ]);

            $created++;
        }

        return $created;
    }

    private function legacyDayNumber(int|string $key, int $position): int
    {
        if (is_string($key) && preg_match('/^day[_-]?(\d+)$/i', $key, $matches)) {
            return (int) $matches[1];
        }

        if (is_numeric($key)) {
            return (int) $key;
        }

        return $position;
    }

    private function matchAccommodation(string $label): ?Accommodation
    {
        $candidates = [trim($label)];

        if (str_contains($label, ',')) {
            $candidates[] = trim(explode(',', $label)[0]);
        }

        foreach (array_unique($candidates) as $candidate) {
            if ($candidate === '') {
                continue;
            }

            $match = Accommodation::query()
                ->whereRaw('LOWER(name) = ?', [Str::lower($candidate)])
                ->first();

            if ($match) {
                return $match;
            }
        }

        return null;
    }
}
