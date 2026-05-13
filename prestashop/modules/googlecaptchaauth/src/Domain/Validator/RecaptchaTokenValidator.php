<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Domain\Validator;

final class RecaptchaTokenValidator
{
    public function isValid(string $token): bool
    {
        return trim($token) !== '';
    }
}
