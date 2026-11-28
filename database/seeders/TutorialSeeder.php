<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Tutorial;
use Illuminate\Database\Seeder;

class TutorialSeeder extends Seeder
{
    public function run(): void
    {
        $modulesByCode = Module::pluck('id', 'code');

        $tutorials = [
            [
                'module_code' => 'ACC',
                'title' => 'إعداد شجرة الحسابات والأرصدة الافتتاحية في 10 دقائق',
                'slug' => 'setup-chart-of-accounts',
                'type' => 'guide',
                'summary' => 'خطوات تهيئة دليل الحسابات وإدخال أرصدة أول المدة بطريقة صحيحة.',
                'content' => '<p>يستعرض هذا الدليل طريقة مراجعة شجرة الحسابات الافتراضية، إضافة حسابات البنوك والخزائن، وترحيل قيد الأرصدة الافتتاحية.</p>',
                'video_url' => null,
                'duration' => '10 دقائق قراءة',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'module_code' => 'POS',
                'title' => 'شرح عملي لتشغيل شاشة الكاشير وإغلاق الوردية',
                'slug' => 'pos-shift-closing-video',
                'type' => 'video',
                'summary' => 'جولة مرئية في شاشة نقاط البيع، قراءة الباركود، وإغلاق العهدة اليومية.',
                'content' => '<p>تعرف على اختصارات لوحة المفاتيح، تعليق الفواتير، ومعالجة المرتجعات في نقاط البيع.</p>',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '06:30',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'module_code' => 'INV',
                'title' => 'كيف تنفذ الجرد المخزني والتسويات بدون إيقاف البيع',
                'slug' => 'inventory-stocktake-article',
                'type' => 'article',
                'summary' => 'أفضل الممارسات لإجراء الجرد الدوري ومعالجة فروقات المخزون تلقائياً.',
                'content' => '<p>تعلم كيف تنشئ محضر جرد، تستورد الكميات الفعلية بالباركود، وتعتمد التسوية المحاسبية للعجز أو الزيادة.</p>',
                'video_url' => null,
                'duration' => '5 دقائق قراءة',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'module_code' => 'TAX',
                'title' => 'ربط منظومة صحصح مع الفاتورة الإلكترونية خطوة بخطوة',
                'slug' => 'einvoice-integration-guide',
                'type' => 'guide',
                'summary' => 'دليل إعداد بيانات التوقيع الإلكتروني ومراجعة إرسال الفواتير الضريبية.',
                'content' => '<p>يشرح الدليل خطوات إدخال معرفات الربط، اختبار البيئة التجريبية، ثم التفعيل على البيئة الفعلية.</p>',
                'video_url' => null,
                'duration' => '8 دقائق قراءة',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($tutorials as $tutorial) {
            $moduleCode = $tutorial['module_code'];
            unset($tutorial['module_code']);

            Tutorial::updateOrCreate(
                ['slug' => $tutorial['slug']],
                [
                    ...$tutorial,
                    'module_id' => $modulesByCode[$moduleCode] ?? null,
                ]
            );
        }
    }
}
