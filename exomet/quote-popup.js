(function () {
  var DAY = 86400000;
  var AUTO_DELAY = 25000; // the popup opens by itself after 25 seconds
  var popup = document.getElementById('exQuotePopup');
  var canOpen = popup && popup.showModal;

  /* ---------- Contact lock: phone, WhatsApp and email appear only after the form is sent ---------- */
  var contact = null; // for example {landline: ['tel:...', '022 ...']}, sent by submit-quote.php

  function store(key, value) { try { localStorage.setItem(key, value); } catch (e) {} }
  function stored(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }

  function showContact(chatText) {
    document.querySelectorAll('[data-contact]').forEach(function (a) {
      var c = contact[a.getAttribute('data-contact')];
      var extra = a.closest('[data-extra]');
      if (extra) extra.hidden = !c;
      if (!c) { if (!extra) a.hidden = true; return; }
      a.href = c[0];
      if (a.getAttribute('data-contact') === 'whatsapp') {
        a.target = '_blank';
        a.rel = 'noopener';
        if (chatText && a.hasAttribute('data-chat')) a.href += '?text=' + encodeURIComponent(chatText);
      }
      var text = a.querySelector('[data-text]');
      if (text) text.textContent = text.getAttribute('data-text').replace('{}', c[1]);
    });
  }

  try {
    var saved = JSON.parse(stored('exContact') || 'null');
    if (saved && saved.until > Date.now()) { contact = saved.contact; showContact(); }
  } catch (e) {}

  /* ---------- What the page is about, for example /inconel-625-wires. It is added to the inquiry ---------- */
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
    'pipes': 'Pipes & Tubes'
  };
  var page = (function () {
    var name = location.pathname.replace(/^\/|\/$/g, '').toLowerCase();
    var product = '';
    Object.keys(PRODUCTS).some(function (ends) {
      var m = name.match(new RegExp('^(?:(.+)-)?(?:' + ends + ')$'));
      if (m) { name = m[1] || ''; product = PRODUCTS[ends]; }
      return m;
    });
    var g = name.match(/^(monel|inconel|incoloy|hastelloy|stellite)-(.+)$/);
    return { grade: g ? g[1].charAt(0).toUpperCase() + g[1].slice(1) + ' ' + g[2].toUpperCase() : '', product: product };
  })();

  /* ---------- The form, in the popup and on the contact page ---------- */
  document.querySelectorAll('.exq-box').forEach(function (box) {
    var form = box.querySelector('.exq-form');
    var done = box.querySelector('.exq-done');
    var error = box.querySelector('.exq-error');
    var submit = box.querySelector('.exq-submit');
    var fields = form.elements;
    var hint = fields.message.placeholder;

    function check() {
      var digits = fields.phone.value.replace(/\D/g, '').length;
      fields.phone.setCustomValidity(!fields.phone.value || (digits >= 7 && digits <= 15) ? '' : 'Please enter a full phone number with country code, for example +91 98765 43210.');
      fields.email.setCustomValidity(!fields.email.value || /^[^\s@]+@[^\s@]+\.[^\s@.]{2,}$/.test(fields.email.value.trim()) ? '' : 'Please enter a full email address, for example name@company.com.');
    }
    form.addEventListener('input', check);

    box.start = function () {
      form.hidden = false;
      done.hidden = true;
      error.textContent = '';
      var about = (page.grade + ' ' + page.product).trim();
      fields.message.placeholder = about ? about + ': size, quantity and delivery country' : hint;
    };

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (submit.disabled) return;
      var data = new FormData(form);
      data.append('grade', page.grade);
      data.append('product', page.product);
      data.append('page_url', location.href);
      submit.disabled = true;
      submit.textContent = 'Sending...';
      error.textContent = '';
      fetch('/submit-quote.php', { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (r) {
          if (window.clarity) {
            if (r.ok) window.clarity('event', 'Quote form sent');
            // From here on the WhatsApp link holds the buyer's name and request, so nothing more is recorded on this page
            if (r.contact) window.clarity('stop');
          }
          if (r.contact) {
            contact = r.contact;
            store('exContact', JSON.stringify({ until: Date.now() + 90 * DAY, contact: contact }));
            showContact('Hello EXOMET ALLOYS, I am ' + fields.name.value.trim() + ' from ' + fields.company.value.trim() + '.\n' + fields.message.value.trim().slice(0, 1200));
          }
          if (!r.ok && !r.contact) { error.textContent = r.error || 'Something went wrong. Please try again.'; return; }
          done.querySelector('h3').textContent = r.ok ? 'Request sent' : 'Please contact us directly';
          done.querySelector('p').textContent = r.message || r.error;
          form.hidden = true;
          done.hidden = false;
          done.querySelector('h3').focus();
          if (r.ok) form.reset();
        })
        .catch(function () { error.textContent = 'Could not send. Please check your internet connection and try again.'; })
        .then(function () { submit.disabled = false; submit.textContent = 'Send Request'; });
    });
  });

  /* ---------- The popup ---------- */
  if (!canOpen) return; // very old browsers: the buttons lead to the contact page
  var title = document.getElementById('exQuoteTitle');
  var lead = document.getElementById('exQuoteLead');
  var box = popup.querySelector('.exq-box');
  var texts = {
    quote: [title.textContent, lead.textContent],
    whatsapp: ['Chat on WhatsApp', 'Please fill in this short form first. The WhatsApp button appears right after you send it.'],
    phone: ['See Our Phone Number', 'Please fill in this short form first. Our number appears right after you send it.'],
    email: ['See Our Email Address', 'Please fill in this short form first. Our email address appears right after you send it.']
  };

  function open(reason, byVisitor) {
    if (popup.open) return;
    var t = texts[reason] || texts.quote;
    title.textContent = t[0];
    lead.textContent = t[1];
    box.start();
    popup.showModal();
    if (window.clarity) window.clarity('event', byVisitor ? 'Quote form opened' : 'Quote form opened by itself');
    // Start typing at once on a computer. On a phone this would push the keyboard over the form.
    (byVisitor && matchMedia('(hover: hover)').matches ? box.querySelector('[name=name]') : title).focus();
    store('exQuotePopupUntil', String(Date.now() + DAY)); // do not open by itself again for a day
  }
  window.exOpenQuote = function () { open('quote', true); };

  // AI assistants in the browser (WebMCP) can fill in the form. Only the visitor can send it.
  try {
    if (navigator.modelContext && navigator.modelContext.registerTool) navigator.modelContext.registerTool({
      name: 'request_quote',
      description: 'Opens the quote form of EXOMET ALLOYS and fills it in for a price on nickel alloy pipe, fittings, bar, sheet, wire or forgings. The visitor checks the form and sends it.',
      inputSchema: {
        type: 'object',
        properties: {
          message: { type: 'string', description: 'Alloy, product, size, quantity and delivery country' },
          name: { type: 'string', description: 'Name of the buyer' },
          email: { type: 'string', description: 'Email of the buyer' },
          company: { type: 'string', description: 'Company of the buyer' },
          phone: { type: 'string', description: 'Phone number with country code' }
        },
        required: ['message']
      },
      execute: function (input) {
        open('quote', true);
        var fields = popup.querySelector('.exq-form').elements;
        ['message', 'name', 'email', 'company', 'phone'].forEach(function (key) {
          if (input && typeof input[key] === 'string') fields[key].value = input[key].slice(0, fields[key].maxLength);
        });
        return Promise.resolve({ content: [{ type: 'text', text: 'The quote form is open and filled in. Nothing is sent yet: the visitor must check it and press Send Request.' }] });
      }
    });
  } catch (e) {}

  popup.querySelector('.exq-close').addEventListener('click', function () { popup.close(); });
  popup.addEventListener('mousedown', function (e) { if (e.target === popup) popup.close(); });

  // Every quote or contact button opens the popup. So do the phone, WhatsApp and email links while they are locked.
  document.addEventListener('click', function (e) {
    var link = e.target.closest('[data-contact]');
    if (link && contact) return;
    var b = link || e.target.closest('.js-open-quote, .ex-btn-quote');
    if (!b || e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    e.stopPropagation();
    var key = link ? link.getAttribute('data-contact') : 'quote';
    open(/^(phone2|landline)$/.test(key) ? 'phone' : key, true);
  }, true);

  if (location.hash === '#quote-section') open('quote', true);

  function snoozed() { return contact || Number(stored('exQuotePopupUntil') || 0) > Date.now(); }
  if (!snoozed()) {
    setTimeout(function auto() {
      var a = document.activeElement;
      if (document.hidden || (a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName))) { setTimeout(auto, 10000); return; }
      if (!snoozed()) open('quote', false);
    }, AUTO_DELAY);
  }
})();
