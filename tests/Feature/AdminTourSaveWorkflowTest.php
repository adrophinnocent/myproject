<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTourSaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    /**
     * Browser-shaped payload: the real forms post languages_offered as a
     * comma string and inclusions/exclusions/what_to_bring/good_to_know as
     * one-item-per-line *_raw textareas.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function browserPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Workflow Serengeti Tour',
            'slug' => 'workflow-serengeti-tour',
            'category_id' => Category::create(['name' => 'Safari', 'slug' => 'safari'])->id,
            'destination_id' => Destination::create(['name' => 'Arusha', 'slug' => 'arusha'])->id,
            'short_description' => 'Short workflow tour description',
            'description' => 'Full workflow tour description',
            'price' => '2500',
            'child_price' => '1500',
            'duration_days' => '6',
            'duration_nights' => '5',
            'group_size_min' => '2',
            'group_size_max' => '8',
            'languages_offered' => 'English, Kiswahili',
            'inclusions_raw' => "Park fees\nGuide\nLunch",
            'exclusions_raw' => "International flights\nTips",
            'what_to_bring_raw' => "Camera\nWarm jacket",
            'good_to_know_raw' => 'Passport required',
            'internal_notes' => 'Confidential ops note: reconfirm lodge by Friday',
            'assigned_guide' => 'Senior Guide',
            'pickup_options' => ['hotel_pickup', 'airport_pickup'],
            'default_meeting_point_name' => 'Clock Tower',
            'meeting_point_latitude' => '-3.3869',
            'meeting_point_longitude' => '36.6829',
            'pickup_pricing_type' => 'included',
            'canonical_url' => 'https://twinasafaris.com/tours/workflow',
            'og_title' => 'Workflow OG Title',
            'focus_keyword' => 'workflow safari',
            'cancellation_policy' => 'Free cancellation 30 days before.',
            'refund_policy' => 'Full refund 30 days before.',
            'itinerary' => [[
                'title' => 'Arrival in Arusha',
                'description' => 'Meet and transfer to lodge.',
                'destination' => 'Arusha',
            ]],
            'extras' => [[
                'name' => 'Hot Air Balloon',
                'price' => '599',
                'price_type' => 'per_person',
            ]],
            'accommodation_options' => [[
                'name' => 'Standard Lodge',
                'price' => '1800',
            ]],
            'faqs' => [[
                'question' => 'Is pickup included?',
                'answer' => 'Yes, from your hotel.',
            ]],
            'route_stops' => [[
                'title' => 'Arusha Hotel',
                'day_number' => '1',
                'stop_type' => 'start',
                'latitude' => '-3.3869',
                'longitude' => '36.6829',
            ]],
            'translations' => [
                'sw' => [
                    'title' => 'Safari ya Workflow',
                    'short_description' => 'Maelezo mafupi',
                    'description' => 'Maelezo kamili',
                ],
            ],
        ], $overrides);
    }

    public function test_create_form_has_submission_guards(): void
    {
        $html = $this->actingAs($this->admin())->get(route('admin.tours.create'))->getContent();

        $this->assertStringContainsString('id="tour-form"', $html);
        $this->assertStringContainsString('name="_submission_token"', $html);
        $this->assertStringContainsString('enctype="multipart/form-data"', $html);
    }

    public function test_browser_create_saves_all_sections_and_reloads_in_edit(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.tours.store'), $this->browserPayload([
            'featured_image_upload' => UploadedFile::fake()->image('hero.jpg', 1200, 800),
            'gallery_images' => [UploadedFile::fake()->image('gallery.jpg', 1000, 700)],
        ]));

        $response->assertRedirect(route('admin.tours.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tours', [
            'title' => 'Workflow Serengeti Tour',
            'internal_notes' => 'Confidential ops note: reconfirm lodge by Friday',
            'default_meeting_point_name' => 'Clock Tower',
            'og_title' => 'Workflow OG Title',
            'focus_keyword' => 'workflow safari',
        ]);

        $tour = Tour::where('title', 'Workflow Serengeti Tour')->firstOrFail();

        $this->assertSame(['English', 'Kiswahili'], $tour->languages_offered);
        $this->assertSame(['Park fees', 'Guide', 'Lunch'], $tour->inclusions);
        $this->assertSame(['International flights', 'Tips'], $tour->exclusions);
        $this->assertSame(['Camera', 'Warm jacket'], $tour->what_to_bring);
        $this->assertSame(['hotel_pickup', 'airport_pickup'], $tour->pickup_options);
        $this->assertSame('Arrival in Arusha', $tour->itinerary[0]['title']);
        $this->assertSame('Hot Air Balloon', $tour->extras[0]['name']);
        $this->assertSame('Standard Lodge', $tour->accommodation_options[0]['name']);
        $this->assertSame('Is pickup included?', $tour->faqs[0]['question']);
        $this->assertSame(1, $tour->routeStops()->count());
        $this->assertSame(1, $tour->images()->count());
        $this->assertNotEmpty($tour->featured_image);
        Storage::disk('public')->assertExists($tour->featured_image);
        $this->assertSame('Safari ya Workflow', $tour->translations()->where('locale', 'sw')->firstOrFail()->title);
        $this->assertArrayNotHasKey('internal_notes', $tour->toArray());

        // Everything reloads in the edit form.
        $this->actingAs($admin)
            ->get(route('admin.tours.edit', $tour))
            ->assertOk()
            ->assertSee('Confidential ops note: reconfirm lodge by Friday')
            ->assertSee('English, Kiswahili')
            ->assertSee('Park fees')
            ->assertSee('Safari ya Workflow');
    }

    public function test_update_changes_fields_without_erasing_other_sections(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.tours.store'), $this->browserPayload())->assertRedirect(route('admin.tours.index'));
        $tour = Tour::where('title', 'Workflow Serengeti Tour')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.tours.update', $tour), $this->browserPayload([
            'title' => 'Workflow Serengeti Tour Renamed',
            'price' => '2700',
            'internal_notes' => 'Updated confidential note',
            'inclusions_raw' => "Park fees\nGuide\nLunch\nDinner",
        ]))->assertRedirect(route('admin.tours.index'));

        $tour->refresh();
        $this->assertSame('Workflow Serengeti Tour Renamed', $tour->title);
        $this->assertSame(2700.0, (float) $tour->price);
        $this->assertSame('Updated confidential note', $tour->internal_notes);
        $this->assertSame(['Park fees', 'Guide', 'Lunch', 'Dinner'], $tour->inclusions);
        // Untouched sections survive the update.
        $this->assertSame('Arrival in Arusha', $tour->itinerary[0]['title']);
        $this->assertSame('Hot Air Balloon', $tour->extras[0]['name']);
        $this->assertSame(1, $tour->routeStops()->count());
        $this->assertSame('Safari ya Workflow', $tour->translations()->where('locale', 'sw')->firstOrFail()->title);
    }

    public function test_failed_update_preserves_entered_values_in_edit_form(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.tours.store'), $this->browserPayload())->assertRedirect(route('admin.tours.index'));
        $tour = Tour::where('title', 'Workflow Serengeti Tour')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.tours.edit', $tour))
            ->put(route('admin.tours.update', $tour), $this->browserPayload([
                'price' => '', // required, forces validation failure
                'inclusions_raw' => 'Changed inclusion one',
                'languages_offered' => 'German, French',
                'translations' => ['sw' => ['title' => 'Changed Kiswahili Title', 'short_description' => 'Changed short', 'description' => 'Changed long']],
            ]))
            ->assertSessionHasErrors('price');

        // Edited values are still there when the form comes back.
        $this->actingAs($admin)
            ->get(route('admin.tours.edit', $tour))
            ->assertOk()
            ->assertSee('Changed inclusion one')
            ->assertSee('German, French')
            ->assertSee('Changed Kiswahili Title');

        $this->assertSame(['Park fees', 'Guide', 'Lunch'], $tour->fresh()->inclusions);
    }

    public function test_double_submission_token_creates_only_one_tour(): void
    {
        $admin = $this->admin();
        $payload = $this->browserPayload(['_submission_token' => 'tour-token-abc-123']);

        $this->actingAs($admin)->post(route('admin.tours.store'), $payload)
            ->assertRedirect(route('admin.tours.index'));

        $this->actingAs($admin)->post(route('admin.tours.store'), $payload)
            ->assertRedirect(route('admin.tours.index'));

        $this->assertSame(1, Tour::where('title', 'Workflow Serengeti Tour')->count());
    }

    public function test_admin_can_access_edit_form_by_slug_or_by_id(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.tours.store'), $this->browserPayload());
        $tour = Tour::where('title', 'Workflow Serengeti Tour')->firstOrFail();

        // Access via ID: /admin/tours/{id}/edit
        $this->actingAs($admin)
            ->get('/admin/tours/' . $tour->id . '/edit')
            ->assertOk()
            ->assertSee('Workflow Serengeti Tour');

        // Access via Slug: /admin/tours/{slug}/edit
        $this->actingAs($admin)
            ->get('/admin/tours/' . $tour->slug . '/edit')
            ->assertOk()
            ->assertSee('Workflow Serengeti Tour');
    }
}
