<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A package day has its own guest-facing copy. Keeping translations in a
     * separate table lets one day inherit the parent tour's story while another
     * day overrides only its title or description.
     */
    public function up(): void
    {
        if (Schema::hasTable('package_itinerary_day_translations')) {
            return;
        }

        Schema::create('package_itinerary_day_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_itinerary_day_id');
            // Explicit short constraint name: the default
            // "package_itinerary_day_translations_package_itinerary_day_id_foreign"
            // exceeds MySQL's 64-character identifier limit and makes a fresh
            // `migrate` fail (SQLite tolerates it, which hid the problem).
            $table->foreign('package_itinerary_day_id', 'pkg_day_translations_day_fk')
                ->references('id')
                ->on('package_itinerary_days')
                ->cascadeOnDelete();
            $table->string('locale', 10)->index();

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('destination')->nullable();
            $table->json('activities')->nullable();
            $table->json('optional_activities')->nullable();
            $table->string('meal_plan', 30)->nullable();
            $table->text('accommodation_notes')->nullable();
            $table->timestamps();

            $table->unique(['package_itinerary_day_id', 'locale'], 'package_day_translations_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_itinerary_day_translations');
    }
};
