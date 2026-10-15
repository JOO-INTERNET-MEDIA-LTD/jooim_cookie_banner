/* Joobox accessible consent controls; the head engine owns consent and Google transport. */
(function (w, d) {
  'use strict';
  var root = d.getElementById('joo-consent'), api = w.JooboxConsent;
  if (!root || !api || root.dataset.bound) return;
  root.dataset.bound = '1';
  var banner = d.getElementById('joo-banner'), dialog = d.getElementById('joo-dialog'), returnFocus;
  function sync() {
    root.querySelectorAll('[data-category]').forEach(function (input) { input.checked = api.allowed(input.dataset.category); });
    banner.hidden = !!api.receipt();
  }
  function close() {
    if (dialog.open) dialog.close();
    if (returnFocus && returnFocus.isConnected) returnFocus.focus();
  }
  function open() { returnFocus = d.activeElement; sync(); if (!dialog.open) dialog.showModal(); }
  root.addEventListener('click', function (event) {
    var button = event.target.closest('[data-joo]');
    if (!button || !root.contains(button)) return;
    var action = button.dataset.joo;
    if (action === 'open') return open();
    if (action === 'close') return close();
    if (['accept', 'reject', 'withdraw', 'save'].indexOf(action) === -1) return;
    var values = {};
    root.querySelectorAll('[data-category]').forEach(function (input) {
      values[input.dataset.category] = action === 'accept' || (action === 'save' && input.checked);
    });
    close();
    api.choose(values);
  });
  w.addEventListener('joobox:open', open);
  w.addEventListener('joobox:consent', sync);
  sync();
})(window, document);
