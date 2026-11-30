<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the guest-facing content, logistics, publishing and pricing fields
     * that make a TourPackage a complete sellable package instead of only an
     * accommodation tier.
     *
     * Existing rows keep their current public visibility. New rows default to
     * draft (is_published = false) so an admin must review them before guests
     * can see them.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tour_packages')) {
            return;
        }

        Schema::table('tour_packages', function (Blueprint $table) {
            if (! Schema::hasColumn('tour_packages', 'tagline')) {
                $table->string('tagline')->nullable()->after('name');
            }
            if (! Schema::hasColumn('tour_packages', 'short_description')) {
                $table->text('short_description')->nullable()->after('tagline');
            }
            if (! Schema::hasColumn('tour_packages', 'package_type')) {
                $table->string('package_type', 50)->nullable()->after('description');
            }
            if (! Schema::hasColumn('tour_packages', 'comfort_level')) {
                $table->string('comfort_level', 50)->nullable()->default('standard')->after('package_type');
            }
            if (! Schema::hasColumn('tour_packages', 'duration_days')) {
                $table->unsignedSmallInteger('duration_days')->nullable()->after('comfort_level');
            }
            if (! Schema::hasColumn('tour_packages', 'duration_nights')) {
                $table->unsignedSmallInteger('duration_nights')->nullable()->after('duration_days');
            }
            if (! Schema::hasColumn('tour_packages', 'start_location')) {
                $table->string('start_location')->nullable()->after('duration_nights');
            }
            if (! Schema::hasColumn('tour_packages', 'end_location')) {
                $table->string('end_location')->nullable()->after('start_location');
            }
            if (! Schema::hasColumn('tour_packages', 'route_summary')) {
                $table->text('route_summary')->nullable()->after('end_location');
            }
            if (! Schema::hasColumn('tour_packages', 'destinations')) {
                $table->json('destinations')->nullable()->after('route_summary');
            }
            if (! Schema::hasColumn('tour_packages', 'parks')) {
                $table->json('parks')->nullable()->after('destinations');
            }
            if (! Schema::hasColumn('tour_packages', 'group_size_min')) {
                $table->unsignedSmallInteger('group_size_min')->nullable()->after('parks');
            }
            if (! Schema::hasColumn('tour_packages', 'group_size_max')) {
                $table->unsignedSmallInteger('group_size_max')->nullable()->after('group_size_min');
            }
            if (! Schema::hasColumn('tour_packages', 'min_age')) {
                $table->unsignedTinyInteger('min_age')->nullable()->after('group_size_max');
            }
            if (! Schema::hasColumn('tour_packages', 'max_age')) {
                $table->unsignedTinyInteger('max_age')->nullable()->after('min_age');
            }
            if (! Schema::hasColumn('tour_packages', 'child_age_min')) {
                $table->unsignedTinyInteger('child_age_min')->nullable()->after('max_age');
            }
            if (! Schema::hasColumn('tour_packages', 'child_age_max')) {
                $table->unsignedTinyInteger('child_age_max')->nullable()->after('child_age_min');
            }
            if (! Schema::hasColumn('tour_packages', 'languages')) {
                $table->json('languages')->nullable()->after('child_age_max');
            }
            if (! Schema::hasColumn('tour_packages', 'is_private')) {
                $table->boolean('is_private')->default(true)->after('languages');
            }
            if (! Schema::hasColumn('tour_packages', 'accommodation_summary')) {
                $table->text('accommodation_summary')->nullable()->after('is_private');
            }
            if (! Schema::hasColumn('tour_packages', 'highlights')) {
                $table->json('highlights')->nullable()->after('accommodation_summary');
            }
            if (! Schema::hasColumn('tour_packages', 'inclusions')) {
                $table->json('inclusions')->nullable()->after('highlights');
            }
            if (! Schema::hasColumn('tour_packages', 'exclusions')) {
                $table->json('exclusions')->nullable()->after('inclusions');
            }
            if (! Schema::hasColumn('tour_packages', 'what_to_bring')) {
                $table->json('what_to_bring')->nullable()->after('exclusions');
            }
            if (! Schema::hasColumn('tour_packages', 'good_to_know')) {
                $table->json('good_to_know')->nullable()->after('what_to_bring');
            }
            if (! Schema::hasColumn('tour_packages', 'faqs')) {
                $table->json('faqs')->nullable()->after('good_to_know');
            }
            if (! Schema::hasColumn('tour_packages', 'extras')) {
                $table->json('extras')->nullable()->after('faqs');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_locations')) {
                $table->json('pickup_locations')->nullable()->after('extras');
            }
            if (! Schema::hasColumn('tour_packages', 'transport_details')) {
                $table->json('transport_details')->nullable()->after('pickup_locations');
            }
            if (! Schema::hasColumn('tour_packages', 'map_location')) {
                $table->text('map_location')->nullable()->after('transport_details');
            }
            if (! Schema::hasColumn('tour_packages', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('map_location');
            }
            if (! Schema::hasColumn('tour_packages', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (! Schema::hasColumn('tour_packages', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('longitude');
            }
            if (! Schema::hasColumn('tour_packages', 'gallery')) {
                $table->json('gallery')->nullable()->after('cover_image');
            }
            if (! Schema::hasColumn('tour_packages', 'video_url')) {
                $table->string('video_url')->nullable()->after('gallery');
            }
            if (! Schema::hasColumn('tour_packages', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('video_url');
            }
            if (! Schema::hasColumn('tour_packages', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            if (! Schema::hasColumn('tour_packages', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_description');
            }
            if (! Schema::hasColumn('tour_packages', 'price_note')) {
                $table->string('price_note')->nullable()->after('meta_keywords');
            }
            if (! Schema::hasColumn('tour_packages', 'price_basis')) {
                $table->string('price_basis', 30)->default('per_person')->after('price_note');
            }
            if (! Schema::hasColumn('tour_packages', 'price_valid_until')) {
                $table->date('price_valid_until')->nullable()->after('price_basis');
            }
            if (! Schema::hasColumn('tour_packages', 'booking_deadline_days')) {
                $table->unsignedSmallInteger('booking_deadline_days')->nullable()->after('price_valid_until');
            }
            if (! Schema::hasColumn('tour_packages', 'cancellation_policy')) {
                $table->text('cancellation_policy')->nullable()->after('booking_deadline_days');
            }
            if (! Schema::hasColumn('tour_packages', 'payment_terms')) {
                $table->text('payment_terms')->nullable()->after('cancellation_policy');
            }
            if (! Schema::hasColumn('tour_packages', 'terms_conditions')) {
                $table->longText('terms_conditions')->nullable()->after('payment_terms');
            }
            if (! Schema::hasColumn('tour_packages', 'internal_notes')) {
                $table->text('internal_notes')->nullable()->after('terms_conditions');
            }
            if (! Schema::hasColumn('tour_packages', 'is_published')) {
                $table->boolean('is_published')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('tour_packages', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_published');
            }
            if (! Schema::hasColumn('tour_packages', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('published_at');
            }
            if (! Schema::hasColumn('tour_packages', 'migrated_from_legacy')) {
                $table->boolean('migrated_from_legacy')->default(false)->after('is_featured');
            }
            if (! Schema::hasColumn('tour_packages', 'legacy_source')) {
                $table->string('legacy_source', 50)->nullable()->after('migrated_from_legacy');
            }
            if (! Schema::hasColumn('tour_packages', 'legacy_tier_id')) {
                $table->string('legacy_tier_id', 100)->nullable()->after('legacy_source');
            }
        });

        // Preserve the current public state of packages that were already
        // active before this migration. New rows still default to draft.
        if (Schema::hasColumn('tour_packages', 'is_active') && Schema::hasColumn('tour_packages', 'is_published')) {
            DB::table('tour_packages')
                ->where('is_active', true)
                ->update(['is_published' => true]);

            if (Schema::hasColumn('tour_packages', 'published_at')) {
                DB::table('tour_packages')
                    ->where('is_active', true)
                    ->whereNull('published_at')
                    ->update(['published_at' => DB::raw('created_at')]);
            }
        }

        $this->normalizeScopedSlugs();

        // A package slug only has to be unique inside its parent tour/safari.
        $this->addIndexIfMissing('tour_packages', ['tour_id', 'slug'], true);
        $this->addIndexIfMissing('tour_packages', ['safari_id', 'slug'], true);
        $this->addIndexIfMissing('tour_packages', ['is_published', 'is_active']);
        $this->addIndexIfMissing('tour_packages', ['tour_id', 'is_published']);
        $this->addIndexIfMissing('tour_packages', ['safari_id', 'is_published']);
    }

    public function down(): void
    {
        if (! Schema::hasTable('tour_packages')) {
            return;
        }

        $this->dropIndexIfExists('tour_packages', ['tour_id', 'slug']);
        $this->dropIndexIfExists('tour_packages', ['safari_id', 'slug']);
        $this->dropIndexIfExists('tour_packages', ['is_published', 'is_active']);
        $this->dropIndexIfExists('tour_packages', ['tour_id', 'is_published']);
        $this->dropIndexIfExists('tour_packages', ['safari_id', 'is_published']);

        Schema::table('tour_packages', function (Blueprint $table) {
            $columns = [
                'tagline', 'short_description', 'package_type', 'comfort_level',
                'duration_days', 'duration_nights', 'start_location', 'end_location',
                'route_summary', 'destinations', 'parks', 'group_size_min', 'group_size_max',
                'min_age', 'max_age', 'child_age_min', 'child_age_max', 'languages',
                'is_private', 'accommodation_summary', 'highlights', 'inclusions',
                'exclusions', 'what_to_bring', 'good_to_know', 'faqs', 'extras',
                'pickup_locations', 'transport_details', 'map_location', 'latitude',
                'longitude', 'cover_image', 'gallery', 'video_url', 'meta_title',
                'meta_description', 'meta_keywords', 'price_note', 'price_basis',
                'price_valid_until', 'booking_deadline_days', 'cancellation_policy',
                'payment_terms', 'terms_conditions', 'internal_notes', 'is_published',
                'published_at', 'is_featured', 'migrated_from_legacy', 'legacy_source',
                'legacy_tier_id',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('tour_packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Existing package slugs were globally random. If a historical duplicate
     * exists inside the same parent, suffix it before adding the unique index.
     */
    private function normalizeScopedSlugs(): void
    {
        if (! Schema::hasColumn('tour_packages', 'slug')) {
            return;
        }

        DB::table('tour_packages')->where('slug', '')->update(['slug' => null]);

        foreach (['tour_id', 'safari_id'] as $parentColumn) {
            if (! Schema::hasColumn('tour_packages', $parentColumn)) {
                continue;
            }

            $seen = [];

            DB::table('tour_packages')
                ->whereNotNull($parentColumn)
                ->whereNotNull('slug')
                ->orderBy('id')
                ->get([$parentColumn, 'slug', 'id'])
                ->each(function ($row) use (&$seen, $parentColumn) {
                    $parentId = (string) $row->{$parentColumn};
                    $key = $parentId.'|'.$row->slug;

                    if (! isset($seen[$key])) {
                        $seen[$key] = true;

                        return;
                    }

                    $base = $row->slug;
                    $suffix = 2;

                    do {
                        $candidate = $base.'-'.$suffix++;
                    } while (DB::table('tour_packages')
                        ->where($parentColumn, $row->{$parentColumn})
                        ->where('slug', $candidate)
                        ->exists());

                    DB::table('tour_packages')
                        ->where('id', $row->id)
                        ->update(['slug' => $candidate]);

                    $seen[$parentId.'|'.$candidate] = true;
                });
        }
    }

    private function addIndexIfMissing(string $table, array $columns, bool $unique = false): void
    {
        if ($this->hasIndex($table, $columns)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $unique) {
            if ($unique) {
                $blueprint->unique($columns);
            } else {
                $blueprint->index($columns);
            }
        });
    }

    private function dropIndexIfExists(string $table, array $columns): void
    {
        $index = collect(Schema::getIndexes($table))
            ->first(fn (array $index) => $index['columns'] === $columns);

        if ($index) {
            Schema::table($table, function (Blueprint $blueprint) use ($index) {
                $blueprint->dropIndex($index['name']);
            });
        }
    }

    private function hasIndex(string $table, array $columns): bool
    {
        return collect(Schema::getIndexes($table))
            ->contains(fn (array $index) => $index['columns'] === $columns);
    }
};
