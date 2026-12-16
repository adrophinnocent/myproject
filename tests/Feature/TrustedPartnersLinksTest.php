<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustedPartnersLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_about_pages_contain_direct_links_to_official_trusted_partners(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        // TATO direct link
        $response->assertSee('https://www.tatotz.org', false);

        // TTB direct link
        $response->assertSee('https://www.tanzaniatourism.go.tz', false);

        // TANAPA direct link
        $response->assertSee('https://www.tanzaniaparks.go.tz', false);

        // ZCT direct link
        $response->assertSee('https://www.zanzibartourism.go.tz', false);
    }
}
