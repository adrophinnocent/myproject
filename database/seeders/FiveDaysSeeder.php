<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FiveDaysSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FiveDaysArushaManyaraSerengetiNgorongoroSeeder::class,
            FiveDaysArushaTarangireSerengetiNgorongoroSeeder::class,
            FiveDaysTarangireSerengetiNgorongoroManyaraSeeder::class,
        ]);
    }
}
