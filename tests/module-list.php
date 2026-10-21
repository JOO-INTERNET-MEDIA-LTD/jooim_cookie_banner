<?php
ob_start();require __DIR__.'/module.php';ob_end_clean();
$checks=0;function moduleListCheck($ok,$message){global $checks;++$checks;if(!$ok)throw new RuntimeException($message);}
Shop::$mode=1;$module->context->employee->editable=true;$module->context->shop->id=1;
$_POST=['joo_save_modules'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_modules'=>['jooim_cookie_banner'=>'necessary','jooim_ga4_v2'=>'marketing']];
$html=$module->getContent();moduleListCheck($module->moduleCategories()['jooim_ga4_v2']==='marketing','Dedicated category form saves');
moduleListCheck(!$module->journalSettings()['enabled']&&!isset(Configuration::$data[1]['JOO_CB_AUDIT']),'Category save never initializes/enables journal');
$revision=$module->journalPolicy()['revision'];$module->getContent();moduleListCheck($module->journalPolicy()['revision']===$revision,'Unchanged category save preserves revision');
$before=Configuration::$data;$_POST['joo_modules']=['jooim_cookie_banner'=>'necessary'];$module->getContent();moduleListCheck(Configuration::$data===$before,'Missing card controls cannot reset saved categories');
$_POST=['joo_save_consent'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_audit_enabled'=>'0','joo_retention'=>'90','joo_modules'=>['jooim_ga4_v2'=>'analytics']];$module->getContent();
moduleListCheck($module->moduleCategories()['jooim_ga4_v2']==='marketing'&&$module->journalSettings()['retention']===90,'Consent form cannot overwrite module categories');
$_POST=['joo_save_modules'=>1,'joo_token'=>Tools::getAdminTokenLite('AdminModules'),'joo_modules'=>['jooim_cookie_banner'=>'necessary','jooim_ga4_v2'=>'unassigned']];$module->getContent();
moduleListCheck($module->moduleCategories()['jooim_ga4_v2']==='unassigned','Removed assignment persists after save');
$module->context->shop->id=2;moduleListCheck($module->moduleCategories()['jooim_ga4_v2']==='analytics','Assignments isolated by shop');$module->context->shop->id=1;
$doc=new DOMDocument();@$doc->loadHTML($html);$x=new DOMXPath($doc);
moduleListCheck($x->query('//*[@id="joo-panel-consent"]//*[@name="joo_save_modules"]')->length===0,'Consent panel excludes category actions');
moduleListCheck($x->query('//*[@id="joo-panel-modules"]//*[@name="joo_save_consent"]')->length===0,'Module panel excludes journal settings');
moduleListCheck($x->query('//*[@id="joo-panel-modules"]//*[@data-module-lane]')->length===5,'Available list plus four category destinations');
moduleListCheck($x->query('//*[@id="joo-panel-modules"]//select[@name="joo_modules[jooim_ga4_v2]"]')->length===1,'Native form fallback remains available');
moduleListCheck($x->query('//*[@data-module-locked]//option')->length===1,'Required module has no optional fallback choice');
$base=dirname(__DIR__).'/docs/appearance-localization/metadata-fixture';$folder=$base.'/fixture_plugin';if(!is_dir($folder))mkdir($folder,0777,true);
file_put_contents($folder.'/config.xml','<module><displayName><![CDATA[Readable module name]]></displayName></module>');
file_put_contents($folder.'/config_sk.xml','<module><displayName><![CDATA[<b>Slovenský modul</b>]]></displayName></module>');
file_put_contents($folder.'/logo.svg','<svg xmlns="http://www.w3.org/2000/svg"/>');
$meta=JooimConsentModulePresentation::read($base,'fixture_plugin','sk');moduleListCheck($meta['label']==='Slovenský modul'&&$meta['icon']==='logo.svg','Localized label and local icon metadata');
foreach(['Odpor&uacute;čan&eacute; produkty','Odpor&amp;uacute;čan&amp;eacute; produkty','&lt;img src=x onerror=bad&gt;Odpor&uacute;čan&eacute; produkty'] as $label){
 file_put_contents($folder.'/config_sk.xml','<module><displayName><![CDATA['.$label.']]></displayName></module>');
 moduleListCheck(JooimConsentModulePresentation::read($base,'fixture_plugin','sk')['label']==='Odporúčané produkty','Decode CDATA HTML entities and remove decoded markup');
}
$expected='Informácie o registrovaných zákazníkoch';$encoded='Inform&aacute;cie o registrovan&yacute;ch z&aacute;kazn&iacute;koch';
for($layer=0;$layer<5;$layer++){
 file_put_contents($folder.'/config_sk.xml','<module><displayName><![CDATA['.$encoded.']]></displayName></module>');
 moduleListCheck(JooimConsentModulePresentation::read($base,'fixture_plugin','sk')['label']===$expected,'Exact statspersonalinfos name through layered CDATA');
 $encoded=htmlspecialchars($encoded,ENT_QUOTES,'UTF-8');
}
$visible=htmlspecialchars(JooimConsentModulePresentation::label($encoded),ENT_QUOTES,'UTF-8');$display=new DOMDocument();@$display->loadHTML('<?xml encoding="utf-8"?><strong>'.$visible.'</strong>');
moduleListCheck($display->getElementsByTagName('strong')->item(0)->textContent===$expected,'Exact name survives final HTML escape and DOM render');
file_put_contents($folder.'/config_sk.xml','<!DOCTYPE module [<!ENTITY test SYSTEM "file:///should-never-be-read">]><module><displayName>&test;</displayName></module>');
moduleListCheck(JooimConsentModulePresentation::read($base,'fixture_plugin','sk')['label']==='Readable module name','DTD/entity metadata rejected');
moduleListCheck(JooimConsentModulePresentation::read($base,'fixture_plugin','../../bad')['label']==='Readable module name','Locale cannot resolve another path');
moduleListCheck(JooimConsentModulePresentation::read($base,'../../bad','sk')['icon']==='','Module traversal refused');
foreach(glob($folder.'/*') as $file)unlink($file);rmdir($folder);rmdir($base);
echo 'PASS '.$checks." module-list separation, persistence, multishop and metadata checks\n";
