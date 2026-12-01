/* Shared site behaviour (every public page): mobile menu + promo popup.
   Markup: inc/partials/nav.php (header) and inc/partials/site-footer.php (promo popup).
   Page-specific behaviour lives in each page, or in /assets/home2.js for the home page. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- mobile menu ---------- */
  var burger = $('#burger'), menu = $('#mobileMenu'), top = $('#top');
  if (burger && menu && top) {
    var setMenu = function (open) {
      menu.hidden = !open;
      burger.setAttribute('aria-expanded', open);
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      top.classList.toggle('menu-open', open);
    };
    burger.addEventListener('click', function () { setMenu(menu.hidden); });
    $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    addEventListener('resize', function () { if (innerWidth > 1060 && !menu.hidden) setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { setMenu(false); burger.focus(); } });
  }

  /* ---------- promo popup: shown once per visitor, reopened from the announcement bar ---------- */
  var overlay = $('#ckPromoOverlay');
  if (!overlay) return;
  var SEEN_KEY = 'ck_promo_popup_seen_v1';
  var form = $('#ckPromoForm'), phone = $('#ckPromoPhone'), submit = $('#ckPromoSubmit'),
      note = $('#ckPromoNote'), lastFocus = null;

  var open = function () {
    lastFocus = document.activeElement;
    if (note && !(submit && submit.disabled)) { note.className = 'fnote'; note.textContent = ''; }
    overlay.classList.add('active');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.classList.add('promo-lock');
    setTimeout(function () { var x = $('#ckPromoClose'); if (x) x.focus(); }, 50);
  };
  var close = function () {
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('promo-lock');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  };
  var seen = function () { try { return localStorage.getItem(SEEN_KEY) === '1'; } catch (e) { return false; } };
  var markSeen = function () { try { localStorage.setItem(SEEN_KEY, '1'); } catch (e) {} };

  /* a page can switch the automatic opening off (e.g. the Diwali popup) with window.CK_PROMO_AUTOOPEN = false */
  if (window.CK_PROMO_AUTOOPEN !== false && !seen()) setTimeout(function () { open(); markSeen(); }, 1800);

  $('#ckPromoClose').addEventListener('click', close);
  overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && overlay.classList.contains('active')) close(); });
  $$('[data-open-promo]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); open(); }); });

  if (form) {
    var label = $('span', submit), resetLabel = 'Claim My 10% Off';
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      note.className = 'fnote';
      note.textContent = '';
      var pErr = window.CKV ? CKV.phone(phone.value) : (phone.checkValidity() ? '' : 'Please enter a valid phone number.');
      if (pErr) {
        note.textContent = pErr;
        note.classList.add('err');
        phone.focus();
        return;
      }
      submit.disabled = true;
      label.textContent = 'Sending…';
      fetch('/submit', { method: 'POST', headers: { 'Accept': 'application/json' }, body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          note.textContent = d.message || (d.ok ? 'Thanks!' : 'Something went wrong.');
          note.classList.add(d.ok ? 'ok' : 'err');
          if (d.ok) { form.reset(); setTimeout(close, 2200); }
          else { submit.disabled = false; label.textContent = resetLabel; }
        })
        .catch(function () {
          note.textContent = 'Network error, please try again.';
          note.classList.add('err');
          submit.disabled = false;
          label.textContent = resetLabel;
        });
    });
  }
})();
