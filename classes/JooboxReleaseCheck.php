<?php
if (!defined('_PS_VERSION_')) { exit; }
if (!class_exists('JooboxModuleReleaseCheck', false)) {
    class JooboxModuleReleaseCheck
    {
        public static function parse($body, $module, $status)
        {
            $result = ['checked' => time(), 'version' => '', 'status' => 'unavailable'];
            if ($status === 404) { $result['status'] = 'none'; return $result; }
            $data = is_string($body) ? json_decode($body, true) : null;
            if ($status !== 200 || !is_array($data) || !empty($data['draft']) || !empty($data['prerelease'])
                || !is_string($data['tag_name'] ?? null) || !preg_match('/^v?(\d+\.\d+\.\d+)$/D', $data['tag_name'], $m)) return $result;
            $result['version'] = $m[1];
            $names = array_column(is_array($data['assets'] ?? null) ? $data['assets'] : [], 'name');
            $zip = $module . '-' . $m[1] . '.zip';
            $result['status'] = in_array($zip, $names, true) && in_array($zip . '.sha256', $names, true) ? 'release' : 'source_only';
            return $result;
        }
        public static function fetch($module)
        {
            if (!in_array($module, ['jooim_cookie_banner'], true) || !function_exists('curl_init')) return self::parse('', $module, 0);
            $body = '';
            $curl = curl_init('https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/' . $module . '/releases/latest');
            curl_setopt_array($curl, [CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8,
                CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_USERAGENT => 'JooboxReleaseAudit/1.0',
                CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
                CURLOPT_WRITEFUNCTION => function ($handle, $chunk) use (&$body) { if (strlen($body) + strlen($chunk) > 262144) return 0; $body .= $chunk; return strlen($chunk); }]);
            $ok = curl_exec($curl); $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE); curl_close($curl);
            return self::parse($ok === false ? '' : $body, $module, $ok === false ? 0 : $status);
        }
    }
}
