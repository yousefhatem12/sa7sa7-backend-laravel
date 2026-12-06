<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\EmailOtpNotification;
use App\Services\WhatsBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;
use Throwable;

class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 10;

    public function __construct(
        private readonly WhatsBotService $whatsBotService,
    ) {}

    #[OA\Post(
        path: '/api/auth/register',
        summary: 'تسجيل مستخدم جديد وإرسال رمز تحقق OTP (عبر البريد و/أو واتساب)',
        description: 'Register a new unverified user and send a 6-digit OTP via email, WhatsApp (WhatsBots), or both (expires in 10 minutes). When channel is omitted and phone is provided, OTP is sent via both email and WhatsApp. In non-production with APP_DEBUG=true, otp_debug is returned.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'أحمد علي'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Required when channel is whatsapp or both (supports 01xxxxxxxxx or 201xxxxxxxxx).', example: '01012345678'),
                    new OA\Property(property: 'channel', type: 'string', nullable: true, enum: ['email', 'whatsapp', 'both'], description: 'OTP delivery channel. Defaults to both when phone is present, otherwise email.', example: 'whatsapp'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'SecretPass123!'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created and OTP dispatched',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم إنشاء الحساب وإرسال رمز التحقق بنجاح.',
                        'data' => [
                            'user' => [
                                'id' => 2,
                                'name' => 'أحمد علي',
                                'email' => 'ahmed.erp@gmail.com',
                                'phone' => '01012345678',
                                'email_verified_at' => null,
                                'created_at' => '2026-11-28T13:30:00+00:00',
                            ],
                            'channel' => 'whatsapp',
                            'whatsapp_dispatched' => true,
                            'otp_expires_in_minutes' => 10,
                            'otp_debug' => '482910',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error (e.g., duplicate email or missing phone for whatsapp channel)',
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
            'phone' => [
                Rule::requiredIf(fn (): bool => in_array($request->input('channel'), ['whatsapp', 'both'], true)),
                'nullable',
                'string',
                'min:6',
                'max:50',
            ],
            'channel' => ['nullable', 'string', 'in:email,whatsapp,both'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
        ]);

        $channel = $validated['channel'] ?? (filled($user->phone) ? 'both' : 'email');

        $otp = $this->issueOtp($user);
        $whatsappResult = $this->dispatchOtp($user, $otp, $channel);

        $data = [
            'user' => $this->formatUser($user),
            'channel' => $channel,
            'whatsapp_dispatched' => (bool) ($whatsappResult['ok'] ?? false),
            'otp_expires_in_minutes' => self::OTP_EXPIRES_MINUTES,
        ];

        if ($this->shouldExposeOtpDebug()) {
            $data['otp_debug'] = $otp;
        }

        return response()->json([
            'status' => 'success',
            'message' => $this->otpDispatchedMessage($channel, isResend: false),
            'data' => $data,
        ], 201);
    }

    #[OA\Post(
        path: '/api/auth/verify-otp',
        summary: 'تفعيل الحساب عبر رمز التحقق OTP وإصدار توكن Sanctum (مع رسالة ترحيب واتساب)',
        description: 'Verify the 6-digit OTP (identifying the user by email or phone), activate the account, clear OTP fields, send a WhatsApp welcome message when a phone number is present, and return a Sanctum Bearer token.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, description: 'Required if phone is not provided.', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Required if email is not provided (supports 01xxxxxxxxx or 201xxxxxxxxx).', example: '01012345678'),
                    new OA\Property(property: 'otp', type: 'string', pattern: '^\d{6}$', example: '482910'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Account verified, welcome message dispatched (if phone present), and Bearer token issued',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم تفعيل الحساب بنجاح.',
                        'data' => [
                            'token' => '1|sanctum_plain_text_token_example',
                            'token_type' => 'Bearer',
                            'whatsapp_welcome_dispatched' => true,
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
            'email' => ['required_without:phone', 'nullable', 'string', 'email', 'max:255'],
            'phone' => ['required_without:email', 'nullable', 'string', 'min:6', 'max:50'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $user = $this->findUserByIdentifier(
            $validated['email'] ?? null,
            $validated['phone'] ?? null
        );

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

        $welcomeSent = false;
        if (filled($user->phone)) {
            $welcomeResult = $this->whatsBotService->sendWelcome($user->phone, $user->name);
            $welcomeSent = (bool) ($welcomeResult['ok'] ?? false);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'تم تفعيل الحساب بنجاح.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'whatsapp_welcome_dispatched' => $welcomeSent,
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    #[OA\Post(
        path: '/api/auth/resend-otp',
        summary: 'إعادة إرسال رمز التحقق عبر البريد و/أو واتساب',
        description: 'Rate-limited (5 requests/min). Generates a new 6-digit OTP for unverified users and sends it via email, WhatsApp (WhatsBots), or both.',
        tags: ['10. Auth & Email OTP (التسجيل والدخول)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, description: 'Required if phone is not provided.', example: 'ahmed.erp@gmail.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Required if email is not provided (supports 01xxxxxxxxx or 201xxxxxxxxx).', example: '01012345678'),
                    new OA\Property(property: 'channel', type: 'string', nullable: true, enum: ['email', 'whatsapp', 'both'], description: 'Delivery channel. Defaults to whatsapp when identified by phone only, otherwise both (if phone exists) or email.', example: 'whatsapp'),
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
                        'message' => 'تم إرسال رمز تحقق جديد عبر واتساب.',
                        'data' => [
                            'channel' => 'whatsapp',
                            'whatsapp_dispatched' => true,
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
                description: 'User already verified, missing phone for whatsapp channel, or validation error',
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
            'email' => ['required_without:phone', 'nullable', 'string', 'email', 'max:255'],
            'phone' => ['required_without:email', 'nullable', 'string', 'min:6', 'max:50'],
            'channel' => ['nullable', 'string', 'in:email,whatsapp,both'],
        ]);

        $user = $this->findUserByIdentifier(
            $validated['email'] ?? null,
            $validated['phone'] ?? null
        );

        if (! $user) {
            return $this->errorResponse('لم يتم العثور على مستخدم بهذه البيانات.', 404, 'USER_NOT_FOUND');
        }

        if ($user->hasVerifiedEmail()) {
            return $this->errorResponse('الحساب مفعل بالفعل.', 422, 'ALREADY_VERIFIED');
        }

        $requestedChannel = $validated['channel'] ?? null;
        $identifiedByPhoneOnly = filled($validated['phone'] ?? null) && blank($validated['email'] ?? null);
        $channel = $requestedChannel ?? ($identifiedByPhoneOnly
            ? 'whatsapp'
            : (filled($user->phone) ? 'both' : 'email'));

        if (in_array($channel, ['whatsapp', 'both'], true) && blank($user->phone)) {
            return $this->errorResponse(
                'لا يوجد رقم هاتف مسجل لهذا الحساب لإرسال رمز التحقق عبر واتساب.',
                422,
                'PHONE_REQUIRED'
            );
        }

        $otp = $this->issueOtp($user);
        $whatsappResult = $this->dispatchOtp($user, $otp, $channel);

        $data = [
            'channel' => $channel,
            'whatsapp_dispatched' => (bool) ($whatsappResult['ok'] ?? false),
            'otp_expires_in_minutes' => self::OTP_EXPIRES_MINUTES,
        ];

        if ($this->shouldExposeOtpDebug()) {
            $data['otp_debug'] = $otp;
        }

        return response()->json([
            'status' => 'success',
            'message' => $this->otpDispatchedMessage($channel, isResend: true),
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

    /**
     * Dispatch OTP via email, WhatsApp, or both according to the selected channel.
     *
     * @return array<string, mixed>
     */
    private function dispatchOtp(User $user, string $otp, string $channel): array
    {
        if (in_array($channel, ['email', 'both'], true)) {
            $this->dispatchOtpEmail($user, $otp);
        }

        if (in_array($channel, ['whatsapp', 'both'], true) && filled($user->phone)) {
            return $this->whatsBotService->sendOtp(
                $user->phone,
                $otp,
                self::OTP_EXPIRES_MINUTES,
                $user->name
            );
        }

        return ['ok' => false, 'skipped' => true];
    }

    private function findUserByIdentifier(?string $email, ?string $phone): ?User
    {
        if (filled($email)) {
            return User::where('email', trim((string) $email))->first();
        }

        if (blank($phone)) {
            return null;
        }

        $rawPhone = trim((string) $phone);
        $normalized = $this->whatsBotService->normalizePhone($rawPhone);

        $candidates = array_filter([
            $rawPhone,
            $normalized,
            $normalized !== '' ? '+' . $normalized : null,
            preg_match('/^201\d{9}$/', $normalized) === 1 ? '0' . substr($normalized, 2) : null,
        ]);

        return User::whereIn('phone', array_values(array_unique($candidates)))->first();
    }

    private function otpDispatchedMessage(string $channel, bool $isResend): string
    {
        if ($isResend) {
            return match ($channel) {
                'whatsapp' => 'تم إرسال رمز تحقق جديد عبر واتساب.',
                'both' => 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني وعبر واتساب.',
                default => 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.',
            };
        }

        return match ($channel) {
            'whatsapp' => 'تم إنشاء الحساب وإرسال رمز التحقق عبر واتساب.',
            'both' => 'تم إنشاء الحساب وإرسال رمز التحقق إلى بريدك الإلكتروني وعبر واتساب.',
            default => 'تم إنشاء الحساب وإرسال رمز التحقق إلى بريدك الإلكتروني.',
        };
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
        return $user?->toProfileArray() ?? [];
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
