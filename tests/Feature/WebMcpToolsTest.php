<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebMcpToolsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_registers_webmcp_tools_on_page_load(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('registerWebMcpTools', $html);
        $this->assertStringContainsString('navigator.modelContext.registerTool', $html);
        $this->assertStringContainsString('searchTours', $html);
        $this->assertStringContainsString('requestCustomSafari', $html);
        $this->assertStringContainsString('getTourDetails', $html);
        $this->assertStringContainsString('toolname="searchTours"', $html);
        $this->assertStringContainsString('tooldescription=', $html);
    }

    public function test_custom_safari_form_has_webmcp_form_annotations(): void
    {
        $response = $this->get('/custom-safari');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('toolname="requestCustomSafari"', $html);
        $this->assertStringContainsString('tooldescription=', $html);
    }

    public function test_tours_listing_form_has_webmcp_form_annotations(): void
    {
        $response = $this->get('/tours');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('toolname="searchTours"', $html);
        $this->assertStringContainsString('tooldescription=', $html);
    }
}
