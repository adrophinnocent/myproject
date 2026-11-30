<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('package_departures')) {
            Schema::create('package_departures', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_package_id')->constrained('tour_packages')->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->unsignedSmallInteger('capacity')->default(20);
                $table->boolean('is_active')->default(true);
                $table->text('internal_notes')->nullable();
                $table->timestamps();

                $table->unique(['tour_package_id', 'start_date']);
                $table->index(['tour_package_id', 'is_active']);
                $table->index(['start_date', 'is_active']);
            });
        }

        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'package_departure_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreignId('package_departure_id')
                    ->nullable()
                    ->after('tour_package_id')
                    ->constrained('package_departures')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'package_departure_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropConstrainedForeignId('package_departure_id');
            });
        }

        Schema::dropIfExists('package_departures');
    }
};
