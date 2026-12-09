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

            // Wildlife (additional)
            ['name' => 'Predator Tracking', 'slug' => 'predator-tracking', 'category' => 'wildlife', 'sort_order' => 41],
            ['name' => 'Cheetah Tracking', 'slug' => 'cheetah-tracking', 'category' => 'wildlife', 'sort_order' => 42],
            ['name' => 'Leopard Spotting', 'slug' => 'leopard-spotting', 'category' => 'wildlife', 'sort_order' => 43],
            ['name' => 'Lion Pride Observation', 'slug' => 'lion-pride-observation', 'category' => 'wildlife', 'sort_order' => 44],
            ['name' => 'Elephant Herding', 'slug' => 'elephant-herding', 'category' => 'wildlife', 'sort_order' => 45],
            ['name' => 'Rhino Tracking', 'slug' => 'rhino-tracking', 'category' => 'wildlife', 'sort_order' => 46],
            ['name' => 'Buffalo Tracking', 'slug' => 'buffalo-tracking', 'category' => 'wildlife', 'sort_order' => 47],
            ['name' => 'Hippo Pool Visit', 'slug' => 'hippo-pool-visit', 'category' => 'wildlife', 'sort_order' => 48],
            ['name' => 'Crocodile Viewing', 'slug' => 'crocodile-viewing', 'category' => 'wildlife', 'sort_order' => 49],
            ['name' => 'Flamingo Watching', 'slug' => 'flamingo-watching', 'category' => 'wildlife', 'sort_order' => 50],

            // Culture (additional)
            ['name' => 'Datoga Tribe Visit', 'slug' => 'datoga-tribe-visit', 'category' => 'culture', 'sort_order' => 51],
            ['name' => 'Iraqw Tribe Visit', 'slug' => 'iraqw-tribe-visit', 'category' => 'culture', 'sort_order' => 52],
            ['name' => 'Monduli Maasai Market', 'slug' => 'monduli-maasai-market', 'category' => 'culture', 'sort_order' => 53],
            ['name' => 'Baatwa Bushmen Experience', 'slug' => 'baatwa-bushmen-experience', 'category' => 'culture', 'sort_order' => 54],
            ['name' => 'Mto wa Mbu Village Walk', 'slug' => 'mto-wa-mbu-village-walk', 'category' => 'culture', 'sort_order' => 55],
            ['name' => 'Banana Plantation Tour', 'slug' => 'banana-plantation-tour', 'category' => 'culture', 'sort_order' => 56],
            ['name' => 'Tanzanite Shopping', 'slug' => 'tanzanite-shopping', 'category' => 'culture', 'sort_order' => 57],
            ['name' => 'Makonde Wood Carving Workshop', 'slug' => 'makonde-carving-workshop', 'category' => 'culture', 'sort_order' => 58],
            ['name' => 'Tingatinga Art Studio Visit', 'slug' => 'tingatinga-art-studio', 'category' => 'culture', 'sort_order' => 59],
            ['name' => 'Old Fort Visit', 'slug' => 'old-fort-visit', 'category' => 'culture', 'sort_order' => 60],

            // Adventure (additional)
            ['name' => "Olduvai Gorge Visit", 'slug' => 'olduvai-gorge-visit', 'category' => 'adventure', 'sort_order' => 61],
            ['name' => 'Shira Plateau Hike', 'slug' => 'shira-plateau-hike', 'category' => 'adventure', 'sort_order' => 62],
            ['name' => 'Materuni Waterfalls Hike', 'slug' => 'materuni-waterfalls-hike', 'category' => 'adventure', 'sort_order' => 63],
            ['name' => 'Kikuletwa Hot Springs', 'slug' => 'kikuletwa-hot-springs', 'category' => 'adventure', 'sort_order' => 64],
            ['name' => 'Chemka Hot Springs', 'slug' => 'chemka-hot-springs', 'category' => 'adventure', 'sort_order' => 65],
            ['name' => 'Lake Natron Walk', 'slug' => 'lake-natron-walk', 'category' => 'adventure', 'sort_order' => 66],
            ['name' => 'Empakaai Crater Hike', 'slug' => 'empakaai-crater-hike', 'category' => 'adventure', 'sort_order' => 67],
            ['name' => 'Olmoti Crater Hike', 'slug' => 'olmoti-crater-hike', 'category' => 'adventure', 'sort_order' => 68],

            // Water & Beach (additional)
            ['name' => 'Prison Island Visit', 'slug' => 'prison-island-visit', 'category' => 'water_beach', 'sort_order' => 69],
            ['name' => 'Jozani Forest Tour', 'slug' => 'jozani-forest-tour', 'category' => 'water_beach', 'sort_order' => 70],
            ['name' => 'Nakupenda Sandbank Picnic', 'slug' => 'nakupenda-sandbank-picnic', 'category' => 'water_beach', 'sort_order' => 71],
            ['name' => 'Kendwa Beach Party', 'slug' => 'kendwa-beach-party', 'category' => 'water_beach', 'sort_order' => 72],
            ['name' => 'Stand Up Paddleboarding', 'slug' => 'paddleboarding', 'category' => 'water_beach', 'sort_order' => 73],
            ['name' => 'Windsurfing', 'slug' => 'windsurfing', 'category' => 'water_beach', 'sort_order' => 74],
            ['name' => 'Kayaking', 'slug' => 'kayaking', 'category' => 'water_beach', 'sort_order' => 75],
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
