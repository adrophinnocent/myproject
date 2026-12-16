<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataPreservationOnEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_blog_post_preserves_existing_featured_image_and_meta_when_omitted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $cat = BlogCategory::create(['name' => 'News', 'slug' => 'news']);

        $post = BlogPost::create([
            'author_id' => $admin->id,
            'category_id' => $cat->id,
            'title' => 'Original Blog Title',
            'slug' => 'original-blog-title',
            'excerpt' => 'Original excerpt summary',
            'content' => 'Original rich content body.',
            'featured_image' => 'blog/cover/existing_photo.webp',
            'hero_caption' => 'Original hero caption',
            'meta_title' => 'Original SEO Title',
            'meta_description' => 'Original SEO Description',
            'is_published' => true,
        ]);

        // Submit update with ONLY title change (omitting featured image file)
        $response = $this->actingAs($admin)->put(route('admin.blog.update', $post), [
            'title' => 'Updated Blog Title Only',
            'category_id' => $cat->id,
            'content' => 'Original rich content body.',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.blog.index'));

        $fresh = $post->fresh();
        $this->assertEquals('Updated Blog Title Only', $fresh->title);
        $this->assertEquals('blog/cover/existing_photo.webp', $fresh->featured_image);
        $this->assertEquals('Original excerpt summary', $fresh->excerpt);
        $this->assertEquals('Original hero caption', $fresh->hero_caption);
        $this->assertEquals('Original SEO Title', $fresh->meta_title);
    }

    public function test_editing_tour_preserves_existing_featured_image_and_itinerary_when_omitted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $cat = Category::create(['name' => 'Safari', 'slug' => 'safari']);
        $dest = Destination::create(['name' => 'Serengeti', 'slug' => 'serengeti']);

        $tour = Tour::create([
            'title' => 'Original Safari Package',
            'slug' => 'original-safari-package',
            'category_id' => $cat->id,
            'destination_id' => $dest->id,
            'price' => 1500,
            'duration_days' => 3,
            'featured_image' => 'tours/existing_cover.webp',
            'itinerary' => [
                ['day' => 1, 'title' => 'Day 1 Arusha to Serengeti', 'description' => 'Drive to Serengeti.'],
                ['day' => 2, 'title' => 'Day 2 Serengeti Safari', 'description' => 'Full day game drive.'],
            ],
            'inclusions' => ['Park fees', 'Meals', 'Transport'],
            'is_published' => true,
        ]);

        // Submit update to change price ONLY (omitting featured_image_upload and itinerary inputs)
        $response = $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
            'title' => 'Original Safari Package',
            'category_id' => $cat->id,
            'destination_id' => $dest->id,
            'price' => 1750,
            'duration_days' => 3,
            'save_action' => 'publish',
        ]);

        $fresh = $tour->fresh();
        $this->assertEquals(1750, (float) $fresh->price);
        $this->assertEquals('tours/existing_cover.webp', $fresh->featured_image);
        $this->assertCount(2, $fresh->itinerary);
        $this->assertEquals('Day 1 Arusha to Serengeti', $fresh->itinerary[0]['title']);
        $this->assertEquals(['Park fees', 'Meals', 'Transport'], $fresh->inclusions);
    }
}
