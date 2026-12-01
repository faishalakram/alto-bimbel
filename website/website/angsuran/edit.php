<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';
require __DIR__ . '/_form.php';

$pid = (int) ($_GET['pendaftaran_id'] ?? 0);
$ke = (int) ($_GET['ke'] ?? 0);
$p = ambil_pendaftaran($db, $pid);
$lama = query_one($db, 'SELECT * FROM angsuran WHERE pendaftaran_id = ? AND angsuran_ke = ?', [$pid, $ke]);
if (!$lama) {
    flash('error', 'Angsuran tidak ditemukan.');
    redirect('angsuran/?pendaftaran_id=' . $pid);
}
$terjadwal_lain = total_angsuran($db, $pid, $ke);

$d = $lama;
if ($lama['status_bayar'] !== 'LUNAS') {
    // dibuka lewat tombol "Catat bayar": langsung siapkan pembayaran hari ini
    $d['status_bayar'] = 'LUNAS';
    $d['tgl_bayar'] = date('Y-m-d');
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $d = ['nominal' => post('nominal'), 'tgl_jatuh_tempo' => post('tgl_jatuh_tempo'), 'status_bayar' => post('status_bayar'),
          'tgl_bayar' => post('tgl_bayar'), 'metode_bayar' => post('metode_bayar')];
    $errors = cek_nominal_jatuh_tempo($d, $p, $terjadwal_lain);
    if (!in_array($d['status_bayar'], STATUS_BAYAR, true)) {
        $errors[] = 'Status bayar wajib dipilih.';
    } elseif ($d['status_bayar'] === 'LUNAS') {
        // ck_angsuran_lunas: status LUNAS <=> tgl_bayar terisi
        if (!$d['tgl_bayar'] || !DateTime::createFromFormat('Y-m-d', $d['tgl_bayar'])) $errors[] = 'Tanggal bayar wajib diisi untuk status LUNAS.';
        elseif ($d['tgl_bayar'] > date('Y-m-d')) $errors[] = 'Tanggal bayar tidak boleh melewati hari ini.';
        if (!in_array($d['metode_bayar'], METODE_BAYAR, true)) $errors[] = 'Metode bayar wajib dipilih untuk status LUNAS.';
    } else {
        $d['tgl_bayar'] = null;
        $d['metode_bayar'] = null;
    }

    if (!$errors) {
        try {
            execute($db, 'UPDATE angsuran SET nominal = ?, tgl_jatuh_tempo = ?, status_bayar = ?, tgl_bayar = ?, metode_bayar = ?
                           WHERE pendaftaran_id = ? AND angsuran_ke = ?',
                [$d['nominal'], $d['tgl_jatuh_tempo'], $d['status_bayar'], $d['tgl_bayar'], $d['metode_bayar'], $pid, $ke]);
            flash('success', $d['status_bayar'] === 'LUNAS' && $lama['status_bayar'] !== 'LUNAS'
                ? "Pembayaran angsuran ke-$ke (" . rupiah($d['nominal']) . ") dicatat LUNAS."
                : "Angsuran ke-$ke berhasil diperbarui.");
            redirect('angsuran/?pendaftaran_id=' . $pid);
        } catch (mysqli_sql_exception $ex) {
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Ubah angsuran';
$menu = 'angsuran';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Angsuran</a> / <a href="index.php?pendaftaran_id=<?= $pid ?>"><?= e($p['nama_siswa']) ?></a> / Ke-<?= $ke ?></div>
    <h1><?= $lama['status_bayar'] === 'LUNAS' ? 'Ubah angsuran' : 'Catat pembayaran' ?> ke-<?= $ke ?></h1>
    <p>Status saat ini <?= badge($lama['status_bayar']) ?> · jatuh tempo <?= tgl($lama['tgl_jatuh_tempo']) ?></p>
  </div>
</div>

<form method="post" class="form card">
  <?= csrf_field() ?>
  <div class="fields">
    <?php info_pendaftaran($p, $terjadwal_lain); ?>
    <div>
      <label for="nominal">Nominal (Rp) <span class="req">*</span></label>
      <input id="nominal" name="nominal" type="number" min="1" step="any" max="<?= $p['total_tagihan'] - $terjadwal_lain ?>" required value="<?= e((float) $d['nominal']) ?>">
    </div>
    <div>
      <label for="tgl_jatuh_tempo">Jatuh tempo <span class="req">*</span></label>
      <input id="tgl_jatuh_tempo" name="tgl_jatuh_tempo" type="date" min="<?= $p['tgl_daftar'] ?>" required value="<?= e($d['tgl_jatuh_tempo']) ?>">
    </div>
    <div>
      <label for="status_bayar">Status bayar <span class="req">*</span></label>
      <select id="status_bayar" name="status_bayar" required>
        <?php foreach (STATUS_BAYAR as $s): ?><option value="<?= $s ?>"<?= selected($s, $d['status_bayar']) ?>><?= str_replace('_', ' ', $s) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div></div>
    <div class="bayar">
      <label for="tgl_bayar">Tanggal bayar <span class="req">*</span></label>
      <input id="tgl_bayar" name="tgl_bayar" type="date" max="<?= date('Y-m-d') ?>" value="<?= e($d['tgl_bayar'] ?? '') ?>">
    </div>
    <div class="bayar">
      <label for="metode_bayar">Metode bayar <span class="req">*</span></label>
      <select id="metode_bayar" name="metode_bayar">
        <option value="">— pilih —</option>
        <?php foreach (METODE_BAYAR as $m): ?><option<?= selected($m, $d['metode_bayar'] ?? '') ?>><?= $m ?></option><?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="form-actions">
    <button class="btn primary" type="submit">Simpan</button>
    <a class="btn" href="index.php?pendaftaran_id=<?= $pid ?>">Batal</a>
  </div>
</form>
<script>
  // Tanggal dan metode bayar hanya diisi (dan wajib) bila status LUNAS
  (function () {
    var st = document.getElementById('status_bayar');
    function sync() {
      var lunas = st.value === 'LUNAS';
      document.querySelectorAll('.bayar').forEach(function (el) {
        el.style.display = lunas ? '' : 'none';
        el.querySelector('input, select').required = lunas;
      });
    }
    st.addEventListener('change', sync);
    sync();
  })();
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>
