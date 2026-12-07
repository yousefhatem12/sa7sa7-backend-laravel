<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class WhatsBotFlowController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 10;

    public function __construct(
        private readonly WhatsBotService $whatsBotService,
    ) {}

    #[OA\Post(
        path: '/api/whatsapp/flow-handler',
        summary: 'معالجة طلبات تدفق WhatsBots وإرجاع رسالة OTP أو الترحيب',
        description: 'Receives JSON payloads {phone, name, message, type?} from WhatsBots (sa7-sa7) Make Request nodes, resolves explicit type (otp|welcome) or smartly detects intent from message when type is omitted/auto, issues a 6-digit OTP when needed (persisting it on a matching user or short-lived cache), and returns {status, type, reply_message} ready for {{{status}}} and {{{reply_message}}}.',
        tags: ['11. WhatsBots Flow (تدفق واتساب)'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['phone'],
                properties: [
                    new OA\Property(
                        property: 'phone',
                        type: 'string',
                        description: 'Recipient WhatsApp phone number (supports 01xxxxxxxxx, +201xxxxxxxxx, 201xxxxxxxxx, or WhatsApp JID).',
                        example: '201012345678'
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        nullable: true,
                        description: 'Customer display name from WhatsBots contact.',
                        example: 'أحمد علي'
                    ),
                    new OA\Property(
                        property: 'message',
                        type: 'string',
                        nullable: true,
                        description: 'Incoming WhatsApp text used for intent detection when type is auto or omitted.',
                        example: 'ارسل كود التحقق'
                    ),
                    new OA\Property(
                        property: 'type',
                        type: 'string',
                        nullable: true,
                        enum: ['otp', 'welcome', 'auto'],
                        description: 'Optional explicit flow action. Defaults to auto (smart intent detection from message).',
                        example: 'auto'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Flow reply generated successfully (OTP or Welcome)',
                content: new OA\JsonContent(
                    examples: [
                        'otp' => new OA\Examples(
                            example: 'otp',
                            summary: 'OTP reply payload',
                            value: [
                                'status' => 'success',
                                'type' => 'otp',
                                'reply_message' => 'كود التحقق الخاص بك في منظومة صحصح هو: 482910 (صالح لمدة 10 دقائق)',
                                'data' => [
                                    'phone' => '201012345678',
                                    'name' => 'أحمد علي',
                                    'expires_in_minutes' => 10,
                                    'user_matched' => true,
                                    'otp_debug' => '482910',
                                ],
                            ]
                        ),
                        'welcome' => new OA\Examples(
                            example: 'welcome',
                            summary: 'Welcome reply payload',
                            value: [
                                'status' => 'success',
                                'type' => 'welcome',
                                'reply_message' => 'أهلاً بك يا أحمد علي في منظومة صحصح لإدارة الأعمال! يسعدنا انضمامك إلينا.',
                                'data' => [
                                    'phone' => '201012345678',
                                    'name' => 'أحمد علي',
                                    'user_matched' => true,
                                ],
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation or invalid phone error (still includes status and reply_message for WhatsBots)',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'error',
                        'type' => 'welcome',
                        'reply_message' => 'عذراً، البيانات المرسلة غير مكتملة أو غير صالحة.',
                        'code' => 'VALIDATION_ERROR',
                        'errors' => [
                            'phone' => ['The phone field is required.'],
                        ],
                    ]
                )
            ),
        ]
    )]
    public function handle(Request $request): JsonResponse
    {
        $input = $request->all();

        if (isset($input['type']) && is_string($input['type'])) {
            $input['type'] = strtolower(trim($input['type']));
        }

        $fallbackType = $this->whatsBotService->detectFlowIntent(
            is_string($input['message'] ?? null) ? $input['message'] : null,
            is_string($input['type'] ?? null) ? $input['type'] : null
        );

        $validator = Validator::make($input, [
            'phone' => ['required', 'string', 'min:6', 'max:100'],
            'name' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'type' => ['nullable', 'string', 'in:otp,welcome,auto'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'type' => $fallbackType,
                'reply_message' => 'عذراً، البيانات المرسلة غير مكتملة أو غير صالحة.',
                'code' => 'VALIDATION_ERROR',
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $rawPhone = trim((string) $validated['phone']);
        $normalizedPhone = $this->whatsBotService->normalizePhone($rawPhone);

        if ($normalizedPhone === '' || strlen($normalizedPhone) < 6) {
            return response()->json([
                'status' => 'error',
                'type' => $fallbackType,
                'reply_message' => 'عذراً، يرجى إرسال رقم هاتف صحيح.',
                'code' => 'INVALID_PHONE',
            ], 422);
        }

        $resolvedType = $this->whatsBotService->detectFlowIntent(
            $validated['message'] ?? null,
            $validated['type'] ?? null
        );

        $user = User::whereIn('phone', $this->whatsBotService->phoneLookupCandidates($rawPhone))->first();

        $displayName = filled($validated['name'] ?? null)
            ? trim((string) $validated['name'])
            : ($user?->name ?? 'عميلنا العزيز');

        if ($resolvedType === 'otp') {
            return $this->handleOtpFlow($normalizedPhone, $displayName, $user);
        }

        return response()->json([
            'status' => 'success',
            'type' => 'welcome',
            'reply_message' => $this->whatsBotService->formatWelcomeMessage($displayName),
            'data' => [
                'phone' => $normalizedPhone,
                'name' => $displayName,
                'user_matched' => $user !== null,
            ],
        ]);
    }

    private function handleOtpFlow(string $normalizedPhone, string $displayName, ?User $user): JsonResponse
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = Hash::make($otp);
        $expiresAt = now()->addMinutes(self::OTP_EXPIRES_MINUTES);

        if ($user !== null) {
            $user->forceFill([
                'otp_code' => $otpHash,
                'otp_expires_at' => $expiresAt,
            ])->save();
        } else {
            Cache::put(
                'whatsbot_flow_otp:' . $normalizedPhone,
                [
                    'otp_hash' => $otpHash,
                    'expires_at' => $expiresAt->toIso8601String(),
                ],
                $expiresAt
            );
        }

        $data = [
            'phone' => $normalizedPhone,
            'name' => $displayName,
            'expires_in_minutes' => self::OTP_EXPIRES_MINUTES,
            'user_matched' => $user !== null,
        ];

        if ((bool) config('app.debug') && ! app()->isProduction()) {
            $data['otp_debug'] = $otp;
        }

        return response()->json([
            'status' => 'success',
            'type' => 'otp',
            'reply_message' => $this->whatsBotService->formatOtpMessage($otp, self::OTP_EXPIRES_MINUTES, $displayName),
            'data' => $data,
        ]);
    }
}
