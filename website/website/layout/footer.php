</main>
<footer class="wrap foot">
  Sistem Informasi Bimbel ALTO Gunung Batu · Proyek Basis Data Fase 4 · Kelompok 1 · basis data <code><?= DB_NAME ?></code>
</footer>
<script>
  // Konfirmasi sebelum menghapus: setiap form dengan data-confirm memakai confirm()
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      if (!confirm(f.dataset.confirm)) ev.preventDefault();
    });
  });
</script>
</body>
</html>
