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
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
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
        // Enforce public disk defaults across any hosting environment.
        config([
            'filesystems.default' => 'public',
            'filament.default_filesystem_disk' => 'public',
            'media-library.disk_name' => 'public',
        ]);

        FileUpload::configureUsing(function (FileUpload $component): void {
            $component->disk('public')->visibility('public');
        });

        ImageColumn::configureUsing(function (ImageColumn $column): void {
            $column->disk('public');
        });

        // Keep public disk URLs aligned with the active host/scheme (e.g. Cloudflare Tunnel, VPS, cPanel).
        Event::listen(RouteMatched::class, function (RouteMatched $event): void {
            if (app()->runningUnitTests()) {
                return;
            }

            $schemeAndHost = rtrim($event->request->getSchemeAndHttpHost(), '/');
            if ($schemeAndHost === '') {
                return;
            }

            $publicDiskUrl = $schemeAndHost . '/storage';
            if (config('filesystems.disks.public.url') !== $publicDiskUrl) {
                config(['filesystems.disks.public.url' => $publicDiskUrl]);
                Storage::forgetDisk('public');
            }
        });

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
