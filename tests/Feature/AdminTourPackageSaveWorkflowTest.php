<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\RoomType;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTourPackageSaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Package Admin',
            'email' => 'workflow-admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }

    private function tour(): Tour
    {
        return Tour::create([
            'title' => 'Parent Safari Tour',
            'slug' => 'parent-safari-tour',
            'price' => 2000,
            'duration_days' => 5,
            'is_published' => true,
        ]);
    }

    /**
     * Mirrors what the browser actually posts from
     * resources/views/admin/tour-packages/partials/form.blade.php —
     * including blank optional numerics and the spare departure row.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function browserPayload(Tour $tour, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Workflow Complete Package',
            'tour_id' => (string) $tour->id,
            'safari_id' => '',
            'slug' => '',
            'tagline' => 'A complete workflow package',
            'short_description' => 'Short workflow description',
            'description' => 'Full workflow description',
            'selling_price' => '2500',
            'currency' => 'USD',
            'deposit_percentage' => '30',
            'adult_price' => '2400',
            'child_price' => '1500',
            'single_supplement' => '300',
            'highlights' => "Highlight one\nHighlight two",
            'inclusions' => "Inclusion one\nInclusion two",
            'exclusions' => 'Exclusion one',
            'what_to_bring' => 'Camera',
            'good_to_know' => 'Passport required',
            'faqs' => [['question' => 'Is pickup included?', 'answer' => 'Yes.']],
            'save_action' => 'draft',
            'is_private' => '1',
            'is_active' => '1',
            'is_featured' => '0',
            '_tab' => 'pricing',
            // Pickup / meeting-point / SEO fields from the form tabs.
            'pickup_options' => ['hotel_pickup'],
            'default_meeting_point_name' => 'Arusha Clock Tower',
            'meeting_point_address' => 'Clock Tower, Arusha',
            'meeting_point_latitude' => '-3.3869',
            'meeting_point_longitude' => '36.6829',
            'meeting_point_google_maps_url' => 'https://maps.example.com/x',
            'pickup_pricing_type' => 'additional_charge',
            'pickup_fee' => '25',
            'pickup_area_name' => 'Arusha Town',
            'pickup_time_info' => '07:00 AM',
            'dropoff_arrangements' => 'Hotel drop-off',
            'pickup_instructions' => 'Wait at the clock tower',
            'canonical_url' => 'https://twinasafaris.com/packages/workflow',
            'robots_indexing' => 'index, follow',
            'og_title' => 'Workflow OG Title',
            'og_description' => 'Workflow OG description',
            'og_image' => 'og.jpg',
            'focus_keyword' => 'serengeti safari',
            'meeting_point_type' => 'designated_meeting_point',
            'meeting_point_name' => 'Clock Tower',
            'meeting_point_city' => 'Arusha',
            // Spare blank departure row rendered by the form on create.
            'departures' => [
                ['id' => '', 'start_date' => '', 'end_date' => '', 'capacity' => '', 'internal_notes' => ''],
            ],
            'group_discount_mode' => 'inherit',
            'group_discount_combines_mode' => 'inherit',
            'child_pricing_mode' => 'inherit',
        ], $overrides);
    }

    public function test_create_form_supports_uploads_and_guards_submission(): void
    {
        $html = $this->actingAs($this->admin())->get(route('admin.tour-packages.create'))->getContent();

        $this->assertStringContainsString('enctype="multipart/form-data"', $html);
        $this->assertStringContainsString('id="tour-package-form"', $html);
        $this->assertStringContainsString('name="_submission_token"', $html);
        $this->assertStringContainsString('Saving…', $html);
        $this->assertStringContainsString('package-upload-warning', $html);
        $this->assertStringContainsString('maxFileUploads', $html);
    }

    public function test_browser_create_saves_complete_package_and_redirects_to_listing(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $tour = $this->tour();
        $lodge = Accommodation::create(['name' => 'Workflow Lodge', 'type' => 'lodge', 'category_level' => 'luxury', 'is_active' => true]);
        $roomType = RoomType::create(['name' => 'Double Room', 'max_occupants' => 2, 'is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->browserPayload($tour, [
            'cover_image_upload' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
            'gallery_uploads' => [UploadedFile::fake()->image('gallery.jpg', 1000, 700)],
            'translations' => ['sw' => ['name' => 'Kifurushi Kamili', 'description' => 'Maelezo ya Kiswahili']],
            'itinerary_days' => [[
                'title' => 'Arrival Day',
                'description' => 'Arrive and settle in.',
                'destination' => 'Arusha',
                'accommodation_id' => $lodge->id,
                'room_type_id' => $roomType->id,
                'activities' => "Airport pickup\nWelcome dinner",
                'is_overnight' => '1',
                'translations' => ['sw' => ['title' => 'Siku ya Kuwasili']],
            ]],
            'room_options' => [$roomType->id => ['enabled' => '1', 'supplement_price' => '150.00']],
            'departures' => [[
                'start_date' => '2026-09-01', 'end_date' => '2026-09-05', 'capacity' => '12', 'internal_notes' => 'September departure',
            ]],
            'group_discount_tiers' => [
                ['min_travelers' => '2', 'max_travelers' => '4', 'discount_percent' => '5'],
            ],
            'child_age_brackets' => [
                ['min_age' => '0', 'max_age' => '11', 'pricing_type' => 'percentage', 'value' => '50'],
            ],
        ]));

        $response->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHas('success', 'Tour package created successfully.');

        $package = TourPackage::where('name', 'Workflow Complete Package')->firstOrFail();

        $this->assertSame(['Highlight one', 'Highlight two'], $package->highlights);
        $this->assertSame(2500.0, (float) $package->selling_price);
        $this->assertSame('additional_charge', $package->pickup_pricing_type);
        $this->assertSame(['hotel_pickup'], $package->pickup_options);
        $this->assertSame('Arusha Clock Tower', $package->default_meeting_point_name);
        $this->assertSame('-3.3869000', (string) $package->meeting_point_latitude);
        $this->assertSame('Workflow OG Title', $package->og_title);
        $this->assertSame('serengeti safari', $package->focus_keyword);
        $this->assertSame('Clock Tower', $package->meeting_point_name);
        $this->assertStringStartsWith('packages/covers/', (string) $package->cover_image);
        Storage::disk('public')->assertExists($package->cover_image);
        $this->assertCount(1, $package->gallery);

        $this->assertSame(1, $package->itineraryDays()->count());
        $day = $package->itineraryDays()->firstOrFail();
        $this->assertSame($lodge->id, $day->accommodation_id);
        $this->assertSame($roomType->id, $day->room_type_id);
        $this->assertSame('Siku ya Kuwasili', $day->translations()->where('locale', 'sw')->firstOrFail()->title);
        $this->assertSame(1, $package->translations()->where('locale', 'sw')->count());
        $this->assertSame(1, $package->roomOptions()->count());
        $this->assertSame(1, $package->departures()->count());
        $this->assertCount(1, $package->child_age_brackets);

        // New package appears in the listing with its title and status.
        $this->actingAs($admin)
            ->get(route('admin.tour-packages.index'))
            ->assertOk()
            ->assertSee('Workflow Complete Package')
            ->assertSee('Draft');
    }

    public function test_missing_required_field_preserves_all_entered_data(): void
    {
        $admin = $this->admin();
        $tour = $this->tour();
        $roomType = RoomType::create(['name' => 'Double', 'max_occupants' => 2, 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.tour-packages.create'))
            ->post(route('admin.tour-packages.store'), $this->browserPayload($tour, [
                'selling_price' => '', // required price left blank
                'tagline' => 'Keep this tagline',
                'og_title' => 'Keep this OG title',
                'room_options' => [$roomType->id => ['enabled' => '1', 'supplement_price' => '321.50']],
                'departures' => [['start_date' => '2026-10-01', 'end_date' => '', 'capacity' => '9', 'internal_notes' => 'Keep these departure notes']],
                'itinerary_days' => [[
                    'title' => 'Keep this day title',
                    'description' => 'Keep this day description',
                    'accommodation_notes' => 'Keep accommodation notes',
                    'is_overnight' => '1',
                ]],
                'translations' => ['sw' => ['name' => 'Jina la Kiswahili', 'description' => 'Maelezo ya Kiswahili']],
                'faqs' => [['question' => 'Keep this FAQ question', 'answer' => 'Keep this FAQ answer']],
            ]));

        $response->assertRedirect(route('admin.tour-packages.create'))
            ->assertSessionHasErrors('selling_price');
        $this->assertSame(0, TourPackage::count());

        $html = $this->actingAs($admin)->get(route('admin.tour-packages.create'))->getContent();

        foreach ([
            'Keep this tagline', 'Keep this OG title', '321.50', '2026-10-01',
            'Keep these departure notes', 'Keep this day title', 'Keep this day description',
            'Keep accommodation notes', 'Jina la Kiswahili', 'Maelezo ya Kiswahili',
            'Keep this FAQ question', 'Keep this FAQ answer',
        ] as $needle) {
            $this->assertStringContainsString($needle, $html, "Lost entered data: {$needle}");
        }
    }

    public function test_blank_optional_numbers_do_not_break_the_save(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.tour-packages.store'), $this->browserPayload($this->tour(), [
            'name' => 'Blank Numerics Package',
            'deposit_percentage' => '',
            'adult_price' => '',
            'child_price' => '',
            'single_supplement' => '',
            'supplier_hotel_cost' => '',
            'park_fees_cost' => '',
            'duration_days' => '',
            'group_size_min' => '',
            'booking_deadline_days' => '',
        ]));

        $response->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Tour package created successfully.');

        $package = TourPackage::where('name', 'Blank Numerics Package')->firstOrFail();
        $this->assertSame(30.0, (float) $package->deposit_percentage);
        $this->assertNull($package->adult_price);
    }

    public function test_duplicate_submission_token_creates_only_one_package(): void
    {
        $admin = $this->admin();
        $tour = $this->tour();
        $payload = $this->browserPayload($tour, ['_submission_token' => 'test-token-12345']);

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $payload)
            ->assertRedirect(route('admin.tour-packages.index'));

        // Double-click / retried POST with the same token.
        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $payload)
            ->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHas('success', 'Tour package created successfully.');

        $this->assertSame(1, TourPackage::where('name', 'Workflow Complete Package')->count());

        // Refreshing the listing (PRG) does not recreate it either.
        $this->actingAs($admin)->get(route('admin.tour-packages.index'))->assertOk();
        $this->assertSame(1, TourPackage::where('name', 'Workflow Complete Package')->count());
    }

    public function test_update_workflow_still_works(): void
    {
        $admin = $this->admin();
        $tour = $this->tour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Updatable Package',
            'slug' => 'updatable-package',
            'selling_price' => 1000,
            'currency' => 'USD',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.tour-packages.update', $package), $this->browserPayload($tour, [
            'name' => 'Updatable Package Renamed',
            'selling_price' => '1800',
            'itinerary_days' => [['title' => 'Only day', 'is_overnight' => '1']],
        ]));

        $response->assertRedirect(route('admin.tour-packages.index'));
        $package->refresh();
        $this->assertSame('Updatable Package Renamed', $package->name);
        $this->assertSame(1800.0, (float) $package->selling_price);
        $this->assertSame(1, $package->itineraryDays()->count());
        $this->assertSame('Only day', $package->itineraryDays()->firstOrFail()->title);

        // A partial update that does not submit the itinerary/translations
        // sections must not erase them.
        $this->actingAs($admin)->put(route('admin.tour-packages.update', $package), [
            'name' => 'Partially Updated Package',
            'tour_id' => $tour->id,
            'selling_price' => 1900,
            'currency' => 'USD',
            'save_action' => 'draft',
        ])->assertRedirect(route('admin.tour-packages.index'));

        $package->refresh();
        $this->assertSame('Partially Updated Package', $package->name);
        $this->assertSame(1, $package->itineraryDays()->count());
        $this->assertSame('Only day', $package->itineraryDays()->firstOrFail()->title);
    }

    public function test_save_still_succeeds_when_newer_columns_are_missing(): void
    {
        // Simulate production where the meeting-point migration never ran.
        Schema::table('tour_packages', function ($table) {
            $table->dropColumn([
                'meeting_point_type', 'meeting_point_name', 'meeting_point_city', 'meeting_point_instructions',
                'pickup_available', 'pickup_included', 'pickup_type', 'pickup_coverage_area', 'pickup_additional_charges',
                'custom_pickup_location_name', 'custom_pickup_address', 'custom_pickup_google_maps_url', 'custom_pickup_instructions',
                'airport_name', 'airport_code', 'airport_flight_details_required', 'airport_transfer_included',
                'airport_transfer_additional_cost', 'arrival_meeting_instructions', 'guest_pickup_information',
            ]);
        });

        $response = $this->actingAs($this->admin())->post(
            route('admin.tour-packages.store'),
            $this->browserPayload($this->tour())
        );

        $response->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tour_packages', ['name' => 'Workflow Complete Package']);
        $this->assertStringContainsString('meeting_point_type', (string) session('success'));
    }
}
