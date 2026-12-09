(function () {
  var card = document.querySelector('.reset-card');
  if (!card || !window.matchMedia('(hover: hover)').matches) return;
  var MAX = 10;
  card.addEventListener('mousemove', function (e) {
    var r = card.getBoundingClientRect();
    var x = (e.clientX - r.left) / r.width - 0.5;
    var y = (e.clientY - r.top) / r.height - 0.5;
    card.style.transform = 'perspective(1000px) rotateX(' + (-y * 2 * MAX).toFixed(2) + 'deg) rotateY(' + (x * 2 * MAX).toFixed(2) + 'deg)';
  });
  card.addEventListener('mouseleave', function () {
    card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
  });
})();
