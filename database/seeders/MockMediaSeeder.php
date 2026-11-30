<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\Module;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Sector;
use App\Models\Solution;
use App\Models\Tutorial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds real mock image files and attaches them to API-visible image fields.
 *
 * Existing non-empty image values are never overwritten, so files uploaded
 * from Filament remain authoritative.
 */
class MockMediaSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const MOCK_IMAGES = [
        'hero-dashboard.png' => 'hero-dashboard.png',
        'tech-security-visual.png' => 'tech-security-visual.png',
        'sectors-showcase/retail-stores.png' => 'sectors-showcase/retail-stores.png',
        'by_activity/clothing-fashion.png' => 'by_activity/clothing-fashion.png',
        'units_explorer/sales-management.png' => 'units_explorer/sales-management.png',
        'pricing/plans.png' => 'pricing/plans.png',
    ];

    public function run(): void
    {
        $this->publishMockFiles();

        Page::query()->whereNull('hero_image')->orWhere('hero_image', '')->each(function (Page $page): void {
            $page->update(['hero_image' => $this->imageFor($page->slug, 'hero')]);
        });

        PageSection::query()->with('page')->each(function (PageSection $section): void {
            $pageSlug = $section->page?->slug ?? '';
            $sectionKey = $section->section_key ?? '';
            $updates = [];

            // Hero sections intentionally fall back to Page::hero_image, which admins
            // control from the Pages resource; do not override that contract.
            if (blank($section->image) && $sectionKey !== 'hero') {
                $updates['image'] = $this->imageFor($pageSlug . ' ' . $sectionKey);
            }

            $items = $section->items ?? [];

            if (is_array($items) && $items !== []) {
                $updates['items'] = $this->fillItemImages($items, $sectionKey);
            }

            if ($updates !== []) {
                $section->update($updates);
            }
        });

        foreach ([Module::class, Feature::class, Solution::class, Sector::class] as $modelClass) {
            $modelClass::query()->whereNull('image')->orWhere('image', '')->each(function ($record) use ($modelClass): void {
                $record->update(['image' => $this->imageFor($record->slug ?? $modelClass)]);
            });
        }

        Tutorial::query()->whereNull('thumbnail')->orWhere('thumbnail', '')->each(function (Tutorial $tutorial): void {
            $tutorial->update(['thumbnail' => $this->imageFor($tutorial->slug ?? 'hero-dashboard.png')]);
        });
    }

    private function publishMockFiles(): void
    {
        foreach (self::MOCK_IMAGES as $sourceName => $targetPath) {
            $source = public_path('images/mock/' . $sourceName);
            $storagePath = 'page-sections/' . $targetPath;

            if (! Storage::disk('public')->exists($storagePath) && is_file($source)) {
                Storage::disk('public')->put($storagePath, file_get_contents($source));
            }
        }
    }

    /**
     * @param  array<int|string, mixed>  $items
     * @return array<int|string, mixed>
     */
    private function fillItemImages(array $items, string $sectionKey): array
    {
        foreach ($items as &$item) {
            if (! is_array($item)) {
                continue;
            }

            $identity = implode(' ', [
                $item['key'] ?? '',
                $item['slug'] ?? '',
                $item['title'] ?? '',
                $item['name'] ?? '',
            ]);

            if (blank($item['image'] ?? null)) {
                $item['image'] = $this->imageFor($sectionKey . ' ' . $identity);
            }

            if (isset($item['steps']) && is_array($item['steps'])) {
                foreach ($item['steps'] as &$step) {
                    if (is_array($step) && blank($step['image'] ?? null)) {
                        $step['image'] = $this->imageFor($sectionKey . ' ' . ($step['title'] ?? ''));
                    }
                }
                unset($step);
            }

            if (isset($item['rows']) && is_array($item['rows'])) {
                foreach ($item['rows'] as &$row) {
                    if (is_array($row) && blank($row['image'] ?? null)) {
                        $row['image'] = $this->imageFor($sectionKey . ' ' . ($row['title'] ?? ''));
                    }
                }
                unset($row);
            }
        }

        unset($item);

        if (isset($items['columns']) && is_array($items['columns'])) {
            foreach ($items['columns'] as &$column) {
                if (is_array($column) && blank($column['image'] ?? null)) {
                    $column['image'] = $this->imageFor($sectionKey);
                }
            }
            unset($column);
        }

        return $items;
    }

    private function imageFor(string $identity): string
    {
        $identity = Str::lower($identity);

        if (Str::contains($identity, ['pricing', 'plan', 'باقة'])) {
            return 'page-sections/pricing/plans.png';
        }

        if (Str::contains($identity, ['tech', 'security', 'cloud', 'أمان', 'تقنية'])) {
            return 'page-sections/tech-security-visual.png';
        }

        if (Str::contains($identity, ['retail', 'supermarket', 'wholesale', 'distribution', 'restaurant', 'commercial', 'branch', 'تجزئة', 'سوبر', 'جملة', 'توزيع', 'مطاعم', 'فروع'])) {
            return 'page-sections/sectors-showcase/retail-stores.png';
        }

        if (Str::contains($identity, ['fashion', 'clothing', 'electronics', 'pharmacy', 'pharmacies', 'beauty', 'auto', 'home-appliances', 'ملابس', 'إلكترون', 'صيدل', 'تجميل', 'سيارات'])) {
            return 'page-sections/by_activity/clothing-fashion.png';
        }

        if (Str::contains($identity, ['sales', 'مبيعات', 'why_sa7sa7', 'general_features', 'units_explorer', 'by_activity', 'served_sectors', 'sector_details'])) {
            return 'page-sections/units_explorer/sales-management.png';
        }

        return 'page-sections/hero-dashboard.png';
    }
}
