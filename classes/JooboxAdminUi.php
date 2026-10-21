<?php
/** Shared Joobox configuration rendering, UI contract 1.0. No configuration writes. */
if (!defined('_PS_VERSION_')) { exit; }
if (!class_exists('JooboxModuleAdminUi', false)) {
    class JooboxModuleAdminUi
    {
        private $translate;
        public function __construct($translate) { $this->translate = $translate; }
        public function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
        public function t($value) { return $this->e(call_user_func($this->translate, $value)); }
        public function token($name, $value) { return '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">'; }
        public function support($repository)
        {
            return '<section class="panel jb-support"><h3>' . $this->t('Joobox support for this module') . '</h3><p>'
                . $this->t('This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.')
                . '</p><a class="btn btn-primary" href="https://support.joobox.eu" target="_blank" rel="noopener noreferrer">' . $this->t('Get Joobox support')
                . '</a> <a class="btn btn-default" href="' . $this->e($repository) . '" target="_blank" rel="noopener noreferrer">GitHub</a></section>';
        }
        public function updates($version, $latest, $checked, $status, $token, $submit)
        {
            return '<section class="panel jb-updates"><h3>' . $this->t('Update check') . '</h3><p>' . $this->t('Current module version') . ': ' . $this->e($version)
                . '</p><p>' . $this->t('Latest version on GitHub') . ': ' . $this->e($latest ?: '—') . '</p><p>' . $this->t('Last checked') . ': ' . $this->e($checked ?: '—')
                . '</p><p><strong>' . $this->t('Update status') . ': ' . $this->t($status) . '</strong></p><p>'
                . $this->t('For PrestaShop installation, do not use GitHub automatic "Source code ZIP". Use only the installation ZIP file from the release assets.')
                . '</p><form method="post">' . $token . '<button class="btn btn-default" type="submit" name="' . $this->e($submit) . '" value="1">' . $this->t('Check now') . '</button></form></section>';
        }
        public function heading($title, $version, $icon = '')
        {
            return '<div class="jb-heading">' . ($icon ? '<img width="64" height="64" alt="" src="' . $this->e($icon) . '">' : '')
                . '<div><h2>' . $this->t($title) . '</h2><span class="jb-version">v' . $this->e($version) . '</span></div></div>';
        }
        public function field($name, $label, $value, $type = 'text', $options = [], $help = '')
        {
            $id = 'jb_' . $name;
            $html = '<div class="jb-field"><label for="' . $this->e($id) . '">' . $this->t($label) . '</label>';
            $attrs = ' class="form-control" id="' . $this->e($id) . '" name="' . $this->e($name) . '"' . ($help ? ' aria-describedby="' . $this->e($id) . '_help"' : '');
            if ($type === 'select') {
                $html .= '<select' . $attrs . '>';
                foreach ($options as $key => $text) { $html .= '<option value="' . $this->e($key) . '"' . ((string) $key === (string) $value ? ' selected' : '') . '>' . $this->t($text) . '</option>'; }
                $html .= '</select>';
            } elseif ($type === 'textarea') {
                $html .= '<textarea rows="5"' . $attrs . '>' . $this->e($value) . '</textarea>';
            } else {
                $html .= '<input type="' . $this->e($type) . '"' . $attrs . ' value="' . ($type === 'password' ? '' : $this->e($value)) . '"' . ($type === 'password' ? ' autocomplete="new-password"' : '') . '>';
                if ($type === 'password' && $value) { $html .= '<span class="jb-key-status">' . $this->t('Credential saved.') . '</span>'; }
            }
            if ($help) { $html .= '<p class="jb-help" id="' . $this->e($id) . '_help">' . $this->t($help) . '</p>'; }
            return $html . '</div>';
        }
        public function toggle($name, $label, $value)
        {
            $id = 'jb_' . $name;
            return '<div class="jb-switch-row"><label for="' . $this->e($id) . '">' . $this->t($label) . '</label><span class="jb-switch">'
                . '<input type="hidden" name="' . $this->e($name) . '" value="0"><input type="checkbox" role="switch" id="' . $this->e($id) . '" name="' . $this->e($name) . '" value="1"' . ($value ? ' checked' : '')
                . '><span class="jb-switch-track" aria-hidden="true"></span></span></div>';
        }
        public function diagnostics($rows)
        {
            $html = '<div class="jb-diagnostics"><h3>' . $this->t('Diagnostics') . '</h3><dl>';
            foreach ($rows as $label => $value) { $html .= '<dt>' . $this->t($label) . '</dt><dd>' . $this->t($value) . '</dd>'; }
            return $html . '</dl><p class="jb-help">' . $this->t('Configuration checks do not verify visitor consent or remote event acceptance. Test the storefront before production use.') . '</p></div>';
        }
        public function tabs()
        {
            return '<div class="jb-tabs" role="tablist" aria-label="'.$this->t('Module sections').'"><button type="button" id="joo-tab-settings" role="tab" aria-controls="joo-panel-settings">'.$this->t('Settings').'</button><button type="button" id="joo-tab-appearance" role="tab" aria-controls="joo-panel-appearance">'.$this->t('Appearance & Colors').'</button></div><div id="joo-panel-settings" role="tabpanel" aria-labelledby="joo-tab-settings">';
        }
        public function appearanceInfo()
        {
            return '</div><div id="joo-panel-appearance" role="tabpanel" aria-labelledby="joo-tab-appearance"><h3>'.$this->t('Appearance & Colors').'</h3><p>'.$this->t('This module has no customer-facing banner or dialog. Its footer credit follows the storefront theme. Configure consent appearance in your CMP.').'</p></div>';
        }
        public function save($name) { return '<div class="jb-actions"><button class="btn btn-primary" type="submit" name="' . $this->e($name) . '" value="1">' . $this->t('Save') . '</button></div>'; }
        public static function duplicateWarning($vendor)
        {
            $names = ['ga4'=>['ps_googleanalytics','ganalytics','googleanalytics'], 'meta'=>['ps_facebook','facebookpixel','facebook'], 'heureka'=>['heurekaconversion','heureka_tracking']][$vendor] ?? [];
            $active = [];
            foreach ($names as $name) if (Module::isEnabled($name)) $active[] = $name;
            return $active ? implode(', ', $active) : 'No';
        }
        public static function sourceOptions() { return ['auto' => 'Automatic (native Joobox or verified Cookiebot)', 'joobox' => 'GDPR Cookie Consent & Google Consent Mode v2', 'cookiebot' => 'Cookiebot', 'custom' => 'Custom CMP adapter']; }
        public static function validSource($source) { return is_string($source) && array_key_exists($source, self::sourceOptions()); }
        public static function provider($path, $shop, $source, $expected)
        {
            $e = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
            return '<script src="' . $e($path) . '" data-joo-shop="' . (int) $shop . '" data-joo-source="' . $e($source ?: 'auto') . '" data-joo-native-expected="' . ($expected ? '1' : '0') . '"></script>';
        }
    }
}
