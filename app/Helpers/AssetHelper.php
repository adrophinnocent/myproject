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
    public static function responsiveSrcset(?string $storagePath, int $fallbackWidth = 2000): string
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
            $sources[] = Storage::disk('public')->url($storagePath).' '.$fallbackWidth.'w';

            return implode(', ', $sources);
        } catch (\Throwable $e) {
            Log::error('AssetHelper responsive srcset error: '.$e->getMessage());

            return '';
        }
    }

    /**
     * Convenience wrapper for templates that already hold a storage URL.
     */
    public static function responsiveSrcsetFromUrl(?string $url, int $fallbackWidth = 2000): string
    {
        $path = parse_url((string) $url, PHP_URL_PATH) ?: '';
        $prefix = '/storage/';

        return str_starts_with($path, $prefix)
            ? self::responsiveSrcset(substr($path, strlen($prefix)), $fallbackWidth)
            : '';
    }

    /**
     * Locate a generated WebP variant such as "hero-960.webp" for a stored
     * JPEG/PNG/WebP source. Returns null when the variant has not been built.
     */
    public static function webpVariantPath(?string $storagePath, int $width): ?string
    {
        $storagePath = ltrim((string) $storagePath, '/');
        if ($storagePath === '' || $width < 1) {
            return null;
        }

        $info = pathinfo($storagePath);
        $extension = strtolower($info['extension'] ?? '');
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $directory = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
        $variant = $directory.($info['filename'] ?? '').'-'.$width.'.webp';

        return self::storedFileExists($variant) ? $variant : null;
    }

    public static function webpVariantUrl(?string $storagePath, int $width): ?string
    {
        $variant = self::webpVariantPath($storagePath, $width);

        return $variant ? Storage::disk('public')->url($variant) : null;
    }

    /**
     * Build a WebP srcset from generated variants. The original file remains
     * the <img> fallback, so browsers without WebP support still get an image.
     *
     * @param  array<int, int>  $widths
     */
    public static function webpSrcset(?string $storagePath, array $widths = [480, 960, 1440]): string
    {
        $sources = [];

        foreach ($widths as $width) {
            $width = (int) $width;
            if ($width < 1) {
                continue;
            }

            $url = self::webpVariantUrl($storagePath, $width);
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
            // 1. Prioritize Admin Setting
            $settingValue = Setting::get('favicon');
            if ($settingValue && is_string($settingValue)) {
                return asset('storage/'.$settingValue);
            }

            // 2. Check public/uploads
            if (file_exists(public_path('uploads/favicon.ico'))) {
                return asset('uploads/favicon.ico');
            }

            // 3. Fallback to local files
            $paths = ['favicon.ico', 'images/logos/favicon.ico', 'images/favicon.ico'];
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
