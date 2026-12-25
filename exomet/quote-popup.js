(function () {
  var popup = document.getElementById('exQuotePopup');
  if (!popup || !popup.showModal) return;
  var form = document.getElementById('exQuoteForm');
  var title = document.getElementById('exQuoteTitle');
  var error = popup.querySelector('.exq-error');
  var submit = form.querySelector('.exq-submit');
  var whatsapp = popup.querySelector('.exq-wa');
  var done = popup.querySelector('.exq-done');
  var fields = form.elements;
  var KEY = 'exQuotePopupUntil';
  var AUTO_DELAY = 25000; // open by itself after 25 seconds
  var DAY = 86400000;

  function snooze(days) {
    try { localStorage.setItem(KEY, String(Date.now() + days * DAY)); } catch (e) {}
  }
  function snoozed() {
    try { return Number(localStorage.getItem(KEY) || 0) > Date.now(); } catch (e) { return true; }
  }

  // Fill in the grade and product from the page address, for example /inconel-625-flange
  var PRODUCTS = {
    'seamless-pipe-tube': 'Seamless Pipe & Tube',
    'welded-pipe-tube': 'Welded Pipe & Tube',
    'thick-walled-pipe': 'Thick-Walled Pipe',
    'capillary-tube|coil-tube': 'Capillary & Coil Tube',
    'fittings|elbow|reducer|tee|pipe-cap|flange': 'Pipe Fittings & Flanges',
    'bars|round-bar-rod|flat-bar|square-bar|hexagon-bar': 'Bars & Rods',
    'sheets|sheet|plate|coil|strip': 'Sheets, Plates & Coils',
    'wires|wire|wire-rod|filler-metal|welding-electrode': 'Wires & Welding Consumables',
    'forgings': 'Forgings',
    'fasteners|valves|gaskets': 'Fasteners, Valves & Gaskets',
    'services': 'Cutting or Machining',
    'pipes': '' // covers several of the choices
  };
  function fillFromPage() {
    var name = location.pathname.replace(/^\/|\/$/g, '').toLowerCase();
    var product = '';
    Object.keys(PRODUCTS).some(function (ends) {
      var m = name.match(new RegExp('^(?:(.+)-)?(?:' + ends + ')$'));
      if (m) { name = m[1] || ''; product = PRODUCTS[ends]; }
      return m;
    });
    var g = name.match(/^(monel|inconel|incoloy|hastelloy|stellite)-(.+)$/);
    if (g && !fields.grade.value) fields.grade.value = g[1].charAt(0).toUpperCase() + g[1].slice(1) + ' ' + g[2].toUpperCase();
    if (!fields.product.value) fields.product.value = product;
  }

  function open(byVisitor) {
    if (popup.open) return;
    form.hidden = false;
    done.hidden = true;
    error.textContent = '';
    fillFromPage();
    popup.showModal();
    // Start typing at once on a computer. On a phone this would push the keyboard over the form.
    (byVisitor && matchMedia('(hover: hover)').matches ? fields.name : title).focus();
    snooze(1); // do not open by itself again for a day
  }
  window.exOpenQuote = function () { open(true); };

  function close() { popup.close(); }
  popup.querySelector('.exq-close').addEventListener('click', close);
  popup.querySelector('.exq-ok').addEventListener('click', close);
  popup.addEventListener('mousedown', function (e) { if (e.target === popup) close(); });

  // Every quote or contact button opens the popup
  document.addEventListener('click', function (e) {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    var b = e.target.closest('.js-open-quote, .ex-btn-quote, .click-event');
    if (!b || b.id === 'floatbutton') return;
    e.preventDefault();
    e.stopPropagation();
    open(true);
  }, true);

  if (location.hash === '#quote-section') open(true);

  if (!snoozed()) {
    setTimeout(function auto() {
      var a = document.activeElement;
      if (document.hidden || (a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName))) { setTimeout(auto, 10000); return; }
      if (!snoozed()) open(false);
    }, AUTO_DELAY);
  }

  // WhatsApp opens with whatever the visitor has already typed
  whatsapp.addEventListener('click', function () {
    var lines = ['Hello EXOMET ALLOYS, I would like a quote.'];
    [['Name', 'name'], ['Alloy grade', 'grade'], ['Product', 'product'], ['Details', 'message']].forEach(function (f) {
      var v = fields[f[1]].value.trim();
      if (v) lines.push(f[0] + ': ' + v);
    });
    whatsapp.href = 'https://wa.me/917666666522?text=' + encodeURIComponent(lines.join('\n').slice(0, 1500));
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.reportValidity()) return;
    var data = new FormData(form);
    data.append('page_url', location.href);
    submit.disabled = true;
    submit.textContent = 'Sending...';
    error.textContent = '';
    fetch('/submit-quote.php', { method: 'POST', body: data })
      .then(function (r) { return r.json(); })
      .then(function (r) {
        if (!r.ok) { error.textContent = r.error || 'Something went wrong. Please try again.'; return; }
        done.querySelector('p').textContent = r.message;
        form.hidden = true;
        done.hidden = false;
        done.querySelector('h3').focus();
        form.reset();
        snooze(90);
      })
      .catch(function () { error.textContent = 'Could not send. Please check your connection, or use WhatsApp below.'; })
      .then(function () { submit.disabled = false; submit.textContent = 'Send Request'; });
  });
})();
