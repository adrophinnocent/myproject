<?php

namespace App\Helpers;

use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AssetHelper
{
    // Clean and robust asset helper for Twinasafaris
    /**
     * Ensure we always return a string for Blade output.
     */
    public static function asString($value, $default = '')
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }

        return (string) ($value ?? $default);
    }

    /**
     * A stored path may live on an externally mounted public disk or in the
     * local public/storage directory, depending on the deployment.
     */
    public static function storedFileExists(?string $path): bool
    {
        $path = ltrim((string) $path, '/');
        if ($path === '') {
            return false;
        }

        return file_exists(public_path('storage/'.$path))
            || file_exists(storage_path('app/public/'.$path))
            || Storage::disk('public')->exists($path);
    }

    /**
     * Build a srcset for an uploaded image when responsive derivatives exist.
     * Returns an empty string when no variants are available, so templates can
     * omit the attribute safely.
     */
    public static function responsiveSrcset(?string $storagePath, int $fallbackWidth = 0): string
    {
        $storagePath = ltrim((string) $storagePath, '/');
        if ($storagePath === '') {
            return '';
        }

        try {
            $info = pathinfo($storagePath);
            $ext = strtolower($info['extension'] ?? '');
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return '';
            }
            $dir = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
            $sources = [];
            foreach ([480, 960, 1600] as $width) {
                $variant = $dir.($info['filename'] ?? '').'-'.$width.'.'.$ext;
                if (file_exists(public_path('storage/'.$variant))) {
                    $sources[] = Storage::disk('public')->url($variant).' '.$width.'w';
                }
            }
            if ($sources === []) {
                return '';
            }

            if ($fallbackWidth < 1) {
                $fallbackWidth = self::imageDimensions($storagePath)[0] ?? 2000;
            }

            $sources[] = Storage::disk('public')->url($storagePath).' '.$fallbackWidth.'w';

            return implode(', ', $sources);
        } catch (\Throwable $e) {
            Log::error('AssetHelper responsive srcset error: '.$e->getMessage());

            return '';
        }
    }

    /**
     * Read the intrinsic dimensions of a stored image without loading it into
     * memory. Used to keep the fallback srcset descriptor honest.
     *
     * @return array{0: int, 1: int}|null
     */
    public static function imageDimensions(?string $storagePath): ?array
    {
        static $cache = [];

        $storagePath = ltrim((string) $storagePath, '/');
        if ($storagePath === '') {
            return null;
        }

        if (array_key_exists($storagePath, $cache)) {
            return $cache[$storagePath];
        }

        $candidates = [
            public_path('storage/'.$storagePath),
            storage_path('app/public/'.$storagePath),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $info = @getimagesize($candidate);

                return $cache[$storagePath] = $info
                    ? [(int) $info[0], (int) $info[1]]
                    : null;
            }
        }

        try {
            if (Storage::disk('public')->exists($storagePath)) {
                $info = @getimagesize(Storage::disk('public')->path($storagePath));

                return $cache[$storagePath] = $info
                    ? [(int) $info[0], (int) $info[1]]
                    : null;
            }
        } catch (\Throwable $e) {
            Log::warning('AssetHelper image dimensions error: '.$e->getMessage());
        }

        return $cache[$storagePath] = null;
    }

    /**
     * Convenience wrapper for templates that already hold a storage URL.
     */
    public static function responsiveSrcsetFromUrl(?string $url, int $fallbackWidth = 0): string
    {
        $path = parse_url((string) $url, PHP_URL_PATH) ?: '';
        $prefix = '/storage/';

        return str_starts_with($path, $prefix)
            ? self::responsiveSrcset(substr($path, strlen($prefix)), $fallbackWidth)
            : '';
    }

    /**
     * Locate a generated variant such as "hero-960.webp" or
     * "hero-mobile-768.avif" for a stored JPEG/PNG/WebP source.
     */
    public static function imageVariantPath(?string $storagePath, int $width, string $format = 'webp', string $suffix = ''): ?string
    {
        $storagePath = ltrim((string) $storagePath, '/');
        $format = strtolower($format);

        if ($storagePath === '' || $width < 1 || ! in_array($format, ['webp', 'avif'], true)) {
            return null;
        }

        $info = pathinfo($storagePath);
        $extension = strtolower($info['extension'] ?? '');
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $directory = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
        $variant = $directory.($info['filename'] ?? '').$suffix.'-'.$width.'.'.$format;

        return self::storedFileExists($variant) ? $variant : null;
    }

    public static function imageVariantUrl(?string $storagePath, int $width, string $format = 'webp', string $suffix = ''): ?string
    {
        $variant = self::imageVariantPath($storagePath, $width, $format, $suffix);

        return $variant ? Storage::disk('public')->url($variant) : null;
    }

    public static function webpVariantPath(?string $storagePath, int $width, string $suffix = ''): ?string
    {
        return self::imageVariantPath($storagePath, $width, 'webp', $suffix);
    }

    public static function webpVariantUrl(?string $storagePath, int $width, string $suffix = ''): ?string
    {
        return self::imageVariantUrl($storagePath, $width, 'webp', $suffix);
    }

    public static function avifVariantPath(?string $storagePath, int $width, string $suffix = ''): ?string
    {
        return self::imageVariantPath($storagePath, $width, 'avif', $suffix);
    }

    public static function avifVariantUrl(?string $storagePath, int $width, string $suffix = ''): ?string
    {
        return self::imageVariantUrl($storagePath, $width, 'avif', $suffix);
    }

    /**
     * Build a WebP srcset from generated variants. The original file remains
     * the <img> fallback, so browsers without WebP support still get an image.
     *
     * @param  array<int, int>  $widths
     */
    public static function webpSrcset(?string $storagePath, array $widths = [480, 960, 1440], string $suffix = ''): string
    {
        return self::variantSrcset($storagePath, $widths, 'webp', $suffix);
    }

    /**
     * Build an AVIF srcset from generated variants.
     *
     * @param  array<int, int>  $widths
     */
    public static function avifSrcset(?string $storagePath, array $widths = [480, 960, 1440], string $suffix = ''): string
    {
        return self::variantSrcset($storagePath, $widths, 'avif', $suffix);
    }

    /**
     * @param  array<int, int>  $widths
     */
    private static function variantSrcset(?string $storagePath, array $widths, string $format, string $suffix): string
    {
        $sources = [];

        foreach ($widths as $width) {
            $width = (int) $width;
            if ($width < 1) {
                continue;
            }

            $url = self::imageVariantUrl($storagePath, $width, $format, $suffix);
            if ($url !== null) {
                $sources[] = $url.' '.$width.'w';
            }
        }

        return implode(', ', $sources);
    }

    /**
     * Get the URL for a banner, trying different extensions.
     */
    public static function getBannerUrl($name, $default = null)
    {
        try {
            // Check Admin Settings first, but only when the file really exists.
            // Stale settings must not produce broken image URLs.
            $settingValue = Setting::get($name);
            if ($settingValue && is_string($settingValue) && self::storedFileExists($settingValue)) {
                return asset('storage/'.ltrim($settingValue, '/'));
            }

            $extensions = ['webp', 'jpg', 'jpeg', 'png', 'JPG', 'PNG', 'JPEG', 'WEBP'];

            // 1. Check in kilimanjaro folder
            foreach ($extensions as $ext) {
                $path = 'images/kilimanjaro/'.$name.'.'.$ext;
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }

            // 2. Check in banners folder
            foreach ($extensions as $ext) {
                $path = 'images/banners/'.$name.'.'.$ext;
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }

            // 3. Check in root images folder
            foreach ($extensions as $ext) {
                $path = 'images/'.$name.'.'.$ext;
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }
        } catch (\Throwable $e) {
            Log::error('AssetHelper Banner Error: '.$e->getMessage());
        }

        return $default ?: asset('images/banners/hero_fallback.webp');
    }

    /**
     * Get Open Graph Image URL.
     */
    public static function getOgImageUrl($default = null)
    {
        try {
            // 1. Check Admin Setting for specific OG image
            $settingValue = Setting::get('og_image');
            if ($settingValue && is_string($settingValue)) {
                return asset('storage/'.$settingValue);
            }

            // 2. Check if og-default.jpg exists
            if (file_exists(public_path('images/og-default.jpg'))) {
                return asset('images/og-default.jpg');
            }

            // 3. Fallback to a high-quality safari image if available
            if (file_exists(public_path('images/big-five/lion.webp'))) {
                return asset('images/big-five/lion.webp');
            }
        } catch (\Throwable $e) {
            Log::error('AssetHelper OG Image Error: '.$e->getMessage());
        }

        return $default ?: self::getLogoUrl();
    }

    /**
     * Get Logo URL.
     */
    public static function getLogoUrl($type = 'logo')
    {
        try {
            // 1. Check Admin Setting
            $settingValue = Setting::get($type);
            if ($settingValue && is_string($settingValue)) {
                return asset('storage/'.$settingValue);
            }

            // 2. Check public/uploads (New Simple System)
            $uploadPaths = ["uploads/{$type}.png", "uploads/{$type}.jpg", "uploads/logo/{$type}.png"];
            foreach ($uploadPaths as $path) {
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }

            // 3. Check public/images/logos
            $extensions = ['webp', 'png', 'jpg', 'jpeg', 'svg'];
            foreach ($extensions as $ext) {
                $localPath = "images/logos/{$type}.{$ext}";
                if (file_exists(public_path($localPath))) {
                    return asset($localPath);
                }
            }
        } catch (\Throwable $e) {
            Log::error('AssetHelper Logo Error: '.$e->getMessage());
        }

        return asset('images/logo.png');
    }

    /**
     * Get Favicon URL.
     */
    public static function getFaviconUrl()
    {
        try {
            // 1. Prioritize Admin Setting Favicon
            $favicon = Setting::get('favicon');
            if ($favicon && is_string($favicon)) {
                $path = trim($favicon);
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }
                if (str_starts_with($path, '/storage/')) {
                    return asset(ltrim($path, '/'));
                }
                if (str_starts_with($path, 'storage/')) {
                    return asset($path);
                }
                return asset('storage/'.$path);
            }

            // 2. Fallback to Main Logo Setting if available
            $logo = Setting::get('logo') ?: Setting::get('footer_logo');
            if ($logo && is_string($logo)) {
                $path = trim($logo);
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }
                if (str_starts_with($path, '/storage/')) {
                    return asset(ltrim($path, '/'));
                }
                if (str_starts_with($path, 'storage/')) {
                    return asset($path);
                }
                return asset('storage/'.$path);
            }

            // 3. Check public/uploads
            if (file_exists(public_path('uploads/favicon.ico'))) {
                return asset('uploads/favicon.ico');
            }

            // 4. Fallback to local files
            $paths = ['favicon.ico', 'images/logos/favicon.ico', 'images/favicon.ico', 'images/logo.png'];
            foreach ($paths as $path) {
                if (file_exists(public_path($path)) && filesize(public_path($path)) > 0) {
                    return asset($path);
                }
            }
        } catch (\Throwable $e) {
            Log::error('AssetHelper Favicon Error: '.$e->getMessage());
        }

        return asset('favicon.ico');
    }
}
