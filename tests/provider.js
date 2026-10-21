/* External CMP authority tests; no vendor SDK/network. */
'use strict';
var source=readFile('views/js/consent-provider.js'),count=0;
function check(value,label){count++;if(!value)throw Error(label);}
function env(id,options){
 options=options||{};var listeners={},events=[];
 var w={navigator:options.privacy||{},Cookiebot:options.cookiebot,addEventListener:function(name,fn){(listeners[name]||(listeners[name]=[])).push(fn);},dispatchEvent:function(e){events.push(e.type);(listeners[e.type]||[]).slice().forEach(function(fn){fn(e);});}};
 var d={currentScript:{dataset:{jooShop:'1',jooSource:id,jooNativeExpected:options.expected?'1':'0'}}};
 function CustomEvent(type,params){this.type=type;this.detail=params&&params.detail;}
 function load(newId,shop){if(newId)d.currentScript.dataset.jooSource=newId;if(shop)d.currentScript.dataset.jooShop=shop;new Function('window','document','CustomEvent',source)(w,d,CustomEvent);}
 load();return {w:w,d:d,events:events,load:load,emit:function(name){w.dispatchEvent(new CustomEvent(name));}};
}
var e=env('custom'),api=e.w.JooboxConsent;
check(api.getState('analytics')==='unknown'&&!api.allowed('analytics'),'External provider starts unknown');
check(api.source.id==='custom'&&api.source.shop==='1'&&api.protocolVersion==='2.1','Explicit source identity');
var n=0,cb=function(){n++;};var unsub=api.subscribe(cb,{id:'one'});check(api.subscribe(cb,{id:'one'})===unsub&&n===1,'Idempotent subscriber');
e.w.JooboxConsentProvider.publish('custom','1',{analytics:'granted',marketing:'denied'});
check(api.allowed('analytics')&&!api.allowed('marketing')&&api.getState('preferences')==='unknown'&&n===2,'Independent strict category state');
e.w.JooboxConsentProvider.publish('custom','1',{analytics:'granted',marketing:'denied'});check(n===2,'No duplicate notification without a state change');
unsub();e.w.JooboxConsentProvider.publish('custom','1',{analytics:'denied'});check(n===2&&!api.allowed('analytics'),'Unsubscribe and withdrawal');
var start=0,stop=0,s=function(){start++;},t=function(){stop++;};api.register('analytics',s,t);api.register('analytics',s,t);
e.w.JooboxConsentProvider.publish('custom','1',{analytics:true});check(start===1,'Idempotent legacy start');api.withdraw();check(stop===1&&e.events.indexOf('joobox:provider-withdraw')!==-1,'External withdrawal delegates and denies');
api.open();check(e.events.indexOf('joobox:provider-open')!==-1,'Custom UI delegates');
e.load('cookiebot');check(api.diagnostics().conflict&&!api.allowed('analytics'),'Conflicting configured sources fail closed');
var cross=env('custom');cross.w.JooboxConsentProvider.publish('custom','2',{analytics:true});check(cross.w.JooboxConsent.diagnostics().conflict,'Cross-shop publication rejected');
var blocked=env('custom',{privacy:{doNotTrack:'1',globalPrivacyControl:true}});blocked.w.JooboxConsentProvider.publish('custom','1',{analytics:true,marketing:true});check(!blocked.w.JooboxConsent.allowed('analytics')&&!blocked.w.JooboxConsent.allowed('marketing'),'Privacy overrides external grants');
var bot={hasResponse:false,consent:{method:'explicit',statistics:true,marketing:true,preferences:true}};var c=env('cookiebot',{cookiebot:bot});check(c.w.JooboxConsent.getState('analytics')==='unknown','Cookiebot response required');
bot.hasResponse=true;c.emit('CookiebotOnConsentReady');check(c.w.JooboxConsent.allowed('analytics')&&c.w.JooboxConsent.allowed('marketing'),'Cookiebot verified booleans mapped');
check(c.w.JooboxConsent.getState('ad_user_data')==='unknown'&&c.w.JooboxConsent.settings.googleOwner==='cmp','No invented vendor-specific Google grant or competing publisher');
bot.consent.statistics=false;c.emit('CookiebotOnDecline');check(!c.w.JooboxConsent.allowed('analytics'),'Cookiebot withdrawal');
var waiting=env('auto',{expected:true,cookiebot:bot});check(!waiting.w.JooboxConsent,'Expected native banner cannot downgrade to automatic external source');
var late=env('auto');check(!late.w.JooboxConsent,'No unknown CMP auto grant');late.w.Cookiebot=bot;late.emit('CookiebotOnConsentReady');check(late.w.JooboxConsent.source.id==='cookiebot','Unambiguous late Cookiebot detection');
var unsupported=env('auto');unsupported.w.__tcfapi=function(){};unsupported.emit('CookiebotOnConsentReady');check(!unsupported.w.JooboxConsent,'TCF API presence is not vendor authorization');
var repeated=env('custom');var original=repeated.w.JooboxConsent;repeated.load('custom');check(repeated.w.JooboxConsent===original&&!original.diagnostics().conflict,'Repeated script is idempotent');
bot.consent.method='implied';c.emit('CookiebotOnConsentReady');check(c.w.JooboxConsent.getState('marketing')==='unknown','Implied consent never supplies opt-in grants');
bot.consent.method='explicit';delete bot.consent.marketing;c.emit('CookiebotOnConsentReady');check(c.w.JooboxConsent.getState('marketing')==='unknown','Missing category remains unknown');
waiting.d.currentScript.dataset.jooNativeExpected='0';waiting.load('auto');check(!waiting.w.JooboxConsent,'Later automatic loader cannot downgrade earlier expected native authority');
bot.consent.marketing='granted';c.emit('CookiebotOnConsentReady');check(!c.w.JooboxConsent.allowed('marketing'),'Cookiebot malformed string cannot grant a category');
print('PASS '+count+' external CMP authority assertions');
