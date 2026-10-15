<?php
/** Joobox Cookie Banner. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
class Jooim_Cookie_Banner extends Module
{
    private const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner';
    private const KEYS = ['JOO_CB_POLICY', 'JOO_CB_REVISION', 'JOO_CB_INVENTORY', 'JOO_CB_UPDATE', 'JOO_CB_GOOGLE'];

    public function __construct()
    {
        $this->name = 'jooim_cookie_banner';
        $this->tab = 'front_office_features';
        $this->version = '1.1.0';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->bootstrap = true;
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
        parent::__construct();
        $this->displayName = 'Joobox Cookie Banner';
        $this->description = 'Shop-specific cookie preferences with explicit opt-in and withdrawal.';
    }

    public function install()
    {
        return parent::install() && $this->registerHook('displayHeader') && $this->registerHook('displayFooter');
    }

    public function uninstall()
    {
        foreach (self::KEYS as $key) {
            Configuration::deleteByName($key);
        }
        return parent::uninstall();
    }

    private function shopValue($key, $default = '')
    {
        $value = Configuration::get($key, null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        return $value === false ? $default : $value;
    }

    public function text($key)
    {
        static $catalogs = [];
        $iso = strtolower((string) $this->context->language->iso_code);
        if (!preg_match('/^[a-z]{2}$/D', $iso)) {
            $iso = 'en';
        }
        if ($iso === 'no') {
            $iso = 'nb';
        }
        if (!isset($catalogs[$iso])) {
            $base = json_decode(file_get_contents(__DIR__ . '/translations/en.json'), true);
            $path = __DIR__ . '/translations/' . $iso . '.json';
            $catalogs[$iso] = array_merge($base, is_file($path) ? (array) json_decode(file_get_contents($path), true) : []);
        }
        return isset($catalogs[$iso][$key]) ? $catalogs[$iso][$key] : $key;
    }

    private function escape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function googleSettings()
    {
        $settings = (array) json_decode($this->shopValue('JOO_CB_GOOGLE', '{}'), true);
        return [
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
        $this->context->controller->registerJavascript('joo-cookie', 'modules/' . $this->name . '/views/js/consent.js', ['position' => 'bottom', 'priority' => 50]);
        $google = $this->googleSettings();
        // A synchronous local script prevents footer asset order from racing consent defaults.
        return '<script src="' . $this->escape($this->_path . 'views/js/consent-core.js?v=' . $this->version)
            . '" data-joo-shop="' . (int) $this->context->shop->id
            . '" data-joo-path="' . $this->escape($this->context->shop->getBaseURI())
            . '" data-joo-revision="' . max(1, (int) $this->shopValue('JOO_CB_REVISION', 1))
            . '" data-joo-mode="' . $google['mode'] . '" data-joo-gtm="' . $this->escape($google['gtm'])
            . '" data-joo-wait="' . $google['wait'] . '" data-joo-redaction="' . (int) $google['redaction']
            . '" data-joo-passthrough="' . (int) $google['passthrough'] . '"></script>';
    }

    public function hookDisplayFooter()
    {
        $labels = [];
        foreach (['title', 'message', 'accept', 'reject', 'save', 'settings', 'withdraw', 'necessary', 'preferences', 'analytics', 'marketing', 'policy', 'close', 'attribution', 'ad_user_data', 'ad_personalization', 'advanced_notice'] as $key) {
            $labels[$key] = $this->text($key);
        }
        $inventory = json_decode($this->shopValue('JOO_CB_INVENTORY', '{}'), true);
        $lang = (int) $this->context->language->id;
        $fallback = (int) Configuration::get('PS_LANG_DEFAULT', null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        $this->context->smarty->assign([
            'joo_labels' => $labels,
            'joo_advanced' => $this->googleSettings()['mode'] === 'advanced',
            'joo_shop' => (int) $this->context->shop->id,
            'joo_path' => $this->context->shop->getBaseURI(),
            'joo_revision' => max(1, (int) $this->shopValue('JOO_CB_REVISION', 1)),
            'joo_policy' => $this->shopValue('JOO_CB_POLICY'),
            'joo_inventory' => $inventory[$lang] ?? $inventory[$fallback] ?? '',
        ]);
        return $this->display(__FILE__, 'views/templates/hook/consent.tpl');
    }

    public function getContent()
    {
        if (Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayWarning('Select one shop to configure its cookie policy.');
        }
        if (!$this->context->employee->hasAuthOnShop((int) $this->context->shop->id)) {
            return $this->displayError('Permission denied.');
        }
        $output = '';
        $token = Tools::getAdminTokenLite('AdminModules');
        $group = (int) $this->context->shop->id_shop_group;
        $shop = (int) $this->context->shop->id;
        if (Tools::isSubmit('joo_save') || Tools::isSubmit('joo_check')) {
            if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
                return $this->displayError('POST required.');
            }
            if (!is_string(Tools::getValue('joo_token')) || !hash_equals($token, Tools::getValue('joo_token'))) {
                return $this->displayError('Invalid security token.');
            }
            if (!$this->context->employee->can('edit', 'AdminModules')) {
                return $this->displayError('Permission denied.');
            }
            if (Tools::isSubmit('joo_save')) {
                $url = Tools::getValue('joo_policy');
                $revision = Tools::getValue('joo_revision');
                $inventory = Tools::getValue('joo_inventory', []);
                $valid = is_string($url) && strlen($url) <= 2048 && filter_var($url, FILTER_VALIDATE_URL) && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
                $valid = $valid && is_scalar($revision) && ctype_digit((string) $revision) && (int) $revision > 0 && (int) $revision <= 2147483647 && is_array($inventory);
                $mode = Tools::getValue('joo_google_mode', 'basic');
                $gtm = Tools::getValue('joo_gtm', '');
                $wait = Tools::getValue('joo_wait', '500');
                $valid = $valid && in_array($mode, ['basic', 'advanced'], true) && is_string($gtm)
                    && ($gtm === '' || preg_match('/^GTM-[A-Z0-9]+$/D', $gtm))
                    && is_scalar($wait) && ctype_digit((string) $wait) && (int) $wait <= 2000
                    && ($mode !== 'advanced' || Tools::getValue('joo_advanced_confirm') === '1');
                $google = ['mode' => $mode, 'gtm' => $gtm, 'wait' => (int) $wait,
                    'redaction' => Tools::getValue('joo_redaction', '1') === '1',
                    'passthrough' => Tools::getValue('joo_passthrough', '0') === '1'];
                $clean = [];
                foreach (Language::getLanguages(false) as $language) {
                    $id = (int) $language['id_lang'];
                    $value = $inventory[$id] ?? '';
                    if (!is_string($value) || strlen($value) > 20000) {
                        $valid = false;
                    } else {
                        $clean[$id] = trim(strip_tags($value));
                    }
                }
                if (!$valid) {
                    $output .= $this->displayError('Invalid settings. Check the HTTPS policy URL, revision, inventory, GTM ID, consent wait and Advanced confirmation.');
                } else {
                    $ok = Configuration::updateValue('JOO_CB_GOOGLE', json_encode($google), false, $group, $shop);
                    $ok = Configuration::updateValue('JOO_CB_POLICY', $url, false, $group, $shop) && $ok;
                    $ok = Configuration::updateValue('JOO_CB_REVISION', (int) $revision, false, $group, $shop) && $ok;
                    $ok = Configuration::updateValue('JOO_CB_INVENTORY', json_encode($clean), false, $group, $shop) && $ok;
                    $output .= $ok ? $this->displayConfirmation('Saved for this shop.') : $this->displayError('Could not save all settings.');
                }
            } else {
                $this->checkUpdate($group, $shop);
            }
        }
        $e = function ($value) { return $this->escape($value); };
        $output .= '<section class="panel"><h2>Joobox Cookie Banner</h2><p>' . $e($this->text('support')) . '</p><p><a class="btn btn-default" href="https://joobox.eu/" target="_blank" rel="noopener noreferrer">' . $e($this->text('support_button')) . '</a> <a class="btn btn-default" href="' . self::REPOSITORY . '" target="_blank" rel="noopener noreferrer">GitHub</a></p></section>';
        $output .= '<form method="post" class="panel"><input type="hidden" name="joo_token" value="' . $e($token) . '"><h3>Cookie policy — shop ' . $shop . '</h3><p>Audit all integrations before launch. Increase the revision when purposes or vendors change. Optional scripts must use JooboxConsent.register().</p><label>HTTPS cookie policy URL <input class="form-control" type="url" name="joo_policy" required value="' . $e($this->shopValue('JOO_CB_POLICY')) . '"></label><label>Policy revision <input class="form-control" type="number" min="1" max="2147483647" name="joo_revision" required value="' . max(1, (int) $this->shopValue('JOO_CB_REVISION', 1)) . '"></label>';
        $inventory = (array) json_decode($this->shopValue('JOO_CB_INVENTORY', '{}'), true);
        foreach (Language::getLanguages(false) as $language) {
            $id = (int) $language['id_lang'];
            $output .= '<p><label>Purposes, vendors, cookie names and lifetimes (' . $e($language['name']) . ')<textarea class="form-control" name="joo_inventory[' . $id . ']" rows="5">' . $e($inventory[$id] ?? '') . '</textarea></label></p>';
        }
        $google = $this->googleSettings();
        $output .= '<h3>Google Consent Mode v2</h3><p>Basic blocks Google tags until consent. Advanced allows restricted cookieless Google requests before consent; enable only after reviewing your disclosures and legal basis. Meta and Heureka remain blocked until their category is granted.</p>'
            . '<label>Google mode <select class="form-control" name="joo_google_mode"><option value="basic"' . ($google['mode'] === 'basic' ? ' selected' : '') . '>Basic (recommended)</option><option value="advanced"' . ($google['mode'] === 'advanced' ? ' selected' : '') . '>Advanced (cookieless measurement)</option></select></label>'
            . '<p><label><input type="checkbox" name="joo_advanced_confirm" value="1"> I understand and authorize cookieless Google measurement before optional consent when Advanced is selected.</label></p>'
            . '<label>Optional GTM container ID <input class="form-control" name="joo_gtm" value="' . $e($google['gtm']) . '" placeholder="GTM-XXXXXXX"></label><p>Leave empty for direct gtag/Joobox GA4. With GTM, import gtm/joobox-consent.tpl on Consent Initialization, configure category-specific triggers and remove duplicate Google tags. Do not also install the container in the theme.</p>'
            . '<label>Consent wait (milliseconds, 0–2000) <input class="form-control" name="joo_wait" type="number" min="0" max="2000" value="' . $google['wait'] . '"></label>'
            . '<p><label>Ads data redaction <select name="joo_redaction"><option value="1"' . ($google['redaction'] ? ' selected' : '') . '>Enabled</option><option value="0"' . (!$google['redaction'] ? ' selected' : '') . '>Disabled</option></select></label></p>'
            . '<p><label>URL passthrough <select name="joo_passthrough"><option value="0"' . (!$google['passthrough'] ? ' selected' : '') . '>Disabled (recommended)</option><option value="1"' . ($google['passthrough'] ? ' selected' : '') . '>Enabled</option></select></label></p>'
            . '<p>Diagnostics: window.JooboxConsent.diagnostics(). Consent schema 2 requires a new choice after upgrading. Do not place tracking scripts before this module in displayHeader.</p>';
        $output .= '<button class="btn btn-primary" name="joo_save" value="1">Save</button></form>';
        $update = (array) json_decode($this->shopValue('JOO_CB_UPDATE', '{}'), true);
        $latest = $update['version'] ?? '';
        $status = $latest ? (version_compare($latest, $this->version, '>') ? 'A new module version is available.' : 'No newer stable version is available.') : 'Unavailable / not checked.';
        return $output . '<form method="post" class="panel"><h3>Update check</h3><input type="hidden" name="joo_token" value="' . $e($token) . '"><p>Current module version: ' . $e($this->version) . '</p><p>Latest version on GitHub: ' . $e($latest ?: 'Unavailable') . '</p><p>Last checked (UTC): ' . $e($update['checked'] ?? 'Never') . '</p><p><strong>Update status: ' . $e($status) . '</strong></p><p>For PrestaShop installation, do not use GitHub automatic &quot;Source code ZIP&quot;. Use only the installation ZIP file from the release assets.</p><button class="btn btn-default" name="joo_check" value="1">Check GitHub releases</button></form>';
    }

    private function checkUpdate($group, $shop)
    {
        $result = ['checked' => gmdate('Y-m-d H:i:s'), 'version' => ''];
        if (function_exists('curl_init')) {
            $curl = curl_init('https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner/releases/latest');
            curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_USERAGENT => 'JooboxCookieBanner/' . $this->version, CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json']]);
            $body = curl_exec($curl);
            $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            $data = is_string($body) && strlen($body) <= 1048576 ? json_decode($body, true) : null;
            if ($code === 200 && is_array($data) && empty($data['draft']) && empty($data['prerelease']) && is_string($data['tag_name'] ?? null) && preg_match('/^v?(\d+\.\d+\.\d+)$/D', $data['tag_name'] ?? '', $match)) {
                $result['version'] = $match[1];
            }
        }
        Configuration::updateValue('JOO_CB_UPDATE', json_encode($result), false, $group, $shop);
    }
}
