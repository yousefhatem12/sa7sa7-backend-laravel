<?php

namespace Tests\Feature;

use App\Filament\Resources\SettingResource\Pages\ListSettings;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\EmailOtpNotification;
use App\Services\WhatsBotService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class WhatsBotOtpApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_egyptian_and_international_phone_numbers(): void
    {
        $service = app(WhatsBotService::class);

        $this->assertSame('201012345678', $service->normalizePhone('01012345678'));
        $this->assertSame('201012345678', $service->normalizePhone(' +20 101 234 5678 '));
        $this->assertSame('201012345678', $service->normalizePhone('00201012345678'));
        $this->assertSame('201012345678', $service->normalizePhone('+20 01012345678'));
        $this->assertSame('966501234567', $service->normalizePhone('+966 50 123 4567'));
    }

    public function test_send_message_posts_expected_headers_and_falls_back_gracefully_on_errors(): void
    {
        config([
            'services.whatsbot.enabled' => true,
            'services.whatsbot.post_url' => 'https://whatsbot.example.test/api/send',
            'services.whatsbot.api_token' => 'test-jwt-token',
            'services.whatsbot.sender_phone' => '01099999999',
        ]);

        Http::fake([
            'https://whatsbot.example.test/api/send' => Http::response(['sent' => true], 200),
        ]);

        $service = app(WhatsBotService::class);
        $result = $service->sendMessage('01012345678', 'Hello Sa7sa7', ['custom_flag' => true]);

        $this->assertTrue($result['ok']);
        $this->assertSame(200, $result['status']);
        $this->assertSame('201012345678', $result['phone']);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://whatsbot.example.test/api/send'
                && $request->hasHeader('Authorization', 'Bearer test-jwt-token')
                && $request->hasHeader('X-API-Key', 'test-jwt-token')
                && $request['phone'] === '201012345678'
                && $request['to'] === '201012345678'
                && $request['sender_phone'] === '201099999999'
                && $request['message'] === 'Hello Sa7sa7'
                && $request['custom_flag'] === true;
        });

        // Database Setting overrides .env/config
        Setting::create([
            'key' => 'whatsbot_post_url',
            'group' => 'whatsbot',
            'label' => 'POST URL',
            'type' => 'url',
            'value' => 'https://db-whatsbot.example.test/send',
        ]);

        Http::fake([
            'https://db-whatsbot.example.test/send' => static function (): never {
                throw new ConnectionException('Connection timed out');
            },
        ]);

        $failedResult = $service->sendMessage('01012345678', 'Should not crash');

        $this->assertFalse($failedResult['ok']);
        $this->assertStringContainsString('Connection timed out', (string) $failedResult['error']);
    }

    public function test_register_resend_and_verify_otp_send_whatsapp_otp_and_welcome_message(): void
    {
        Notification::fake();

        config([
            'services.whatsbot.enabled' => true,
            'services.whatsbot.post_url' => 'https://whatsbot.example.test/api/send',
            'services.whatsbot.api_token' => 'test-jwt-token',
        ]);

        Http::fake([
            'https://whatsbot.example.test/api/send' => Http::response(['status' => 'queued'], 200),
        ]);

        // 1. Register via whatsapp channel
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'أحمد علي',
            'email' => 'ahmed.whatsapp@gmail.com',
            'phone' => '01012345678',
            'channel' => 'whatsapp',
            'password' => 'SecretPass123!',
        ]);

        $registerResponse->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.channel', 'whatsapp')
            ->assertJsonPath('data.whatsapp_dispatched', true);

        $firstOtp = (string) $registerResponse->json('data.otp_debug');
        $user = User::where('email', 'ahmed.whatsapp@gmail.com')->firstOrFail();

        Notification::assertNotSentTo($user, EmailOtpNotification::class);

        // 2. Resend OTP by phone number only (defaults to whatsapp)
        $resendResponse = $this->postJson('/api/auth/resend-otp', [
            'phone' => '01012345678',
        ]);

        $resendResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.channel', 'whatsapp')
            ->assertJsonPath('data.whatsapp_dispatched', true);

        $secondOtp = (string) $resendResponse->json('data.otp_debug');
        $this->assertNotSame($firstOtp, $secondOtp);

        // 3. Verify OTP by phone number -> triggers WhatsApp welcome message
        $verifyResponse = $this->postJson('/api/auth/verify-otp', [
            'phone' => '01012345678',
            'otp' => $secondOtp,
        ]);

        $verifyResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.whatsapp_welcome_dispatched', true)
            ->assertJsonPath('data.user.email', 'ahmed.whatsapp@gmail.com');

        Http::assertSentCount(3);
    }

    public function test_register_does_not_fail_when_whatsbot_post_url_is_unreachable(): void
    {
        Notification::fake();

        config([
            'services.whatsbot.enabled' => true,
            'services.whatsbot.post_url' => 'https://unreachable.example.test/send',
            'services.whatsbot.api_token' => 'test-jwt-token',
        ]);

        Http::fake([
            'https://unreachable.example.test/send' => Http::response(['error' => 'Gateway error'], 502),
        ]);

        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'محمود سعيد',
            'email' => 'mahmoud.erp@gmail.com',
            'phone' => '01122334455',
            'password' => 'SecretPass123!',
        ]);

        $registerResponse->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.channel', 'both')
            ->assertJsonPath('data.whatsapp_dispatched', false);

        $otp = (string) $registerResponse->json('data.otp_debug');
        $user = User::where('email', 'mahmoud.erp@gmail.com')->firstOrFail();

        Notification::assertSentTo($user, EmailOtpNotification::class);

        $this->postJson('/api/auth/verify-otp', [
            'email' => 'mahmoud.erp@gmail.com',
            'otp' => $otp,
        ])
            ->assertOk()
            ->assertJsonPath('data.whatsapp_welcome_dispatched', false);
    }

    public function test_public_settings_endpoint_never_exposes_whatsbot_credentials(): void
    {
        Setting::ensureWhatsBotDefaults();

        $response = $this->getJson('/api/settings')->assertOk();
        $data = $response->json('data');

        $this->assertIsArray($data);
        $this->assertArrayNotHasKey('whatsbot', $data);
    }

    public function test_filament_settings_page_exposes_whatsbot_settings_and_test_connection_action(): void
    {
        $this->actingAs(User::factory()->create());
        Gate::before(fn (): bool => true);

        Http::fake([
            'https://panel-whatsbot.example.test/send' => Http::response(['ok' => true], 200),
        ]);

        Livewire::test(ListSettings::class)
            ->assertOk()
            ->assertActionExists('configureWhatsBot')
            ->assertActionExists('testWhatsBotConnection')
            ->callAction('configureWhatsBot', [
                'whatsbot_enabled' => true,
                'whatsbot_post_url' => 'https://panel-whatsbot.example.test/send',
                'whatsbot_api_token' => 'panel-secret-token',
                'whatsbot_sender_phone' => '01055556666',
                'whatsbot_otp_template' => 'OTP: {otp} ({minutes})',
                'whatsbot_welcome_template' => 'Welcome {name}',
            ])
            ->assertHasNoActionErrors()
            ->callAction('testWhatsBotConnection', [
                'phone' => '01012345678',
                'message' => 'Test ping',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('settings', [
            'key' => 'whatsbot_post_url',
            'value' => 'https://panel-whatsbot.example.test/send',
        ]);

        Http::assertSent(fn ($request): bool => $request->url() === 'https://panel-whatsbot.example.test/send'
            && $request->hasHeader('Authorization', 'Bearer panel-secret-token')
            && $request->hasHeader('X-API-Key', 'panel-secret-token')
            && $request['phone'] === '201012345678'
            && $request['message'] === 'Test ping');
    }
}
