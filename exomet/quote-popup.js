(function () {
  var popup = document.getElementById('exQuotePopup');
  if (!popup || !popup.showModal) return;
  var form = document.getElementById('exQuoteForm');
  var status = popup.querySelector('.ex-popup-status');
  var submit = popup.querySelector('.ex-popup-submit');
  var KEY = 'exQuotePopupUntil';
  var AUTO_DELAY = 25000; // open by itself after 25 seconds
  var DAY = 86400000;

  function snooze(days) {
    try { localStorage.setItem(KEY, String(Date.now() + days * DAY)); } catch (e) {}
  }
  function snoozed() {
    try { return Number(localStorage.getItem(KEY) || 0) > Date.now(); } catch (e) { return true; }
  }
  function guessGrade() {
    var m = document.title.match(/^(Monel|Inconel|Incoloy|Hastelloy|Stellite|Nimonic)\s+(?:Alloy\s+)?([A-Z]*-?[A-Z0-9]*\d[A-Z0-9-]*|[A-Z]{1,2}\b)/i);
    return m ? m[1] + ' ' + m[2] : '';
  }
  function open() {
    if (popup.open) return;
    if (!form.elements.grade.value) form.elements.grade.value = guessGrade();
    popup.showModal();
    snooze(7); // do not open by itself again for a week
  }
  window.exOpenQuote = open;

  popup.querySelector('.ex-popup-close').addEventListener('click', function () { popup.close(); });
  popup.addEventListener('click', function (e) { if (e.target === popup) popup.close(); });

  // Every quote or contact button opens the popup
  document.addEventListener('click', function (e) {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    var b = e.target.closest('.js-open-quote, .ex-btn-quote, .click-event');
    if (!b || b.id === 'floatbutton') return;
    e.preventDefault();
    e.stopPropagation();
    open();
  }, true);

  if (location.hash === '#quote-section') open();

  if (popup.dataset.auto === '1' && !snoozed()) {
    setTimeout(function auto() {
      var a = document.activeElement;
      if (document.hidden || (a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName))) { setTimeout(auto, 10000); return; }
      if (!snoozed()) open();
    }, AUTO_DELAY);
  }

  function say(text, ok) {
    status.textContent = text;
    status.className = 'ex-popup-status ' + (ok ? 'is-ok' : 'is-error');
  }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.reportValidity()) return;
    var data = new FormData(form);
    data.append('page_url', location.href);
    submit.disabled = true;
    submit.textContent = 'Sending...';
    say('', true);
    fetch('/submit-quote.php', { method: 'POST', body: data })
      .then(function (r) { return r.json(); })
      .then(function (r) {
        say(r.ok ? r.message : (r.error || 'Something went wrong. Please try again.'), r.ok);
        if (r.ok) { form.reset(); snooze(90); }
      })
      .catch(function () { say('Could not send. Please email info@exometalloys.com.', false); })
      .then(function () { submit.disabled = false; submit.textContent = 'Send Request'; });
  });
})();
