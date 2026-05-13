<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Infrastructure\PrestaShop\Hook;

use GoogleCaptchaAuth\Application\Handler\ValidateRecaptchaHandler;
use Tools;

final class AuthenticationBeforeHook
{
    private ValidateRecaptchaHandler $handler;
    private string $errorMessage;

    public function __construct(ValidateRecaptchaHandler $handler, string $errorMessage)
    {
        $this->handler = $handler;
        $this->errorMessage = $errorMessage;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function handle(array $params): void
    {
        unset($params);

        $controller = \Context::getContext()->controller;
        if (!is_object($controller) || !property_exists($controller, 'php_self')) {
            return;
        }

        if ((string) $controller->php_self !== 'authentication') {
            return;
        }

        $token = (string) Tools::getValue('g-recaptcha-response', '');
        $result = $this->handler->handle($token);
        if ($result->isSuccess()) {
            return;
        }

        if (property_exists($controller, 'errors') && is_array($controller->errors)) {
            $controller->errors[] = $this->errorMessage;
        }
    }
}
