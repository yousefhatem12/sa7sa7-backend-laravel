<?php

namespace App\Models;

use App\Services\WhatsBotService;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'label',
        'type',
        'value',
    ];

    /**
     * Default WhatsBots settings definitions with config/.env fallbacks.
     *
     * @return array<int, array{key: string, group: string, label: string, type: string, value: ?string}>
     */
    public static function whatsBotDefinitions(): array
    {
        return [
            [
                'key' => 'whatsbot_enabled',
                'group' => 'whatsbot',
                'label' => 'تفعيل واتساب بوت (WhatsBots)',
                'type' => 'boolean',
                'value' => filter_var(config('services.whatsbot.enabled', true), FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
            ],
            [
                'key' => 'whatsbot_post_url',
                'group' => 'whatsbot',
                'label' => 'رابط الإرسال (WhatsBots POST URL)',
                'type' => 'url',
                'value' => filled(config('services.whatsbot.post_url')) ? (string) config('services.whatsbot.post_url') : null,
            ],
            [
                'key' => 'whatsbot_api_token',
                'group' => 'whatsbot',
                'label' => 'توكن المصادقة (WhatsBots API Token)',
                'type' => 'text',
                'value' => filled(config('services.whatsbot.api_token')) ? (string) config('services.whatsbot.api_token') : null,
            ],
            [
                'key' => 'whatsbot_sender_phone',
                'group' => 'whatsbot',
                'label' => 'رقم المرسل (WhatsBots Sender Phone)',
                'type' => 'text',
                'value' => filled(config('services.whatsbot.sender_phone')) ? (string) config('services.whatsbot.sender_phone') : null,
            ],
            [
                'key' => 'whatsbot_otp_template',
                'group' => 'whatsbot',
                'label' => 'قالب رسالة رمز التحقق (OTP Template)',
                'type' => 'textarea',
                'value' => (string) (config('services.whatsbot.otp_template') ?: WhatsBotService::DEFAULT_OTP_TEMPLATE),
            ],
            [
                'key' => 'whatsbot_welcome_template',
                'group' => 'whatsbot',
                'label' => 'قالب رسالة الترحيب (Welcome Template)',
                'type' => 'textarea',
                'value' => (string) (config('services.whatsbot.welcome_template') ?: WhatsBotService::DEFAULT_WELCOME_TEMPLATE),
            ],
        ];
    }

    /**
     * Ensure all WhatsBots setting records exist in the database without overwriting admin edits.
     */
    public static function ensureWhatsBotDefaults(): void
    {
        foreach (self::whatsBotDefinitions() as $definition) {
            self::firstOrCreate(
                ['key' => $definition['key']],
                $definition
            );
        }
    }
}
