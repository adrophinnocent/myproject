<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\TarangireManyaraNgorongoroMateruniTourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTypeErrorFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_create_form_handles_string_pickup_locations_without_500_error(): void
    {
        $this->seed(TarangireManyaraNgorongoroMateruniTourSeeder::class);

        $tour = Tour::where('slug', 'tarangire-manyara-ngorongoro-materuni-4-days')->firstOrFail();

        $response = $this->get('/tours/' . $tour->slug . '/book');
        $response->assertOk();
        $response->assertSee('Hotel Pickup Details');
        $response->assertSee('Airport Pickup Details');
    }
}
