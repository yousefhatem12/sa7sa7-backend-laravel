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
    description: 'التسجيل، تأكيد الحساب عبر رمز OTP (البريد الإلكتروني و/أو واتساب WhatsBots)، رسالة الترحيب التلقائية عبر واتساب، إعادة الإرسال، تسجيل الدخول، وجلب بيانات المستخدم (Sanctum Bearer).'
)]
#[OA\Tag(
    name: 'Advantages',
    description: 'واجهات قسم المميزات (Advantages) — البداية (Hero) والخصائص والمكونات التفصيلية.'
)]
#[OA\Tag(
    name: 'Sectors',
    description: 'واجهات قسم القطاعات (Sectors) — البداية (Hero) وتفاصيل القطاعات.'
)]
#[OA\Tag(
    name: 'Pricing',
    description: 'واجهات قسم الأسعار (Pricing) — البداية (Hero) والباقات والمقارنات.'
)]
#[OA\Tag(
    name: 'Explain',
    description: 'واجهات قسم الشرح ودليل الاستخدام (Explain / User Guide) — البداية (Hero) ومواضيع الدليل والبحث.'
)]
#[OA\Tag(
    name: 'About Us (من نحن)',
    description: 'واجهات صفحة من نحن (About Us) — قسم البداية (Hero) وبقية أقسام الصفحة التعريفية.'
)]
#[OA\Tag(
    name: 'Contact Us (تواصل معنا)',
    description: 'واجهات صفحة تواصل معنا (Contact Us) — قسم البداية (Hero)، نموذج الاستفسار والواتساب (Inquiry Form)، وبقية أقسام الصفحة.'
)]
#[OA\Tag(
    name: 'Comments & Reviews',
    description: 'التعليقات والتقييمات — جلب التعليقات المعتمدة، إرسال تعليق جديد يخضع لمراجعة الإدارة، إرسال/تحديث تقييم النجوم (1-5)، وملخص التقييمات. عمليات الإرسال تتطلب Bearer Token (Sanctum) وتحقق Cloudflare Turnstile عبر الحقل cf_turnstile_response (أو captcha_token).'
)]
#[OA\Tag(
    name: 'profile_user',
    description: 'ملف المستخدم الشخصي (User Profile) — عرض وتحديث بيانات المستخدم الحالي (الصورة الشخصية photo، الاسم name، البريد الإلكتروني email، رقم الهاتف phone، المدينة city، الدولة country) وحذف الصورة الشخصية. تتطلب Bearer Token (Sanctum).'
)]
#[OA\Tag(
    name: '11. WhatsBots Flow (تدفق واتساب)',
    description: 'نقطة استقبال طلبات تدفق WhatsBots (Make Request) لتوليد رسائل رمز التحقق OTP أو رسائل الترحيب وإرجاع {status, type, reply_message}.'
)]
final class OpenApiSpec {}
