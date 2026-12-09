<?php

namespace App\Helpers;

class LocaleHelper
{
    /**
     * Human-readable names for every locale the content system understands.
     * New locales only need a label here and an entry in app.content_locales.
     *
     * @var array<string, string>
     */
    public const LABELS = [
        'en' => 'English',
        'sw' => 'Kiswahili',
        'de' => 'German',
        'fr' => 'French',
        'es' => 'Spanish',
        'it' => 'Italian',
        'zh' => 'Chinese',
        'nl' => 'Dutch',
        'pt' => 'Portuguese',
        'ar' => 'Arabic',
        'ru' => 'Russian',
    ];

    public static function defaultLocale(): string
    {
        return (string) config('app.fallback_locale', 'en');
    }

    /**
     * Locales that may hold package content. English is always first and is
     * the only mandatory language; every other locale is optional.
     *
     * @return array<int, string>
     */
    public static function contentLocales(): array
    {
        $configured = config('app.content_locales');

        if (! is_array($configured) || $configured === []) {
            $configured = array_merge(
                ['en', 'sw'],
                (array) config('app.supported_locales', []),
            );
        }

        $locales = [];

        foreach ($configured as $locale) {
            if (is_string($locale) && trim($locale) !== '') {
                $locales[] = strtolower(trim($locale));
            }
        }

        $default = self::defaultLocale();

        return array_values(array_unique(array_merge([$default], $locales)));
    }

    /**
     * Locales the admin may translate a package into. English is the base and
     * is therefore not repeated as a translation tab.
     *
     * @return array<int, string>
     */
    public static function translationLocales(): array
    {
        return array_values(array_diff(self::contentLocales(), [self::defaultLocale()]));
    }

    /**
     * @return array<string, string>
     */
    public static function translationOptions(): array
    {
        $options = [];

        foreach (self::translationLocales() as $locale) {
            $options[$locale] = self::label($locale);
        }

        return $options;
    }

    public static function label(string $locale): string
    {
        return self::LABELS[strtolower($locale)] ?? strtoupper($locale);
    }

    public static function isContentLocale(string $locale): bool
    {
        return in_array(strtolower($locale), self::contentLocales(), true);
    }
}
