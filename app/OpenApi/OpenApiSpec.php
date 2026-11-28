<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Sa7sa7 Cloud ERP & CMS API',
    description: 'توثيق واجهات برمجة التطبيقات الخاصة بمنظومة صحصح السحابية (المصادقة عبر رمز التحقق بالبريد الإلكتروني + واجهات المحتوى العامة).',
    contact: new OA\Contact(name: 'Sa7sa7 Engineering', email: 'info@sa7sa7.com')
)]
#[OA\Server(
    url: '/',
    description: 'Current API Server'
)]
#[OA\Tag(
    name: 'Auth & Email OTP',
    description: 'التسجيل، تأكيد البريد الإلكتروني عبر رمز OTP، تسجيل الدخول، وجلب بيانات المستخدم (Sanctum Bearer).'
)]
#[OA\Tag(
    name: 'Public CMS & Landing',
    description: 'نقاط النهاية العامة لعرض الصفحات، وحدات النظام، المميزات، الحلول، القطاعات، الأسعار، الشروحات، والإعدادات.'
)]
#[OA\Tag(
    name: 'Contact & Leads',
    description: 'استقبال طلبات التواصل والعروض التوضيحية والباقات المخصصة.'
)]
final class OpenApiSpec {}
