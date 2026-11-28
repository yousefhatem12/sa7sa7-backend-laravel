<?php

namespace Tests\Feature;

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
use Tests\TestCase;

class Sa7sa7ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_are_idempotent_and_populate_core_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('pages', 8);
        $this->assertDatabaseCount('page_sections', 4);
        $this->assertDatabaseCount('modules', 13);
        $this->assertDatabaseCount('features', 6);
        $this->assertDatabaseCount('solutions', 3);
        $this->assertDatabaseCount('sectors', 5);
        $this->assertDatabaseCount('pricing_plans', 3);
        $this->assertDatabaseCount('tutorials', 4);
        $this->assertDatabaseCount('settings', 11);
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
            ->assertJsonPath('data.page.slug', 'home')
            ->assertJsonPath('data.page.hero_image', asset('storage/pages/home-hero.png'))
            ->assertJsonCount(3, 'data.page.sections')
            ->assertJsonCount(7, 'data.modules')
            ->assertJsonCount(3, 'data.solutions')
            ->assertJsonCount(5, 'data.sectors')
            ->assertJsonCount(3, 'data.pricing_plans')
            ->assertJsonStructure([
                'status',
                'data' => [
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
            ->assertJsonCount(3, 'data.sections');

        $this->get('/api/pages/non-existent-slug')
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'Page not found.',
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

        Module::where('slug', 'branches')->update(['is_active' => false]);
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
            ->assertJsonPath('data.0.code', 'ACC')
            ->assertJsonPath('data.0.image', asset('storage/modules/accounting.png'))
            ->assertJsonPath('data.0.icon', asset('storage/icons/accounting.svg'));

        $this->getJson('/api/modules?featured=1')
            ->assertOk()
            ->assertJsonCount(7, 'data');

        $this->getJson('/api/modules/accounting')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', 'ACC')
            ->assertJsonCount(1, 'data.features')
            ->assertJsonCount(1, 'data.tutorials');

        $this->getJson('/api/modules/branches')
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
        $this->assertCount(17, $spec['paths']);
        $this->assertCount(10, $spec['tags'] ?? []);
        $this->assertSame('1. Home Page (الصفحة الرئيسية)', $spec['tags'][0]['name']);
        $this->assertSame('10. Auth & Email OTP (التسجيل والدخول)', $spec['tags'][9]['name']);
        $this->assertArrayHasKey('/api/auth/register', $spec['paths']);
        $this->assertArrayHasKey('/api/home', $spec['paths']);
        $this->assertArrayHasKey('bearerAuth', $spec['components']['securitySchemes'] ?? []);
    }
}
