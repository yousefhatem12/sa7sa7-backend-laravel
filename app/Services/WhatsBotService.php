<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsBotService
{
    public const DEFAULT_OTP_TEMPLATE = 'كود التحقق الخاص بك في منظومة صحصح هو: {otp} (صالح لمدة {minutes} دقائق)';

    public const DEFAULT_WELCOME_TEMPLATE = 'أهلاً بك يا {name} في منظومة صحصح لإدارة الأعمال! يسعدنا انضمامك إلينا.';

    /**
     * Send a WhatsApp text message through the configured WhatsBots (Needbots) POST endpoint.
     *
     * @param  array<string, mixed>  $extraPayload
     * @return array<string, mixed>
     */
    public function sendMessage(string $phone, string $message, array $extraPayload = []): array
    {
        $config = $this->resolveConfig();

        if (! $config['enabled']) {
            return [
                'ok' => false,
                'skipped' => true,
                'reason' => 'whatsbot_disabled',
                'message' => 'WhatsBots integration is disabled.',
            ];
        }

        if ($config['post_url'] === '') {
            Log::info('WhatsBotService skipped sending message because WHATSBOT_POST_URL is not set.');

            return [
                'ok' => false,
                'skipped' => true,
                'reason' => 'missing_post_url',
                'message' => 'WhatsBots POST endpoint URL is not configured yet.',
            ];
        }

        $normalizedPhone = $this->normalizePhone($phone);

        if ($normalizedPhone === '') {
            Log::warning('WhatsBotService skipped sending message because recipient phone is invalid.', [
                'raw_phone' => $phone,
            ]);

            return [
                'ok' => false,
                'skipped' => true,
                'reason' => 'invalid_phone',
                'message' => 'Invalid recipient phone number.',
            ];
        }

        $payload = array_merge(
            array_filter([
                'phone' => $normalizedPhone,
                'to' => $normalizedPhone,
                'message' => $message,
                'sender_phone' => $config['sender_phone'] !== ''
                    ? $this->normalizePhone($config['sender_phone'])
                    : null,
            ], static fn (mixed $value): bool => $value !== null && $value !== ''),
            $extraPayload
        );

        try {
            $request = Http::timeout(10)->acceptJson()->asJson();

            if ($config['api_token'] !== '') {
                $request = $request->withHeaders([
                    'Authorization' => 'Bearer ' . $config['api_token'],
                    'X-API-Key' => $config['api_token'],
                ]);
            }

            $response = $request->post($config['post_url'], $payload);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'status' => $response->status(),
                    'phone' => $normalizedPhone,
                    'response' => $response->json() ?? $response->body(),
                ];
            }

            Log::warning('WhatsBotService received non-success HTTP response.', [
                'status' => $response->status(),
                'phone' => $normalizedPhone,
                'body' => $response->body(),
            ]);

            return [
                'ok' => false,
                'status' => $response->status(),
                'phone' => $normalizedPhone,
                'error' => 'HTTP ' . $response->status(),
                'response' => $response->json() ?? $response->body(),
            ];
        } catch (Throwable $exception) {
            Log::error('WhatsBotService failed to send WhatsApp message.', [
                'phone' => $normalizedPhone,
                'post_url' => $config['post_url'],
                'error' => $exception->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => null,
                'phone' => $normalizedPhone,
                'error' => $exception->getMessage(),
            ];
        }
    }

    /**
     * Format and send an OTP verification message over WhatsApp.
     *
     * @return array<string, mixed>
     */
    public function sendOtp(string $phone, string $otp, int $expiresInMinutes = 10, ?string $name = null): array
    {
        return $this->sendMessage(
            $phone,
            $this->formatOtpMessage($otp, $expiresInMinutes, $name)
        );
    }

    /**
     * Format and send a welcome message over WhatsApp.
     *
     * @return array<string, mixed>
     */
    public function sendWelcome(string $phone, ?string $name = null): array
    {
        return $this->sendMessage(
            $phone,
            $this->formatWelcomeMessage($name)
        );
    }

    /**
     * Format an OTP verification message using configured templates.
     */
    public function formatOtpMessage(string $otp, int $expiresInMinutes = 10, ?string $name = null): string
    {
        $config = $this->resolveConfig();

        return strtr($config['otp_template'], [
            '{otp}' => $otp,
            '{minutes}' => (string) $expiresInMinutes,
            '{name}' => $this->resolveDisplayName($name),
        ]);
    }

    /**
     * Format a welcome message using configured templates.
     */
    public function formatWelcomeMessage(?string $name = null): string
    {
        $config = $this->resolveConfig();

        return strtr($config['welcome_template'], [
            '{name}' => $this->resolveDisplayName($name),
        ]);
    }

    /**
     * Detect whether an incoming WhatsBots flow message should return an OTP or welcome reply.
     *
     * @return 'otp'|'welcome'
     */
    public function detectFlowIntent(?string $message, ?string $explicitType = null): string
    {
        $normalizedType = strtolower(trim((string) ($explicitType ?? '')));

        if ($normalizedType === 'otp') {
            return 'otp';
        }

        if ($normalizedType === 'welcome') {
            return 'welcome';
        }

        $normalizedMessage = $this->normalizeIntentText((string) ($message ?? ''));

        if ($normalizedMessage === '') {
            return 'welcome';
        }

        // Explicit OTP/code keywords take precedence over general phrasing.
        if (preg_match('/\b(otp|code|passcode|pin|verification)\b/iu', $normalizedMessage) === 1) {
            return 'otp';
        }

        foreach (['كود', 'رمز', 'او تي بي', 'اوتيبي', 'باسكود'] as $otpKeyword) {
            if (str_contains($normalizedMessage, $otpKeyword)) {
                return 'otp';
            }
        }

        // Completed registration/verification or greeting messages map to welcome.
        foreach (['تم التفعيل', 'تم تفعيل', 'تم التسجيل', 'تم تسجيل', 'ترحيب', 'اهلا', 'مرحبا', 'السلام'] as $welcomeKeyword) {
            if (str_contains($normalizedMessage, $welcomeKeyword)) {
                return 'welcome';
            }
        }

        if (preg_match('/\b(welcome|hello|hi|hey|registered|verified)\b/iu', $normalizedMessage) === 1) {
            return 'welcome';
        }

        if (preg_match('/\b(verify|confirm|activate)\b/iu', $normalizedMessage) === 1) {
            return 'otp';
        }

        foreach (['تحقق', 'التحقق', 'تفعيل', 'تاكيد'] as $otpActionKeyword) {
            if (str_contains($normalizedMessage, $otpActionKeyword)) {
                return 'otp';
            }
        }

        return 'welcome';
    }

    /**
     * Build possible stored phone formats for matching a user record.
     *
     * @return list<string>
     */
    public function phoneLookupCandidates(string $phone): array
    {
        $rawPhone = trim($phone);
        $normalized = $this->normalizePhone($rawPhone);

        $candidates = array_filter([
            $rawPhone,
            $normalized,
            $normalized !== '' ? '+' . $normalized : null,
            preg_match('/^201\d{9}$/', $normalized) === 1 ? '0' . substr($normalized, 2) : null,
        ]);

        return array_values(array_unique($candidates));
    }

    private function resolveDisplayName(?string $name): string
    {
        $trimmed = trim((string) ($name ?? ''));

        return $trimmed !== '' ? $trimmed : 'عميلنا العزيز';
    }

    private function normalizeIntentText(string $text): string
    {
        $lowercased = mb_strtolower(trim($text), 'UTF-8');
        $withoutDiacritics = preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $lowercased) ?? $lowercased;

        return strtr($withoutDiacritics, [
            'أ' => 'ا',
            'إ' => 'ا',
            'آ' => 'ا',
            'ى' => 'ي',
            'ة' => 'ه',
        ]);
    }

    /**
     * Normalize phone numbers for WhatsApp (converts Egyptian 01xxxxxxxxx to 201xxxxxxxxx).
     */
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00') && strlen($digits) > 4) {
            $digits = substr($digits, 2);
        }

        if (preg_match('/^01\d{9}$/', $digits) === 1) {
            return '20' . substr($digits, 1);
        }

        if (preg_match('/^2001\d{9}$/', $digits) === 1) {
            return '20' . substr($digits, 3);
        }

        return $digits;
    }

    /**
     * Resolve effective WhatsBots configuration from DB settings with .env/config fallbacks.
     *
     * @return array{
     *     enabled: bool,
     *     post_url: string,
     *     api_token: string,
     *     sender_phone: string,
     *     otp_template: string,
     *     welcome_template: string
     * }
     */
    public function resolveConfig(): array
    {
        $dbSettings = $this->loadDatabaseSettings();

        $enabled = array_key_exists('whatsbot_enabled', $dbSettings) && $dbSettings['whatsbot_enabled'] !== null && $dbSettings['whatsbot_enabled'] !== ''
            ? filter_var($dbSettings['whatsbot_enabled'], FILTER_VALIDATE_BOOLEAN)
            : (bool) config('services.whatsbot.enabled', true);

        return [
            'enabled' => $enabled,
            'post_url' => $this->pickNonEmpty($dbSettings['whatsbot_post_url'] ?? null, config('services.whatsbot.post_url')),
            'api_token' => $this->pickNonEmpty($dbSettings['whatsbot_api_token'] ?? null, config('services.whatsbot.api_token')),
            'sender_phone' => $this->pickNonEmpty($dbSettings['whatsbot_sender_phone'] ?? null, config('services.whatsbot.sender_phone')),
            'otp_template' => $this->pickNonEmpty(
                $dbSettings['whatsbot_otp_template'] ?? null,
                config('services.whatsbot.otp_template', self::DEFAULT_OTP_TEMPLATE),
                self::DEFAULT_OTP_TEMPLATE
            ),
            'welcome_template' => $this->pickNonEmpty(
                $dbSettings['whatsbot_welcome_template'] ?? null,
                config('services.whatsbot.welcome_template', self::DEFAULT_WELCOME_TEMPLATE),
                self::DEFAULT_WELCOME_TEMPLATE
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function loadDatabaseSettings(): array
    {
        try {
            return Setting::query()
                ->where('group', 'whatsbot')
                ->pluck('value', 'key')
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    private function pickNonEmpty(mixed $primary, mixed $fallback, string $default = ''): string
    {
        $primaryValue = trim((string) ($primary ?? ''));
        if ($primaryValue !== '') {
            return $primaryValue;
        }

        $fallbackValue = trim((string) ($fallback ?? ''));
        if ($fallbackValue !== '') {
            return $fallbackValue;
        }

        return $default;
    }
}
