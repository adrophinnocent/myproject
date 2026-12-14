<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable()->change();
            $table->integer('duration_days')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('tours')->whereNull('price')->orWhereNull('duration_days')->exists()) {
            throw new \RuntimeException('Cannot make tour draft fields required while incomplete drafts still exist.');
        }

        Schema::table('tours', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable(false)->change();
            $table->integer('duration_days')->nullable(false)->change();
        });
    }
};
