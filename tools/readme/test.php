<?php
/** Synthetic, read-only renderer checks; no PrestaShop services or external requests. */
require __DIR__ . '/../../classes/JooboxManual.php';
$root = realpath(__DIR__ . '/../..');
$module = basename($root);
$count = 0;
function verify($condition, $name) { global $count; ++$count; if (!$condition) { throw new RuntimeException($name); } }
foreach (glob($root . '/views/manual/*.json') as $file) {
    $code = basename($file, '.json');
    $language = (object) ['locale' => $code, 'iso_code' => $code];
    $data = json_decode(file_get_contents($file), true);
    $html = JooboxModuleManual::render($root, $language, $module, '1.2.3');
    verify(JooboxModuleManual::title($root, $language) === $data['title'], 'Localized Manual title: ' . $code);
    verify(substr_count($html, '<h4>') === 15, 'All sections rendered: ' . $code);
    verify(strpos($html, htmlspecialchars($data['sections'][0]['text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) !== false, 'Localized body: ' . $code);
    verify(strpos($html, '<form') === false && strpos($html, '<script') === false, 'Read-only Manual: ' . $code);
}
foreach (['fr-BE'=>'fr','fr-CA'=>'fr','en-CA'=>'en','de-BE'=>'de','nl-BE'=>'nl','lb-LU'=>'lb','no'=>'nb','nn'=>'nb','is-IS'=>'is','../../outside'=>'en','zz-ZZ'=>'en'] as $locale=>$expected) {
    verify(JooboxModuleManual::data($root, (object) ['locale'=>$locale])['language'] === $expected, 'Safe regional fallback: ' . $locale);
}
$escaped = JooboxModuleManual::render($root, (object) ['locale'=>'en'], '<svg onload=alert(1)>', '<script>bad</script>');
verify(strpos($escaped, '<svg') === false && strpos($escaped, '<script>') === false, 'Escape runtime context');
verify(strpos(JooboxModuleManual::render($root, (object) ['locale'=>'en'], $module, '1.2.3'), '/README.en.md') === false, 'English root convention');
echo "PASS $count local Manual renderer assertions\n";
