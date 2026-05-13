<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Domain\Service;

interface RecaptchaVerificationServiceInterface
{
    public function verify(string $token, string $remoteIp, string $secretKey): RecaptchaValidationResult;
}
