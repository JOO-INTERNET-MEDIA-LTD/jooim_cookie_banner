<?php
/** Synthetic subprocess fixture: invokes the real authorized CSV dispatcher. */
ob_start();require __DIR__.'/module.php';ob_end_clean();
Shop::$mode=1;$module->context->shop->id=1;$module->context->employee->editable=true;
$module->context->language->iso_code='en';
$module->context->link=new class {public function getModuleLink($a,$b,$c,$ssl){return 'https://shop.test/module/jooim_cookie_banner/record';}};
Configuration::$data[1]['JOO_CB_AUDIT']='{"enabled":true,"retention":180}';
class ExportDbFixture extends Db {
 public function getValue($sql){return 1;}
 public function executeS($sql){
  if(strpos($sql,'SELECT c.*')===0){
   if(strpos($sql,'c.id_consent > 0')===false)return in_array('--failure',$GLOBALS['argv'],true)?false:[];
   return [['id_consent'=>1,'id_shop'=>1,'subject_hash'=>str_repeat('a',64),'id_customer_at_receipt'=>23,'event_id'=>str_repeat('b',32),'action'=>'accept','policy_hash'=>str_repeat('c',64),'revision'=>1,'id_lang'=>1,'choices_json'=>'{"preferences":true,"analytics":true,"marketing":false,"ad_user_data":false,"ad_personalization":false}','client_time'=>'2026-10-21 10:00:00','received_at'=>'2026-10-21 10:00:01','policy_json'=>json_encode(['texts'=>['message'=>"Synthetic, quoted \"policy\"\nSecond line"],'modules'=>['synthetic_module'=>'analytics']])]];
  }
  return parent::executeS($sql);
 }
}
$GLOBALS['journal_db']=new ExportDbFixture();
$_POST=['joo_export_consent'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_from'=>'2026-10-01','joo_to'=>'2026-10-21'];
echo $module->getContent();
