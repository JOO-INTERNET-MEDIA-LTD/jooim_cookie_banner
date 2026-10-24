<?php
/** jooim Cookie banner. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
require_once __DIR__ . '/classes/JooboxAdminUi.php';
require_once __DIR__ . '/classes/JooboxManual.php';
require_once __DIR__ . '/classes/JooboxTranslations.php';
require_once __DIR__ . '/classes/JooboxReleaseCheck.php';
require_once __DIR__ . '/classes/ConsentAppearance.php';
require_once __DIR__ . '/classes/ConsentJournal.php';
require_once __DIR__ . '/classes/ConsentAdministration.php';
require_once __DIR__ . '/classes/ConsentModulePresentation.php';
class Jooim_Cookie_Banner extends Module
{
    use JooimConsentAdministration;
    private const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner';
    private const KEYS = ['JOO_CB_POLICY', 'JOO_CB_REVISION', 'JOO_CB_INVENTORY', 'JOO_CB_UPDATE', 'JOO_CB_GOOGLE', 'JOO_CB_TEXTS', 'JOO_CB_APPEARANCE', 'JOO_CB_AUDIT', 'JOO_CB_MODULES'];

    public function __construct()
    {
        $this->name = 'jooim_cookie_banner';
        $this->tab = 'front_office_features';
        $this->version = '1.02.01';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->bootstrap = true;
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
        parent::__construct();
        $this->displayName = $this->text('module_name');
        $this->description = $this->text('module_description');
    }

    public function install()
    {
        return parent::install() && (new JooimConsentJournal())->install() && $this->registerHook('displayHeader') && $this->registerHook('displayFooter');
    }

    public function uninstall()
    {
        if (!(new JooimConsentJournal())->uninstall()) return false;
        foreach (self::KEYS as $key) {
            Configuration::deleteByName($key);
        }
        return parent::uninstall();
    }

    private function shopValue($key, $default = '')
    {
        if (in_array($key, ['JOO_CB_TEXTS','JOO_CB_APPEARANCE','JOO_CB_AUDIT','JOO_CB_MODULES'], true) && Shop::isFeatureActive() && !Configuration::hasKey($key, null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id)) return $default;
        $value = Configuration::get($key, null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        return $value === false ? $default : $value;
    }

    public const FRONT_TEXTS = [
        'title'=>'Banner heading', 'message'=>'Consent message', 'accept'=>'Accept button',
        'reject'=>'Reject button', 'save'=>'Save button', 'settings'=>'Preferences button',
        'withdraw'=>'Withdrawal button', 'necessary'=>'Necessary category', 'preferences'=>'Preferences category',
        'analytics'=>'Analytics category', 'marketing'=>'Marketing category', 'policy'=>'Policy link',
        'close'=>'Close button', 'attribution'=>'Footer attribution text', 'ad_user_data'=>'Advertising user data category',
        'ad_personalization'=>'Advertising personalization category', 'advanced_notice'=>'Advanced mode notice', 'recording_error'=>'Recording error message', 'recording_retry'=>'Retry recording button',
    ];

    private function catalog($iso) { return JooboxModuleTranslations::catalog(__DIR__, $iso, $iso); }

    public function text($key) { return JooboxModuleTranslations::text(__DIR__, $this->name, $this->context, $key); }

    private function languages()
    {
        return Language::getLanguages(false, (int) $this->context->shop->id);
    }

    private function storefrontTexts()
    {
        $overrides = (array) json_decode($this->shopValue('JOO_CB_TEXTS', '{}'), true);
        $id = (int) $this->context->language->id;
        $labels = [];
        foreach (self::FRONT_TEXTS as $key => $label) {
            $value = $overrides[$id][$key] ?? '';
            $labels[$key] = is_string($value) && trim($value) !== '' ? $value : $this->text($key);
        }
        return $labels;
    }

    private function escape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function googleSettings()
    {
        $settings = (array) json_decode($this->shopValue('JOO_CB_GOOGLE', '{}'), true);
        return [
            'source' => JooboxModuleAdminUi::validSource($settings['source'] ?? 'joobox') ? ($settings['source'] ?? 'joobox') : 'joobox',
            'enabled' => ($settings['enabled'] ?? true) === true,
            'mode' => ($settings['mode'] ?? '') === 'advanced' ? 'advanced' : 'basic',
            'gtm' => is_string($settings['gtm'] ?? null) && preg_match('/^GTM-[A-Z0-9]+$/D', $settings['gtm']) ? $settings['gtm'] : '',
            'wait' => min(2000, max(0, (int) ($settings['wait'] ?? 500))),
            'redaction' => ($settings['redaction'] ?? true) === true,
            'passthrough' => ($settings['passthrough'] ?? false) === true,
        ];
    }

    public function hookDisplayHeader()
    {
        $this->context->controller->registerStylesheet('joo-cookie', 'modules/' . $this->name . '/views/css/consent.css', ['media' => 'all', 'priority' => 50]);
        $this->context->controller->registerJavascript('joo-cookie', 'modules/' . $this->name . '/views/js/consent.js', ['position' => 'bottom', 'priority' => 50, 'version' => $this->version . '-' . substr(hash_file('sha256', __DIR__ . '/views/js/consent.js'), 0, 12)]);
        $this->context->controller->registerJavascript('joo-cookie-journal', 'modules/' . $this->name . '/views/js/consent-journal.js', ['position'=>'bottom','priority'=>49,'version'=>substr(hash_file('sha256',__DIR__.'/views/js/consent-journal.js'),0,12)]);
        $google = $this->googleSettings();
        if ($google['source'] !== 'joobox' && $google['source'] !== 'auto') {
            return JooboxModuleAdminUi::provider($this->_path . 'views/js/consent-provider.js?v=' . substr(hash_file('sha256', __DIR__ . '/views/js/consent-provider.js'), 0, 12), $this->context->shop->id, $google['source'], false);
        }
        // A synchronous local script prevents footer asset order from racing consent defaults.
        return '<script src="' . $this->escape($this->_path . 'views/js/consent-core.js?v=' . $this->version . '-' . substr(hash_file('sha256', __DIR__ . '/views/js/consent-core.js'), 0, 12))
            . '" data-joo-shop="' . (int) $this->context->shop->id
            . '" data-joo-path="' . $this->escape($this->context->shop->getBaseURI())
            . '" data-joo-revision="' . max(1, (int) $this->shopValue('JOO_CB_REVISION', 1))
            . '" data-joo-google="' . (int) $google['enabled'] . '" data-joo-mode="' . $google['mode'] . '" data-joo-gtm="' . $this->escape($google['gtm'])
            . '" data-joo-wait="' . $google['wait'] . '" data-joo-redaction="' . (int) $google['redaction']
            . '" data-joo-passthrough="' . (int) $google['passthrough'] . '"></script>';
    }

    public function appearanceSettings()
    {
        return JooimConsentAppearance::validate(json_decode($this->shopValue('JOO_CB_APPEARANCE', '{}'), true)) ?? JooimConsentAppearance::defaults();
    }

    private function appearancePreview()
    {
        $html = $this->hookDisplayFooter();
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
        $html = preg_replace('/href="[^"]*"/i', 'href="#"', $html);
        $css = file_get_contents(__DIR__ . '/views/css/consent.css');
        $script = file_get_contents(__DIR__ . '/views/js/appearance-preview.js');
        return '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="Content-Security-Policy" content="default-src &apos;none&apos;; style-src &apos;unsafe-inline&apos;; script-src &apos;unsafe-inline&apos;; img-src &apos;none&apos;; base-uri &apos;none&apos;; form-action &apos;none&apos;"><style>body{margin:0;font:14px Arial;}'.$css.'</style></head><body>'.$html.'<script>'.$script.'</script></body></html>';
    }

    public function hookDisplayFooter()
    {
        $labels = $this->storefrontTexts();
        $appearance = $this->appearanceSettings();
        $inventory = json_decode($this->shopValue('JOO_CB_INVENTORY', '{}'), true);
        $lang = (int) $this->context->language->id;
        $fallback = (int) Configuration::get('PS_LANG_DEFAULT', null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        $this->context->smarty->assign([
            'joo_journal_url' => $this->journalSettings()['enabled'] ? $this->context->link->getModuleLink($this->name,'record',[],Tools::usingSecureMode()) : '',
            'joo_policy_hash' => $this->journalSettings()['enabled'] ? $this->journalPolicyHash() : '',
            'joo_modules' => json_encode($this->moduleCategories()),
            'joo_journal_error' => $labels['recording_error'],
            'joo_retry' => $labels['recording_retry'],
            'joo_labels' => $labels,
            'joo_appearance_css'=>JooimConsentAppearance::style($appearance),
            'joo_appearance'=>$appearance,
            'joo_advanced' => $this->googleSettings()['mode'] === 'advanced',
            'joo_shop' => (int) $this->context->shop->id,
            'joo_path' => $this->context->shop->getBaseURI(),
            'joo_revision' => max(1, (int) $this->shopValue('JOO_CB_REVISION', 1)),
            'joo_policy' => $this->shopValue('JOO_CB_POLICY'),
            'joo_inventory' => $inventory[$lang] ?? $inventory[$fallback] ?? '',
        ]);
        return $this->display(__FILE__, 'views/templates/hook/consent.tpl');
    }

    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function getContent()
    {
        if (Shop::isFeatureActive() && Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayWarning($this->text('Select one shop to configure its cookie policy.'));
        }
        if (!$this->context->employee->hasAuthOnShop((int) $this->context->shop->id)) {
            return $this->displayError($this->text('Permission denied.'));
        }
        $output = '';
        $pending = null;
        $frontPending = null;
        $appearancePending = null;
        $modulesSubmitted = Tools::isSubmit('joo_save_modules');
        $consentSubmitted = Tools::isSubmit('joo_save_consent') || Tools::isSubmit('joo_export_consent');
        $appearanceSubmitted = Tools::isSubmit('joo_save_appearance') || Tools::isSubmit('joo_reset_appearance');
        $textsSubmitted = Tools::isSubmit('joo_save_texts') || Tools::isSubmit('joo_reset_texts');
        $token = Tools::getAdminTokenLite('AdminModules');
        $group = (int) $this->context->shop->id_shop_group;
        $shop = (int) $this->context->shop->id;
        if (Tools::isSubmit('joo_save') || Tools::isSubmit('joo_check') || $textsSubmitted || $appearanceSubmitted || $consentSubmitted || $modulesSubmitted) {
            if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
                return $this->displayError($this->text('POST required.'));
            }
            if (!is_string(Tools::getValue('joo_token')) || !hash_equals($token, Tools::getValue('joo_token'))) {
                return $this->displayError($this->text('Invalid security token.'));
            }
            if (!$this->context->employee->can('edit', 'AdminModulesSf') || !$this->getPermission('configure')) {
                return $this->displayError($this->text('Permission denied.'));
            }
            if ($modulesSubmitted) {
                $ok=$this->saveModuleCategories($group,$shop);
                $output .= $ok ? $this->displayConfirmation($this->text('Module categories saved.')) : $this->displayError($this->text('Unable to save module categories.'));
            } elseif ($consentSubmitted) {
                if (Tools::isSubmit('joo_export_consent')) {
                    if (!$this->exportConsentCsv($shop)) $output .= $this->displayError($this->text('Unable to export records. Check the date range and journal setup.'));
                } else {
                    $ok=$this->saveJournalSettings($group,$shop);
                    $output .= $ok ? $this->displayConfirmation($this->text('Consent settings saved.')) : $this->displayError($this->text('Invalid consent settings or journal storage unavailable.'));
                }
            } elseif ($appearanceSubmitted) {
                $values = Tools::isSubmit('joo_reset_appearance') ? JooimConsentAppearance::defaults() : JooimConsentAppearance::validate(Tools::getValue('joo_appearance', []));
                if ($values === null) $output .= $this->displayError($this->text('Invalid appearance settings. Use HEX colors and values within the allowed ranges.'));
                else {
                    $appearancePending = $values;
                    $ok = Configuration::updateValue('JOO_CB_APPEARANCE', json_encode($values), false, $group, $shop);
                    $output .= $ok ? $this->displayConfirmation($this->text('Appearance saved for this shop.')) : $this->displayError($this->text('Could not save all settings.'));
                }
            } elseif ($textsSubmitted) {
                $language = Tools::getValue('joo_text_language');
                $values = Tools::getValue('joo_texts', []);
                $ids = array_map(function ($row) { return (int) $row['id_lang']; }, $this->languages());
                $valid = is_scalar($language) && ctype_digit((string) $language) && in_array((int) $language, $ids, true) && is_array($values);
                $clean = [];
                if (!Tools::isSubmit('joo_reset_texts')) {
                    foreach (self::FRONT_TEXTS as $key => $label) {
                        $value = is_array($values) ? ($values[$key] ?? null) : null;
                        if (!is_string($value) || strlen($value) > 5000 || !preg_match('//u', $value)) { $valid = false; continue; }
                        $clean[$key] = trim(strip_tags($value));
                    }
                    if (is_array($values) && array_diff(array_keys($values), array_keys(self::FRONT_TEXTS))) $valid = false;
                }
                $frontPending = ['id'=>is_scalar($language)?(int)$language:0,'values'=>$clean];
                if (!$valid) $output .= $this->displayError($this->text('Invalid storefront texts.'));
                else {
                    $texts = (array) json_decode($this->shopValue('JOO_CB_TEXTS', '{}'), true);
                    if (Tools::isSubmit('joo_reset_texts')) unset($texts[(int) $language]);
                    else $texts[(int) $language] = $clean;
                    $ok = Configuration::updateValue('JOO_CB_TEXTS', json_encode($texts), false, $group, $shop);
                    if ($ok) $frontPending = null;
                    $output .= $ok ? $this->displayConfirmation($this->text('Texts saved for this language and shop.')) : $this->displayError($this->text('Could not save all settings.'));
                }
            } elseif (Tools::isSubmit('joo_save')) {
                $url = Tools::getValue('joo_policy');
                $revision = Tools::getValue('joo_revision');
                $inventory = Tools::getValue('joo_inventory', []);
                $valid = is_string($url) && strlen($url) <= 2048 && filter_var($url, FILTER_VALIDATE_URL) && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
                $valid = $valid && is_scalar($revision) && ctype_digit((string) $revision) && (int) $revision > 0 && (int) $revision <= 2147483647 && is_array($inventory);
                $mode = Tools::getValue('joo_google_mode', 'basic');
                $gtm = Tools::getValue('joo_gtm', '');
                $wait = Tools::getValue('joo_wait', '500');
                $source = Tools::getValue('joo_source', $this->googleSettings()['source']);
                $valid = $valid && JooboxModuleAdminUi::validSource($source) && in_array($mode, ['basic', 'advanced'], true) && is_string($gtm)
                    && ($gtm === '' || preg_match('/^GTM-[A-Z0-9]+$/D', $gtm))
                    && is_scalar($wait) && ctype_digit((string) $wait) && (int) $wait <= 2000
                    && ($mode !== 'advanced' || Tools::getValue('joo_advanced_confirm') === '1');
                $google = ['source' => is_string($source) ? $source : 'joobox', 'enabled' => Tools::getValue('joo_google_enabled', '1') === '1', 'mode' => is_string($mode) ? $mode : 'basic', 'gtm' => is_string($gtm) ? $gtm : '', 'wait' => is_scalar($wait) ? (int) $wait : 500,
                    'redaction' => Tools::getValue('joo_redaction', '1') === '1',
                    'passthrough' => Tools::getValue('joo_passthrough', '0') === '1'];
                $clean = [];
                foreach ($this->languages() as $language) {
                    $id = (int) $language['id_lang'];
                    $value = $inventory[$id] ?? '';
                    if (!is_string($value) || strlen($value) > 20000) {
                        $valid = false;
                    } else {
                        $clean[$id] = trim(strip_tags($value));
                    }
                }
                $pending = ['google'=>$google,'url'=>is_string($url)?$url:'','revision'=>is_scalar($revision)?$revision:1,'inventory'=>$clean,'confirmed'=>Tools::getValue('joo_advanced_confirm') === '1'];
                if (!$valid) {
                    $output .= $this->displayError($this->text('Invalid settings. Check the HTTPS policy URL, revision, inventory, GTM ID, consent wait and Advanced confirmation.'));
                } else {
                    $ok = Configuration::updateValue('JOO_CB_GOOGLE', json_encode($google), false, $group, $shop);
                    $ok = Configuration::updateValue('JOO_CB_POLICY', $url, false, $group, $shop) && $ok;
                    $ok = Configuration::updateValue('JOO_CB_REVISION', (int) $revision, false, $group, $shop) && $ok;
                    $ok = Configuration::updateValue('JOO_CB_INVENTORY', json_encode($clean), false, $group, $shop) && $ok;
                    $output .= $ok ? $this->displayConfirmation($this->text('Saved for this shop.')) : $this->displayError($this->text('Could not save all settings.'));
                }
            } else {
                $this->checkUpdate($group, $shop);
            }
        }
        $ui = new JooboxModuleAdminUi([$this, 'text']);
        $google = $pending['google'] ?? $this->googleSettings();
        $update = (array) json_decode($this->shopValue('JOO_CB_UPDATE', '{}'), true);
        if (empty($update['checked']) || !is_numeric($update['checked']) || $update['checked'] < time() - 21600) {
            $this->checkUpdate($group, $shop);
            $update = (array) json_decode($this->shopValue('JOO_CB_UPDATE', '{}'), true);
        }
        $status = ['none' => 'No published release is available.', 'source_only' => 'The release has no installation ZIP and SHA-256 assets.', 'unavailable' => 'The update check is unavailable.'][$update['status'] ?? 'unavailable'] ?? (version_compare($update['version'] ?? '', $this->version, '>') ? 'A new module version is available.' : 'The module is up to date.');
        $tokenHtml = $ui->token('joo_token', $token);
        $html = '<link rel="stylesheet" href="' . $this->escape($this->_path . 'views/css/admin.css?v=' . substr(hash_file('sha256', __DIR__ . '/views/css/admin.css'), 0, 12)) . '"><div class="joobox-admin">';
        $html .= $ui->support(self::REPOSITORY) . $ui->updates($this->version, $update['version'] ?? '', empty($update['checked']) ? '' : gmdate('Y-m-d H:i:s', (int) $update['checked']) . ' UTC', $status, $tokenHtml, 'joo_check');
        $html .= '<section class="panel jb-settings" data-joo-tabs data-initial-tab="' . ($modulesSubmitted ? 'modules' : ($consentSubmitted ? 'consent' : ($appearanceSubmitted ? 'appearance' : ($textsSubmitted ? 'texts' : 'settings')))) . '">' . $ui->heading('module_name', $this->version, $this->_path . 'logo.png') . '<div class="jb-tabs" role="tablist" aria-label="' . $ui->t('Module sections') . '"><button type="button" id="joo-tab-settings" role="tab" aria-controls="joo-panel-settings">' . $ui->t('Settings') . '</button><button type="button" id="joo-tab-texts" role="tab" aria-controls="joo-panel-texts">' . $ui->t('Storefront texts') . '</button><button type="button" id="joo-tab-appearance" role="tab" aria-controls="joo-panel-appearance">' . $ui->t('Appearance & Colors') . '</button><button type="button" id="joo-tab-consent" role="tab" aria-controls="joo-panel-consent">' . $ui->t('Consent') . '</button><button type="button" id="joo-tab-modules" role="tab" aria-controls="joo-panel-modules">' . $ui->t('Module list') . '</button><button type="button" id="joo-tab-manual" role="tab" aria-controls="joo-panel-manual">' . $this->escape(JooboxModuleManual::title(__DIR__, $this->context->language)) . '</button></div><div id="joo-panel-settings" role="tabpanel" aria-labelledby="joo-tab-settings"><form method="post" class="jb-form">' . $tokenHtml;
        $html .= '<div class="jb-switches">' . $ui->toggle('joo_google_enabled', 'Publish Google Consent Mode v2 signals', $google['enabled']) . $ui->toggle('joo_redaction', 'Ads data redaction', $google['redaction']) . $ui->toggle('joo_passthrough', 'URL passthrough', $google['passthrough']) . '</div><div class="jb-grid">';
        $html .= $ui->field('joo_source', 'Consent source', $google['source'], 'select', JooboxModuleAdminUi::sourceOptions());
        $html .= $ui->field('joo_google_mode', 'Google mode', $google['mode'], 'select', ['basic' => 'Basic (recommended)', 'advanced' => 'Advanced (cookieless measurement)']);
        $html .= $ui->field('joo_policy', 'HTTPS cookie policy URL', $pending['url'] ?? $this->shopValue('JOO_CB_POLICY'), 'url');
        $html .= $ui->field('joo_revision', 'Policy revision', $pending['revision'] ?? max(1, (int) $this->shopValue('JOO_CB_REVISION', 1)), 'number', [], 'Increase when purposes or vendors change.');
        $html .= $ui->field('joo_gtm', 'Optional GTM container ID', $google['gtm']);
        $html .= $ui->field('joo_wait', 'Consent wait (milliseconds, 0–2000)', $google['wait'], 'number');
        $html .= '</div>' . $ui->toggle('joo_advanced_confirm', 'I authorize cookieless Google measurement before optional consent in Advanced mode.', $pending['confirmed'] ?? ($google['mode'] === 'advanced'));
        $inventory = $pending['inventory'] ?? (array) json_decode($this->shopValue('JOO_CB_INVENTORY', '{}'), true);
        foreach ($this->languages() as $language) {
            $id = (int) $language['id_lang'];
            $html .= $ui->field('joo_inventory[' . $id . ']', $this->text('Purposes, vendors, cookie names and lifetimes') . ' (' . $language['name'] . ')', $inventory[$id] ?? '', 'textarea');
        }
        $html .= $ui->diagnostics(['Consent source' => JooboxModuleAdminUi::sourceOptions()[$google['source']], 'Public consent protocol' => '2.1 / 2.0', 'Google signal owner' => $google['enabled'] ? 'Joobox banner or selected external CMP' : 'Disabled', 'Runtime readiness' => 'Verify on storefront', 'Remote acceptance' => 'Not verified']);
        $html .= $ui->save('joo_save') . '</form></div><div id="joo-panel-texts" role="tabpanel" aria-labelledby="joo-tab-texts">';
        $html .= '<p>' . $ui->t('Use plain text. Empty fields use bundled translations.') . '</p>';
        $languages = $this->languages();
        $options = [];
        foreach ($languages as $language) $options[(int)$language['id_lang']] = $language['name'];
        $selected = $textsSubmitted ? (int) Tools::getValue('joo_text_language', 0) : (int) $this->context->language->id;
        if (!array_key_exists($selected, $options)) $selected = (int) key($options);
        $html .= '<div data-joo-language-picker hidden>' . $ui->field('joo_language_picker', 'Language', $selected, 'select', $options) . '</div>';
        $texts = (array) json_decode($this->shopValue('JOO_CB_TEXTS', '{}'), true);
        foreach ($languages as $language) {
            $id = (int) $language['id_lang'];
            $catalog = $this->catalog($language['iso_code'] ?? 'en');
            $html .= '<form method="post" class="jb-form jb-text-form" data-joo-language="' . $id . '">' . $tokenHtml . $ui->token('joo_text_language', $id) . '<h3>' . $ui->e($language['name']) . '</h3><div class="jb-text-grid">';
            foreach (self::FRONT_TEXTS as $key => $label) {
                $value = $frontPending && $frontPending['id'] === $id ? ($frontPending['values'][$key] ?? '') : ($texts[$id][$key] ?? '');
                if (trim($value) === '') $value = $catalog[$key] ?? '';
                $long = in_array($key, ['message', 'advanced_notice', 'recording_error'], true);
                $field = $ui->field('joo_texts[' . $key . ']', $label, $value, $long ? 'textarea' : 'text');
                if ($long) $field = str_replace(['class="jb-field"', 'rows="5"'], ['class="jb-field jb-text-long"', 'rows="3"'], $field);
                $html .= str_replace('jb_joo_texts[', 'jb_joo_texts_' . $id . '[', $field);
            }
            $html .= '</div>' . $ui->save('joo_save_texts') . '<div class="jb-actions"><button type="submit" class="btn btn-default" name="joo_reset_texts" value="1">' . $ui->t('Restore default texts') . '</button></div></form>';
        }
        $html .= '</div>' . JooimConsentAppearance::render($ui, $appearancePending ?? $this->appearanceSettings(), $tokenHtml, $this->appearancePreview()) . $this->renderConsentTab($ui, $tokenHtml) . $this->renderModuleListTab($ui, $tokenHtml) . '<div id="joo-panel-manual" role="tabpanel" aria-labelledby="joo-tab-manual">' . JooboxModuleManual::render(__DIR__, $this->context->language, $this->name, $this->version) . '</div></section></div><script src="' . $this->escape($this->_path . 'views/js/admin.js?v=' . substr(hash_file('sha256', __DIR__ . '/views/js/admin.js'), 0, 12)) . '"></script>';
        $colorLabels=[];foreach(JooimConsentAppearance::colors() as $key=>$spec)$colorLabels[$key]=$this->text($spec['group']).' — '.$this->text($spec['label']);
        $data = json_encode(['labels'=>$colorLabels,'light'=>JooimConsentAppearance::defaults(),'dark'=>JooimConsentAppearance::defaults('dark'),'contrastWarning'=>$this->text('Low contrast. Review the listed text, border and focus combinations before publishing.'),'contrastPass'=>$this->text('Checked color combinations meet the contrast targets.')], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
        $html .= '<script type="application/json" id="joo-appearance-data">'.$data.'</script><script src="'.$this->escape($this->_path.'views/js/appearance-admin.js?v='.substr(hash_file('sha256', __DIR__.'/views/js/appearance-admin.js'),0,12)).'"></script>';
        $html .= '<script src="'.$this->escape($this->_path.'views/js/module-list.js?v='.substr(hash_file('sha256',__DIR__.'/views/js/module-list.js'),0,12)).'"></script>';
        return $output . $html;
    }

    private function checkUpdate($group, $shop)
    {
        Configuration::updateValue('JOO_CB_UPDATE', json_encode(JooboxModuleReleaseCheck::fetch($this->name)), false, $group, $shop);
    }
}
