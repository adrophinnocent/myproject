<?php

namespace Tests\Feature;

use App\Helpers\LocaleHelper;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\PackageItineraryDay;
use App\Models\RoomType;
use App\Models\Safari;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTourPackageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $this->app->setLocale('en');

        parent::tearDown();
    }

    public function test_admin_can_open_create_and_edit_forms_with_dynamic_translation_tabs(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Form Render Package',
            'tagline' => 'Parent-aware package',
            'selling_price' => 1800,
            'currency' => 'USD',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.create'))
            ->assertOk()
            ->assertSee('Build a complete guest package')
            ->assertSee('Leave blank to inherit content from the parent Tour.')
            ->assertSee('Kiswahili')
            ->assertSee('German');

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.edit', $package))
            ->assertOk()
            ->assertSee('Form Render Package')
            ->assertSee('Parent-aware package')
            ->assertSee('Leave blank to inherit content from the parent Tour.')
            ->assertSee('Day-by-day itinerary');
    }

    public function test_admin_can_create_publish_a_complete_guest_package(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $lodge = $this->createAccommodation();
        $roomType = $this->createRoomType();

        $response = $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Serengeti Luxury Lodges',
            'slug' => 'Serengeti Luxury Lodges',
            'tagline' => 'Seven days of private Serengeti comfort',
            'short_description' => 'A private lodge-based safari through the northern circuit.',
            'description' => '<p>Wake up to the sounds of the Serengeti.</p>',
            'highlights' => "Big Five sightings\nGreat Migration",
            'inclusions' => "Park fees\nProfessional guide\nFull-board lodging",
            'exclusions' => "International flights\nTips",
            'what_to_bring' => "Camera\nBinoculars\nWarm jacket",
            'good_to_know' => 'A yellow fever certificate may be required.',
            'faqs' => [
                ['question' => 'Is airport pickup included?', 'answer' => 'Yes, from Kilimanjaro Airport.'],
            ],
            'save_action' => 'publish',
            'cover_image_upload' => UploadedFile::fake()->image('package-cover.jpg', 1200, 800),
            'gallery_uploads' => [
                UploadedFile::fake()->image('gallery-one.jpg', 1000, 700),
                UploadedFile::fake()->image('gallery-two.jpg', 800, 600),
            ],
            'translations' => [
                'sw' => [
                    'name' => 'Kifurushi cha Kifahari Serengeti',
                    'tagline' => 'Siku saba za starehe ya Serengeti',
                    'description' => 'Safari ya faragha kwa malazi ya kifahari.',
                    'highlights' => "Wanyama wakubwa watano\nUhamiaji mkubwa",
                ],
                'de' => [
                    'name' => 'Serengeti Luxus-Lodges',
                    'description' => 'Eine private Safari durch den Norden Tansanias.',
                ],
            ],
            'itinerary_days' => [
                [
                    'title' => 'Arrival in Arusha',
                    'description' => 'Meet your guide and settle into the lodge.',
                    'destination' => 'Arusha',
                    'start_point' => 'Kilimanjaro Airport',
                    'end_point' => 'Arusha lodge',
                    'activities' => "Airport pickup\nWelcome dinner",
                    'accommodation_id' => $lodge->id,
                    'room_type_id' => $roomType->id,
                    'accommodation_notes' => 'Garden room with valley views.',
                    'meals' => ['Breakfast', 'Dinner'],
                    'meal_plan' => 'Half board',
                    'is_overnight' => '1',
                    'cover_image_upload' => UploadedFile::fake()->image('day-one.jpg', 1000, 700),
                    'translations' => [
                        'sw' => [
                            'title' => 'Kuwasili Arusha',
                            'description' => 'Kutana na mwongozo wako.',
                            'activities' => "Kuchukuliwa uwanja wa ndege\nChakula cha jioni",
                        ],
                    ],
                ],
                [
                    'title' => 'Serengeti game drives',
                    'description' => 'A full day exploring the central Serengeti.',
                    'destination' => 'Serengeti National Park',
                    'activities' => "Game drive\nPicnic lunch",
                    'is_overnight' => '0',
                    'gallery_uploads' => [
                        UploadedFile::fake()->image('day-two-gallery.jpg', 900, 600),
                    ],
                ],
            ],
            'room_options' => [
                $roomType->id => [
                    'enabled' => '1',
                    'supplement_price' => '150.00',
                ],
            ],
        ]));

        $response
            ->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('tour_packages', 1);

        $package = TourPackage::firstOrFail();

        $this->assertSame('Serengeti Luxury Lodges', $package->name);
        $this->assertSame('serengeti-luxury-lodges', $package->slug);
        $this->assertSame($tour->id, $package->tour_id);
        $this->assertNull($package->safari_id);
        $this->assertTrue($package->is_published);
        $this->assertTrue($package->is_active);
        $this->assertNotNull($package->published_at);
        $this->assertFalse($package->is_featured);
        $this->assertSame(['Big Five sightings', 'Great Migration'], $package->highlights);
        $this->assertSame(3200.0, (float) $package->selling_price);
        $this->assertSame(25.0, (float) $package->deposit_percentage);

        $this->assertStringStartsWith('packages/covers/', $package->cover_image);
        Storage::disk('public')->assertExists($package->cover_image);
        $this->assertCount(2, $package->gallery);
        foreach ($package->gallery as $galleryPath) {
            Storage::disk('public')->assertExists($galleryPath);
        }

        $this->assertSame(2, $package->itineraryDays()->count());
        $this->assertSame(2, $package->translations()->count());
        $this->assertSame(1, $package->roomOptions()->count());
        $this->assertSame(150.0, (float) $package->roomOptions()->first()->supplement_price);

        $firstDay = $package->itineraryDays()->where('day_number', 1)->firstOrFail();

        $this->assertSame('Arrival in Arusha', $firstDay->title);
        $this->assertSame($lodge->id, $firstDay->accommodation_id);
        $this->assertSame($roomType->id, $firstDay->room_type_id);
        $this->assertSame('Half board', $firstDay->meal_plan);
        $this->assertSame('Breakfast, Dinner', $firstDay->meals);
        $this->assertSame(['Airport pickup', 'Welcome dinner'], $firstDay->activities);
        $this->assertStringStartsWith('packages/itinerary/', $firstDay->cover_image);
        Storage::disk('public')->assertExists($firstDay->cover_image);
        $this->assertSame(
            'Kuwasili Arusha',
            $firstDay->translations()->where('locale', 'sw')->firstOrFail()->title,
        );

        $secondDay = $package->itineraryDays()->where('day_number', 2)->firstOrFail();

        $this->assertFalse($secondDay->is_overnight);
        $this->assertCount(1, $secondDay->gallery_images);
        Storage::disk('public')->assertExists($secondDay->gallery_images[0]);

        $this->assertSame(
            'Kifurushi cha Kifahari Serengeti',
            $package->translations()->where('locale', 'sw')->firstOrFail()->name,
        );
    }

    public function test_package_is_saved_as_a_draft_by_default(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Unpublished Draft Package',
                'save_action' => 'draft',
            ]))
            ->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'Unpublished Draft Package')->firstOrFail();

        $this->assertFalse($package->is_published);
        $this->assertTrue($package->is_active);
        $this->assertNull($package->published_at);
    }

    public function test_admin_can_update_content_and_reorder_or_remove_itinerary_days(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Original Package',
            'slug' => 'original-package',
            'selling_price' => 2000,
            'currency' => 'USD',
        ]);

        $first = PackageItineraryDay::create([
            'tour_package_id' => $package->id,
            'day_number' => 1,
            'title' => 'Old first day',
        ]);

        $second = PackageItineraryDay::create([
            'tour_package_id' => $package->id,
            'day_number' => 2,
            'title' => 'Old second day',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.tour-packages.update', $package), $this->packagePayload($tour, [
            'name' => 'Updated Package Name',
            'slug' => 'updated-package-name',
            'tagline' => 'Updated tagline',
            'description' => 'Updated description',
            'itinerary_days' => [
                [
                    'id' => $second->id,
                    'title' => 'New first day',
                    'description' => 'The old second day moved up.',
                ],
                [
                    'id' => $first->id,
                    'title' => 'New second day',
                    'description' => 'The old first day moved down.',
                ],
            ],
        ]));

        $response
            ->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHas('success');

        $package->refresh();

        $this->assertSame('Updated Package Name', $package->name);
        $this->assertSame('updated-package-name', $package->slug);
        $this->assertSame('Updated description', $package->description);

        $days = $package->itineraryDays()->get();

        $this->assertCount(2, $days);
        $this->assertSame(1, $days[0]->day_number);
        $this->assertSame('New first day', $days[0]->title);
        $this->assertSame(1, $days[0]->sort_order);
        $this->assertSame(2, $days[1]->day_number);
        $this->assertSame('New second day', $days[1]->title);
        $this->assertSame(2, $days[1]->sort_order);

        // Saving only one day removes the day that is no longer part of the package.
        $this->actingAs($admin)->put(route('admin.tour-packages.update', $package), $this->packagePayload($tour, [
            'name' => 'Updated Package Name',
            'itinerary_days' => [
                ['title' => 'Only remaining day'],
            ],
        ]))->assertRedirect(route('admin.tour-packages.index'));

        $this->assertSame(1, $package->fresh()->itineraryDays()->count());
        $this->assertDatabaseHas('package_itinerary_days', [
            'tour_package_id' => $package->id,
            'day_number' => 1,
            'title' => 'Only remaining day',
        ]);
    }

    public function test_english_and_optional_translations_are_stored_and_fall_back_per_field(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'English Master Package',
            'description' => 'English master description',
            'inclusions' => "English inclusion one\nEnglish inclusion two",
            'translations' => [
                'sw' => [
                    'name' => 'Kifurushi cha Kiswahili',
                    'tagline' => 'Kauli mbiu ya Kiswahili',
                    'description' => 'Maelezo ya Kiswahili',
                ],
                'de' => [
                    'name' => 'Deutsches Paket',
                    'description' => 'Deutsche Beschreibung',
                ],
                'fr' => [
                    // A name alone is not enough to advertise a language.
                    'name' => 'Forfait français',
                ],
            ],
        ]))->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'English Master Package')->firstOrFail();

        $this->assertSame(3, $package->translations()->count());
        $this->assertSame(
            ['English', 'Kiswahili', 'German'],
            array_map(fn (string $locale) => LocaleHelper::label($locale), $package->availableTranslationLocales()),
        );

        $this->app->setLocale('sw');
        $package = $package->fresh();

        $this->assertSame('Kifurushi cha Kiswahili', $package->translate('name'));
        $this->assertSame('Kauli mbiu ya Kiswahili', $package->getTagline());
        $this->assertSame('Maelezo ya Kiswahili', $package->getDescription());
        // Swahili inclusions are blank, so the English package list is used.
        $this->assertSame(['English inclusion one', 'English inclusion two'], $package->getInclusions());

        $this->app->setLocale('de');
        $package = $package->fresh();

        $this->assertSame('Deutsches Paket', $package->translate('name'));
        $this->assertSame('Deutsche Beschreibung', $package->getDescription());
        // The German row has no tagline, so it falls back to the English one.
        $this->assertSame('A complete guest package', $package->getTagline());

        $this->app->setLocale('fr');
        $package = $package->fresh();

        // The French row exists but is incomplete, so the language is not advertised.
        $this->assertNotContains('fr', $package->availableTranslationLocales());
        // Partial rows still resolve their filled fields, while blank fields fall back.
        $this->assertSame('Forfait français', $package->translate('name'));
        $this->assertSame('English master description', $package->getDescription());
    }

    public function test_admin_can_toggle_publication_and_featured_state(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Toggle Package',
            'selling_price' => 1000,
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.toggle-publish', $package))
            ->assertRedirect();

        $package->refresh();
        $this->assertTrue($package->is_published);
        $this->assertTrue($package->is_active);
        $this->assertNotNull($package->published_at);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.toggle-publish', $package))
            ->assertRedirect();

        $package->refresh();
        $this->assertFalse($package->is_published);
        $this->assertNull($package->published_at);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.toggle-feature', $package))
            ->assertRedirect();

        $this->assertTrue($package->fresh()->is_featured);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.toggle-feature', $package))
            ->assertRedirect();

        $this->assertFalse($package->fresh()->is_featured);
    }

    public function test_admin_can_reorder_packages_from_the_listing(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $first = TourPackage::create(['tour_id' => $tour->id, 'name' => 'First Package', 'sort_order' => 1]);
        $second = TourPackage::create(['tour_id' => $tour->id, 'name' => 'Second Package', 'sort_order' => 2]);
        $third = TourPackage::create(['tour_id' => $tour->id, 'name' => 'Third Package', 'sort_order' => 3]);

        $this->actingAs($admin)->post(route('admin.tour-packages.reorder'), [
            'sort_order' => [
                $first->id => 30,
                $second->id => 10,
                $third->id => 20,
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(30, $first->fresh()->sort_order);
        $this->assertSame(10, $second->fresh()->sort_order);
        $this->assertSame(20, $third->fresh()->sort_order);
    }

    public function test_admin_can_duplicate_a_package_as_a_safe_draft(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $roomType = $this->createRoomType();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Duplicate Source',
            'slug' => 'duplicate-source',
            'description' => 'Source description',
            'selling_price' => 1800,
            'currency' => 'USD',
            'is_published' => true,
            'published_at' => now(),
            'is_featured' => true,
            'internal_notes' => 'Private source notes',
        ]);

        $package->translations()->create([
            'locale' => 'sw',
            'name' => 'Chanzo cha Nakala',
            'description' => 'Maelezo ya chanzo',
        ]);

        $day = $package->itineraryDays()->create([
            'day_number' => 1,
            'title' => 'Source day',
        ]);

        $day->translations()->create([
            'locale' => 'sw',
            'title' => 'Siku ya chanzo',
        ]);

        $package->roomOptions()->create([
            'room_type_id' => $roomType->id,
            'supplement_price' => 99,
            'is_available' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.duplicate', $package))
            ->assertRedirect();

        $copy = TourPackage::where('name', 'Duplicate Source (Copy)')->firstOrFail();

        $this->assertNotSame($package->id, $copy->id);
        $this->assertNotSame($package->slug, $copy->slug);
        $this->assertFalse($copy->is_published);
        $this->assertNull($copy->published_at);
        $this->assertFalse($copy->is_featured);
        $this->assertSame($tour->id, $copy->tour_id);
        $this->assertSame('Source description', $copy->description);
        $this->assertSame('Private source notes', $copy->internal_notes);
        $this->assertSame(1, $copy->translations()->count());
        $this->assertSame(1, $copy->itineraryDays()->count());
        $this->assertSame(1, $copy->roomOptions()->count());
        $this->assertSame(
            'Siku ya chanzo',
            $copy->itineraryDays()->firstOrFail()->translations()->where('locale', 'sw')->firstOrFail()->title,
        );
    }

    public function test_booked_packages_cannot_be_deleted_or_moved_to_a_new_parent(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $otherTour = Tour::create([
            'title' => 'Other Tour',
            'slug' => 'other-tour',
            'price' => 1500,
            'duration_days' => 4,
            'is_published' => true,
        ]);

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Booked Package',
            'slug' => 'booked-package',
            'selling_price' => 1200,
            'currency' => 'USD',
        ]);

        $package->itineraryDays()->create(['day_number' => 1, 'title' => 'Booked day']);
        $package->translations()->create(['locale' => 'sw', 'name' => 'Kifurushi kilichowekwa']);

        $booking = Booking::create([
            'tour_id' => $tour->id,
            'first_name' => 'Booked',
            'last_name' => 'Guest',
            'email' => 'booked@example.com',
            'number_of_adults' => 1,
            'travel_date' => now()->addDays(20),
            'total_price' => 1200,
        ]);
        $booking->tour_package_id = $package->id;
        $booking->save();

        $this->actingAs($admin)
            ->delete(route('admin.tour-packages.destroy', $package))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tour_packages', ['id' => $package->id]);

        $this->actingAs($admin)
            ->put(route('admin.tour-packages.update', $package), $this->packagePayload($otherTour, [
                'name' => 'Booked Package',
            ]))
            ->assertSessionHasErrors('tour_id');

        $this->assertSame($tour->id, $package->fresh()->tour_id);

        $booking->delete();

        $this->actingAs($admin)
            ->delete(route('admin.tour-packages.destroy', $package))
            ->assertRedirect(route('admin.tour-packages.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('tour_packages', ['id' => $package->id]);
        $this->assertDatabaseMissing('package_itinerary_days', ['tour_package_id' => $package->id]);
        $this->assertDatabaseMissing('tour_package_translations', ['tour_package_id' => $package->id]);
    }

    public function test_package_management_is_restricted_to_admins(): void
    {
        $tour = $this->createTour();

        $this->get(route('admin.tour-packages.index'))
            ->assertRedirect(route('login'));

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get(route('admin.tour-packages.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Unauthorized Package',
            ]))
            ->assertForbidden();

        $this->assertDatabaseMissing('tour_packages', ['name' => 'Unauthorized Package']);
    }

    public function test_package_validation_rejects_invalid_parents_slugs_locales_and_faqs(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $otherTour = Tour::create([
            'title' => 'Second Parent Tour',
            'slug' => 'second-parent-tour',
            'price' => 1800,
            'duration_days' => 3,
            'is_published' => true,
        ]);
        $safari = Safari::create([
            'title' => 'Parent Safari',
            'slug' => 'parent-safari',
            'price' => 2000,
            'duration_days' => 5,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'No Parent Package',
                'tour_id' => null,
                'safari_id' => null,
            ]))
            ->assertSessionHasErrors('tour_id');

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Two Parents Package',
                'safari_id' => $safari->id,
            ]))
            ->assertSessionHasErrors('safari_id');

        $this->assertDatabaseMissing('tour_packages', ['name' => 'No Parent Package']);
        $this->assertDatabaseMissing('tour_packages', ['name' => 'Two Parents Package']);

        TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Existing Slug Package',
            'slug' => 'shared-package',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Duplicate Slug Package',
                'slug' => 'shared-package',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseMissing('tour_packages', ['name' => 'Duplicate Slug Package']);

        // The same slug is valid under a different parent.
        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($otherTour, [
                'name' => 'Different Parent Slug Package',
                'slug' => 'shared-package',
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.tour-packages.index'));

        $this->assertDatabaseHas('tour_packages', [
            'name' => 'Different Parent Slug Package',
            'tour_id' => $otherTour->id,
            'slug' => 'shared-package',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Unsupported Locale Package',
                'translations' => [
                    'xx' => ['name' => 'Unsupported', 'description' => 'Not allowed'],
                ],
            ]))
            ->assertSessionHasErrors('translations');

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Incomplete FAQ Package',
                'faqs' => [
                    ['question' => 'Only a question?', 'answer' => ''],
                ],
            ]))
            ->assertSessionHasErrors('faqs.0.question');

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Invalid Currency Package',
                'currency' => 'CAD',
            ]))
            ->assertSessionHasErrors('currency');

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Missing Price Package',
                'selling_price' => null,
            ]))
            ->assertSessionHasErrors('selling_price');

        $this->assertDatabaseMissing('tour_packages', ['name' => 'Unsupported Locale Package']);
        $this->assertDatabaseMissing('tour_packages', ['name' => 'Incomplete FAQ Package']);
        $this->assertDatabaseMissing('tour_packages', ['name' => 'Invalid Currency Package']);
        $this->assertDatabaseMissing('tour_packages', ['name' => 'Missing Price Package']);
    }

    public function test_accommodation_and_room_assignments_must_reference_existing_records(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $lodge = $this->createAccommodation();
        $roomType = $this->createRoomType();

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Assigned Accommodation Package',
                'itinerary_days' => [
                    [
                        'title' => 'Lodge night',
                        'accommodation_id' => $lodge->id,
                        'room_type_id' => $roomType->id,
                    ],
                ],
                'room_options' => [
                    $roomType->id => ['enabled' => '1', 'supplement_price' => '75.50'],
                ],
            ]))
            ->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'Assigned Accommodation Package')->firstOrFail();

        $this->assertDatabaseHas('package_itinerary_days', [
            'tour_package_id' => $package->id,
            'accommodation_id' => $lodge->id,
            'room_type_id' => $roomType->id,
        ]);
        $this->assertDatabaseHas('package_room_options', [
            'tour_package_id' => $package->id,
            'room_type_id' => $roomType->id,
            'supplement_price' => 75.50,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Invalid Accommodation Package',
                'itinerary_days' => [
                    ['title' => 'Missing lodge', 'accommodation_id' => 999999],
                ],
            ]))
            ->assertSessionHasErrors('itinerary_days.0.accommodation_id');

        $this->assertDatabaseMissing('tour_packages', ['name' => 'Invalid Accommodation Package']);
    }

    public function test_package_images_are_validated_and_store_paths_are_rendered(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)
            ->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
                'name' => 'Small Image Package',
                'cover_image_upload' => UploadedFile::fake()->image('too-small.jpg', 200, 150),
            ]))
            ->assertSessionHasErrors('cover_image_upload');

        $this->assertDatabaseMissing('tour_packages', ['name' => 'Small Image Package']);

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Image URL Package',
            'cover_image' => '/storage/packages/cover.jpg',
        ]);

        $this->assertSame(url('/storage/packages/cover.jpg'), $package->imageUrl('/storage/packages/cover.jpg'));
        $this->assertSame(url('/storage/packages/cover.jpg'), $package->getImageUrls()[0]);
    }

    public function test_admin_preview_renders_translated_content_and_never_exposes_costs(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $package = TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Preview Package',
            'slug' => 'preview-package',
            'description' => 'English preview description',
            'selling_price' => 2200,
            'currency' => 'USD',
            'supplier_hotel_cost' => 900,
            'park_fees_cost' => 100,
            'internal_notes' => 'Only for the operations team',
        ]);

        $package->translations()->create([
            'locale' => 'sw',
            'name' => 'Kifurushi cha Onyesho',
            'description' => 'Maelezo ya onyesho',
        ]);

        $day = $package->itineraryDays()->create([
            'day_number' => 1,
            'title' => 'English preview day',
        ]);

        $day->translations()->create([
            'locale' => 'sw',
            'title' => 'Siku ya onyesho',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.tour-packages.preview', [
            'tourPackage' => $package,
            'locale' => 'sw',
        ]));

        $response->assertOk();
        $response->assertSee('Kifurushi cha Onyesho');
        $response->assertSee('Siku ya onyesho');
        $response->assertDontSee('Supplier hotel cost');
        $response->assertDontSee('Park fees');

        $package->load('translations');

        $array = $package->toArray();

        $this->assertArrayNotHasKey('supplier_hotel_cost', $array);
        $this->assertArrayNotHasKey('park_fees_cost', $array);
        $this->assertArrayNotHasKey('internal_notes', $array);
        $this->assertStringNotContainsString('900.00', json_encode($array));
    }

    public function test_index_supports_search_parent_status_and_featured_filters(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $otherTour = Tour::create([
            'title' => 'Second Filter Tour',
            'slug' => 'second-filter-tour',
            'price' => 1500,
            'duration_days' => 3,
            'is_published' => true,
        ]);

        TourPackage::create([
            'tour_id' => $tour->id,
            'name' => 'Filter Champion Package',
            'slug' => 'filter-champion-package',
            'is_published' => true,
            'is_featured' => true,
        ]);

        TourPackage::create([
            'tour_id' => $otherTour->id,
            'name' => 'Hidden Draft Package',
            'slug' => 'hidden-draft-package',
            'is_published' => false,
            'is_featured' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.index', ['search' => 'Filter Champion']))
            ->assertOk()
            ->assertSee('Filter Champion Package')
            ->assertDontSee('Hidden Draft Package');

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Hidden Draft Package')
            ->assertDontSee('Filter Champion Package');

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.index', ['featured' => 'featured']))
            ->assertOk()
            ->assertSee('Filter Champion Package')
            ->assertDontSee('Hidden Draft Package');

        $this->actingAs($admin)
            ->get(route('admin.tour-packages.index', ['tour_id' => $otherTour->id]))
            ->assertOk()
            ->assertSee('Hidden Draft Package')
            ->assertDontSee('Filter Champion Package');
    }

    public function test_admin_created_package_remains_usable_by_the_public_booking_flow(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();
        $roomType = $this->createRoomType();

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Bookable Admin Package',
            'save_action' => 'publish',
            'room_options' => [
                $roomType->id => ['enabled' => '1', 'supplement_price' => '125.00'],
            ],
        ]))->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'Bookable Admin Package')->firstOrFail();

        $this->get(route('booking.create', $tour->slug))
            ->assertOk()
            ->assertSee('Bookable Admin Package');

        $this->post(route('booking.store', $tour->slug), [
            'first_name' => 'Public',
            'last_name' => 'Guest',
            'email' => 'public.guest@example.com',
            'phone' => '+255700000000',
            'country' => 'Tanzania',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(30)->toDateString(),
            'tour_package_id' => $package->id,
            'room_type_id' => $roomType->id,
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'email' => 'public.guest@example.com',
            'tour_package_id' => $package->id,
            'package_name' => 'Bookable Admin Package',
            'room_type_id' => $roomType->id,
            'room_supplement_amount' => 125.00,
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Package Admin',
            'email' => 'package-admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }

    private function createTour(): Tour
    {
        return Tour::create([
            'title' => 'Serengeti Signature Safari',
            'slug' => 'serengeti-signature-safari',
            'short_description' => 'Parent tour short description',
            'description' => 'Parent tour description',
            'price' => 2500,
            'child_price' => 1750,
            'currency' => 'USD',
            'duration_days' => 6,
            'duration_nights' => 5,
            'group_size_min' => 2,
            'group_size_max' => 8,
            'departure_location' => 'Arusha',
            'accommodation_type' => 'Lodge',
            'inclusions' => ['Parent inclusion'],
            'exclusions' => ['Parent exclusion'],
            'highlights' => ['Parent highlight'],
            'what_to_bring' => ['Parent item'],
            'good_to_know' => ['Parent notice'],
            'languages_offered' => ['English', 'Swahili'],
            'featured_image' => 'tours/parent-hero.jpg',
            'is_published' => true,
        ]);
    }

    private function createAccommodation(): Accommodation
    {
        return Accommodation::create([
            'name' => 'Serengeti Luxury Lodge',
            'type' => 'lodge',
            'category_level' => 'luxury',
            'location_name' => 'Serengeti National Park',
            'supplier_cost_per_night' => 400,
            'is_active' => true,
        ]);
    }

    private function createRoomType(): RoomType
    {
        return RoomType::create([
            'name' => 'Double Room',
            'max_occupants' => 2,
            'default_supplement_price' => 100,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public function test_admin_can_toggle_global_traveller_pricing_switches(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'Twina Safaris',
            'site_email' => 'admin@example.com',
            'site_phone' => '+255700000000',
            'current_season' => 'peak',
            'group_discount_enabled' => '0',
            'group_discount_combines_children' => '1',
            'child_pricing_enabled' => '0',
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 1, 'discount_percent' => 0],
                ['min_travelers' => 2, 'max_travelers' => '', 'discount_percent' => 11],
            ],
        ])->assertRedirect(route('admin.settings.index'));

        $this->assertSame('0', Setting::get('group_discount_enabled'));
        $this->assertSame('1', Setting::get('group_discount_combines_children'));
        $this->assertSame('0', Setting::get('child_pricing_enabled'));
        $globalTiers = json_decode((string) Setting::get('group_discount_tiers'), true);
        $this->assertSame(11.0, (float) $globalTiers[1]['discount_percent']);
        $this->assertTrue(empty($globalTiers[1]['max_travelers']));
    }

    public function test_admin_can_configure_group_discounts_and_child_age_brackets(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Configured Pricing Package',
            'group_discount_mode' => 'enabled',
            'group_discount_combines_mode' => 'disabled',
            'group_discount_tiers' => [
                ['min_travelers' => 1, 'max_travelers' => 1, 'discount_percent' => 0],
                ['min_travelers' => 2, 'max_travelers' => 2, 'discount_percent' => 5],
                ['min_travelers' => 3, 'max_travelers' => '', 'discount_percent' => 8],
            ],
            'child_pricing_mode' => 'enabled',
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 5, 'pricing_type' => 'percentage', 'value' => 50],
                ['min_age' => 6, 'max_age' => 17, 'pricing_type' => 'fixed', 'value' => 400],
            ],
        ]))->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'Configured Pricing Package')->firstOrFail();

        $this->assertTrue((bool) $package->group_discount_enabled);
        $this->assertFalse((bool) $package->group_discount_combines);
        $this->assertTrue((bool) $package->child_pricing_enabled);
        $this->assertCount(3, $package->group_discount_tiers);
        $this->assertSame(8.0, (float) $package->group_discount_tiers[2]['discount_percent']);
        $this->assertNull($package->group_discount_tiers[2]['max_travelers']);
        $this->assertCount(2, $package->child_age_brackets);
        $this->assertSame('fixed', $package->child_age_brackets[1]['pricing_type']);
    }

    public function test_new_package_defaults_to_combining_paid_children_in_group_discount(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Default Group Combination Package',
        ]))->assertRedirect(route('admin.tour-packages.index'));

        $package = TourPackage::where('name', 'Default Group Combination Package')->firstOrFail();

        $this->assertTrue((bool) $package->group_discount_combines);
    }

    public function test_admin_cannot_enable_child_pricing_without_brackets_or_overlap_ages(): void
    {
        $admin = $this->createAdmin();
        $tour = $this->createTour();

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Invalid Child Pricing',
            'child_pricing_mode' => 'enabled',
            'child_age_brackets' => [],
        ]))->assertSessionHasErrors('child_age_brackets');

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), $this->packagePayload($tour, [
            'name' => 'Overlapping Child Pricing',
            'child_pricing_mode' => 'enabled',
            'child_age_brackets' => [
                ['min_age' => 0, 'max_age' => 8, 'pricing_type' => 'fixed', 'value' => 300],
                ['min_age' => 8, 'max_age' => 17, 'pricing_type' => 'fixed', 'value' => 500],
            ],
        ]))->assertSessionHasErrors('child_age_brackets.1.min_age');

        $this->assertSame(0, TourPackage::whereIn('name', ['Invalid Child Pricing', 'Overlapping Child Pricing'])->count());
    }

    private function packagePayload(Tour $tour, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Guest Package',
            'tour_id' => $tour->id,
            'tagline' => 'A complete guest package',
            'short_description' => 'Short guest-facing description',
            'description' => 'Full guest-facing description',
            'duration_days' => 5,
            'duration_nights' => 4,
            'start_location' => 'Arusha',
            'end_location' => 'Arusha',
            'highlights' => "Highlight one\nHighlight two",
            'inclusions' => "Inclusion one\nInclusion two",
            'exclusions' => "Exclusion one\nExclusion two",
            'what_to_bring' => "Camera\nBinoculars",
            'good_to_know' => 'Bring a valid passport.',
            'faqs' => [
                ['question' => 'Is pickup included?', 'answer' => 'Yes.'],
            ],
            'selling_price' => 3200,
            'adult_price' => 3200,
            'child_price' => 2000,
            'single_supplement' => 450,
            'deposit_percentage' => 25,
            'currency' => 'USD',
            'price_basis' => 'per_person',
            'price_note' => 'Per person sharing',
            'booking_deadline_days' => 30,
            'meta_title' => 'Guest Package | Twina Safaris',
            'meta_description' => 'Book this complete guest package with Twina Safaris.',
            'meta_keywords' => 'serengeti, luxury safari',
            'sort_order' => 2,
            'is_private' => '1',
            'is_active' => '1',
            'save_action' => 'draft',
        ], $overrides);
    }
}
