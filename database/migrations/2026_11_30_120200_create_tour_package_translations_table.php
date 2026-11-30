<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Guest-facing package copy lives in a dedicated translation table so the
     * default English content stays on the package itself. Swahili (and any
     * future locale) is optional; blank translation fields fall back to the
     * English package value and then to the parent tour/safari.
     */
    public function up(): void
    {
        if (Schema::hasTable('tour_package_translations')) {
            return;
        }

        Schema::create('tour_package_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_package_id')->constrained('tour_packages')->cascadeOnDelete();
            $table->string('locale', 10)->index();

            $table->string('name')->nullable();
            $table->string('tagline')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->text('accommodation_summary')->nullable();
            $table->text('route_summary')->nullable();
            $table->json('highlights')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('what_to_bring')->nullable();
            $table->json('good_to_know')->nullable();
            $table->json('faqs')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('price_note')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('payment_terms')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->timestamps();

            $table->unique(['tour_package_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_package_translations');
    }
};
