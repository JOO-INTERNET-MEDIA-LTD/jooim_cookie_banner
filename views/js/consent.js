/* Joobox accessible consent controls; the head engine owns consent and Google transport. */
(function (w, d) {
  'use strict';
  var root = d.getElementById('joo-consent'), api = w.JooboxConsent;
  if (!root || !api || root.dataset.bound) return;
  root.dataset.bound = '1';
  if (api.source && api.source.id !== 'joobox') {
    d.getElementById('joo-banner').hidden = true;
    d.getElementById('joo-dialog').hidden = true;
    root.addEventListener('click',function(event){var b=event.target.closest('[data-joo]');if(!b)return;if(b.dataset.joo==='open')api.open();if(b.dataset.joo==='withdraw'){api.withdraw();api.open();}});
    return;
  }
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
    if (action === 'withdraw') { close(); api.withdraw(); sync(); return; }
    var values = {};
    root.querySelectorAll('[data-category]').forEach(function (input) {
      values[input.dataset.category] = action === 'accept' || (action === 'save' && input.checked);
    });
    close();
    api.choose(values, false, action);
  });
  w.addEventListener('joobox:open', open);
  w.addEventListener('joobox:consent', sync);
  sync();
})(window, document);
