</main>
<script>
(function () {
  var clock = document.getElementById('clock');
  function tick() {
    var d = new Date();
    clock.textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
  }
  tick(); setInterval(tick, 15000);

  document.querySelectorAll('.window [aria-label="Minimize"]').forEach(function (b) {
    b.addEventListener('click', function () { b.closest('.window').classList.toggle('collapsed'); });
  });

  var z = 10;
  document.querySelectorAll('.window.draggable').forEach(function (win) {
    var bar = win.querySelector(':scope > .title-bar');
    var x = 0, y = 0, sx = 0, sy = 0, dragging = false;
    win.addEventListener('pointerdown', function () { win.style.zIndex = ++z; });
    bar.addEventListener('pointerdown', function (e) {
      if (e.target.closest('button')) return;
      dragging = true; sx = e.clientX - x; sy = e.clientY - y;
      bar.setPointerCapture(e.pointerId);
    });
    bar.addEventListener('pointermove', function (e) {
      if (!dragging) return;
      x = e.clientX - sx; y = e.clientY - sy;
      win.style.transform = 'translate(' + x + 'px,' + y + 'px)';
    });
    bar.addEventListener('pointerup', function () { dragging = false; });
  });
})();
</script>
</body>
</html>