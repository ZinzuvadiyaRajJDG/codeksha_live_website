/* ==========================================================================
   Codeksha Christmas theme v2 — decorations, snowfall, interactive ornaments
   Runs only when <html> carries .ck-xmas (set by the boot snippet printed by
   inc/christmas/christmas.php while the theme is active and unexpired).
   - Decorations are aria-hidden; interactive ornaments/bells are real <button>s
     with labels, which only animate (no links, popups, audio or tracking).
   - One shared <canvas> for snow, one rAF loop, paused when the tab is hidden.
   - Tears everything down (listeners, loop, DOM) if the expiry passes while a
     tab is open. No libraries.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.documentElement;
  var C = window.CK_XMAS || {};
  if (!root.classList.contains('ck-xmas')) return;
  if (C.expires && Date.now() >= C.expires) { root.classList.remove('ck-xmas'); root.removeAttribute('data-christmas-theme'); return; }

  var BASE = C.base || '/assets/christmas/svg/';
  var VER = C.v ? '?v=' + C.v : '';
  var mm = window.matchMedia ? function (q) { return window.matchMedia(q); } : function () { return { matches: false, addEventListener: function () {} }; };
  var mqReduce = mm('(prefers-reduced-motion: reduce)');
  var SMALL = mm('(max-width: 760px)').matches;
  var DECOR = C.decor !== false;
  var INTERACTIVE = C.interactive !== false;
  var MOTION_ALLOWED = C.motion !== false;

  /* ---------- registry for teardown ---------- */
  var cleanups = [];
  var styled = [];   // nodes we gave position:relative
  function on(t, ev, fn, opt) { t.addEventListener(ev, fn, opt); cleanups.push(function () { t.removeEventListener(ev, fn, opt); }); }
  function stillMode() { return mqReduce.matches || root.classList.contains('ckx-still'); }

  /* ---------- helpers ---------- */
  function img(name, cls, eager) {
    var i = document.createElement('img');
    i.src = BASE + name + '.svg' + VER;
    i.alt = '';
    i.setAttribute('aria-hidden', 'true');
    i.decoding = 'async';
    if (!eager) i.loading = 'lazy';
    i.draggable = false;
    if (cls) i.className = cls;
    return i;
  }
  function el(tag, cls, kids) {
    var e = document.createElement(tag || 'span');
    e.className = cls || '';
    e.setAttribute('aria-hidden', 'true');
    (kids || []).forEach(function (k) { e.appendChild(k); });
    return e;
  }
  function deco(cls, kids) { return el('span', 'ckx ckx-abs ' + cls, kids); }
  function $(s, ctx) { return (ctx || document).querySelector(s); }
  function $$(s, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(s)); }
  function relative(node) {
    if (node && getComputedStyle(node).position === 'static') { node.style.position = 'relative'; styled.push(node); }
    return node;
  }
  function once(node, key) {
    if (!node || node.getAttribute('data-ckx-' + key)) return false;
    node.setAttribute('data-ckx-' + key, '1');
    return true;
  }
  function gifts(names, cls, eager) {
    return deco(cls, names.map(function (n) { return img('gift-' + n, 'ckx-gift ckx-drop', eager); }));
  }
  function rnd(a, b) { return a + Math.random() * (b - a); }

  /* ======================================================================
     INTERACTIVE ORNAMENTS
     Layers (so transforms never fight):
       button.ckx-orn            position only, focus ring, 44px+ hit area
         .ckx-o-idle             continuous pendulum (CSS animation)
           .ckx-o-hover          hover tilt + scale (CSS transition)
             .ckx-o-hit          click/tap reaction (CSS animation, class toggled)
               .ckx-o-string + .ckx-o-ball(img + gloss)
     ====================================================================== */
  var ORN_LABEL = {
    gold: 'Gold Christmas ornament', red: 'Red Christmas ornament', green: 'Green Christmas ornament',
    blue: 'Blue Christmas ornament', silver: 'Silver Christmas ornament', ice: 'Ice glass Christmas ornament'
  };
  var ORN_FX = { gold: 'gold', red: 'white', green: 'glow', blue: 'ice', silver: 'shine', ice: 'white' };
  var activeBursts = 0;

  function ornament(kind, size, len, cls) {
    var tag = INTERACTIVE ? 'button' : 'span';
    var b = document.createElement(tag);
    b.className = 'ckx-orn ckx-orn--' + kind + (cls ? ' ' + cls : '');
    if (INTERACTIVE) {
      b.type = 'button';
      b.setAttribute('aria-label', ORN_LABEL[kind] + ' (decoration): press to make it sparkle');
    } else b.setAttribute('aria-hidden', 'true');
    b.style.setProperty('--w', size + 'px');
    b.style.setProperty('--len', (len || 18) + 'px');
    b.style.setProperty('--sw', rnd(3.2, 5.8).toFixed(2) + 's');
    b.style.setProperty('--sd', '-' + rnd(0, 6).toFixed(2) + 's');
    b.style.setProperty('--amp', rnd(4, 7.5).toFixed(1) + 'deg');
    var ball = el('span', 'ckx-o-ball', [img('ornament-' + kind, '', true), el('span', 'ckx-o-gloss')]);
    var hit = el('span', 'ckx-o-hit', [el('span', 'ckx-o-string'), ball]);
    b.appendChild(el('span', 'ckx-o-idle', [el('span', 'ckx-o-hover', [hit])]));
    b.setAttribute('data-ckx-fx', ORN_FX[kind] || 'gold');
    return b;
  }

  /* realistic bell pair as inline SVG so the clappers can move on their own */
  var uid = 0;
  function bellSVG() {
    var u = 'ckb' + (++uid);
    function bell(x, rot, side) {
      return '<g class="ckx-bell ckx-bell-' + side + '" transform="translate(' + x + ' 40) rotate(' + rot + ')">' +
        '<g class="ckx-bell-body">' +
        '<path d="M-3 2 C-3 -4 3 -4 3 2" fill="none" stroke="url(#' + u + 'r)" stroke-width="3"/>' +
        '<path d="M-6 3 C-17 5 -21 19 -22 34 C-23 46 -27 52 -32 56 L32 56 C27 52 23 46 22 34 C21 19 17 5 6 3 Z" fill="url(#' + u + 'g)"/>' +
        '<path d="M-6 3 C-17 5 -21 19 -22 34 C-23 46 -27 52 -32 56 L32 56 C27 52 23 46 22 34 C21 19 17 5 6 3 Z" fill="url(#' + u + 'v)"/>' +
        '<path d="M-20.5 30 Q0 35 20.5 30" stroke="#6E4C0E" stroke-opacity=".55" stroke-width="1.6" fill="none"/>' +
        '<path d="M-20.5 32 Q0 37 20.5 32" stroke="#FFF1C2" stroke-opacity=".55" stroke-width="1" fill="none"/>' +
        '<path d="M-26 48 Q0 53 26 48" stroke="#6E4C0E" stroke-opacity=".5" stroke-width="1.4" fill="none"/>' +
        '<path d="M-12 10 C-17 22 -17 38 -22 50" stroke="#fff" stroke-opacity=".75" stroke-width="3.4" fill="none" stroke-linecap="round"/>' +
        '<path d="M12 12 C15 24 16 38 19 48" stroke="#FFE7A3" stroke-opacity=".35" stroke-width="2" fill="none" stroke-linecap="round"/>' +
        '<ellipse cx="0" cy="57" rx="33" ry="5.5" fill="url(#' + u + 'g)"/>' +
        '<ellipse cx="0" cy="58" rx="28" ry="3.6" fill="#3A2606"/>' +
        '<ellipse cx="0" cy="56.4" rx="33" ry="1.2" fill="#FFF3C9" opacity=".7"/>' +
        '</g>' +
        '<g class="ckx-clapper"><path d="M0 52 V63" stroke="#6E4C0E" stroke-width="2.4"/><circle cx="0" cy="66" r="5.6" fill="url(#' + u + 'c)"/><circle cx="-1.8" cy="64.2" r="1.6" fill="#fff" opacity=".8"/></g>' +
        '</g>';
    }
    return '<svg viewBox="-8 -2 136 124" width="100%" height="100%" aria-hidden="true" focusable="false">' +
      '<defs>' +
      '<linearGradient id="' + u + 'g" x1="0" x2="1"><stop offset="0" stop-color="#5A3D0A"/><stop offset=".14" stop-color="#A8781F"/><stop offset=".34" stop-color="#FFF0BC"/><stop offset=".52" stop-color="#E5B84B"/><stop offset=".78" stop-color="#B07F22"/><stop offset="1" stop-color="#4E340A"/></linearGradient>' +
      '<linearGradient id="' + u + 'v" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFF6D6" stop-opacity=".35"/><stop offset=".55" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#3A2606" stop-opacity=".35"/></linearGradient>' +
      '<radialGradient id="' + u + 'c" cx="35%" cy="30%"><stop offset="0" stop-color="#FFF3C4"/><stop offset=".6" stop-color="#C9952C"/><stop offset="1" stop-color="#5A3D0A"/></radialGradient>' +
      '<linearGradient id="' + u + 'r" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#E0414E"/><stop offset=".5" stop-color="#A51B2A"/><stop offset="1" stop-color="#6B0E18"/></linearGradient>' +
      '<linearGradient id="' + u + 'rv" x1="0" x2="1"><stop offset="0" stop-color="#7A0F1B"/><stop offset=".45" stop-color="#E0414E"/><stop offset=".6" stop-color="#C62838"/><stop offset="1" stop-color="#6B0E18"/></linearGradient>' +
      '</defs>' +
      '<rect x="57.5" y="0" width="5" height="34" rx="1.5" fill="url(#' + u + 'rv)"/>' +
      bell(42, 13, 'l') + bell(78, -13, 'r') +
      /* velvet bow with folds */
      '<g transform="translate(60 36)">' +
      '<path d="M-3 2 L-15 34 L-9 30 L-6 40 L0 6 Z" fill="#8E1622"/><path d="M3 2 L15 34 L9 30 L6 40 L0 6 Z" fill="#7A0F1B"/>' +
      '<path d="M0 0 C-10 -14 -30 -16 -30 -4 C-30 6 -16 8 0 0 Z" fill="url(#' + u + 'r)"/>' +
      '<path d="M0 0 C10 -14 30 -16 30 -4 C30 6 16 8 0 0 Z" fill="url(#' + u + 'r)"/>' +
      '<path d="M-4 -2 C-12 -9 -22 -10 -25 -5" stroke="#FF8A93" stroke-opacity=".7" stroke-width="1.6" fill="none" stroke-linecap="round"/>' +
      '<path d="M-8 1 C-14 0 -20 -1 -24 1" stroke="#5E0A13" stroke-opacity=".6" stroke-width="1.2" fill="none"/>' +
      '<path d="M8 1 C14 0 20 -1 24 1" stroke="#5E0A13" stroke-opacity=".6" stroke-width="1.2" fill="none"/>' +
      '<ellipse rx="6.5" ry="6" fill="#B01F2E"/><ellipse cx="-1.8" cy="-2" rx="2.4" ry="1.8" fill="#fff" opacity=".45"/>' +
      '</g></svg>';
  }
  function bells(cls) {
    var tag = INTERACTIVE ? 'button' : 'span';
    var b = document.createElement(tag);
    b.className = 'ckx-bells-btn ' + (cls || '');
    if (INTERACTIVE) { b.type = 'button'; b.setAttribute('aria-label', 'Golden Christmas bells (decoration): press to ring them'); }
    else b.setAttribute('aria-hidden', 'true');
    b.style.setProperty('--sw', rnd(3.6, 5.2).toFixed(2) + 's');
    b.style.setProperty('--sd', '-' + rnd(0, 5).toFixed(2) + 's');
    var hit = el('span', 'ckx-o-hit');
    hit.innerHTML = bellSVG();
    b.appendChild(el('span', 'ckx-o-idle', [el('span', 'ckx-o-hover', [hit])]));
    b.setAttribute('data-ckx-fx', 'bell');
    return b;
  }

  /* sparkle burst (capped so rapid clicks never pile up) */
  function burst(target, fx) {
    if (stillMode() || activeBursts >= 4) return;
    var ball = target.querySelector('.ckx-o-ball') || target.querySelector('svg') || target;
    var r = ball.getBoundingClientRect(), host = target.getBoundingClientRect();
    var box = el('span', 'ckx-burst ckx-burst--' + fx);
    box.style.left = (r.left - host.left + r.width / 2) + 'px';
    box.style.top = (r.top - host.top + r.height * 0.6) + 'px';
    var n = fx === 'ice' ? 8 : 10;
    for (var i = 0; i < n; i++) {
      var p = el('i', fx === 'ice' ? 'is-flake' : (i % 3 === 0 ? 'is-dot' : 'is-star'));
      var a = (Math.PI * 2 * i) / n + rnd(-0.25, 0.25);
      var d = rnd(26, 52);
      p.style.setProperty('--tx', (Math.cos(a) * d).toFixed(1) + 'px');
      p.style.setProperty('--ty', (Math.sin(a) * d).toFixed(1) + 'px');
      p.style.setProperty('--s', rnd(0.6, 1.15).toFixed(2));
      p.style.animationDelay = rnd(0, 0.08).toFixed(2) + 's';
      box.appendChild(p);
    }
    target.appendChild(box);
    activeBursts++;
    setTimeout(function () { box.remove(); activeBursts--; }, 950);
  }

  function interactions() {
    if (!INTERACTIVE) return;
    on(document, 'click', function (e) {
      var t = e.target.closest && e.target.closest('.ckx-orn, .ckx-bells-btn');
      if (!t) return;
      e.preventDefault();
      if (t.classList.contains('is-hit')) return;          // ignore rapid repeats
      var fx = t.getAttribute('data-ckx-fx');
      t.classList.add('is-hit');
      var sparkle = fx === 'bell' ? 'gold' : (fx === 'glow' || fx === 'shine' ? 'white' : fx);
      burst(t, sparkle);
      setTimeout(function () { t.classList.remove('is-hit'); }, fx === 'bell' ? 1700 : 1400);
    });
  }

  /* ======================================================================
     SNOWFALL — one shared canvas, three depth layers
     ====================================================================== */
  var snowState = null;
  function makeSprite(size, blur, glow) {
    var pad = Math.ceil(size * (glow ? 2.2 : 1.2) + blur * 2);
    var c = document.createElement('canvas');
    c.width = c.height = pad * 2;
    var g = c.getContext('2d');
    var grad = g.createRadialGradient(pad, pad, 0, pad, pad, size + blur * 1.5 + (glow ? size * 1.2 : 0));
    grad.addColorStop(0, 'rgba(255,255,255,1)');
    grad.addColorStop(glow ? 0.25 : 0.45, 'rgba(255,255,255,' + (glow ? 0.9 : 0.95) + ')');
    grad.addColorStop(glow ? 0.5 : 0.8, 'rgba(225,238,255,' + (glow ? 0.35 : 0.5) + ')');
    grad.addColorStop(1, 'rgba(210,230,255,0)');
    g.fillStyle = grad;
    g.beginPath(); g.arc(pad, pad, pad, 0, Math.PI * 2); g.fill();
    return { c: c, half: pad };
  }
  function snow() {
    if (C.snow === false || snowState) return;
    var cv = document.createElement('canvas');
    cv.className = 'ckx-snow-canvas';
    cv.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cv);
    var ctx = cv.getContext('2d');
    if (!ctx) { cv.remove(); return; }
    var total = (C.flakes || [130, 55])[SMALL ? 1 : 0];
    // layer definitions: share of flakes, size px, speed px/s, opacity, blur, sway
    var LAYERS = [
      { share: 0.55, size: [1, 3], speed: [16, 32], op: [0.25, 0.5], blur: 1.2, sway: [6, 14] },   // far
      { share: 0.35, size: [3, 6], speed: [34, 60], op: [0.5, 0.8], blur: 0.6, sway: [12, 26] },   // middle
      { share: 0.10, size: [6, 10], speed: [62, 92], op: [0.55, 0.85], blur: 1.6, sway: [18, 40] } // near
    ];
    var sprites = {};
    function sprite(sz, blur, glow) {
      var k = Math.round(sz) + ':' + blur + ':' + (glow ? 1 : 0);
      return sprites[k] || (sprites[k] = makeSprite(Math.round(sz) / 2 + 0.5, blur, glow));
    }
    var W = 0, H = 0, DPR = Math.min(window.devicePixelRatio || 1, 1.5);
    function resize() {
      W = window.innerWidth; H = window.innerHeight;
      cv.width = Math.round(W * DPR); cv.height = Math.round(H * DPR);
      ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
    }
    resize();
    var flakes = [];
    LAYERS.forEach(function (L, li) {
      var n = Math.round(total * L.share);
      for (var i = 0; i < n; i++) {
        var sz = rnd(L.size[0], L.size[1]);
        var glow = li > 0 && Math.random() < 0.12;
        flakes.push({
          x: Math.random() * W, y: Math.random() * H, sz: sz, li: li,
          v: rnd(L.speed[0], L.speed[1]), op: rnd(L.op[0], L.op[1]),
          sw: rnd(L.sway[0], L.sway[1]), ph: Math.random() * 6.28, fr: rnd(0.25, 0.9),
          wind: rnd(-6, 10), sp: sprite(sz, L.blur, glow)
        });
      }
    });
    var raf = 0, last = 0, running = false;
    function frame(t) {
      raf = window.requestAnimationFrame(frame);
      var dt = last ? Math.min((t - last) / 1000, 0.05) : 0.016;
      last = t;
      ctx.clearRect(0, 0, W, H);
      for (var i = 0; i < flakes.length; i++) {
        var f = flakes[i];
        f.y += f.v * dt;
        f.ph += f.fr * dt;
        f.x += (Math.sin(f.ph) * f.sw * 0.9 + f.wind) * dt;
        if (f.y - f.sz > H) { f.y = -12 - Math.random() * 40; f.x = Math.random() * W; }
        if (f.x < -20) f.x = W + 10; else if (f.x > W + 20) f.x = -10;
        ctx.globalAlpha = f.op;
        ctx.drawImage(f.sp.c, f.x - f.sp.half, f.y - f.sp.half);
      }
      ctx.globalAlpha = 1;
    }
    function start() { if (running || stillMode() || document.hidden) return; running = true; last = 0; cv.style.display = ''; raf = window.requestAnimationFrame(frame); }
    function stop() { running = false; window.cancelAnimationFrame(raf); }
    function staticFrame() { // reduced motion: a calm, motionless dusting
      stop(); ctx.clearRect(0, 0, W, H);
      for (var i = 0; i < flakes.length; i += 3) { var f = flakes[i]; ctx.globalAlpha = f.op * 0.7; ctx.drawImage(f.sp.c, f.x - f.sp.half, f.y - f.sp.half); }
      ctx.globalAlpha = 1;
    }
    var rt = 0;
    on(window, 'resize', function () { clearTimeout(rt); rt = setTimeout(function () { resize(); if (!running) staticFrame(); }, 150); }, { passive: true });
    on(document, 'visibilitychange', function () { if (document.hidden) stop(); else start(); });
    snowState = { start: start, stop: stop, still: staticFrame, canvas: cv };
    if (stillMode()) staticFrame(); else start();
  }

  /* ======================================================================
     MOTION TOGGLE (pause snowfall + decorative animation; remembered)
     ====================================================================== */
  function motionToggle() {
    if (!MOTION_ALLOWED || $('.ckx-motion')) return;
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'ckx-motion';
    function sync() {
      var still = root.classList.contains('ckx-still');
      b.setAttribute('aria-pressed', still ? 'true' : 'false');
      b.setAttribute('aria-label', still ? 'Play snowfall and Christmas animations' : 'Pause snowfall and Christmas animations');
      b.title = b.getAttribute('aria-label');
    }
    b.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">' +
      '<path d="M12 2v20M3.3 7l17.4 10M3.3 17L20.7 7"/><path d="M9.5 3.5L12 6l2.5-2.5M9.5 20.5L12 18l2.5 2.5"/></g>' +
      '<path class="ckx-motion-x" d="M4 20L20 4" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>';
    on(b, 'click', function () {
      var still = !root.classList.contains('ckx-still');
      root.classList.toggle('ckx-still', still);
      try { localStorage.setItem('ck_xmas_motion', still ? 'off' : 'on'); } catch (e) {}
      if (snowState) { if (still || mqReduce.matches) snowState.still(); else snowState.start(); }
      sync();
    });
    sync();
    document.body.appendChild(b);
  }
  if (mqReduce.addEventListener) {
    var mqFn = function () { if (!snowState) return; if (stillMode()) snowState.still(); else snowState.start(); };
    mqReduce.addEventListener('change', mqFn);
    cleanups.push(function () { mqReduce.removeEventListener('change', mqFn); });
  }

  /* ======================================================================
     DECORATIONS
     ====================================================================== */
  function announce() {
    var bar = $('.announce');
    if (!once(bar, 'ann')) return;
    var span = $('.wrap > span', bar);
    if (span) span.parentNode.insertBefore(img('bells', 'ckx ckx-ann-bell', true), span);
    if (!SMALL) {
      var l = deco('ckx-gutter l', [bells('ckx-gbells'), ornament('red', 44, 46, 'g1'), ornament('gold', 36, 20, 'g2')]);
      var r = deco('ckx-gutter r', [ornament('blue', 36, 20, 'g2'), ornament('silver', 44, 46, 'g1'), bells('ckx-gbells')]);
      bar.appendChild(l); bar.appendChild(r);
    }
  }

  /* garland on the sticky nav itself, so it stays with the header */
  function header() {
    $$('.top .nav').forEach(function (nav) {
      if (!once(nav, 'cap')) return;
      nav.appendChild(el('span', 'ckx ckx-cap ckx-cap--nav'));
      nav.appendChild(el('span', 'ckx ckx-nav-garland'));
    });
  }

  function homeHero() {
    var hero = $('section.hero');
    if (!once(hero, 'hero')) return;
    relative(hero);
    hero.appendChild(el('span', 'ckx ckx-hero-ground'));
    var vis = $('.hero-visual', hero);
    if (!vis) return;
    relative(vis);
    var santa = deco('ckx-hero-santa ckx-hover', [img('santa', 'ckx-drop', true)]);
    vis.appendChild(santa);
    vis.appendChild(gifts(['red', 'green', 'white'], 'ckx-hero-gifts', true));
    vis.appendChild(deco('ckx-hero-tree', [img('tree', 'ckx-drop', true)]));
    var panel = $('.hero-panel', vis);
    if (panel) {
      var host = el('span', 'ckx ckx-panel-orns');
      host.removeAttribute('aria-hidden');
      // kept clear of the panel's window dots (left) and the "Live class" chip (right)
      [['red', '21%', 60, 46], ['gold', '32%', 46, 12], ['ice', '43%', 52, 60]].forEach(function (o, i) {
        var b = ornament(o[0], SMALL ? Math.round(o[2] * 0.62) : o[2], SMALL ? Math.round(o[3] * 0.6) : o[3], i > 0 ? 'hide-sm' : '');
        b.style.left = o[1];
        host.appendChild(b);
      });
      panel.appendChild(host);
      vis.appendChild(deco('ckx-hero-star', [img('star', '', true)]));
    }
  }

  function innerHeroes() {
    $$('.page-hero, .course-detail-hero, .post-hero').forEach(function (h) {
      if (!once(h, 'ih')) return;
      relative(h);
      h.appendChild(deco('ckx-ih-ground'));
      h.appendChild(deco('ckx-ih-tree', [img('tree', 'ckx-drop', true)]));
      h.appendChild(deco('ckx-ih-right', [img('santa', 's ckx-drop', true), img('gift-green', 'g ckx-gift ckx-drop', true), img('gift-white', 'g ckx-gift ckx-drop', true)]));
      var host = el('span', 'ckx ckx-ih-orns');
      host.removeAttribute('aria-hidden');
      // left pair lives in the side gutter (wide screens only) so it never covers the breadcrumb/heading
      [['red', 'calc((100% - 1240px) / 4 - 14px)', 52, 34, 'is-gutter'], ['gold', 'calc((100% - 1240px) / 4 + 30px)', 40, 12, 'is-gutter'], ['blue', '89%', 46, 22, ''], ['green', '95%', 56, 44, 'hide-sm']].forEach(function (o) {
        var b = ornament(o[0], SMALL ? Math.round(o[2] * 0.7) : o[2], SMALL ? Math.round(o[3] * 0.6) : o[3], o[4].trim());
        b.style.left = o[1];
        host.appendChild(b);
      });
      h.appendChild(host);
    });
  }

  /* Outer decoration layer. A container that clips its content (overflow:hidden, rounded
     corners) keeps doing so; its decorations go in a sibling layer on the parent that tracks
     the container's box, so they can extend past the edge without being cut. */
  function outer(p) {
    if (p.__ckxOuter) return p.__ckxOuter;
    var parent = p.parentElement;
    if (getComputedStyle(p).overflow === 'visible' || !parent) return (p.__ckxOuter = p);
    relative(parent);
    var layer = el('span', 'ckx ckx-outer');
    layer.removeAttribute('aria-hidden');
    parent.insertBefore(layer, p.nextSibling);
    function place() {
      if (p.offsetParent !== parent) { layer.style.display = 'none'; return; }
      layer.style.display = '';
      layer.style.left = p.offsetLeft + 'px';
      layer.style.top = p.offsetTop + 'px';
      layer.style.width = p.offsetWidth + 'px';
      layer.style.height = p.offsetHeight + 'px';
    }
    place();
    if ('ResizeObserver' in window) {
      var ro = new ResizeObserver(place); ro.observe(p); ro.observe(parent);
      cleanups.push(function () { ro.disconnect(); });
    }
    return (p.__ckxOuter = layer);
  }

  /* organic snow on selected containers; sits on the border, inset past the rounded corners */
  function caps() {
    $$('.stats, .cat-wrap, .cta, .score, .about-cta-banner, .cta-banner-box, .course-cta-band, .post-cta-box, .promo-card').forEach(function (p) {
      if (!once(p, 'cap')) return;
      relative(p);
      var cs = getComputedStyle(p);
      var rad = parseFloat(cs.borderTopLeftRadius) || 0;
      var c = el('span', 'ckx ckx-cap' + (p.getBoundingClientRect().width < 560 ? ' is-narrow' : ''));
      c.style.setProperty('--r', Math.max(rad, 8) + 'px');
      // the promo card scrolls (overflow:auto) inside a fixed overlay: keep its cap inside
      if (p.classList.contains('promo-card')) { c.className += ' is-inset'; p.appendChild(c); return; }
      outer(p).appendChild(c);
    });
  }

  function darkBands() {
    $$('.section.dark').forEach(function (s) {
      if (!once(s, 'dark')) return;
      relative(s);
      s.appendChild(deco('ckx-moon'));
      s.appendChild(deco('ckx-sleigh', [img('sleigh')]));
      s.appendChild(deco('ckx-dark-ground'));
      s.appendChild(deco('ckx-dark-tree l', [img('tree', 'ckx-drop')]));
      s.appendChild(deco('ckx-dark-tree r', [img('tree', 'ckx-drop')]));
      s.appendChild(gifts(['red', 'white'], 'ckx-dark-gifts'));
    });
    var why = $('.why .faq-img');
    if (once(why, 'why')) {
      why.appendChild(gifts(['blue', 'red'], 'ckx-why-gifts'));
      why.appendChild(deco('ckx-why-cane ckx-float', [img('candy-cane')]));
    }
  }

  function testimonials() {
    var s = $('.score');
    if (once(s, 'wreath')) s.appendChild(deco('ckx-wreath ckx-float', [img('wreath')]));
  }

  function ctas() {
    $$('.cta').forEach(function (cta) {
      if (!once(cta, 'cta')) return;
      relative(cta);
      var c = outer(cta);   // .cta clips its photo to its rounded corners; decorations go outside
      c.appendChild(deco('ckx-cta-branch', [img('pine-branch')]));
      var host = el('span', 'ckx ckx-cta-orns');
      host.removeAttribute('aria-hidden');
      // short strings: they end above the eyebrow text that sits ~90px below the band's top
      var o1 = ornament('red', 40, 8, 'hide-sm'); o1.style.left = '62px';  // phones: branch only (copy starts too close to the top)
      var o2 = ornament('gold', 32, 2, 'hide-sm'); o2.style.left = '112px';
      host.appendChild(o1); host.appendChild(o2);
      c.appendChild(host);
      c.appendChild(deco('ckx-cta-scene', [img('tree', 't ckx-drop'), img('gift-red', 'g1 ckx-gift ckx-drop'), img('gift-white', 'g2 ckx-gift ckx-drop')]));
    });
    $$('.about-cta-banner, .cta-banner-box, .course-cta-band, .post-cta-box').forEach(function (c) {
      if (!once(c, 'band')) return;
      c.appendChild(gifts(['red', 'green'], 'ckx-band-gifts'));
    });
  }

  function footer() {
    $$('footer').forEach(function (f) {
      if (!once(f, 'foot')) return;
      relative(f);
      f.appendChild(deco('ckx-foot-snow'));
      f.appendChild(deco('ckx-foot-garland'));
      var host = el('span', 'ckx ckx-foot-orns');
      host.removeAttribute('aria-hidden');
      var bl = bells('ckx-foot-bells l'), br = bells('ckx-foot-bells r');
      host.appendChild(bl); host.appendChild(br);
      [['gold', '20%', 44, 22, ''], ['blue', '36%', 38, 34, ' hide-md'], ['red', '64%', 44, 26, ' hide-md'], ['silver', '80%', 40, 18, '']].forEach(function (o) {
        var b = ornament(o[0], SMALL ? 34 : o[2], SMALL ? 14 : o[3], o[4].trim());
        b.style.left = o[1];
        host.appendChild(b);
      });
      f.appendChild(host);
      var giant = $('.giant', f);
      if (giant) {
        giant.appendChild(el('span', 'ckx ckx-giant-scene', [
          deco('ckx-fs-tree ckx-hover', [img('tree', 'ckx-drop')]),
          deco('ckx-fs-tree2 ckx-hover', [img('tree', 'ckx-drop')]),
          deco('ckx-fs-cane', [img('candy-cane', 'ckx-drop')]),
          gifts(['blue', 'red', 'green'], 'ckx-fs-gifts'),
          deco('ckx-fs-santa ckx-hover', [img('santa', 'ckx-drop')])
        ]));
      }
    });
  }

  function promo() {
    var card = $('.promo-card');
    if (!once(card, 'promo')) return;
    var host = el('span', 'ckx ckx-promo-orns');
    host.removeAttribute('aria-hidden');
    host.appendChild(bells('ckx-promo-bells'));
    card.appendChild(host);
  }

  function mascotHat() {
    $$('svg.ck-mascot [data-part="body"]').forEach(function (body) {
      if (!once(body, 'hat')) return;
      var ns = 'http://www.w3.org/2000/svg';
      var g = document.createElementNS(ns, 'g');
      g.setAttribute('class', 'ckx-mascot-hat');
      g.innerHTML =
        '<path d="M40 28 Q44 0 70 -2 Q60 6 34 2 Q22 0 18 8 Q28 10 40 28 Z" fill="#C62838"/>' +
        '<path d="M42 26 Q48 6 66 0" stroke="#fff" stroke-opacity=".25" stroke-width="3" fill="none" stroke-linecap="round"/>' +
        '<rect x="36" y="22" width="48" height="11" rx="5.5" fill="#fff" stroke="#DCE6F1" stroke-width="1"/>' +
        '<circle cx="18" cy="9" r="6" fill="#fff" stroke="#DCE6F1" stroke-width="1"/>';
      body.insertBefore(g, body.querySelector('[data-part="sign"]') || null);
    });
  }

  /* Santa reacts with a small hop when clicked (decorative, no navigation) */
  function santaHop() {
    on(document, 'click', function (e) {
      var s = e.target.closest && e.target.closest('.ckx-hero-santa, .ckx-fs-santa');
      if (!s || stillMode()) return;
      s.classList.remove('is-hop'); void s.offsetWidth; s.classList.add('is-hop');
    });
  }

  /* only animate decorations that are on screen */
  function visibility() {
    if (!('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { en.target.classList.toggle('ckx-off', !en.isIntersecting); });
    }, { rootMargin: '120px' });
    $$('.ckx-orn, .ckx-bells-btn, .ckx-nav-garland').forEach(function (n) { io.observe(n); });
    cleanups.push(function () { io.disconnect(); });
  }

  /* ======================================================================
     EXPIRY WHILE A TAB IS OPEN — remove everything, restore the original
     ====================================================================== */
  function teardown() {
    if (snowState) { snowState.stop(); snowState.canvas.remove(); snowState = null; }
    cleanups.forEach(function (fn) { try { fn(); } catch (e) {} });
    cleanups = [];
    $$('.ckx, .ckx-snow-canvas, .ckx-motion, .ckx-orn, .ckx-bells-btn, .ckx-mascot-hat').forEach(function (n) { n.remove(); });
    $$('*').forEach(function (n) {
      for (var i = n.attributes.length - 1; i >= 0; i--) {
        var a = n.attributes[i].name;
        if (a.indexOf('data-ckx-') === 0) n.removeAttribute(a);
      }
    });
    styled.forEach(function (n) { n.style.position = ''; });
    root.classList.remove('ck-xmas', 'ckx-still');
    root.removeAttribute('data-christmas-theme');
    $$('link[href*="/assets/christmas/"]').forEach(function (l) { l.remove(); });
  }
  function expiryWatch() {
    if (!C.expires) return;
    var ms = C.expires - Date.now();
    if (ms <= 0) { teardown(); return; }
    // check once a minute (timers drift while a laptop sleeps, so never rely on one long timeout)
    var id = setInterval(function () { if (Date.now() >= C.expires) { clearInterval(id); teardown(); } }, 60000);
    cleanups.push(function () { clearInterval(id); });
    on(document, 'visibilitychange', function () { if (!document.hidden && Date.now() >= C.expires) teardown(); });
  }
  window.CK_XMAS_TEARDOWN = teardown;   // lets QA test expiry in an open tab

  function run() {
    try {
      if (DECOR) {
        announce(); header(); homeHero(); innerHeroes(); caps(); darkBands();
        testimonials(); ctas(); footer(); promo(); mascotHat(); santaHop(); visibility();
      }
      interactions();
      motionToggle();
      expiryWatch();
      (window.requestIdleCallback || function (cb) { return setTimeout(cb, 400); })(snow);
    } catch (e) { /* decorations are optional; never break the page */ }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
  else run();
})();
