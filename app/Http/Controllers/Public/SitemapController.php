<?php

namespace App\Http\Controllers\Public;

use App\Helpers\SeoHelper;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\GalleryAlbum;
use App\Models\Safari;
use App\Models\Tour;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $siteUrl = SeoHelper::siteUrl();

        // Static pages are driven by shared settings/content; derive a valid
        // lastmod from the most recently changed published content so crawlers
        // receive a truthful timestamp instead of no timestamp at all.
        $staticTimestamps = [
            Tour::published()->max('updated_at'),
            BlogPost::published()->max('updated_at'),
            Destination::active()->max('updated_at'),
        ];
        $latest = collect($staticTimestamps)->filter()->max();
        $staticLastmod = $latest ? Carbon::parse($latest)->toAtomString() : Carbon::now()->toAtomString();

        $urls = [
            ['loc' => $siteUrl.'/', 'lastmod' => $staticLastmod, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $siteUrl.'/about', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/contact', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/tours', 'lastmod' => $staticLastmod, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => $siteUrl.'/destinations', 'lastmod' => $staticLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/blog', 'lastmod' => $staticLastmod, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/faqs', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $siteUrl.'/gallery', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $siteUrl.'/custom-safari', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            // /trip-plan is intentionally noindex (it is a private planning
            // flow), so it must not be advertised in the sitemap.
            ['loc' => $siteUrl.'/booking/policies', 'lastmod' => $staticLastmod, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => $siteUrl.'/tanzania-safari-cost', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/best-time-for-tanzania-safari', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/serengeti-safari', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/ngorongoro-tour', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/kilimanjaro-trekking-company', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/zanzibar-holiday-packages', 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $siteUrl.'/privacy-policy', 'lastmod' => $staticLastmod, 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => $siteUrl.'/terms-of-service', 'lastmod' => $staticLastmod, 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        // A tour is included in the XML sitemap only when it is Published,
        // its robots directive allows indexing, and sitemap inclusion is on.
        $sitemapTours = Tour::published()->latest()->get()->filter(function ($tour) {
            $robots = $tour->robots_indexing ?? 'index, follow';
            $isNoindex = str_contains(strtolower($robots), 'noindex');
            $sitemapIncluded = $tour->sitemap_included ?? true;

            return ! $isNoindex && $sitemapIncluded;
        });

        foreach ($sitemapTours as $tour) {
            if (! $tour->slug) {
                continue;
            }
            $urls[] = [
                'loc' => $siteUrl.'/tours/tour/'.$tour->slug.'.html',
                'lastmod' => $tour->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        foreach (Safari::where('is_published', true)->latest()->get() as $safari) {
            if (! $safari->slug) {
                continue;
            }
            $urls[] = [
                'loc' => $siteUrl.'/tours/safari/'.$safari->slug.'.html',
                'lastmod' => $safari->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        foreach (BlogPost::published()
            ->whereNotIn('slug', BlogPost::LEGACY_BEST_TIME_SLUGS)
            ->latest()
            ->get() as $blog) {
            if (! $blog->slug) {
                continue;
            }
            $urls[] = [
                'loc' => $siteUrl.'/blog/'.$blog->slug.'.html',
                'lastmod' => $blog->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        foreach (Destination::active()->orderBy('sort_order')->get() as $destination) {
            if (! $destination->slug) {
                continue;
            }
            $urls[] = [
                'loc' => $siteUrl.'/destinations/'.$destination->slug,
                'lastmod' => $destination->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        // Empty albums are user-facing placeholders, not useful indexable pages.
        foreach (GalleryAlbum::published()->has('images')->orderBy('sort_order')->get() as $album) {
            if (! $album->slug) {
                continue;
            }
            $urls[] = [
                'loc' => $siteUrl.'/gallery/'.$album->slug,
                'lastmod' => $album->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ];
        }

        return response()->view('public.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=utf-8')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
