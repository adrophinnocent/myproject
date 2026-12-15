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

        // Self-healing DB check: purge legacy unsplash image URLs from database tables
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('tours')) {
                \Illuminate\Support\Facades\DB::table('tours')->where('featured_image', 'LIKE', '%unsplash.com%')->update(['featured_image' => null]);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('safaris')) {
                \Illuminate\Support\Facades\DB::table('safaris')->where('featured_image', 'LIKE', '%unsplash.com%')->update(['featured_image' => null]);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('tour_packages')) {
                \Illuminate\Support\Facades\DB::table('tour_packages')->where('cover_image', 'LIKE', '%unsplash.com%')->update(['cover_image' => null]);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('sliders')) {
                \Illuminate\Support\Facades\DB::table('sliders')->where('image', 'LIKE', '%unsplash.com%')->update(['image' => null]);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('day_trips')) {
                \Illuminate\Support\Facades\DB::table('day_trips')->where('featured_image', 'LIKE', '%unsplash.com%')->update(['featured_image' => null]);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('proposal_templates')) {
                \Illuminate\Support\Facades\DB::table('proposal_templates')->where('cover_image', 'LIKE', '%unsplash.com%')->update(['cover_image' => null]);
            }
        } catch (\Throwable $e) {
            // Ignore during setup/migrations
        }
    }
}
