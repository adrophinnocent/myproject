<?php

namespace Tests\Feature;

use App\Helpers\SeoHelper;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InternationalLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_is_default_language_and_priority_locales_are_supported(): void
    {
        $this->assertSame('en', config('app.locale'));
        $this->assertSame('en', SeoHelper::defaultLocale());

        $locales = SeoHelper::supportedLocales();
        foreach (['en', 'de', 'fr', 'es', 'it', 'zh', 'ru'] as $locale) {
            $this->assertContains($locale, $locales, "Locale {$locale} should be supported.");
        }

        $nativeLocales = SeoHelper::nativeLocales();
        $this->assertSame('English', $nativeLocales['en']['native']);
        $this->assertSame('Deutsch', $nativeLocales['de']['native']);
        $this->assertSame('Français', $nativeLocales['fr']['native']);
        $this->assertSame('Español', $nativeLocales['es']['native']);
        $this->assertSame('Italiano', $nativeLocales['it']['native']);
        $this->assertSame('简体中文', $nativeLocales['zh']['native']);
        $this->assertSame('Русский', $nativeLocales['ru']['native']);
    }

    public function test_language_switcher_updates_session_and_redirects_safely(): void
    {
        $response = $this->get(route('lang.switch', ['locale' => 'de', 'redirect' => '/tours']));
        $response->assertRedirect('/tours');
        $this->assertSame('de', session('locale'));

        // Switching back to default 'en' redirects to clean URL without ?lang=en
        $responseEn = $this->get(route('lang.switch', ['locale' => 'en', 'redirect' => '/tours']));
        $responseEn->assertRedirect('/tours');
        $this->assertSame('en', session('locale'));
    }

    public function test_tours_render_in_selected_locale_without_corrupting_prices_or_company_name(): void
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Serengeti Safari Expedition',
            'slug' => 'serengeti-expedition-'.Str::lower(Str::random(6)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1500.00,
            'duration_days' => 5,
            'is_published' => true,
        ]);

        $response = $this->get(route('tours.show', ['type' => 'tour', 'slug' => $tour->slug, 'lang' => 'de']));
        $response->assertOk();
        $response->assertSee('Twina Safaris & Tours');
        $response->assertSee('$1,500'); // Price preserved!
        $response->assertSee('Serengeti'); // Destination name preserved!
    }
}
