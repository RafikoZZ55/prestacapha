<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Application\Handler;

use Configuration;
use GoogleCaptchaAuth;
use GoogleCaptchaAuth\Domain\Service\RecaptchaValidationResult;
use GoogleCaptchaAuth\Domain\Service\RecaptchaVerificationServiceInterface;
use GoogleCaptchaAuth\Domain\Validator\RecaptchaTokenValidator;
use Tools;

final class ValidateRecaptchaHandler
{
    private RecaptchaVerificationServiceInterface $verificationService;
    private RecaptchaTokenValidator $tokenValidator;

    public function __construct(RecaptchaVerificationServiceInterface $verificationService)
    {
        $this->verificationService = $verificationService;
        $this->tokenValidator = new RecaptchaTokenValidator();
    }

    public function handle(string $token): RecaptchaValidationResult
    {
        if (!(bool) Configuration::get(GoogleCaptchaAuth::CFG_ENABLED)) {
            return RecaptchaValidationResult::success();
        }

        $secretKey = trim((string) Configuration::get(GoogleCaptchaAuth::CFG_SECRET_KEY));
        if ($secretKey === '') {
            return RecaptchaValidationResult::failure(['missing-secret']);
        }

        if (!$this->tokenValidator->isValid($token)) {
            return RecaptchaValidationResult::failure(['missing-input-response']);
        }

        $remoteIp = (string) Tools::getRemoteAddr();

        return $this->verificationService->verify(trim($token), $remoteIp, $secretKey);
    }
}
