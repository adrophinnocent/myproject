<?php

namespace App\Services\Seo;

use App\Helpers\AssetHelper;
use App\Helpers\SeoHelper;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Safari;
use App\Models\Tour;

class SchemaGenerator
{
    /**
     * Render HTML script tag containing JSON-LD graph for Homepage.
     */
    public static function renderForHome(): string
    {
        $siteUrl = SeoHelper::siteUrl();

        $graph = [
            OrganizationSchema::make(),
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                '@id' => $siteUrl.'/#website',
                'url' => $siteUrl,
                'name' => 'Twina Safaris',
                'description' => 'Tanzania Safari Packages, Mount Kilimanjaro Trekking & Zanzibar Holidays',
                'publisher' => [
                    '@id' => $siteUrl.'/#organization',
                ],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $siteUrl.'/tours?search={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                '@id' => $siteUrl.'/#webpage',
                'url' => $siteUrl,
                'name' => 'Twina Safaris | Tanzania Safari Packages & Prices',
                'description' => 'Browse Tanzania safari packages for Serengeti, Ngorongoro, Tarangire and Kilimanjaro with local guide support from Twina Safaris.',
                'isPartOf' => [
                    '@id' => $siteUrl.'/#website',
                ],
                'about' => [
                    '@id' => $siteUrl.'/#organization',
                ],
                'speakable' => [
                    '@type' => 'SpeakableSpecification',
                    'cssSelector' => ['h1', '.article-intro'],
                ],
            ],
        ];

        return self::serializeGraph($graph);
    }

    /**
     * Render HTML script tag for Published Blog Article.
     */
    public static function renderForArticle(?BlogPost $post): string
    {
        if (! $post || ! $post->is_published) {
            return '';
        }

        $articleSchema = ArticleSchema::make($post);
        if ($articleSchema === []) {
            return '';
        }

        $siteUrl = SeoHelper::siteUrl();
        $articleUrl = $siteUrl.'/blog/'.$post->slug;

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $siteUrl.'/blog'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => AssetHelper::asString($post->title), 'item' => $articleUrl],
            ],
        ];

        return self::serializeGraph([$articleSchema, $breadcrumbSchema]);
    }

    /**
     * Render HTML script tag for Published Tour / Safari.
     *
     * @param  Tour|Safari|null  $tour
     */
    public static function renderForTour($tour): string
    {
        if (! $tour || ! $tour->is_published) {
            return '';
        }

        $tourSchema = TourSchema::make($tour);
        if ($tourSchema === []) {
            return '';
        }

        $siteUrl = SeoHelper::siteUrl();
        $itemType = $tour->item_type ?? 'tour';
        $tourUrl = route('tours.show', ['type' => $itemType, 'slug' => $tour->slug]);
        $rawTitle = $tour->translate('title') ?: $tour->title;
        $titleStr = AssetHelper::asString($rawTitle);

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Safari Packages', 'item' => route('tours.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $titleStr, 'item' => $tourUrl],
            ],
        ];

        return self::serializeGraph([$tourSchema, $breadcrumbSchema]);
    }

    /**
     * Render HTML script tag for Destination Landing Page.
     */
    public static function renderForDestination(?Destination $destination): string
    {
        if (! $destination || (isset($destination->is_active) && ! $destination->is_active)) {
            return '';
        }

        $destSchema = DestinationSchema::make($destination);
        if ($destSchema === []) {
            return '';
        }

        $siteUrl = SeoHelper::siteUrl();
        $destUrl = route('destinations.show', ['slug' => $destination->slug]);
        $destName = AssetHelper::asString($destination->translate('name') ?: $destination->name);

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Destinations', 'item' => route('destinations.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $destName, 'item' => $destUrl],
            ],
        ];

        return self::serializeGraph([$destSchema, $breadcrumbSchema]);
    }

    /**
     * Helper to safely serialize array items into single clean JSON-LD script tag block.
     *
     * @param  array<int, mixed>  $graph
     */
    private static function serializeGraph(array $graph): string
    {
        $filtered = array_values(array_filter($graph, fn ($item) => is_array($item) && $item !== []));
        if ($filtered === []) {
            return '';
        }

        $json = json_encode($filtered, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return '<script type="application/ld+json">'."\n".$json."\n".'</script>';
    }
}
