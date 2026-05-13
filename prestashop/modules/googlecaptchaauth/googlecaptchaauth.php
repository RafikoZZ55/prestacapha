<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

use GoogleCaptchaAuth\Application\Handler\ValidateRecaptchaHandler;
use GoogleCaptchaAuth\Infrastructure\Google\GoogleRecaptchaApiClient;
use GoogleCaptchaAuth\Infrastructure\PrestaShop\Controller\ConfigurationController;
use GoogleCaptchaAuth\Infrastructure\PrestaShop\Hook\AuthenticationBeforeHook;
use GoogleCaptchaAuth\Infrastructure\PrestaShop\Hook\DisplayCaptchaHook;
use GoogleCaptchaAuth\Infrastructure\PrestaShop\Hook\RegisterCustomerBeforeHook;

require_once __DIR__ . '/src/autoload.php';

class GoogleCaptchaAuth extends Module
{
    public const CFG_SITE_KEY = 'GCA_SITE_KEY';
    public const CFG_SECRET_KEY = 'GCA_SECRET_KEY';
    public const CFG_ENABLED = 'GCA_ENABLED';

    private ?ValidateRecaptchaHandler $validateRecaptchaHandler = null;
    private ?ConfigurationController $configurationController = null;

    public function __construct()
    {
        $this->name = 'googlecaptchaauth';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'raf mal';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = 'Google reCAPTCHA';
        $this->description = 'Adds reCAPTCHA v2 checkbox to login and registration forms.';
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => _PS_VERSION_];
    }

    public function install(): bool
    {
        return parent::install()
            && $this->registerHook('displayCustomerLoginForm')
            && $this->registerHook('displayCustomerAccountForm')
            && $this->registerHook('actionCustomerAccountAddBefore')
            && $this->registerHook('actionAuthenticationBefore')
            && Configuration::updateValue(self::CFG_ENABLED, 1)
            && Configuration::updateValue(self::CFG_SITE_KEY, '')
            && Configuration::updateValue(self::CFG_SECRET_KEY, '');
    }

    public function uninstall(): bool
    {
        return Configuration::deleteByName(self::CFG_ENABLED)
            && Configuration::deleteByName(self::CFG_SITE_KEY)
            && Configuration::deleteByName(self::CFG_SECRET_KEY)
            && parent::uninstall();
    }

    public function getContent(): string
    {
        return $this->getConfigurationController()->handle();
    }

    public function hookDisplayCustomerLoginForm(array $params): string
    {
        return $this->getDisplayCaptchaHook()->render($params);
    }

    public function hookDisplayCustomerAccountForm(array $params): string
    {
        return $this->getDisplayCaptchaHook()->render($params);
    }

    public function hookActionCustomerAccountAddBefore(array $params): void
    {
        $this->getRegisterCustomerBeforeHook()->handle($params);
    }

    public function hookActionAuthenticationBefore(array $params): void
    {
        $this->getAuthenticationBeforeHook()->handle($params);
    }

private function getDisplayCaptchaHook(): DisplayCaptchaHook
{
    return new DisplayCaptchaHook(
        $this,
        $this->context
    );
}

    private function getRegisterCustomerBeforeHook(): RegisterCustomerBeforeHook
    {
        return new RegisterCustomerBeforeHook(
            $this->getValidateRecaptchaHandler(),
            $this->l('Captcha validation failed. Please try again.')
        );
    }
    private function getAuthenticationBeforeHook(): AuthenticationBeforeHook
    {
        return new AuthenticationBeforeHook(
            $this->getValidateRecaptchaHandler(),
            $this->l('Captcha validation failed. Please try again.')
        );
    }

    private function getValidateRecaptchaHandler(): ValidateRecaptchaHandler
    {
        if ($this->validateRecaptchaHandler === null) {
            $this->validateRecaptchaHandler = new ValidateRecaptchaHandler(
                new GoogleRecaptchaApiClient()
            );
        }

        return $this->validateRecaptchaHandler;
    }

    private function getConfigurationController(): ConfigurationController
    {
        if ($this->configurationController === null) {
            $this->configurationController = new ConfigurationController($this);
        }

        return $this->configurationController;
    }
}
