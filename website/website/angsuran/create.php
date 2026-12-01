<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';
require __DIR__ . '/_form.php';

$pid = (int) ($_GET['pendaftaran_id'] ?? 0);
$p = ambil_pendaftaran($db, $pid);

$ada = query_all($db, 'SELECT angsuran_ke, tgl_jatuh_tempo FROM angsuran WHERE pendaftaran_id = ? ORDER BY angsuran_ke', [$pid]);
$terjadwal = total_angsuran($db, $pid);
$kosong = array_values(array_diff(range(1, MAKS_ANGSURAN), array_column($ada, 'angsuran_ke')));
if (!$kosong) {
    flash('error', 'Pendaftaran ini sudah memiliki 5 angsuran (batas maksimal).');
    redirect('angsuran/?pendaftaran_id=' . $pid);
}
if ($terjadwal >= $p['total_tagihan']) {
    flash('error', 'Seluruh tagihan sudah dijadwalkan; tidak ada sisa untuk angsuran baru.');
    redirect('angsuran/?pendaftaran_id=' . $pid);
}

// Nilai awal: urutan kosong terkecil, sisa tagihan, dan sebulan setelah jatuh tempo terakhir
$terakhir = $ada ? end($ada)['tgl_jatuh_tempo'] : null;
$d = [
    'angsuran_ke' => $kosong[0],
    'nominal' => max(0, $p['total_tagihan'] - $terjadwal),
    'tgl_jatuh_tempo' => $terakhir ? date('Y-m-d', strtotime($terakhir . ' +1 month')) : max($p['tgl_daftar'], date('Y-m-d')),
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $d = ['angsuran_ke' => post('angsuran_ke'), 'nominal' => post('nominal'), 'tgl_jatuh_tempo' => post('tgl_jatuh_tempo')];
    if (!in_array((int) $d['angsuran_ke'], $kosong, true)) $errors[] = 'Angsuran ke- wajib dipilih dari urutan yang masih kosong (1–5).';
    $errors = array_merge($errors, cek_nominal_jatuh_tempo($d, $p, $terjadwal));
    if (!$errors) {
        try {
            // trg_angsuran_cek tetap memeriksa ulang total angsuran dan jatuh tempo di basis data
            execute($db, 'INSERT INTO angsuran (pendaftaran_id, angsuran_ke, nominal, tgl_jatuh_tempo) VALUES (?, ?, ?, ?)',
                [$pid, $d['angsuran_ke'], $d['nominal'], $d['tgl_jatuh_tempo']]);
            flash('success', "Angsuran ke-{$d['angsuran_ke']} sebesar " . rupiah($d['nominal']) . ' berhasil dijadwalkan.');
            redirect('angsuran/?pendaftaran_id=' . $pid);
        } catch (mysqli_sql_exception $ex) {
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Tambah angsuran';
$menu = 'angsuran';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Angsuran</a> / <a href="index.php?pendaftaran_id=<?= $pid ?>"><?= e($p['nama_siswa']) ?></a> / Tambah</div>
    <h1>Tambah angsuran</h1>
    <p>Jadwalkan cicilan baru. Status awal BELUM BAYAR; pembayaran dicatat lewat tombol Catat bayar.</p>
  </div>
</div>

<form method="post" class="form card">
  <?= csrf_field() ?>
  <div class="fields">
    <?php info_pendaftaran($p, $terjadwal); ?>
    <div>
      <label for="angsuran_ke">Angsuran ke- <span class="req">*</span></label>
      <select id="angsuran_ke" name="angsuran_ke" required>
        <?php foreach ($kosong as $k): ?><option<?= selected($k, $d['angsuran_ke']) ?>><?= $k ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="nominal">Nominal (Rp) <span class="req">*</span></label>
      <input id="nominal" name="nominal" type="number" min="1" step="any" max="<?= $p['total_tagihan'] - $terjadwal ?>" required value="<?= e((float) $d['nominal']) ?>">
    </div>
    <div>
      <label for="tgl_jatuh_tempo">Jatuh tempo <span class="req">*</span></label>
      <input id="tgl_jatuh_tempo" name="tgl_jatuh_tempo" type="date" min="<?= $p['tgl_daftar'] ?>" required value="<?= e($d['tgl_jatuh_tempo']) ?>">
    </div>
  </div>
  <div class="form-actions">
    <button class="btn primary" type="submit">Simpan angsuran</button>
    <a class="btn" href="index.php?pendaftaran_id=<?= $pid ?>">Batal</a>
  </div>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
