<?php
/** Integration contract tests with in-memory PrestaShop stubs. */
define('_PS_VERSION_', '9.0.0');
class Module {
    public $active=true;
    public $name, $tab, $version, $author, $bootstrap, $need_instance, $ps_versions_compliancy, $_path = '/modules/jooim_cookie_banner/', $context, $displayName, $description;
    public function __construct() { $this->context = $GLOBALS['context']; }
    public function install() { return true; }
    public function uninstall() { return true; }
    public function getPermission($name) { return true; }
    public function registerHook($name) { $GLOBALS['hooks'][] = $name; return true; }
    public function display($file, $template) { return $template; }
    public function displayWarning($s) { return $s; }
    public function displayError($s) { return $s; }
    public function displayConfirmation($s) { return $s; }
}
define('_DB_PREFIX_', 'ps_');define('_MYSQL_ENGINE_', 'InnoDB');
class Db {
    public static function getInstance(){return $GLOBALS['journal_db']??new self();}
    public function execute($sql){return true;}
    public function executeS($sql){return strpos($sql,'SELECT m.name')!==false?[['name'=>'jooim_cookie_banner'],['name'=>'jooim_ga4_v2']]:[];}
    public function getValue($sql){return 0;}
}
function pSQL($value,$html=false){return addslashes((string)$value);}
class Configuration {
    public static function hasKey($key, $lang = null, $group = null, $shop = null) { return isset(self::$data[$shop][$key]); }
    public static $data = [];
    public static function get($key, $lang = null, $group = null, $shop = null) { return self::$data[$shop][$key] ?? false; }
    public static function updateValue($key, $value, $html = false, $group = null, $shop = null) { self::$data[$shop][$key] = $value; return true; }
    public static function deleteByName($key) { foreach (self::$data as &$shop) { unset($shop[$key]); } }
}
class Shop { public static function isFeatureActive() { return true; } const CONTEXT_SHOP = 1; public static $mode = 1; public static function getContext() { return self::$mode; } }
class Tools {
    public static function usingSecureMode(){return false;}
    public static function getAdminTokenLite($name) { return hash('sha256', 'test-only-csrf-placeholder'); }
    public static function isSubmit($key) { return isset($_POST[$key]); }
    public static function getValue($key, $default = false) { return $_POST[$key] ?? $default; }
}
class Language { public static function getLanguages($active,$shop=null) { return [['id_lang'=>1,'name'=>'English','iso_code'=>'en'],['id_lang'=>2,'name'=>'Slovak','iso_code'=>'sk']]; } }
function check($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }
$GLOBALS['context'] = (object) [
 'shop' => new class { public $id = 1; public $id_shop_group = 1; public function getBaseURI() { return '/shop/'; } },
 'language' => (object) ['iso_code'=>'en','id'=>1],
 'employee' => new class { public $editable = true; public function hasAuthOnShop($id) { return true; } public function can($action,$tab) { return $this->editable; } },
 'controller' => new class { public $scripts = []; public function registerStylesheet($a,$b,$c) {} public function registerJavascript($a,$b,$c) { $this->scripts[$a]=$c; } },
 'smarty' => new class { public $assigned; public function assign($values) { $this->assigned=$values; } }
];
class JooboxModuleReleaseCheck { public static function fetch($name) { return ['checked'=>time(),'version'=>'','status'=>'none']; } }
require dirname(__DIR__).'/jooim_cookie_banner.php';
$_SERVER['REQUEST_METHOD'] = 'POST';
$module = new Jooim_Cookie_Banner();
check($module->googleSettings()['mode'] === 'basic', 'Default Basic');
$header = $module->hookDisplayHeader();
check(strpos($header, 'consent-core.js?v=1.02.00') !== false && strpos($header, ' defer') === false && strpos($header, ' async') === false, 'Synchronous head initialization');
check(strpos($header, 'data-joo-shop="1"') !== false, 'Head shop context');
check(strpos($module->context->controller->scripts['joo-cookie']['version'], '1.02.00-') === 0, 'Asset version passed through the PrestaShop version option');
check($module->install(), 'Installation hooks');
check($GLOBALS['hooks'] === ['displayHeader','displayFooter'], 'Expected hooks');
$_POST = ['joo_save'=>1,'joo_token'=>'invalid'];
check(strpos($module->getContent(),'Invalid security')!==false, 'Reject CSRF');
check(!Configuration::$data, 'No writes on invalid CSRF');
$_POST = ['joo_save'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_policy'=>'javascript:alert(1)','joo_revision'=>1];
$module->getContent();
check(!isset(Configuration::$data[1]['JOO_CB_POLICY']) && !isset(Configuration::$data[1]['JOO_CB_GOOGLE']), 'Reject unsafe policy URL');
$_POST['joo_policy']='https://example.org/cookies';
$_POST['joo_inventory']=[1=>'<script>removed</script>Vendor A: analytics, 30 days',2=>'Slovenský inventár'];
check(strpos($module->getContent(),'Saved for this shop')!==false,'Valid save');
check(Configuration::$data[1]['JOO_CB_POLICY']==='https://example.org/cookies','Shop 1 saved');
$_POST['joo_google_mode']='advanced';
$module->getContent();
check($module->googleSettings()['mode']==='basic', 'Advanced requires explicit confirmation');
$_POST['joo_advanced_confirm']='1';
$_POST['joo_gtm']='GTM-TEST123';
$module->getContent();
check($module->googleSettings()['mode']==='advanced' && $module->googleSettings()['gtm']==='GTM-TEST123', 'Advanced confirmed and scoped settings saved');
$_POST['joo_gtm']='https://untrusted.invalid';
$module->getContent();
check($module->googleSettings()['gtm']==='GTM-TEST123','Invalid container rejected');
$module->context->shop->id=2;
$_POST=[];
check($module->googleSettings()['mode']==='basic' && $module->googleSettings()['gtm']==='', 'No Google configuration leakage');
check(strpos($module->getContent(),'value="https://example.org/cookies"')===false,'No shop 1 leakage');
$module->context->shop->id=1;
$module->hookDisplayFooter();
check($module->context->smarty->assigned['joo_inventory']==='removedVendor A: analytics, 30 days','Sanitized inventory');
$module->context->language->iso_code='sk';
check($module->text('reject')==='Odmietnuť voliteľné','Slovak translation');
$module->context->language->iso_code='../../invalid';
check($module->text('reject')==='Reject optional','Safe English fallback');
$module->context->employee->editable=false;
$_POST=['joo_save'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules')];
check(strpos($module->getContent(),'Permission denied')!==false,'Enforce edit permission');
Shop::$mode=2;
check(strpos($module->getContent(),'Select one shop')!==false,'Refuse all-shops writes');
$base=json_decode(file_get_contents(dirname(__DIR__).'/translations/en.json'),true,512,JSON_THROW_ON_ERROR);
foreach (glob(dirname(__DIR__).'/translations/*.json') as $file) {
    $data=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
    check(!array_diff(array_keys($base),array_keys($data)), 'Complete catalog '.$file);
}
check($module->uninstall(),'Uninstall');
check(empty(Configuration::$data[1]),'Configuration removed');
echo "PASS: hooks, CSRF, permissions, URL validation, shop isolation, inventory, translations, uninstall\n";
