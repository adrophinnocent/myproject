<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetAndWidgetRemediationTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_layout_uses_local_build_without_tailwind_cdn(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('cdn.tailwindcss.com', $html);
        $this->assertStringNotContainsString('Playfair+Display', $html);
        $this->assertStringContainsString('Cormorant+Garamond', $html);
        $this->assertStringContainsString('Inter:wght', $html);

        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $this->assertIsArray($manifest);
        foreach ($manifest as $entry) {
            $this->assertFileExists(public_path('build/'.$entry['file']));
            $this->assertGreaterThan(0, filesize(public_path('build/'.$entry['file'])));
        }
    }

    public function test_chat_and_whatsapp_launchers_are_visible_without_a_js_fallback(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('wa.me/', $html);
        $this->assertStringContainsString('Toggle AI safari assistant', $html);
        $this->assertStringContainsString('<noscript>', $html);
        // x-cloak must not hide the whole widget container before Alpine boots.
        $this->assertStringNotContainsString('x-show="showWidgets"'."\n".'    x-cloak', $html);
        $this->assertStringContainsString('aria-controls="ai-chat-panel"', $html);
        $this->assertStringContainsString('role="log"', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
    }

    public function test_favicon_manifest_and_og_image_are_valid(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);
        $this->assertIsArray($manifest);
        $this->assertNotEmpty($manifest['icons']);
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
            $size = (int) explode('x', $icon['sizes'])[0];
            $info = getimagesize(public_path(ltrim($icon['src'], '/')));
            $this->assertSame($size, $info[0]);
        }
        $this->assertStringContainsString('og:image', $html);
        $this->assertStringContainsString('images/og-default.jpg', $html);
    }

    public function test_csp_is_not_duplicated_as_a_meta_tag(): void
    {
        $response = $this->get('/')->assertOk();
        $this->assertStringNotContainsString('http-equiv="Content-Security-Policy"', $response->getContent());
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
    }
}
