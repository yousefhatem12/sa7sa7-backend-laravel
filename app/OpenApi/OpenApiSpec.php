<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Sa7sa7 Cloud ERP & CMS API',
    description: 'توثيق واجهات برمجة التطبيقات الخاصة بمنظومة صحصح السحابية مرتبة حسب أقسام وصفحات الموقع (المصادقة عبر رمز التحقق بالبريد الإلكتروني + واجهات الصفحات والوحدات والأسعار والتواصل).',
    contact: new OA\Contact(name: 'Sa7sa7 Engineering', email: 'info@sa7sa7.com')
)]
#[OA\Server(
    url: '/',
    description: 'Current API Server'
)]
#[OA\Tag(
    name: '1. Home Page (الصفحة الرئيسية)',
    description: 'نقطة النهاية المجمعة لتحميل بيانات الصفحة الرئيسية دفعة واحدة (Hero، الأقسام، الوحدات المميزة، الحلول، القطاعات، الباقات، الإعدادات).'
)]
#[OA\Tag(
    name: '2. Pages & Sections (الصفحات والأقسام)',
    description: 'جلب بيانات أي صفحة (home, features, solutions, sectors, pricing, tutorials, about, contact) مع أقسامها النشطة.'
)]
#[OA\Tag(
    name: '3. Modules & Features (صفحة الوحدات والمميزات)',
    description: 'عرض وحدات النظام الـ 13 وتفاصيل كل وحدة والمميزات المرتبطة بها مع فلاتر البحث.'
)]
#[OA\Tag(
    name: '4. Solutions Page (صفحة الحلول)',
    description: 'عرض حلول الأعمال ومسارات العمل (Workflow Steps) المرتبطة بوحدات النظام.'
)]
#[OA\Tag(
    name: '5. Sectors Page (صفحة القطاعات)',
    description: 'عرض القطاعات المخدومة (التجزئة، الجملة، المطاعم، المقاولات، التصنيع) وأبرز مميزات كل قطاع.'
)]
#[OA\Tag(
    name: '6. Pricing Page (صفحة الأسعار والباقات)',
    description: 'عرض باقات الاشتراك الشهرية والسنوية ومميزات كل باقة.'
)]
#[OA\Tag(
    name: '7. Tutorials Page (صفحة مركز الشروحات)',
    description: 'عرض الفيديوهات والمقالات والأدلة الإرشادية مع فلاتر حسب الوحدة والنوع.'
)]
#[OA\Tag(
    name: '8. Contact Page (صفحة تواصل معنا)',
    description: 'استقبال رسائل التواصل وطلبات العروض التوضيحية والباقات المخصصة.'
)]
#[OA\Tag(
    name: '9. Global Settings (الإعدادات العامة)',
    description: 'إعدادات المنصة المجمعة (عام، بيانات التواصل، الروابط الاجتماعية، SEO، الهوية البصرية).'
)]
#[OA\Tag(
    name: '10. Auth & Email OTP (التسجيل والدخول)',
    description: 'التسجيل، تأكيد البريد الإلكتروني عبر رمز OTP، إعادة الإرسال، تسجيل الدخول، وجلب بيانات المستخدم (Sanctum Bearer).'
)]
final class OpenApiSpec {}
