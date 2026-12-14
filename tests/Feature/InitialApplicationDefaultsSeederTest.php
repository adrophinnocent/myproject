<?php

namespace Tests\Feature;

use App\Models\SearchQuestionCategory;
use App\Models\Setting;
use Database\Seeders\InitialApplicationDefaultsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InitialApplicationDefaultsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_defaults_are_added_idempotently_without_overwriting_existing_values(): void
    {
        Setting::create(['key' => 'facebook_url', 'value' => 'https://custom.example/facebook']);
        SearchQuestionCategory::create([
            'name' => 'Custom Serengeti Name',
            'slug' => 'serengeti',
            'description' => 'Admin-edited description',
            'sort_order' => 80,
            'is_active' => true,
        ]);

        $this->seed(InitialApplicationDefaultsSeeder::class);
        $this->seed(InitialApplicationDefaultsSeeder::class);

        $this->assertSame(
            'https://custom.example/facebook',
            Setting::query()->where('key', 'facebook_url')->value('value')
        );
        $this->assertSame(
            'https://www.tiktok.com/@twinasafaris3',
            Setting::query()->where('key', 'tiktok_url')->value('value')
        );

        $category = SearchQuestionCategory::where('slug', 'serengeti')->firstOrFail();
        $this->assertSame('Custom Serengeti Name', $category->name);
        $this->assertSame('Admin-edited description', $category->description);
        $this->assertSame(15, SearchQuestionCategory::count());
    }
}
