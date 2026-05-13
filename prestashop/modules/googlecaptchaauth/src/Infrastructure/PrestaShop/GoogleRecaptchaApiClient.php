<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Infrastructure\Google;

use GoogleCaptchaAuth\Domain\Service\RecaptchaValidationResult;
use GoogleCaptchaAuth\Domain\Service\RecaptchaVerificationServiceInterface;

final class GoogleRecaptchaApiClient implements RecaptchaVerificationServiceInterface
{
    private const GOOGLE_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public function verify(string $token, string $remoteIp, string $secretKey): RecaptchaValidationResult
    {
        $payload = http_build_query([
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => $remoteIp !== '' ? $remoteIp : null,
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 8,
            ],
        ]);

        $response = @file_get_contents(self::GOOGLE_VERIFY_URL, false, $context);
        if ($response === false) {
            return RecaptchaValidationResult::failure(['request-failed']);
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            return RecaptchaValidationResult::failure(['invalid-json']);
        }

        if (!empty($decoded['success'])) {
            return RecaptchaValidationResult::success();
        }

        $errorCodes = [];
        if (isset($decoded['error-codes']) && is_array($decoded['error-codes'])) {
            foreach ($decoded['error-codes'] as $code) {
                if (is_string($code) && $code !== '') {
                    $errorCodes[] = $code;
                }
            }
        }

        return RecaptchaValidationResult::failure($errorCodes);
    }
}
