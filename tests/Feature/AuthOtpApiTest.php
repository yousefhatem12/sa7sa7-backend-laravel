<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\EmailOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthOtpApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_sends_email_otp_and_validates_payload(): void
    {
        Notification::fake();

        $this->postJson('/api/auth/register', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);

        $response = $this->postJson('/api/auth/register', [
            'name' => 'أحمد علي',
            'email' => 'ahmed.erp@gmail.com',
            'phone' => '01012345678',
            'password' => 'SecretPass123!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.user.email', 'ahmed.erp@gmail.com')
            ->assertJsonPath('data.user.phone', '01012345678')
            ->assertJsonPath('data.user.email_verified_at', null)
            ->assertJsonPath('data.otp_expires_in_minutes', 10)
            ->assertJsonMissingPath('data.user.otp_code')
            ->assertJsonMissingPath('data.user.password');

        $otpDebug = $response->json('data.otp_debug');
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $otpDebug);

        $user = User::where('email', 'ahmed.erp@gmail.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->otp_code);
        $this->assertTrue(Hash::check($otpDebug, $user->otp_code));

        Notification::assertSentTo($user, EmailOtpNotification::class, function (EmailOtpNotification $notification) use ($otpDebug): bool {
            return $notification->otpCode === $otpDebug;
        });

        // Duplicate email must fail validation
        $this->postJson('/api/auth/register', [
            'name' => 'مستخدم آخر',
            'email' => 'ahmed.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_omits_otp_debug_when_app_debug_is_false(): void
    {
        Notification::fake();
        config(['app.debug' => false]);

        $this->postJson('/api/auth/register', [
            'name' => 'نورا حسن',
            'email' => 'nora.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])
            ->assertCreated()
            ->assertJsonMissingPath('data.otp_debug');
    }

    public function test_verify_otp_handles_invalid_expired_and_valid_codes_and_issues_token(): void
    {
        Notification::fake();

        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'كريم محمود',
            'email' => 'karim.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])->assertCreated();

        $otp = (string) $registerResponse->json('data.otp_debug');

        // Invalid OTP
        $this->postJson('/api/auth/verify-otp', [
            'email' => 'karim.erp@gmail.com',
            'otp' => '000000',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('code', 'INVALID_OTP');

        // Expired OTP
        $user = User::where('email', 'karim.erp@gmail.com')->firstOrFail();
        $user->forceFill(['otp_expires_at' => now()->subMinute()])->save();

        $this->postJson('/api/auth/verify-otp', [
            'email' => 'karim.erp@gmail.com',
            'otp' => $otp,
        ])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('code', 'OTP_EXPIRED');

        // Restore valid expiry and verify
        $user->forceFill(['otp_expires_at' => now()->addMinutes(10)])->save();

        $verifyResponse = $this->postJson('/api/auth/verify-otp', [
            'email' => 'karim.erp@gmail.com',
            'otp' => $otp,
        ]);

        $verifyResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', 'karim.erp@gmail.com');

        $token = (string) $verifyResponse->json('data.token');
        $this->assertNotEmpty($token);

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->otp_code);
        $this->assertNull($user->otp_expires_at);

        // Authenticated /api/auth/me works
        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.user.email', 'karim.erp@gmail.com');

        // Logout revokes token
        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_resend_otp_works_for_unverified_users_and_rate_limits(): void
    {
        Notification::fake();

        $this->postJson('/api/auth/resend-otp', [
            'email' => 'unknown@gmail.com',
        ])->assertNotFound();

        $this->postJson('/api/auth/register', [
            'name' => 'سلمى طارق',
            'email' => 'salma.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])->assertCreated();

        $resendResponse = $this->postJson('/api/auth/resend-otp', [
            'email' => 'salma.erp@gmail.com',
        ]);

        $resendResponse->assertOk()
            ->assertJsonPath('status', 'success');

        $newOtp = (string) $resendResponse->json('data.otp_debug');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $newOtp);

        // Verify with the newly sent OTP
        $this->postJson('/api/auth/verify-otp', [
            'email' => 'salma.erp@gmail.com',
            'otp' => $newOtp,
        ])->assertOk();

        // Resend on already verified user returns 422 ALREADY_VERIFIED
        $this->postJson('/api/auth/resend-otp', [
            'email' => 'salma.erp@gmail.com',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('code', 'ALREADY_VERIFIED');

        // 3 more calls reach 5/min; 6th triggers 429
        for ($i = 0; $i < 2; $i++) {
            $this->postJson('/api/auth/resend-otp', [
                'email' => 'salma.erp@gmail.com',
            ])->assertUnprocessable();
        }

        $this->postJson('/api/auth/resend-otp', [
            'email' => 'salma.erp@gmail.com',
        ])->assertTooManyRequests();
    }

    public function test_login_blocks_unverified_users_and_allows_verified_users(): void
    {
        Notification::fake();

        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'يوسف عادل',
            'email' => 'youssef.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])->assertCreated();

        // Wrong password -> 401
        $this->postJson('/api/auth/login', [
            'email' => 'youssef.erp@gmail.com',
            'password' => 'WrongPassword!',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('code', 'INVALID_CREDENTIALS');

        // Unverified user -> 403 OTP_NOT_VERIFIED
        $this->postJson('/api/auth/login', [
            'email' => 'youssef.erp@gmail.com',
            'password' => 'SecretPass123!',
        ])
            ->assertForbidden()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('code', 'OTP_NOT_VERIFIED');

        // Verify OTP then login
        $otp = (string) $registerResponse->json('data.otp_debug');
        $this->postJson('/api/auth/verify-otp', [
            'email' => 'youssef.erp@gmail.com',
            'otp' => $otp,
        ])->assertOk();

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'youssef.erp@gmail.com',
            'password' => 'SecretPass123!',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', 'youssef.erp@gmail.com');

        $token = (string) $loginResponse->json('data.token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.email', 'youssef.erp@gmail.com');
    }
}
