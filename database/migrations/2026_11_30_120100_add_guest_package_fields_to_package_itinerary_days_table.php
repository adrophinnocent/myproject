<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A package day is more than a hotel assignment: it also carries the
     * guest-facing itinerary content for that day.
     */
    public function up(): void
    {
        if (! Schema::hasTable('package_itinerary_days')) {
            return;
        }

        Schema::table('package_itinerary_days', function (Blueprint $table) {
            if (! Schema::hasColumn('package_itinerary_days', 'destination')) {
                $table->string('destination')->nullable()->after('title');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'start_point')) {
                $table->string('start_point')->nullable()->after('destination');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'end_point')) {
                $table->string('end_point')->nullable()->after('start_point');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'route')) {
                $table->string('route')->nullable()->after('end_point');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'activities')) {
                $table->json('activities')->nullable()->after('description');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'optional_activities')) {
                $table->json('optional_activities')->nullable()->after('activities');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'driving_time')) {
                $table->string('driving_time')->nullable()->after('optional_activities');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'room_type_id')) {
                $table->foreignId('room_type_id')
                    ->nullable()
                    ->after('accommodation_id')
                    ->constrained('room_types')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('package_itinerary_days', 'meal_plan')) {
                $table->string('meal_plan', 30)->nullable()->after('meals');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('meal_plan');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'gallery_images')) {
                $table->json('gallery_images')->nullable()->after('cover_image');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'is_overnight')) {
                $table->boolean('is_overnight')->default(true)->after('gallery_images');
            }
            if (! Schema::hasColumn('package_itinerary_days', 'internal_notes')) {
                $table->text('internal_notes')->nullable()->after('is_overnight');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('package_itinerary_days')) {
            return;
        }

        if (Schema::hasColumn('package_itinerary_days', 'room_type_id')) {
            Schema::table('package_itinerary_days', function (Blueprint $table) {
                $table->dropConstrainedForeignId('room_type_id');
            });
        }

        Schema::table('package_itinerary_days', function (Blueprint $table) {
            $columns = [
                'destination', 'start_point', 'end_point', 'route', 'activities',
                'optional_activities', 'driving_time', 'meal_plan', 'cover_image',
                'gallery_images', 'is_overnight', 'internal_notes',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('package_itinerary_days', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    private function hasIndex(string $table, array $columns): bool
    {
        return collect(Schema::getIndexes($table))
            ->contains(fn (array $index) => $index['columns'] === $columns);
    }
};
