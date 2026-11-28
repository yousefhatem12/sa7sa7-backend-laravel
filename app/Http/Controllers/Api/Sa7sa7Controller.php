<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use OpenApi\Attributes as OA;

class Sa7sa7Controller extends Controller
{
    #[OA\Get(
        path: '/api/home',
        summary: 'بيانات الصفحة الرئيسية المجمعة (Aggregate Landing Payload)',
        description: 'Return the active home page with its active sections, featured modules, solutions, sectors, pricing_plans, and grouped settings in one request.',
        tags: ['1. Home Page (الصفحة الرئيسية)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Combined landing page payload',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'page' => [
                                'id' => 1,
                                'title' => 'الرئيسية',
                                'slug' => 'home',
                                'hero_title' => 'أدر شركتك بذكاء وسلاسة مع صحصح ERP السحابي',
                                'hero_image' => null,
                                'sections' => [
                                    ['section_key' => 'why_sa7sa7', 'title' => 'ليه صحصح؟', 'items' => []],
                                ],
                            ],
                            'modules' => [['code' => 'ACC', 'name' => 'المحاسبة العامة', 'slug' => 'accounting']],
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

        $featuredModules = Module::query()
            ->active()
            ->where('is_featured', true)
            ->ordered()
            ->get()
            ->map(fn (Module $module): array => $this->transformModule($module));

        $solutions = Solution::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Solution $solution): array => $this->transformSolution($solution));

        $sectors = Sector::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (Sector $sector): array => $this->transformSector($sector));

        $pricingPlans = PricingPlan::query()
            ->active()
            ->ordered()
            ->get();

        return $this->successResponse([
            'page' => $homePage ? $this->transformPage($homePage) : null,
            'modules' => $featuredModules,
            'solutions' => $solutions,
            'sectors' => $sectors,
            'pricing_plans' => $pricingPlans,
            'settings' => $this->groupedSettings(),
        ]);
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
            $data['items'] = array_map(function (mixed $item): mixed {
                if (! is_array($item)) {
                    return $item;
                }

                if (array_key_exists('icon', $item)) {
                    $item['icon'] = $this->resolveIcon($item['icon']);
                }

                if (array_key_exists('image', $item)) {
                    $item['image'] = $this->resolveMediaUrl($item['image']);
                }

                return $item;
            }, $section->items);
        }

        return $data;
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

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    private function resolveIcon(?string $icon): ?string
    {
        if (blank($icon)) {
            return null;
        }

        if (str_starts_with($icon, 'http://') || str_starts_with($icon, 'https://')) {
            return $icon;
        }

        if (str_contains($icon, '/') || preg_match('/\.(svg|png|jpe?g|webp|gif|ico)$/i', $icon)) {
            return asset('storage/' . ltrim($icon, '/'));
        }

        return $icon;
    }
}
