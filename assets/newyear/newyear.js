/* ==========================================================================
   Codeksha New Year 2027 theme — decorations, effects, countdown, interactions.
   Runs only while <html> carries .ck-ny (set by the boot line that
   inc/newyear/newyear.php prints while the theme is active and unexpired).
   - No libraries here. three.js is imported on demand by newyear-3d.js, only on
     capable devices, only for the live 2027 numbers; an image stands in otherwise.
   - Decorations are hidden from assistive tech or are labelled buttons, and only
     animate: no links, tracking or sound.
   - Every canvas loop sleeps when it has nothing on screen or the tab is hidden.
   - teardown() restores the original page if the expiry passes in an open tab.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.documentElement, C = window.CK_NY || {};
  if (!root.classList.contains('ck-ny')) return;

  var IMG = (C.base || '/assets/newyear/') + 'img/', VER = '?v=' + (C.v || 1);
  var SPEED = C.speed || 1, TAU = Math.PI * 2;
  var mm = function (q) { return window.matchMedia(q); };
  var mqReduce = mm('(prefers-reduced-motion: reduce)');
  var SMALL = mm('(max-width: 760px)').matches, HOVER = mm('(hover: hover) and (pointer: fine)').matches;
  var conn = navigator.connection || {};
  var LOW = (navigator.hardwareConcurrency || 8) <= 3 || (navigator.deviceMemory || 8) <= 3 || !!conn.saveData;
  var ACT = C.interactive !== false;

  var cleanups = [], styled = [], offsetMs = 0;
  function on(t, ev, fn, opt) { t.addEventListener(ev, fn, opt); cleanups.push(function () { t.removeEventListener(ev, fn, opt); }); }
  function still() { return mqReduce.matches || root.classList.contains('ckn-still'); }
  function now() { return Date.now() + offsetMs; }
  function rnd(a, b) { return a + Math.random() * (b - a); }
  function pick(a) { return a[Math.random() * a.length | 0]; }
  function clamp(v, a, b) { return v < a ? a : v > b ? b : v; }
  function $(s, c) { return (c || document).querySelector(s); }
  function $$(s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); }
  function el(tag, cls, kids) {
    var e = document.createElement(tag); if (cls) e.className = cls;
    (kids || []).forEach(function (k) { if (k) e.appendChild(k); }); return e;
  }
  function img(name, eager) {
    var i = new Image(); i.alt = ''; i.decoding = 'async'; i.draggable = false;
    if (!eager) i.loading = 'lazy';
    i.src = IMG + name + (/\./.test(name) ? '' : '.webp') + VER; return i;
  }
  function css(e, o) { for (var k in o) e.style.setProperty(k, o[k]); return e; }
  function relative(n) { if (n && getComputedStyle(n).position === 'static') { n.style.position = 'relative'; styled.push(n); } return n; }
  function later(fn, ms) { var id = setTimeout(fn, ms / SPEED); cleanups.push(function () { clearTimeout(id); }); return id; }

  /* ======================================================================
     FX — fireworks, confetti, sparkles, dust on a 2D canvas.
     One global layer (clicks, cursor trail, dust) + small layers behind the
     heroes and the countdown stage.
     ====================================================================== */
  var PAL = {
    gold: ['#FFE9B8', '#F3C86B', '#FFD98A', '#FFF6DA'],
    blue: ['#8AB0FF', '#1766FF', '#CFE0FF', '#5B8CFF'],
    silver: ['#FFFFFF', '#DFE6F5', '#B9C8E8'],
    champ: ['#F7E2B0', '#FFF1D6', '#E8B98A'],
    party: ['#F3C86B', '#FFE9B8', '#1766FF', '#6FA2FF', '#DFE6F5', '#F7E2B0']
  };
  var glowCache = {};
  function glow(color) {                       // soft round light, drawn once per colour
    if (glowCache[color]) return glowCache[color];
    var c = document.createElement('canvas'); c.width = c.height = 64;
    var g = c.getContext('2d'), r = g.createRadialGradient(32, 32, 0, 32, 32, 32);
    r.addColorStop(0, '#fff'); r.addColorStop(0.18, color); r.addColorStop(1, 'rgba(0,0,0,0)');
    g.fillStyle = r; g.fillRect(0, 0, 64, 64);
    return (glowCache[color] = c);
  }
  var layers = [];
  function FX(cv, o) {
    o = o || {};
    var self = this, ctx = cv.getContext('2d'), P = [], W = 0, H = 0, raf = 0, last = 0, visible = !o.watch, acc = 0, slow = 0, quality = LOW ? 0.5 : 1;
    var dust = [], MAX = SMALL || LOW ? 320 : 760, DPR = Math.min(window.devicePixelRatio || 1, SMALL ? 1.5 : 1.25);
    self.canvas = cv;
    function size() {
      var w = o.watch ? cv.clientWidth : window.innerWidth, h = o.watch ? cv.clientHeight : window.innerHeight;
      if (!w || !h || (w === W && h === H)) return;
      W = w; H = h; cv.width = W * DPR; cv.height = H * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0); self.w = W; self.h = H;
    }
    function add(p) { if (P.length < MAX) P.push(p); wake(); }
    function wake() { if (!raf && visible && !document.hidden && !still()) { last = 0; raf = requestAnimationFrame(frame); } }
    self.wake = wake;
    self.stop = function () { cancelAnimationFrame(raf); raf = 0; };
    self.clear = function () { self.stop(); P.length = 0; ctx.clearRect(0, 0, W, H); };
    self.dust = function (n) {
      n = Math.round(n * quality); size(); dust = [];
      for (var i = 0; i < n; i++) dust.push({ x: Math.random() * W, y: Math.random() * H, r: rnd(1.5, 5), v: rnd(5, 16), ph: rnd(0, 6), op: rnd(0.15, 0.6), c: Math.random() < 0.75 ? '#F3C86B' : '#8AB0FF' });
      wake();
    };

    /* a shell: flash, a bright round of sparks with drag and gravity, then a crackle of glitter */
    self.burst = function (x, y, opt) {
      if (C.fireworks === false) return;
      opt = opt || {};
      var pal = PAL[opt.pal] || PAL[pick(['gold', 'gold', 'blue', 'silver', 'champ'])], n = Math.round((opt.n || 78) * quality * (SMALL ? 0.65 : 1)), pow = opt.pow || 1;
      add({ k: 0, x: x, y: y, r: 90 * pow, t: 0, life: 0.38, c: pal[1] });
      var ring = Math.random() < 0.3;
      for (var i = 0; i < n; i++) {
        var a = TAU * i / n + rnd(-0.08, 0.08), z = ring ? 1 : Math.sqrt(1 - Math.pow(rnd(-1, 1), 2)), v = (ring ? 250 : rnd(230, 285)) * z * pow;
        add({ k: 1, x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, t: 0, life: rnd(1.05, 1.9), c: pal[i % pal.length], w: rnd(1.2, 2.3), tw: Math.random() < 0.35, g: 62, d: 1.9 });
      }
      if (opt.inner !== false) for (i = 0; i < n * 0.35; i++) {
        a = rnd(0, TAU); v = rnd(30, 120) * pow;
        add({ k: 1, x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, t: 0, life: rnd(0.7, 1.2), c: '#FFFFFF', w: 1.1, tw: true, g: 40, d: 1.6 });
      }
    };
    self.rocket = function (x, y0, y1, opt) {
      if (C.fireworks === false) return;
      size(); var h = Math.max(60, y0 - y1);
      add({ k: 2, x: x, y: y0, vx: rnd(-18, 18), vy: -Math.sqrt(2 * 260 * h), t: 0, life: 4, c: '#FFE9B8', o: opt || {} });
    };
    self.confetti = function (x, y, n, ang, spread, pow, pal) {
      if (C.confetti === false) return;
      n = Math.round(n * quality * (SMALL ? 0.7 : 1)); pal = PAL[pal || 'party'];
      for (var i = 0; i < n; i++) {
        var a = ang + rnd(-spread, spread), v = rnd(0.35, 1) * pow;
        add({ k: 3, x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, t: 0, life: rnd(2, 3.4), c: pick(pal), w: rnd(5, 10), h: rnd(3, 6), a: rnd(0, 6), va: rnd(-7, 7), f: rnd(0, 6), vf: rnd(5, 12), g: 330, d: 1.7, s: Math.random() < 0.18 });
      }
    };
    self.sparkle = function (x, y, n, pow, pal) {
      pal = PAL[pal || 'gold'];
      for (var i = 0; i < n; i++) { var a = rnd(0, TAU), v = rnd(0.2, 1) * pow; add({ k: 4, x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v - 12, t: 0, life: rnd(0.45, 1), c: pick(pal), r: rnd(5, 13), a: rnd(0, 1.5), g: 40, d: 2.4 }); }
    };
    self.glyphs = function (x, y, list) {
      for (var i = 0; i < 12; i++) { var a = -Math.PI / 2 + rnd(-1.5, 1.5), v = rnd(130, 300); add({ k: 5, x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, t: 0, life: rnd(1, 1.7), c: pick(PAL.party), r: rnd(15, 25), tx: list[i % list.length], a: rnd(-0.4, 0.4), va: rnd(-2, 2), g: 260, d: 1.2 }); }
    };
    self.flake = function () {                 // one slow golden confetti piece, for the stage
      add({ k: 3, x: rnd(0, W), y: -10, vx: rnd(-10, 10), vy: 20, t: 0, life: 9, c: pick(PAL.gold), w: rnd(4, 7), h: rnd(2.5, 4), a: rnd(0, 6), va: rnd(-2, 2), f: rnd(0, 6), vf: rnd(3, 7), g: 60, d: 1.6, s: false });
    };

    function frame(t) {
      raf = requestAnimationFrame(frame);
      var gap = last ? t - last : 16.7;
      // nothing but dust: half rate is plenty and saves battery
      if (!P.length && gap < 31) return;
      if (gap < 14) return;
      last = t;
      if (P.length > 40) { slow += gap > 30 ? 1 : -0.5; if (slow < 0) slow = 0; if (slow > 25 && quality > 0.4) { quality *= 0.7; slow = 0; MAX = Math.round(MAX * 0.75); } }
      var dt = Math.min(gap / 1000, 0.05) * SPEED, i, p, q, e, m = 0;
      ctx.clearRect(0, 0, W, H);
      ctx.globalCompositeOperation = 'lighter';
      for (i = 0; i < dust.length; i++) {
        p = dust[i]; p.y -= p.v * dt; p.ph += dt; p.x += Math.sin(p.ph) * 7 * dt;
        if (p.y < -8) { p.y = H + 8; p.x = Math.random() * W; }
        ctx.globalAlpha = p.op * (0.55 + 0.45 * Math.sin(p.ph * 2.3));
        ctx.drawImage(glow(p.c), p.x - p.r, p.y - p.r, p.r * 2, p.r * 2);
      }
      for (i = 0; i < P.length; i++) {
        p = P[i]; p.t += dt; q = p.t / p.life;
        if (q >= 1 || p.y > H + 60) continue;
        P[m++] = p;
        if (p.k === 0) { ctx.globalAlpha = 1 - q; e = p.r * (0.5 + q); ctx.drawImage(glow(p.c), p.x - e, p.y - e, e * 2, e * 2); continue; }
        if (p.k === 2) {
          p.vy += 260 * dt; p.x += p.vx * dt; p.y += p.vy * dt;
          ctx.globalAlpha = 1; ctx.strokeStyle = p.c; ctx.lineWidth = 2; ctx.lineCap = 'round';
          ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(p.x - p.vx * 0.05, p.y - p.vy * 0.07); ctx.stroke();
          ctx.drawImage(glow(p.c), p.x - 7, p.y - 7, 14, 14);
          if (P.length < MAX && Math.random() < 0.6) P.push({ k: 1, x: p.x, y: p.y, vx: rnd(-14, 14), vy: rnd(20, 60), t: 0, life: rnd(0.25, 0.6), c: '#F3C86B', w: 1, g: 50, d: 1 });
          if (p.vy > -26) { m--; self.burst(p.x, p.y, p.o); }
          continue;
        }
        var drag = Math.exp(-p.d * dt); p.vx *= drag; p.vy = p.vy * drag + p.g * dt; p.x += p.vx * dt; p.y += p.vy * dt;
        if (p.k === 1) {
          var al = q < 0.55 ? 1 : 1 - (q - 0.55) / 0.45;
          if (p.tw && q > 0.45) al *= Math.random() < 0.5 ? 0.15 : 1;
          ctx.globalAlpha = al; ctx.strokeStyle = p.c; ctx.lineWidth = p.w; ctx.lineCap = 'round';
          ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(p.x - p.vx * 0.055 - 0.1, p.y - p.vy * 0.055); ctx.stroke();
        } else if (p.k === 4) {
          e = p.r * Math.sin(Math.PI * Math.min(1, q * 0.9 + 0.1)); star4(p.x, p.y, e, p.a + q, p.c, 1 - q * 0.4);
        } else {
          ctx.globalCompositeOperation = 'source-over';
          ctx.globalAlpha = q > 0.75 ? (1 - q) * 4 : 1; p.a += p.va * dt;
          if (p.k === 5) { ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.a); ctx.fillStyle = p.c; ctx.font = '700 ' + p.r + 'px "JetBrains Mono",monospace'; ctx.fillText(p.tx, 0, 0); ctx.restore(); }
          else {
            p.f += p.vf * dt; p.x += Math.sin(p.f * 0.5) * 22 * dt; var fl = Math.cos(p.f);
            ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.a); ctx.scale(1, Math.abs(fl) < 0.12 ? 0.12 : fl);
            ctx.fillStyle = p.c; if (p.s) { ctx.beginPath(); ctx.arc(0, 0, p.h * 0.7, 0, TAU); ctx.fill(); } else ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
            ctx.globalAlpha *= 0.55 * Math.max(0, fl); ctx.fillStyle = '#fff'; if (!p.s) ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h * 0.4);
            ctx.restore();
          }
          ctx.globalCompositeOperation = 'lighter';
        }
      }
      // rockets push trail sparks and bursts onto the end while we compact: keep those too
      var tail = P.length; for (; i < tail; i++) P[m++] = P[i];
      P.length = m;
      ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over';
      if (o.ambient) { acc += dt; if (acc >= o.every) { acc = 0; o.ambient(self); } if (o.each) o.each(self, dt); }
      if (!P.length && !dust.length && !o.ambient) { cancelAnimationFrame(raf); raf = 0; ctx.clearRect(0, 0, W, H); }
    }
    function star4(x, y, r, a, c, al) {
      ctx.globalAlpha = al; ctx.drawImage(glow(c), x - r * 0.8, y - r * 0.8, r * 1.6, r * 1.6);
      ctx.fillStyle = '#FFF6DA'; ctx.beginPath();
      for (var i = 0; i < 8; i++) { var rr = i % 2 ? r * 0.14 : r, b = a + i * Math.PI / 4; ctx.lineTo(x + Math.cos(b) * rr, y + Math.sin(b) * rr); }
      ctx.fill();
    }
    size();
    if (o.watch) {
      var io = new IntersectionObserver(function (en) { visible = en[en.length - 1].isIntersecting; if (visible) { size(); wake(); } else self.stop(); });
      io.observe(cv);
      var ro = new ResizeObserver(size); ro.observe(cv);
      cleanups.push(function () { io.disconnect(); ro.disconnect(); });
    } else on(window, 'resize', size, { passive: true });
    on(document, 'visibilitychange', function () { if (document.hidden) self.stop(); else wake(); });
    layers.push(self);
    cleanups.push(function () { self.clear(); });
    if (o.ambient) wake();
  }
  var fx = null;
  function initFx() {
    var cv = el('canvas', 'ckn ckn-fx'); cv.setAttribute('aria-hidden', 'true'); document.body.appendChild(cv);
    fx = new FX(cv);
  }
  function backdrop(host, every, opt) {        // far-away fireworks behind the text of a section
    if (C.fireworks === false && C.confetti === false) return;
    var cv = el('canvas', 'ckn ckn-bgfx'); cv.setAttribute('aria-hidden', 'true'); cv.style.opacity = opt.alpha || 0.6;
    host.insertBefore(cv, host.firstChild);
    var f = 0;
    return new FX(cv, {
      watch: true, every: every,
      ambient: function (s) { s.rocket(s.w * opt.x(), s.h, s.h * rnd(0.12, 0.38), { n: 54, pow: opt.pow || 0.62 }); },
      each: opt.flakes && C.confetti !== false ? function (s, dt) { f += dt; if (f > 0.32) { f = 0; s.flake(); } } : null
    });
  }
  /* a volley from the bottom of the screen, spread across the view */
  function show(n, gap, x) {
    if (still() || !fx) return;
    for (var i = 0; i < n; i++) (function (i) {
      later(function () { if (fx) fx.rocket(x == null ? innerWidth * rnd(0.12, 0.88) : clamp(x + rnd(-220, 220), 40, innerWidth - 40), innerHeight + 10, innerHeight * rnd(0.12, 0.42), { pow: rnd(0.8, 1.15) }); }, i * (gap || 170));
    })(i);
  }

  /* ======================================================================
     3D OBJECTS (pre-rendered; layers keep the transforms apart)
       .ckn-obj  position, size
         .ckn-par    scroll parallax + move away from the pointer   (JS)
           .ckn-float  idle floating                                  (CSS)
             .ckn-tilt   turn towards the pointer, shadow             (JS)
     ====================================================================== */
  var objs = [];
  function obj(kind, art, w, cls, o) {
    o = o || {};
    var clickable = ACT && kind !== 'plain', focusable = clickable && o.label;
    var b = el(focusable ? 'button' : 'span', 'ckn-obj ckn-obj--' + kind + ' ' + cls);
    if (focusable) { b.type = 'button'; b.setAttribute('aria-label', o.label); } else b.setAttribute('aria-hidden', 'true');
    if (!clickable) b.classList.add('ckn');
    var face;
    if (o.frames) { face = el('span', 'ckn-sheet'); face.style.backgroundImage = 'url(' + IMG + art + '.webp' + VER + ')'; css(face, { '--n': o.frames }); }
    else face = img(art, o.eager);
    if (o.flip) face.classList.add('ckn-flipx');
    var tilt = el('span', 'ckn-tilt', [face]), fl = el('span', 'ckn-float', [tilt]), par = el('span', 'ckn-par', [fl]);
    b.appendChild(par);
    if (clickable) tilt.appendChild(el('span', 'ckn-hit'));
    css(b, { '--w': (SMALL ? Math.round(w * (o.sm || 0.62)) : w) + 'px', '--fd': rnd(5.5, 8.5).toFixed(1) + 's', '--dl': '-' + rnd(0, 6).toFixed(1) + 's', '--sd': (o.sd || rnd(5, 8)).toFixed(1) + 's' });
    if (kind === 'balloon') css(b, { '--fy': '-18px', '--r0': '-3deg', '--r1': '3deg' });
    b.__o = { kind: kind, el: b, par: par, tilt: tilt, depth: o.depth || rnd(0.02, 0.07), x: 0, y: 0, rx: 0, ry: 0, cx: 0, cy: 0, seen: false, art: art };
    objs.push(b.__o);
    return b;
  }
  var COLORS = { gold: 'gold', navy: 'blue', silver: 'silver', blue: 'blue', champagne: 'champ' };
  function balloon(c, w, cls, o) { return obj('balloon', 'balloon-' + c, w, cls, o); }
  function star(c, w, cls, o) { return obj('star', 'star-' + c, w, cls, Object.assign({ frames: 20, sm: 0.75 }, o)); }
  function code(k, w, cls) { return obj('code', k, w, cls, { frames: 20, sd: k === 'js' ? 5 : 7 }); }
  function popper(w, cls, flip) { return obj('popper', 'popper', w, cls, { label: 'Party popper (decoration): press for confetti', flip: flip }); }
  function ribbon(c, w, cls) { var r = el('span', 'ckn ckn-ribbon ' + (cls || ''), [img('ribbon-' + c)]); r.setAttribute('aria-hidden', 'true'); css(r, { '--w': w + 'px', '--fd': rnd(5, 8).toFixed(1) + 's', '--dl': '-' + rnd(0, 5).toFixed(1) + 's' }); return r; }

  /* the 2027 numbers. opts.live = may be upgraded to WebGL */
  var numbers = [];
  function number(eager, live) {
    var b = el(ACT ? 'button' : 'span', 'ckn-num ckn');
    if (ACT) { b.type = 'button'; b.setAttribute('aria-label', '2027 (decoration): press for fireworks'); b.style.pointerEvents = 'auto'; } else b.setAttribute('aria-hidden', 'true');
    var tilt = el('span', 'ckn-tilt', [img('2027', eager)]), par = el('span', 'ckn-par', [el('span', 'ckn-float', [tilt])]);
    css(b, { '--fy': '-8px', '--r0': '-.6deg', '--r1': '.6deg' });
    b.appendChild(par);
    b.__o = { kind: 'num', el: b, par: par, tilt: tilt, depth: 0.015, x: 0, y: 0, rx: 0, ry: 0, cx: 0, cy: 0, seen: false };
    objs.push(b.__o);
    if (live) numbers.push(b);
    return b;
  }

  /* ---------- live WebGL upgrade ---------- */
  var gl = null;
  function canLive() {
    if (C.live3d === false || SMALL || LOW || still()) return false;
    try { var t = document.createElement('canvas').getContext('webgl2'); if (!t) return false; var x = t.getExtension('WEBGL_lose_context'); if (x) x.loseContext(); return true; } catch (e) { return false; }
  }
  var modP = null;
  function mod() { return modP || (modP = import(C.mod)); }
  function goLive(host) {
    if (!host || gl) return;
    mod().then(function (m) {
      if (!root.classList.contains('ck-ny') || still()) return;
      gl = m.mount(host, { speed: SPEED });
      host.classList.add('is-live'); host.__gl = gl;
      var io = new IntersectionObserver(function (en) { host.__on = en[en.length - 1].isIntersecting; sync(); }); io.observe(host);
      function sync() { if (host.__on && !document.hidden && !still()) gl.start(); else gl.stop(); }
      host.__sync = sync;
      on(document, 'visibilitychange', sync);
      cleanups.push(function () { io.disconnect(); gl.destroy(); });
    }).catch(function () { /* offline or blocked: the image stays */ });
  }

  /* ======================================================================
     CLICK / TAP REACTIONS
     ====================================================================== */
  var popped = 0;
  function centre(n) { var r = n.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2, r: r }; }
  function react(b, e) {
    if (still() || !fx) return;
    var o = b.__o, c = centre(b), x = c.x, y = c.y;
    if (e && e.clientX) { x = e.clientX; y = e.clientY; }
    if (o.kind === 'balloon') {
      if (b.classList.contains('is-popped')) return;
      var by = c.r.top + c.r.height * 0.27; b.classList.add('is-popped');
      var pal = COLORS[o.art.replace('balloon-', '')];
      fx.confetti(c.x, by, 46, -Math.PI / 2, Math.PI, 560); fx.confetti(c.x, by, 20, -Math.PI / 2, Math.PI, 420, pal); fx.sparkle(c.x, by, 10, 190, pal);
      popped++;
      var left = objs.filter(function (q) { return q.kind === 'balloon' && q.seen && !q.el.classList.contains('is-popped'); }).length;
      if (!left && popped > 1) surprise('Every balloon popped! Have a golden 2027.');
      later(function () { b.classList.remove('is-popped'); b.classList.add('is-back'); later(function () { b.classList.remove('is-back'); }, 1700); }, 7000);
      return;
    }
    if (b.classList.contains('is-hit')) return;
    b.classList.add('is-hit'); later(function () { b.classList.remove('is-hit'); }, 1100);
    if (o.kind === 'star') { fx.sparkle(c.x, c.y, 26, 260, /silver/.test(o.art) ? 'silver' : 'gold'); }
    else if (o.kind === 'num') { if (b.__gl) b.__gl.hit(); fx.burst(x, y, { pal: 'gold', pow: 0.8 }); show(SMALL ? 4 : 7, 190); }
    else if (o.kind === 'popper') {
      var fl = $('.ckn-flipx', b), px = c.r.left + c.r.width * (fl ? 0.35 : 0.65), py = c.r.top + c.r.height * 0.42;
      fx.confetti(px, py, 110, fl ? -2.05 : -1.09, 0.42, 980); fx.sparkle(px, py, 12, 260);
    } else if (o.kind === 'code') {
      fx.glyphs(c.x, c.y, o.art === 'js' ? ['JS', '=>', '();', 'let'] : o.art === 'code-tag' ? ['</>', '<b>', '<a>', '/>'] : ['{', '}', ';', '[]']);
      if (o.art === 'js') toast('console.log("Happy New Year!")');
    }
  }
  function toast(t) {
    $$('.ckn-toast').forEach(function (n) { n.remove(); });
    var n = el('div', 'ckn ckn-toast'); n.setAttribute('role', 'status'); n.textContent = t; document.body.appendChild(n);
    setTimeout(function () { n.remove(); }, 3600);
  }
  function surprise(t) {                       // hidden rewards: pop every balloon, or type 2027
    toast(t); show(SMALL ? 6 : 10, 200);
    if (fx && !still()) for (var i = 0; i < 5; i++) (function (i) { later(function () { fx.confetti(innerWidth * (0.1 + i * 0.2), -10, 26, Math.PI / 2, 0.9, 260, 'gold'); }, i * 160); })(i);
  }

  /* ======================================================================
     POINTER: parallax, tilt, repel, magnetic buttons, card tilt, cursor trail
     One rAF loop that runs only while something is still moving.
     ====================================================================== */
  var mx = -9999, my = -9999, moving = 0, card = null, cardR = null, btn = null, tx = 0, ty = 0;
  var CARDS = '.course,.course-tile,.blog-card,.path,.step-card,.info-card,.highlight-card,.instructor-perk-card,.module-card,.tcard,.testimonial-card';
  var BTNS = '.btn,.hero-enroll-btn,.cmp-btn,.ckn-launch';
  function measure() { objs.forEach(function (o) { if (!o.seen) return; var r = o.el.getBoundingClientRect(); o.cx = r.left + r.width / 2; o.cy = r.top + scrollY + (o.kind === 'balloon' ? r.height * 0.27 : r.height / 2); }); kick(); }
  function kick() { if (!moving && !still() && !document.hidden) moving = requestAnimationFrame(step); }
  function step() {
    moving = 0; var busy = false, sy = scrollY, vh = innerHeight;
    for (var i = 0; i < objs.length; i++) {
      var o = objs[i]; if (!o.seen) continue;
      var dx = mx - o.cx, dy = my - (o.cy - sy), d = Math.sqrt(dx * dx + dy * dy) || 1, gx = 0, gy = ((o.cy - sy) - vh / 2) * -o.depth * 1.6, grx = 0, gry = 0;
      if (ACT && HOVER && mx > -9000) {
        if (o.kind === 'balloon') { if (d < 170) { var f = (1 - d / 170) * 46; gx = -dx / d * f; gy += -dy / d * f * 0.8; } gx += dx / innerWidth * -14; }
        else if (o.kind === 'num' && o.el.__gl) { /* the WebGL scene follows the pointer itself */ }
        else { gry = clamp(dx / 420, -1, 1) * 24; grx = clamp(-dy / 420, -1, 1) * 18; gx = dx / innerWidth * 12; }
      }
      o.x += (gx - o.x) * 0.12; o.y += (gy - o.y) * 0.12; o.rx += (grx - o.rx) * 0.12; o.ry += (gry - o.ry) * 0.12;
      o.par.style.transform = 'translate3d(' + o.x.toFixed(1) + 'px,' + o.y.toFixed(1) + 'px,0)';
      if (o.kind !== 'balloon') o.tilt.style.transform = 'perspective(700px) rotateX(' + o.rx.toFixed(1) + 'deg) rotateY(' + o.ry.toFixed(1) + 'deg)';
      if (Math.abs(gx - o.x) + Math.abs(gy - o.y) + Math.abs(grx - o.rx) + Math.abs(gry - o.ry) > 0.25) busy = true;
    }
    if (gl && mx > -9000) gl.pointer(mx, my);
    if (busy) kick();
  }
  function dropCard() {
    if (!card) return;
    var c = card; card = null; c.classList.remove('ckn-tilting'); c.classList.add('ckn-untilt');
    var s = $(':scope > .ckn-shine', c); if (s) s.remove();
    setTimeout(function () { if (card !== c) c.classList.remove('ckn-untilt'); }, 520);
  }
  function dropBtn() { if (btn) { btn.style.translate = ''; btn = null; } }
  function pointer() {
    if (!ACT) return;
    if (HOVER) on(document, 'pointermove', function (e) {
      if (e.pointerType === 'touch' || still()) return;
      mx = e.clientX; my = e.clientY; kick();
      var t = e.target.closest ? e.target : null;
      var b = t && t.closest(BTNS);
      if (b !== btn) dropBtn();
      if (b && !b.disabled) { btn = b; var r = b.getBoundingClientRect(), ox = parseFloat(b.style.translate) || 0; b.style.translate = clamp((mx - r.left + ox - r.width / 2) * 0.16, -9, 9).toFixed(1) + 'px ' + clamp((my - r.top - r.height / 2) * 0.2, -5, 5).toFixed(1) + 'px'; }
      var c = t && t.closest(CARDS);
      if (c !== card) { dropCard(); if (c) { card = c; cardR = c.getBoundingClientRect(); c.classList.remove('ckn-untilt'); c.classList.add('ckn-tilting'); if (getComputedStyle(c).position !== 'static') c.appendChild(el('span', 'ckn ckn-shine')); } }
      if (card) {
        var px = clamp((mx - cardR.left) / cardR.width, 0, 1), py = clamp((my - cardR.top) / cardR.height, 0, 1), k = clamp(420 / cardR.width, 0.35, 1);
        css(card, { '--ry': ((px - 0.5) * 12 * k).toFixed(2) + 'deg', '--rx': ((0.5 - py) * 9 * k).toFixed(2) + 'deg', '--sx': ((0.5 - px) * 34).toFixed(0) + 'px', '--sy': (24 + (0.5 - py) * 22).toFixed(0) + 'px', '--mx': (px * 100).toFixed(0) + '%', '--my': (py * 100).toFixed(0) + '%' });
      }
      // golden trail, never over form fields
      if (fx && !(t && t.closest('input,textarea,select,form,.promo-card,.ck-cc'))) {
        var dd = Math.abs(mx - tx) + Math.abs(my - ty);
        if (dd > 26) { tx = mx; ty = my; fx.sparkle(mx + rnd(-3, 3), my + rnd(-3, 3), 1, 22); }
      }
    }, { passive: true });
    on(document, 'pointerleave', function () { dropCard(); dropBtn(); });
    on(window, 'scroll', function () { dropCard(); }, { passive: true });
    on(document, 'pointerdown', function (e) {
      var b = e.target.closest && e.target.closest(BTNS); if (!b || still()) return;
      var r = b.getBoundingClientRect(), w = el('span', 'ckn ckn-ripple'), i = el('i'); w.setAttribute('aria-hidden', 'true');
      css(i, { left: e.clientX - r.left + 'px', top: e.clientY - r.top + 'px', '--k': Math.ceil(r.width / 4) }); w.appendChild(i); b.appendChild(w);
      setTimeout(function () { w.remove(); }, 700);
    }, { passive: true });
    on(document, 'click', function (e) {
      var t = e.target.closest && e.target.closest('.ckn-obj,.ckn-num,.ckn-launch,.ckn-clock'); if (!t) return;
      if (t.classList.contains('ckn-launch')) { if (still()) toast('Effects are paused. Press play to turn them on.'); else show(SMALL ? 5 : 8, 180); return; }
      if (t.classList.contains('ckn-clock')) return spinClock(t);
      e.preventDefault(); react(t, e);
    });
    var typed = '';
    on(document, 'keydown', function (e) {
      if (/^(INPUT|TEXTAREA|SELECT)$/.test((e.target || {}).tagName) || (e.target || {}).isContentEditable) { typed = ''; return; }
      typed = (typed + e.key).slice(-4); if (typed === '2027') { typed = ''; surprise('You found it. Happy New Year 2027!'); }
    });
  }

  /* ======================================================================
     COUNTDOWN
     ====================================================================== */
  var flips = [], dockTime = null, finished = false, clocks = [], tickId = 0;
  function digit(d) {
    var v = d.textContent.trim() || '0'; d.textContent = ''; d.setAttribute('aria-hidden', 'true');
    var f = {}; ['u', 'l', 'fu', 'fl'].forEach(function (k) { var em = el('em'), b = el('b', k === 'fu' ? 'u fu' : k === 'fl' ? 'l fl' : k, [em]); em.textContent = v; f[k] = em; d.appendChild(b); });
    d.__v = v; d.__f = f; return d;
  }
  function setDigit(d, v, anim) {
    if (d.__v === v) return;
    var f = d.__f, old = d.__v; d.__v = v; clearTimeout(d.__t);
    f.u.textContent = v; f.fl.textContent = v; f.fu.textContent = old; f.l.textContent = old;
    d.classList.remove('is-flip');
    if (!anim) { f.l.textContent = v; f.fu.textContent = v; return; }
    void d.offsetWidth; d.classList.add('is-flip');
    d.__t = setTimeout(function () { f.l.textContent = v; f.fu.textContent = v; d.classList.remove('is-flip'); }, 640);
  }
  function wireFlip(box) {
    var o = {}; $$('.ckn-unit', box).forEach(function (u) { o[u.getAttribute('data-u')] = $$('.ckn-d', u).map(digit); });
    var sr = el('span', 'ckn-sr'); box.appendChild(sr); flips.push({ box: box, u: o, sr: sr, min: -1 });
  }
  function flipBox() {
    var b = el('div', 'ckn-flip'); b.setAttribute('role', 'timer'); b.setAttribute('aria-label', 'Time left until 1 January 2027, 12:00 AM India time');
    b.innerHTML = [['d', 'Days'], ['h', 'Hours'], ['m', 'Minutes'], ['s', 'Seconds']].map(function (u) { return '<div class="ckn-unit" data-u="' + u[0] + '"><span class="ckn-digits"><i class="ckn-d">0</i><i class="ckn-d">0</i></span><small>' + u[1] + '</small></div>'; }).join('');
    wireFlip(b); return b;
  }
  function two(n) { return (n < 10 ? '0' : '') + n; }
  function paint(anim) {
    var s = Math.max(0, Math.ceil((C.midnight - now()) / 1000 - 0.02));
    var v = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
    if (s > 0) {
      flips.forEach(function (f) {
        var seen = f.box.offsetParent !== null;
        for (var k in v) { var t = two(v[k]); f.u[k].forEach(function (d, i) { setDigit(d, t.charAt(i), anim && seen && !still()); }); }
        if (f.min !== v.m) { f.min = v.m; f.sr.textContent = v.d + ' days, ' + v.h + ' hours and ' + v.m + ' minutes left'; }
      });
      if (dockTime) dockTime.innerHTML = '<b>' + (v.d ? v.d + 'd ' : '') + two(v.h) + ':' + two(v.m) + ':' + two(v.s) + '</b>';
    }
    clocks.forEach(setClock);
    return s;
  }
  function tick() {
    clearTimeout(tickId);
    if (document.hidden) { if (!finished && now() >= C.midnight) finish(false); tickId = setTimeout(tick, 1000); return; }
    var s = paint(true);
    if (s <= 0 && !finished) finish(true);
    tickId = setTimeout(tick, 1000 - ((now() - C.midnight) % 1000 + 1000) % 1000 + 15);
  }
  /* correct a wrong visitor clock from our own server's Date header */
  function syncTime() {
    if (C.preview === 'midnight' || C.preview === 'after') return;
    var t0 = Date.now();
    fetch(C.base + 'img/spark.svg', { method: 'HEAD', cache: 'no-store' }).then(function (r) {
      var d = Date.parse(r.headers.get('Date')); if (!d) return;
      var off = d + 500 - (t0 + Date.now()) / 2; if (Math.abs(off) > 1500) { offsetMs = off; tick(); }
    }).catch(function () {});
  }
  function greetEverywhere() {
    $$('.ckn-stage').forEach(function (s) {
      s.classList.add('is-done');
      $('.ckn-kicker', s).textContent = 'From everyone at Codeksha'; $('.ckn-title', s).innerHTML = 'Happy New Year <b>2027!</b>';
      $('.ckn-flip', s).hidden = true; $('.ckn-greet', s).hidden = false; $('.ckn-until', s).hidden = true;
    });
    if (dockTime) dockTime.innerHTML = '<b>Happy 2027!</b>';
    var p = $('.ckn-pop'); if (p) { $('.ckn-title', p).innerHTML = 'Happy New Year <b>2027!</b>'; $('.ckn-flip', p).hidden = true; $('.ckn-greet', p).hidden = false; }
  }
  function finish(live) {
    finished = true; greetEverywhere();
    if (!live || document.hidden) return;
    var formBusy = /^(INPUT|TEXTAREA|SELECT)$/.test((document.activeElement || {}).tagName || '');
    show(SMALL ? 14 : 26, 300);
    if (still() || formBusy) { toast('Happy New Year 2027!'); return; }   // never cover a form someone is filling in
    var c = el('div', 'ckn-cele'); c.setAttribute('role', 'status');
    c.innerHTML = '<div><p class="big ckn-gold">Happy New Year<br>2027!</p><p class="sm">Wishing you a bright year of learning and building, from all of us at Codeksha.</p><button type="button" class="ckn-launch">Continue to the site</button></div>';
    document.body.appendChild(c);
    var end = function () { if (!c.parentNode) return; c.classList.add('is-out'); document.removeEventListener('keydown', esc); setTimeout(function () { c.remove(); }, 720); };
    var esc = function (e) { if (e.key === 'Escape') end(); };
    c.addEventListener('click', function (e) { e.stopPropagation(); end(); }); document.addEventListener('keydown', esc);
    [0, 700, 1700, 3000].forEach(function (t) { later(function () { if (!fx) return; fx.confetti(-10, innerHeight * 0.8, 70, -1.0, 0.4, 1250); fx.confetti(innerWidth + 10, innerHeight * 0.8, 70, -2.14, 0.4, 1250); }, t); });
    setTimeout(end, 10000);
  }

  /* ---------- midnight clock (Rajkot time) ---------- */
  function clock() {
    var b = el(ACT ? 'button' : 'span', 'ckn-clock ckn'); if (ACT) { b.type = 'button'; b.setAttribute('aria-label', 'Clock (decoration): press to wind it to midnight'); b.style.pointerEvents = 'auto'; } else b.setAttribute('aria-hidden', 'true');
    var h = {}, tilt = el('span', 'ckn-tilt', [img('clock')]);
    ['hour', 'minute', 'second'].forEach(function (k) { h[k] = img('hand-' + k); h[k].className = 'hd'; tilt.appendChild(h[k]); });
    tilt.appendChild(el('span', 'cap'));
    var par = el('span', 'ckn-par', [el('span', 'ckn-float', [tilt])]); b.appendChild(par); css(b, { '--fy': '-8px', '--r0': '0deg', '--r1': '0deg' });
    b.__h = h; b.__o = { kind: 'clock', el: b, par: par, tilt: tilt, depth: 0.01, x: 0, y: 0, rx: 0, ry: 0, cx: 0, cy: 0, seen: false }; objs.push(b.__o); clocks.push(b); return b;
  }
  function setClock(b) {
    if (b.classList.contains('is-spin')) return;
    var s = Math.floor(now() / 1000) + 19800;   // UTC+05:30
    b.__h.second.style.transform = 'rotate(' + (s % 86400) * 6 + 'deg)'; b.__h.minute.style.transform = 'rotate(' + (s % 86400) / 10 + 'deg)'; b.__h.hour.style.transform = 'rotate(' + (s % 86400) / 120 + 'deg)';
  }
  function spinClock(b) {
    if (b.classList.contains('is-spin') || still()) return;
    b.classList.add('is-spin'); var s = (Math.floor(now() / 1000) + 19800) % 86400;
    var up = function (cur, turns) { return 'rotate(' + (Math.ceil(cur / 360) + turns) * 360 + 'deg)'; };
    b.__h.hour.style.transform = up(s / 120, 1); b.__h.minute.style.transform = up(s / 10, 3); b.__h.second.style.transform = up(s * 6, 4);
    later(function () { var c = centre(b); if (fx) { fx.sparkle(c.x, c.y, 24, 320); fx.confetti(c.x, c.y, 50, -Math.PI / 2, Math.PI, 620, 'gold'); } show(4, 200, c.x); }, 1250);
    later(function () { setTimeout(function () { b.classList.remove('is-spin'); $$('.hd', b).forEach(function (n) { n.style.transition = 'none'; }); setClock(b); void b.offsetWidth; $$('.hd', b).forEach(function (n) { n.style.transition = ''; }); }, 0); }, 3000);
  }

  /* ---------- dock: small countdown + pause button on every page ---------- */
  function dock() {
    var d = el('div', 'ckn-dock ckn'); d.style.pointerEvents = 'auto'; d.setAttribute('role', 'group'); d.setAttribute('aria-label', 'New Year countdown and effects');
    if (C.countdown !== false) {
      var t = el('button', 'ckn-dock-time'); t.type = 'button'; t.setAttribute('aria-expanded', 'false'); t.setAttribute('aria-label', 'Open the New Year 2027 countdown');
      dockTime = el('span'); t.appendChild(img('spark.svg', true)); t.appendChild(dockTime); d.appendChild(t);
      var p = el('div', 'ckn-pop'); p.hidden = true; p.setAttribute('role', 'dialog'); p.setAttribute('aria-label', 'New Year 2027 countdown');
      p.innerHTML = '<p class="ckn-kicker">Codeksha</p><p class="ckn-title">Counting down to <b>2027</b></p>';
      p.appendChild(flipBox()); var g = el('p', 'ckn-greet'); g.hidden = true; g.textContent = 'Wishing you a bright year of learning and building.'; p.appendChild(g);
      if (ACT && C.fireworks !== false) { var n = el('p', 'ckn-note'), b = el('button', 'ckn-launch'); b.type = 'button'; b.textContent = 'Launch fireworks'; n.appendChild(b); p.appendChild(n); }
      document.body.appendChild(p);
      var set = function (o) { p.hidden = !o; t.setAttribute('aria-expanded', o); if (o) paint(false); };
      on(t, 'click', function () { set(p.hidden); });
      on(document, 'keydown', function (e) { if (e.key === 'Escape' && !p.hidden) { set(false); t.focus(); } });
      on(document, 'pointerdown', function (e) { if (!p.hidden && !p.contains(e.target) && !d.contains(e.target)) set(false); });
    }
    var m = el('button', 'ckn-dock-motion'); m.type = 'button';
    var sync = function () { var s = root.classList.contains('ckn-still'); m.setAttribute('aria-label', s ? 'Play New Year effects' : 'Pause New Year effects'); m.title = m.getAttribute('aria-label'); m.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' + (s ? '<path d="M8 5v14l11-7z"/>' : '<rect x="6" y="5" width="4.200" height="14" rx="1"/><rect x="13.800" y="5" width="4.200" height="14" rx="1"/>') + '</svg>'; };
    on(m, 'click', function () {
      var s = !root.classList.contains('ckn-still'); root.classList.toggle('ckn-still', s);
      try { localStorage.setItem('ck_ny_motion', s ? 'off' : 'on'); } catch (e) {}
      layers.forEach(function (f) { if (s) f.clear(); else f.wake(); });
      numbers.forEach(function (n) { if (n.__sync) n.__sync(); });
      if (!s) { ambientDust(); if (!gl && canLive()) goLive(numbers[0]); kick(); }
      sync();
    });
    if (!mqReduce.matches) { sync(); d.appendChild(m); }
    if (!d.children.length) return;
    document.body.appendChild(d);
    if (dockTime) {                            // phones: stay small near the top, where the page's own buttons are
      var mini = function () { d.classList.toggle('is-mini', scrollY < innerHeight * 1.2); };
      mini(); on(window, 'scroll', mini, { passive: true });
    }
    var legal = $('.foot-bot');               // never sit on the footer's legal links
    if (legal) { var io = new IntersectionObserver(function (e) { d.classList.toggle('is-away', e[e.length - 1].isIntersecting); }); io.observe(legal); cleanups.push(function () { io.disconnect(); }); }
  }
  function ambientDust() { if (fx && !still()) fx.dust((C.particles || [46, 18])[SMALL ? 1 : 0]); }

  /* ======================================================================
     PLACEMENT
     ====================================================================== */
  /* decorations for boxes that clip their content go in a sibling layer that tracks the box */
  function outer(p) {
    var parent = relative(p.parentElement), l = el('span', 'ckn ckn-outer'); parent.insertBefore(l, p.nextSibling);
    var place = function () { css(l, { left: p.offsetLeft + 'px', top: p.offsetTop + 'px', width: p.offsetWidth + 'px', height: p.offsetHeight + 'px' }); };
    place(); var ro = new ResizeObserver(place); ro.observe(p); ro.observe(parent); cleanups.push(function () { ro.disconnect(); });
    return l;
  }
  function add(host) { for (var i = 1; i < arguments.length; i++) if (arguments[i]) host.appendChild(arguments[i]); }

  function placeAll() {
    var bar = $('.announce');
    if (bar && !SMALL) ['l', 'r'].forEach(function (s) { bar.appendChild(el('span', 'ckn ckn-gut ' + s, s === 'l' ? [ribbon('gold', 24), ribbon('silver', 17)] : [ribbon('silver', 17), ribbon('gold', 24)])); });

    var hero = $('section.hero'), vis = hero && $('.hero-visual', hero);
    if (vis) {
      relative(vis);
      add(vis, number(true, true), balloon('gold', 104, 'ckn-h-b1', { eager: true }), balloon('navy', 84, 'ckn-h-b2'), balloon('silver', 74, 'ckn-h-b3', { sm: 0.7 }),
        star('gold', 62, 'ckn-h-s2'), star('silver', 42, 'ckn-h-s1'), code('js', 92, 'ckn-h-js'), SMALL ? null : code('code-brace', 84, 'ckn-h-brace'));
      if (innerWidth > 1180) add(vis, code('code-tag', 92, 'ckn-h-tag'));
      backdrop(hero, 3.4, { alpha: 0.5, x: function () { return Math.random() < 0.5 ? rnd(0.04, 0.3) : rnd(0.55, 0.97); } });
    }
    $$('.page-hero,.course-detail-hero,.post-hero,.cmp-hero').forEach(function (h, i) {
      var left = !/center/.test(getComputedStyle($('h1', h) || h).textAlign);
      var w = el('span', 'ckn ckn-ih' + (left ? ' is-left' : ''));
      add(w, balloon('gold', 92, 'ckn-ih-b1', { eager: true }), balloon('blue', 70, 'ckn-ih-b2'), balloon('champagne', 74, 'ckn-ih-b3', { eager: true }), star('gold', 46, 'ckn-ih-s1'), star('silver', 38, 'ckn-ih-s2'), code(pick(['code-tag', 'code-brace', 'js']), 78, 'ckn-ih-code'), number(true, i === 0));
      h.appendChild(w);
      backdrop(h, 3, { alpha: 0.5, pow: 0.55, x: function () { return Math.random() < 0.5 ? rnd(0.03, 0.22) : rnd(0.78, 0.97); } });
    });

    var st = $('.ckn-stage');
    if (st) {
      $('.ckn-clock-slot', st).appendChild(clock());
      add($('.ckn-stage-side', st), popper(172, 'ckn-st-pop'), balloon('champagne', 92, 'ckn-st-b1'), balloon('blue', 78, 'ckn-st-b2', { sm: 0.66 }));
      if (!finished) wireFlip($('.ckn-flip', st));
      backdrop($('.ckn-stage-in', st), 1.5, { alpha: 0.85, pow: 0.66, flakes: true, x: function () { return Math.random() < 0.6 ? pick([rnd(0.04, 0.26), rnd(0.74, 0.96)]) : rnd(0.3, 0.7); } });
    }
    $$('.section.dark').forEach(function (s) { relative(s); var w = el('span', 'ckn'); w.setAttribute('aria-hidden', 'true'); add(s, ribbon('gold', 30, 'ckn-dark-r1'), ribbon('silver', 22, 'ckn-dark-r2'), star('gold', 48, 'ckn-dark-s1'), star('silver', 40, 'ckn-dark-s2')); });
    $$('.cta').forEach(function (c) { add(outer(c), popper(138, 'ckn-cta-pop', true), balloon('gold', 82, 'ckn-cta-b')); });
    $$('.about-cta-banner,.cta-banner-box,.course-cta-band,.post-cta-box').forEach(function (c) { if (innerWidth < 1300 && c.classList.contains('post-cta-box')) return; add(outer(c), popper(112, 'ckn-cta-pop', true), c.classList.contains('post-cta-box') ? null : balloon('silver', 70, 'ckn-cta-b')); });
    var sc = $('.score'); if (sc) { relative(sc); sc.appendChild(star('gold', 54, 'ckn-score-s')); }
    $$('footer .giant').forEach(function (g) { g.parentElement.style.overflow = ''; add(g, (function () { var w = el('span', 'ckn ckn-fs'); add(w, popper(150, 'ckn-fs-pop'), balloon('blue', 78, 'ckn-fs-b1'), balloon('gold', 66, 'ckn-fs-b2'), star('silver', 44, 'ckn-fs-s'), number(false, false)); return w; })()); g.removeAttribute('aria-hidden'); g.__ny = 1; });
    hat();
  }
  function hat() {                              // a small party hat for the mascot
    $$('svg.ck-mascot [data-part="body"]').forEach(function (b) {
      var g = document.createElementNS('http://www.w3.org/2000/svg', 'g'); g.setAttribute('class', 'ckn-hat');
      g.innerHTML = '<defs><linearGradient id="cknHat" x1="0" x2="1"><stop offset="0" stop-color="#8C5A14"/><stop offset=".3" stop-color="#FFE9B8"/><stop offset=".6" stop-color="#E3A945"/><stop offset="1" stop-color="#8C5A14"/></linearGradient></defs><path d="M40 28 L58 -14 L80 26 Q60 34 40 28 Z" fill="url(#cknHat)"/><path d="M46 14 L74 15 L77 21 L43 21 Z" fill="#17348F"/><path d="M52 0 L65 -1 L68 5 L50 5 Z" fill="#17348F"/><circle cx="58" cy="-15" r="5.500" fill="#DFE6F5" stroke="#9FB0D6"/>';
      b.insertBefore(g, $('[data-part="sign"]', b) || null);
    });
  }
  function watch() {
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (e) { var o = e.target.__o; e.target.classList.toggle('ckn-off', !e.isIntersecting); if (o) o.seen = e.isIntersecting; });
      measure();
    }, { rootMargin: '80px' });
    objs.forEach(function (o) { io.observe(o.el); }); $$('.ckn-ribbon').forEach(function (n) { io.observe(n); });
    cleanups.push(function () { io.disconnect(); });
    var t = 0; on(window, 'resize', function () { clearTimeout(t); t = setTimeout(measure, 160); }, { passive: true });
    on(window, 'scroll', kick, { passive: true }); on(window, 'load', measure);
  }

  /* ======================================================================
     ENTRANCE (once per session, about 4 seconds, skippable)
     ====================================================================== */
  function entrance(done) {
    if (!root.classList.contains('ckn-intro-on')) { done(); return; }
    // hold the site's promo popup until the entrance is over (same key and delay as assets/site.js)
    var pageOff = window.CK_PROMO_AUTOOPEN === false;
    try { Object.defineProperty(window, 'CK_PROMO_AUTOOPEN', { configurable: true, get: function () { return false; }, set: function (v) { if (v === false) pageOff = true; } }); } catch (e) {}
    var ov = el('div', 'ckn-intro'); ov.setAttribute('role', 'dialog'); ov.setAttribute('aria-label', 'Happy New Year 2027');
    var cv = el('canvas', 'fx'), num = el('div', 'num'), p = el('p'), sk = el('button'); sk.type = 'button'; sk.textContent = 'Skip';
    p.innerHTML = '<span class="ckn-gold">Happy New Year 2027</span>'; var im = img('2027', true); num.appendChild(im);
    add(ov, cv, num, p, sk); document.body.appendChild(ov); sk.focus({ preventScroll: true });
    var F = new FX(cv), g = null, over = false, ids = [], at = function (t, f) { ids.push(setTimeout(f, t / SPEED)); };
    F.dust(SMALL ? 40 : 90);
    F.sparkle(innerWidth / 2, innerHeight * 0.42, 40, 620);
    var W = innerWidth, H = innerHeight;
    [[250, 0.2, 0.3], [520, 0.8, 0.26], [1150, 0.12, 0.5], [1450, 0.88, 0.48], [1950, 0.3, 0.18], [2200, 0.7, 0.16], [2750, 0.5, 0.14]].forEach(function (b, i) { at(b[0], function () { F.burst(W * b[1], H * b[2], { pow: SMALL ? 0.7 : 1.15, pal: ['gold', 'blue', 'silver', 'champ'][i % 4] }); }); });
    var shown = false, img2 = function () { if (!shown) { shown = true; im.classList.add('go'); } };
    if (canLive()) {
      mod().then(function (m) { if (over || shown) return; shown = true; g = m.mount(num, { enter: true, speed: SPEED * 1.15 }); g.start(); }).catch(img2);
      at(1300, img2);
    } else at(350, img2);
    at(1500, function () { p.classList.add('go'); });
    var end = function () {
      if (over) return; over = true; ids.forEach(clearTimeout); ov.classList.add('is-out'); root.classList.remove('ckn-intro-on');
      ['wheel', 'touchmove'].forEach(function (n) { window.removeEventListener(n, end); }); document.removeEventListener('keydown', key);
      if (document.activeElement === sk) sk.blur();
      setTimeout(function () {
        F.clear(); layers.splice(layers.indexOf(F), 1); if (g) g.destroy(); ov.remove(); done();
        delete window.CK_PROMO_AUTOOPEN;
        var seen = true; try { seen = localStorage.getItem('ck_promo_popup_seen_v1') === '1'; } catch (e) {}
        var opener = $('[data-open-promo]'), ovl = $('#ckPromoOverlay');
        if (!pageOff && !seen && opener && ovl) setTimeout(function () { if (ovl.classList.contains('active')) return; opener.click(); try { localStorage.setItem('ck_promo_popup_seen_v1', '1'); } catch (e) {} }, 1800);
      }, 620);
    };
    var key = function (e) { if (e.key === 'Escape') end(); };
    sk.addEventListener('click', function (e) { e.stopPropagation(); end(); });
    ['wheel', 'touchmove'].forEach(function (n) { window.addEventListener(n, end, { passive: true }); }); document.addEventListener('keydown', key);
    at(3700, end);
  }

  /* ======================================================================
     EXPIRY IN AN OPEN TAB: remove everything, restore the original page
     ====================================================================== */
  function teardown() {
    clearTimeout(tickId); dropCard(); dropBtn();
    cleanups.forEach(function (f) { try { f(); } catch (e) {} }); cleanups = [];
    $$('.ckn,.ckn-obj,.ckn-num,.ckn-stage,.ckn-pop,.ckn-dock,.ckn-cele,.ckn-intro,.ckn-toast,.ckn-hat,.ckn-shine,.ckn-ripple').forEach(function (n) { n.remove(); });
    styled.forEach(function (n) { n.style.position = ''; });
    $$('.ckn-tilting,.ckn-untilt').forEach(function (n) { n.classList.remove('ckn-tilting', 'ckn-untilt'); });
    $$('footer .giant').forEach(function (g) { if (g.__ny) g.setAttribute('aria-hidden', 'true'); });
    ['ck-ny', 'ckn-still', 'ckn-intro-on'].forEach(function (c) { root.classList.remove(c); });
    root.removeAttribute('data-newyear-theme'); root.style.removeProperty('--n-speed');
    $$('link[href*="/assets/newyear/"]').forEach(function (l) { l.remove(); });
  }
  window.CK_NY_TEARDOWN = teardown;
  function expiry() {
    if (!C.expires) return;
    var chk = function () { if (now() >= C.expires) teardown(); }, id = setInterval(chk, 60000);
    cleanups.push(function () { clearInterval(id); }); on(document, 'visibilitychange', function () { if (!document.hidden) chk(); });
  }

  function guard(f) { try { f(); } catch (e) { if (C.preview && window.console) console.error('[newyear]', e); } }   // decorations must never break the page
  function run() {
    finished = now() >= C.midnight;
    guard(initFx); guard(placeAll); guard(dock); guard(watch); guard(pointer);
    if (finished) guard(greetEverywhere); 
    if (C.countdown !== false) { guard(finished ? function () { setInterval(function () { clocks.forEach(setClock); }, 1000); clocks.forEach(setClock); } : tick); syncTime(); }
    expiry();
    var settle = function () {
      guard(ambientDust);
      if (canLive()) { var go = function () { goLive(numbers[0]); }; window.requestIdleCallback ? requestIdleCallback(go, { timeout: 2500 }) : setTimeout(go, 600); }
    };
    var started = false; try { entrance(function () { started = true; settle(); }); } catch (e) { root.classList.remove('ckn-intro-on'); $$('.ckn-intro').forEach(function (n) { n.remove(); }); if (!started) settle(); }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
