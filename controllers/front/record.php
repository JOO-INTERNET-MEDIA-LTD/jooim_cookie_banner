<?php
/** POST-only, same-origin evidence receiver. Never returns journal data. */
class Jooim_Cookie_BannerRecordModuleFrontController extends ModuleFrontController
{
    public $ssl = false;
    public $ajax = true;
    public function postProcess()
    {
        header('Cache-Control: private, no-store');header('Content-Type: application/json; charset=UTF-8');header('X-Content-Type-Options: nosniff');
        if(($_SERVER['REQUEST_METHOD']??'')!=='POST')$this->respond(405,['ok'=>false]);
        $url=$this->context->link->getModuleLink('jooim_cookie_banner','record',[],Tools::usingSecureMode());
        if(!JooimConsentJournal::sameOrigin($_SERVER['HTTP_ORIGIN']??'', $url) || (isset($_SERVER['HTTP_SEC_FETCH_SITE'])&&$_SERVER['HTTP_SEC_FETCH_SITE']!=='same-origin'))$this->respond(403,['ok'=>false]);
        if(!$this->module->active||!$this->module->journalSettings()['enabled']||!in_array($this->module->googleSettings()['source'],['joobox','auto'],true))$this->respond(403,['ok'=>false]);
        $raw=$this->readBody();
        if(!is_string($raw)||strlen($raw)>8192||strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))!=='application/json')$this->respond(400,['ok'=>false]);
        $data=json_decode($raw,true);if(!is_array($data))$this->respond(400,['ok'=>false]);
        $shop=(int)$this->context->shop->id;$cookie=$this->context->cookie;$nonceKey='joo_cb_nonce';$subjectKey='joo_cb_subject';$windowKey='joo_cb_rate';
        if(($data['action']??'')==='token'){
            if(array_keys($data)!==['action'])$this->respond(400,['ok'=>false]);
            $window=explode(':',(string)$cookie->$windowKey);$start=(int)$window[0];$count=(int)($window[1]??0);
            if(time()-$start>=60){$start=time();$count=0;}if($count>=20)$this->respond(429,['ok'=>false]);
            $cookie->$windowKey=$start.':'.($count+1);
            if(!preg_match('/^[a-f0-9]{64}$/D',(string)$cookie->$nonceKey))$cookie->$nonceKey=bin2hex(random_bytes(32));
            if(!preg_match('/^[a-f0-9]{64}$/D',(string)$cookie->$subjectKey))$cookie->$subjectKey=bin2hex(random_bytes(32));
            $cookie->write();$this->respond(200,['ok'=>true,'token'=>hash_hmac('sha256','joo_cb_csrf:'.$shop.':'.(string)$cookie->$nonceKey,_COOKIE_KEY_)]);
        }
        if(!is_string($data['token']??null)||!preg_match('/^[a-f0-9]{64}$/D',(string)$cookie->$nonceKey)||!hash_equals(hash_hmac('sha256','joo_cb_csrf:'.$shop.':'.(string)$cookie->$nonceKey,_COOKIE_KEY_),$data['token'])||!preg_match('/^[a-f0-9]{64}$/D',(string)$cookie->$subjectKey))$this->respond(403,['ok'=>false]);
        $policy=$this->module->journalPolicy();$hash=hash('sha256',json_encode($policy,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        $event=JooimConsentJournal::validate($data,$shop,$policy['revision'],$hash,time());if(!$event)$this->respond(409,['ok'=>false]);
        $subject=hash_hmac('sha256','joo_cb:'.$shop.':'.(string)$cookie->$subjectKey,_COOKIE_KEY_);
        $customer=$this->context->customer;$customerId=$customer&&$customer->isLogged()?(int)$customer->id:0;
        $journal=new JooimConsentJournal();
        if(!$journal->purge($shop,$this->module->journalSettings()['retention'],time())||!$journal->record($shop,$subject,$customerId,(int)$this->context->language->id,$event,$policy,time()))$this->respond(503,['ok'=>false]);
        $this->respond(200,['ok'=>true]);
    }
    protected function readBody()
    {
        return file_get_contents('php://input',false,null,0,8193);
    }
    protected function respond($status,$body)
    {
        http_response_code($status);exit(json_encode($body));
    }
}
