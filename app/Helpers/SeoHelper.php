<?php

namespace App\Helpers;

use App\Models\Safari;
use App\Models\Tour;
use Illuminate\Http\Request;

class SeoHelper
{
    /**
     * Single source of truth for the public, non-www domain.
     */
    public static function siteUrl(): string
    {
        return rtrim((string) config('app.canonical_url', 'https://twinasafaris.com'), '/');
    }

    /**
     * @return array<int, string>
     */
    public static function supportedLocales(): array
    {
        $locales = config('app.supported_locales', ['en', 'sw', 'de', 'fr', 'es', 'it', 'zh', 'ru', 'nl']);

        return is_array($locales) ? array_values($locales) : ['en', 'sw', 'de', 'fr', 'es', 'it', 'zh', 'ru', 'nl'];
    }

    /**
     * Priority international languages with native display names and flags.
     *
     * @return array<string, array{name: string, native: string, flag: string, active: bool}>
     */
    public static function nativeLocales(): array
    {
        return [
            'en' => ['name' => 'English', 'native' => 'English', 'flag' => '🇬🇧', 'active' => true],
            'de' => ['name' => 'German', 'native' => 'Deutsch', 'flag' => '🇩🇪', 'active' => true],
            'fr' => ['name' => 'French', 'native' => 'Français', 'flag' => '🇫🇷', 'active' => true],
            'es' => ['name' => 'Spanish', 'native' => 'Español', 'flag' => '🇪🇸', 'active' => true],
            'it' => ['name' => 'Italian', 'native' => 'Italiano', 'flag' => '🇮🇹', 'active' => true],
            'zh' => ['name' => 'Simplified Chinese', 'native' => '简体中文', 'flag' => '🇨🇳', 'active' => true],
            'ru' => ['name' => 'Russian', 'native' => 'Русский', 'flag' => '🇷🇺', 'active' => true],
        ];
    }

    public static function defaultLocale(): string
    {
        // app.locale is mutated by SetLocale on every ?lang= request. hreflang
        // needs the stable configured default, which is fallback_locale.
        return (string) config('app.fallback_locale', 'en');
    }

    /**
     * Normalise a public social profile URL for schema.org sameAs.
     *
     * Marketing links copied from QR codes often carry utm_* or igsh
     * parameters. Those are tracking data, not identity data, and they make
     * the same profile look like a different URL to search engines.
     */
    public static function cleanSocialUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '' || ! preg_match('#^https?://#i', $url)) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts) || empty($parts['host'])) {
            return null;
        }

        $query = [];
        if (! empty($parts['query'])) {
            parse_str((string) $parts['query'], $query);
            $query = array_filter($query, static function ($value, $key): bool {
                $key = (string) $key;

                return ! str_starts_with($key, 'utm_')
                    && ! in_array($key, ['igsh', 'fbclid', 'gclid'], true);
            }, ARRAY_FILTER_USE_BOTH);
        }

        $clean = strtolower((string) ($parts['scheme'] ?? 'https')).'://'.$parts['host'].($parts['path'] ?? '');

        if ($query !== []) {
            $clean .= '?'.http_build_query($query);
        }

        return rtrim($clean, '/');
    }

    /**
     * Locale explicitly requested in the URL. The session locale is deliberately
     * excluded: a crawler and a returning visitor must get the same canonical.
     */
    public static function requestedLocale(Request $request): ?string
    {
        $locale = $request->query('lang');

        return self::isSupported($locale) ? (string) $locale : null;
    }

    /**
     * Build the canonical path from the named route so the ".html" suffix is
     * always identical to the URL that actually returns 200.
     */
    public static function canonicalPath(Request $request): string
    {
        $path = $request->getPathInfo();
        $route = $request->route();

        if (! $route) {
            return $path;
        }

        $params = $route->parameters();

        return match ($route->getName()) {
            'tours.show' => route('tours.show', [
                'type' => $request->attributes->get('seo_tour_type', $params['type'] ?? 'tour'),
                'slug' => self::cleanSlug($params['slug'] ?? ''),
            ], false),
            'blog.show' => route('blog.show', [
                'slug' => self::cleanSlug($params['slug'] ?? ''),
            ], false),
            'itineraries.show' => self::preferredTourPath(self::cleanSlug($params['slug'] ?? '')),
            default => $path,
        };
    }

    /**
     * The /itineraries/... alias serves the same content as /tours/... so it
     * must point at the preferred tour URL instead of creating a duplicate.
     */
    public static function preferredTourPath(string $slug): string
    {
        if ($slug === '') {
            return '/tours';
        }

        $type = Safari::where('slug', $slug)->where('is_published', true)->exists()
            ? 'safari'
            : 'tour';

        return route('tours.show', ['type' => $type, 'slug' => $slug], false);
    }

    public static function canonicalUrl(Request $request): string
    {
        $url = self::siteUrl().self::canonicalPath($request);
        $query = self::paginationQuery($request);

        // ?lang= only changes the visitor's UI language. It does not produce a
        // separate, indexable page, so it must never appear in a canonical.
        // Keeping it here is what made Google report these URLs as duplicates.
        return $query === [] ? $url : $url.'?'.http_build_query($query);
    }

    /**
     * Language is a session preference on the same English content, not a
     * separately indexable URL. Advertising x-default without any real
     * language alternates produces hreflang warnings, so return no alternates.
     *
     * @return array<string, string>
     */
    public static function alternateUrls(Request $request): array
    {
        return [];
    }

    public static function hasEnglishOnlyContent(Request $request): bool
    {
        $routeName = $request->route()?->getName();

        return $routeName !== null && str_starts_with($routeName, 'guides.');
    }

    /**
     * @return array<string, int>
     */
    private static function paginationQuery(Request $request): array
    {
        $page = $request->query('page');

        if (! is_scalar($page) || filter_var($page, FILTER_VALIDATE_INT) === false || (int) $page < 2) {
            return [];
        }

        return ['page' => (int) $page];
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && in_array($locale, self::supportedLocales(), true);
    }

    /**
     * Build a unique, bounded page title. A brand suffix is added only when the
     * content title does not already carry it, so pages stay distinguishable.
     */
    public static function pageTitle(?string $title, string $brand = 'Twina Safaris', int $max = 60): string
    {
        $title = trim(strip_tags((string) $title));
        if ($title === '') {
            return $brand;
        }
        if (str_contains($title, $brand)) {
            return self::truncateAtWord($title, $max);
        }

        $suffix = ' | '.$brand;
        $room = max(1, $max - mb_strlen($suffix));
        $base = self::truncateAtWord($title, $room, false);

        return $base.$suffix;
    }

    /**
     * Truncate on a word boundary so a 60-character title never ends in the
     * middle of a word such as "Private Wi | Twina Safaris".
     */
    private static function truncateAtWord(string $text, int $max, bool $ellipsis = true): string
    {
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        $cut = mb_substr($text, 0, max(1, $max - ($ellipsis ? 1 : 0)));
        $lastSpace = mb_strrpos($cut, ' ');

        if ($lastSpace !== false && $lastSpace >= (int) floor(mb_strlen($cut) * 0.6)) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        // Never leave a dangling separator or connector before the brand
        // suffix ("Preparation & | Twina Safaris").
        $cut = rtrim($cut, " \t\n\r\0\x0B-|,.;:&+");
        $cut = (string) preg_replace('/\s+(?:and|or|with|for|in|on|at|to|of|the|a|an)$/iu', '', $cut);
        $cut = rtrim($cut, " \t\n\r\0\x0B-|,.;:&+");

        return $ellipsis ? $cut.'…' : $cut;
    }

    /**
     * Build a unique, useful description. Short content is completed with one
     * subject-specific sentence instead of repeating generic filler.
     */
    public static function contentDescription(?string $description, string $completion = '', int $min = 100, int $max = 155): string
    {
        $text = trim(strip_tags((string) $description));
        if ($completion !== '' && mb_strlen($text) < $min) {
            $separator = $text === '' || str_ends_with($text, '.') ? ' ' : '. ';
            $text = $text.$separator.trim($completion);
        }
        if (mb_strlen($text) > $max) {
            $text = rtrim(mb_substr($text, 0, $max - 1)).'…';
        }

        return $text;
    }

    public static function ogLocale(string $locale): string
    {
        return match ($locale) {
            'de' => 'de_DE',
            'fr' => 'fr_FR',
            'es' => 'es_ES',
            'it' => 'it_IT',
            'zh' => 'zh_CN',
            'nl' => 'nl_NL',
            default => 'en_US',
        };
    }

    private static function cleanSlug(string $slug): string
    {
        return str_replace('.html', '', $slug);
    }
}
