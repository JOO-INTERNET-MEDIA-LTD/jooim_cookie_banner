/* Accessible local tabs; forms remain usable when JavaScript is unavailable. */
(function (d) {
  'use strict';
  var root = d.querySelector('[data-joo-tabs]');
  if (!root || root.dataset.tabsBound) return;
  root.dataset.tabsBound = '1';
  var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
  function activate(tab, focus) {
    tabs.forEach(function (item) {
      var selected = item === tab;
      item.setAttribute('aria-selected', String(selected)); item.tabIndex = selected ? 0 : -1;
      d.getElementById(item.getAttribute('aria-controls')).hidden = !selected;
    });
    if (focus) tab.focus();
  }
  tabs.forEach(function (tab, index) {
    tab.addEventListener('click', function () { activate(tab, false); });
    tab.addEventListener('keydown', function (event) {
      var target = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : event.key === 'ArrowRight' ? (index + 1) % tabs.length : event.key === 'ArrowLeft' ? (index + tabs.length - 1) % tabs.length : -1;
      if (target >= 0) { event.preventDefault(); activate(tabs[target], true); }
    });
  });
  var picker = root.querySelector('[name="joo_language_picker"]');
  function language() { root.querySelectorAll('[data-joo-language]').forEach(function (form) { form.hidden = form.dataset.jooLanguage !== picker.value; }); }
  if(picker){root.querySelector('[data-joo-language-picker]').hidden = false;picker.addEventListener('change', language);language();}
  var selected = tabs.find(function(tab){return tab.id === 'joo-tab-' + root.dataset.initialTab;});
  activate(selected || tabs[0], false);
})(document);
