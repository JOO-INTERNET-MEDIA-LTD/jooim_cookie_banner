<?php
/** Storefront text isolation/security using the existing platform doubles. */
ob_start(); require __DIR__.'/module.php'; ob_end_clean();
$module->context->shop->id=1; $module->context->language->iso_code='en'; $module->context->language->id=1; Shop::$mode=1;
$module->context->employee->editable=true;
$token=Tools::getAdminTokenLite('AdminModules');
$values=array_fill_keys(array_keys(Jooim_Cookie_Banner::FRONT_TEXTS),'');
$values['title']='Custom English heading'; $values['accept']='Allow selected shop';
$_POST=['joo_save_texts'=>1,'joo_text_language'=>'1','joo_token'=>$token,'joo_texts'=>$values];
check(strpos($module->getContent(),'Texts saved for this language and shop.')!==false,'Save per-language texts');
$module->hookDisplayFooter();check($module->context->smarty->assigned['joo_labels']['title']===$values['title'],'Custom text reaches storefront');
check($module->context->smarty->assigned['joo_labels']['reject']==='Reject optional','Empty text uses bundled locale');
$module->context->language->id=2;$module->context->language->iso_code='sk';$module->hookDisplayFooter();
check($module->context->smarty->assigned['joo_labels']['title']==='Vaše voľby cookies','Other language does not inherit custom English text');
$module->context->shop->id=2;$module->context->language->id=1;$module->context->language->iso_code='en';$module->hookDisplayFooter();
check($module->context->smarty->assigned['joo_labels']['title']==='Your cookie choices','Other shop does not inherit text');
$module->context->shop->id=1;
$before=Configuration::$data[1]['JOO_CB_TEXTS'];
foreach ([['joo_token'=>'invalid'],['joo_text_language'=>'999'],['joo_texts'=>['title'=>['invalid']]],['joo_texts'=>array_merge($values,['unknown'=>'ignored?'])]] as $change) {
 $_POST=array_merge(['joo_save_texts'=>1,'joo_text_language'=>'1','joo_token'=>$token,'joo_texts'=>$values],$change);
 $module->getContent();check(Configuration::$data[1]['JOO_CB_TEXTS']===$before,'Invalid input must not overwrite translations');
}
$_POST=['joo_save_texts'=>1,'joo_text_language'=>'1','joo_token'=>$token,'joo_texts'=>$values];
$module->context->employee->editable=false;$module->getContent();check(Configuration::$data[1]['JOO_CB_TEXTS']===$before,'Read-only employee cannot save translations');
$module->context->employee->editable=true;$_POST['joo_texts']['title']='<img src=x onerror=alert(1)>Plain title';$module->getContent();
$module->hookDisplayFooter();check($module->context->smarty->assigned['joo_labels']['title']==='Plain title','Plain text only, no HTML injection');
$_POST=['joo_reset_texts'=>1,'joo_text_language'=>'1','joo_token'=>$token];$module->getContent();$module->hookDisplayFooter();
check($module->context->smarty->assigned['joo_labels']['title']==='Your cookie choices','Reset restores bundled language');
$_POST=[];$html=$module->getContent();
check(strpos($html,'id="joo-tab-settings"')!==false&&strpos($html,'id="joo-tab-texts"')!==false,'Tabs below heading');
$dom = new DOMDocument();
libxml_use_internal_errors(true); $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html); libxml_clear_errors();
$xpath = new DOMXPath($dom);
check($module->displayName==='GDPR Cookie Consent & Google Consent Mode v2','Correct module display name');
check($xpath->query('//form[@data-joo-language="1"]//input[@type="text"]')->length===16,'Short labels use single-line inputs');
check($xpath->query('//form[@data-joo-language="1"]//textarea')->length===3,'Only long messages use textareas');
check($xpath->query('//form[@data-joo-language="1"]//input[@name="joo_texts[accept]"]')->item(0)->getAttribute('value')==='Accept all','English default prefilled');
check($xpath->query('//form[@data-joo-language="2"]//input[@name="joo_texts[accept]"]')->item(0)->getAttribute('value')==='Prijať všetky','Selected-language default prefilled');
preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Form controls have unique IDs across languages');
check($module->version==='1.02.00'&&version_compare($module->version,'1.1.0','>'),'Requested unchanged release version sorts after published 1.1.0');
$module->uninstall();check(!isset(Configuration::$data[1]['JOO_CB_TEXTS']),'Uninstall removes custom texts');
echo "PASS storefront text persistence, fallback, reset, shop/language isolation, validation, XSS, CSRF, permissions and tabs\n";
