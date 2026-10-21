<?php
require dirname(__DIR__).'/classes/JooboxTranslations.php';
$checks=0;
function translationCheck($ok,$message){global $checks;++$checks;if(!$ok)throw new RuntimeException($message);}
$root=dirname(__DIR__);
$sk=JooboxModuleTranslations::catalog($root,'sk-SK','sk');
translationCheck($sk['accept']==='Prijať všetky','Language fallback');
$unknown=JooboxModuleTranslations::catalog($root,'zz-ZZ','zz');
translationCheck($unknown['accept']==='Accept all','English fallback');
$unsafe=JooboxModuleTranslations::catalog($root,'../../bad','../bad');
translationCheck($unsafe['accept']==='Accept all','Invalid locale cannot resolve a path');
$context=new class {
 public $language;public $translator;
 public function __construct(){
  $this->language=(object)['locale'=>'sk-SK','iso_code'=>'sk'];
  $this->translator=new class {public $calls=[];public $override=null;public function trans($source,$parameters,$domain,$locale){$this->calls[]=[$source,$parameters,$domain,$locale];return $this->override??$source;}};
 }
 public function getTranslator(){return $this->translator;}
};
translationCheck(JooboxModuleTranslations::text($root,'jooim_cookie_banner',$context,'accept')===$sk['accept'],'Bundled fallback after untranslated native source');
$context->translator->override='Merchant override & text';
translationCheck(JooboxModuleTranslations::text($root,'jooim_cookie_banner',$context,'accept')==='Merchant override & text','Native merchant translation takes priority without premature HTML escaping');
$call=end($context->translator->calls);
translationCheck($call===['Accept all',[],'Modules.Jooimcookiebanner.Admin','sk-SK'],'Literal English source and native domain');
$context->language->locale='../../invalid';
JooboxModuleTranslations::text($root,'jooim_cookie_banner',$context,'accept');
$call=end($context->translator->calls);
translationCheck($call[3]==='en-US','Native locale input bounded');
translationCheck(strpos(file_get_contents($root.'/classes/TranslationSources.php'),"->trans('Accept all', [], 'Modules.Jooimcookiebanner.Admin')")!==false,'Literal source discoverable by native extraction');
echo 'PASS '.$checks." native translation bridge and locale checks\n";
