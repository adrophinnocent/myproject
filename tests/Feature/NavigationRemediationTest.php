<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationRemediationTest extends TestCase
{
    use RefreshDatabase;

    private function navigationSource(): string
    {
        return (string) file_get_contents(resource_path('views/public/partials/navigation.blade.php'));
    }

    private function footerSource(): string
    {
        return (string) file_get_contents(resource_path('views/public/partials/footer.blade.php'));
    }

    private function toursSource(): string
    {
        return (string) file_get_contents(resource_path('views/public/tours/index.blade.php'));
    }

    private function renderedFooter(string $html): string
    {
        $position = strpos($html, '<footer');

        $this->assertNotFalse($position, 'The rendered page is missing its footer.');

        return substr($html, $position);
    }

    private function publishedTour(string $title, string $slug): Tour
    {
        return Tour::create([
            'title' => $title,
            'slug' => $slug,
            'price' => 1200,
            'duration_days' => 5,
            'duration_nights' => 4,
            'is_published' => true,
        ]);
    }

    // T-07 ---------------------------------------------------------------

    public function test_tour_cards_do_not_show_fabricated_ratings_or_certification_claims(): void
    {
        $this->publishedTour('Unrated Safari', 'unrated-safari');

        $response = $this->get(route('tours.index'));

        $response->assertOk();
        $response->assertDontSee('Certified Guides');
        $response->assertDontSee('★ 5.0');
        $response->assertSee('New Tour');
    }

    public function test_tour_cards_show_a_rating_only_when_approved_reviews_exist(): void
    {
        $tour = $this->publishedTour('Reviewed Safari', 'reviewed-safari');

        $approved = new Review([
            'tour_id' => $tour->id,
            'rating' => 4,
            'content' => 'A wonderful trip.',
            'name' => 'Approved Guest',
        ]);
        $approved->is_approved = true;
        $approved->save();

        $pending = new Review([
            'tour_id' => $tour->id,
            'rating' => 1,
            'content' => 'A hidden draft review.',
            'name' => 'Unapproved Guest',
        ]);
        $pending->is_approved = false;
        $pending->save();

        $response = $this->get(route('tours.index'));

        $response->assertOk();
        $response->assertSee('★ 4.0 (1 review)');
        $response->assertDontSee('Certified Guides');
        $response->assertDontSee('★ 5.0');
        $response->assertDontSee('Unapproved Guest');
    }

    // T-12 ---------------------------------------------------------------

    public function test_navigation_touch_targets_meet_the_44_pixel_minimum_and_are_labelled(): void
    {
        $source = $this->navigationSource();

        // Top-bar currency/language toggles plus the hamburger toggle.
        $this->assertGreaterThanOrEqual(3, substr_count($source, 'min-h-[44px] min-w-[44px]'));
        // Top-bar dropdown links (currency and language).
        $this->assertGreaterThanOrEqual(2, substr_count($source, 'flex items-center min-h-[44px] px-4 py-2'));
        $this->assertStringContainsString('w-11 h-11 min-h-[44px] min-w-[44px]', $source);

        $this->assertSame(2, substr_count($source, 'aria-label="{{ __(\'Choose currency\') }}"'));
        $this->assertSame(2, substr_count($source, 'aria-label="{{ __(\'Choose language\') }}"'));
        $this->assertStringContainsString('aria-label="{{ __(\'Toggle navigation menu\') }}"', $source);
        $this->assertStringContainsString('aria-controls="mobile-menu"', $source);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('aria-label="Toggle navigation menu"', $html);
        $this->assertStringContainsString('aria-label="Choose currency"', $html);
        $this->assertStringContainsString('aria-label="Choose language"', $html);
    }

    // T-14 ---------------------------------------------------------------

    public function test_language_dropdowns_disclose_that_only_the_interface_is_translated(): void
    {
        $source = $this->navigationSource();
        $note = "{{ __('Interface language - tour content in English') }}";

        // One honest note in the desktop dropdown, one in the mobile drawer.
        $this->assertSame(2, substr_count($source, $note));
        $this->assertStringNotContainsString('hreflang', $source);

        // All seven existing session-based locale options are untouched.
        foreach (['en', 'de', 'fr', 'es', 'it', 'zh', 'nl'] as $locale) {
            $this->assertStringContainsString("'{$locale}'=>", $source);
        }

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Interface language - tour content in English', $html);
    }

    // T-13 ---------------------------------------------------------------

    public function test_owned_templates_use_high_contrast_brand_colours(): void
    {
        foreach ([$this->navigationSource(), $this->footerSource(), $this->toursSource()] as $source) {
            $this->assertStringNotContainsString('text-gold-600', $source);
            $this->assertStringNotContainsString('text-[#8A6D0B]', $source);
            $this->assertStringNotContainsString('text-[#b8920d]', $source);
            $this->assertStringNotContainsString('hover:text-white', $source);
        }

        $footer = $this->footerSource();
        // Every gold hover background is paired with dark text, never white text.
        $this->assertGreaterThan(0, substr_count($footer, 'hover:bg-gold-500'));
        $this->assertSame(
            substr_count($footer, 'hover:bg-gold-500'),
            substr_count($footer, 'hover:text-safari-dark')
        );
        $this->assertStringContainsString('text-gold-400', $this->navigationSource());
        $this->assertStringNotContainsString('text-gray-500', $footer);
    }

    // T-16 ---------------------------------------------------------------

    public function test_mobile_drawer_layers_above_the_top_bar_and_scrolls_independently(): void
    {
        $source = $this->navigationSource();

        // The fixed nav sits below a 44px top bar; the top bar itself must not
        // own a z-index stacking context that traps the nav dropdowns/drawer.
        $this->assertStringContainsString('fixed top-11 lg:top-11 left-0 right-0 z-50', $source);
        $this->assertStringNotContainsString('relative z-50', $source);
        $this->assertStringContainsString('z-[70]', $source);

        // Independent, viewport-aware scrolling with an iOS safe-area gutter.
        $this->assertStringContainsString('max-h-[calc(100dvh-116px)]', $source);
        $this->assertStringContainsString('overflow-y-auto overscroll-contain', $source);
        $this->assertStringContainsString('pb-[env(safe-area-inset-bottom)]', $source);
        $this->assertStringContainsString('id="mobile-menu"', $source);
    }

    public function test_navigation_layout_is_sensible_at_a_390px_viewport(): void
    {
        $source = $this->navigationSource();

        // Narrow screens get a full-width drawer, two-column switchers and
        // generous link rows instead of the hover-only desktop mega menu.
        $this->assertStringContainsString('lg:hidden bg-[#0a0703]/98', $source);
        $this->assertStringContainsString('left-0 right-0', $source);
        $this->assertStringContainsString('grid grid-cols-2 gap-2', $source);
        $this->assertStringContainsString('max-w-7xl mx-auto px-4 py-6 space-y-4', $source);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('id="mobile-menu"', $html);
        $this->assertStringContainsString('id="mobile-currency-menu"', $html);
        $this->assertStringContainsString('id="mobile-language-menu"', $html);
    }

    // T-17 ---------------------------------------------------------------

    public function test_footer_does_not_render_a_dead_tiktok_link(): void
    {
        Setting::set('tiktok_url', '#');

        $footer = $this->renderedFooter($this->get('/')->assertOk()->getContent());

        $this->assertStringNotContainsString('TikTok', $footer);
        $this->assertStringNotContainsString('tiktok_url', $footer);
        $this->assertStringNotContainsString('448 512', $footer); // TikTok icon path
    }

    public function test_footer_renders_tiktok_only_for_a_valid_http_url(): void
    {
        Setting::set('tiktok_url', 'https://www.tiktok.com/@twinasafaris');

        $footer = $this->renderedFooter($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('href="https://www.tiktok.com/@twinasafaris"', $footer);
        $this->assertStringContainsString('rel="noopener noreferrer"', $footer);
    }

    // T-22 ---------------------------------------------------------------

    public function test_navigation_label_matches_the_tours_destination_and_keeps_the_alias(): void
    {
        $source = $this->navigationSource();

        $this->assertSame(2, substr_count($source, "{{ __('All Tours') }}"));
        $this->assertStringNotContainsString("{{ __('Itineraries') }}", $source);
        // Two labelled links plus the Book Now CTAs also point at /tours.
        $this->assertGreaterThanOrEqual(2, substr_count($source, "href=\"{{ route('tours.index') }}\""));
        $this->assertTrue(app('router')->getRoutes()->hasNamedRoute('itineraries.index'));
    }

    // T-29 ---------------------------------------------------------------

    public function test_footer_email_is_plain_text_with_a_working_mailto_link(): void
    {
        $footer = $this->renderedFooter($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('mailto:twinasafaris@gmail.com', $footer);
        $this->assertStringContainsString('>twinasafaris@gmail.com</a>', $footer);

        foreach (['data-cfemail', '&#64;', 'atob(', 'String.fromCharCode'] as $obfuscation) {
            $this->assertStringNotContainsString($obfuscation, $footer);
        }
    }

    // T-30 ---------------------------------------------------------------

    public function test_no_results_state_shows_the_term_and_offers_next_steps(): void
    {
        $response = $this->get(route('tours.index', ['search' => 'ZZZNoSuchTour']));

        $response->assertOk();
        $response->assertSee('No tours match these filters');
        $response->assertSee('aria-live="polite"', false);
        $response->assertSee('ZZZNoSuchTour');
        $response->assertSee('We could not find a tour matching');
        $response->assertSee('Browse All Tours');
        $response->assertSee(route('trip-plan.index'));
        $response->assertSee('Plan a Custom Trip');
        $response->assertSee('Clear Filters');
    }

    public function test_no_results_state_escapes_the_entered_search_term(): void
    {
        $response = $this->get(route('tours.index', ['search' => '<script>alert(1)</script>']));

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
