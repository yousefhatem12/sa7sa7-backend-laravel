<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Feature;
use App\Models\Module;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PricingPlan;
use App\Models\Review;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\Solution;
use App\Models\Tutorial;
use App\Support\CmsCache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Any CMS write invalidates cached public API responses immediately.
        $cachedModels = [
            Page::class,
            PageSection::class,
            Module::class,
            Feature::class,
            Solution::class,
            Sector::class,
            PricingPlan::class,
            Tutorial::class,
            Setting::class,
            Comment::class,
            Review::class,
        ];

        foreach ($cachedModels as $modelClass) {
            $modelClass::saved(fn () => CmsCache::invalidate());
            $modelClass::deleted(fn () => CmsCache::invalidate());
        }
    }
}
