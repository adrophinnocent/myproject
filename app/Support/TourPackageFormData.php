<?php

namespace App\Support;

use App\Models\TourPackage;
use App\Services\TravelerPricingService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Prepares the small amount of state that the Alpine translation and itinerary
 * builders need. Plain fields are rendered directly from old()/model values in
 * Blade, while repeaters need structured JSON.
 */
class TourPackageFormData
{
    /**
     * @param  array<string, string>  $translationLocales
     * @return array<string, mixed>
     */
    public static function make(?TourPackage $package, array $translationLocales): array
    {
        $days = $package ? self::existingDays($package, $translationLocales) : [];
        $days = old('itinerary_days', $days);

        $translations = $package ? self::existingTranslations($package, $translationLocales) : [];
        $translations = old('translations', $translations);

        $faqs = old('faqs', $package?->faqs ?? []);

        $gallery = old('gallery', $package?->gallery ?? []);
        $coverImage = old('cover_image', $package?->cover_image ?? '');

        // New packages start from the published default table. Existing
        // packages with no stored tiers genuinely inherit the global rules, so
        // keep the repeater empty instead of silently freezing defaults.
        $groupTiers = old('group_discount_tiers', $package?->group_discount_tiers);
        if (! is_array($groupTiers)) {
            $groupTiers = $package ? [] : TravelerPricingService::DEFAULT_GROUP_TIERS;
        }

        $childBrackets = old('child_age_brackets', $package?->child_age_brackets);
        $childBrackets = is_array($childBrackets) ? $childBrackets : [];

        return [
            'itineraryDays' => self::normalizeDays(is_array($days) ? $days : [], $translationLocales),
            'translations' => self::normalizeTranslations(
                is_array($translations) ? $translations : [],
                $translationLocales,
            ),
            'faqs' => self::normalizeFaqs(is_array($faqs) ? $faqs : []),
            'gallery' => self::normalizeGallery(is_array($gallery) ? $gallery : []),
            'coverImage' => is_string($coverImage) ? trim($coverImage) : '',
            'coverPreview' => is_string($coverImage) ? self::imageUrl($coverImage) : null,
            'groupDiscountMode' => old(
                'group_discount_mode',
                $package?->group_discount_enabled === null
                    ? 'inherit'
                    : ((bool) $package->group_discount_enabled ? 'enabled' : 'disabled'),
            ),
            'groupDiscountCombinesMode' => old(
                'group_discount_combines_mode',
                $package?->group_discount_combines === null
                    ? 'inherit'
                    : ((bool) $package->group_discount_combines ? 'enabled' : 'disabled'),
            ),
            'childPricingMode' => old(
                'child_pricing_mode',
                $package?->child_pricing_enabled === null
                    ? 'inherit'
                    : ((bool) $package->child_pricing_enabled ? 'enabled' : 'disabled'),
            ),
            'groupTiers' => self::normalizeGroupTiers($groupTiers),
            'childBrackets' => self::normalizeChildBrackets($childBrackets),
        ];
    }

    /**
     * @param  array<int, mixed>  $tiers
     * @return array<int, array{min_travelers: int|string, max_travelers: int|string, discount_percent: float|string}>
     */
    private static function normalizeGroupTiers(array $tiers): array
    {
        $result = [];

        foreach (array_values($tiers) as $tier) {
            if (! is_array($tier)) {
                continue;
            }

            $result[] = [
                'min_travelers' => $tier['min_travelers'] ?? '',
                'max_travelers' => $tier['max_travelers'] ?? '',
                'discount_percent' => $tier['discount_percent'] ?? '',
            ];
        }

        return $result;
    }

    /**
     * @param  array<int, mixed>  $brackets
     * @return array<int, array{min_age: int|string, max_age: int|string, pricing_type: string, value: float|string}>
     */
    private static function normalizeChildBrackets(array $brackets): array
    {
        $result = [];

        foreach (array_values($brackets) as $bracket) {
            if (! is_array($bracket)) {
                continue;
            }

            $result[] = [
                'min_age' => $bracket['min_age'] ?? '',
                'max_age' => $bracket['max_age'] ?? '',
                'pricing_type' => in_array(($bracket['pricing_type'] ?? 'fixed'), ['fixed', 'percentage'], true)
                    ? $bracket['pricing_type']
                    : 'fixed',
                'value' => $bracket['value'] ?? '',
            ];
        }

        return $result;
    }

    /**
     * @param  array<string, string>  $translationLocales
     * @return array<int, array<string, mixed>>
     */
    private static function existingDays(TourPackage $package, array $translationLocales): array
    {
        $package->loadMissing(['itineraryDays.translations']);

        return $package->itineraryDays
            ->map(function ($day) use ($translationLocales) {
                $translations = [];

                foreach ($translationLocales as $locale => $label) {
                    $translation = $day->translations->firstWhere('locale', $locale);

                    $translations[$locale] = [
                        'title' => $translation?->title ?? '',
                        'description' => $translation?->description ?? '',
                        'destination' => $translation?->destination ?? '',
                        'activities' => self::listToText($translation?->activities),
                        'optional_activities' => self::listToText($translation?->optional_activities),
                        'meal_plan' => $translation?->meal_plan ?? '',
                        'accommodation_notes' => $translation?->accommodation_notes ?? '',
                    ];
                }

                return [
                    'uid' => 'day-'.$day->id,
                    'id' => $day->id,
                    'title' => $day->title ?? '',
                    'description' => $day->description ?? '',
                    'destination' => $day->destination ?? '',
                    'start_point' => $day->start_point ?? '',
                    'end_point' => $day->end_point ?? '',
                    'route' => $day->route ?? '',
                    'activities' => self::listToText($day->activities),
                    'optional_activities' => self::listToText($day->optional_activities),
                    'driving_time' => $day->driving_time ?? '',
                    'accommodation_id' => (string) ($day->accommodation_id ?? ''),
                    'room_type_id' => (string) ($day->room_type_id ?? ''),
                    'accommodation_notes' => $day->accommodation_notes ?? '',
                    'meals' => self::splitMeals($day->meals),
                    'meal_plan' => $day->meal_plan ?? '',
                    'cover_image' => $day->cover_image ?? '',
                    'cover_preview' => self::imageUrl($day->cover_image),
                    'gallery_images' => self::normalizeGallery(
                        is_array($day->gallery_images) ? $day->gallery_images : [],
                    ),
                    'is_overnight' => (bool) ($day->is_overnight ?? true),
                    'internal_notes' => $day->internal_notes ?? '',
                    'translations' => $translations,
                ];
            })
            ->all();
    }

    /**
     * @param  array<string, string>  $translationLocales
     * @return array<string, array<string, mixed>>
     */
    private static function existingTranslations(TourPackage $package, array $translationLocales): array
    {
        $package->loadMissing('translations');

        $result = [];

        foreach ($translationLocales as $locale => $label) {
            $translation = $package->translations->firstWhere('locale', $locale);

            $result[$locale] = [
                'name' => $translation?->name ?? '',
                'tagline' => $translation?->tagline ?? '',
                'short_description' => $translation?->short_description ?? '',
                'description' => $translation?->description ?? '',
                'accommodation_summary' => $translation?->accommodation_summary ?? '',
                'route_summary' => $translation?->route_summary ?? '',
                'highlights' => self::listToText($translation?->highlights),
                'inclusions' => self::listToText($translation?->inclusions),
                'exclusions' => self::listToText($translation?->exclusions),
                'what_to_bring' => self::listToText($translation?->what_to_bring),
                'good_to_know' => self::listToText($translation?->good_to_know),
                'faqs' => is_array($translation?->faqs) ? $translation->faqs : [],
                'meta_title' => $translation?->meta_title ?? '',
                'meta_description' => $translation?->meta_description ?? '',
                'meta_keywords' => $translation?->meta_keywords ?? '',
                'price_note' => $translation?->price_note ?? '',
                'cancellation_policy' => $translation?->cancellation_policy ?? '',
                'payment_terms' => $translation?->payment_terms ?? '',
                'terms_conditions' => $translation?->terms_conditions ?? '',
            ];
        }

        return $result;
    }

    /**
     * @param  array<int, mixed>  $days
     * @param  array<string, string>  $translationLocales
     * @return array<int, array<string, mixed>>
     */
    private static function normalizeDays(array $days, array $translationLocales): array
    {
        $result = [];

        foreach (array_values($days) as $index => $day) {
            if (! is_array($day)) {
                continue;
            }

            $row = array_merge([
                'uid' => 'day-new-'.$index,
                'id' => null,
                'title' => '',
                'description' => '',
                'destination' => '',
                'start_point' => '',
                'end_point' => '',
                'route' => '',
                'activities' => '',
                'optional_activities' => '',
                'driving_time' => '',
                'accommodation_id' => '',
                'room_type_id' => '',
                'accommodation_notes' => '',
                'meals' => [],
                'meal_plan' => '',
                'cover_image' => '',
                'cover_preview' => null,
                'gallery_images' => [],
                'is_overnight' => true,
                'internal_notes' => '',
                'translations' => [],
            ], $day);

            $row['uid'] = (string) ($row['uid'] ?: 'day-new-'.$index);
            $row['meals'] = self::splitMeals($row['meals'] ?? null);
            $row['gallery_images'] = self::normalizeGallery(
                is_array($row['gallery_images'] ?? null) ? $row['gallery_images'] : [],
            );
            $row['cover_preview'] = self::imageUrl(
                is_string($row['cover_image'] ?? null) ? $row['cover_image'] : null,
            );

            $translations = is_array($row['translations'] ?? null) ? $row['translations'] : [];

            foreach ($translationLocales as $locale => $label) {
                $translations[$locale] = array_merge([
                    'title' => '',
                    'description' => '',
                    'destination' => '',
                    'activities' => '',
                    'optional_activities' => '',
                    'meal_plan' => '',
                    'accommodation_notes' => '',
                ], is_array($translations[$locale] ?? null) ? $translations[$locale] : []);
            }

            $row['translations'] = $translations;
            $row['is_overnight'] = (bool) ($row['is_overnight'] ?? true);

            $result[] = $row;
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $translations
     * @param  array<string, string>  $translationLocales
     * @return array<string, array<string, mixed>>
     */
    private static function normalizeTranslations(array $translations, array $translationLocales): array
    {
        $result = [];

        foreach ($translationLocales as $locale => $label) {
            $row = array_merge([
                'name' => '',
                'tagline' => '',
                'short_description' => '',
                'description' => '',
                'accommodation_summary' => '',
                'route_summary' => '',
                'highlights' => '',
                'inclusions' => '',
                'exclusions' => '',
                'what_to_bring' => '',
                'good_to_know' => '',
                'faqs' => [],
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'price_note' => '',
                'cancellation_policy' => '',
                'payment_terms' => '',
                'terms_conditions' => '',
            ], is_array($translations[$locale] ?? null) ? $translations[$locale] : []);

            $row['faqs'] = self::normalizeFaqs(
                is_array($row['faqs'] ?? null) ? $row['faqs'] : [],
            );

            $result[$locale] = $row;
        }

        return $result;
    }

    /**
     * @param  array<int, mixed>  $faqs
     * @return array<int, array{question: string, answer: string}>
     */
    private static function normalizeFaqs(array $faqs): array
    {
        $result = [];

        foreach (array_values($faqs) as $faq) {
            if (! is_array($faq)) {
                continue;
            }

            $question = trim((string) ($faq['question'] ?? ''));
            $answer = trim((string) ($faq['answer'] ?? ''));

            if ($question === '' && $answer === '') {
                continue;
            }

            $result[] = [
                'question' => $question,
                'answer' => $answer,
            ];
        }

        return $result;
    }

    /**
     * @param  array<int, mixed>  $images
     * @return array<int, array{path: string, url: ?string}>
     */
    private static function normalizeGallery(array $images): array
    {
        $result = [];

        foreach ($images as $image) {
            $path = is_array($image)
                ? (string) ($image['path'] ?? '')
                : (is_string($image) ? $image : '');
            $path = trim($path);

            if ($path === '') {
                continue;
            }

            $result[] = [
                'path' => $path,
                'url' => self::imageUrl($path),
            ];
        }

        return $result;
    }

    private static function listToText(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (! is_array($value)) {
            return '';
        }

        return implode("\n", array_filter(array_map(
            fn ($item) => is_scalar($item) ? trim((string) $item) : '',
            $value,
        ), fn ($item) => $item !== ''));
    }

    /**
     * @return array<int, string>
     */
    private static function splitMeals(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(
                fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                $value,
            ), fn ($item) => $item !== ''));
        }

        if (! is_string($value) || trim($value) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/,|\r\n|\r|\n/', $value) ?: []),
            fn ($item) => $item !== '',
        ));
    }

    private static function imageUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        if (Str::startsWith($path, '/')) {
            return url($path);
        }

        return Storage::disk('public')->url($path);
    }
}
