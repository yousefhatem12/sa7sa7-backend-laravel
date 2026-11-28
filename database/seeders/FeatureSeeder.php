<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\Module;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $modulesByCode = Module::pluck('id', 'code');

        $features = [
            [
                'module_code' => 'ACC',
                'title' => 'القيود المحاسبية التلقائية',
                'slug' => 'auto-journal-entries',
                'short_description' => 'توليد القيود فور إصدار أي فاتورة بيع أو شراء أو سند قبض أو صرف.',
                'description' => '<p>لا حاجة لإعادة إدخال البيانات في الدفاتر؛ كل حركة تشغيلية ترحّل قيدها المتوازن فوراً وفق شجرة الحسابات.</p>',
                'icon' => 'heroicon-o-bolt',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'module_code' => 'INV',
                'title' => 'تنبيهات نقص المخزون والصلاحية',
                'slug' => 'stock-expiry-alerts',
                'short_description' => 'إشعارات استباقية عند وصول الأصناف لحد إعادة الطلب أو اقتراب انتهاء الصلاحية.',
                'description' => '<p>حافظ على توفر الأصناف الأكثر مبيعاً وتجنب الهدر من خلال تنبيهات ذكية لكل مستودع.</p>',
                'icon' => 'heroicon-o-bell-alert',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'module_code' => 'POS',
                'title' => 'نقاط بيع سريعة ومتعددة الدفع',
                'slug' => 'fast-multi-payment-pos',
                'short_description' => 'إتمام البيع بالباركود مع تقسيم المدفوعات بين الكاش والشبكة والمحافظ.',
                'description' => '<p>سرّع طوابير الدفع في فروعك مع دعم المرتجعات وإغلاق الوردية بمطابقة دقيقة للنقدية.</p>',
                'icon' => 'heroicon-o-qr-code',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'module_code' => 'TAX',
                'title' => 'الربط المباشر مع الفاتورة الإلكترونية',
                'slug' => 'direct-einvoice-integration',
                'short_description' => 'إصدار واعتماد الفواتير الإلكترونية ورمز الاستجابة السريع تلقائياً.',
                'description' => '<p>توافق كامل مع متطلبات الجهات الضريبية مع متابعة حالة كل فاتورة لحظياً من داخل النظام.</p>',
                'icon' => 'heroicon-o-document-check',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'module_code' => 'HR',
                'title' => 'احتساب مسيرات الرواتب بضغطة زر',
                'slug' => 'one-click-payroll',
                'short_description' => 'حساب تلقائي للرواتب والبدلات والحضور والخصومات مع كشف راتب لكل موظف.',
                'description' => '<p>اختصر ساعات إعداد الرواتب الشهرية إلى دقائق مع ترحيل تلقائي لمصروفات الرواتب في المحاسبة.</p>',
                'icon' => 'heroicon-o-banknotes',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'module_code' => 'RPT',
                'title' => 'لوحة مؤشرات الأداء التنفيذية',
                'slug' => 'executive-kpi-dashboard',
                'short_description' => 'رسوم بيانية حية للإيرادات والمصروفات وصافي الربح ومقارنة الفروع.',
                'description' => '<p>احصل على صورة كاملة لوضع الشركة المالي والتشغيلي في شاشة واحدة محدثة لحظياً.</p>',
                'icon' => 'heroicon-o-chart-pie',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($features as $item) {
            $moduleCode = $item['module_code'];
            unset($item['module_code']);

            Feature::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'module_id' => $modulesByCode[$moduleCode] ?? null,
                ]
            );
        }
    }
}
