/* Agrovia 3D tilt + parallax. Vanilla JS, tanpa library. */
(function () {
  'use strict';
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!fine || reduce) return;

  /* ── 1. TILT ─────────────────────────────── */
  // [selector, maxDeg untuk elemen kecil]; elemen lebar otomatis lebih halus
  var TILT = '.login-card, .register-box, .stat-card, .glass-card, .feature-card, .quick-link-item, .card:not(.no-tilt)';
  var MAX_SMALL = 7, MAX_LARGE = 2.5, LARGE_W = 560, PERSPECTIVE = 1000;

  function bindTilt(el) {
    if (el.__tilt) return;
    el.__tilt = true;
    el.classList.add('tilt-3d');
    var raf = 0, rx = 0, ry = 0;

    function apply() {
      raf = 0;
      el.style.setProperty('transform',
        'perspective(' + PERSPECTIVE + 'px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)',
        'important');
    }
    el.addEventListener('mousemove', function (e) {
      var r = el.getBoundingClientRect();
      var max = r.width > LARGE_W ? MAX_LARGE : MAX_SMALL;
      var px = (e.clientX - r.left) / r.width - 0.5;
      var py = (e.clientY - r.top) / r.height - 0.5;
      ry = px * 2 * max;
      rx = -py * 2 * max;
      el.classList.add('is-tilting');
      if (!raf) raf = requestAnimationFrame(apply);
    });
    el.addEventListener('mouseleave', function () {
      if (raf) { cancelAnimationFrame(raf); raf = 0; }
      el.classList.remove('is-tilting');
      el.style.removeProperty('transform');
    });
  }

  /* ── 2. PARALLAX BACKGROUND ──────────────── */
  // depth = px geser maksimum; arah berlawanan kursor.
  // Pakai properti `translate` supaya tidak bentrok dengan animasi `transform` yang sudah ada.
  var PARA = { '.orb-green': 40, '.orb-purple': 60, '.palm-tree-bg': 22 };
  var layers = [];
  Object.keys(PARA).forEach(function (sel) {
    document.querySelectorAll(sel).forEach(function (el) {
      layers.push({ el: el, d: PARA[sel], x: 0, y: 0 });
    });
  });
  var tx = 0, ty = 0, running = false;
  function loop() {
    var moving = false;
    layers.forEach(function (l) {
      l.x += (-tx * l.d - l.x) * 0.08;
      l.y += (-ty * l.d - l.y) * 0.08;
      if (Math.abs(-tx * l.d - l.x) > 0.05 || Math.abs(-ty * l.d - l.y) > 0.05) moving = true;
      l.el.style.translate = l.x.toFixed(2) + 'px ' + l.y.toFixed(2) + 'px';
    });
    running = moving;
    if (moving) requestAnimationFrame(loop);
  }
  if (layers.length) {
    window.addEventListener('mousemove', function (e) {
      tx = e.clientX / window.innerWidth - 0.5;
      ty = e.clientY / window.innerHeight - 0.5;
      if (!running) { running = true; requestAnimationFrame(loop); }
    }, { passive: true });
  }

  /* ── INIT (+ elemen dinamis) ─────────────── */
  function scan(root) {
    if (root.matches && root.matches(TILT)) bindTilt(root);
    root.querySelectorAll && root.querySelectorAll(TILT).forEach(bindTilt);
  }
  scan(document);
  new MutationObserver(function (m) {
    m.forEach(function (x) { x.addedNodes.forEach(function (n) { if (n.nodeType === 1) scan(n); }); });
  }).observe(document.body, { childList: true, subtree: true });
})();
