<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Domain\Service;

final class RecaptchaValidationResult
{
    private bool $success;

    /** @var string[] */
    private array $errorCodes;

    /**
     * @param string[] $errorCodes
     */
    private function __construct(bool $success, array $errorCodes = [])
    {
        $this->success = $success;
        $this->errorCodes = $errorCodes;
    }

    public static function success(): self
    {
        return new self(true);
    }

    /**
     * @param string[] $errorCodes
     */
    public static function failure(array $errorCodes = []): self
    {
        return new self(false, $errorCodes);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @return string[]
     */
    public function getErrorCodes(): array
    {
        return $this->errorCodes;
    }
}
