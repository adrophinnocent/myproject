<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pickup used to share the accommodation_preference column with the
     * package name, which overwrote the guest's choice. Give it its own field.
     * The idempotent guard keeps repeat deploys safe.
     */
    public function up(): void
    {
        if (! Schema::hasTable('bookings') || Schema::hasColumn('bookings', 'pickup_location')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('pickup_location')->nullable()->after('accommodation_preference');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'pickup_location')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('pickup_location');
            });
        }
    }
};
