/* Cross-module runtime contracts using the real four JavaScript sources. */
'use strict';
var count=0;
function check(value,label){count++;if(!value)throw Error(label);}
var sources={
 cmp:readFile('views/js/consent-core.js'),
 ga4:readFile('../jooim_ga4_v2/views/js/front.js'),
 meta:readFile('../jooim_facebook_pixel/views/js/front.js'),
 heureka:readFile('../jooim_heureka_conversion/views/js/tracking.js')
};
function fixture(mode,gtm,privacy,options){
 options=options||{};
 var handlers={},scripts=[],meta=[],heureka=[],memory=options.memory||{},requests=0,jar=options.cookie||'',reloaded=0;
 var cart={currency:'EUR',items:[],value:0};
 var cfg={id:'G-TEST1234',shop:1,cmpExpected:true,debug:false,cart:cart,events:[{name:'view_item',params:{currency:'EUR',items:[{item_id:'1',price:10,quantity:1}]}}],endpoint:'/cart'};
 var window={dataLayer:[],navigator:privacy||{},location:{hostname:'example.org',pathname:'/shop/product',protocol:'https:',href:'https://example.org/shop/product?secret=omitted',reload:function(){reloaded++;}},
 addEventListener:function(k,f){(handlers[k]||(handlers[k]=[])).push(f);},dispatchEvent:function(e){(handlers[e.type]||[]).slice().forEach(function(f){f(e);});},setInterval:function(){},setTimeout:function(){},prestashop:{on:function(){}},
 jooimFacebookPixelConfig:{enabled:true,browser:true,pixelId:'1234567',shopId:1,jooboxConsent:true,consentMode:'off',initialEvents:[{event_name:'PageView',event_id:'page1'}]},
 fbq:function(){meta.push(Array.prototype.slice.call(arguments));},heureka:function(){heureka.push(Array.prototype.slice.call(arguments));}};
 var document={readyState:'complete',referrer:'',currentScript:{dataset:{jooShop:'1',jooPath:'/shop/',jooRevision:'1',jooMode:mode||'basic',jooGtm:gtm||'',jooWait:'500'}},
 head:{appendChild:function(s){scripts.push(s);}},createElement:function(){return {};},getElementsByTagName:function(){return [];},addEventListener:function(){},
 getElementById:function(id){return id==='joobox-ga4-config'?{textContent:JSON.stringify(cfg)}:null;},
 querySelectorAll:function(selector){return selector==='.jooim-hc-payload'?[{textContent:JSON.stringify({cmpExpected:true,market:'sk',page:'product_detail'})}]:[];}};
 Object.defineProperty(document,'cookie',{get:function(){return jar;},set:function(value){jar=value.split(';')[0];}});
 var sessionStorage={getItem:function(k){return memory[k];},setItem:function(k,v){memory[k]=v;}};
 function CustomEvent(type,options){this.type=type;this.detail=options&&options.detail;}
 function URL(raw){var match=raw.match(/^(https?:\/\/[^/]+)([^?#]*)/);this.origin=match[1];this.pathname=match[2];}
 function XMLHttpRequest(){requests++;}
 var Promise={resolve:function(){return resolved();}};
 function resolved(v){return {then:function(f){return resolved(f(v));},catch:function(){return this;}};}
 function fetch(){requests++;return resolved({ok:true,json:function(){return cart;}});}
 function load(name){new Function('window','document','navigator','sessionStorage','URL','Promise','fetch','XMLHttpRequest','CustomEvent',sources[name])(window,document,window.navigator,sessionStorage,URL,Promise,fetch,XMLHttpRequest,CustomEvent);}
 return {window:window,document:document,cfg:cfg,scripts:scripts,meta:meta,heureka:heureka,load:load,cookie:function(){return jar;},memory:memory,requests:function(){return requests;},reloaded:function(){return reloaded;}};
}
function googleScripts(e){return e.scripts.filter(function(s){return s.src.indexOf('googletagmanager.com/gtag')!==-1;});}
function pageViews(e){return e.window.dataLayer.filter(function(c){return c[0]==='event'&&c[1]==='page_view';});}
['first','last'].forEach(function(order){
 var e=fixture();
 if(order==='first')e.load('cmp');
 ['ga4','meta','heureka'].forEach(e.load);
 check(e.scripts.length===0&&e.meta.length===0&&e.heureka.length===0&&e.requests()===0,'All vendors denied, CMP '+order);
 if(order==='last')e.load('cmp');
 var cmp=e.window.JooboxConsent;
 cmp.choose({analytics:true});
 check(googleScripts(e).length===1&&pageViews(e).length===1,'Automatic GA4 grant, CMP '+order);
 check(e.scripts.some(function(s){return s.src.indexOf('heureka.sk')!==-1;}),'Automatic Heureka analytics grant');
 check(e.meta.length===0,'Analytics cannot grant Meta even with legacy bypass');
 cmp.choose({analytics:true,marketing:true});
 check(e.meta.some(function(c){return c[0]==='init';})&&e.meta.some(function(c){return c[0]==='trackSingle';}),'Marketing starts Meta automatically');
 cmp.withdraw();
 check(e.meta.some(function(c){return c[0]==='consent'&&c[1]==='revoke';}),'Withdrawal revokes Meta');
 var before=e.window.dataLayer.length,requests=e.requests();
 e.window.jooboxGa4.event('view_item',{items:[]});
 check(e.window.dataLayer.length===before&&e.requests()===requests,'Basic denied blocks GA4 after withdrawal');
 check(e.reloaded()===0,'Explicit withdrawal updates vendors without forced reload');
 cmp.choose({analytics:true});
 e.window.jooboxGa4.event('view_item',{items:[{item_id:'synthetic',price:1,quantity:1}],value:1});
 check(e.window.dataLayer.some(function(c){return c[0]==='event'&&c[1]==='view_item'&&c[2].value===1;}),'GA4 resumes after native in-place regrant');
 check(googleScripts(e).length===1,'No duplicate direct Google loader');
});
var advanced=fixture('advanced');advanced.load('cmp');['ga4','meta','heureka'].forEach(advanced.load);
check(googleScripts(advanced).length===1&&pageViews(advanced).length===1,'Advanced loads restricted GA4 before grant');
check(advanced.meta.length===0&&advanced.heureka.length===0&&advanced.requests()===0,'Advanced cannot grant Meta, Heureka or cart fetch');
check(advanced.window.dataLayer.some(function(c){return c[0]==='event'&&c[1]==='view_item';}),'Advanced cookieless ecommerce event');
advanced.window.JooboxConsent.choose({analytics:true});check(pageViews(advanced).length===1,'Advanced grant does not replay page view');
var gtm=fixture('basic','GTM-TEST123');gtm.load('cmp');gtm.load('ga4');
gtm.window.JooboxConsent.choose({analytics:true});
check(googleScripts(gtm).length===0&&gtm.scripts.length===1,'GTM path has no duplicate direct tag');
check(gtm.window.dataLayer.some(function(c){return c.event==='page_view'&&c.ecommerce.send_to==='G-TEST1234';}),'GTM named GA4 event payload');
var blocked=fixture('advanced','',{globalPrivacyControl:true});blocked.load('cmp');blocked.load('ga4');check(blocked.scripts.length===0,'Privacy blocks Advanced GA4');
// Execute the native GTM template with sandbox APIs, then exercise its live callback.
var g=fixture('basic','GTM-TEST123');g.load('cmp');var native=[],success=false;
function require(name){
 if(name==='setDefaultConsentState')return function(state){native.push(['default',state]);};
 if(name==='updateConsentState')return function(state){native.push(['update',state]);};
 if(name==='gtagSet')return function(){};
 if(name==='copyFromWindow')return function(key){return key==='JooboxConsent.settings'?g.window.JooboxConsent.settings:g.window.JooboxConsent.version;};
 if(name==='callInWindow')return function(key,fn){g.window.JooboxConsent.onGoogleConsent(fn);};
 throw Error(name);
}
new Function('require','data',readFile('gtm/consent-template.js'))(require,{gtmOnSuccess:function(){success=true;},gtmOnFailure:function(){throw Error('CMP missing');}});
check(success&&native[0][0]==='default'&&native[0][1].ad_user_data==='denied','Native GTM template defaults');
g.window.JooboxConsent.choose({analytics:true});check(native[native.length-1][1].analytics_storage==='granted','Native template updates');
g.window.JooboxConsent.withdraw();check(native[native.length-1][1].analytics_storage==='denied','Native template withdrawal');
var writes=0;
function disabledRequire(name){
 if(name==='copyFromWindow')return function(){return {googleOwner:'disabled'};};
 if(name==='setDefaultConsentState'||name==='updateConsentState'||name==='gtagSet')return function(){writes++;};
 if(name==='callInWindow')return function(){throw Error('Disabled publisher registered a callback');};
 throw Error(name);
}
new Function('require','data',readFile('gtm/consent-template.js'))(disabledRequire,{gtmOnSuccess:function(){},gtmOnFailure:function(){throw Error('Disabled publisher failed');}});
check(writes===0,'Disabled Google publisher leaves native GTM ownership unchanged');
print('PASS '+count+' cross-module and GTM native API assertions');

// Complete native lifecycle: fresh/reloaded grant, rejection, withdrawal and regrant.
var cycle=fixture();cycle.cfg.events.push({name:'purchase',params:{currency:'EUR',value:10,transaction_id:'1-synthetic',items:[{item_id:'1',quantity:1,price:10}]}});cycle.load('cmp');cycle.load('ga4');
check(pageViews(cycle).length===0,'Unknown native state blocks page events');
cycle.window.JooboxConsent.choose({analytics:true});
function purchases(e){return e.window.dataLayer.filter(function(c){return c[0]==='event'&&c[1]==='purchase';});}
check(purchases(cycle).length===1,'One authorized purchase');
for(var round=0;round<3;round++){
 cycle.window.JooboxConsent.withdraw();
 var size=cycle.window.dataLayer.length;
 cycle.window.jooboxGa4.event('purchase',{currency:'EUR',transaction_id:'denied-'+round,items:[]});
 check(cycle.window.dataLayer.length===size,'Denied purchase is neither queued nor sent');
 var deniedPage=fixture('basic','',{}, {cookie:cycle.cookie(),memory:cycle.memory});deniedPage.load('cmp');deniedPage.load('ga4');
 check(googleScripts(deniedPage).length===0&&pageViews(deniedPage).length===0,'Reload preserves withdrawn denial');
 cycle.window.JooboxConsent.choose({analytics:true});
 cycle.window.jooboxGa4.event('purchase',{currency:'EUR',transaction_id:'1-synthetic',items:[]});
 check(purchases(cycle).length===1&&pageViews(cycle).length===1&&googleScripts(cycle).length===1,'Repeated regrant preserves purchase/page/loader idempotency');
}
var nextGranted=fixture('basic','',{}, {cookie:cycle.cookie(),memory:cycle.memory});nextGranted.cfg.events.push(cycle.cfg.events[1]);nextGranted.load('cmp');nextGranted.load('ga4');
check(googleScripts(nextGranted).length===1&&purchases(nextGranted).length===0,'Reload resumes grant and preserves shop/stream purchase dedup');
var reject=fixture();reject.cfg.events.push({name:'purchase',params:{transaction_id:'denied-confirmation',items:[]}});reject.load('cmp');reject.load('ga4');reject.window.JooboxConsent.choose({});reject.window.JooboxConsent.choose({analytics:true});
check(purchases(reject).length===0&&pageViews(reject).length===1,'Initial explicit denial discards queued purchase before later grant');
print('PASS '+count+' cross-module lifecycle assertions');

var gtmQueue=gtm.window.dataLayer;
check(gtmQueue.findIndex(function(c){return c.event==='gtm.js';}) < gtmQueue.findIndex(function(c){return c.event==='page_view';}),'GTM initialization precedes first GA4 event');
print('PASS '+count+' integration ordering checks');

var nativeGtag=cycle.window.gtag;cycle.window.gtag=function(command,action,state){
 if(command==='consent'&&action==='update')check(cycle.window['ga-disable-G-TEST1234']===(state.analytics_storage!=='granted'),'Collection flag is synchronized before native Google update');
 return nativeGtag.apply(null,arguments);
};
cycle.window.JooboxConsent.withdraw();cycle.window.JooboxConsent.choose({analytics:true});
print('PASS '+count+' native collection-flag ordering checks');
