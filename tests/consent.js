/* Isolated consent-engine/DOM contract tests. Run through tests/run-js.py. */
'use strict';
var checks = 0;
function check(value, label) { checks++; if (!value) throw Error(label); }
var coreSource = readFile('views/js/consent-core.js');
var uiSource = readFile('views/js/consent.js');
function environment(options) {
  options = options || {};
  var handlers = {}, timer, jar = options.cookie || '', writes = [], reloads = 0, scripts = [], inputs = [];
  ['preferences','analytics','marketing','ad_user_data','ad_personalization'].forEach(function (key) { inputs.push({dataset:{category:key},checked:false}); });
  var banner = {hidden:true}, dialog = {open:false,showModal:function(){this.open=true;},close:function(){this.open=false;}};
  var root = {dataset:{},querySelectorAll:function(){return inputs;},contains:function(){return true;},addEventListener:function(k,f){handlers['root:'+k]=[f];}};
  var document = {currentScript:{dataset:{jooShop:'1',jooPath:'/shop/',jooRevision:'1',jooMode:options.mode || 'basic',jooGtm:options.gtm || '',jooWait:'500',jooGoogle:options.googleOff?'0':'1'}},activeElement:null,
    head:{appendChild:function(s){scripts.push(s);}},createElement:function(){return {};},getElementById:function(id){return id==='joo-consent'?root:id==='joo-banner'?banner:dialog;}};
  Object.defineProperty(document,'cookie',{get:function(){if(options.noStorage)throw Error('unavailable');return jar;},set:function(value){writes.push(value);if(options.noStorage)throw Error('unavailable');if(options.readonlyStorage)return;if(value.indexOf('joo_consent_1=')===0) jar=[value.split(';')[0]].concat(jar.split(';').map(function(v){return v.trim();}).filter(function(v){return v && v.indexOf('joo_consent_1=')!==0;})).join('; ');}});
  var window = {location:{hostname:'shop.example.org',pathname:'/shop/product',protocol:'https:',reload:function(){reloads++;}},navigator:options.privacy || {},
    addEventListener:function(k,f){(handlers[k]||(handlers[k]=[])).push(f);},dispatchEvent:function(e){(handlers[e.type]||[]).slice().forEach(function(fn){fn(e);});},setInterval:function(f){timer=f;}};
  if (options.tabMemory) window.sessionStorage = {getItem:function(k){return options.tabMemory[k] || null;},setItem:function(k,v){options.tabMemory[k]=v;},removeItem:function(k){delete options.tabMemory[k];}};
  function CustomEvent(type,options){this.type=type;this.detail=options&&options.detail;}
  new Function('window','document','CustomEvent',coreSource)(window,document,CustomEvent);
  function ui(){new Function('window','document',uiSource)(window,document);}
  function click(action){var b={dataset:{joo:action}};handlers['root:click'][0]({target:{closest:function(){return b;}}});}
  return {window:window,document:document,banner:banner,dialog:dialog,inputs:inputs,writes:writes,scripts:scripts,ui:ui,click:click,
    api:window.JooboxConsent,tick:function(){timer();},setCookie:function(value){jar=value;},reloads:function(){return reloads;}};
}
function stored(overrides) {
  var record=Object.assign({schema:2,shop:'1',revision:1,time:Date.now(),preferences:true,analytics:true,marketing:true,ad_user_data:true,ad_personalization:true},overrides||{});
  return 'joo_consent_1='+encodeURIComponent(JSON.stringify(record));
}
var e=environment(), api=e.api, commands=e.window.dataLayer;
check(commands[0][0]==='consent'&&commands[0][1]==='default','Denied defaults first');
check(commands[0][2].analytics_storage==='denied'&&commands[0][2].ad_user_data==='denied'&&commands[0][2].ad_personalization==='denied','All Google v2 defaults denied');
check(commands[0][2].security_storage==='granted'&&commands[0][2].wait_for_update===500,'Necessary storage and wait');
check(commands[1][1]==='ads_data_redaction'&&commands[1][2]===true&&commands[2][2]===false,'Privacy settings');
check(!api.allowed('analytics')&&api.receipt()===null&&e.scripts.length===0,'No optional loading by default');
e.ui(); check(!e.banner.hidden,'Initial banner visible');
var starts=0,stops=0;
api.register('analytics',function(){starts++;check(commands[commands.length-2][1]==='update','Google update before integration');},function(){stops++;});
e.click('reject'); check(starts===0 && e.banner.hidden,'Rejection persists without grant');
e.click('accept'); check(starts===1 && api.allowed('analytics'),'Accept all starts integration');
check(api.googleState().ad_user_data==='granted'&&api.googleState().ad_personalization==='granted','Advertising data and personalization explicit grants');
api.open(); check(e.dialog.open && e.inputs[1].checked,'Preferences reopen');
e.inputs[1].checked=false;e.click('save');
check(stops===1&&e.reloads()===1&&!api.allowed('analytics'),'Selective withdrawal stops and reloads');
api.choose({analytics:true});
check(api.googleState().analytics_storage==='granted'&&api.googleState().ad_storage==='denied'&&api.googleState().ad_user_data==='denied','Analytics independent from advertising');
api.choose({ad_user_data:true});
check(api.googleState().ad_user_data==='granted'&&api.googleState().ad_storage==='denied'&&api.googleState().analytics_storage==='denied','Advertising data independent of storage');
api.choose({ad_personalization:true});check(api.googleState().ad_personalization==='granted'&&api.googleState().ad_user_data==='denied','Personalization independent');
api.withdraw(); check(!api.allowed('marketing')&&api.googleState().ad_personalization==='denied','Withdrawal resets all optional signals');
var restored=environment({cookie:stored()});check(restored.api.allowed('analytics'),'Stored choice restored before readiness');
check(restored.window.dataLayer[3][0]==='consent'&&restored.window.dataLayer[3][1]==='update'&&restored.window.dataLayer[3][2].analytics_storage==='granted','Restoration follows denied default');
var clone=restored.api.receipt();clone.analytics=false;check(restored.api.allowed('analytics'),'Receipt is detached');
restored.setCookie('');restored.tick();check(!restored.api.allowed('analytics')&&restored.reloads()===1,'Other-tab withdrawal detected');
[{shop:'2'},{revision:2},{schema:1},{time:Date.now()-181*86400000},{time:Date.now()+86400000},{analytics:'true'}].forEach(function(data){check(!environment({cookie:stored(data)}).api.allowed('analytics'),'Invalid receipt denied '+JSON.stringify(data));});
check(!environment({cookie:'joo_consent_1=broken'}).api.allowed('analytics'),'Malformed JSON denied');
check(!environment({cookie:stored()+'; '+stored()}).api.allowed('analytics'),'Duplicate cookies denied');
var blocked=environment({cookie:stored(),privacy:{doNotTrack:'1',globalPrivacyControl:true}});
check(!blocked.api.allowed('analytics')&&!blocked.api.allowed('marketing'),'Privacy signals override stored grants');
var gpc=environment({cookie:stored(),privacy:{globalPrivacyControl:true}});check(gpc.api.allowed('analytics')&&!gpc.api.allowed('marketing'),'GPC blocks advertising independently');
var unavailable=environment({noStorage:true});unavailable.api.choose({analytics:true});check(unavailable.api.allowed('analytics'),'Memory-only choice');unavailable.tick();check(unavailable.api.allowed('analytics')&&unavailable.api.diagnostics().persistence==='memory','Unpersisted choice stays confined to this page');
var readonly=environment({cookie:stored(),readonlyStorage:true});readonly.api.withdraw();readonly.tick();
check(!readonly.api.allowed('analytics')&&readonly.reloads()===0,'Blocked writes cannot restore stale consent on reload');
var tabMemory={};var tab=environment({cookie:stored(),readonlyStorage:true,tabMemory:tabMemory});tab.api.withdraw();
check(tab.api.diagnostics().persistence==='tab'&&tab.reloads()===1,'Session fallback permits safe withdrawal reload');
var nextPage=environment({cookie:stored(),readonlyStorage:true,tabMemory:tabMemory});check(!nextPage.api.allowed('analytics'),'Session override defeats stale granted cookie after navigation');
var gtm=environment({gtm:'GTM-TEST123'});check(gtm.scripts.length===0,'Basic GTM not loaded without consent');
var nativeStates=[];gtm.api.onGoogleConsent(function(state){nativeStates.push(state);});
gtm.api.choose({analytics:true});check(gtm.scripts.length===1&&gtm.scripts[0].src.indexOf('gtm.js?id=GTM-TEST123')!==-1,'Basic GTM loads after grant');
check(nativeStates.length===2&&nativeStates[1].analytics_storage==='granted','Native GTM callbacks receive current and future states');
check(!gtm.window.dataLayer.some(function(c){return c[0]==='consent';}),'GTM uses native APIs rather than gtag consent');
gtm.api.choose({analytics:true});check(gtm.scripts.length===1,'Container loaded once');
var adv=environment({mode:'advanced',gtm:'GTM-TEST123'});check(adv.scripts.length===1&&!adv.api.allowed('analytics'),'Advanced container allowed with denied signals');
var invalid=environment({mode:'unexpected',gtm:'GTM-X"><script>'});check(invalid.scripts.length===0&&invalid.api.settings.mode==='basic','Invalid config cannot load external code');
var privacyAdv=environment({mode:'advanced',gtm:'GTM-TEST123',privacy:{globalPrivacyControl:true}});check(privacyAdv.scripts.length===0,'Privacy signal prevents preconsent container');
// Expiry while a tab remains open stops already-running integrations.
var expiry=environment({cookie:stored({time:Date.now()-180*86400000+1000})});
var originalNow=Date.now;Date.now=function(){return originalNow()+2000;};expiry.tick();Date.now=originalNow;
check(!expiry.api.allowed('analytics')&&expiry.reloads()===1,'Live expiry reloads');
var prefExpiry=environment({cookie:stored({time:Date.now()-180*86400000+1000,analytics:false,marketing:false,ad_user_data:false,ad_personalization:false})});
var now=Date.now;Date.now=function(){return now()+2000;};prefExpiry.tick();Date.now=now;
check(prefExpiry.reloads()===1,'Preference-only live expiry reloads');
// Vendor cleanup attempts are scoped to known names, including parent domains/paths.
var clean=environment({cookie:stored()});clean.setCookie(stored()+'; _ga_TEST=value; _fbp=value; hg_ocm_id=value; essential=value');clean.api.withdraw();
check(clean.writes.some(function(value){return value.indexOf('_ga_TEST=; Max-Age=0')===0;}),'Analytics cookie cleanup');
check(clean.writes.some(function(value){return value.indexOf('_fbp=; Max-Age=0')===0;}),'Meta cookie cleanup');
check(!clean.writes.some(function(value){return value.indexOf('essential=')===0;}),'Necessary cookies preserved');
var protocol=environment(), calls=0;
check(protocol.api.protocolVersion==='2.1'&&protocol.api.getState('analytics')==='unknown'&&protocol.api.getState('necessary')==='granted','Tri-state protocol and necessary category');
var subscriber=function(states,source){calls++;check(source.source==='joobox'&&source.shop==='1','Subscription source identity');};
var unsub=protocol.api.subscribe(subscriber,{id:'test'});var again=protocol.api.subscribe(subscriber,{id:'test'});
check(unsub===again&&calls===1,'Subscriptions deduplicate and immediately restore state');
protocol.api.choose({analytics:true});check(calls===2&&protocol.api.getState('analytics')==='granted','Subscription grant');
unsub();protocol.api.withdraw();check(calls===2&&protocol.api.getState('analytics')==='denied','Unsubscribe and denied state');
var starts2=0,stops2=0,start2=function(){starts2++;},stop2=function(){stops2++;};
protocol.api.register('analytics',start2,stop2);protocol.api.register('analytics',start2,stop2);protocol.api.choose({analytics:true});check(starts2===1,'Legacy register deduplicated');
protocol.api.reportConflict();check(protocol.api.getState('analytics')==='denied'&&stops2===1&&protocol.api.diagnostics().conflict,'Conflicting authorities fail closed');
var off=environment({googleOff:true});off.api.choose({analytics:true});check(!off.window.dataLayer.some(function(c){return c[0]==='consent';}),'Google publication is configurable without losing category consent');
var withdrawn=environment({cookie:stored()});withdrawn.ui();withdrawn.click('withdraw');
check(!withdrawn.api.allowed('analytics')&&!withdrawn.api.allowed('marketing')&&withdrawn.api.receipt()===null&&!withdrawn.banner.hidden,'Footer withdrawal denies and reopens introductory banner');
var withdrawnPage=environment({cookie:withdrawn.document.cookie});withdrawnPage.ui();check(!withdrawnPage.banner.hidden&&!withdrawnPage.api.allowed('analytics'),'Withdrawal survives navigation while showing initial choices');
withdrawnPage.click('reject');check(withdrawnPage.banner.hidden&&withdrawnPage.api.receipt()!==null,'Explicit rejection remains distinct from withdrawal');
var audit=environment({cookie:stored()}),auditEvents=[];
audit.window.addEventListener('joobox:decision',function(event){auditEvents.push(event.detail);check(audit.reloads()===0,'Audit action emitted before revocation reload');});
audit.api.withdraw();check(auditEvents.length===1&&auditEvents[0].action==='withdraw'&&auditEvents[0].receipt.withdrawn===true,'Explicit withdrawal carries detached denied evidence');
var restoreAudit=environment({cookie:stored()});restoreAudit.window.addEventListener('joobox:decision',function(){throw Error('Restoration is not a new choice');});restoreAudit.tick();
print('PASS '+checks+' consent engine and UI assertions');
