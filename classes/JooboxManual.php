<?php
/** Local user documentation only: no requests, tracking, configuration writes or Markdown execution. */
if (!class_exists('JooboxModuleManual', false)) {
    class JooboxModuleManual
    {
        public static function data($root, $language)
        {
            $locale = !empty($language->locale) ? $language->locale : ($language->iso_code ?? 'en');
            $locale = strtolower(str_replace('_', '-', (string) $locale));
            $base = explode('-', $locale)[0];
            $aliases = ['no' => 'nb', 'nn' => 'nb'];
            $base = $aliases[$base] ?? $base;
            if (!preg_match('/^[a-z]{2}$/D', $base) || !is_file($root . '/views/manual/' . $base . '.json')) {
                $base = 'en';
            }
            $path = $root . '/views/manual/' . $base . '.json';
            return is_file($path) ? (array) json_decode(file_get_contents($path), true) : [];
        }

        public static function title($root, $language)
        {
            $data = self::data($root, $language);
            return $data['title'] ?? 'Manual';
        }

        public static function render($root, $language, $module, $version)
        {
            $data = self::data($root, $language);
            $escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
            $html = '<article class="jooim-manual" lang="' . $escape($data['language'] ?? 'en') . '"><h3>'
                . $escape($data['title'] ?? 'Manual') . '</h3><p>' . $escape($module . ' ' . $version) . '</p><p>'
                . $escape($data['scope'] ?? '') . '</p><nav class="jooim-manual-index">';
            foreach ($data['sections'] ?? [] as $section) {
                $html .= '<a href="#' . $escape($module . '-manual-' . $section['id']) . '">' . $escape($section['title']) . '</a> ';
            }
            $html .= '</nav>';
            foreach ($data['sections'] ?? [] as $section) {
                $html .= '<section id="' . $escape($module . '-manual-' . $section['id']) . '"><h4>' . $escape($section['title'])
                    . '</h4><p>' . nl2br($escape($section['text']), false) . '</p></section>';
            }
            $html .= '<pre>' . $escape($data['examples'] ?? '') . '</pre>';
            $repo = 'https://github.com/JOO-INTERNET-MEDIA-LTD/' . rawurlencode($module);
            $html .= '<p><a target="_blank" rel="noopener noreferrer" href="' . $escape($repo . '/blob/main/README.' . ($data['language'] ?? 'en') . '.md') . '">GitHub</a> · '
                . '<a target="_blank" rel="noopener noreferrer" href="https://support.joobox.eu">Joobox</a> · <a target="_blank" rel="noopener noreferrer" href="' . $escape($repo . '/blob/main/LICENSE') . '">Joobox Module License 1.0</a></p></article>';
            // English uses the root README.md convention.
            return str_replace('/README.en.md', '/README.md', $html);
        }
    }
}
