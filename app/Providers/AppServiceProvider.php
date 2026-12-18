<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        Model::preventLazyLoading(! app()->isProduction());

        // Self-healing DB check & auto-seeder
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('tours')) {
                \Illuminate\Support\Facades\DB::table('tours')->where('featured_image', 'LIKE', '%unsplash.com%')->update(['featured_image' => null]);

                if (\App\Models\Tour::where('slug', 'tarangire-serengeti-ngorongoro-4-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FourDaysTarangireSerengetiNgorongoroSeeder::class)) {
                        (new \Database\Seeders\FourDaysTarangireSerengetiNgorongoroSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'tarangire-manyara-ngorongoro-materuni-4-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FourDaysTarangireManyaraNgorongoroMateruniSeeder::class)) {
                        (new \Database\Seeders\FourDaysTarangireManyaraNgorongoroMateruniSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'manyara-ngorongoro-2-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\TwoDaysManyaraNgorongoroSeeder::class)) {
                        (new \Database\Seeders\TwoDaysManyaraNgorongoroSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'tarangire-serengeti-ngorongoro-manyara-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysTarangireSerengetiNgorongoroManyaraSeeder::class)) {
                        (new \Database\Seeders\FiveDaysTarangireSerengetiNgorongoroManyaraSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'nyerere-mikumi-udzungwa-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysNyerereMikumiUdzungwaSeeder::class)) {
                        (new \Database\Seeders\FiveDaysNyerereMikumiUdzungwaSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'nyerere-mikumi-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysNyerereMikumiSeeder::class)) {
                        (new \Database\Seeders\FiveDaysNyerereMikumiSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'manyara-serengeti-ngorongoro-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysManyaraSerengetiNgorongoroSeeder::class)) {
                        (new \Database\Seeders\FiveDaysManyaraSerengetiNgorongoroSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'serengeti-ngorongoro-tarangire-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysSerengetiNgorongoroTarangireSeeder::class)) {
                        (new \Database\Seeders\FiveDaysSerengetiNgorongoroTarangireSeeder)->run();
                    }
                }

                if (\App\Models\Tour::where('slug', 'tarangire-ndutu-ngorongoro-5-days')->doesntExist()) {
                    if (class_exists(\Database\Seeders\FiveDaysTarangireNdutuNgorongoroSeeder::class)) {
                        (new \Database\Seeders\FiveDaysTarangireNdutuNgorongoroSeeder)->run();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore during setup
        }
    }
}
