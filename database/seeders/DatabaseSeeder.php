<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PageSeeder::class,
            ModuleSeeder::class,
            FeatureSeeder::class,
            SolutionSeeder::class,
            SectorSeeder::class,
            PricingPlanSeeder::class,
            TutorialSeeder::class,
            SettingSeeder::class,
            CommentReviewSeeder::class,
        ]);
    }
}
