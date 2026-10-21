/* Joobox Consent protocol 2.1. External providers own decisions; never infer them from Google tags. */
(function (w, d) {
  'use strict';
  var tag = d.currentScript;
  if (!tag || !tag.dataset.jooShop) return;
  var config = {shop:String(tag.dataset.jooShop), source:tag.dataset.jooSource || 'auto', nativeExpected:tag.dataset.jooNativeExpected === '1'};
  if (w.JooboxConsentProvider) { w.JooboxConsentProvider.connect(config); return; }
  var requested = [], records = [], keys = ['preferences','analytics','marketing','ad_user_data','ad_personalization'];
  var callbacks = [], googleCallbacks = [], api = null, owner = null, broken = false;
  function applyRecords() {
    records.slice().forEach(function (item) { var enabled = state(item.category) === 'granted'; if (enabled === item.active) return; item.active = enabled; try { (enabled ? item.start : item.stop)(); } catch (ignored) {} });
  }
  function notify() {
    applyRecords();
    callbacks.slice().forEach(function (item) { try { item.callback(snapshot(), {source:owner.id,shop:owner.shop,conflict:broken}); } catch (ignored) {} });
    googleCallbacks.slice().forEach(function (fn) { try { fn(google()); } catch (ignored) {} });
    w.dispatchEvent(new CustomEvent('joobox:consent', {detail:null}));
  }
  var values = {};
  function state(category) { return category === 'necessary' ? 'granted' : (keys.indexOf(category) === -1 ? 'unknown' : broken ? 'denied' : (values[category] || 'unknown')); }
  function snapshot() { var result = {necessary:'granted'}; keys.forEach(function (key) { result[key] = state(key); }); return result; }
  function google() {
    function v(key) { return state(key) === 'granted' ? 'granted' : 'denied'; }
    return {analytics_storage:v('analytics'),ad_storage:v('marketing'),ad_user_data:v('ad_user_data'),ad_personalization:v('ad_personalization'),functionality_storage:v('preferences'),personalization_storage:v('preferences'),security_storage:'granted'};
  }
  function failure() { broken = true; if (api) notify(); }
  function activate(id, shop) {
    if (w.JooboxConsent) return w.JooboxConsent;
    owner = Object.freeze({id:id,shop:shop});
    api = Object.freeze({version:'2.0',protocolVersion:'2.1',source:owner,
      settings:Object.freeze({shop:shop,mode:'basic',gtm:'',googleOwner:id === 'cookiebot' ? 'cmp' : 'ga4'}),
      allowed:function (category) { return state(category) === 'granted'; },getState:state,googleState:google,receipt:function () { return null; },
      subscribe:function (callback, options) {
        if (typeof callback !== 'function') throw new TypeError('A callback is required.');
        options = options || {};
        var old = callbacks.find(function (item) { return item.callback === callback || (options.id && item.id === options.id); });
        if (old) return old.remove;
        var item = {id:options.id,callback:callback};item.remove=function () { callbacks=callbacks.filter(function (other) { return other!==item; }); };callbacks.push(item);
        if (options.immediate !== false) callback(snapshot(),{source:owner.id,shop:owner.shop,conflict:broken});return item.remove;
      },
      register:function (category,start,stop) {
        if (keys.indexOf(category) === -1 || typeof start !== 'function' || typeof stop !== 'function') throw new TypeError('Known category and callbacks required.');
        var old=records.find(function(item){return item.category===category&&item.start===start&&item.stop===stop;});if(old)return old.remove;
        var item={category:category,start:start,stop:stop,active:false};item.remove=function(){records=records.filter(function(other){return other!==item;});if(item.active){item.active=false;stop();}};records.push(item);applyRecords();return item.remove;
      },
      onGoogleConsent:function(fn){if(typeof fn!=='function')throw new TypeError('A callback is required.');if(googleCallbacks.indexOf(fn)===-1){googleCallbacks.push(fn);fn(google());}return function(){googleCallbacks=googleCallbacks.filter(function(other){return other!==fn;});};},
      reportConflict:failure,
      open:function(){if(owner.id==='cookiebot'&&w.Cookiebot&&typeof w.Cookiebot.renew==='function')w.Cookiebot.renew();else w.dispatchEvent(new CustomEvent('joobox:provider-open',{detail:{source:owner.id,shop:owner.shop}}));},
      withdraw:function(){keys.forEach(function(key){values[key]='denied';});notify();if(owner.id==='cookiebot'&&w.Cookiebot&&typeof w.Cookiebot.withdraw==='function')w.Cookiebot.withdraw();else w.dispatchEvent(new CustomEvent('joobox:provider-withdraw',{detail:{source:owner.id,shop:owner.shop}}));},
      diagnostics:function(){return {source:owner.id,shop:owner.shop,protocolVersion:'2.1',states:snapshot(),conflict:broken,remoteAcceptance:'not-verified'};}
    });
    try { Object.defineProperty(w,'JooboxConsent',{value:api,writable:false,configurable:false}); } catch (ignored) { failure(); return null; }
    w.dispatchEvent(new CustomEvent('joobox:consent-ready'));return api;
  }
  function connect(request) {
    if (!request || !/^[1-9][0-9]*$/.test(request.shop) || ['auto','joobox','cookiebot','custom'].indexOf(request.source)===-1) return;
    if (!requested.some(function(item){return item.shop===request.shop&&item.source===request.source&&item.nativeExpected===request.nativeExpected;})) requested.push(request);
    var current=w.JooboxConsent;
    if(current){
      var mismatch=current.source&&((String(current.source.shop)!==request.shop)||(request.source!=='auto'&&request.source!==current.source.id));
      if(mismatch&&typeof current.reportConflict==='function')current.reportConflict();
      return;
    }
    var explicit=requested.filter(function(item){return item.source!=='auto';});
    if(requested.some(function(item){return item.shop!==request.shop;}) || explicit.some(function(item){return item.source!==explicit[0].source;})){failure();return;}
    var source=explicit.length?explicit[0].source:(requested.some(function(item){return item.nativeExpected;})?'joobox':w.Cookiebot?'cookiebot':'auto');
    if(source==='custom'||source==='cookiebot')activate(source,request.shop);
    if(source==='cookiebot')cookiebot();
  }
  function provide(id, shop, next) {
    if(!api||!owner||id!==owner.id||String(shop)!==owner.shop||!next||typeof next!=='object'){if(api)failure();return false;}
    var before=JSON.stringify(snapshot());
    keys.forEach(function(key){var value=next[key];values[key]=value===true||value==='granted'?'granted':value===false||value==='denied'?'denied':'unknown';});
    var privacy=w.navigator||{};
    if(privacy.doNotTrack==='1'||w.doNotTrack==='1')values.analytics='denied';
    if(privacy.globalPrivacyControl===true||privacy.doNotTrack==='1'||w.doNotTrack==='1')['marketing','ad_user_data','ad_personalization'].forEach(function(key){values[key]='denied';});
    if(JSON.stringify(snapshot())!==before)notify();return true;
  }
  function cookiebot(){
    if(!owner||owner.id!=='cookiebot')return;
    var cmp=w.Cookiebot;
    if(!cmp||cmp.hasResponse!==true||!cmp.consent||cmp.consent.method!=='explicit'){provide('cookiebot',owner.shop,{});return;}
    function verified(key){return typeof cmp.consent[key]==='boolean'?cmp.consent[key]:undefined;}
    provide('cookiebot',owner.shop,{preferences:verified('preferences'),analytics:verified('statistics'),marketing:verified('marketing')});
    // Advertising data/personalization need explicit provider mapping; generic marketing does not imply them.
  }
  w.JooboxConsentProvider=Object.freeze({version:'1.0',connect:connect,publish:provide});
  ['CookiebotOnConsentReady','CookiebotOnAccept','CookiebotOnDecline'].forEach(function(event){w.addEventListener(event,function(){requested.slice().forEach(connect);cookiebot();});});
  w.addEventListener('joobox:consent-ready',function(){requested.forEach(function(request){var current=w.JooboxConsent;if(current&&current.source&&((request.source!=='auto'&&request.source!==current.source.id)||String(current.source.shop)!==request.shop)&&typeof current.reportConflict==='function')current.reportConflict();});});
  connect(config);
})(window,document);
