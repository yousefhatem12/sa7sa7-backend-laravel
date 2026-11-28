<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            [
                'name' => 'تجارة التجزئة والسوبر ماركت',
                'slug' => 'retail-supermarkets',
                'short_description' => 'نقاط بيع سريعة، إدارة باركود وموازين، وعروض ترويجية للفروع.',
                'description' => '<p>حل مخصص لمتاجر التجزئة والهايبر ماركت يدعم تعدد نقاط البيع، الجرد السريع، وبرامج الولاء.</p>',
                'highlights' => ['كاشير سريع بالباركود', 'تتبع تواريخ الصلاحية', 'مقارنة مبيعات الفروع', 'دعم الفاتورة الإلكترونية'],
                'icon' => 'heroicon-o-shopping-cart',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'الجملة والتوزيع',
                'slug' => 'wholesale-distribution',
                'short_description' => 'إدارة مناديب المبيعات، قوائم الأسعار، وحدود الائتمان للعملاء.',
                'description' => '<p>تحكم في مستودعات الجملة وتحصيلات المناديب وأعمار الديون بدقة متناهية.</p>',
                'highlights' => ['قوائم أسعار متعددة', 'ضبط حدود الائتمان', 'تحصيل المناديب', 'أعمار الديون'],
                'icon' => 'heroicon-o-truck',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'المطاعم والكافيهات',
                'slug' => 'restaurants-cafes',
                'short_description' => 'شاشة طلبات الصالة والتوصيل، وربط الوصفات باستهلاك الخامات.',
                'description' => '<p>اضبط تكلفة كل وجبة تلقائياً عبر خصم المكونات من المخزون مع متابعة الورديات.</p>',
                'highlights' => ['ربط الوصفات بالمخزون', 'إدارة الطاولات والتوصيل', 'تقارير تكلفة الطعام', 'إغلاق الورديات'],
                'icon' => 'heroicon-o-cake',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'المقاولات والمشاريع',
                'slug' => 'contracting-projects',
                'short_description' => 'مراكز تكلفة للمشاريع، المستخلصات، ومراقبة الميزانيات التقديرية.',
                'description' => '<p>تابع تكاليف المواد والمقاولين والعمالة لكل مشروع وقارن المنصرف الفعلي بالموازنة.</p>',
                'highlights' => ['مراكز تكلفة لكل مشروع', 'إدارة المستخلصات', 'متابعة عهد الموقع', 'تحليل الانحرافات المالية'],
                'icon' => 'heroicon-o-building-office',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'التصنيع والورش الإنتاجية',
                'slug' => 'manufacturing-workshops',
                'short_description' => 'قوائم مواد خام، أوامر إنتاج، وحساب دقيق لتكلفة الوحدة المصنعة.',
                'description' => '<p>راقب خطوط الإنتاج والهدر وحوّل المواد الخام إلى منتجات تامة بتكلفة واضحة.</p>',
                'highlights' => ['قوائم المواد BOM', 'أوامر تشغيل الإنتاج', 'حساب تكلفة المنتج', 'مراقبة الهدر'],
                'icon' => 'heroicon-o-cog-8-tooth',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($sectors as $sector) {
            Sector::updateOrCreate(['slug' => $sector['slug']], $sector);
        }
    }
}
