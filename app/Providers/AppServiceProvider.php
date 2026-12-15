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

        // Self-healing DB check: purge legacy unsplash image URLs & deduplicate categories/destinations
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

            // Deduplicate Category DB records
            if (\Illuminate\Support\Facades\Schema::hasTable('categories')) {
                $duplicateCatNames = \Illuminate\Support\Facades\DB::table('categories')
                    ->select('name', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
                    ->groupBy('name')
                    ->having('count', '>', 1)
                    ->pluck('name');

                foreach ($duplicateCatNames as $dupName) {
                    $ids = \Illuminate\Support\Facades\DB::table('categories')
                        ->where('name', $dupName)
                        ->orderBy('id', 'asc')
                        ->pluck('id');

                    if ($ids->count() > 1) {
                        $keepId = $ids->first();
                        $deleteIds = $ids->slice(1)->all();

                        foreach (['tours', 'safaris', 'day_trips', 'tour_packages', 'faqs'] as $table) {
                            if (\Illuminate\Support\Facades\Schema::hasTable($table) && \Illuminate\Support\Facades\Schema::hasColumn($table, 'category_id')) {
                                \Illuminate\Support\Facades\DB::table($table)
                                    ->whereIn('category_id', $deleteIds)
                                    ->update(['category_id' => $keepId]);
                            }
                        }

                        \Illuminate\Support\Facades\DB::table('categories')
                            ->whereIn('id', $deleteIds)
                            ->delete();
                    }
                }
            }

            // Deduplicate Destination DB records
            if (\Illuminate\Support\Facades\Schema::hasTable('destinations')) {
                $duplicateDestNames = \Illuminate\Support\Facades\DB::table('destinations')
                    ->select('name', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
                    ->groupBy('name')
                    ->having('count', '>', 1)
                    ->pluck('name');

                foreach ($duplicateDestNames as $dupName) {
                    $ids = \Illuminate\Support\Facades\DB::table('destinations')
                        ->where('name', $dupName)
                        ->orderBy('id', 'asc')
                        ->pluck('id');

                    if ($ids->count() > 1) {
                        $keepId = $ids->first();
                        $deleteIds = $ids->slice(1)->all();

                        foreach (['tours', 'safaris', 'day_trips', 'tour_packages'] as $table) {
                            if (\Illuminate\Support\Facades\Schema::hasTable($table) && \Illuminate\Support\Facades\Schema::hasColumn($table, 'destination_id')) {
                                \Illuminate\Support\Facades\DB::table($table)
                                    ->whereIn('destination_id', $deleteIds)
                                    ->update(['destination_id' => $keepId]);
                            }
                        }

                        \Illuminate\Support\Facades\DB::table('destinations')
                            ->whereIn('id', $deleteIds)
                            ->delete();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore during setup/migrations
        }
    }
}
