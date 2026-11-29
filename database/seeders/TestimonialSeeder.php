<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        // These are demo rows, not real guest reviews. Keep them unpublished
        // so they can never appear on the homepage or be mistaken for
        // verified social proof. Replace them with real, attributable reviews.
        $testimonials = [
            [
                'name' => 'Sarah Mitchell',
                'location' => 'New York, USA',
                'content' => 'Absolutely life-changing experience! Our guide knew every animal\'s behavior, we saw all the Big Five.',
                'is_published' => false,
                'is_featured' => false,
            ],
            [
                'name' => 'Marco & Julia',
                'location' => 'Milan, Italy',
                'content' => 'Perfect honeymoon! Safari followed by Zanzibar beach time. The lodges were incredible.',
                'is_published' => false,
                'is_featured' => false,
            ],
            [
                'name' => 'Kim & Family',
                'location' => 'London, UK',
                'content' => 'Family-friendly, professional, and so much fun! Kids loved every minute.',
                'is_published' => false,
                'is_featured' => false,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                [
                    'name' => $testimonial['name'],
                    'location' => $testimonial['location'],
                ],
                $testimonial
            );
        }
    }
}
