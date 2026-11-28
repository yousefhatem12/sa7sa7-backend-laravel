<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'باقة البداية',
                'slug' => 'starter',
                'badge' => 'للشركات الناشئة',
                'description' => 'مثالية للمتاجر والشركات الصغيرة التي تبدأ التحول الرقمي.',
                'monthly_price' => 1490.00,
                'yearly_price' => 14900.00,
                'currency' => 'EGP',
                'features_list' => [
                    'حتى 3 مستخدمين',
                    'فرع واحد ومستودعان',
                    'المحاسبة والمبيعات والمخزون',
                    'دعم الفاتورة الإلكترونية',
                    'دعم فني عبر التذاكر والواتساب',
                ],
                'cta_text' => 'ابدأ بباقة البداية',
                'cta_url' => '/contact?type=demo_request&plan=starter',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'باقة النمو',
                'slug' => 'growth',
                'badge' => 'الأكثر طلباً',
                'description' => 'الاختيار الأمثل للشركات النامية متعددة الفروع والمستودعات.',
                'monthly_price' => 3490.00,
                'yearly_price' => 34900.00,
                'currency' => 'EGP',
                'features_list' => [
                    'حتى 15 مستخدماً',
                    'حتى 5 فروع ومستودعات غير محدودة',
                    'جميع الوحدات الأساسية + نقاط البيع والموارد البشرية',
                    'لوحة مؤشرات ذكاء الأعمال',
                    'تدريب وتهيئة مخصصة للفريق',
                ],
                'cta_text' => 'اختر باقة النمو',
                'cta_url' => '/contact?type=demo_request&plan=growth',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'باقة المؤسسات',
                'slug' => 'enterprise',
                'badge' => 'مخصصة للشركات الكبرى',
                'description' => 'مرونة كاملة وتكامل API مخصص للشركات ذات العمليات المعقدة.',
                'monthly_price' => 7900.00,
                'yearly_price' => 79000.00,
                'currency' => 'EGP',
                'features_list' => [
                    'مستخدمون وفروع غير محدودة',
                    'جميع الـ 13 وحدة بما فيها التصنيع والمشاريع',
                    'ربط API وتخصيص تقارير متقدمة',
                    'مدير حساب مخصص واتفاقية SLA',
                    'استضافة مخصصة ونسخ احتياطي متقدم',
                ],
                'cta_text' => 'اطلب عرضاً مخصصاً',
                'cta_url' => '/contact?type=custom_plan&plan=enterprise',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
