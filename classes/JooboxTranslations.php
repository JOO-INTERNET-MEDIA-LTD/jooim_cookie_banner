<?php
/** English-source bridge to native PrestaShop XLIFF catalogs with deterministic bundled fallback. */
if (!class_exists('JooboxModuleTranslations', false)) {
    class JooboxModuleTranslations
    {
        public static function catalog($root, $locale, $iso)
        {
            static $cache=[];
            $locale=strtolower(str_replace('_','-',(string)$locale));$iso=strtolower((string)$iso);
            $aliases=['no'=>'nb','nn'=>'no'];$iso=$aliases[$iso]??$iso;
            $choices=[$locale,$iso,strtok($locale,'-'),'en'];$catalog=[];
            foreach(array_reverse(array_unique($choices)) as $choice){
                if(!is_string($choice)||!preg_match('/^[a-z]{2,3}(?:-[a-z]{2})?$/D',$choice))continue;
                $file=$root.'/translations/'.$choice.'.json';
                if(!array_key_exists($file,$cache))$cache[$file]=is_file($file)?(array)json_decode(file_get_contents($file),true):[];
                $catalog=array_merge($catalog,$cache[$file]);
            }
            return $catalog;
        }
        public static function text($root, $name, $context, $key, $domain='Admin')
        {
            $language=$context->language;$locale=$language->locale??($language->iso_code??'en');$iso=$language->iso_code??'en';
            $locale=str_replace('_','-',(string)$locale);
            if(!preg_match('/^[a-zA-Z]{2,3}(?:-[a-zA-Z]{2})?$/D',$locale))$locale='en-US';
            $english=self::catalog($root,'en','en');$source=$english[$key]??$key;
            if(method_exists($context,'getTranslator')){
                $translated=$context->getTranslator()->trans($source,[],'Modules.'.ucfirst(str_replace('_','',$name)).'.'.$domain,$locale);
                if(is_string($translated)&&$translated!==$source)return $translated;
            }
            $catalog=self::catalog($root,$locale,$iso);
            return $catalog[$key]??$source;
        }
    }
}
