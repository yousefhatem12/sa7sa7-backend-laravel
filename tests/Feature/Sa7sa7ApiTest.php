<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactInquiryResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\FeatureResource;
use App\Filament\Resources\ModuleResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageSectionResource;
use App\Filament\Resources\PricingPlanResource;
use App\Filament\Resources\SectorResource;
use App\Filament\Resources\SettingResource;
use App\Filament\Resources\SolutionResource;
use App\Filament\Resources\TutorialResource;
use App\Models\ContactInquiry;
use App\Models\ContactMessage;
use App\Models\Feature;
use App\Models\Module;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PricingPlan;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\Solution;
use App\Models\Tutorial;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Sa7sa7ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Existing endpoint tests simulate previously uploaded Filament assets by storing paths in DB.
        foreach ([
            'icons/accounting.svg',
            'modules/accounting-fallback.png',
            'modules/accounting.png',
            'modules/inventory-fallback.png',
            'modules/reports-ai.png',
            'page-sections/about-cta.png',
            'page-sections/about-hero.png',
            'page-sections/about-our-mission.png',
            'page-sections/about-our-story.png',
            'page-sections/about-our-vision.png',
            'page-sections/about-values.png',
            'page-sections/advantages-hero.png',
            'page-sections/clothing-fashion-detail.png',
            'page-sections/clothing-fashion.png',
            'page-sections/cloud-feature.png',
            'page-sections/comparison-banner.png',
            'page-sections/contact-cta.png',
            'page-sections/contact-faq-1.png',
            'page-sections/contact-hero.png',
            'page-sections/contact-inquiry.png',
            'page-sections/explain-hero.png',
            'page-sections/explain-sales.png',
            'page-sections/faq-billing.png',
            'page-sections/general-features.png',
            'page-sections/hero-main.png',
            'page-sections/linkage-step-02.png',
            'page-sections/mission-01.png',
            'page-sections/modules-showcase/sales.png',
            'page-sections/our-story-visual.png',
            'page-sections/our-vision-visual.png',
            'page-sections/plan-starter.png',
            'page-sections/pricing-comparison/sales.png',
            'page-sections/pricing-faq.png',
            'page-sections/pricing-hero.png',
            'page-sections/pricing-plans-banner.png',
            'page-sections/role-permissions.png',
            'page-sections/sales-management.png',
            'page-sections/sectors-cta.png',
            'page-sections/sectors-details.png',
            'page-sections/sectors-hero.png',
            'page-sections/sectors-served-grid.png',
            'page-sections/sectors-showcase/retail-stores.png',
            'page-sections/solutions-cta.png',
            'page-sections/solutions-hero.png',
            'page-sections/tech-security-visual.png',
            'page-sections/units-linkage.png',
            'page-sections/value-01.png',
            'page-sections/values-compass.png',
            'page-sections/why-01.png',
            'page-sections/workflow-sync/sales-flow.png',
            'page-sections/workflow-sync/step-01.png',
            'pages/home-hero.png',
            'sectors/restaurants-cafes.png',
            'sectors/restaurants-detail.png',
            'sectors/restaurants-fallback.png',
            'settings/logo.png',
            'tutorials/chart-guide.webp',
        ] as $fixturePath) {
            Storage::disk('public')->put($fixturePath, 'fake-image-bytes');
        }
    }

    public function test_seeders_are_idempotent_and_populate_core_data(): void
    {
        $this->seed();

        $salesModule = Module::where('slug', 'sales')->firstOrFail();
        $salesModule->update(['name' => 'مبيعات مخصصة']);

        $hubSection = PageSection::where('section_key', 'modules_hub')->firstOrFail();
        $hubSection->update(['title' => 'عنوان مخصص من الإدارة']);

        $this->seed();

        $this->assertDatabaseCount('pages', 10);
        $this->assertDatabaseCount('page_sections', 36);
        $this->assertDatabaseCount('modules', 13);
        $this->assertDatabaseCount('features', 6);
        $this->assertDatabaseCount('solutions', 3);
        $this->assertDatabaseCount('sectors', 5);
        $this->assertDatabaseCount('pricing_plans', 3);
        $this->assertDatabaseCount('tutorials', 4);
        $this->assertDatabaseCount('settings', 11);
        $this->assertDatabaseCount('comments', 8);
        $this->assertDatabaseCount('reviews', 7);

        $this->assertSame('مبيعات مخصصة', $salesModule->fresh()->name);
        $this->assertSame('عنوان مخصص من الإدارة', $hubSection->fresh()->title);
    }

    public function test_home_and_page_endpoints_return_expected_structure_and_exclude_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $home->update(['hero_image' => 'pages/home-hero.png']);

        PageSection::create([
            'page_id' => $home->id,
            'section_key' => 'inactive_test',
            'title' => 'قسم غير نشط',
            'is_active' => false,
            'sort_order' => 99,
        ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.hero.section_key', 'hero')
            ->assertJsonPath('data.hero.badge', 'منظومة حساباتي ERP')
            ->assertJsonPath('data.hero.title', 'كل تفاصيل شغلك... فى مكان واحد')
            ->assertJsonPath('data.hero.highlighted_text', 'فى مكان واحد')
            ->assertJsonPath('data.hero.image', asset('storage/pages/home-hero.png'))
            ->assertJsonPath('data.modules_hub.section_key', 'modules_hub')
            ->assertJsonPath('data.modules_hub.center_label', 'صحصح ERP')
            ->assertJsonCount(13, 'data.modules_hub.modules')
            ->assertJsonPath('data.modules_showcase.section_key', 'modules_showcase')
            ->assertJsonCount(8, 'data.modules_showcase.tabs')
            ->assertJsonPath('data.workflow_sync.section_key', 'workflow_sync')
            ->assertJsonPath('data.workflow_sync.default_flow', 'sales')
            ->assertJsonCount(4, 'data.workflow_sync.flows')
            ->assertJsonPath('data.sectors_showcase.section_key', 'sectors_showcase')
            ->assertJsonPath('data.sectors_showcase.badge', 'القطاعات')
            ->assertJsonCount(7, 'data.sectors_showcase.sectors')
            ->assertJsonPath('data.why_sa7sa7.section_key', 'why_sa7sa7')
            ->assertJsonPath('data.why_sa7sa7.badge', 'ليه صحصح؟')
            ->assertJsonCount(8, 'data.why_sa7sa7.items')
            ->assertJsonPath('data.tech_security.section_key', 'tech_security')
            ->assertJsonPath('data.tech_security.badge', 'التقنية والأمان')
            ->assertJsonCount(6, 'data.tech_security.items')
            ->assertJsonPath('data.page.slug', 'home')
            ->assertJsonPath('data.page.hero_image', asset('storage/pages/home-hero.png'))
            ->assertJsonCount(8, 'data.page.sections')
            ->assertJsonCount(7, 'data.modules')
            ->assertJsonCount(3, 'data.solutions')
            ->assertJsonCount(5, 'data.sectors')
            ->assertJsonCount(3, 'data.pricing_plans')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'hero' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'highlighted_text',
                        'description',
                        'image',
                        'primary_cta' => ['label', 'url'],
                        'secondary_cta' => ['label', 'url'],
                        'preview' => [
                            'pos' => ['title', 'icon', 'image'],
                            'inventory' => ['title', 'toggles'],
                            'permissions' => ['title', 'roles'],
                        ],
                    ],
                    'modules_hub' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'subtitle',
                        'center_label',
                        'ai_callout' => ['badge', 'title', 'subtitle', 'highlighted_module_slug'],
                        'modules',
                    ],
                    'modules_showcase' => [
                        'id',
                        'section_key',
                        'title',
                        'subtitle',
                        'image',
                        'tabs',
                    ],
                    'workflow_sync' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'subtitle',
                        'image',
                        'default_flow',
                        'flows',
                    ],
                    'sectors_showcase' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'subtitle',
                        'image',
                        'sectors',
                    ],
                    'why_sa7sa7' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'image',
                        'cta' => ['label', 'url'],
                        'items',
                    ],
                    'tech_security' => [
                        'id',
                        'section_key',
                        'badge',
                        'title',
                        'subtitle',
                        'visual_image',
                        'image',
                        'cta' => ['label', 'url'],
                        'items',
                    ],
                    'page' => ['id', 'slug', 'title', 'hero_image', 'sections'],
                    'modules',
                    'solutions',
                    'sectors',
                    'pricing_plans',
                    'settings' => ['general', 'contact', 'social', 'seo'],
                ],
            ]);

        $this->getJson('/api/pages/home')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'home')
            ->assertJsonCount(8, 'data.sections');

        $this->get('/api/pages/non-existent-slug')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Page not found.',
            ]);
    }

    public function test_home_hero_endpoint_returns_structured_data_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $heroSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $heroSection->update([
            'image' => 'page-sections/hero-main.png',
        ]);

        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'منظومة حساباتي ERP')
            ->assertJsonPath('data.title', 'كل تفاصيل شغلك... فى مكان واحد')
            ->assertJsonPath('data.highlighted_text', 'فى مكان واحد')
            ->assertJsonPath('data.description', 'صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.')
            ->assertJsonPath('data.image', asset('storage/page-sections/hero-main.png'))
            ->assertJsonPath('data.primary_cta.label', 'اكتشف إمكانيات صحصح')
            ->assertJsonPath('data.primary_cta.url', '/features')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرض توضيحي')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.preview.pos.title', 'شاشة الكاشير ونقطة البيع الحية (POS)')
            ->assertJsonPath('data.preview.inventory.title', 'المخزون')
            ->assertJsonPath('data.preview.inventory.toggles', [
                'جرد بالباركود',
                'تنبيه النواقص',
                'تحويل بين الفروع',
            ])
            ->assertJsonPath('data.preview.permissions.title', 'الصلاحيات')
            ->assertJsonPath('data.preview.permissions.roles', [
                'كاشير',
                'محاسب',
                'مدير فرع',
            ]);

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/home/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home hero not found.',
            ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.hero', null);

        $heroSection->update(['is_active' => true]);
        $home->update(['is_active' => false]);

        $this->getJson('/api/home/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home hero not found.',
            ]);
    }

    public function test_home_modules_hub_endpoint_returns_13_modules_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $hubSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'modules_hub')
            ->firstOrFail();

        Module::where('slug', 'reports-ai')->update([
            'image' => 'modules/reports-ai.png',
        ]);

        $response = $this->getJson('/api/home/modules-hub')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'modules_hub')
            ->assertJsonPath('data.badge', 'منصة واحدة')
            ->assertJsonPath('data.title', 'كل أدوات إدارة أعمالك... أخيرًا في نظام واحد')
            ->assertJsonPath('data.subtitle', '١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.')
            ->assertJsonPath('data.center_label', 'صحصح ERP')
            ->assertJsonPath('data.ai_callout.badge', 'تحليل ونتائج أذكى بالـ AI')
            ->assertJsonPath('data.ai_callout.title', '✦ تحليل ونتائج أذكى بالـ AI')
            ->assertJsonPath('data.ai_callout.subtitle', 'قرارات أوضح من بياناتك')
            ->assertJsonPath('data.ai_callout.highlighted_module_slug', 'reports-ai')
            ->assertJsonCount(13, 'data.modules')
            ->assertJsonPath('data.modules.0.slug', 'sales')
            ->assertJsonPath('data.modules.2.slug', 'reports-ai')
            ->assertJsonPath('data.modules.2.image', asset('storage/modules/reports-ai.png'))
            ->assertJsonPath('data.modules.12.slug', 'pos');

        $expectedSlugs = [
            'sales',
            'users-permissions',
            'reports-ai',
            'crm',
            'hr',
            'branches-warehouses',
            'accounting',
            'accounts-treasury',
            'suppliers',
            'customers',
            'purchases',
            'inventory',
            'pos',
        ];

        $this->assertSame($expectedSlugs, array_column($response->json('data.modules'), 'slug'));

        $hubSection->update(['is_active' => false]);

        $this->getJson('/api/home/modules-hub')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home modules hub not found.',
            ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.modules_hub', null);

        $hubSection->update(['is_active' => true]);
        $home->update(['is_active' => false]);

        $this->getJson('/api/home/modules-hub')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home modules hub not found.',
            ]);
    }

    public function test_home_modules_showcase_and_single_tab_endpoints_return_tabs_with_images_and_404_when_missing(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $showcaseSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'modules_showcase')
            ->firstOrFail();

        $items = $showcaseSection->items;
        $items[0]['image'] = 'page-sections/modules-showcase/sales.png';
        $items[1]['image'] = 'https://cdn.example.com/pos-showcase.png';
        $showcaseSection->update(['items' => $items]);

        Module::where('slug', 'inventory')->update([
            'image' => 'modules/inventory-fallback.png',
        ]);

        $response = $this->getJson('/api/home/modules-showcase')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'modules_showcase')
            ->assertJsonPath('data.title', 'كل وحدة بتعمل شغلها بالتفصيل')
            ->assertJsonPath('data.subtitle', 'اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.')
            ->assertJsonCount(8, 'data.tabs')
            ->assertJsonPath('data.tabs.0.key', 'sales')
            ->assertJsonPath('data.tabs.0.tab_label', 'المبيعات')
            ->assertJsonPath('data.tabs.0.show_enlarge_button', false)
            ->assertJsonPath('data.tabs.0.image', asset('storage/page-sections/modules-showcase/sales.png'))
            ->assertJsonPath('data.tabs.0.image_url', asset('storage/page-sections/modules-showcase/sales.png'))
            ->assertJsonPath('data.tabs.0.preview.image', asset('storage/page-sections/modules-showcase/sales.png'))
            ->assertJsonPath('data.tabs.1.key', 'pos')
            ->assertJsonPath('data.tabs.1.secondary_button', 'معاينة مكبرة')
            ->assertJsonPath('data.tabs.1.show_enlarge_button', true)
            ->assertJsonPath('data.tabs.1.image', 'https://cdn.example.com/pos-showcase.png')
            ->assertJsonPath('data.tabs.1.preview.image', 'https://cdn.example.com/pos-showcase.png')
            ->assertJsonPath('data.tabs.2.key', 'inventory')
            ->assertJsonPath('data.tabs.2.image', asset('storage/modules/inventory-fallback.png'))
            ->assertJsonPath('data.tabs.7.key', 'reports')
            ->assertJsonPath('data.tabs.7.show_enlarge_button', true)
            ->assertJsonPath('data.tabs.7.image', null);

        $tabs = $response->json('data.tabs');
        $this->assertSame(
            ['sales', 'pos', 'inventory', 'finance', 'customers-suppliers', 'staff', 'branches', 'reports'],
            array_column($tabs, 'key')
        );
        $this->assertSame([5, 4, 5, 4, 4, 4, 4, 4], array_map(fn (array $tab): int => count($tab['features']), $tabs));

        foreach ($tabs as $tab) {
            $this->assertArrayHasKey('image', $tab);
            $this->assertArrayHasKey('image_url', $tab);
            $this->assertArrayHasKey('image', $tab['preview']);
        }

        $this->getJson('/api/home/modules-showcase/pos')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'pos')
            ->assertJsonPath('data.tab_label', 'نقطة البيع')
            ->assertJsonPath('data.show_enlarge_button', true)
            ->assertJsonPath('data.secondary_button', 'معاينة مكبرة')
            ->assertJsonPath('data.image', 'https://cdn.example.com/pos-showcase.png')
            ->assertJsonPath('data.image_url', 'https://cdn.example.com/pos-showcase.png')
            ->assertJsonPath('data.preview.url_bar', 'sa7sa7.com/app/pos')
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/pos-showcase.png');

        $this->getJson('/api/home/modules-showcase/unknown-tab')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Module showcase tab not found.',
            ]);

        $showcaseSection->update(['is_active' => false]);

        $this->getJson('/api/home/modules-showcase')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home modules showcase not found.',
            ]);

        $this->getJson('/api/home/modules-showcase/pos')
            ->assertNotFound();

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.modules_showcase', null);
    }

    public function test_home_workflow_sync_and_single_flow_endpoints_return_flows_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $workflowSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'workflow_sync')
            ->firstOrFail();

        $items = $workflowSection->items;
        $items[0]['image'] = 'page-sections/workflow-sync/sales-flow.png';
        $items[0]['steps'][0]['image'] = 'page-sections/workflow-sync/step-01.png';
        $workflowSection->update(['items' => $items]);

        $response = $this->getJson('/api/home/workflow-sync')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'workflow_sync')
            ->assertJsonPath('data.badge', 'ترابط كامل')
            ->assertJsonPath('data.title', 'كل عملية بتحرّك اللي بعدها لوحدها')
            ->assertJsonPath('data.subtitle', 'اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.')
            ->assertJsonPath('data.default_flow', 'sales')
            ->assertJsonCount(4, 'data.flows')
            ->assertJsonPath('data.flows.0.key', 'sales')
            ->assertJsonPath('data.flows.0.tab_label', 'المبيعات')
            ->assertJsonPath('data.flows.0.image', asset('storage/page-sections/workflow-sync/sales-flow.png'))
            ->assertJsonCount(5, 'data.flows.0.steps')
            ->assertJsonPath('data.flows.0.steps.0.step_number', '01')
            ->assertJsonPath('data.flows.0.steps.0.step_label', 'خطوة 1')
            ->assertJsonPath('data.flows.0.steps.0.title', 'البيع')
            ->assertJsonPath('data.flows.0.steps.0.description', 'تسجيل الفاتورة وخصم الكمية فورا')
            ->assertJsonPath('data.flows.0.steps.0.image', asset('storage/page-sections/workflow-sync/step-01.png'))
            ->assertJsonPath('data.flows.0.steps.4.step_number', '05')
            ->assertJsonPath('data.flows.0.steps.4.title', 'التقارير');

        $this->assertSame(
            ['sales', 'purchases', 'customers', 'employees'],
            array_column($response->json('data.flows'), 'key')
        );

        $this->getJson('/api/home/workflow-sync/sales')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'sales')
            ->assertJsonPath('data.is_default', true)
            ->assertJsonCount(5, 'data.steps')
            ->assertJsonPath('data.steps.2.title', 'المالية')
            ->assertJsonPath('data.steps.3.title', 'المحاسبة');

        $this->getJson('/api/home/workflow-sync/employees')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'employees')
            ->assertJsonPath('data.tab_label', 'الموظفين')
            ->assertJsonCount(5, 'data.steps');

        $this->getJson('/api/home/workflow-sync/unknown-flow')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Workflow flow not found.',
            ]);

        $workflowSection->update(['is_active' => false]);

        $this->getJson('/api/home/workflow-sync')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home workflow sync not found.',
            ]);

        $this->getJson('/api/home/workflow-sync/sales')
            ->assertNotFound();

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.workflow_sync', null);
    }

    public function test_home_sectors_showcase_and_single_sector_endpoints_return_7_sectors_with_images_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $sectorsSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'sectors_showcase')
            ->firstOrFail();

        $items = $sectorsSection->items;
        $items[0]['image'] = 'page-sections/sectors-showcase/retail-stores.png';
        $items[1]['image'] = 'https://cdn.example.com/supermarket.png';
        $sectorsSection->update(['items' => $items]);

        Sector::where('slug', 'restaurants-cafes')->update([
            'image' => 'sectors/restaurants-fallback.png',
        ]);

        $response = $this->getJson('/api/home/sectors-showcase')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'sectors_showcase')
            ->assertJsonPath('data.badge', 'القطاعات')
            ->assertJsonPath('data.title', 'مصمم لأنواع نشاط مختلفة')
            ->assertJsonPath('data.subtitle', 'اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.')
            ->assertJsonCount(7, 'data.sectors')
            ->assertJsonPath('data.sectors.0.slug', 'retail-stores')
            ->assertJsonPath('data.sectors.0.name', 'متاجر التجزئة')
            ->assertJsonPath('data.sectors.0.preview_title', 'نقطة البيع السريعة POS')
            ->assertJsonPath('data.sectors.0.image', asset('storage/page-sections/sectors-showcase/retail-stores.png'))
            ->assertJsonPath('data.sectors.1.slug', 'supermarket')
            ->assertJsonPath('data.sectors.1.image', 'https://cdn.example.com/supermarket.png')
            ->assertJsonPath('data.sectors.4.slug', 'restaurants-cafes')
            ->assertJsonPath('data.sectors.4.image', asset('storage/sectors/restaurants-fallback.png'))
            ->assertJsonPath('data.sectors.6.slug', 'multi-branch')
            ->assertJsonPath('data.sectors.6.image', null);

        $sectors = $response->json('data.sectors');
        $this->assertSame([
            'retail-stores',
            'supermarket',
            'wholesale',
            'distribution-companies',
            'restaurants-cafes',
            'commercial-companies',
            'multi-branch',
        ], array_column($sectors, 'slug'));

        foreach ($sectors as $sector) {
            $this->assertArrayHasKey('image', $sector);
            $this->assertArrayHasKey('preview_title', $sector);
            $this->assertArrayHasKey('name', $sector);
            $this->assertArrayHasKey('slug', $sector);
            $this->assertArrayHasKey('description', $sector);
            $this->assertArrayHasKey('highlights', $sector);
            $this->assertCount(3, $sector['highlights']);
        }

        $this->getJson('/api/home/sectors-showcase/retail-stores')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'retail-stores')
            ->assertJsonPath('data.name', 'متاجر التجزئة')
            ->assertJsonPath('data.preview_title', 'نقطة البيع السريعة POS')
            ->assertJsonPath('data.image', asset('storage/page-sections/sectors-showcase/retail-stores.png'))
            ->assertJsonPath('data.highlights', ['مسح باركود فوري', 'طباعة إيصالات حرارية', 'جرد سريع للأصناف']);

        $this->getJson('/api/home/sectors-showcase/unknown-sector')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sector showcase item not found.',
            ]);

        $sectorsSection->update(['is_active' => false]);

        $this->getJson('/api/home/sectors-showcase')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home sectors showcase not found.',
            ]);

        $this->getJson('/api/home/sectors-showcase/retail-stores')
            ->assertNotFound();

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.sectors_showcase', null);
    }

    public function test_home_why_sa7sa7_endpoint_returns_8_numbered_items_with_images_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $whySection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'why_sa7sa7')
            ->firstOrFail();

        $items = $whySection->items;
        $items[0]['image'] = 'page-sections/why-01.png';
        $items[1]['image'] = 'https://cdn.example.com/why-02.png';
        $whySection->update(['items' => $items]);

        $response = $this->getJson('/api/home/why-sa7sa7')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'why_sa7sa7')
            ->assertJsonPath('data.badge', 'ليه صحصح؟')
            ->assertJsonPath('data.title', 'مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك')
            ->assertJsonCount(8, 'data.items')
            ->assertJsonPath('data.items.0.number', '01')
            ->assertJsonPath('data.items.0.title', 'كل عملياتك في مكان واحد')
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/why-01.png'))
            ->assertJsonPath('data.items.1.number', '02')
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/why-02.png')
            ->assertJsonPath('data.items.7.number', '08')
            ->assertJsonPath('data.items.7.title', 'تقليل العمليات اليدوية والأخطاء')
            ->assertJsonPath('data.items.7.image', null);

        $returnedItems = $response->json('data.items');
        $this->assertSame(['01', '02', '03', '04', '05', '06', '07', '08'], array_column($returnedItems, 'number'));

        foreach ($returnedItems as $item) {
            $this->assertArrayHasKey('image', $item);
        }

        $whySection->update(['is_active' => false]);

        $this->getJson('/api/home/why-sa7sa7')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home why sa7sa7 section not found.',
            ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.why_sa7sa7', null);
    }

    public function test_home_tech_security_endpoint_returns_6_items_visual_image_and_404_when_inactive(): void
    {
        $this->seed();

        $home = Page::where('slug', 'home')->firstOrFail();
        $techSection = PageSection::where('page_id', $home->id)
            ->where('section_key', 'tech_security')
            ->firstOrFail();

        $items = $techSection->items;
        $items[0]['image'] = 'page-sections/role-permissions.png';
        $items[1]['image'] = 'https://cdn.example.com/audit-log.png';

        $techSection->update([
            'image' => 'page-sections/tech-security-visual.png',
            'items' => $items,
        ]);

        $response = $this->getJson('/api/home/tech-security')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.section_key', 'tech_security')
            ->assertJsonPath('data.badge', 'التقنية والأمان')
            ->assertJsonPath('data.title', 'أساس تقني تعتمد عليه')
            ->assertJsonPath('data.subtitle', 'بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.')
            ->assertJsonPath('data.visual_image', asset('storage/page-sections/tech-security-visual.png'))
            ->assertJsonPath('data.image', asset('storage/page-sections/tech-security-visual.png'))
            ->assertJsonCount(6, 'data.items')
            ->assertJsonPath('data.items.0.title', 'صلاحيات حسب الدور')
            ->assertJsonPath('data.items.0.subtitle', 'لكل مستخدم')
            ->assertJsonPath('data.items.0.icon', 'check')
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/role-permissions.png'))
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/audit-log.png')
            ->assertJsonPath('data.items.5.title', 'متوافق مع الفاتورة الإلكترونية المصرية')
            ->assertJsonPath('data.items.5.subtitle', null)
            ->assertJsonPath('data.items.5.image', null);

        foreach ($response->json('data.items') as $item) {
            $this->assertArrayHasKey('image', $item);
        }

        $techSection->update(['is_active' => false]);

        $this->getJson('/api/home/tech-security')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Home tech & security section not found.',
            ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.tech_security', null);
    }

    public function test_advantages_hero_endpoint_returns_structured_data_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $advantages = Page::where('slug', 'advantages')->firstOrFail();
        $heroSection = PageSection::where('page_id', $advantages->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[2]['image'] = 'https://cdn.example.com/advantages-preview.png';
        $heroSection->update([
            'image' => 'page-sections/advantages-hero.png',
            'items' => $items,
        ]);

        $this->getJson('/api/advantages/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'advantages')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', '١٢ وحدة متكاملة')
            ->assertJsonPath('data.title', 'كل إمكانيات شغلك... فى منظومة واحدة')
            ->assertJsonPath('data.highlighted_text', 'فى منظومة واحدة')
            ->assertJsonPath('data.description', 'اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين، من خلال منظومة ذكية مترابطة تمنحك تحكماً كاملاً في كل تفاصيل أعمالك.')
            ->assertJsonPath('data.image', asset('storage/page-sections/advantages-hero.png'))
            ->assertJsonPath('data.primary_cta.label', 'استكشف المميزات')
            ->assertJsonPath('data.primary_cta.url', '/features')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرض توضيحي')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.preview.caption', 'لوحة تحكم صحصح')
            ->assertJsonPath('data.preview.footer_text', 'المبيعات • المخزون • التقارير')
            ->assertJsonPath('data.preview.floating_badges', ['المبيعات', 'المخزون', 'الخزينة'])
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/advantages-preview.png')
            ->assertJsonCount(10, 'data.ticker_items')
            ->assertJsonPath('data.ticker_items.0', 'المستخدمون والصلاحيات')
            ->assertJsonPath('data.ticker_items.9', 'التقارير والتحليلات');

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/advantages/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $advantages->update(['is_active' => false]);

        $this->getJson('/api/advantages/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages hero not found.',
            ]);
    }

    public function test_advantages_units_and_single_unit_endpoints_support_category_filter_images_and_404(): void
    {
        $this->seed();

        $advantages = Page::where('slug', 'advantages')->firstOrFail();
        $unitsSection = PageSection::where('page_id', $advantages->id)
            ->where('section_key', 'units_explorer')
            ->firstOrFail();

        $items = $unitsSection->items;
        $items[0]['image'] = 'page-sections/sales-management.png';
        $items[1]['image'] = 'https://cdn.example.com/pos-unit.png';
        $unitsSection->update(['items' => $items]);

        Module::where('slug', 'accounting')->update([
            'image' => 'modules/accounting-fallback.png',
        ]);

        $allResponse = $this->getJson('/api/advantages/units')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'advantages')
            ->assertJsonPath('data.section_key', 'units_explorer')
            ->assertJsonPath('data.badge', 'وحدات صحصح')
            ->assertJsonPath('data.active_category', 'all')
            ->assertJsonPath('data.total_units', 12)
            ->assertJsonCount(5, 'data.categories')
            ->assertJsonPath('data.categories.0.key', 'all')
            ->assertJsonPath('data.categories.0.count', 12)
            ->assertJsonPath('data.categories.1.key', 'sales-customers')
            ->assertJsonPath('data.categories.1.count', 3)
            ->assertJsonCount(12, 'data.units')
            ->assertJsonPath('data.units.0.key', 'sales-management')
            ->assertJsonPath('data.units.0.index', '01/12')
            ->assertJsonPath('data.units.0.image', asset('storage/page-sections/sales-management.png'))
            ->assertJsonPath('data.units.1.key', 'pos')
            ->assertJsonPath('data.units.1.image', 'https://cdn.example.com/pos-unit.png')
            ->assertJsonPath('data.units.7.key', 'accounting')
            ->assertJsonPath('data.units.7.image', asset('storage/modules/accounting-fallback.png'))
            ->assertJsonPath('data.units.11.key', 'users-permissions')
            ->assertJsonPath('data.units.11.image', null);

        foreach ($allResponse->json('data.units') as $unit) {
            $this->assertArrayHasKey('image', $unit);
            $this->assertArrayNotHasKey('icon', $unit);
            $this->assertArrayNotHasKey('icon_description', $unit);
        }

        $this->getJson('/api/advantages/units?category=finance-reports')
            ->assertOk()
            ->assertJsonPath('data.active_category', 'finance-reports')
            ->assertJsonPath('data.total_units', 3)
            ->assertJsonCount(3, 'data.units')
            ->assertJsonPath('data.units.0.key', 'accounts-treasury')
            ->assertJsonPath('data.units.0.index', '07/12')
            ->assertJsonPath('data.units.0.summary_badge', 'متابعة أوضح للسيولة والحركة المالية.')
            ->assertJsonPath('data.units.1.key', 'accounting')
            ->assertJsonPath('data.units.2.key', 'reports-analytics');

        $this->getJson('/api/advantages/units?category=invalid-category')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages unit category not found.',
            ]);

        $this->getJson('/api/advantages/units/inventory-management')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'inventory-management')
            ->assertJsonPath('data.index', '04/12')
            ->assertJsonPath('data.category_key', 'inventory-purchasing')
            ->assertJsonPath('data.category_label', 'المخزون والمشتريات')
            ->assertJsonPath('data.summary_badge', 'رؤية أوضح للأرصدة وحركة البضائع.')
            ->assertJsonCount(4, 'data.bullets')
            ->assertJsonPath('data.image', null);

        $this->getJson('/api/advantages/units/non-existent-unit')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages unit not found.',
            ]);

        $unitsSection->update(['is_active' => false]);

        $this->getJson('/api/advantages/units')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages units explorer not found.',
            ]);

        $this->getJson('/api/advantages/units/pos')
            ->assertNotFound();
    }

    public function test_advantages_units_linkage_endpoint_returns_5_steps_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $advantages = Page::where('slug', 'advantages')->firstOrFail();
        $linkageSection = PageSection::where('page_id', $advantages->id)
            ->where('section_key', 'units_linkage')
            ->firstOrFail();

        $items = $linkageSection->items;
        $items[1]['image'] = 'page-sections/linkage-step-02.png';
        $items[2]['image'] = 'https://cdn.example.com/linkage-step-03.png';

        $linkageSection->update([
            'image' => 'page-sections/units-linkage.png',
            'items' => $items,
        ]);

        $response = $this->getJson('/api/advantages/units-linkage')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'advantages')
            ->assertJsonPath('data.section_key', 'units_linkage')
            ->assertJsonPath('data.badge', 'ترابط الوحدات')
            ->assertJsonPath('data.title', 'العملية الواحدة بتتسجل مرة، وأثرها بيظهر في باقي الوحدات. دوس على أي خطوة.')
            ->assertJsonPath('data.default_step_number', '02')
            ->assertJsonPath('data.image', asset('storage/page-sections/units-linkage.png'))
            ->assertJsonCount(5, 'data.steps')
            ->assertJsonPath('data.steps.0.step_number', '01')
            ->assertJsonPath('data.steps.0.title', 'بيع')
            ->assertJsonPath('data.steps.0.description', 'تسجيل الفاتورة وإتمام عملية البيع.')
            ->assertJsonPath('data.steps.0.image', null)
            ->assertJsonPath('data.steps.1.step_number', '02')
            ->assertJsonPath('data.steps.1.title', 'مخزون')
            ->assertJsonPath('data.steps.1.description', 'تحديث رصيد الأصناف بعد إتمام البيع.')
            ->assertJsonPath('data.steps.1.image', asset('storage/page-sections/linkage-step-02.png'))
            ->assertJsonPath('data.steps.2.image', 'https://cdn.example.com/linkage-step-03.png')
            ->assertJsonPath('data.steps.4.step_number', '05')
            ->assertJsonPath('data.steps.4.title', 'تقارير');

        foreach ($response->json('data.steps') as $step) {
            $this->assertArrayHasKey('image', $step);
        }

        $linkageSection->update(['is_active' => false]);

        $this->getJson('/api/advantages/units-linkage')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages units linkage not found.',
            ]);
    }

    public function test_advantages_general_features_endpoint_returns_4_items_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $advantages = Page::where('slug', 'advantages')->firstOrFail();
        $generalSection = PageSection::where('page_id', $advantages->id)
            ->where('section_key', 'general_features')
            ->firstOrFail();

        $items = $generalSection->items;
        $items[0]['image'] = 'page-sections/cloud-feature.png';
        $items[1]['image'] = 'https://cdn.example.com/responsive-ui.png';

        $generalSection->update([
            'image' => 'page-sections/general-features.png',
            'items' => $items,
        ]);

        $response = $this->getJson('/api/advantages/general-features')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'advantages')
            ->assertJsonPath('data.section_key', 'general_features')
            ->assertJsonPath('data.badge', 'مميزات عامة')
            ->assertJsonPath('data.subtitle', 'إمكانات مشتركة في النظام كله، مش مرتبطة بوحدة واحدة.')
            ->assertJsonPath('data.card_title', 'إمكانات مشتركة بين كل الوحدات')
            ->assertJsonPath('data.card_description', 'تختلف التفاصيل المتاحة حسب الإعداد والوحدات المفعلة لحسابك.')
            ->assertJsonPath('data.image', asset('storage/page-sections/general-features.png'))
            ->assertJsonCount(4, 'data.items')
            ->assertJsonPath('data.items.0.title', 'نظام سحابي')
            ->assertJsonPath('data.items.0.description', null)
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/cloud-feature.png'))
            ->assertJsonPath('data.items.1.title', 'واجهة متوافقة مع الكمبيوتر والموبايل')
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/responsive-ui.png')
            ->assertJsonPath('data.items.2.title', 'تنبيهات واتساب')
            ->assertJsonPath('data.items.2.image', null)
            ->assertJsonPath('data.items.3.title', 'الفاتورة الإلكترونية ضمن وحدة المبيعات')
            ->assertJsonPath('data.items.3.image', null);

        foreach ($response->json('data.items') as $item) {
            $this->assertArrayHasKey('image', $item);
        }

        $generalSection->update(['is_active' => false]);

        $this->getJson('/api/advantages/general-features')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Advantages general features not found.',
            ]);
    }

    public function test_solutions_hero_endpoint_returns_structured_data_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $solutions = Page::where('slug', 'solutions')->firstOrFail();
        $heroSection = PageSection::where('page_id', $solutions->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[2]['image'] = 'https://cdn.example.com/solutions-preview.png';
        $heroSection->update([
            'image' => 'page-sections/solutions-hero.png',
            'items' => $items,
        ]);

        $this->getJson('/api/solutions/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'solutions')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'حلول ذكية لمختلف الأنشطة التجارية')
            ->assertJsonPath('data.title', 'مهما كان نشاطك... صحصح فاهم شغلك')
            ->assertJsonPath('data.highlighted_text', 'صحصح فاهم شغلك')
            ->assertJsonPath('data.description', 'كل نشاط تجاري له تحدياته وطريقة إدارته، وصحصح بيقدم لك الحلول اللي تساعدك تدير تفاصيل شغلك، وتتابع عملياتك، وتتحكم في كل حاجة من مكان واحد.')
            ->assertJsonPath('data.image', asset('storage/page-sections/solutions-hero.png'))
            ->assertJsonPath('data.primary_cta.label', 'اكتشف الحل المناسب لنشاطك')
            ->assertJsonPath('data.primary_cta.url', '#solutions-list')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرضاً توضيحياً')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.preview.caption', 'لوحة تحكم صحصح')
            ->assertJsonPath('data.preview.footer_text', 'المبيعات • المخزون • التقارير')
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/solutions-preview.png');

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/solutions/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Solutions hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $solutions->update(['is_active' => false]);

        $this->getJson('/api/solutions/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Solutions hero not found.',
            ]);
    }

    public function test_solutions_by_activity_endpoints_return_8_activities_with_images_and_exclude_logo(): void
    {
        $this->seed();

        $solutions = Page::where('slug', 'solutions')->firstOrFail();
        $activitySection = PageSection::where('page_id', $solutions->id)
            ->where('section_key', 'by_activity')
            ->firstOrFail();

        $items = $activitySection->items;
        $items[0]['image'] = 'page-sections/clothing-fashion.png';
        $items[1]['image'] = 'https://cdn.example.com/supermarket-grocery.png';
        $activitySection->update(['items' => $items]);

        $response = $this->getJson('/api/solutions/by-activity')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'solutions')
            ->assertJsonPath('data.section_key', 'by_activity')
            ->assertJsonPath('data.badge', 'حلول حسب نشاطك')
            ->assertJsonPath('data.title', 'حلول حسب نشاطك')
            ->assertJsonPath('data.subtitle', 'كل نشاط له طريقته. اختار نشاطك وشوف التحديات الشائعة فيه، والوحدات اللي بتساعدك تنظم شغلك.')
            ->assertJsonCount(8, 'data.activities')
            ->assertJsonPath('data.activities.0.key', 'clothing-fashion')
            ->assertJsonPath('data.activities.0.title', 'محلات الملابس والأزياء')
            ->assertJsonPath('data.activities.0.image', asset('storage/page-sections/clothing-fashion.png'))
            ->assertJsonPath('data.activities.1.key', 'supermarket-grocery')
            ->assertJsonPath('data.activities.1.image', 'https://cdn.example.com/supermarket-grocery.png')
            ->assertJsonPath('data.activities.7.key', 'multi-branch-activities')
            ->assertJsonPath('data.activities.7.image', null);

        $activities = $response->json('data.activities');
        $this->assertSame([
            'clothing-fashion',
            'supermarket-grocery',
            'restaurants-cafes',
            'electronics-mobiles',
            'pharmacies',
            'distribution-trade',
            'household-items',
            'multi-branch-activities',
        ], array_column($activities, 'key'));

        foreach ($activities as $activity) {
            $this->assertArrayHasKey('image', $activity);
            $this->assertArrayNotHasKey('logo', $activity);
            $this->assertCount(3, $activity['challenges']);
            $this->assertCount(3, $activity['how_sa7sa7_helps']);
            $this->assertNotEmpty($activity['related_modules']);
        }

        $this->getJson('/api/solutions/by-activity/clothing-fashion')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'clothing-fashion')
            ->assertJsonPath('data.title', 'محلات الملابس والأزياء')
            ->assertJsonPath('data.image', asset('storage/page-sections/clothing-fashion.png'))
            ->assertJsonCount(5, 'data.related_modules');

        $this->getJson('/api/solutions/by-activity/non-existent-activity')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Solution activity not found.',
            ]);

        $activitySection->update(['is_active' => false]);

        $this->getJson('/api/solutions/by-activity')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Solutions by activity not found.',
            ]);

        $this->getJson('/api/solutions/by-activity/clothing-fashion')
            ->assertNotFound();
    }

    public function test_solutions_cta_endpoint_returns_copy_buttons_media_url_and_404_when_inactive(): void
    {
        $this->seed();

        $solutions = Page::where('slug', 'solutions')->firstOrFail();
        $ctaSection = PageSection::where('page_id', $solutions->id)
            ->where('section_key', 'cta')
            ->firstOrFail();

        $ctaSection->update(['image' => 'page-sections/solutions-cta.png']);

        $this->getJson('/api/solutions/cta')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'solutions')
            ->assertJsonPath('data.section_key', 'cta')
            ->assertJsonPath('data.title', 'جاهز تنقل إدارة شغلك لمستوى جديد؟')
            ->assertJsonPath('data.description', 'ابدأ مع صحصح واكتشف إزاي منظومة واحدة تقدر تساعدك تتحكم في تفاصيل نشاطك.')
            ->assertJsonPath('data.primary_cta.label', 'جرّب صحصح')
            ->assertJsonPath('data.primary_cta.url', '/register')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرضاً توضيحياً')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.image', asset('storage/page-sections/solutions-cta.png'));

        $ctaSection->update(['is_active' => false]);

        $this->getJson('/api/solutions/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Solutions CTA not found.',
            ]);
    }

    public function test_sectors_hero_endpoint_returns_structured_data_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $sectors = Page::where('slug', 'sectors')->firstOrFail();
        $heroSection = PageSection::where('page_id', $sectors->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[2]['image'] = 'https://cdn.example.com/sectors-preview.png';
        $heroSection->update([
            'image' => 'page-sections/sectors-hero.png',
            'items' => $items,
        ]);

        $this->getJson('/api/sectors/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'sectors')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'حلول متكاملة لمختلف القطاعات')
            ->assertJsonPath('data.title', 'من تجارة التجزئة للخدمات... صحصح معاك في كل خطوة')
            ->assertJsonPath('data.highlighted_text', 'صحصح معاك في كل خطوة')
            ->assertJsonPath('data.description', 'مهما كان مجال شغلك، صحصح بيوفر لك منظومة ذكية تساعدك تنظم عملياتك، وتتابع أداء نشاطك، وتدير تفاصيل شغلك من مكان واحد.')
            ->assertJsonPath('data.image', asset('storage/page-sections/sectors-hero.png'))
            ->assertJsonPath('data.primary_cta.label', 'اكتشف القطاعات')
            ->assertJsonPath('data.primary_cta.url', '#sectors-list')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرضاً توضيحياً')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.preview', [
                'image' => 'https://cdn.example.com/sectors-preview.png',
            ]);

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/sectors/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $sectors->update(['is_active' => false]);

        $this->getJson('/api/sectors/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors hero not found.',
            ]);
    }

    public function test_sectors_served_and_single_sector_endpoints_return_10_sectors_with_images_and_404(): void
    {
        $this->seed();

        $response = $this->getJson('/api/sectors/served');
        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'sectors')
            ->assertJsonPath('data.section_key', 'served_sectors')
            ->assertJsonPath('data.badge', 'القطاعات التي نخدمها')
            ->assertJsonPath('data.title', 'القطاعات التي نخدمها')
            ->assertJsonPath('data.subtitle', 'كل قطاع له طبيعة مختلفة. لكن الإدارة الناجحة محتاجة رؤية واضحة وتحكم في كل التفاصيل. صحصح بيساعدك تدير نشاطك من خلال أدوات متكاملة.')
            ->assertJsonPath('data.image', null)
            ->assertJsonCount(10, 'data.sectors')
            ->assertJsonPath('data.sectors.0.key', 'clothing-fashion')
            ->assertJsonPath('data.sectors.0.slug', 'clothing-fashion')
            ->assertJsonPath('data.sectors.0.title', 'الملابس والأزياء')
            ->assertJsonPath('data.sectors.0.short_description', 'مبيعات المنتجات ومتابعة المخزون عبر الفروع.')
            ->assertJsonPath('data.sectors.0.cta_label', 'اكتشف التفاصيل')
            ->assertJsonPath('data.sectors.0.cta_url', '/sectors/clothing-fashion')
            ->assertJsonPath('data.sectors.0.image', null)
            ->assertJsonPath('data.sectors.9.key', 'multi-branch-companies')
            ->assertJsonPath('data.sectors.9.title', 'الشركات والأنشطة متعددة الفروع')
            ->assertJsonPath('data.sectors.9.image', null);

        $sectors = Page::where('slug', 'sectors')->firstOrFail();
        $servedSection = PageSection::where('page_id', $sectors->id)
            ->where('section_key', 'served_sectors')
            ->firstOrFail();

        $items = $servedSection->items;
        $items[0]['image'] = 'page-sections/clothing-fashion.png';
        $items[1]['image'] = 'https://cdn.example.com/supermarket.png';

        $servedSection->update([
            'image' => 'page-sections/sectors-served-grid.png',
            'items' => $items,
        ]);

        // Also verify fallback image resolution from Sector model when item image is null
        Sector::where('slug', 'restaurants-cafes')->update([
            'image' => 'sectors/restaurants-cafes.png',
        ]);

        $this->getJson('/api/sectors/served')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/sectors-served-grid.png'))
            ->assertJsonPath('data.sectors.0.image', asset('storage/page-sections/clothing-fashion.png'))
            ->assertJsonPath('data.sectors.1.image', 'https://cdn.example.com/supermarket.png')
            ->assertJsonPath('data.sectors.2.image', asset('storage/sectors/restaurants-cafes.png'))
            ->assertJsonPath('data.sectors.3.image', null);

        $this->getJson('/api/sectors/served/clothing-fashion')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'clothing-fashion')
            ->assertJsonPath('data.title', 'الملابس والأزياء')
            ->assertJsonPath('data.cta_label', 'اكتشف التفاصيل')
            ->assertJsonPath('data.cta_url', '/sectors/clothing-fashion')
            ->assertJsonPath('data.image', asset('storage/page-sections/clothing-fashion.png'));

        $this->getJson('/api/sectors/served/unknown-sector')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sector item not found.',
            ]);

        $servedSection->update(['is_active' => false]);

        $this->getJson('/api/sectors/served')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors served section not found.',
            ]);

        $servedSection->update(['is_active' => true]);
        $sectors->update(['is_active' => false]);

        $this->getJson('/api/sectors/served/clothing-fashion')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors served section not found.',
            ]);
    }

    public function test_sectors_details_and_single_sector_details_endpoints_return_10_sectors_with_images_and_404(): void
    {
        $this->seed();

        $response = $this->getJson('/api/sectors/details');
        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'sectors')
            ->assertJsonPath('data.section_key', 'sector_details')
            ->assertJsonPath('data.badge', 'تفاصيل القطاع')
            ->assertJsonPath('data.title', 'تفاصيل القطاع')
            ->assertJsonPath('data.subtitle', 'اختار قطاعك وشوف التحديات الشائعة والوحدات المرتبطة به. تفاصيل التهيئة تختلف بحسب احتياج النشاط.')
            ->assertJsonPath('data.cta.label', 'اكتشف الحلول المناسبة')
            ->assertJsonPath('data.cta.url', '/solutions')
            ->assertJsonPath('data.image', null)
            ->assertJsonCount(10, 'data.sectors')
            ->assertJsonPath('data.sectors.0.key', 'clothing-fashion')
            ->assertJsonPath('data.sectors.0.slug', 'clothing-fashion')
            ->assertJsonPath('data.sectors.0.title', 'الملابس والأزياء')
            ->assertJsonPath('data.sectors.0.beneficiaries', [
                'متاجر الملابس',
                'متاجر الأحذية',
                'الحقائب والإكسسوارات',
                'محلات الأزياء',
                'متاجر متعددة الفروع',
            ])
            ->assertJsonPath('data.sectors.0.common_challenges', [
                'متابعة رصيد كل صنف',
                'تشتت المبيعات بين الفروع',
                'معرفة الأصناف الأكثر مبيعاً',
            ])
            ->assertJsonPath('data.sectors.0.related_modules', [
                'المبيعات',
                'نقطة البيع',
                'المخزون',
                'الفروع',
                'التقارير',
            ])
            ->assertJsonPath('data.sectors.0.modules_note', null)
            ->assertJsonPath('data.sectors.0.image', null)
            ->assertJsonPath('data.sectors.2.key', 'restaurants-cafes')
            ->assertJsonPath('data.sectors.2.modules_note', 'الوحدات المعروضة هي وحدات البيع والخزينة والمخزون والتقارير.')
            ->assertJsonPath('data.sectors.6.key', 'pharmacies-medical')
            ->assertJsonPath('data.sectors.6.modules_note', 'الوحدات المعروضة عامة لتنظيم الأصناف والبيع والمخزون.')
            ->assertJsonPath('data.sectors.9.key', 'multi-branch-companies')
            ->assertJsonPath('data.sectors.9.title', 'الشركات والأنشطة متعددة الفروع')
            ->assertJsonPath('data.sectors.9.image', null);

        $sectors = Page::where('slug', 'sectors')->firstOrFail();
        $detailsSection = PageSection::where('page_id', $sectors->id)
            ->where('section_key', 'sector_details')
            ->firstOrFail();

        $items = $detailsSection->items;
        $items[0]['image'] = 'page-sections/clothing-fashion-detail.png';
        $items[1]['image'] = 'https://cdn.example.com/supermarket-detail.png';
        $items[0]['beneficiaries'][] = 'undefined';

        $detailsSection->update([
            'image' => 'page-sections/sectors-details.png',
            'items' => $items,
        ]);

        // Also verify fallback image resolution from Sector model when item image is null
        Sector::where('slug', 'restaurants-cafes')->update([
            'image' => 'sectors/restaurants-detail.png',
        ]);

        $this->getJson('/api/sectors/details')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/sectors-details.png'))
            ->assertJsonPath('data.sectors.0.image', asset('storage/page-sections/clothing-fashion-detail.png'))
            ->assertJsonCount(5, 'data.sectors.0.beneficiaries')
            ->assertJsonPath('data.sectors.1.image', 'https://cdn.example.com/supermarket-detail.png')
            ->assertJsonPath('data.sectors.2.image', asset('storage/sectors/restaurants-detail.png'))
            ->assertJsonPath('data.sectors.3.image', null);

        $this->getJson('/api/sectors/details/restaurants-cafes')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'restaurants-cafes')
            ->assertJsonPath('data.title', 'المطاعم والكافيهات')
            ->assertJsonPath('data.modules_note', 'الوحدات المعروضة هي وحدات البيع والخزينة والمخزون والتقارير.')
            ->assertJsonPath('data.image', asset('storage/sectors/restaurants-detail.png'));

        $this->getJson('/api/sectors/details/unknown-sector')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sector details item not found.',
            ]);

        $detailsSection->update(['is_active' => false]);

        $this->getJson('/api/sectors/details')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors details section not found.',
            ]);

        $detailsSection->update(['is_active' => true]);
        $sectors->update(['is_active' => false]);

        $this->getJson('/api/sectors/details/clothing-fashion')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors details section not found.',
            ]);
    }

    public function test_sectors_cta_endpoint_returns_copy_buttons_media_url_and_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/sectors/cta')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'sectors')
            ->assertJsonPath('data.section_key', 'cta')
            ->assertJsonPath('data.title', 'قطاعك يستحق إدارة أذكى')
            ->assertJsonPath('data.description', 'اكتشف كيف يساعدك صحصح في تنظيم نشاطك ومتابعة تفاصيل شغلك من مكان واحد.')
            ->assertJsonPath('data.primary_cta.label', 'اكتشف صحصح')
            ->assertJsonPath('data.primary_cta.url', '/features')
            ->assertJsonPath('data.secondary_cta.label', 'احجز عرضاً توضيحياً')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=demo_request')
            ->assertJsonPath('data.image', null);

        $sectors = Page::where('slug', 'sectors')->firstOrFail();
        $ctaSection = PageSection::where('page_id', $sectors->id)
            ->where('section_key', 'cta')
            ->firstOrFail();

        $ctaSection->update(['image' => 'page-sections/sectors-cta.png']);

        $this->getJson('/api/sectors/cta')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/sectors-cta.png'));

        $ctaSection->update(['image' => 'https://cdn.example.com/sectors-cta.webp']);

        $this->getJson('/api/sectors/cta')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/sectors-cta.webp');

        $ctaSection->update(['is_active' => false]);

        $this->getJson('/api/sectors/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors CTA not found.',
            ]);

        $ctaSection->update(['is_active' => true]);
        $sectors->update(['is_active' => false]);

        $this->getJson('/api/sectors/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Sectors CTA not found.',
            ]);
    }

    public function test_pricing_hero_endpoint_returns_expected_structure_media_urls_and_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/pricing/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'pricing')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'باقات مرنة تناسب أعمالك')
            ->assertJsonPath('data.title', 'اختار الباقة اللى تكبر بيها شغلك')
            ->assertJsonPath('data.highlighted_text', 'اللى تكبر بيها')
            ->assertJsonPath('data.description', 'ابدأ رحلتك مع صحصح، واختار الاشتراك المناسب لطبيعة نشاطك واحتياجاتك. كل أدوات الإدارة اللي محتاجها في منظومة واحدة.')
            ->assertJsonPath('data.primary_cta.label', 'قارن الباقات')
            ->assertJsonPath('data.primary_cta.url', '#plans-comparison')
            ->assertJsonPath('data.secondary_cta.label', 'تواصل مع فريق المبيعات')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=sales_inquiry')
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.preview.image', null)
            ->assertJsonCount(3, 'data.floating_plans')
            ->assertJsonPath('data.floating_plans.0.key', 'starter')
            ->assertJsonPath('data.floating_plans.0.title', 'الباقة الأولى')
            ->assertJsonPath('data.floating_plans.0.subtitle', 'بداية منظمة')
            ->assertJsonPath('data.floating_plans.1.key', 'advanced')
            ->assertJsonPath('data.floating_plans.1.title', 'الباقة المتقدمة')
            ->assertJsonPath('data.floating_plans.1.subtitle', 'إمكانات أوسع')
            ->assertJsonPath('data.floating_plans.2.key', 'enterprise')
            ->assertJsonPath('data.floating_plans.2.title', 'باقة المؤسسات')
            ->assertJsonPath('data.floating_plans.2.subtitle', 'تحكم أكبر');

        $pricing = Page::where('slug', 'pricing')->firstOrFail();
        $heroSection = PageSection::where('page_id', $pricing->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[2]['image'] = 'https://cdn.example.com/pricing-preview.png';

        $heroSection->update([
            'image' => 'page-sections/pricing-hero.png',
            'items' => $items,
        ]);

        $this->getJson('/api/pricing/hero')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/pricing-hero.png'))
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/pricing-preview.png');

        $heroSection->update(['image' => 'https://cdn.example.com/pricing-hero.webp']);

        $this->getJson('/api/pricing/hero')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/pricing-hero.webp');

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/pricing/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $pricing->update(['is_active' => false]);

        $this->getJson('/api/pricing/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing hero not found.',
            ]);
    }

    public function test_pricing_plans_and_single_plan_endpoints_return_4_plans_support_admin_edits_and_404(): void
    {
        $this->seed();

        $this->getJson('/api/pricing/plans')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'pricing')
            ->assertJsonPath('data.section_key', 'plans')
            ->assertJsonPath('data.badge', 'الباقات')
            ->assertJsonPath('data.title', 'الباقات')
            ->assertJsonPath('data.subtitle', 'قارن بين الباقات واختار اللي تناسب نشاطك. أي تفاصيل مش متاحة هنا بيوضحها فريق المبيعات في العرض التوضيحي.')
            ->assertJsonPath('data.disclaimer', 'توزيع الوحدات على الباقات نموذج مبدئي، وبعد ما يتأكد مع فريق المبيعات التفاصيل، تفاصيل الاشتراك بتوضحها فريق المبيعات في العرض التوضيحي عشان تقدر تنسب لنشاطك.')
            ->assertJsonPath('data.image', null)
            ->assertJsonCount(4, 'data.plans')
            ->assertJsonPath('data.plans.0.key', 'starter')
            ->assertJsonPath('data.plans.0.title', 'الباقة الأولى')
            ->assertJsonPath('data.plans.0.price_label', 'السعر عند الطلب')
            ->assertJsonPath('data.plans.0.price_number', null)
            ->assertJsonPath('data.plans.0.price_subtitle', 'تفاصيل الاشتراك في العرض التوضيحي')
            ->assertJsonPath('data.plans.0.currency', 'EGP')
            ->assertJsonPath('data.plans.0.billing_cycle', 'custom')
            ->assertJsonPath('data.plans.0.cta.label', 'اطلب تفاصيل الباقة')
            ->assertJsonPath('data.plans.0.cta.url', '/contact?type=plan_inquiry&plan=starter')
            ->assertJsonPath('data.plans.0.image', null)
            ->assertJsonPath('data.plans.3.key', 'enterprise')
            ->assertJsonPath('data.plans.3.cta.label', 'تواصل مع المبيعات')
            ->assertJsonPath('data.plans.3.cta.url', '/contact?type=sales_inquiry&plan=enterprise')
            ->assertJsonPath('data.plans.3.image', null);

        // Simulate Filament PageSection edit updating numeric prices, billing cycle, copy, and images
        $pricing = Page::where('slug', 'pricing')->firstOrFail();
        $plansSection = PageSection::where('page_id', $pricing->id)
            ->where('section_key', 'plans')
            ->firstOrFail();

        $items = $plansSection->items;
        $items[0]['price_label'] = '1,490 ج.م';
        $items[0]['price_number'] = '1490';
        $items[0]['billing_cycle'] = 'monthly';
        $items[0]['image'] = 'page-sections/plan-starter.png';
        $items[1]['price_number'] = 2990.5;
        $items[1]['image'] = 'https://cdn.example.com/plan-advanced.png';

        $plansSection->update([
            'image' => 'page-sections/pricing-plans-banner.png',
            'items' => $items,
        ]);

        // Re-running seeder must preserve admin edits
        $this->seed();

        $this->getJson('/api/pricing/plans')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/pricing-plans-banner.png'))
            ->assertJsonPath('data.plans.0.price_label', '1,490 ج.م')
            ->assertJsonPath('data.plans.0.price_number', 1490)
            ->assertJsonPath('data.plans.0.billing_cycle', 'monthly')
            ->assertJsonPath('data.plans.0.image', asset('storage/page-sections/plan-starter.png'))
            ->assertJsonPath('data.plans.1.price_number', 2990.5)
            ->assertJsonPath('data.plans.1.image', 'https://cdn.example.com/plan-advanced.png');

        $this->getJson('/api/pricing/plans/starter')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'starter')
            ->assertJsonPath('data.price_number', 1490)
            ->assertJsonPath('data.image', asset('storage/page-sections/plan-starter.png'));

        $this->getJson('/api/pricing/plans/unknown-plan')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing plan item not found.',
            ]);

        $plansSection->update(['is_active' => false]);

        $this->getJson('/api/pricing/plans')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing plans section not found.',
            ]);

        $plansSection->update(['is_active' => true]);
        $pricing->update(['is_active' => false]);

        $this->getJson('/api/pricing/plans/starter')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing plans section not found.',
            ]);
    }

    public function test_pricing_comparison_endpoint_returns_13_rows_supports_admin_edits_and_404(): void
    {
        $this->seed();

        $response = $this->getJson('/api/pricing/comparison');
        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'pricing')
            ->assertJsonPath('data.section_key', 'plans_comparison')
            ->assertJsonPath('data.badge', 'مقارنة الباقات')
            ->assertJsonPath('data.title', 'قارن الإمكانات المشمولة في كل باقة.')
            ->assertJsonPath('data.subtitle', 'قارن الإمكانات المشمولة في كل باقة.')
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.columns.starter', 'الباقة الأولى')
            ->assertJsonPath('data.columns.advanced', 'الباقة المتقدمة')
            ->assertJsonPath('data.columns.business', 'باقة الأعمال')
            ->assertJsonPath('data.columns.enterprise', 'باقة المؤسسات')
            ->assertJsonCount(13, 'data.rows')
            ->assertJsonPath('data.rows.0.key', 'sales')
            ->assertJsonPath('data.rows.0.title', 'المبيعات')
            ->assertJsonPath('data.rows.0.subtitle', 'عروض أسعار وفواتير وتحصيل')
            ->assertJsonPath('data.rows.0.values.starter', true)
            ->assertJsonPath('data.rows.0.image', null)
            ->assertJsonPath('data.rows.3.key', 'purchasing')
            ->assertJsonPath('data.rows.3.values.starter', false)
            ->assertJsonPath('data.rows.3.values.advanced', true)
            ->assertJsonPath('data.rows.11.key', 'reports-analytics')
            ->assertJsonPath('data.rows.11.values.starter', 'أساسية')
            ->assertJsonPath('data.rows.11.values.advanced', 'متقدمة')
            ->assertJsonPath('data.rows.12.key', 'users-permissions')
            ->assertJsonPath('data.rows.12.values.starter', 'أساسية')
            ->assertJsonPath('data.rows.12.values.advanced', 'حسب الدور')
            ->assertJsonPath('data.rows.12.values.enterprise', 'متقدمة + سجل مراقبة')
            ->assertJsonPath('data.rows.12.image', null);

        // Simulate Filament PageSection edit changing columns, row values ('true'/'false'/custom text), and images
        $pricing = Page::where('slug', 'pricing')->firstOrFail();
        $comparisonSection = PageSection::where('page_id', $pricing->id)
            ->where('section_key', 'plans_comparison')
            ->firstOrFail();

        $items = $comparisonSection->items;
        $items['columns']['starter'] = 'باقة البداية المحدثة';
        $items['rows'][0]['image'] = 'page-sections/pricing-comparison/sales.png';
        $items['rows'][1]['image'] = 'https://cdn.example.com/pos-row.png';
        $items['rows'][3]['values']['starter'] = 'true';
        $items['rows'][11]['values']['starter'] = 'مخصصة حسب الطلب';

        $comparisonSection->update([
            'image' => 'page-sections/comparison-banner.png',
            'items' => $items,
        ]);

        // Re-running seeder must preserve admin edits
        $this->seed();

        $this->getJson('/api/pricing/comparison')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/comparison-banner.png'))
            ->assertJsonPath('data.columns.starter', 'باقة البداية المحدثة')
            ->assertJsonPath('data.rows.0.image', asset('storage/page-sections/pricing-comparison/sales.png'))
            ->assertJsonPath('data.rows.1.image', 'https://cdn.example.com/pos-row.png')
            ->assertJsonPath('data.rows.3.values.starter', true)
            ->assertJsonPath('data.rows.11.values.starter', 'مخصصة حسب الطلب');

        $comparisonSection->update(['is_active' => false]);

        $this->getJson('/api/pricing/comparison')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing comparison section not found.',
            ]);

        $comparisonSection->update(['is_active' => true]);
        $pricing->update(['is_active' => false]);

        $this->getJson('/api/pricing/comparison')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing comparison section not found.',
            ]);
    }

    public function test_pricing_faq_and_cta_endpoints_return_expected_structure_support_admin_edits_and_404(): void
    {
        $this->seed();

        $this->getJson('/api/pricing/faq')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'pricing')
            ->assertJsonPath('data.section_key', 'faq')
            ->assertJsonPath('data.badge', 'الأسئلة الشائعة')
            ->assertJsonPath('data.title', 'كل اللي محتاج تعرفه قبل الاشتراك')
            ->assertJsonPath('data.subtitle', 'لو سؤالك مش هنا، فريق المبيعات جاهز يجاوبك.')
            ->assertJsonPath('data.default_faq_key', 'plan-differences')
            ->assertJsonPath('data.image', null)
            ->assertJsonCount(6, 'data.faqs')
            ->assertJsonPath('data.faqs.0.key', 'plan-differences')
            ->assertJsonPath('data.faqs.0.question', 'إيه الفرق بين الباقات؟')
            ->assertJsonPath('data.faqs.0.answer', 'الباقات بتختلف في الإمكانات المشمولة. فريق المبيعات هيوضح لك الفروق بالتفصيل في العرض التوضيحي.')
            ->assertJsonPath('data.faqs.0.is_default', true)
            ->assertJsonPath('data.faqs.0.image', null)
            ->assertJsonPath('data.faqs.1.key', 'billing-cycles')
            ->assertJsonPath('data.faqs.1.question', 'هل فيه اشتراك شهري وسنوي؟')
            ->assertJsonPath('data.faqs.1.answer', 'فترات الاشتراك المتاحة بيأكدها فريق المبيعات وقت العرض التوضيحي.')
            ->assertJsonPath('data.faqs.5.key', 'trial-start');

        $this->getJson('/api/pricing/cta')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'pricing')
            ->assertJsonPath('data.section_key', 'cta')
            ->assertJsonPath('data.title', 'ابدأ صح... وخلي شغلك يصحصح')
            ->assertJsonPath('data.description', 'اختار الباقة المناسبة ليك وابدأ تدير مبيعاتك ومخزونك وحساباتك من مكان واحد.')
            ->assertJsonPath('data.primary_cta.label', 'ابدأ الآن')
            ->assertJsonPath('data.primary_cta.url', '/contact')
            ->assertJsonPath('data.secondary_cta.label', 'تواصل مع فريق المبيعات')
            ->assertJsonPath('data.secondary_cta.url', '/contact?type=sales_inquiry')
            ->assertJsonPath('data.image', null);

        $pricing = Page::where('slug', 'pricing')->firstOrFail();
        $faqSection = PageSection::where('page_id', $pricing->id)->where('section_key', 'faq')->firstOrFail();
        $ctaSection = PageSection::where('page_id', $pricing->id)->where('section_key', 'cta')->firstOrFail();

        $faqItems = $faqSection->items;
        $faqItems[0]['is_default'] = false;
        $faqItems[1]['is_default'] = true;
        $faqItems[1]['image'] = 'page-sections/faq-billing.png';

        $faqSection->update([
            'image' => 'page-sections/pricing-faq.png',
            'items' => $faqItems,
        ]);

        $ctaSection->update([
            'image' => 'https://cdn.example.com/pricing-cta.png',
            'title' => 'ابدأ تجربتك الآن',
        ]);

        // Re-running seeder preserves admin edits
        $this->seed();

        $this->getJson('/api/pricing/faq')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/page-sections/pricing-faq.png'))
            ->assertJsonPath('data.default_faq_key', 'billing-cycles')
            ->assertJsonPath('data.faqs.1.image', asset('storage/page-sections/faq-billing.png'));

        $this->getJson('/api/pricing/cta')
            ->assertOk()
            ->assertJsonPath('data.title', 'ابدأ تجربتك الآن')
            ->assertJsonPath('data.image', 'https://cdn.example.com/pricing-cta.png');

        $faqSection->update(['is_active' => false]);
        $ctaSection->update(['is_active' => false]);

        $this->getJson('/api/pricing/faq')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing FAQ section not found.',
            ]);

        $this->getJson('/api/pricing/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing CTA not found.',
            ]);

        $faqSection->update(['is_active' => true]);
        $ctaSection->update(['is_active' => true]);
        $pricing->update(['is_active' => false]);

        $this->getJson('/api/pricing/faq')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing FAQ section not found.',
            ]);

        $this->getJson('/api/pricing/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Pricing CTA not found.',
            ]);
    }

    public function test_explain_hero_topics_and_single_topic_endpoints_support_groups_search_admin_edits_and_404(): void
    {
        $this->seed();

        $this->getJson('/api/explain/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'explain')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'مركز المساعدة')
            ->assertJsonPath('data.title', 'دليل استخدام صحصح')
            ->assertJsonPath('data.search_placeholder', 'ابحث في الشرح... مثال: فاتورة أو مخزون')
            ->assertJsonPath('data.empty_search_message', 'مش لاقي موضوع مطابق. جرّب كلمة تانية.')
            ->assertJsonPath('data.sidebar.title', 'دليل الاستخدام')
            ->assertJsonPath('data.sidebar.topics_count_label', '٩ موضوعات')
            ->assertJsonPath('data.footer_links.primary.label', 'استكشف المميزات')
            ->assertJsonPath('data.footer_links.primary.url', '/features')
            ->assertJsonPath('data.footer_links.secondary.label', 'محتاج مساعدة؟ تواصل معنا')
            ->assertJsonPath('data.footer_links.secondary.url', '/contact')
            ->assertJsonPath('data.image', null);

        $this->getJson('/api/explain/topics')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'explain')
            ->assertJsonPath('data.section_key', 'topics')
            ->assertJsonPath('data.default_topic_key', 'start')
            ->assertJsonPath('data.image', null)
            ->assertJsonCount(3, 'data.groups')
            ->assertJsonPath('data.groups.0.key', 'start-here')
            ->assertJsonPath('data.groups.0.count', 1)
            ->assertJsonPath('data.groups.1.key', 'operations-management')
            ->assertJsonPath('data.groups.1.count', 5)
            ->assertJsonPath('data.groups.2.key', 'tracking-administration')
            ->assertJsonPath('data.groups.2.count', 3)
            ->assertJsonCount(9, 'data.topics')
            ->assertJsonPath('data.topics.0.key', 'start')
            ->assertJsonCount(3, 'data.topics.0.cards')
            ->assertJsonPath('data.topics.1.key', 'sales')
            ->assertJsonPath('data.topics.1.list_type', 'ordered')
            ->assertJsonCount(4, 'data.topics.1.steps')
            ->assertJsonPath('data.topics.1.tags', ['عروض الأسعار', 'فواتير البيع', 'التحصيل', 'حساب العميل'])
            ->assertJsonPath('data.topics.7.key', 'reports')
            ->assertJsonPath('data.topics.7.sidebar_label', 'التقارير')
            ->assertJsonPath('data.topics.8.key', 'team')
            ->assertJsonPath('data.topics.8.callout_link.label', 'تواصل معنا')
            ->assertJsonPath('data.topics.8.callout_link.url', '/contact');

        // Filter by group and search query
        $this->getJson('/api/explain/topics?group=tracking-administration')
            ->assertOk()
            ->assertJsonPath('data.active_group', 'tracking-administration')
            ->assertJsonCount(3, 'data.topics')
            ->assertJsonPath('data.topics.0.key', 'finance');

        $this->getJson('/api/explain/topics?q=الباركود')
            ->assertOk()
            ->assertJsonPath('data.search_query', 'الباركود')
            ->assertJsonCount(1, 'data.topics')
            ->assertJsonPath('data.topics.0.key', 'pos');

        $this->getJson('/api/explain/topics?group=invalid-group')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Explain topic group not found.',
            ]);

        // Simulate Filament PageSection edit updating hero & topic image and verifying seeder preserves edits
        $explain = Page::where('slug', 'explain')->firstOrFail();
        $heroSection = PageSection::where('page_id', $explain->id)->where('section_key', 'hero')->firstOrFail();
        $topicsSection = PageSection::where('page_id', $explain->id)->where('section_key', 'topics')->firstOrFail();

        $heroSection->update([
            'title' => 'دليل صحصح المحدث',
            'image' => 'page-sections/explain-hero.png',
        ]);

        $items = $topicsSection->items;
        $items[1]['image'] = 'page-sections/explain-sales.png';
        $topicsSection->update([
            'image' => 'page-sections/explain-topics.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/explain/hero')
            ->assertOk()
            ->assertJsonPath('data.title', 'دليل صحصح المحدث')
            ->assertJsonPath('data.image', asset('storage/page-sections/explain-hero.png'));

        $this->getJson('/api/explain/topics/sales')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.key', 'sales')
            ->assertJsonPath('data.image', asset('storage/page-sections/explain-sales.png'));

        $this->getJson('/api/explain/topics/unknown-topic')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Explain topic not found.',
            ]);

        $heroSection->update(['is_active' => false]);
        $topicsSection->update(['is_active' => false]);

        $this->getJson('/api/explain/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Explain hero not found.',
            ]);

        $this->getJson('/api/explain/topics')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Explain topics section not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $topicsSection->update(['is_active' => true]);
        $explain->update(['is_active' => false]);

        $this->getJson('/api/explain/topics/sales')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Explain topics section not found.',
            ]);
    }

    public function test_about_hero_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $about = Page::where('slug', 'about')->firstOrFail();
        $this->assertSame('من نحن', $about->title);
        $this->assertTrue($about->is_active);

        $this->getJson('/api/about/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'قصتنا ورؤيتنا')
            ->assertJsonPath('data.title', 'بنؤمن إن كل مشروع يستحق إدارة أذكى')
            ->assertJsonPath('data.highlighted_text', 'يستحق إدارة أذكى')
            ->assertJsonPath('data.description', 'صحصح اتعمل علشان يساعد أصحاب الأعمال يديروا تفاصيل شغلهم بشكل أوضح وأسهل. جمعنا أهم أدوات إدارة النشاط التجاري في منظومة واحدة، علشان تقدر تركز على نمو شغلك بدل ما تضيع وقتك بين تفاصيل متفرقة.')
            ->assertJsonPath('data.primary_cta', [
                'label' => 'اكتشف صحصح',
                'url' => '/features',
            ])
            ->assertJsonPath('data.secondary_cta', [
                'label' => 'تعرّف على رؤيتنا',
                'url' => '#vision',
            ])
            ->assertJsonPath('data.highlights', [
                'مبيعات ومخزون وحسابات',
                'وحدات مترابطة',
            ])
            ->assertJsonPath('data.floating_cards', [
                [
                    'key' => 'sales',
                    'title' => 'المبيعات',
                    'subtitle' => 'عمليات وفواتير',
                ],
                [
                    'key' => 'inventory',
                    'title' => 'المخزون',
                    'subtitle' => 'أرصدة وحركة',
                ],
                [
                    'key' => 'reports',
                    'title' => 'التقارير',
                    'subtitle' => 'رؤية أوضح',
                ],
            ])
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.preview', [
                'window_title' => 'صحصح ERP',
                'window_subtitle' => 'لوحة التحكم',
                'image' => null,
            ]);

        $heroSection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[3]['image'] = 'https://cdn.example.com/about-preview.png';

        $heroSection->update([
            'title' => 'عنوان مخصص لصفحة من نحن',
            'image' => 'page-sections/about-hero.png',
            'items' => $items,
        ]);

        $about->update(['title' => 'من نحن - مخصص']);

        $this->seed();

        $this->assertSame('من نحن - مخصص', $about->fresh()->title);

        $this->getJson('/api/about/hero')
            ->assertOk()
            ->assertJsonPath('data.title', 'عنوان مخصص لصفحة من نحن')
            ->assertJsonPath('data.image', asset('storage/page-sections/about-hero.png'))
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/about-preview.png');

        $heroSection->update(['image' => 'https://cdn.example.com/about-hero.png']);

        $this->getJson('/api/about/hero')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-hero.png');

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/about/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About hero not found.',
            ]);
    }

    public function test_about_our_story_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/about/our-story')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'our_story')
            ->assertJsonPath('data.badge', 'حكايتنا')
            ->assertJsonPath('data.title', 'كل فكرة كبيرة بتبدأ من احتياج حقيقي')
            ->assertJsonPath('data.paragraphs', [
                'إدارة أي نشاط تجاري فيها تفاصيل كتير؛ مبيعات، مخزون، حسابات، عملاء، موظفين، وفروع. ومع زيادة التفاصيل، بيكون من الصعب متابعة كل حاجة بشكل منظم.',
                'من هنا بتبدأ فكرة صحصح: منظومة تجمع العمليات الأساسية للنشاط التجاري في مكان واحد، وتساعد صاحب العمل يشوف الصورة بشكل أوضح ويتحكم في تفاصيل شغله.',
            ])
            ->assertJsonPath('data.cta', [
                'label' => 'شوف الوحدات اللي بتجمعها المنظومة',
                'url' => '/features#units',
            ])
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.visual', [
                'center_title' => 'منظومة واحدة',
                'center_subtitle' => 'صحصح ERP',
                'orbit_items' => [
                    'مبيعات',
                    'مخزون',
                    'حسابات',
                    'فروع',
                    'عملاء',
                ],
                'image' => null,
            ]);

        $about = Page::where('slug', 'about')->firstOrFail();
        $storySection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'our_story')
            ->firstOrFail();

        $items = $storySection->items;
        $items[0]['description'] = 'فقرة معدلة من لوحة التحكم.';
        $items[2]['title'] = 'منصة موحدة';
        $items[2]['subtitle'] = 'Sahsa7 Cloud';
        $items[2]['tags'] = ['مبيعات', 'مخزون', 'تقارير'];
        $items[2]['image'] = 'https://cdn.example.com/our-story-visual.png';

        $storySection->update([
            'title' => 'حكايتنا المحدثة',
            'image' => 'page-sections/about-our-story.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/about/our-story')
            ->assertOk()
            ->assertJsonPath('data.title', 'حكايتنا المحدثة')
            ->assertJsonPath('data.paragraphs.0', 'فقرة معدلة من لوحة التحكم.')
            ->assertJsonPath('data.image', asset('storage/page-sections/about-our-story.png'))
            ->assertJsonPath('data.visual', [
                'center_title' => 'منصة موحدة',
                'center_subtitle' => 'Sahsa7 Cloud',
                'orbit_items' => ['مبيعات', 'مخزون', 'تقارير'],
                'image' => 'https://cdn.example.com/our-story-visual.png',
            ]);

        $storySection->update(['image' => 'https://cdn.example.com/about-our-story.png']);
        $items[2]['image'] = 'page-sections/our-story-visual.png';
        $storySection->update(['items' => $items]);

        $this->getJson('/api/about/our-story')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-our-story.png')
            ->assertJsonPath('data.visual.image', asset('storage/page-sections/our-story-visual.png'));

        $storySection->update(['is_active' => false]);

        $this->getJson('/api/about/our-story')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our story section not found.',
            ]);

        $storySection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/our-story')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our story section not found.',
            ]);
    }

    public function test_about_our_vision_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/about/our-vision')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'our_vision')
            ->assertJsonPath('data.badge', 'رؤيتنا')
            ->assertJsonPath('data.title', 'رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى')
            ->assertJsonPath('data.description', 'نسعى لتقديم تجربة تقنية تساعد الأنشطة التجارية على إدارة عملياتها بوضوح، والاستفادة من البيانات، واتخاذ قرارات أفضل، من خلال منظومة مترابطة وسهلة الاستخدام.')
            ->assertJsonPath('data.pillars', [
                'إدارة بوضوح',
                'بيانات مترابطة',
                'قرارات واعية',
            ])
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.visual', [
                'connected_nodes' => [
                    'الفروع',
                    'المخزون',
                    'الحسابات',
                    'التقارير',
                    'العملاء',
                    'المبيعات',
                ],
                'image' => null,
            ]);

        $about = Page::where('slug', 'about')->firstOrFail();
        $visionSection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'our_vision')
            ->firstOrFail();

        $items = $visionSection->items;
        $items[0]['tags'] = ['إدارة مرنة', 'تكامل لحظي'];
        $items[1]['tags'] = ['المبيعات', 'المخزون'];
        $items[1]['image'] = 'https://cdn.example.com/our-vision-visual.png';

        $visionSection->update([
            'title' => 'رؤيتنا المحدثة',
            'image' => 'page-sections/about-our-vision.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/about/our-vision')
            ->assertOk()
            ->assertJsonPath('data.title', 'رؤيتنا المحدثة')
            ->assertJsonPath('data.pillars', ['إدارة مرنة', 'تكامل لحظي'])
            ->assertJsonPath('data.image', asset('storage/page-sections/about-our-vision.png'))
            ->assertJsonPath('data.visual', [
                'connected_nodes' => ['المبيعات', 'المخزون'],
                'image' => 'https://cdn.example.com/our-vision-visual.png',
            ]);

        $visionSection->update(['image' => 'https://cdn.example.com/about-our-vision.png']);
        $items[1]['image'] = 'page-sections/our-vision-visual.png';
        $visionSection->update(['items' => $items]);

        $this->getJson('/api/about/our-vision')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-our-vision.png')
            ->assertJsonPath('data.visual.image', asset('storage/page-sections/our-vision-visual.png'));

        $visionSection->update(['is_active' => false]);

        $this->getJson('/api/about/our-vision')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our vision section not found.',
            ]);

        $visionSection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/our-vision')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our vision section not found.',
            ]);
    }

    public function test_about_our_mission_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/about/our-mission')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'our_mission')
            ->assertJsonPath('data.badge', 'رسالتنا')
            ->assertJsonPath('data.title', 'نحوّل تعقيد الإدارة إلى تجربة منظمة')
            ->assertJsonPath('data.description', 'مهمتنا هي توفير أدوات تساعد أصحاب الأعمال على تنظيم عمليات البيع والمخزون والحسابات والعملاء والموظفين، وتسهيل متابعة الأنشطة التجارية من خلال تجربة موحدة.')
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.items', [
                [
                    'step_number' => '01',
                    'key' => 'simplification',
                    'title' => 'التبسيط',
                    'description' => 'تقديم تجربة سهلة تساعد على تنظيم تفاصيل العمل اليومية.',
                    'image' => null,
                ],
                [
                    'step_number' => '02',
                    'key' => 'integration',
                    'title' => 'الترابط',
                    'description' => 'ربط العمليات والوحدات الأساسية في منظومة واحدة.',
                    'image' => null,
                ],
                [
                    'step_number' => '03',
                    'key' => 'clarity',
                    'title' => 'الوضوح',
                    'description' => 'توفير معلومات وتقارير تساعد أصحاب الأعمال على متابعة الأداء.',
                    'image' => null,
                ],
            ]);

        $about = Page::where('slug', 'about')->firstOrFail();
        $missionSection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'our_mission')
            ->firstOrFail();

        $items = $missionSection->items;
        $items[0]['image'] = 'page-sections/mission-01.png';
        $items[1]['image'] = 'https://cdn.example.com/mission-02.png';
        $items[2]['title'] = 'الوضوح والدقة';

        $missionSection->update([
            'title' => 'رسالتنا المحدثة',
            'image' => 'page-sections/about-our-mission.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/about/our-mission')
            ->assertOk()
            ->assertJsonPath('data.title', 'رسالتنا المحدثة')
            ->assertJsonPath('data.image', asset('storage/page-sections/about-our-mission.png'))
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/mission-01.png'))
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/mission-02.png')
            ->assertJsonPath('data.items.2.title', 'الوضوح والدقة');

        $missionSection->update(['image' => 'https://cdn.example.com/about-our-mission.png']);

        $this->getJson('/api/about/our-mission')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-our-mission.png');

        $missionSection->update(['is_active' => false]);

        $this->getJson('/api/about/our-mission')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our mission section not found.',
            ]);

        $missionSection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/our-mission')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About our mission section not found.',
            ]);
    }

    public function test_about_values_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/about/values')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'values')
            ->assertJsonPath('data.badge', 'المبادئ اللي بنبني عليها صحصح')
            ->assertJsonPath('data.title', 'قيم نلمسها في كل تفصيلة.')
            ->assertJsonPath('data.description', 'القيم مش شعارات على الورق؛ دي الطريقة اللي بنبني بيها تجربة تساعدك تدير شغلك بوضوح أكبر.')
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.compass', [
                'title' => 'بوصلة صحصح',
                'description' => 'وضوح في كل خطوة، وترابط يصنع صورة أكمل.',
                'image' => null,
            ])
            ->assertJsonPath('data.footer_text', 'من مبادئ واضحة إلى تجربة عمل أكثر ترابطاً')
            ->assertJsonPath('data.cta', [
                'label' => 'اكتشف كيف يعمل صحصح',
                'url' => '/features',
            ])
            ->assertJsonPath('data.items', [
                [
                    'step_number' => '01',
                    'key' => 'simplicity',
                    'title' => 'البساطة',
                    'description' => 'خطوات أوضح وواجهة تساعدك توصل لما تحتاجه من غير تعقيد.',
                    'tag' => 'تجربة أسهل',
                    'image' => null,
                ],
                [
                    'step_number' => '02',
                    'key' => 'innovation',
                    'title' => 'الابتكار',
                    'description' => 'أفكار عملية تطوّر تجربة إدارة الأعمال وتخدم احتياجات النشاط.',
                    'tag' => 'أفكار لها أثر',
                    'image' => null,
                ],
                [
                    'step_number' => '03',
                    'key' => 'trust',
                    'title' => 'الثقة',
                    'description' => 'وضوح في عرض العمليات والبيانات يدعم متابعة مطمئنة.',
                    'tag' => 'وضوح يعتمد عليه',
                    'image' => null,
                ],
                [
                    'step_number' => '04',
                    'key' => 'connectivity',
                    'title' => 'الترابط',
                    'description' => 'جمع تفاصيل العمل في منظومة واحدة يساعدك تشوف الصورة كاملة.',
                    'tag' => 'صورة متكاملة',
                    'image' => null,
                ],
                [
                    'step_number' => '05',
                    'key' => 'flexibility',
                    'title' => 'المرونة',
                    'description' => 'نراعي اختلاف الأنشطة وطرق العمل والاحتياجات من مشروع لآخر.',
                    'tag' => 'لكل نشاط طريقته',
                    'image' => null,
                ],
                [
                    'step_number' => '06',
                    'key' => 'continuous_improvement',
                    'title' => 'التطور المستمر',
                    'description' => 'نبحث دائماً عن فرص تحسن تجربة استخدام المنظومة وأدواتها.',
                    'tag' => 'تحسين مستمر',
                    'image' => null,
                ],
            ]);

        $about = Page::where('slug', 'about')->firstOrFail();
        $valuesSection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'values')
            ->firstOrFail();

        $items = $valuesSection->items;
        $items[0]['image'] = 'page-sections/values-compass.png';
        $items[1]['title'] = 'نص تذييل مخصص';
        $items[2]['image'] = 'page-sections/value-01.png';
        $items[3]['image'] = 'https://cdn.example.com/value-02.png';
        $items[2]['badge'] = 'شارة محدثة';

        $valuesSection->update([
            'title' => 'قيمنا المحدثة',
            'image' => 'page-sections/about-values.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/about/values')
            ->assertOk()
            ->assertJsonPath('data.title', 'قيمنا المحدثة')
            ->assertJsonPath('data.image', asset('storage/page-sections/about-values.png'))
            ->assertJsonPath('data.compass.image', asset('storage/page-sections/values-compass.png'))
            ->assertJsonPath('data.footer_text', 'نص تذييل مخصص')
            ->assertJsonPath('data.items.0.tag', 'شارة محدثة')
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/value-01.png'))
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/value-02.png');

        $valuesSection->update(['image' => 'https://cdn.example.com/about-values.png']);
        $items[0]['image'] = 'https://cdn.example.com/values-compass.png';
        $valuesSection->update(['items' => $items]);

        $this->getJson('/api/about/values')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-values.png')
            ->assertJsonPath('data.compass.image', 'https://cdn.example.com/values-compass.png');

        $valuesSection->update(['is_active' => false]);

        $this->getJson('/api/about/values')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About values section not found.',
            ]);

        $valuesSection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/values')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About values section not found.',
            ]);
    }

    public function test_about_cta_endpoint_returns_copy_buttons_media_url_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/about/cta')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'about')
            ->assertJsonPath('data.section_key', 'cta')
            ->assertJsonPath('data.badge', 'الخطوة الجاية')
            ->assertJsonPath('data.title', 'خلّي صحصح جزء من رحلة نجاحك')
            ->assertJsonPath('data.description', 'اكتشف إمكانيات صحصح وابدأ خطوة جديدة نحو إدارة أكثر تنظيماً ووضوحاً.')
            ->assertJsonPath('data.primary_cta', [
                'label' => 'اكتشف المميزات',
                'url' => '/features',
            ])
            ->assertJsonPath('data.secondary_cta', [
                'label' => 'تواصل معانا',
                'url' => '/contact',
            ])
            ->assertJsonPath('data.image', null);

        $about = Page::where('slug', 'about')->firstOrFail();
        $ctaSection = PageSection::where('page_id', $about->id)
            ->where('section_key', 'cta')
            ->firstOrFail();

        $items = $ctaSection->items;
        $items[0]['title'] = 'احجز ديمو الآن';
        $items[0]['url'] = '/contact?type=demo_request';

        $ctaSection->update([
            'subtitle' => 'ابدأ اليوم',
            'title' => 'عنوان CTA محدث',
            'image' => 'page-sections/about-cta.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/about/cta')
            ->assertOk()
            ->assertJsonPath('data.badge', 'ابدأ اليوم')
            ->assertJsonPath('data.title', 'عنوان CTA محدث')
            ->assertJsonPath('data.secondary_cta', [
                'label' => 'احجز ديمو الآن',
                'url' => '/contact?type=demo_request',
            ])
            ->assertJsonPath('data.image', asset('storage/page-sections/about-cta.png'));

        $ctaSection->update(['image' => 'https://cdn.example.com/about-cta.png']);

        $this->getJson('/api/about/cta')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/about-cta.png');

        $ctaSection->update(['is_active' => false]);

        $this->getJson('/api/about/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About CTA not found.',
            ]);

        $ctaSection->update(['is_active' => true]);
        $about->update(['is_active' => false]);

        $this->getJson('/api/about/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'About CTA not found.',
            ]);
    }

    public function test_contact_hero_endpoint_returns_structured_data_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/contact/hero')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'contact')
            ->assertJsonPath('data.section_key', 'hero')
            ->assertJsonPath('data.badge', 'خلينا نبدأ حواراً مفيداً')
            ->assertJsonPath('data.title', 'كل شغل له سؤال. إحنا هنا نسمعك.')
            ->assertJsonPath('data.highlighted_text', 'إحنا هنا')
            ->assertJsonPath('data.description', 'احكيلنا عن نشاطك أو عن الجزء الذي تريد فهمه في صحصح. اكتب استفسارك وسنساعدك على تحديد الخطوة المناسبة.')
            ->assertJsonPath('data.primary_cta', [
                'label' => 'اكتب رسالتك',
                'url' => '#contact-form',
            ])
            ->assertJsonPath('data.secondary_cta', [
                'label' => 'تعرّف على المميزات',
                'url' => '/features',
            ])
            ->assertJsonPath('data.note', 'ابدأ بسؤالك، وسنرتب الحديث حول احتياج نشاطك.')
            ->assertJsonPath('data.floating_cards', [
                [
                    'key' => 'business_first',
                    'title' => 'نشاطك أولاً',
                    'subtitle' => 'نقاش يناسب احتياجك',
                    'icon' => 'heroicon-o-sparkles',
                ],
                [
                    'key' => 'clear_step',
                    'title' => 'خطوة واضحة',
                    'subtitle' => 'من السؤال إلى الصورة الكاملة',
                    'icon' => 'heroicon-o-check-circle',
                ],
            ])
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.preview', [
                'window_title' => 'مساحة عملك تبدأ من هنا',
                'footer_text' => 'منظومة واحدة لإدارة تفاصيل العمل',
                'image' => null,
            ]);

        $contact = Page::where('slug', 'contact')->firstOrFail();
        $heroSection = PageSection::where('page_id', $contact->id)
            ->where('section_key', 'hero')
            ->firstOrFail();

        $items = $heroSection->items;
        $items[3]['image'] = 'https://cdn.example.com/contact-preview.png';

        $heroSection->update([
            'title' => 'عنوان تواصل معنا المحدث',
            'image' => 'page-sections/contact-hero.png',
            'items' => $items,
        ]);

        $contact->update(['title' => 'تواصل معنا - مخصص']);

        $this->seed();

        $this->assertSame('تواصل معنا - مخصص', $contact->fresh()->title);

        $this->getJson('/api/contact/hero')
            ->assertOk()
            ->assertJsonPath('data.title', 'عنوان تواصل معنا المحدث')
            ->assertJsonPath('data.image', asset('storage/page-sections/contact-hero.png'))
            ->assertJsonPath('data.preview.image', 'https://cdn.example.com/contact-preview.png');

        $heroSection->update(['image' => 'https://cdn.example.com/contact-hero.png']);

        $this->getJson('/api/contact/hero')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/contact-hero.png');

        $heroSection->update(['is_active' => false]);

        $this->getJson('/api/contact/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact hero not found.',
            ]);

        $heroSection->update(['is_active' => true]);
        $contact->update(['is_active' => false]);

        $this->getJson('/api/contact/hero')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact hero not found.',
            ]);
    }

    public function test_contact_cta_endpoint_returns_faq_items_cta_media_urls_preserves_admin_edits_and_returns_404_when_inactive(): void
    {
        $this->seed();

        $this->getJson('/api/contact/cta')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'contact')
            ->assertJsonPath('data.section_key', 'cta')
            ->assertJsonPath('data.badge', 'إجابات قبل أن تبدأ')
            ->assertJsonPath('data.title', 'أسئلة شائعة')
            ->assertJsonPath('data.description', 'إليك إجابات مختصرة عن التواصل وما يمكنك استكشافه الآن.')
            ->assertJsonPath('data.cta', [
                'label' => 'شاهد المميزات بالتفصيل',
                'url' => '/features',
            ])
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.default_item_key', 'how-to-contact')
            ->assertJsonCount(3, 'data.items')
            ->assertJsonPath('data.items.0.key', 'how-to-contact')
            ->assertJsonPath('data.items.0.question', 'كيف أتواصل مع فريق صحصح؟')
            ->assertJsonPath('data.items.0.is_default', true)
            ->assertJsonPath('data.items.1.key', 'request-demo')
            ->assertJsonPath('data.items.1.question', 'هل أستطيع طلب عرض توضيحي؟')
            ->assertJsonPath('data.items.2.key', 'message-details')
            ->assertJsonPath('data.items.2.question', 'ما المعلومات التي أكتبها في الرسالة؟');

        $contact = Page::where('slug', 'contact')->firstOrFail();
        $ctaSection = PageSection::where('page_id', $contact->id)
            ->where('section_key', 'cta')
            ->firstOrFail();

        $items = $ctaSection->items;
        $items[0]['image'] = 'page-sections/contact-faq-1.png';
        $items[1]['image'] = 'https://cdn.example.com/contact-faq-2.png';
        $items[2]['title'] = 'سؤال محدث من الإدارة';

        $ctaSection->update([
            'title' => 'أسئلة تواصل محدثة',
            'image' => 'page-sections/contact-cta.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/contact/cta')
            ->assertOk()
            ->assertJsonPath('data.title', 'أسئلة تواصل محدثة')
            ->assertJsonPath('data.image', asset('storage/page-sections/contact-cta.png'))
            ->assertJsonPath('data.items.0.image', asset('storage/page-sections/contact-faq-1.png'))
            ->assertJsonPath('data.items.1.image', 'https://cdn.example.com/contact-faq-2.png')
            ->assertJsonPath('data.items.2.question', 'سؤال محدث من الإدارة');

        $ctaSection->update(['image' => 'https://cdn.example.com/contact-cta.png']);

        $this->getJson('/api/contact/cta')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/contact-cta.png');

        $ctaSection->update(['is_active' => false]);

        $this->getJson('/api/contact/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact CTA not found.',
            ]);

        $ctaSection->update(['is_active' => true]);
        $contact->update(['is_active' => false]);

        $this->getJson('/api/contact/cta')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact CTA not found.',
            ]);
    }

    public function test_contact_inquiry_get_and_post_endpoints_work_dynamically_with_whatsapp_and_preserve_admin_edits(): void
    {
        $this->seed();

        $expectedBaseWhatsappUrl = 'https://wa.me/201288863631';
        $expectedQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($expectedBaseWhatsappUrl);

        $this->getJson('/api/contact/inquiry')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.page_slug', 'contact')
            ->assertJsonPath('data.section_key', 'inquiry_form')
            ->assertJsonPath('data.badge', 'تواصل مع فريق صحصح')
            ->assertJsonPath('data.quick_badge', 'نموذج استشارة سريع')
            ->assertJsonPath('data.title', 'خلينا نفهم احتياجك.')
            ->assertJsonPath('data.description', 'املأ النموذج بالتفاصيل التي تناسبك. يمكنك السؤال عن النظام، الوحدات، الأسعار أو طريقة ملاءمته لعملك.')
            ->assertJsonPath('data.form_header', [
                'step' => '01',
                'title' => 'أرسل استفسارك',
                'subtitle' => 'الحقول المعلمة بنجمة مطلوبة.',
                'quick_title' => 'أرسل استفسارك وسنعاود الاتصال بك فوراً',
            ])
            ->assertJsonPath('data.side_card', [
                'title' => 'رسالتك تبدأ الحوار',
                'description' => 'كلما شاركتنا معلومات أكثر عن نشاطك، أصبح من الأسهل توجيه النقاش إلى النقاط المهمة لك.',
            ])
            ->assertJsonPath('data.info_notice', 'تواصل مباشرة عبر النموذج أو عبر الواتساب وسيتم الرد عليك في أسرع وقت.')
            ->assertJsonPath('data.bottom_link', [
                'label' => 'استكشف القطاعات التي يخدمها صحصح',
                'url' => '/sectors',
            ])
            ->assertJsonPath('data.submit_button_label', 'إرسال الاستفسار والتواصل عبر الواتساب')
            ->assertJsonPath('data.secondary_submit_label', 'إرسال الاستفسار')
            ->assertJsonPath('data.whatsapp_phone', '+20 12 88863631')
            ->assertJsonPath('data.whatsapp_number_clean', '201288863631')
            ->assertJsonPath('data.whatsapp_template', "انا اسمى {name} \nموضوع رسالتى هو {message}")
            ->assertJsonPath('data.base_whatsapp_url', $expectedBaseWhatsappUrl)
            ->assertJsonPath('data.whatsapp_qr_code_url', $expectedQrUrl)
            ->assertJsonCount(4, 'data.inquiry_types')
            ->assertJsonCount(7, 'data.fields')
            ->assertJsonPath('data.image', null);

        // Validation failure when name and phone are missing
        $this->postJson('/api/contact/inquiry', [
            'email' => 'not-an-email',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email']);

        // Quick form submission without optional message
        $quickResponse = $this->postJson('/api/contact/inquiry', [
            'name' => 'أحمد علي',
            'phone' => '01011223344',
        ]);

        $quickFormattedMessage = "انا اسمى أحمد علي \nموضوع رسالتى هو استفسار عام عن نظام صحصح";
        $quickWhatsappUrl = 'https://wa.me/201288863631?text=' . rawurlencode($quickFormattedMessage);
        $quickQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($quickWhatsappUrl);

        $quickResponse->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'تم استلام رسالتك وتجهيز رابط التواصل عبر الواتساب بنجاح.')
            ->assertJsonPath('data.name', 'أحمد علي')
            ->assertJsonPath('data.phone', '01011223344')
            ->assertJsonPath('data.message', null)
            ->assertJsonPath('data.formatted_message', $quickFormattedMessage)
            ->assertJsonPath('data.whatsapp_phone', '+20 12 88863631')
            ->assertJsonPath('data.whatsapp_url', $quickWhatsappUrl)
            ->assertJsonPath('data.whatsapp_qr_code_url', $quickQrUrl);

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'أحمد علي',
            'phone' => '01011223344',
            'message' => null,
            'formatted_whatsapp_message' => $quickFormattedMessage,
            'whatsapp_url' => $quickWhatsappUrl,
            'status' => 'new',
        ]);

        // Admin edits WhatsApp phone, template, and image; verify idempotency and dynamic rendering
        $contact = Page::where('slug', 'contact')->firstOrFail();
        $inquirySection = PageSection::where('page_id', $contact->id)
            ->where('section_key', 'inquiry_form')
            ->firstOrFail();

        $items = $inquirySection->items;
        $items['whatsapp_phone'] = '+20 10 99988877';
        $items['whatsapp_template'] = 'مرحباً، أنا {name} ({phone}) من {business_name} - {inquiry_type}: {subject} | {message}';

        $inquirySection->update([
            'title' => 'تواصل معنا الآن',
            'image' => 'page-sections/contact-inquiry.png',
            'items' => $items,
        ]);

        $this->seed();

        $this->getJson('/api/contact/inquiry')
            ->assertOk()
            ->assertJsonPath('data.title', 'تواصل معنا الآن')
            ->assertJsonPath('data.whatsapp_phone', '+20 10 99988877')
            ->assertJsonPath('data.whatsapp_number_clean', '201099988877')
            ->assertJsonPath('data.base_whatsapp_url', 'https://wa.me/201099988877')
            ->assertJsonPath('data.image', asset('storage/page-sections/contact-inquiry.png'));

        $fullResponse = $this->postJson('/api/contact/inquiry', [
            'name' => 'سارة محمود',
            'phone' => '01098765432',
            'email' => 'sara@example.com',
            'business_name' => 'مؤسسة الأفق',
            'inquiry_type' => 'الأسعار والباقات',
            'subject' => 'عرض أسعار',
            'message' => 'نحتاج باقة لـ 5 مستخدمين.',
        ]);

        $expectedCustomMessage = 'مرحباً، أنا سارة محمود (01098765432) من مؤسسة الأفق - الأسعار والباقات: عرض أسعار | نحتاج باقة لـ 5 مستخدمين.';
        $expectedCustomUrl = 'https://wa.me/201099988877?text=' . rawurlencode($expectedCustomMessage);

        $fullResponse->assertCreated()
            ->assertJsonPath('data.formatted_message', $expectedCustomMessage)
            ->assertJsonPath('data.whatsapp_phone', '+20 10 99988877')
            ->assertJsonPath('data.whatsapp_url', $expectedCustomUrl);

        $this->assertSame(2, ContactInquiry::count());

        // External https image preservation and 404 when inactive
        $inquirySection->update(['image' => 'https://cdn.example.com/contact-inquiry.png']);
        $this->getJson('/api/contact/inquiry')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://cdn.example.com/contact-inquiry.png');

        $inquirySection->update(['is_active' => false]);
        $this->getJson('/api/contact/inquiry')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact inquiry form not found.',
            ]);

        $inquirySection->update(['is_active' => true]);
        $contact->update(['is_active' => false]);
        $this->getJson('/api/contact/inquiry')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Contact inquiry form not found.',
            ]);
    }

    public function test_public_endpoints_exclude_inactive_records_support_filters_and_resolve_media_urls(): void
    {
        $this->seed();

        $accounting = Module::where('slug', 'accounting')->firstOrFail();
        $accounting->update([
            'image' => 'modules/accounting.png',
            'icon' => 'icons/accounting.svg',
        ]);

        Module::where('slug', 'branches-warehouses')->update(['is_active' => false]);
        Solution::where('slug', 'multi-branch-central-control')->update(['is_active' => false]);
        Sector::where('slug', 'manufacturing-workshops')->update(['is_active' => false]);
        PricingPlan::where('slug', 'enterprise')->update(['is_active' => false]);
        Tutorial::where('slug', 'inventory-stocktake-article')->update(['is_active' => false]);
        Feature::where('slug', 'one-click-payroll')->update(['is_active' => false]);

        Tutorial::where('slug', 'pos-shift-closing-video')->update([
            'thumbnail' => 'https://cdn.example.com/pos-thumb.jpg',
        ]);
        Tutorial::where('slug', 'setup-chart-of-accounts')->update([
            'thumbnail' => 'tutorials/chart-guide.webp',
        ]);

        Setting::create([
            'key' => 'site_logo',
            'group' => 'branding',
            'label' => 'الشعار',
            'type' => 'image',
            'value' => 'settings/logo.png',
        ]);

        $this->getJson('/api/modules')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(12, 'data')
            ->assertJsonPath('data.5.code', 'ACC')
            ->assertJsonPath('data.5.image', asset('storage/modules/accounting.png'))
            ->assertJsonPath('data.5.icon', asset('storage/icons/accounting.svg'));

        $this->getJson('/api/modules?featured=1')
            ->assertOk()
            ->assertJsonCount(7, 'data');

        $this->getJson('/api/modules/accounting')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', 'ACC')
            ->assertJsonCount(1, 'data.features')
            ->assertJsonCount(1, 'data.tutorials');

        $this->getJson('/api/modules/branches-warehouses')
            ->assertNotFound()
            ->assertJsonPath('status', 'error');

        $this->getJson('/api/features')
            ->assertOk()
            ->assertJsonCount(5, 'data');

        $this->getJson('/api/features?module_slug=accounting&featured=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'auto-journal-entries');

        $this->getJson('/api/solutions')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/sectors')
            ->assertOk()
            ->assertJsonCount(4, 'data');

        $this->getJson('/api/pricing-plans')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/tutorials')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/tutorials?type=video&featured=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.thumbnail', 'https://cdn.example.com/pos-thumb.jpg');

        $this->getJson('/api/tutorials?module_slug=accounting')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.thumbnail', asset('storage/tutorials/chart-guide.webp'));

        $this->getJson('/api/settings')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.branding.site_logo', asset('storage/settings/logo.png'))
            ->assertJsonStructure([
                'status',
                'data' => [
                    'general' => ['site_name', 'site_tagline', 'default_currency'],
                    'contact' => ['contact_email', 'contact_phone'],
                    'social',
                    'seo',
                    'branding' => ['site_logo'],
                ],
            ]);
    }

    public function test_contact_message_endpoint_validates_persists_and_rate_limits(): void
    {
        $this->postJson('/api/contact-messages', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['full_name', 'email', 'phone', 'message']);

        $this->postJson('/api/contact-messages', [
            'full_name' => 'سارة علي',
            'email' => 'sara@example.com',
            'request_type' => 'invalid_type',
            'message' => 'رسالة تجريبية',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['request_type']);

        $emailResponse = $this->postJson('/api/contact-messages', [
            'full_name' => 'أحمد محمد',
            'email' => 'ahmed@example.com',
            'company_name' => 'شركة النجاح',
            'sector_name' => 'تجارة التجزئة',
            'request_type' => 'demo_request',
            'message' => 'نرغب في تجربة النظام لـ 3 فروع.',
            'status' => 'closed',
        ]);

        $emailResponse->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.status', 'new')
            ->assertJsonPath('data.request_type', 'demo_request');

        $phoneOnlyResponse = $this->postJson('/api/contact-messages', [
            'full_name' => 'محمود حسن',
            'phone' => '01012345678',
            'message' => 'يرجى التواصل هاتفياً بخصوص باقة النمو.',
        ]);

        $phoneOnlyResponse->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.status', 'new')
            ->assertJsonPath('data.request_type', 'contact')
            ->assertJsonPath('data.phone', '01012345678');

        $this->assertDatabaseHas(ContactMessage::class, [
            'email' => 'ahmed@example.com',
            'status' => 'new',
            'request_type' => 'demo_request',
        ]);

        $this->assertDatabaseHas(ContactMessage::class, [
            'full_name' => 'محمود حسن',
            'phone' => '01012345678',
            'status' => 'new',
        ]);

        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/contact-messages', [
                'full_name' => 'عميل ' . $i,
                'phone' => '0100000000' . $i,
                'message' => 'طلب متكرر لاختبار الحد.',
            ])->assertCreated();
        }

        $this->postJson('/api/contact-messages', [
            'full_name' => 'عميل إضافي',
            'phone' => '01099999999',
            'message' => 'يجب رفض هذا الطلب لتجاوز الحد.',
        ])->assertTooManyRequests();
    }

    public function test_cors_headers_are_applied_to_api_routes(): void
    {
        $this->withHeaders(['Origin' => 'https://sa7sa7.com'])
            ->getJson('/api/settings')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', '*');
    }

    public function test_all_filament_resources_are_registered_in_admin_panel(): void
    {
        $panel = Filament::getPanel('admin');
        $resources = $panel->getResources();

        foreach ([
            PageResource::class,
            PageSectionResource::class,
            ModuleResource::class,
            FeatureResource::class,
            SolutionResource::class,
            SectorResource::class,
            PricingPlanResource::class,
            TutorialResource::class,
            ContactMessageResource::class,
            ContactInquiryResource::class,
            SettingResource::class,
        ] as $resourceClass) {
            $this->assertContains($resourceClass, $resources);
        }
    }

    public function test_swagger_documentation_and_openapi_spec_are_accessible(): void
    {
        $this->get('/api/documentation')->assertOk();

        $specResponse = $this->get('/docs');
        $specResponse->assertOk();

        $spec = $specResponse->json();
        $this->assertArrayHasKey('paths', $spec);
        $this->assertCount(65, $spec['paths']);
        $this->assertCount(19, $spec['tags'] ?? []);
        $this->assertSame('1. Home Page (الصفحة الرئيسية)', $spec['tags'][0]['name']);
        $this->assertSame('10. Auth & Email OTP (التسجيل والدخول)', $spec['tags'][9]['name']);
        $this->assertSame('Advantages', $spec['tags'][10]['name']);
        $this->assertSame('Sectors', $spec['tags'][11]['name']);
        $this->assertSame('Pricing', $spec['tags'][12]['name']);
        $this->assertSame('Explain', $spec['tags'][13]['name']);
        $this->assertSame('About Us (من نحن)', $spec['tags'][14]['name']);
        $this->assertSame('Contact Us (تواصل معنا)', $spec['tags'][15]['name']);
        $this->assertSame('Comments & Reviews', $spec['tags'][16]['name']);
        $this->assertSame('profile_user', $spec['tags'][17]['name']);
        $this->assertSame('11. WhatsBots Flow (تدفق واتساب)', $spec['tags'][18]['name']);
        $this->assertArrayHasKey('/api/auth/register', $spec['paths']);
        $this->assertArrayHasKey('/api/whatsapp/flow-handler', $spec['paths']);
        $this->assertArrayHasKey('/api/profile-user', $spec['paths']);
        $this->assertArrayHasKey('/api/profile-user/photo', $spec['paths']);
        $this->assertSame(['profile_user'], $spec['paths']['/api/profile-user']['get']['tags'] ?? []);
        $this->assertSame(['profile_user'], $spec['paths']['/api/profile-user']['post']['tags'] ?? []);
        $this->assertSame(['profile_user'], $spec['paths']['/api/profile-user/photo']['delete']['tags'] ?? []);
        $this->assertArrayHasKey('/api/home', $spec['paths']);
        $this->assertArrayHasKey('/api/home/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/home/modules-hub', $spec['paths']);
        $this->assertArrayHasKey('/api/home/modules-showcase', $spec['paths']);
        $this->assertArrayHasKey('/api/home/modules-showcase/{tabKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/home/workflow-sync', $spec['paths']);
        $this->assertArrayHasKey('/api/home/workflow-sync/{flowKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/home/sectors-showcase', $spec['paths']);
        $this->assertArrayHasKey('/api/home/sectors-showcase/{sectorKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/home/why-sa7sa7', $spec['paths']);
        $this->assertArrayHasKey('/api/home/tech-security', $spec['paths']);
        $this->assertArrayHasKey('/api/advantages/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/advantages/units', $spec['paths']);
        $this->assertArrayHasKey('/api/advantages/units/{unitKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/advantages/units-linkage', $spec['paths']);
        $this->assertArrayHasKey('/api/advantages/general-features', $spec['paths']);
        $this->assertArrayHasKey('/api/solutions/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/solutions/by-activity', $spec['paths']);
        $this->assertArrayHasKey('/api/solutions/by-activity/{activityKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/solutions/cta', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/served', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/served/{sectorKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/details', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/details/{sectorKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/sectors/cta', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/plans', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/plans/{planKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/comparison', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/faq', $spec['paths']);
        $this->assertArrayHasKey('/api/pricing/cta', $spec['paths']);
        $this->assertArrayHasKey('/api/explain/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/explain/topics', $spec['paths']);
        $this->assertArrayHasKey('/api/explain/topics/{topicKey}', $spec['paths']);
        $this->assertArrayHasKey('/api/about/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/about/our-story', $spec['paths']);
        $this->assertArrayHasKey('/api/about/our-vision', $spec['paths']);
        $this->assertArrayHasKey('/api/about/our-mission', $spec['paths']);
        $this->assertArrayHasKey('/api/about/values', $spec['paths']);
        $this->assertArrayHasKey('/api/about/cta', $spec['paths']);
        $this->assertArrayHasKey('/api/contact/hero', $spec['paths']);
        $this->assertArrayHasKey('/api/contact/cta', $spec['paths']);
        $this->assertSame(['Advantages'], $spec['paths']['/api/advantages/hero']['get']['tags'] ?? []);
        $this->assertSame(['Advantages'], $spec['paths']['/api/advantages/units']['get']['tags'] ?? []);
        $this->assertSame(['Advantages'], $spec['paths']['/api/advantages/units/{unitKey}']['get']['tags'] ?? []);
        $this->assertSame(['Advantages'], $spec['paths']['/api/advantages/units-linkage']['get']['tags'] ?? []);
        $this->assertSame(['Advantages'], $spec['paths']['/api/advantages/general-features']['get']['tags'] ?? []);
        $this->assertSame(['4. Solutions Page (صفحة الحلول)'], $spec['paths']['/api/solutions/hero']['get']['tags'] ?? []);
        $this->assertSame(['4. Solutions Page (صفحة الحلول)'], $spec['paths']['/api/solutions/by-activity']['get']['tags'] ?? []);
        $this->assertSame(['4. Solutions Page (صفحة الحلول)'], $spec['paths']['/api/solutions/by-activity/{activityKey}']['get']['tags'] ?? []);
        $this->assertSame(['4. Solutions Page (صفحة الحلول)'], $spec['paths']['/api/solutions/cta']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/hero']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/served']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/served/{sectorKey}']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/details']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/details/{sectorKey}']['get']['tags'] ?? []);
        $this->assertSame(['Sectors'], $spec['paths']['/api/sectors/cta']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/hero']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/plans']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/plans/{planKey}']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/comparison']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/faq']['get']['tags'] ?? []);
        $this->assertSame(['Pricing'], $spec['paths']['/api/pricing/cta']['get']['tags'] ?? []);
        $this->assertSame(['Explain'], $spec['paths']['/api/explain/hero']['get']['tags'] ?? []);
        $this->assertSame(['Explain'], $spec['paths']['/api/explain/topics']['get']['tags'] ?? []);
        $this->assertSame(['Explain'], $spec['paths']['/api/explain/topics/{topicKey}']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/hero']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/our-story']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/our-vision']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/our-mission']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/values']['get']['tags'] ?? []);
        $this->assertSame(['About Us (من نحن)'], $spec['paths']['/api/about/cta']['get']['tags'] ?? []);
        $this->assertSame(['Contact Us (تواصل معنا)'], $spec['paths']['/api/contact/hero']['get']['tags'] ?? []);
        $this->assertSame(['Contact Us (تواصل معنا)'], $spec['paths']['/api/contact/inquiry']['get']['tags'] ?? []);
        $this->assertSame(['Contact Us (تواصل معنا)'], $spec['paths']['/api/contact/inquiry']['post']['tags'] ?? []);
        $this->assertSame(['Contact Us (تواصل معنا)'], $spec['paths']['/api/contact/cta']['get']['tags'] ?? []);
        $this->assertSame(['Comments & Reviews'], $spec['paths']['/api/comments']['get']['tags'] ?? []);
        $this->assertSame(['Comments & Reviews'], $spec['paths']['/api/comments']['post']['tags'] ?? []);
        $this->assertSame(['Comments & Reviews'], $spec['paths']['/api/reviews']['get']['tags'] ?? []);
        $this->assertSame(['Comments & Reviews'], $spec['paths']['/api/reviews']['post']['tags'] ?? []);
        $this->assertArrayHasKey('bearerAuth', $spec['components']['securitySchemes'] ?? []);
    }

    public function test_images_return_null_until_uploaded_and_ignore_dummy_or_missing_files(): void
    {
        Storage::fake('public');
        $this->seed();

        // 1. Freshly seeded data starts with null images everywhere until uploaded via Filament.
        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', null)
            ->assertJsonPath('data.preview.pos.image', null);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.page.hero_image', null)
            ->assertJsonPath('data.hero.image', null)
            ->assertJsonPath('data.modules_showcase.image', null)
            ->assertJsonPath('data.modules_showcase.tabs.0.image', null)
            ->assertJsonPath('data.tech_security.visual_image', null)
            ->assertJsonPath('data.tech_security.image', null);

        $this->getJson('/api/advantages/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/solutions/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/sectors/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/pricing/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/about/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/contact/hero')->assertOk()->assertJsonPath('data.image', null);
        $this->getJson('/api/modules')->assertOk()->assertJsonPath('data.0.image', null);
        $this->getJson('/api/tutorials')->assertOk()->assertJsonPath('data.0.thumbnail', null);

        // 2. Non-existent paths, empty strings, and known placeholder names (even if on disk) resolve to null.
        Storage::disk('public')->put('page-sections/hero-dashboard.png', 'dummy');
        $home = Page::where('slug', 'home')->firstOrFail();
        $heroSection = $home->sections()->where('section_key', 'hero')->firstOrFail();

        $home->update(['hero_image' => 'page-sections/hero-dashboard.png']);
        $heroSection->update(['image' => 'page-sections/does-not-exist.png']);

        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', null);

        $home->update(['hero_image' => '']);
        $heroSection->update(['image' => 'https://cdn.example.com/hero-dashboard.png']);

        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', null);

        // 3. Uploading a real file to public storage switches the API field to its full storage URL.
        $uploadedPath = UploadedFile::fake()->image('real-hero.png')->store('page-sections', 'public');
        $heroSection->update(['image' => $uploadedPath]);

        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', asset('storage/' . $uploadedPath));

        // 4. Clearing the uploaded image returns null again.
        $heroSection->update(['image' => null]);
        $home->update(['hero_image' => null]);

        $this->getJson('/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', null);
    }

    public function test_public_disk_defaults_and_host_agnostic_storage_urls(): void
    {
        $this->assertSame('public', config('filesystems.default'));
        $this->assertSame('public', config('filament.default_filesystem_disk'));
        $this->assertSame('public', config('media-library.disk_name'));

        Storage::fake('public');
        $this->seed();

        $uploadedPath = UploadedFile::fake()->image('tunnel-hero.png')->store('pages', 'public');
        $home = Page::where('slug', 'home')->firstOrFail();
        $home->update(['hero_image' => $uploadedPath]);

        $this->getJson('https://demo-tunnel.trycloudflare.com/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://demo-tunnel.trycloudflare.com/storage/' . $uploadedPath);

        $this->getJson('https://erp.sa7sa7.com/api/home/hero')
            ->assertOk()
            ->assertJsonPath('data.image', 'https://erp.sa7sa7.com/storage/' . $uploadedPath);
    }
}
