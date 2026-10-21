<?php
/** Shop-scoped journal configuration and administrative evidence export. */
trait JooimConsentAdministration
{
    public function journalSettings()
    {
        $value=(array)json_decode($this->shopValue('JOO_CB_AUDIT','{}'),true);
        return ['enabled'=>($value['enabled']??false)===true,'retention'=>max(30,min(730,(int)($value['retention']??180)))];
    }
    public function moduleCategories()
    {
        $defaults=['jooim_ga4_v2'=>'analytics','jooim_facebook_pixel'=>'marketing','jooim_heureka_conversion'=>'analytics','jooim_cookie_banner'=>'necessary'];
        $stored=(array)json_decode($this->shopValue('JOO_CB_MODULES','{}'),true);
        foreach($stored as $name=>$category)if(is_string($name)&&preg_match('/^[a-zA-Z0-9_]{1,64}$/D',$name)&&in_array($category,['unassigned','necessary','preferences','analytics','marketing'],true))$defaults[$name]=$category;
        $defaults[$this->name]='necessary';ksort($defaults);return $defaults;
    }
    private function installedConsentModules()
    {
        $rows=Db::getInstance()->executeS('SELECT m.name FROM `'._DB_PREFIX_.'module` m ORDER BY m.name');
        return is_array($rows)?array_column($rows,'name'):[];
    }
    public function journalPolicy()
    {
        $google=$this->googleSettings();
        return ['schema'=>1,'shop'=>(int)$this->context->shop->id,'revision'=>max(1,(int)$this->shopValue('JOO_CB_REVISION',1)),
            'language'=>(int)$this->context->language->id,'module_version'=>$this->version,'texts'=>$this->storefrontTexts(),
            'policy_url'=>$this->shopValue('JOO_CB_POLICY',''),'inventory'=>$this->shopValue('JOO_CB_INVENTORY','{}'),
            'google'=>$google,'modules'=>$this->moduleCategories()];
    }
    public function journalPolicyHash()
    {
        return hash('sha256',json_encode($this->journalPolicy(),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
    }
    private function saveJournalSettings($group,$shop)
    {
        $days=Tools::getValue('joo_retention');$enabled=Tools::getValue('joo_audit_enabled','0');
        if(!is_string($days)||!ctype_digit($days)||(int)$days<30||(int)$days>730||!in_array($enabled,['0','1'],true))return false;
        $journal=new JooimConsentJournal();if(!$journal->install())return false;
        $ok=Configuration::updateValue('JOO_CB_AUDIT',json_encode(['enabled'=>$enabled==='1','retention'=>(int)$days]),false,$group,$shop);
        return $ok && $journal->purge($shop,(int)$days,time());
    }
    private function saveModuleCategories($group,$shop)
    {
        $map=Tools::getValue('joo_modules');
        if(!is_array($map)||count($map)>1000)return false;
        $installed=$this->installedConsentModules();if(!in_array($this->name,$installed,true))return false;$clean=[];
        foreach($map as $name=>$category){if(!in_array($name,$installed,true)||!is_string($category)||!in_array($category,['unassigned','necessary','preferences','analytics','marketing'],true))return false;$clean[$name]=$category;}
        // Missing controls must not silently reset existing assignments.
        if(array_diff($installed,array_keys($clean)))return false;
        if(($clean[$this->name]??null)!=='necessary')return false;
        $next=['jooim_ga4_v2'=>'analytics','jooim_facebook_pixel'=>'marketing','jooim_heureka_conversion'=>'analytics','jooim_cookie_banner'=>'necessary'];
        foreach($clean as $name=>$category)$next[$name]=$category;ksort($next);
        if($next!==$this->moduleCategories()){
            $revision=max(1,(int)$this->shopValue('JOO_CB_REVISION',1));
            if($revision>=2147483647||!Configuration::updateValue('JOO_CB_REVISION',$revision+1,false,$group,$shop))return false;
        }
        return Configuration::updateValue('JOO_CB_MODULES',json_encode($clean),false,$group,$shop);
    }
    private function renderModuleListTab($ui,$token)
    {
        $html='<div id="joo-panel-modules" role="tabpanel" aria-labelledby="joo-tab-modules">';
        if(!$this->context->employee->can('view','AdminModulesSf')||!$this->getPermission('configure'))return $html.$ui->t('Permission denied.').'</div>';
        $categories=['unassigned'=>'Unassigned','necessary'=>'Necessary — always active','preferences'=>'Preferences','analytics'=>'Analytics','marketing'=>'Marketing'];
        $cards=array_fill_keys(array_keys($categories),'');$map=$this->moduleCategories();$stored=$map;
        if(Tools::isSubmit('joo_save_modules')){
            $pending=Tools::getValue('joo_modules',[]);
            if(is_array($pending))foreach($pending as $name=>$category)if(is_string($category)&&isset($categories[$category]))$map[$name]=$category;
            $map[$this->name]='necessary';
        }
        $unsaved=$map!==$stored;
        $fallback=$this->_path.'views/img/module-placeholder.svg';
        foreach($this->installedConsentModules() as $name){
            if(!preg_match('/^[a-zA-Z0-9_]{1,64}$/D',$name))continue;
            $meta=JooimConsentModulePresentation::read(defined('_PS_MODULE_DIR_')?_PS_MODULE_DIR_:__DIR__.'/../',$name,$this->context->language->iso_code);
            if($name===$this->name)$meta['label']=$this->displayName;
            $meta['label']=JooimConsentModulePresentation::label($meta['label']);
            $icon=$meta['icon']!==''?(defined('_MODULE_DIR_')?_MODULE_DIR_:'/modules/').$name.'/'.$meta['icon']:$fallback;
            $category=$map[$name]??'unassigned';$locked=$name===$this->name;if($locked)$icon=$this->_path.'logo.png';
            $card='<div class="jb-module-card" data-module-card data-module-name="'.$ui->e($name).'" data-module-label="'.$ui->e($meta['label']).'"'.($locked?' data-module-locked':'').'>';
            $card.='<button type="button" class="jb-module-select" data-module-select aria-pressed="false"'.($locked?' disabled':'').'><img src="'.$ui->e($icon).'" data-module-icon data-fallback="'.$ui->e($fallback).'" width="40" height="40" alt=""><span><strong>'.$ui->e($meta['label']).'</strong><small>'.$ui->e($name).'</small></span>'.($locked?'<span class="jb-module-required">'.$ui->t('Required').'</span>':'').'</button>';
            if(!$locked)$card.='<button type="button" class="btn btn-default jb-module-remove" data-module-remove'.($category==='unassigned'?' hidden':'').' aria-label="'.$ui->t('Remove').' — '.$ui->e($meta['label']).'">'.$ui->t('Remove').'</button>';
            $card.='<div class="jb-module-fallback">'.$ui->field('joo_modules['.$name.']','Category',$category,'select',$locked?['necessary'=>$categories['necessary']]:$categories).'</div></div>';
            $cards[$category].=$card;
        }
        $html.='<h3>'.$ui->t('Module list').'</h3><p>'.$ui->t('Select a module, then click its destination category. Save to apply changes.').'</p><form method="post" class="jb-form" data-joo-modules>'.$token;
        $html.='<label class="jb-module-search">'.$ui->t('Search modules').'<input type="search" class="form-control" data-module-search maxlength="200"></label><p data-module-status role="status" aria-live="polite"></p><p class="alert alert-warning" data-module-unsaved'.(!$unsaved?' hidden':'').'>'.$ui->t('Changes are not saved yet.').'</p><div class="jb-module-board">';
        foreach($categories as $category=>$label){
            if($category==='necessary')$html.='<div class="jb-module-groups">';
            $html.='<section class="jb-module-lane" data-module-lane="'.$category.'"><div class="jb-module-lane-heading"><h4>'.$ui->t($category==='unassigned'?'Available modules':$label).' <span data-module-count></span></h4><button type="button" class="btn btn-default" data-module-move="'.$category.'" disabled>'.$ui->t($category==='unassigned'?'Return to list':'Assign here').'</button></div><div data-module-items>'.$cards[$category].'</div><p class="jb-help" data-module-empty'.($cards[$category]!==''?' hidden':'').'>'.$ui->t('No modules').'</p></section>';
        }
        $html.='</div></div>'.$ui->save('joo_save_modules').'</form><p>'.$ui->t('Changed module classifications increase the policy revision and require a fresh consent decision.').'</p><p>'.$ui->t('Classification applies to integrations using the module consent API. It does not automatically block arbitrary module hooks or scripts. Existing GA4, Meta and Heureka consent requirements remain enforced.').'</p></div>';
        return $html;
    }
    private function renderConsentTab($ui,$token)
    {
        if(!$this->context->employee->can('view','AdminModulesSf')||!$this->getPermission('configure'))return '<div id="joo-panel-consent" role="tabpanel" aria-labelledby="joo-tab-consent">'.$ui->t('Permission denied.').'</div>';
        $settings=$this->journalSettings();$html='<div id="joo-panel-consent" role="tabpanel" aria-labelledby="joo-tab-consent"><h3>'.$ui->t('Consent records').'</h3><p>'.$ui->t('Records describe browser-reported decisions. A visitor reference identifies a browser, not a verified person. Customer ID identifies the authenticated session when the record reached the server.').'</p>';
        $html.='<p>'.$ui->t('Native banner decisions only. External consent managers keep their own evidence.').'</p><form method="post" class="jb-form">'.$token.$ui->toggle('joo_audit_enabled','Record consent decisions',$settings['enabled']);
        $html.=str_replace('<input type="number"','<input min="30" max="730" required type="number"',$ui->field('joo_retention','Retention days',(string)$settings['retention'],'number',[],'30–730 days. Expired records are deleted when this tab is opened or a new decision is recorded.'));
        $html.=$ui->save('joo_save_consent').'</form><h3>'.$ui->t('Download consent records').'</h3>';
        if(!$this->journalAvailable())return $html.'<p>'.$ui->t('Save consent settings once to initialize the journal. Earlier visitor decisions cannot be reconstructed.').'</p></div>';
        $journal=new JooimConsentJournal();if(!$journal->purge((int)$this->context->shop->id,$settings['retention'],time()))return $html.'<p class="alert alert-warning">'.$ui->t('Invalid consent settings or journal storage unavailable.').'</p></div>';
        $html.='<form method="post" class="jb-form">'.$token.'<div class="jb-grid">'.$ui->field('joo_from','From (UTC)',gmdate('Y-m-d',time()-30*86400),'date').$ui->field('joo_to','To (UTC)',gmdate('Y-m-d'),'date').'</div><p>'.$ui->t('CSV contains pseudonymous visitor references, customer IDs at receipt, choices and the policy snapshot. Maximum date range: 367 calendar days. Protect downloaded files as personal data.').'</p><button class="btn btn-primary" type="submit" name="joo_export_consent" value="1">'.$ui->t('Download CSV').'</button></form>';
        $rows=$journal->recent((int)$this->context->shop->id);
        $html.='<h3>'.$ui->t('Latest 50 decisions').'</h3><div class="jb-consent-table"><table class="table"><thead><tr>';
        foreach(['Received (UTC)','Visitor reference','Customer ID at receipt','Decision','Policy revision'] as $label)$html.='<th scope="col">'.$ui->t($label).'</th>';
        $html.='</tr></thead><tbody>';
        foreach(is_array($rows)?$rows:[] as $row){$html.='<tr><td>'.$ui->e($row['received_at']).'</td><td><code>'.$ui->e($row['subject_hash']).'</code></td><td>'.($row['id_customer_at_receipt']?$ui->e($row['id_customer_at_receipt']):$ui->t('Anonymous visitor')).'</td><td>'.$ui->t(ucfirst($row['action'])).'</td><td>'.$ui->e($row['revision']).'</td></tr>';}
        return $html.'</tbody></table></div><p>'.$ui->t('No IP addresses, names or email addresses are stored. Disabling recording does not erase retained evidence. Uninstalling the module deletes its journal.').'</p></div>';
    }
    private function journalAvailable()
    {
        return Configuration::hasKey('JOO_CB_AUDIT',null,(int)$this->context->shop->id_shop_group,(int)$this->context->shop->id);
    }
    private function exportConsentCsv($shop)
    {
        $range=JooimConsentJournal::dateRange(Tools::getValue('joo_from'),Tools::getValue('joo_to'));
        if(!$range||!$this->journalAvailable()||headers_sent())return false;
        $journal=new JooimConsentJournal();if(!$journal->purge($shop,$this->journalSettings()['retention'],time()))return false;
        // Fix the export boundary before streaming so concurrent visitors cannot extend it indefinitely.
        $boundary=Db::getInstance()->getValue('SELECT MAX(id_consent) FROM `'._DB_PREFIX_.'joo_cb_consent` WHERE id_shop='.(int)$shop);if($boundary===false)return false;$ceiling=(int)$boundary;
        $batch=$journal->rows($shop,$range,0,25,$ceiling);if($batch===false)return false;
        $stream=fopen('php://temp/maxmemory:2097152','w+b');if(!$stream)return false;if(fwrite($stream,"\xEF\xBB\xBF")!==3){fclose($stream);return false;}
        if(fputcsv($stream,['record_id','shop_id','visitor_reference','customer_id_at_receipt','event_id','decision','policy_hash','policy_revision','language_id','preferences','analytics','marketing','ad_user_data','ad_personalization','browser_reported_time_utc','received_at_utc','policy_snapshot_json'],',','"','')===false){fclose($stream);return false;}
        $after=0;
        while($batch){foreach($batch as $row){$choices=json_decode($row['choices_json'],true);$values=[$row['id_consent'],$row['id_shop'],$row['subject_hash'],$row['id_customer_at_receipt'],$row['event_id'],$row['action'],$row['policy_hash'],$row['revision'],$row['id_lang']];foreach(JooimConsentJournal::CATEGORIES as $key)$values[]=!empty($choices[$key])?'1':'0';$values[]=$row['client_time'];$values[]=$row['received_at'];$values[]=$row['policy_json'];if(fputcsv($stream,array_map(['JooimConsentJournal','csvCell'],$values),',','"','')===false){fclose($stream);return false;}$after=(int)$row['id_consent'];}
            $batch=$journal->rows($shop,$range,$after,25,$ceiling);if($batch===false){fclose($stream);return false;}}
        if(!rewind($stream)){fclose($stream);return false;}
        header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="cookie-consent-shop-'.(int)$shop.'-'.gmdate('Y-m-d').'.csv"');header('Cache-Control: private, no-store');header('X-Content-Type-Options: nosniff');
        fpassthru($stream);fclose($stream);exit;
    }
}
