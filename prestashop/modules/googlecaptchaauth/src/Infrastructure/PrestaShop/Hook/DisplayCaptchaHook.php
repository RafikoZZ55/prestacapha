<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Infrastructure\PrestaShop\Hook;

use Configuration;
use Context;
use GoogleCaptchaAuth;

final class DisplayCaptchaHook
{
    private GoogleCaptchaAuth $module;
    private Context $context;

    public function __construct(
        GoogleCaptchaAuth $module,
        Context $context
    ) {
        $this->module = $module;
        $this->context = $context;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function render(array $params): string
    {
        unset($params);

        if (!(bool) Configuration::get(GoogleCaptchaAuth::CFG_ENABLED)) {
            return '';
        }

        $siteKey = trim((string) Configuration::get(GoogleCaptchaAuth::CFG_SITE_KEY));

        if ($siteKey === '') {
            return '';
        }

        $this->context->smarty->assign([
            'gca_site_key' => $siteKey,
        ]);

        return $this->module->fetch(
            'module:' . $this->module->name . '/views/templates/hook/recaptcha_checkbox.tpl'
        );
    }
}