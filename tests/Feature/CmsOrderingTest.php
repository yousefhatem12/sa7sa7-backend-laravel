<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Filament\Resources\PageResource\RelationManagers\SectionsRelationManager;
use App\Filament\Resources\PageSectionResource\Pages\CreatePageSection;
use App\Filament\Resources\PageSectionResource\Pages\ListPageSections;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use App\Support\CmsCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class CmsOrderingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'api-cache.enabled' => true,
            'cache.default' => 'array',
        ]);

        Cache::flush();

        $this->actingAs(User::factory()->create());
        Gate::before(fn (): bool => true);
    }

    public function test_pages_can_be_reordered_and_the_api_cache_is_invalidated(): void
    {
        $first = Page::create(['title' => 'First', 'slug' => 'first', 'sort_order' => 1]);
        $second = Page::create(['title' => 'Second', 'slug' => 'second', 'sort_order' => 2]);
        $versionBeforeReorder = CmsCache::version();

        Livewire::test(ListPages::class)
            ->call('reorderTable', [$second->id, $first->id]);

        $this->assertSame(
            [$second->id, $first->id],
            Page::query()->ordered()->pluck('id')->all(),
        );
        $this->assertGreaterThan($versionBeforeReorder, CmsCache::version());
    }

    public function test_sections_can_be_reordered_and_the_api_cache_is_invalidated(): void
    {
        $page = Page::create(['title' => 'Home', 'slug' => 'home']);
        $first = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'first',
            'title' => 'First',
            'sort_order' => 1,
        ]);
        $second = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'second',
            'title' => 'Second',
            'sort_order' => 2,
        ]);
        $versionBeforeReorder = CmsCache::version();

        Livewire::test(ListPageSections::class)
            ->call('reorderTable', [$second->id, $first->id]);

        $this->assertSame(
            [$second->id, $first->id],
            PageSection::query()->ordered()->pluck('id')->all(),
        );
        $this->assertGreaterThan($versionBeforeReorder, CmsCache::version());
    }

    public function test_sections_can_be_reordered_from_the_page_relation_manager(): void
    {
        $page = Page::create(['title' => 'Home', 'slug' => 'home-relation']);
        $first = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'first',
            'title' => 'First',
            'sort_order' => 1,
        ]);
        $second = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'second',
            'title' => 'Second',
            'sort_order' => 2,
        ]);
        $versionBeforeReorder = CmsCache::version();

        Livewire::test(SectionsRelationManager::class, [
            'ownerRecord' => $page,
            'pageClass' => EditPage::class,
        ])->call('reorderTable', [$second->id, $first->id]);

        $this->assertSame(
            [$second->id, $first->id],
            PageSection::query()->where('page_id', $page->id)->ordered()->pluck('id')->all(),
        );
        $this->assertGreaterThan($versionBeforeReorder, CmsCache::version());
    }

    public function test_create_forms_render_with_automatic_sort_order_defaults(): void
    {
        Livewire::test(CreatePage::class)->assertHasNoErrors();
        Livewire::test(CreatePageSection::class)->assertHasNoErrors();
    }

    public function test_page_resource_exposes_the_sections_relation_manager(): void
    {
        $this->assertContains(SectionsRelationManager::class, PageResource::getRelations());
    }
}
