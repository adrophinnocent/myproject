<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            UserSeeder::class,
            DestinationSeeder::class,
            CategorySeeder::class,
            BlogCategorySeeder::class,
            TourSeeder::class,
            ChristmasSafariTourSeeder::class,
            NdutuMigrationSafariSeeder::class,
            FourDaysTarangireSerengetiNgorongoroSeeder::class,
            FourDaysTarangireManyaraNgorongoroMateruniSeeder::class,
            TwoDaysManyaraNgorongoroSeeder::class,
            FiveDaysTarangireSerengetiNgorongoroManyaraSeeder::class,
            FiveDaysNyerereMikumiUdzungwaSeeder::class,
            FiveDaysNyerereMikumiSeeder::class,
            FiveDaysManyaraSerengetiNgorongoroSeeder::class,
            FiveDaysSerengetiNgorongoroTarangireSeeder::class,
            FiveDaysTarangireNdutuNgorongoroSeeder::class,
            TarangireManyaraNgorongoroMateruniTourSeeder::class,
            FourDaysManyaraNgorongoroTarangireSeeder::class,
            FourDaysSerengetiNgorongoroTourSeeder::class,
            TwoDaysArushaManyaraSeeder::class,
            TwoDaysArushaNgorongoroSeeder::class,
            ThreeDaysTarangireNgorongoroManyaraSeeder::class,
            SevenDaysKilimanjaroMachameSeeder::class,
            FiveDaysSerengetiNgorongoroBigFiveSeeder::class,
            RoomTypeSeeder::class,
            TourImageSeeder::class,
            BookingSeeder::class,
            // ReviewSeeder::class,
            TestimonialSeeder::class,
            BlogPostSeeder::class,
            ChristmasSafariArticleSeeder::class,
            SliderSeeder::class,
            SettingSeeder::class,
            // Repairs known thin/broken SEO fields without overwriting valid edits.
            SeoContentCleanupSeeder::class,
        ]);
    }
}
