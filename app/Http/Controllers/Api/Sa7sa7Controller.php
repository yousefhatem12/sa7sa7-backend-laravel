<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\ContactInquiry;
use App\Models\ContactMessage;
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
use App\Services\TurnstileVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class Sa7sa7Controller extends Controller
{
    private const SHOWCASE_MODULE_SLUG_MAP = [
        'sales' => 'sales',
        'pos' => 'pos',
        'inventory' => 'inventory',
        'finance' => 'accounts-treasury',
        'customers-suppliers' => 'customers',
        'staff' => 'users-permissions',
        'branches' => 'branches-warehouses',
        'reports' => 'reports-ai',
    ];

    private const ADVANTAGES_UNIT_CATEGORIES = [
        'sales-customers' => 'المبيعات والعملاء',
        'inventory-purchasing' => 'المخزون والمشتريات',
        'finance-reports' => 'المالية والتقارير',
        'admin-control' => 'الإدارة والتحكم',
    ];

    private const ADVANTAGES_UNIT_MODULE_SLUG_MAP = [
        'sales-management' => 'sales',
        'pos' => 'pos',
        'customers-crm' => 'crm',
        'inventory-management' => 'inventory',
        'purchasing-management' => 'purchases',
        'suppliers-management' => 'suppliers',
        'accounts-treasury' => 'accounts-treasury',
        'accounting' => 'accounting',
        'reports-analytics' => 'reports-ai',
        'branches-warehouses' => 'branches-warehouses',
        'hr' => 'hr',
        'users-permissions' => 'users-permissions',
    ];

    private const EXPLAIN_TOPIC_GROUPS = [
        'start-here' => 'ابدأ هنا',
        'operations-management' => 'إدارة العمليات',
        'tracking-administration' => 'المتابعة والإدارة',
    ];

    #[OA\Get(
        path: '/api/home',
        summary: 'بيانات الصفحة الرئيسية المجمعة (Aggregate Landing Payload)',
        description: 'Return the active home page with its hero payload, modules_hub payload, modules_showcase payload, active sections, featured modules, solutions, sectors, pricing_plans, and grouped settings in one request.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Combined landing page payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'hero' => [
                                'id' => 1,
                                'section_key' => 'hero',
                                'badge' => 'منظومة حساباتي ERP',
                                'title' => 'كل تفاصيل شغلك... فى مكان واحد',
                                'highlighted_text' => 'فى مكان واحد',
                                'description' => 'صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.',
                                'image' => null,
                                'primary_cta' => ['label' => 'اكتشف إمكانيات صحصح', 'url' => '/features'],
                                'secondary_cta' => ['label' => 'احجز عرض توضيحي', 'url' => '/contact?type=demo_request'],
                            ],
                            'modules_hub' => [
                                'id' => 2,
                                'section_key' => 'modules_hub',
                                'badge' => 'منصة واحدة',
                                'title' => 'كل أدوات إدارة أعمالك... أخيرًا في نظام واحد',
                                'subtitle' => '١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.',
                                'image' => null,
                                'center_label' => 'صحصح ERP',
                                'ai_callout' => [
                                    'badge' => 'تحليل ونتائج أذكى بالـ AI',
                                    'title' => '✦ تحليل ونتائج أذكى بالـ AI',
                                    'subtitle' => 'قرارات أوضح من بياناتك',
                                    'icon' => 'heroicon-o-sparkles',
                                    'image' => null,
                                    'highlighted_module_slug' => 'reports-ai',
                                ],
                                'modules' => [
                                    ['code' => 'SALES', 'name' => 'إدارة المبيعات', 'slug' => 'sales', 'connected_modules' => ['CUS', 'CRM', 'POS', 'INV', 'ACC', 'RPT']],
                                ],
                            ],
                            'modules_showcase' => [
                                'id' => 3,
                                'section_key' => 'modules_showcase',
                                'title' => 'كل وحدة بتعمل شغلها بالتفصيل',
                                'subtitle' => 'اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.',
                                'image' => null,
                                'tabs' => [
                                    [
                                        'key' => 'sales',
                                        'tab_label' => 'المبيعات',
                                        'title' => 'إدارة المبيعات المتكاملة',
                                        'image' => null,
                                        'image_url' => null,
                                    ],
                                ],
                            ],
                            'workflow_sync' => [
                                'id' => 4,
                                'section_key' => 'workflow_sync',
                                'badge' => 'ترابط كامل',
                                'title' => 'كل عملية بتحرّك اللي بعدها لوحدها',
                                'subtitle' => 'اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.',
                                'image' => null,
                                'default_flow' => 'sales',
                                'flows' => [
                                    [
                                        'key' => 'sales',
                                        'tab_label' => 'المبيعات',
                                        'is_default' => true,
                                        'steps' => [
                                            ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'البيع', 'description' => 'تسجيل الفاتورة وخصم الكمية فورا'],
                                        ],
                                    ],
                                ],
                            ],
                            'sectors_showcase' => [
                                'id' => 5,
                                'section_key' => 'sectors_showcase',
                                'badge' => 'القطاعات',
                                'title' => 'مصمم لأنواع نشاط مختلفة',
                                'subtitle' => 'اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.',
                                'image' => null,
                                'sectors' => [
                                    [
                                        'key' => 'retail-stores',
                                        'slug' => 'retail-stores',
                                        'name' => 'متاجر التجزئة',
                                        'preview_title' => 'نقطة البيع السريعة POS',
                                        'image' => null,
                                    ],
                                ],
                            ],
                            'why_sa7sa7' => [
                                'id' => 6,
                                'section_key' => 'why_sa7sa7',
                                'badge' => 'ليه صحصح؟',
                                'title' => 'مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك',
                                'image' => null,
                                'cta' => ['label' => 'اكتشف جميع المميزات', 'url' => '/features'],
                                'items' => [
                                    ['number' => '01', 'title' => 'كل عملياتك في مكان واحد', 'description' => null, 'icon' => 'heroicon-o-squares-2x2', 'image' => null],
                                ],
                            ],
                            'tech_security' => [
                                'id' => 7,
                                'section_key' => 'tech_security',
                                'badge' => 'التقنية والأمان',
                                'title' => 'أساس تقني تعتمد عليه',
                                'subtitle' => 'بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.',
                                'visual_image' => null,
                                'image' => null,
                                'cta' => ['label' => 'اطلع على تفاصيل الأمان', 'url' => '/about'],
                                'items' => [
                                    ['title' => 'صلاحيات حسب الدور', 'subtitle' => 'لكل مستخدم', 'icon' => 'check', 'image' => null],
                                ],
                            ],
                            'page' => [
                                'id' => 1,
                                'title' => 'الرئيسية',
                                'slug' => 'home',
                                'hero_title' => 'كل تفاصيل شغلك... فى مكان واحد',
                                'hero_image' => null,
                                'sections' => [
                                    ['section_key' => 'hero', 'title' => 'كل تفاصيل شغلك... فى مكان واحد', 'items' => []],
                                    ['section_key' => 'modules_hub', 'title' => 'كل أدوات إدارة أعمالك... أخيرًا في نظام واحد', 'items' => []],
                                    ['section_key' => 'modules_showcase', 'title' => 'كل وحدة بتعمل شغلها بالتفصيل', 'items' => []],
                                    ['section_key' => 'workflow_sync', 'title' => 'كل عملية بتحرّك اللي بعدها لوحدها', 'items' => []],
                                    ['section_key' => 'sectors_showcase', 'title' => 'مصمم لأنواع نشاط مختلفة', 'items' => []],
                                    ['section_key' => 'why_sa7sa7', 'title' => 'مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك', 'items' => []],
                                    ['section_key' => 'tech_security', 'title' => 'أساس تقني تعتمد عليه', 'items' => []],
                                ],
                            ],
                            'modules' => [['code' => 'ACC', 'name' => 'المحاسبة', 'slug' => 'accounting']],
                            'solutions' => [['title' => 'أتمتة دورة المبيعات والتحصيل', 'slug' => 'order-to-cash-automation']],
                            'sectors' => [['name' => 'تجارة التجزئة والسوبر ماركت', 'slug' => 'retail-supermarkets']],
                            'pricing_plans' => [['name' => 'باقة النمو', 'slug' => 'growth', 'monthly_price' => '3490.00']],
                            'settings' => ['general' => ['site_name' => 'صحصح ERP']],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function home(): JsonResponse
    {
        $homePage = Page::query()
            ->active()
            ->where('slug', 'home')
            ->with(['sections' => fn ($query) => $query->active()->ordered()])
            ->first();

        $allModules = Module::query()
            ->active()
            ->ordered()
            ->get();

        $transformedModules = $allModules->map(fn (Module $module): array => $this->transformModule($module));
        $featuredModules = $allModules
            ->filter(fn (Module $module): bool => $module->is_featured)
            ->map(fn (Module $module): array => $this->transformModule($module))
            ->values();

        $solutions = Solution::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Solution $solution): array => $this->transformSolution($solution));

        $sectorModels = Sector::query()
            ->active()
            ->ordered()
            ->get();

        $sectors = $sectorModels
            ->map(fn (Sector $sector): array => $this->transformSector($sector));
        $sectorsBySlug = $sectorModels->keyBy('slug');

        $pricingPlans = PricingPlan::query()
            ->active()
            ->ordered()
            ->get();

        $heroSection = $homePage?->sections->firstWhere('section_key', 'hero');
        $modulesHubSection = $homePage?->sections->firstWhere('section_key', 'modules_hub');
        $modulesShowcaseSection = $homePage?->sections->firstWhere('section_key', 'modules_showcase');
        $workflowSyncSection = $homePage?->sections->firstWhere('section_key', 'workflow_sync');
        $sectorsShowcaseSection = $homePage?->sections->firstWhere('section_key', 'sectors_showcase');
        $whySa7sa7Section = $homePage?->sections->firstWhere('section_key', 'why_sa7sa7');
        $techSecuritySection = $homePage?->sections->firstWhere('section_key', 'tech_security');
        $modulesBySlug = $allModules->keyBy('slug');

        return $this->successResponse([
            'hero' => ($homePage && $heroSection) ? $this->transformHomeHero($homePage, $heroSection) : null,
            'modules_hub' => ($homePage && $modulesHubSection) ? $this->transformModulesHub($modulesHubSection, $transformedModules) : null,
            'modules_showcase' => ($homePage && $modulesShowcaseSection) ? $this->transformModulesShowcase($modulesShowcaseSection, $modulesBySlug) : null,
            'workflow_sync' => ($homePage && $workflowSyncSection) ? $this->transformWorkflowSync($workflowSyncSection) : null,
            'sectors_showcase' => ($homePage && $sectorsShowcaseSection) ? $this->transformSectorsShowcase($sectorsShowcaseSection, $sectorsBySlug) : null,
            'why_sa7sa7' => ($homePage && $whySa7sa7Section) ? $this->transformWhySa7sa7($whySa7sa7Section) : null,
            'tech_security' => ($homePage && $techSecuritySection) ? $this->transformTechSecurity($techSecuritySection) : null,
            'page' => $homePage ? $this->transformPage($homePage) : null,
            'modules' => $featuredModules,
            'solutions' => $solutions,
            'sectors' => $sectors,
            'pricing_plans' => $pricingPlans,
            'settings' => $this->groupedSettings(),
        ]);
    }

    #[OA\Get(
        path: '/api/home/hero',
        summary: 'بيانات قسم البداية في الصفحة الرئيسية (Home Hero Section)',
        description: 'Return the active Home Hero section payload including badge, title, highlighted_text, description, image URL, primary_cta, secondary_cta, and preview cards (POS, Inventory toggles, Permissions roles). Returns 404 if the home page or hero section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 1,
                            'section_key' => 'hero',
                            'badge' => 'منظومة حساباتي ERP',
                            'title' => 'كل تفاصيل شغلك... فى مكان واحد',
                            'highlighted_text' => 'فى مكان واحد',
                            'description' => 'صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.',
                            'image' => null,
                            'primary_cta' => [
                                'label' => 'اكتشف إمكانيات صحصح',
                                'url' => '/features',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرض توضيحي',
                                'url' => '/contact?type=demo_request',
                            ],
                            'preview' => [
                                'pos' => [
                                    'title' => 'شاشة الكاشير ونقطة البيع الحية (POS)',
                                    'description' => 'نقطة بيع سريعة تدعم الفواتير الفورية والباركود وإغلاق الوردية.',
                                    'icon' => 'heroicon-o-computer-desktop',
                                    'image' => null,
                                ],
                                'inventory' => [
                                    'title' => 'المخزون',
                                    'description' => 'متابعة دقيقة للمخزون والجرد الفوري بين الفروع.',
                                    'icon' => 'heroicon-o-cube',
                                    'image' => null,
                                    'toggles' => [
                                        'جرد بالباركود',
                                        'تنبيه النواقص',
                                        'تحويل بين الفروع',
                                    ],
                                ],
                                'permissions' => [
                                    'title' => 'الصلاحيات',
                                    'description' => 'تحكم كامل في أدوار وصلاحيات فريق العمل.',
                                    'icon' => 'heroicon-o-shield-check',
                                    'image' => null,
                                    'roles' => [
                                        'كاشير',
                                        'محاسب',
                                        'مدير فرع',
                                    ],
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home hero not found.'])
            ),
        ]
    )]
    public function homeHero(): JsonResponse
    {
        $homePage = Page::query()
            ->active()
            ->where('slug', 'home')
            ->first();

        if (! $homePage) {
            return $this->notFoundResponse('Home hero not found.');
        }

        $heroSection = $homePage->sections()
            ->active()
            ->where('section_key', 'hero')
            ->first();

        if (! $heroSection) {
            return $this->notFoundResponse('Home hero not found.');
        }

        return $this->successResponse($this->transformHomeHero($homePage, $heroSection));
    }

    #[OA\Get(
        path: '/api/home/modules-hub',
        summary: 'بيانات قسم منظومة الوحدات الـ 13 في الصفحة الرئيسية (Home Modules Hub)',
        description: 'Return the active Home Modules Hub section metadata (badge, title, subtitle, center_label, ai_callout) along with the 13 ordered active ERP modules, their connected_modules relationships, and resolved media/icon URLs. Returns 404 if the home page or modules_hub section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Modules Hub payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 2,
                            'section_key' => 'modules_hub',
                            'badge' => 'منصة واحدة',
                            'title' => 'كل أدوات إدارة أعمالك... أخيرًا في نظام واحد',
                            'subtitle' => '١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.',
                            'image' => null,
                            'center_label' => 'صحصح ERP',
                            'ai_callout' => [
                                'badge' => 'تحليل ونتائج أذكى بالـ AI',
                                'title' => '✦ تحليل ونتائج أذكى بالـ AI',
                                'subtitle' => 'قرارات أوضح من بياناتك',
                                'icon' => 'heroicon-o-sparkles',
                                'image' => null,
                                'highlighted_module_slug' => 'reports-ai',
                            ],
                            'modules' => [
                                ['id' => 1, 'code' => 'SALES', 'name' => 'إدارة المبيعات', 'slug' => 'sales', 'icon' => 'heroicon-o-shopping-bag', 'image' => null, 'connected_modules' => ['CUS', 'CRM', 'POS', 'INV', 'ACC', 'RPT'], 'is_featured' => true, 'sort_order' => 1],
                                ['id' => 2, 'code' => 'USR', 'name' => 'المستخدمين والصلاحيات', 'slug' => 'users-permissions', 'icon' => 'heroicon-o-key', 'image' => null, 'connected_modules' => ['HR', 'BRN', 'POS', 'ACC', 'TRS', 'RPT'], 'is_featured' => false, 'sort_order' => 2],
                                ['id' => 3, 'code' => 'RPT', 'name' => 'التقارير والتحليلات + AI', 'slug' => 'reports-ai', 'icon' => 'heroicon-o-sparkles', 'image' => null, 'connected_modules' => ['ACC', 'TRS', 'SALES', 'PUR', 'INV', 'POS', 'CRM', 'HR', 'BRN'], 'is_featured' => true, 'sort_order' => 3],
                                ['id' => 4, 'code' => 'CRM', 'name' => 'CRM', 'slug' => 'crm', 'icon' => 'heroicon-o-user-group', 'image' => null, 'connected_modules' => ['CUS', 'SALES', 'RPT'], 'is_featured' => true, 'sort_order' => 4],
                                ['id' => 5, 'code' => 'HR', 'name' => 'الموارد البشرية', 'slug' => 'hr', 'icon' => 'heroicon-o-identification', 'image' => null, 'connected_modules' => ['USR', 'BRN', 'ACC', 'TRS', 'RPT'], 'is_featured' => true, 'sort_order' => 5],
                                ['id' => 6, 'code' => 'BRN', 'name' => 'الفروع والمخازن', 'slug' => 'branches-warehouses', 'icon' => 'heroicon-o-building-storefront', 'image' => null, 'connected_modules' => ['INV', 'POS', 'SALES', 'PUR', 'HR', 'USR', 'RPT'], 'is_featured' => false, 'sort_order' => 6],
                                ['id' => 7, 'code' => 'ACC', 'name' => 'المحاسبة', 'slug' => 'accounting', 'icon' => 'heroicon-o-calculator', 'image' => null, 'connected_modules' => ['TRS', 'SALES', 'PUR', 'INV', 'POS', 'HR', 'RPT'], 'is_featured' => true, 'sort_order' => 7],
                                ['id' => 8, 'code' => 'TRS', 'name' => 'الحسابات والخزينة', 'slug' => 'accounts-treasury', 'icon' => 'heroicon-o-banknotes', 'image' => null, 'connected_modules' => ['ACC', 'SALES', 'PUR', 'POS', 'CUS', 'SUP', 'RPT'], 'is_featured' => false, 'sort_order' => 8],
                                ['id' => 9, 'code' => 'SUP', 'name' => 'إدارة الموردين', 'slug' => 'suppliers', 'icon' => 'heroicon-o-building-office-2', 'image' => null, 'connected_modules' => ['PUR', 'INV', 'ACC', 'TRS'], 'is_featured' => false, 'sort_order' => 9],
                                ['id' => 10, 'code' => 'CUS', 'name' => 'إدارة العملاء', 'slug' => 'customers', 'icon' => 'heroicon-o-users', 'image' => null, 'connected_modules' => ['CRM', 'SALES', 'POS', 'ACC', 'TRS'], 'is_featured' => false, 'sort_order' => 10],
                                ['id' => 11, 'code' => 'PUR', 'name' => 'إدارة المشتريات', 'slug' => 'purchases', 'icon' => 'heroicon-o-truck', 'image' => null, 'connected_modules' => ['SUP', 'INV', 'BRN', 'ACC', 'TRS', 'RPT'], 'is_featured' => false, 'sort_order' => 11],
                                ['id' => 12, 'code' => 'INV', 'name' => 'إدارة المخزون', 'slug' => 'inventory', 'icon' => 'heroicon-o-archive-box', 'image' => null, 'connected_modules' => ['BRN', 'SALES', 'POS', 'PUR', 'SUP', 'ACC', 'RPT'], 'is_featured' => true, 'sort_order' => 12],
                                ['id' => 13, 'code' => 'POS', 'name' => 'نقطة البيع POS', 'slug' => 'pos', 'icon' => 'heroicon-o-computer-desktop', 'image' => null, 'connected_modules' => ['SALES', 'INV', 'BRN', 'CUS', 'ACC', 'TRS', 'RPT'], 'is_featured' => true, 'sort_order' => 13],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home modules hub not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home modules hub not found.'])
            ),
        ]
    )]
    public function homeModulesHub(): JsonResponse
    {
        $homePage = Page::query()
            ->active()
            ->where('slug', 'home')
            ->first();

        if (! $homePage) {
            return $this->notFoundResponse('Home modules hub not found.');
        }

        $modulesHubSection = $homePage->sections()
            ->active()
            ->where('section_key', 'modules_hub')
            ->first();

        if (! $modulesHubSection) {
            return $this->notFoundResponse('Home modules hub not found.');
        }

        $modules = Module::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Module $module): array => $this->transformModule($module));

        return $this->successResponse($this->transformModulesHub($modulesHubSection, $modules));
    }

    #[OA\Get(
        path: '/api/home/modules-showcase',
        summary: 'بيانات قسم تفاصيل الوحدات التفاعلي في الصفحة الرئيسية (Home Detailed Modules Tabs)',
        description: 'Return the active Home Detailed Modules Tabs section ("كل وحدة بتعمل شغلها بالتفصيل") with all 8 ordered tabs. Every tab includes its dedicated image/image_url (full public storage URL when stored or null), badge, title, description, features, primary_cta, secondary_button, show_enlarge_button, and preview object. Returns 404 if the home page or modules_showcase section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Detailed Modules Showcase payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 3,
                            'section_key' => 'modules_showcase',
                            'title' => 'كل وحدة بتعمل شغلها بالتفصيل',
                            'subtitle' => 'اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.',
                            'image' => null,
                            'tabs' => [
                                [
                                    'key' => 'sales',
                                    'tab_label' => 'المبيعات',
                                    'badge' => 'فوترة إلكترونية معتمدة وإيصالات حرارية',
                                    'title' => 'إدارة المبيعات المتكاملة',
                                    'description' => 'من عرض السعر لحد الفاتورة والتحصيل في دورة واحدة متزامنة مع الخزينة والمخزن.',
                                    'features' => [
                                        'إنشاء عروض الأسعار وتحويلها لفواتير بضغطة زر',
                                        'إصدار فواتير A4 / A5 وإيصالات كاشير حرارية متوافقة ضريبياً',
                                        'تسجيل مرتجعات المبيعات وإشعارات الخصم والإضافة بدقة',
                                        'دعم تعدد طرق الدفع (كاش، شبكة، تحويل بنكي، آجل)',
                                        'ترحيل تلقائي للخزينة والمخزون والقيود المحاسبية فور البيع',
                                    ],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=sales'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => 'http://localhost/storage/page-sections/modules-showcase/sales.png',
                                    'image_url' => 'http://localhost/storage/page-sections/modules-showcase/sales.png',
                                    'preview' => [
                                        'url_bar' => 'sa7sa7.com/app/sales',
                                        'live_badge' => 'نظام حي',
                                        'footer_caption' => 'فواتير A5 / A4 وإيصال كاشير حراري • ربط فوري بالخزينة • تحديث فوري',
                                        'image' => 'http://localhost/storage/page-sections/modules-showcase/sales.png',
                                    ],
                                ],
                                [
                                    'key' => 'pos',
                                    'tab_label' => 'نقطة البيع',
                                    'badge' => 'بيع سريع بالباركود ودعم كامل للورديات',
                                    'title' => 'شاشة كاشير فائقة السرعة (POS)',
                                    'description' => 'واجهة تعمل باللمس أو لوحة المفاتيح والباركود، مصممة لإنهاء الطوابير بدون تأخر.',
                                    'features' => [
                                        'بيع سريع بالباركود أو شاشة اللمس واختصارات لوحة المفاتيح F1-F12',
                                        'تعليق الفواتير واسترجاعها بسلاسة مع تعدد طرق الدفع',
                                        'إدارة فتح وإغلاق الورديات وجرد العهدة النقدية بدقة',
                                        'طباعة إيصال حراري فوري مع خصم تلقائي من رصيد المخزون',
                                    ],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=pos'],
                                    'secondary_button' => 'معاينة مكبرة',
                                    'show_enlarge_button' => true,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => [
                                        'url_bar' => 'sa7sa7.com/app/pos',
                                        'live_badge' => 'نظام حي',
                                        'footer_caption' => 'اختصارات F1-F12 سريعة • تعليق فواتير • طباعة مباشرة • تحديث فوري',
                                        'image' => null,
                                    ],
                                ],
                                [
                                    'key' => 'inventory',
                                    'tab_label' => 'المخزون',
                                    'badge' => 'جرد بالباركود وتنبيهات إعادة الطلب',
                                    'title' => 'مخزون ذكي تحت السيطرة التامة',
                                    'description' => 'اعرف بضاعتك فين في أي فرع أو مستودع، وتلقّ تنبيهات فورية قبل نفاد الأصناف.',
                                    'features' => ['جرد مخزني سريع بالباركود ومعالجة فروقات الجرد تلقائياً'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=inventory'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/inventory', 'live_badge' => 'نظام حي', 'footer_caption' => 'دعم الباركود والملصقات • تواريخ صلاحية • وحدات قياس متعددة • تحديث فوري', 'image' => null],
                                ],
                                [
                                    'key' => 'finance',
                                    'tab_label' => 'المالية',
                                    'badge' => 'خزائن متعددة وحسابات بنكية موحدة',
                                    'title' => 'إدارة الخزائن والسيولة المحكمة',
                                    'description' => 'تتبع كل قرش يدخل أو يخرج في خزنك وحساباتك البنكية، بقيود ومطابقات لحظية.',
                                    'features' => ['إدارة خزائن فرعية وحسابات بنكية متعددة من شاشة واحدة'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=finance'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/vaults', 'live_badge' => 'نظام حي', 'footer_caption' => 'حسابات بنكية وخزن فرعية • قيود محاسبية تلقائية • تحديث فوري', 'image' => null],
                                ],
                                [
                                    'key' => 'customers-suppliers',
                                    'tab_label' => 'العملاء والموردين',
                                    'badge' => 'حدود ائتمان وكشوف حسابات تفصيلية',
                                    'title' => 'علاقات واضحة وملفات شاملة',
                                    'description' => 'ملف مالي وتجاري موحد لكل عميل ومورد، مع رقابة صارمة على المديونيات وفترات السداد.',
                                    'features' => ['ملف موحد لكل عميل ومورد يشمل الفواتير والمدفوعات والمرتجعات'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=customers-suppliers'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/customers', 'live_badge' => 'نظام حي', 'footer_caption' => 'تصدير كشوف الحساب PDF/Excel • تنبيه بالديون المتأخرة • تحديث فوري', 'image' => null],
                                ],
                                [
                                    'key' => 'staff',
                                    'tab_label' => 'فريق العمل',
                                    'badge' => 'أدوار مخصصة وسجل أمان ومراقبة',
                                    'title' => 'فريق بصلاحيات محكمة وأمان',
                                    'description' => 'كل موظف يشوف ويعمل اللي يخص دوره بس، مع تسجيل وتتبع كل حركة على النظام.',
                                    'features' => ['إنشاء أدوار مخصصة وعزل كامل لصلاحيات الكاشير والمحاسب والمدير'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=staff'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/staff', 'live_badge' => 'نظام حي', 'footer_caption' => 'عزل كامل لصلاحيات الكاشير عن المحاسب وعن المدير • تحديث فوري', 'image' => null],
                                ],
                                [
                                    'key' => 'branches',
                                    'tab_label' => 'الفروع',
                                    'badge' => 'ربط سحابي شامل وعزل مالي ومخزني',
                                    'title' => 'إدارة الفروع المتعددة ككيان واحد',
                                    'description' => 'تحكم في كل فروعك ومستودعاتك ومنافذ البيع من لوحة إدارة مركزية واحدة بأمان وعزل تام.',
                                    'features' => ['ربط سحابي شامل لجميع الفروع والمستودعات ونقاط البيع لحظياً'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=branches'],
                                    'secondary_button' => null,
                                    'show_enlarge_button' => false,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/branches', 'live_badge' => 'نظام حي', 'footer_caption' => 'فروع متصلة سحابياً • تقارير مقارنة للأداء والربحية • تحديث فوري', 'image' => null],
                                ],
                                [
                                    'key' => 'reports',
                                    'tab_label' => 'التقارير',
                                    'badge' => 'لوحات تفاعلية وتقارير أرباح وخسائر',
                                    'title' => 'تقارير وتحليلات تصنع قراراتك',
                                    'description' => 'لوحات بيانات حية ورؤية لحظية دقيقة لأرباحك ومصروفاتك والأصناف الأكثر مبيعاً.',
                                    'features' => ['لوحات مؤشرات أداء (KPI) تفاعلية محدثة لحظياً للمبيعات والسيولة'],
                                    'primary_cta' => ['label' => 'احجز ديمو لهذه الشاشة', 'url' => '/contact?type=demo_request&module=reports'],
                                    'secondary_button' => 'معاينة مكبرة',
                                    'show_enlarge_button' => true,
                                    'image' => null,
                                    'image_url' => null,
                                    'preview' => ['url_bar' => 'sa7sa7.com/app/reports', 'live_badge' => 'نظام حي', 'footer_caption' => 'تصدير فوري Excel/PDF • مؤشرات أداء KPI حية • تحديث فوري', 'image' => null],
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home modules showcase not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home modules showcase not found.'])
            ),
        ]
    )]
    public function homeModulesShowcase(): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('modules_showcase');

        if (! $resolved) {
            return $this->notFoundResponse('Home modules showcase not found.');
        }

        $modulesBySlug = Module::query()->active()->get()->keyBy('slug');

        return $this->successResponse(
            $this->transformModulesShowcase($resolved['section'], $modulesBySlug)
        );
    }

    #[OA\Get(
        path: '/api/home/modules-showcase/{tabKey}',
        summary: 'جلب تبويب واحد من قسم تفاصيل الوحدات (Single Showcase Tab)',
        description: 'Return a single tab from the Home Detailed Modules Tabs section by tabKey (sales, pos, inventory, finance, customers-suppliers, staff, branches, reports) including its resolved image/image_url and preview object. Returns 404 if the section is inactive or the tabKey does not exist.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        parameters: [
            new OA\Parameter(
                name: 'tabKey',
                in: 'path',
                required: true,
                description: 'Showcase tab key',
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['sales', 'pos', 'inventory', 'finance', 'customers-suppliers', 'staff', 'branches', 'reports']
                ),
                example: 'pos'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Showcase tab payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'pos',
                            'tab_label' => 'نقطة البيع',
                            'badge' => 'بيع سريع بالباركود ودعم كامل للورديات',
                            'title' => 'شاشة كاشير فائقة السرعة (POS)',
                            'description' => 'واجهة تعمل باللمس أو لوحة المفاتيح والباركود، مصممة لإنهاء الطوابير بدون تأخر.',
                            'features' => [
                                'بيع سريع بالباركود أو شاشة اللمس واختصارات لوحة المفاتيح F1-F12',
                                'تعليق الفواتير واسترجاعها بسلاسة مع تعدد طرق الدفع',
                                'إدارة فتح وإغلاق الورديات وجرد العهدة النقدية بدقة',
                                'طباعة إيصال حراري فوري مع خصم تلقائي من رصيد المخزون',
                            ],
                            'primary_cta' => [
                                'label' => 'احجز ديمو لهذه الشاشة',
                                'url' => '/contact?type=demo_request&module=pos',
                            ],
                            'secondary_button' => 'معاينة مكبرة',
                            'show_enlarge_button' => true,
                            'image' => 'http://localhost/storage/page-sections/modules-showcase/pos.png',
                            'image_url' => 'http://localhost/storage/page-sections/modules-showcase/pos.png',
                            'preview' => [
                                'url_bar' => 'sa7sa7.com/app/pos',
                                'live_badge' => 'نظام حي',
                                'footer_caption' => 'اختصارات F1-F12 سريعة • تعليق فواتير • طباعة مباشرة • تحديث فوري',
                                'image' => 'http://localhost/storage/page-sections/modules-showcase/pos.png',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Showcase section or tab not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Module showcase tab not found.'])
            ),
        ]
    )]
    public function homeModulesShowcaseTab(string $tabKey): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('modules_showcase');

        if (! $resolved) {
            return $this->notFoundResponse('Home modules showcase not found.');
        }

        $modulesBySlug = Module::query()->active()->get()->keyBy('slug');
        $showcase = $this->transformModulesShowcase($resolved['section'], $modulesBySlug);
        $tab = collect($showcase['tabs'])->firstWhere('key', $tabKey);

        if (! $tab) {
            return $this->notFoundResponse('Module showcase tab not found.');
        }

        return $this->successResponse($tab);
    }

    #[OA\Get(
        path: '/api/home/workflow-sync',
        summary: 'بيانات قسم الترابط الآلي للعمليات في الصفحة الرئيسية (Home Connected Workflows)',
        description: 'Return the active Home Connected Workflows / Automation section ("كل عملية بتحرّك اللي بعدها لوحدها") with badge, title, subtitle, default_flow, and the 4 workflow tabs (sales, purchases, customers, employees) with sequential steps and resolved media/icon URLs. Returns 404 if the home page or workflow_sync section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Workflow Sync payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 4,
                            'section_key' => 'workflow_sync',
                            'badge' => 'ترابط كامل',
                            'title' => 'كل عملية بتحرّك اللي بعدها لوحدها',
                            'subtitle' => 'اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.',
                            'image' => null,
                            'default_flow' => 'sales',
                            'flows' => [
                                [
                                    'key' => 'sales',
                                    'tab_label' => 'المبيعات',
                                    'title' => 'المبيعات',
                                    'description' => 'دورة البيع المترابطة من تسجيل الفاتورة حتى تحديث التقارير لحظياً.',
                                    'is_default' => true,
                                    'icon' => 'heroicon-o-shopping-bag',
                                    'image' => null,
                                    'steps' => [
                                        ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'البيع', 'description' => 'تسجيل الفاتورة وخصم الكمية فورا', 'icon' => 'heroicon-o-receipt-percent', 'image' => null],
                                        ['step_number' => '02', 'step_label' => 'خطوة 2', 'title' => 'المخزون', 'description' => 'تحديث رصيد الأصناف بعد إتمام البيع', 'icon' => 'heroicon-o-archive-box', 'image' => null],
                                        ['step_number' => '03', 'step_label' => 'خطوة 3', 'title' => 'المالية', 'description' => 'إثبات الإيراد وحركة الخزينة', 'icon' => 'heroicon-o-banknotes', 'image' => null],
                                        ['step_number' => '04', 'step_label' => 'خطوة 4', 'title' => 'المحاسبة', 'description' => 'إنشاء القيد المحاسبي تلقائيا', 'icon' => 'heroicon-o-calculator', 'image' => null],
                                        ['step_number' => '05', 'step_label' => 'خطوة 5', 'title' => 'التقارير', 'description' => 'تحديث المؤشرات والتقارير لحظيا', 'icon' => 'heroicon-o-presentation-chart-line', 'image' => null],
                                    ],
                                ],
                                [
                                    'key' => 'purchases',
                                    'tab_label' => 'المشتريات',
                                    'title' => 'المشتريات',
                                    'description' => 'دورة الشراء والتوريد من فاتورة المورد حتى القيد وتقارير التكلفة.',
                                    'is_default' => false,
                                    'icon' => 'heroicon-o-truck',
                                    'image' => null,
                                    'steps' => [
                                        ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'الشراء', 'description' => 'اعتماد أمر الشراء وفاتورة المورد', 'icon' => 'heroicon-o-clipboard-document-check', 'image' => null],
                                    ],
                                ],
                                [
                                    'key' => 'customers',
                                    'tab_label' => 'العملاء',
                                    'title' => 'العملاء',
                                    'description' => 'رحلة العميل من عرض السعر حتى التحصيل وكشف الحساب.',
                                    'is_default' => false,
                                    'icon' => 'heroicon-o-users',
                                    'image' => null,
                                    'steps' => [
                                        ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'الفرصة والعرض', 'description' => 'تسجيل العميل وإصدار عرض السعر ومتابعته', 'icon' => 'heroicon-o-user-plus', 'image' => null],
                                    ],
                                ],
                                [
                                    'key' => 'employees',
                                    'tab_label' => 'الموظفين',
                                    'title' => 'الموظفين',
                                    'description' => 'ترابط شؤون الموظفين والحضور والرواتب مع الخزينة والمحاسبة.',
                                    'is_default' => false,
                                    'icon' => 'heroicon-o-identification',
                                    'image' => null,
                                    'steps' => [
                                        ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'الحضور والإجازات', 'description' => 'تسجيل الحضور والانصراف وساعات العمل الإضافية', 'icon' => 'heroicon-o-clock', 'image' => null],
                                    ],
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home workflow sync not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home workflow sync not found.'])
            ),
        ]
    )]
    public function homeWorkflowSync(): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('workflow_sync');

        if (! $resolved) {
            return $this->notFoundResponse('Home workflow sync not found.');
        }

        return $this->successResponse($this->transformWorkflowSync($resolved['section']));
    }

    #[OA\Get(
        path: '/api/home/workflow-sync/{flowKey}',
        summary: 'جلب مسار عمل واحد من قسم الترابط الآلي (Single Workflow Flow)',
        description: 'Return a single connected workflow tab (sales, purchases, customers, employees) with its ordered steps and resolved media/icon URLs. Returns 404 if workflow_sync is inactive or flowKey does not exist.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        parameters: [
            new OA\Parameter(
                name: 'flowKey',
                in: 'path',
                required: true,
                description: 'Workflow flow key',
                schema: new OA\Schema(type: 'string', enum: ['sales', 'purchases', 'customers', 'employees']),
                example: 'sales'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Workflow flow payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'sales',
                            'tab_label' => 'المبيعات',
                            'title' => 'المبيعات',
                            'description' => 'دورة البيع المترابطة من تسجيل الفاتورة حتى تحديث التقارير لحظياً.',
                            'is_default' => true,
                            'icon' => 'heroicon-o-shopping-bag',
                            'image' => null,
                            'steps' => [
                                ['step_number' => '01', 'step_label' => 'خطوة 1', 'title' => 'البيع', 'description' => 'تسجيل الفاتورة وخصم الكمية فورا', 'icon' => 'heroicon-o-receipt-percent', 'image' => null],
                                ['step_number' => '02', 'step_label' => 'خطوة 2', 'title' => 'المخزون', 'description' => 'تحديث رصيد الأصناف بعد إتمام البيع', 'icon' => 'heroicon-o-archive-box', 'image' => null],
                                ['step_number' => '03', 'step_label' => 'خطوة 3', 'title' => 'المالية', 'description' => 'إثبات الإيراد وحركة الخزينة', 'icon' => 'heroicon-o-banknotes', 'image' => null],
                                ['step_number' => '04', 'step_label' => 'خطوة 4', 'title' => 'المحاسبة', 'description' => 'إنشاء القيد المحاسبي تلقائيا', 'icon' => 'heroicon-o-calculator', 'image' => null],
                                ['step_number' => '05', 'step_label' => 'خطوة 5', 'title' => 'التقارير', 'description' => 'تحديث المؤشرات والتقارير لحظيا', 'icon' => 'heroicon-o-presentation-chart-line', 'image' => null],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Workflow sync section or flow not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Workflow flow not found.'])
            ),
        ]
    )]
    public function homeWorkflowSyncFlow(string $flowKey): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('workflow_sync');

        if (! $resolved) {
            return $this->notFoundResponse('Home workflow sync not found.');
        }

        $workflowSync = $this->transformWorkflowSync($resolved['section']);
        $flow = collect($workflowSync['flows'])->firstWhere('key', $flowKey);

        if (! $flow) {
            return $this->notFoundResponse('Workflow flow not found.');
        }

        return $this->successResponse($flow);
    }

    #[OA\Get(
        path: '/api/home/sectors-showcase',
        summary: 'بيانات قسم القطاعات التفاعلي في الصفحة الرئيسية (Home Sectors Showcase)',
        description: 'Return the active Home Sectors Showcase section ("القطاعات — مصمم لأنواع نشاط مختلفة") with badge, title, subtitle, and the 7 ordered sectors. Every sector explicitly includes image (full public storage URL when uploaded or null), preview_title, name, slug, description, and highlights. Returns 404 if the home page or sectors_showcase section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Sectors Showcase payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 5,
                            'section_key' => 'sectors_showcase',
                            'badge' => 'القطاعات',
                            'title' => 'مصمم لأنواع نشاط مختلفة',
                            'subtitle' => 'اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.',
                            'image' => null,
                            'sectors' => [
                                [
                                    'key' => 'retail-stores',
                                    'slug' => 'retail-stores',
                                    'name' => 'متاجر التجزئة',
                                    'preview_title' => 'نقطة البيع السريعة POS',
                                    'description' => 'بيع سريع بالباركود وجرد دوري وتنبيه قبل نفاذ الأصناف لمنع ضياع المبيعات.',
                                    'highlights' => ['مسح باركود فوري', 'طباعة إيصالات حرارية', 'جرد سريع للأصناف'],
                                    'icon' => 'heroicon-o-shopping-bag',
                                    'image' => 'http://localhost/storage/page-sections/sectors-showcase/retail-stores.png',
                                ],
                                [
                                    'key' => 'supermarket',
                                    'slug' => 'supermarket',
                                    'name' => 'السوبر ماركت',
                                    'preview_title' => 'مخزون الأصناف والباركود والورديات',
                                    'description' => 'واجهة لمس متطورة للطوابير الكبيرة، دعم موازين الباركود ومراقبة حركة الكاشير.',
                                    'highlights' => ['دعم موازين الباركود', 'تنبيه النواقص الآلي', 'تسوية الورديات'],
                                    'icon' => 'heroicon-o-shopping-cart',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'wholesale',
                                    'slug' => 'wholesale',
                                    'name' => 'الجملة',
                                    'preview_title' => 'أوامر البيع والفوترة المعتمدة',
                                    'description' => 'أوامر بيع فورية، حدود ائتمان ذكية، ومتابعة دقيقة لمديونيات وتحصيلات العملاء.',
                                    'highlights' => ['أسعار قطاعي وجملة', 'حدود ائتمان العملاء', 'فواتير ضريبية A4'],
                                    'icon' => 'heroicon-o-archive-box',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'distribution-companies',
                                    'slug' => 'distribution-companies',
                                    'name' => 'شركات التوزيع',
                                    'preview_title' => 'حسابات العملاء والمستودعات',
                                    'description' => 'مستودعات متعددة، حركة بضائع لحظية بين الفروع، وكشوف حسابات مفصلة لكل عميل.',
                                    'highlights' => ['تتبع خطوط التوزيع', 'كشوف حسابات تفصيلية', 'إرسال واستلام بضاعة'],
                                    'icon' => 'heroicon-o-truck',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'restaurants-cafes',
                                    'slug' => 'restaurants-cafes',
                                    'name' => 'المطاعم والكافيهات',
                                    'preview_title' => 'كاشير اللمس وإقفال اليومية EOD',
                                    'description' => 'نقطة بيع لمس سريعة، طرق دفع متعددة، وتقفيل ورديات ومصروفات نقدية دقيقة.',
                                    'highlights' => ['طرق دفع كاش وفيزا', 'تسجيل مصروفات ونثريات', 'إقفال اليومية EOD'],
                                    'icon' => 'heroicon-o-cake',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'commercial-companies',
                                    'slug' => 'commercial-companies',
                                    'name' => 'الشركات التجارية',
                                    'preview_title' => 'إدارة الخزائن والحسابات والأرباح',
                                    'description' => 'دورة محاسبية كاملة من مشتريات وموردين وخزائن وحتى ميزان المراجعة والأرباح.',
                                    'highlights' => ['أرصدة الخزائن والبنوك', 'مراكز التكلفة', 'أرباح وخسائر لحظية'],
                                    'icon' => 'heroicon-o-building-office',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'multi-branch',
                                    'slug' => 'multi-branch',
                                    'name' => 'الأنشطة متعددة الفروع',
                                    'preview_title' => 'إدارة مركزية لجميع الفروع',
                                    'description' => 'كل فروعك ومستودعاتك في شاشة مركزية واحدة مع عزل الصلاحيات وحسابات كل فرع.',
                                    'highlights' => ['عزل حسابات كل فرع', 'تحويلات بين الفروع', 'مقارنة أداء الفروع'],
                                    'icon' => 'heroicon-o-building-storefront',
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home sectors showcase not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home sectors showcase not found.'])
            ),
        ]
    )]
    public function homeSectorsShowcase(): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('sectors_showcase');

        if (! $resolved) {
            return $this->notFoundResponse('Home sectors showcase not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');

        return $this->successResponse(
            $this->transformSectorsShowcase($resolved['section'], $sectorsBySlug)
        );
    }

    #[OA\Get(
        path: '/api/home/sectors-showcase/{sectorKey}',
        summary: 'جلب قطاع واحد من قسم القطاعات التفاعلي (Single Sector Showcase Item)',
        description: 'Return a single sector from the Home Sectors Showcase section by sectorKey (retail-stores, supermarket, wholesale, distribution-companies, restaurants-cafes, commercial-companies, multi-branch) including its image URL, preview_title, name, slug, description, and highlights. Returns 404 if sectors_showcase is inactive or sectorKey does not exist.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        parameters: [
            new OA\Parameter(
                name: 'sectorKey',
                in: 'path',
                required: true,
                description: 'Sector showcase key / slug',
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['retail-stores', 'supermarket', 'wholesale', 'distribution-companies', 'restaurants-cafes', 'commercial-companies', 'multi-branch']
                ),
                example: 'retail-stores'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sector showcase item payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'retail-stores',
                            'slug' => 'retail-stores',
                            'name' => 'متاجر التجزئة',
                            'preview_title' => 'نقطة البيع السريعة POS',
                            'description' => 'بيع سريع بالباركود وجرد دوري وتنبيه قبل نفاذ الأصناف لمنع ضياع المبيعات.',
                            'highlights' => ['مسح باركود فوري', 'طباعة إيصالات حرارية', 'جرد سريع للأصناف'],
                            'icon' => 'heroicon-o-shopping-bag',
                            'image' => 'http://localhost/storage/page-sections/sectors-showcase/retail-stores.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sectors showcase section or sector not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sector showcase item not found.'])
            ),
        ]
    )]
    public function homeSectorsShowcaseItem(string $sectorKey): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('sectors_showcase');

        if (! $resolved) {
            return $this->notFoundResponse('Home sectors showcase not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');
        $showcase = $this->transformSectorsShowcase($resolved['section'], $sectorsBySlug);
        $sector = collect($showcase['sectors'])->first(
            fn (array $item): bool => $item['slug'] === $sectorKey || $item['key'] === $sectorKey
        );

        if (! $sector) {
            return $this->notFoundResponse('Sector showcase item not found.');
        }

        return $this->successResponse($sector);
    }

    #[OA\Get(
        path: '/api/home/why-sa7sa7',
        summary: 'بيانات قسم ليه صحصح؟ في الصفحة الرئيسية (Home Why sa7sa7? Section)',
        description: 'Return the active Home "Why sa7sa7?" section ("ليه صحصح؟ — مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك") with badge, title, optional CTA, and the 8 numbered items (01–08). Every item includes number, title, optional description, icon, and image (full public storage URL when uploaded or null). Returns 404 if the home page or why_sa7sa7 section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Why sa7sa7 payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 6,
                            'section_key' => 'why_sa7sa7',
                            'badge' => 'ليه صحصح؟',
                            'title' => 'مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك',
                            'image' => null,
                            'cta' => [
                                'label' => 'اكتشف جميع المميزات',
                                'url' => '/features',
                            ],
                            'items' => [
                                ['number' => '01', 'title' => 'كل عملياتك في مكان واحد', 'description' => null, 'icon' => 'heroicon-o-squares-2x2', 'image' => 'http://localhost/storage/page-sections/why-01.png'],
                                ['number' => '02', 'title' => 'رؤية أوضح لأداء أعمالك', 'description' => null, 'icon' => 'heroicon-o-eye', 'image' => null],
                                ['number' => '03', 'title' => 'إدارة أسهل للمخزون', 'description' => null, 'icon' => 'heroicon-o-archive-box', 'image' => null],
                                ['number' => '04', 'title' => 'متابعة دقيقة للحسابات', 'description' => null, 'icon' => 'heroicon-o-calculator', 'image' => null],
                                ['number' => '05', 'title' => 'تحكم كامل في صلاحيات فريقك', 'description' => null, 'icon' => 'heroicon-o-shield-check', 'image' => null],
                                ['number' => '06', 'title' => 'دعم تعدد الفروع', 'description' => null, 'icon' => 'heroicon-o-building-storefront', 'image' => null],
                                ['number' => '07', 'title' => 'تقارير تساعدك على اتخاذ قرارات أفضل', 'description' => null, 'icon' => 'heroicon-o-presentation-chart-line', 'image' => null],
                                ['number' => '08', 'title' => 'تقليل العمليات اليدوية والأخطاء', 'description' => null, 'icon' => 'heroicon-o-bolt', 'image' => null],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home why sa7sa7 section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home why sa7sa7 section not found.'])
            ),
        ]
    )]
    public function homeWhySa7sa7(): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('why_sa7sa7');

        if (! $resolved) {
            return $this->notFoundResponse('Home why sa7sa7 section not found.');
        }

        return $this->successResponse($this->transformWhySa7sa7($resolved['section']));
    }

    #[OA\Get(
        path: '/api/home/tech-security',
        summary: 'بيانات قسم التقنية والأمان في الصفحة الرئيسية (Home Tech & Security Section)',
        description: 'Return the active Home Tech & Security section ("التقنية والأمان — أساس تقني تعتمد عليه") with badge, title, subtitle, visual_image (full public storage URL when uploaded or null), optional CTA, and the 6 ordered security/technology items including subtitle, icon, and image (full public storage URL when uploaded or null). Returns 404 if the home page or tech_security section is missing or inactive.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home Tech & Security payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 7,
                            'section_key' => 'tech_security',
                            'badge' => 'التقنية والأمان',
                            'title' => 'أساس تقني تعتمد عليه',
                            'subtitle' => 'بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.',
                            'visual_image' => 'http://localhost/storage/page-sections/tech-security-visual.png',
                            'image' => 'http://localhost/storage/page-sections/tech-security-visual.png',
                            'cta' => [
                                'label' => 'اطلع على تفاصيل الأمان',
                                'url' => '/about',
                            ],
                            'items' => [
                                ['title' => 'صلاحيات حسب الدور', 'subtitle' => 'لكل مستخدم', 'icon' => 'check', 'image' => 'http://localhost/storage/page-sections/role-permissions.png'],
                                ['title' => 'سجل مراقبة العمليات', 'subtitle' => 'كل تعديل وإضافة', 'icon' => 'check', 'image' => null],
                                ['title' => 'تشفير وحفظ تلقائي', 'subtitle' => 'للبيانات', 'icon' => 'check', 'image' => null],
                                ['title' => 'يعمل على كل الأجهزة', 'subtitle' => 'كمبيوتر وتابلت وموبايل', 'icon' => 'check', 'image' => null],
                                ['title' => 'تنبيهات واتساب', 'subtitle' => 'للتنبيهات المهمة', 'icon' => 'check', 'image' => null],
                                ['title' => 'متوافق مع الفاتورة الإلكترونية المصرية', 'subtitle' => null, 'icon' => 'check', 'image' => null],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Home tech & security section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Home tech & security section not found.'])
            ),
        ]
    )]
    public function homeTechSecurity(): JsonResponse
    {
        $resolved = $this->resolveActiveHomeSection('tech_security');

        if (! $resolved) {
            return $this->notFoundResponse('Home tech & security section not found.');
        }

        return $this->successResponse($this->transformTechSecurity($resolved['section']));
    }

    #[OA\Get(
        path: '/api/advantages/hero',
        summary: 'بيانات قسم البداية في صفحة المميزات (Advantages Hero Section)',
        description: 'Return the active Advantages Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, preview card (caption, footer_text, floating_badges, image), and ticker_items. Returns 404 if the advantages page or hero section is missing or inactive.',
        tags: ['Advantages'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Advantages Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 10,
                            'page_slug' => 'advantages',
                            'section_key' => 'hero',
                            'badge' => '١٢ وحدة متكاملة',
                            'title' => 'كل إمكانيات شغلك... فى منظومة واحدة',
                            'highlighted_text' => 'فى منظومة واحدة',
                            'description' => 'اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين، من خلال منظومة ذكية مترابطة تمنحك تحكماً كاملاً في كل تفاصيل أعمالك.',
                            'image' => 'http://localhost/storage/page-sections/advantages-hero.png',
                            'primary_cta' => [
                                'label' => 'استكشف المميزات',
                                'url' => '/features',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرض توضيحي',
                                'url' => '/contact?type=demo_request',
                            ],
                            'preview' => [
                                'caption' => 'لوحة تحكم صحصح',
                                'footer_text' => 'المبيعات • المخزون • التقارير',
                                'floating_badges' => ['المبيعات', 'المخزون', 'الخزينة'],
                                'image' => null,
                            ],
                            'ticker_items' => [
                                'المستخدمون والصلاحيات',
                                'إدارة المبيعات',
                                'نقطة البيع POS',
                                'CRM العملاء والموردين',
                                'إدارة المخزون',
                                'إدارة المشتريات',
                                'إدارة الموردين',
                                'الحسابات والخزينة',
                                'المحاسبة',
                                'التقارير والتحليلات',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Advantages hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Advantages hero not found.'])
            ),
        ]
    )]
    public function advantagesHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('advantages', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Advantages hero not found.');
        }

        return $this->successResponse($this->transformAdvantagesHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/advantages/units',
        summary: 'مستكشف وحدات صحصح الـ 12 مع الفلترة حسب التصنيف (Advantages Units Explorer)',
        description: 'Return the active Advantages Units Explorer section ("وحدات صحصح") with section metadata, category filter tabs and counts, and the 12 ordered ERP units (filterable via ?category=all|sales-customers|inventory-purchasing|finance-reports|admin-control). Every unit explicitly includes image (full public storage URL when uploaded or null). Returns 404 if the section is inactive/missing or the requested category does not exist.',
        tags: ['Advantages'],
        parameters: [
            new OA\Parameter(
                name: 'category',
                in: 'query',
                required: false,
                description: 'Filter units by category key (defaults to all)',
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['all', 'sales-customers', 'inventory-purchasing', 'finance-reports', 'admin-control'],
                    default: 'all'
                ),
                example: 'sales-customers'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Advantages Units Explorer payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 11,
                            'page_slug' => 'advantages',
                            'section_key' => 'units_explorer',
                            'badge' => 'وحدات صحصح',
                            'title' => 'وحدات صحصح',
                            'subtitle' => 'صحصح بتجمع عمليات شركتك كلها في مكان واحد. اختار قسم أو وحدة وشوف إمكانياتها وشاشتها من جوه النظام.',
                            'active_category' => 'all',
                            'categories' => [
                                ['key' => 'all', 'label' => 'الكل', 'count' => 12],
                                ['key' => 'sales-customers', 'label' => 'المبيعات والعملاء', 'count' => 3],
                                ['key' => 'inventory-purchasing', 'label' => 'المخزون والمشتريات', 'count' => 3],
                                ['key' => 'finance-reports', 'label' => 'المالية والتقارير', 'count' => 3],
                                ['key' => 'admin-control', 'label' => 'الإدارة والتحكم', 'count' => 3],
                            ],
                            'total_units' => 12,
                            'units' => [
                                [
                                    'key' => 'sales-management',
                                    'index' => '01/12',
                                    'title' => 'إدارة المبيعات',
                                    'short_description' => 'من عرض السعر للفاتورة والتحصيل في دورة واحدة مرتبطة بالمخزون والخزينة.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'bullets' => ['عروض أسعار وأوامر بيع', 'فواتير بيع وتحصيل', 'سداد نقدي أو بنكي أو آجل', 'ربط الفواتير بحساب العميل'],
                                    'summary_badge' => 'دورة بيع منظمة ومستحقات عملاء واضحة.',
                                    'category_key' => 'sales-customers',
                                    'category_label' => 'المبيعات والعملاء',
                                    'image' => 'http://localhost/storage/page-sections/sales-management.png',
                                ],
                                [
                                    'key' => 'pos',
                                    'index' => '02/12',
                                    'title' => 'نقطة البيع POS',
                                    'short_description' => 'شاشة كاشير سريعة بتدعم الباركود والورديات.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'bullets' => [],
                                    'summary_badge' => null,
                                    'category_key' => 'sales-customers',
                                    'category_label' => 'المبيعات والعملاء',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'customers-crm',
                                    'index' => '03/12',
                                    'title' => 'العملاء وCRM',
                                    'short_description' => 'ملف موحد يجمع بيانات العميل وسجل تواصله ومعاملاته التجارية.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'bullets' => [],
                                    'summary_badge' => null,
                                    'category_key' => 'sales-customers',
                                    'category_label' => 'المبيعات والعملاء',
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Advantages units explorer or category not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Advantages units explorer not found.'])
            ),
        ]
    )]
    public function advantagesUnits(Request $request): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('advantages', 'units_explorer');

        if (! $resolved) {
            return $this->notFoundResponse('Advantages units explorer not found.');
        }

        $category = $request->string('category')->trim()->toString();
        $activeCategory = $category !== '' ? $category : 'all';

        $modulesBySlug = Module::query()->active()->get()->keyBy('slug');
        $explorer = $this->transformAdvantagesUnits($resolved['page'], $resolved['section'], $modulesBySlug, $activeCategory);

        if ($explorer === null) {
            return $this->notFoundResponse('Advantages unit category not found.');
        }

        return $this->successResponse($explorer);
    }

    #[OA\Get(
        path: '/api/advantages/units/{unitKey}',
        summary: 'جلب تفاصيل وحدة واحدة من مستكشف وحدات صحصح (Single Advantages Unit)',
        description: 'Return a single unit from the Advantages Units Explorer section by unitKey including its resolved image URL, index, short_description, bullets, summary_badge, and category metadata. Returns 404 if units_explorer is inactive or unitKey does not exist.',
        tags: ['Advantages'],
        parameters: [
            new OA\Parameter(
                name: 'unitKey',
                in: 'path',
                required: true,
                description: 'Advantages unit key',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'sales-management',
                        'pos',
                        'customers-crm',
                        'inventory-management',
                        'purchasing-management',
                        'suppliers-management',
                        'accounts-treasury',
                        'accounting',
                        'reports-analytics',
                        'branches-warehouses',
                        'hr',
                        'users-permissions',
                    ]
                ),
                example: 'sales-management'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single Advantages unit payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'sales-management',
                            'index' => '01/12',
                            'title' => 'إدارة المبيعات',
                            'short_description' => 'من عرض السعر للفاتورة والتحصيل في دورة واحدة مرتبطة بالمخزون والخزينة.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [
                                'عروض أسعار وأوامر بيع',
                                'فواتير بيع وتحصيل',
                                'سداد نقدي أو بنكي أو آجل',
                                'ربط الفواتير بحساب العميل',
                            ],
                            'summary_badge' => 'دورة بيع منظمة ومستحقات عملاء واضحة.',
                            'category_key' => 'sales-customers',
                            'category_label' => 'المبيعات والعملاء',
                            'image' => 'http://localhost/storage/page-sections/sales-management.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Advantages units explorer or unit not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Advantages unit not found.'])
            ),
        ]
    )]
    public function advantagesUnit(string $unitKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('advantages', 'units_explorer');

        if (! $resolved) {
            return $this->notFoundResponse('Advantages units explorer not found.');
        }

        $modulesBySlug = Module::query()->active()->get()->keyBy('slug');
        $explorer = $this->transformAdvantagesUnits($resolved['page'], $resolved['section'], $modulesBySlug);
        $unit = collect($explorer['units'] ?? [])->firstWhere('key', $unitKey);

        if (! $unit) {
            return $this->notFoundResponse('Advantages unit not found.');
        }

        return $this->successResponse($unit);
    }

    #[OA\Get(
        path: '/api/advantages/units-linkage',
        summary: 'بيانات قسم ترابط الوحدات في صفحة المميزات (Advantages Units Linkage)',
        description: 'Return the active Advantages Units Linkage section ("ترابط الوحدات") with badge, title, default_step_number ("02"), section image (full public storage URL or null), and the 5 connected steps (01–05) including step "02" ("مخزون") and per-step image URLs. Returns 404 if the advantages page or units_linkage section is missing or inactive.',
        tags: ['Advantages'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Advantages Units Linkage payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 12,
                            'page_slug' => 'advantages',
                            'section_key' => 'units_linkage',
                            'badge' => 'ترابط الوحدات',
                            'title' => 'العملية الواحدة بتتسجل مرة، وأثرها بيظهر في باقي الوحدات. دوس على أي خطوة.',
                            'default_step_number' => '02',
                            'image' => 'http://localhost/storage/page-sections/units-linkage.png',
                            'steps' => [
                                ['step_number' => '01', 'title' => 'بيع', 'description' => 'تسجيل الفاتورة وإتمام عملية البيع.', 'image' => null],
                                ['step_number' => '02', 'title' => 'مخزون', 'description' => 'تحديث رصيد الأصناف بعد إتمام البيع.', 'image' => 'http://localhost/storage/page-sections/linkage-step-02.png'],
                                ['step_number' => '03', 'title' => 'خزينة', 'description' => 'إثبات حركة النقدية والتحصيل في الخزينة.', 'image' => null],
                                ['step_number' => '04', 'title' => 'عميل', 'description' => 'تحديث سجل العميل والمديونيات تلقائياً.', 'image' => null],
                                ['step_number' => '05', 'title' => 'تقارير', 'description' => 'تحديث المؤشرات والتقارير اللحظية للنظام.', 'image' => null],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Advantages units linkage not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Advantages units linkage not found.'])
            ),
        ]
    )]
    public function advantagesUnitsLinkage(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('advantages', 'units_linkage');

        if (! $resolved) {
            return $this->notFoundResponse('Advantages units linkage not found.');
        }

        return $this->successResponse($this->transformAdvantagesUnitsLinkage($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/advantages/general-features',
        summary: 'بيانات قسم المميزات العامة في صفحة المميزات (Advantages General Features)',
        description: 'Return the active Advantages General Features section ("مميزات عامة — إمكانات مشتركة بين كل الوحدات") with badge, subtitle, card_title, card_description, section image (full public storage URL or null), and the 4 shared capabilities items with resolved image URLs. Returns 404 if the advantages page or general_features section is missing or inactive.',
        tags: ['Advantages'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Advantages General Features payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 13,
                            'page_slug' => 'advantages',
                            'section_key' => 'general_features',
                            'badge' => 'مميزات عامة',
                            'subtitle' => 'إمكانات مشتركة في النظام كله، مش مرتبطة بوحدة واحدة.',
                            'card_title' => 'إمكانات مشتركة بين كل الوحدات',
                            'card_description' => 'تختلف التفاصيل المتاحة حسب الإعداد والوحدات المفعلة لحسابك.',
                            'image' => 'http://localhost/storage/page-sections/general-features.png',
                            'items' => [
                                ['title' => 'نظام سحابي', 'description' => null, 'image' => 'http://localhost/storage/page-sections/cloud-feature.png'],
                                ['title' => 'واجهة متوافقة مع الكمبيوتر والموبايل', 'description' => null, 'image' => null],
                                ['title' => 'تنبيهات واتساب', 'description' => null, 'image' => null],
                                ['title' => 'الفاتورة الإلكترونية ضمن وحدة المبيعات', 'description' => null, 'image' => null],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Advantages general features not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Advantages general features not found.'])
            ),
        ]
    )]
    public function advantagesGeneralFeatures(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('advantages', 'general_features');

        if (! $resolved) {
            return $this->notFoundResponse('Advantages general features not found.');
        }

        return $this->successResponse($this->transformAdvantagesGeneralFeatures($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pages/{slug}',
        summary: 'جلب صفحة معينة مع أقسامها النشطة',
        description: 'Fetch an active CMS page by slug (e.g. home, features, solutions, sectors, pricing, tutorials, about, contact) with active ordered sections.',
        tags: ['2. Pages & Sections (الصفحات والأقسام)'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'), example: 'home'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Page found',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 1,
                            'title' => 'الرئيسية',
                            'slug' => 'home',
                            'hero_image' => null,
                            'sections' => [['section_key' => 'why_sa7sa7', 'title' => 'ليه صحصح؟']],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Page not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Page not found.'])
            ),
        ]
    )]
    public function page(string $slug): JsonResponse
    {
        $page = Page::query()
            ->active()
            ->where('slug', $slug)
            ->with(['sections' => fn ($query) => $query->active()->ordered()])
            ->first();

        if (! $page) {
            return $this->notFoundResponse('Page not found.');
        }

        return $this->successResponse($this->transformPage($page));
    }

    #[OA\Get(
        path: '/api/modules',
        summary: 'قائمة وحدات نظام صحصح النشطة',
        description: 'List active ERP modules ordered by sort_order. Optionally filter featured modules.',
        tags: ['3. Modules & Features (صفحة الوحدات والمميزات)'],
        parameters: [
            new OA\Parameter(name: 'featured', in: 'query', required: false, description: 'Filter featured modules (1 or true)', schema: new OA\Schema(type: 'boolean'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Modules list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 1,
                                'code' => 'ACC',
                                'name' => 'المحاسبة العامة',
                                'slug' => 'accounting',
                                'icon' => 'heroicon-o-calculator',
                                'image' => null,
                                'connected_modules' => ['SALES', 'PUR', 'INV'],
                                'is_featured' => true,
                                'sort_order' => 1,
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function modules(Request $request): JsonResponse
    {
        $modules = Module::query()
            ->active()
            ->ordered()
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->get()
            ->map(fn (Module $module): array => $this->transformModule($module));

        return $this->successResponse($modules);
    }

    #[OA\Get(
        path: '/api/modules/{slug}',
        summary: 'تفاصيل وحدة معينة مع المميزات والشروحات المرتبطة',
        description: 'Fetch a single active module by slug along with its active features and tutorials.',
        tags: ['3. Modules & Features (صفحة الوحدات والمميزات)'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'), example: 'accounting'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Module details',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 1,
                            'code' => 'ACC',
                            'name' => 'المحاسبة العامة',
                            'slug' => 'accounting',
                            'features' => [['title' => 'القيود المحاسبية التلقائية', 'slug' => 'auto-journal-entries']],
                            'tutorials' => [['title' => 'إعداد شجرة الحسابات والأرصدة الافتتاحية في 10 دقائق', 'slug' => 'setup-chart-of-accounts']],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Module not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Module not found.'])
            ),
        ]
    )]
    public function module(string $slug): JsonResponse
    {
        $module = Module::query()
            ->active()
            ->where('slug', $slug)
            ->with([
                'features' => fn ($query) => $query->active()->ordered(),
                'tutorials' => fn ($query) => $query->active()->ordered(),
            ])
            ->first();

        if (! $module) {
            return $this->notFoundResponse('Module not found.');
        }

        return $this->successResponse($this->transformModule($module, includeRelations: true));
    }

    #[OA\Get(
        path: '/api/features',
        summary: 'قائمة المميزات النشطة',
        description: 'List active features ordered by sort_order. Supports optional module_slug and featured filters.',
        tags: ['3. Modules & Features (صفحة الوحدات والمميزات)'],
        parameters: [
            new OA\Parameter(name: 'module_slug', in: 'query', required: false, description: 'Filter by module slug', schema: new OA\Schema(type: 'string'), example: 'accounting'),
            new OA\Parameter(name: 'featured', in: 'query', required: false, description: 'Filter featured features (1 or true)', schema: new OA\Schema(type: 'boolean'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Features list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 1,
                                'module_id' => 1,
                                'title' => 'القيود المحاسبية التلقائية',
                                'slug' => 'auto-journal-entries',
                                'is_featured' => true,
                                'module' => ['id' => 1, 'code' => 'ACC', 'name' => 'المحاسبة العامة', 'slug' => 'accounting'],
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function features(Request $request): JsonResponse
    {
        $moduleSlug = $request->input('module_slug') ?? $request->input('module');

        $features = Feature::query()
            ->active()
            ->ordered()
            ->with('module:id,code,name,slug')
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->when(filled($moduleSlug), function ($query) use ($moduleSlug): void {
                $query->whereHas('module', fn ($moduleQuery) => $moduleQuery->where('slug', $moduleSlug));
            })
            ->get()
            ->map(fn (Feature $feature): array => $this->transformFeature($feature));

        return $this->successResponse($features);
    }

    #[OA\Get(
        path: '/api/solutions',
        summary: 'قائمة الحلول ومسارات العمل',
        description: 'List active business solutions with workflow_steps ordered by sort_order.',
        tags: ['4. Solutions Page (صفحة الحلول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Solutions list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 1,
                                'title' => 'أتمتة دورة المبيعات والتحصيل',
                                'slug' => 'order-to-cash-automation',
                                'workflow_steps' => [
                                    ['title' => 'تسجيل العميل وعرض السعر', 'module' => 'CRM', 'description' => 'متابعة فرصة البيع.'],
                                ],
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function solutions(): JsonResponse
    {
        $solutions = Solution::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Solution $solution): array => $this->transformSolution($solution));

        return $this->successResponse($solutions);
    }

    #[OA\Get(
        path: '/api/solutions/hero',
        summary: 'بيانات قسم البداية في صفحة الحلول (Solutions Hero Section)',
        description: 'Return the active Solutions Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, and preview card (caption, footer_text, image). Returns 404 if the solutions page or hero section is missing or inactive.',
        tags: ['4. Solutions Page (صفحة الحلول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Solutions Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 14,
                            'page_slug' => 'solutions',
                            'section_key' => 'hero',
                            'badge' => 'حلول ذكية لمختلف الأنشطة التجارية',
                            'title' => 'مهما كان نشاطك... صحصح فاهم شغلك',
                            'highlighted_text' => 'صحصح فاهم شغلك',
                            'description' => 'كل نشاط تجاري له تحدياته وطريقة إدارته، وصحصح بيقدم لك الحلول اللي تساعدك تدير تفاصيل شغلك، وتتابع عملياتك، وتتحكم في كل حاجة من مكان واحد.',
                            'image' => 'http://localhost/storage/page-sections/solutions-hero.png',
                            'primary_cta' => [
                                'label' => 'اكتشف الحل المناسب لنشاطك',
                                'url' => '#solutions-list',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرضاً توضيحياً',
                                'url' => '/contact?type=demo_request',
                            ],
                            'preview' => [
                                'caption' => 'لوحة تحكم صحصح',
                                'footer_text' => 'المبيعات • المخزون • التقارير',
                                'image' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Solutions hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Solutions hero not found.'])
            ),
        ]
    )]
    public function solutionsHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('solutions', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Solutions hero not found.');
        }

        return $this->successResponse($this->transformSolutionsHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/solutions/by-activity',
        summary: 'بيانات قسم الحلول حسب النشاط (Solutions by Activity)',
        description: 'Return the active Solutions by Activity section ("حلول حسب نشاطك") with badge, title, subtitle, and the 8 ordered business activities including challenges, how_sa7sa7_helps, related_modules, preview_caption, and resolved image URLs (excluding logo fields). Returns 404 if the solutions page or by_activity section is missing or inactive.',
        tags: ['4. Solutions Page (صفحة الحلول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Solutions by Activity payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 15,
                            'page_slug' => 'solutions',
                            'section_key' => 'by_activity',
                            'badge' => 'حلول حسب نشاطك',
                            'title' => 'حلول حسب نشاطك',
                            'subtitle' => 'كل نشاط له طريقته. اختار نشاطك وشوف التحديات الشائعة فيه، والوحدات اللي بتساعدك تنظم شغلك.',
                            'image' => null,
                            'activities' => [
                                [
                                    'key' => 'clothing-fashion',
                                    'slug' => 'clothing-fashion',
                                    'title' => 'محلات الملابس والأزياء',
                                    'short_description' => 'تنظيم بيع الملابس ومتابعة الأصناف عبر الفروع.',
                                    'challenges' => ['متابعة رصيد كل صنف', 'تشتت المبيعات بين الفروع', 'صعوبة معرفة المنتجات الأكثر مبيعاً'],
                                    'how_sa7sa7_helps' => ['تنظيم المنتجات ضمن بيانات الأصناف', 'متابعة أرصدة المخزون وحركة الفروع', 'مراجعة تقارير المبيعات والمخزون'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'الفروع', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                                ],
                                [
                                    'key' => 'supermarket-grocery',
                                    'slug' => 'supermarket-grocery',
                                    'title' => 'السوبر ماركت والبقالة',
                                    'short_description' => 'إدارة البيع السريع والأصناف وحركة المخزون.',
                                    'challenges' => ['كثرة المنتجات وتعدد الأصناف', 'الحاجة لسرعة تسجيل البيع', 'متابعة نواقص المخزون والجرد'],
                                    'how_sa7sa7_helps' => ['استخدام نقطة البيع والباركود في تسجيل البيع', 'متابعة أرصدة الأصناف وحركاتها', 'مراجعة تقارير المبيعات والمخزون'],
                                    'related_modules' => ['نقطة البيع POS', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'restaurants-cafes',
                                    'slug' => 'restaurants-cafes',
                                    'title' => 'المطاعم والكافيهات',
                                    'short_description' => 'متابعة عمليات البيع والخزينة والمخزون من مكان واحد.',
                                    'challenges' => ['تعدد عمليات البيع وطرق السداد', 'متابعة الإيرادات والمصروفات', 'الحاجة لمراجعة أداء النشاط'],
                                    'how_sa7sa7_helps' => ['تسجيل عمليات البيع عبر نقطة البيع', 'متابعة حركات الخزينة والمصروفات', 'استخدام تقارير المبيعات والأداء'],
                                    'related_modules' => ['نقطة البيع POS', 'المبيعات', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'electronics-mobiles',
                                    'slug' => 'electronics-mobiles',
                                    'title' => 'الإلكترونيات والموبايلات',
                                    'short_description' => 'تنظيم مبيعات المنتجات ومتابعة المخزون والعملاء.',
                                    'challenges' => ['تعدد المنتجات والموديلات', 'متابعة الأرصدة المتاحة', 'تنظيم الفواتير وحسابات العملاء'],
                                    'how_sa7sa7_helps' => ['إدارة الأصناف ضمن المخزون', 'تسجيل المبيعات والفواتير', 'متابعة بيانات العملاء وتقارير البيع'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'العملاء', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'pharmacies',
                                    'slug' => 'pharmacies',
                                    'title' => 'الصيدليات',
                                    'short_description' => 'إدارة عمليات البيع والأصناف والمخزون في منظومة واحدة.',
                                    'challenges' => ['تعدد الأصناف والمنتجات', 'متابعة أرصدة المخزون', 'تنظيم عمليات البيع ومراجعتها'],
                                    'how_sa7sa7_helps' => ['تنظيم الأصناف في المخزون', 'تسجيل عمليات البيع', 'مراجعة تقارير المبيعات والأرصدة'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'distribution-trade',
                                    'slug' => 'distribution-trade',
                                    'title' => 'شركات التوزيع والتجارة',
                                    'short_description' => 'متابعة العملاء والمبيعات والمخزون والفروع والحسابات.',
                                    'challenges' => ['تعدد العملاء والعمليات', 'تتبع المخزون بين المواقع', 'متابعة الفروع والحسابات'],
                                    'how_sa7sa7_helps' => ['إدارة ملفات العملاء والموردين', 'متابعة المخزون والفروع', 'مراجعة التقارير والحركات المالية'],
                                    'related_modules' => ['المبيعات', 'المشتريات', 'العملاء والموردين', 'المخزون', 'الفروع', 'الحسابات', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'household-items',
                                    'slug' => 'household-items',
                                    'title' => 'الأدوات المنزلية',
                                    'short_description' => 'تنظيم الأصناف والمبيعات وحركة المخزون بين الفروع.',
                                    'challenges' => ['تعدد الأصناف والكميات', 'متابعة البيع والمخزون', 'حركة المنتجات بين الفروع'],
                                    'how_sa7sa7_helps' => ['تنظيم الأصناف ومتابعة الأرصدة', 'تسجيل البيع عبر المبيعات أو POS', 'متابعة التحويلات والتقارير'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'الفروع', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'multi-branch-activities',
                                    'slug' => 'multi-branch-activities',
                                    'title' => 'أنشطة متعددة الفروع',
                                    'short_description' => 'متابعة الفروع والمخازن والمستخدمين من وحدات النظام.',
                                    'challenges' => ['صعوبة متابعة كل فرع', 'تشتت بيانات العمليات', 'اختلاف صلاحيات الموظفين'],
                                    'how_sa7sa7_helps' => ['متابعة الفروع من إدارة مركزية', 'حركة مخزون وتحويلات بين الفروع', 'تنظيم صلاحيات المستخدمين ومراجعة التقارير'],
                                    'related_modules' => ['الفروع', 'المخزون', 'المستخدمون والصلاحيات', 'التقارير'],
                                    'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Solutions by activity not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Solutions by activity not found.'])
            ),
        ]
    )]
    public function solutionsByActivity(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('solutions', 'by_activity');

        if (! $resolved) {
            return $this->notFoundResponse('Solutions by activity not found.');
        }

        return $this->successResponse($this->transformSolutionsByActivity($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/solutions/by-activity/{activityKey}',
        summary: 'جلب تفاصيل حل نشاط واحد من قسم الحلول حسب النشاط (Single Solution Activity)',
        description: 'Return a single business activity solution by activityKey (clothing-fashion, supermarket-grocery, restaurants-cafes, electronics-mobiles, pharmacies, distribution-trade, household-items, multi-branch-activities) including challenges, how_sa7sa7_helps, related_modules, preview_caption, and resolved image URL (excluding logo fields). Returns 404 if by_activity is inactive or activityKey does not exist.',
        tags: ['4. Solutions Page (صفحة الحلول)'],
        parameters: [
            new OA\Parameter(
                name: 'activityKey',
                in: 'path',
                required: true,
                description: 'Activity key / slug',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'clothing-fashion',
                        'supermarket-grocery',
                        'restaurants-cafes',
                        'electronics-mobiles',
                        'pharmacies',
                        'distribution-trade',
                        'household-items',
                        'multi-branch-activities',
                    ]
                ),
                example: 'clothing-fashion'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single solution activity payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'محلات الملابس والأزياء',
                            'short_description' => 'تنظيم بيع الملابس ومتابعة الأصناف عبر الفروع.',
                            'challenges' => ['متابعة رصيد كل صنف', 'تشتت المبيعات بين الفروع', 'صعوبة معرفة المنتجات الأكثر مبيعاً'],
                            'how_sa7sa7_helps' => ['تنظيم المنتجات ضمن بيانات الأصناف', 'متابعة أرصدة المخزون وحركة الفروع', 'مراجعة تقارير المبيعات والمخزون'],
                            'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'الفروع', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Solutions by activity section or activity not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Solution activity not found.'])
            ),
        ]
    )]
    public function solutionsByActivityItem(string $activityKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('solutions', 'by_activity');

        if (! $resolved) {
            return $this->notFoundResponse('Solutions by activity not found.');
        }

        $sectionData = $this->transformSolutionsByActivity($resolved['page'], $resolved['section']);
        $activity = collect($sectionData['activities'])->first(
            fn (array $item): bool => $item['slug'] === $activityKey || $item['key'] === $activityKey
        );

        if (! $activity) {
            return $this->notFoundResponse('Solution activity not found.');
        }

        return $this->successResponse($activity);
    }

    #[OA\Get(
        path: '/api/solutions/cta',
        summary: 'بيانات قسم دعوة الإجراء في صفحة الحلول (Solutions CTA Section)',
        description: 'Return the active Solutions CTA section ("جاهز تنقل إدارة شغلك لمستوى جديد؟") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the solutions page or cta section is missing or inactive.',
        tags: ['4. Solutions Page (صفحة الحلول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Solutions CTA payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 16,
                            'page_slug' => 'solutions',
                            'section_key' => 'cta',
                            'title' => 'جاهز تنقل إدارة شغلك لمستوى جديد؟',
                            'description' => 'ابدأ مع صحصح واكتشف إزاي منظومة واحدة تقدر تساعدك تتحكم في تفاصيل نشاطك.',
                            'primary_cta' => [
                                'label' => 'جرّب صحصح',
                                'url' => '/register',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرضاً توضيحياً',
                                'url' => '/contact?type=demo_request',
                            ],
                            'image' => 'http://localhost/storage/page-sections/solutions-cta.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Solutions CTA not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Solutions CTA not found.'])
            ),
        ]
    )]
    public function solutionsCta(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('solutions', 'cta');

        if (! $resolved) {
            return $this->notFoundResponse('Solutions CTA not found.');
        }

        return $this->successResponse($this->transformPageCta($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/sectors',
        summary: 'قائمة القطاعات المخدومة',
        description: 'List active business sectors ordered by sort_order.',
        tags: ['5. Sectors Page (صفحة القطاعات)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sectors list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 1,
                                'name' => 'تجارة التجزئة والسوبر ماركت',
                                'slug' => 'retail-supermarkets',
                                'highlights' => ['كاشير سريع بالباركود', 'تتبع تواريخ الصلاحية'],
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function sectors(): JsonResponse
    {
        $sectors = Sector::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Sector $sector): array => $this->transformSector($sector));

        return $this->successResponse($sectors);
    }

    #[OA\Get(
        path: '/api/sectors/hero',
        summary: 'بيانات قسم البداية في صفحة القطاعات (Sectors Hero Section)',
        description: 'Return the active Sectors Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, and preview image. Returns 404 if the sectors page or hero section is missing or inactive.',
        tags: ['Sectors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sectors Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 17,
                            'page_slug' => 'sectors',
                            'section_key' => 'hero',
                            'badge' => 'حلول متكاملة لمختلف القطاعات',
                            'title' => 'من تجارة التجزئة للخدمات... صحصح معاك في كل خطوة',
                            'highlighted_text' => 'صحصح معاك في كل خطوة',
                            'description' => 'مهما كان مجال شغلك، صحصح بيوفر لك منظومة ذكية تساعدك تنظم عملياتك، وتتابع أداء نشاطك، وتدير تفاصيل شغلك من مكان واحد.',
                            'image' => 'http://localhost/storage/page-sections/sectors-hero.png',
                            'primary_cta' => [
                                'label' => 'اكتشف القطاعات',
                                'url' => '#sectors-list',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرضاً توضيحياً',
                                'url' => '/contact?type=demo_request',
                            ],
                            'preview' => [
                                'image' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sectors hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sectors hero not found.'])
            ),
        ]
    )]
    public function sectorsHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors hero not found.');
        }

        return $this->successResponse($this->transformSectorsHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/sectors/served',
        summary: 'بيانات قسم القطاعات التي نخدمها (Sectors Served Grid)',
        description: 'Return the active Sectors Served section ("القطاعات التي نخدمها") including badge, title, subtitle, section image, and all 10 served sector cards with resolved image URLs (full public storage URL when uploaded or null). Returns 404 if the sectors page or served_sectors section is missing or inactive.',
        tags: ['Sectors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sectors served grid payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 18,
                            'page_slug' => 'sectors',
                            'section_key' => 'served_sectors',
                            'badge' => 'القطاعات التي نخدمها',
                            'title' => 'القطاعات التي نخدمها',
                            'subtitle' => 'كل قطاع له طبيعة مختلفة. لكن الإدارة الناجحة محتاجة رؤية واضحة وتحكم في كل التفاصيل. صحصح بيساعدك تدير نشاطك من خلال أدوات متكاملة.',
                            'image' => null,
                            'sectors' => [
                                [
                                    'key' => 'clothing-fashion',
                                    'slug' => 'clothing-fashion',
                                    'title' => 'الملابس والأزياء',
                                    'short_description' => 'مبيعات المنتجات ومتابعة المخزون عبر الفروع.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/clothing-fashion',
                                    'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                                ],
                                [
                                    'key' => 'supermarket-food-retail',
                                    'slug' => 'supermarket-food-retail',
                                    'title' => 'السوبر ماركت والتجزئة الغذائية',
                                    'short_description' => 'نقطة بيع سريعة ومتابعة للأصناف والأرصدة.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/supermarket-food-retail',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'restaurants-cafes',
                                    'slug' => 'restaurants-cafes',
                                    'title' => 'المطاعم والكافيهات',
                                    'short_description' => 'البيع والخزينة وتقارير الأداء.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/restaurants-cafes',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'electronics-tech',
                                    'slug' => 'electronics-tech',
                                    'title' => 'الإلكترونيات والتكنولوجيا',
                                    'short_description' => 'أصناف وفواتير وحسابات العملاء.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/electronics-tech',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'trade-distribution',
                                    'slug' => 'trade-distribution',
                                    'title' => 'التجارة والتوزيع',
                                    'short_description' => 'عملاء ومخزون وفروع وحسابات.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/trade-distribution',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'home-appliances-furnishings',
                                    'slug' => 'home-appliances-furnishings',
                                    'title' => 'الأدوات المنزلية والمفروشات',
                                    'short_description' => 'أصناف ومبيعات وحركة مخزون.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/home-appliances-furnishings',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'pharmacies-medical',
                                    'slug' => 'pharmacies-medical',
                                    'title' => 'الصيدليات والمستلزمات الطبية',
                                    'short_description' => 'الأصناف والبيع ومتابعة المخزون.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/pharmacies-medical',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'beauty-personal-care',
                                    'slug' => 'beauty-personal-care',
                                    'title' => 'التجميل والعناية الشخصية',
                                    'short_description' => 'منتجات ومبيعات ومخزون.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/beauty-personal-care',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'auto-parts',
                                    'slug' => 'auto-parts',
                                    'title' => 'قطع غيار السيارات',
                                    'short_description' => 'أصناف ومخزون وعمليات بيع.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/auto-parts',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'multi-branch-companies',
                                    'slug' => 'multi-branch-companies',
                                    'title' => 'الشركات والأنشطة متعددة الفروع',
                                    'short_description' => 'إدارة مركزية وصلاحيات وحركة مخزون.',
                                    'cta_label' => 'اكتشف التفاصيل',
                                    'cta_url' => '/sectors/multi-branch-companies',
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sectors served section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sectors served section not found.'])
            ),
        ]
    )]
    public function sectorsServed(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'served_sectors');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors served section not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');

        return $this->successResponse($this->transformSectorsServed($resolved['page'], $resolved['section'], $sectorsBySlug));
    }

    #[OA\Get(
        path: '/api/sectors/served/{sectorKey}',
        summary: 'تفاصيل قطاع واحد من قسم القطاعات التي نخدمها (Single Served Sector)',
        description: 'Return a single served sector card matching {sectorKey} (key or slug) with resolved image URL (full public storage URL when uploaded or null). Returns 404 when the sectors page, served_sectors section, or matching sector key is missing or inactive.',
        tags: ['Sectors'],
        parameters: [
            new OA\Parameter(
                name: 'sectorKey',
                in: 'path',
                required: true,
                description: 'Sector key or slug (e.g. clothing-fashion, supermarket-food-retail, restaurants-cafes, electronics-tech, trade-distribution, home-appliances-furnishings, pharmacies-medical, beauty-personal-care, auto-parts, multi-branch-companies)',
                schema: new OA\Schema(type: 'string', example: 'clothing-fashion')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single served sector payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'الملابس والأزياء',
                            'short_description' => 'مبيعات المنتجات ومتابعة المخزون عبر الفروع.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'cta_url' => '/sectors/clothing-fashion',
                            'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Served sector not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sector item not found.'])
            ),
        ]
    )]
    public function sectorsServedItem(string $sectorKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'served_sectors');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors served section not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');
        $sectionData = $this->transformSectorsServed($resolved['page'], $resolved['section'], $sectorsBySlug);
        $sector = $this->findSectorCollectionItem($sectionData['sectors'], $sectorKey);

        if (! $sector) {
            return $this->notFoundResponse('Sector item not found.');
        }

        return $this->successResponse($sector);
    }

    #[OA\Get(
        path: '/api/sectors/details',
        summary: 'بيانات قسم تفاصيل القطاع (Sectors Details Section)',
        description: 'Return the active Sectors Details section ("تفاصيل القطاع") including badge, title, subtitle, cta, section image, and all 10 sectors with beneficiaries, common_challenges, related_modules, modules_note, and resolved image URLs (full public storage URL when uploaded or null). Returns 404 if the sectors page or sector_details section is missing or inactive.',
        tags: ['Sectors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sectors details payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 19,
                            'page_slug' => 'sectors',
                            'section_key' => 'sector_details',
                            'badge' => 'تفاصيل القطاع',
                            'title' => 'تفاصيل القطاع',
                            'subtitle' => 'اختار قطاعك وشوف التحديات الشائعة والوحدات المرتبطة به. تفاصيل التهيئة تختلف بحسب احتياج النشاط.',
                            'cta' => [
                                'label' => 'اكتشف الحلول المناسبة',
                                'url' => '/solutions',
                            ],
                            'image' => null,
                            'sectors' => [
                                [
                                    'key' => 'clothing-fashion',
                                    'slug' => 'clothing-fashion',
                                    'title' => 'الملابس والأزياء',
                                    'description' => 'متاجر الأزياء بتتعامل مع أصناف كتير وحركة بيع يومية. صحصح بيساعدك تسجل المبيعات وتتابع أرصدة المنتجات وتراجع الأداء من تقارير واضحة.',
                                    'beneficiaries' => ['متاجر الملابس', 'متاجر الأحذية', 'الحقائب والإكسسوارات', 'محلات الأزياء', 'متاجر متعددة الفروع'],
                                    'common_challenges' => ['متابعة رصيد كل صنف', 'تشتت المبيعات بين الفروع', 'معرفة الأصناف الأكثر مبيعاً'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'الفروع', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                                ],
                                [
                                    'key' => 'supermarket-food-retail',
                                    'slug' => 'supermarket-food-retail',
                                    'title' => 'السوبر ماركت والتجزئة الغذائية',
                                    'description' => 'الأنشطة اللي فيها أصناف كثيرة محتاجة سرعة في البيع ومتابعة دقيقة للمخزون. صحصح بيجمع نقطة البيع والمخزون والتقارير في مكان واحد.',
                                    'beneficiaries' => ['السوبر ماركت', 'الميني ماركت', 'محلات البقالة', 'المنتجات الغذائية', 'التجزئة الصغيرة والمتوسطة'],
                                    'common_challenges' => ['كثرة الأصناف وتعددها', 'سرعة تسجيل البيع', 'متابعة النواقص والجرد'],
                                    'related_modules' => ['نقطة البيع', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'restaurants-cafes',
                                    'slug' => 'restaurants-cafes',
                                    'title' => 'المطاعم والكافيهات',
                                    'description' => 'تابع عمليات البيع وحركة الخزينة والمخزون وراجع أداء نشاطك من التقارير.',
                                    'beneficiaries' => ['المطاعم', 'الكافيهات', 'محلات الحلويات', 'المخابز', 'الوجبات السريعة'],
                                    'common_challenges' => ['تعدد عمليات البيع وطرق السداد', 'متابعة الإيرادات والمصروفات', 'مراجعة أداء النشاط'],
                                    'related_modules' => ['نقطة البيع', 'المبيعات', 'الحسابات والخزينة', 'المخزون', 'التقارير'],
                                    'modules_note' => 'الوحدات المعروضة هي وحدات البيع والخزينة والمخزون والتقارير.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'electronics-tech',
                                    'slug' => 'electronics-tech',
                                    'title' => 'الإلكترونيات والتكنولوجيا',
                                    'description' => 'تنظيم المنتجات ومتابعة المخزون وإدارة عمليات البيع في متاجر الأجهزة والتكنولوجيا، مع حساب واضح لكل عميل.',
                                    'beneficiaries' => ['محلات الموبايلات', 'متاجر الكمبيوتر', 'محلات الإلكترونيات', 'الأجهزة الكهربائية', 'الإكسسوارات التقنية'],
                                    'common_challenges' => ['تعدد المنتجات والموديلات', 'متابعة الأرصدة المتاحة', 'تنظيم الفواتير وحسابات العملاء'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'العملاء', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'trade-distribution',
                                    'slug' => 'trade-distribution',
                                    'title' => 'التجارة والتوزيع',
                                    'description' => 'متابعة حركة البيع والمخزون والعملاء وتنظيم العمليات التجارية بصورة أكثر وضوحاً.',
                                    'beneficiaries' => ['شركات التجارة', 'شركات التوزيع', 'تجار الجملة', 'تجار التجزئة', 'شركات متعددة الفروع'],
                                    'common_challenges' => ['تعدد العملاء والعمليات', 'تتبع المخزون بين المواقع', 'متابعة الفروع والحسابات'],
                                    'related_modules' => ['المبيعات', 'العملاء والموردين', 'المخزون', 'الفروع', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'home-appliances-furnishings',
                                    'slug' => 'home-appliances-furnishings',
                                    'title' => 'الأدوات المنزلية والمفروشات',
                                    'description' => 'نظّم أصنافك وسجّل المبيعات وتابع حركة المخزون في متاجر مستلزمات المنزل.',
                                    'beneficiaries' => ['الأدوات المنزلية', 'المفروشات', 'محلات الأثاث', 'متاجر الديكور', 'مستلزمات المنزل'],
                                    'common_challenges' => ['تعدد الأصناف والكميات', 'متابعة البيع والمخزون', 'حركة المنتجات بين الفروع'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'الفروع', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'pharmacies-medical',
                                    'slug' => 'pharmacies-medical',
                                    'title' => 'الصيدليات والمستلزمات الطبية',
                                    'description' => 'تنظيم الأصناف ومتابعة المبيعات والمخزون في الأنشطة اللي بتعتمد على تعدد المنتجات.',
                                    'beneficiaries' => ['الصيدليات', 'المستلزمات الطبية', 'المنتجات الصحية'],
                                    'common_challenges' => ['تعدد الأصناف والمنتجات', 'متابعة أرصدة المخزون', 'تنظيم عمليات البيع ومراجعتها'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'التقارير'],
                                    'modules_note' => 'الوحدات المعروضة عامة لتنظيم الأصناف والبيع والمخزون.',
                                    'image' => null,
                                ],
                                [
                                    'key' => 'beauty-personal-care',
                                    'slug' => 'beauty-personal-care',
                                    'title' => 'التجميل والعناية الشخصية',
                                    'description' => 'إدارة متاجر مستحضرات التجميل ومتابعة المنتجات والمبيعات والمخزون.',
                                    'beneficiaries' => ['مستحضرات التجميل', 'متاجر العطور', 'العناية بالبشرة', 'العناية بالشعر', 'العناية الشخصية'],
                                    'common_challenges' => ['تعدد الماركات والأصناف', 'متابعة الأرصدة', 'مراجعة المبيعات'],
                                    'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'auto-parts',
                                    'slug' => 'auto-parts',
                                    'title' => 'قطع غيار السيارات',
                                    'description' => 'تنظيم الأصناف ومتابعة المخزون وعمليات البيع في متاجر قطع الغيار.',
                                    'beneficiaries' => ['محلات قطع الغيار', 'إكسسوارات السيارات', 'مستلزمات السيارات'],
                                    'common_challenges' => ['كثرة الأصناف الصغيرة', 'متابعة الأرصدة', 'تنظيم البيع والفواتير'],
                                    'related_modules' => ['المبيعات', 'المخزون', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'multi-branch-companies',
                                    'slug' => 'multi-branch-companies',
                                    'title' => 'الشركات والأنشطة متعددة الفروع',
                                    'description' => 'إدارة العمليات ومتابعة الفروع والمخزون والصلاحيات من خلال منظومة موحدة.',
                                    'beneficiaries' => ['سلاسل المتاجر', 'الشركات التجارية', 'المؤسسات متعددة الفروع', 'مجموعات المتاجر', 'أنشطة تحتاج إدارة مركزية'],
                                    'common_challenges' => ['صعوبة متابعة كل فرع', 'تشتت بيانات العمليات', 'اختلاف صلاحيات الموظفين'],
                                    'related_modules' => ['الفروع', 'المخزون', 'المستخدمون والصلاحيات', 'التقارير'],
                                    'modules_note' => null,
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sectors details section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sectors details section not found.'])
            ),
        ]
    )]
    public function sectorsDetails(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'sector_details');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors details section not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');

        return $this->successResponse($this->transformSectorsDetails($resolved['page'], $resolved['section'], $sectorsBySlug));
    }

    #[OA\Get(
        path: '/api/sectors/details/{sectorKey}',
        summary: 'تفاصيل قطاع محدد (Single Sector Details)',
        description: 'Return full sector details (beneficiaries, common_challenges, related_modules, modules_note, and resolved image URL) matching {sectorKey} (key or slug). Returns 404 when the sectors page, sector_details section, or matching sector key is missing or inactive.',
        tags: ['Sectors'],
        parameters: [
            new OA\Parameter(
                name: 'sectorKey',
                in: 'path',
                required: true,
                description: 'Sector key or slug (e.g. clothing-fashion, supermarket-food-retail, restaurants-cafes, electronics-tech, trade-distribution, home-appliances-furnishings, pharmacies-medical, beauty-personal-care, auto-parts, multi-branch-companies)',
                schema: new OA\Schema(type: 'string', example: 'clothing-fashion')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single sector details payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'الملابس والأزياء',
                            'description' => 'متاجر الأزياء بتتعامل مع أصناف كتير وحركة بيع يومية. صحصح بيساعدك تسجل المبيعات وتتابع أرصدة المنتجات وتراجع الأداء من تقارير واضحة.',
                            'beneficiaries' => ['متاجر الملابس', 'متاجر الأحذية', 'الحقائب والإكسسوارات', 'محلات الأزياء', 'متاجر متعددة الفروع'],
                            'common_challenges' => ['متابعة رصيد كل صنف', 'تشتت المبيعات بين الفروع', 'معرفة الأصناف الأكثر مبيعاً'],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'الفروع', 'التقارير'],
                            'modules_note' => null,
                            'image' => 'http://localhost/storage/page-sections/clothing-fashion.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sector details item not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sector details item not found.'])
            ),
        ]
    )]
    public function sectorsDetailsItem(string $sectorKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'sector_details');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors details section not found.');
        }

        $sectorsBySlug = Sector::query()->active()->get()->keyBy('slug');
        $sectionData = $this->transformSectorsDetails($resolved['page'], $resolved['section'], $sectorsBySlug);
        $sector = $this->findSectorCollectionItem($sectionData['sectors'], $sectorKey);

        if (! $sector) {
            return $this->notFoundResponse('Sector details item not found.');
        }

        return $this->successResponse($sector);
    }

    #[OA\Get(
        path: '/api/sectors/cta',
        summary: 'بيانات قسم دعوة الإجراء في صفحة القطاعات (Sectors CTA Section)',
        description: 'Return the active Sectors CTA section ("قطاعك يستحق إدارة أذكى") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the sectors page or cta section is missing or inactive.',
        tags: ['Sectors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sectors CTA payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 20,
                            'page_slug' => 'sectors',
                            'section_key' => 'cta',
                            'title' => 'قطاعك يستحق إدارة أذكى',
                            'description' => 'اكتشف كيف يساعدك صحصح في تنظيم نشاطك ومتابعة تفاصيل شغلك من مكان واحد.',
                            'primary_cta' => [
                                'label' => 'اكتشف صحصح',
                                'url' => '/features',
                            ],
                            'secondary_cta' => [
                                'label' => 'احجز عرضاً توضيحياً',
                                'url' => '/contact?type=demo_request',
                            ],
                            'image' => null,
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Sectors CTA not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Sectors CTA not found.'])
            ),
        ]
    )]
    public function sectorsCta(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('sectors', 'cta');

        if (! $resolved) {
            return $this->notFoundResponse('Sectors CTA not found.');
        }

        return $this->successResponse($this->transformPageCta($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing/hero',
        summary: 'بيانات قسم البداية في صفحة الأسعار (Pricing Hero Section)',
        description: 'Return the active Pricing Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, preview image, and floating_plans cards. Returns 404 if the pricing page or hero section is missing or inactive.',
        tags: ['Pricing'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 21,
                            'page_slug' => 'pricing',
                            'section_key' => 'hero',
                            'badge' => 'باقات مرنة تناسب أعمالك',
                            'title' => 'اختار الباقة اللى تكبر بيها شغلك',
                            'highlighted_text' => 'اللى تكبر بيها',
                            'description' => 'ابدأ رحلتك مع صحصح، واختار الاشتراك المناسب لطبيعة نشاطك واحتياجاتك. كل أدوات الإدارة اللي محتاجها في منظومة واحدة.',
                            'image' => 'http://localhost/storage/page-sections/pricing-hero.png',
                            'primary_cta' => [
                                'label' => 'قارن الباقات',
                                'url' => '#plans-comparison',
                            ],
                            'secondary_cta' => [
                                'label' => 'تواصل مع فريق المبيعات',
                                'url' => '/contact?type=sales_inquiry',
                            ],
                            'preview' => [
                                'image' => null,
                            ],
                            'floating_plans' => [
                                [
                                    'key' => 'starter',
                                    'title' => 'الباقة الأولى',
                                    'subtitle' => 'بداية منظمة',
                                ],
                                [
                                    'key' => 'advanced',
                                    'title' => 'الباقة المتقدمة',
                                    'subtitle' => 'إمكانات أوسع',
                                ],
                                [
                                    'key' => 'enterprise',
                                    'title' => 'باقة المؤسسات',
                                    'subtitle' => 'تحكم أكبر',
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing hero not found.'])
            ),
        ]
    )]
    public function pricingHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing hero not found.');
        }

        return $this->successResponse($this->transformPricingHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing/plans',
        summary: 'بيانات قسم الباقات في صفحة الأسعار (Pricing Plans Section)',
        description: 'Return the active Pricing Plans section ("الباقات") including badge, title, subtitle, disclaimer, section image, and all 4 plan cards (starter, advanced, business, enterprise) with price_label, price_number, price_subtitle, currency, billing_cycle, features, cta, and resolved image URLs. Returns 404 if the pricing page or plans section is missing or inactive.',
        tags: ['Pricing'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing plans section payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 22,
                            'page_slug' => 'pricing',
                            'section_key' => 'plans',
                            'badge' => 'الباقات',
                            'title' => 'الباقات',
                            'subtitle' => 'قارن بين الباقات واختار اللي تناسب نشاطك. أي تفاصيل مش متاحة هنا بيوضحها فريق المبيعات في العرض التوضيحي.',
                            'disclaimer' => 'توزيع الوحدات على الباقات نموذج مبدئي، وبعد ما يتأكد مع فريق المبيعات التفاصيل، تفاصيل الاشتراك بتوضحها فريق المبيعات في العرض التوضيحي عشان تقدر تنسب لنشاطك.',
                            'image' => null,
                            'plans' => [
                                [
                                    'key' => 'starter',
                                    'title' => 'الباقة الأولى',
                                    'short_description' => 'بداية منظمة لإدارة نشاطك التجاري.',
                                    'price_label' => 'السعر عند الطلب',
                                    'price_number' => null,
                                    'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                                    'currency' => 'EGP',
                                    'billing_cycle' => 'custom',
                                    'features' => ['المبيعات ونقطة البيع', 'إدارة المخزون', 'إدارة العملاء', 'الحسابات والخزينة', 'تقارير أساسية'],
                                    'cta' => [
                                        'label' => 'اطلب تفاصيل الباقة',
                                        'url' => '/contact?type=plan_inquiry&plan=starter',
                                    ],
                                    'image' => 'http://localhost/storage/page-sections/plan-starter.png',
                                ],
                                [
                                    'key' => 'advanced',
                                    'title' => 'الباقة المتقدمة',
                                    'short_description' => 'إمكانات أوسع لإدارة ومتابعة أعمالك.',
                                    'price_label' => 'السعر عند الطلب',
                                    'price_number' => null,
                                    'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                                    'currency' => 'EGP',
                                    'billing_cycle' => 'custom',
                                    'features' => ['كل مميزات الباقة الأولى', 'إدارة المشتريات والموردين', 'CRM وملف العميل', 'تقارير ومؤشرات متقدمة'],
                                    'cta' => [
                                        'label' => 'اطلب تفاصيل الباقة',
                                        'url' => '/contact?type=plan_inquiry&plan=advanced',
                                    ],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'business',
                                    'title' => 'باقة الأعمال',
                                    'short_description' => 'تحكم أكبر في العمليات والفرق والفروع.',
                                    'price_label' => 'السعر عند الطلب',
                                    'price_number' => null,
                                    'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                                    'currency' => 'EGP',
                                    'billing_cycle' => 'custom',
                                    'features' => ['كل مميزات الباقة المتقدمة', 'المحاسبة والقوائم المالية', 'الفروع والمخازن وتحويلات البضائع', 'الموارد البشرية'],
                                    'cta' => [
                                        'label' => 'اطلب تفاصيل الباقة',
                                        'url' => '/contact?type=plan_inquiry&plan=business',
                                    ],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'enterprise',
                                    'title' => 'باقة المؤسسات',
                                    'short_description' => 'حلول مرنة للمؤسسات والأنشطة الكبيرة.',
                                    'price_label' => 'السعر عند الطلب',
                                    'price_number' => null,
                                    'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                                    'currency' => 'EGP',
                                    'billing_cycle' => 'custom',
                                    'features' => ['كل مميزات باقة الأعمال', 'صلاحيات متقدمة وسجل مراقبة', 'حلول مرنة حسب حجم المؤسسة'],
                                    'cta' => [
                                        'label' => 'تواصل مع المبيعات',
                                        'url' => '/contact?type=sales_inquiry&plan=enterprise',
                                    ],
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing plans section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing plans section not found.'])
            ),
        ]
    )]
    public function pricingPagePlans(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'plans');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing plans section not found.');
        }

        return $this->successResponse($this->transformPricingPlans($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing/plans/{planKey}',
        summary: 'تفاصيل باقة واحدة من قسم الباقات (Single Pricing Plan)',
        description: 'Return a single plan card matching {planKey} (starter, advanced, business, enterprise) with price_label, price_number, price_subtitle, currency, billing_cycle, features, cta, and resolved image URL. Returns 404 if the pricing page, plans section, or matching plan key is missing or inactive.',
        tags: ['Pricing'],
        parameters: [
            new OA\Parameter(
                name: 'planKey',
                in: 'path',
                required: true,
                description: 'Plan key (starter, advanced, business, enterprise)',
                schema: new OA\Schema(type: 'string', example: 'starter')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single pricing plan payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'starter',
                            'title' => 'الباقة الأولى',
                            'short_description' => 'بداية منظمة لإدارة نشاطك التجاري.',
                            'price_label' => 'السعر عند الطلب',
                            'price_number' => null,
                            'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                            'currency' => 'EGP',
                            'billing_cycle' => 'custom',
                            'features' => ['المبيعات ونقطة البيع', 'إدارة المخزون', 'إدارة العملاء', 'الحسابات والخزينة', 'تقارير أساسية'],
                            'cta' => [
                                'label' => 'اطلب تفاصيل الباقة',
                                'url' => '/contact?type=plan_inquiry&plan=starter',
                            ],
                            'image' => 'http://localhost/storage/page-sections/plan-starter.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing plan not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing plan item not found.'])
            ),
        ]
    )]
    public function pricingPagePlanItem(string $planKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'plans');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing plans section not found.');
        }

        $sectionData = $this->transformPricingPlans($resolved['page'], $resolved['section']);
        $plan = collect($sectionData['plans'])->firstWhere('key', $planKey);

        if (! $plan) {
            return $this->notFoundResponse('Pricing plan item not found.');
        }

        return $this->successResponse($plan);
    }

    #[OA\Get(
        path: '/api/pricing/comparison',
        summary: 'بيانات جدول مقارنة الباقات (Pricing Plans Comparison)',
        description: 'Return the active Pricing Plans Comparison section ("قارن الإمكانات المشمولة في كل باقة") including badge, title, subtitle, section image, plan columns (starter, advanced, business, enterprise), and all 13 comparison rows (supporting boolean true/false or custom Arabic capability strings plus per-row resolved image URLs). Returns 404 if the pricing page or plans_comparison section is missing or inactive.',
        tags: ['Pricing'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing plans comparison payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 23,
                            'page_slug' => 'pricing',
                            'section_key' => 'plans_comparison',
                            'badge' => 'مقارنة الباقات',
                            'title' => 'قارن الإمكانات المشمولة في كل باقة.',
                            'subtitle' => 'قارن الإمكانات المشمولة في كل باقة.',
                            'image' => null,
                            'columns' => [
                                'starter' => 'الباقة الأولى',
                                'advanced' => 'الباقة المتقدمة',
                                'business' => 'باقة الأعمال',
                                'enterprise' => 'باقة المؤسسات',
                            ],
                            'rows' => [
                                [
                                    'key' => 'sales',
                                    'title' => 'المبيعات',
                                    'subtitle' => 'عروض أسعار وفواتير وتحصيل',
                                    'values' => ['starter' => true, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => 'http://localhost/storage/page-sections/pricing-comparison/sales.png',
                                ],
                                [
                                    'key' => 'pos',
                                    'title' => 'نقطة البيع POS',
                                    'subtitle' => 'كاشير وباركود وورديات',
                                    'values' => ['starter' => true, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'inventory',
                                    'title' => 'إدارة المخزون',
                                    'subtitle' => 'أرصدة وجرد وتحويلات',
                                    'values' => ['starter' => true, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'purchasing',
                                    'title' => 'إدارة المشتريات',
                                    'subtitle' => 'طلبات شراء وفواتير موردين',
                                    'values' => ['starter' => false, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'customers',
                                    'title' => 'إدارة العملاء',
                                    'subtitle' => 'ملف مالي ومديونيات وكشوف حساب',
                                    'values' => ['starter' => true, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'suppliers',
                                    'title' => 'إدارة الموردين',
                                    'subtitle' => 'ملفات ومستحقات وحركة تعاملات',
                                    'values' => ['starter' => false, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'accounts-treasury',
                                    'title' => 'الحسابات والخزينة',
                                    'subtitle' => 'خزائن وحسابات بنكية ومصروفات',
                                    'values' => ['starter' => true, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'accounting',
                                    'title' => 'المحاسبة',
                                    'subtitle' => 'قيود وقوائم مالية',
                                    'values' => ['starter' => false, 'advanced' => false, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'branches-warehouses',
                                    'title' => 'الفروع والمخازن',
                                    'subtitle' => 'إدارة مركزية وتحويلات بضائع',
                                    'values' => ['starter' => false, 'advanced' => false, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'hr',
                                    'title' => 'الموارد البشرية',
                                    'subtitle' => 'موظفون وحضور ورواتب',
                                    'values' => ['starter' => false, 'advanced' => false, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'crm',
                                    'title' => 'CRM',
                                    'subtitle' => 'ملف العميل وسجل التعاملات',
                                    'values' => ['starter' => false, 'advanced' => true, 'business' => true, 'enterprise' => true],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'reports-analytics',
                                    'title' => 'التقارير والتحليلات',
                                    'subtitle' => 'تقارير ومؤشرات وتصدير',
                                    'values' => ['starter' => 'أساسية', 'advanced' => 'متقدمة', 'business' => 'متقدمة', 'enterprise' => 'متقدمة'],
                                    'image' => null,
                                ],
                                [
                                    'key' => 'users-permissions',
                                    'title' => 'المستخدمون والصلاحيات',
                                    'subtitle' => 'أدوار وسجل مراقبة',
                                    'values' => ['starter' => 'أساسية', 'advanced' => 'حسب الدور', 'business' => 'حسب الدور', 'enterprise' => 'متقدمة + سجل مراقبة'],
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing comparison section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing comparison section not found.'])
            ),
        ]
    )]
    public function pricingComparison(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'plans_comparison');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing comparison section not found.');
        }

        return $this->successResponse($this->transformPricingComparison($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing/faq',
        summary: 'بيانات الأسئلة الشائعة في صفحة الأسعار (Pricing FAQ Section)',
        description: 'Return the active Pricing FAQ section ("الأسئلة الشائعة — كل اللي محتاج تعرفه قبل الاشتراك") including badge, title, subtitle, default_faq_key, section image, and all 6 FAQ accordion items (key, question, answer, is_default, image). Returns 404 if the pricing page or faq section is missing or inactive.',
        tags: ['Pricing'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing FAQ payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 24,
                            'page_slug' => 'pricing',
                            'section_key' => 'faq',
                            'badge' => 'الأسئلة الشائعة',
                            'title' => 'كل اللي محتاج تعرفه قبل الاشتراك',
                            'subtitle' => 'لو سؤالك مش هنا، فريق المبيعات جاهز يجاوبك.',
                            'default_faq_key' => 'plan-differences',
                            'image' => null,
                            'faqs' => [
                                [
                                    'key' => 'plan-differences',
                                    'question' => 'إيه الفرق بين الباقات؟',
                                    'answer' => 'الباقات بتختلف في الإمكانات المشمولة. فريق المبيعات هيوضح لك الفروق بالتفصيل في العرض التوضيحي.',
                                    'is_default' => true,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'billing-cycles',
                                    'question' => 'هل فيه اشتراك شهري وسنوي؟',
                                    'answer' => 'فترات الاشتراك المتاحة بيأكدها فريق المبيعات وقت العرض التوضيحي.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'users-branches',
                                    'question' => 'أقدر أضيف مستخدمين أو أدير أكتر من فرع؟',
                                    'answer' => 'النظام فيه إدارة مستخدمين وأدوار وصلاحيات، ووحدة للفروع والمخازن وتحويلات البضائع. الحدود حسب الاشتراك بتتأكد مع فريق المبيعات.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'plan-upgrade',
                                    'question' => 'أقدر أغير الباقة بعد الاشتراك؟',
                                    'answer' => 'تفاصيل تغيير الباقة ونقل البيانات بيوضحها فريق المبيعات والدعم، وهنأكد لك الإجراءات قبل أي تغيير.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'extra-fees',
                                    'question' => 'هل فيه رسوم إضافية؟',
                                    'answer' => 'فريق المبيعات هيوضح لك كل تفاصيل التكلفة قبل ما تبدأ.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'trial-start',
                                    'question' => 'أجرب النظام قبل الاشتراك؟ وإزاي أبدأ؟',
                                    'answer' => 'احجز عرض توضيحي من صفحة تواصل معنا وشوف النظام بنفسك، وفريق المبيعات هيرتب معاك الخطوات وأي تفاصيل عن فترة تجربة.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing FAQ section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing FAQ section not found.'])
            ),
        ]
    )]
    public function pricingFaq(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'faq');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing FAQ section not found.');
        }

        return $this->successResponse($this->transformPricingFaq($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing/cta',
        summary: 'بيانات قسم دعوة الإجراء في صفحة الأسعار (Pricing CTA Section)',
        description: 'Return the active Pricing CTA section ("ابدأ صح... وخلي شغلك يصحصح") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the pricing page or cta section is missing or inactive.',
        tags: ['Pricing'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing CTA payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 25,
                            'page_slug' => 'pricing',
                            'section_key' => 'cta',
                            'title' => 'ابدأ صح... وخلي شغلك يصحصح',
                            'description' => 'اختار الباقة المناسبة ليك وابدأ تدير مبيعاتك ومخزونك وحساباتك من مكان واحد.',
                            'primary_cta' => [
                                'label' => 'ابدأ الآن',
                                'url' => '/contact',
                            ],
                            'secondary_cta' => [
                                'label' => 'تواصل مع فريق المبيعات',
                                'url' => '/contact?type=sales_inquiry',
                            ],
                            'image' => null,
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pricing CTA not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Pricing CTA not found.'])
            ),
        ]
    )]
    public function pricingCta(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('pricing', 'cta');

        if (! $resolved) {
            return $this->notFoundResponse('Pricing CTA not found.');
        }

        return $this->successResponse($this->transformPageCta($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/explain/hero',
        summary: 'بيانات قسم البداية في صفحة الشرح ودليل الاستخدام (Explain Hero Section)',
        description: 'Return the active Explain Hero section payload ("مركز المساعدة — دليل استخدام صحصح") including badge, title, description, search_placeholder, empty_search_message, sidebar header labels, footer links, and resolved image URL. Returns 404 if the explain page or hero section is missing or inactive.',
        tags: ['Explain'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Explain Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 26,
                            'page_slug' => 'explain',
                            'section_key' => 'hero',
                            'badge' => 'مركز المساعدة',
                            'title' => 'دليل استخدام صحصح',
                            'description' => 'شرح مرتب لوحدات النظام وخطوات العمل الأساسية. اختار موضوع من القائمة أو ابحث عن اللي محتاجه.',
                            'search_placeholder' => 'ابحث في الشرح... مثال: فاتورة أو مخزون',
                            'empty_search_message' => 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
                            'sidebar' => [
                                'title' => 'دليل الاستخدام',
                                'subtitle' => 'اختار القسم اللي محتاج تعرف عنه.',
                                'topics_count_label' => '٩ موضوعات',
                            ],
                            'footer_links' => [
                                'primary' => [
                                    'label' => 'استكشف المميزات',
                                    'url' => '/features',
                                ],
                                'secondary' => [
                                    'label' => 'محتاج مساعدة؟ تواصل معنا',
                                    'url' => '/contact',
                                ],
                            ],
                            'image' => null,
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Explain hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Explain hero not found.'])
            ),
        ]
    )]
    public function explainHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('explain', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Explain hero not found.');
        }

        return $this->successResponse($this->transformExplainHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/explain/topics',
        summary: 'مواضيع دليل الاستخدام مع المجموعات والبحث (Explain User Guide Topics)',
        description: 'Return the active Explain Topics section including sidebar groups (ابدأ هنا، إدارة العمليات، المتابعة والإدارة) and all 9 documentation topics (start, sales, pos, inventory, purchases, customers, finance, reports, team) with steps, cards, tags, callouts, and resolved image URLs. Supports optional ?group= and ?q= search filters.',
        tags: ['Explain'],
        parameters: [
            new OA\Parameter(
                name: 'group',
                in: 'query',
                required: false,
                description: 'Filter topics by sidebar group key (all, start-here, operations-management, tracking-administration)',
                schema: new OA\Schema(type: 'string', enum: ['all', 'start-here', 'operations-management', 'tracking-administration'], example: 'operations-management')
            ),
            new OA\Parameter(
                name: 'q',
                in: 'query',
                required: false,
                description: 'Search query matching topic title, summary, steps, cards, tags, or callout',
                schema: new OA\Schema(type: 'string', example: 'فاتورة')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Explain topics payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 27,
                            'page_slug' => 'explain',
                            'section_key' => 'topics',
                            'title' => 'دليل الاستخدام',
                            'subtitle' => 'اختار القسم اللي محتاج تعرف عنه.',
                            'topics_count_label' => '٩ موضوعات',
                            'empty_search_message' => 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
                            'active_group' => 'all',
                            'search_query' => null,
                            'default_topic_key' => 'start',
                            'image' => null,
                            'groups' => [
                                [
                                    'key' => 'start-here',
                                    'label' => 'ابدأ هنا',
                                    'count' => 1,
                                    'items' => [
                                        ['key' => 'start', 'title' => 'البدء واستخدام النظام'],
                                    ],
                                ],
                                [
                                    'key' => 'operations-management',
                                    'label' => 'إدارة العمليات',
                                    'count' => 5,
                                    'items' => [
                                        ['key' => 'sales', 'title' => 'المبيعات والفواتير'],
                                        ['key' => 'pos', 'title' => 'نقطة البيع'],
                                        ['key' => 'inventory', 'title' => 'المخزون والفروع'],
                                        ['key' => 'purchases', 'title' => 'المشتريات والموردون'],
                                        ['key' => 'customers', 'title' => 'العملاء والتحصيل'],
                                    ],
                                ],
                                [
                                    'key' => 'tracking-administration',
                                    'label' => 'المتابعة والإدارة',
                                    'count' => 3,
                                    'items' => [
                                        ['key' => 'finance', 'title' => 'الخزينة والحسابات'],
                                        ['key' => 'reports', 'title' => 'التقارير'],
                                        ['key' => 'team', 'title' => 'المستخدمون والصلاحيات'],
                                    ],
                                ],
                            ],
                            'topics' => [
                                [
                                    'key' => 'start',
                                    'group_key' => 'start-here',
                                    'group_label' => 'ابدأ هنا',
                                    'title' => 'البدء واستخدام النظام',
                                    'sidebar_label' => 'البدء واستخدام النظام',
                                    'summary' => 'صحصح بيجمع عمليات البيع والمخزون والعملاء والحسابات في منظومة واحدة. ابدأ من الوحدة المناسبة لخطوة الشغل، والنظام بيربط البيانات بين الوحدات المفعلة لحسابك.',
                                    'list_type' => 'none',
                                    'cards' => [
                                        ['title' => '١. اختار الوحدة', 'description' => 'افتح المبيعات أو المخزون أو أي وحدة متاحة حسب صلاحيتك.'],
                                        ['title' => '٢. سجّل العملية', 'description' => 'أدخل بيانات العملية مرة واحدة، مثل الفاتورة أو الاستلام أو المصروف.'],
                                        ['title' => '٣. راجع أثرها', 'description' => 'تابع تحديث رصيد الصنف أو حساب العميل أو الخزينة والتقارير المرتبطة.'],
                                    ],
                                    'steps' => [],
                                    'tags' => [],
                                    'callout' => 'قد تختلف الشاشات والتفاصيل حسب إعداد الحساب والوحدات والصلاحيات المفعلة.',
                                    'callout_link' => null,
                                    'is_default' => true,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'sales',
                                    'group_key' => 'operations-management',
                                    'group_label' => 'إدارة العمليات',
                                    'title' => 'المبيعات والفواتير',
                                    'sidebar_label' => 'المبيعات والفواتير',
                                    'summary' => 'تبدأ دورة البيع بعرض سعر أو أمر بيع، ثم تسجيل الفاتورة والتحصيل وربط العملية بحساب العميل.',
                                    'list_type' => 'ordered',
                                    'cards' => [],
                                    'steps' => [
                                        'أنشئ عرض سعر أو أمر بيع وحدد العميل والأصناف والكميات.',
                                        'حوّل العملية إلى فاتورة بيع عند تأكيدها.',
                                        'سجّل المبلغ المستلم وطريقة السداد: نقدي أو بنكي أو آجل.',
                                        'راجع الفاتورة وحركة العميل والمخزون والخزينة.',
                                    ],
                                    'tags' => ['عروض الأسعار', 'فواتير البيع', 'التحصيل', 'حساب العميل'],
                                    'callout' => null,
                                    'callout_link' => null,
                                    'is_default' => false,
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Explain topics section or requested group not found',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Explain topics section not found.'])
            ),
        ]
    )]
    public function explainTopics(Request $request): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('explain', 'topics');

        if (! $resolved) {
            return $this->notFoundResponse('Explain topics section not found.');
        }

        $group = trim((string) $request->query('group', 'all'));
        $search = trim((string) $request->query('q', ''));

        $payload = $this->transformExplainTopics(
            $resolved['page'],
            $resolved['section'],
            $group !== '' ? $group : 'all',
            $search !== '' ? $search : null
        );

        if ($payload === null) {
            return $this->notFoundResponse('Explain topic group not found.');
        }

        return $this->successResponse($payload);
    }

    #[OA\Get(
        path: '/api/explain/topics/{topicKey}',
        summary: 'تفاصيل موضوع واحد في دليل الاستخدام (Single Explain Topic)',
        description: 'Return a single topic from the Explain User Guide section matching {topicKey} (e.g. start, sales, pos, inventory, purchases, customers, finance, reports, team) including cards, steps, tags, callout, and resolved image URL. Returns 404 when the explain page, topics section, or matching topic key is missing or inactive.',
        tags: ['Explain'],
        parameters: [
            new OA\Parameter(
                name: 'topicKey',
                in: 'path',
                required: true,
                description: 'Topic key (start, sales, pos, inventory, purchases, customers, finance, reports, team)',
                schema: new OA\Schema(type: 'string', example: 'sales')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single explain topic payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'key' => 'sales',
                            'group_key' => 'operations-management',
                            'group_label' => 'إدارة العمليات',
                            'title' => 'المبيعات والفواتير',
                            'sidebar_label' => 'المبيعات والفواتير',
                            'summary' => 'تبدأ دورة البيع بعرض سعر أو أمر بيع، ثم تسجيل الفاتورة والتحصيل وربط العملية بحساب العميل.',
                            'list_type' => 'ordered',
                            'cards' => [],
                            'steps' => [
                                'أنشئ عرض سعر أو أمر بيع وحدد العميل والأصناف والكميات.',
                                'حوّل العملية إلى فاتورة بيع عند تأكيدها.',
                                'سجّل المبلغ المستلم وطريقة السداد: نقدي أو بنكي أو آجل.',
                                'راجع الفاتورة وحركة العميل والمخزون والخزينة.',
                            ],
                            'tags' => ['عروض الأسعار', 'فواتير البيع', 'التحصيل', 'حساب العميل'],
                            'callout' => null,
                            'callout_link' => null,
                            'is_default' => false,
                            'image' => 'http://localhost/storage/page-sections/explain-sales.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Explain topic not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Explain topic not found.'])
            ),
        ]
    )]
    public function explainTopicItem(string $topicKey): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('explain', 'topics');

        if (! $resolved) {
            return $this->notFoundResponse('Explain topics section not found.');
        }

        $payload = $this->transformExplainTopics($resolved['page'], $resolved['section']);
        $topic = collect($payload['topics'] ?? [])->firstWhere('key', $topicKey);

        if (! $topic) {
            return $this->notFoundResponse('Explain topic not found.');
        }

        return $this->successResponse($topic);
    }

    #[OA\Get(
        path: '/api/about/hero',
        summary: 'بيانات قسم البداية في صفحة من نحن (About Us Hero Section)',
        description: 'Return the active About Us Hero section payload ("من نحن — قصتنا ورؤيتنا") including badge, title, highlighted_text, description, primary_cta, secondary_cta, highlights, floating_cards, preview window metadata, and resolved image URLs (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or hero section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 28,
                            'page_slug' => 'about',
                            'section_key' => 'hero',
                            'badge' => 'قصتنا ورؤيتنا',
                            'title' => 'بنؤمن إن كل مشروع يستحق إدارة أذكى',
                            'highlighted_text' => 'يستحق إدارة أذكى',
                            'description' => 'صحصح اتعمل علشان يساعد أصحاب الأعمال يديروا تفاصيل شغلهم بشكل أوضح وأسهل. جمعنا أهم أدوات إدارة النشاط التجاري في منظومة واحدة، علشان تقدر تركز على نمو شغلك بدل ما تضيع وقتك بين تفاصيل متفرقة.',
                            'image' => 'http://localhost/storage/page-sections/about-hero.png',
                            'primary_cta' => [
                                'label' => 'اكتشف صحصح',
                                'url' => '/features',
                            ],
                            'secondary_cta' => [
                                'label' => 'تعرّف على رؤيتنا',
                                'url' => '#vision',
                            ],
                            'highlights' => [
                                'مبيعات ومخزون وحسابات',
                                'وحدات مترابطة',
                            ],
                            'floating_cards' => [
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
                            ],
                            'preview' => [
                                'window_title' => 'صحصح ERP',
                                'window_subtitle' => 'لوحة التحكم',
                                'image' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About hero not found.'])
            ),
        ]
    )]
    public function aboutHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('About hero not found.');
        }

        return $this->successResponse($this->transformAboutHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/about/our-story',
        summary: 'بيانات قسم حكايتنا في صفحة من نحن (About Us — Our Story)',
        description: 'Return the active About Us Our Story section payload ("حكايتنا — كل فكرة كبيرة بتبدأ من احتياج حقيقي") including badge, title, paragraphs, cta, visual orbit diagram (center_title, center_subtitle, orbit_items, image), and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or our_story section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us Our Story payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 29,
                            'page_slug' => 'about',
                            'section_key' => 'our_story',
                            'badge' => 'حكايتنا',
                            'title' => 'كل فكرة كبيرة بتبدأ من احتياج حقيقي',
                            'paragraphs' => [
                                'إدارة أي نشاط تجاري فيها تفاصيل كتير؛ مبيعات، مخزون، حسابات، عملاء، موظفين، وفروع. ومع زيادة التفاصيل، بيكون من الصعب متابعة كل حاجة بشكل منظم.',
                                'من هنا بتبدأ فكرة صحصح: منظومة تجمع العمليات الأساسية للنشاط التجاري في مكان واحد، وتساعد صاحب العمل يشوف الصورة بشكل أوضح ويتحكم في تفاصيل شغله.',
                            ],
                            'cta' => [
                                'label' => 'شوف الوحدات اللي بتجمعها المنظومة',
                                'url' => '/features#units',
                            ],
                            'image' => 'http://localhost/storage/page-sections/about-our-story.png',
                            'visual' => [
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
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About our story section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About our story section not found.'])
            ),
        ]
    )]
    public function aboutOurStory(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'our_story');

        if (! $resolved) {
            return $this->notFoundResponse('About our story section not found.');
        }

        return $this->successResponse($this->transformAboutOurStory($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/about/our-vision',
        summary: 'بيانات قسم رؤيتنا في صفحة من نحن (About Us — Our Vision)',
        description: 'Return the active About Us Our Vision section payload ("رؤيتنا — رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى") including badge, title, description, pillars, visual connected nodes, visual image, and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or our_vision section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us Our Vision payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 30,
                            'page_slug' => 'about',
                            'section_key' => 'our_vision',
                            'badge' => 'رؤيتنا',
                            'title' => 'رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى',
                            'description' => 'نسعى لتقديم تجربة تقنية تساعد الأنشطة التجارية على إدارة عملياتها بوضوح، والاستفادة من البيانات، واتخاذ قرارات أفضل، من خلال منظومة مترابطة وسهلة الاستخدام.',
                            'pillars' => [
                                'إدارة بوضوح',
                                'بيانات مترابطة',
                                'قرارات واعية',
                            ],
                            'image' => 'http://localhost/storage/page-sections/about-our-vision.png',
                            'visual' => [
                                'connected_nodes' => [
                                    'الفروع',
                                    'المخزون',
                                    'الحسابات',
                                    'التقارير',
                                    'العملاء',
                                    'المبيعات',
                                ],
                                'image' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About our vision section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About our vision section not found.'])
            ),
        ]
    )]
    public function aboutOurVision(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'our_vision');

        if (! $resolved) {
            return $this->notFoundResponse('About our vision section not found.');
        }

        return $this->successResponse($this->transformAboutOurVision($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/about/our-mission',
        summary: 'بيانات قسم رسالتنا في صفحة من نحن (About Us — Our Mission)',
        description: 'Return the active About Us Our Mission section payload ("رسالتنا — نحوّل تعقيد الإدارة إلى تجربة منظمة") including badge, title, description, section image, and the 3 numbered mission cards (01 التبسيط, 02 الترابط, 03 الوضوح) with resolved image URLs. Returns 404 if the about page or our_mission section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us Our Mission payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 31,
                            'page_slug' => 'about',
                            'section_key' => 'our_mission',
                            'badge' => 'رسالتنا',
                            'title' => 'نحوّل تعقيد الإدارة إلى تجربة منظمة',
                            'description' => 'مهمتنا هي توفير أدوات تساعد أصحاب الأعمال على تنظيم عمليات البيع والمخزون والحسابات والعملاء والموظفين، وتسهيل متابعة الأنشطة التجارية من خلال تجربة موحدة.',
                            'image' => 'http://localhost/storage/page-sections/about-our-mission.png',
                            'items' => [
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
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About our mission section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About our mission section not found.'])
            ),
        ]
    )]
    public function aboutOurMission(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'our_mission');

        if (! $resolved) {
            return $this->notFoundResponse('About our mission section not found.');
        }

        return $this->successResponse($this->transformAboutOurMission($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/about/values',
        summary: 'بيانات قسم القيم الأساسية في صفحة من نحن (About Us — Core Values)',
        description: 'Return the active About Us Core Values section payload ("المبادئ اللي بنبني عليها صحصح — قيم نلمسها في كل تفصيلة.") including badge, title, description, compass card (with image), the 6 numbered value items (01–06 with tag and image), footer_text, cta, and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or values section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us Core Values payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 32,
                            'page_slug' => 'about',
                            'section_key' => 'values',
                            'badge' => 'المبادئ اللي بنبني عليها صحصح',
                            'title' => 'قيم نلمسها في كل تفصيلة.',
                            'description' => 'القيم مش شعارات على الورق؛ دي الطريقة اللي بنبني بيها تجربة تساعدك تدير شغلك بوضوح أكبر.',
                            'image' => 'http://localhost/storage/page-sections/about-values.png',
                            'compass' => [
                                'title' => 'بوصلة صحصح',
                                'description' => 'وضوح في كل خطوة، وترابط يصنع صورة أكمل.',
                                'image' => null,
                            ],
                            'items' => [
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
                            ],
                            'footer_text' => 'من مبادئ واضحة إلى تجربة عمل أكثر ترابطاً',
                            'cta' => [
                                'label' => 'اكتشف كيف يعمل صحصح',
                                'url' => '/features',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About values section not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About values section not found.'])
            ),
        ]
    )]
    public function aboutValues(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'values');

        if (! $resolved) {
            return $this->notFoundResponse('About values section not found.');
        }

        return $this->successResponse($this->transformAboutValues($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/about/cta',
        summary: 'بيانات قسم الدعوة لاتخاذ إجراء في صفحة من نحن (About Us — CTA Section)',
        description: 'Return the active About Us CTA section payload ("الخطوة الجاية — خلّي صحصح جزء من رحلة نجاحك") including badge, title, description, primary_cta, secondary_cta, and resolved image URL (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or cta section is missing or inactive.',
        tags: ['About Us (من نحن)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'About Us CTA payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 33,
                            'page_slug' => 'about',
                            'section_key' => 'cta',
                            'badge' => 'الخطوة الجاية',
                            'title' => 'خلّي صحصح جزء من رحلة نجاحك',
                            'description' => 'اكتشف إمكانيات صحصح وابدأ خطوة جديدة نحو إدارة أكثر تنظيماً ووضوحاً.',
                            'primary_cta' => [
                                'label' => 'اكتشف المميزات',
                                'url' => '/features',
                            ],
                            'secondary_cta' => [
                                'label' => 'تواصل معانا',
                                'url' => '/contact',
                            ],
                            'image' => 'http://localhost/storage/page-sections/about-cta.png',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'About CTA not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'About CTA not found.'])
            ),
        ]
    )]
    public function aboutCta(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('about', 'cta');

        if (! $resolved) {
            return $this->notFoundResponse('About CTA not found.');
        }

        return $this->successResponse($this->transformPageCta($resolved['page'], $resolved['section'], includeBadge: true));
    }

    #[OA\Get(
        path: '/api/contact/hero',
        summary: 'بيانات قسم البداية في صفحة تواصل معنا (Contact Us — Hero Section)',
        description: 'Return the active Contact Us Hero section payload ("تواصل معنا — كل شغل له سؤال. إحنا هنا نسمعك.") including badge, title, highlighted_text, description, primary_cta, secondary_cta, note, floating_cards, preview window metadata, and resolved image URLs (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the contact page or hero section is missing or inactive.',
        tags: ['Contact Us (تواصل معنا)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Contact Us Hero payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 34,
                            'page_slug' => 'contact',
                            'section_key' => 'hero',
                            'badge' => 'خلينا نبدأ حواراً مفيداً',
                            'title' => 'كل شغل له سؤال. إحنا هنا نسمعك.',
                            'highlighted_text' => 'إحنا هنا',
                            'description' => 'احكيلنا عن نشاطك أو عن الجزء الذي تريد فهمه في صحصح. اكتب استفسارك وسنساعدك على تحديد الخطوة المناسبة.',
                            'image' => 'http://localhost/storage/page-sections/contact-hero.png',
                            'primary_cta' => [
                                'label' => 'اكتب رسالتك',
                                'url' => '#contact-form',
                            ],
                            'secondary_cta' => [
                                'label' => 'تعرّف على المميزات',
                                'url' => '/features',
                            ],
                            'note' => 'ابدأ بسؤالك، وسنرتب الحديث حول احتياج نشاطك.',
                            'floating_cards' => [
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
                            ],
                            'preview' => [
                                'window_title' => 'مساحة عملك تبدأ من هنا',
                                'footer_text' => 'منظومة واحدة لإدارة تفاصيل العمل',
                                'image' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Contact hero not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Contact hero not found.'])
            ),
        ]
    )]
    public function contactHero(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('contact', 'hero');

        if (! $resolved) {
            return $this->notFoundResponse('Contact hero not found.');
        }

        return $this->successResponse($this->transformContactHero($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/contact/inquiry',
        summary: 'بيانات قسم نموذج التواصل وإعدادات الواتساب (Contact Us — Inquiry Form)',
        description: 'Return the active Contact Us inquiry form section payload including copy, form headers, side card, info notice, bottom link, inquiry types, dynamic field definitions, WhatsApp phone/template/base URL/QR code URL, and resolved image URL. Returns 404 if the contact page or inquiry_form section is missing or inactive.',
        tags: ['Contact Us (تواصل معنا)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Contact Us Inquiry Form payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 36,
                            'page_slug' => 'contact',
                            'section_key' => 'inquiry_form',
                            'badge' => 'تواصل مع فريق صحصح',
                            'quick_badge' => 'نموذج استشارة سريع',
                            'title' => 'خلينا نفهم احتياجك.',
                            'description' => 'املأ النموذج بالتفاصيل التي تناسبك. يمكنك السؤال عن النظام، الوحدات، الأسعار أو طريقة ملاءمته لعملك.',
                            'form_header' => [
                                'step' => '01',
                                'title' => 'أرسل استفسارك',
                                'subtitle' => 'الحقول المعلمة بنجمة مطلوبة.',
                                'quick_title' => 'أرسل استفسارك وسنعاود الاتصال بك فوراً',
                            ],
                            'side_card' => [
                                'title' => 'رسالتك تبدأ الحوار',
                                'description' => 'كلما شاركتنا معلومات أكثر عن نشاطك، أصبح من الأسهل توجيه النقاش إلى النقاط المهمة لك.',
                            ],
                            'info_notice' => 'تواصل مباشرة عبر النموذج أو عبر الواتساب وسيتم الرد عليك في أسرع وقت.',
                            'bottom_link' => [
                                'label' => 'استكشف القطاعات التي يخدمها صحصح',
                                'url' => '/sectors',
                            ],
                            'submit_button_label' => 'إرسال الاستفسار والتواصل عبر الواتساب',
                            'secondary_submit_label' => 'إرسال الاستفسار',
                            'whatsapp_phone' => '+20 12 88863631',
                            'whatsapp_number_clean' => '201288863631',
                            'whatsapp_template' => "انا اسمى {name} \nموضوع رسالتى هو {message}",
                            'base_whatsapp_url' => 'https://wa.me/201288863631',
                            'whatsapp_qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https%3A%2F%2Fwa.me%2F201288863631',
                            'inquiry_types' => ['استفسار عام', 'طلب عرض توضيحي (Demo)', 'الأسعار والباقات', 'الدعم الفني'],
                            'fields' => [
                                ['key' => 'name', 'label' => 'الاسم الكامل', 'placeholder' => 'اكتب اسمك الكامل', 'type' => 'text', 'required' => true, 'in_quick_form' => true],
                                ['key' => 'phone', 'label' => 'رقم الهاتف / الواتساب', 'placeholder' => 'مثال: 01012345678', 'type' => 'tel', 'required' => true, 'in_quick_form' => true],
                                ['key' => 'message', 'label' => 'تفاصيل الاستفسار / الرسالة', 'placeholder' => 'اكتب استفسارك أو تفاصيل نشاطك (اختياري)...', 'type' => 'textarea', 'required' => false, 'in_quick_form' => true],
                            ],
                            'image' => null,
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Contact inquiry form not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Contact inquiry form not found.'])
            ),
        ]
    )]
    public function contactInquiry(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('contact', 'inquiry_form');

        if (! $resolved) {
            return $this->notFoundResponse('Contact inquiry form not found.');
        }

        return $this->successResponse($this->transformContactInquiryForm($resolved['page'], $resolved['section']));
    }

    #[OA\Post(
        path: '/api/contact/inquiry',
        summary: 'إرسال استفسار جديد وتجهيز رابط ورمز QR للواتساب (Contact Us — Submit Inquiry)',
        description: 'Validate and store a ContactInquiry record, render the configured WhatsApp template from the contact inquiry_form section, and return the WhatsApp direct URL and QR code URL.',
        tags: ['Contact Us (تواصل معنا)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'phone'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'أحمد محمد'),
                    new OA\Property(property: 'phone', type: 'string', example: '01012345678'),
                    new OA\Property(property: 'message', type: 'string', nullable: true, example: 'أرغب في معرفة باقات الاشتراك لثلاثة فروع.'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'ahmed@example.com'),
                    new OA\Property(property: 'business_name', type: 'string', nullable: true, example: 'شركة النجاح للتجارة'),
                    new OA\Property(property: 'inquiry_type', type: 'string', nullable: true, example: 'طلب عرض توضيحي (Demo)'),
                    new OA\Property(property: 'subject', type: 'string', nullable: true, example: 'طلب تجربة نظام صحصح'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Inquiry stored and WhatsApp link generated',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم استلام رسالتك وتجهيز رابط التواصل عبر الواتساب بنجاح.',
                        'data' => [
                            'id' => 1,
                            'name' => 'أحمد محمد',
                            'phone' => '01012345678',
                            'message' => 'أرغب في معرفة باقات الاشتراك لثلاثة فروع.',
                            'email' => 'ahmed@example.com',
                            'business_name' => 'شركة النجاح للتجارة',
                            'inquiry_type' => 'طلب عرض توضيحي (Demo)',
                            'subject' => 'طلب تجربة نظام صحصح',
                            'formatted_message' => "انا اسمى أحمد محمد \nموضوع رسالتى هو أرغب في معرفة باقات الاشتراك لثلاثة فروع.",
                            'whatsapp_phone' => '+20 12 88863631',
                            'whatsapp_url' => 'https://wa.me/201288863631?text=%D8%A7%D9%86%D8%A7%20%D8%A7%D8%B3%D9%85%D9%89%20%D8%A3%D8%AD%D9%85%D8%AF%20%D9%85%D8%AD%D9%85%D8%AF%20%0A%D9%85%D9%88%D8%B6%D9%88%D8%B9%20%D8%B1%D8%B3%D8%A7%D9%84%D8%AA%D9%89%20%D9%87%D9%88%20%D8%A3%D8%B1%D8%BA%D8%A8%20%D9%81%D9%8A%20%D9%85%D8%B9%D8%B1%D9%81%D8%A9%20%D8%A8%D8%A7%D9%82%D8%A7%D8%AA%20%D8%A7%D9%84%D8%A7%D8%B4%D8%AA%D8%B1%D8%A7%D9%83%20%D9%84%D8%AB%D9%84%D8%A7%D8%AB%D8%A9%20%D9%81%D8%B1%D9%88%D8%B9.',
                            'whatsapp_qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https%3A%2F%2Fwa.me%2F201288863631%3Ftext%3D...',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    example: [
                        'message' => 'The name field is required. (and 1 more error)',
                        'errors' => [
                            'name' => ['The name field is required.'],
                            'phone' => ['The phone field is required.'],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function storeContactInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'message' => ['nullable', 'string', 'max:2000'],
            'email' => ['nullable', 'email', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'inquiry_type' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
        ]);

        $resolved = $this->resolveActivePageSection('contact', 'inquiry_form');
        $whatsappConfig = $this->resolveContactWhatsappConfig($resolved['section'] ?? null);

        $rawMessage = filled($validated['message'] ?? null)
            ? trim((string) $validated['message'])
            : null;

        $templateMessage = $rawMessage ?? 'استفسار عام عن نظام صحصح';

        $formattedMessage = strtr($whatsappConfig['whatsapp_template'], [
            '{name}' => trim($validated['name']),
            '{message}' => $templateMessage,
            '{phone}' => trim($validated['phone']),
            '{email}' => trim((string) ($validated['email'] ?? '')),
            '{business_name}' => trim((string) ($validated['business_name'] ?? '')),
            '{inquiry_type}' => trim((string) ($validated['inquiry_type'] ?? '')),
            '{subject}' => trim((string) ($validated['subject'] ?? '')),
        ]);

        $whatsappUrl = 'https://wa.me/' . $whatsappConfig['whatsapp_number_clean'] . '?text=' . rawurlencode($formattedMessage);
        $whatsappQrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($whatsappUrl);

        $inquiry = ContactInquiry::create([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'message' => $rawMessage,
            'email' => $validated['email'] ?? null,
            'business_name' => $validated['business_name'] ?? null,
            'inquiry_type' => $validated['inquiry_type'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'formatted_whatsapp_message' => $formattedMessage,
            'whatsapp_url' => $whatsappUrl,
            'status' => 'new',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم استلام رسالتك وتجهيز رابط التواصل عبر الواتساب بنجاح.',
            'data' => [
                'id' => $inquiry->id,
                'name' => $inquiry->name,
                'phone' => $inquiry->phone,
                'message' => $inquiry->message,
                'email' => $inquiry->email,
                'business_name' => $inquiry->business_name,
                'inquiry_type' => $inquiry->inquiry_type,
                'subject' => $inquiry->subject,
                'formatted_message' => $formattedMessage,
                'whatsapp_phone' => $whatsappConfig['whatsapp_phone'],
                'whatsapp_url' => $whatsappUrl,
                'whatsapp_qr_code_url' => $whatsappQrCodeUrl,
            ],
        ], 201);
    }

    #[OA\Get(
        path: '/api/contact/cta',
        summary: 'بيانات قسم الأسئلة الشائعة والدعوة لاتخاذ إجراء في صفحة تواصل معنا (Contact Us — CTA / FAQ Section)',
        description: 'Return the active Contact Us CTA section payload ("إجابات قبل أن تبدأ — أسئلة شائعة") including badge, title, description, cta link, default_item_key, numbered FAQ accordion items (question, answer, is_default, image), and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the contact page or cta section is missing or inactive.',
        tags: ['Contact Us (تواصل معنا)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Contact Us CTA payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 35,
                            'page_slug' => 'contact',
                            'section_key' => 'cta',
                            'badge' => 'إجابات قبل أن تبدأ',
                            'title' => 'أسئلة شائعة',
                            'description' => 'إليك إجابات مختصرة عن التواصل وما يمكنك استكشافه الآن.',
                            'cta' => [
                                'label' => 'شاهد المميزات بالتفصيل',
                                'url' => '/features',
                            ],
                            'image' => 'http://localhost/storage/page-sections/contact-cta.png',
                            'default_item_key' => 'how-to-contact',
                            'items' => [
                                [
                                    'key' => 'how-to-contact',
                                    'question' => 'كيف أتواصل مع فريق صحصح؟',
                                    'answer' => 'يمكنك إرسال رسالتك مباشرة عبر نموذج التواصل في هذه الصفحة، أو التواصل عبر البريد الإلكتروني والهاتف المسجلين في بيانات المنصة، وسيرد عليك فريقنا خلال ساعات العمل.',
                                    'is_default' => true,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'request-demo',
                                    'question' => 'هل أستطيع طلب عرض توضيحي؟',
                                    'answer' => 'نعم، يمكنك اختيار طلب عرض توضيحي من نموذج التواصل وتحديد اسم النشاط وعدد الفروع، وسيقوم فريقنا بترتيب عرض عملي يناسب احتياجك.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                                [
                                    'key' => 'message-details',
                                    'question' => 'ما المعلومات التي أكتبها في الرسالة؟',
                                    'answer' => 'يفضل كتابة اسمك، وسيلة التواصل المناسبة (البريد الإلكتروني أو الهاتف)، طبيعة نشاطك التجاري، وأي وحدة أو استفسار ترغب في معرفته لنتمكن من مساعدتك بأسرع وقت.',
                                    'is_default' => false,
                                    'image' => null,
                                ],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Contact CTA not found or inactive',
                content: new OA\JsonContent(example: ['status' => 'error', 'message' => 'Contact CTA not found.'])
            ),
        ]
    )]
    public function contactCta(): JsonResponse
    {
        $resolved = $this->resolveActivePageSection('contact', 'cta');

        if (! $resolved) {
            return $this->notFoundResponse('Contact CTA not found.');
        }

        return $this->successResponse($this->transformContactCta($resolved['page'], $resolved['section']));
    }

    #[OA\Get(
        path: '/api/pricing-plans',
        summary: 'قائمة باقات الأسعار النشطة',
        description: 'List active pricing plans ordered by sort_order.',
        tags: ['6. Pricing Page (صفحة الأسعار والباقات)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pricing plans list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 2,
                                'name' => 'باقة النمو',
                                'slug' => 'growth',
                                'badge' => 'الأكثر طلباً',
                                'monthly_price' => '3490.00',
                                'yearly_price' => '34900.00',
                                'currency' => 'EGP',
                                'features_list' => ['حتى 15 مستخدماً', 'حتى 5 فروع ومستودعات غير محدودة'],
                                'is_featured' => true,
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function pricingPlans(): JsonResponse
    {
        $plans = PricingPlan::query()
            ->active()
            ->ordered()
            ->get();

        return $this->successResponse($plans);
    }

    #[OA\Get(
        path: '/api/tutorials',
        summary: 'قائمة الشروحات والأدلة التعليمية',
        description: 'List active tutorials ordered by sort_order. Supports optional module_slug, type, and featured filters.',
        tags: ['7. Tutorials Page (صفحة مركز الشروحات)'],
        parameters: [
            new OA\Parameter(name: 'module_slug', in: 'query', required: false, description: 'Filter by module slug', schema: new OA\Schema(type: 'string'), example: 'accounting'),
            new OA\Parameter(name: 'type', in: 'query', required: false, description: 'Filter by content type', schema: new OA\Schema(type: 'string', enum: ['video', 'article', 'guide']), example: 'video'),
            new OA\Parameter(name: 'featured', in: 'query', required: false, description: 'Filter featured tutorials (1 or true)', schema: new OA\Schema(type: 'boolean'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Tutorials list',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 2,
                                'title' => 'شرح عملي لتشغيل شاشة الكاشير وإغلاق الوردية',
                                'slug' => 'pos-shift-closing-video',
                                'type' => 'video',
                                'duration' => '06:30',
                                'thumbnail' => null,
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function tutorials(Request $request): JsonResponse
    {
        $moduleSlug = $request->input('module_slug') ?? $request->input('module');

        $tutorials = Tutorial::query()
            ->active()
            ->ordered()
            ->with('module:id,code,name,slug')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->when(filled($moduleSlug), function ($query) use ($moduleSlug): void {
                $query->whereHas('module', fn ($moduleQuery) => $moduleQuery->where('slug', $moduleSlug));
            })
            ->get()
            ->map(fn (Tutorial $tutorial): array => $this->transformTutorial($tutorial));

        return $this->successResponse($tutorials);
    }

    #[OA\Get(
        path: '/api/settings',
        summary: 'إعدادات الموقع العامة مجمعة حسب المجموعة',
        description: 'Return site settings grouped by group (general, contact, social, seo, branding) with image/boolean/json casting.',
        tags: ['9. Global Settings (الإعدادات العامة)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Grouped settings',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'general' => ['site_name' => 'صحصح ERP', 'default_currency' => 'EGP'],
                            'contact' => ['contact_email' => 'info@sa7sa7.com', 'contact_phone' => '+20 100 000 0000'],
                            'social' => ['social_linkedin' => 'https://linkedin.com/company/sa7sa7'],
                            'seo' => ['seo_default_title' => 'صحصح ERP | نظام إدارة موارد الشركات السحابي'],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function settings(): JsonResponse
    {
        return $this->successResponse($this->groupedSettings());
    }

    #[OA\Post(
        path: '/api/contact-messages',
        summary: 'إرسال رسالة تواصل أو طلب عرض توضيحي أو باقة مخصصة',
        description: 'Rate-limited (10 requests/min). Requires full_name, message, and either email or phone.',
        tags: ['8. Contact Page (صفحة تواصل معنا)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['full_name', 'message'],
                properties: [
                    new OA\Property(property: 'full_name', type: 'string', example: 'أحمد محمد'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'ahmed@example.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '01012345678'),
                    new OA\Property(property: 'company_name', type: 'string', nullable: true, example: 'شركة النجاح'),
                    new OA\Property(property: 'sector_name', type: 'string', nullable: true, example: 'تجارة التجزئة'),
                    new OA\Property(property: 'request_type', type: 'string', enum: ['contact', 'demo_request', 'custom_plan'], example: 'demo_request'),
                    new OA\Property(property: 'message', type: 'string', example: 'نرغب في تجربة النظام لـ 3 فروع.'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Contact message saved with status=new',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم استلام رسالتك بنجاح، سيتواصل معك فريقنا قريباً.',
                        'data' => [
                            'id' => 1,
                            'full_name' => 'أحمد محمد',
                            'email' => 'ahmed@example.com',
                            'phone' => '01012345678',
                            'request_type' => 'demo_request',
                            'status' => 'new',
                        ],
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 429, description: 'Rate limit exceeded (10/min)'),
        ]
    )]
    public function storeContactMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'min:6', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'sector_name' => ['nullable', 'string', 'max:255'],
            'request_type' => ['nullable', 'string', 'in:contact,demo_request,custom_plan'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'] ?? '',
            'phone' => $validated['phone'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'sector_name' => $validated['sector_name'] ?? null,
            'request_type' => $validated['request_type'] ?? 'contact',
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم استلام رسالتك بنجاح، سيتواصل معك فريقنا قريباً.',
            'data' => $contactMessage,
        ], 201);
    }

    #[OA\Get(
        path: '/api/comments',
        summary: 'جلب التعليقات المعتمدة (Approved Comments)',
        description: 'Public endpoint. Returns only comments whose status is approved, ordered from newest to oldest. Pending and rejected comments are never exposed.',
        tags: ['Comments & Reviews'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Approved comments',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            [
                                'id' => 3,
                                'author_name' => 'أحمد محمد',
                                'body' => 'النظام سريع وسهل الاستخدام، أنصح به.',
                                'status' => 'approved',
                                'approved_at' => '2026-11-30T12:00:00.000000Z',
                                'created_at' => '2026-11-30T11:30:00.000000Z',
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function comments(): JsonResponse
    {
        $comments = Comment::query()
            ->approved()
            ->latest()
            ->get()
            ->map(fn (Comment $comment): array => $this->transformComment($comment));

        return $this->successResponse($comments);
    }

    #[OA\Post(
        path: '/api/comments',
        summary: 'إرسال تعليق جديد (يتطلب Bearer Token وتحقق Turnstile)',
        description: 'Requires a valid Sanctum bearer token and Cloudflare Turnstile verification. The comment is stored with status=pending and approved_at=null until a Filament admin approves it in /admin.',
        tags: ['Comments & Reviews'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['body', 'cf_turnstile_response'],
                properties: [
                    new OA\Property(property: 'body', type: 'string', maxLength: 2000, example: 'النظام سريع وسهل الاستخدام، أنصح به.'),
                    new OA\Property(property: 'author_name', type: 'string', maxLength: 255, nullable: true, example: 'أحمد محمد'),
                    new OA\Property(property: 'cf_turnstile_response', type: 'string', description: 'Cloudflare Turnstile token (captcha_token is accepted as an alias)', example: '0xxxxxx...'),
                    new OA\Property(property: 'captcha_token', type: 'string', description: 'Alias of cf_turnstile_response', nullable: true, example: '0xxxxxx...'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Comment queued for moderation',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم استلام تعليقك، وسيظهر بعد مراجعة الإدارة.',
                        'data' => [
                            'id' => 4,
                            'author_name' => 'أحمد محمد',
                            'body' => 'النظام سريع وسهل الاستخدام، أنصح به.',
                            'status' => 'pending',
                            'approved_at' => null,
                            'created_at' => '2026-11-30T13:00:00.000000Z',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid Sanctum token',
                content: new OA\JsonContent(example: ['message' => 'Unauthenticated.'])
            ),
            new OA\Response(
                response: 422,
                description: 'Turnstile verification failed or validation error',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'message' => 'فشل التحقق من أنك لست روبوت (Cloudflare Turnstile).',
                        'errors' => [
                            'cf_turnstile_response' => ['فشل التحقق الأمني، يرجى المحاولة مرة أخرى.'],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function storeComment(Request $request, TurnstileVerifier $turnstile): JsonResponse
    {
        if ($failure = $turnstile->verifyRequest($request)) {
            return $failure;
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'author_name' => ['nullable', 'string', 'max:255'],
        ]);

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'author_name' => $validated['author_name'] ?? $request->user()->name,
            'body' => $validated['body'],
            'status' => 'pending',
            'approved_at' => null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم استلام تعليقك، وسيظهر بعد مراجعة الإدارة.',
            'data' => $this->transformComment($comment),
        ], 201);
    }

    #[OA\Post(
        path: '/api/reviews',
        summary: 'إرسال أو تحديث تقييم النجوم (يتطلب Bearer Token وتحقق Turnstile)',
        description: 'Requires a valid Sanctum bearer token and Cloudflare Turnstile verification. Creates or updates the authenticated user\'s rating (1-5 stars, optional comment) and returns the refreshed rating summary.',
        tags: ['Comments & Reviews'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['rating', 'cf_turnstile_response'],
                properties: [
                    new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
                    new OA\Property(property: 'comment', type: 'string', maxLength: 1500, nullable: true, example: 'تجربة ممتازة لفريقنا.'),
                    new OA\Property(property: 'author_name', type: 'string', maxLength: 255, nullable: true, example: 'أحمد محمد'),
                    new OA\Property(property: 'cf_turnstile_response', type: 'string', description: 'Cloudflare Turnstile token (captcha_token is accepted as an alias)', example: '0xxxxxx...'),
                    new OA\Property(property: 'captcha_token', type: 'string', description: 'Alias of cf_turnstile_response', nullable: true, example: '0xxxxxx...'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Review saved or updated with the latest summary',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم حفظ تقييمك بنجاح.',
                        'data' => [
                            'review' => [
                                'id' => 2,
                                'author_name' => 'أحمد محمد',
                                'rating' => 5,
                                'comment' => 'تجربة ممتازة لفريقنا.',
                                'created_at' => '2026-11-30T13:05:00.000000Z',
                            ],
                            'summary' => [
                                'average_rating' => 4.5,
                                'total_reviews' => 2,
                                'stars_breakdown' => ['5' => 1, '4' => 1, '3' => 0, '2' => 0, '1' => 0],
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid Sanctum token',
                content: new OA\JsonContent(example: ['message' => 'Unauthenticated.'])
            ),
            new OA\Response(
                response: 422,
                description: 'Turnstile verification failed or invalid rating',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'message' => 'فشل التحقق من أنك لست روبوت (Cloudflare Turnstile).',
                        'errors' => [
                            'cf_turnstile_response' => ['فشل التحقق الأمني، يرجى المحاولة مرة أخرى.'],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function storeReview(Request $request, TurnstileVerifier $turnstile): JsonResponse
    {
        if ($failure = $turnstile->verifyRequest($request)) {
            return $failure;
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1500'],
            'author_name' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = $request->user()->id;
        $existing = Review::query()->where('user_id', $userId)->first();

        $review = Review::updateOrCreate(
            ['user_id' => $userId],
            [
                'author_name' => $validated['author_name'] ?? $request->user()->name,
                'rating' => (int) $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'is_approved' => $existing?->is_approved ?? true,
            ]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ تقييمك بنجاح.',
            'data' => [
                'review' => $this->transformReview($review),
                'summary' => $this->ratingSummary(),
            ],
        ], 201);
    }

    #[OA\Get(
        path: '/api/reviews',
        summary: 'ملخص التقييمات وقائمة التقييمات المعتمدة (Rating Summary)',
        description: 'Public endpoint. Returns the average rating, total number of approved reviews, a 5-to-1 star breakdown, and the approved reviews list.',
        tags: ['Comments & Reviews'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Star rating summary and approved reviews',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'average_rating' => 4.5,
                            'total_reviews' => 2,
                            'stars_breakdown' => ['5' => 1, '4' => 1, '3' => 0, '2' => 0, '1' => 0],
                            'reviews' => [
                                [
                                    'id' => 2,
                                    'author_name' => 'أحمد محمد',
                                    'rating' => 5,
                                    'comment' => 'تجربة ممتازة لفريقنا.',
                                    'created_at' => '2026-11-30T13:05:00.000000Z',
                                ],
                            ],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function reviews(): JsonResponse
    {
        return $this->successResponse($this->ratingSummary());
    }

    /**
     * @return array<string, mixed>
     */
    private function transformComment(Comment $comment): array
    {
        return [
            'id' => $comment->id,
            'author_name' => $comment->author_name ?: ($comment->user?->name ?? 'زائر'),
            'body' => $comment->body,
            'status' => $comment->status,
            'approved_at' => $comment->approved_at?->toISOString(),
            'created_at' => $comment->created_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transformReview(Review $review): array
    {
        return [
            'id' => $review->id,
            'author_name' => $review->author_name ?: ($review->user?->name ?? 'زائر'),
            'rating' => (int) $review->rating,
            'comment' => $review->comment,
            'created_at' => $review->created_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function ratingSummary(): array
    {
        $reviews = Review::query()->approved()->latest()->get();

        $starsBreakdown = array_fill_keys(['5', '4', '3', '2', '1'], 0);

        foreach ($reviews as $review) {
            $key = (string) (int) $review->rating;

            if (array_key_exists($key, $starsBreakdown)) {
                $starsBreakdown[$key]++;
            }
        }

        $totalReviews = $reviews->count();

        return [
            'average_rating' => $totalReviews > 0
                ? round((float) $reviews->avg('rating'), 2)
                : 0,
            'total_reviews' => $totalReviews,
            'stars_breakdown' => $starsBreakdown,
            'reviews' => $reviews->map(fn (Review $review): array => $this->transformReview($review))->all(),
        ];
    }

    private function successResponse(mixed $data): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    private function notFoundResponse(string $message): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], 404);
    }

    private function groupedSettings(): Collection
    {
        return Setting::query()
            ->where('group', '!=', 'whatsbot')
            ->where('key', 'not like', 'whatsbot_%')
            ->orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group')
            ->map(fn (Collection $items) => $items->mapWithKeys(fn (Setting $setting) => [
                $setting->key => match ($setting->type) {
                    'json' => json_decode((string) $setting->value, true),
                    'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                    'image' => $this->resolveMediaUrl($setting->value),
                    default => $setting->value,
                },
            ]));
    }

    /**
     * Build the structured Home Hero payload from the home page and hero section.
     *
     * @return array<string, mixed>
     */
    private function transformHomeHero(Page $homePage, PageSection $heroSection): array
    {
        $itemsByKey = collect($heroSection->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $highlighted = $itemsByKey->get('highlighted_text', []);
        $secondaryCta = $itemsByKey->get('secondary_cta', []);
        $posCard = $itemsByKey->get('pos', []);
        $inventoryCard = $itemsByKey->get('inventory', []);
        $permissionsCard = $itemsByKey->get('permissions', []);

        $rawDescription = filled($heroSection->content)
            ? $heroSection->content
            : $homePage->hero_subtitle;

        $description = filled($rawDescription)
            ? trim(html_entity_decode(strip_tags((string) $rawDescription), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            : null;

        return [
            'id' => $heroSection->id,
            'section_key' => $heroSection->section_key,
            'badge' => filled($heroSection->subtitle) ? $heroSection->subtitle : $homePage->subtitle,
            'title' => filled($heroSection->title) ? $heroSection->title : $homePage->hero_title,
            'highlighted_text' => $highlighted['title'] ?? null,
            'description' => $description,
            'image' => $this->resolveMediaUrl($heroSection->image) ?? $this->resolveMediaUrl($homePage->hero_image),
            'primary_cta' => [
                'label' => filled($heroSection->cta_text) ? $heroSection->cta_text : $homePage->cta_text,
                'url' => filled($heroSection->cta_url) ? $heroSection->cta_url : $homePage->cta_url,
            ],
            'secondary_cta' => [
                'label' => $secondaryCta['title'] ?? null,
                'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? null),
            ],
            'preview' => [
                'pos' => [
                    'title' => $posCard['title'] ?? 'شاشة الكاشير ونقطة البيع الحية (POS)',
                    'description' => $posCard['description'] ?? null,
                    'icon' => $this->resolveIcon($posCard['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($posCard['image'] ?? null),
                ],
                'inventory' => [
                    'title' => $inventoryCard['title'] ?? 'المخزون',
                    'description' => $inventoryCard['description'] ?? null,
                    'icon' => $this->resolveIcon($inventoryCard['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($inventoryCard['image'] ?? null),
                    'toggles' => array_values($inventoryCard['tags'] ?? $inventoryCard['toggles'] ?? []),
                ],
                'permissions' => [
                    'title' => $permissionsCard['title'] ?? 'الصلاحيات',
                    'description' => $permissionsCard['description'] ?? null,
                    'icon' => $this->resolveIcon($permissionsCard['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($permissionsCard['image'] ?? null),
                    'roles' => array_values($permissionsCard['tags'] ?? $permissionsCard['roles'] ?? []),
                ],
            ],
        ];
    }

    /**
     * Build the structured Home Modules Hub payload from the modules_hub section and active modules.
     *
     * @param  Collection<int, array<string, mixed>>  $modules
     * @return array<string, mixed>
     */
    private function transformModulesHub(PageSection $section, Collection $modules): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $badgeItem = $itemsByKey->get('badge', []);
        $centerItem = $itemsByKey->get('center_label', []);
        $aiCalloutItem = $itemsByKey->get('ai_callout', []);

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'badge' => $badgeItem['title'] ?? 'منصة واحدة',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'center_label' => $centerItem['title'] ?? 'صحصح ERP',
            'ai_callout' => [
                'badge' => $aiCalloutItem['badge'] ?? 'تحليل ونتائج أذكى بالـ AI',
                'title' => $aiCalloutItem['title'] ?? '✦ تحليل ونتائج أذكى بالـ AI',
                'subtitle' => $aiCalloutItem['description'] ?? ($aiCalloutItem['subtitle'] ?? 'قرارات أوضح من بياناتك'),
                'icon' => $this->resolveIcon($aiCalloutItem['icon'] ?? null),
                'image' => $this->resolveMediaUrl($aiCalloutItem['image'] ?? null),
                'highlighted_module_slug' => $aiCalloutItem['highlighted_module_slug'] ?? 'reports-ai',
            ],
            'modules' => $modules->values()->all(),
        ];
    }

    /**
     * Resolve an active section from the active home page.
     *
     * @return array{page: Page, section: PageSection}|null
     */
    private function resolveActiveHomeSection(string $sectionKey): ?array
    {
        return $this->resolveActivePageSection('home', $sectionKey);
    }

    /**
     * Resolve an active section from an active CMS page by slug.
     *
     * @return array{page: Page, section: PageSection}|null
     */
    private function resolveActivePageSection(string $pageSlug, string $sectionKey): ?array
    {
        $page = Page::query()
            ->active()
            ->where('slug', $pageSlug)
            ->first();

        if (! $page) {
            return null;
        }

        $section = $page->sections()
            ->active()
            ->where('section_key', $sectionKey)
            ->first();

        if (! $section) {
            return null;
        }

        return ['page' => $page, 'section' => $section];
    }

    /**
     * Build the Home Detailed Modules Showcase payload with per-tab media URLs.
     *
     * @param  Collection<string, Module>  $modulesBySlug
     * @return array<string, mixed>
     */
    private function transformModulesShowcase(PageSection $section, Collection $modulesBySlug): array
    {
        $tabs = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->map(fn (array $item): array => $this->transformShowcaseTab($item, $modulesBySlug))
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'tabs' => $tabs,
        ];
    }

    /**
     * Build a single showcase tab payload with resolved public storage image URLs.
     *
     * @param  array<string, mixed>  $item
     * @param  Collection<string, Module>  $modulesBySlug
     * @return array<string, mixed>
     */
    private function transformShowcaseTab(array $item, Collection $modulesBySlug): array
    {
        $tabKey = (string) ($item['key'] ?? '');
        $moduleSlug = self::SHOWCASE_MODULE_SLUG_MAP[$tabKey] ?? $tabKey;
        $fallbackModuleImage = $modulesBySlug->get($moduleSlug)?->image;
        $resolvedImage = $this->resolveMediaUrl($item['image'] ?? null) ?? $this->resolveMediaUrl($fallbackModuleImage);

        return [
            'key' => $tabKey,
            'tab_label' => $item['tab_label'] ?? ($item['title'] ?? ''),
            'badge' => $item['badge'] ?? null,
            'title' => $item['title'] ?? '',
            'description' => $item['description'] ?? null,
            'features' => array_values($item['features'] ?? []),
            'primary_cta' => [
                'label' => $item['cta_label'] ?? 'احجز ديمو لهذه الشاشة',
                'url' => $item['url'] ?? ('/contact?type=demo_request&module=' . $tabKey),
            ],
            'secondary_button' => $item['secondary_button'] ?? null,
            'show_enlarge_button' => (bool) ($item['show_enlarge_button'] ?? false),
            'image' => $resolvedImage,
            'image_url' => $resolvedImage,
            'preview' => [
                'url_bar' => $item['url_bar'] ?? ('sa7sa7.com/app/' . $tabKey),
                'live_badge' => $item['live_badge'] ?? 'نظام حي',
                'footer_caption' => $item['footer_caption'] ?? null,
                'image' => $resolvedImage,
            ],
        ];
    }

    /**
     * Build the Home Workflow Sync payload from the workflow_sync section.
     *
     * @return array<string, mixed>
     */
    private function transformWorkflowSync(PageSection $section): array
    {
        $flows = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->map(fn (array $item): array => $this->transformWorkflowFlow($item))
            ->values();

        $defaultFlow = $flows->firstWhere('is_default', true)['key']
            ?? ($flows->first()['key'] ?? 'sales');

        $rawBadge = filled($section->content) ? $section->content : 'ترابط كامل';
        $badge = trim(html_entity_decode(strip_tags((string) $rawBadge), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'badge' => $badge !== '' ? $badge : 'ترابط كامل',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'default_flow' => $defaultFlow,
            'flows' => $flows->all(),
        ];
    }

    /**
     * Transform a single workflow flow tab and its connected steps.
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function transformWorkflowFlow(array $item): array
    {
        $steps = collect($item['steps'] ?? [])
            ->filter(fn (mixed $step): bool => is_array($step))
            ->values()
            ->map(function (array $step, int $index): array {
                $position = $index + 1;

                return [
                    'step_number' => filled($step['step_number'] ?? null)
                        ? (string) $step['step_number']
                        : str_pad((string) $position, 2, '0', STR_PAD_LEFT),
                    'step_label' => $step['step_label'] ?? ('خطوة ' . $position),
                    'title' => $step['title'] ?? '',
                    'description' => $step['description'] ?? null,
                    'icon' => $this->resolveIcon($step['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($step['image'] ?? null),
                ];
            })
            ->all();

        return [
            'key' => (string) ($item['key'] ?? ''),
            'tab_label' => $item['tab_label'] ?? ($item['title'] ?? ''),
            'title' => $item['title'] ?? ($item['tab_label'] ?? ''),
            'description' => $item['description'] ?? null,
            'is_default' => (bool) ($item['is_default'] ?? false),
            'icon' => $this->resolveIcon($item['icon'] ?? null),
            'image' => $this->resolveMediaUrl($item['image'] ?? null),
            'steps' => $steps,
        ];
    }

    /**
     * Build the Home Sectors Showcase payload with per-sector resolved image URLs.
     *
     * @param  Collection<string, Sector>  $sectorsBySlug
     * @return array<string, mixed>
     */
    private function transformSectorsShowcase(PageSection $section, Collection $sectorsBySlug): array
    {
        $badge = $this->plainText($section->content);

        $sectors = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['slug'] ?? ($item['key'] ?? null)))
            ->map(function (array $item) use ($sectorsBySlug): array {
                $slug = (string) ($item['slug'] ?? $item['key']);
                $key = (string) ($item['key'] ?? $slug);
                $fallbackSectorImage = $sectorsBySlug->get($slug)?->image;

                return [
                    'key' => $key,
                    'slug' => $slug,
                    'name' => $item['name'] ?? ($item['title'] ?? ''),
                    'preview_title' => $item['preview_title'] ?? null,
                    'description' => $item['description'] ?? null,
                    'highlights' => array_values($item['highlights'] ?? []),
                    'icon' => $this->resolveIcon($item['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($item['image'] ?? null) ?? $this->resolveMediaUrl($fallbackSectorImage),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'القطاعات',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'sectors' => $sectors,
        ];
    }

    /**
     * Build the Home "Why sa7sa7?" payload with numbered items and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformWhySa7sa7(PageSection $section): array
    {
        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->map(function (array $item, int $index): array {
                $position = $index + 1;

                return [
                    'number' => filled($item['number'] ?? null)
                        ? (string) $item['number']
                        : str_pad((string) $position, 2, '0', STR_PAD_LEFT),
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? null,
                    'icon' => $this->resolveIcon($item['icon'] ?? null),
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'ليه صحصح؟',
            'title' => $section->title,
            'image' => $this->resolveMediaUrl($section->image),
            'cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
            'items' => $items,
        ];
    }

    /**
     * Build the Home Tech & Security payload with visual_image and per-item image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformTechSecurity(PageSection $section): array
    {
        $badge = $this->plainText($section->content);
        $visualImage = $this->resolveMediaUrl($section->image);

        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->map(fn (array $item): array => [
                'title' => $item['title'] ?? '',
                'subtitle' => $item['subtitle'] ?? ($item['description'] ?? null),
                'icon' => $this->resolveIcon($item['icon'] ?? null),
                'image' => $this->resolveMediaUrl($item['image'] ?? null),
            ])
            ->all();

        return [
            'id' => $section->id,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'التقنية والأمان',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'visual_image' => $visualImage,
            'image' => $visualImage,
            'cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
            'items' => $items,
        ];
    }

    /**
     * Build the Advantages Hero payload from the advantages page and hero section.
     *
     * @return array<string, mixed>
     */
    private function transformAdvantagesHero(Page $page, PageSection $section): array
    {
        return $this->buildPageHeroPayload($page, $section, includeTicker: true, includeFloatingBadges: true);
    }

    /**
     * Build the Solutions Hero payload from the solutions page and hero section.
     *
     * @return array<string, mixed>
     */
    private function transformSolutionsHero(Page $page, PageSection $section): array
    {
        return $this->buildPageHeroPayload($page, $section, includeTicker: false, includeFloatingBadges: false);
    }

    /**
     * Build the Sectors Hero payload from the sectors page and hero section.
     *
     * @return array<string, mixed>
     */
    private function transformSectorsHero(Page $page, PageSection $section): array
    {
        return $this->buildPageHeroPayload($page, $section, includeTicker: false, includeFloatingBadges: false, imageOnlyPreview: true);
    }

    /**
     * Build the Pricing Hero payload with floating plans and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformPricingHero(Page $page, PageSection $section): array
    {
        return $this->buildPageHeroPayload(
            $page,
            $section,
            includeTicker: false,
            includeFloatingBadges: false,
            imageOnlyPreview: true,
            includeFloatingPlans: true
        );
    }

    /**
     * Build the About Us Hero payload with highlights, floating cards, preview window metadata, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAboutHero(Page $page, PageSection $section): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $highlighted = $itemsByKey->get('highlighted_text', []);
        $secondaryCta = $itemsByKey->get('secondary_cta', []);
        $highlightsItem = $itemsByKey->get('highlights', []);
        $preview = $itemsByKey->get('preview', []);

        $rawDescription = filled($section->content)
            ? $section->content
            : $page->hero_subtitle;

        $floatingCards = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item)
                && filled($item['key'] ?? null)
                && ! in_array($item['key'], ['highlighted_text', 'secondary_cta', 'highlights', 'preview', 'ticker_items'], true))
            ->map(fn (array $item): array => [
                'key' => (string) $item['key'],
                'title' => $item['title'] ?? '',
                'subtitle' => filled($item['subtitle'] ?? null)
                    ? (string) $item['subtitle']
                    : ($item['description'] ?? null),
            ])
            ->values()
            ->all();

        $windowTitle = $preview['window_title'] ?? ($preview['title'] ?? null);
        $windowSubtitle = $preview['window_subtitle'] ?? ($preview['subtitle'] ?? ($preview['description'] ?? null));

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : $page->subtitle,
            'title' => filled($section->title) ? $section->title : $page->hero_title,
            'highlighted_text' => $highlighted['title'] ?? null,
            'description' => $this->plainText($rawDescription),
            'image' => $this->resolveMediaUrl($section->image) ?? $this->resolveMediaUrl($page->hero_image),
            'primary_cta' => [
                'label' => filled($section->cta_text) ? $section->cta_text : $page->cta_text,
                'url' => filled($section->cta_url) ? $section->cta_url : $page->cta_url,
            ],
            'secondary_cta' => [
                'label' => $secondaryCta['title'] ?? null,
                'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? null),
            ],
            'highlights' => $this->cleanStringList($highlightsItem['tags'] ?? ($highlightsItem['items'] ?? null)),
            'floating_cards' => $floatingCards,
            'preview' => [
                'window_title' => filled($windowTitle) ? (string) $windowTitle : 'صحصح ERP',
                'window_subtitle' => filled($windowSubtitle) ? (string) $windowSubtitle : 'لوحة التحكم',
                'image' => $this->resolveMediaUrl($preview['image'] ?? null),
            ],
        ];
    }

    /**
     * Build the About Us Our Story payload with paragraphs, CTA, visual orbit items, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAboutOurStory(Page $page, PageSection $section): array
    {
        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values();

        $visual = $items->first(fn (array $item): bool => ($item['key'] ?? null) === 'visual') ?? [];

        $paragraphs = $items
            ->filter(fn (array $item): bool => ($item['key'] ?? null) !== 'visual')
            ->map(function (array $item): ?string {
                $text = filled($item['description'] ?? null)
                    ? $this->plainText((string) $item['description'])
                    : $this->plainText((string) ($item['title'] ?? ''));

                return filled($text) ? $text : null;
            })
            ->filter()
            ->values()
            ->all();

        if ($paragraphs === [] && filled($section->content)) {
            $fallback = $this->plainText($section->content);

            if (filled($fallback)) {
                $paragraphs = preg_split('/\R+/u', $fallback, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            }
        }

        $centerTitle = $visual['center_title'] ?? ($visual['title'] ?? null);
        $centerSubtitle = $visual['center_subtitle'] ?? ($visual['subtitle'] ?? ($visual['description'] ?? null));

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'حكايتنا',
            'title' => $section->title,
            'paragraphs' => $paragraphs,
            'cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
            'image' => $this->resolveMediaUrl($section->image),
            'visual' => [
                'center_title' => filled($centerTitle) ? (string) $centerTitle : 'منظومة واحدة',
                'center_subtitle' => filled($centerSubtitle) ? (string) $centerSubtitle : 'صحصح ERP',
                'orbit_items' => $this->cleanStringList($visual['tags'] ?? ($visual['orbit_items'] ?? null)),
                'image' => $this->resolveMediaUrl($visual['image'] ?? null),
            ],
        ];
    }

    /**
     * Build the About Us Our Vision payload with pillars, connected nodes, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAboutOurVision(Page $page, PageSection $section): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $pillars = $itemsByKey->get('pillars', []);
        $visual = $itemsByKey->get('visual', []);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'رؤيتنا',
            'title' => $section->title,
            'description' => $this->plainText($section->content),
            'pillars' => $this->cleanStringList($pillars['tags'] ?? ($pillars['pillars'] ?? null)),
            'image' => $this->resolveMediaUrl($section->image),
            'visual' => [
                'connected_nodes' => $this->cleanStringList($visual['tags'] ?? ($visual['connected_nodes'] ?? null)),
                'image' => $this->resolveMediaUrl($visual['image'] ?? null),
            ],
        ];
    }

    /**
     * Build the About Us Our Mission payload with numbered mission cards and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAboutOurMission(Page $page, PageSection $section): array
    {
        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->map(function (array $item, int $index): array {
                $position = $index + 1;
                $stepNumber = filled($item['step_number'] ?? null)
                    ? (string) $item['step_number']
                    : str_pad((string) $position, 2, '0', STR_PAD_LEFT);
                $key = filled($item['key'] ?? null)
                    ? (string) $item['key']
                    : 'mission-' . $position;

                return [
                    'step_number' => $stepNumber,
                    'key' => $key,
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? null,
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'رسالتنا',
            'title' => $section->title,
            'description' => $this->plainText($section->content),
            'image' => $this->resolveMediaUrl($section->image),
            'items' => $items,
        ];
    }

    /**
     * Build the About Us Core Values payload with compass card, 6 numbered items, footer text, CTA, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAboutValues(Page $page, PageSection $section): array
    {
        $rawItems = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values();

        $compassItem = $rawItems->first(fn (array $item): bool => ($item['key'] ?? null) === 'compass') ?? [];
        $footerItem = $rawItems->first(fn (array $item): bool => ($item['key'] ?? null) === 'footer_text') ?? [];

        $items = $rawItems
            ->filter(fn (array $item): bool => ! in_array($item['key'] ?? null, ['compass', 'footer_text'], true))
            ->values()
            ->map(function (array $item, int $index): array {
                $position = $index + 1;
                $stepNumber = filled($item['step_number'] ?? null)
                    ? (string) $item['step_number']
                    : str_pad((string) $position, 2, '0', STR_PAD_LEFT);
                $key = filled($item['key'] ?? null)
                    ? (string) $item['key']
                    : 'value-' . $position;
                $tag = filled($item['badge'] ?? null)
                    ? (string) $item['badge']
                    : ($item['tag'] ?? null);

                return [
                    'step_number' => $stepNumber,
                    'key' => $key,
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? null,
                    'tag' => filled($tag) ? (string) $tag : null,
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        $footerText = filled($footerItem['description'] ?? null)
            ? $this->plainText((string) $footerItem['description'])
            : (filled($footerItem['title'] ?? null) ? $this->plainText((string) $footerItem['title']) : null);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'المبادئ اللي بنبني عليها صحصح',
            'title' => $section->title,
            'description' => $this->plainText($section->content),
            'image' => $this->resolveMediaUrl($section->image),
            'compass' => [
                'title' => filled($compassItem['title'] ?? null) ? (string) $compassItem['title'] : 'بوصلة صحصح',
                'description' => $compassItem['description'] ?? null,
                'image' => $this->resolveMediaUrl($compassItem['image'] ?? null),
            ],
            'items' => $items,
            'footer_text' => filled($footerText) ? $footerText : 'من مبادئ واضحة إلى تجربة عمل أكثر ترابطاً',
            'cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
        ];
    }

    /**
     * Build the Contact Us Hero payload with note, floating cards, preview metadata, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformContactHero(Page $page, PageSection $section): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $highlighted = $itemsByKey->get('highlighted_text', []);
        $secondaryCta = $itemsByKey->get('secondary_cta', []);
        $note = $itemsByKey->get('note', []);
        $preview = $itemsByKey->get('preview', []);

        $rawDescription = filled($section->content)
            ? $section->content
            : $page->hero_subtitle;

        $floatingCards = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item)
                && filled($item['key'] ?? null)
                && ! in_array($item['key'], ['highlighted_text', 'secondary_cta', 'note', 'highlights', 'preview', 'ticker_items'], true))
            ->map(fn (array $item): array => [
                'key' => (string) $item['key'],
                'title' => $item['title'] ?? '',
                'subtitle' => filled($item['subtitle'] ?? null)
                    ? (string) $item['subtitle']
                    : ($item['description'] ?? null),
                'icon' => $this->resolveIcon($item['icon'] ?? null),
            ])
            ->values()
            ->all();

        $windowTitle = $preview['window_title'] ?? ($preview['title'] ?? null);
        $footerText = $preview['footer_caption'] ?? ($preview['description'] ?? null);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : $page->subtitle,
            'title' => filled($section->title) ? $section->title : $page->hero_title,
            'highlighted_text' => $highlighted['title'] ?? null,
            'description' => $this->plainText($rawDescription),
            'image' => $this->resolveMediaUrl($section->image) ?? $this->resolveMediaUrl($page->hero_image),
            'primary_cta' => [
                'label' => filled($section->cta_text) ? $section->cta_text : $page->cta_text,
                'url' => filled($section->cta_url) ? $section->cta_url : $page->cta_url,
            ],
            'secondary_cta' => [
                'label' => $secondaryCta['title'] ?? null,
                'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? null),
            ],
            'note' => filled($note['title'] ?? null) ? (string) $note['title'] : ($note['description'] ?? null),
            'floating_cards' => $floatingCards,
            'preview' => [
                'window_title' => filled($windowTitle) ? (string) $windowTitle : 'مساحة عملك تبدأ من هنا',
                'footer_text' => filled($footerText) ? (string) $footerText : 'منظومة واحدة لإدارة تفاصيل العمل',
                'image' => $this->resolveMediaUrl($preview['image'] ?? null),
            ],
        ];
    }

    /**
     * Build the Contact Us CTA / FAQ payload with CTA link, FAQ accordion items, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformContactCta(Page $page, PageSection $section): array
    {
        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['title'] ?? ($item['question'] ?? null)))
            ->values()
            ->map(function (array $item, int $index): array {
                $key = filled($item['key'] ?? null)
                    ? (string) $item['key']
                    : 'faq-' . ($index + 1);

                return [
                    'key' => $key,
                    'question' => $item['title'] ?? ($item['question'] ?? ''),
                    'answer' => $item['description'] ?? ($item['answer'] ?? ''),
                    'is_default' => (bool) ($item['is_default'] ?? false),
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        $defaultItem = collect($items)->firstWhere('is_default', true);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'إجابات قبل أن تبدأ',
            'title' => $section->title,
            'description' => $this->plainText($section->content),
            'cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
            'image' => $this->resolveMediaUrl($section->image),
            'default_item_key' => $defaultItem['key'] ?? ($items[0]['key'] ?? null),
            'items' => $items,
        ];
    }

    /**
     * Build the Contact Us Inquiry Form payload with copy, form fields, WhatsApp config, and resolved image URL.
     *
     * @return array<string, mixed>
     */
    private function transformContactInquiryForm(Page $page, PageSection $section): array
    {
        $items = is_array($section->items) ? $section->items : [];
        $whatsappConfig = $this->resolveContactWhatsappConfig($section);

        $formHeader = is_array($items['form_header'] ?? null) ? $items['form_header'] : [];
        $sideCard = is_array($items['side_card'] ?? null) ? $items['side_card'] : [];
        $bottomLink = is_array($items['bottom_link'] ?? null) ? $items['bottom_link'] : [];

        $inquiryTypes = is_array($items['inquiry_types'] ?? null) && $items['inquiry_types'] !== []
            ? array_values(array_filter(array_map('strval', $items['inquiry_types']), fn (string $type): bool => $type !== ''))
            : [
                'استفسار عام',
                'طلب عرض توضيحي (Demo)',
                'الأسعار والباقات',
                'الدعم الفني',
            ];

        $fields = is_array($items['fields'] ?? null) && $items['fields'] !== []
            ? array_values(array_map(fn (array $field): array => [
                'key' => (string) ($field['key'] ?? ''),
                'label' => (string) ($field['label'] ?? ''),
                'placeholder' => $field['placeholder'] ?? null,
                'type' => (string) ($field['type'] ?? 'text'),
                'required' => (bool) ($field['required'] ?? false),
                'in_quick_form' => (bool) ($field['in_quick_form'] ?? false),
            ], array_filter($items['fields'], fn (mixed $field): bool => is_array($field) && filled($field['key'] ?? null))))
            : $this->defaultInquiryFields();

        $baseWhatsappUrl = 'https://wa.me/' . $whatsappConfig['whatsapp_number_clean'];

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : 'تواصل مع فريق صحصح',
            'quick_badge' => filled($items['quick_badge'] ?? null) ? (string) $items['quick_badge'] : 'نموذج استشارة سريع',
            'title' => filled($section->title) ? $section->title : 'خلينا نفهم احتياجك.',
            'description' => $this->plainText($section->content) ?? 'املأ النموذج بالتفاصيل التي تناسبك. يمكنك السؤال عن النظام، الوحدات، الأسعار أو طريقة ملاءمته لعملك.',
            'form_header' => [
                'step' => filled($formHeader['step'] ?? null) ? (string) $formHeader['step'] : '01',
                'title' => filled($formHeader['title'] ?? null) ? (string) $formHeader['title'] : 'أرسل استفسارك',
                'subtitle' => filled($formHeader['subtitle'] ?? null) ? (string) $formHeader['subtitle'] : 'الحقول المعلمة بنجمة مطلوبة.',
                'quick_title' => filled($formHeader['quick_title'] ?? null) ? (string) $formHeader['quick_title'] : 'أرسل استفسارك وسنعاود الاتصال بك فوراً',
            ],
            'side_card' => [
                'title' => filled($sideCard['title'] ?? null) ? (string) $sideCard['title'] : 'رسالتك تبدأ الحوار',
                'description' => filled($sideCard['description'] ?? null) ? (string) $sideCard['description'] : 'كلما شاركتنا معلومات أكثر عن نشاطك، أصبح من الأسهل توجيه النقاش إلى النقاط المهمة لك.',
            ],
            'info_notice' => filled($items['info_notice'] ?? null) ? (string) $items['info_notice'] : 'تواصل مباشرة عبر النموذج أو عبر الواتساب وسيتم الرد عليك في أسرع وقت.',
            'bottom_link' => [
                'label' => filled($bottomLink['label'] ?? null) ? (string) $bottomLink['label'] : 'استكشف القطاعات التي يخدمها صحصح',
                'url' => filled($bottomLink['url'] ?? null) ? (string) $bottomLink['url'] : ($section->cta_url ?: '/sectors'),
            ],
            'submit_button_label' => filled($items['submit_button_label'] ?? null) ? (string) $items['submit_button_label'] : ($section->cta_text ?: 'إرسال الاستفسار والتواصل عبر الواتساب'),
            'secondary_submit_label' => filled($items['secondary_submit_label'] ?? null) ? (string) $items['secondary_submit_label'] : 'إرسال الاستفسار',
            'whatsapp_phone' => $whatsappConfig['whatsapp_phone'],
            'whatsapp_number_clean' => $whatsappConfig['whatsapp_number_clean'],
            'whatsapp_template' => $whatsappConfig['whatsapp_template'],
            'base_whatsapp_url' => $baseWhatsappUrl,
            'whatsapp_qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($baseWhatsappUrl),
            'inquiry_types' => $inquiryTypes,
            'fields' => $fields,
            'image' => $this->resolveMediaUrl($section->image),
        ];
    }

    /**
     * Resolve WhatsApp phone, digits-only number, and message template from the inquiry_form section with safe fallbacks.
     *
     * @return array{whatsapp_phone: string, whatsapp_number_clean: string, whatsapp_template: string}
     */
    private function resolveContactWhatsappConfig(?PageSection $section): array
    {
        $items = is_array($section?->items) ? $section->items : [];

        $whatsappPhone = filled($items['whatsapp_phone'] ?? null)
            ? trim((string) $items['whatsapp_phone'])
            : '+20 12 88863631';

        $cleanPhone = preg_replace('/\D+/', '', $whatsappPhone) ?: '201288863631';

        $whatsappTemplate = filled($items['whatsapp_template'] ?? null)
            ? (string) $items['whatsapp_template']
            : "انا اسمى {name} \nموضوع رسالتى هو {message}";

        return [
            'whatsapp_phone' => $whatsappPhone,
            'whatsapp_number_clean' => $cleanPhone,
            'whatsapp_template' => $whatsappTemplate,
        ];
    }

    /**
     * Default dynamic field definitions for quick and full inquiry forms.
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultInquiryFields(): array
    {
        return [
            [
                'key' => 'name',
                'label' => 'الاسم الكامل',
                'placeholder' => 'اكتب اسمك الكامل',
                'type' => 'text',
                'required' => true,
                'in_quick_form' => true,
            ],
            [
                'key' => 'phone',
                'label' => 'رقم الهاتف / الواتساب',
                'placeholder' => 'مثال: 01012345678',
                'type' => 'tel',
                'required' => true,
                'in_quick_form' => true,
            ],
            [
                'key' => 'message',
                'label' => 'تفاصيل الاستفسار / الرسالة',
                'placeholder' => 'اكتب استفسارك أو تفاصيل نشاطك (اختياري)...',
                'type' => 'textarea',
                'required' => false,
                'in_quick_form' => true,
            ],
            [
                'key' => 'email',
                'label' => 'البريد الإلكتروني',
                'placeholder' => 'name@company.com',
                'type' => 'email',
                'required' => false,
                'in_quick_form' => false,
            ],
            [
                'key' => 'business_name',
                'label' => 'اسم النشاط / الشركة',
                'placeholder' => 'اكتب اسم شركتك أو نشاطك',
                'type' => 'text',
                'required' => false,
                'in_quick_form' => false,
            ],
            [
                'key' => 'inquiry_type',
                'label' => 'نوع الاستفسار',
                'placeholder' => 'اختر نوع الاستفسار',
                'type' => 'select',
                'required' => false,
                'in_quick_form' => false,
            ],
            [
                'key' => 'subject',
                'label' => 'موضوع الرسالة',
                'placeholder' => 'عنوان مختصر للاستفسار',
                'type' => 'text',
                'required' => false,
                'in_quick_form' => false,
            ],
        ];
    }

    /**
     * Build the Pricing Plans section payload with 4 plan cards, numeric prices, CTAs, disclaimer, and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformPricingPlans(Page $page, PageSection $section): array
    {
        $disclaimer = $this->plainText($section->content);

        $plans = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->map(function (array $item): array {
                $key = (string) $item['key'];
                $rawPriceNumber = $item['price_number'] ?? null;
                $priceNumber = is_numeric($rawPriceNumber) ? 0 + $rawPriceNumber : null;

                return [
                    'key' => $key,
                    'title' => $item['title'] ?? '',
                    'short_description' => $item['description'] ?? null,
                    'price_label' => filled($item['price_label'] ?? null) ? (string) $item['price_label'] : 'السعر عند الطلب',
                    'price_number' => $priceNumber,
                    'price_subtitle' => $item['price_subtitle'] ?? 'تفاصيل الاشتراك في العرض التوضيحي',
                    'currency' => filled($item['currency'] ?? null) ? (string) $item['currency'] : 'EGP',
                    'billing_cycle' => filled($item['billing_cycle'] ?? null) ? (string) $item['billing_cycle'] : 'custom',
                    'features' => $this->cleanStringList($item['features'] ?? null),
                    'cta' => [
                        'label' => $item['cta_label'] ?? 'اطلب تفاصيل الباقة',
                        'url' => $item['url'] ?? ('/contact?type=plan_inquiry&plan=' . $key),
                    ],
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->cta_text) ? $section->cta_text : 'الباقات',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'disclaimer' => $disclaimer,
            'image' => $this->resolveMediaUrl($section->image),
            'plans' => $plans,
        ];
    }

    /**
     * Build the Pricing Plans Comparison payload with column headers, 13 comparison rows, and image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformPricingComparison(Page $page, PageSection $section): array
    {
        $items = $section->items ?? [];
        $rawColumns = is_array($items['columns'] ?? null) ? $items['columns'] : [];
        $rawRows = is_array($items['rows'] ?? null) ? $items['rows'] : $items;

        $badge = $this->plainText($section->content) ?? $section->cta_text;

        $rows = collect($rawRows)
            ->filter(fn (mixed $row): bool => is_array($row) && filled($row['key'] ?? null))
            ->map(function (array $row): array {
                $rowValues = is_array($row['values'] ?? null) ? $row['values'] : [];

                return [
                    'key' => (string) $row['key'],
                    'title' => $row['title'] ?? '',
                    'subtitle' => $row['subtitle'] ?? null,
                    'values' => [
                        'starter' => $this->normalizeComparisonValue($rowValues['starter'] ?? false),
                        'advanced' => $this->normalizeComparisonValue($rowValues['advanced'] ?? false),
                        'business' => $this->normalizeComparisonValue($rowValues['business'] ?? false),
                        'enterprise' => $this->normalizeComparisonValue($rowValues['enterprise'] ?? false),
                    ],
                    'image' => $this->resolveMediaUrl($row['image'] ?? null),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'مقارنة الباقات',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'columns' => [
                'starter' => filled($rawColumns['starter'] ?? null) ? (string) $rawColumns['starter'] : 'الباقة الأولى',
                'advanced' => filled($rawColumns['advanced'] ?? null) ? (string) $rawColumns['advanced'] : 'الباقة المتقدمة',
                'business' => filled($rawColumns['business'] ?? null) ? (string) $rawColumns['business'] : 'باقة الأعمال',
                'enterprise' => filled($rawColumns['enterprise'] ?? null) ? (string) $rawColumns['enterprise'] : 'باقة المؤسسات',
            ],
            'rows' => $rows,
        ];
    }

    private function normalizeComparisonValue(mixed $value): bool|string
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if (strtolower($trimmed) === 'true') {
                return true;
            }

            if (strtolower($trimmed) === 'false' || $trimmed === '') {
                return false;
            }

            return $trimmed;
        }

        return (bool) $value;
    }

    /**
     * Build the Pricing FAQ section payload with ordered accordion questions/answers and image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformPricingFaq(Page $page, PageSection $section): array
    {
        $badge = $this->plainText($section->content) ?? $section->cta_text;

        $faqs = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['title'] ?? ($item['question'] ?? null)))
            ->values()
            ->map(function (array $item, int $index): array {
                $key = filled($item['key'] ?? null)
                    ? (string) $item['key']
                    : 'faq-' . ($index + 1);

                return [
                    'key' => $key,
                    'question' => $item['title'] ?? ($item['question'] ?? ''),
                    'answer' => $item['description'] ?? ($item['answer'] ?? ''),
                    'is_default' => (bool) ($item['is_default'] ?? false),
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        $defaultItem = collect($faqs)->firstWhere('is_default', true);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'الأسئلة الشائعة',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'default_faq_key' => $defaultItem['key'] ?? ($faqs[0]['key'] ?? null),
            'image' => $this->resolveMediaUrl($section->image),
            'faqs' => $faqs,
        ];
    }

    /**
     * Build the Explain Hero payload with search copy, sidebar heading, footer links, and image URL.
     *
     * @return array<string, mixed>
     */
    private function transformExplainHero(Page $page, PageSection $section): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $search = $itemsByKey->get('search_config', []);
        $sidebar = $itemsByKey->get('sidebar_header', []);
        $secondaryCta = $itemsByKey->get('secondary_cta', []);

        $rawDescription = filled($section->content)
            ? $section->content
            : $page->hero_subtitle;

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : $page->subtitle,
            'title' => filled($section->title) ? $section->title : $page->hero_title,
            'description' => $this->plainText($rawDescription),
            'search_placeholder' => $search['title'] ?? 'ابحث في الشرح... مثال: فاتورة أو مخزون',
            'empty_search_message' => $search['description'] ?? 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
            'sidebar' => [
                'title' => $sidebar['title'] ?? 'دليل الاستخدام',
                'subtitle' => $sidebar['subtitle'] ?? 'اختار القسم اللي محتاج تعرف عنه.',
                'topics_count_label' => $sidebar['description'] ?? '٩ موضوعات',
            ],
            'footer_links' => [
                'primary' => [
                    'label' => filled($section->cta_text) ? $section->cta_text : $page->cta_text,
                    'url' => filled($section->cta_url) ? $section->cta_url : $page->cta_url,
                ],
                'secondary' => [
                    'label' => $secondaryCta['title'] ?? 'محتاج مساعدة؟ تواصل معنا',
                    'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? '/contact'),
                ],
            ],
            'image' => $this->resolveMediaUrl($section->image) ?? $this->resolveMediaUrl($page->hero_image),
        ];
    }

    /**
     * Build the Explain Topics payload with sidebar groups, search filtering, and resolved image URLs.
     *
     * @return array<string, mixed>|null
     */
    private function transformExplainTopics(
        Page $page,
        PageSection $section,
        string $activeGroup = 'all',
        ?string $searchQuery = null
    ): ?array {
        $allTopics = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->values()
            ->map(function (array $item): array {
                $key = (string) $item['key'];
                $groupKey = (string) ($item['group_key'] ?? 'operations-management');

                $cards = collect($item['cards'] ?? [])
                    ->filter(fn (mixed $card): bool => is_array($card) && filled($card['title'] ?? null))
                    ->map(fn (array $card): array => [
                        'title' => (string) $card['title'],
                        'description' => $card['description'] ?? null,
                    ])
                    ->values()
                    ->all();

                $calloutLinkLabel = filled($item['callout_link_label'] ?? null) ? (string) $item['callout_link_label'] : null;
                $calloutLinkUrl = filled($item['callout_link_url'] ?? null) ? (string) $item['callout_link_url'] : null;

                return [
                    'key' => $key,
                    'group_key' => $groupKey,
                    'group_label' => self::EXPLAIN_TOPIC_GROUPS[$groupKey] ?? $groupKey,
                    'title' => $item['title'] ?? '',
                    'sidebar_label' => filled($item['sidebar_label'] ?? null) ? (string) $item['sidebar_label'] : ($item['title'] ?? ''),
                    'summary' => $item['description'] ?? null,
                    'list_type' => filled($item['list_type'] ?? null) ? (string) $item['list_type'] : 'bullet',
                    'cards' => $cards,
                    'steps' => $this->cleanStringList($item['steps_list'] ?? ($item['steps'] ?? null)),
                    'tags' => $this->cleanStringList($item['tags'] ?? null),
                    'callout' => filled($item['callout'] ?? null) ? (string) $item['callout'] : null,
                    'callout_link' => ($calloutLinkLabel || $calloutLinkUrl)
                        ? ['label' => $calloutLinkLabel, 'url' => $calloutLinkUrl]
                        : null,
                    'is_default' => (bool) ($item['is_default'] ?? false),
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            });

        $validGroups = array_unique([
            ...array_keys(self::EXPLAIN_TOPIC_GROUPS),
            ...$allTopics->pluck('group_key')->filter()->all(),
        ]);

        if ($activeGroup !== 'all' && ! in_array($activeGroup, $validGroups, true)) {
            return null;
        }

        $filteredTopics = $activeGroup === 'all'
            ? $allTopics
            : $allTopics->where('group_key', $activeGroup)->values();

        if (filled($searchQuery)) {
            $needle = mb_strtolower($searchQuery);
            $filteredTopics = $filteredTopics
                ->filter(function (array $topic) use ($needle): bool {
                    $haystackParts = [
                        $topic['title'] ?? '',
                        $topic['sidebar_label'] ?? '',
                        $topic['summary'] ?? '',
                        $topic['callout'] ?? '',
                        ...($topic['steps'] ?? []),
                        ...($topic['tags'] ?? []),
                        ...collect($topic['cards'] ?? [])->map(fn (array $c): string => $c['title'] . ' ' . ($c['description'] ?? ''))->all(),
                    ];

                    return str_contains(mb_strtolower(implode(' ', $haystackParts)), $needle);
                })
                ->values();
        }

        $topicsByGroup = $allTopics->groupBy('group_key');
        $groups = [];

        foreach ($validGroups as $groupKey) {
            $groupItems = $topicsByGroup->get($groupKey, collect());

            $groups[] = [
                'key' => $groupKey,
                'label' => self::EXPLAIN_TOPIC_GROUPS[$groupKey] ?? $groupKey,
                'count' => $groupItems->count(),
                'items' => $groupItems->map(fn (array $topic): array => [
                    'key' => $topic['key'],
                    'title' => $topic['sidebar_label'],
                ])->values()->all(),
            ];
        }

        $defaultTopic = $allTopics->firstWhere('is_default', true);
        $emptyMessage = $this->plainText($section->content);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'topics_count_label' => filled($section->cta_text) ? $section->cta_text : ($allTopics->count() . ' موضوعات'),
            'empty_search_message' => filled($emptyMessage) ? $emptyMessage : 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
            'active_group' => $activeGroup,
            'search_query' => $searchQuery,
            'default_topic_key' => $defaultTopic['key'] ?? ($allTopics->first()['key'] ?? null),
            'image' => $this->resolveMediaUrl($section->image),
            'groups' => $groups,
            'topics' => $filteredTopics->values()->all(),
        ];
    }

    /**
     * Build the Sectors Served Grid payload with 10 sector cards and resolved image URLs.
     *
     * @param  Collection<string, Sector>  $sectorsBySlug
     * @return array<string, mixed>
     */
    private function transformSectorsServed(Page $page, PageSection $section, Collection $sectorsBySlug): array
    {
        $badge = $this->plainText($section->content);

        $sectors = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['slug'] ?? ($item['key'] ?? null)))
            ->map(function (array $item) use ($sectorsBySlug): array {
                $slug = (string) ($item['slug'] ?? $item['key']);
                $key = (string) ($item['key'] ?? $slug);

                return [
                    'key' => $key,
                    'slug' => $slug,
                    'title' => $item['title'] ?? '',
                    'short_description' => $item['description'] ?? null,
                    'cta_label' => $item['cta_label'] ?? 'اكتشف التفاصيل',
                    'cta_url' => $item['url'] ?? ($item['cta_url'] ?? '/sectors/' . $slug),
                    'image' => $this->resolveSectorItemImage($item, $sectorsBySlug, $slug, $key),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'القطاعات التي نخدمها',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'sectors' => $sectors,
        ];
    }

    /**
     * Build the Sectors Details payload with 10 sector breakdowns, modules, challenges, and resolved image URLs.
     *
     * @param  Collection<string, Sector>  $sectorsBySlug
     * @return array<string, mixed>
     */
    private function transformSectorsDetails(Page $page, PageSection $section, Collection $sectorsBySlug): array
    {
        $badge = $this->plainText($section->content);

        $sectors = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['slug'] ?? ($item['key'] ?? null)))
            ->map(function (array $item) use ($sectorsBySlug): array {
                $slug = (string) ($item['slug'] ?? $item['key']);
                $key = (string) ($item['key'] ?? $slug);
                $rawNote = $item['modules_note'] ?? null;
                $modulesNote = is_string($rawNote) && trim($rawNote) !== '' && strtolower(trim($rawNote)) !== 'undefined'
                    ? trim($rawNote)
                    : null;

                return [
                    'key' => $key,
                    'slug' => $slug,
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? null,
                    'beneficiaries' => $this->cleanStringList($item['beneficiaries'] ?? null),
                    'common_challenges' => $this->cleanStringList($item['common_challenges'] ?? null),
                    'related_modules' => $this->cleanStringList($item['related_modules'] ?? null),
                    'modules_note' => $modulesNote,
                    'image' => $this->resolveSectorItemImage($item, $sectorsBySlug, $slug, $key),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'تفاصيل القطاع',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'cta' => [
                'label' => filled($section->cta_text) ? $section->cta_text : 'اكتشف الحلول المناسبة',
                'url' => filled($section->cta_url) ? $section->cta_url : '/solutions',
            ],
            'image' => $this->resolveMediaUrl($section->image),
            'sectors' => $sectors,
        ];
    }

    /**
     * Find a transformed sector item matching the requested slug or key.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>|null
     */
    private function findSectorCollectionItem(array $items, string $sectorKey): ?array
    {
        return collect($items)->first(
            fn (array $item): bool => $item['slug'] === $sectorKey || $item['key'] === $sectorKey
        );
    }

    /**
     * Resolve a sector card's image URL, falling back to the active Sector model image when unset.
     *
     * @param  array<string, mixed>  $item
     * @param  Collection<string, Sector>  $sectorsBySlug
     */
    private function resolveSectorItemImage(array $item, Collection $sectorsBySlug, string $slug, string $key): ?string
    {
        $sectorModel = $sectorsBySlug->get($slug) ?? $sectorsBySlug->get($key);

        return $this->resolveMediaUrl($item['image'] ?? null) ?? $this->resolveMediaUrl($sectorModel?->image);
    }

    /**
     * Strip empty items and accidental "undefined" placeholder strings from tag arrays.
     *
     * @param  array<int, mixed>|null  $values
     * @return array<int, string>
     */
    private function cleanStringList(?array $values): array
    {
        return collect($values ?? [])
            ->filter(fn (mixed $value): bool => is_string($value) && trim($value) !== '' && strtolower(trim($value)) !== 'undefined')
            ->map(fn (string $value): string => trim($value))
            ->values()
            ->all();
    }

    /**
     * Shared builder for CMS page hero sections with optional preview badges and ticker items.
     *
     * @return array<string, mixed>
     */
    private function buildPageHeroPayload(
        Page $page,
        PageSection $section,
        bool $includeTicker = false,
        bool $includeFloatingBadges = false,
        bool $imageOnlyPreview = false,
        bool $includeFloatingPlans = false
    ): array {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $highlighted = $itemsByKey->get('highlighted_text', []);
        $secondaryCta = $itemsByKey->get('secondary_cta', []);
        $preview = $itemsByKey->get('preview', []);
        $ticker = $itemsByKey->get('ticker_items', []);

        $rawDescription = filled($section->content)
            ? $section->content
            : $page->hero_subtitle;

        $previewImage = $this->resolveMediaUrl($preview['image'] ?? null);

        if ($imageOnlyPreview) {
            $previewPayload = ['image' => $previewImage];
        } else {
            $previewPayload = [
                'caption' => $preview['title'] ?? 'لوحة تحكم صحصح',
                'footer_text' => $preview['footer_caption'] ?? ($preview['description'] ?? 'المبيعات • المخزون • التقارير'),
                'image' => $previewImage,
            ];

            if ($includeFloatingBadges) {
                $previewPayload = [
                    'caption' => $previewPayload['caption'],
                    'footer_text' => $previewPayload['footer_text'],
                    'floating_badges' => array_values($preview['tags'] ?? $preview['floating_badges'] ?? []),
                    'image' => $previewImage,
                ];
            }
        }

        $payload = [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->subtitle) ? $section->subtitle : $page->subtitle,
            'title' => filled($section->title) ? $section->title : $page->hero_title,
            'highlighted_text' => $highlighted['title'] ?? null,
            'description' => $this->plainText($rawDescription),
            'image' => $this->resolveMediaUrl($section->image) ?? $this->resolveMediaUrl($page->hero_image),
            'primary_cta' => [
                'label' => filled($section->cta_text) ? $section->cta_text : $page->cta_text,
                'url' => filled($section->cta_url) ? $section->cta_url : $page->cta_url,
            ],
            'secondary_cta' => [
                'label' => $secondaryCta['title'] ?? null,
                'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? null),
            ],
            'preview' => $previewPayload,
        ];

        if ($includeTicker) {
            $payload['ticker_items'] = array_values($ticker['tags'] ?? $ticker['items'] ?? []);
        }

        if ($includeFloatingPlans) {
            $payload['floating_plans'] = collect($section->items ?? [])
                ->filter(fn (mixed $item): bool => is_array($item)
                    && filled($item['key'] ?? null)
                    && ! in_array($item['key'], ['highlighted_text', 'secondary_cta', 'preview', 'ticker_items'], true))
                ->map(fn (array $item): array => [
                    'key' => (string) $item['key'],
                    'title' => $item['title'] ?? '',
                    'subtitle' => $item['subtitle'] ?? ($item['description'] ?? null),
                ])
                ->values()
                ->all();
        }

        return $payload;
    }

    /**
     * Build the Advantages Units Explorer payload with category counts, filtering, and image URLs.
     *
     * @param  Collection<string, Module>  $modulesBySlug
     * @return array<string, mixed>|null
     */
    private function transformAdvantagesUnits(
        Page $page,
        PageSection $section,
        Collection $modulesBySlug,
        string $activeCategory = 'all'
    ): ?array {
        $badge = $this->plainText($section->content);

        $allUnits = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->values()
            ->map(function (array $item, int $index) use ($modulesBySlug): array {
                $key = (string) $item['key'];
                $categoryKey = (string) ($item['category_key'] ?? '');
                $moduleSlug = self::ADVANTAGES_UNIT_MODULE_SLUG_MAP[$key] ?? $key;
                $fallbackImage = $modulesBySlug->get($moduleSlug)?->image;

                return [
                    'key' => $key,
                    'index' => filled($item['index'] ?? null)
                        ? (string) $item['index']
                        : str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) . '/12',
                    'title' => $item['title'] ?? '',
                    'short_description' => $item['description'] ?? null,
                    'cta_label' => $item['cta_label'] ?? 'اكتشف التفاصيل',
                    'bullets' => array_values($item['bullets'] ?? []),
                    'summary_badge' => filled($item['summary_badge'] ?? null) ? $item['summary_badge'] : null,
                    'category_key' => $categoryKey,
                    'category_label' => self::ADVANTAGES_UNIT_CATEGORIES[$categoryKey] ?? $categoryKey,
                    'image' => $this->resolveMediaUrl($item['image'] ?? null) ?? $this->resolveMediaUrl($fallbackImage),
                ];
            });

        $validCategoryKeys = array_unique([
            ...array_keys(self::ADVANTAGES_UNIT_CATEGORIES),
            ...$allUnits->pluck('category_key')->filter()->all(),
        ]);

        if ($activeCategory !== 'all' && ! in_array($activeCategory, $validCategoryKeys, true)) {
            return null;
        }

        $countsByCategory = $allUnits->countBy('category_key');

        $categories = [
            [
                'key' => 'all',
                'label' => 'الكل',
                'count' => $allUnits->count(),
            ],
        ];

        foreach (self::ADVANTAGES_UNIT_CATEGORIES as $key => $label) {
            $categories[] = [
                'key' => $key,
                'label' => $label,
                'count' => (int) ($countsByCategory->get($key, 0)),
            ];
        }

        $filteredUnits = $activeCategory === 'all'
            ? $allUnits
            : $allUnits->where('category_key', $activeCategory);

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'وحدات صحصح',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'active_category' => $activeCategory,
            'categories' => $categories,
            'total_units' => $filteredUnits->count(),
            'units' => $filteredUnits->values()->all(),
        ];
    }

    /**
     * Build the Advantages Units Linkage payload with numbered steps and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAdvantagesUnitsLinkage(Page $page, PageSection $section): array
    {
        $badge = $this->plainText($section->content) ?? $section->subtitle;

        $rawItems = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values();

        $steps = $rawItems
            ->map(function (array $item, int $index): array {
                $position = $index + 1;

                return [
                    'step_number' => filled($item['step_number'] ?? null)
                        ? (string) $item['step_number']
                        : str_pad((string) $position, 2, '0', STR_PAD_LEFT),
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? null,
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->all();

        $defaultIndex = $rawItems->search(fn (array $item): bool => (bool) ($item['is_default'] ?? false));
        $defaultStepNumber = $defaultIndex !== false
            ? ($steps[$defaultIndex]['step_number'] ?? '02')
            : ($steps[1]['step_number'] ?? ($steps[0]['step_number'] ?? '02'));

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'ترابط الوحدات',
            'title' => $section->title,
            'default_step_number' => $defaultStepNumber,
            'image' => $this->resolveMediaUrl($section->image),
            'steps' => $steps,
        ];
    }

    /**
     * Build the Advantages General Features payload with shared capabilities and resolved image URLs.
     *
     * @return array<string, mixed>
     */
    private function transformAdvantagesGeneralFeatures(Page $page, PageSection $section): array
    {
        $items = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->map(fn (array $item): array => [
                'title' => $item['title'] ?? '',
                'description' => $item['description'] ?? null,
                'image' => $this->resolveMediaUrl($item['image'] ?? null),
            ])
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($section->cta_text) ? $section->cta_text : 'مميزات عامة',
            'subtitle' => $section->subtitle,
            'card_title' => $section->title,
            'card_description' => $this->plainText($section->content),
            'image' => $this->resolveMediaUrl($section->image),
            'items' => $items,
        ];
    }

    /**
     * Build the Solutions by Activity payload with 8 business activities and resolved image URLs (excluding logo fields).
     *
     * @return array<string, mixed>
     */
    private function transformSolutionsByActivity(Page $page, PageSection $section): array
    {
        $badge = $this->plainText($section->content);

        $activities = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['slug'] ?? ($item['key'] ?? null)))
            ->map(function (array $item): array {
                $slug = (string) ($item['slug'] ?? $item['key']);
                $key = (string) ($item['key'] ?? $slug);

                return [
                    'key' => $key,
                    'slug' => $slug,
                    'title' => $item['title'] ?? '',
                    'short_description' => $item['description'] ?? null,
                    'challenges' => array_values($item['challenges'] ?? []),
                    'how_sa7sa7_helps' => array_values($item['how_sa7sa7_helps'] ?? []),
                    'related_modules' => array_values($item['related_modules'] ?? []),
                    'preview_caption' => $item['preview_caption'] ?? 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                    'image' => $this->resolveMediaUrl($item['image'] ?? null),
                ];
            })
            ->values()
            ->all();

        return [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
            'badge' => filled($badge) ? $badge : 'حلول حسب نشاطك',
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'image' => $this->resolveMediaUrl($section->image),
            'activities' => $activities,
        ];
    }

    /**
     * Build a CMS page CTA section payload with primary/secondary CTAs and resolved image URL.
     *
     * @return array<string, mixed>
     */
    private function transformPageCta(Page $page, PageSection $section, bool $includeBadge = false): array
    {
        $itemsByKey = collect($section->items ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['key'] ?? null))
            ->keyBy('key');

        $secondaryCta = $itemsByKey->get('secondary_cta', []);
        $description = $includeBadge
            ? $this->plainText($section->content)
            : ($this->plainText($section->content) ?? $section->subtitle);

        $payload = [
            'id' => $section->id,
            'page_slug' => $page->slug,
            'section_key' => $section->section_key,
        ];

        if ($includeBadge) {
            $payload['badge'] = filled($section->subtitle) ? $section->subtitle : 'الخطوة الجاية';
        }

        return [
            ...$payload,
            'title' => $section->title,
            'description' => $description,
            'primary_cta' => [
                'label' => $section->cta_text,
                'url' => $section->cta_url,
            ],
            'secondary_cta' => [
                'label' => $secondaryCta['title'] ?? null,
                'url' => $secondaryCta['url'] ?? ($secondaryCta['description'] ?? null),
            ],
            'image' => $this->resolveMediaUrl($section->image),
        ];
    }

    private function plainText(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $clean = trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $clean !== '' ? $clean : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformPage(Page $page): array
    {
        $data = $page->toArray();
        $data['hero_image'] = $this->resolveMediaUrl($page->hero_image);

        if ($page->relationLoaded('sections')) {
            $data['sections'] = $page->sections
                ->map(fn (PageSection $section): array => $this->transformPageSection($section))
                ->values()
                ->all();
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformPageSection(PageSection $section): array
    {
        $data = $section->toArray();
        $data['image'] = $this->resolveMediaUrl($section->image);

        if (is_array($section->items)) {
            $data['items'] = $this->resolveSectionItemsMedia($section->items);
        }

        return $data;
    }

    /**
     * Recursively resolve image and icon fields inside section items payloads.
     *
     * @param  array<int|string, mixed>  $items
     * @return array<int|string, mixed>
     */
    private function resolveSectionItemsMedia(array $items): array
    {
        foreach ($items as $key => $value) {
            if ($key === 'icon' && (is_string($value) || $value === null)) {
                $items[$key] = $this->resolveIcon($value);
                continue;
            }

            if (in_array($key, ['image', 'image_url', 'visual_image', 'hero_image', 'thumbnail'], true)
                && (is_string($value) || $value === null)) {
                $items[$key] = $this->resolveMediaUrl($value);
                continue;
            }

            if (is_array($value)) {
                $items[$key] = $this->resolveSectionItemsMedia($value);
            }
        }

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformModule(Module $module, bool $includeRelations = false): array
    {
        $data = $module->toArray();
        $data['image'] = $this->resolveMediaUrl($module->image);
        $data['icon'] = $this->resolveIcon($module->icon);

        if ($includeRelations) {
            if ($module->relationLoaded('features')) {
                $data['features'] = $module->features
                    ->map(fn (Feature $feature): array => $this->transformFeature($feature))
                    ->values()
                    ->all();
            }

            if ($module->relationLoaded('tutorials')) {
                $data['tutorials'] = $module->tutorials
                    ->map(fn (Tutorial $tutorial): array => $this->transformTutorial($tutorial))
                    ->values()
                    ->all();
            }
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformFeature(Feature $feature): array
    {
        $data = $feature->toArray();
        $data['image'] = $this->resolveMediaUrl($feature->image);
        $data['icon'] = $this->resolveIcon($feature->icon);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformSolution(Solution $solution): array
    {
        $data = $solution->toArray();
        $data['image'] = $this->resolveMediaUrl($solution->image);
        $data['icon'] = $this->resolveIcon($solution->icon);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformSector(Sector $sector): array
    {
        $data = $sector->toArray();
        $data['image'] = $this->resolveMediaUrl($sector->image);
        $data['icon'] = $this->resolveIcon($sector->icon);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformTutorial(Tutorial $tutorial): array
    {
        $data = $tutorial->toArray();
        $data['thumbnail'] = $this->resolveMediaUrl($tutorial->thumbnail);

        return $data;
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $trimmed = trim($path);

        if ($trimmed === '' || in_array(strtolower($trimmed), ['null', 'undefined'], true)) {
            return null;
        }

        if ($this->isPlaceholderMediaPath($trimmed)) {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        if ($cleanPath === '' || ! Storage::disk('public')->exists($cleanPath)) {
            return null;
        }

        return $this->publicStorageUrl($cleanPath);
    }

    private function publicStorageUrl(string $cleanPath): string
    {
        $relativePath = '/storage/' . ltrim($cleanPath, '/');

        if (app()->bound('request')) {
            $schemeAndHost = rtrim(request()->getSchemeAndHttpHost(), '/');

            if ($schemeAndHost !== '') {
                return $schemeAndHost . $relativePath;
            }
        }

        return asset(ltrim($relativePath, '/'));
    }

    private function isPlaceholderMediaPath(string $path): bool
    {
        $normalized = strtolower(trim($path));
        $basename = strtolower(basename(parse_url($normalized, PHP_URL_PATH) ?: $normalized));

        if (str_contains($normalized, 'images/mock/')) {
            return true;
        }

        return in_array($basename, [
            'hero-dashboard.png',
            'placeholder.png',
            'placeholder.jpg',
            'placeholder.jpeg',
            'placeholder.webp',
            'default.png',
            'default.jpg',
            'default.jpeg',
            'default.webp',
            'sample.png',
            'demo.png',
        ], true);
    }

    private function resolveIcon(?string $icon): ?string
    {
        if (blank($icon)) {
            return null;
        }

        $trimmed = trim($icon);

        if ($trimmed === '' || in_array(strtolower($trimmed), ['null', 'undefined'], true)) {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $this->isPlaceholderMediaPath($trimmed) ? null : $trimmed;
        }

        if (str_contains($trimmed, '/') || preg_match('/\.(svg|png|jpe?g|webp|gif|ico)$/i', $trimmed)) {
            $cleanPath = ltrim($trimmed, '/');
            if (str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = substr($cleanPath, strlen('storage/'));
            }

            if ($cleanPath === '' || $this->isPlaceholderMediaPath($cleanPath) || ! Storage::disk('public')->exists($cleanPath)) {
                return null;
            }

            return $this->publicStorageUrl($cleanPath);
        }

        return $trimmed;
    }
}
