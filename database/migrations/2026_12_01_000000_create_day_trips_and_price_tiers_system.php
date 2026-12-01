<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Enhance tours table for Day Trips support
        Schema::table('tours', function (Blueprint $table) {
            if (! Schema::hasColumn('tours', 'tour_type_enum')) {
                $table->string('tour_type_enum', 30)->default('day_trip')->after('tour_type')->index();
            }
            if (! Schema::hasColumn('tours', 'duration_type')) {
                $table->string('duration_type', 30)->default('full_day')->after('duration_days');
            }
            if (! Schema::hasColumn('tours', 'start_time')) {
                $table->string('start_time', 20)->nullable()->after('departure_time');
            }
            if (! Schema::hasColumn('tours', 'end_time')) {
                $table->string('end_time', 20)->nullable()->after('start_time');
            }
            if (! Schema::hasColumn('tours', 'return_location')) {
                $table->string('return_location')->nullable()->after('departure_location');
            }
            if (! Schema::hasColumn('tours', 'pricing_mode')) {
                $table->string('pricing_mode', 20)->default('per_person')->after('price');
            }
            if (! Schema::hasColumn('tours', 'infant_price')) {
                $table->decimal('infant_price', 10, 2)->default(0.00)->after('child_price');
            }
            if (! Schema::hasColumn('tours', 'resident_price')) {
                $table->decimal('resident_price', 10, 2)->nullable()->after('infant_price');
            }
            if (! Schema::hasColumn('tours', 'group_price')) {
                $table->decimal('group_price', 10, 2)->nullable()->after('resident_price');
            }
            if (! Schema::hasColumn('tours', 'net_cost')) {
                $table->decimal('net_cost', 10, 2)->nullable()->after('price');
            }
            if (! Schema::hasColumn('tours', 'capacity_per_day')) {
                $table->integer('capacity_per_day')->default(20)->after('group_size_max');
            }
            if (! Schema::hasColumn('tours', 'cutoff_hours')) {
                $table->integer('cutoff_hours')->default(12)->after('booking_deadline_days');
            }
            if (! Schema::hasColumn('tours', 'confirmation_mode')) {
                $table->string('confirmation_mode', 20)->default('instant')->after('cutoff_hours');
            }
            if (! Schema::hasColumn('tours', 'cancellation_policy')) {
                $table->text('cancellation_policy')->nullable();
            }
            if (! Schema::hasColumn('tours', 'weather_policy')) {
                $table->text('weather_policy')->nullable();
            }
        });

        // 2. Create tour_price_tiers table
        if (! Schema::hasTable('tour_price_tiers')) {
            Schema::create('tour_price_tiers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->integer('min_people')->default(1);
                $table->integer('max_people')->default(999);
                $table->decimal('discount_percent', 5, 2)->default(0.00);
                $table->timestamps();
            });
        }

        // 3. Create tour_itinerary_stops table
        if (! Schema::hasTable('tour_itinerary_stops')) {
            Schema::create('tour_itinerary_stops', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->string('time', 20)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 4. Create tour_inclusions table
        if (! Schema::hasTable('tour_inclusions')) {
            Schema::create('tour_inclusions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->string('type', 20)->default('include'); // include | exclude
                $table->string('text');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 5. Create tour_extras table
        if (! Schema::hasTable('tour_extras')) {
            Schema::create('tour_extras', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->string('name');
                $table->decimal('price', 10, 2)->default(0.00);
                $table->string('price_type', 20)->default('per_person'); // per_person | per_booking
                $table->integer('max_qty')->default(10);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 6. Create tour_availabilities table (weekdays 0=Sunday to 6=Saturday)
        if (! Schema::hasTable('tour_availabilities')) {
            Schema::create('tour_availabilities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->tinyInteger('weekday'); // 0-6
                $table->boolean('is_open')->default(true);
                $table->timestamps();
            });
        }

        // 7. Create tour_blackout_dates table
        if (! Schema::hasTable('tour_blackout_dates')) {
            Schema::create('tour_blackout_dates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->date('date');
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_blackout_dates');
        Schema::dropIfExists('tour_availabilities');
        Schema::dropIfExists('tour_extras');
        Schema::dropIfExists('tour_inclusions');
        Schema::dropIfExists('tour_itinerary_stops');
        Schema::dropIfExists('tour_price_tiers');
    }
};
