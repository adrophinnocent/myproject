<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tours') && ! Schema::hasColumn('tours', 'child_age_brackets')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->json('child_age_brackets')->nullable()->after('child_price');
            });
        }

        if (Schema::hasTable('safaris') && ! Schema::hasColumn('safaris', 'child_age_brackets')) {
            Schema::table('safaris', function (Blueprint $table) {
                $table->json('child_age_brackets')->nullable()->after('child_price');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tours') && Schema::hasColumn('tours', 'child_age_brackets')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->dropColumn('child_age_brackets');
            });
        }

        if (Schema::hasTable('safaris') && Schema::hasColumn('safaris', 'child_age_brackets')) {
            Schema::table('safaris', function (Blueprint $table) {
                $table->dropColumn('child_age_brackets');
            });
        }
    }
};
