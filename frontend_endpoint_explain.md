# Sa7sa7 Cloud ERP & CMS API — Frontend Endpoint Reference

> Complete Swagger / OpenAPI (`3.0.0`) clone generated from `storage/api-docs/api-docs.json` for frontend integration.

- **API Version**: `1.0.0`
- **Base Server**: `/` (all endpoints are prefixed with `/api`)
- **Swagger UI**: `/api/documentation`
- **Total Tags**: `18` | **Total Paths**: `64` | **Total Operations**: `68`
- **Contact**: `info@sa7sa7.com`

توثيق واجهات برمجة التطبيقات الخاصة بمنظومة صحصح السحابية مرتبة حسب أقسام وصفحات الموقع (المصادقة عبر رمز التحقق بالبريد الإلكتروني + واجهات الصفحات والوحدات والأسعار والتواصل).

## Authentication & Request Headers

- Always send `Accept: application/json` so Laravel returns structured JSON validation/auth errors instead of redirects.
- **Bearer Authentication (`bearerAuth`)**: Sanctum Bearer token obtained from /api/auth/verify-otp or /api/auth/login.
  - Header format: `Authorization: Bearer <token>`
  - Endpoints marked **Auth Required: Yes (`bearerAuth`)** return `401 Unauthorized` (`{"message": "Unauthenticated."}`) if the token is missing or invalid.

## Caching & Rate Limiting

- Public `GET /api/*` CMS endpoints use server-side caching (`X-Sa7sa7-Cache: HIT|MISS`, `Cache-Control: public, s-maxage=300, max-age=0, must-revalidate`) and automatically invalidate whenever CMS content is updated.
- Send `X-API-Cache-Bypass: 1` during development/debugging to bypass the public response cache.
- Authenticated requests (including `Authorization: Bearer ...`, `/api/auth/*`, and `/api/profile-user`) bypass the public cache.
- Rate limits apply to `/api/auth/resend-otp` (`5/min`) and `/api/contact-messages` (`10/min`), returning `429 Too Many Requests` when exceeded.

## Table of Contents (Tags)

| # | Tag | Endpoints | Description |
|---:|---|---:|---|
| 1 | [1. Home Page (الصفحة الرئيسية)](#1-home-page-الصفحة-الرئيسية) | 11 | نقطة النهاية المجمعة لتحميل بيانات الصفحة الرئيسية دفعة واحدة (Hero، الأقسام، الوحدات المميزة، الحلول، القطاعات، الباقات، الإعدادات). |
| 2 | [2. Pages & Sections (الصفحات والأقسام)](#2-pages-sections-الصفحات-والأقسام) | 1 | جلب بيانات أي صفحة (home, features, solutions, sectors, pricing, tutorials, about, contact) مع أقسامها النشطة. |
| 3 | [3. Modules & Features (صفحة الوحدات والمميزات)](#3-modules-features-صفحة-الوحدات-والمميزات) | 3 | عرض وحدات النظام الـ 13 وتفاصيل كل وحدة والمميزات المرتبطة بها مع فلاتر البحث. |
| 4 | [4. Solutions Page (صفحة الحلول)](#4-solutions-page-صفحة-الحلول) | 5 | عرض حلول الأعمال ومسارات العمل (Workflow Steps) المرتبطة بوحدات النظام. |
| 5 | [5. Sectors Page (صفحة القطاعات)](#5-sectors-page-صفحة-القطاعات) | 1 | عرض القطاعات المخدومة (التجزئة، الجملة، المطاعم، المقاولات، التصنيع) وأبرز مميزات كل قطاع. |
| 6 | [6. Pricing Page (صفحة الأسعار والباقات)](#6-pricing-page-صفحة-الأسعار-والباقات) | 1 | عرض باقات الاشتراك الشهرية والسنوية ومميزات كل باقة. |
| 7 | [7. Tutorials Page (صفحة مركز الشروحات)](#7-tutorials-page-صفحة-مركز-الشروحات) | 1 | عرض الفيديوهات والمقالات والأدلة الإرشادية مع فلاتر حسب الوحدة والنوع. |
| 8 | [8. Contact Page (صفحة تواصل معنا)](#8-contact-page-صفحة-تواصل-معنا) | 1 | استقبال رسائل التواصل وطلبات العروض التوضيحية والباقات المخصصة. |
| 9 | [9. Global Settings (الإعدادات العامة)](#9-global-settings-الإعدادات-العامة) | 1 | إعدادات المنصة المجمعة (عام، بيانات التواصل، الروابط الاجتماعية، SEO، الهوية البصرية). |
| 10 | [10. Auth & Email OTP (التسجيل والدخول)](#10-auth-email-otp-التسجيل-والدخول) | 6 | التسجيل، تأكيد البريد الإلكتروني عبر رمز OTP، إعادة الإرسال، تسجيل الدخول، وجلب بيانات المستخدم (Sanctum Bearer). |
| 11 | [Advantages](#advantages) | 5 | واجهات قسم المميزات (Advantages) — البداية (Hero) والخصائص والمكونات التفصيلية. |
| 12 | [Sectors](#sectors) | 6 | واجهات قسم القطاعات (Sectors) — البداية (Hero) وتفاصيل القطاعات. |
| 13 | [Pricing](#pricing) | 6 | واجهات قسم الأسعار (Pricing) — البداية (Hero) والباقات والمقارنات. |
| 14 | [Explain](#explain) | 3 | واجهات قسم الشرح ودليل الاستخدام (Explain / User Guide) — البداية (Hero) ومواضيع الدليل والبحث. |
| 15 | [About Us (من نحن)](#about-us-من-نحن) | 6 | واجهات صفحة من نحن (About Us) — قسم البداية (Hero) وبقية أقسام الصفحة التعريفية. |
| 16 | [Contact Us (تواصل معنا)](#contact-us-تواصل-معنا) | 4 | واجهات صفحة تواصل معنا (Contact Us) — قسم البداية (Hero)، نموذج الاستفسار والواتساب (Inquiry Form)، وبقية أقسام الصفحة. |
| 17 | [Comments & Reviews](#comments-reviews) | 4 | التعليقات والتقييمات — جلب التعليقات المعتمدة، إرسال تعليق جديد يخضع لمراجعة الإدارة، إرسال/تحديث تقييم النجوم (1-5)، وملخص التقييمات. عمليات الإرسال تتطلب Bearer Token (Sanctum) وتحقق Cloudflare Turnstile عبر الحقل cf_turnstile_response (أو captcha_token). |
| 18 | [profile_user](#profile_user) | 3 | ملف المستخدم الشخصي (User Profile) — عرض وتحديث بيانات المستخدم الحالي (الصورة الشخصية photo، الاسم name، البريد الإلكتروني email، رقم الهاتف phone، المدينة city، الدولة country) وحذف الصورة الشخصية. تتطلب Bearer Token (Sanctum). |

---

## 1. Home Page (الصفحة الرئيسية)

نقطة النهاية المجمعة لتحميل بيانات الصفحة الرئيسية دفعة واحدة (Hero، الأقسام، الوحدات المميزة، الحلول، القطاعات، الباقات، الإعدادات).

### `GET /api/home` — بيانات الصفحة الرئيسية المجمعة (Aggregate Landing Payload)

- **Method**: `GET`
- **Path**: `/api/home`
- **Auth Required**: No (Public)
- **Description**: Return the active home page with its hero payload, modules_hub payload, modules_showcase payload, active sections, featured modules, solutions, sectors, pricing_plans, and grouped settings in one request.

**Request Body**: _None_

**Responses**

- **`200`** — Combined landing page payload

```json
{
    "status": "success",
    "data": {
        "hero": {
            "id": 1,
            "section_key": "hero",
            "badge": "منظومة حساباتي ERP",
            "title": "كل تفاصيل شغلك... فى مكان واحد",
            "highlighted_text": "فى مكان واحد",
            "description": "صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.",
            "image": null,
            "primary_cta": {
                "label": "اكتشف إمكانيات صحصح",
                "url": "/features"
            },
            "secondary_cta": {
                "label": "احجز عرض توضيحي",
                "url": "/contact?type=demo_request"
            }
        },
        "modules_hub": {
            "id": 2,
            "section_key": "modules_hub",
            "badge": "منصة واحدة",
            "title": "كل أدوات إدارة أعمالك... أخيرًا في نظام واحد",
            "subtitle": "١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.",
            "image": null,
            "center_label": "صحصح ERP",
            "ai_callout": {
                "badge": "تحليل ونتائج أذكى بالـ AI",
                "title": "✦ تحليل ونتائج أذكى بالـ AI",
                "subtitle": "قرارات أوضح من بياناتك",
                "icon": "heroicon-o-sparkles",
                "image": null,
                "highlighted_module_slug": "reports-ai"
            },
            "modules": [
                {
                    "code": "SALES",
                    "name": "إدارة المبيعات",
                    "slug": "sales",
                    "connected_modules": [
                        "CUS",
                        "CRM",
                        "POS",
                        "INV",
                        "ACC",
                        "RPT"
                    ]
                }
            ]
        },
        "modules_showcase": {
            "id": 3,
            "section_key": "modules_showcase",
            "title": "كل وحدة بتعمل شغلها بالتفصيل",
            "subtitle": "اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.",
            "image": null,
            "tabs": [
                {
                    "key": "sales",
                    "tab_label": "المبيعات",
                    "title": "إدارة المبيعات المتكاملة",
                    "image": null,
                    "image_url": null
                }
            ]
        },
        "workflow_sync": {
            "id": 4,
            "section_key": "workflow_sync",
            "badge": "ترابط كامل",
            "title": "كل عملية بتحرّك اللي بعدها لوحدها",
            "subtitle": "اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.",
            "image": null,
            "default_flow": "sales",
            "flows": [
                {
                    "key": "sales",
                    "tab_label": "المبيعات",
                    "is_default": true,
                    "steps": [
                        {
                            "step_number": "01",
                            "step_label": "خطوة 1",
                            "title": "البيع",
                            "description": "تسجيل الفاتورة وخصم الكمية فورا"
                        }
                    ]
                }
            ]
        },
        "sectors_showcase": {
            "id": 5,
            "section_key": "sectors_showcase",
            "badge": "القطاعات",
            "title": "مصمم لأنواع نشاط مختلفة",
            "subtitle": "اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.",
            "image": null,
            "sectors": [
                {
                    "key": "retail-stores",
                    "slug": "retail-stores",
                    "name": "متاجر التجزئة",
                    "preview_title": "نقطة البيع السريعة POS",
                    "image": null
                }
            ]
        },
        "why_sa7sa7": {
            "id": 6,
            "section_key": "why_sa7sa7",
            "badge": "ليه صحصح؟",
            "title": "مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك",
            "image": null,
            "cta": {
                "label": "اكتشف جميع المميزات",
                "url": "/features"
            },
            "items": [
                {
                    "number": "01",
                    "title": "كل عملياتك في مكان واحد",
                    "description": null,
                    "icon": "heroicon-o-squares-2x2",
                    "image": null
                }
            ]
        },
        "tech_security": {
            "id": 7,
            "section_key": "tech_security",
            "badge": "التقنية والأمان",
            "title": "أساس تقني تعتمد عليه",
            "subtitle": "بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.",
            "visual_image": null,
            "image": null,
            "cta": {
                "label": "اطلع على تفاصيل الأمان",
                "url": "/about"
            },
            "items": [
                {
                    "title": "صلاحيات حسب الدور",
                    "subtitle": "لكل مستخدم",
                    "icon": "check",
                    "image": null
                }
            ]
        },
        "page": {
            "id": 1,
            "title": "الرئيسية",
            "slug": "home",
            "hero_title": "كل تفاصيل شغلك... فى مكان واحد",
            "hero_image": null,
            "sections": [
                {
                    "section_key": "hero",
                    "title": "كل تفاصيل شغلك... فى مكان واحد",
                    "items": []
                },
                {
                    "section_key": "modules_hub",
                    "title": "كل أدوات إدارة أعمالك... أخيرًا في نظام واحد",
                    "items": []
                },
                {
                    "section_key": "modules_showcase",
                    "title": "كل وحدة بتعمل شغلها بالتفصيل",
                    "items": []
                },
                {
                    "section_key": "workflow_sync",
                    "title": "كل عملية بتحرّك اللي بعدها لوحدها",
                    "items": []
                },
                {
                    "section_key": "sectors_showcase",
                    "title": "مصمم لأنواع نشاط مختلفة",
                    "items": []
                },
                {
                    "section_key": "why_sa7sa7",
                    "title": "مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك",
                    "items": []
                },
                {
                    "section_key": "tech_security",
                    "title": "أساس تقني تعتمد عليه",
                    "items": []
                }
            ]
        },
        "modules": [
            {
                "code": "ACC",
                "name": "المحاسبة",
                "slug": "accounting"
            }
        ],
        "solutions": [
            {
                "title": "أتمتة دورة المبيعات والتحصيل",
                "slug": "order-to-cash-automation"
            }
        ],
        "sectors": [
            {
                "name": "تجارة التجزئة والسوبر ماركت",
                "slug": "retail-supermarkets"
            }
        ],
        "pricing_plans": [
            {
                "name": "باقة النمو",
                "slug": "growth",
                "monthly_price": "3490.00"
            }
        ],
        "settings": {
            "general": {
                "site_name": "صحصح ERP"
            }
        }
    }
}
```

### `GET /api/home/hero` — بيانات قسم البداية في الصفحة الرئيسية (Home Hero Section)

- **Method**: `GET`
- **Path**: `/api/home/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Hero section payload including badge, title, highlighted_text, description, image URL, primary_cta, secondary_cta, and preview cards (POS, Inventory toggles, Permissions roles). Returns 404 if the home page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 1,
        "section_key": "hero",
        "badge": "منظومة حساباتي ERP",
        "title": "كل تفاصيل شغلك... فى مكان واحد",
        "highlighted_text": "فى مكان واحد",
        "description": "صحصح نظام إدارة أعمال متكامل يجمع المبيعات والمخزون والحسابات والعملاء والموظفين في منصة واحدة، علشان تدير شغلك بذكاء وتتحكم في كل تفاصيله بسهولة.",
        "image": null,
        "primary_cta": {
            "label": "اكتشف إمكانيات صحصح",
            "url": "/features"
        },
        "secondary_cta": {
            "label": "احجز عرض توضيحي",
            "url": "/contact?type=demo_request"
        },
        "preview": {
            "pos": {
                "title": "شاشة الكاشير ونقطة البيع الحية (POS)",
                "description": "نقطة بيع سريعة تدعم الفواتير الفورية والباركود وإغلاق الوردية.",
                "icon": "heroicon-o-computer-desktop",
                "image": null
            },
            "inventory": {
                "title": "المخزون",
                "description": "متابعة دقيقة للمخزون والجرد الفوري بين الفروع.",
                "icon": "heroicon-o-cube",
                "image": null,
                "toggles": [
                    "جرد بالباركود",
                    "تنبيه النواقص",
                    "تحويل بين الفروع"
                ]
            },
            "permissions": {
                "title": "الصلاحيات",
                "description": "تحكم كامل في أدوار وصلاحيات فريق العمل.",
                "icon": "heroicon-o-shield-check",
                "image": null,
                "roles": [
                    "كاشير",
                    "محاسب",
                    "مدير فرع"
                ]
            }
        }
    }
}
```

- **`404`** — Home hero not found or inactive

```json
{
    "status": "error",
    "message": "Home hero not found."
}
```

### `GET /api/home/modules-hub` — بيانات قسم منظومة الوحدات الـ 13 في الصفحة الرئيسية (Home Modules Hub)

- **Method**: `GET`
- **Path**: `/api/home/modules-hub`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Modules Hub section metadata (badge, title, subtitle, center_label, ai_callout) along with the 13 ordered active ERP modules, their connected_modules relationships, and resolved media/icon URLs. Returns 404 if the home page or modules_hub section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Modules Hub payload

```json
{
    "status": "success",
    "data": {
        "id": 2,
        "section_key": "modules_hub",
        "badge": "منصة واحدة",
        "title": "كل أدوات إدارة أعمالك... أخيرًا في نظام واحد",
        "subtitle": "١٣ وحدة شغالة مع بعض على نفس البيانات. مرّر على أي وحدة وشوف ارتباطاتها بالنظام.",
        "image": null,
        "center_label": "صحصح ERP",
        "ai_callout": {
            "badge": "تحليل ونتائج أذكى بالـ AI",
            "title": "✦ تحليل ونتائج أذكى بالـ AI",
            "subtitle": "قرارات أوضح من بياناتك",
            "icon": "heroicon-o-sparkles",
            "image": null,
            "highlighted_module_slug": "reports-ai"
        },
        "modules": [
            {
                "id": 1,
                "code": "SALES",
                "name": "إدارة المبيعات",
                "slug": "sales",
                "icon": "heroicon-o-shopping-bag",
                "image": null,
                "connected_modules": [
                    "CUS",
                    "CRM",
                    "POS",
                    "INV",
                    "ACC",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 1
            },
            {
                "id": 2,
                "code": "USR",
                "name": "المستخدمين والصلاحيات",
                "slug": "users-permissions",
                "icon": "heroicon-o-key",
                "image": null,
                "connected_modules": [
                    "HR",
                    "BRN",
                    "POS",
                    "ACC",
                    "TRS",
                    "RPT"
                ],
                "is_featured": false,
                "sort_order": 2
            },
            {
                "id": 3,
                "code": "RPT",
                "name": "التقارير والتحليلات + AI",
                "slug": "reports-ai",
                "icon": "heroicon-o-sparkles",
                "image": null,
                "connected_modules": [
                    "ACC",
                    "TRS",
                    "SALES",
                    "PUR",
                    "INV",
                    "POS",
                    "CRM",
                    "HR",
                    "BRN"
                ],
                "is_featured": true,
                "sort_order": 3
            },
            {
                "id": 4,
                "code": "CRM",
                "name": "CRM",
                "slug": "crm",
                "icon": "heroicon-o-user-group",
                "image": null,
                "connected_modules": [
                    "CUS",
                    "SALES",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 4
            },
            {
                "id": 5,
                "code": "HR",
                "name": "الموارد البشرية",
                "slug": "hr",
                "icon": "heroicon-o-identification",
                "image": null,
                "connected_modules": [
                    "USR",
                    "BRN",
                    "ACC",
                    "TRS",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 5
            },
            {
                "id": 6,
                "code": "BRN",
                "name": "الفروع والمخازن",
                "slug": "branches-warehouses",
                "icon": "heroicon-o-building-storefront",
                "image": null,
                "connected_modules": [
                    "INV",
                    "POS",
                    "SALES",
                    "PUR",
                    "HR",
                    "USR",
                    "RPT"
                ],
                "is_featured": false,
                "sort_order": 6
            },
            {
                "id": 7,
                "code": "ACC",
                "name": "المحاسبة",
                "slug": "accounting",
                "icon": "heroicon-o-calculator",
                "image": null,
                "connected_modules": [
                    "TRS",
                    "SALES",
                    "PUR",
                    "INV",
                    "POS",
                    "HR",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 7
            },
            {
                "id": 8,
                "code": "TRS",
                "name": "الحسابات والخزينة",
                "slug": "accounts-treasury",
                "icon": "heroicon-o-banknotes",
                "image": null,
                "connected_modules": [
                    "ACC",
                    "SALES",
                    "PUR",
                    "POS",
                    "CUS",
                    "SUP",
                    "RPT"
                ],
                "is_featured": false,
                "sort_order": 8
            },
            {
                "id": 9,
                "code": "SUP",
                "name": "إدارة الموردين",
                "slug": "suppliers",
                "icon": "heroicon-o-building-office-2",
                "image": null,
                "connected_modules": [
                    "PUR",
                    "INV",
                    "ACC",
                    "TRS"
                ],
                "is_featured": false,
                "sort_order": 9
            },
            {
                "id": 10,
                "code": "CUS",
                "name": "إدارة العملاء",
                "slug": "customers",
                "icon": "heroicon-o-users",
                "image": null,
                "connected_modules": [
                    "CRM",
                    "SALES",
                    "POS",
                    "ACC",
                    "TRS"
                ],
                "is_featured": false,
                "sort_order": 10
            },
            {
                "id": 11,
                "code": "PUR",
                "name": "إدارة المشتريات",
                "slug": "purchases",
                "icon": "heroicon-o-truck",
                "image": null,
                "connected_modules": [
                    "SUP",
                    "INV",
                    "BRN",
                    "ACC",
                    "TRS",
                    "RPT"
                ],
                "is_featured": false,
                "sort_order": 11
            },
            {
                "id": 12,
                "code": "INV",
                "name": "إدارة المخزون",
                "slug": "inventory",
                "icon": "heroicon-o-archive-box",
                "image": null,
                "connected_modules": [
                    "BRN",
                    "SALES",
                    "POS",
                    "PUR",
                    "SUP",
                    "ACC",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 12
            },
            {
                "id": 13,
                "code": "POS",
                "name": "نقطة البيع POS",
                "slug": "pos",
                "icon": "heroicon-o-computer-desktop",
                "image": null,
                "connected_modules": [
                    "SALES",
                    "INV",
                    "BRN",
                    "CUS",
                    "ACC",
                    "TRS",
                    "RPT"
                ],
                "is_featured": true,
                "sort_order": 13
            }
        ]
    }
}
```

- **`404`** — Home modules hub not found or inactive

```json
{
    "status": "error",
    "message": "Home modules hub not found."
}
```

### `GET /api/home/modules-showcase` — بيانات قسم تفاصيل الوحدات التفاعلي في الصفحة الرئيسية (Home Detailed Modules Tabs)

- **Method**: `GET`
- **Path**: `/api/home/modules-showcase`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Detailed Modules Tabs section ("كل وحدة بتعمل شغلها بالتفصيل") with all 8 ordered tabs. Every tab includes its dedicated image/image_url (full public storage URL when stored or null), badge, title, description, features, primary_cta, secondary_button, show_enlarge_button, and preview object. Returns 404 if the home page or modules_showcase section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Detailed Modules Showcase payload

```json
{
    "status": "success",
    "data": {
        "id": 3,
        "section_key": "modules_showcase",
        "title": "كل وحدة بتعمل شغلها بالتفصيل",
        "subtitle": "اختار الوحدة وشوف إيه اللي تقدر تعمله بيها.",
        "image": null,
        "tabs": [
            {
                "key": "sales",
                "tab_label": "المبيعات",
                "badge": "فوترة إلكترونية معتمدة وإيصالات حرارية",
                "title": "إدارة المبيعات المتكاملة",
                "description": "من عرض السعر لحد الفاتورة والتحصيل في دورة واحدة متزامنة مع الخزينة والمخزن.",
                "features": [
                    "إنشاء عروض الأسعار وتحويلها لفواتير بضغطة زر",
                    "إصدار فواتير A4 / A5 وإيصالات كاشير حرارية متوافقة ضريبياً",
                    "تسجيل مرتجعات المبيعات وإشعارات الخصم والإضافة بدقة",
                    "دعم تعدد طرق الدفع (كاش، شبكة، تحويل بنكي، آجل)",
                    "ترحيل تلقائي للخزينة والمخزون والقيود المحاسبية فور البيع"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=sales"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": "http://localhost/storage/page-sections/modules-showcase/sales.png",
                "image_url": "http://localhost/storage/page-sections/modules-showcase/sales.png",
                "preview": {
                    "url_bar": "sa7sa7.com/app/sales",
                    "live_badge": "نظام حي",
                    "footer_caption": "فواتير A5 / A4 وإيصال كاشير حراري • ربط فوري بالخزينة • تحديث فوري",
                    "image": "http://localhost/storage/page-sections/modules-showcase/sales.png"
                }
            },
            {
                "key": "pos",
                "tab_label": "نقطة البيع",
                "badge": "بيع سريع بالباركود ودعم كامل للورديات",
                "title": "شاشة كاشير فائقة السرعة (POS)",
                "description": "واجهة تعمل باللمس أو لوحة المفاتيح والباركود، مصممة لإنهاء الطوابير بدون تأخر.",
                "features": [
                    "بيع سريع بالباركود أو شاشة اللمس واختصارات لوحة المفاتيح F1-F12",
                    "تعليق الفواتير واسترجاعها بسلاسة مع تعدد طرق الدفع",
                    "إدارة فتح وإغلاق الورديات وجرد العهدة النقدية بدقة",
                    "طباعة إيصال حراري فوري مع خصم تلقائي من رصيد المخزون"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=pos"
                },
                "secondary_button": "معاينة مكبرة",
                "show_enlarge_button": true,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/pos",
                    "live_badge": "نظام حي",
                    "footer_caption": "اختصارات F1-F12 سريعة • تعليق فواتير • طباعة مباشرة • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "inventory",
                "tab_label": "المخزون",
                "badge": "جرد بالباركود وتنبيهات إعادة الطلب",
                "title": "مخزون ذكي تحت السيطرة التامة",
                "description": "اعرف بضاعتك فين في أي فرع أو مستودع، وتلقّ تنبيهات فورية قبل نفاد الأصناف.",
                "features": [
                    "جرد مخزني سريع بالباركود ومعالجة فروقات الجرد تلقائياً"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=inventory"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/inventory",
                    "live_badge": "نظام حي",
                    "footer_caption": "دعم الباركود والملصقات • تواريخ صلاحية • وحدات قياس متعددة • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "finance",
                "tab_label": "المالية",
                "badge": "خزائن متعددة وحسابات بنكية موحدة",
                "title": "إدارة الخزائن والسيولة المحكمة",
                "description": "تتبع كل قرش يدخل أو يخرج في خزنك وحساباتك البنكية، بقيود ومطابقات لحظية.",
                "features": [
                    "إدارة خزائن فرعية وحسابات بنكية متعددة من شاشة واحدة"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=finance"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/vaults",
                    "live_badge": "نظام حي",
                    "footer_caption": "حسابات بنكية وخزن فرعية • قيود محاسبية تلقائية • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "customers-suppliers",
                "tab_label": "العملاء والموردين",
                "badge": "حدود ائتمان وكشوف حسابات تفصيلية",
                "title": "علاقات واضحة وملفات شاملة",
                "description": "ملف مالي وتجاري موحد لكل عميل ومورد، مع رقابة صارمة على المديونيات وفترات السداد.",
                "features": [
                    "ملف موحد لكل عميل ومورد يشمل الفواتير والمدفوعات والمرتجعات"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=customers-suppliers"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/customers",
                    "live_badge": "نظام حي",
                    "footer_caption": "تصدير كشوف الحساب PDF/Excel • تنبيه بالديون المتأخرة • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "staff",
                "tab_label": "فريق العمل",
                "badge": "أدوار مخصصة وسجل أمان ومراقبة",
                "title": "فريق بصلاحيات محكمة وأمان",
                "description": "كل موظف يشوف ويعمل اللي يخص دوره بس، مع تسجيل وتتبع كل حركة على النظام.",
                "features": [
                    "إنشاء أدوار مخصصة وعزل كامل لصلاحيات الكاشير والمحاسب والمدير"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=staff"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/staff",
                    "live_badge": "نظام حي",
                    "footer_caption": "عزل كامل لصلاحيات الكاشير عن المحاسب وعن المدير • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "branches",
                "tab_label": "الفروع",
                "badge": "ربط سحابي شامل وعزل مالي ومخزني",
                "title": "إدارة الفروع المتعددة ككيان واحد",
                "description": "تحكم في كل فروعك ومستودعاتك ومنافذ البيع من لوحة إدارة مركزية واحدة بأمان وعزل تام.",
                "features": [
                    "ربط سحابي شامل لجميع الفروع والمستودعات ونقاط البيع لحظياً"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=branches"
                },
                "secondary_button": null,
                "show_enlarge_button": false,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/branches",
                    "live_badge": "نظام حي",
                    "footer_caption": "فروع متصلة سحابياً • تقارير مقارنة للأداء والربحية • تحديث فوري",
                    "image": null
                }
            },
            {
                "key": "reports",
                "tab_label": "التقارير",
                "badge": "لوحات تفاعلية وتقارير أرباح وخسائر",
                "title": "تقارير وتحليلات تصنع قراراتك",
                "description": "لوحات بيانات حية ورؤية لحظية دقيقة لأرباحك ومصروفاتك والأصناف الأكثر مبيعاً.",
                "features": [
                    "لوحات مؤشرات أداء (KPI) تفاعلية محدثة لحظياً للمبيعات والسيولة"
                ],
                "primary_cta": {
                    "label": "احجز ديمو لهذه الشاشة",
                    "url": "/contact?type=demo_request&module=reports"
                },
                "secondary_button": "معاينة مكبرة",
                "show_enlarge_button": true,
                "image": null,
                "image_url": null,
                "preview": {
                    "url_bar": "sa7sa7.com/app/reports",
                    "live_badge": "نظام حي",
                    "footer_caption": "تصدير فوري Excel/PDF • مؤشرات أداء KPI حية • تحديث فوري",
                    "image": null
                }
            }
        ]
    }
}
```

- **`404`** — Home modules showcase not found or inactive

```json
{
    "status": "error",
    "message": "Home modules showcase not found."
}
```

### `GET /api/home/modules-showcase/{tabKey}` — جلب تبويب واحد من قسم تفاصيل الوحدات (Single Showcase Tab)

- **Method**: `GET`
- **Path**: `/api/home/modules-showcase/{tabKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single tab from the Home Detailed Modules Tabs section by tabKey (sales, pos, inventory, finance, customers-suppliers, staff, branches, reports) including its resolved image/image_url and preview object. Returns 404 if the section is inactive or the tabKey does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `tabKey` | `path` | Yes | `string` | enum: `sales`, `pos`, `inventory`, `finance`, `customers-suppliers`, `staff`, `branches`, `reports` | Showcase tab key | `pos` |

**Request Body**: _None_

**Responses**

- **`200`** — Showcase tab payload

```json
{
    "status": "success",
    "data": {
        "key": "pos",
        "tab_label": "نقطة البيع",
        "badge": "بيع سريع بالباركود ودعم كامل للورديات",
        "title": "شاشة كاشير فائقة السرعة (POS)",
        "description": "واجهة تعمل باللمس أو لوحة المفاتيح والباركود، مصممة لإنهاء الطوابير بدون تأخر.",
        "features": [
            "بيع سريع بالباركود أو شاشة اللمس واختصارات لوحة المفاتيح F1-F12",
            "تعليق الفواتير واسترجاعها بسلاسة مع تعدد طرق الدفع",
            "إدارة فتح وإغلاق الورديات وجرد العهدة النقدية بدقة",
            "طباعة إيصال حراري فوري مع خصم تلقائي من رصيد المخزون"
        ],
        "primary_cta": {
            "label": "احجز ديمو لهذه الشاشة",
            "url": "/contact?type=demo_request&module=pos"
        },
        "secondary_button": "معاينة مكبرة",
        "show_enlarge_button": true,
        "image": "http://localhost/storage/page-sections/modules-showcase/pos.png",
        "image_url": "http://localhost/storage/page-sections/modules-showcase/pos.png",
        "preview": {
            "url_bar": "sa7sa7.com/app/pos",
            "live_badge": "نظام حي",
            "footer_caption": "اختصارات F1-F12 سريعة • تعليق فواتير • طباعة مباشرة • تحديث فوري",
            "image": "http://localhost/storage/page-sections/modules-showcase/pos.png"
        }
    }
}
```

- **`404`** — Showcase section or tab not found

```json
{
    "status": "error",
    "message": "Module showcase tab not found."
}
```

### `GET /api/home/workflow-sync` — بيانات قسم الترابط الآلي للعمليات في الصفحة الرئيسية (Home Connected Workflows)

- **Method**: `GET`
- **Path**: `/api/home/workflow-sync`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Connected Workflows / Automation section ("كل عملية بتحرّك اللي بعدها لوحدها") with badge, title, subtitle, default_flow, and the 4 workflow tabs (sales, purchases, customers, employees) with sequential steps and resolved media/icon URLs. Returns 404 if the home page or workflow_sync section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Workflow Sync payload

```json
{
    "status": "success",
    "data": {
        "id": 4,
        "section_key": "workflow_sync",
        "badge": "ترابط كامل",
        "title": "كل عملية بتحرّك اللي بعدها لوحدها",
        "subtitle": "اختار نوع العملية وشوف خطواتها مترابطة إزاي من البداية لحد التقارير، من غير إدخال البيانات مرتين.",
        "image": null,
        "default_flow": "sales",
        "flows": [
            {
                "key": "sales",
                "tab_label": "المبيعات",
                "title": "المبيعات",
                "description": "دورة البيع المترابطة من تسجيل الفاتورة حتى تحديث التقارير لحظياً.",
                "is_default": true,
                "icon": "heroicon-o-shopping-bag",
                "image": null,
                "steps": [
                    {
                        "step_number": "01",
                        "step_label": "خطوة 1",
                        "title": "البيع",
                        "description": "تسجيل الفاتورة وخصم الكمية فورا",
                        "icon": "heroicon-o-receipt-percent",
                        "image": null
                    },
                    {
                        "step_number": "02",
                        "step_label": "خطوة 2",
                        "title": "المخزون",
                        "description": "تحديث رصيد الأصناف بعد إتمام البيع",
                        "icon": "heroicon-o-archive-box",
                        "image": null
                    },
                    {
                        "step_number": "03",
                        "step_label": "خطوة 3",
                        "title": "المالية",
                        "description": "إثبات الإيراد وحركة الخزينة",
                        "icon": "heroicon-o-banknotes",
                        "image": null
                    },
                    {
                        "step_number": "04",
                        "step_label": "خطوة 4",
                        "title": "المحاسبة",
                        "description": "إنشاء القيد المحاسبي تلقائيا",
                        "icon": "heroicon-o-calculator",
                        "image": null
                    },
                    {
                        "step_number": "05",
                        "step_label": "خطوة 5",
                        "title": "التقارير",
                        "description": "تحديث المؤشرات والتقارير لحظيا",
                        "icon": "heroicon-o-presentation-chart-line",
                        "image": null
                    }
                ]
            },
            {
                "key": "purchases",
                "tab_label": "المشتريات",
                "title": "المشتريات",
                "description": "دورة الشراء والتوريد من فاتورة المورد حتى القيد وتقارير التكلفة.",
                "is_default": false,
                "icon": "heroicon-o-truck",
                "image": null,
                "steps": [
                    {
                        "step_number": "01",
                        "step_label": "خطوة 1",
                        "title": "الشراء",
                        "description": "اعتماد أمر الشراء وفاتورة المورد",
                        "icon": "heroicon-o-clipboard-document-check",
                        "image": null
                    }
                ]
            },
            {
                "key": "customers",
                "tab_label": "العملاء",
                "title": "العملاء",
                "description": "رحلة العميل من عرض السعر حتى التحصيل وكشف الحساب.",
                "is_default": false,
                "icon": "heroicon-o-users",
                "image": null,
                "steps": [
                    {
                        "step_number": "01",
                        "step_label": "خطوة 1",
                        "title": "الفرصة والعرض",
                        "description": "تسجيل العميل وإصدار عرض السعر ومتابعته",
                        "icon": "heroicon-o-user-plus",
                        "image": null
                    }
                ]
            },
            {
                "key": "employees",
                "tab_label": "الموظفين",
                "title": "الموظفين",
                "description": "ترابط شؤون الموظفين والحضور والرواتب مع الخزينة والمحاسبة.",
                "is_default": false,
                "icon": "heroicon-o-identification",
                "image": null,
                "steps": [
                    {
                        "step_number": "01",
                        "step_label": "خطوة 1",
                        "title": "الحضور والإجازات",
                        "description": "تسجيل الحضور والانصراف وساعات العمل الإضافية",
                        "icon": "heroicon-o-clock",
                        "image": null
                    }
                ]
            }
        ]
    }
}
```

- **`404`** — Home workflow sync not found or inactive

```json
{
    "status": "error",
    "message": "Home workflow sync not found."
}
```

### `GET /api/home/workflow-sync/{flowKey}` — جلب مسار عمل واحد من قسم الترابط الآلي (Single Workflow Flow)

- **Method**: `GET`
- **Path**: `/api/home/workflow-sync/{flowKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single connected workflow tab (sales, purchases, customers, employees) with its ordered steps and resolved media/icon URLs. Returns 404 if workflow_sync is inactive or flowKey does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `flowKey` | `path` | Yes | `string` | enum: `sales`, `purchases`, `customers`, `employees` | Workflow flow key | `sales` |

**Request Body**: _None_

**Responses**

- **`200`** — Workflow flow payload

```json
{
    "status": "success",
    "data": {
        "key": "sales",
        "tab_label": "المبيعات",
        "title": "المبيعات",
        "description": "دورة البيع المترابطة من تسجيل الفاتورة حتى تحديث التقارير لحظياً.",
        "is_default": true,
        "icon": "heroicon-o-shopping-bag",
        "image": null,
        "steps": [
            {
                "step_number": "01",
                "step_label": "خطوة 1",
                "title": "البيع",
                "description": "تسجيل الفاتورة وخصم الكمية فورا",
                "icon": "heroicon-o-receipt-percent",
                "image": null
            },
            {
                "step_number": "02",
                "step_label": "خطوة 2",
                "title": "المخزون",
                "description": "تحديث رصيد الأصناف بعد إتمام البيع",
                "icon": "heroicon-o-archive-box",
                "image": null
            },
            {
                "step_number": "03",
                "step_label": "خطوة 3",
                "title": "المالية",
                "description": "إثبات الإيراد وحركة الخزينة",
                "icon": "heroicon-o-banknotes",
                "image": null
            },
            {
                "step_number": "04",
                "step_label": "خطوة 4",
                "title": "المحاسبة",
                "description": "إنشاء القيد المحاسبي تلقائيا",
                "icon": "heroicon-o-calculator",
                "image": null
            },
            {
                "step_number": "05",
                "step_label": "خطوة 5",
                "title": "التقارير",
                "description": "تحديث المؤشرات والتقارير لحظيا",
                "icon": "heroicon-o-presentation-chart-line",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Workflow sync section or flow not found

```json
{
    "status": "error",
    "message": "Workflow flow not found."
}
```

### `GET /api/home/sectors-showcase` — بيانات قسم القطاعات التفاعلي في الصفحة الرئيسية (Home Sectors Showcase)

- **Method**: `GET`
- **Path**: `/api/home/sectors-showcase`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Sectors Showcase section ("القطاعات — مصمم لأنواع نشاط مختلفة") with badge, title, subtitle, and the 7 ordered sectors. Every sector explicitly includes image (full public storage URL when uploaded or null), preview_title, name, slug, description, and highlights. Returns 404 if the home page or sectors_showcase section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Sectors Showcase payload

```json
{
    "status": "success",
    "data": {
        "id": 5,
        "section_key": "sectors_showcase",
        "badge": "القطاعات",
        "title": "مصمم لأنواع نشاط مختلفة",
        "subtitle": "اضغط على أي قطاع وشوف إزاي صحصح بيخدمه.",
        "image": null,
        "sectors": [
            {
                "key": "retail-stores",
                "slug": "retail-stores",
                "name": "متاجر التجزئة",
                "preview_title": "نقطة البيع السريعة POS",
                "description": "بيع سريع بالباركود وجرد دوري وتنبيه قبل نفاذ الأصناف لمنع ضياع المبيعات.",
                "highlights": [
                    "مسح باركود فوري",
                    "طباعة إيصالات حرارية",
                    "جرد سريع للأصناف"
                ],
                "icon": "heroicon-o-shopping-bag",
                "image": "http://localhost/storage/page-sections/sectors-showcase/retail-stores.png"
            },
            {
                "key": "supermarket",
                "slug": "supermarket",
                "name": "السوبر ماركت",
                "preview_title": "مخزون الأصناف والباركود والورديات",
                "description": "واجهة لمس متطورة للطوابير الكبيرة، دعم موازين الباركود ومراقبة حركة الكاشير.",
                "highlights": [
                    "دعم موازين الباركود",
                    "تنبيه النواقص الآلي",
                    "تسوية الورديات"
                ],
                "icon": "heroicon-o-shopping-cart",
                "image": null
            },
            {
                "key": "wholesale",
                "slug": "wholesale",
                "name": "الجملة",
                "preview_title": "أوامر البيع والفوترة المعتمدة",
                "description": "أوامر بيع فورية، حدود ائتمان ذكية، ومتابعة دقيقة لمديونيات وتحصيلات العملاء.",
                "highlights": [
                    "أسعار قطاعي وجملة",
                    "حدود ائتمان العملاء",
                    "فواتير ضريبية A4"
                ],
                "icon": "heroicon-o-archive-box",
                "image": null
            },
            {
                "key": "distribution-companies",
                "slug": "distribution-companies",
                "name": "شركات التوزيع",
                "preview_title": "حسابات العملاء والمستودعات",
                "description": "مستودعات متعددة، حركة بضائع لحظية بين الفروع، وكشوف حسابات مفصلة لكل عميل.",
                "highlights": [
                    "تتبع خطوط التوزيع",
                    "كشوف حسابات تفصيلية",
                    "إرسال واستلام بضاعة"
                ],
                "icon": "heroicon-o-truck",
                "image": null
            },
            {
                "key": "restaurants-cafes",
                "slug": "restaurants-cafes",
                "name": "المطاعم والكافيهات",
                "preview_title": "كاشير اللمس وإقفال اليومية EOD",
                "description": "نقطة بيع لمس سريعة، طرق دفع متعددة، وتقفيل ورديات ومصروفات نقدية دقيقة.",
                "highlights": [
                    "طرق دفع كاش وفيزا",
                    "تسجيل مصروفات ونثريات",
                    "إقفال اليومية EOD"
                ],
                "icon": "heroicon-o-cake",
                "image": null
            },
            {
                "key": "commercial-companies",
                "slug": "commercial-companies",
                "name": "الشركات التجارية",
                "preview_title": "إدارة الخزائن والحسابات والأرباح",
                "description": "دورة محاسبية كاملة من مشتريات وموردين وخزائن وحتى ميزان المراجعة والأرباح.",
                "highlights": [
                    "أرصدة الخزائن والبنوك",
                    "مراكز التكلفة",
                    "أرباح وخسائر لحظية"
                ],
                "icon": "heroicon-o-building-office",
                "image": null
            },
            {
                "key": "multi-branch",
                "slug": "multi-branch",
                "name": "الأنشطة متعددة الفروع",
                "preview_title": "إدارة مركزية لجميع الفروع",
                "description": "كل فروعك ومستودعاتك في شاشة مركزية واحدة مع عزل الصلاحيات وحسابات كل فرع.",
                "highlights": [
                    "عزل حسابات كل فرع",
                    "تحويلات بين الفروع",
                    "مقارنة أداء الفروع"
                ],
                "icon": "heroicon-o-building-storefront",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Home sectors showcase not found or inactive

```json
{
    "status": "error",
    "message": "Home sectors showcase not found."
}
```

### `GET /api/home/sectors-showcase/{sectorKey}` — جلب قطاع واحد من قسم القطاعات التفاعلي (Single Sector Showcase Item)

- **Method**: `GET`
- **Path**: `/api/home/sectors-showcase/{sectorKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single sector from the Home Sectors Showcase section by sectorKey (retail-stores, supermarket, wholesale, distribution-companies, restaurants-cafes, commercial-companies, multi-branch) including its image URL, preview_title, name, slug, description, and highlights. Returns 404 if sectors_showcase is inactive or sectorKey does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `sectorKey` | `path` | Yes | `string` | enum: `retail-stores`, `supermarket`, `wholesale`, `distribution-companies`, `restaurants-cafes`, `commercial-companies`, `multi-branch` | Sector showcase key / slug | `retail-stores` |

**Request Body**: _None_

**Responses**

- **`200`** — Sector showcase item payload

```json
{
    "status": "success",
    "data": {
        "key": "retail-stores",
        "slug": "retail-stores",
        "name": "متاجر التجزئة",
        "preview_title": "نقطة البيع السريعة POS",
        "description": "بيع سريع بالباركود وجرد دوري وتنبيه قبل نفاذ الأصناف لمنع ضياع المبيعات.",
        "highlights": [
            "مسح باركود فوري",
            "طباعة إيصالات حرارية",
            "جرد سريع للأصناف"
        ],
        "icon": "heroicon-o-shopping-bag",
        "image": "http://localhost/storage/page-sections/sectors-showcase/retail-stores.png"
    }
}
```

- **`404`** — Sectors showcase section or sector not found

```json
{
    "status": "error",
    "message": "Sector showcase item not found."
}
```

### `GET /api/home/why-sa7sa7` — بيانات قسم ليه صحصح؟ في الصفحة الرئيسية (Home Why sa7sa7? Section)

- **Method**: `GET`
- **Path**: `/api/home/why-sa7sa7`
- **Auth Required**: No (Public)
- **Description**: Return the active Home "Why sa7sa7?" section ("ليه صحصح؟ — مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك") with badge, title, optional CTA, and the 8 numbered items (01–08). Every item includes number, title, optional description, icon, and image (full public storage URL when uploaded or null). Returns 404 if the home page or why_sa7sa7 section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Why sa7sa7 payload

```json
{
    "status": "success",
    "data": {
        "id": 6,
        "section_key": "why_sa7sa7",
        "badge": "ليه صحصح؟",
        "title": "مش مجرد برنامج مبيعات... دى طريقة أذكى لإدارة شغلك",
        "image": null,
        "cta": {
            "label": "اكتشف جميع المميزات",
            "url": "/features"
        },
        "items": [
            {
                "number": "01",
                "title": "كل عملياتك في مكان واحد",
                "description": null,
                "icon": "heroicon-o-squares-2x2",
                "image": "http://localhost/storage/page-sections/why-01.png"
            },
            {
                "number": "02",
                "title": "رؤية أوضح لأداء أعمالك",
                "description": null,
                "icon": "heroicon-o-eye",
                "image": null
            },
            {
                "number": "03",
                "title": "إدارة أسهل للمخزون",
                "description": null,
                "icon": "heroicon-o-archive-box",
                "image": null
            },
            {
                "number": "04",
                "title": "متابعة دقيقة للحسابات",
                "description": null,
                "icon": "heroicon-o-calculator",
                "image": null
            },
            {
                "number": "05",
                "title": "تحكم كامل في صلاحيات فريقك",
                "description": null,
                "icon": "heroicon-o-shield-check",
                "image": null
            },
            {
                "number": "06",
                "title": "دعم تعدد الفروع",
                "description": null,
                "icon": "heroicon-o-building-storefront",
                "image": null
            },
            {
                "number": "07",
                "title": "تقارير تساعدك على اتخاذ قرارات أفضل",
                "description": null,
                "icon": "heroicon-o-presentation-chart-line",
                "image": null
            },
            {
                "number": "08",
                "title": "تقليل العمليات اليدوية والأخطاء",
                "description": null,
                "icon": "heroicon-o-bolt",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Home why sa7sa7 section not found or inactive

```json
{
    "status": "error",
    "message": "Home why sa7sa7 section not found."
}
```

### `GET /api/home/tech-security` — بيانات قسم التقنية والأمان في الصفحة الرئيسية (Home Tech & Security Section)

- **Method**: `GET`
- **Path**: `/api/home/tech-security`
- **Auth Required**: No (Public)
- **Description**: Return the active Home Tech & Security section ("التقنية والأمان — أساس تقني تعتمد عليه") with badge, title, subtitle, visual_image (full public storage URL when uploaded or null), optional CTA, and the 6 ordered security/technology items including subtitle, icon, and image (full public storage URL when uploaded or null). Returns 404 if the home page or tech_security section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Home Tech & Security payload

```json
{
    "status": "success",
    "data": {
        "id": 7,
        "section_key": "tech_security",
        "badge": "التقنية والأمان",
        "title": "أساس تقني تعتمد عليه",
        "subtitle": "بياناتك على نظام سحابي، وكل مستخدم يشوف اللي يخصه بس.",
        "visual_image": "http://localhost/storage/page-sections/tech-security-visual.png",
        "image": "http://localhost/storage/page-sections/tech-security-visual.png",
        "cta": {
            "label": "اطلع على تفاصيل الأمان",
            "url": "/about"
        },
        "items": [
            {
                "title": "صلاحيات حسب الدور",
                "subtitle": "لكل مستخدم",
                "icon": "check",
                "image": "http://localhost/storage/page-sections/role-permissions.png"
            },
            {
                "title": "سجل مراقبة العمليات",
                "subtitle": "كل تعديل وإضافة",
                "icon": "check",
                "image": null
            },
            {
                "title": "تشفير وحفظ تلقائي",
                "subtitle": "للبيانات",
                "icon": "check",
                "image": null
            },
            {
                "title": "يعمل على كل الأجهزة",
                "subtitle": "كمبيوتر وتابلت وموبايل",
                "icon": "check",
                "image": null
            },
            {
                "title": "تنبيهات واتساب",
                "subtitle": "للتنبيهات المهمة",
                "icon": "check",
                "image": null
            },
            {
                "title": "متوافق مع الفاتورة الإلكترونية المصرية",
                "subtitle": null,
                "icon": "check",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Home tech & security section not found or inactive

```json
{
    "status": "error",
    "message": "Home tech & security section not found."
}
```

---

## 2. Pages & Sections (الصفحات والأقسام)

جلب بيانات أي صفحة (home, features, solutions, sectors, pricing, tutorials, about, contact) مع أقسامها النشطة.

### `GET /api/pages/{slug}` — جلب صفحة معينة مع أقسامها النشطة

- **Method**: `GET`
- **Path**: `/api/pages/{slug}`
- **Auth Required**: No (Public)
- **Description**: Fetch an active CMS page by slug (e.g. home, features, solutions, sectors, pricing, tutorials, about, contact) with active ordered sections.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `slug` | `path` | Yes | `string` | — | — | `home` |

**Request Body**: _None_

**Responses**

- **`200`** — Page found

```json
{
    "status": "success",
    "data": {
        "id": 1,
        "title": "الرئيسية",
        "slug": "home",
        "hero_image": null,
        "sections": [
            {
                "section_key": "why_sa7sa7",
                "title": "ليه صحصح؟"
            }
        ]
    }
}
```

- **`404`** — Page not found

```json
{
    "status": "error",
    "message": "Page not found."
}
```

---

## 3. Modules & Features (صفحة الوحدات والمميزات)

عرض وحدات النظام الـ 13 وتفاصيل كل وحدة والمميزات المرتبطة بها مع فلاتر البحث.

### `GET /api/modules` — قائمة وحدات نظام صحصح النشطة

- **Method**: `GET`
- **Path**: `/api/modules`
- **Auth Required**: No (Public)
- **Description**: List active ERP modules ordered by sort_order. Optionally filter featured modules.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `featured` | `query` | No | `boolean` | — | Filter featured modules (1 or true) | `1` |

**Request Body**: _None_

**Responses**

- **`200`** — Modules list

```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "code": "ACC",
            "name": "المحاسبة العامة",
            "slug": "accounting",
            "icon": "heroicon-o-calculator",
            "image": null,
            "connected_modules": [
                "SALES",
                "PUR",
                "INV"
            ],
            "is_featured": true,
            "sort_order": 1
        }
    ]
}
```

### `GET /api/modules/{slug}` — تفاصيل وحدة معينة مع المميزات والشروحات المرتبطة

- **Method**: `GET`
- **Path**: `/api/modules/{slug}`
- **Auth Required**: No (Public)
- **Description**: Fetch a single active module by slug along with its active features and tutorials.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `slug` | `path` | Yes | `string` | — | — | `accounting` |

**Request Body**: _None_

**Responses**

- **`200`** — Module details

```json
{
    "status": "success",
    "data": {
        "id": 1,
        "code": "ACC",
        "name": "المحاسبة العامة",
        "slug": "accounting",
        "features": [
            {
                "title": "القيود المحاسبية التلقائية",
                "slug": "auto-journal-entries"
            }
        ],
        "tutorials": [
            {
                "title": "إعداد شجرة الحسابات والأرصدة الافتتاحية في 10 دقائق",
                "slug": "setup-chart-of-accounts"
            }
        ]
    }
}
```

- **`404`** — Module not found

```json
{
    "status": "error",
    "message": "Module not found."
}
```

### `GET /api/features` — قائمة المميزات النشطة

- **Method**: `GET`
- **Path**: `/api/features`
- **Auth Required**: No (Public)
- **Description**: List active features ordered by sort_order. Supports optional module_slug and featured filters.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `module_slug` | `query` | No | `string` | — | Filter by module slug | `accounting` |
| `featured` | `query` | No | `boolean` | — | Filter featured features (1 or true) | `1` |

**Request Body**: _None_

**Responses**

- **`200`** — Features list

```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "module_id": 1,
            "title": "القيود المحاسبية التلقائية",
            "slug": "auto-journal-entries",
            "is_featured": true,
            "module": {
                "id": 1,
                "code": "ACC",
                "name": "المحاسبة العامة",
                "slug": "accounting"
            }
        }
    ]
}
```

---

## 4. Solutions Page (صفحة الحلول)

عرض حلول الأعمال ومسارات العمل (Workflow Steps) المرتبطة بوحدات النظام.

### `GET /api/solutions` — قائمة الحلول ومسارات العمل

- **Method**: `GET`
- **Path**: `/api/solutions`
- **Auth Required**: No (Public)
- **Description**: List active business solutions with workflow_steps ordered by sort_order.

**Request Body**: _None_

**Responses**

- **`200`** — Solutions list

```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "title": "أتمتة دورة المبيعات والتحصيل",
            "slug": "order-to-cash-automation",
            "workflow_steps": [
                {
                    "title": "تسجيل العميل وعرض السعر",
                    "module": "CRM",
                    "description": "متابعة فرصة البيع."
                }
            ]
        }
    ]
}
```

### `GET /api/solutions/hero` — بيانات قسم البداية في صفحة الحلول (Solutions Hero Section)

- **Method**: `GET`
- **Path**: `/api/solutions/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Solutions Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, and preview card (caption, footer_text, image). Returns 404 if the solutions page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Solutions Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 14,
        "page_slug": "solutions",
        "section_key": "hero",
        "badge": "حلول ذكية لمختلف الأنشطة التجارية",
        "title": "مهما كان نشاطك... صحصح فاهم شغلك",
        "highlighted_text": "صحصح فاهم شغلك",
        "description": "كل نشاط تجاري له تحدياته وطريقة إدارته، وصحصح بيقدم لك الحلول اللي تساعدك تدير تفاصيل شغلك، وتتابع عملياتك، وتتحكم في كل حاجة من مكان واحد.",
        "image": "http://localhost/storage/page-sections/solutions-hero.png",
        "primary_cta": {
            "label": "اكتشف الحل المناسب لنشاطك",
            "url": "#solutions-list"
        },
        "secondary_cta": {
            "label": "احجز عرضاً توضيحياً",
            "url": "/contact?type=demo_request"
        },
        "preview": {
            "caption": "لوحة تحكم صحصح",
            "footer_text": "المبيعات • المخزون • التقارير",
            "image": null
        }
    }
}
```

- **`404`** — Solutions hero not found or inactive

```json
{
    "status": "error",
    "message": "Solutions hero not found."
}
```

### `GET /api/solutions/by-activity` — بيانات قسم الحلول حسب النشاط (Solutions by Activity)

- **Method**: `GET`
- **Path**: `/api/solutions/by-activity`
- **Auth Required**: No (Public)
- **Description**: Return the active Solutions by Activity section ("حلول حسب نشاطك") with badge, title, subtitle, and the 8 ordered business activities including challenges, how_sa7sa7_helps, related_modules, preview_caption, and resolved image URLs (excluding logo fields). Returns 404 if the solutions page or by_activity section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Solutions by Activity payload

```json
{
    "status": "success",
    "data": {
        "id": 15,
        "page_slug": "solutions",
        "section_key": "by_activity",
        "badge": "حلول حسب نشاطك",
        "title": "حلول حسب نشاطك",
        "subtitle": "كل نشاط له طريقته. اختار نشاطك وشوف التحديات الشائعة فيه، والوحدات اللي بتساعدك تنظم شغلك.",
        "image": null,
        "activities": [
            {
                "key": "clothing-fashion",
                "slug": "clothing-fashion",
                "title": "محلات الملابس والأزياء",
                "short_description": "تنظيم بيع الملابس ومتابعة الأصناف عبر الفروع.",
                "challenges": [
                    "متابعة رصيد كل صنف",
                    "تشتت المبيعات بين الفروع",
                    "صعوبة معرفة المنتجات الأكثر مبيعاً"
                ],
                "how_sa7sa7_helps": [
                    "تنظيم المنتجات ضمن بيانات الأصناف",
                    "متابعة أرصدة المخزون وحركة الفروع",
                    "مراجعة تقارير المبيعات والمخزون"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع POS",
                    "المخزون",
                    "الفروع",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": "http://localhost/storage/page-sections/clothing-fashion.png"
            },
            {
                "key": "supermarket-grocery",
                "slug": "supermarket-grocery",
                "title": "السوبر ماركت والبقالة",
                "short_description": "إدارة البيع السريع والأصناف وحركة المخزون.",
                "challenges": [
                    "كثرة المنتجات وتعدد الأصناف",
                    "الحاجة لسرعة تسجيل البيع",
                    "متابعة نواقص المخزون والجرد"
                ],
                "how_sa7sa7_helps": [
                    "استخدام نقطة البيع والباركود في تسجيل البيع",
                    "متابعة أرصدة الأصناف وحركاتها",
                    "مراجعة تقارير المبيعات والمخزون"
                ],
                "related_modules": [
                    "نقطة البيع POS",
                    "المخزون",
                    "الحسابات والخزينة",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "restaurants-cafes",
                "slug": "restaurants-cafes",
                "title": "المطاعم والكافيهات",
                "short_description": "متابعة عمليات البيع والخزينة والمخزون من مكان واحد.",
                "challenges": [
                    "تعدد عمليات البيع وطرق السداد",
                    "متابعة الإيرادات والمصروفات",
                    "الحاجة لمراجعة أداء النشاط"
                ],
                "how_sa7sa7_helps": [
                    "تسجيل عمليات البيع عبر نقطة البيع",
                    "متابعة حركات الخزينة والمصروفات",
                    "استخدام تقارير المبيعات والأداء"
                ],
                "related_modules": [
                    "نقطة البيع POS",
                    "المبيعات",
                    "المخزون",
                    "الحسابات والخزينة",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "electronics-mobiles",
                "slug": "electronics-mobiles",
                "title": "الإلكترونيات والموبايلات",
                "short_description": "تنظيم مبيعات المنتجات ومتابعة المخزون والعملاء.",
                "challenges": [
                    "تعدد المنتجات والموديلات",
                    "متابعة الأرصدة المتاحة",
                    "تنظيم الفواتير وحسابات العملاء"
                ],
                "how_sa7sa7_helps": [
                    "إدارة الأصناف ضمن المخزون",
                    "تسجيل المبيعات والفواتير",
                    "متابعة بيانات العملاء وتقارير البيع"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع POS",
                    "المخزون",
                    "العملاء",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "pharmacies",
                "slug": "pharmacies",
                "title": "الصيدليات",
                "short_description": "إدارة عمليات البيع والأصناف والمخزون في منظومة واحدة.",
                "challenges": [
                    "تعدد الأصناف والمنتجات",
                    "متابعة أرصدة المخزون",
                    "تنظيم عمليات البيع ومراجعتها"
                ],
                "how_sa7sa7_helps": [
                    "تنظيم الأصناف في المخزون",
                    "تسجيل عمليات البيع",
                    "مراجعة تقارير المبيعات والأرصدة"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع POS",
                    "المخزون",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "distribution-trade",
                "slug": "distribution-trade",
                "title": "شركات التوزيع والتجارة",
                "short_description": "متابعة العملاء والمبيعات والمخزون والفروع والحسابات.",
                "challenges": [
                    "تعدد العملاء والعمليات",
                    "تتبع المخزون بين المواقع",
                    "متابعة الفروع والحسابات"
                ],
                "how_sa7sa7_helps": [
                    "إدارة ملفات العملاء والموردين",
                    "متابعة المخزون والفروع",
                    "مراجعة التقارير والحركات المالية"
                ],
                "related_modules": [
                    "المبيعات",
                    "المشتريات",
                    "العملاء والموردين",
                    "المخزون",
                    "الفروع",
                    "الحسابات",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "household-items",
                "slug": "household-items",
                "title": "الأدوات المنزلية",
                "short_description": "تنظيم الأصناف والمبيعات وحركة المخزون بين الفروع.",
                "challenges": [
                    "تعدد الأصناف والكميات",
                    "متابعة البيع والمخزون",
                    "حركة المنتجات بين الفروع"
                ],
                "how_sa7sa7_helps": [
                    "تنظيم الأصناف ومتابعة الأرصدة",
                    "تسجيل البيع عبر المبيعات أو POS",
                    "متابعة التحويلات والتقارير"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع POS",
                    "المخزون",
                    "الفروع",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            },
            {
                "key": "multi-branch-activities",
                "slug": "multi-branch-activities",
                "title": "أنشطة متعددة الفروع",
                "short_description": "متابعة الفروع والمخازن والمستخدمين من وحدات النظام.",
                "challenges": [
                    "صعوبة متابعة كل فرع",
                    "تشتت بيانات العمليات",
                    "اختلاف صلاحيات الموظفين"
                ],
                "how_sa7sa7_helps": [
                    "متابعة الفروع من إدارة مركزية",
                    "حركة مخزون وتحويلات بين الفروع",
                    "تنظيم صلاحيات المستخدمين ومراجعة التقارير"
                ],
                "related_modules": [
                    "الفروع",
                    "المخزون",
                    "المستخدمون والصلاحيات",
                    "التقارير"
                ],
                "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Solutions by activity not found or inactive

```json
{
    "status": "error",
    "message": "Solutions by activity not found."
}
```

### `GET /api/solutions/by-activity/{activityKey}` — جلب تفاصيل حل نشاط واحد من قسم الحلول حسب النشاط (Single Solution Activity)

- **Method**: `GET`
- **Path**: `/api/solutions/by-activity/{activityKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single business activity solution by activityKey (clothing-fashion, supermarket-grocery, restaurants-cafes, electronics-mobiles, pharmacies, distribution-trade, household-items, multi-branch-activities) including challenges, how_sa7sa7_helps, related_modules, preview_caption, and resolved image URL (excluding logo fields). Returns 404 if by_activity is inactive or activityKey does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `activityKey` | `path` | Yes | `string` | enum: `clothing-fashion`, `supermarket-grocery`, `restaurants-cafes`, `electronics-mobiles`, `pharmacies`, `distribution-trade`, `household-items`, `multi-branch-activities` | Activity key / slug | `clothing-fashion` |

**Request Body**: _None_

**Responses**

- **`200`** — Single solution activity payload

```json
{
    "status": "success",
    "data": {
        "key": "clothing-fashion",
        "slug": "clothing-fashion",
        "title": "محلات الملابس والأزياء",
        "short_description": "تنظيم بيع الملابس ومتابعة الأصناف عبر الفروع.",
        "challenges": [
            "متابعة رصيد كل صنف",
            "تشتت المبيعات بين الفروع",
            "صعوبة معرفة المنتجات الأكثر مبيعاً"
        ],
        "how_sa7sa7_helps": [
            "تنظيم المنتجات ضمن بيانات الأصناف",
            "متابعة أرصدة المخزون وحركة الفروع",
            "مراجعة تقارير المبيعات والمخزون"
        ],
        "related_modules": [
            "المبيعات",
            "نقطة البيع POS",
            "المخزون",
            "الفروع",
            "التقارير"
        ],
        "preview_caption": "لقطة من واجهة صحصح لإحدى الوحدات المرتبطة بالنشاط.",
        "image": "http://localhost/storage/page-sections/clothing-fashion.png"
    }
}
```

- **`404`** — Solutions by activity section or activity not found

```json
{
    "status": "error",
    "message": "Solution activity not found."
}
```

### `GET /api/solutions/cta` — بيانات قسم دعوة الإجراء في صفحة الحلول (Solutions CTA Section)

- **Method**: `GET`
- **Path**: `/api/solutions/cta`
- **Auth Required**: No (Public)
- **Description**: Return the active Solutions CTA section ("جاهز تنقل إدارة شغلك لمستوى جديد؟") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the solutions page or cta section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Solutions CTA payload

```json
{
    "status": "success",
    "data": {
        "id": 16,
        "page_slug": "solutions",
        "section_key": "cta",
        "title": "جاهز تنقل إدارة شغلك لمستوى جديد؟",
        "description": "ابدأ مع صحصح واكتشف إزاي منظومة واحدة تقدر تساعدك تتحكم في تفاصيل نشاطك.",
        "primary_cta": {
            "label": "جرّب صحصح",
            "url": "/register"
        },
        "secondary_cta": {
            "label": "احجز عرضاً توضيحياً",
            "url": "/contact?type=demo_request"
        },
        "image": "http://localhost/storage/page-sections/solutions-cta.png"
    }
}
```

- **`404`** — Solutions CTA not found or inactive

```json
{
    "status": "error",
    "message": "Solutions CTA not found."
}
```

---

## 5. Sectors Page (صفحة القطاعات)

عرض القطاعات المخدومة (التجزئة، الجملة، المطاعم، المقاولات، التصنيع) وأبرز مميزات كل قطاع.

### `GET /api/sectors` — قائمة القطاعات المخدومة

- **Method**: `GET`
- **Path**: `/api/sectors`
- **Auth Required**: No (Public)
- **Description**: List active business sectors ordered by sort_order.

**Request Body**: _None_

**Responses**

- **`200`** — Sectors list

```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "name": "تجارة التجزئة والسوبر ماركت",
            "slug": "retail-supermarkets",
            "highlights": [
                "كاشير سريع بالباركود",
                "تتبع تواريخ الصلاحية"
            ]
        }
    ]
}
```

---

## 6. Pricing Page (صفحة الأسعار والباقات)

عرض باقات الاشتراك الشهرية والسنوية ومميزات كل باقة.

### `GET /api/pricing-plans` — قائمة باقات الأسعار النشطة

- **Method**: `GET`
- **Path**: `/api/pricing-plans`
- **Auth Required**: No (Public)
- **Description**: List active pricing plans ordered by sort_order.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing plans list

```json
{
    "status": "success",
    "data": [
        {
            "id": 2,
            "name": "باقة النمو",
            "slug": "growth",
            "badge": "الأكثر طلباً",
            "monthly_price": "3490.00",
            "yearly_price": "34900.00",
            "currency": "EGP",
            "features_list": [
                "حتى 15 مستخدماً",
                "حتى 5 فروع ومستودعات غير محدودة"
            ],
            "is_featured": true
        }
    ]
}
```

---

## 7. Tutorials Page (صفحة مركز الشروحات)

عرض الفيديوهات والمقالات والأدلة الإرشادية مع فلاتر حسب الوحدة والنوع.

### `GET /api/tutorials` — قائمة الشروحات والأدلة التعليمية

- **Method**: `GET`
- **Path**: `/api/tutorials`
- **Auth Required**: No (Public)
- **Description**: List active tutorials ordered by sort_order. Supports optional module_slug, type, and featured filters.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `module_slug` | `query` | No | `string` | — | Filter by module slug | `accounting` |
| `type` | `query` | No | `string` | enum: `video`, `article`, `guide` | Filter by content type | `video` |
| `featured` | `query` | No | `boolean` | — | Filter featured tutorials (1 or true) | `1` |

**Request Body**: _None_

**Responses**

- **`200`** — Tutorials list

```json
{
    "status": "success",
    "data": [
        {
            "id": 2,
            "title": "شرح عملي لتشغيل شاشة الكاشير وإغلاق الوردية",
            "slug": "pos-shift-closing-video",
            "type": "video",
            "duration": "06:30",
            "thumbnail": null
        }
    ]
}
```

---

## 8. Contact Page (صفحة تواصل معنا)

استقبال رسائل التواصل وطلبات العروض التوضيحية والباقات المخصصة.

### `POST /api/contact-messages` — إرسال رسالة تواصل أو طلب عرض توضيحي أو باقة مخصصة

- **Method**: `POST`
- **Path**: `/api/contact-messages`
- **Auth Required**: No (Public)
- **Description**: Rate-limited (10 requests/min). Requires full_name, message, and either email or phone.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `full_name` | `string` | Yes | — | — | `أحمد محمد` |
| `email` | `string (email) | null` | No | — | — | `ahmed@example.com` |
| `phone` | `string | null` | No | — | — | `01012345678` |
| `company_name` | `string | null` | No | — | — | `شركة النجاح` |
| `sector_name` | `string | null` | No | — | — | `تجارة التجزئة` |
| `request_type` | `string` | No | enum: `contact`, `demo_request`, `custom_plan` | — | `demo_request` |
| `message` | `string` | Yes | — | — | `نرغب في تجربة النظام لـ 3 فروع.` |

```json
{
    "full_name": "أحمد محمد",
    "email": "ahmed@example.com",
    "phone": "01012345678",
    "company_name": "شركة النجاح",
    "sector_name": "تجارة التجزئة",
    "request_type": "demo_request",
    "message": "نرغب في تجربة النظام لـ 3 فروع."
}
```

**Responses**

- **`201`** — Contact message saved with status=new

```json
{
    "status": "success",
    "message": "تم استلام رسالتك بنجاح، سيتواصل معك فريقنا قريباً.",
    "data": {
        "id": 1,
        "full_name": "أحمد محمد",
        "email": "ahmed@example.com",
        "phone": "01012345678",
        "request_type": "demo_request",
        "status": "new"
    }
}
```

- **`422`** — Validation error

- **`429`** — Rate limit exceeded (10/min)

---

## 9. Global Settings (الإعدادات العامة)

إعدادات المنصة المجمعة (عام، بيانات التواصل، الروابط الاجتماعية، SEO، الهوية البصرية).

### `GET /api/settings` — إعدادات الموقع العامة مجمعة حسب المجموعة

- **Method**: `GET`
- **Path**: `/api/settings`
- **Auth Required**: No (Public)
- **Description**: Return site settings grouped by group (general, contact, social, seo, branding) with image/boolean/json casting.

**Request Body**: _None_

**Responses**

- **`200`** — Grouped settings

```json
{
    "status": "success",
    "data": {
        "general": {
            "site_name": "صحصح ERP",
            "default_currency": "EGP"
        },
        "contact": {
            "contact_email": "info@sa7sa7.com",
            "contact_phone": "+20 100 000 0000"
        },
        "social": {
            "social_linkedin": "https://linkedin.com/company/sa7sa7"
        },
        "seo": {
            "seo_default_title": "صحصح ERP | نظام إدارة موارد الشركات السحابي"
        }
    }
}
```

---

## 10. Auth & Email OTP (التسجيل والدخول)

التسجيل، تأكيد البريد الإلكتروني عبر رمز OTP، إعادة الإرسال، تسجيل الدخول، وجلب بيانات المستخدم (Sanctum Bearer).

### `POST /api/auth/register` — تسجيل مستخدم جديد وإرسال رمز تحقق OTP عبر البريد الإلكتروني

- **Method**: `POST`
- **Path**: `/api/auth/register`
- **Auth Required**: No (Public)
- **Description**: Register a new unverified user and send a 6-digit OTP to their email (expires in 10 minutes). In non-production with APP_DEBUG=true, otp_debug is returned.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `name` | `string` | Yes | — | — | `أحمد علي` |
| `email` | `string (email)` | Yes | — | — | `ahmed.erp@gmail.com` |
| `phone` | `string | null` | No | — | — | `01012345678` |
| `password` | `string (password)` | Yes | minLength: 8 | — | `SecretPass123!` |

```json
{
    "name": "أحمد علي",
    "email": "ahmed.erp@gmail.com",
    "phone": "01012345678",
    "password": "SecretPass123!"
}
```

**Responses**

- **`201`** — User created and OTP sent to email

```json
{
    "status": "success",
    "message": "تم إنشاء الحساب وإرسال رمز التحقق إلى بريدك الإلكتروني.",
    "data": {
        "user": {
            "id": 2,
            "name": "أحمد علي",
            "email": "ahmed.erp@gmail.com",
            "phone": "01012345678",
            "email_verified_at": null,
            "created_at": "2026-11-28T13:30:00+00:00"
        },
        "otp_expires_in_minutes": 10,
        "otp_debug": "482910"
    }
}
```

- **`422`** — Validation error (e.g., duplicate email)

```json
{
    "message": "The email has already been taken.",
    "errors": {
        "email": [
            "The email has already been taken."
        ]
    }
}
```

### `POST /api/auth/verify-otp` — تفعيل الحساب عبر رمز التحقق OTP وإصدار توكن Sanctum

- **Method**: `POST`
- **Path**: `/api/auth/verify-otp`
- **Auth Required**: No (Public)
- **Description**: Verify the 6-digit email OTP, set email_verified_at, clear OTP fields, and return a Bearer token.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `email` | `string (email)` | Yes | — | — | `ahmed.erp@gmail.com` |
| `otp` | `string` | Yes | pattern: `^\d{6}$` | — | `482910` |

```json
{
    "email": "ahmed.erp@gmail.com",
    "otp": "482910"
}
```

**Responses**

- **`200`** — Account verified and Bearer token issued

```json
{
    "status": "success",
    "message": "تم تفعيل الحساب بنجاح.",
    "data": {
        "token": "1|sanctum_plain_text_token_example",
        "token_type": "Bearer",
        "user": {
            "id": 2,
            "name": "أحمد علي",
            "email": "ahmed.erp@gmail.com",
            "phone": "01012345678",
            "email_verified_at": "2026-11-28T13:32:00+00:00",
            "created_at": "2026-11-28T13:30:00+00:00"
        }
    }
}
```

- **`422`** — Invalid or expired OTP

```json
{
    "status": "error",
    "code": "INVALID_OTP",
    "message": "رمز التحقق غير صحيح."
}
```

### `POST /api/auth/resend-otp` — إعادة إرسال رمز التحقق إلى البريد الإلكتروني

- **Method**: `POST`
- **Path**: `/api/auth/resend-otp`
- **Auth Required**: No (Public)
- **Description**: Rate-limited (5 requests/min). Generates a new 6-digit OTP for unverified users.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `email` | `string (email)` | Yes | — | — | `ahmed.erp@gmail.com` |

```json
{
    "email": "ahmed.erp@gmail.com"
}
```

**Responses**

- **`200`** — Fresh OTP sent

```json
{
    "status": "success",
    "message": "تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.",
    "data": {
        "otp_expires_in_minutes": 10,
        "otp_debug": "917304"
    }
}
```

- **`404`** — User not found

```json
{
    "status": "error",
    "code": "USER_NOT_FOUND",
    "message": "لم يتم العثور على مستخدم بهذا البريد الإلكتروني."
}
```

- **`422`** — User already verified or validation error

```json
{
    "status": "error",
    "code": "ALREADY_VERIFIED",
    "message": "الحساب مفعل بالفعل."
}
```

- **`429`** — Too many OTP resend attempts (5/min limit)

### `POST /api/auth/login` — تسجيل الدخول بالبريد الإلكتروني وكلمة المرور

- **Method**: `POST`
- **Path**: `/api/auth/login`
- **Auth Required**: No (Public)
- **Description**: Authenticate a verified user and return a Sanctum Bearer token. Returns 403 OTP_NOT_VERIFIED if email is not verified yet.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `email` | `string (email)` | Yes | — | — | `ahmed.erp@gmail.com` |
| `password` | `string (password)` | Yes | — | — | `SecretPass123!` |

```json
{
    "email": "ahmed.erp@gmail.com",
    "password": "SecretPass123!"
}
```

**Responses**

- **`200`** — Authenticated successfully

```json
{
    "status": "success",
    "message": "تم تسجيل الدخول بنجاح.",
    "data": {
        "token": "2|sanctum_plain_text_token_example",
        "token_type": "Bearer",
        "user": {
            "id": 2,
            "name": "أحمد علي",
            "email": "ahmed.erp@gmail.com",
            "phone": "01012345678",
            "email_verified_at": "2026-11-28T13:32:00+00:00",
            "created_at": "2026-11-28T13:30:00+00:00"
        }
    }
}
```

- **`401`** — Invalid credentials

```json
{
    "status": "error",
    "code": "INVALID_CREDENTIALS",
    "message": "بيانات الدخول غير صحيحة."
}
```

- **`403`** — Email OTP not verified yet

```json
{
    "status": "error",
    "code": "OTP_NOT_VERIFIED",
    "message": "يرجى تأكيد البريد الإلكتروني باستخدام رمز التحقق أولاً."
}
```

- **`422`** — Validation error

### `POST /api/auth/logout` — تسجيل الخروج وإلغاء التوكن الحالي

- **Method**: `POST`
- **Path**: `/api/auth/logout`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Revoke the current Sanctum Bearer token.

**Request Body**: _None_

**Responses**

- **`200`** — Logged out

```json
{
    "status": "success",
    "message": "تم تسجيل الخروج بنجاح."
}
```

- **`401`** — Unauthenticated

### `GET /api/auth/me` — بيانات المستخدم الحالي

- **Method**: `GET`
- **Path**: `/api/auth/me`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Return the authenticated user profile via Sanctum Bearer token.

**Request Body**: _None_

**Responses**

- **`200`** — Authenticated user data

```json
{
    "status": "success",
    "data": {
        "user": {
            "id": 2,
            "name": "أحمد علي",
            "email": "ahmed.erp@gmail.com",
            "phone": "01012345678",
            "email_verified_at": "2026-11-28T13:32:00+00:00",
            "created_at": "2026-11-28T13:30:00+00:00"
        }
    }
}
```

- **`401`** — Unauthenticated

---

## Advantages

واجهات قسم المميزات (Advantages) — البداية (Hero) والخصائص والمكونات التفصيلية.

### `GET /api/advantages/hero` — بيانات قسم البداية في صفحة المميزات (Advantages Hero Section)

- **Method**: `GET`
- **Path**: `/api/advantages/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Advantages Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, preview card (caption, footer_text, floating_badges, image), and ticker_items. Returns 404 if the advantages page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Advantages Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 10,
        "page_slug": "advantages",
        "section_key": "hero",
        "badge": "١٢ وحدة متكاملة",
        "title": "كل إمكانيات شغلك... فى منظومة واحدة",
        "highlighted_text": "فى منظومة واحدة",
        "description": "اكتشف قوة صحصح في إدارة المبيعات والمخزون والحسابات والعملاء والموظفين، من خلال منظومة ذكية مترابطة تمنحك تحكماً كاملاً في كل تفاصيل أعمالك.",
        "image": "http://localhost/storage/page-sections/advantages-hero.png",
        "primary_cta": {
            "label": "استكشف المميزات",
            "url": "/features"
        },
        "secondary_cta": {
            "label": "احجز عرض توضيحي",
            "url": "/contact?type=demo_request"
        },
        "preview": {
            "caption": "لوحة تحكم صحصح",
            "footer_text": "المبيعات • المخزون • التقارير",
            "floating_badges": [
                "المبيعات",
                "المخزون",
                "الخزينة"
            ],
            "image": null
        },
        "ticker_items": [
            "المستخدمون والصلاحيات",
            "إدارة المبيعات",
            "نقطة البيع POS",
            "CRM العملاء والموردين",
            "إدارة المخزون",
            "إدارة المشتريات",
            "إدارة الموردين",
            "الحسابات والخزينة",
            "المحاسبة",
            "التقارير والتحليلات"
        ]
    }
}
```

- **`404`** — Advantages hero not found or inactive

```json
{
    "status": "error",
    "message": "Advantages hero not found."
}
```

### `GET /api/advantages/units` — مستكشف وحدات صحصح الـ 12 مع الفلترة حسب التصنيف (Advantages Units Explorer)

- **Method**: `GET`
- **Path**: `/api/advantages/units`
- **Auth Required**: No (Public)
- **Description**: Return the active Advantages Units Explorer section ("وحدات صحصح") with section metadata, category filter tabs and counts, and the 12 ordered ERP units (filterable via ?category=all|sales-customers|inventory-purchasing|finance-reports|admin-control). Every unit explicitly includes image (full public storage URL when uploaded or null). Returns 404 if the section is inactive/missing or the requested category does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `category` | `query` | No | `string` | enum: `all`, `sales-customers`, `inventory-purchasing`, `finance-reports`, `admin-control` | Filter units by category key (defaults to all) | `sales-customers` |

**Request Body**: _None_

**Responses**

- **`200`** — Advantages Units Explorer payload

```json
{
    "status": "success",
    "data": {
        "id": 11,
        "page_slug": "advantages",
        "section_key": "units_explorer",
        "badge": "وحدات صحصح",
        "title": "وحدات صحصح",
        "subtitle": "صحصح بتجمع عمليات شركتك كلها في مكان واحد. اختار قسم أو وحدة وشوف إمكانياتها وشاشتها من جوه النظام.",
        "active_category": "all",
        "categories": [
            {
                "key": "all",
                "label": "الكل",
                "count": 12
            },
            {
                "key": "sales-customers",
                "label": "المبيعات والعملاء",
                "count": 3
            },
            {
                "key": "inventory-purchasing",
                "label": "المخزون والمشتريات",
                "count": 3
            },
            {
                "key": "finance-reports",
                "label": "المالية والتقارير",
                "count": 3
            },
            {
                "key": "admin-control",
                "label": "الإدارة والتحكم",
                "count": 3
            }
        ],
        "total_units": 12,
        "units": [
            {
                "key": "sales-management",
                "index": "01/12",
                "title": "إدارة المبيعات",
                "short_description": "من عرض السعر للفاتورة والتحصيل في دورة واحدة مرتبطة بالمخزون والخزينة.",
                "cta_label": "اكتشف التفاصيل",
                "bullets": [
                    "عروض أسعار وأوامر بيع",
                    "فواتير بيع وتحصيل",
                    "سداد نقدي أو بنكي أو آجل",
                    "ربط الفواتير بحساب العميل"
                ],
                "summary_badge": "دورة بيع منظمة ومستحقات عملاء واضحة.",
                "category_key": "sales-customers",
                "category_label": "المبيعات والعملاء",
                "image": "http://localhost/storage/page-sections/sales-management.png"
            },
            {
                "key": "pos",
                "index": "02/12",
                "title": "نقطة البيع POS",
                "short_description": "شاشة كاشير سريعة بتدعم الباركود والورديات.",
                "cta_label": "اكتشف التفاصيل",
                "bullets": [],
                "summary_badge": null,
                "category_key": "sales-customers",
                "category_label": "المبيعات والعملاء",
                "image": null
            },
            {
                "key": "customers-crm",
                "index": "03/12",
                "title": "العملاء وCRM",
                "short_description": "ملف موحد يجمع بيانات العميل وسجل تواصله ومعاملاته التجارية.",
                "cta_label": "اكتشف التفاصيل",
                "bullets": [],
                "summary_badge": null,
                "category_key": "sales-customers",
                "category_label": "المبيعات والعملاء",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Advantages units explorer or category not found

```json
{
    "status": "error",
    "message": "Advantages units explorer not found."
}
```

### `GET /api/advantages/units/{unitKey}` — جلب تفاصيل وحدة واحدة من مستكشف وحدات صحصح (Single Advantages Unit)

- **Method**: `GET`
- **Path**: `/api/advantages/units/{unitKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single unit from the Advantages Units Explorer section by unitKey including its resolved image URL, index, short_description, bullets, summary_badge, and category metadata. Returns 404 if units_explorer is inactive or unitKey does not exist.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `unitKey` | `path` | Yes | `string` | enum: `sales-management`, `pos`, `customers-crm`, `inventory-management`, `purchasing-management`, `suppliers-management`, `accounts-treasury`, `accounting`, `reports-analytics`, `branches-warehouses`, `hr`, `users-permissions` | Advantages unit key | `sales-management` |

**Request Body**: _None_

**Responses**

- **`200`** — Single Advantages unit payload

```json
{
    "status": "success",
    "data": {
        "key": "sales-management",
        "index": "01/12",
        "title": "إدارة المبيعات",
        "short_description": "من عرض السعر للفاتورة والتحصيل في دورة واحدة مرتبطة بالمخزون والخزينة.",
        "cta_label": "اكتشف التفاصيل",
        "bullets": [
            "عروض أسعار وأوامر بيع",
            "فواتير بيع وتحصيل",
            "سداد نقدي أو بنكي أو آجل",
            "ربط الفواتير بحساب العميل"
        ],
        "summary_badge": "دورة بيع منظمة ومستحقات عملاء واضحة.",
        "category_key": "sales-customers",
        "category_label": "المبيعات والعملاء",
        "image": "http://localhost/storage/page-sections/sales-management.png"
    }
}
```

- **`404`** — Advantages units explorer or unit not found

```json
{
    "status": "error",
    "message": "Advantages unit not found."
}
```

### `GET /api/advantages/units-linkage` — بيانات قسم ترابط الوحدات في صفحة المميزات (Advantages Units Linkage)

- **Method**: `GET`
- **Path**: `/api/advantages/units-linkage`
- **Auth Required**: No (Public)
- **Description**: Return the active Advantages Units Linkage section ("ترابط الوحدات") with badge, title, default_step_number ("02"), section image (full public storage URL or null), and the 5 connected steps (01–05) including step "02" ("مخزون") and per-step image URLs. Returns 404 if the advantages page or units_linkage section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Advantages Units Linkage payload

```json
{
    "status": "success",
    "data": {
        "id": 12,
        "page_slug": "advantages",
        "section_key": "units_linkage",
        "badge": "ترابط الوحدات",
        "title": "العملية الواحدة بتتسجل مرة، وأثرها بيظهر في باقي الوحدات. دوس على أي خطوة.",
        "default_step_number": "02",
        "image": "http://localhost/storage/page-sections/units-linkage.png",
        "steps": [
            {
                "step_number": "01",
                "title": "بيع",
                "description": "تسجيل الفاتورة وإتمام عملية البيع.",
                "image": null
            },
            {
                "step_number": "02",
                "title": "مخزون",
                "description": "تحديث رصيد الأصناف بعد إتمام البيع.",
                "image": "http://localhost/storage/page-sections/linkage-step-02.png"
            },
            {
                "step_number": "03",
                "title": "خزينة",
                "description": "إثبات حركة النقدية والتحصيل في الخزينة.",
                "image": null
            },
            {
                "step_number": "04",
                "title": "عميل",
                "description": "تحديث سجل العميل والمديونيات تلقائياً.",
                "image": null
            },
            {
                "step_number": "05",
                "title": "تقارير",
                "description": "تحديث المؤشرات والتقارير اللحظية للنظام.",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Advantages units linkage not found or inactive

```json
{
    "status": "error",
    "message": "Advantages units linkage not found."
}
```

### `GET /api/advantages/general-features` — بيانات قسم المميزات العامة في صفحة المميزات (Advantages General Features)

- **Method**: `GET`
- **Path**: `/api/advantages/general-features`
- **Auth Required**: No (Public)
- **Description**: Return the active Advantages General Features section ("مميزات عامة — إمكانات مشتركة بين كل الوحدات") with badge, subtitle, card_title, card_description, section image (full public storage URL or null), and the 4 shared capabilities items with resolved image URLs. Returns 404 if the advantages page or general_features section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Advantages General Features payload

```json
{
    "status": "success",
    "data": {
        "id": 13,
        "page_slug": "advantages",
        "section_key": "general_features",
        "badge": "مميزات عامة",
        "subtitle": "إمكانات مشتركة في النظام كله، مش مرتبطة بوحدة واحدة.",
        "card_title": "إمكانات مشتركة بين كل الوحدات",
        "card_description": "تختلف التفاصيل المتاحة حسب الإعداد والوحدات المفعلة لحسابك.",
        "image": "http://localhost/storage/page-sections/general-features.png",
        "items": [
            {
                "title": "نظام سحابي",
                "description": null,
                "image": "http://localhost/storage/page-sections/cloud-feature.png"
            },
            {
                "title": "واجهة متوافقة مع الكمبيوتر والموبايل",
                "description": null,
                "image": null
            },
            {
                "title": "تنبيهات واتساب",
                "description": null,
                "image": null
            },
            {
                "title": "الفاتورة الإلكترونية ضمن وحدة المبيعات",
                "description": null,
                "image": null
            }
        ]
    }
}
```

- **`404`** — Advantages general features not found or inactive

```json
{
    "status": "error",
    "message": "Advantages general features not found."
}
```

---

## Sectors

واجهات قسم القطاعات (Sectors) — البداية (Hero) وتفاصيل القطاعات.

### `GET /api/sectors/hero` — بيانات قسم البداية في صفحة القطاعات (Sectors Hero Section)

- **Method**: `GET`
- **Path**: `/api/sectors/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Sectors Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, and preview image. Returns 404 if the sectors page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Sectors Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 17,
        "page_slug": "sectors",
        "section_key": "hero",
        "badge": "حلول متكاملة لمختلف القطاعات",
        "title": "من تجارة التجزئة للخدمات... صحصح معاك في كل خطوة",
        "highlighted_text": "صحصح معاك في كل خطوة",
        "description": "مهما كان مجال شغلك، صحصح بيوفر لك منظومة ذكية تساعدك تنظم عملياتك، وتتابع أداء نشاطك، وتدير تفاصيل شغلك من مكان واحد.",
        "image": "http://localhost/storage/page-sections/sectors-hero.png",
        "primary_cta": {
            "label": "اكتشف القطاعات",
            "url": "#sectors-list"
        },
        "secondary_cta": {
            "label": "احجز عرضاً توضيحياً",
            "url": "/contact?type=demo_request"
        },
        "preview": {
            "image": null
        }
    }
}
```

- **`404`** — Sectors hero not found or inactive

```json
{
    "status": "error",
    "message": "Sectors hero not found."
}
```

### `GET /api/sectors/served` — بيانات قسم القطاعات التي نخدمها (Sectors Served Grid)

- **Method**: `GET`
- **Path**: `/api/sectors/served`
- **Auth Required**: No (Public)
- **Description**: Return the active Sectors Served section ("القطاعات التي نخدمها") including badge, title, subtitle, section image, and all 10 served sector cards with resolved image URLs (full public storage URL when uploaded or null). Returns 404 if the sectors page or served_sectors section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Sectors served grid payload

```json
{
    "status": "success",
    "data": {
        "id": 18,
        "page_slug": "sectors",
        "section_key": "served_sectors",
        "badge": "القطاعات التي نخدمها",
        "title": "القطاعات التي نخدمها",
        "subtitle": "كل قطاع له طبيعة مختلفة. لكن الإدارة الناجحة محتاجة رؤية واضحة وتحكم في كل التفاصيل. صحصح بيساعدك تدير نشاطك من خلال أدوات متكاملة.",
        "image": null,
        "sectors": [
            {
                "key": "clothing-fashion",
                "slug": "clothing-fashion",
                "title": "الملابس والأزياء",
                "short_description": "مبيعات المنتجات ومتابعة المخزون عبر الفروع.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/clothing-fashion",
                "image": "http://localhost/storage/page-sections/clothing-fashion.png"
            },
            {
                "key": "supermarket-food-retail",
                "slug": "supermarket-food-retail",
                "title": "السوبر ماركت والتجزئة الغذائية",
                "short_description": "نقطة بيع سريعة ومتابعة للأصناف والأرصدة.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/supermarket-food-retail",
                "image": null
            },
            {
                "key": "restaurants-cafes",
                "slug": "restaurants-cafes",
                "title": "المطاعم والكافيهات",
                "short_description": "البيع والخزينة وتقارير الأداء.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/restaurants-cafes",
                "image": null
            },
            {
                "key": "electronics-tech",
                "slug": "electronics-tech",
                "title": "الإلكترونيات والتكنولوجيا",
                "short_description": "أصناف وفواتير وحسابات العملاء.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/electronics-tech",
                "image": null
            },
            {
                "key": "trade-distribution",
                "slug": "trade-distribution",
                "title": "التجارة والتوزيع",
                "short_description": "عملاء ومخزون وفروع وحسابات.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/trade-distribution",
                "image": null
            },
            {
                "key": "home-appliances-furnishings",
                "slug": "home-appliances-furnishings",
                "title": "الأدوات المنزلية والمفروشات",
                "short_description": "أصناف ومبيعات وحركة مخزون.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/home-appliances-furnishings",
                "image": null
            },
            {
                "key": "pharmacies-medical",
                "slug": "pharmacies-medical",
                "title": "الصيدليات والمستلزمات الطبية",
                "short_description": "الأصناف والبيع ومتابعة المخزون.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/pharmacies-medical",
                "image": null
            },
            {
                "key": "beauty-personal-care",
                "slug": "beauty-personal-care",
                "title": "التجميل والعناية الشخصية",
                "short_description": "منتجات ومبيعات ومخزون.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/beauty-personal-care",
                "image": null
            },
            {
                "key": "auto-parts",
                "slug": "auto-parts",
                "title": "قطع غيار السيارات",
                "short_description": "أصناف ومخزون وعمليات بيع.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/auto-parts",
                "image": null
            },
            {
                "key": "multi-branch-companies",
                "slug": "multi-branch-companies",
                "title": "الشركات والأنشطة متعددة الفروع",
                "short_description": "إدارة مركزية وصلاحيات وحركة مخزون.",
                "cta_label": "اكتشف التفاصيل",
                "cta_url": "/sectors/multi-branch-companies",
                "image": null
            }
        ]
    }
}
```

- **`404`** — Sectors served section not found or inactive

```json
{
    "status": "error",
    "message": "Sectors served section not found."
}
```

### `GET /api/sectors/served/{sectorKey}` — تفاصيل قطاع واحد من قسم القطاعات التي نخدمها (Single Served Sector)

- **Method**: `GET`
- **Path**: `/api/sectors/served/{sectorKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single served sector card matching {sectorKey} (key or slug) with resolved image URL (full public storage URL when uploaded or null). Returns 404 when the sectors page, served_sectors section, or matching sector key is missing or inactive.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `sectorKey` | `path` | Yes | `string` | — | Sector key or slug (e.g. clothing-fashion, supermarket-food-retail, restaurants-cafes, electronics-tech, trade-distribution, home-appliances-furnishings, pharmacies-medical, beauty-personal-care, auto-parts, multi-branch-companies) | — |

**Request Body**: _None_

**Responses**

- **`200`** — Single served sector payload

```json
{
    "status": "success",
    "data": {
        "key": "clothing-fashion",
        "slug": "clothing-fashion",
        "title": "الملابس والأزياء",
        "short_description": "مبيعات المنتجات ومتابعة المخزون عبر الفروع.",
        "cta_label": "اكتشف التفاصيل",
        "cta_url": "/sectors/clothing-fashion",
        "image": "http://localhost/storage/page-sections/clothing-fashion.png"
    }
}
```

- **`404`** — Served sector not found or inactive

```json
{
    "status": "error",
    "message": "Sector item not found."
}
```

### `GET /api/sectors/details` — بيانات قسم تفاصيل القطاع (Sectors Details Section)

- **Method**: `GET`
- **Path**: `/api/sectors/details`
- **Auth Required**: No (Public)
- **Description**: Return the active Sectors Details section ("تفاصيل القطاع") including badge, title, subtitle, cta, section image, and all 10 sectors with beneficiaries, common_challenges, related_modules, modules_note, and resolved image URLs (full public storage URL when uploaded or null). Returns 404 if the sectors page or sector_details section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Sectors details payload

```json
{
    "status": "success",
    "data": {
        "id": 19,
        "page_slug": "sectors",
        "section_key": "sector_details",
        "badge": "تفاصيل القطاع",
        "title": "تفاصيل القطاع",
        "subtitle": "اختار قطاعك وشوف التحديات الشائعة والوحدات المرتبطة به. تفاصيل التهيئة تختلف بحسب احتياج النشاط.",
        "cta": {
            "label": "اكتشف الحلول المناسبة",
            "url": "/solutions"
        },
        "image": null,
        "sectors": [
            {
                "key": "clothing-fashion",
                "slug": "clothing-fashion",
                "title": "الملابس والأزياء",
                "description": "متاجر الأزياء بتتعامل مع أصناف كتير وحركة بيع يومية. صحصح بيساعدك تسجل المبيعات وتتابع أرصدة المنتجات وتراجع الأداء من تقارير واضحة.",
                "beneficiaries": [
                    "متاجر الملابس",
                    "متاجر الأحذية",
                    "الحقائب والإكسسوارات",
                    "محلات الأزياء",
                    "متاجر متعددة الفروع"
                ],
                "common_challenges": [
                    "متابعة رصيد كل صنف",
                    "تشتت المبيعات بين الفروع",
                    "معرفة الأصناف الأكثر مبيعاً"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع",
                    "المخزون",
                    "الفروع",
                    "التقارير"
                ],
                "modules_note": null,
                "image": "http://localhost/storage/page-sections/clothing-fashion.png"
            },
            {
                "key": "supermarket-food-retail",
                "slug": "supermarket-food-retail",
                "title": "السوبر ماركت والتجزئة الغذائية",
                "description": "الأنشطة اللي فيها أصناف كثيرة محتاجة سرعة في البيع ومتابعة دقيقة للمخزون. صحصح بيجمع نقطة البيع والمخزون والتقارير في مكان واحد.",
                "beneficiaries": [
                    "السوبر ماركت",
                    "الميني ماركت",
                    "محلات البقالة",
                    "المنتجات الغذائية",
                    "التجزئة الصغيرة والمتوسطة"
                ],
                "common_challenges": [
                    "كثرة الأصناف وتعددها",
                    "سرعة تسجيل البيع",
                    "متابعة النواقص والجرد"
                ],
                "related_modules": [
                    "نقطة البيع",
                    "المخزون",
                    "الحسابات والخزينة",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "restaurants-cafes",
                "slug": "restaurants-cafes",
                "title": "المطاعم والكافيهات",
                "description": "تابع عمليات البيع وحركة الخزينة والمخزون وراجع أداء نشاطك من التقارير.",
                "beneficiaries": [
                    "المطاعم",
                    "الكافيهات",
                    "محلات الحلويات",
                    "المخابز",
                    "الوجبات السريعة"
                ],
                "common_challenges": [
                    "تعدد عمليات البيع وطرق السداد",
                    "متابعة الإيرادات والمصروفات",
                    "مراجعة أداء النشاط"
                ],
                "related_modules": [
                    "نقطة البيع",
                    "المبيعات",
                    "الحسابات والخزينة",
                    "المخزون",
                    "التقارير"
                ],
                "modules_note": "الوحدات المعروضة هي وحدات البيع والخزينة والمخزون والتقارير.",
                "image": null
            },
            {
                "key": "electronics-tech",
                "slug": "electronics-tech",
                "title": "الإلكترونيات والتكنولوجيا",
                "description": "تنظيم المنتجات ومتابعة المخزون وإدارة عمليات البيع في متاجر الأجهزة والتكنولوجيا، مع حساب واضح لكل عميل.",
                "beneficiaries": [
                    "محلات الموبايلات",
                    "متاجر الكمبيوتر",
                    "محلات الإلكترونيات",
                    "الأجهزة الكهربائية",
                    "الإكسسوارات التقنية"
                ],
                "common_challenges": [
                    "تعدد المنتجات والموديلات",
                    "متابعة الأرصدة المتاحة",
                    "تنظيم الفواتير وحسابات العملاء"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع",
                    "المخزون",
                    "العملاء",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "trade-distribution",
                "slug": "trade-distribution",
                "title": "التجارة والتوزيع",
                "description": "متابعة حركة البيع والمخزون والعملاء وتنظيم العمليات التجارية بصورة أكثر وضوحاً.",
                "beneficiaries": [
                    "شركات التجارة",
                    "شركات التوزيع",
                    "تجار الجملة",
                    "تجار التجزئة",
                    "شركات متعددة الفروع"
                ],
                "common_challenges": [
                    "تعدد العملاء والعمليات",
                    "تتبع المخزون بين المواقع",
                    "متابعة الفروع والحسابات"
                ],
                "related_modules": [
                    "المبيعات",
                    "العملاء والموردين",
                    "المخزون",
                    "الفروع",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "home-appliances-furnishings",
                "slug": "home-appliances-furnishings",
                "title": "الأدوات المنزلية والمفروشات",
                "description": "نظّم أصنافك وسجّل المبيعات وتابع حركة المخزون في متاجر مستلزمات المنزل.",
                "beneficiaries": [
                    "الأدوات المنزلية",
                    "المفروشات",
                    "محلات الأثاث",
                    "متاجر الديكور",
                    "مستلزمات المنزل"
                ],
                "common_challenges": [
                    "تعدد الأصناف والكميات",
                    "متابعة البيع والمخزون",
                    "حركة المنتجات بين الفروع"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع",
                    "المخزون",
                    "الفروع",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "pharmacies-medical",
                "slug": "pharmacies-medical",
                "title": "الصيدليات والمستلزمات الطبية",
                "description": "تنظيم الأصناف ومتابعة المبيعات والمخزون في الأنشطة اللي بتعتمد على تعدد المنتجات.",
                "beneficiaries": [
                    "الصيدليات",
                    "المستلزمات الطبية",
                    "المنتجات الصحية"
                ],
                "common_challenges": [
                    "تعدد الأصناف والمنتجات",
                    "متابعة أرصدة المخزون",
                    "تنظيم عمليات البيع ومراجعتها"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع",
                    "المخزون",
                    "التقارير"
                ],
                "modules_note": "الوحدات المعروضة عامة لتنظيم الأصناف والبيع والمخزون.",
                "image": null
            },
            {
                "key": "beauty-personal-care",
                "slug": "beauty-personal-care",
                "title": "التجميل والعناية الشخصية",
                "description": "إدارة متاجر مستحضرات التجميل ومتابعة المنتجات والمبيعات والمخزون.",
                "beneficiaries": [
                    "مستحضرات التجميل",
                    "متاجر العطور",
                    "العناية بالبشرة",
                    "العناية بالشعر",
                    "العناية الشخصية"
                ],
                "common_challenges": [
                    "تعدد الماركات والأصناف",
                    "متابعة الأرصدة",
                    "مراجعة المبيعات"
                ],
                "related_modules": [
                    "المبيعات",
                    "نقطة البيع",
                    "المخزون",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "auto-parts",
                "slug": "auto-parts",
                "title": "قطع غيار السيارات",
                "description": "تنظيم الأصناف ومتابعة المخزون وعمليات البيع في متاجر قطع الغيار.",
                "beneficiaries": [
                    "محلات قطع الغيار",
                    "إكسسوارات السيارات",
                    "مستلزمات السيارات"
                ],
                "common_challenges": [
                    "كثرة الأصناف الصغيرة",
                    "متابعة الأرصدة",
                    "تنظيم البيع والفواتير"
                ],
                "related_modules": [
                    "المبيعات",
                    "المخزون",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            },
            {
                "key": "multi-branch-companies",
                "slug": "multi-branch-companies",
                "title": "الشركات والأنشطة متعددة الفروع",
                "description": "إدارة العمليات ومتابعة الفروع والمخزون والصلاحيات من خلال منظومة موحدة.",
                "beneficiaries": [
                    "سلاسل المتاجر",
                    "الشركات التجارية",
                    "المؤسسات متعددة الفروع",
                    "مجموعات المتاجر",
                    "أنشطة تحتاج إدارة مركزية"
                ],
                "common_challenges": [
                    "صعوبة متابعة كل فرع",
                    "تشتت بيانات العمليات",
                    "اختلاف صلاحيات الموظفين"
                ],
                "related_modules": [
                    "الفروع",
                    "المخزون",
                    "المستخدمون والصلاحيات",
                    "التقارير"
                ],
                "modules_note": null,
                "image": null
            }
        ]
    }
}
```

- **`404`** — Sectors details section not found or inactive

```json
{
    "status": "error",
    "message": "Sectors details section not found."
}
```

### `GET /api/sectors/details/{sectorKey}` — تفاصيل قطاع محدد (Single Sector Details)

- **Method**: `GET`
- **Path**: `/api/sectors/details/{sectorKey}`
- **Auth Required**: No (Public)
- **Description**: Return full sector details (beneficiaries, common_challenges, related_modules, modules_note, and resolved image URL) matching {sectorKey} (key or slug). Returns 404 when the sectors page, sector_details section, or matching sector key is missing or inactive.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `sectorKey` | `path` | Yes | `string` | — | Sector key or slug (e.g. clothing-fashion, supermarket-food-retail, restaurants-cafes, electronics-tech, trade-distribution, home-appliances-furnishings, pharmacies-medical, beauty-personal-care, auto-parts, multi-branch-companies) | — |

**Request Body**: _None_

**Responses**

- **`200`** — Single sector details payload

```json
{
    "status": "success",
    "data": {
        "key": "clothing-fashion",
        "slug": "clothing-fashion",
        "title": "الملابس والأزياء",
        "description": "متاجر الأزياء بتتعامل مع أصناف كتير وحركة بيع يومية. صحصح بيساعدك تسجل المبيعات وتتابع أرصدة المنتجات وتراجع الأداء من تقارير واضحة.",
        "beneficiaries": [
            "متاجر الملابس",
            "متاجر الأحذية",
            "الحقائب والإكسسوارات",
            "محلات الأزياء",
            "متاجر متعددة الفروع"
        ],
        "common_challenges": [
            "متابعة رصيد كل صنف",
            "تشتت المبيعات بين الفروع",
            "معرفة الأصناف الأكثر مبيعاً"
        ],
        "related_modules": [
            "المبيعات",
            "نقطة البيع",
            "المخزون",
            "الفروع",
            "التقارير"
        ],
        "modules_note": null,
        "image": "http://localhost/storage/page-sections/clothing-fashion.png"
    }
}
```

- **`404`** — Sector details item not found or inactive

```json
{
    "status": "error",
    "message": "Sector details item not found."
}
```

### `GET /api/sectors/cta` — بيانات قسم دعوة الإجراء في صفحة القطاعات (Sectors CTA Section)

- **Method**: `GET`
- **Path**: `/api/sectors/cta`
- **Auth Required**: No (Public)
- **Description**: Return the active Sectors CTA section ("قطاعك يستحق إدارة أذكى") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the sectors page or cta section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Sectors CTA payload

```json
{
    "status": "success",
    "data": {
        "id": 20,
        "page_slug": "sectors",
        "section_key": "cta",
        "title": "قطاعك يستحق إدارة أذكى",
        "description": "اكتشف كيف يساعدك صحصح في تنظيم نشاطك ومتابعة تفاصيل شغلك من مكان واحد.",
        "primary_cta": {
            "label": "اكتشف صحصح",
            "url": "/features"
        },
        "secondary_cta": {
            "label": "احجز عرضاً توضيحياً",
            "url": "/contact?type=demo_request"
        },
        "image": null
    }
}
```

- **`404`** — Sectors CTA not found or inactive

```json
{
    "status": "error",
    "message": "Sectors CTA not found."
}
```

---

## Pricing

واجهات قسم الأسعار (Pricing) — البداية (Hero) والباقات والمقارنات.

### `GET /api/pricing/hero` — بيانات قسم البداية في صفحة الأسعار (Pricing Hero Section)

- **Method**: `GET`
- **Path**: `/api/pricing/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Pricing Hero section payload including badge, title, highlighted_text, description, image (full public storage URL when uploaded or null), primary_cta, secondary_cta, preview image, and floating_plans cards. Returns 404 if the pricing page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 21,
        "page_slug": "pricing",
        "section_key": "hero",
        "badge": "باقات مرنة تناسب أعمالك",
        "title": "اختار الباقة اللى تكبر بيها شغلك",
        "highlighted_text": "اللى تكبر بيها",
        "description": "ابدأ رحلتك مع صحصح، واختار الاشتراك المناسب لطبيعة نشاطك واحتياجاتك. كل أدوات الإدارة اللي محتاجها في منظومة واحدة.",
        "image": "http://localhost/storage/page-sections/pricing-hero.png",
        "primary_cta": {
            "label": "قارن الباقات",
            "url": "#plans-comparison"
        },
        "secondary_cta": {
            "label": "تواصل مع فريق المبيعات",
            "url": "/contact?type=sales_inquiry"
        },
        "preview": {
            "image": null
        },
        "floating_plans": [
            {
                "key": "starter",
                "title": "الباقة الأولى",
                "subtitle": "بداية منظمة"
            },
            {
                "key": "advanced",
                "title": "الباقة المتقدمة",
                "subtitle": "إمكانات أوسع"
            },
            {
                "key": "enterprise",
                "title": "باقة المؤسسات",
                "subtitle": "تحكم أكبر"
            }
        ]
    }
}
```

- **`404`** — Pricing hero not found or inactive

```json
{
    "status": "error",
    "message": "Pricing hero not found."
}
```

### `GET /api/pricing/plans` — بيانات قسم الباقات في صفحة الأسعار (Pricing Plans Section)

- **Method**: `GET`
- **Path**: `/api/pricing/plans`
- **Auth Required**: No (Public)
- **Description**: Return the active Pricing Plans section ("الباقات") including badge, title, subtitle, disclaimer, section image, and all 4 plan cards (starter, advanced, business, enterprise) with price_label, price_number, price_subtitle, currency, billing_cycle, features, cta, and resolved image URLs. Returns 404 if the pricing page or plans section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing plans section payload

```json
{
    "status": "success",
    "data": {
        "id": 22,
        "page_slug": "pricing",
        "section_key": "plans",
        "badge": "الباقات",
        "title": "الباقات",
        "subtitle": "قارن بين الباقات واختار اللي تناسب نشاطك. أي تفاصيل مش متاحة هنا بيوضحها فريق المبيعات في العرض التوضيحي.",
        "disclaimer": "توزيع الوحدات على الباقات نموذج مبدئي، وبعد ما يتأكد مع فريق المبيعات التفاصيل، تفاصيل الاشتراك بتوضحها فريق المبيعات في العرض التوضيحي عشان تقدر تنسب لنشاطك.",
        "image": null,
        "plans": [
            {
                "key": "starter",
                "title": "الباقة الأولى",
                "short_description": "بداية منظمة لإدارة نشاطك التجاري.",
                "price_label": "السعر عند الطلب",
                "price_number": null,
                "price_subtitle": "تفاصيل الاشتراك في العرض التوضيحي",
                "currency": "EGP",
                "billing_cycle": "custom",
                "features": [
                    "المبيعات ونقطة البيع",
                    "إدارة المخزون",
                    "إدارة العملاء",
                    "الحسابات والخزينة",
                    "تقارير أساسية"
                ],
                "cta": {
                    "label": "اطلب تفاصيل الباقة",
                    "url": "/contact?type=plan_inquiry&plan=starter"
                },
                "image": "http://localhost/storage/page-sections/plan-starter.png"
            },
            {
                "key": "advanced",
                "title": "الباقة المتقدمة",
                "short_description": "إمكانات أوسع لإدارة ومتابعة أعمالك.",
                "price_label": "السعر عند الطلب",
                "price_number": null,
                "price_subtitle": "تفاصيل الاشتراك في العرض التوضيحي",
                "currency": "EGP",
                "billing_cycle": "custom",
                "features": [
                    "كل مميزات الباقة الأولى",
                    "إدارة المشتريات والموردين",
                    "CRM وملف العميل",
                    "تقارير ومؤشرات متقدمة"
                ],
                "cta": {
                    "label": "اطلب تفاصيل الباقة",
                    "url": "/contact?type=plan_inquiry&plan=advanced"
                },
                "image": null
            },
            {
                "key": "business",
                "title": "باقة الأعمال",
                "short_description": "تحكم أكبر في العمليات والفرق والفروع.",
                "price_label": "السعر عند الطلب",
                "price_number": null,
                "price_subtitle": "تفاصيل الاشتراك في العرض التوضيحي",
                "currency": "EGP",
                "billing_cycle": "custom",
                "features": [
                    "كل مميزات الباقة المتقدمة",
                    "المحاسبة والقوائم المالية",
                    "الفروع والمخازن وتحويلات البضائع",
                    "الموارد البشرية"
                ],
                "cta": {
                    "label": "اطلب تفاصيل الباقة",
                    "url": "/contact?type=plan_inquiry&plan=business"
                },
                "image": null
            },
            {
                "key": "enterprise",
                "title": "باقة المؤسسات",
                "short_description": "حلول مرنة للمؤسسات والأنشطة الكبيرة.",
                "price_label": "السعر عند الطلب",
                "price_number": null,
                "price_subtitle": "تفاصيل الاشتراك في العرض التوضيحي",
                "currency": "EGP",
                "billing_cycle": "custom",
                "features": [
                    "كل مميزات باقة الأعمال",
                    "صلاحيات متقدمة وسجل مراقبة",
                    "حلول مرنة حسب حجم المؤسسة"
                ],
                "cta": {
                    "label": "تواصل مع المبيعات",
                    "url": "/contact?type=sales_inquiry&plan=enterprise"
                },
                "image": null
            }
        ]
    }
}
```

- **`404`** — Pricing plans section not found or inactive

```json
{
    "status": "error",
    "message": "Pricing plans section not found."
}
```

### `GET /api/pricing/plans/{planKey}` — تفاصيل باقة واحدة من قسم الباقات (Single Pricing Plan)

- **Method**: `GET`
- **Path**: `/api/pricing/plans/{planKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single plan card matching {planKey} (starter, advanced, business, enterprise) with price_label, price_number, price_subtitle, currency, billing_cycle, features, cta, and resolved image URL. Returns 404 if the pricing page, plans section, or matching plan key is missing or inactive.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `planKey` | `path` | Yes | `string` | — | Plan key (starter, advanced, business, enterprise) | — |

**Request Body**: _None_

**Responses**

- **`200`** — Single pricing plan payload

```json
{
    "status": "success",
    "data": {
        "key": "starter",
        "title": "الباقة الأولى",
        "short_description": "بداية منظمة لإدارة نشاطك التجاري.",
        "price_label": "السعر عند الطلب",
        "price_number": null,
        "price_subtitle": "تفاصيل الاشتراك في العرض التوضيحي",
        "currency": "EGP",
        "billing_cycle": "custom",
        "features": [
            "المبيعات ونقطة البيع",
            "إدارة المخزون",
            "إدارة العملاء",
            "الحسابات والخزينة",
            "تقارير أساسية"
        ],
        "cta": {
            "label": "اطلب تفاصيل الباقة",
            "url": "/contact?type=plan_inquiry&plan=starter"
        },
        "image": "http://localhost/storage/page-sections/plan-starter.png"
    }
}
```

- **`404`** — Pricing plan not found or inactive

```json
{
    "status": "error",
    "message": "Pricing plan item not found."
}
```

### `GET /api/pricing/comparison` — بيانات جدول مقارنة الباقات (Pricing Plans Comparison)

- **Method**: `GET`
- **Path**: `/api/pricing/comparison`
- **Auth Required**: No (Public)
- **Description**: Return the active Pricing Plans Comparison section ("قارن الإمكانات المشمولة في كل باقة") including badge, title, subtitle, section image, plan columns (starter, advanced, business, enterprise), and all 13 comparison rows (supporting boolean true/false or custom Arabic capability strings plus per-row resolved image URLs). Returns 404 if the pricing page or plans_comparison section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing plans comparison payload

```json
{
    "status": "success",
    "data": {
        "id": 23,
        "page_slug": "pricing",
        "section_key": "plans_comparison",
        "badge": "مقارنة الباقات",
        "title": "قارن الإمكانات المشمولة في كل باقة.",
        "subtitle": "قارن الإمكانات المشمولة في كل باقة.",
        "image": null,
        "columns": {
            "starter": "الباقة الأولى",
            "advanced": "الباقة المتقدمة",
            "business": "باقة الأعمال",
            "enterprise": "باقة المؤسسات"
        },
        "rows": [
            {
                "key": "sales",
                "title": "المبيعات",
                "subtitle": "عروض أسعار وفواتير وتحصيل",
                "values": {
                    "starter": true,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": "http://localhost/storage/page-sections/pricing-comparison/sales.png"
            },
            {
                "key": "pos",
                "title": "نقطة البيع POS",
                "subtitle": "كاشير وباركود وورديات",
                "values": {
                    "starter": true,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "inventory",
                "title": "إدارة المخزون",
                "subtitle": "أرصدة وجرد وتحويلات",
                "values": {
                    "starter": true,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "purchasing",
                "title": "إدارة المشتريات",
                "subtitle": "طلبات شراء وفواتير موردين",
                "values": {
                    "starter": false,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "customers",
                "title": "إدارة العملاء",
                "subtitle": "ملف مالي ومديونيات وكشوف حساب",
                "values": {
                    "starter": true,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "suppliers",
                "title": "إدارة الموردين",
                "subtitle": "ملفات ومستحقات وحركة تعاملات",
                "values": {
                    "starter": false,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "accounts-treasury",
                "title": "الحسابات والخزينة",
                "subtitle": "خزائن وحسابات بنكية ومصروفات",
                "values": {
                    "starter": true,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "accounting",
                "title": "المحاسبة",
                "subtitle": "قيود وقوائم مالية",
                "values": {
                    "starter": false,
                    "advanced": false,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "branches-warehouses",
                "title": "الفروع والمخازن",
                "subtitle": "إدارة مركزية وتحويلات بضائع",
                "values": {
                    "starter": false,
                    "advanced": false,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "hr",
                "title": "الموارد البشرية",
                "subtitle": "موظفون وحضور ورواتب",
                "values": {
                    "starter": false,
                    "advanced": false,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "crm",
                "title": "CRM",
                "subtitle": "ملف العميل وسجل التعاملات",
                "values": {
                    "starter": false,
                    "advanced": true,
                    "business": true,
                    "enterprise": true
                },
                "image": null
            },
            {
                "key": "reports-analytics",
                "title": "التقارير والتحليلات",
                "subtitle": "تقارير ومؤشرات وتصدير",
                "values": {
                    "starter": "أساسية",
                    "advanced": "متقدمة",
                    "business": "متقدمة",
                    "enterprise": "متقدمة"
                },
                "image": null
            },
            {
                "key": "users-permissions",
                "title": "المستخدمون والصلاحيات",
                "subtitle": "أدوار وسجل مراقبة",
                "values": {
                    "starter": "أساسية",
                    "advanced": "حسب الدور",
                    "business": "حسب الدور",
                    "enterprise": "متقدمة + سجل مراقبة"
                },
                "image": null
            }
        ]
    }
}
```

- **`404`** — Pricing comparison section not found or inactive

```json
{
    "status": "error",
    "message": "Pricing comparison section not found."
}
```

### `GET /api/pricing/faq` — بيانات الأسئلة الشائعة في صفحة الأسعار (Pricing FAQ Section)

- **Method**: `GET`
- **Path**: `/api/pricing/faq`
- **Auth Required**: No (Public)
- **Description**: Return the active Pricing FAQ section ("الأسئلة الشائعة — كل اللي محتاج تعرفه قبل الاشتراك") including badge, title, subtitle, default_faq_key, section image, and all 6 FAQ accordion items (key, question, answer, is_default, image). Returns 404 if the pricing page or faq section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing FAQ payload

```json
{
    "status": "success",
    "data": {
        "id": 24,
        "page_slug": "pricing",
        "section_key": "faq",
        "badge": "الأسئلة الشائعة",
        "title": "كل اللي محتاج تعرفه قبل الاشتراك",
        "subtitle": "لو سؤالك مش هنا، فريق المبيعات جاهز يجاوبك.",
        "default_faq_key": "plan-differences",
        "image": null,
        "faqs": [
            {
                "key": "plan-differences",
                "question": "إيه الفرق بين الباقات؟",
                "answer": "الباقات بتختلف في الإمكانات المشمولة. فريق المبيعات هيوضح لك الفروق بالتفصيل في العرض التوضيحي.",
                "is_default": true,
                "image": null
            },
            {
                "key": "billing-cycles",
                "question": "هل فيه اشتراك شهري وسنوي؟",
                "answer": "فترات الاشتراك المتاحة بيأكدها فريق المبيعات وقت العرض التوضيحي.",
                "is_default": false,
                "image": null
            },
            {
                "key": "users-branches",
                "question": "أقدر أضيف مستخدمين أو أدير أكتر من فرع؟",
                "answer": "النظام فيه إدارة مستخدمين وأدوار وصلاحيات، ووحدة للفروع والمخازن وتحويلات البضائع. الحدود حسب الاشتراك بتتأكد مع فريق المبيعات.",
                "is_default": false,
                "image": null
            },
            {
                "key": "plan-upgrade",
                "question": "أقدر أغير الباقة بعد الاشتراك؟",
                "answer": "تفاصيل تغيير الباقة ونقل البيانات بيوضحها فريق المبيعات والدعم، وهنأكد لك الإجراءات قبل أي تغيير.",
                "is_default": false,
                "image": null
            },
            {
                "key": "extra-fees",
                "question": "هل فيه رسوم إضافية؟",
                "answer": "فريق المبيعات هيوضح لك كل تفاصيل التكلفة قبل ما تبدأ.",
                "is_default": false,
                "image": null
            },
            {
                "key": "trial-start",
                "question": "أجرب النظام قبل الاشتراك؟ وإزاي أبدأ؟",
                "answer": "احجز عرض توضيحي من صفحة تواصل معنا وشوف النظام بنفسك، وفريق المبيعات هيرتب معاك الخطوات وأي تفاصيل عن فترة تجربة.",
                "is_default": false,
                "image": null
            }
        ]
    }
}
```

- **`404`** — Pricing FAQ section not found or inactive

```json
{
    "status": "error",
    "message": "Pricing FAQ section not found."
}
```

### `GET /api/pricing/cta` — بيانات قسم دعوة الإجراء في صفحة الأسعار (Pricing CTA Section)

- **Method**: `GET`
- **Path**: `/api/pricing/cta`
- **Auth Required**: No (Public)
- **Description**: Return the active Pricing CTA section ("ابدأ صح... وخلي شغلك يصحصح") with title, description, primary_cta, secondary_cta, and image (full public storage URL when uploaded or null). Returns 404 if the pricing page or cta section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Pricing CTA payload

```json
{
    "status": "success",
    "data": {
        "id": 25,
        "page_slug": "pricing",
        "section_key": "cta",
        "title": "ابدأ صح... وخلي شغلك يصحصح",
        "description": "اختار الباقة المناسبة ليك وابدأ تدير مبيعاتك ومخزونك وحساباتك من مكان واحد.",
        "primary_cta": {
            "label": "ابدأ الآن",
            "url": "/contact"
        },
        "secondary_cta": {
            "label": "تواصل مع فريق المبيعات",
            "url": "/contact?type=sales_inquiry"
        },
        "image": null
    }
}
```

- **`404`** — Pricing CTA not found or inactive

```json
{
    "status": "error",
    "message": "Pricing CTA not found."
}
```

---

## Explain

واجهات قسم الشرح ودليل الاستخدام (Explain / User Guide) — البداية (Hero) ومواضيع الدليل والبحث.

### `GET /api/explain/hero` — بيانات قسم البداية في صفحة الشرح ودليل الاستخدام (Explain Hero Section)

- **Method**: `GET`
- **Path**: `/api/explain/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Explain Hero section payload ("مركز المساعدة — دليل استخدام صحصح") including badge, title, description, search_placeholder, empty_search_message, sidebar header labels, footer links, and resolved image URL. Returns 404 if the explain page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Explain Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 26,
        "page_slug": "explain",
        "section_key": "hero",
        "badge": "مركز المساعدة",
        "title": "دليل استخدام صحصح",
        "description": "شرح مرتب لوحدات النظام وخطوات العمل الأساسية. اختار موضوع من القائمة أو ابحث عن اللي محتاجه.",
        "search_placeholder": "ابحث في الشرح... مثال: فاتورة أو مخزون",
        "empty_search_message": "مش لاقي موضوع مطابق. جرّب كلمة تانية.",
        "sidebar": {
            "title": "دليل الاستخدام",
            "subtitle": "اختار القسم اللي محتاج تعرف عنه.",
            "topics_count_label": "٩ موضوعات"
        },
        "footer_links": {
            "primary": {
                "label": "استكشف المميزات",
                "url": "/features"
            },
            "secondary": {
                "label": "محتاج مساعدة؟ تواصل معنا",
                "url": "/contact"
            }
        },
        "image": null
    }
}
```

- **`404`** — Explain hero not found or inactive

```json
{
    "status": "error",
    "message": "Explain hero not found."
}
```

### `GET /api/explain/topics` — مواضيع دليل الاستخدام مع المجموعات والبحث (Explain User Guide Topics)

- **Method**: `GET`
- **Path**: `/api/explain/topics`
- **Auth Required**: No (Public)
- **Description**: Return the active Explain Topics section including sidebar groups (ابدأ هنا، إدارة العمليات، المتابعة والإدارة) and all 9 documentation topics (start, sales, pos, inventory, purchases, customers, finance, reports, team) with steps, cards, tags, callouts, and resolved image URLs. Supports optional ?group= and ?q= search filters.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `group` | `query` | No | `string` | enum: `all`, `start-here`, `operations-management`, `tracking-administration` | Filter topics by sidebar group key (all, start-here, operations-management, tracking-administration) | — |
| `q` | `query` | No | `string` | — | Search query matching topic title, summary, steps, cards, tags, or callout | — |

**Request Body**: _None_

**Responses**

- **`200`** — Explain topics payload

```json
{
    "status": "success",
    "data": {
        "id": 27,
        "page_slug": "explain",
        "section_key": "topics",
        "title": "دليل الاستخدام",
        "subtitle": "اختار القسم اللي محتاج تعرف عنه.",
        "topics_count_label": "٩ موضوعات",
        "empty_search_message": "مش لاقي موضوع مطابق. جرّب كلمة تانية.",
        "active_group": "all",
        "search_query": null,
        "default_topic_key": "start",
        "image": null,
        "groups": [
            {
                "key": "start-here",
                "label": "ابدأ هنا",
                "count": 1,
                "items": [
                    {
                        "key": "start",
                        "title": "البدء واستخدام النظام"
                    }
                ]
            },
            {
                "key": "operations-management",
                "label": "إدارة العمليات",
                "count": 5,
                "items": [
                    {
                        "key": "sales",
                        "title": "المبيعات والفواتير"
                    },
                    {
                        "key": "pos",
                        "title": "نقطة البيع"
                    },
                    {
                        "key": "inventory",
                        "title": "المخزون والفروع"
                    },
                    {
                        "key": "purchases",
                        "title": "المشتريات والموردون"
                    },
                    {
                        "key": "customers",
                        "title": "العملاء والتحصيل"
                    }
                ]
            },
            {
                "key": "tracking-administration",
                "label": "المتابعة والإدارة",
                "count": 3,
                "items": [
                    {
                        "key": "finance",
                        "title": "الخزينة والحسابات"
                    },
                    {
                        "key": "reports",
                        "title": "التقارير"
                    },
                    {
                        "key": "team",
                        "title": "المستخدمون والصلاحيات"
                    }
                ]
            }
        ],
        "topics": [
            {
                "key": "start",
                "group_key": "start-here",
                "group_label": "ابدأ هنا",
                "title": "البدء واستخدام النظام",
                "sidebar_label": "البدء واستخدام النظام",
                "summary": "صحصح بيجمع عمليات البيع والمخزون والعملاء والحسابات في منظومة واحدة. ابدأ من الوحدة المناسبة لخطوة الشغل، والنظام بيربط البيانات بين الوحدات المفعلة لحسابك.",
                "list_type": "none",
                "cards": [
                    {
                        "title": "١. اختار الوحدة",
                        "description": "افتح المبيعات أو المخزون أو أي وحدة متاحة حسب صلاحيتك."
                    },
                    {
                        "title": "٢. سجّل العملية",
                        "description": "أدخل بيانات العملية مرة واحدة، مثل الفاتورة أو الاستلام أو المصروف."
                    },
                    {
                        "title": "٣. راجع أثرها",
                        "description": "تابع تحديث رصيد الصنف أو حساب العميل أو الخزينة والتقارير المرتبطة."
                    }
                ],
                "steps": [],
                "tags": [],
                "callout": "قد تختلف الشاشات والتفاصيل حسب إعداد الحساب والوحدات والصلاحيات المفعلة.",
                "callout_link": null,
                "is_default": true,
                "image": null
            },
            {
                "key": "sales",
                "group_key": "operations-management",
                "group_label": "إدارة العمليات",
                "title": "المبيعات والفواتير",
                "sidebar_label": "المبيعات والفواتير",
                "summary": "تبدأ دورة البيع بعرض سعر أو أمر بيع، ثم تسجيل الفاتورة والتحصيل وربط العملية بحساب العميل.",
                "list_type": "ordered",
                "cards": [],
                "steps": [
                    "أنشئ عرض سعر أو أمر بيع وحدد العميل والأصناف والكميات.",
                    "حوّل العملية إلى فاتورة بيع عند تأكيدها.",
                    "سجّل المبلغ المستلم وطريقة السداد: نقدي أو بنكي أو آجل.",
                    "راجع الفاتورة وحركة العميل والمخزون والخزينة."
                ],
                "tags": [
                    "عروض الأسعار",
                    "فواتير البيع",
                    "التحصيل",
                    "حساب العميل"
                ],
                "callout": null,
                "callout_link": null,
                "is_default": false,
                "image": null
            }
        ]
    }
}
```

- **`404`** — Explain topics section or requested group not found

```json
{
    "status": "error",
    "message": "Explain topics section not found."
}
```

### `GET /api/explain/topics/{topicKey}` — تفاصيل موضوع واحد في دليل الاستخدام (Single Explain Topic)

- **Method**: `GET`
- **Path**: `/api/explain/topics/{topicKey}`
- **Auth Required**: No (Public)
- **Description**: Return a single topic from the Explain User Guide section matching {topicKey} (e.g. start, sales, pos, inventory, purchases, customers, finance, reports, team) including cards, steps, tags, callout, and resolved image URL. Returns 404 when the explain page, topics section, or matching topic key is missing or inactive.

**Parameters**

| Name | In | Required | Type | Constraints | Description | Example |
|---|---|---|---|---|---|---|
| `topicKey` | `path` | Yes | `string` | — | Topic key (start, sales, pos, inventory, purchases, customers, finance, reports, team) | — |

**Request Body**: _None_

**Responses**

- **`200`** — Single explain topic payload

```json
{
    "status": "success",
    "data": {
        "key": "sales",
        "group_key": "operations-management",
        "group_label": "إدارة العمليات",
        "title": "المبيعات والفواتير",
        "sidebar_label": "المبيعات والفواتير",
        "summary": "تبدأ دورة البيع بعرض سعر أو أمر بيع، ثم تسجيل الفاتورة والتحصيل وربط العملية بحساب العميل.",
        "list_type": "ordered",
        "cards": [],
        "steps": [
            "أنشئ عرض سعر أو أمر بيع وحدد العميل والأصناف والكميات.",
            "حوّل العملية إلى فاتورة بيع عند تأكيدها.",
            "سجّل المبلغ المستلم وطريقة السداد: نقدي أو بنكي أو آجل.",
            "راجع الفاتورة وحركة العميل والمخزون والخزينة."
        ],
        "tags": [
            "عروض الأسعار",
            "فواتير البيع",
            "التحصيل",
            "حساب العميل"
        ],
        "callout": null,
        "callout_link": null,
        "is_default": false,
        "image": "http://localhost/storage/page-sections/explain-sales.png"
    }
}
```

- **`404`** — Explain topic not found or inactive

```json
{
    "status": "error",
    "message": "Explain topic not found."
}
```

---

## About Us (من نحن)

واجهات صفحة من نحن (About Us) — قسم البداية (Hero) وبقية أقسام الصفحة التعريفية.

### `GET /api/about/hero` — بيانات قسم البداية في صفحة من نحن (About Us Hero Section)

- **Method**: `GET`
- **Path**: `/api/about/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us Hero section payload ("من نحن — قصتنا ورؤيتنا") including badge, title, highlighted_text, description, primary_cta, secondary_cta, highlights, floating_cards, preview window metadata, and resolved image URLs (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 28,
        "page_slug": "about",
        "section_key": "hero",
        "badge": "قصتنا ورؤيتنا",
        "title": "بنؤمن إن كل مشروع يستحق إدارة أذكى",
        "highlighted_text": "يستحق إدارة أذكى",
        "description": "صحصح اتعمل علشان يساعد أصحاب الأعمال يديروا تفاصيل شغلهم بشكل أوضح وأسهل. جمعنا أهم أدوات إدارة النشاط التجاري في منظومة واحدة، علشان تقدر تركز على نمو شغلك بدل ما تضيع وقتك بين تفاصيل متفرقة.",
        "image": "http://localhost/storage/page-sections/about-hero.png",
        "primary_cta": {
            "label": "اكتشف صحصح",
            "url": "/features"
        },
        "secondary_cta": {
            "label": "تعرّف على رؤيتنا",
            "url": "#vision"
        },
        "highlights": [
            "مبيعات ومخزون وحسابات",
            "وحدات مترابطة"
        ],
        "floating_cards": [
            {
                "key": "sales",
                "title": "المبيعات",
                "subtitle": "عمليات وفواتير"
            },
            {
                "key": "inventory",
                "title": "المخزون",
                "subtitle": "أرصدة وحركة"
            },
            {
                "key": "reports",
                "title": "التقارير",
                "subtitle": "رؤية أوضح"
            }
        ],
        "preview": {
            "window_title": "صحصح ERP",
            "window_subtitle": "لوحة التحكم",
            "image": null
        }
    }
}
```

- **`404`** — About hero not found or inactive

```json
{
    "status": "error",
    "message": "About hero not found."
}
```

### `GET /api/about/our-story` — بيانات قسم حكايتنا في صفحة من نحن (About Us — Our Story)

- **Method**: `GET`
- **Path**: `/api/about/our-story`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us Our Story section payload ("حكايتنا — كل فكرة كبيرة بتبدأ من احتياج حقيقي") including badge, title, paragraphs, cta, visual orbit diagram (center_title, center_subtitle, orbit_items, image), and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or our_story section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us Our Story payload

```json
{
    "status": "success",
    "data": {
        "id": 29,
        "page_slug": "about",
        "section_key": "our_story",
        "badge": "حكايتنا",
        "title": "كل فكرة كبيرة بتبدأ من احتياج حقيقي",
        "paragraphs": [
            "إدارة أي نشاط تجاري فيها تفاصيل كتير؛ مبيعات، مخزون، حسابات، عملاء، موظفين، وفروع. ومع زيادة التفاصيل، بيكون من الصعب متابعة كل حاجة بشكل منظم.",
            "من هنا بتبدأ فكرة صحصح: منظومة تجمع العمليات الأساسية للنشاط التجاري في مكان واحد، وتساعد صاحب العمل يشوف الصورة بشكل أوضح ويتحكم في تفاصيل شغله."
        ],
        "cta": {
            "label": "شوف الوحدات اللي بتجمعها المنظومة",
            "url": "/features#units"
        },
        "image": "http://localhost/storage/page-sections/about-our-story.png",
        "visual": {
            "center_title": "منظومة واحدة",
            "center_subtitle": "صحصح ERP",
            "orbit_items": [
                "مبيعات",
                "مخزون",
                "حسابات",
                "فروع",
                "عملاء"
            ],
            "image": null
        }
    }
}
```

- **`404`** — About our story section not found or inactive

```json
{
    "status": "error",
    "message": "About our story section not found."
}
```

### `GET /api/about/our-vision` — بيانات قسم رؤيتنا في صفحة من نحن (About Us — Our Vision)

- **Method**: `GET`
- **Path**: `/api/about/our-vision`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us Our Vision section payload ("رؤيتنا — رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى") including badge, title, description, pillars, visual connected nodes, visual image, and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or our_vision section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us Our Vision payload

```json
{
    "status": "success",
    "data": {
        "id": 30,
        "page_slug": "about",
        "section_key": "our_vision",
        "badge": "رؤيتنا",
        "title": "رؤيتنا إن إدارة الأعمال تكون أبسط وأذكى",
        "description": "نسعى لتقديم تجربة تقنية تساعد الأنشطة التجارية على إدارة عملياتها بوضوح، والاستفادة من البيانات، واتخاذ قرارات أفضل، من خلال منظومة مترابطة وسهلة الاستخدام.",
        "pillars": [
            "إدارة بوضوح",
            "بيانات مترابطة",
            "قرارات واعية"
        ],
        "image": "http://localhost/storage/page-sections/about-our-vision.png",
        "visual": {
            "connected_nodes": [
                "الفروع",
                "المخزون",
                "الحسابات",
                "التقارير",
                "العملاء",
                "المبيعات"
            ],
            "image": null
        }
    }
}
```

- **`404`** — About our vision section not found or inactive

```json
{
    "status": "error",
    "message": "About our vision section not found."
}
```

### `GET /api/about/our-mission` — بيانات قسم رسالتنا في صفحة من نحن (About Us — Our Mission)

- **Method**: `GET`
- **Path**: `/api/about/our-mission`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us Our Mission section payload ("رسالتنا — نحوّل تعقيد الإدارة إلى تجربة منظمة") including badge, title, description, section image, and the 3 numbered mission cards (01 التبسيط, 02 الترابط, 03 الوضوح) with resolved image URLs. Returns 404 if the about page or our_mission section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us Our Mission payload

```json
{
    "status": "success",
    "data": {
        "id": 31,
        "page_slug": "about",
        "section_key": "our_mission",
        "badge": "رسالتنا",
        "title": "نحوّل تعقيد الإدارة إلى تجربة منظمة",
        "description": "مهمتنا هي توفير أدوات تساعد أصحاب الأعمال على تنظيم عمليات البيع والمخزون والحسابات والعملاء والموظفين، وتسهيل متابعة الأنشطة التجارية من خلال تجربة موحدة.",
        "image": "http://localhost/storage/page-sections/about-our-mission.png",
        "items": [
            {
                "step_number": "01",
                "key": "simplification",
                "title": "التبسيط",
                "description": "تقديم تجربة سهلة تساعد على تنظيم تفاصيل العمل اليومية.",
                "image": null
            },
            {
                "step_number": "02",
                "key": "integration",
                "title": "الترابط",
                "description": "ربط العمليات والوحدات الأساسية في منظومة واحدة.",
                "image": null
            },
            {
                "step_number": "03",
                "key": "clarity",
                "title": "الوضوح",
                "description": "توفير معلومات وتقارير تساعد أصحاب الأعمال على متابعة الأداء.",
                "image": null
            }
        ]
    }
}
```

- **`404`** — About our mission section not found or inactive

```json
{
    "status": "error",
    "message": "About our mission section not found."
}
```

### `GET /api/about/values` — بيانات قسم القيم الأساسية في صفحة من نحن (About Us — Core Values)

- **Method**: `GET`
- **Path**: `/api/about/values`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us Core Values section payload ("المبادئ اللي بنبني عليها صحصح — قيم نلمسها في كل تفصيلة.") including badge, title, description, compass card (with image), the 6 numbered value items (01–06 with tag and image), footer_text, cta, and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or values section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us Core Values payload

```json
{
    "status": "success",
    "data": {
        "id": 32,
        "page_slug": "about",
        "section_key": "values",
        "badge": "المبادئ اللي بنبني عليها صحصح",
        "title": "قيم نلمسها في كل تفصيلة.",
        "description": "القيم مش شعارات على الورق؛ دي الطريقة اللي بنبني بيها تجربة تساعدك تدير شغلك بوضوح أكبر.",
        "image": "http://localhost/storage/page-sections/about-values.png",
        "compass": {
            "title": "بوصلة صحصح",
            "description": "وضوح في كل خطوة، وترابط يصنع صورة أكمل.",
            "image": null
        },
        "items": [
            {
                "step_number": "01",
                "key": "simplicity",
                "title": "البساطة",
                "description": "خطوات أوضح وواجهة تساعدك توصل لما تحتاجه من غير تعقيد.",
                "tag": "تجربة أسهل",
                "image": null
            },
            {
                "step_number": "02",
                "key": "innovation",
                "title": "الابتكار",
                "description": "أفكار عملية تطوّر تجربة إدارة الأعمال وتخدم احتياجات النشاط.",
                "tag": "أفكار لها أثر",
                "image": null
            },
            {
                "step_number": "03",
                "key": "trust",
                "title": "الثقة",
                "description": "وضوح في عرض العمليات والبيانات يدعم متابعة مطمئنة.",
                "tag": "وضوح يعتمد عليه",
                "image": null
            },
            {
                "step_number": "04",
                "key": "connectivity",
                "title": "الترابط",
                "description": "جمع تفاصيل العمل في منظومة واحدة يساعدك تشوف الصورة كاملة.",
                "tag": "صورة متكاملة",
                "image": null
            },
            {
                "step_number": "05",
                "key": "flexibility",
                "title": "المرونة",
                "description": "نراعي اختلاف الأنشطة وطرق العمل والاحتياجات من مشروع لآخر.",
                "tag": "لكل نشاط طريقته",
                "image": null
            },
            {
                "step_number": "06",
                "key": "continuous_improvement",
                "title": "التطور المستمر",
                "description": "نبحث دائماً عن فرص تحسن تجربة استخدام المنظومة وأدواتها.",
                "tag": "تحسين مستمر",
                "image": null
            }
        ],
        "footer_text": "من مبادئ واضحة إلى تجربة عمل أكثر ترابطاً",
        "cta": {
            "label": "اكتشف كيف يعمل صحصح",
            "url": "/features"
        }
    }
}
```

- **`404`** — About values section not found or inactive

```json
{
    "status": "error",
    "message": "About values section not found."
}
```

### `GET /api/about/cta` — بيانات قسم الدعوة لاتخاذ إجراء في صفحة من نحن (About Us — CTA Section)

- **Method**: `GET`
- **Path**: `/api/about/cta`
- **Auth Required**: No (Public)
- **Description**: Return the active About Us CTA section payload ("الخطوة الجاية — خلّي صحصح جزء من رحلة نجاحك") including badge, title, description, primary_cta, secondary_cta, and resolved image URL (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the about page or cta section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — About Us CTA payload

```json
{
    "status": "success",
    "data": {
        "id": 33,
        "page_slug": "about",
        "section_key": "cta",
        "badge": "الخطوة الجاية",
        "title": "خلّي صحصح جزء من رحلة نجاحك",
        "description": "اكتشف إمكانيات صحصح وابدأ خطوة جديدة نحو إدارة أكثر تنظيماً ووضوحاً.",
        "primary_cta": {
            "label": "اكتشف المميزات",
            "url": "/features"
        },
        "secondary_cta": {
            "label": "تواصل معانا",
            "url": "/contact"
        },
        "image": "http://localhost/storage/page-sections/about-cta.png"
    }
}
```

- **`404`** — About CTA not found or inactive

```json
{
    "status": "error",
    "message": "About CTA not found."
}
```

---

## Contact Us (تواصل معنا)

واجهات صفحة تواصل معنا (Contact Us) — قسم البداية (Hero)، نموذج الاستفسار والواتساب (Inquiry Form)، وبقية أقسام الصفحة.

### `GET /api/contact/hero` — بيانات قسم البداية في صفحة تواصل معنا (Contact Us — Hero Section)

- **Method**: `GET`
- **Path**: `/api/contact/hero`
- **Auth Required**: No (Public)
- **Description**: Return the active Contact Us Hero section payload ("تواصل معنا — كل شغل له سؤال. إحنا هنا نسمعك.") including badge, title, highlighted_text, description, primary_cta, secondary_cta, note, floating_cards, preview window metadata, and resolved image URLs (full storage URL via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the contact page or hero section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Contact Us Hero payload

```json
{
    "status": "success",
    "data": {
        "id": 34,
        "page_slug": "contact",
        "section_key": "hero",
        "badge": "خلينا نبدأ حواراً مفيداً",
        "title": "كل شغل له سؤال. إحنا هنا نسمعك.",
        "highlighted_text": "إحنا هنا",
        "description": "احكيلنا عن نشاطك أو عن الجزء الذي تريد فهمه في صحصح. اكتب استفسارك وسنساعدك على تحديد الخطوة المناسبة.",
        "image": "http://localhost/storage/page-sections/contact-hero.png",
        "primary_cta": {
            "label": "اكتب رسالتك",
            "url": "#contact-form"
        },
        "secondary_cta": {
            "label": "تعرّف على المميزات",
            "url": "/features"
        },
        "note": "ابدأ بسؤالك، وسنرتب الحديث حول احتياج نشاطك.",
        "floating_cards": [
            {
                "key": "business_first",
                "title": "نشاطك أولاً",
                "subtitle": "نقاش يناسب احتياجك",
                "icon": "heroicon-o-sparkles"
            },
            {
                "key": "clear_step",
                "title": "خطوة واضحة",
                "subtitle": "من السؤال إلى الصورة الكاملة",
                "icon": "heroicon-o-check-circle"
            }
        ],
        "preview": {
            "window_title": "مساحة عملك تبدأ من هنا",
            "footer_text": "منظومة واحدة لإدارة تفاصيل العمل",
            "image": null
        }
    }
}
```

- **`404`** — Contact hero not found or inactive

```json
{
    "status": "error",
    "message": "Contact hero not found."
}
```

### `GET /api/contact/inquiry` — بيانات قسم نموذج التواصل وإعدادات الواتساب (Contact Us — Inquiry Form)

- **Method**: `GET`
- **Path**: `/api/contact/inquiry`
- **Auth Required**: No (Public)
- **Description**: Return the active Contact Us inquiry form section payload including copy, form headers, side card, info notice, bottom link, inquiry types, dynamic field definitions, WhatsApp phone/template/base URL/QR code URL, and resolved image URL. Returns 404 if the contact page or inquiry_form section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Contact Us Inquiry Form payload

```json
{
    "status": "success",
    "data": {
        "id": 36,
        "page_slug": "contact",
        "section_key": "inquiry_form",
        "badge": "تواصل مع فريق صحصح",
        "quick_badge": "نموذج استشارة سريع",
        "title": "خلينا نفهم احتياجك.",
        "description": "املأ النموذج بالتفاصيل التي تناسبك. يمكنك السؤال عن النظام، الوحدات، الأسعار أو طريقة ملاءمته لعملك.",
        "form_header": {
            "step": "01",
            "title": "أرسل استفسارك",
            "subtitle": "الحقول المعلمة بنجمة مطلوبة.",
            "quick_title": "أرسل استفسارك وسنعاود الاتصال بك فوراً"
        },
        "side_card": {
            "title": "رسالتك تبدأ الحوار",
            "description": "كلما شاركتنا معلومات أكثر عن نشاطك، أصبح من الأسهل توجيه النقاش إلى النقاط المهمة لك."
        },
        "info_notice": "تواصل مباشرة عبر النموذج أو عبر الواتساب وسيتم الرد عليك في أسرع وقت.",
        "bottom_link": {
            "label": "استكشف القطاعات التي يخدمها صحصح",
            "url": "/sectors"
        },
        "submit_button_label": "إرسال الاستفسار والتواصل عبر الواتساب",
        "secondary_submit_label": "إرسال الاستفسار",
        "whatsapp_phone": "+20 12 88863631",
        "whatsapp_number_clean": "201288863631",
        "whatsapp_template": "انا اسمى {name} \nموضوع رسالتى هو {message}",
        "base_whatsapp_url": "https://wa.me/201288863631",
        "whatsapp_qr_code_url": "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https%3A%2F%2Fwa.me%2F201288863631",
        "inquiry_types": [
            "استفسار عام",
            "طلب عرض توضيحي (Demo)",
            "الأسعار والباقات",
            "الدعم الفني"
        ],
        "fields": [
            {
                "key": "name",
                "label": "الاسم الكامل",
                "placeholder": "اكتب اسمك الكامل",
                "type": "text",
                "required": true,
                "in_quick_form": true
            },
            {
                "key": "phone",
                "label": "رقم الهاتف / الواتساب",
                "placeholder": "مثال: 01012345678",
                "type": "tel",
                "required": true,
                "in_quick_form": true
            },
            {
                "key": "message",
                "label": "تفاصيل الاستفسار / الرسالة",
                "placeholder": "اكتب استفسارك أو تفاصيل نشاطك (اختياري)...",
                "type": "textarea",
                "required": false,
                "in_quick_form": true
            }
        ],
        "image": null
    }
}
```

- **`404`** — Contact inquiry form not found or inactive

```json
{
    "status": "error",
    "message": "Contact inquiry form not found."
}
```

### `POST /api/contact/inquiry` — إرسال استفسار جديد وتجهيز رابط ورمز QR للواتساب (Contact Us — Submit Inquiry)

- **Method**: `POST`
- **Path**: `/api/contact/inquiry`
- **Auth Required**: No (Public)
- **Description**: Validate and store a ContactInquiry record, render the configured WhatsApp template from the contact inquiry_form section, and return the WhatsApp direct URL and QR code URL.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `name` | `string` | Yes | — | — | `أحمد محمد` |
| `phone` | `string` | Yes | — | — | `01012345678` |
| `message` | `string | null` | No | — | — | `أرغب في معرفة باقات الاشتراك لثلاثة فروع.` |
| `email` | `string (email) | null` | No | — | — | `ahmed@example.com` |
| `business_name` | `string | null` | No | — | — | `شركة النجاح للتجارة` |
| `inquiry_type` | `string | null` | No | — | — | `طلب عرض توضيحي (Demo)` |
| `subject` | `string | null` | No | — | — | `طلب تجربة نظام صحصح` |

```json
{
    "name": "أحمد محمد",
    "phone": "01012345678",
    "message": "أرغب في معرفة باقات الاشتراك لثلاثة فروع.",
    "email": "ahmed@example.com",
    "business_name": "شركة النجاح للتجارة",
    "inquiry_type": "طلب عرض توضيحي (Demo)",
    "subject": "طلب تجربة نظام صحصح"
}
```

**Responses**

- **`201`** — Inquiry stored and WhatsApp link generated

```json
{
    "status": "success",
    "message": "تم استلام رسالتك وتجهيز رابط التواصل عبر الواتساب بنجاح.",
    "data": {
        "id": 1,
        "name": "أحمد محمد",
        "phone": "01012345678",
        "message": "أرغب في معرفة باقات الاشتراك لثلاثة فروع.",
        "email": "ahmed@example.com",
        "business_name": "شركة النجاح للتجارة",
        "inquiry_type": "طلب عرض توضيحي (Demo)",
        "subject": "طلب تجربة نظام صحصح",
        "formatted_message": "انا اسمى أحمد محمد \nموضوع رسالتى هو أرغب في معرفة باقات الاشتراك لثلاثة فروع.",
        "whatsapp_phone": "+20 12 88863631",
        "whatsapp_url": "https://wa.me/201288863631?text=%D8%A7%D9%86%D8%A7%20%D8%A7%D8%B3%D9%85%D9%89%20%D8%A3%D8%AD%D9%85%D8%AF%20%D9%85%D8%AD%D9%85%D8%AF%20%0A%D9%85%D9%88%D8%B6%D9%88%D8%B9%20%D8%B1%D8%B3%D8%A7%D9%84%D8%AA%D9%89%20%D9%87%D9%88%20%D8%A3%D8%B1%D8%BA%D8%A8%20%D9%81%D9%8A%20%D9%85%D8%B9%D8%B1%D9%81%D8%A9%20%D8%A8%D8%A7%D9%82%D8%A7%D8%AA%20%D8%A7%D9%84%D8%A7%D8%B4%D8%AA%D8%B1%D8%A7%D9%83%20%D9%84%D8%AB%D9%84%D8%A7%D8%AB%D8%A9%20%D9%81%D8%B1%D9%88%D8%B9.",
        "whatsapp_qr_code_url": "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https%3A%2F%2Fwa.me%2F201288863631%3Ftext%3D..."
    }
}
```

- **`422`** — Validation error

```json
{
    "message": "The name field is required. (and 1 more error)",
    "errors": {
        "name": [
            "The name field is required."
        ],
        "phone": [
            "The phone field is required."
        ]
    }
}
```

### `GET /api/contact/cta` — بيانات قسم الأسئلة الشائعة والدعوة لاتخاذ إجراء في صفحة تواصل معنا (Contact Us — CTA / FAQ Section)

- **Method**: `GET`
- **Path**: `/api/contact/cta`
- **Auth Required**: No (Public)
- **Description**: Return the active Contact Us CTA section payload ("إجابات قبل أن تبدأ — أسئلة شائعة") including badge, title, description, cta link, default_item_key, numbered FAQ accordion items (question, answer, is_default, image), and section image URL (resolved via asset() when stored, preserving http/https URLs, or null when unset). Returns 404 if the contact page or cta section is missing or inactive.

**Request Body**: _None_

**Responses**

- **`200`** — Contact Us CTA payload

```json
{
    "status": "success",
    "data": {
        "id": 35,
        "page_slug": "contact",
        "section_key": "cta",
        "badge": "إجابات قبل أن تبدأ",
        "title": "أسئلة شائعة",
        "description": "إليك إجابات مختصرة عن التواصل وما يمكنك استكشافه الآن.",
        "cta": {
            "label": "شاهد المميزات بالتفصيل",
            "url": "/features"
        },
        "image": "http://localhost/storage/page-sections/contact-cta.png",
        "default_item_key": "how-to-contact",
        "items": [
            {
                "key": "how-to-contact",
                "question": "كيف أتواصل مع فريق صحصح؟",
                "answer": "يمكنك إرسال رسالتك مباشرة عبر نموذج التواصل في هذه الصفحة، أو التواصل عبر البريد الإلكتروني والهاتف المسجلين في بيانات المنصة، وسيرد عليك فريقنا خلال ساعات العمل.",
                "is_default": true,
                "image": null
            },
            {
                "key": "request-demo",
                "question": "هل أستطيع طلب عرض توضيحي؟",
                "answer": "نعم، يمكنك اختيار طلب عرض توضيحي من نموذج التواصل وتحديد اسم النشاط وعدد الفروع، وسيقوم فريقنا بترتيب عرض عملي يناسب احتياجك.",
                "is_default": false,
                "image": null
            },
            {
                "key": "message-details",
                "question": "ما المعلومات التي أكتبها في الرسالة؟",
                "answer": "يفضل كتابة اسمك، وسيلة التواصل المناسبة (البريد الإلكتروني أو الهاتف)، طبيعة نشاطك التجاري، وأي وحدة أو استفسار ترغب في معرفته لنتمكن من مساعدتك بأسرع وقت.",
                "is_default": false,
                "image": null
            }
        ]
    }
}
```

- **`404`** — Contact CTA not found or inactive

```json
{
    "status": "error",
    "message": "Contact CTA not found."
}
```

---

## Comments & Reviews

التعليقات والتقييمات — جلب التعليقات المعتمدة، إرسال تعليق جديد يخضع لمراجعة الإدارة، إرسال/تحديث تقييم النجوم (1-5)، وملخص التقييمات. عمليات الإرسال تتطلب Bearer Token (Sanctum) وتحقق Cloudflare Turnstile عبر الحقل cf_turnstile_response (أو captcha_token).

### `GET /api/comments` — جلب التعليقات المعتمدة (Approved Comments)

- **Method**: `GET`
- **Path**: `/api/comments`
- **Auth Required**: No (Public)
- **Description**: Public endpoint. Returns only comments whose status is approved, ordered from newest to oldest. Pending and rejected comments are never exposed.

**Request Body**: _None_

**Responses**

- **`200`** — Approved comments

```json
{
    "status": "success",
    "data": [
        {
            "id": 3,
            "author_name": "أحمد محمد",
            "body": "النظام سريع وسهل الاستخدام، أنصح به.",
            "status": "approved",
            "approved_at": "2026-11-30T12:00:00.000000Z",
            "created_at": "2026-11-30T11:30:00.000000Z"
        }
    ]
}
```

### `POST /api/comments` — إرسال تعليق جديد (يتطلب Bearer Token وتحقق Turnstile)

- **Method**: `POST`
- **Path**: `/api/comments`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Requires a valid Sanctum bearer token and Cloudflare Turnstile verification. The comment is stored with status=pending and approved_at=null until a Filament admin approves it in /admin.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `body` | `string` | Yes | maxLength: 2000 | — | `النظام سريع وسهل الاستخدام، أنصح به.` |
| `author_name` | `string | null` | No | maxLength: 255 | — | `أحمد محمد` |
| `cf_turnstile_response` | `string` | Yes | — | Cloudflare Turnstile token (captcha_token is accepted as an alias) | `0xxxxxx...` |
| `captcha_token` | `string | null` | No | — | Alias of cf_turnstile_response | `0xxxxxx...` |

```json
{
    "body": "النظام سريع وسهل الاستخدام، أنصح به.",
    "author_name": "أحمد محمد",
    "cf_turnstile_response": "0xxxxxx...",
    "captcha_token": "0xxxxxx..."
}
```

**Responses**

- **`201`** — Comment queued for moderation

```json
{
    "status": "success",
    "message": "تم استلام تعليقك، وسيظهر بعد مراجعة الإدارة.",
    "data": {
        "id": 4,
        "author_name": "أحمد محمد",
        "body": "النظام سريع وسهل الاستخدام، أنصح به.",
        "status": "pending",
        "approved_at": null,
        "created_at": "2026-11-30T13:00:00.000000Z"
    }
}
```

- **`401`** — Missing or invalid Sanctum token

```json
{
    "message": "Unauthenticated."
}
```

- **`422`** — Turnstile verification failed or validation error

```json
{
    "status": "error",
    "message": "فشل التحقق من أنك لست روبوت (Cloudflare Turnstile).",
    "errors": {
        "cf_turnstile_response": [
            "فشل التحقق الأمني، يرجى المحاولة مرة أخرى."
        ]
    }
}
```

### `POST /api/reviews` — إرسال أو تحديث تقييم النجوم (يتطلب Bearer Token وتحقق Turnstile)

- **Method**: `POST`
- **Path**: `/api/reviews`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Requires a valid Sanctum bearer token and Cloudflare Turnstile verification. Creates or updates the authenticated user's rating (1-5 stars, optional comment) and returns the refreshed rating summary.

**Request Body** (Required)

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `rating` | `integer` | Yes | min: 1; max: 5 | — | `5` |
| `comment` | `string | null` | No | maxLength: 1500 | — | `تجربة ممتازة لفريقنا.` |
| `author_name` | `string | null` | No | maxLength: 255 | — | `أحمد محمد` |
| `cf_turnstile_response` | `string` | Yes | — | Cloudflare Turnstile token (captcha_token is accepted as an alias) | `0xxxxxx...` |
| `captcha_token` | `string | null` | No | — | Alias of cf_turnstile_response | `0xxxxxx...` |

```json
{
    "rating": 5,
    "comment": "تجربة ممتازة لفريقنا.",
    "author_name": "أحمد محمد",
    "cf_turnstile_response": "0xxxxxx...",
    "captcha_token": "0xxxxxx..."
}
```

**Responses**

- **`201`** — Review saved or updated with the latest summary

```json
{
    "status": "success",
    "message": "تم حفظ تقييمك بنجاح.",
    "data": {
        "review": {
            "id": 2,
            "author_name": "أحمد محمد",
            "rating": 5,
            "comment": "تجربة ممتازة لفريقنا.",
            "created_at": "2026-11-30T13:05:00.000000Z"
        },
        "summary": {
            "average_rating": 4.5,
            "total_reviews": 2,
            "stars_breakdown": {
                "5": 1,
                "4": 1,
                "3": 0,
                "2": 0,
                "1": 0
            }
        }
    }
}
```

- **`401`** — Missing or invalid Sanctum token

```json
{
    "message": "Unauthenticated."
}
```

- **`422`** — Turnstile verification failed or invalid rating

```json
{
    "status": "error",
    "message": "فشل التحقق من أنك لست روبوت (Cloudflare Turnstile).",
    "errors": {
        "cf_turnstile_response": [
            "فشل التحقق الأمني، يرجى المحاولة مرة أخرى."
        ]
    }
}
```

### `GET /api/reviews` — ملخص التقييمات وقائمة التقييمات المعتمدة (Rating Summary)

- **Method**: `GET`
- **Path**: `/api/reviews`
- **Auth Required**: No (Public)
- **Description**: Public endpoint. Returns the average rating, total number of approved reviews, a 5-to-1 star breakdown, and the approved reviews list.

**Request Body**: _None_

**Responses**

- **`200`** — Star rating summary and approved reviews

```json
{
    "status": "success",
    "data": {
        "average_rating": 4.5,
        "total_reviews": 2,
        "stars_breakdown": {
            "5": 1,
            "4": 1,
            "3": 0,
            "2": 0,
            "1": 0
        },
        "reviews": [
            {
                "id": 2,
                "author_name": "أحمد محمد",
                "rating": 5,
                "comment": "تجربة ممتازة لفريقنا.",
                "created_at": "2026-11-30T13:05:00.000000Z"
            }
        ]
    }
}
```

---

## profile_user

ملف المستخدم الشخصي (User Profile) — عرض وتحديث بيانات المستخدم الحالي (الصورة الشخصية photo، الاسم name، البريد الإلكتروني email، رقم الهاتف phone، المدينة city، الدولة country) وحذف الصورة الشخصية. تتطلب Bearer Token (Sanctum).

### `GET /api/profile-user` — عرض بيانات الملف الشخصي للمستخدم الحالي (Get User Profile)

- **Method**: `GET`
- **Path**: `/api/profile-user`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Return the authenticated user profile containing photo, name, email, phone, city, and country. Requires a valid Sanctum Bearer token.

**Request Body**: _None_

**Responses**

- **`200`** — Authenticated user profile

```json
{
    "status": "success",
    "data": {
        "id": 2,
        "photo": "http://localhost/storage/users/photos/avatar.jpg",
        "name": "أحمد علي",
        "email": "ahmed.erp@gmail.com",
        "phone": "01012345678",
        "city": "القاهرة",
        "country": "مصر",
        "email_verified_at": "2026-11-28T13:32:00+00:00",
        "created_at": "2026-11-28T13:30:00+00:00",
        "updated_at": "2026-12-03T10:30:00+00:00"
    }
}
```

- **`401`** — Missing or invalid Sanctum Bearer token

```json
{
    "message": "Unauthenticated."
}
```

### `POST /api/profile-user` — تحديث بيانات الملف الشخصي للمستخدم (Update User Profile)

- **Method**: `POST`
- **Path**: `/api/profile-user`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Update the authenticated user profile fields (photo, name, email, phone, city, country). Supports multipart/form-data (for uploading a photo file) as well as application/json (for updating text fields or clearing photo with null). Also accepts PUT/PATCH requests.

**Request Body** (Optional)

- **Content-Type**: `multipart/form-data`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `photo` | `string (binary) | null` | No | — | Profile photo image (jpg, jpeg, png, webp, max 2MB) | — |
| `name` | `string` | No | minLength: 2; maxLength: 255 | — | `أحمد علي` |
| `email` | `string (email)` | No | maxLength: 255 | — | `ahmed.erp@gmail.com` |
| `phone` | `string | null` | No | minLength: 6; maxLength: 50 | — | `01012345678` |
| `city` | `string | null` | No | maxLength: 120 | — | `القاهرة` |
| `country` | `string | null` | No | maxLength: 120 | — | `مصر` |

- **Content-Type**: `application/json`

| Field | Type | Required | Constraints | Description | Example |
|---|---|---|---|---|---|
| `photo` | `string | null` | No | — | Pass null to remove current photo | `null` |
| `name` | `string` | No | minLength: 2; maxLength: 255 | — | `أحمد علي` |
| `email` | `string (email)` | No | maxLength: 255 | — | `ahmed.erp@gmail.com` |
| `phone` | `string | null` | No | minLength: 6; maxLength: 50 | — | `01012345678` |
| `city` | `string | null` | No | maxLength: 120 | — | `القاهرة` |
| `country` | `string | null` | No | maxLength: 120 | — | `مصر` |

```json
{
    "photo": null,
    "name": "أحمد علي",
    "email": "ahmed.erp@gmail.com",
    "phone": "01012345678",
    "city": "القاهرة",
    "country": "مصر"
}
```

**Responses**

- **`200`** — User profile updated successfully

```json
{
    "status": "success",
    "message": "تم تحديث بيانات الملف الشخصي بنجاح.",
    "data": {
        "id": 2,
        "photo": "http://localhost/storage/users/photos/avatar.jpg",
        "name": "أحمد علي",
        "email": "ahmed.erp@gmail.com",
        "phone": "01012345678",
        "city": "القاهرة",
        "country": "مصر",
        "email_verified_at": "2026-11-28T13:32:00+00:00",
        "created_at": "2026-11-28T13:30:00+00:00",
        "updated_at": "2026-12-03T10:35:00+00:00"
    }
}
```

- **`401`** — Missing or invalid Sanctum Bearer token

```json
{
    "message": "Unauthenticated."
}
```

- **`422`** — Validation error (e.g. duplicate email or invalid photo)

```json
{
    "message": "The email has already been taken.",
    "errors": {
        "email": [
            "The email has already been taken."
        ]
    }
}
```

### `DELETE /api/profile-user/photo` — حذف الصورة الشخصية للمستخدم (Delete User Profile Photo)

- **Method**: `DELETE`
- **Path**: `/api/profile-user/photo`
- **Auth Required**: Yes (`Authorization: Bearer <token>`)
- **Description**: Remove the authenticated user profile photo from storage and reset photo to null.

**Request Body**: _None_

**Responses**

- **`200`** — Profile photo removed

```json
{
    "status": "success",
    "message": "تم حذف الصورة الشخصية بنجاح.",
    "data": {
        "id": 2,
        "photo": null,
        "name": "أحمد علي",
        "email": "ahmed.erp@gmail.com",
        "phone": "01012345678",
        "city": "القاهرة",
        "country": "مصر",
        "email_verified_at": "2026-11-28T13:32:00+00:00",
        "created_at": "2026-11-28T13:30:00+00:00",
        "updated_at": "2026-12-03T10:36:00+00:00"
    }
}
```

- **`401`** — Missing or invalid Sanctum Bearer token

```json
{
    "message": "Unauthenticated."
}
```
