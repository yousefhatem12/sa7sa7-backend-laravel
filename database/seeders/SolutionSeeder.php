<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            [
                'title' => 'أتمتة دورة المبيعات والتحصيل',
                'slug' => 'order-to-cash-automation',
                'summary' => 'من جذب العميل المحتمل وحتى تحصيل الفاتورة وإصدار القيد المحاسبي بدون فجوات.',
                'description' => '<p>اربط فريق المبيعات بالمخازن والحسابات في مسار عمل متسلسل يضمن سرعة التنفيذ ودقة التحصيل.</p>',
                'workflow_steps' => [
                    [
                        'title' => 'تسجيل العميل وعرض السعر',
                        'module' => 'CRM',
                        'description' => 'متابعة فرصة البيع وإصدار عرض سعر رسمي للعميل.',
                    ],
                    [
                        'title' => 'تأكيد الطلب وحجز المخزون',
                        'module' => 'INV',
                        'description' => 'التحقق الفوري من توفر الكميات وخصمها عند التسليم.',
                    ],
                    [
                        'title' => 'إصدار الفاتورة الضريبية والترحيل المالي',
                        'module' => 'SALES',
                        'description' => 'إصدار فاتورة معتمدة وتحديث حساب العميل والقيد المحاسبي تلقائياً.',
                    ],
                ],
                'icon' => 'heroicon-o-arrow-trending-up',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'إدارة سلاسل الإمداد والمستودعات',
                'slug' => 'supply-chain-inventory-control',
                'summary' => 'تقليل نفاد المخزون وضبط تكلفة المشتريات عبر جميع المستودعات والفروع.',
                'description' => '<p>حل متكامل لمراقبة حركة البضائع من طلب الشراء حتى التوزيع على الفروع.</p>',
                'workflow_steps' => [
                    [
                        'title' => 'تنبيه حد الطلب وإنشاء طلب شراء',
                        'module' => 'INV',
                        'description' => 'رصد تلقائي للأصناف القريبة من النفاد.',
                    ],
                    [
                        'title' => 'إصدار أمر التوريد للمورد',
                        'module' => 'PUR',
                        'description' => 'مقارنة عروض الموردين واعتماد أمر الشراء.',
                    ],
                    [
                        'title' => 'استلام البضاعة ومطابقة الفاتورة',
                        'module' => 'ACC',
                        'description' => 'تحديث أرصدة المخزون وإثبات استحقاق المورد مالياً.',
                    ],
                ],
                'icon' => 'heroicon-o-cube-transparent',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'الرقابة المركزية على الفروع المتعددة',
                'slug' => 'multi-branch-central-control',
                'summary' => 'متابعة مبيعات الكاشير وأرصدة كل فرع ومقارنة الربحية في لحظة واحدة.',
                'description' => '<p>أدر عشرات الفروع بسهولة مع توحيد الأسعار والعروض وتقارير الأداء.</p>',
                'workflow_steps' => [
                    [
                        'title' => 'مبيعات نقاط البيع في الفروع',
                        'module' => 'POS',
                        'description' => 'تسجيل المبيعات وإغلاق الورديات في كل فرع.',
                    ],
                    [
                        'title' => 'تحويلات المخزون بين الفروع',
                        'module' => 'BRN',
                        'description' => 'موازنة الأرصدة بين المستودع الرئيسي والفروع.',
                    ],
                    [
                        'title' => 'تحليل ربحية كل فرع',
                        'module' => 'RPT',
                        'description' => 'مقارنة المبيعات والمصروفات وصافي الربح عبر لوحة واحدة.',
                    ],
                ],
                'icon' => 'heroicon-o-building-storefront',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($solutions as $solution) {
            Solution::updateOrCreate(['slug' => $solution['slug']], $solution);
        }
    }
}
