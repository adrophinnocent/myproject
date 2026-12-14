<?php

namespace Database\Seeders;

use App\Models\SearchQuestionCategory;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InitialApplicationDefaultsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Tanzania Safari', 'Serengeti', 'Ngorongoro', 'Tarangire', 'Lake Manyara',
            'Kilimanjaro Climbing', 'Machame Route', 'Lemosho Route', 'Honeymoon Safaris',
            'Zanzibar Holidays', 'Family Safaris', 'Private Safaris', 'Safari Pricing',
            'Booking and Travel Information', 'Company Information',
        ];

        foreach ($categories as $index => $name) {
            SearchQuestionCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => 'Tourist search questions regarding '.$name,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach ([
            'facebook_url' => 'https://www.facebook.com/twinasafaris',
            'tiktok_url' => 'https://www.tiktok.com/@twinasafaris3',
        ] as $key => $value) {
            $currentValue = Setting::query()->where('key', $key)->value('value');

            if (empty($currentValue) || $currentValue === '#') {
                Setting::set($key, $value);
            }
        }
    }
}
