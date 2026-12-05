<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        Slider::updateOrCreate(
            ['order' => 1, 'page' => 'home'],
            [
                'title' => 'Discover the Wild Beauty of Tanzania',
                'subtitle' => 'Unforgettable Safaris, Mount Kilimanjaro Adventures & Zanzibar Escapes',
                'image' => 'sliders/serengeti-balloon-hero-2560.jpg',
                'type' => 'image',
                'mime_type' => 'image/jpeg',
                'cta_text' => 'Explore Our Safaris',
                'cta_url' => '/tours',
                'active' => true,
            ]
        );

        Slider::updateOrCreate(
            ['order' => 2, 'page' => 'home'],
            [
                'title' => 'Conquer Mount Kilimanjaro',
                'subtitle' => 'Trek the Roof of Africa with Expert Local Guides',
                'image' => 'sliders/kili-hero.jpg',
                'type' => 'image',
                'mime_type' => 'image/jpeg',
                'cta_text' => 'Plan Your Climb',
                'cta_url' => '/tours?category=kilimanjaro',
                'active' => true,
            ]
        );
    }
}
