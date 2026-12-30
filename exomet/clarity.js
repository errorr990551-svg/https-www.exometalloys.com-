// Microsoft Clarity shows how visitors use the website: pages, clicks and scrolling.
// Visitors from Europe are asked first. The recording of a page stops when the form is sent.
(function () {
  var PROJECT = '1015bokanxf';
  var KEY = 'exClarity'; // the visitor's answer: yes or no
  if (location.hostname !== 'www.exometalloys.com') return; // not on test copies

  var over = false; // true once the form is sent: this page may no longer be recorded
  var early = []; // what happened before Clarity was started

  function answer() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }

  function start(allowed) {
    if (over) return;
    if (!window.clarity) {
      var c = window.clarity = function () { (c.q = c.q || []).push(arguments); };
      document.querySelectorAll('[data-contact], .exq-box').forEach(function (el) { el.setAttribute('data-clarity-mask', 'true'); });
      var script = document.createElement('script');
      script.async = true;
      script.src = 'https://www.clarity.ms/tag/' + PROJECT;
      document.head.appendChild(script);
    }
    if (allowed) window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'granted' });
    early.splice(0).forEach(function (name) { window.clarity('event', name); });
  }

  function ask() {
    if (document.querySelector('.ex-ask')) return;
    var box = document.createElement('div');
    box.className = 'ex-ask';
    box.setAttribute('role', 'region');
    box.setAttribute('aria-label', 'Your privacy');
    box.innerHTML = '<p>May we use Microsoft Clarity cookies to see how visitors use this website? What you type is never recorded. <a href="/privacy-policy">Privacy Policy</a></p><button type="button" value="yes">Allow</button><button type="button" value="no">No thanks</button>';
    box.addEventListener('click', function (e) {
      if (!e.target.value) return;
      try { localStorage.setItem(KEY, e.target.value); } catch (err) {}
      box.remove();
      if (e.target.value === 'yes') start(true);
      else if (window.clarity) {
        window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'denied' }); // removes its cookies
        location.reload();
      }
    });
    document.body.appendChild(box);
  }

  var zone = '';
  try { zone = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) {}
  var europe = !zone || /^(Europe|Arctic)\/|^Atlantic\/(Azores|Canary|Faroe|Madeira|Reykjavik)$|^Asia\/(Famagusta|Nicosia)$|^Africa\/Ceuta$/.test(zone);

  addEventListener('load', function () {
    var said = answer();
    if (said === 'yes') start(true);
    else if (said !== 'no') { if (europe) ask(); else start(false); }
  });

  var names = { opened: 'Quote form opened', auto: 'Quote form opened by itself', sent: 'Quote form sent' };
  var popup = document.getElementById('exQuotePopup');
  if (popup && popup.open) early.push(location.hash ? names.opened : names.auto);
  document.addEventListener('exquote', function (e) {
    // From here on the WhatsApp link holds the buyer's name and request, so nothing more may be recorded
    if (e.detail === 'contact') over = true;
    if (!window.clarity) { if (names[e.detail]) early.push(names[e.detail]); return; }
    if (names[e.detail]) window.clarity('event', names[e.detail]);
    if (over) window.clarity('stop');
  });

  // The button on the privacy page
  document.querySelectorAll('.js-clarity-choice').forEach(function (b) { b.addEventListener('click', ask); });
})();
