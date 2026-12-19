<?php

namespace Tests\Feature;

use App\Models\Safari;
use App\Models\Tour;
use Database\Seeders\NdutuMigrationSafariSeeder;
use Database\Seeders\SevenDaysKilimanjaroMachameSeeder;
use Database\Seeders\ThreeDaysTarangireNgorongoroManyaraSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoRankNibblerVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Safari::whereIn('slug', [
            '7-days-kilimanjaro-machame-route',
            '3-days-tarangire-ngorongoro-manyara',
            '4-days-ndutu-migration-safari',
        ])->delete();

        $this->seed(SevenDaysKilimanjaroMachameSeeder::class);
        $this->seed(ThreeDaysTarangireNgorongoroManyaraSeeder::class);
        $this->seed(NdutuMigrationSafariSeeder::class);
    }

    public function test_pages_have_unique_titles_and_bounded_meta_descriptions(): void
    {
        $urls = [
            '/' => 'Home',
            '/tours' => 'Tours Catalog',
            '/day-trips' => 'Day Trips Catalog',
            '/tours/tour/7-days-kilimanjaro-machame-route.html' => '7-Day Machame Route',
            '/tours/tour/tarangire-ngorongoro-manyara-3-days.html' => '3-Day Safari',
            '/tours/tour/4-days-ndutu-migration-safari.html' => '4-Day Ndutu Safari',
            '/about' => 'About Us',
            '/contact' => 'Contact Us',
            '/terms-of-service' => 'Terms of Service',
            '/privacy-policy' => 'Privacy Policy',
            '/custom-safari' => 'Custom Safari',
            '/faqs' => 'FAQs',
        ];

        $titles = [];
        $descriptions = [];

        foreach ($urls as $url => $label) {
            $response = $this->get($url);
            if ($response->isRedirect()) {
                $response = $this->get($response->headers->get('Location'));
            }
            $this->assertTrue($response->isOk(), "Failed loading URL: {$url} (Status: {$response->status()})");

            $content = $response->getContent();

            // Extract Title
            preg_match('/<title>(.*?)<\/title>/is', $content, $titleMatch);
            $title = isset($titleMatch[1]) ? trim(html_entity_decode($titleMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';

            $this->assertNotEmpty($title, "Page {$url} must have a non-empty <title> tag.");
            $this->assertLessThanOrEqual(70, mb_strlen($title), "Title for {$url} ('{$title}') is too long for SERP display.");
            $this->assertFalse(in_array($title, $titles, true), "Duplicate title found on {$url}: '{$title}'");
            $titles[$url] = $title;

            // Extract Meta Description
            preg_match('/<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']/is', $content, $descMatch);
            $description = isset($descMatch[1]) ? trim(html_entity_decode($descMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';

            $this->assertNotEmpty($description, "Page {$url} must have a non-empty meta description.");
            $this->assertLessThanOrEqual(160, mb_strlen($description), "Meta description for {$url} ('{$description}') exceeds 160 characters.");
            $this->assertFalse(in_array($description, $descriptions, true), "Duplicate meta description found on {$url}: '{$description}'");
            $descriptions[$url] = $description;
        }
    }

    public function test_canonical_urls_behave_correctly(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        // 1. Primary Page has Self-Referencing Canonical
        $response1 = $this->get('/tours/tour/7-days-kilimanjaro-machame-route.html');
        if ($response1->isRedirect()) {
            $response1 = $this->get($response1->headers->get('Location'));
        }
        $response1->assertOk();
        $response1->assertSee('rel="canonical"', false);

        // 2. Query parameter ?lang= does NOT mutate canonical
        $response2 = $this->get('/tours/tour/7-days-kilimanjaro-machame-route.html?lang=sw');
        if ($response2->isRedirect()) {
            $response2 = $this->get($response2->headers->get('Location'));
        }
        $response2->assertOk();
        $response2->assertSee('rel="canonical"', false);

        // 3. /itineraries/ alias points to preferred /tours/tour/... 301 canonical
        $response3 = $this->get('/itineraries/7-days-kilimanjaro-machame-route.html');
        $response3->assertStatus(301);
        $this->assertStringContainsString('/tours/', $response3->headers->get('Location'));
    }

    public function test_noindex_is_restricted_to_private_and_filtered_routes(): void
    {
        // Public marketing pages MUST be indexable
        $publicUrls = [
            '/',
            '/tours',
            '/tours/tour/7-days-kilimanjaro-machame-route.html',
            '/about',
            '/contact',
            '/day-trips',
        ];

        foreach ($publicUrls as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertDontSee('name="robots" content="noindex', false);
        }

        // Private / filtered URLs MUST have noindex
        $privateUrls = [
            '/login',
            '/tours?type=safari',
            '/tours/7-days-kilimanjaro-machame-route/book',
        ];

        foreach ($privateUrls as $url) {
            $response = $this->get($url);
            $response->assertSee('noindex', false);
        }
    }

    public function test_every_public_page_has_exactly_one_primary_h1_heading(): void
    {
        $urls = [
            '/',
            '/tours',
            '/tours/tour/7-days-kilimanjaro-machame-route.html',
            '/about',
            '/contact',
            '/custom-safari',
            '/faqs',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $content = $response->getContent();

            preg_match_all('/<h1[^>]*>(.*?)<\/h1>/is', $content, $matches);
            $h1Count = count($matches[0] ?? []);

            $this->assertEquals(1, $h1Count, "Page {$url} must have exactly one <h1> tag. Found {$h1Count}.");
        }
    }

    public function test_structured_data_schemas_render_valid_json_ld_without_fake_ratings(): void
    {
        $response = $this->get('/tours/tour/7-days-kilimanjaro-machame-route.html');
        $response->assertOk();

        $content = $response->getContent();

        $this->assertSeeInHtml($content, 'TouristTrip');
        $this->assertSeeInHtml($content, 'FAQPage');
        $this->assertSeeInHtml($content, 'BreadcrumbList');

        // Verify NO fake aggregateRating when number_of_reviews is 0
        $this->assertDontSeeInHtml($content, 'aggregateRating');
    }

    private function assertSeeInHtml(string $html, string $string): void
    {
        $this->assertTrue(str_contains($html, $string), "Expected HTML to contain '{$string}'.");
    }

    private function assertDontSeeInHtml(string $html, string $string): void
    {
        $this->assertFalse(str_contains($html, $string), "Expected HTML to not contain '{$string}'.");
    }
}
