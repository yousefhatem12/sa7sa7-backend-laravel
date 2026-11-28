<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\EmailOtpNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use OpenApi\Attributes as OA;
use Throwable;

class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 10;

    #[OA\Post(
        path: '/api/auth/register',
        summary: 'تسجيل مستخدم جديد وإرسال رمز تحقق OTP عبر البريد الإلكتروني',
        description: 'Register a new unverified user and send a 6-digit OTP to their email (expires in 10 minutes). In non-production with APP_DEBUG=true, otp_debug is returned.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'أحمد علي'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '01012345678'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'SecretPass123!'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created and OTP sent to email',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم إنشاء الحساب وإرسال رمز التحقق إلى بريدك الإلكتروني.',
                        'data' => [
                            'user' => [
                                'id' => 2,
                                'name' => 'أحمد علي',
                                'email' => 'ahmed.erp@gmail.com',
                                'phone' => '01012345678',
                                'email_verified_at' => null,
                                'created_at' => '2026-11-28T13:30:00+00:00',
                            ],
                            'otp_expires_in_minutes' => 10,
                            'otp_debug' => '482910',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error (e.g., duplicate email)',
                content: new OA\JsonContent(
                    example: [
                        'message' => 'The email has already been taken.',
                        'errors' => ['email' => ['The email has already been taken.']],
                    ]
                )
            ),
        ]
    )]
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'min:6', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
        ]);

        $otp = $this->issueOtp($user);
        $this->dispatchOtpEmail($user, $otp);

        $data = [
            'user' => $this->formatUser($user),
            'otp_expires_in_minutes' => self::OTP_EXPIRES_MINUTES,
        ];

        if ($this->shouldExposeOtpDebug()) {
            $data['otp_debug'] = $otp;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم إنشاء الحساب وإرسال رمز التحقق إلى بريدك الإلكتروني.',
            'data' => $data,
        ], 201);
    }

    #[OA\Post(
        path: '/api/auth/verify-otp',
        summary: 'تفعيل الحساب عبر رمز التحقق OTP وإصدار توكن Sanctum',
        description: 'Verify the 6-digit email OTP, set email_verified_at, clear OTP fields, and return a Bearer token.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'otp', type: 'string', pattern: '^\d{6}$', example: '482910'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Account verified and Bearer token issued',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم تفعيل الحساب بنجاح.',
                        'data' => [
                            'token' => '1|sanctum_plain_text_token_example',
                            'token_type' => 'Bearer',
                            'user' => [
                                'id' => 2,
                                'name' => 'أحمد علي',
                                'email' => 'ahmed.erp@gmail.com',
                                'phone' => '01012345678',
                                'email_verified_at' => '2026-11-28T13:32:00+00:00',
                                'created_at' => '2026-11-28T13:30:00+00:00',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Invalid or expired OTP',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'code' => 'INVALID_OTP',
                        'message' => 'رمز التحقق غير صحيح.',
                    ]
                )
            ),
        ]
    )]
    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || blank($user->otp_code) || ! Hash::check($validated['otp'], $user->otp_code)) {
            return $this->errorResponse('رمز التحقق غير صحيح.', 422, 'INVALID_OTP');
        }

        if (! $user->otp_expires_at || $user->otp_expires_at->isPast()) {
            return $this->errorResponse('انتهت صلاحية رمز التحقق، يرجى طلب رمز جديد.', 422, 'OTP_EXPIRED');
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'تم تفعيل الحساب بنجاح.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    #[OA\Post(
        path: '/api/auth/resend-otp',
        summary: 'إعادة إرسال رمز التحقق إلى البريد الإلكتروني',
        description: 'Rate-limited (5 requests/min). Generates a new 6-digit OTP for unverified users.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ahmed.erp@gmail.com'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Fresh OTP sent',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.',
                        'data' => [
                            'otp_expires_in_minutes' => 10,
                            'otp_debug' => '917304',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'User not found',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'code' => 'USER_NOT_FOUND',
                        'message' => 'لم يتم العثور على مستخدم بهذا البريد الإلكتروني.',
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'User already verified or validation error',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'code' => 'ALREADY_VERIFIED',
                        'message' => 'الحساب مفعل بالفعل.',
                    ]
                )
            ),
            new OA\Response(response: 429, description: 'Too many OTP resend attempts (5/min limit)'),
        ]
    )]
    public function resendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return $this->errorResponse('لم يتم العثور على مستخدم بهذا البريد الإلكتروني.', 404, 'USER_NOT_FOUND');
        }

        if ($user->hasVerifiedEmail()) {
            return $this->errorResponse('الحساب مفعل بالفعل.', 422, 'ALREADY_VERIFIED');
        }

        $otp = $this->issueOtp($user);
        $this->dispatchOtpEmail($user, $otp);

        $data = [
            'otp_expires_in_minutes' => self::OTP_EXPIRES_MINUTES,
        ];

        if ($this->shouldExposeOtpDebug()) {
            $data['otp_debug'] = $otp;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.',
            'data' => $data,
        ]);
    }

    #[OA\Post(
        path: '/api/auth/login',
        summary: 'تسجيل الدخول بالبريد الإلكتروني وكلمة المرور',
        description: 'Authenticate a verified user and return a Sanctum Bearer token. Returns 403 OTP_NOT_VERIFIED if email is not verified yet.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'SecretPass123!'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated successfully',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم تسجيل الدخول بنجاح.',
                        'data' => [
                            'token' => '2|sanctum_plain_text_token_example',
                            'token_type' => 'Bearer',
                            'user' => [
                                'id' => 2,
                                'name' => 'أحمد علي',
                                'email' => 'ahmed.erp@gmail.com',
                                'phone' => '01012345678',
                                'email_verified_at' => '2026-11-28T13:32:00+00:00',
                                'created_at' => '2026-11-28T13:30:00+00:00',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid credentials',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'code' => 'INVALID_CREDENTIALS',
                        'message' => 'بيانات الدخول غير صحيحة.',
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Email OTP not verified yet',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'code' => 'OTP_NOT_VERIFIED',
                        'message' => 'يرجى تأكيد البريد الإلكتروني باستخدام رمز التحقق أولاً.',
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->errorResponse('بيانات الدخول غير صحيحة.', 401, 'INVALID_CREDENTIALS');
        }

        if (! $user->hasVerifiedEmail()) {
            return $this->errorResponse(
                'يرجى تأكيد البريد الإلكتروني باستخدام رمز التحقق أولاً.',
                403,
                'OTP_NOT_VERIFIED'
            );
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'تم تسجيل الدخول بنجاح.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    #[OA\Post(
        path: '/api/auth/logout',
        summary: 'تسجيل الخروج وإلغاء التوكن الحالي',
        description: 'Revoke the current Sanctum Bearer token.',
        security: [['bearerAuth' => []]],
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logged out',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم تسجيل الخروج بنجاح.',
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'تم تسجيل الخروج بنجاح.',
        ]);
    }

    #[OA\Get(
        path: '/api/auth/me',
        summary: 'بيانات المستخدم الحالي',
        description: 'Return the authenticated user profile via Sanctum Bearer token.',
        security: [['bearerAuth' => []]],
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated user data',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'user' => [
                                'id' => 2,
                                'name' => 'أحمد علي',
                                'email' => 'ahmed.erp@gmail.com',
                                'phone' => '01012345678',
                                'email_verified_at' => '2026-11-28T13:32:00+00:00',
                                'created_at' => '2026-11-28T13:30:00+00:00',
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => $this->formatUser($request->user()),
            ],
        ]);
    }

    private function issueOtp(User $user): string
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES),
        ])->save();

        return $otp;
    }

    private function dispatchOtpEmail(User $user, string $otp): void
    {
        try {
            $user->notify(new EmailOtpNotification($otp, self::OTP_EXPIRES_MINUTES));
        } catch (Throwable $exception) {
            if (app()->isProduction()) {
                throw $exception;
            }

            Log::warning('SMTP mailer failed in non-production; falling back to log mailer for Email OTP.', [
                'email' => $user->email,
                'error' => $exception->getMessage(),
            ]);

            Mail::mailer('log')->raw(
                "Sa7sa7 OTP code for {$user->email}: {$otp} (valid for " . self::OTP_EXPIRES_MINUTES . ' minutes)',
                fn ($message) => $message
                    ->to($user->email)
                    ->subject('رمز التحقق من البريد الإلكتروني - صحصح ERP')
            );
        }
    }

    private function shouldExposeOtpDebug(): bool
    {
        return (bool) config('app.debug') && ! app()->isProduction();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUser(?User $user): array
    {
        if (! $user) {
            return [];
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'email_verified_at' => $user->email_verified_at?->toIso8601String(),
            'created_at' => $user->created_at?->toIso8601String(),
        ];
    }

    private function errorResponse(string $message, int $status, string $code): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'code' => $code,
            'message' => $message,
        ], $status);
    }
}
