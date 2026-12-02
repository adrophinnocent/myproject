<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KiswahiliLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_swahili_catalogue_exists_and_covers_the_booking_surface(): void
    {
        $path = lang_path('sw.json');
        $this->assertFileExists($path);

        $sw = json_decode((string) file_get_contents($path), true);
        $this->assertIsArray($sw);

        foreach ([
            'Finalize Your Booking',
            'Choose Your Rooms',
            'Airport transfer',
            'Pre-tour nights',
            'Arrival accommodation',
            'Adult subtotal',
            'Submit Booking Request',
            'Child ages',
            'Group discount',
            'Room Supplement',
        ] as $key) {
            $this->assertArrayHasKey($key, $sw, "Missing Kiswahili key: {$key}");
            $this->assertNotSame($key, $sw[$key], "Untranslated Kiswahili key: {$key}");
        }
    }

    public function test_booking_page_renders_in_kiswahili(): void
    {
        $category = Category::create(['name' => 'Safari', 'slug' => 'safari-'.Str::lower(Str::random(6))]);
        $destination = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti-'.Str::lower(Str::random(6))]);

        $tour = Tour::create([
            'title' => 'Swahili Safari',
            'slug' => 'swahili-'.Str::lower(Str::random(8)),
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'price' => 1000,
            'duration_days' => 4,
            'is_published' => true,
        ]);

        $this->get(route('booking.create', ['slug' => $tour->slug, 'lang' => 'sw']))
            ->assertOk()
            ->assertSee('Kamilisha Nafasi Yako')
            ->assertSee('Jumla ya Makadirio')
            ->assertSee('Tarehe ya Safari');
    }
}
