<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::published()
            ->with('publishedImages')
            ->withCount('publishedImages')
            ->latest()
            ->paginate(12);

        return view('public.gallery.index', compact('albums'));
    }

    public function show(string $slug)
    {
        // The route parameter is {slug}, not {album}: resolve it explicitly so
        // implicit model binding cannot silently supply an empty album.
        $album = GalleryAlbum::published()->where('slug', $slug)->firstOrFail();
        $album->load('publishedImages');

        $response = response()->view('public.gallery.show', compact('album'));

        // Placeholder albums with no photos are kept for visitors but should
        // not compete in search while they are still empty.
        if ($album->publishedImages->isEmpty()) {
            $response->header('X-Robots-Tag', 'noindex, follow, noarchive, nosnippet');
        }

        return $response;
    }
}
