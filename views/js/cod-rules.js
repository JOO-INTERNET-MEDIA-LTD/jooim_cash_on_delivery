(function () {
  'use strict';
  if (window.jooimCodRulesBound) return;
  window.jooimCodRulesBound = true;
  var triggers = new WeakMap();
  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-cod-delete]');
    if (trigger) {
      var root = trigger.closest('[data-cod-rules]');
      var dialog = root && root.querySelector('[data-cod-dialog]');
      if (!dialog || typeof dialog.showModal !== 'function') return;
      event.preventDefault();
      dialog.querySelector('[name="rule_id"]').value = trigger.getAttribute('data-cod-delete');
      dialog.querySelector('[data-cod-delete-label]').textContent = trigger.getAttribute('data-cod-label');
      triggers.set(dialog, trigger);
      if (!dialog.open) dialog.showModal();
      dialog.querySelector('[data-cod-cancel]').focus();
      return;
    }
    var cancel = event.target.closest('[data-cod-cancel]');
    if (cancel) {
      var modal = cancel.closest('[data-cod-dialog]');
      if (modal && modal.open) { event.preventDefault(); modal.close(); }
    }
  });
  document.addEventListener('close', function (event) {
    var dialog = event.target;
    if (!dialog.matches || !dialog.matches('[data-cod-dialog]')) return;
    var trigger = triggers.get(dialog);
    if (trigger && trigger.isConnected) trigger.focus();
  }, true);
}());
