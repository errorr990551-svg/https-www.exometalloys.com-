// The menu on phones and tablets, and the submenus on touch screens
(function () {
  var toggle = document.getElementById('exMobileToggle');
  var nav = document.getElementById('exNavLinks');
  if (!toggle || !nav) return;
  var items = Array.prototype.filter.call(nav.children, function (li) { return li.querySelector('.ex-mega-menu'); });

  // Opens one submenu and closes the others
  function show(item) {
    items.forEach(function (li) {
      li.classList.toggle('open', li === item);
      li.querySelector('.ex-nav-more').setAttribute('aria-expanded', String(li === item));
    });
  }

  // The menu scrolls between the header and the buttons at the bottom of the screen
  function fit() {
    var bar = document.querySelector('.ex-bar');
    nav.style.setProperty('--ex-room', (innerHeight - toggle.closest('header').getBoundingClientRect().bottom - (bar ? bar.offsetHeight : 0)) + 'px');
  }

  function menu(open) {
    if (open) fit(); else show(null);
    nav.classList.toggle('open', open);
    toggle.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', String(open));
  }

  items.forEach(function (li) {
    var link = li.querySelector('.ex-nav-link');
    var more = document.createElement('button');
    more.type = 'button';
    more.className = 'ex-nav-more';
    more.setAttribute('aria-expanded', 'false');
    more.setAttribute('aria-label', 'Show ' + link.firstChild.textContent.trim());
    more.addEventListener('click', function () { show(li.classList.contains('open') ? null : li); });
    link.after(more);

    // Big tablets show the computer menu. There the first tap opens the submenu and the second tap opens the page.
    var blocked = false;
    link.addEventListener('pointerdown', function (e) {
      blocked = e.pointerType === 'touch' && !toggle.offsetWidth && getComputedStyle(li.querySelector('.ex-mega-menu')).visibility === 'hidden';
    });
    link.addEventListener('click', function (e) {
      if (!blocked) return;
      blocked = false;
      e.preventDefault();
      show(li);
    });
  });

  toggle.addEventListener('click', function () { menu(!nav.classList.contains('open')); });
  document.addEventListener('click', function (e) {
    if (e.target.closest('.ex-site-header')) return;
    if (nav.classList.contains('open')) menu(false); else show(null);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); toggle.focus(); }
  });
  addEventListener('resize', function () { if (nav.classList.contains('open')) fit(); });
})();
