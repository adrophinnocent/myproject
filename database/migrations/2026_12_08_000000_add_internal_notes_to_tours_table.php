<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The admin tour form has always posted an "internal_notes" textarea
     * ("Confidential operational notes for staff and guides only"), but the
     * tours table never had the column and the model never made it fillable,
     * so the field was silently discarded on every save.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tours')) {
            return;
        }

        if (! Schema::hasColumn('tours', 'internal_notes')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->text('internal_notes')->nullable()->after('special_notes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tours') && Schema::hasColumn('tours', 'internal_notes')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->dropColumn('internal_notes');
            });
        }
    }
};
