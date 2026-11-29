<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The demo testimonials were seeded with is_published = true. The homepage
     * queries Testimonial::published(), which reads is_published, not
     * is_featured; unpublishing the exact seeded rows is the safe way to stop
     * presenting demo copy as real guest reviews. No row is deleted.
     */
    public function up(): void
    {
        if (! Schema::hasTable('testimonials')
            || ! Schema::hasColumn('testimonials', 'is_published')
            || ! Schema::hasColumn('testimonials', 'is_featured')) {
            return;
        }

        $seeded = [
            [
                'name' => 'Sarah Mitchell',
                'location' => 'New York, USA',
                'content' => 'Absolutely life-changing experience! Our guide knew every animal\'s behavior, we saw all the Big Five.',
            ],
            [
                'name' => 'Marco & Julia',
                'location' => 'Milan, Italy',
                'content' => 'Perfect honeymoon! Safari followed by Zanzibar beach time. The lodges were incredible.',
            ],
            [
                'name' => 'Kim & Family',
                'location' => 'London, UK',
                'content' => 'Family-friendly, professional, and so much fun! Kids loved every minute.',
            ],
        ];

        foreach ($seeded as $row) {
            DB::table('testimonials')
                ->where('name', $row['name'])
                ->where('location', $row['location'])
                ->where('content', $row['content'])
                ->update([
                    'is_published' => false,
                    'is_featured' => false,
                ]);
        }
    }

    public function down(): void
    {
        // Do not republish demo content as real social proof.
    }
};
