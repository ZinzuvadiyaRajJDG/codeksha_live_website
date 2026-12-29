/* ==========================================================================
   Codeksha New Year 2027 — live WebGL "2027" numbers (ES module, loaded on demand)
   newyear.js imports this only on capable devices, after the page has loaded.
   Everything else 3D on the site is pre-rendered from the same models, so this
   is the only WebGL scene. Falls back to img/2027.webp when it cannot run.
   Exports: mount(host, opts) -> { hit(), pointer(x,y), enter(), start(), stop(), destroy() }
   plus the geometry/material helpers used to pre-render the images.
   ========================================================================== */
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.160.1/build/three.module.min.js';
export { THREE };

/* ---------- shapes: every glyph is a thick mitred stroke, so no font file is needed ---------- */
export function strokeShape(pts, w) {
  const h = w / 2, L = [], R = [];
  const P = pts.map(p => new THREE.Vector2(p[0], p[1]));
  for (let i = 0; i < P.length; i++) {
    const a = P[i - 1], b = P[i], c = P[i + 1];
    const d1 = a ? b.clone().sub(a).normalize() : c.clone().sub(b).normalize();
    const d2 = c ? c.clone().sub(b).normalize() : d1;
    const t = d1.clone().add(d2).normalize();
    const n = new THREE.Vector2(-t.y, t.x);
    const k = Math.min(1 / Math.max(0.3, n.dot(new THREE.Vector2(-d1.y, d1.x))), 2.6);
    L.push(b.clone().addScaledVector(n, h * k));
    R.push(b.clone().addScaledVector(n, -h * k));
  }
  return new THREE.Shape(L.concat(R.reverse()));
}
export function arc(cx, cy, rx, ry, a0, a1, n) {
  const o = [];
  for (let i = 0; i <= n; i++) { const a = (a0 + (a1 - a0) * i / n) * Math.PI / 180; o.push([cx + Math.cos(a) * rx, cy + Math.sin(a) * ry]); }
  return o;
}
function zero(w) {      // points without the duplicated closing vertex, which would leave a seam in the bevel
  const ring = (rx, ry) => arc(0, 0, rx, ry, 90, 450, 88).slice(0, -1).map(p => new THREE.Vector2(p[0], p[1]));
  const s = new THREE.Shape(ring(0.56 + w / 2, 0.78 + w / 2));
  s.holes.push(new THREE.Path(ring(0.56 - w / 2, 0.78 - w / 2)));
  return s;
}
const TWO = arc(0, 0.3, 0.52, 0.48, 168, -28, 22).concat([[-0.5, -0.78], [0.66, -0.78]]);
const SEVEN = [[-0.62, 0.78], [0.5, 0.78], [-0.16, -0.95]];
export function digitShapes(w = 0.36) { return { 2: strokeShape(TWO, w), 0: zero(w), 7: strokeShape(SEVEN, w) }; }
export function extrude(shape, depth = 0.34, bevel = 0.07, curve = 40, seg = 6) {
  const g = new THREE.ExtrudeGeometry(shape, { depth, bevelEnabled: true, bevelThickness: bevel, bevelSize: bevel, bevelSegments: seg, curveSegments: curve });
  g.translate(0, 0, -depth / 2);
  return g;
}

/* ---------- studio lighting: soft boxes baked into a small reflection map ---------- */
export function studioEnv(renderer) {
  const s = new THREE.Scene();
  // sky dome: bright above, a darker horizon line, warm floor. This gives metal its contrast.
  const dome = new THREE.SphereGeometry(14, 48, 48), col = [], pos = dome.attributes.position;
  const stops = [[-1, [0.75, 0.5, 0.24]], [-0.35, [0.42, 0.3, 0.2]], [-0.08, [0.1, 0.12, 0.22]], [0.06, [0.5, 0.49, 0.52]], [0.4, [1.12, 1.05, 0.95]], [1, [2.4, 2.3, 2.15]]];
  for (let i = 0; i < pos.count; i++) {
    const y = pos.getY(i) / 14; let k = 0; while (k < stops.length - 2 && y > stops[k + 1][0]) k++;
    const A = stops[k], B = stops[k + 1], t = Math.max(0, Math.min(1, (y - A[0]) / (B[0] - A[0])));
    for (let c = 0; c < 3; c++) col.push(A[1][c] + (B[1][c] - A[1][c]) * t);
  }
  dome.setAttribute('color', new THREE.Float32BufferAttribute(col, 3));
  s.add(new THREE.Mesh(dome, new THREE.MeshBasicMaterial({ vertexColors: true, side: THREE.BackSide })));
  const box = (x, y, z, w, h, c, i) => {
    const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: new THREE.Color(c).multiplyScalar(i), side: THREE.DoubleSide }));
    m.position.set(x, y, z); m.lookAt(0, 0, 0); s.add(m);
  };
  box(-5, 7, 5, 6, 3, 0xfff4dc, 9);     // key, warm
  box(7, 3, 4, 2, 7, 0xffffff, 6);      // strip right
  box(-8, -1, 2, 1.4, 8, 0x5b8cff, 7);  // blue rim left
  box(0, -8, 3, 9, 3, 0xc98a2b, 2.2);   // warm bounce
  box(3, 8, -5, 8, 2, 0xffffff, 5);
  box(2.4, 3.2, 9, 7, 1.8, 0xffffff, 3.4);
  box(-3, 0.6, 10, 2.2, 5, 0xfff1d6, 1.9);
  const pm = new THREE.PMREMGenerator(renderer);
  const t = pm.fromScene(s, 0.02).texture;
  pm.dispose();
  return t;
}
export const gold = (o = {}) => new THREE.MeshPhysicalMaterial(Object.assign({ color: 0xffc24d, metalness: 1, roughness: 0.17, clearcoat: 0.6, clearcoatRoughness: 0.12, envMapIntensity: 1.25 }, o));

export function make2027() {
  const sh = digitShapes(), g = new THREE.Group(), mat = gold();
  const side = gold({ color: 0xe09a2c, roughness: 0.26 });
  const geo = { 2: extrude(sh[2]), 0: extrude(sh[0]), 7: extrude(sh[7]) };
  const x = [-2.42, -0.82, 0.82, 2.4];
  ['2', '0', '2', '7'].forEach((d, i) => {
    const pivot = new THREE.Group();
    pivot.add(new THREE.Mesh(geo[d], [mat, side]));
    pivot.position.x = x[i];
    g.add(pivot);
  });
  return g;
}

export function makeRenderer(w, h, dpr) {
  const r = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
  r.setPixelRatio(dpr); r.setSize(w, h, false);
  r.toneMapping = THREE.ACESFilmicToneMapping; r.toneMappingExposure = 1.12;
  r.setClearColor(0, 0);
  return r;
}

/* ---------- live scene ---------- */
export function mount(host, opts = {}) {
  const speed = opts.speed || 1;
  let w = host.clientWidth, h = host.clientHeight;
  const r = makeRenderer(w, h, Math.min(devicePixelRatio || 1, 1.6));
  const cv = r.domElement;
  cv.className = 'ckn-gl'; cv.setAttribute('aria-hidden', 'true');
  const scene = new THREE.Scene();
  const env = studioEnv(r); scene.environment = env;
  const cam = new THREE.PerspectiveCamera(26, w / h, 0.1, 60);
  const key = new THREE.DirectionalLight(0xfff0cf, 1.6); key.position.set(-3, 5, 6); scene.add(key);
  const glint = new THREE.PointLight(0xffffff, 26, 14, 1.6); glint.position.set(0, 1.2, 3); scene.add(glint);
  const num = make2027(), rig = new THREE.Group(); rig.add(num); scene.add(rig);
  const digits = num.children;

  function fit() {
    w = host.clientWidth; h = host.clientHeight; if (!w || !h) return;
    r.setSize(w, h, false); cam.aspect = w / h;
    // whole number always in frame, with headroom for tilt
    const t = Math.tan(cam.fov * Math.PI / 360);
    cam.position.z = Math.max(3.3 / (t * cam.aspect), 1.36 / t) + 0.5;
    cam.updateProjectionMatrix(); draw();
  }
  const target = { x: 0, y: 0 }, cur = { x: 0, y: 0 };
  const spin = [0, 0, 0, 0], jump = [0, 0, 0, 0];
  let enterT = opts.enter ? 0 : 1, raf = 0, last = 0, time = 0, running = false, hover = -1, dead = false;
  const ease = t => 1 - Math.pow(1 - t, 4);
  function draw() { r.render(scene, cam); }
  function frame(t) {
    raf = requestAnimationFrame(frame);
    const dt = Math.min((t - (last || t)) / 1000, 0.05); 
    if (t - last < 15 && last) return;     // cap at ~60fps on high-refresh screens
    last = t; time += dt * speed;
    cur.x += (target.x - cur.x) * Math.min(1, dt * 5); cur.y += (target.y - cur.y) * Math.min(1, dt * 5);
    if (enterT < 1) enterT = Math.min(1, enterT + dt * speed / 1.5);
    rig.rotation.y = cur.x * 0.62 + Math.sin(time * 0.6) * 0.1;
    rig.rotation.x = cur.y * 0.34 + Math.sin(time * 0.8) * 0.03;
    rig.position.y = Math.sin(time * 0.9) * 0.05;
    digits.forEach((d, i) => {
      const e = ease(Math.max(0, Math.min(1, enterT * 1.6 - i * 0.2)));
      spin[i] += (0 - spin[i]) * Math.min(1, dt * 2.6);
      jump[i] += (0 - jump[i]) * Math.min(1, dt * 4);
      const hv = hover === i ? 1 : 0;
      d.userData.h = (d.userData.h || 0) + (hv - (d.userData.h || 0)) * Math.min(1, dt * 8);
      d.rotation.y = spin[i] + (1 - e) * -2.6 + d.userData.h * cur.x * 0.5;
      d.rotation.x = (1 - e) * 1.1;
      d.position.z = (1 - e) * -9 + d.userData.h * 0.35;
      d.position.y = jump[i] + (1 - e) * 1.2;
      d.scale.setScalar(Math.max(0.001, e));
    });
    glint.position.x = Math.sin(time * 0.7) * 3.6 + cur.x * 2; glint.position.y = 1.2 - cur.y;
    draw();
  }
  const ray = new THREE.Raycaster(), v = new THREE.Vector2();
  fit(); host.appendChild(cv);
  const ro = new ResizeObserver(fit); ro.observe(host);
  const api = {
    canvas: cv,
    pointer(cx, cy) {            // viewport coordinates
      const b = cv.getBoundingClientRect();
      const nx = (cx - b.left - b.width / 2) / (innerWidth / 2), ny = (cy - b.top - b.height / 2) / (innerHeight / 2);
      target.x = Math.max(-1, Math.min(1, nx)); target.y = Math.max(-1, Math.min(1, ny));
      hover = api.pick(cx, cy);
    },
    pick(cx, cy) {
      const b = cv.getBoundingClientRect();
      if (cx < b.left || cx > b.right || cy < b.top || cy > b.bottom) return -1;
      v.set((cx - b.left) / b.width * 2 - 1, -(cy - b.top) / b.height * 2 + 1);
      ray.setFromCamera(v, cam);
      const hit = ray.intersectObjects(digits, true)[0];
      return hit ? digits.indexOf(hit.object.parent) : -1;
    },
    hit() { digits.forEach((d, i) => setTimeout(() => { spin[i] = -Math.PI * 2; jump[i] = 0.35; }, i * 90)); },
    enter() { enterT = 0; },
    start() { if (running || dead) return; running = true; last = 0; raf = requestAnimationFrame(frame); },
    stop() { running = false; cancelAnimationFrame(raf); },
    destroy() {
      api.stop(); dead = true; ro.disconnect(); cv.remove(); env.dispose();
      scene.traverse(o => { if (o.geometry) o.geometry.dispose(); if (o.material) [].concat(o.material).forEach(m => m.dispose()); });
      r.dispose(); r.forceContextLoss();
    }
  };
  return api;
}
