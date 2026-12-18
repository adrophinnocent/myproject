<?php

namespace App\Services\Seo;

use App\Helpers\AssetHelper;
use App\Helpers\SeoHelper;
use App\Models\BlogPost;

class ArticleSchema
{
    /**
     * Build standard Schema.org BlogPosting structured data for published articles.
     * Returns empty array if the article is unpublished/draft.
     *
     * @return array<string, mixed>
     */
    public static function make(?BlogPost $post): array
    {
        if (! $post || ! $post->is_published) {
            return [];
        }

        $siteUrl = SeoHelper::siteUrl();
        $articleUrl = $siteUrl.'/blog/'.$post->slug;
        $imageUrl = $post->featured_image_url ?: AssetHelper::getOgImageUrl();
        $publisher = OrganizationSchema::make();

        $publishedAt = $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String();
        $modifiedAt = $post->updated_at->toIso8601String();

        $authorName = trim((string) ($post->author ?: 'Josephat Twina'));
        $authorUrl = $siteUrl.'/about';

        $headline = SeoHelper::pageTitle($post->meta_title ?: $post->title, 'Twina Safaris', 110);
        $description = SeoHelper::contentDescription($post->meta_description ?: $post->excerpt, $post->title.' travel guide from Twina Safaris.', 70, 160);

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            '@id' => $articleUrl.'#article',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $articleUrl,
            ],
            'headline' => $headline,
            'description' => $description,
            'image' => [
                '@type' => 'ImageObject',
                'url' => $imageUrl,
                'caption' => $post->title,
            ],
            'author' => [
                '@type' => 'Person',
                'name' => $authorName,
                'url' => $authorUrl,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $publisher['name'],
                'url' => $publisher['url'],
                'logo' => $publisher['logo'],
            ],
            'datePublished' => $publishedAt,
            'dateModified' => $modifiedAt,
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '.article-intro'],
            ],
        ];

        if (! empty($post->tags)) {
            $schema['keywords'] = implode(', ', (array) $post->tags);
        }

        return $schema;
    }
}
