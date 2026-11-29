<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brochure_leads', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('preferred_language', 10)->default('en');
            $table->boolean('marketing_consent')->default(false);
            $table->timestamp('marketing_consent_at')->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->unsignedInteger('download_count')->default(1);
            $table->timestamp('last_download_at')->nullable();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('quotation_id')->nullable()->constrained('trip_plans')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('brochure_lead_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brochure_lead_id')->constrained('brochure_leads')->cascadeOnDelete();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->nullOnDelete();
            $table->foreignId('safari_id')->nullable()->constrained('safaris')->nullOnDelete();
            $table->string('package_title');
            $table->string('package_slug');
            $table->string('language', 10)->default('en');
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->boolean('email_sent')->default(true);
            $table->timestamp('email_sent_at')->nullable();
            $table->text('email_error')->nullable();
            $table->string('download_ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brochure_lead_downloads');
        Schema::dropIfExists('brochure_leads');
    }
};
