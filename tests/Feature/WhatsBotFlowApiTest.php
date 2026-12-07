<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsBotFlowApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_explicit_otp_request_persists_otp_for_matching_user_and_returns_reply_message(): void
    {
        Http::fake();

        $user = User::factory()->create([
            'name' => 'أحمد علي',
            'phone' => '01012345678',
            'email_verified_at' => null,
        ]);

        $response = $this->postJson('/api/whatsapp/flow-handler', [
            'phone' => '201012345678@s.whatsapp.net',
            'name' => '',
            'message' => 'test',
            'type' => 'otp',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('type', 'otp')
            ->assertJsonPath('data.phone', '201012345678')
            ->assertJsonPath('data.name', 'أحمد علي')
            ->assertJsonPath('data.expires_in_minutes', 10)
            ->assertJsonPath('data.user_matched', true);

        $otp = (string) $response->json('data.otp_debug');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
        $this->assertStringContainsString($otp, (string) $response->json('reply_message'));

        $user->refresh();
        $this->assertNotNull($user->otp_code);
        $this->assertTrue(Hash::check($otp, $user->otp_code));

        // Verify the issued OTP works with the existing verify-otp endpoint
        $this->postJson('/api/auth/verify-otp', [
            'phone' => '01012345678',
            'otp' => $otp,
        ])
            ->assertOk()
            ->assertJsonPath('status', 'success');

        Http::assertNothingSent();
    }

    public function test_explicit_otp_request_works_for_unregistered_phone_and_respects_db_template(): void
    {
        Http::fake();

        Setting::create([
            'key' => 'whatsbot_otp_template',
            'group' => 'whatsbot',
            'label' => 'OTP Template',
            'type' => 'textarea',
            'value' => 'مرحباً {name}، رمزك هو {otp} لمدة {minutes} دقيقة',
        ]);

        $response = $this->postJson('/api/whatsapp/flow-handler', [
            'phone' => '01122334455',
            'name' => 'محمود سعيد',
            'message' => '',
            'type' => 'OTP',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('type', 'otp')
            ->assertJsonPath('data.phone', '201122334455')
            ->assertJsonPath('data.user_matched', false);

        $otp = (string) $response->json('data.otp_debug');
        $this->assertSame(
            "مرحباً محمود سعيد، رمزك هو {$otp} لمدة 10 دقيقة",
            $response->json('reply_message')
        );

        $cached = Cache::get('whatsbot_flow_otp:201122334455');
        $this->assertIsArray($cached);
        $this->assertTrue(Hash::check($otp, (string) ($cached['otp_hash'] ?? '')));

        Http::assertNothingSent();
    }

    public function test_explicit_welcome_request_formats_welcome_template(): void
    {
        Http::fake();

        $response = $this->postJson('/api/whatsapp/flow-handler', [
            'phone' => '+20 101 234 5678',
            'name' => 'سارة حسن',
            'message' => 'أي نص',
            'type' => 'welcome',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('type', 'welcome')
            ->assertJsonPath('data.phone', '201012345678')
            ->assertJsonPath('data.name', 'سارة حسن')
            ->assertJsonPath('reply_message', 'أهلاً بك يا سارة حسن في منظومة صحصح لإدارة الأعمال! يسعدنا انضمامك إلينا.');

        Http::assertNothingSent();
    }

    public function test_auto_intent_detection_routes_otp_and_welcome_messages_accurately(): void
    {
        $otpMessages = [
            'ارسل كود التحقق من فضلك',
            'عايز رمز التفعيل',
            'Send me my OTP',
            'Please send verification code',
            'تفعيل الحساب',
        ];

        foreach ($otpMessages as $message) {
            $this->postJson('/api/whatsapp/flow-handler', [
                'phone' => '01012345678',
                'name' => 'يوسف',
                'message' => $message,
                'type' => 'auto',
            ])
                ->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonPath('type', 'otp');
        }

        $welcomeMessages = [
            'أهلاً بكم',
            'Hello there',
            'تم تفعيل الحساب بنجاح',
            'welcome',
            '',
        ];

        foreach ($welcomeMessages as $message) {
            $this->postJson('/api/whatsapp/flow-handler', [
                'phone' => '01012345678',
                'name' => 'يوسف',
                'message' => $message,
            ])
                ->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonPath('type', 'welcome');
        }
    }

    public function test_validation_and_invalid_phone_errors_still_return_status_and_reply_message(): void
    {
        $this->postJson('/api/whatsapp/flow-handler', [
            'name' => 'يوسف',
            'message' => 'ارسل الكود',
        ])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('type', 'otp')
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonStructure(['status', 'type', 'reply_message', 'errors']);

        $this->postJson('/api/whatsapp/flow-handler', [
            'phone' => 'invalid-phone',
            'name' => 'يوسف',
            'type' => 'welcome',
        ])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('type', 'welcome')
            ->assertJsonPath('code', 'INVALID_PHONE')
            ->assertJsonStructure(['status', 'type', 'reply_message']);
    }
}
