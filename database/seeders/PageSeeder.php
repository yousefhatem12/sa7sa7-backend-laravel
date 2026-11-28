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
                'subtitle' => 'منظومة صحصح السحابية لإدارة الأعمال',
                'meta_title' => 'صحصح ERP | نظام سحابي متكامل لإدارة الشركات',
                'meta_description' => 'أدر المحاسبة والمخزون والمبيعات والموارد البشرية من مكان واحد مع صحصح السحابي.',
                'hero_title' => 'أدر شركتك بذكاء وسلاسة مع صحصح ERP السحابي',
                'hero_subtitle' => 'منظومة متكاملة تربط المالية، المخزون، نقاط البيع، الموارد البشرية، والفاتورة الإلكترونية في منصة عربية سريعة وآمنة.',
                'cta_text' => 'اطلب عرضاً توضيحياً مجاناً',
                'cta_url' => '/contact?type=demo_request',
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
                'subtitle' => 'مسارات عمل ذكية مصممة لتحديات التشغيل اليومي',
                'meta_title' => 'حلول الأعمال | صحصح ERP',
                'meta_description' => 'حلول عملية متكاملة تربط إدارات شركتك بسير عمل واضح ومؤتمت.',
                'hero_title' => 'حلول متكاملة من الطلب حتى التحصيل والتقارير',
                'hero_subtitle' => 'اربط فرق المبيعات والمستودعات والمالية في دورة عمل واحدة قابلة للقياس.',
                'cta_text' => 'تحدث مع مستشار الحلول',
                'cta_url' => '/contact',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'sectors',
                'title' => 'القطاعات',
                'subtitle' => 'تهيئة مرنة تناسب طبيعة نشاطك التجاري أو الخدمي',
                'meta_title' => 'القطاعات المخدومة | صحصح ERP',
                'meta_description' => 'حلول مخصصة للتجزئة، المطاعم، المقاولات، العيادات، التوزيع، والتصنيع.',
                'hero_title' => 'مصمم ليتكيف مع قطاع عملك',
                'hero_subtitle' => 'إعدادات جاهزة وتقارير متخصصة لكل قطاع لتبدأ التشغيل خلال أيام.',
                'cta_text' => 'اختر قطاعك',
                'cta_url' => '/contact?type=demo_request',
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
                'title' => 'عن صحصح',
                'subtitle' => 'شريكك التقني للتحول الرقمي وبناء إدارة مؤسسية دقيقة',
                'meta_title' => 'من نحن | صحصح ERP',
                'meta_description' => 'تعرف على رؤية صحصح في تمكين الشركات العربية بأنظمة إدارة سحابية موثوقة.',
                'hero_title' => 'نبني أدوات إدارة عربية بمعايير عالمية',
                'hero_subtitle' => 'هدفنا أن يحصل كل صاحب عمل وفريق مالي وتشغيلي على رؤية لحظية واضحة واتخاذ قرار واثق.',
                'cta_text' => 'تواصل معنا',
                'cta_url' => '/contact',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'contact',
                'title' => 'تواصل معنا',
                'subtitle' => 'فريقنا جاهز للإجابة عن استفساراتك وتقديم عرض حي',
                'meta_title' => 'تواصل معنا | صحصح ERP',
                'meta_description' => 'احجز عرضاً توضيحياً لنظام صحصح أو اطلب باقة مخصصة لشركتك.',
                'hero_title' => 'دعنا نساعدك في اختيار الحل الأنسب لشركتك',
                'hero_subtitle' => 'أرسل بياناتك وسيتواصل معك فريق المبيعات أو الدعم الفني خلال ساعات العمل.',
                'cta_text' => 'أرسل رسالتك الآن',
                'cta_url' => '#contact-form',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(['slug' => $pageData['slug']], $pageData);
        }

        $home = Page::where('slug', 'home')->first();
        $about = Page::where('slug', 'about')->first();

        if ($home) {
            $homeSections = [
                [
                    'section_key' => 'why_sa7sa7',
                    'title' => 'ليه صحصح؟',
                    'subtitle' => 'منظومة صُممت لواقع السوق العربي وسرعة التشغيل اليومي',
                    'content' => '<p>يجمع صحصح بين سهولة الواجهة العربية ودقة القيود المحاسبية والرقابة التشغيلية الكاملة عبر السحابة.</p>',
                    'items' => [
                        [
                            'title' => 'ترابط تلقائي بين الإدارات',
                            'description' => 'كل فاتورة مبيعات أو حركة مخزن تنشئ قيدها المحاسبي تلقائياً دون تدخل يدوي.',
                            'icon' => 'heroicon-o-arrows-right-left',
                        ],
                        [
                            'title' => 'تقارير لحظية لصناع القرار',
                            'description' => 'تابع الأرباح والتدفقات النقدية وأرصدة المخزون لحظياً من أي جهاز.',
                            'icon' => 'heroicon-o-chart-bar',
                        ],
                        [
                            'title' => 'متوافق مع الفاتورة الإلكترونية',
                            'description' => 'جاهز للربط الضريبي وإصدار الفواتير المعتمدة بسهولة وموثوقية.',
                            'icon' => 'heroicon-o-document-check',
                        ],
                        [
                            'title' => 'تشغيل سريع ودعم فني عربي',
                            'description' => 'فريق تهيئة وتدريب متخصص يضمن انطلاق عملك بدون تعقيد.',
                            'icon' => 'heroicon-o-lifebuoy',
                        ],
                    ],
                    'cta_text' => 'اكتشف جميع المميزات',
                    'cta_url' => '/features',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'security_tech',
                    'title' => 'الأمان والبنية التقنية',
                    'subtitle' => 'حماية بمستوى بنكي واستمرارية عمل عالية على السحابة',
                    'content' => '<p>نعتمد على تشفير البيانات أثناء النقل والتخزين مع صلاحيات دقيقة لكل مستخدم ونسخ احتياطي يومي مؤتمت.</p>',
                    'items' => [
                        [
                            'title' => 'تشفير كامل للبيانات (SSL/TLS)',
                            'description' => 'اتصالات مشفرة وحماية متقدمة لجلسات المستخدمين وواجهات الربط.',
                            'icon' => 'heroicon-o-lock-closed',
                        ],
                        [
                            'title' => 'صلاحيات دقيقة وسجل تدقيق',
                            'description' => 'تحكم في صلاحيات العرض والتعديل والاعتماد مع تتبع كامل لكل حركة.',
                            'icon' => 'heroicon-o-shield-check',
                        ],
                        [
                            'title' => 'نسخ احتياطي يومي وتوافر عالٍ',
                            'description' => 'نسخ احتياطية تلقائية في بيئة سحابية موثوقة لضمان عدم فقدان أي بيانات.',
                            'icon' => 'heroicon-o-cloud-arrow-up',
                        ],
                    ],
                    'cta_text' => 'اطلع على تفاصيل الأمان',
                    'cta_url' => '/about',
                    'is_active' => true,
                    'sort_order' => 2,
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
                    'sort_order' => 3,
                ],
            ];

            foreach ($homeSections as $section) {
                PageSection::updateOrCreate(
                    ['page_id' => $home->id, 'section_key' => $section['section_key']],
                    $section
                );
            }
        }

        if ($about) {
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
                    'sort_order' => 1,
                ]
            );
        }
    }
}
