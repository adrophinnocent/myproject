<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://twinasafaris.com']);
        $this->app['url']->forceRootUrl('https://twinasafaris.com');
        $this->app['url']->forceScheme('https');
    }

    private function makeTour(): Tour
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari']);
        $destination = Destination::create([
            'name' => 'Serengeti', 'slug' => 'serengeti', 'is_active' => true,
        ]);

        return Tour::create([
            'title' => 'Luxury Serengeti Safari',
            'slug' => 'luxury-serengeti-safari',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'short_description' => 'A perfect Serengeti experience.',
            'description' => '<h2>Why this trip</h2><p>Great wildlife with local guides.</p>',
            'price' => 2500,
            'duration_days' => 5,
            'duration_nights' => 4,
            'is_published' => true,
            'departure_location' => 'Moshi',
            'inclusions' => ['Park fees', 'Professional guide'],
            'itinerary' => [
                ['title' => 'Day 1: Arrive in Arusha', 'description' => 'Transfer to your lodge.'],
            ],
        ]);
    }

    public function test_robots_txt_is_dynamic_and_never_blocks_search_engines(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $body = (string) $response->getContent();

        $this->assertStringContainsString('User-agent: *', $body);
        $this->assertStringContainsString('Allow: /', $body);
        $this->assertStringContainsString('Sitemap: https://twinasafaris.com/sitemap.xml', $body);
        $this->assertStringNotContainsString('User-agent: Googlebot', $body);
        $this->assertStringNotContainsString('User-agent: Bingbot', $body);
        $this->assertStringNotContainsString('Disallow: /tours', $body);
        $this->assertStringNotContainsString('Disallow: /blog', $body);
    }

    public function test_ai_crawler_groups_keep_all_private_rules(): void
    {
        $body = (string) $this->get('/robots.txt')->getContent();
        $crawlers = config('ai.crawlers');

        $this->assertIsArray($crawlers);
        foreach ($crawlers as $crawler) {
            $this->assertStringContainsString('User-agent: '.$crawler, $body);
        }

        // One wildcard group plus one group per AI crawler.
        $this->assertSame(count($crawlers) + 1, substr_count($body, 'Disallow: /admin/'));
        $this->assertSame(count($crawlers) + 1, substr_count($body, 'Disallow: /booking/'));
        $this->assertSame(count($crawlers) + 1, substr_count($body, 'Allow: /booking/policies'));
    }

    public function test_tour_markdown_endpoint_returns_accurate_plain_text(): void
    {
        $this->makeTour();

        $response = $this->get('/tours/tour/luxury-serengeti-safari.md');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $response->assertSee('# Luxury Serengeti Safari');
        $response->assertSee('Canonical page: https://twinasafaris.com/tours/tour/luxury-serengeti-safari.html', false);
        $response->assertSee('- Duration: 5 days', false);
        $response->assertSee('## Itinerary', false);
        $response->assertSee('### Day 1: Arrive in Arusha', false);
        $response->assertDontSee('<html', false);
        $response->assertHeader('Link', '<https://twinasafaris.com/tours/tour/luxury-serengeti-safari.html>; rel="canonical"');
    }

    public function test_wrong_tour_type_markdown_url_is_301_redirected(): void
    {
        $this->makeTour();

        $this->get('/tours/safari/luxury-serengeti-safari.md')
            ->assertStatus(301)
            ->assertRedirect('https://twinasafaris.com/tours/tour/luxury-serengeti-safari.md');
    }

    public function test_unpublished_tour_has_no_markdown_endpoint(): void
    {
        $this->makeTour()->update(['is_published' => false]);

        $this->get('/tours/tour/luxury-serengeti-safari.md')->assertNotFound();
    }

    public function test_accept_header_negotiates_markdown_without_changing_the_canonical_url(): void
    {
        $this->makeTour();

        $markdown = $this->get('/tours/tour/luxury-serengeti-safari.html', ['Accept' => 'text/markdown']);
        $markdown->assertOk();
        $markdown->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $markdown->assertSee('# Luxury Serengeti Safari');

        $html = $this->get('/tours/tour/luxury-serengeti-safari.html', ['Accept' => 'text/html,application/xhtml+xml']);
        $html->assertOk();
        $html->assertHeader('Content-Type', 'text/html; charset=utf-8');
        $html->assertSee('<link rel="canonical" href="https://twinasafaris.com/tours/tour/luxury-serengeti-safari.html">', false);
    }

    public function test_homepage_negotiates_markdown_when_requested(): void
    {
        $markdown = $this->get('/', ['Accept' => 'text/markdown']);
        $markdown->assertOk();
        $markdown->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $markdown->assertSee('# Twina Safaris & Tours', false);
        $markdown->assertSee('Canonical page: https://twinasafaris.com/');

        $html = $this->get('/', ['Accept' => 'text/html,application/xhtml+xml']);
        $html->assertOk();
        $html->assertHeader('Content-Type', 'text/html; charset=utf-8');
        $html->assertSee('<!DOCTYPE html>', false);
    }

    public function test_html_pages_advertise_canonical_markdown_and_sitemap_via_link_headers(): void
    {
        $this->makeTour();

        $response = $this->get('/tours/tour/luxury-serengeti-safari.html');
        $header = (string) $response->headers->get('Link');

        $this->assertStringContainsString('<https://twinasafaris.com/tours/tour/luxury-serengeti-safari.html>; rel="canonical"', $header);
        $this->assertStringContainsString('<https://twinasafaris.com/tours/tour/luxury-serengeti-safari.md>; rel="alternate"; type="text/markdown"', $header);
        $this->assertStringContainsString('<https://twinasafaris.com/sitemap.xml>; rel="sitemap"', $header);
        $this->assertStringContainsString('Accept', (string) $response->headers->get('Vary'));

        $home = $this->get('/');
        $this->assertStringContainsString('<https://twinasafaris.com/llms.txt>', (string) $home->headers->get('Link'));
    }

    public function test_destination_and_listing_markdown_endpoints(): void
    {
        $this->makeTour();

        $destination = $this->get('/destinations/serengeti.md');
        $destination->assertOk();
        $destination->assertSee('# Serengeti safari and tours');
        $destination->assertSee('## Best time to visit', false);
        $destination->assertSee('/tours/tour/luxury-serengeti-safari.md', false);

        foreach (['/tours.md', '/destinations.md', '/blog.md'] as $path) {
            $this->get($path)->assertOk()->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        }
    }

    public function test_blog_markdown_converts_html_to_readable_markdown(): void
    {
        $category = BlogCategory::create(['name' => 'Guides', 'slug' => 'guides']);
        BlogPost::create([
            'title' => 'Planning Guide',
            'slug' => 'planning-guide',
            'category_id' => $category->id,
            'excerpt' => 'Practical planning advice.',
            'content' => '<h2>When to go</h2><p>Read our <a href="/best-time-for-tanzania-safari">season guide</a>.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get('/blog/planning-guide.md');

        $response->assertOk();
        $response->assertSee('# Planning Guide');
        $response->assertSee('## When to go', false);
        $response->assertSee('[season guide](/best-time-for-tanzania-safari)', false);
        $response->assertDontSee('<h2>', false);
    }

    public function test_travel_guide_markdown_endpoint_reuses_published_guide_content(): void
    {
        $response = $this->get('/serengeti-safari.md');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $response->assertSee('Canonical page: https://twinasafaris.com/serengeti-safari', false);
        $response->assertSee('### How many days do I need for a Serengeti safari?', false);
        $response->assertSee('Contact:', false);
        $response->assertDontSee('<html', false);
    }

    public function test_llms_txt_is_current_and_links_machine_readable_content(): void
    {
        $this->makeTour();

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $response->assertSee('# Twina Safaris', false);
        $response->assertSee('## Tour categories', false);
        $response->assertSee('## Machine-readable formats', false);
        $response->assertSee('https://twinasafaris.com/tours.md', false);
        $response->assertSee('https://twinasafaris.com/skills/twinasafaris-safari-planning/SKILL.md', false);
        $response->assertSee('https://twinasafaris.com/about.md', false);
        $response->assertDontSee('twinasafaris.comhttps://', false);
        $response->assertSee('twinasafaris@gmail.com', false);
        $response->assertSee('+255 795 482 197', false);
        $response->assertDontSee('/booking/confirmation', false);
        $response->assertDontSee('/proposal/', false);
    }

    public function test_static_pages_have_webpage_and_breadcrumb_json_ld(): void
    {
        foreach (['/', '/about', '/contact', '/privacy-policy', '/terms-of-service', '/booking/policies', '/gallery', '/destinations'] as $path) {
            $page = $this->get($path);
            $page->assertOk();
            $body = (string) $page->getContent();
            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $body, $matches);

            $this->assertNotEmpty($matches[1], $path.' has no structured data');

            $types = [];
            foreach ($matches[1] as $json) {
                $data = json_decode(trim($json), true);
                $this->assertSame(JSON_ERROR_NONE, json_last_error(), $path.' has invalid JSON-LD');
                $roots = array_is_list($data) ? $data : [$data];

                foreach ($roots as $root) {
                    $this->assertSame('https://schema.org', $root['@context'] ?? null, $path.' has the wrong schema context');
                    $nodes = is_array($root['@graph'] ?? null) ? $root['@graph'] : [$root];
                    foreach ($nodes as $node) {
                        $types[] = $node['@type'] ?? null;
                    }
                }
            }

            $this->assertContains('WebPage', $types, $path.' has no WebPage node');
            if ($path !== '/') {
                $this->assertContains('BreadcrumbList', $types, $path.' has no breadcrumb');
            }
        }
    }

    public function test_markdown_urls_are_not_advertised_as_separate_sitemap_pages(): void
    {
        $this->makeTour();

        $body = (string) $this->get('/sitemap.xml')->getContent();

        $this->assertStringNotContainsString('.md<', $body);
        $this->assertStringNotContainsString('.md</loc>', $body);
        $this->assertStringContainsString('https://twinasafaris.com/tours', $body);
    }

    public function test_agent_skill_is_spec_valid_and_read_only(): void
    {
        $path = resource_path('skills/twinasafaris-safari-planning/SKILL.md');
        $this->assertFileExists($path);

        $contents = (string) file_get_contents($path);
        $this->assertMatchesRegularExpression('/^---\n(.*?)\n---\n/s', $contents, 'SKILL.md needs YAML frontmatter');

        preg_match('/^---\n(.*?)\n---\n/s', $contents, $frontmatter);
        $this->assertStringContainsString('name: twinasafaris-safari-planning', $frontmatter[1]);
        $this->assertStringContainsString('description:', $frontmatter[1]);
        $this->assertLessThanOrEqual(1024, strlen((string) preg_replace('/^description:\s*/m', '', $frontmatter[1])));
        $this->assertStringContainsString('llms.txt', $contents);
        $this->assertStringContainsString('Accept: text/markdown', $contents);
        $this->assertStringContainsString('There is no MCP endpoint', $contents);
    }

    public function test_agent_skill_is_served_with_a_markdown_content_type(): void
    {
        $response = $this->get('/skills/twinasafaris-safari-planning/SKILL.md');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertSee('# Twina Safaris trip planning', false);
        $response->assertSee('There is no MCP endpoint', false);
    }

    public function test_core_trust_pages_have_markdown_representations(): void
    {
        foreach (['about', 'contact', 'faqs', 'gallery'] as $page) {
            $response = $this->get('/'.$page.'.md');

            $response->assertOk();
            $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
            $response->assertSee('Canonical page: https://twinasafaris.com/'.$page, false);
            $response->assertDontSee('<html', false);
        }
    }

    public function test_ai_widget_does_not_claim_to_be_ai_without_an_openai_key(): void
    {
        config(['services.openai.key' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Twina Safari Concierge', false)
            ->assertDontSee('Twina AI Assistant', false);

        config(['services.openai.key' => 'sk-test']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Twina AI Assistant', false);
    }

    public function test_organization_schema_includes_business_identity_fields(): void
    {
        Setting::set('instagram_url', 'https://www.instagram.com/twinasafaris?utm_source=qr&igsh=tracking');

        $body = (string) $this->get('/')->getContent();
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $body, $matches);

        $organization = null;
        foreach ($matches[1] as $json) {
            $data = json_decode(trim($json), true);
            $nodes = is_array($data) && array_is_list($data) ? $data : [$data];
            foreach ($nodes as $node) {
                $type = $node['@type'] ?? null;
                if ($type === 'TravelAgency' || (is_array($type) && in_array('TravelAgency', $type, true))) {
                    $organization = $node;
                }
            }
        }

        $this->assertNotNull($organization, 'TravelAgency schema is missing');
        $this->assertSame('$$ - $$$', $organization['priceRange']);
        $this->assertSame('USD, EUR, GBP, TZS', $organization['currenciesAccepted']);
        $this->assertSame('Bank transfer, M-Pesa, Tigo Pesa, Airtel Money, Cash', $organization['paymentAccepted']);
        $this->assertSame('2010', $organization['foundingDate']);
        $this->assertSame(['English'], $organization['contactPoint']['availableLanguage']);
        $this->assertSame('https://twinasafaris.com/icons/icon-512.png', $organization['logo']['url']);
        $this->assertContains('https://www.instagram.com/twinasafaris', $organization['sameAs']);
        $this->assertStringNotContainsString('igsh', (string) json_encode($organization['sameAs']));
    }

    public function test_mcp_server_card_is_published_and_valid(): void
    {
        $response = $this->get('/.well-known/mcp/server-card.json');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/json; charset=utf-8');
        $response->assertJsonPath('name', 'Twina Safaris Tourism Booking Platform');
        $response->assertJsonPath('endpoints.llms', 'https://twinasafaris.com/llms.txt');

        $mcpJson = $this->get('/.well-known/mcp.json');
        $mcpJson->assertOk();
        $mcpJson->assertHeader('Content-Type', 'application/json; charset=utf-8');

        $this->get('/.well-known/ai-catalog.json')->assertNotFound();
        $this->get('/mcp')->assertNotFound();
    }
}
