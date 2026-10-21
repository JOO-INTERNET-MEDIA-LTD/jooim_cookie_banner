<?php
/** First-party browser-reported consent evidence; never an authorization source. */
class JooimConsentJournal
{
    public const CATEGORIES = ['preferences','analytics','marketing','ad_user_data','ad_personalization'];
    private $db;
    public function __construct($db = null) { $this->db = $db ?: Db::getInstance(); }
    public function install()
    {
        $prefix = _DB_PREFIX_;
        return $this->db->execute('CREATE TABLE IF NOT EXISTS `'.$prefix.'joo_cb_policy` (
            `id_shop` INT UNSIGNED NOT NULL, `policy_hash` CHAR(64) NOT NULL,
            `policy_json` MEDIUMTEXT NOT NULL, `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id_shop`,`policy_hash`)
        ) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8mb4') &&
        $this->db->execute('CREATE TABLE IF NOT EXISTS `'.$prefix.'joo_cb_consent` (
            `id_consent` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL,
            `subject_hash` CHAR(64) NOT NULL, `id_customer_at_receipt` INT UNSIGNED NOT NULL DEFAULT 0,
            `event_id` CHAR(32) NOT NULL, `action` VARCHAR(12) NOT NULL,
            `policy_hash` CHAR(64) NOT NULL, `revision` INT UNSIGNED NOT NULL,
            `id_lang` INT UNSIGNED NOT NULL, `choices_json` TEXT NOT NULL,
            `client_time` DATETIME NOT NULL, `received_at` DATETIME NOT NULL,
            PRIMARY KEY (`id_consent`), UNIQUE KEY `event_once` (`id_shop`,`event_id`),
            KEY `shop_date` (`id_shop`,`received_at`,`id_consent`),
            KEY `subject_date` (`id_shop`,`subject_hash`,`received_at`)
        ) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8mb4');
    }
    public function uninstall()
    {
        return $this->db->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'joo_cb_consent`') &&
            $this->db->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'joo_cb_policy`');
    }
    public static function validate($input, $shop, $revision, $policyHash, $now)
    {
        if($shop<1||!is_int($revision)||$revision<1||$revision>4294967295||!is_string($policyHash)||!preg_match('/^[a-f0-9]{64}$/D',$policyHash))return null;
        if (!is_array($input) || array_diff(array_keys($input), ['token','event_id','action','policy_hash','receipt'])) return null;
        foreach (['event_id'=>32,'policy_hash'=>64] as $key=>$size)
            if (!is_string($input[$key]??null) || !preg_match('/^[a-f0-9]{'.$size.'}$/D',$input[$key])) return null;
        if (!hash_equals($policyHash,$input['policy_hash']) || !is_string($input['action']??null) || !in_array($input['action'],['accept','reject','save','change','withdraw'],true)) return null;
        $r=$input['receipt']??null;
        if (!is_array($r) || array_diff(array_keys($r),array_merge(self::CATEGORIES,['schema','shop','revision','time','withdrawn'])) ||
            ($r['schema']??null)!==2 || ($r['shop']??null)!==(string)$shop || ($r['revision']??null)!==$revision ||
            !is_numeric($r['time']??null) || !is_finite((float)$r['time']) || $r['time'] < ($now-86400)*1000 || $r['time'] > ($now+300)*1000) return null;
        $choices=[];
        foreach(self::CATEGORIES as $key){if(!is_bool($r[$key]??null))return null;$choices[$key]=$r[$key];}
        if (isset($r['withdrawn']) && !is_bool($r['withdrawn'])) return null;
        $all = !in_array(false,$choices,true);$none = !in_array(true,$choices,true);
        if (($input['action']==='accept'&&!$all) || (in_array($input['action'],['reject','withdraw'],true)&&!$none) || (($r['withdrawn']??false)!==($input['action']==='withdraw'))) return null;
        return ['event_id'=>$input['event_id'],'action'=>$input['action'],'policy_hash'=>$policyHash,'revision'=>$revision,'choices'=>$choices,'client_time'=>(int)floor($r['time']/1000)];
    }
    public static function sameOrigin($origin,$url)
    {
        if(!is_string($origin)||!preg_match('~^https?://[a-zA-Z0-9.\[\]:-]+$~D',$origin))return false;
        $a=parse_url($origin);$b=parse_url($url);
        if(!$a||!$b||isset($a['user'])||isset($a['pass']))return false;
        return strtolower($a['scheme']??'')===strtolower($b['scheme']??'') && strtolower($a['host']??'')===strtolower($b['host']??'') && ($a['port']??($a['scheme']==='https'?443:80))===($b['port']??($b['scheme']==='https'?443:80));
    }
    public static function dateRange($from,$to)
    {
        foreach([$from,$to] as $date){if(!is_string($date)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date))return null;$d=DateTimeImmutable::createFromFormat('!Y-m-d',$date,new DateTimeZone('UTC'));if(!$d||$d->format('Y-m-d')!==$date)return null;}
        $start=strtotime($from.' 00:00:00 UTC');$end=strtotime($to.' 00:00:00 UTC');
        if($end<$start||$end-$start>366*86400)return null;
        return [$from.' 00:00:00',gmdate('Y-m-d H:i:s',$end+86400)];
    }
    public static function csvCell($value)
    {
        $value=(string)$value;
        return preg_match('/^[\x00-\x20]*[=+@\-]/',$value) ? "'".$value : $value;
    }
    public function record($shop,$subject,$customer,$lang,$event,$policy,$now)
    {
        if ($shop<1 || !preg_match('/^[a-f0-9]{64}$/D',$subject)) return false;
        $json=json_encode($policy,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        if(!is_string($json)||strlen($json)>1048576||!hash_equals(hash('sha256',$json),$event['policy_hash']))return false;
        $hash=pSQL($event['policy_hash']);$shop=(int)$shop;
        if (!$this->db->execute('INSERT IGNORE INTO `'._DB_PREFIX_."joo_cb_policy` (`id_shop`,`policy_hash`,`policy_json`,`created_at`) VALUES ($shop,'$hash','".pSQL($json,true)."','".gmdate('Y-m-d H:i:s',$now)."')")) return false;
        $existing=$this->db->getValue('SELECT id_consent FROM `'._DB_PREFIX_."joo_cb_consent` WHERE id_shop=$shop AND event_id='".pSQL($event['event_id'])."'");
        if($existing)return true;
        // One browser cannot fill the journal with unlimited unique events.
        $count=$this->db->getValue('SELECT COUNT(*) FROM `'._DB_PREFIX_."joo_cb_consent` WHERE id_shop=$shop AND subject_hash='".pSQL($subject)."' AND received_at >= '".gmdate('Y-m-d H:i:s',$now-3600)."'");
        if($count===false || (int)$count>=60)return false;
        return $this->db->execute('INSERT IGNORE INTO `'._DB_PREFIX_."joo_cb_consent` (`id_shop`,`subject_hash`,`id_customer_at_receipt`,`event_id`,`action`,`policy_hash`,`revision`,`id_lang`,`choices_json`,`client_time`,`received_at`) VALUES (".
            $shop.",'".pSQL($subject)."',".(int)$customer.",'".pSQL($event['event_id'])."','".pSQL($event['action'])."','$hash',".(int)$event['revision'].','.(int)$lang.",'".pSQL(json_encode($event['choices']))."','".gmdate('Y-m-d H:i:s',$event['client_time'])."','".gmdate('Y-m-d H:i:s',$now)."')");
    }
    public function purge($shop,$days,$now)
    {
        $shop=(int)$shop;$cutoff=gmdate('Y-m-d H:i:s',$now-max(30,min(730,(int)$days))*86400);
        return $this->db->execute('DELETE FROM `'._DB_PREFIX_."joo_cb_consent` WHERE id_shop=$shop AND received_at < '$cutoff'") &&
            $this->db->execute('DELETE p FROM `'._DB_PREFIX_.'joo_cb_policy` p LEFT JOIN `'._DB_PREFIX_."joo_cb_consent` c ON c.id_shop=p.id_shop AND c.policy_hash=p.policy_hash WHERE p.id_shop=$shop AND c.id_consent IS NULL AND p.created_at < '$cutoff'");
    }
    public function rows($shop,$range,$after=0,$limit=100,$ceiling=PHP_INT_MAX)
    {
        return $this->db->executeS('SELECT c.*,p.policy_json FROM `'._DB_PREFIX_.'joo_cb_consent` c LEFT JOIN `'._DB_PREFIX_."joo_cb_policy` p ON p.id_shop=c.id_shop AND p.policy_hash=c.policy_hash WHERE c.id_shop=".(int)$shop.' AND c.id_consent <= '.(int)$ceiling.' AND c.id_consent > '.(int)$after." AND c.received_at >= '".pSQL($range[0])."' AND c.received_at < '".pSQL($range[1])."' ORDER BY c.id_consent ASC LIMIT ".max(1,min(500,(int)$limit)));
    }
    public function recent($shop)
    {
        return $this->db->executeS('SELECT id_consent,subject_hash,id_customer_at_receipt,action,revision,received_at FROM `'._DB_PREFIX_.'joo_cb_consent` WHERE id_shop='.(int)$shop.' ORDER BY id_consent DESC LIMIT 50');
    }
}
