<?php

namespace App\Services\Seo;

use App\Helpers\AssetHelper;
use App\Helpers\SeoHelper;
use App\Models\Destination;

class DestinationSchema
{
    /**
     * Build standard Schema.org TouristDestination structured data for published destinations.
     * Returns empty array if destination is invalid/unpublished.
     *
     * @return array<string, mixed>
     */
    public static function make(?Destination $destination): array
    {
        if (! $destination || (isset($destination->is_active) && ! $destination->is_active)) {
            return [];
        }

        $siteUrl = SeoHelper::siteUrl();
        $destUrl = route('destinations.show', ['slug' => $destination->slug]);
        $imageUrl = $destination->featured_image ? asset('storage/'.$destination->featured_image) : AssetHelper::getOgImageUrl();

        $destName = AssetHelper::asString($destination->translate('name') ?: $destination->name);
        $destDesc = AssetHelper::asString($destination->translate('description') ?: $destination->description);

        $headline = SeoHelper::pageTitle($destination->meta_title ?: ($destName.' Safaris & Tours'), 'Twina Safaris', 110);
        $description = SeoHelper::contentDescription($destination->meta_description ?: $destDesc, 'Explore '.$destName.' with expert local guides from Twina Safaris.', 70, 160);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristDestination',
            '@id' => $destUrl.'#destination',
            'name' => $headline,
            'description' => $description,
            'image' => [
                '@type' => 'ImageObject',
                'url' => $imageUrl,
                'caption' => $destName,
            ],
            'containedInPlace' => [
                '@type' => 'Country',
                'name' => 'Tanzania',
            ],
            'touristType' => [
                'Wildlife Safari',
                'Nature & Wildlife',
            ],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '.article-intro'],
            ],
        ];
    }
}
