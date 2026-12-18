<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Safari;
use App\Models\Tour;
use App\Services\Seo\ArticleSchema;
use App\Services\Seo\DestinationSchema;
use App\Services\Seo\OrganizationSchema;
use App\Services\Seo\SchemaGenerator;
use App\Services\Seo\TourSchema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvancedSeoSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_organization_website_and_webpage_schema(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('Organization', $html);
        $this->assertStringContainsString('Twina Safaris', $html);
        $this->assertStringContainsString('WebSite', $html);
        $this->assertStringContainsString('WebPage', $html);
        $this->assertStringContainsString('knowsAbout', $html);
        $this->assertStringContainsString('Serengeti National Park', $html);
        $this->assertStringContainsString('Ngorongoro Conservation Area', $html);
        $this->assertStringContainsString('Mount Kilimanjaro Trekking', $html);
        $this->assertStringContainsString('SpeakableSpecification', $html);
    }

    public function test_organization_schema_service_generates_verified_company_identity(): void
    {
        $schema = OrganizationSchema::make();

        $this->assertSame('https://schema.org', $schema['@context']);
        $this->assertSame('Twina Safaris', $schema['name']);
        $this->assertStringContainsString('twinasafaris.com', $schema['url']);
        $this->assertNotEmpty($schema['sameAs']);
        $this->assertContains('Tanzania Safaris', $schema['knowsAbout']);
        $this->assertContains('Serengeti National Park', $schema['knowsAbout']);
        $this->assertContains('Zanzibar Holidays', $schema['knowsAbout']);
    }

    public function test_published_blog_article_generates_valid_blogposting_schema(): void
    {
        $blogCat = \App\Models\BlogCategory::create(['name' => 'Safari Guides', 'slug' => 'safari-guides']);

        $post = BlogPost::create([
            'category_id' => $blogCat->id,
            'title' => 'Serengeti Migration Planning Guide',
            'slug' => 'serengeti-migration-planning-guide',
            'excerpt' => 'Discover the best season for Great Migration in Serengeti.',
            'content' => 'Full blog article content explaining Serengeti migration.',
            'is_published' => true,
            'published_at' => now()->subDays(5),
            'updated_at' => now()->subDays(1),
        ]);

        $schema = ArticleSchema::make($post);

        $this->assertSame('https://schema.org', $schema['@context']);
        $this->assertSame('BlogPosting', $schema['@type']);
        $this->assertStringContainsString('Serengeti Migration Planning Guide', $schema['headline']);
        $this->assertNotEmpty($schema['datePublished']);
        $this->assertNotEmpty($schema['dateModified']);
        $this->assertSame('Twina Safaris', $schema['publisher']['name']);
        $this->assertSame('SpeakableSpecification', $schema['speakable']['@type']);
        $this->assertSame(['h1', '.article-intro'], $schema['speakable']['cssSelector']);

        // Assert public webpage includes valid JSON-LD
        $response = $this->get('/blog/' . $post->slug . '.html');
        $response->assertOk();
        $response->assertSee('BlogPosting');
        $response->assertSee('BreadcrumbList');
    }

    public function test_unpublished_draft_blog_post_does_not_generate_schema(): void
    {
        $blogCat = \App\Models\BlogCategory::create(['name' => 'Draft Category', 'slug' => 'draft-category']);

        $draft = BlogPost::create([
            'category_id' => $blogCat->id,
            'title' => 'Draft Blog Post',
            'slug' => 'draft-blog-post',
            'content' => 'Draft blog content',
            'is_published' => false,
        ]);

        $schema = ArticleSchema::make($draft);
        $this->assertEmpty($schema);
    }

    public function test_published_tour_generates_tourist_trip_and_offer_schema(): void
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari']);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti']);

        $tour = Tour::create([
            'title' => '4 Days Serengeti Wildlife Safari',
            'slug' => '4-days-serengeti-wildlife-safari',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'short_description' => '4 days exploring Central Serengeti.',
            'description' => 'Full Serengeti safari itinerary.',
            'price' => 1890.00,
            'duration_days' => 4,
            'duration_nights' => 3,
            'is_published' => true,
            'itinerary' => [
                ['title' => 'Day 1: Arusha to Serengeti', 'description' => 'Drive to Serengeti.'],
                ['title' => 'Day 2: Full Day Serengeti', 'description' => 'Game drive in Seronera.'],
            ],
        ]);

        $schema = TourSchema::make($tour);

        $this->assertSame('https://schema.org', $schema['@context']);
        $this->assertSame('TouristTrip', $schema['@type']);
        $this->assertSame('P4D', $schema['duration']);
        $this->assertSame('1890.00', $schema['offers']['price']);
        $this->assertSame('USD', $schema['offers']['priceCurrency']);

        // Assert public tour webpage includes JSON-LD
        $response = $this->get('/tours/tour/' . $tour->slug . '.html');
        $response->assertOk();
        $response->assertSee('TouristTrip');
        $response->assertSee('1890.00');
    }

    public function test_unpublished_draft_tour_does_not_generate_schema(): void
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-draft']);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-draft']);

        $draft = Tour::create([
            'title' => 'Draft Safari Tour',
            'slug' => 'draft-safari-tour',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1500,
            'is_published' => false,
        ]);

        $schema = TourSchema::make($draft);
        $this->assertEmpty($schema);
    }

    public function test_destination_schema_generates_tourist_destination(): void
    {
        $destination = Destination::create([
            'name' => 'Serengeti National Park',
            'slug' => 'serengeti',
            'description' => 'Famous wildlife park in Tanzania.',
            'is_active' => true,
        ]);

        $schema = DestinationSchema::make($destination);

        $this->assertSame('https://schema.org', $schema['@context']);
        $this->assertSame('TouristDestination', $schema['@type']);
        $this->assertStringContainsString('Serengeti National Park', $schema['name']);
        $this->assertSame('Tanzania', $schema['containedInPlace']['name']);

        // Assert public destination page renders JSON-LD
        $response = $this->get('/destinations/' . $destination->slug);
        $response->assertOk();
        $response->assertSee('TouristDestination');
    }
}
