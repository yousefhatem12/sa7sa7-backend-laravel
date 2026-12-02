<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Review;
use Illuminate\Database\Seeder;

class CommentReviewSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $comments = [
            [
                'author_name' => 'أحمد محمود',
                'body' => 'نظام صحصح فرق معانا جداً في متابعة المبيعات والمخزون بين الفروع لحظة بلحظة.',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDays(5),
            ],
            [
                'author_name' => 'سارة عبد الرحمن',
                'body' => 'شاشة الكاشير سريعة وسهلة، والموظفين الجدد اتعلموها من أول يوم.',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDays(4),
            ],
            [
                'author_name' => 'محمد السعيد',
                'body' => 'الربط التلقائي بين الفواتير والقيود المحاسبية وفّر علينا ساعات مراجعة أسبوعياً.',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDays(3),
            ],
            [
                'author_name' => 'نورهان طارق',
                'body' => 'تقارير الأرباح وتنبيهات قرب انتهاء الصلاحية ساعدتنا نقلل الهالك بشكل واضح.',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDays(2),
            ],
            [
                'author_name' => 'خالد إبراهيم',
                'body' => 'دعم فني متعاون وسريع الاستجابة عند تفعيل الفاتورة الإلكترونية.',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDay(),
            ],
            [
                'author_name' => 'يوسف عادل',
                'body' => 'هل يوجد خطة مخصصة لشركات التوزيع التي لديها أكثر من 10 مناديب؟',
                'status' => 'pending',
                'approved_at' => null,
            ],
            [
                'author_name' => 'ريم مصطفى',
                'body' => 'بدأنا تجربة النظام هذا الأسبوع ومتحمسين لتجربة تقارير الموارد البشرية.',
                'status' => 'pending',
                'approved_at' => null,
            ],
            [
                'author_name' => 'كريم حسن',
                'body' => 'تعليق تجريبي مرفوض لاختبار الفلترة في لوحة التحكم.',
                'status' => 'rejected',
                'approved_at' => null,
            ],
        ];

        foreach ($comments as $commentData) {
            Comment::firstOrCreate(
                [
                    'author_name' => $commentData['author_name'],
                    'body' => $commentData['body'],
                ],
                [
                    'user_id' => null,
                    'status' => $commentData['status'],
                    'approved_at' => $commentData['approved_at'],
                ]
            );
        }

        $reviews = [
            [
                'author_name' => 'أحمد محمود',
                'rating' => 5,
                'comment' => 'تجربة ممتازة لإدارة الفروع والمخازن والمبيعات من لوحة واحدة.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'سارة عبد الرحمن',
                'rating' => 5,
                'comment' => 'واجهة عربية واضحة جداً ونقطة بيع مستقرة حتى في أوقات الذروة.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'محمد السعيد',
                'rating' => 5,
                'comment' => 'أفضل استثمار لتنظيم الحسابات والمشتريات والتقارير المالية.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'نورهان طارق',
                'rating' => 4,
                'comment' => 'منظومة شاملة وسهلة، ونتمنى إضافة المزيد من القوالب المخصصة للطباعة.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'خالد إبراهيم',
                'rating' => 4,
                'comment' => 'صلاحيات المستخدمين دقيقة وتمنح تحكماً كاملاً في كل قسم.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'مصطفى جمال',
                'rating' => 3,
                'comment' => 'النظام جيد جداً للمبيعات والمخزون، وما زلنا نستكشف وحدة التصنيع.',
                'is_approved' => true,
            ],
            [
                'author_name' => 'تقييم قيد المراجعة',
                'rating' => 2,
                'comment' => 'تقييم غير معتمد لاختبار تفعيل/إلغاء الاعتماد من لوحة التحكم.',
                'is_approved' => false,
            ],
        ];

        foreach ($reviews as $reviewData) {
            Review::firstOrCreate(
                [
                    'author_name' => $reviewData['author_name'],
                    'comment' => $reviewData['comment'],
                ],
                [
                    'user_id' => null,
                    'rating' => $reviewData['rating'],
                    'is_approved' => $reviewData['is_approved'],
                ]
            );
        }
    }
}
