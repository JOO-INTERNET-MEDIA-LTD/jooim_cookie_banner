<?php
/** Joobox Cookie Banner. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
class Jooim_Cookie_Banner extends Module
{
    private const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner';
    private const KEYS = ['JOO_CB_POLICY', 'JOO_CB_REVISION', 'JOO_CB_INVENTORY', 'JOO_CB_UPDATE'];

    public function __construct()
    {
        $this->name = 'jooim_cookie_banner';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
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

    public function hookDisplayHeader()
    {
        $this->context->controller->registerStylesheet('joo-cookie', 'modules/' . $this->name . '/views/css/consent.css', ['media' => 'all', 'priority' => 50]);
        $this->context->controller->registerJavascript('joo-cookie', 'modules/' . $this->name . '/views/js/consent.js', ['position' => 'bottom', 'priority' => 50]);
    }

    public function hookDisplayFooter()
    {
        $labels = [];
        foreach (['title', 'message', 'accept', 'reject', 'save', 'settings', 'withdraw', 'necessary', 'preferences', 'analytics', 'marketing', 'policy', 'close', 'attribution'] as $key) {
            $labels[$key] = $this->text($key);
        }
        $inventory = json_decode($this->shopValue('JOO_CB_INVENTORY', '{}'), true);
        $lang = (int) $this->context->language->id;
        $fallback = (int) Configuration::get('PS_LANG_DEFAULT', null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        $this->context->smarty->assign([
            'joo_labels' => $labels,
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
                    $output .= $this->displayError('Enter an HTTPS policy URL, a positive revision and valid inventory text.');
                } else {
                    $ok = Configuration::updateValue('JOO_CB_POLICY', $url, false, $group, $shop);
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
