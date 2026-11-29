<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Two family-safari tours shared the same meta title, so Google saw one
     * duplicated commercial page instead of two distinct itineraries. The
     * update is conditional on the old value and never overwrites a title an
     * editor has already customised.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tours') || ! Schema::hasColumn('tours', 'meta_title')) {
            return;
        }

        DB::table('tours')
            ->where('slug', '6-days-tanzania-family-adventure-safari')
            ->where(function ($query) {
                $query->whereNull('meta_title')
                    ->orWhere('meta_title', '')
                    ->orWhere('meta_title', 'like', 'Tanzania Family Safari Packages%');
            })
            ->update([
                'meta_title' => '6-Day Tanzania Family Safari | Twina Safaris',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Do not restore a duplicate title.
    }
};
