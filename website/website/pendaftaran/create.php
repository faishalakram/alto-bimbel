<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';
require __DIR__ . '/_form.php';

// Kelas yang ditawarkan: periode yang belum berakhir
$kelas = daftar_kelas($db, true);
$kelas_map = array_column($kelas, null, 'kelas_id');
$staf = daftar_staf($db);
$siswa = query_all($db, "SELECT siswa_id, nama, asal_sekolah FROM siswa WHERE status = 'AKTIF' ORDER BY nama");

$d = [
    'siswa_id' => $_GET['siswa_id'] ?? '', 'jenis_paket' => 'TAHUNAN', 'persen_diskon' => 0,
    'status' => 'TERDAFTAR', 'tgl_daftar' => date('Y-m-d'), 'biaya_pendaftaran' => 200000,
    'n_cicilan' => 0, 'tgl_cicilan' => date('Y-m-d'),
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach (['siswa_id', 'kelas_id', 'jenis_paket', 'persen_diskon', 'staf_id', 'status',
              'tgl_daftar', 'biaya_pendaftaran', 'n_cicilan', 'tgl_cicilan'] as $f) {
        $d[$f] = post($f);
    }
    if (!in_array((int) $d['siswa_id'], array_column($siswa, 'siswa_id'), true)) $errors[] = 'Siswa wajib dipilih (hanya siswa berstatus AKTIF).';
    $errors = array_merge($errors, cek_field_pendaftaran($d, $kelas_map, array_column($staf, 'pegawai_id')));
    if (!$d['tgl_daftar'] || !DateTime::createFromFormat('Y-m-d', $d['tgl_daftar'])) $errors[] = 'Tanggal daftar wajib diisi.';
    if (!is_numeric($d['biaya_pendaftaran']) || $d['biaya_pendaftaran'] < 0) $errors[] = 'Biaya pendaftaran harus angka ≥ 0.';
    $n = (int) $d['n_cicilan'];
    if ($n < 0 || $n > MAKS_ANGSURAN) $errors[] = 'Jumlah cicilan 0 sampai 5.';
    if ($n > 0 && (!$d['tgl_cicilan'] || $d['tgl_cicilan'] < $d['tgl_daftar'])) {
        $errors[] = 'Jatuh tempo cicilan pertama tidak boleh sebelum tanggal daftar.';
    }

    if (!$errors) {
        // harga disalin dari program pada saat daftar (harga_saat_daftar)
        $harga = harga_program($kelas_map[$d['kelas_id']], $d['jenis_paket']);
        try {
            $db->begin_transaction();
            // trg_pendaftaran_cek memeriksa kapasitas, pendaftaran ganda per periode, dan jenis staf
            execute($db, 'INSERT INTO pendaftaran (siswa_id, kelas_id, persen_diskon, staf_id, tgl_daftar,
                                                   jenis_paket, harga_saat_daftar, biaya_pendaftaran, status)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$d['siswa_id'], $d['kelas_id'], $d['persen_diskon'], $d['staf_id'], $d['tgl_daftar'],
                 $d['jenis_paket'], $harga, $d['biaya_pendaftaran'], $d['status']]);
            $id = $db->insert_id;

            if ($n > 0) {
                $tagihan = hitung_tagihan($harga, (int) $d['persen_diskon'], (float) $d['biaya_pendaftaran']);
                foreach (jadwal_angsuran($tagihan, $n, $d['tgl_cicilan']) as [$ke, $nominal, $jt]) {
                    execute($db, 'INSERT INTO angsuran (pendaftaran_id, angsuran_ke, nominal, tgl_jatuh_tempo)
                                  VALUES (?, ?, ?, ?)', [$id, $ke, $nominal, $jt]);
                }
            }
            $db->commit();
            flash('success', "Pendaftaran #$id berhasil disimpan" . ($n ? " beserta $n jadwal angsuran." : '.'));
            redirect($n ? "angsuran/?pendaftaran_id=$id" : 'pendaftaran/');
        } catch (mysqli_sql_exception $ex) {
            $db->rollback();
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Tambah pendaftaran';
$menu = 'pendaftaran';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Pendaftaran</a> / Tambah</div>
    <h1>Tambah pendaftaran</h1>
    <p>Mendaftarkan siswa ke kelas. Harga diambil otomatis dari program kelas yang dipilih.</p>
  </div>
</div>

<form method="post" class="form card" novalidate>
  <?= csrf_field() ?>
  <div class="fields">
    <div class="full">
      <label for="siswa_id">Siswa <span class="req">*</span></label>
      <select id="siswa_id" name="siswa_id" required>
        <option value="">— pilih siswa —</option>
        <?php foreach ($siswa as $s): ?>
          <option value="<?= $s['siswa_id'] ?>"<?= selected($s['siswa_id'], $d['siswa_id']) ?>><?= e($s['nama']) ?> · <?= e($s['asal_sekolah']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="hint">Siswa baru? <a href="<?= url('siswa/create.php') ?>">Tambahkan data siswa</a> terlebih dahulu.</div>
    </div>
    <?php field_kelas_paket($kelas, $d, $staf); ?>
    <div>
      <label for="tgl_daftar">Tanggal daftar <span class="req">*</span></label>
      <input id="tgl_daftar" name="tgl_daftar" type="date" required value="<?= e($d['tgl_daftar']) ?>">
    </div>
    <div>
      <label for="biaya_pendaftaran">Biaya pendaftaran (Rp) <span class="req">*</span></label>
      <input id="biaya_pendaftaran" name="biaya_pendaftaran" type="number" min="0" step="1000" required value="<?= e($d['biaya_pendaftaran']) ?>">
    </div>
    <div class="full preview">
      Harga program: <strong id="pv-harga">–</strong> &nbsp;·&nbsp; Total tagihan: <strong id="pv-tagihan">–</strong>
      <div class="hint">Tagihan = harga × (100 − diskon)% + biaya pendaftaran</div>
    </div>
    <fieldset class="full">
      <legend>Jadwal angsuran (opsional)</legend>
      <div class="fields">
        <div>
          <label for="n_cicilan">Jumlah cicilan</label>
          <select id="n_cicilan" name="n_cicilan">
            <option value="0"<?= selected(0, $d['n_cicilan']) ?>>Buat nanti</option>
            <?php for ($i = 1; $i <= MAKS_ANGSURAN; $i++): ?><option value="<?= $i ?>"<?= selected($i, $d['n_cicilan']) ?>><?= $i ?>× <?= $i === 1 ? '(lunas sekaligus)' : 'bulanan' ?></option><?php endfor; ?>
          </select>
        </div>
        <div>
          <label for="tgl_cicilan">Jatuh tempo cicilan pertama</label>
          <input id="tgl_cicilan" name="tgl_cicilan" type="date" value="<?= e($d['tgl_cicilan']) ?>">
          <div class="hint">Cicilan berikutnya jatuh tempo tanggal yang sama tiap bulan.</div>
        </div>
      </div>
    </fieldset>
  </div>
  <div class="form-actions">
    <button class="btn primary" type="submit">Simpan pendaftaran</button>
    <a class="btn" href="index.php">Batal</a>
  </div>
</form>
<?php script_pratinjau(); ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
