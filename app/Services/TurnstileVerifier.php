<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class TurnstileVerifier
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function isEnabled(): bool
    {
        return (bool) config('services.turnstile.enabled', false);
    }

    /**
     * Verify the incoming request's Cloudflare Turnstile token when Turnstile is enabled.
     * Returns null when valid or disabled, or a 422 JSON response on failure.
     */
    public function verifyRequest(Request $request): ?JsonResponse
    {
        if (! $this->isEnabled()) {
            return null;
        }

        $token = $request->input('cf_turnstile_response')
            ?? $request->input('captcha_token');

        if (! is_string($token) || trim($token) === '') {
            return $this->failureResponse();
        }

        $secret = (string) config('services.turnstile.secret_key', '');

        if ($secret === '') {
            return $this->failureResponse();
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post(self::VERIFY_URL, [
                    'secret' => $secret,
                    'response' => trim($token),
                    'remoteip' => $request->ip(),
                ]);

            if ($response->successful() && $response->json('success') === true) {
                return null;
            }
        } catch (Throwable) {
            return $this->failureResponse();
        }

        return $this->failureResponse();
    }

    private function failureResponse(): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'فشل التحقق من أنك لست روبوت (Cloudflare Turnstile).',
            'errors' => [
                'cf_turnstile_response' => [
                    'فشل التحقق الأمني، يرجى المحاولة مرة أخرى.',
                ],
            ],
        ], 422);
    }
}
