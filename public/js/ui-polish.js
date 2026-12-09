/* Count-up angka statistik + reveal saat scroll. Vanilla JS. */
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // 1. Count-up: hanya untuk angka murni (mis. "14.500")
  document.querySelectorAll('.stat-value').forEach(function (el) {
    var raw = el.textContent.trim();
    if (!/^\d{1,3}(\.\d{3})*$|^\d+$/.test(raw)) return;
    var target = parseInt(raw.replace(/\./g, ''), 10);
    if (!target) return;
    var t0 = null, dur = 900;
    function step(t) {
      if (t0 === null) t0 = t;
      var p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * e).toLocaleString('id-ID');
      if (p < 1) requestAnimationFrame(step); else el.textContent = raw;
    }
    el.textContent = '0';
    requestAnimationFrame(step);
  });

  // 2. Reveal saat masuk viewport
  if (!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (items) {
    items.forEach(function (i) {
      if (i.isIntersecting) { i.target.classList.add('is-in'); io.unobserve(i.target); }
    });
  }, { threshold: 0.08 });
  document.querySelectorAll('.dash-main-grid ~ *, .agr-table-card, .glass-card.activity-card').forEach(function (el) {
    var r = el.getBoundingClientRect();
    if (r.top < window.innerHeight) return;      // sudah terlihat: biarkan animasi masuk biasa
    el.classList.add('js-reveal'); io.observe(el);
  });
})();
