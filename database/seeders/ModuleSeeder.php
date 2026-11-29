<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $legacySlugRenames = [
            'BRN' => 'branches-warehouses',
            'PUR' => 'purchases',
            'RPT' => 'reports-ai',
        ];

        $legacyRemovedCodes = ['MFG', 'PRJ', 'AST', 'TAX'];

        // Transition legacy initial seed records once if the new hub modules have not been seeded yet.
        if (! Module::where('slug', 'users-permissions')->exists()) {
            foreach ($legacySlugRenames as $code => $newSlug) {
                if (! Module::where('slug', $newSlug)->exists()) {
                    Module::where('code', $code)->update(['slug' => $newSlug]);
                }
            }

            Module::whereIn('code', $legacyRemovedCodes)->delete();
        }

        $modules = [
            [
                'code' => 'SALES',
                'name' => 'إدارة المبيعات',
                'slug' => 'sales',
                'short_description' => 'عروض الأسعار، أوامر البيع، الفواتير الضريبية، وإدارة المرتجعات والتحصيل.',
                'description' => '<p>دورة مبيعات كاملة من عرض السعر حتى التحصيل والعمولات مع ربط فوري بالمخزون والحسابات.</p>',
                'icon' => 'heroicon-o-shopping-bag',
                'connected_modules' => ['CUS', 'CRM', 'POS', 'INV', 'ACC', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'USR',
                'name' => 'المستخدمين والصلاحيات',
                'slug' => 'users-permissions',
                'short_description' => 'إدارة حسابات المستخدمين والأدوار الوظيفية وصلاحيات الوصول على مستوى الفروع والشاشات.',
                'description' => '<p>تحكم دقيق في صلاحيات العرض والإضافة والتعديل والاعتماد مع سجل تدقيق كامل لكل مستخدم.</p>',
                'icon' => 'heroicon-o-key',
                'connected_modules' => ['HR', 'BRN', 'POS', 'ACC', 'TRS', 'RPT'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'RPT',
                'name' => 'التقارير والتحليلات + AI',
                'slug' => 'reports-ai',
                'short_description' => 'تحليلات ذكية مدعومة بالـ AI ولوحات مؤشرات تنفيذية تمنحك قرارات أوضح من بياناتك.',
                'description' => '<p>تقارير مالية وتشغيلية لحظية مع توصيات ذكاء اصطناعي للتنبؤ بالمبيعات وكشف الانحرافات مبكراً.</p>',
                'icon' => 'heroicon-o-sparkles',
                'connected_modules' => ['ACC', 'TRS', 'SALES', 'PUR', 'INV', 'POS', 'CRM', 'HR', 'BRN'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'CRM',
                'name' => 'CRM',
                'slug' => 'crm',
                'short_description' => 'تتبع العملاء المحتملين، الفرص البيعية، وسجل التواصل والمهام.',
                'description' => '<p>نظم قمع المبيعات وزد معدلات الإغلاق بربط بيانات العملاء مباشرة بعروض الأسعار والفواتير.</p>',
                'icon' => 'heroicon-o-user-group',
                'connected_modules' => ['CUS', 'SALES', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'HR',
                'name' => 'الموارد البشرية',
                'slug' => 'hr',
                'short_description' => 'ملفات الموظفين، الحضور والانصراف، الإجازات، ومسيرات الرواتب.',
                'description' => '<p>إدارة شاملة لشؤون الموظفين واحتساب البدلات والخصومات والسلف مع ترحيل قيود الرواتب للمالية.</p>',
                'icon' => 'heroicon-o-identification',
                'connected_modules' => ['USR', 'BRN', 'ACC', 'TRS', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'BRN',
                'name' => 'الفروع والمخازن',
                'slug' => 'branches-warehouses',
                'short_description' => 'لوحة مركزية لمتابعة أداء ومبيعات ومخزون كل فرع ومستودع لحظياً.',
                'description' => '<p>توحيد البيانات عبر جميع الفروع والمخازن مع صلاحيات مستقلة وتحويلات مخزنية وتقارير مقارنة.</p>',
                'icon' => 'heroicon-o-building-storefront',
                'connected_modules' => ['INV', 'POS', 'SALES', 'PUR', 'HR', 'USR', 'RPT'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'ACC',
                'name' => 'المحاسبة',
                'slug' => 'accounting',
                'short_description' => 'شجرة حسابات مرنة، قيود يومية تلقائية، وميزانيات وتدفقات نقدية لحظية.',
                'description' => '<p>إدارة محاسبية متكاملة تدعم مراكز التكلفة، القيود الآلية من الفواتير والمخزون، وإغلاق الفترات المالية بدقة.</p>',
                'icon' => 'heroicon-o-calculator',
                'connected_modules' => ['TRS', 'SALES', 'PUR', 'INV', 'POS', 'HR', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'TRS',
                'name' => 'الحسابات والخزينة',
                'slug' => 'accounts-treasury',
                'short_description' => 'إدارة الخزائن والحسابات البنكية وسندات القبض والصرف والتسويات المالية.',
                'description' => '<p>متابعة لحظية للسيولة النقدية وحركات الخزينة والبنوك والشيكات مع ربط آلي بالقيود المحاسبية.</p>',
                'icon' => 'heroicon-o-banknotes',
                'connected_modules' => ['ACC', 'SALES', 'PUR', 'POS', 'CUS', 'SUP', 'RPT'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'code' => 'SUP',
                'name' => 'إدارة الموردين',
                'slug' => 'suppliers',
                'short_description' => 'ملفات الموردين، كشوف الحسابات، شروط الدفع، وتقييم أداء التوريد.',
                'description' => '<p>إدارة مركزية لبيانات الموردين وأرصدة الذمم الدائنة وجدولة المدفوعات ومقارنة العروض.</p>',
                'icon' => 'heroicon-o-building-office-2',
                'connected_modules' => ['PUR', 'INV', 'ACC', 'TRS'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'code' => 'CUS',
                'name' => 'إدارة العملاء',
                'slug' => 'customers',
                'short_description' => 'سجلات العملاء، الحدود الائتمانية، كشوف الحساب، وبرامج الولاء.',
                'description' => '<p>ملف موحد لكل عميل يضم فواتيره ومدفوعاته ومديونيته وتاريخ تعاملاته عبر الفروع.</p>',
                'icon' => 'heroicon-o-users',
                'connected_modules' => ['CRM', 'SALES', 'POS', 'ACC', 'TRS'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'code' => 'PUR',
                'name' => 'إدارة المشتريات',
                'slug' => 'purchases',
                'short_description' => 'طلبات الشراء، أوامر التوريد، فواتير الموردين، ومقارنة الأسعار.',
                'description' => '<p>إدارة متكاملة لدورة المشتريات واستلام البضائع بالمخازن وترحيل الفواتير والمرتجعات.</p>',
                'icon' => 'heroicon-o-truck',
                'connected_modules' => ['SUP', 'INV', 'BRN', 'ACC', 'TRS', 'RPT'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'code' => 'INV',
                'name' => 'إدارة المخزون',
                'slug' => 'inventory',
                'short_description' => 'متابعة دقيقة للأرصدة، الجرد بالباركود، التحويلات بين الفروع، وتنبيهات النواقص.',
                'description' => '<p>تحكم كامل في الأصناف، وحدات القياس، أرقام التشغيلات، وتواريخ الصلاحية مع تكلفة مخزون لحظية.</p>',
                'icon' => 'heroicon-o-archive-box',
                'connected_modules' => ['BRN', 'SALES', 'POS', 'PUR', 'SUP', 'ACC', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 12,
            ],
            [
                'code' => 'POS',
                'name' => 'نقطة البيع POS',
                'slug' => 'pos',
                'short_description' => 'شاشة بيع سريعة تدعم الباركود، الورديات، وتعدد طرق الدفع.',
                'description' => '<p>واجهة نقاط بيع مصممة للمتاجر والمطاعم مع مزامنة فورية للفروع والمخزون وإغلاق الورديات.</p>',
                'icon' => 'heroicon-o-computer-desktop',
                'connected_modules' => ['SALES', 'INV', 'BRN', 'CUS', 'ACC', 'TRS', 'RPT'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 13,
            ],
        ];

        foreach ($modules as $module) {
            $existing = Module::query()
                ->where('code', $module['code'])
                ->orWhere('slug', $module['slug'])
                ->first();

            if (! $existing) {
                Module::create($module);
            }
        }
    }
}
