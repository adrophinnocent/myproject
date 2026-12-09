<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_translations', function (Blueprint $table) {
            $table->boolean('is_outdated')->default(false)->after('locale');
            $table->boolean('manually_edited')->default(false)->after('is_outdated');
            $table->timestamp('generated_at')->nullable()->after('manually_edited');
        });
    }

    public function down(): void
    {
        Schema::table('tour_translations', function (Blueprint $table) {
            $table->dropColumn(['is_outdated', 'manually_edited', 'generated_at']);
        });
    }
};
