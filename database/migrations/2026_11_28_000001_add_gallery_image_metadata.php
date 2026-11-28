<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add descriptive metadata for gallery photography. Existing images stay
     * visible: is_published defaults to true and alt/cover text is nullable.
     */
    public function up(): void
    {
        Schema::table('gallery_images', function (Blueprint $table) {
            $table->string('alt_text')->nullable()->after('caption');
            $table->boolean('is_published')->default(true)->after('alt_text');
        });

        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->string('cover_alt_text')->nullable()->after('cover_image');
        });
    }

    public function down(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropColumn('cover_alt_text');
        });

        Schema::table('gallery_images', function (Blueprint $table) {
            $table->dropColumn(['alt_text', 'is_published']);
        });
    }
};
