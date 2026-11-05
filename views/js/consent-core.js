/* Joobox consent engine. Load synchronously before any measurement configuration. */
(function (w, d) {
  'use strict';
  if (w.JooboxConsent) {
    if (w.JooboxConsent.source && w.JooboxConsent.source.id !== 'joobox' && typeof w.JooboxConsent.reportConflict === 'function') w.JooboxConsent.reportConflict();
    return;
  }
  var script = d.currentScript;
  if (!script || !script.dataset.jooShop) return;
  var settings = Object.freeze({
    shop: String(script.dataset.jooShop), path: script.dataset.jooPath || '/',
    revision: Number(script.dataset.jooRevision), schema: 2,
    mode: script.dataset.jooMode === 'advanced' ? 'advanced' : 'basic',
    gtm: /^GTM-[A-Z0-9]+$/.test(script.dataset.jooGtm || '') ? script.dataset.jooGtm : '',
    wait: Math.min(2000, Math.max(0, Number(script.dataset.jooWait) || 0)),
    googleOwner: script.dataset.jooGoogle === '0' ? 'disabled' : 'joobox',
    adsDataRedaction: script.dataset.jooRedaction !== '0', urlPassthrough: script.dataset.jooPassthrough === '1'
  });
  var categories = ['preferences', 'analytics', 'marketing', 'ad_user_data', 'ad_personalization'];
  var name = 'joo_consent_' + settings.shop, lifetime = 180 * 86400000;
  var volatileChoice = false, persistence = 'cookie';
  var sessionKey = name + ':' + settings.path;
  var receipt = null, integrations = [], googleListeners = [], subscribers = [], conflict = false, containerLoaded = false;
  var privacy = w.navigator || {};
  var dnt = privacy.doNotTrack === '1' || w.doNotTrack === '1';
  var gpc = privacy.globalPrivacyControl === true;
  w.dataLayer = w.dataLayer || [];
  w.gtag = w.gtag || function () { w.dataLayer.push(arguments); };
  function valid(value) {
    return !!value && value.schema === settings.schema && value.shop === settings.shop && value.revision === settings.revision &&
      Number.isFinite(value.time) && value.time <= Date.now() && value.time > Date.now() - lifetime &&
      categories.every(function (key) { return typeof value[key] === 'boolean'; }) &&
      (value.withdrawn !== true || categories.every(function (key) { return value[key] === false; }));
  }
  function readCookie() {
    try {
      var matches = d.cookie.split(';').map(function (s) { return s.trim(); }).filter(function (s) { return s.indexOf(name + '=') === 0; });
      // Ambiguous path/domain cookies must never produce a grant.
      if (matches.length !== 1) return null;
      var value = JSON.parse(decodeURIComponent(matches[0].substring(name.length + 1)));
      return valid(value) ? value : null;
    } catch (ignored) { return null; }
  }
  function read() {
    if (volatileChoice) return valid(receipt) ? receipt : null;
    try {
      var tabChoice = JSON.parse(w.sessionStorage.getItem(sessionKey));
      if (valid(tabChoice)) { persistence = 'tab'; return tabChoice; }
    } catch (ignored) {}
    return readCookie();
  }
  function allowed(category) {
    if (conflict) return false;
    if (categories.indexOf(category) === -1 || !valid(receipt) || receipt[category] !== true) return false;
    if (category === 'analytics' && dnt) return false;
    if (['marketing', 'ad_user_data', 'ad_personalization'].indexOf(category) !== -1 && (dnt || gpc)) return false;
    return true;
  }
  function getState(category) {
    if (category === 'necessary') return 'granted';
    if (categories.indexOf(category) === -1) return 'unknown';
    if (conflict || (category === 'analytics' && dnt) || (['marketing','ad_user_data','ad_personalization'].indexOf(category) !== -1 && (dnt || gpc))) return 'denied';
    return valid(receipt) ? (allowed(category) ? 'granted' : 'denied') : 'unknown';
  }
  function stateSnapshot() { var result = {necessary:'granted'}; categories.forEach(function (key) { result[key] = getState(key); }); return result; }
  function googleState() {
    function state(key) { return allowed(key) ? 'granted' : 'denied'; }
    return {analytics_storage: state('analytics'), ad_storage: state('marketing'),
      ad_user_data: state('ad_user_data'), ad_personalization: state('ad_personalization'),
      functionality_storage: state('preferences'), personalization_storage: state('preferences'), security_storage: 'granted'};
  }
  function snapshot() { return valid(receipt) && receipt.withdrawn !== true ? Object.assign({}, receipt) : null; }
  function apply() {
    integrations.forEach(function (item) {
      var enable = allowed(item.category);
      if (enable === item.active) return;
      item.active = enable;
      try { (enable ? item.start : item.stop)(); } catch (ignored) { /* Keep remaining privacy callbacks running. */ }
    });
  }
  function loadContainer() {
    if (settings.googleOwner === 'disabled' || conflict || !settings.gtm || containerLoaded || ((settings.mode !== 'advanced' || dnt || gpc) && !allowed('analytics') && !allowed('marketing'))) return;
    containerLoaded = true;
    w.dataLayer.push({'gtm.start': Date.now(), event: 'gtm.js'});
    var tag = d.createElement('script');
    tag.async = true;
    tag.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(settings.gtm);
    d.head.appendChild(tag);
  }
  function publish() {
    var state = googleState();
    // Native GTM callbacks run synchronously, before any measurement/event dispatch.
    googleListeners.slice().forEach(function (callback) { try { callback(Object.assign({}, state)); } catch (ignored) {} });
    if (!settings.gtm && settings.googleOwner !== 'disabled') w.gtag('consent', 'update', state);
    w.dataLayer.push({event: 'joobox_consent_update', joobox_consent: Object.assign({}, state), joobox_consent_mode: settings.mode});
    // Establish the GTM container queue before consumers publish their first events.
    loadContainer();
    apply();
    subscribers.slice().forEach(function (item) { try { item.callback(stateSnapshot(), {source:'joobox', shop:settings.shop, conflict:conflict}); } catch (ignored) {} });
    w.dispatchEvent(new CustomEvent('joobox:consent', {detail: snapshot()}));
  }
  function cleanup(previous) {
    var revokedAnalytics = previous.analytics_storage === 'granted' && !allowed('analytics');
    var revokedMarketing = previous.ad_storage === 'granted' && !allowed('marketing');
    if (!revokedAnalytics && !revokedMarketing) return;
    var paths = ['/', settings.path], current = w.location.pathname || '/';
    current.split('/').slice(1).forEach(function (_, index, parts) { paths.push('/' + parts.slice(0, index + 1).join('/')); paths.push(paths[paths.length - 1] + '/'); });
    var domains = [''], hostname = w.location.hostname || '';
    var parts = hostname.split('.');
    for (var i = 0; i < parts.length - 1; i++) domains.push(parts.slice(i).join('.'));
    try {
      d.cookie.split(';').forEach(function (item) {
        var key = item.trim().split('=')[0];
        if (!((revokedAnalytics && /^(_ga(?:_|$)|_gid$|_gat(?:_|$)|hg_ocm_id$)/.test(key)) || (revokedMarketing && /^(_gcl_|_fbp$|_fbc$)/.test(key)))) return;
        paths.forEach(function (path) { domains.forEach(function (domain) {
          d.cookie = key + '=; Max-Age=0; Path=' + path + (domain ? '; Domain=' + domain : '') + '; SameSite=Lax' + (w.location.protocol === 'https:' ? '; Secure' : '');
        }); });
      });
    } catch (ignored) { /* HttpOnly and third-party storage require vendor/server handling. */ }
  }
  function changed(previous, canReload) {
    var next = googleState();
    var reducing = Object.keys(previous).some(function (key) { return previous[key] === 'granted' && next[key] === 'denied'; });
    publish();
    cleanup(previous);
    // Never reload into a stale granted cookie when preference writes are blocked.
    if (reducing && canReload !== false) w.location.reload();
  }
  function choose(values, withdrawn, action) {
    var previous = googleState();
    receipt = {schema: settings.schema, revision: settings.revision, shop: settings.shop, time: Date.now()};
    categories.forEach(function (key) { receipt[key] = !withdrawn && !!values && values[key] === true; });
    if (withdrawn === true) receipt.withdrawn = true;
    try {
      d.cookie = name + '=' + encodeURIComponent(JSON.stringify(receipt)) + '; Path=' + settings.path + '; Max-Age=' + (lifetime / 1000) + '; SameSite=Lax' + (w.location.protocol === 'https:' ? '; Secure' : '');
    } catch (ignored) { /* In-memory choice only if persistence fails. */ }
    var stored = JSON.stringify(readCookie()) === JSON.stringify(receipt);
    volatileChoice = !stored;
    persistence = stored ? 'cookie' : 'memory';
    try {
      if (stored) w.sessionStorage.removeItem(sessionKey);
      else {
        w.sessionStorage.setItem(sessionKey, JSON.stringify(receipt));
        if (w.sessionStorage.getItem(sessionKey) === JSON.stringify(receipt)) persistence = 'tab';
      }
    } catch (ignored) {}
    w.dispatchEvent(new CustomEvent('joobox:decision', {detail:{receipt:Object.assign({},receipt),action:withdrawn===true?'withdraw':(['accept','reject','save'].indexOf(action)!==-1?action:'change')}}));
    // Explicit choices update participating integrations in place; do not interrupt regrant.
    changed(previous, false);
  }
  function refresh() {
    var next = read();
    if (JSON.stringify(next) === JSON.stringify(receipt)) return;
    var previous = googleState();
    // Use raw flags for expiry: allowed() already rejects an expired record.
    if (receipt && !valid(receipt)) {
      if (receipt.preferences) { previous.functionality_storage = 'granted'; previous.personalization_storage = 'granted'; }
      if (receipt.analytics && !dnt) previous.analytics_storage = 'granted';
      if (receipt.marketing && !dnt && !gpc) previous.ad_storage = 'granted';
      if (receipt.ad_user_data && !dnt && !gpc) previous.ad_user_data = 'granted';
      if (receipt.ad_personalization && !dnt && !gpc) previous.ad_personalization = 'granted';
    }
    receipt = next;
    changed(previous);
  }
  // Queue denied defaults before restoring consent, loading containers or emitting readiness.
  if (!settings.gtm && settings.googleOwner !== 'disabled') {
    var defaults = googleState();
    defaults.wait_for_update = settings.wait;
    w.gtag('consent', 'default', defaults);
    w.gtag('set', 'ads_data_redaction', settings.adsDataRedaction);
    w.gtag('set', 'url_passthrough', settings.urlPassthrough);
  }
  receipt = read();
  var publicApi = Object.freeze({
    version: '2.0', protocolVersion:'2.1', source:Object.freeze({id:'joobox',shop:settings.shop}), getState:getState, settings: settings, allowed: allowed, receipt: snapshot, googleState: googleState,
    subscribe: function (callback, options) {
      if (typeof callback !== 'function') throw new TypeError('A consent callback is required.');
      options = options || {};
      var existing = subscribers.find(function (item) { return (options.id && item.id === options.id) || item.callback === callback; });
      if (existing) return existing.remove;
      var item = {id:options.id,callback:callback};
      item.remove = function () { subscribers = subscribers.filter(function (other) { return other !== item; }); };
      subscribers.push(item);
      if (options.immediate !== false) callback(stateSnapshot(), {source:'joobox',shop:settings.shop,conflict:conflict});
      return item.remove;
    },
    reportConflict: function () { if (!conflict) { var previous = googleState(); conflict = true; changed(previous); } },
    choose: choose, withdraw: function () { choose({}, true); },
    open: function () { w.dispatchEvent(new CustomEvent('joobox:open')); },
    onGoogleConsent: function (callback) {
      if (typeof callback !== 'function') throw new TypeError('A consent callback is required.');
      if (googleListeners.indexOf(callback) === -1) { googleListeners.push(callback); callback(googleState()); }
      return function () { googleListeners = googleListeners.filter(function (fn) { return fn !== callback; }); };
    },
    register: function (category, start, stop) {
      if (categories.indexOf(category) === -1 || typeof start !== 'function' || typeof stop !== 'function') throw new TypeError('A known category and start/cleanup callbacks are required.');
      var existing = integrations.find(function (item) { return item.category === category && item.start === start && item.stop === stop; });
      if (existing) return existing.remove;
      var item = {category:category,start:start,stop:stop,active:false};
      item.remove = function () { integrations = integrations.filter(function (other) { return other !== item; }); if (item.active) { item.active = false; item.stop(); } };
      integrations.push(item); apply(); return item.remove;
    },
    diagnostics: function () { return {version: '2.0', mode: settings.mode, conflict:conflict, source:'joobox', protocolVersion:'2.1', states:stateSnapshot(), transport: settings.gtm ? 'gtm' : 'gtag', signals: googleState(), privacy: {dnt: dnt, gpc: gpc}, validReceipt: valid(receipt) && receipt.withdrawn !== true, withdrawn: valid(receipt) && receipt.withdrawn === true, persistence: persistence, containerLoaded: containerLoaded}; }
  });
  Object.defineProperty(w,'JooboxConsent',{value:publicApi,writable:false,configurable:false});
  publish();
  w.addEventListener('focus', refresh);
  w.setInterval(refresh, 1000);
  w.addEventListener('pageshow', function (event) { if (event.persisted) w.location.reload(); });
  w.dispatchEvent(new CustomEvent('joobox:consent-ready'));
})(window, document);
