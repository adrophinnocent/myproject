<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTourAccommodationImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Setting::set('tour_enhancements_slugs', '');
        parent::tearDown();
    }

    public function test_admin_can_upload_an_image_for_an_accommodation_tier(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Image Upload Test Safari',
            'slug' => 'image-upload-test',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'duration_nights' => 2,
            'is_published' => false,
            'accommodation_options' => [],
        ]);

        $response = $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => $tour->title,
            'price' => 1185,
            'price_note' => 'From US$1,185 per adult',
            'duration_days' => 3,
            'accommodation_options' => [
                [
                    'id' => 'acc_upload_test',
                    'name' => 'E1',
                    'price' => 1185,
                    'existing_image' => '',
                    'is_active' => 1,
                    'is_default' => 1,
                    'hotels' => [
                        'day_0' => 'Hotel A',
                        'day_1' => 'Hotel A',
                        'day_2' => 'Lodge B',
                        'day_3' => 'None',
                    ],
                    'image_upload' => UploadedFile::fake()->image('lodge.jpg', 120, 120),
                ],
            ],
        ]);

        $response->assertRedirect();

        $tiers = $tour->refresh()->accommodation_options;
        $this->assertIsArray($tiers);
        $this->assertCount(1, $tiers);
        $this->assertStringContainsString('tours/accommodations/', (string) $tiers[0]['image']);
        $this->assertSame('From US$1,185 per adult', $tour->price_note);

        $path = str_replace(['/storage/', config('app.url').'/storage/'], '', (string) $tiers[0]['image']);
        $storedPath = 'tours/accommodations/'.basename($path);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_admin_can_edit_swahili_translation_array_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Translation Test Safari',
            'slug' => 'translation-test',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'is_published' => false,
        ]);

        $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => $tour->title,
            'price' => 1185,
            'duration_days' => 3,
            'translations' => [
                'sw' => [
                    'title' => 'Safari ya Siku 3',
                    'short_description' => 'Muhtasari wa Kiswahili',
                    'description' => '<p>Maelezo ya Kiswahili</p>',
                    'inclusions_json' => json_encode(['Ada za mbuga', 'Milo', 'Maji ya kunywa']),
                    'exclusions_json' => json_encode(['Ndege za kimataifa', 'Visa']),
                ],
            ],
        ])->assertRedirect();

        $translation = $tour->translations()->where('locale', 'sw')->firstOrFail();

        $this->assertSame('Safari ya Siku 3', $translation->title);
        $this->assertSame(['Ada za mbuga', 'Milo', 'Maji ya kunywa'], $translation->inclusions);
        $this->assertSame(['Ndege za kimataifa', 'Visa'], $translation->exclusions);
    }

    public function test_admin_edit_form_exposes_pending_panel_swahili_and_image_upload(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Draft Review Safari',
            'slug' => 'draft-review-safari',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'is_published' => false,
            'accommodation_options' => [
                [
                    'id' => 'acc_review_1',
                    'name' => 'E1',
                    'price' => 1185,
                    'hotels' => ['day_0' => 'Hotel A', 'day_1' => 'Hotel A', 'day_2' => 'Lodge B', 'day_3' => 'None'],
                    'image' => null,
                    'is_active' => true,
                    'is_default' => true,
                ],
            ],
        ]);

        Setting::set('tour_enhancements_slugs', $tour->slug);

        $response = $this->actingAs($admin)->get(route('admin.tours.edit', $tour));

        $response->assertOk();
        $response->assertSee('PENDING VERIFICATION', false);
        $response->assertSee('Kiswahili', false);
        $response->assertSee('image_upload', false);
        $response->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_admin_preview_is_restricted_noindex_and_draft_only(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Preview Test Safari',
            'slug' => 'preview-test-safari',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'is_published' => false,
        ]);

        $url = route('admin.tours.preview', $tour);

        $this->get($url)->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get($url)->assertForbidden();

        $response = $this->actingAs($admin)->get($url);
        $response->assertOk();
        $response->assertSee('DRAFT PREVIEW', false);
        $response->assertHeader('X-Robots-Tag');
        $this->assertStringContainsString('noindex', (string) $response->headers->get('X-Robots-Tag'));
        $this->assertStringNotContainsString('rel="canonical"', (string) $response->getContent());

        $tour->update(['is_published' => true]);
        $this->actingAs($admin)->get($url)->assertNotFound();
    }

    public function test_unpublished_tour_cannot_be_booked_by_guessed_slug(): void
    {
        $category = Category::create(['name' => 'Safari Tours', 'slug' => 'safari-tours']);

        $tour = Tour::create([
            'title' => 'Unpublished Booking Test',
            'slug' => 'unpublished-booking-test',
            'category_id' => $category->id,
            'price' => 1185,
            'currency' => 'USD',
            'duration_days' => 3,
            'is_published' => false,
        ]);

        $this->get('/tours/'.$tour->slug.'/book')->assertNotFound();
    }
}
