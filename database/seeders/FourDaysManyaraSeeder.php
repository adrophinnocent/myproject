<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FourDaysManyaraSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FourDaysManyaraSerengetiNgorongoroSeeder::class);
    }
}
