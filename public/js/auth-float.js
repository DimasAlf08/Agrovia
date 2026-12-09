/* 3D Floating Cards: tilt container + parallax per kartu (Vanilla JS) */
(function () {
  var side = document.querySelector('.left-side');
  var box = side && side.querySelector('.floating-elements-container');
  if (!box) return;
  var cards = [].slice.call(box.querySelectorAll('.float-card'));
  var MAX = 10, PARALLAX = 0.35; // px geser per px kedalaman Z

  side.addEventListener('mousemove', function (e) {
    var r = side.getBoundingClientRect();
    var x = (e.clientX - (r.left + r.width / 2)) / (r.width / 2);   // -1..1
    var y = (e.clientY - (r.top + r.height / 2)) / (r.height / 2);  // -1..1
    x = Math.max(-1, Math.min(1, x)); y = Math.max(-1, Math.min(1, y));
    box.style.transform = 'rotateX(' + (-y * MAX).toFixed(2) + 'deg) rotateY(' + (x * MAX).toFixed(2) + 'deg)';
    cards.forEach(function (c) {
      var z = parseFloat(getComputedStyle(c).getPropertyValue('--z')) || 0;
      c.style.setProperty('--px', (x * z * PARALLAX).toFixed(1) + 'px');
      c.style.setProperty('--py', (y * z * PARALLAX).toFixed(1) + 'px');
    });
  });
  side.addEventListener('mouseleave', function () {
    box.style.transform = 'rotateX(0deg) rotateY(0deg)';
    cards.forEach(function (c) { c.style.setProperty('--px', '0px'); c.style.setProperty('--py', '0px'); });
  });
})();
