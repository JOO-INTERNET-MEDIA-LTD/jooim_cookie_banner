/* Joobox Cookie Banner — optional integrations must explicitly register. */
(function () {
  'use strict';
  var root = document.getElementById('joo-consent');
  if (!root || window.JooboxConsent) return;
  var categories = ['preferences', 'analytics', 'marketing'];
  var revision = Number(root.dataset.revision);
  var name = 'joo_consent_' + root.dataset.shop;
  var path = root.dataset.path || '/';
  var lifetime = 180 * 86400000;
  var banner = document.getElementById('joo-banner');
  var dialog = document.getElementById('joo-dialog');
  var integrations = [];
  var receipt = null;
  var returnFocus;

  function valid(value) {
    return value && value.revision === revision && value.shop === root.dataset.shop &&
      Number.isFinite(value.time) && value.time <= Date.now() && value.time > Date.now() - lifetime &&
      categories.every(function (key) { return typeof value[key] === 'boolean'; });
  }
  try {
    var entry = document.cookie.split('; ').find(function (item) { return item.indexOf(name + '=') === 0; });
    var stored = entry ? JSON.parse(decodeURIComponent(entry.substring(name.length + 1))) : null;
    if (valid(stored)) receipt = stored;
  } catch (ignored) { /* Malformed or unavailable storage means denied. */ }

  function refresh() {
    try {
      var entry = document.cookie.split('; ').find(function (item) { return item.indexOf(name + '=') === 0; });
      var value = entry ? JSON.parse(decodeURIComponent(entry.substring(name.length + 1))) : null;
      if (JSON.stringify(value) !== JSON.stringify(receipt)) {
        var previous = receipt;
        receipt = valid(value) ? value : null;
        apply();
        banner.hidden = !!receipt;
        window.dispatchEvent(new CustomEvent('joobox:consent', {detail: snapshot()}));
        if (previous && categories.some(function (key) { return previous[key] && !allowed(key); })) location.reload();
      }
    } catch (ignored) {
      if (receipt) { receipt = null; apply(); location.reload(); }
    }
  }
  window.addEventListener('focus', refresh);
  function snapshot() { return receipt ? Object.assign({}, receipt) : null; }
  function allowed(category) {
    return categories.indexOf(category) !== -1 && !!valid(receipt) && receipt[category] === true;
  }
  function apply() {
    integrations.forEach(function (item) {
      var enable = allowed(item.category);
      if (enable === item.active) return;
      item.active = enable;
      try { (enable ? item.start : item.stop)(); } catch (ignored) { /* One integration must not block the remaining cleanup. */ }
    });
  }
  function close() {
    if (dialog.open) dialog.close();
    if (returnFocus && returnFocus.isConnected) returnFocus.focus();
  }
  function open() {
    returnFocus = document.activeElement;
    root.querySelectorAll('[data-category]').forEach(function (input) { input.checked = allowed(input.dataset.category); });
    if (!dialog.open) dialog.showModal();
  }
  function choose(values) {
    var previous = receipt;
    receipt = {revision: revision, shop: root.dataset.shop, time: Date.now()};
    categories.forEach(function (key) { receipt[key] = values[key] === true; });
    var reducing = previous && categories.some(function (key) { return previous[key] && !receipt[key]; });
    var persistent = false;
    try {
      document.cookie = name + '=' + encodeURIComponent(JSON.stringify(receipt)) + '; Path=' + path + '; Max-Age=' + (lifetime / 1000) + '; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
      persistent = document.cookie.split('; ').some(function (item) { return item === name + '=' + encodeURIComponent(JSON.stringify(receipt)); });
    } catch (ignored) { /* With storage disabled, keep the choice in memory for this page. */ }
    banner.hidden = true;
    close();
    apply();
    window.dispatchEvent(new CustomEvent('joobox:consent', {detail: snapshot()}));
    if (reducing) {
      // Reload even when cookies are unavailable, removing running optional code.
      // Subsequent page defaults to denied if the preference could not persist.
      location.reload();
    }
    return persistent;
  }
  window.JooboxConsent = Object.freeze({
    allowed: allowed,
    open: open,
    withdraw: function () { return choose({}); },
    receipt: snapshot,
    register: function (category, start, stop) {
      if (categories.indexOf(category) === -1 || typeof start !== 'function' || typeof stop !== 'function') {
        throw new TypeError('A known category and start/cleanup callbacks are required.');
      }
      integrations.push({category: category, start: start, stop: stop, active: false});
      apply();
    }
  });
  root.addEventListener('click', function (event) {
    var button = event.target.closest('[data-joo]');
    if (!button || !root.contains(button)) return;
    var action = button.dataset.joo;
    if (action === 'open') return open();
    if (action === 'close') return close();
    var values = {};
    categories.forEach(function (key) {
      values[key] = action === 'accept' || (action === 'save' && root.querySelector('[data-category="' + key + '"]').checked);
    });
    choose(values);
  });
  banner.hidden = !!receipt;
  // Expired consent must stop running integrations even on long-lived tabs.
  window.setInterval(function () {
    refresh();
    if (receipt && !valid(receipt)) {
      var wasActive = categories.some(function (key) { return receipt[key]; });
      receipt = null;
      apply();
      banner.hidden = false;
      window.dispatchEvent(new CustomEvent('joobox:consent', {detail: null}));
      if (wasActive) location.reload();
    }
  }, 30000);
  window.addEventListener('pageshow', function (event) { if (event.persisted) location.reload(); });
  window.dispatchEvent(new CustomEvent('joobox:consent-ready'));
}());
