<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'الرئيسية',
                'subtitle' => 'منظومة حساباتي ERP',
                'meta_title' => 'صحصح ERP | نظام سحابي متكامل لإدارة الشركات',
                'meta_description' => 'أدر المحاسبة والمخزون والمبيعات والموارد البشرية من مكان واحد مع صحصح السحابي.',
                'hero_title' => 'كل تفاصيل شغلك... فى مكان واحد',
                'hero_subtitle' => 'صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.',
                'cta_text' => 'اكتشف إمكانيات صحصح',
                'cta_url' => '/features',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'features',
                'title' => 'المميزات',
                'subtitle' => 'كل ما تحتاجه لنمو أعمالك في منصة واحدة',
                'meta_title' => 'مميزات نظام صحصح ERP',
                'meta_description' => 'تعرف على وحدات ومميزات صحصح السحابي لإدارة المبيعات والمحاسبة والمخزون.',
                'hero_title' => '13 وحدة مترابطة تعمل بتناغم تام',
                'hero_subtitle' => 'من القيود المحاسبية التلقائية حتى نقاط البيع والتقارير اللحظية، كل شيء مترابط بدون إدخال مزدوج.',
                'cta_text' => 'استكشف الوحدات',
                'cta_url' => '/modules',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'solutions',
                'title' => 'الحلول',
                'subtitle' => 'حلول ذكية لمختلف الأنشطة التجارية',
                'meta_title' => 'حلول الأعمال | صحصح ERP',
                'meta_description' => 'حلول عملية متكاملة تربط إدارات شركتك بسير عمل واضح ومؤتمت.',
                'hero_title' => 'مهما كان نشاطك... صحصح فاهم شغلك',
                'hero_subtitle' => 'كل نشاط تجاري له تحدياته وطريقة إدارته، وصحصح بيقدم لك الحلول اللي تساعدك تدير تفاصيل شغلك، وتتابع عملياتك، وتتحكم في كل حاجة من مكان واحد.',
                'cta_text' => 'اكتشف الحل المناسب لنشاطك',
                'cta_url' => '#solutions-list',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'sectors',
                'title' => 'القطاعات',
                'subtitle' => 'حلول متكاملة لمختلف القطاعات',
                'meta_title' => 'القطاعات المخدومة | صحصح ERP',
                'meta_description' => 'حلول مخصصة للتجزئة، المطاعم، المقاولات، العيادات، التوزيع، والتصنيع.',
                'hero_title' => 'من تجارة التجزئة للخدمات... صحصح معاك في كل خطوة',
                'hero_subtitle' => 'مهما كان مجال شغلك، صحصح بيوفر لك منظومة ذكية تساعدك تنظم عملياتك، وتتابع أداء نشاطك، وتدير تفاصيل شغلك من مكان واحد.',
                'cta_text' => 'اكتشف القطاعات',
                'cta_url' => '#sectors-list',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'pricing',
                'title' => 'الأسعار والباقات',
                'subtitle' => 'خطط مرنة تناسب الشركات الناشئة والمتوسطة والكبرى',
                'meta_title' => 'أسعار وباقات صحصح ERP',
                'meta_description' => 'اختر الباقة المناسبة لحجم فريقك وفروعك مع خصم الاشتراك السنوي.',
                'hero_title' => 'أسعار واضحة بدون تكاليف خفية',
                'hero_subtitle' => 'ابدأ بالباقة المناسبة اليوم ووسّع وحداتك ومستخدميك في أي وقت.',
                'cta_text' => 'اطلب باقة مخصصة',
                'cta_url' => '/contact?type=custom_plan',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'tutorials',
                'title' => 'مركز الشروحات',
                'subtitle' => 'فيديوهات وأدلة إرشادية لتدريب فريقك بسرعة',
                'meta_title' => 'مركز الشروحات والتدريب | صحصح ERP',
                'meta_description' => 'مكتبة شروحات عملية تغطي جميع وحدات نظام صحصح.',
                'hero_title' => 'تعلّم صحصح خطوة بخطوة',
                'hero_subtitle' => 'أدلة مكتوبة وشروحات مرئية تساعد فريقك على الإتقان من اليوم الأول.',
                'cta_text' => 'تصفح الأدلة',
                'cta_url' => '/tutorials',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'about',
                'title' => 'من نحن',
                'subtitle' => 'قصتنا ورؤيتنا',
                'meta_title' => 'من نحن | صحصح ERP',
                'meta_description' => 'تعرف على رؤية صحصح في تمكين الشركات العربية بأنظمة إدارة سحابية موثوقة.',
                'hero_title' => 'بنؤمن إن كل مشروع يستحق إدارة أذكى',
                'hero_subtitle' => 'صحصح اتعمل علشان يساعد أصحاب الأعمال يديروا تفاصيل شغلهم بشكل أوضح وأسهل. جمعنا أهم أدوات إدارة النشاط التجاري في منظومة واحدة، علشان تقدر تركز على نمو شغلك بدل ما تضيع وقتك بين تفاصيل متفرقة.',
                'cta_text' => 'اكتشف صحصح',
                'cta_url' => '/features',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'contact',
                'title' => 'تواصل معنا',
                'subtitle' => 'خلينا نبدأ حواراً مفيداً',
                'meta_title' => 'تواصل معنا | صحصح ERP',
                'meta_description' => 'احجز عرضاً توضيحياً لنظام صحصح أو اطلب باقة مخصصة لشركتك.',
                'hero_title' => 'كل شغل له سؤال. إحنا هنا نسمعك.',
                'hero_subtitle' => 'احكيلنا عن نشاطك أو عن الجزء الذي تريد فهمه في صحصح. اكتب استفسارك وسنساعدك على تحديد الخطوة المناسبة.',
                'cta_text' => 'اكتب رسالتك',
                'cta_url' => '#contact-form',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'slug' => 'advantages',
                'title' => 'المميزات',
                'subtitle' => '١٢ وحدة متكاملة',
                'meta_title' => 'مميزات صحصح ERP | كل إمكانيات شغلك في منظومة واحدة',
                'meta_description' => 'اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين من خلال منظومة ذكية مترابطة.',
                'hero_title' => 'كل إمكانيات شغلك... فى منظومة واحدة',
                'hero_subtitle' => 'اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين، من خلال منظومة ذكية مترابطة تمنحك تحكماً كاملاً في كل تفاصيل أعمالك.',
                'cta_text' => 'استكشف المميزات',
                'cta_url' => '/features',
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'slug' => 'explain',
                'title' => 'شرح الاستخدام',
                'subtitle' => 'مركز المساعدة',
                'meta_title' => 'شرح الاستخدام — دليل استخدام صحصح ERP',
                'meta_description' => 'دليل استخدام صحصح لإدارة المبيعات والمخزون والعملاء والحسابات.',
                'hero_title' => 'دليل استخدام صحصح',
                'hero_subtitle' => 'شرح مرتب لوحدات النظام وخطوات العمل الأساسية. اختار موضوع من القائمة أو ابحث عن اللي محتاجه.',
                'cta_text' => 'استكشف المميزات',
                'cta_url' => '/features',
                'is_active' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($pages as $pageData) {
            if (in_array($pageData['slug'], ['advantages', 'explain'], true)) {
                Page::firstOrCreate(['slug' => $pageData['slug']], $pageData);

                continue;
            }

            if ($pageData['slug'] === 'about') {
                $existingAbout = Page::where('slug', 'about')->first();

                if (! $existingAbout) {
                    Page::create($pageData);
                } elseif ($existingAbout->title === 'عن صحصح') {
                    $existingAbout->update($pageData);
                }

                continue;
            }

            if ($pageData['slug'] === 'contact') {
                $existingContact = Page::where('slug', 'contact')->first();

                if (! $existingContact) {
                    Page::create($pageData);
                } elseif ($existingContact->hero_title === 'دعنا نساعدك في اختيار الحل الأنسب لشركتك') {
                    $existingContact->update($pageData);
                }

                continue;
            }

            Page::updateOrCreate(['slug' => $pageData['slug']], $pageData);
        }

        $home = Page::where('slug', 'home')->first();
        $about = Page::where('slug', 'about')->first();
        $contact = Page::where('slug', 'contact')->first();
        $advantages = Page::where('slug', 'advantages')->first();
        $solutions = Page::where('slug', 'solutions')->first();
        $sectors = Page::where('slug', 'sectors')->first();
        $pricing = Page::where('slug', 'pricing')->first();
        $explain = Page::where('slug', 'explain')->first();

        if ($home) {
            $homeSections = [
                [
                    'section_key' => 'hero',
                    'title' => 'كل تفاصيل شغلك... فى مكان واحد',
                    'subtitle' => 'منظومة حساباتي ERP',
                    'content' => 'صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'فى مكان واحد',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرض توضيحي',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                        [
                            'key' => 'pos',
                            'title' => 'شاشة الكاشير ونقطة البيع الحية (POS)',
                            'description' => 'نقطة بيع سريعة تدعم الفواتير الفورية والباركود وإغلاق الوردية.',
                            'icon' => 'heroicon-o-computer-desktop',
                            'image' => null,
                        ],
                        [
                            'key' => 'inventory',
                            'title' => 'المخزون',
                            'description' => 'متابعة دقيقة للمخزون والجرد الفوري بين الفروع.',
                            'icon' => 'heroicon-o-cube',
                            'tags' => [
                                'جرد بالباركود',
                                'تنبيه النواقص',
                                'تحويل بين الفروع',
                            ],
                        ],
                        [
                            'key' => 'permissions',
                            'title' => 'الصلاحيات',
                            'description' => 'تحكم كامل في أدوار وصلاحيات فريق العمل.',
                            'icon' => 'heroicon-o-shield-check',
                            'tags' => [
                                'كاشير',
                                'محاسب',
                                'مدير فرع',
                            ],
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف إمكانيات صحصح',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 0,
                ],
                [
                    'section_key' => 'modules_hub',
                    'title' => 'كل أدوات إدارة أعمالك... أخيرًا في نظام واحد',
                    'subtitle' => '١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.',
                    'content' => null,
                    'items' => [
                        [
                            'key' => 'badge',
                            'title' => 'منصة واحدة',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'center_label',
                            'title' => 'صحصح ERP',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'ai_callout',
                            'badge' => 'تحليل ونتائج أذكى بالـ AI',
                            'title' => '✦ تحليل ونتائج أذكى بالـ AI',
                            'description' => 'قرارات أوضح من بياناتك',
                            'highlighted_module_slug' => 'reports-ai',
                            'icon' => 'heroicon-o-sparkles',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'modules_showcase',
                    'title' => 'كل وحدة بتعمل شغلها بالتفصيل',
                    'subtitle' => 'اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.',
                    'content' => null,
                    'items' => [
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
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=sales',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/sales',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'فواتير A5 / A4 وإيصال كاشير حراري • ربط فوري بالخزينة • تحديث فوري',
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
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=pos',
                            'secondary_button' => 'معاينة مكبرة',
                            'show_enlarge_button' => true,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/pos',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'اختصارات F1-F12 سريعة • تعليق فواتير • طباعة مباشرة • تحديث فوري',
                        ],
                        [
                            'key' => 'inventory',
                            'tab_label' => 'المخزون',
                            'badge' => 'جرد بالباركود وتنبيهات إعادة الطلب',
                            'title' => 'مخزون ذكي تحت السيطرة التامة',
                            'description' => 'اعرف بضاعتك فين في أي فرع أو مستودع، وتلقّ تنبيهات فورية قبل نفاد الأصناف.',
                            'features' => [
                                'جرد مخزني سريع بالباركود ومعالجة فروقات الجرد تلقائياً',
                                'تنبيهات ذكية عند وصول الأصناف لحد إعادة الطلب أو النواقص',
                                'تتبع تواريخ الصلاحية وأرقام التشغيلات وتنبيهات قرب الانتهاء',
                                'دعم تعدد وحدات القياس وطباعة ملصقات الباركود',
                                'إجراء التحويلات المخزنية بين الفروع والمستودعات بمتابعة لحظية',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=inventory',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/inventory',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'دعم الباركود والملصقات • تواريخ صلاحية • وحدات قياس متعددة • تحديث فوري',
                        ],
                        [
                            'key' => 'finance',
                            'tab_label' => 'المالية',
                            'badge' => 'خزائن متعددة وحسابات بنكية موحدة',
                            'title' => 'إدارة الخزائن والسيولة المحكمة',
                            'description' => 'تتبع كل قرش يدخل أو يخرج في خزنك وحساباتك البنكية، بقيود ومطابقات لحظية.',
                            'features' => [
                                'إدارة خزائن فرعية وحسابات بنكية متعددة من شاشة واحدة',
                                'إصدار سندات القبض والصرف ومتابعة الشيكات والتحصيل',
                                'توليد قيود محاسبية تلقائية مع كل حركة مالية أو بيع أو شراء',
                                'مطابقة لحظية للأرصدة ومراقبة السيولة والتدفقات النقدية',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=finance',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/vaults',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'حسابات بنكية وخزن فرعية • قيود محاسبية تلقائية • تحديث فوري',
                        ],
                        [
                            'key' => 'customers-suppliers',
                            'tab_label' => 'العملاء والموردين',
                            'badge' => 'حدود ائتمان وكشوف حسابات تفصيلية',
                            'title' => 'علاقات واضحة وملفات شاملة',
                            'description' => 'ملف مالي وتجاري موحد لكل عميل ومورد، مع رقابة صارمة على المديونيات وفترات السداد.',
                            'features' => [
                                'ملف موحد لكل عميل ومورد يشمل الفواتير والمدفوعات والمرتجعات',
                                'تحديد حدود ائتمان وفترات سداد مع تنبيهات الديون المتأخرة',
                                'كشوف حسابات تفصيلية فورية مع تصدير PDF وExcel',
                                'متابعة أعمار الديون والذمم المدينة والدائنة بدقة لحظية',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=customers-suppliers',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/customers',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'تصدير كشوف الحساب PDF/Excel • تنبيه بالديون المتأخرة • تحديث فوري',
                        ],
                        [
                            'key' => 'staff',
                            'tab_label' => 'فريق العمل',
                            'badge' => 'أدوار مخصصة وسجل أمان ومراقبة',
                            'title' => 'فريق بصلاحيات محكمة وأمان',
                            'description' => 'كل موظف يشوف ويعمل اللي يخص دوره بس، مع تسجيل وتتبع كل حركة على النظام.',
                            'features' => [
                                'إنشاء أدوار مخصصة وعزل كامل لصلاحيات الكاشير والمحاسب والمدير',
                                'تحديد صلاحيات العرض والإضافة والتعديل والاعتماد لكل شاشة وفرع',
                                'سجل أمان ومراقبة (Audit Log) يتتبع كل حركة وتعديل بالوقت والمستخدم',
                                'إدارة حسابات الموظفين وتفعيل أو إيقاف الوصول فورياً',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=staff',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/staff',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'عزل كامل لصلاحيات الكاشير عن المحاسب وعن المدير • تحديث فوري',
                        ],
                        [
                            'key' => 'branches',
                            'tab_label' => 'الفروع',
                            'badge' => 'ربط سحابي شامل وعزل مالي ومخزني',
                            'title' => 'إدارة الفروع المتعددة ككيان واحد',
                            'description' => 'تحكم في كل فروعك ومستودعاتك ومنافذ البيع من لوحة إدارة مركزية واحدة بأمان وعزل تام.',
                            'features' => [
                                'ربط سحابي شامل لجميع الفروع والمستودعات ونقاط البيع لحظياً',
                                'عزل مالي ومخزني وصلاحيات مستقلة لكل فرع مع رقابة مركزية',
                                'تحويل البضائع بين الفروع ومراقبة استلامها لحظة بلحظة',
                                'تقارير مقارنة لأداء المبيعات والمصروفات والربحية لكل فرع',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=branches',
                            'secondary_button' => null,
                            'show_enlarge_button' => false,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/branches',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'فروع متصلة سحابياً • تقارير مقارنة للأداء والربحية • تحديث فوري',
                        ],
                        [
                            'key' => 'reports',
                            'tab_label' => 'التقارير',
                            'badge' => 'لوحات تفاعلية وتقارير أرباح وخسائر',
                            'title' => 'تقارير وتحليلات تصنع قراراتك',
                            'description' => 'لوحات بيانات حية ورؤية لحظية دقيقة لأرباحك ومصروفاتك والأصناف الأكثر مبيعاً.',
                            'features' => [
                                'لوحات مؤشرات أداء (KPI) تفاعلية محدثة لحظياً للمبيعات والسيولة',
                                'تقارير الأرباح والخسائر والميزانية ومراكز التكلفة بدقة محاسبية',
                                'تحليل الأصناف الأكثر مبيعاً والأكثر ربحية وحركة المخزون الراكد',
                                'تصدير فوري لجميع التقارير بصيغ Excel وPDF جاهزة للطباعة والمشاركة',
                            ],
                            'cta_label' => 'احجز ديمو لهذه الشاشة',
                            'url' => '/contact?type=demo_request&module=reports',
                            'secondary_button' => 'معاينة مكبرة',
                            'show_enlarge_button' => true,
                            'image' => null,
                            'url_bar' => 'sa7sa7.com/app/reports',
                            'live_badge' => 'نظام حي',
                            'footer_caption' => 'تصدير فوري Excel/PDF • مؤشرات أداء KPI حية • تحديث فوري',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'workflow_sync',
                    'title' => 'كل عملية بتحرّك اللي بعدها لوحدها',
                    'subtitle' => 'اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.',
                    'content' => 'ترابط كامل',
                    'items' => [
                        [
                            'key' => 'sales',
                            'tab_label' => 'المبيعات',
                            'title' => 'المبيعات',
                            'description' => 'دورة البيع المترابطة من تسجيل الفاتورة حتى تحديث التقارير لحظياً.',
                            'is_default' => true,
                            'icon' => 'heroicon-o-shopping-bag',
                            'image' => null,
                            'steps' => [
                                [
                                    'step_number' => '01',
                                    'step_label' => 'خطوة 1',
                                    'title' => 'البيع',
                                    'description' => 'تسجيل الفاتورة وخصم الكمية فورا',
                                    'icon' => 'heroicon-o-receipt-percent',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '02',
                                    'step_label' => 'خطوة 2',
                                    'title' => 'المخزون',
                                    'description' => 'تحديث رصيد الأصناف بعد إتمام البيع',
                                    'icon' => 'heroicon-o-archive-box',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '03',
                                    'step_label' => 'خطوة 3',
                                    'title' => 'المالية',
                                    'description' => 'إثبات الإيراد وحركة الخزينة',
                                    'icon' => 'heroicon-o-banknotes',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '04',
                                    'step_label' => 'خطوة 4',
                                    'title' => 'المحاسبة',
                                    'description' => 'إنشاء القيد المحاسبي تلقائيا',
                                    'icon' => 'heroicon-o-calculator',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '05',
                                    'step_label' => 'خطوة 5',
                                    'title' => 'التقارير',
                                    'description' => 'تحديث المؤشرات والتقارير لحظيا',
                                    'icon' => 'heroicon-o-presentation-chart-line',
                                    'image' => null,
                                ],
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
                                [
                                    'step_number' => '01',
                                    'step_label' => 'خطوة 1',
                                    'title' => 'الشراء',
                                    'description' => 'اعتماد أمر الشراء وفاتورة المورد',
                                    'icon' => 'heroicon-o-clipboard-document-check',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '02',
                                    'step_label' => 'خطوة 2',
                                    'title' => 'المخزون',
                                    'description' => 'إضافة الكميات المستلمة وتحديث متوسط التكلفة',
                                    'icon' => 'heroicon-o-archive-box-arrow-down',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '03',
                                    'step_label' => 'خطوة 3',
                                    'title' => 'الموردين والخزينة',
                                    'description' => 'تحديث رصيد المورد وتسجيل السداد أو الآجل',
                                    'icon' => 'heroicon-o-banknotes',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '04',
                                    'step_label' => 'خطوة 4',
                                    'title' => 'المحاسبة',
                                    'description' => 'ترحيل قيد المشتريات والضرائب تلقائيا',
                                    'icon' => 'heroicon-o-calculator',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '05',
                                    'step_label' => 'خطوة 5',
                                    'title' => 'التقارير',
                                    'description' => 'تحديث تقارير التوريد والتدفقات النقدية لحظيا',
                                    'icon' => 'heroicon-o-presentation-chart-line',
                                    'image' => null,
                                ],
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
                                [
                                    'step_number' => '01',
                                    'step_label' => 'خطوة 1',
                                    'title' => 'الفرصة والعرض',
                                    'description' => 'تسجيل العميل وإصدار عرض السعر ومتابعته',
                                    'icon' => 'heroicon-o-user-plus',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '02',
                                    'step_label' => 'خطوة 2',
                                    'title' => 'الفوترة',
                                    'description' => 'تحويل العرض إلى فاتورة مبيعات وخصم المخزون',
                                    'icon' => 'heroicon-o-document-text',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '03',
                                    'step_label' => 'خطوة 3',
                                    'title' => 'التحصيل',
                                    'description' => 'تحديث كشف حساب العميل وحد الائتمان والخزينة',
                                    'icon' => 'heroicon-o-credit-card',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '04',
                                    'step_label' => 'خطوة 4',
                                    'title' => 'المحاسبة',
                                    'description' => 'إنشاء قيود الذمم المدينة وسندات القبض تلقائيا',
                                    'icon' => 'heroicon-o-calculator',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '05',
                                    'step_label' => 'خطوة 5',
                                    'title' => 'التقارير',
                                    'description' => 'تحديث أعمار الديون وولاء العملاء لحظيا',
                                    'icon' => 'heroicon-o-chart-bar',
                                    'image' => null,
                                ],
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
                                [
                                    'step_number' => '01',
                                    'step_label' => 'خطوة 1',
                                    'title' => 'الحضور والإجازات',
                                    'description' => 'تسجيل الحضور والانصراف وساعات العمل الإضافية',
                                    'icon' => 'heroicon-o-clock',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '02',
                                    'step_label' => 'خطوة 2',
                                    'title' => 'الرواتب والمستحقات',
                                    'description' => 'احتساب الراتب والبدلات والسلف والخصومات آليا',
                                    'icon' => 'heroicon-o-document-currency-dollar',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '03',
                                    'step_label' => 'خطوة 3',
                                    'title' => 'الصرف والخزينة',
                                    'description' => 'صرف الرواتب وتحديث أرصدة البنوك والخزائن',
                                    'icon' => 'heroicon-o-banknotes',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '04',
                                    'step_label' => 'خطوة 4',
                                    'title' => 'المحاسبة',
                                    'description' => 'ترحيل قيود مصروفات الرواتب ومراكز التكلفة تلقائيا',
                                    'icon' => 'heroicon-o-calculator',
                                    'image' => null,
                                ],
                                [
                                    'step_number' => '05',
                                    'step_label' => 'خطوة 5',
                                    'title' => 'التقارير',
                                    'description' => 'تحديث تقارير تكلفة العمالة والأداء لحظيا',
                                    'icon' => 'heroicon-o-presentation-chart-line',
                                    'image' => null,
                                ],
                            ],
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'sectors_showcase',
                    'title' => 'مصمم لأنواع نشاط مختلفة',
                    'subtitle' => 'اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.',
                    'content' => 'القطاعات',
                    'items' => [
                        [
                            'key' => 'retail-stores',
                            'slug' => 'retail-stores',
                            'name' => 'متاجر التجزئة',
                            'title' => 'متاجر التجزئة',
                            'preview_title' => 'نقطة البيع السريعة POS',
                            'description' => 'بيع سريع بالباركود وجرد دوري وتنبيه قبل نفاذ الأصناف لمنع ضياع المبيعات.',
                            'highlights' => [
                                'مسح باركود فوري',
                                'طباعة إيصالات حرارية',
                                'جرد سريع للأصناف',
                            ],
                            'icon' => 'heroicon-o-shopping-bag',
                            'image' => null,
                        ],
                        [
                            'key' => 'supermarket',
                            'slug' => 'supermarket',
                            'name' => 'السوبر ماركت',
                            'title' => 'السوبر ماركت',
                            'preview_title' => 'مخزون الأصناف والباركود والورديات',
                            'description' => 'واجهة لمس متطورة للطوابير الكبيرة، دعم موازين الباركود ومراقبة حركة الكاشير.',
                            'highlights' => [
                                'دعم موازين الباركود',
                                'تنبيه النواقص الآلي',
                                'تسوية الورديات',
                            ],
                            'icon' => 'heroicon-o-shopping-cart',
                            'image' => null,
                        ],
                        [
                            'key' => 'wholesale',
                            'slug' => 'wholesale',
                            'name' => 'الجملة',
                            'title' => 'الجملة',
                            'preview_title' => 'أوامر البيع والفوترة المعتمدة',
                            'description' => 'أوامر بيع فورية، حدود ائتمان ذكية، ومتابعة دقيقة لمديونيات وتحصيلات العملاء.',
                            'highlights' => [
                                'أسعار قطاعي وجملة',
                                'حدود ائتمان العملاء',
                                'فواتير ضريبية A4',
                            ],
                            'icon' => 'heroicon-o-archive-box',
                            'image' => null,
                        ],
                        [
                            'key' => 'distribution-companies',
                            'slug' => 'distribution-companies',
                            'name' => 'شركات التوزيع',
                            'title' => 'شركات التوزيع',
                            'preview_title' => 'حسابات العملاء والمستودعات',
                            'description' => 'مستودعات متعددة، حركة بضائع لحظية بين الفروع، وكشوف حسابات مفصلة لكل عميل.',
                            'highlights' => [
                                'تتبع خطوط التوزيع',
                                'كشوف حسابات تفصيلية',
                                'إرسال واستلام بضاعة',
                            ],
                            'icon' => 'heroicon-o-truck',
                            'image' => null,
                        ],
                        [
                            'key' => 'restaurants-cafes',
                            'slug' => 'restaurants-cafes',
                            'name' => 'المطاعم والكافيهات',
                            'title' => 'المطاعم والكافيهات',
                            'preview_title' => 'كاشير اللمس وإقفال اليومية EOD',
                            'description' => 'نقطة بيع لمس سريعة، طرق دفع متعددة، وتقفيل ورديات ومصروفات نقدية دقيقة.',
                            'highlights' => [
                                'طرق دفع كاش وفيزا',
                                'تسجيل مصروفات ونثريات',
                                'إقفال اليومية EOD',
                            ],
                            'icon' => 'heroicon-o-cake',
                            'image' => null,
                        ],
                        [
                            'key' => 'commercial-companies',
                            'slug' => 'commercial-companies',
                            'name' => 'الشركات التجارية',
                            'title' => 'الشركات التجارية',
                            'preview_title' => 'إدارة الخزائن والحسابات والأرباح',
                            'description' => 'دورة محاسبية كاملة من مشتريات وموردين وخزائن وحتى ميزان المراجعة والأرباح.',
                            'highlights' => [
                                'أرصدة الخزائن والبنوك',
                                'مراكز التكلفة',
                                'أرباح وخسائر لحظية',
                            ],
                            'icon' => 'heroicon-o-building-office',
                            'image' => null,
                        ],
                        [
                            'key' => 'multi-branch',
                            'slug' => 'multi-branch',
                            'name' => 'الأنشطة متعددة الفروع',
                            'title' => 'الأنشطة متعددة الفروع',
                            'preview_title' => 'إدارة مركزية لجميع الفروع',
                            'description' => 'كل فروعك ومستودعاتك في شاشة مركزية واحدة مع عزل الصلاحيات وحسابات كل فرع.',
                            'highlights' => [
                                'عزل حسابات كل فرع',
                                'تحويلات بين الفروع',
                                'مقارنة أداء الفروع',
                            ],
                            'icon' => 'heroicon-o-building-storefront',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 4,
                ],
                [
                    'section_key' => 'why_sa7sa7',
                    'title' => 'مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك',
                    'subtitle' => 'ليه صحصح؟',
                    'content' => null,
                    'items' => [
                        [
                            'number' => '01',
                            'title' => 'كل عملياتك في مكان واحد',
                            'description' => null,
                            'icon' => 'heroicon-o-squares-2x2',
                            'image' => null,
                        ],
                        [
                            'number' => '02',
                            'title' => 'رؤية أوضح لأداء أعمالك',
                            'description' => null,
                            'icon' => 'heroicon-o-eye',
                            'image' => null,
                        ],
                        [
                            'number' => '03',
                            'title' => 'إدارة أسهل للمخزون',
                            'description' => null,
                            'icon' => 'heroicon-o-archive-box',
                            'image' => null,
                        ],
                        [
                            'number' => '04',
                            'title' => 'متابعة دقيقة للحسابات',
                            'description' => null,
                            'icon' => 'heroicon-o-calculator',
                            'image' => null,
                        ],
                        [
                            'number' => '05',
                            'title' => 'تحكم كامل في صلاحيات فريقك',
                            'description' => null,
                            'icon' => 'heroicon-o-shield-check',
                            'image' => null,
                        ],
                        [
                            'number' => '06',
                            'title' => 'دعم تعدد الفروع',
                            'description' => null,
                            'icon' => 'heroicon-o-building-storefront',
                            'image' => null,
                        ],
                        [
                            'number' => '07',
                            'title' => 'تقارير تساعدك على اتخاذ قرارات أفضل',
                            'description' => null,
                            'icon' => 'heroicon-o-presentation-chart-line',
                            'image' => null,
                        ],
                        [
                            'number' => '08',
                            'title' => 'تقليل العمليات اليدوية والأخطاء',
                            'description' => null,
                            'icon' => 'heroicon-o-bolt',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف جميع المميزات',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 5,
                ],
                [
                    'section_key' => 'tech_security',
                    'title' => 'أساس تقني تعتمد عليه',
                    'subtitle' => 'بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.',
                    'content' => 'التقنية والأمان',
                    'items' => [
                        [
                            'title' => 'صلاحيات حسب الدور',
                            'subtitle' => 'لكل مستخدم',
                            'icon' => 'check',
                            'image' => null,
                        ],
                        [
                            'title' => 'سجل مراقبة العمليات',
                            'subtitle' => 'كل تعديل وإضافة',
                            'icon' => 'check',
                            'image' => null,
                        ],
                        [
                            'title' => 'تشفير وحفظ تلقائي',
                            'subtitle' => 'للبيانات',
                            'icon' => 'check',
                            'image' => null,
                        ],
                        [
                            'title' => 'يعمل على كل الأجهزة',
                            'subtitle' => 'كمبيوتر وتابلت وموبايل',
                            'icon' => 'check',
                            'image' => null,
                        ],
                        [
                            'title' => 'تنبيهات واتساب',
                            'subtitle' => 'للتنبيهات المهمة',
                            'icon' => 'check',
                            'image' => null,
                        ],
                        [
                            'title' => 'متوافق مع الفاتورة الإلكترونية المصرية',
                            'subtitle' => null,
                            'icon' => 'check',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اطلع على تفاصيل الأمان',
                    'cta_url' => '/about',
                    'is_active' => true,
                    'sort_order' => 6,
                ],
                [
                    'section_key' => 'cta',
                    'title' => 'جاهز تنقل شركتك لمستوى أعلى من التنظيم؟',
                    'subtitle' => 'احجز جلسة تعريفية مجانية مع خبراء صحصح واكتشف كيف نوفر وقت فريقك وتكاليف التشغيل.',
                    'content' => null,
                    'items' => [],
                    'cta_text' => 'احجز عرضاً توضيحياً الآن',
                    'cta_url' => '/contact?type=demo_request',
                    'is_active' => true,
                    'sort_order' => 7,
                ],
            ];

            foreach ($homeSections as $section) {
                $existing = PageSection::where('page_id', $home->id)
                    ->where('section_key', $section['section_key'])
                    ->first();

                if ($existing && $section['section_key'] === 'why_sa7sa7' && $existing->title === 'ليه صحصح؟') {
                    $existing->update($section);

                    continue;
                }

                if (! $existing && $section['section_key'] === 'tech_security') {
                    $legacySecurity = PageSection::where('page_id', $home->id)
                        ->where('section_key', 'security_tech')
                        ->where('title', 'الأمان والبنية التقنية')
                        ->first();

                    if ($legacySecurity) {
                        $legacySecurity->update($section);

                        continue;
                    }
                }

                if (! $existing) {
                    PageSection::create([
                        'page_id' => $home->id,
                        ...$section,
                    ]);
                }
            }
        }

        if ($about) {
            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'hero'],
                [
                    'title' => 'بنؤمن إن كل مشروع يستحق إدارة أذكى',
                    'subtitle' => 'قصتنا ورؤيتنا',
                    'content' => 'صحصح اتعمل علشان يساعد أصحاب الأعمال يديروا تفاصيل شغلهم بشكل أوضح وأسهل. جمعنا أهم أدوات إدارة النشاط التجاري في منظومة واحدة، علشان تقدر تركز على نمو شغلك بدل ما تضيع وقتك بين تفاصيل متفرقة.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'يستحق إدارة أذكى',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'تعرّف على رؤيتنا',
                            'description' => '#vision',
                            'url' => '#vision',
                            'icon' => 'heroicon-o-arrow-down',
                        ],
                        [
                            'key' => 'highlights',
                            'title' => 'نقاط مميزة',
                            'tags' => [
                                'مبيعات ومخزون وحسابات',
                                'وحدات مترابطة',
                            ],
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'صحصح ERP',
                            'subtitle' => 'لوحة التحكم',
                            'image' => null,
                        ],
                        [
                            'key' => 'sales',
                            'title' => 'المبيعات',
                            'subtitle' => 'عمليات وفواتير',
                            'description' => null,
                        ],
                        [
                            'key' => 'inventory',
                            'title' => 'المخزون',
                            'subtitle' => 'أرصدة وحركة',
                            'description' => null,
                        ],
                        [
                            'key' => 'reports',
                            'title' => 'التقارير',
                            'subtitle' => 'رؤية أوضح',
                            'description' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف صحصح',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'our_story'],
                [
                    'title' => 'كل فكرة كبيرة بتبدأ من احتياج حقيقي',
                    'subtitle' => 'حكايتنا',
                    'content' => null,
                    'items' => [
                        [
                            'key' => 'paragraph_1',
                            'title' => 'الفقرة الأولى',
                            'description' => 'إدارة أي نشاط تجاري فيها تفاصيل كتير؛ مبيعات، مخزون، حسابات، عملاء، موظفين، وفروع. ومع زيادة التفاصيل، بيكون من الصعب متابعة كل حاجة بشكل منظم.',
                        ],
                        [
                            'key' => 'paragraph_2',
                            'title' => 'الفقرة الثانية',
                            'description' => 'من هنا بتبدأ فكرة صحصح: منظومة تجمع العمليات الأساسية للنشاط التجاري في مكان واحد، وتساعد صاحب العمل يشوف الصورة بشكل أوضح ويتحكم في تفاصيل شغله.',
                        ],
                        [
                            'key' => 'visual',
                            'title' => 'منظومة واحدة',
                            'subtitle' => 'صحصح ERP',
                            'tags' => [
                                'مبيعات',
                                'مخزون',
                                'حسابات',
                                'فروع',
                                'عملاء',
                            ],
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'شوف الوحدات اللي بتجمعها المنظومة',
                    'cta_url' => '/features#units',
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'our_vision'],
                [
                    'title' => 'رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى',
                    'subtitle' => 'رؤيتنا',
                    'content' => 'نسعى لتقديم تجربة تقنية تساعد الأنشطة التجارية على إدارة عملياتها بوضوح، والاستفادة من البيانات، واتخاذ قرارات أفضل، من خلال منظومة مترابطة وسهلة الاستخدام.',
                    'items' => [
                        [
                            'key' => 'pillars',
                            'title' => 'ركائز الرؤية',
                            'tags' => [
                                'إدارة بوضوح',
                                'بيانات مترابطة',
                                'قرارات واعية',
                            ],
                        ],
                        [
                            'key' => 'visual',
                            'title' => 'العقد المترابطة',
                            'tags' => [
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
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'our_mission'],
                [
                    'title' => 'نحوّل تعقيد الإدارة إلى تجربة منظمة',
                    'subtitle' => 'رسالتنا',
                    'content' => 'مهمتنا هي توفير أدوات تساعد أصحاب الأعمال على تنظيم عمليات البيع والمخزون والحسابات والعملاء والموظفين، وتسهيل متابعة الأنشطة التجارية من خلال تجربة موحدة.',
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
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 3,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'values'],
                [
                    'title' => 'قيم نلمسها في كل تفصيلة.',
                    'subtitle' => 'المبادئ اللي بنبني عليها صحصح',
                    'content' => 'القيم مش شعارات على الورق؛ دي الطريقة اللي بنبني بيها تجربة تساعدك تدير شغلك بوضوح أكبر.',
                    'items' => [
                        [
                            'key' => 'compass',
                            'title' => 'بوصلة صحصح',
                            'description' => 'وضوح في كل خطوة، وترابط يصنع صورة أكمل.',
                            'image' => null,
                        ],
                        [
                            'key' => 'footer_text',
                            'title' => 'من مبادئ واضحة إلى تجربة عمل أكثر ترابطاً',
                        ],
                        [
                            'step_number' => '01',
                            'key' => 'simplicity',
                            'title' => 'البساطة',
                            'description' => 'خطوات أوضح وواجهة تساعدك توصل لما تحتاجه من غير تعقيد.',
                            'badge' => 'تجربة أسهل',
                            'image' => null,
                        ],
                        [
                            'step_number' => '02',
                            'key' => 'innovation',
                            'title' => 'الابتكار',
                            'description' => 'أفكار عملية تطوّر تجربة إدارة الأعمال وتخدم احتياجات النشاط.',
                            'badge' => 'أفكار لها أثر',
                            'image' => null,
                        ],
                        [
                            'step_number' => '03',
                            'key' => 'trust',
                            'title' => 'الثقة',
                            'description' => 'وضوح في عرض العمليات والبيانات يدعم متابعة مطمئنة.',
                            'badge' => 'وضوح يعتمد عليه',
                            'image' => null,
                        ],
                        [
                            'step_number' => '04',
                            'key' => 'connectivity',
                            'title' => 'الترابط',
                            'description' => 'جمع تفاصيل العمل في منظومة واحدة يساعدك تشوف الصورة كاملة.',
                            'badge' => 'صورة متكاملة',
                            'image' => null,
                        ],
                        [
                            'step_number' => '05',
                            'key' => 'flexibility',
                            'title' => 'المرونة',
                            'description' => 'نراعي اختلاف الأنشطة وطرق العمل والاحتياجات من مشروع لآخر.',
                            'badge' => 'لكل نشاط طريقته',
                            'image' => null,
                        ],
                        [
                            'step_number' => '06',
                            'key' => 'continuous_improvement',
                            'title' => 'التطور المستمر',
                            'description' => 'نبحث دائماً عن فرص تحسن تجربة استخدام المنظومة وأدواتها.',
                            'badge' => 'تحسين مستمر',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف كيف يعمل صحصح',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 4,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $about->id, 'section_key' => 'cta'],
                [
                    'title' => 'خلّي صحصح جزء من رحلة نجاحك',
                    'subtitle' => 'الخطوة الجاية',
                    'content' => 'اكتشف إمكانيات صحصح وابدأ خطوة جديدة نحو إدارة أكثر تنظيماً ووضوحاً.',
                    'items' => [
                        [
                            'key' => 'secondary_cta',
                            'title' => 'تواصل معانا',
                            'description' => '/contact',
                            'url' => '/contact',
                            'icon' => 'heroicon-o-chat-bubble-left-right',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف المميزات',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 5,
                ]
            );

            PageSection::updateOrCreate(
                ['page_id' => $about->id, 'section_key' => 'mission_vision'],
                [
                    'title' => 'رؤيتنا ورسالتنا',
                    'subtitle' => 'تمكين الشركات الصغيرة والمتوسطة بأدوات إدارة مؤسسية سهلة',
                    'content' => '<p>نؤمن بأن التحول الرقمي لا يجب أن يكون معقداً أو مكلفاً، لذلك بنينا صحصح ليكون واضحاً وسريعاً وقابلاً للتوسع.</p>',
                    'items' => [
                        [
                            'title' => 'الرؤية',
                            'description' => 'أن نكون المنصة السحابية الأولى لإدارة الأعمال في العالم العربي.',
                            'icon' => 'heroicon-o-eye',
                        ],
                        [
                            'title' => 'الرسالة',
                            'description' => 'تقديم نظام ERP متكامل يرفع كفاءة التشغيل ودقة التقارير المالية.',
                            'icon' => 'heroicon-o-rocket-launch',
                        ],
                    ],
                    'cta_text' => 'تواصل مع فريقنا',
                    'cta_url' => '/contact',
                    'is_active' => true,
                    'sort_order' => 6,
                ]
            );
        }

        if ($contact) {
            PageSection::firstOrCreate(
                ['page_id' => $contact->id, 'section_key' => 'hero'],
                [
                    'title' => 'كل شغل له سؤال. إحنا هنا نسمعك.',
                    'subtitle' => 'خلينا نبدأ حواراً مفيداً',
                    'content' => 'احكيلنا عن نشاطك أو عن الجزء الذي تريد فهمه في صحصح. اكتب استفسارك وسنساعدك على تحديد الخطوة المناسبة.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'إحنا هنا',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'تعرّف على المميزات',
                            'description' => '/features',
                            'url' => '/features',
                            'icon' => null,
                        ],
                        [
                            'key' => 'note',
                            'title' => 'ابدأ بسؤالك، وسنرتب الحديث حول احتياج نشاطك.',
                            'description' => null,
                            'icon' => 'heroicon-o-sparkles',
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'مساحة عملك تبدأ من هنا',
                            'footer_caption' => 'منظومة واحدة لإدارة تفاصيل العمل',
                            'image' => null,
                        ],
                        [
                            'key' => 'business_first',
                            'title' => 'نشاطك أولاً',
                            'subtitle' => 'نقاش يناسب احتياجك',
                            'description' => null,
                            'icon' => 'heroicon-o-sparkles',
                        ],
                        [
                            'key' => 'clear_step',
                            'title' => 'خطوة واضحة',
                            'subtitle' => 'من السؤال إلى الصورة الكاملة',
                            'description' => null,
                            'icon' => 'heroicon-o-check-circle',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتب رسالتك',
                    'cta_url' => '#contact-form',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $contact->id, 'section_key' => 'cta'],
                [
                    'title' => 'أسئلة شائعة',
                    'subtitle' => 'إجابات قبل أن تبدأ',
                    'content' => 'إليك إجابات مختصرة عن التواصل وما يمكنك استكشافه الآن.',
                    'items' => [
                        [
                            'key' => 'how-to-contact',
                            'title' => 'كيف أتواصل مع فريق صحصح؟',
                            'description' => 'يمكنك إرسال رسالتك مباشرة عبر نموذج التواصل في هذه الصفحة، أو التواصل عبر البريد الإلكتروني والهاتف المسجلين في بيانات المنصة، وسيرد عليك فريقنا خلال ساعات العمل.',
                            'is_default' => true,
                            'image' => null,
                        ],
                        [
                            'key' => 'request-demo',
                            'title' => 'هل أستطيع طلب عرض توضيحي؟',
                            'description' => 'نعم، يمكنك اختيار طلب عرض توضيحي من نموذج التواصل وتحديد اسم النشاط وعدد الفروع، وسيقوم فريقنا بترتيب عرض عملي يناسب احتياجك.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'message-details',
                            'title' => 'ما المعلومات التي أكتبها في الرسالة؟',
                            'description' => 'يفضل كتابة اسمك، وسيلة التواصل المناسبة (البريد الإلكتروني أو الهاتف)، طبيعة نشاطك التجاري، وأي وحدة أو استفسار ترغب في معرفته لنتمكن من مساعدتك بأسرع وقت.',
                            'is_default' => false,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'شاهد المميزات بالتفصيل',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            $cleanWhatsapp = '201288863631';
            $baseWhatsappUrl = 'https://wa.me/' . $cleanWhatsapp;

            PageSection::firstOrCreate(
                ['page_id' => $contact->id, 'section_key' => 'inquiry_form'],
                [
                    'title' => 'خلينا نفهم احتياجك.',
                    'subtitle' => 'تواصل مع فريق صحصح',
                    'content' => 'املأ النموذج بالتفاصيل التي تناسبك. يمكنك السؤال عن النظام، الوحدات، الأسعار أو طريقة ملاءمته لعملك.',
                    'items' => [
                        'quick_badge' => 'نموذج استشارة سريع',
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
                        'whatsapp_number_clean' => $cleanWhatsapp,
                        'whatsapp_template' => "انا اسمى {name} \nموضوع رسالتى هو {message}",
                        'whatsapp_qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($baseWhatsappUrl),
                        'inquiry_types' => [
                            'استفسار عام',
                            'طلب عرض توضيحي (Demo)',
                            'الأسعار والباقات',
                            'الدعم الفني',
                        ],
                        'fields' => [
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
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'إرسال الاستفسار والتواصل عبر الواتساب',
                    'cta_url' => '/sectors',
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );
        }

        if ($advantages) {
            PageSection::firstOrCreate(
                ['page_id' => $advantages->id, 'section_key' => 'hero'],
                [
                    'title' => 'كل إمكانيات شغلك... فى منظومة واحدة',
                    'subtitle' => '١٢ وحدة متكاملة',
                    'content' => 'اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين، من خلال منظومة ذكية مترابطة تمنحك تحكماً كاملاً في كل تفاصيل أعمالك.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'فى منظومة واحدة',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرض توضيحي',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'لوحة تحكم صحصح',
                            'description' => 'المبيعات • المخزون • التقارير',
                            'footer_caption' => 'المبيعات • المخزون • التقارير',
                            'tags' => ['المبيعات', 'المخزون', 'الخزينة'],
                            'image' => null,
                        ],
                        [
                            'key' => 'ticker_items',
                            'title' => 'شريط الوحدات المتحرك',
                            'tags' => [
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
                    ],
                    'image' => null,
                    'cta_text' => 'استكشف المميزات',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $advantages->id, 'section_key' => 'units_explorer'],
                [
                    'title' => 'وحدات صحصح',
                    'subtitle' => 'صحصح بتجمع عمليات شركتك كلها في مكان واحد. اختار قسم أو وحدة وشوف إمكانياتها وشاشتها من جوه النظام.',
                    'content' => 'وحدات صحصح',
                    'items' => [
                        [
                            'key' => 'sales-management',
                            'category_key' => 'sales-customers',
                            'index' => '01/12',
                            'title' => 'إدارة المبيعات',
                            'description' => 'من عرض السعر للفاتورة والتحصيل في دورة واحدة مرتبطة بالمخزون والخزينة.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [
                                'عروض أسعار وأوامر بيع',
                                'فواتير بيع وتحصيل',
                                'سداد نقدي أو بنكي أو آجل',
                                'ربط الفواتير بحساب العميل',
                            ],
                            'summary_badge' => 'دورة بيع منظمة ومستحقات عملاء واضحة.',
                            'image' => null,
                        ],
                        [
                            'key' => 'pos',
                            'category_key' => 'sales-customers',
                            'index' => '02/12',
                            'title' => 'نقطة البيع POS',
                            'description' => 'شاشة كاشير سريعة بتدعم الباركود والورديات.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'customers-crm',
                            'category_key' => 'sales-customers',
                            'index' => '03/12',
                            'title' => 'العملاء وCRM',
                            'description' => 'ملف موحد يجمع بيانات العميل وسجل تواصله ومعاملاته التجارية.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'inventory-management',
                            'category_key' => 'inventory-purchasing',
                            'index' => '04/12',
                            'title' => 'إدارة المخزون',
                            'description' => 'تابع أرصدة الأصناف وحركتها بين المخازن والفروع.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [
                                'إدارة عدة مخازن',
                                'جرد وتسويات بالباركود',
                                'تنبيهات حد إعادة الطلب',
                                'تحويلات بين الفروع',
                            ],
                            'summary_badge' => 'رؤية أوضح للأرصدة وحركة البضائع.',
                            'image' => null,
                        ],
                        [
                            'key' => 'purchasing-management',
                            'category_key' => 'inventory-purchasing',
                            'index' => '05/12',
                            'title' => 'إدارة المشتريات',
                            'description' => 'سجّل طلبات الشراء وفواتير الموردين واستلام البضاعة.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'suppliers-management',
                            'category_key' => 'inventory-purchasing',
                            'index' => '06/12',
                            'title' => 'إدارة الموردين',
                            'description' => 'بيانات الموردين وفواتيرهم ومواعيد الاستحقاق.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'accounts-treasury',
                            'category_key' => 'finance-reports',
                            'index' => '07/12',
                            'title' => 'الحسابات والخزينة',
                            'description' => 'أرصدة الخزائن والحسابات البنكية والمصروفات.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [
                                'خزائن رئيسية وفرعية',
                                'حسابات بنكية وشيكات',
                                'تسجيل المصروفات',
                                'مطابقة المبيعات والمبالغ المستلمة',
                            ],
                            'summary_badge' => 'متابعة أوضح للسيولة والحركة المالية.',
                            'image' => null,
                        ],
                        [
                            'key' => 'accounting',
                            'category_key' => 'finance-reports',
                            'index' => '08/12',
                            'title' => 'المحاسبة',
                            'description' => 'قيود وتقارير مالية مرتبطة بعمليات النظام.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'reports-analytics',
                            'category_key' => 'finance-reports',
                            'index' => '09/12',
                            'title' => 'التقارير والتحليلات',
                            'description' => 'لوحات وتقارير للمبيعات والمخزون والنتائج المالية.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'branches-warehouses',
                            'category_key' => 'admin-control',
                            'index' => '10/12',
                            'title' => 'الفروع والمخازن',
                            'description' => 'أدر الفروع والمستودعات من لوحة مركزية.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [
                                'بيانات مستقلة أو مجمعة',
                                'تحويلات بضائع',
                                'متابعة أداء الفروع',
                                'تنظيم العمليات حسب الفرع',
                            ],
                            'summary_badge' => 'متابعة الفروع وحركة البضائع بينها.',
                            'image' => null,
                        ],
                        [
                            'key' => 'hr',
                            'category_key' => 'admin-control',
                            'index' => '11/12',
                            'title' => 'الموارد البشرية',
                            'description' => 'بيانات فريق العمل والحضور والرواتب.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'users-permissions',
                            'category_key' => 'admin-control',
                            'index' => '12/12',
                            'title' => 'المستخدمون والصلاحيات',
                            'description' => 'حدد اللي يقدر كل دور يوصله وتابع التعديلات.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'bullets' => [],
                            'summary_badge' => null,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $advantages->id, 'section_key' => 'units_linkage'],
                [
                    'title' => 'العملية الواحدة بتتسجل مرة، وأثرها بيظهر في باقي الوحدات. دوس على أي خطوة.',
                    'subtitle' => 'ترابط الوحدات',
                    'content' => 'ترابط الوحدات',
                    'items' => [
                        [
                            'step_number' => '01',
                            'title' => 'بيع',
                            'description' => 'تسجيل الفاتورة وإتمام عملية البيع.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'step_number' => '02',
                            'title' => 'مخزون',
                            'description' => 'تحديث رصيد الأصناف بعد إتمام البيع.',
                            'is_default' => true,
                            'image' => null,
                        ],
                        [
                            'step_number' => '03',
                            'title' => 'خزينة',
                            'description' => 'إثبات حركة النقدية والتحصيل في الخزينة.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'step_number' => '04',
                            'title' => 'عميل',
                            'description' => 'تحديث سجل العميل والمديونيات تلقائياً.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'step_number' => '05',
                            'title' => 'تقارير',
                            'description' => 'تحديث المؤشرات والتقارير اللحظية للنظام.',
                            'is_default' => false,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $advantages->id, 'section_key' => 'general_features'],
                [
                    'title' => 'إمكانات مشتركة بين كل الوحدات',
                    'subtitle' => 'إمكانات مشتركة في النظام كله، مش مرتبطة بوحدة واحدة.',
                    'content' => 'تختلف التفاصيل المتاحة حسب الإعداد والوحدات المفعلة لحسابك.',
                    'items' => [
                        [
                            'title' => 'نظام سحابي',
                            'description' => null,
                            'image' => null,
                        ],
                        [
                            'title' => 'واجهة متوافقة مع الكمبيوتر والموبايل',
                            'description' => null,
                            'image' => null,
                        ],
                        [
                            'title' => 'تنبيهات واتساب',
                            'description' => null,
                            'image' => null,
                        ],
                        [
                            'title' => 'الفاتورة الإلكترونية ضمن وحدة المبيعات',
                            'description' => null,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'مميزات عامة',
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 3,
                ]
            );
        }

        if ($solutions) {
            PageSection::firstOrCreate(
                ['page_id' => $solutions->id, 'section_key' => 'hero'],
                [
                    'title' => 'مهما كان نشاطك... صحصح فاهم شغلك',
                    'subtitle' => 'حلول ذكية لمختلف الأنشطة التجارية',
                    'content' => 'كل نشاط تجاري له تحدياته وطريقة إدارته، وصحصح بيقدم لك الحلول اللي تساعدك تدير تفاصيل شغلك، وتتابع عملياتك، وتتحكم في كل حاجة من مكان واحد.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'صحصح فاهم شغلك',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرضاً توضيحياً',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'لوحة تحكم صحصح',
                            'description' => 'المبيعات • المخزون • التقارير',
                            'footer_caption' => 'المبيعات • المخزون • التقارير',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف الحل المناسب لنشاطك',
                    'cta_url' => '#solutions-list',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $solutions->id, 'section_key' => 'by_activity'],
                [
                    'title' => 'حلول حسب نشاطك',
                    'subtitle' => 'كل نشاط له طريقته. اختار نشاطك وشوف التحديات الشائعة فيه، والوحدات اللي بتساعدك تنظم شغلك.',
                    'content' => 'حلول حسب نشاطك',
                    'items' => [
                        [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'محلات الملابس والأزياء',
                            'description' => 'تنظيم بيع الملابس ومتابعة الأصناف عبر الفروع.',
                            'challenges' => [
                                'متابعة رصيد كل صنف',
                                'تشتت المبيعات بين الفروع',
                                'صعوبة معرفة المنتجات الأكثر مبيعاً',
                            ],
                            'how_sa7sa7_helps' => [
                                'تنظيم المنتجات ضمن بيانات الأصناف',
                                'متابعة أرصدة المخزون وحركة الفروع',
                                'مراجعة تقارير المبيعات والمخزون',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'الفروع', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'supermarket-grocery',
                            'slug' => 'supermarket-grocery',
                            'title' => 'السوبر ماركت والبقالة',
                            'description' => 'إدارة البيع السريع والأصناف وحركة المخزون.',
                            'challenges' => [
                                'كثرة المنتجات وتعدد الأصناف',
                                'الحاجة لسرعة تسجيل البيع',
                                'متابعة نواقص المخزون والجرد',
                            ],
                            'how_sa7sa7_helps' => [
                                'استخدام نقطة البيع والباركود في تسجيل البيع',
                                'متابعة أرصدة الأصناف وحركاتها',
                                'مراجعة تقارير المبيعات والمخزون',
                            ],
                            'related_modules' => ['نقطة البيع POS', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'restaurants-cafes',
                            'slug' => 'restaurants-cafes',
                            'title' => 'المطاعم والكافيهات',
                            'description' => 'متابعة عمليات البيع والخزينة والمخزون من مكان واحد.',
                            'challenges' => [
                                'تعدد عمليات البيع وطرق السداد',
                                'متابعة الإيرادات والمصروفات',
                                'الحاجة لمراجعة أداء النشاط',
                            ],
                            'how_sa7sa7_helps' => [
                                'تسجيل عمليات البيع عبر نقطة البيع',
                                'متابعة حركات الخزينة والمصروفات',
                                'استخدام تقارير المبيعات والأداء',
                            ],
                            'related_modules' => ['نقطة البيع POS', 'المبيعات', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'electronics-mobiles',
                            'slug' => 'electronics-mobiles',
                            'title' => 'الإلكترونيات والموبايلات',
                            'description' => 'تنظيم مبيعات المنتجات ومتابعة المخزون والعملاء.',
                            'challenges' => [
                                'تعدد المنتجات والموديلات',
                                'متابعة الأرصدة المتاحة',
                                'تنظيم الفواتير وحسابات العملاء',
                            ],
                            'how_sa7sa7_helps' => [
                                'إدارة الأصناف ضمن المخزون',
                                'تسجيل المبيعات والفواتير',
                                'متابعة بيانات العملاء وتقارير البيع',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'العملاء', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'pharmacies',
                            'slug' => 'pharmacies',
                            'title' => 'الصيدليات',
                            'description' => 'إدارة عمليات البيع والأصناف والمخزون في منظومة واحدة.',
                            'challenges' => [
                                'تعدد الأصناف والمنتجات',
                                'متابعة أرصدة المخزون',
                                'تنظيم عمليات البيع ومراجعتها',
                            ],
                            'how_sa7sa7_helps' => [
                                'تنظيم الأصناف في المخزون',
                                'تسجيل عمليات البيع',
                                'مراجعة تقارير المبيعات والأرصدة',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'distribution-trade',
                            'slug' => 'distribution-trade',
                            'title' => 'شركات التوزيع والتجارة',
                            'description' => 'متابعة العملاء والمبيعات والمخزون والفروع والحسابات.',
                            'challenges' => [
                                'تعدد العملاء والعمليات',
                                'تتبع المخزون بين المواقع',
                                'متابعة الفروع والحسابات',
                            ],
                            'how_sa7sa7_helps' => [
                                'إدارة ملفات العملاء والموردين',
                                'متابعة المخزون والفروع',
                                'مراجعة التقارير والحركات المالية',
                            ],
                            'related_modules' => ['المبيعات', 'المشتريات', 'العملاء والموردين', 'المخزون', 'الفروع', 'الحسابات', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'household-items',
                            'slug' => 'household-items',
                            'title' => 'الأدوات المنزلية',
                            'description' => 'تنظيم الأصناف والمبيعات وحركة المخزون بين الفروع.',
                            'challenges' => [
                                'تعدد الأصناف والكميات',
                                'متابعة البيع والمخزون',
                                'حركة المنتجات بين الفروع',
                            ],
                            'how_sa7sa7_helps' => [
                                'تنظيم الأصناف ومتابعة الأرصدة',
                                'تسجيل البيع عبر المبيعات أو POS',
                                'متابعة التحويلات والتقارير',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع POS', 'المخزون', 'الفروع', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                        [
                            'key' => 'multi-branch-activities',
                            'slug' => 'multi-branch-activities',
                            'title' => 'أنشطة متعددة الفروع',
                            'description' => 'متابعة الفروع والمخازن والمستخدمين من وحدات النظام.',
                            'challenges' => [
                                'صعوبة متابعة كل فرع',
                                'تشتت بيانات العمليات',
                                'اختلاف صلاحيات الموظفين',
                            ],
                            'how_sa7sa7_helps' => [
                                'متابعة الفروع من إدارة مركزية',
                                'حركة مخزون وتحويلات بين الفروع',
                                'تنظيم صلاحيات المستخدمين ومراجعة التقارير',
                            ],
                            'related_modules' => ['الفروع', 'المخزون', 'المستخدمون والصلاحيات', 'التقارير'],
                            'preview_caption' => 'لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => null,
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $solutions->id, 'section_key' => 'cta'],
                [
                    'title' => 'جاهز تنقل إدارة شغلك لمستوى جديد؟',
                    'subtitle' => 'ابدأ مع صحصح واكتشف إزاي منظومة واحدة تقدر تساعدك تتحكم في تفاصيل نشاطك.',
                    'content' => 'ابدأ مع صحصح واكتشف إزاي منظومة واحدة تقدر تساعدك تتحكم في تفاصيل نشاطك.',
                    'items' => [
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرضاً توضيحياً',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'جرّب صحصح',
                    'cta_url' => '/register',
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );
        }

        if ($sectors) {
            PageSection::firstOrCreate(
                ['page_id' => $sectors->id, 'section_key' => 'hero'],
                [
                    'title' => 'من تجارة التجزئة للخدمات... صحصح معاك في كل خطوة',
                    'subtitle' => 'حلول متكاملة لمختلف القطاعات',
                    'content' => 'مهما كان مجال شغلك، صحصح بيوفر لك منظومة ذكية تساعدك تنظم عملياتك، وتتابع أداء نشاطك، وتدير تفاصيل شغلك من مكان واحد.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'صحصح معاك في كل خطوة',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرضاً توضيحياً',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'معاينة القطاعات',
                            'description' => null,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف القطاعات',
                    'cta_url' => '#sectors-list',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $sectors->id, 'section_key' => 'served_sectors'],
                [
                    'title' => 'القطاعات التي نخدمها',
                    'subtitle' => 'كل قطاع له طبيعة مختلفة. لكن الإدارة الناجحة محتاجة رؤية واضحة وتحكم في كل التفاصيل. صحصح بيساعدك تدير نشاطك من خلال أدوات متكاملة.',
                    'content' => 'القطاعات التي نخدمها',
                    'items' => [
                        [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'الملابس والأزياء',
                            'description' => 'مبيعات المنتجات ومتابعة المخزون عبر الفروع.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/clothing-fashion',
                            'image' => null,
                        ],
                        [
                            'key' => 'supermarket-food-retail',
                            'slug' => 'supermarket-food-retail',
                            'title' => 'السوبر ماركت والتجزئة الغذائية',
                            'description' => 'نقطة بيع سريعة ومتابعة للأصناف والأرصدة.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/supermarket-food-retail',
                            'image' => null,
                        ],
                        [
                            'key' => 'restaurants-cafes',
                            'slug' => 'restaurants-cafes',
                            'title' => 'المطاعم والكافيهات',
                            'description' => 'البيع والخزينة وتقارير الأداء.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/restaurants-cafes',
                            'image' => null,
                        ],
                        [
                            'key' => 'electronics-tech',
                            'slug' => 'electronics-tech',
                            'title' => 'الإلكترونيات والتكنولوجيا',
                            'description' => 'أصناف وفواتير وحسابات العملاء.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/electronics-tech',
                            'image' => null,
                        ],
                        [
                            'key' => 'trade-distribution',
                            'slug' => 'trade-distribution',
                            'title' => 'التجارة والتوزيع',
                            'description' => 'عملاء ومخزون وفروع وحسابات.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/trade-distribution',
                            'image' => null,
                        ],
                        [
                            'key' => 'home-appliances-furnishings',
                            'slug' => 'home-appliances-furnishings',
                            'title' => 'الأدوات المنزلية والمفروشات',
                            'description' => 'أصناف ومبيعات وحركة مخزون.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/home-appliances-furnishings',
                            'image' => null,
                        ],
                        [
                            'key' => 'pharmacies-medical',
                            'slug' => 'pharmacies-medical',
                            'title' => 'الصيدليات والمستلزمات الطبية',
                            'description' => 'الأصناف والبيع ومتابعة المخزون.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/pharmacies-medical',
                            'image' => null,
                        ],
                        [
                            'key' => 'beauty-personal-care',
                            'slug' => 'beauty-personal-care',
                            'title' => 'التجميل والعناية الشخصية',
                            'description' => 'منتجات ومبيعات ومخزون.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/beauty-personal-care',
                            'image' => null,
                        ],
                        [
                            'key' => 'auto-parts',
                            'slug' => 'auto-parts',
                            'title' => 'قطع غيار السيارات',
                            'description' => 'أصناف ومخزون وعمليات بيع.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/auto-parts',
                            'image' => null,
                        ],
                        [
                            'key' => 'multi-branch-companies',
                            'slug' => 'multi-branch-companies',
                            'title' => 'الشركات والأنشطة متعددة الفروع',
                            'description' => 'إدارة مركزية وصلاحيات وحركة مخزون.',
                            'cta_label' => 'اكتشف التفاصيل',
                            'url' => '/sectors/multi-branch-companies',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $sectors->id, 'section_key' => 'sector_details'],
                [
                    'title' => 'تفاصيل القطاع',
                    'subtitle' => 'اختار قطاعك وشوف التحديات الشائعة والوحدات المرتبطة به. تفاصيل التهيئة تختلف بحسب احتياج النشاط.',
                    'content' => 'تفاصيل القطاع',
                    'items' => [
                        [
                            'key' => 'clothing-fashion',
                            'slug' => 'clothing-fashion',
                            'title' => 'الملابس والأزياء',
                            'description' => 'متاجر الأزياء بتتعامل مع أصناف كتير وحركة بيع يومية. صحصح بيساعدك تسجل المبيعات وتتابع أرصدة المنتجات وتراجع الأداء من تقارير واضحة.',
                            'beneficiaries' => [
                                'متاجر الملابس',
                                'متاجر الأحذية',
                                'الحقائب والإكسسوارات',
                                'محلات الأزياء',
                                'متاجر متعددة الفروع',
                            ],
                            'common_challenges' => [
                                'متابعة رصيد كل صنف',
                                'تشتت المبيعات بين الفروع',
                                'معرفة الأصناف الأكثر مبيعاً',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'الفروع', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'supermarket-food-retail',
                            'slug' => 'supermarket-food-retail',
                            'title' => 'السوبر ماركت والتجزئة الغذائية',
                            'description' => 'الأنشطة اللي فيها أصناف كثيرة محتاجة سرعة في البيع ومتابعة دقيقة للمخزون. صحصح بيجمع نقطة البيع والمخزون والتقارير في مكان واحد.',
                            'beneficiaries' => [
                                'السوبر ماركت',
                                'الميني ماركت',
                                'محلات البقالة',
                                'المنتجات الغذائية',
                                'التجزئة الصغيرة والمتوسطة',
                            ],
                            'common_challenges' => [
                                'كثرة الأصناف وتعددها',
                                'سرعة تسجيل البيع',
                                'متابعة النواقص والجرد',
                            ],
                            'related_modules' => ['نقطة البيع', 'المخزون', 'الحسابات والخزينة', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'restaurants-cafes',
                            'slug' => 'restaurants-cafes',
                            'title' => 'المطاعم والكافيهات',
                            'description' => 'تابع عمليات البيع وحركة الخزينة والمخزون وراجع أداء نشاطك من التقارير.',
                            'beneficiaries' => [
                                'المطاعم',
                                'الكافيهات',
                                'محلات الحلويات',
                                'المخابز',
                                'الوجبات السريعة',
                            ],
                            'common_challenges' => [
                                'تعدد عمليات البيع وطرق السداد',
                                'متابعة الإيرادات والمصروفات',
                                'مراجعة أداء النشاط',
                            ],
                            'related_modules' => ['نقطة البيع', 'المبيعات', 'الحسابات والخزينة', 'المخزون', 'التقارير'],
                            'modules_note' => 'الوحدات المعروضة هي وحدات البيع والخزينة والمخزون والتقارير.',
                            'image' => null,
                        ],
                        [
                            'key' => 'electronics-tech',
                            'slug' => 'electronics-tech',
                            'title' => 'الإلكترونيات والتكنولوجيا',
                            'description' => 'تنظيم المنتجات ومتابعة المخزون وإدارة عمليات البيع في متاجر الأجهزة والتكنولوجيا، مع حساب واضح لكل عميل.',
                            'beneficiaries' => [
                                'محلات الموبايلات',
                                'متاجر الكمبيوتر',
                                'محلات الإلكترونيات',
                                'الأجهزة الكهربائية',
                                'الإكسسوارات التقنية',
                            ],
                            'common_challenges' => [
                                'تعدد المنتجات والموديلات',
                                'متابعة الأرصدة المتاحة',
                                'تنظيم الفواتير وحسابات العملاء',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'العملاء', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'trade-distribution',
                            'slug' => 'trade-distribution',
                            'title' => 'التجارة والتوزيع',
                            'description' => 'متابعة حركة البيع والمخزون والعملاء وتنظيم العمليات التجارية بصورة أكثر وضوحاً.',
                            'beneficiaries' => [
                                'شركات التجارة',
                                'شركات التوزيع',
                                'تجار الجملة',
                                'تجار التجزئة',
                                'شركات متعددة الفروع',
                            ],
                            'common_challenges' => [
                                'تعدد العملاء والعمليات',
                                'تتبع المخزون بين المواقع',
                                'متابعة الفروع والحسابات',
                            ],
                            'related_modules' => ['المبيعات', 'العملاء والموردين', 'المخزون', 'الفروع', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'home-appliances-furnishings',
                            'slug' => 'home-appliances-furnishings',
                            'title' => 'الأدوات المنزلية والمفروشات',
                            'description' => 'نظّم أصنافك وسجّل المبيعات وتابع حركة المخزون في متاجر مستلزمات المنزل.',
                            'beneficiaries' => [
                                'الأدوات المنزلية',
                                'المفروشات',
                                'محلات الأثاث',
                                'متاجر الديكور',
                                'مستلزمات المنزل',
                            ],
                            'common_challenges' => [
                                'تعدد الأصناف والكميات',
                                'متابعة البيع والمخزون',
                                'حركة المنتجات بين الفروع',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'الفروع', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'pharmacies-medical',
                            'slug' => 'pharmacies-medical',
                            'title' => 'الصيدليات والمستلزمات الطبية',
                            'description' => 'تنظيم الأصناف ومتابعة المبيعات والمخزون في الأنشطة اللي بتعتمد على تعدد المنتجات.',
                            'beneficiaries' => [
                                'الصيدليات',
                                'المستلزمات الطبية',
                                'المنتجات الصحية',
                            ],
                            'common_challenges' => [
                                'تعدد الأصناف والمنتجات',
                                'متابعة أرصدة المخزون',
                                'تنظيم عمليات البيع ومراجعتها',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'التقارير'],
                            'modules_note' => 'الوحدات المعروضة عامة لتنظيم الأصناف والبيع والمخزون.',
                            'image' => null,
                        ],
                        [
                            'key' => 'beauty-personal-care',
                            'slug' => 'beauty-personal-care',
                            'title' => 'التجميل والعناية الشخصية',
                            'description' => 'إدارة متاجر مستحضرات التجميل ومتابعة المنتجات والمبيعات والمخزون.',
                            'beneficiaries' => [
                                'مستحضرات التجميل',
                                'متاجر العطور',
                                'العناية بالبشرة',
                                'العناية بالشعر',
                                'العناية الشخصية',
                            ],
                            'common_challenges' => [
                                'تعدد الماركات والأصناف',
                                'متابعة الأرصدة',
                                'مراجعة المبيعات',
                            ],
                            'related_modules' => ['المبيعات', 'نقطة البيع', 'المخزون', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'auto-parts',
                            'slug' => 'auto-parts',
                            'title' => 'قطع غيار السيارات',
                            'description' => 'تنظيم الأصناف ومتابعة المخزون وعمليات البيع في متاجر قطع الغيار.',
                            'beneficiaries' => [
                                'محلات قطع الغيار',
                                'إكسسوارات السيارات',
                                'مستلزمات السيارات',
                            ],
                            'common_challenges' => [
                                'كثرة الأصناف الصغيرة',
                                'متابعة الأرصدة',
                                'تنظيم البيع والفواتير',
                            ],
                            'related_modules' => ['المبيعات', 'المخزون', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                        [
                            'key' => 'multi-branch-companies',
                            'slug' => 'multi-branch-companies',
                            'title' => 'الشركات والأنشطة متعددة الفروع',
                            'description' => 'إدارة العمليات ومتابعة الفروع والمخزون والصلاحيات من خلال منظومة موحدة.',
                            'beneficiaries' => [
                                'سلاسل المتاجر',
                                'الشركات التجارية',
                                'المؤسسات متعددة الفروع',
                                'مجموعات المتاجر',
                                'أنشطة تحتاج إدارة مركزية',
                            ],
                            'common_challenges' => [
                                'صعوبة متابعة كل فرع',
                                'تشتت بيانات العمليات',
                                'اختلاف صلاحيات الموظفين',
                            ],
                            'related_modules' => ['الفروع', 'المخزون', 'المستخدمون والصلاحيات', 'التقارير'],
                            'modules_note' => null,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف الحلول المناسبة',
                    'cta_url' => '/solutions',
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $sectors->id, 'section_key' => 'cta'],
                [
                    'title' => 'قطاعك يستحق إدارة أذكى',
                    'subtitle' => 'اكتشف كيف يساعدك صحصح في تنظيم نشاطك ومتابعة تفاصيل شغلك من مكان واحد.',
                    'content' => 'اكتشف كيف يساعدك صحصح في تنظيم نشاطك ومتابعة تفاصيل شغلك من مكان واحد.',
                    'items' => [
                        [
                            'key' => 'secondary_cta',
                            'title' => 'احجز عرضاً توضيحياً',
                            'description' => '/contact?type=demo_request',
                            'url' => '/contact?type=demo_request',
                            'icon' => 'heroicon-o-calendar-days',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'اكتشف صحصح',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 3,
                ]
            );
        }

        if ($pricing) {
            PageSection::firstOrCreate(
                ['page_id' => $pricing->id, 'section_key' => 'hero'],
                [
                    'title' => 'اختار الباقة اللى تكبر بيها شغلك',
                    'subtitle' => 'باقات مرنة تناسب أعمالك',
                    'content' => 'ابدأ رحلتك مع صحصح، واختار الاشتراك المناسب لطبيعة نشاطك واحتياجاتك. كل أدوات الإدارة اللي محتاجها في منظومة واحدة.',
                    'items' => [
                        [
                            'key' => 'highlighted_text',
                            'title' => 'اللى تكبر بيها',
                            'description' => null,
                            'icon' => null,
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'تواصل مع فريق المبيعات',
                            'description' => '/contact?type=sales_inquiry',
                            'url' => '/contact?type=sales_inquiry',
                            'icon' => 'heroicon-o-chat-bubble-left-right',
                        ],
                        [
                            'key' => 'preview',
                            'title' => 'باقات صحصح',
                            'image' => null,
                        ],
                        [
                            'key' => 'starter',
                            'title' => 'الباقة الأولى',
                            'subtitle' => 'بداية منظمة',
                            'description' => 'بداية منظمة',
                        ],
                        [
                            'key' => 'advanced',
                            'title' => 'الباقة المتقدمة',
                            'subtitle' => 'إمكانات أوسع',
                            'description' => 'إمكانات أوسع',
                        ],
                        [
                            'key' => 'enterprise',
                            'title' => 'باقة المؤسسات',
                            'subtitle' => 'تحكم أكبر',
                            'description' => 'تحكم أكبر',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'قارن الباقات',
                    'cta_url' => '#plans-comparison',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $pricing->id, 'section_key' => 'plans'],
                [
                    'title' => 'الباقات',
                    'subtitle' => 'قارن بين الباقات واختار اللي تناسب نشاطك. أي تفاصيل مش متاحة هنا بيوضحها فريق المبيعات في العرض التوضيحي.',
                    'content' => 'توزيع الوحدات على الباقات نموذج مبدئي، وبعد ما يتأكد مع فريق المبيعات التفاصيل، تفاصيل الاشتراك بتوضحها فريق المبيعات في العرض التوضيحي عشان تقدر تنسب لنشاطك.',
                    'items' => [
                        [
                            'key' => 'starter',
                            'title' => 'الباقة الأولى',
                            'description' => 'بداية منظمة لإدارة نشاطك التجاري.',
                            'price_label' => 'السعر عند الطلب',
                            'price_number' => null,
                            'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                            'currency' => 'EGP',
                            'billing_cycle' => 'custom',
                            'features' => [
                                'المبيعات ونقطة البيع',
                                'إدارة المخزون',
                                'إدارة العملاء',
                                'الحسابات والخزينة',
                                'تقارير أساسية',
                            ],
                            'cta_label' => 'اطلب تفاصيل الباقة',
                            'url' => '/contact?type=plan_inquiry&plan=starter',
                            'image' => null,
                        ],
                        [
                            'key' => 'advanced',
                            'title' => 'الباقة المتقدمة',
                            'description' => 'إمكانات أوسع لإدارة ومتابعة أعمالك.',
                            'price_label' => 'السعر عند الطلب',
                            'price_number' => null,
                            'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                            'currency' => 'EGP',
                            'billing_cycle' => 'custom',
                            'features' => [
                                'كل مميزات الباقة الأولى',
                                'إدارة المشتريات والموردين',
                                'CRM وملف العميل',
                                'تقارير ومؤشرات متقدمة',
                            ],
                            'cta_label' => 'اطلب تفاصيل الباقة',
                            'url' => '/contact?type=plan_inquiry&plan=advanced',
                            'image' => null,
                        ],
                        [
                            'key' => 'business',
                            'title' => 'باقة الأعمال',
                            'description' => 'تحكم أكبر في العمليات والفرق والفروع.',
                            'price_label' => 'السعر عند الطلب',
                            'price_number' => null,
                            'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                            'currency' => 'EGP',
                            'billing_cycle' => 'custom',
                            'features' => [
                                'كل مميزات الباقة المتقدمة',
                                'المحاسبة والقوائم المالية',
                                'الفروع والمخازن وتحويلات البضائع',
                                'الموارد البشرية',
                            ],
                            'cta_label' => 'اطلب تفاصيل الباقة',
                            'url' => '/contact?type=plan_inquiry&plan=business',
                            'image' => null,
                        ],
                        [
                            'key' => 'enterprise',
                            'title' => 'باقة المؤسسات',
                            'description' => 'حلول مرنة للمؤسسات والأنشطة الكبيرة.',
                            'price_label' => 'السعر عند الطلب',
                            'price_number' => null,
                            'price_subtitle' => 'تفاصيل الاشتراك في العرض التوضيحي',
                            'currency' => 'EGP',
                            'billing_cycle' => 'custom',
                            'features' => [
                                'كل مميزات باقة الأعمال',
                                'صلاحيات متقدمة وسجل مراقبة',
                                'حلول مرنة حسب حجم المؤسسة',
                            ],
                            'cta_label' => 'تواصل مع المبيعات',
                            'url' => '/contact?type=sales_inquiry&plan=enterprise',
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'الباقات',
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $pricing->id, 'section_key' => 'plans_comparison'],
                [
                    'title' => 'قارن الإمكانات المشمولة في كل باقة.',
                    'subtitle' => 'قارن الإمكانات المشمولة في كل باقة.',
                    'content' => 'مقارنة الباقات',
                    'items' => [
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
                                'image' => null,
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
                    'image' => null,
                    'cta_text' => 'مقارنة الباقات',
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $pricing->id, 'section_key' => 'faq'],
                [
                    'title' => 'كل اللي محتاج تعرفه قبل الاشتراك',
                    'subtitle' => 'لو سؤالك مش هنا، فريق المبيعات جاهز يجاوبك.',
                    'content' => 'الأسئلة الشائعة',
                    'items' => [
                        [
                            'key' => 'plan-differences',
                            'title' => 'إيه الفرق بين الباقات؟',
                            'description' => 'الباقات بتختلف في الإمكانات المشمولة. فريق المبيعات هيوضح لك الفروق بالتفصيل في العرض التوضيحي.',
                            'is_default' => true,
                            'image' => null,
                        ],
                        [
                            'key' => 'billing-cycles',
                            'title' => 'هل فيه اشتراك شهري وسنوي؟',
                            'description' => 'فترات الاشتراك المتاحة بيأكدها فريق المبيعات وقت العرض التوضيحي.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'users-branches',
                            'title' => 'أقدر أضيف مستخدمين أو أدير أكتر من فرع؟',
                            'description' => 'النظام فيه إدارة مستخدمين وأدوار وصلاحيات، ووحدة للفروع والمخازن وتحويلات البضائع. الحدود حسب الاشتراك بتتأكد مع فريق المبيعات.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'plan-upgrade',
                            'title' => 'أقدر أغير الباقة بعد الاشتراك؟',
                            'description' => 'تفاصيل تغيير الباقة ونقل البيانات بيوضحها فريق المبيعات والدعم، وهنأكد لك الإجراءات قبل أي تغيير.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'extra-fees',
                            'title' => 'هل فيه رسوم إضافية؟',
                            'description' => 'فريق المبيعات هيوضح لك كل تفاصيل التكلفة قبل ما تبدأ.',
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'trial-start',
                            'title' => 'أجرب النظام قبل الاشتراك؟ وإزاي أبدأ؟',
                            'description' => 'احجز عرض توضيحي من صفحة تواصل معنا وشوف النظام بنفسك، وفريق المبيعات هيرتب معاك الخطوات وأي تفاصيل عن فترة تجربة.',
                            'is_default' => false,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'الأسئلة الشائعة',
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 3,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $pricing->id, 'section_key' => 'cta'],
                [
                    'title' => 'ابدأ صح... وخلي شغلك يصحصح',
                    'subtitle' => 'اختار الباقة المناسبة ليك وابدأ تدير مبيعاتك ومخزونك وحساباتك من مكان واحد.',
                    'content' => 'اختار الباقة المناسبة ليك وابدأ تدير مبيعاتك ومخزونك وحساباتك من مكان واحد.',
                    'items' => [
                        [
                            'key' => 'secondary_cta',
                            'title' => 'تواصل مع فريق المبيعات',
                            'description' => '/contact?type=sales_inquiry',
                            'url' => '/contact?type=sales_inquiry',
                            'icon' => 'heroicon-o-chat-bubble-left-right',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'ابدأ الآن',
                    'cta_url' => '/contact',
                    'is_active' => true,
                    'sort_order' => 4,
                ]
            );
        }

        if ($explain) {
            PageSection::firstOrCreate(
                ['page_id' => $explain->id, 'section_key' => 'hero'],
                [
                    'title' => 'دليل استخدام صحصح',
                    'subtitle' => 'مركز المساعدة',
                    'content' => 'شرح مرتب لوحدات النظام وخطوات العمل الأساسية. اختار موضوع من القائمة أو ابحث عن اللي محتاجه.',
                    'items' => [
                        [
                            'key' => 'search_config',
                            'title' => 'ابحث في الشرح... مثال: فاتورة أو مخزون',
                            'description' => 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
                        ],
                        [
                            'key' => 'sidebar_header',
                            'title' => 'دليل الاستخدام',
                            'subtitle' => 'اختار القسم اللي محتاج تعرف عنه.',
                            'description' => '٩ موضوعات',
                        ],
                        [
                            'key' => 'secondary_cta',
                            'title' => 'محتاج مساعدة؟ تواصل معنا',
                            'description' => '/contact',
                            'url' => '/contact',
                        ],
                    ],
                    'image' => null,
                    'cta_text' => 'استكشف المميزات',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );

            PageSection::firstOrCreate(
                ['page_id' => $explain->id, 'section_key' => 'topics'],
                [
                    'title' => 'دليل الاستخدام',
                    'subtitle' => 'اختار القسم اللي محتاج تعرف عنه.',
                    'content' => 'مش لاقي موضوع مطابق. جرّب كلمة تانية.',
                    'items' => [
                        [
                            'key' => 'start',
                            'group_key' => 'start-here',
                            'title' => 'البدء واستخدام النظام',
                            'sidebar_label' => 'البدء واستخدام النظام',
                            'description' => 'صحصح بيجمع عمليات البيع والمخزون والعملاء والحسابات في منظومة واحدة. ابدأ من الوحدة المناسبة لخطوة الشغل، والنظام بيربط البيانات بين الوحدات المفعلة لحسابك.',
                            'list_type' => 'none',
                            'cards' => [
                                [
                                    'title' => '١. اختار الوحدة',
                                    'description' => 'افتح المبيعات أو المخزون أو أي وحدة متاحة حسب صلاحيتك.',
                                ],
                                [
                                    'title' => '٢. سجّل العملية',
                                    'description' => 'أدخل بيانات العملية مرة واحدة، مثل الفاتورة أو الاستلام أو المصروف.',
                                ],
                                [
                                    'title' => '٣. راجع أثرها',
                                    'description' => 'تابع تحديث رصيد الصنف أو حساب العميل أو الخزينة والتقارير المرتبطة.',
                                ],
                            ],
                            'steps_list' => [],
                            'tags' => [],
                            'callout' => 'قد تختلف الشاشات والتفاصيل حسب إعداد الحساب والوحدات والصلاحيات المفعلة.',
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => true,
                            'image' => null,
                        ],
                        [
                            'key' => 'sales',
                            'group_key' => 'operations-management',
                            'title' => 'المبيعات والفواتير',
                            'sidebar_label' => 'المبيعات والفواتير',
                            'description' => 'تبدأ دورة البيع بعرض سعر أو أمر بيع، ثم تسجيل الفاتورة والتحصيل وربط العملية بحساب العميل.',
                            'list_type' => 'ordered',
                            'cards' => [],
                            'steps_list' => [
                                'أنشئ عرض سعر أو أمر بيع وحدد العميل والأصناف والكميات.',
                                'حوّل العملية إلى فاتورة بيع عند تأكيدها.',
                                'سجّل المبلغ المستلم وطريقة السداد: نقدي أو بنكي أو آجل.',
                                'راجع الفاتورة وحركة العميل والمخزون والخزينة.',
                            ],
                            'tags' => ['عروض الأسعار', 'فواتير البيع', 'التحصيل', 'حساب العميل'],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'pos',
                            'group_key' => 'operations-management',
                            'title' => 'نقطة البيع',
                            'sidebar_label' => 'نقطة البيع',
                            'description' => 'استخدم شاشة نقطة البيع لتسجيل البيع بسرعة ومراجعة حركة الكاشير والورديات.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'ابحث عن الصنف أو امسح الباركود.',
                                'أضف الأصناف إلى الفاتورة وحدد طريقة السداد، بما فيها السداد المجزأ عند توفره.',
                                'علّق الفاتورة للرجوع إليها أو استرجع فاتورة معلقة.',
                                'تابع عمليات الكاشير والوردية من شاشة إدارة نقطة البيع.',
                            ],
                            'tags' => [],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'inventory',
                            'group_key' => 'operations-management',
                            'title' => 'المخزون والفروع',
                            'sidebar_label' => 'المخزون والفروع',
                            'description' => 'تابع أرصدة الأصناف وحركتها بين المخازن والفروع، وسجّل الجرد والتسويات.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'راجع رصيد الصنف وحركته في كل مخزن.',
                                'نفّذ الجرد وسجّل التسوية عند وجود فرق.',
                                'استخدم تحويلات المخزون لنقل البضاعة بين الفروع.',
                                'تابع تنبيهات حد إعادة الطلب لتحديد الأصناف التي تحتاج إلى توريد.',
                            ],
                            'tags' => [],
                            'callout' => 'تحديث الرصيد يعتمد على إعدادات المخازن وطريقة تسجيل البيع والاستلام في حسابك.',
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'purchases',
                            'group_key' => 'operations-management',
                            'title' => 'المشتريات والموردون',
                            'sidebar_label' => 'المشتريات والموردون',
                            'description' => 'اربط طلبات الشراء وفواتير الموردين باستلام البضاعة ومستحقات المورد.',
                            'list_type' => 'ordered',
                            'cards' => [],
                            'steps_list' => [
                                'سجّل طلب الشراء والأصناف المطلوبة.',
                                'أضف فاتورة المورد عند وصولها.',
                                'أكد استلام البضاعة لتحديث المخزون.',
                                'راجع مستحقات المورد وحركة التعاملات والمدفوعات.',
                            ],
                            'tags' => [],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'customers',
                            'group_key' => 'operations-management',
                            'title' => 'العملاء والتحصيل',
                            'sidebar_label' => 'العملاء والتحصيل',
                            'description' => 'ملف العميل يجمع بياناته وسجل التواصل والمشتريات والدفعات وكشوف الحساب.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'افتح ملف العميل لمراجعة الفواتير والمعاملات السابقة.',
                                'تابع المديونية والدفعات المسجلة.',
                                'سجّل التحصيل واربطه بالفاتورة أو حساب العميل حسب الإجراء المتاح.',
                                'استخدم كشف الحساب لمراجعة الحركة.',
                            ],
                            'tags' => [],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'finance',
                            'group_key' => 'tracking-administration',
                            'title' => 'الخزينة والحسابات',
                            'sidebar_label' => 'الخزينة والحسابات',
                            'description' => 'تابع حركة النقدية والحسابات البنكية والمصروفات والقيود المرتبطة بعمليات النظام.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'سجّل المصروف على الخزينة أو الحساب المناسب.',
                                'راجع أرصدة الخزائن والحسابات البنكية والشيكات.',
                                'طابق المبيعات بالمبالغ المستلمة.',
                                'استخدم تقارير الإيرادات والمصروفات والقوائم المالية المتاحة.',
                            ],
                            'tags' => [],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'reports',
                            'group_key' => 'tracking-administration',
                            'title' => 'التقارير والتحليلات',
                            'sidebar_label' => 'التقارير',
                            'description' => 'استخدم التقارير لمراجعة الأداء وحركة الأصناف والنتائج المالية، مع مؤشرات الأداء المتاحة في حسابك.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'حدد التقرير والفترة أو الفرع المطلوب مراجعته.',
                                'قارن المبيعات وحركة الأصناف والنتائج.',
                                'صدّر التقرير إلى Excel أو PDF إذا كان التصدير متاحاً في الشاشة.',
                            ],
                            'tags' => [],
                            'callout' => null,
                            'callout_link_label' => null,
                            'callout_link_url' => null,
                            'is_default' => false,
                            'image' => null,
                        ],
                        [
                            'key' => 'team',
                            'group_key' => 'tracking-administration',
                            'title' => 'المستخدمون والصلاحيات',
                            'sidebar_label' => 'المستخدمون والصلاحيات',
                            'description' => 'إدارة المستخدمين والأدوار تساعد على تنظيم الوصول للوحدات والعمليات حسب مسؤولية كل فرد.',
                            'list_type' => 'bullet',
                            'cards' => [],
                            'steps_list' => [
                                'أنشئ حساب المستخدم وحدد دوره.',
                                'راجع الصلاحيات الممنوحة للوحدات والعمليات.',
                                'استخدم سجل المراقبة لمتابعة التعديلات إذا كان مفعلاً لحسابك.',
                            ],
                            'tags' => [],
                            'callout' => 'لإضافة وحدة أو تغيير إعدادات الحساب، تواصل مع فريق صحصح من صفحة تواصل معنا.',
                            'callout_link_label' => 'تواصل معنا',
                            'callout_link_url' => '/contact',
                            'is_default' => false,
                            'image' => null,
                        ],
                    ],
                    'image' => null,
                    'cta_text' => '٩ موضوعات',
                    'cta_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
        }
    }
}
