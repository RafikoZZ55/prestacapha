<?php

declare(strict_types=1);

spl_autoload_register(static function (string $className): void {
    $prefix = 'GoogleCaptchaAuth\\';
    $baseDir = __DIR__ . '/';

    if (strncmp($prefix, $className, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $filePath = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($filePath)) {
        require_once $filePath;
    }
});
