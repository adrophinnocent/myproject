<?php

namespace App\Services;

use GdImage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Builds responsive AVIF/WebP derivatives for homepage sliders.
 *
 * Slider uploads are user-managed, so the derivatives live next to the
 * original file and are discovered by AssetHelper using a filename convention:
 *
 *   sliders/example.jpg              original / admin fallback
 *   sliders/example-1920.webp        landscape WebP
 *   sliders/example-1920.avif        landscape AVIF
 *   sliders/example-mobile-768.webp  9:16 WebP crop for phones
 *   sliders/example-mobile-768.avif  9:16 AVIF crop for phones
 *
 * Production needs the AVIF extension; when it is missing the WebP variants
 * are still generated and the templates gracefully keep the original.
 */
class SliderImageOptimizer
{
    /** @var array<int, int> */
    public const LANDSCAPE_WIDTHS = [640, 960, 1280, 1920];

    /** @var array<int, int> */
    public const MOBILE_WIDTHS = [480, 768];

    private const LANDSCAPE_RATIO = 16 / 9;

    private const MOBILE_RATIO = 9 / 16;

    private const WEBP_QUALITY = 80;

    private const AVIF_QUALITY = 55;

    private const AVIF_SPEED = 6;

    /**
     * Generate every missing derivative for a slider image.
     *
     * @return array<int, string> Paths written (or already present) on the public disk.
     */
    public function optimize(?string $storagePath, bool $force = false, float $mobileFocus = 0.5): array
    {
        $storagePath = ltrim((string) $storagePath, '/');

        if ($storagePath === '') {
            return [];
        }

        try {
            $sourcePath = $this->resolveExistingFile($storagePath);

            if ($sourcePath === null) {
                Log::warning('Slider image optimizer could not find file: '.$storagePath);

                return [];
            }

            $extension = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));

            if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return [];
            }

            $source = $this->loadImage($sourcePath, $extension);

            if (! $source instanceof GdImage) {
                return [];
            }

            $source = $this->applyOrientation($source, $sourcePath, $extension);
            $sourceWidth = imagesx($source);
            $sourceHeight = imagesy($source);
            $info = pathinfo($storagePath);
            $directory = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
            $filename = $info['filename'] ?? '';
            $written = [];

            foreach ([
                ['suffix' => '', 'ratio' => self::LANDSCAPE_RATIO, 'widths' => self::LANDSCAPE_WIDTHS, 'focus' => 0.5],
                ['suffix' => '-mobile', 'ratio' => self::MOBILE_RATIO, 'widths' => self::MOBILE_WIDTHS, 'focus' => $mobileFocus],
            ] as $preset) {
                foreach ($preset['widths'] as $width) {
                    $height = (int) round($width / $preset['ratio']);

                    // Never upscale. The original image stays the fallback.
                    if ($width > $sourceWidth || $height > $sourceHeight) {
                        continue;
                    }

                    $variantBase = $directory.$filename.$preset['suffix'].'-'.$width;

                    foreach (['webp', 'avif'] as $format) {
                        if ($format === 'avif' && ! function_exists('imageavif')) {
                            continue;
                        }

                        $variantPath = $variantBase.'.'.$format;

                        if (! $force && $this->resolveExistingFile($variantPath) !== null) {
                            $written[] = $variantPath;

                            continue;
                        }

                        if ($this->writeVariant($source, $variantPath, $width, $height, $preset['ratio'], (float) $preset['focus'], $format)) {
                            $written[] = $variantPath;
                        }
                    }
                }
            }

            imagedestroy($source);

            return array_values(array_unique($written));
        } catch (\Throwable $e) {
            Log::warning('Slider image optimization failed for '.$storagePath.': '.$e->getMessage());

            return [];
        }
    }

    /**
     * Remove the derivatives that belong to an original before replacing it.
     */
    public function deleteVariants(?string $storagePath): void
    {
        $storagePath = ltrim((string) $storagePath, '/');

        if ($storagePath === '') {
            return;
        }

        $info = pathinfo($storagePath);
        $directory = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
        $filename = $info['filename'] ?? '';

        foreach ([
            ['suffix' => '', 'widths' => self::LANDSCAPE_WIDTHS],
            ['suffix' => '-mobile', 'widths' => self::MOBILE_WIDTHS],
        ] as $preset) {
            foreach ($preset['widths'] as $width) {
                foreach (['webp', 'avif'] as $format) {
                    $variant = $directory.$filename.$preset['suffix'].'-'.$width.'.'.$format;
                    $existing = $this->resolveExistingFile($variant);

                    if ($existing !== null) {
                        @unlink($existing);
                    }
                }
            }
        }
    }

    /**
     * The public disk root is not always storage/app/public: production uses a
     * persistent external directory linked from public/storage. Always follow
     * the real public link so generated files are actually served.
     */
    private function publicStorageRoot(): string
    {
        $publicLink = public_path('storage');

        if (is_dir($publicLink)) {
            $real = realpath($publicLink);

            if ($real !== false && is_dir($real)) {
                return rtrim($real, '/\\');
            }
        }

        try {
            $root = Storage::disk('public')->path('');

            if (is_dir($root)) {
                return rtrim($root, '/\\');
            }
        } catch (\Throwable) {
            // Remote or misconfigured disks fall back to the local public root.
        }

        return storage_path('app/public');
    }

    private function resolveExistingFile(string $storagePath): ?string
    {
        $storagePath = ltrim($storagePath, '/');
        $candidates = [
            public_path('storage/'.$storagePath),
            storage_path('app/public/'.$storagePath),
        ];

        try {
            $candidates[] = Storage::disk('public')->path($storagePath);
        } catch (\Throwable) {
            // The public link above is authoritative when the disk path is not local.
        }

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function loadImage(string $path, string $extension): ?GdImage
    {
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'webp' => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $image instanceof GdImage) {
            Log::warning('Slider image optimizer could not decode image: '.$path);

            return null;
        }

        if ($extension === 'png') {
            imagepalettetotruecolor($image);
        }

        return $image;
    }

    private function applyOrientation(GdImage $image, string $path, string $extension): GdImage
    {
        if (! in_array($extension, ['jpg', 'jpeg'], true) || ! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = @exif_read_data($path)['Orientation'] ?? 1;
        $angle = match ((int) $orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        if ($rotated instanceof GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private function writeVariant(
        GdImage $source,
        string $variantPath,
        int $width,
        int $height,
        float $ratio,
        float $focus,
        string $format
    ): bool {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $ratio) {
            // Source is wider than the target: crop the sides, biased towards
            // the requested focal point for portrait phone crops.
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($cropHeight * $ratio);
            $cropX = (int) round(($sourceWidth - $cropWidth) * max(0, min(1, $focus)));
            $cropY = 0;
        } else {
            // Source is taller: crop top/bottom around the centre.
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($cropWidth / $ratio);
            $cropX = 0;
            $cropY = (int) round(($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($width, $height);

        if (! $canvas instanceof GdImage) {
            return false;
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagealphablending($canvas, true);

        $resampled = imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            $width,
            $height,
            $cropWidth,
            $cropHeight
        );

        if (! $resampled) {
            imagedestroy($canvas);

            return false;
        }

        $target = $this->publicStorageRoot().DIRECTORY_SEPARATOR.$variantPath;
        $targetDirectory = dirname($target);

        if (! is_dir($targetDirectory)) {
            @mkdir($targetDirectory, 0755, true);
        }

        $saved = $format === 'avif'
            ? imageavif($canvas, $target, self::AVIF_QUALITY, self::AVIF_SPEED)
            : imagewebp($canvas, $target, self::WEBP_QUALITY);

        imagedestroy($canvas);

        if (! $saved) {
            Log::warning('Slider image optimizer could not write '.(string) $variantPath);
        }

        return (bool) $saved;
    }
}
