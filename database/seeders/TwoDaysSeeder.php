<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TwoDaysSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TwoDaysArushaTarangireSeeder::class,
            TwoDaysManyaraNgorongoroSeeder::class,
            TwoDaysTarangireManyaraSeeder::class,
            TwoDaysTarangireNgorongoroSeeder::class,
            TwoDaysMikumiSeeder::class,
        ]);
    }
}
