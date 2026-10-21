<?php
/** Pure tokens and module wiring; no live PrestaShop, browser consent or vendors. */
ob_start();require __DIR__.'/module.php';ob_end_clean();
$checks=0;function verifyAppearance($ok,$label){global $checks;$checks++;if(!$ok)throw new RuntimeException($label);}
$defaults=JooimConsentAppearance::defaults();verifyAppearance(JooimConsentAppearance::validate($defaults)===$defaults,'Stable valid defaults');
$dark=JooimConsentAppearance::defaults('dark');verifyAppearance($dark['banner_bg']!==$defaults['banner_bg'],'Distinct dark preset');
foreach([['banner_bg'=>'red'],['banner_bg'=>'#fff;display:none'],['banner_bg'=>['#FFFFFF']],['radius'=>-1],['radius'=>33],['overlay_opacity'=>91],['layout'=>'injected'],['unknown'=>'#FFFFFF']] as $bad)verifyAppearance(JooimConsentAppearance::validate(array_merge($defaults,$bad))===null,'Reject unsafe value');
$custom=array_merge($defaults,['banner_bg'=>'#abcdef','layout'=>'card','radius'=>'18']);$parsed=JooimConsentAppearance::validate($custom);
verifyAppearance($parsed['banner_bg']==='#ABCDEF'&&$parsed['radius']===18,'Canonical colors/numbers');
$css=JooimConsentAppearance::style($parsed);verifyAppearance(strpos($css,'--joo-banner-bg:#ABCDEF;')!==false&&strpos($css,'--joo-radius:18px;')!==false,'Deterministic safe token output');
$module->context->shop->id=1;$module->context->language->iso_code='en';$module->context->language->id=1;Shop::$mode=1;
$module->context->employee->editable=true;$token=Tools::getAdminTokenLite('AdminModules');
Configuration::$data[1]['JOO_CB_POLICY']='https://example.org/cookies';$policy=Configuration::$data[1]['JOO_CB_POLICY'];
$_POST=['joo_save_appearance'=>1,'joo_token'=>$token,'joo_appearance'=>$custom];$html=$module->getContent();
verifyAppearance($module->appearanceSettings()['banner_bg']==='#ABCDEF','Settings saved per shop');
verifyAppearance(Configuration::$data[1]['JOO_CB_POLICY']===$policy&&!isset(Configuration::$data[1]['JOO_CB_TEXTS']),'Unrelated settings untouched');
verifyAppearance(strpos($html,'sandbox="allow-scripts"')!==false&&strpos($html,'joo-panel-appearance')!==false,'Isolated appearance preview and tab');
$module->hookDisplayFooter();verifyAppearance(strpos($module->context->smarty->assigned['joo_appearance_css'],'#ABCDEF')!==false,'Storefront receives saved tokens');
$module->context->shop->id=2;verifyAppearance($module->appearanceSettings()===$defaults,'Other shop defaults isolated');$module->context->shop->id=1;
$before=Configuration::$data[1]['JOO_CB_APPEARANCE'];
$_POST['joo_token']='invalid';$module->getContent();verifyAppearance(Configuration::$data[1]['JOO_CB_APPEARANCE']===$before,'CSRF enforced');
$_POST['joo_token']=$token;$_POST['joo_appearance']['banner_bg']='url(https://invalid.example)';$module->getContent();verifyAppearance(Configuration::$data[1]['JOO_CB_APPEARANCE']===$before,'CSS injection cannot persist');
$module->context->employee->editable=false;$_POST['joo_appearance']=$defaults;$module->getContent();verifyAppearance(Configuration::$data[1]['JOO_CB_APPEARANCE']===$before,'Edit permission enforced');$module->context->employee->editable=true;
$_POST=['joo_reset_appearance'=>1,'joo_token'=>$token];$module->getContent();verifyAppearance($module->appearanceSettings()===$defaults,'Explicit reset restores appearance only');
$module->uninstall();verifyAppearance(!isset(Configuration::$data[1]['JOO_CB_APPEARANCE']),'Uninstall cleans appearance configuration');
echo 'PASS '.$checks." appearance safety and multishop checks\n";
