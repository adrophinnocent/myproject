<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Database\Seeders\HoneymoonSafariBlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HoneymoonSafariBlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_honeymoon_safari_blog_article_seeds_and_renders_successfully(): void
    {
        $this->seed(HoneymoonSafariBlogSeeder::class);

        $post = BlogPost::where('slug', 'ultimate-tanzania-honeymoon-safari-guide')->first();
        $this->assertNotNull($post);
        $this->assertTrue((bool) $post->is_published);
        $this->assertEquals('The Ultimate Tanzania Honeymoon Safari Guide (2026/2027)', $post->meta_title);

        // Verify Public Blog Listing Page
        $indexResponse = $this->get('/blog');
        $indexResponse->assertOk();
        $indexResponse->assertSee('The Ultimate Tanzania Honeymoon Safari Guide');

        // Verify Single Blog Article Detail Page (.html SEO route)
        $showResponse = $this->get('/blog/' . $post->slug . '.html');
        $showResponse->assertOk();
        $showResponse->assertSee('The Ultimate Tanzania Honeymoon Safari Guide');
        $showResponse->assertSee('Why Tanzania Is One of Africa\'s Best Honeymoon Destinations', false);
        $showResponse->assertSee('Private Game Drives in the Serengeti', false);
        $showResponse->assertSee('View Honeymoon Tour Package ($1,672)', false);
    }
}
