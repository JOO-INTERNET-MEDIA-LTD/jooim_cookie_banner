<?php
ob_start();require __DIR__.'/module.php';ob_end_clean();
$checks=0;
function journalCheck($ok,$label){global $checks;++$checks;if(!$ok)throw new RuntimeException($label);}
$now=time();$hash=str_repeat('a',64);
$payload=['token'=>str_repeat('b',64),'event_id'=>str_repeat('c',32),'action'=>'accept','policy_hash'=>$hash,'receipt'=>['schema'=>2,'shop'=>'1','revision'=>1,'time'=>$now*1000]];
foreach(JooimConsentJournal::CATEGORIES as $key)$payload['receipt'][$key]=true;
journalCheck(JooimConsentJournal::validate($payload,1,1,$hash,$now)!==null,'Accept valid exact booleans');
foreach([
 ['id_customer'=>999],['action'=>'delete'],['event_id'=>"bad'"],['policy_hash'=>str_repeat('d',64)],['receipt'=>array_merge($payload['receipt'],['shop'=>'2'])],
 ['receipt'=>array_merge($payload['receipt'],['schema'=>1])],['receipt'=>array_merge($payload['receipt'],['revision'=>2])],
 ['receipt'=>array_merge($payload['receipt'],['analytics'=>'true'])],['receipt'=>array_merge($payload['receipt'],['id_customer'=>999])],
 ['receipt'=>array_merge($payload['receipt'],['time'=>($now-86401)*1000])],['receipt'=>array_merge($payload['receipt'],['time'=>($now+301)*1000])],
 ['receipt'=>array_merge($payload['receipt'],['time'=>INF])],['receipt'=>array_merge($payload['receipt'],['withdrawn'=>true])],['action'=>'reject'],['action'=>'withdraw']
] as $bad)journalCheck(JooimConsentJournal::validate(array_merge($payload,$bad),1,1,$hash,$now)===null,'Reject malformed/cross-shop/forged identity/action/time');
$withdraw=$payload;$withdraw['action']='withdraw';$withdraw['receipt']['withdrawn']=true;foreach(JooimConsentJournal::CATEGORIES as $key)$withdraw['receipt'][$key]=false;
journalCheck(JooimConsentJournal::validate($withdraw,1,1,$hash,$now)!==null,'Record withdrawal separately from reject');
journalCheck(JooimConsentJournal::sameOrigin('https://shop.test','https://shop.test/module/x'),'Same origin accepted');
journalCheck(JooimConsentJournal::sameOrigin('https://shop.test:443','https://shop.test/module/x'),'Default port normalized');
foreach(['','null','https://evil.test','http://shop.test','https://shop.test:444','https://shop.test@evil.test','https://shop.test/path'] as $origin)journalCheck(!JooimConsentJournal::sameOrigin($origin,'https://shop.test/module/x'),'Reject absent/cross origin');
journalCheck(JooimConsentJournal::dateRange('2026-02-29','2026-03-01')===null,'Reject impossible date');
journalCheck(JooimConsentJournal::dateRange('2026-01-02','2026-01-01')===null,'Reject reversed dates');
journalCheck(JooimConsentJournal::dateRange('2020-01-01','2026-01-01')===null,'Bound export range');
journalCheck(JooimConsentJournal::dateRange('2026-01-01','2026-01-01')===['2026-01-01 00:00:00','2026-01-02 00:00:00'],'Inclusive UTC end date');
foreach(['=HYPERLINK("x")',' +1','@SUM(A1)','-2',"\t=1"] as $cell)journalCheck(substr(JooimConsentJournal::csvCell($cell),0,1)==="'",'Neutralize spreadsheet formula');
journalCheck(JooimConsentJournal::csvCell('ordinary, "quoted" text')==='ordinary, "quoted" text','CSV prose preserved');
class JournalDbFixture extends Db {
 public $queries=[],$failure=false,$count=0,$existing=0;
 public function execute($sql){$this->queries[]=$sql;return !$this->failure;}
 public function getValue($sql){$this->queries[]=$sql;return strpos($sql,'SELECT COUNT')===0?$this->count:$this->existing;}
 public function executeS($sql){$this->queries[]=$sql;return parent::executeS($sql);}
}
$db=new JournalDbFixture();$journal=new JooimConsentJournal($db);$policy=['texts'=>['message'=>'Synthetic policy']];$payload['policy_hash']=hash('sha256',json_encode($policy,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));$event=JooimConsentJournal::validate($payload,1,1,$payload['policy_hash'],$now);
journalCheck($journal->install(),'Create dedicated evidence tables');
journalCheck($journal->record(1,str_repeat('e',64),17,1,$event,$policy,$now),'Record server-scoped evidence');
journalCheck(strpos(end($db->queries),'17')!==false&&strpos(end($db->queries),'joo_cb_consent')!==false,'Customer receipt context stored');
$db->count=60;journalCheck(!$journal->record(1,str_repeat('e',64),17,1,$event,$policy,$now),'Bound visitor write rate');$db->existing=1;
journalCheck($journal->record(1,str_repeat('e',64),17,1,$event,$policy,$now),'Idempotent retry does not consume new quota');
$db->failure=true;journalCheck(!$journal->record(1,str_repeat('e',64),17,1,$event,$policy,$now),'Storage failure never acknowledged');$db->failure=false;
$journal->rows(2,['2026-01-01 00:00:00','2026-02-01 00:00:00'],7,25,99);$sql=end($db->queries);
journalCheck(strpos($sql,'c.id_shop=2')!==false&&strpos($sql,'c.id_consent <= 99')!==false&&strpos($sql,'c.id_consent > 7')!==false&&strpos($sql,'LIMIT 25')!==false,'Export keyset and shop/snapshot bounds');
$journal->purge(2,180,$now);journalCheck(strpos(end($db->queries),'p.id_shop=2')!==false,'Retention scoped to shop');
// Exercise the real Back Office POST dispatcher with synthetic module/configuration state.
Shop::$mode=1;$module->context->employee->editable=true;$module->context->link=new class {public function getModuleLink($a,$b,$c,$ssl){return 'https://shop.test/module/jooim_cookie_banner/record';}};
$module->context->shop->id=1;$_POST=['joo_save_consent'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_audit_enabled'=>'1','joo_retention'=>'180','joo_modules'=>['jooim_cookie_banner'=>'necessary','jooim_ga4_v2'=>'analytics']];
$html=$module->getContent();journalCheck($module->journalSettings()['enabled']&&strpos($html,'joo-panel-consent')!==false,'Consent tab initializes journal explicitly');
$_POST=['joo_save_modules'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_modules'=>['jooim_cookie_banner'=>'necessary','jooim_ga4_v2'=>'marketing']];
$revision=$module->journalPolicy()['revision'];$module->getContent();
journalCheck($module->journalPolicy()['revision']===$revision+1,'Classification change invalidates previous policy revision');
$revision=$module->journalPolicy()['revision'];$module->getContent();journalCheck($module->journalPolicy()['revision']===$revision,'Unchanged classification does not repeatedly invalidate consent');
$doc=new DOMDocument();@$doc->loadHTML($html);$xpath=new DOMXPath($doc);
journalCheck($xpath->query('//*[@id="joo-panel-consent"]//select[contains(@name,"joo_modules")]')->length===0,'Consent tab has no module categories');
journalCheck($xpath->query('//*[@id="joo-panel-modules"]//*[@data-module-card]')->length===2,'Module list has one card per installed module');
journalCheck($xpath->query('//*[@id="joo-panel-modules"]//img[@data-module-icon]')->length===2,'Each module card has an icon');
$before=Configuration::$data;$_POST['joo_token']='bad';$module->getContent();journalCheck(Configuration::$data===$before,'BO CSRF protection');
$_POST['joo_token']=Tools::getAdminTokenLite('AdminModules');$_POST['joo_modules']['uninstalled_module']='marketing';$module->getContent();journalCheck(Configuration::$data===$before,'Reject arbitrary/uninstalled module names');
$_POST['joo_modules']=['jooim_cookie_banner'=>'marketing'];$module->getContent();journalCheck(Configuration::$data===$before,'Banner remains necessary');
$module->context->shop->id=2;journalCheck(!$module->journalSettings()['enabled'],'Other shop does not inherit journal settings');$module->context->shop->id=1;
// Exercise the actual receiver, overriding only body transport and final HTTP exit.
if(!defined('_COOKIE_KEY_'))define('_COOKIE_KEY_',str_repeat('synthetic-key-',4));
class ModuleFrontController {public $context,$module;}
class JournalReply extends RuntimeException {public $status,$body;public function __construct($status,$body){$this->status=$status;$this->body=$body;}}
require dirname(__DIR__).'/controllers/front/record.php';
class JournalReceiverFixture extends Jooim_Cookie_BannerRecordModuleFrontController {
 public $incoming;
 protected function readBody(){return $this->incoming;}
 protected function respond($status,$body){throw new JournalReply($status,$body);}
}
$context=clone $module->context;$context->link=new class {public function getModuleLink($a,$b,$c,$ssl){return 'https://shop.test/module/jooim_cookie_banner/record';}};
$context->cookie=new class {public $values=[];public function __get($k){return $this->values[$k]??'';}public function __set($k,$v){$this->values[$k]=$v;}public function write(){}};
$context->customer=new class {public $id=23;public function isLogged(){return true;}};
$module->context=$context;$module->active=true;
$receiver=new JournalReceiverFixture();$receiver->context=$context;$receiver->module=$module;
function receiveJournal($receiver,$body){$receiver->incoming=json_encode($body);try{$receiver->postProcess();}catch(JournalReply $e){return $e;}throw new RuntimeException('Missing reply');}
$_SERVER['HTTP_ORIGIN']='https://shop.test';$_SERVER['CONTENT_TYPE']='application/json';$_SERVER['HTTP_SEC_FETCH_SITE']='same-origin';$_SERVER['REQUEST_METHOD']='POST';
$reply=receiveJournal($receiver,['action'=>'token']);journalCheck($reply->status===200&&strlen($reply->body['token'])===64,'Cookie-bound nonce bootstrap');
$payload['token']=$reply->body['token'];$payload['policy_hash']=$module->journalPolicyHash();$payload['receipt']['revision']=$module->journalPolicy()['revision'];$db=new JournalDbFixture();$GLOBALS['journal_db']=$db;
$reply=receiveJournal($receiver,$payload);journalCheck($reply->status===200,'Valid receiver records explicit decision');
journalCheck(strpos(implode("\n",$db->queries),',23,')!==false,'Receiver obtains customer identity from session');
$payload['id_customer']=999; journalCheck(receiveJournal($receiver,$payload)->status===409,'Receiver refuses client identity injection');unset($payload['id_customer']);
$payload['token']='bad';journalCheck(receiveJournal($receiver,$payload)->status===403,'Receiver refuses bad nonce');$payload['token']=hash_hmac('sha256','joo_cb_csrf:1:'.$context->cookie->joo_cb_nonce,_COOKIE_KEY_);
$_SERVER['HTTP_ORIGIN']='https://evil.test';journalCheck(receiveJournal($receiver,$payload)->status===403,'Receiver refuses foreign origin');$_SERVER['HTTP_ORIGIN']='https://shop.test';
$_SERVER['REQUEST_METHOD']='GET';journalCheck(receiveJournal($receiver,$payload)->status===405,'Receiver rejects GET writes');$_SERVER['REQUEST_METHOD']='POST';
Configuration::$data[2]['JOO_CB_AUDIT']='{"enabled":true,"retention":180}';$context->shop->id=2;
journalCheck(receiveJournal($receiver,$payload)->status===403,'Nonce from another shop cannot authorize recording');$context->shop->id=1;
$context->customer=new class {public $id=999;public function isLogged(){return false;}};
journalCheck(receiveJournal($receiver,$payload)->status===200&&strpos(end($db->queries),",0,'")!==false,'Anonymous context cannot inherit an unauthenticated customer ID');
$db->failure=true;journalCheck(receiveJournal($receiver,$payload)->status===503,'Receiver signals DB failure');unset($GLOBALS['journal_db']);
echo 'PASS '.$checks." journal validation, storage boundaries, BO security and actual receiver checks\n";
