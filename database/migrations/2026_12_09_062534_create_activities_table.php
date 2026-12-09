<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable(); // wildlife, culture, adventure, water_beach
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed default activities
        $activities = [
            // Wildlife
            ['name' => 'Game Drives', 'slug' => 'game-drives', 'category' => 'wildlife', 'sort_order' => 1],
            ['name' => 'Walking Safari', 'slug' => 'walking-safari', 'category' => 'wildlife', 'sort_order' => 2],
            ['name' => 'Balloon Safari', 'slug' => 'balloon-safari', 'category' => 'wildlife', 'sort_order' => 3],
            ['name' => 'Bush Breakfast', 'slug' => 'bush-breakfast', 'category' => 'wildlife', 'sort_order' => 4],
            ['name' => 'Sundowners', 'slug' => 'sundowners', 'category' => 'wildlife', 'sort_order' => 5],
            ['name' => 'Night Game Drive', 'slug' => 'night-game-drive', 'category' => 'wildlife', 'sort_order' => 6],
            ['name' => 'Photography Safari', 'slug' => 'photography-safari', 'category' => 'wildlife', 'sort_order' => 7],
            ['name' => 'Bird Watching', 'slug' => 'bird-watching', 'category' => 'wildlife', 'sort_order' => 8],
            ['name' => 'Big Five Tracking', 'slug' => 'big-five-tracking', 'category' => 'wildlife', 'sort_order' => 9],
            ['name' => 'Migration Viewing', 'slug' => 'migration-viewing', 'category' => 'wildlife', 'sort_order' => 10],

            // Culture
            ['name' => 'Maasai Village Visit', 'slug' => 'maasai-village-visit', 'category' => 'culture', 'sort_order' => 11],
            ['name' => 'Hadzabe Visit', 'slug' => 'hadzabe-visit', 'category' => 'culture', 'sort_order' => 12],
            ['name' => 'Coffee Farm Tour', 'slug' => 'coffee-farm-tour', 'category' => 'culture', 'sort_order' => 13],
            ['name' => 'Stone Town Tour', 'slug' => 'stone-town-tour', 'category' => 'culture', 'sort_order' => 14],
            ['name' => 'Spice Tour', 'slug' => 'spice-tour', 'category' => 'culture', 'sort_order' => 15],
            ['name' => 'Cultural Dance Performance', 'slug' => 'cultural-dance', 'category' => 'culture', 'sort_order' => 16],
            ['name' => 'Local Market Visit', 'slug' => 'local-market-visit', 'category' => 'culture', 'sort_order' => 17],
            ['name' => 'School Visit', 'slug' => 'school-visit', 'category' => 'culture', 'sort_order' => 18],
            ['name' => 'Traditional Cooking Class', 'slug' => 'traditional-cooking', 'category' => 'culture', 'sort_order' => 19],
            ['name' => 'Arusha City Tour', 'slug' => 'arusha-city-tour', 'category' => 'culture', 'sort_order' => 20],

            // Adventure
            ['name' => 'Kilimanjaro Trekking', 'slug' => 'kilimanjaro-trekking', 'category' => 'adventure', 'sort_order' => 21],
            ['name' => 'Mount Meru Climb', 'slug' => 'mount-meru-climb', 'category' => 'adventure', 'sort_order' => 22],
            ['name' => 'Waterfall Hike', 'slug' => 'waterfall-hike', 'category' => 'adventure', 'sort_order' => 23],
            ['name' => 'Cycling', 'slug' => 'cycling', 'category' => 'adventure', 'sort_order' => 24],
            ['name' => 'Horseback Riding', 'slug' => 'horseback-riding', 'category' => 'adventure', 'sort_order' => 25],
            ['name' => 'Camel Safari', 'slug' => 'camel-safari', 'category' => 'adventure', 'sort_order' => 26],
            ['name' => 'Quad Biking', 'slug' => 'quad-biking', 'category' => 'adventure', 'sort_order' => 27],
            ['name' => 'Canoeing', 'slug' => 'canoeing', 'category' => 'adventure', 'sort_order' => 28],
            ['name' => 'Rock Climbing', 'slug' => 'rock-climbing', 'category' => 'adventure', 'sort_order' => 29],
            ['name' => 'Paragliding', 'slug' => 'paragliding', 'category' => 'adventure', 'sort_order' => 30],

            // Water & Beach
            ['name' => 'Snorkeling', 'slug' => 'snorkeling', 'category' => 'water_beach', 'sort_order' => 31],
            ['name' => 'Diving', 'slug' => 'diving', 'category' => 'water_beach', 'sort_order' => 32],
            ['name' => 'Dolphin Tour', 'slug' => 'dolphin-tour', 'category' => 'water_beach', 'sort_order' => 33],
            ['name' => 'Dhow Cruise', 'slug' => 'dhow-cruise', 'category' => 'water_beach', 'sort_order' => 34],
            ['name' => 'Safari Blue', 'slug' => 'safari-blue', 'category' => 'water_beach', 'sort_order' => 35],
            ['name' => 'Kite Surfing', 'slug' => 'kite-surfing', 'category' => 'water_beach', 'sort_order' => 36],
            ['name' => 'Deep Sea Fishing', 'slug' => 'deep-sea-fishing', 'category' => 'water_beach', 'sort_order' => 37],
            ['name' => 'Sunset Cruise', 'slug' => 'sunset-cruise', 'category' => 'water_beach', 'sort_order' => 38],
            ['name' => 'Swimming with Turtles', 'slug' => 'swimming-turtles', 'category' => 'water_beach', 'sort_order' => 39],
            ['name' => 'Beach Relaxation', 'slug' => 'beach-relaxation', 'category' => 'water_beach', 'sort_order' => 40],
        ];

        foreach ($activities as $activity) {
            \App\Models\Activity::create(array_merge($activity, ['is_active' => true]));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
