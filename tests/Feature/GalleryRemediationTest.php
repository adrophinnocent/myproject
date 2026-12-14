<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\User;
use Database\Seeders\GalleryPhotoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class GalleryRemediationTest extends TestCase
{
    use RefreshDatabase;

    private const COVER_TARANGIRE = 'gallery/vATWdwUGpcgy6gY3BuLSGQk7sK7x0BIFccc9dEeG.jpg';

    private const COVER_NGORONGORO = 'gallery/F5TMyBIQIFXQBFhp5xWqIO75mz1EweQy0OHmu4aK.png';

    /**
     * Only photographs that were visually checked against an album.
     */
    private const PHOTO_PATHS = [
        'gallery/i21mUIZGUk4KTuz4SD7ukgQJYkYuk7am7sW9GzFA.jpg',
        'gallery/rIfu0PKsbiPNmEU8pfaBHuWyPLlokJDt3rQcPyhd.png',
        'gallery/4hVFMUPWjB7l9lRxPtEwnqzREa6DWpbJgTpyZwKP.jpg',
        'gallery/taDALymlyHG9x4v1Rjg0X0kdUhRDVVkOrwrtgu43.webp',
        'gallery/0fQR80dbvUpcZzKpUYIQDdKsYbP5jlexfqcmFsdB.webp',
        'gallery/B7ZoJ1xOrlqqot8N5b1GcbinxbwCbb1Y6EUwypWe.jpg',
        'gallery/dAU3is2rtQYUnTvHoZjJltNtcpHBg3LpXgH1Nbn6.jpg',
        'gallery/bbNvdFquE3IqjrBpyLppSoMR7Ov0h2rVgVM3zj7l.jpg',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://twinasafaris.com']);
        $this->app['url']->forceRootUrl('https://twinasafaris.com');
        $this->app['url']->forceScheme('https');

        Storage::fake('public');
        foreach (array_merge([self::COVER_TARANGIRE, self::COVER_NGORONGORO], self::PHOTO_PATHS) as $path) {
            Storage::disk('public')->put($path, 'fake-image-bytes');
        }
    }

    private function makeAlbums(): void
    {
        $tarangire = GalleryAlbum::create([
            'name' => 'Tarangire',
            'slug' => 'tarangire',
            'description' => 'sdfgh',
            'cover_image' => self::COVER_TARANGIRE,
            'is_published' => true,
        ]);
        $tarangire->created_at = now()->addSecond();
        $tarangire->save();

        GalleryAlbum::create([
            'name' => 'Ngorongoro Crater',
            'slug' => 'ngorongoro',
            'description' => null,
            'cover_image' => self::COVER_NGORONGORO,
            'is_published' => true,
        ]);
    }

    public function test_seeder_attaches_only_verified_existing_photos_with_descriptive_alt_text(): void
    {
        $this->makeAlbums();

        $this->seed(GalleryPhotoSeeder::class);

        $tarangire = GalleryAlbum::where('slug', 'tarangire')->firstOrFail();
        $ngorongoro = GalleryAlbum::where('slug', 'ngorongoro')->firstOrFail();

        $this->assertCount(4, $tarangire->publishedImages);
        $this->assertCount(4, $ngorongoro->publishedImages);
        $this->assertSame([1, 2, 3, 4], $tarangire->publishedImages->pluck('sort_order')->all());
        $this->assertSame([1, 2, 3, 4], $ngorongoro->publishedImages->pluck('sort_order')->all());

        foreach ($tarangire->publishedImages->merge($ngorongoro->publishedImages) as $image) {
            $this->assertNotBlank($image->alt_text);
            $this->assertNotBlank($image->caption);
            $this->assertTrue($image->is_published);
        }

        $this->assertStringContainsString('acacia woodland', $tarangire->description);
        $this->assertStringContainsString('Maasai dancers', $ngorongoro->description);
        $this->assertSame(
            'Zebra herd and giraffes with a visitor photographing from a safari vehicle in Tarangire',
            $tarangire->cover_alt_text
        );
        $this->assertSame(
            'Hikers crossing a snow-covered mountain ridge beneath a red sunrise sky',
            $ngorongoro->cover_alt_text
        );

        // Kilimanjaro treks, stock art and photo collages are deliberately left
        // unassigned instead of being mislabelled as Tarangire/Ngorongoro.
        foreach ([
            'gallery/9thIff6iAUgw6YbrocmndkJo2PqQtTNelop2sJWf.png',
            'gallery/y1zXR4JdZ775BgSEhe929WadP9gIBYGlS6WLjnq4.jpg',
            'gallery/Gkr4H4JxdxJBmqZOE3wtmWW67T1vRrJTzhoyg6Gb.jpg',
            'gallery/uOPQepQf3JDIwtQhPpZ1yCUa4hXabDUAA2zLca1y.jpg',
            'gallery/N8rUBLHHd3J9FlzSA3F6qePeFkl1NXbTsuJm3GTf.png',
            'gallery/zcwErhd0aNLOz5apNf3M7nLYRFdiHaM5I5wWw4VZ.png',
        ] as $path) {
            $this->assertDatabaseMissing('gallery_images', ['image' => $path]);
        }

        // The remediation must not generate, download or copy any photo.
        $this->assertCount(10, Storage::disk('public')->allFiles('gallery'));
    }

    public function test_seeder_is_idempotent_and_skips_missing_files(): void
    {
        $this->makeAlbums();

        $this->seed(GalleryPhotoSeeder::class);
        $this->seed(GalleryPhotoSeeder::class);

        // Re-running must not duplicate photos or overwrite editorial edits.
        $this->assertDatabaseCount('gallery_images', 8);
        $method = new \ReflectionMethod(GalleryPhotoSeeder::class, 'photoExists');
        $method->setAccessible(true);
        $this->assertFalse($method->invoke(new GalleryPhotoSeeder, 'gallery/does-not-exist.webp'));
        $this->assertTrue($method->invoke(new GalleryPhotoSeeder, self::PHOTO_PATHS[0]));
    }

    public function test_gallery_index_shows_real_frame_counts_and_descriptive_cover_alt_text(): void
    {
        $this->makeAlbums();
        $this->seed(GalleryPhotoSeeder::class);

        $response = $this->get('/gallery');

        $response->assertOk()
            ->assertSee('4 Frames', false)
            ->assertSee('Zebra herd and giraffes with a visitor photographing from a safari vehicle in Tarangire', false)
            ->assertSee('Hikers crossing a snow-covered mountain ridge beneath a red sunrise sky', false)
            ->assertSee('<link rel="canonical" href="https://twinasafaris.com/gallery">', false);

        $this->assertOgImage($response, self::COVER_TARANGIRE);
    }

    public function test_album_page_shows_attached_images_alt_text_captions_and_og_metadata(): void
    {
        $this->makeAlbums();
        $this->seed(GalleryPhotoSeeder::class);

        $this->assertCount(4, GalleryAlbum::where('slug', 'tarangire')->firstOrFail()->publishedImages);

        $response = $this->get('/gallery/tarangire');

        $response->assertOk()
            ->assertSee('alt="African elephant feeding on green acacia leaves"', false)
            ->assertSee('alt="Leopard resting along a broad acacia branch against a blue sky"', false)
            ->assertSee('Leopard resting in an acacia tree')
            ->assertSee('<title>Tarangire Photo Gallery | Twina Safaris</title>', false)
            ->assertSee('<link rel="canonical" href="https://twinasafaris.com/gallery/tarangire">', false);

        $this->assertOgImage($response, self::COVER_TARANGIRE);
        $this->assertMatchesRegularExpression(
            '/<meta property="og:image:alt"\s+content="Zebra herd and giraffes with a visitor photographing from a safari vehicle in Tarangire">/',
            (string) $response->getContent()
        );
    }

    public function test_unpublished_images_are_not_shown_in_public_gallery(): void
    {
        $this->makeAlbums();
        $this->seed(GalleryPhotoSeeder::class);

        $hidden = GalleryImage::where('alt_text', 'Leopard resting along a broad acacia branch against a blue sky')->firstOrFail();
        $hidden->update(['is_published' => false]);

        $this->get('/gallery/tarangire')
            ->assertOk()
            ->assertDontSee($hidden->alt_text);

        $this->assertSame(3, GalleryAlbum::where('slug', 'tarangire')->firstOrFail()->publishedImages()->count());

        $this->get('/gallery')->assertOk()->assertSee('3 Frames', false);
    }

    public function test_empty_album_shows_a_clear_empty_state_and_is_not_indexed(): void
    {
        GalleryAlbum::create([
            'name' => 'Empty Collection',
            'slug' => 'empty-collection',
            'description' => 'A newly created collection with no photographs yet.',
            'is_published' => true,
        ]);

        $this->get('/gallery/empty-collection')
            ->assertOk()
            ->assertSee('No photos in this collection yet')
            ->assertHeader('X-Robots-Tag', 'noindex, follow, noarchive, nosnippet');

        $this->get('/gallery')->assertOk()->assertSee('0 Frames', false);
    }

    public function test_pages_have_unique_titles_descriptions_and_canonical_urls_without_padding(): void
    {
        $this->makeAlbums();
        $this->seed(GalleryPhotoSeeder::class);

        $pages = [];
        foreach (['/gallery', '/gallery/tarangire', '/gallery/ngorongoro'] as $path) {
            $body = (string) $this->get($path)->getContent();

            preg_match('/<title>(.*?)<\/title>/s', $body, $title);
            preg_match('/<meta name="description" content="(.*?)">/s', $body, $description);
            preg_match('/<link rel="canonical" href="(.*?)">/s', $body, $canonical);

            $this->assertNotEmpty($title[1] ?? null, $path.' has no title');
            $this->assertNotEmpty($description[1] ?? null, $path.' has no description');

            $pages[$path] = [
                'title' => html_entity_decode($title[1], ENT_QUOTES, 'UTF-8'),
                'description' => html_entity_decode($description[1], ENT_QUOTES, 'UTF-8'),
                'canonical' => $canonical[1] ?? '',
            ];

            $this->assertLessThanOrEqual(60, mb_strlen($pages[$path]['title']), $path.' title is too long');
            $this->assertLessThanOrEqual(158, mb_strlen($pages[$path]['description']), $path.' description is too long');
            $this->assertStringNotContainsString('Explore more safari', $pages[$path]['description']);
            $this->assertStringNotContainsString('sdfgh', $pages[$path]['description']);
        }

        $this->assertCount(3, array_unique(array_column($pages, 'title')), 'Titles must be unique');
        $this->assertCount(3, array_unique(array_column($pages, 'description')), 'Descriptions must be unique');
        $this->assertCount(3, array_unique(array_column($pages, 'canonical')), 'Canonical URLs must be unique');

        $this->assertStringContainsString('Tarangire', $pages['/gallery/tarangire']['description']);
        $this->assertStringContainsString('Ngorongoro Crater', $pages['/gallery/ngorongoro']['description']);
        $this->assertStringContainsString('acacia woodland', $pages['/gallery/tarangire']['description']);
        $this->assertSame('https://twinasafaris.com/gallery/tarangire', $pages['/gallery/tarangire']['canonical']);
        $this->assertSame('https://twinasafaris.com/gallery/ngorongoro', $pages['/gallery/ngorongoro']['canonical']);
    }

    public function test_admin_can_edit_alt_text_captions_and_visibility(): void
    {
        $this->makeAlbums();
        $this->seed(GalleryPhotoSeeder::class);

        $album = GalleryAlbum::where('slug', 'tarangire')->firstOrFail();
        $image = $album->publishedImages->firstOrFail();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.gallery.update', $album), [
            'name' => $album->name,
            'slug' => $album->slug,
            'description' => $album->description,
            'cover_alt_text' => 'Editor supplied cover description',
            'images' => [
                $image->id => [
                    'id' => $image->id,
                    'alt_text' => 'Editor supplied alt text',
                    'caption' => 'Editor supplied caption',
                    'is_published' => '0',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('gallery_images', [
            'id' => $image->id,
            'alt_text' => 'Editor supplied alt text',
            'caption' => 'Editor supplied caption',
            'is_published' => false,
        ]);
        $this->assertSame('Editor supplied cover description', $album->fresh()->cover_alt_text);
    }

    private function assertOgImage(TestResponse $response, string $path): void
    {
        $url = 'https://twinasafaris.com/storage/'.$path;

        $this->assertMatchesRegularExpression(
            '/<meta property="og:image"\s+content="'.preg_quote($url, '/').'">/',
            (string) $response->getContent()
        );
    }

    private function assertNotBlank(?string $value): void
    {
        $this->assertNotSame('', trim((string) $value));
    }
}
