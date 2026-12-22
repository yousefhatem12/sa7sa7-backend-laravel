# Sa7sa7 Backend (صحصح ERP)

**Production Website:** [https://sa7sa7.com/#home](https://sa7sa7.com/#home)  
**Interactive API Docs (Swagger UI):** `/api/documentation`  
**Admin Dashboard (Filament):** `/admin`

---

## Overview & Role of the Laravel Backend

`sa7sa7-backend` is the **Laravel 12** REST API and headless CMS backend powering the **Sa7sa7 (صحصح ERP)** platform. It serves as the single source of truth for:

- **Dynamic Landing & Marketing CMS:** Delivers structured content for every page and section of the frontend (Home, Advantages/Features, Modules, Solutions, Sectors, Pricing, Explain/User Guide, About Us, Contact Us, Tutorials, and Global Settings).
- **Authentication & User Accounts:** Manages user registration, 6-digit OTP verification (via Email and/or WhatsApp through WhatsBots), Sanctum Bearer token authentication, and user profile management (including avatar uploads).
- **Lead Capture & WhatsApp Integration:** Handles contact messages, demo/custom-plan requests, and WhatsApp inquiry generation (with pre-formatted `wa.me` links and QR codes), plus an incoming WhatsBots flow webhook (`/api/whatsapp/flow-handler`).
- **Community Moderation:** Collects authenticated user comments and star ratings (1–5) protected by **Cloudflare Turnstile**, with admin moderation before public display.
- **Performance Caching:** Caches public `GET /api/*` responses server-side (`api.cache.public` middleware, default TTL `300s`) with `X-Sa7sa7-Cache: HIT|MISS` headers and automatic cache-version invalidation whenever CMS content is updated.

### Tech Stack

- **PHP:** `^8.2`
- **Framework:** Laravel `^12.0`
- **Admin Panel:** Filament `^3.2` + Filament Shield `^3.3` (role-based access control)
- **API Auth:** Laravel Sanctum `^4.5` (Bearer Tokens)
- **API Documentation:** L5-Swagger (`darkaonline/l5-swagger` `^12.0`, OpenAPI 3.0)

---

## Admin Dashboard (Filament `/admin`)

The administration panel is built with **Filament 3** (`app/Providers/Filament/AdminPanelProvider.php`) using a forced dark theme with custom **صحصح** brand colors (gold/amber primary accents on deep navy/slate surfaces) and **Filament Shield** for granular role & permission management.

### Dashboard Resources by Navigation Group

| Navigation Group | Resource | Model | Purpose |
|---|---|---|---|
| **إدارة المحتوى** | `PageResource` | `Page` | Manage site pages (`home`, `advantages`, `solutions`, `sectors`, `pricing`, `explain`, `about`, `contact`, etc.) and their sections via `SectionsRelationManager`. |
| **إدارة المحتوى** | `PageSectionResource` | `PageSection` | Manage individual page sections, ordering, active status, JSON payloads, and media. |
| **منظومة صحصح** | `ModuleResource` | `Module` | Manage the ERP modules, codes, slugs, connections, and featured flags. |
| **منظومة صحصح** | `FeatureResource` | `Feature` | Manage system features linked to modules. |
| **منظومة صحصح** | `SolutionResource` | `Solution` | Manage business solutions and workflow steps. |
| **منظومة صحصح** | `SectorResource` | `Sector` | Manage served industry sectors (retail, wholesale, restaurants, contracting, manufacturing, etc.). |
| **الأسعار والتدريب** | `PricingPlanResource` | `PricingPlan` | Manage monthly/annual subscription plans and features. |
| **الأسعار والتدريب** | `TutorialResource` | `Tutorial` | Manage videos, articles, and user guides linked to modules. |
| **التواصل والإعدادات** | `ContactMessageResource` | `ContactMessage` | View and manage contact form submissions (`contact`, `demo_request`, `custom_plan`). |
| **التواصل والإعدادات** | `ContactInquiryResource` | `ContactInquiry` | View and track WhatsApp-routed contact inquiries. |
| **التواصل والإعدادات** | `SettingResource` | `Setting` | Manage grouped global settings (general, contact info, social links, SEO, branding). |
| **Comments & Reviews** | `CommentResource` | `Comment` | Moderate user comments (`pending`, `approved`, `rejected`). |
| **Comments & Reviews** | `ReviewResource` | `Review` | Moderate user star ratings (1–5) and review text. |
| **Filament Shield** | Roles & Permissions | Spatie Permission | Manage admin roles and resource-level permissions. |

---

## API Conventions

- **Base Prefix:** `/api`
- **Headers:** Always send `Accept: application/json`. For protected routes, include `Authorization: Bearer <token>`.
- **Caching:** Public `GET` endpoints return `X-Sa7sa7-Cache: HIT|MISS` and `Cache-Control: public, s-maxage=300, max-age=0, must-revalidate`. Send `X-API-Cache-Bypass: 1` to bypass cache during debugging.
- **Standard Error Responses:**
  - `401 Unauthorized`: `{"message": "Unauthenticated."}`
  - `404 Not Found`: `{"status": "error", "message": "..."}`
  - `422 Unprocessable Entity`: `{"message": "...", "errors": {...}}` or `{"status": "error", "code": "...", "message": "..."}`
  - `429 Too Many Requests`: Rate limit exceeded (`/api/auth/resend-otp` at 5/min, `/api/contact-messages` at 10/min).

> For full sample payloads of every CMS section, see [`endpoints.md`](./endpoints.md) and [`frontend_endpoint_explain.md`](./frontend_endpoint_explain.md).

---

## API Endpoints Reference

### 1. Authentication & OTP (`/api/auth/*`)

#### `POST /api/auth/register`
- **Auth:** Public
- **Description:** Register a new unverified user and send a 6-digit OTP (valid for 10 minutes) via `email`, `whatsapp`, or `both`.
- **Request (`application/json`):**
```json
{
  "name": "أحمد علي",
  "email": "ahmed.erp@gmail.com",
  "phone": "01012345678",
  "channel": "whatsapp",
  "password": "SecretPass123!"
}
```
  - `name` (required, string, 2–255), `email` (required, unique email), `password` (required, min 8), `channel` (optional: `email | whatsapp | both`; defaults to `both` if `phone` is provided, else `email`), `phone` (required if `channel` is `whatsapp` or `both`).
- **Response (`201 Created`):**
```json
{
  "status": "success",
  "message": "تم إنشاء الحساب وإرسال رمز التحقق عبر واتساب.",
  "data": {
    "user": { "id": 2, "name": "أحمد علي", "email": "ahmed.erp@gmail.com", "phone": "01012345678", "email_verified_at": null, "created_at": "2026-11-28T13:30:00+00:00" },
    "channel": "whatsapp",
    "whatsapp_dispatched": true,
    "otp_expires_in_minutes": 10
  }
}
```

#### `POST /api/auth/verify-otp`
- **Auth:** Public
- **Description:** Verify the 6-digit OTP (by `email` or `phone`), activate the account, send a WhatsApp welcome message if phone exists, and issue a Sanctum Bearer token.
- **Request (`application/json`):**
```json
{
  "email": "ahmed.erp@gmail.com",
  "otp": "482910"
}
```
  - Requires `otp` (6 digits) and at least one of `email` or `phone`.
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم تفعيل الحساب بنجاح.",
  "data": {
    "token": "1|sanctum_plain_text_token_example",
    "token_type": "Bearer",
    "whatsapp_welcome_dispatched": true,
    "user": { "id": 2, "name": "أحمد علي", "email": "ahmed.erp@gmail.com", "phone": "01012345678", "email_verified_at": "2026-11-28T13:32:00+00:00" }
  }
}
```
- **Errors (`422`):** `INVALID_OTP`, `OTP_EXPIRED`.

#### `POST /api/auth/resend-otp`
- **Auth:** Public (Rate limit: `5/min`)
- **Description:** Generate and dispatch a fresh 6-digit OTP for an unverified user.
- **Request (`application/json`):**
```json
{
  "phone": "01012345678",
  "channel": "whatsapp"
}
```
  - Requires at least one of `email` or `phone`; `channel` optional (`email | whatsapp | both`).
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم إرسال رمز تحقق جديد عبر واتساب.",
  "data": { "channel": "whatsapp", "whatsapp_dispatched": true, "otp_expires_in_minutes": 10 }
}
```
- **Errors:** `404` (`USER_NOT_FOUND`), `422` (`ALREADY_VERIFIED`, `PHONE_REQUIRED`), `429`.

#### `POST /api/auth/login`
- **Auth:** Public
- **Description:** Authenticate a verified user and return a Sanctum Bearer token.
- **Request (`application/json`):**
```json
{
  "email": "ahmed.erp@gmail.com",
  "password": "SecretPass123!"
}
```
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم تسجيل الدخول بنجاح.",
  "data": {
    "token": "2|sanctum_plain_text_token_example",
    "token_type": "Bearer",
    "user": { "id": 2, "name": "أحمد علي", "email": "ahmed.erp@gmail.com", "phone": "01012345678" }
  }
}
```
- **Errors:** `401` (`INVALID_CREDENTIALS`), `403` (`OTP_NOT_VERIFIED`).

#### `POST /api/auth/logout`
- **Auth:** `Bearer <token>`
- **Request:** No body.
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم تسجيل الخروج بنجاح."
}
```

#### `GET /api/auth/me`
- **Auth:** `Bearer <token>`
- **Request:** No body.
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "data": {
    "user": { "id": 2, "name": "أحمد علي", "email": "ahmed.erp@gmail.com", "phone": "01012345678", "email_verified_at": "2026-11-28T13:32:00+00:00" }
  }
}
```

---

### 2. User Profile (`/api/profile-user`)

#### `GET /api/profile-user`
- **Auth:** `Bearer <token>`
- **Request:** No body.
- **Response (`200 OK`):**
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

#### `POST | PUT | PATCH /api/profile-user`
- **Auth:** `Bearer <token>`
- **Description:** Update authenticated user profile fields. Supports `multipart/form-data` (for uploading `photo`: `jpg,jpeg,png,webp`, max `2MB`) or `application/json` (pass `"photo": null` to clear).
- **Request:**
```json
{
  "name": "أحمد علي",
  "email": "ahmed.erp@gmail.com",
  "phone": "01012345678",
  "city": "القاهرة",
  "country": "مصر"
}
```
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم تحديث بيانات الملف الشخصي بنجاح.",
  "data": { "id": 2, "photo": "...", "name": "أحمد علي", "email": "ahmed.erp@gmail.com", "phone": "01012345678", "city": "القاهرة", "country": "مصر" }
}
```

#### `DELETE /api/profile-user/photo`
- **Auth:** `Bearer <token>`
- **Request:** No body.
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "message": "تم حذف الصورة الشخصية بنجاح.",
  "data": { "id": 2, "photo": null, "name": "أحمد علي", "email": "ahmed.erp@gmail.com" }
}
```

---

### 3. WhatsBots Flow Webhook (`/api/whatsapp/flow-handler`)

#### `POST /api/whatsapp/flow-handler`
- **Auth:** Public (Webhook for WhatsBots Make Request nodes)
- **Description:** Resolves `type` (`otp | welcome | auto`) or detects intent from `message`, issues a 6-digit OTP when needed, and returns a formatted `reply_message`.
- **Request (`application/json`):**
```json
{
  "phone": "201012345678",
  "name": "أحمد علي",
  "message": "ارسل كود التحقق",
  "type": "auto"
}
```
  - `phone` (required, string), `name` (optional), `message` (optional), `type` (optional: `otp | welcome | auto`).
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "type": "otp",
  "reply_message": "كود التحقق الخاص بك في منظومة صحصح هو: 482910 (صالح لمدة 10 دقائق)",
  "data": { "phone": "201012345678", "name": "أحمد علي", "expires_in_minutes": 10, "user_matched": true }
}
```

---

### 4. Home Page (`/api/home/*`)

All Home Page endpoints are **Public `GET`** routes (cached via `api.cache.public`, no request body).

| Method | Endpoint | Request Params | Response (`200 OK`) |
|---|---|---|---|
| `GET` | `/api/home` | None | `{"status": "success", "data": { hero, modules_hub, modules_showcase, workflow_sync, sectors_showcase, why_sa7sa7, tech_security, page, modules, solutions, sectors, pricing_plans, settings }}` |
| `GET` | `/api/home/hero` | None | `{"status": "success", "data": { id, section_key, badge, title, highlighted_text, description, image, primary_cta, secondary_cta, preview }}` |
| `GET` | `/api/home/modules-hub` | None | `{"status": "success", "data": { id, section_key, badge, title, subtitle, center_label, ai_callout, modules[] }}` |
| `GET` | `/api/home/modules-showcase` | None | `{"status": "success", "data": { id, section_key, title, subtitle, tabs[] }}` |
| `GET` | `/api/home/modules-showcase/{tabKey}` | Path: `tabKey` (e.g. `sales`) | `{"status": "success", "data": { key, tab_label, title, image, image_url, features... }}` (`404` if missing) |
| `GET` | `/api/home/workflow-sync` | None | `{"status": "success", "data": { id, section_key, badge, title, subtitle, default_flow, flows[] }}` |
| `GET` | `/api/home/workflow-sync/{flowKey}` | Path: `flowKey` (e.g. `sales`) | `{"status": "success", "data": { key, tab_label, is_default, steps[] }}` (`404` if missing) |
| `GET` | `/api/home/sectors-showcase` | None | `{"status": "success", "data": { id, section_key, badge, title, subtitle, sectors[] }}` |
| `GET` | `/api/home/sectors-showcase/{sectorKey}` | Path: `sectorKey` (e.g. `retail-stores`) | `{"status": "success", "data": { key, slug, name, preview_title, image, ... }}` (`404` if missing) |
| `GET` | `/api/home/why-sa7sa7` | None | `{"status": "success", "data": { id, section_key, badge, title, cta, items[] }}` |
| `GET` | `/api/home/tech-security` | None | `{"status": "success", "data": { id, section_key, badge, title, subtitle, visual_image, cta, items[] }}` |

---

### 5. Pages & Global Settings

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/pages/{slug}` | Public | Path: `slug` (`home`, `features`, `solutions`, `sectors`, `pricing`, `tutorials`, `about`, `contact`) | `{"status": "success", "data": { id, title, slug, hero_title, hero_image, sections[] }}` (`404` if inactive/missing) |
| `GET` | `/api/settings` | Public | None | `{"status": "success", "data": { general: {...}, contact: {...}, social: {...}, seo: {...}, ... }}` |

---

### 6. Advantages / Features & Modules

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/advantages/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image, ... }}` |
| `GET` | `/api/advantages/units` | Public | Query: `category` (optional: `all \| sales-customers \| inventory-purchasing \| finance-reports \| admin-control`) | `{"status": "success", "data": { id, page_slug, section_key, categories[], units[] }}` |
| `GET` | `/api/advantages/units/{unitKey}` | Public | Path: `unitKey` | `{"status": "success", "data": { key, title, category, description, image, ... }}` (`404` if missing) |
| `GET` | `/api/advantages/units-linkage` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, subtitle, items[] }}` |
| `GET` | `/api/advantages/general-features` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, items[] }}` |
| `GET` | `/api/features` | Public | Query: `module_slug` (optional), `featured` (optional bool `1/true`) | `{"status": "success", "data": [ { id, title, description, module, is_featured, ... } ]}` |
| `GET` | `/api/modules` | Public | Query: `featured` (optional bool `1/true`) | `{"status": "success", "data": [ { id, code, name, slug, is_featured, ... } ]}` |
| `GET` | `/api/modules/{slug}` | Public | Path: `slug` (e.g. `accounting`) | `{"status": "success", "data": { id, code, name, slug, features[], tutorials[], ... }}` (`404` if missing) |

---

### 7. Solutions (`/api/solutions/*`)

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/solutions` | Public | None | `{"status": "success", "data": [ { id, title, slug, workflow_steps[], modules[], ... } ]}` |
| `GET` | `/api/solutions/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/solutions/by-activity` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, activities[] }}` |
| `GET` | `/api/solutions/by-activity/{activityKey}` | Public | Path: `activityKey` | `{"status": "success", "data": { key, title, description, workflows, ... }}` (`404` if missing) |
| `GET` | `/api/solutions/cta` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, cta, ... }}` |

---

### 8. Sectors (`/api/sectors/*`)

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/sectors` | Public | None | `{"status": "success", "data": [ { id, name, slug, description, features[], ... } ]}` |
| `GET` | `/api/sectors/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/sectors/served` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, sectors[] }}` |
| `GET` | `/api/sectors/served/{sectorKey}` | Public | Path: `sectorKey` | `{"status": "success", "data": { key, name, description, image, ... }}` (`404` if missing) |
| `GET` | `/api/sectors/details` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, sectors[] }}` |
| `GET` | `/api/sectors/details/{sectorKey}` | Public | Path: `sectorKey` | `{"status": "success", "data": { key, name, workflows, benefits, image, ... }}` (`404` if missing) |
| `GET` | `/api/sectors/cta` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, cta }}` |

---

### 9. Pricing (`/api/pricing/*`, `/api/pricing-plans`)

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/pricing-plans` | Public | None | `{"status": "success", "data": [ { id, name, slug, monthly_price, yearly_price, features[], ... } ]}` |
| `GET` | `/api/pricing/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/pricing/plans` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, plans[] }}` |
| `GET` | `/api/pricing/plans/{planKey}` | Public | Path: `planKey` | `{"status": "success", "data": { key, name, price, features[], ... }}` (`404` if missing) |
| `GET` | `/api/pricing/comparison` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, columns[], rows[] }}` |
| `GET` | `/api/pricing/faq` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, items[] }}` |
| `GET` | `/api/pricing/cta` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, cta }}` |

---

### 10. Explain / User Guide & Tutorials

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/explain/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/explain/topics` | Public | Query: `group` (optional: `all \| start-here \| operations-management \| tracking-administration`), `q` (optional search string) | `{"status": "success", "data": { id, page_slug, section_key, groups[], topics[] }}` |
| `GET` | `/api/explain/topics/{topicKey}` | Public | Path: `topicKey` (e.g. `sales`) | `{"status": "success", "data": { key, title, summary, steps[], cards[], tags[], callout, image }}` (`404` if missing) |
| `GET` | `/api/tutorials` | Public | Query: `module_slug` (optional), `type` (optional: `video \| article \| guide`), `featured` (optional bool `1/true`) | `{"status": "success", "data": [ { id, title, type, url, module, is_featured, ... } ]}` |

---

### 11. About Us (`/api/about/*`)

| Method | Endpoint | Auth | Request Params | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/about/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/about/our-story` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, content, image }}` |
| `GET` | `/api/about/our-vision` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, content, image }}` |
| `GET` | `/api/about/our-mission` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, content, image }}` |
| `GET` | `/api/about/values` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, items[] }}` |
| `GET` | `/api/about/cta` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, cta }}` |

---

### 12. Contact Us (`/api/contact/*`, `/api/contact-messages`)

| Method | Endpoint | Auth | Request | Response (`200 OK`) |
|---|---|---|---|---|
| `GET` | `/api/contact/hero` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, badge, title, description, image }}` |
| `GET` | `/api/contact/inquiry` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, whatsapp_phone, whatsapp_template, fields... }}` |
| `GET` | `/api/contact/cta` | Public | None | `{"status": "success", "data": { id, page_slug, section_key, title, items[] (FAQ accordion), cta }}` |

#### `POST /api/contact/inquiry`
- **Auth:** Public
- **Description:** Store a contact inquiry and generate a pre-filled `wa.me` WhatsApp URL + QR code URL.
- **Request (`application/json`):**
```json
{
  "name": "أحمد علي",
  "phone": "01012345678",
  "message": "أرغب في معرفة تفاصيل باقة النمو",
  "email": "ahmed@example.com",
  "business_name": "شركة النور",
  "inquiry_type": "sales",
  "subject": "استفسار مبيعات"
}
```
  - Required: `name`, `phone`. Optional: `message`, `email`, `business_name`, `inquiry_type`, `subject`.
- **Response (`201 Created`):**
```json
{
  "status": "success",
  "message": "تم استلام رسالتك وتجهيز رابط التواصل عبر الواتساب بنجاح.",
  "data": {
    "id": 1,
    "name": "أحمد علي",
    "phone": "01012345678",
    "formatted_message": "...",
    "whatsapp_phone": "+2010...",
    "whatsapp_url": "https://wa.me/2010...?text=...",
    "whatsapp_qr_code_url": "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=..."
  }
}
```

#### `POST /api/contact-messages`
- **Auth:** Public (Rate limit: `10/min`)
- **Description:** Submit a contact message, demo request, or custom plan request.
- **Request (`application/json`):**
```json
{
  "full_name": "أحمد علي",
  "email": "ahmed@example.com",
  "phone": "01012345678",
  "company_name": "شركة النور",
  "sector_name": "تجارة التجزئة",
  "request_type": "demo_request",
  "message": "نحتاج عرض توضيحي للنظام."
}
```
  - Required: `full_name`, `message`, and at least one of `email` or `phone`. `request_type`: `contact | demo_request | custom_plan` (defaults to `contact`).
- **Response (`201 Created`):**
```json
{
  "status": "success",
  "message": "تم استلام رسالتك بنجاح، سيتواصل معك فريقنا قريباً.",
  "data": { "id": 1, "full_name": "أحمد علي", "request_type": "demo_request", "status": "new" }
}
```

---

### 13. Comments & Reviews (`/api/comments`, `/api/reviews`)

#### `GET /api/comments`
- **Auth:** Public
- **Request:** No body.
- **Response (`200 OK`):**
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

#### `POST /api/comments`
- **Auth:** `Bearer <token>` + **Cloudflare Turnstile**
- **Description:** Submit a new comment (saved with `status: "pending"` until approved in Filament).
- **Request (`application/json`):**
```json
{
  "body": "تجربة رائعة مع نظام صحصح",
  "author_name": "أحمد محمد",
  "cf_turnstile_response": "0xxxxxx..."
}
```
  - `body` (required, max 2000), `author_name` (optional), `cf_turnstile_response` (or alias `captcha_token`, required).
- **Response (`201 Created`):**
```json
{
  "status": "success",
  "message": "تم استلام تعليقك، وسيظهر بعد مراجعة الإدارة.",
  "data": { "id": 4, "author_name": "أحمد محمد", "body": "تجربة رائعة مع نظام صحصح", "status": "pending", "approved_at": null }
}
```

#### `GET /api/reviews`
- **Auth:** Public
- **Request:** No body.
- **Response (`200 OK`):**
```json
{
  "status": "success",
  "data": {
    "average_rating": 4.5,
    "total_reviews": 2,
    "stars_breakdown": { "5": 1, "4": 1, "3": 0, "2": 0, "1": 0 },
    "reviews": [
      { "id": 2, "author_name": "أحمد محمد", "rating": 5, "comment": "تجربة ممتازة لفريقنا.", "created_at": "2026-11-30T13:05:00.000000Z" }
    ]
  }
}
```

#### `POST /api/reviews`
- **Auth:** `Bearer <token>` + **Cloudflare Turnstile**
- **Description:** Create or update the authenticated user's star rating (1–5) and optional comment.
- **Request (`application/json`):**
```json
{
  "rating": 5,
  "comment": "تجربة ممتازة لفريقنا.",
  "author_name": "أحمد محمد",
  "cf_turnstile_response": "0xxxxxx..."
}
```
- **Response (`201 Created`):**
```json
{
  "status": "success",
  "message": "تم حفظ تقييمك بنجاح.",
  "data": {
    "review": { "id": 2, "author_name": "أحمد محمد", "rating": 5, "comment": "تجربة ممتازة لفريقنا." },
    "summary": { "average_rating": 4.5, "total_reviews": 2, "stars_breakdown": { "5": 1, "4": 1, "3": 0, "2": 0, "1": 0 }, "reviews": [...] }
  }
}
```

---

## Local Development & Commands

```bash
# Initial setup (installs PHP & JS dependencies, copies .env, generates key, migrates, builds assets)
composer setup

# Run local dev server, queue listener, logs (pail), and Vite concurrently
composer dev

# Run test suite
composer test

# Regenerate Swagger / OpenAPI documentation
php artisan l5-swagger:generate
```
