<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\FiveDaysSerengetiNgorongoroBigFiveSeeder;
use Database\Seeders\SevenDaysKilimanjaroMachameSeeder;
use Database\Seeders\ThreeDaysTarangireNgorongoroManyaraSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewCatalogToursTest extends TestCase
{
    use RefreshDatabase;

    public function test_three_days_tarangire_ngorongoro_manyara_tour_renders_cleanly(): void
    {
        $this->seed(ThreeDaysTarangireNgorongoroManyaraSeeder::class);

        $tour = Tour::where('slug', 'tarangire-ngorongoro-manyara-3-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(1280.0, (float) $tour->price);

        $response = $this->get('/tours/tour/tarangire-ngorongoro-manyara-3-days.html');
        $response->assertOk();
        $response->assertSee('3 Days Tarangire, Ngorongoro Crater &amp; Lake Manyara Safari', false);
    }

    public function test_seven_days_kilimanjaro_machame_route_renders_cleanly(): void
    {
        $this->seed(SevenDaysKilimanjaroMachameSeeder::class);

        $tour = Tour::where('slug', '7-days-kilimanjaro-machame-route')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(2150.0, (float) $tour->price);

        $response = $this->get('/tours/tour/7-days-kilimanjaro-machame-route.html');
        $response->assertOk();
        $response->assertSee('7 Days Mount Kilimanjaro Climbing — Machame Route', false);
    }

    public function test_five_days_serengeti_ngorongoro_big_five_tour_renders_cleanly(): void
    {
        $this->seed(FiveDaysSerengetiNgorongoroBigFiveSeeder::class);

        $tour = Tour::where('slug', 'serengeti-ngorongoro-5-days')->first();
        $this->assertNotNull($tour);
        $this->assertTrue((bool) $tour->is_published);
        $this->assertSame(2580.0, (float) $tour->price);

        $response = $this->get('/tours/tour/serengeti-ngorongoro-5-days.html');
        $response->assertOk();
        $response->assertSee('5 Days Serengeti &amp; Ngorongoro Big Five Safari', false);
    }
}
