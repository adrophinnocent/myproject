<?php

namespace App\Services\Seo;

use App\Helpers\AssetHelper;
use App\Helpers\SeoHelper;
use App\Models\Safari;
use App\Models\Tour;

class TourSchema
{
    /**
     * Build standard Schema.org TouristTrip structured data for published tours/safaris.
     * Returns empty array if tour is unpublished/draft.
     *
     * @param  Tour|Safari|null  $tour
     * @return array<string, mixed>
     */
    public static function make($tour): array
    {
        if (! $tour || ! $tour->is_published) {
            return [];
        }

        $siteUrl = SeoHelper::siteUrl();
        $itemType = $tour->item_type ?? 'tour';
        $tourUrl = route('tours.show', ['type' => $itemType, 'slug' => $tour->slug]);
        $imageUrl = $tour->featured_image_url ?: AssetHelper::getOgImageUrl();
        $publisher = OrganizationSchema::make();

        $rawTitle = $tour->translate('title') ?: $tour->title;
        $titleStr = AssetHelper::asString($rawTitle);
        $rawDesc = $tour->translate('short_description') ?: $tour->short_description;
        $descStr = AssetHelper::asString($rawDesc);

        $headline = SeoHelper::pageTitle($tour->meta_title ?: $titleStr, 'Twina Safaris', 110);
        $description = SeoHelper::contentDescription($tour->meta_description ?: $descStr, 'Book your guided safari with local Tanzania experts Twina Safaris.', 70, 160);

        $itineraryItems = [];
        if (is_array($tour->itinerary)) {
            foreach ($tour->itinerary as $index => $day) {
                $dayTitle = is_array($day) ? ($day['title'] ?? ('Day '.($index + 1))) : 'Day '.($index + 1);
                $dayDesc = is_array($day) ? ($day['description'] ?? '') : (string) $day;

                $itineraryItems[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@type' => 'TouristAttraction',
                        'name' => $dayTitle,
                        'description' => strip_tags($dayDesc),
                    ],
                ];
            }
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            '@id' => $tourUrl.'#trip',
            'name' => $headline,
            'description' => $description,
            'image' => [
                '@type' => 'ImageObject',
                'url' => $imageUrl,
                'caption' => $titleStr,
            ],
            'touristType' => [
                'Wildlife Safari',
                'Adventure Traveler',
                'Family Safari',
            ],
            'duration' => 'P'.($tour->duration_days ?: 1).'D',
            'provider' => [
                '@type' => 'Organization',
                'name' => $publisher['name'],
                'url' => $publisher['url'],
                'logo' => $publisher['logo'],
            ],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '.article-intro'],
            ],
        ];

        if ($itineraryItems !== []) {
            $schema['itinerary'] = [
                '@type' => 'ItemList',
                'numberOfItems' => count($itineraryItems),
                'itemListElement' => $itineraryItems,
            ];
        }

        if ((float) $tour->price > 0) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => (string) number_format((float) $tour->price, 2, '.', ''),
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
                'url' => $tourUrl,
                'validFrom' => '2026-01-01',
                'offeredBy' => [
                    '@type' => 'Organization',
                    'name' => $publisher['name'],
                ],
            ];
        }

        return $schema;
    }
}
