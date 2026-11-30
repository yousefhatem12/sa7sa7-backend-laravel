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
        ]);

        // Mock media is optional and only for local development/demo data.
        // Keeping it out of the default test seed preserves image-fallback API contracts.
        if (app()->environment('local')) {
            $this->call(MockMediaSeeder::class);
        }
    }
}
