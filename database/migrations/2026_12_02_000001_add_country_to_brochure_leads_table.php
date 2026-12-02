<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('brochure_leads') || Schema::hasColumn('brochure_leads', 'country')) {
            return;
        }

        Schema::table('brochure_leads', function (Blueprint $table) {
            // Optional, visitor supplied. Kept nullable so existing leads are
            // untouched and the form never forces extra personal data.
            $table->string('country', 100)->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('brochure_leads') || ! Schema::hasColumn('brochure_leads', 'country')) {
            return;
        }

        Schema::table('brochure_leads', function (Blueprint $table) {
            $table->dropColumn('country');
        });
    }
};
