<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves Vite build output, PWA icons and the web manifest when the web
 * server's document root does not contain them.
 *
 * Shared hosting sometimes points the domain at a directory that is only a
 * partial copy of Laravel's public/ folder. The app can still read the real
 * files through public_path(), but the browser gets a 404 for /build/*. This
 * controller is a last-resort fallback; when the file exists in the document
 * root the web server serves it directly and these routes are never reached.
 */
class AssetFallbackController extends Controller
{
    /**
     * Extensions that may be served. Anything else is treated as missing.
     */
    private const MIME_TYPES = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'mjs' => 'application/javascript; charset=utf-8',
        'json' => 'application/json; charset=utf-8',
        'map' => 'application/json; charset=utf-8',
        'webmanifest' => 'application/manifest+json; charset=utf-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'otf' => 'font/otf',
        'txt' => 'text/plain; charset=utf-8',
    ];

    public function build(string $path): BinaryFileResponse
    {
        return $this->serve(public_path('build'), $path, true);
    }

    public function icon(string $path): BinaryFileResponse
    {
        return $this->serve(public_path('icons'), $path, false);
    }

    public function manifest(): BinaryFileResponse
    {
        return $this->serveFile(public_path('manifest.json'), 'application/manifest+json; charset=utf-8', false);
    }

    private function serve(string $baseDirectory, string $path, bool $immutable): BinaryFileResponse
    {
        $base = realpath($baseDirectory);

        if ($base === false) {
            abort(404);
        }

        $file = realpath($base.DIRECTORY_SEPARATOR.$path);

        // realpath() resolves "..", so this check also blocks path traversal.
        if ($file === false || ! is_file($file) || ! str_starts_with($file, $base.DIRECTORY_SEPARATOR)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (! isset(self::MIME_TYPES[$extension])) {
            abort(404);
        }

        return $this->serveFile($file, self::MIME_TYPES[$extension], $immutable);
    }

    private function serveFile(string $file, string $contentType, bool $immutable): BinaryFileResponse
    {
        if (! is_file($file) || ! is_readable($file)) {
            abort(404);
        }

        $headers = [
            'Content-Type' => $contentType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $immutable
                ? 'public, max-age=31536000, immutable'
                : 'public, max-age=3600',
        ];

        return response()->file($file, $headers);
    }
}
