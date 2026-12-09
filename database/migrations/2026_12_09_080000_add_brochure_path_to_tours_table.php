<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tours')) {
            return;
        }

        if (! Schema::hasColumn('tours', 'brochure_path')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->string('brochure_path')->nullable()->after('video_url');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('tours')) {
            return;
        }

        if (Schema::hasColumn('tours', 'brochure_path')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->dropColumn('brochure_path');
            });
        }
    }
};
