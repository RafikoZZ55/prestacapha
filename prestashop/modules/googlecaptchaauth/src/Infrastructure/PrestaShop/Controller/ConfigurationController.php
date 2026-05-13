<?php

declare(strict_types=1);

namespace GoogleCaptchaAuth\Infrastructure\PrestaShop\Controller;

use AdminController;
use Configuration;
use GoogleCaptchaAuth;
use HelperForm;
use Tools;

final class ConfigurationController
{
    private GoogleCaptchaAuth $module;

    public function __construct(GoogleCaptchaAuth $module)
    {
        $this->module = $module;
    }

    public function handle(): string
    {
        $output = '';

        if (Tools::isSubmit('submitGoogleCaptchaAuth')) {
            $enabled = (int) Tools::getValue(GoogleCaptchaAuth::CFG_ENABLED, 0);
            $siteKey = trim((string) Tools::getValue(GoogleCaptchaAuth::CFG_SITE_KEY, ''));
            $secretKey = trim((string) Tools::getValue(GoogleCaptchaAuth::CFG_SECRET_KEY, ''));

            Configuration::updateValue(GoogleCaptchaAuth::CFG_ENABLED, $enabled);
            Configuration::updateValue(GoogleCaptchaAuth::CFG_SITE_KEY, $siteKey);
            Configuration::updateValue(GoogleCaptchaAuth::CFG_SECRET_KEY, $secretKey);

            $output .= $this->module->displayConfirmation($this->module->l('Settings updated.'));
        }

        return $output . $this->renderForm();
    }

    private function renderForm(): string
    {
        $fieldsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->module->l('Google reCAPTCHA v2'),
                    'icon' => 'icon-shield',
                ],
                'input' => [
                    [
                        'type' => 'switch',
                        'label' => $this->module->l('Enable module'),
                        'name' => GoogleCaptchaAuth::CFG_ENABLED,
                        'is_bool' => true,
                        'values' => [
                            ['id' => 'active_on', 'value' => 1, 'label' => $this->module->l('Yes')],
                            ['id' => 'active_off', 'value' => 0, 'label' => $this->module->l('No')],
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->module->l('reCAPTCHA site key'),
                        'name' => GoogleCaptchaAuth::CFG_SITE_KEY,
                        'required' => true,
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->module->l('reCAPTCHA secret key'),
                        'name' => GoogleCaptchaAuth::CFG_SECRET_KEY,
                        'required' => true,
                    ],
                ],
                'submit' => [
                    'title' => $this->module->l('Save'),
                    'name' => 'submitGoogleCaptchaAuth',
                ],
            ],
        ];

        $helper = new HelperForm();
        $helper->module = $this->module;
        $helper->name_controller = $this->module->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->module->name;
        $helper->submit_action = 'submitGoogleCaptchaAuth';
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');
        $helper->fields_value = [
            GoogleCaptchaAuth::CFG_ENABLED => (int) Configuration::get(GoogleCaptchaAuth::CFG_ENABLED, 1),
            GoogleCaptchaAuth::CFG_SITE_KEY => (string) Configuration::get(GoogleCaptchaAuth::CFG_SITE_KEY, ''),
            GoogleCaptchaAuth::CFG_SECRET_KEY => (string) Configuration::get(GoogleCaptchaAuth::CFG_SECRET_KEY, ''),
        ];

        return $helper->generateForm([$fieldsForm]);
    }
}
