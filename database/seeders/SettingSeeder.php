<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'group' => 'general',
                'label' => 'اسم المنصة',
                'type' => 'text',
                'value' => 'صحصح ERP',
            ],
            [
                'key' => 'site_tagline',
                'group' => 'general',
                'label' => 'الشعار النصي',
                'type' => 'text',
                'value' => 'نظام سحابي متكامل لإدارة الأعمال والموارد',
            ],
            [
                'key' => 'default_currency',
                'group' => 'general',
                'label' => 'العملة الافتراضية',
                'type' => 'text',
                'value' => 'EGP',
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'label' => 'البريد الإلكتروني للتواصل',
                'type' => 'email',
                'value' => 'info@sa7sa7.com',
            ],
            [
                'key' => 'contact_phone',
                'group' => 'contact',
                'label' => 'رقم الهاتف',
                'type' => 'text',
                'value' => '+20 100 000 0000',
            ],
            [
                'key' => 'contact_whatsapp',
                'group' => 'contact',
                'label' => 'رقم الواتساب',
                'type' => 'text',
                'value' => '+20 100 000 0000',
            ],
            [
                'key' => 'contact_address',
                'group' => 'contact',
                'label' => 'العنوان',
                'type' => 'textarea',
                'value' => 'القاهرة، مصر',
            ],
            [
                'key' => 'social_linkedin',
                'group' => 'social',
                'label' => 'رابط لينكدإن',
                'type' => 'url',
                'value' => 'https://linkedin.com/company/sa7sa7',
            ],
            [
                'key' => 'social_youtube',
                'group' => 'social',
                'label' => 'رابط يوتيوب',
                'type' => 'url',
                'value' => 'https://youtube.com/@sa7sa7',
            ],
            [
                'key' => 'seo_default_title',
                'group' => 'seo',
                'label' => 'العنوان الافتراضي لمحركات البحث',
                'type' => 'text',
                'value' => 'صحصح ERP | نظام إدارة موارد الشركات السحابي',
            ],
            [
                'key' => 'seo_default_description',
                'group' => 'seo',
                'label' => 'الوصف الافتراضي لمحركات البحث',
                'type' => 'textarea',
                'value' => 'منظومة صحصح السحابية لإدارة المحاسبة والمخزون والمبيعات ونقاط البيع والموارد البشرية.',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
