<?php
/** Read display metadata without executing installed module constructors. */
class JooimConsentModulePresentation
{
    public static function label($value)
    {
        $label=(string)$value;
        // Decode legacy/generated metadata layers before the final HTML escaping.
        for($i=0;$i<8;$i++){
            $decoded=html_entity_decode($label,ENT_QUOTES|ENT_HTML5,'UTF-8');
            if($decoded===$label)break;
            $label=$decoded;
        }
        return trim(strip_tags($label));
    }
    public static function read($directory, $name, $iso)
    {
        $result=['label'=>ucwords(str_replace('_',' ',$name)),'icon'=>''];
        if(!preg_match('/^[a-zA-Z0-9_]{1,64}$/D',$name))return $result;
        $folder=rtrim($directory,'/').'/'.$name.'/';
        $iso=is_string($iso)&&preg_match('/^[a-z]{2,3}$/D',$iso)?$iso:'en';
        foreach(['config_'.$iso.'.xml','config.xml'] as $filename){
            $file=$folder.$filename;
            if(!is_file($file)||!is_readable($file))continue;
            $xml=@file_get_contents($file,false,null,0,65537);
            if(!is_string($xml)||strlen($xml)>65536||strpos($xml,"\0")!==false||preg_match('/<!DOCTYPE|<!ENTITY/i',$xml))continue;
            $previous=libxml_use_internal_errors(true);
            $data=simplexml_load_string($xml,'SimpleXMLElement',LIBXML_NONET|LIBXML_NOCDATA);
            libxml_clear_errors();libxml_use_internal_errors($previous);
            $label=$data!==false?(string)$data->displayName:'';
            $label=self::label($label);
            if($label!==''&&strlen($label)<=500){$result['label']=$label;break;}
        }
        foreach(['logo.png','logo.svg','logo.jpg','logo.jpeg','logo.webp'] as $icon)if(is_file($folder.$icon)){$result['icon']=$icon;break;}
        return $result;
    }
}
